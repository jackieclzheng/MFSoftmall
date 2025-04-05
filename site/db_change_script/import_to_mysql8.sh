#!/bin/bash

# MySQL 8.0 导入脚本
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"
SCRIPT_DIR="$(dirname "$0")"
DUMP_FILE="$SCRIPT_DIR/${DB_NAME}_dump.sql"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1"
}

log "开始数据库导入流程"

# 启动 MySQL 8.0（如果未运行）
if ! pgrep -x "mysqld" > /dev/null; then
  log "启动 MySQL 8.0..."
  sudo $MYSQL8_PATH/support-files/mysql.server start
  sleep 5
fi

# 获取密码
echo "请输入 MySQL 8.0 root 密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
log "创建数据库..."
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 导入数据
log "导入数据..."
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD --force $DB_NAME < "$DUMP_FILE" || {
  log "警告: 导入过程中出现错误，但可能已部分导入"
}

# 验证导入
log "验证导入..."
TABLES_COUNT=$($MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "USE $DB_NAME; SHOW TABLES;" | wc -l)
TABLES_COUNT=$((TABLES_COUNT - 1))

log "导入完成! 导入了 $TABLES_COUNT 个表"
echo "---------------------------------------------"
echo "MySQL 8.0数据库导入流程完成"
echo "数据库名称: $DB_NAME"
echo "表数量: $TABLES_COUNT"
echo "---------------------------------------------"
