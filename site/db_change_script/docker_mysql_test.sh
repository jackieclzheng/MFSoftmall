#!/bin/bash

# 改进版Docker MySQL数据恢复脚本
# 作者: Claude
# 创建日期: 2025-04-07

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_test"
MYSQL_ROOT_PASSWORD="password"  # Docker MySQL实例的root密码
DOCKER_PORT="3307"  # 使用不同的端口

# 创建必要的目录
mkdir -p "$SCRIPT_DIR/logs"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/docker_test_$(date '+%Y%m%d').log"
}

log "开始改进版Docker MySQL测试流程"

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

# 创建一个临时目录用于保存文件
TEMP_DIR="/tmp/mamppro_files"
log "创建临时目录: $TEMP_DIR"
rm -rf "$TEMP_DIR" 2>/dev/null
mkdir -p "$TEMP_DIR"

# 复制MAMP数据文件到临时目录
log "复制MAMP数据文件到临时目录..."
cp -R "$MAMP_DATA_DIR/$DB_NAME/"* "$TEMP_DIR/"
chmod -R 777 "$TEMP_DIR"

# 创建一个MySQL 5.7容器并初始化
log "创建MySQL 5.7容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD \
  -e MYSQL_DATABASE=$DB_NAME \
  -v "$TEMP_DIR:/docker-entrypoint-initdb.d/db_files" \
  -p $DOCKER_PORT:3306 \
  mysql:5.7 || {
  log "错误: 无法启动Docker容器"
  exit 1
}

# 等待MySQL容器启动
log "等待MySQL容器启动..."
sleep 20

# 检查容器是否正常运行
if ! docker ps | grep -q $DOCKER_NAME; then
  log "错误: Docker容器未正常运行。查看日志:"
  docker logs $DOCKER_NAME
  log "正在清理环境..."
  docker rm $DOCKER_NAME &> /dev/null
  exit 1
fi

# 获取容器中MySQL数据目录的路径
log "获取MySQL数据目录路径..."
DOCKER_MYSQL_DATA_DIR=$(docker exec $DOCKER_NAME bash -c "mysql -u root -p$MYSQL_ROOT_PASSWORD -e \"SHOW VARIABLES LIKE 'datadir';\" | grep datadir | awk '{print \$2}'")
log "Docker MySQL数据目录: $DOCKER_MYSQL_DATA_DIR"

# 停止容器中的MySQL服务
log "停止容器中的MySQL服务..."
docker exec $DOCKER_NAME bash -c "service mysql stop"
sleep 5

# 确保目标数据库目录存在
log "确保目标数据库目录存在..."
docker exec $DOCKER_NAME bash -c "mkdir -p ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}"

# 复制数据文件到Docker容器的数据库目录
log "复制数据文件到Docker容器..."

# 创建一个脚本来处理文件复制
cat > "$TEMP_DIR/copy_files.sh" << EOF
#!/bin/bash
cd /docker-entrypoint-initdb.d/db_files/
shopt -s nullglob
for file in *; do
  cp -f "\$file" "${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/"
done
chown -R mysql:mysql ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/
chmod -R 660 ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/
chmod 700 ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/
ls -la ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/ > /docker-entrypoint-initdb.d/db_files/file_list.txt
EOF

# 设置脚本权限并执行
log "在容器中执行文件复制..."
docker cp "$TEMP_DIR/copy_files.sh" "$DOCKER_NAME:/tmp/copy_files.sh"
docker exec $DOCKER_NAME bash -c "chmod +x /tmp/copy_files.sh && /tmp/copy_files.sh"

# 复制文件列表到本地
docker cp "$DOCKER_NAME:/docker-entrypoint-initdb.d/db_files/file_list.txt" "$SCRIPT_DIR/logs/copied_files.log"
log "复制的文件列表已保存到: $SCRIPT_DIR/logs/copied_files.log"

# 尝试启动MySQL服务
log "尝试启动MySQL服务..."
docker exec $DOCKER_NAME bash -c "service mysql start"
sleep 15

