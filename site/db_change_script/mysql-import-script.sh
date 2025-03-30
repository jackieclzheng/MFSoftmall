#!/bin/bash

# MySQL数据导入脚本
# 将导出的数据导入到 MySQL 8.0
# 作者: Claude
# 创建日期: 2025-03-30

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
BACKUP_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/import_$(date '+%Y%m%d').log"
}

log "开始数据库导入流程"

# 检查导出的SQL文件是否存在
if [ ! -s "$BACKUP_DIR/${DB_NAME}_dump.sql" ]; then
  log "错误: 导出的SQL文件不存在或为空: $BACKUP_DIR/${DB_NAME}_dump.sql"
  log "请先运行导出脚本"
  exit 1
fi

# 确保MySQL 8.0已启动
log "检查MySQL 8.0服务..."
if ! pgrep -x "mysqld" > /dev/null; then
  log "MySQL 8.0未运行，尝试启动..."
  sudo $MYSQL8_PATH/support-files/mysql.server start || {
    log "错误: 无法启动MySQL 8.0服务"
    exit 1
  }
  
  # 等待服务启动
  log "等待MySQL服务启动..."
  sleep 5
fi

# 询问MySQL 8.0的root密码
echo "请输入MySQL 8.0的root密码:"
read -s MYSQL8_PASSWORD
echo ""

# 测试连接
log "测试MySQL 8.0连接..."
if ! $MYSQL8_PATH/bin/mysql -u root -p$MYSQL8_PASSWORD -e "SELECT 1;" &> /dev/null; then
  log "错误: 无法连接到MySQL 8.0，请检查密码"
  exit 1
fi

# 创建新数据库
log "创建数据库: $DB_NAME (如果不存在)..."
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL8_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;" || {
  log "错误: 无法创建数据库"
  exit 1
}

# 导入数据
log "导入数据到数据库: $DB_NAME..."
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL8_PASSWORD $DB_NAME < "$BACKUP_DIR/${DB_NAME}_dump.sql" || {
  log "错误: 导入数据失败"
  exit 1
}

log "检查导入是否成功..."
TABLES_COUNT=$($MYSQL8_PATH/bin/mysql -u root -p$MYSQL8_PASSWORD -e "USE $DB_NAME; SHOW TABLES;" | wc -l)
TABLES_COUNT=$((TABLES_COUNT - 1)) # 减去标题行

if [ $TABLES_COUNT -gt 0 ]; then
  log "成功导入数据库! 共计$TABLES_COUNT个表"
  log "数据库 $DB_NAME 已成功导入到MySQL 8.0"
else
  log "警告: 导入似乎成功，但未检测到任何表"
fi

log "MySQL 8.0数据库导入流程完成"
echo "---------------------------------------------"
echo "MySQL 8.0数据库导入流程完成"
echo "数据库名称: $DB_NAME"
echo "表数量: $TABLES_COUNT"
echo "---------------------------------------------"
