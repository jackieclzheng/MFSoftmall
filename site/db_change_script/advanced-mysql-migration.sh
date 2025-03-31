#!/bin/bash

# 加强版MySQL数据迁移脚本
# 从 MAMP Pro (MySQL 5.7) 迁移到 MySQL 8.0
# 作者: Claude
# 创建日期: 2025-03-31

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
TEMP_DIR="/Users/jackiezheng/mamppro_temp"
MYSQL8_DATA_DIR="/usr/local/mysql-8.0.41-macos15-x86_64/data"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_migration"
MYSQL_ROOT_PASSWORD="password"  # Docker MySQL实例的root密码

# 创建必要的目录
mkdir -p "$SCRIPT_DIR/logs"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/migration_$(date '+%Y%m%d').log"
}

log "开始加强版数据库迁移流程"

# 检查Docker是否安装
if ! command -v docker &> /dev/null; then
  log "错误: Docker未安装。请先安装Docker Desktop for Mac"
  exit 1
fi

# 检查Docker服务是否运行
if ! docker info &> /dev/null; then
  log "错误: Docker服务未运行。请启动Docker Desktop"
  exit 1
fi

# 检查MySQL 8.0是否安装
if [ ! -d "$MYSQL8_DATA_DIR" ]; then
  log "错误: MySQL 8.0数据目录不存在。请确认MySQL 8.0已正确安装"
  exit 1
fi

# 检查MAMP数据目录
if [ ! -d "$MAMP_DATA_DIR" ]; then
  log "错误: MAMP数据目录不存在。请检查路径: $MAMP_DATA_DIR"
  exit 1
fi

# 检查MAMP数据库是否存在
if [ ! -d "$MAMP_DATA_DIR/$DB_NAME" ]; then
  log "错误: 数据库'$DB_NAME'在MAMP中不存在。请检查路径: $MAMP_DATA_DIR/$DB_NAME"
  exit 1
fi

# 停止任何已存在的同名Docker容器
log "检查是否有同名Docker容器..."
if docker ps -a | grep -q $DOCKER_NAME; then
  log "发现同名容器，正在停止并移除..."
  docker stop $DOCKER_NAME &> /dev/null
  docker rm $DOCKER_NAME &> /dev/null
fi

# 创建临时数据目录
log "创建临时数据目录..."
rm -rf "$TEMP_DIR"
mkdir -p "$TEMP_DIR"

# 复制MAMP数据库到临时目录
log "复制MAMP数据库到临时目录..."
cp -R "$MAMP_DATA_DIR/$DB_NAME" "$TEMP_DIR/"

# 调整临时目录权限
log "调整临时目录权限..."
chmod -R 755 "$TEMP_DIR"

# 启动一个纯净的MySQL 5.7 Docker容器
log "启动MySQL 5.7 Docker容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD \
  -v "$SCRIPT_DIR":/backup \
  mysql:5.7 || {
  log "错误: 无法启动Docker容器"
  exit 1
}

# 等待MySQL容器启动
log "等待MySQL容器启动..."
sleep 15

# 检查容器是否正常运行
if ! docker ps | grep -q $DOCKER_NAME; then
  log "错误: Docker容器未正常运行。查看日志:"
  docker logs $DOCKER_NAME
  exit 1
fi

# 创建空的数据库
log "在Docker容器中创建空的数据库..."
docker exec $DOCKER_NAME mysql -u root -p$MYSQL_ROOT_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;" || {
  log "错误: 无法创建数据库"
  docker stop $DOCKER_NAME
  docker rm $DOCKER_NAME
  exit 1
}

# 获取表结构信息
log "分析数据库结构..."
mkdir -p "$SCRIPT_DIR/structure"

find "$TEMP_DIR/$DB_NAME" -name "*.frm" | while read frm_file; do
  table_name=$(basename "$frm_file" .frm)
  log "发现表: $table_name"
  echo "$table_name" >> "$SCRIPT_DIR/tables.txt"
done

# 生成创建表的SQL
log "生成表结构SQL..."
echo "-- 表结构导出脚本" > "$SCRIPT_DIR/${DB_NAME}_structure.sql"
echo "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
echo "USE $DB_NAME;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"

# 启动MySQL客户端工具从Docker容器中获取表结构
log "从Docker容器中获取表结构..."
tables_count=$(wc -l < "$SCRIPT_DIR/tables.txt")
log "发现 $tables_count 个表"

