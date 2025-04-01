#!/bin/bash

# MySQL 8.0导入脚本
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"

# 检查MySQL 8.0是否运行
if ! pgrep -x "mysqld" > /dev/null; then
  echo "启动MySQL 8.0..."
  sudo $MYSQL8_PATH/support-files/mysql.server start
  sleep 5
fi

# 获取密码
echo "请输入MySQL 8.0 root密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
echo "创建数据库..."
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS mamppro CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 导入结构
echo "导入表结构..."
if [ -f "/Applications/MAMP/htdocs/mamppro.sql" ]; then
  echo "使用MAMP导出的SQL文件..."
  $MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD mamppro < "/Applications/MAMP/htdocs/mamppro.sql"
elif [ -f "/Users/jackiezheng/mamppro/site/db_change_script/mamppro_structure.sql" ]; then
  echo "使用Docker导出的结构..."
  $MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD mamppro < "/Users/jackiezheng/mamppro/site/db_change_script/mamppro_structure.sql"
else
  echo "使用基本结构..."
  $MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD mamppro < "/Users/jackiezheng/mamppro/site/db_change_script/create_tables.sql"
fi

echo "导入完成!"
