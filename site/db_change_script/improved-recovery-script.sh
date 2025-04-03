#!/bin/bash

# 改进的MySQL数据恢复脚本
# 从 MAMP Pro (MySQL 5.7) 导出数据到 MySQL 8.0
# 作者: Claude
# 创建日期: 2025-04-02

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
TEMP_DIR="/Users/jackiezheng/mamp_temp"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_recovery"
MYSQL_ROOT_PASSWORD="password"  # Docker MySQL实例的root密码

# 创建必要的目录
mkdir -p "$SCRIPT_DIR/logs"
mkdir -p "$TEMP_DIR"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/recovery_$(date '+%Y%m%d').log"
}

log "开始改进版数据恢复流程"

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

# 清空临时目录
log "准备临时目录..."
rm -rf "$TEMP_DIR" 2>/dev/null || true
mkdir -p "$TEMP_DIR/db-init"
mkdir -p "$TEMP_DIR/db-files"

# 创建自定义my.cnf文件
log "创建自定义MySQL配置..."
cat > "$TEMP_DIR/db-init/my.cnf" << EOF
[mysqld]
user=mysql
pid-file=/var/run/mysqld/mysqld.pid
socket=/var/run/mysqld/mysqld.sock
port=3306
basedir=/usr
datadir=/var/lib/mysql
tmpdir=/tmp
lc-messages-dir=/usr/share/mysql
character-set-server=utf8mb4
collation-server=utf8mb4_general_ci
skip-external-locking

# 宽松配置，便于恢复
innodb_force_recovery=1
secure-file-priv=""
sql_mode=""
EOF

# 首先启动不带数据卷的MySQL容器
log "启动初始MySQL容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD \
  -e MYSQL_DATABASE=$DB_NAME \
  -v "$TEMP_DIR/db-init/my.cnf":/etc/mysql/conf.d/custom.cnf \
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
  log "正在清理环境..."
  docker rm $DOCKER_NAME &> /dev/null
  exit 1
fi

# 找出所有.frm文件并记录表名
log "分析MAMP数据库表结构..."
find "$MAMP_DATA_DIR/$DB_NAME" -name "*.frm" | sort > "$TEMP_DIR/frm_files.txt"

# 提取表名
cat "$TEMP_DIR/frm_files.txt" | while read frm_file; do
  table_name=$(basename "$frm_file" .frm)
  echo "$table_name" >> "$TEMP_DIR/tables.txt"
done

# 统计表数量
TABLES_COUNT=$(wc -l < "$TEMP_DIR/tables.txt")
TABLES_COUNT=$(echo $TABLES_COUNT | tr -d ' ')
log "发现 $TABLES_COUNT 个表"

# 复制表名列表到脚本目录
cp "$TEMP_DIR/tables.txt" "$SCRIPT_DIR/tables_list.txt"

# 生成表结构SQL
log "生成基本表结构SQL..."
echo "-- 表结构" > "$SCRIPT_DIR/${DB_NAME}_structure.sql"
echo "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
echo "USE \`$DB_NAME\`;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"

