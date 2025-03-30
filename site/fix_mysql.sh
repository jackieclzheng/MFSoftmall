#!/bin/bash

# 必须以 root 权限运行
if [ "$(id -u)" != "0" ]; then
  echo "此脚本需要 sudo 权限运行" 
  exit 1
fi

# 停止所有 MySQL 进程
echo "停止所有 MySQL 进程..."
killall -9 mysqld 2>/dev/null || true
sleep 3

# 备份当前数据目录
echo "备份当前数据目录..."
DATE=$(date +"%Y%m%d_%H%M%S")
mv /usr/local/mysql/data /usr/local/mysql/data_backup_$DATE

# 创建新的数据目录
echo "创建新的数据目录..."
mkdir -p /usr/local/mysql/data
chown -R _mysql:_mysql /usr/local/mysql/data
chmod -R 750 /usr/local/mysql/data

# 初始化新的 MySQL
echo "初始化新的 MySQL 数据目录..."
/usr/local/mysql/bin/mysqld --initialize-insecure --user=_mysql

# 启动 MySQL
echo "启动 MySQL 服务..."
/usr/local/mysql/support-files/mysql.server start
sleep 5

# 检查 MySQL 是否已启动
if ! pgrep -x "mysqld" > /dev/null; then
  echo "错误: MySQL 未能启动。请检查日志文件。"
  exit 1
fi

# 设置 root 密码
echo "设置 root 密码..."
/usr/local/mysql/bin/mysql -u root --skip-password -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'YourNewPassword'; FLUSH PRIVILEGES;"

echo "MySQL 已成功重置并启动！"
echo "1. 现在你可以使用 root 用户和你设置的新密码登录"
echo "2. 登录后，创建 'mamppro' 数据库"
echo "3. 通过导入 SQL 转储文件恢复数据"
echo ""
echo "如需从备份的 MAMP Pro 创建 SQL 转储，请运行:"
echo "/Applications/MAMP/Library/bin/mysqldump -u root -p --databases mamppro > ~/Desktop/mamppro_dump.sql"

# 创建 mamppro 数据库
echo "创建 mamppro 数据库..."
/usr/local/mysql/bin/mysql -u root -p"YourNewPassword" -e "CREATE DATABASE mamppro CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

echo "完成！"