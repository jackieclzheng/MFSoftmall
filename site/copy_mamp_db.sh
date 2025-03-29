#!/bin/bash

# 需要以管理员权限运行此脚本
if [ "$(id -u)" != "0" ]; then
   echo "此脚本需要 sudo 权限运行" 
   exit 1
fi

# 源目录和目标目录
SOURCE_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57/mamppro"
TARGET_DIR="/usr/local/mysql/data/mamppro"

# 停止 MySQL 服务
echo "停止 MySQL 服务..."
sudo launchctl unload -F /Library/LaunchDaemons/com.mysql.mysql.plist 2>/dev/null
sudo killall mysqld 2>/dev/null
sleep 3

# 创建目标目录（如果不存在）
echo "创建目标目录..."
mkdir -p "$TARGET_DIR"

# 复制所有文件
echo "复制数据文件..."
cp -R "$SOURCE_DIR"/* "$TARGET_DIR"/

# 调整文件所有权和权限
echo "设置文件权限..."
chown -R _mysql:_mysql "$TARGET_DIR"
chmod -R 660 "$TARGET_DIR"
chmod 700 "$TARGET_DIR"

# 启动 MySQL 服务
echo "启动 MySQL 服务..."
sudo launchctl load -F /Library/LaunchDaemons/com.mysql.mysql.plist 2>/dev/null

# 等待 MySQL 启动
echo "等待 MySQL 启动..."
sleep 5

# 更新 MySQL 数据库信息
echo "更新 MySQL 数据库信息..."
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS mamppro; FLUSH TABLES; FLUSH PRIVILEGES;"

echo "完成! 请检查数据库 'mamppro' 是否已成功导入。"
echo "可以通过运行以下命令检查表: mysql -u root -p -e 'SHOW TABLES FROM mamppro;'"