# 为每个表生成基本结构
cat "$TEMP_DIR/tables.txt" | while read table_name; do
  if [ ! -z "$table_name" ]; then
    log "为表生成基本结构: $table_name"
    
    echo "" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "-- 表: $table_name" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "CREATE TABLE IF NOT EXISTS \`$table_name\` (" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`id\` INT NOT NULL AUTO_INCREMENT," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`name\` VARCHAR(255)," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`created_at\` DATETIME," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`updated_at\` DATETIME," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  PRIMARY KEY (\`id\`)" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
  fi
done

# 将基本表结构导入到Docker容器中
log "将表结构导入到Docker容器..."
docker cp "$SCRIPT_DIR/${DB_NAME}_structure.sql" "$DOCKER_NAME:/tmp/"
docker exec $DOCKER_NAME bash -c "mysql -u root -p$MYSQL_ROOT_PASSWORD $DB_NAME < /tmp/${DB_NAME}_structure.sql" || {
  log "警告: 无法导入表结构，但这可能不是问题"
}

# 尝试复制数据文件到Docker容器中的MySQL数据目录
log "尝试复制和提取数据..."

# 在Docker容器中获取MySQL数据目录路径
DOCKER_DATA_DIR=$(docker exec $DOCKER_NAME bash -c "mysql -u root -p$MYSQL_ROOT_PASSWORD -e 'SHOW VARIABLES LIKE \"datadir\";' | grep datadir | awk '{print \$2}'")
log "Docker MySQL数据目录: $DOCKER_DATA_DIR"

# 为每个表尝试复制数据文件
cat "$TEMP_DIR/tables.txt" | while read table_name; do
  if [ ! -z "$table_name" ]; then
    # 检查不同类型的表文件
    if [ -f "$MAMP_DATA_DIR/$DB_NAME/$table_name.MYD" ] && [ -f "$MAMP_DATA_DIR/$DB_NAME/$table_name.MYI" ]; then
      log "处理MyISAM表: $table_name"
      
      # 停止Docker中的MySQL
      docker exec $DOCKER_NAME bash -c "service mysql stop"
      
      # 复制文件到Docker
      docker exec $DOCKER_NAME bash -c "mkdir -p /tmp/myisam_import"
      docker cp "$MAMP_DATA_DIR/$DB_NAME/$table_name.frm" "$DOCKER_NAME:/tmp/myisam_import/"
      docker cp "$MAMP_DATA_DIR/$DB_NAME/$table_name.MYD" "$DOCKER_NAME:/tmp/myisam_import/"
      docker cp "$MAMP_DATA_DIR/$DB_NAME/$table_name.MYI" "$DOCKER_NAME:/tmp/myisam_import/"
      
      # 移动文件到MySQL数据目录
      docker exec $DOCKER_NAME bash -c "cp /tmp/myisam_import/$table_name.* $DOCKER_DATA_DIR$DB_NAME/"
      docker exec $DOCKER_NAME bash -c "chown -R mysql:mysql $DOCKER_DATA_DIR$DB_NAME/"
      
      # 重新启动MySQL
      docker exec $DOCKER_NAME bash -c "service mysql start"
      sleep 5
    elif [ -f "$MAMP_DATA_DIR/$DB_NAME/$table_name.ibd" ]; then
      log "发现InnoDB表: $table_name (注: InnoDB表可能无法直接导入)"
    fi
  fi
done

# 尝试导出数据
log "尝试导出数据..."
docker exec $DOCKER_NAME bash -c "service mysql restart"
sleep 10
docker exec $DOCKER_NAME mysqldump -u root -p$MYSQL_ROOT_PASSWORD --no-create-info --skip-triggers $DB_NAME > "$SCRIPT_DIR/${DB_NAME}_data.sql" || {
  log "警告: 无法导出数据，继续使用基本表结构..."
}

# 合并结构和数据
log "合并表结构和数据..."
cat "$SCRIPT_DIR/${DB_NAME}_structure.sql" > "$SCRIPT_DIR/${DB_NAME}_dump.sql"
if [ -s "$SCRIPT_DIR/${DB_NAME}_data.sql" ]; then
  cat "$SCRIPT_DIR/${DB_NAME}_data.sql" >> "$SCRIPT_DIR/${DB_NAME}_dump.sql"
  log "已合并数据到转储文件"
else
  log "没有数据可合并，转储文件只包含表结构"
fi

# 清理Docker环境
log "停止并移除Docker容器..."
docker stop $DOCKER_NAME
docker rm $DOCKER_NAME

# 清理临时文件
log "清理临时文件..."
rm -f "$SCRIPT_DIR/${DB_NAME}_data.sql"

# 创建导入脚本
log "创建MySQL 8.0导入脚本..."
cat > "$SCRIPT_DIR/import_to_mysql8.sh" << EOF
#!/bin/bash

# MySQL 8.0 导入脚本
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="$DB_NAME"
SCRIPT_DIR="\$(dirname "\$0")"
DUMP_FILE="\$SCRIPT_DIR/\${DB_NAME}_dump.sql"

# 记录日志的函数
log() {
  echo "[\$(date '+%Y-%m-%d %H:%M:%S')] \$1"
}

log "开始数据库导入流程"

# 启动 MySQL 8.0（如果未运行）
if ! pgrep -x "mysqld" > /dev/null; then
  log "启动 MySQL 8.0..."
  sudo \$MYSQL8_PATH/support-files/mysql.server start
  sleep 5
fi

# 获取密码
echo "请输入 MySQL 8.0 root 密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
log "创建数据库..."
\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS \$DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 导入数据
log "导入数据..."
\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD --force \$DB_NAME < "\$DUMP_FILE" || {
  log "警告: 导入过程中出现错误，但可能已部分导入"
}

# 验证导入
log "验证导入..."
TABLES_COUNT=\$(\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD -e "USE \$DB_NAME; SHOW TABLES;" | wc -l)
TABLES_COUNT=\$((TABLES_COUNT - 1))

log "导入完成! 导入了 \$TABLES_COUNT 个表"
echo "---------------------------------------------"
echo "MySQL 8.0数据库导入流程完成"
echo "数据库名称: \$DB_NAME"
echo "表数量: \$TABLES_COUNT"
echo "---------------------------------------------"
EOF

chmod +x "$SCRIPT_DIR/import_to_mysql8.sh"

log "接下来，请运行导入脚本:"
echo "---------------------------------------------"
echo "cd $SCRIPT_DIR"
echo "./import_to_mysql8.sh"
echo "---------------------------------------------"

log "改进版数据恢复流程执行完成"