# 使用 mysqldump 导出数据库结构
log "使用mysqldump导出数据库结构和数据..."
docker exec $DOCKER_NAME mysqldump -u root -p$MYSQL_ROOT_PASSWORD --no-data $DB_NAME > "$SCRIPT_DIR/${DB_NAME}_schema.sql" 2>/dev/null || {
  log "警告: 无法导出数据库结构，可能是空数据库"
}

# 从远程MAMP迁移表
log "从MAMP导入表数据到Docker容器..."
find "$TEMP_DIR/$DB_NAME" -name "*.frm" | while read frm_file; do
  table_name=$(basename "$frm_file" .frm)
  log "处理表: $table_name"
  
  # 复制表文件到Docker容器
  docker cp "$TEMP_DIR/$DB_NAME/$table_name.frm" "$DOCKER_NAME:/var/lib/mysql/$DB_NAME/"
  
  # 如果存在MYD和MYI文件（MyISAM表），也复制它们
  if [ -f "$TEMP_DIR/$DB_NAME/$table_name.MYD" ]; then
    docker cp "$TEMP_DIR/$DB_NAME/$table_name.MYD" "$DOCKER_NAME:/var/lib/mysql/$DB_NAME/"
    docker cp "$TEMP_DIR/$DB_NAME/$table_name.MYI" "$DOCKER_NAME:/var/lib/mysql/$DB_NAME/"
  fi
  
  # 如果存在ibd文件（InnoDB表），也复制它
  if [ -f "$TEMP_DIR/$DB_NAME/$table_name.ibd" ]; then
    docker cp "$TEMP_DIR/$DB_NAME/$table_name.ibd" "$DOCKER_NAME:/var/lib/mysql/$DB_NAME/"
  fi
done

# 在Docker容器中调整权限
log "调整Docker容器中的文件权限..."
docker exec $DOCKER_NAME bash -c "chown -R mysql:mysql /var/lib/mysql/$DB_NAME"

# 重启Docker中的MySQL
log "重启Docker容器中的MySQL..."
docker exec $DOCKER_NAME bash -c "service mysql restart"
sleep 5

# 导出完整数据库
log "导出完整数据库..."
docker exec $DOCKER_NAME mysqldump -u root -p$MYSQL_ROOT_PASSWORD $DB_NAME > "$SCRIPT_DIR/${DB_NAME}_dump.sql" 2>/dev/null || {
  log "警告: 无法导出完整数据库，尝试使用其他方法..."
  
  # 执行MySQL文件修复
  log "尝试修复数据库..."
  docker exec $DOCKER_NAME bash -c "mysqlcheck -u root -p$MYSQL_ROOT_PASSWORD --repair --all-databases"
  
  # 再次尝试导出
  docker exec $DOCKER_NAME mysqldump -u root -p$MYSQL_ROOT_PASSWORD $DB_NAME > "$SCRIPT_DIR/${DB_NAME}_dump.sql" 2>/dev/null || {
    log "错误: 无法导出数据，可能需要手动检查数据库状态"
  }
}

# 清理Docker环境
log "停止并移除Docker容器..."
docker stop $DOCKER_NAME
docker rm $DOCKER_NAME

# 检查导出文件是否存在且有效
if [ -s "$SCRIPT_DIR/${DB_NAME}_dump.sql" ]; then
  log "数据库导出成功: $SCRIPT_DIR/${DB_NAME}_dump.sql"
else
  log "警告: 导出的SQL文件为空或不存在，但已尽力尝试"
fi

# 清理临时文件
log "清理临时文件..."
rm -rf "$TEMP_DIR"

# 提示用户导入数据库
log "接下来，请按照以下步骤将数据导入到MySQL 8.0:"
echo "--------------------------------------------------------"
echo "1. 确保MySQL 8.0已启动:"
echo "   sudo /usr/local/mysql-8.0.41-macos15-x86_64/support-files/mysql.server start"
echo ""
echo "2. 创建新数据库:"
echo "   mysql -u root -p -e \"CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;\""
echo ""
echo "3. 导入数据:"
echo "   mysql -u root -p $DB_NAME < \"$SCRIPT_DIR/${DB_NAME}_dump.sql\""
echo "--------------------------------------------------------"

log "加强版迁移脚本执行完成"
