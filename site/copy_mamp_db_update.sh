#!/bin/bash

# 需要以管理员权限运行此脚本
if [ "$(id -u)" != "0" ]; then
   echo "此脚本需要 sudo 权限运行" 
   exit 1
fi

# 源目录和目标目录 - 使用确切路径
SOURCE_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57/mamppro"
TARGET_DIR="/usr/local/mysql/data/mamppro"

# 确保源目录存在
if [ ! -d "$SOURCE_DIR" ]; then
   echo "错误: 源目录 '$SOURCE_DIR' 不存在。请确认 MAMP Pro 数据库路径。"
   exit 1
fi

# 检查目标目录
if [ -d "$TARGET_DIR" ]; then
   echo "目标目录 '$TARGET_DIR' 已存在。"
   read -p "要覆盖现有数据库吗? (y/n): " overwrite
   if [ "$overwrite" != "y" ]; then
      echo "操作已取消"
      exit 0
   fi
fi

# 停止 MySQL 服务
echo "停止 MySQL 服务..."
sudo launchctl unload -F /Library/LaunchDaemons/com.mysql.mysql.plist 2>/dev/null || true
sudo killall mysqld 2>/dev/null || true
sleep 3

# 备份现有目标目录（如果存在）
if [ -d "$TARGET_DIR" ]; then
   echo "备份现有目标目录..."
   mv "$TARGET_DIR" "${TARGET_DIR}_backup_$(date +%Y%m%d_%H%M%S)"
fi

# 创建目标目录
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
sudo launchctl load -F /Library/LaunchDaemons/com.mysql.mysql.plist 2>/dev/null || true

# 等待 MySQL 启动
echo "等待 MySQL 启动..."
sleep 10

# 更新 MySQL 数据库信息
echo "更新 MySQL 数据库信息..."
mysql -u root -p -e "FLUSH TABLES; FLUSH PRIVILEGES;" || echo "无法连接到 MySQL，请检查 MySQL 服务是否已启动"

echo "完成! 请检查数据库 'mamppro' 是否已成功导入。"
echo "可以通过运行以下命令检查表: mysql -u root -p -e 'SHOW TABLES FROM mamppro;'"