# 检查MySQL是否成功启动
if ! docker exec $DOCKER_NAME bash -c "mysqladmin -u root -p$MYSQL_ROOT_PASSWORD ping" &> /dev/null; then
  log "错误: MySQL服务无法启动，查看MySQL错误日志..."
  docker exec $DOCKER_NAME bash -c "cat /var/log/mysql/error.log 2>/dev/null || cat ${DOCKER_MYSQL_DATA_DIR}*.err" | tail -n 50 > "$SCRIPT_DIR/logs/mysql_error.log"
  log "MySQL错误日志已保存到: $SCRIPT_DIR/logs/mysql_error.log"
else
  log "MySQL服务成功启动!"
  
  # 尝试列出数据库中的表
  log "尝试列出数据库中的表..."
  docker exec $DOCKER_NAME bash -c "mysql -u root -p$MYSQL_ROOT_PASSWORD -e 'USE $DB_NAME; SHOW TABLES;'" > "$SCRIPT_DIR/logs/tables_list.log" 2>/dev/null
  
  # 统计表的数量
  TABLE_COUNT=$(grep -v "Tables_in" "$SCRIPT_DIR/logs/tables_list.log" | grep -v "^$" | wc -l)
  log "发现 $TABLE_COUNT 个表"
  
  # 尝试导出数据库
  log "尝试导出数据库..."
  docker exec $DOCKER_NAME bash -c "mysqldump -u root -p$MYSQL_ROOT_PASSWORD --add-drop-table --skip-lock-tables $DB_NAME > /tmp/${DB_NAME}_dump.sql"
  docker cp "$DOCKER_NAME:/tmp/${DB_NAME}_dump.sql" "$SCRIPT_DIR/${DB_NAME}_dump.sql"
  
  # 检查导出文件
  if [ -s "$SCRIPT_DIR/${DB_NAME}_dump.sql" ]; then
    DUMP_SIZE=$(du -h "$SCRIPT_DIR/${DB_NAME}_dump.sql" | awk '{print $1}')
    log "数据库导出成功！文件大小: $DUMP_SIZE, 保存在: $SCRIPT_DIR/${DB_NAME}_dump.sql"
    
    # 创建一个简单的导入脚本
    cat > "$SCRIPT_DIR/import_to_mysql8.sh" << EOF
#!/bin/bash

# MySQL 8.0 导入脚本
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="$DB_NAME"
DUMP_FILE="$SCRIPT_DIR/${DB_NAME}_dump.sql"

# 启动 MySQL 8.0（如果未运行）
if ! pgrep -x "mysqld" > /dev/null; then
  echo "启动 MySQL 8.0..."
  sudo \$MYSQL8_PATH/support-files/mysql.server start
  sleep 5
fi

# 获取密码
echo "请输入 MySQL 8.0 root 密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
echo "创建数据库..."
\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS \$DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 导入数据
echo "导入数据..."
\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD --force \$DB_NAME < "\$DUMP_FILE"

# 验证导入
echo "验证导入..."
TABLE_COUNT=\$(\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD -e "USE \$DB_NAME; SHOW TABLES;" | wc -l)
TABLE_COUNT=\$((TABLE_COUNT - 1))

echo "导入完成! 导入了 \$TABLE_COUNT 个表"
echo "数据库名称: \$DB_NAME"
EOF

    chmod +x "$SCRIPT_DIR/import_to_mysql8.sh"
    log "已创建导入脚本: $SCRIPT_DIR/import_to_mysql8.sh"
  else
    log "警告: 导出文件为空或不存在"
  fi
fi

log "保持Docker容器运行以供检查..."
log "你可以使用以下命令连接到数据库:"
echo "docker exec -it $DOCKER_NAME mysql -u root -p$MYSQL_ROOT_PASSWORD"
echo ""
log "完成后，请使用以下命令清理Docker容器:"
echo "docker stop $DOCKER_NAME"
echo "docker rm $DOCKER_NAME"
echo "rm -rf $TEMP_DIR"

log "Docker MySQL测试流程执行完成"