#!/bin/bash

# MySQL数据迁移脚本
# 从 MAMP Pro (MySQL 5.7) 迁移到 MySQL 8.0
# 作者: Claude
# 创建日期: 2025-03-30

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
BACKUP_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
MYSQL8_DATA_DIR="/usr/local/mysql-8.0.41-macos15-x86_64/data"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_migration"
MYSQL_ROOT_PASSWORD="password"  # Docker MySQL实例的root密码

# 创建必要的目录
mkdir -p "$BACKUP_DIR"
mkdir -p "$SCRIPT_DIR/logs"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/migration_$(date '+%Y%m%d').log"
}

log "开始数据库迁移流程"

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

# 调整MAMP数据目录权限（临时）
log "调整MAMP数据目录权限以便Docker访问..."
sudo chmod -R 755 "$MAMP_DATA_DIR" || {
  log "错误: 无法修改MAMP数据目录权限。请使用管理员权限运行此脚本"
  exit 1
}

# 启动MySQL 5.7 Docker容器
log "启动MySQL 5.7 Docker容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD \
  -v "$MAMP_DATA_DIR":/var/lib/mysql \
  -v "/Users/jackiezheng/mamppro/site/db_change_script":/backup \
  mysql:5.7 || {
  log "错误: 无法启动Docker容器"
  exit 1
}

# 等待MySQL容器启动
log "等待MySQL容器启动..."
sleep 10

# 检查容器是否正常运行
if ! docker ps | grep -q $DOCKER_NAME; then
  log "错误: Docker容器未正常运行。查看日志:"
  docker logs $DOCKER_NAME
  log "正在清理环境..."
  docker rm $DOCKER_NAME &> /dev/null
  sudo chmod -R 700 "$MAMP_DATA_DIR" # 恢复原始权限
  exit 1
fi

# 检查是否能访问数据库
log "检查数据库连接..."
if ! docker exec $DOCKER_NAME mysql -u root -p$MYSQL_ROOT_PASSWORD -e "SHOW DATABASES;" | grep -q $DB_NAME; then
  log "警告: 无法在Docker容器中找到数据库'$DB_NAME'"
  log "尝试列出所有可用数据库:"
  docker exec $DOCKER_NAME mysql -u root -p$MYSQL_ROOT_PASSWORD -e "SHOW DATABASES;"
  
  # 如果找不到数据库，尝试MAMP的默认用户名和密码
  log "尝试使用MAMP默认用户名root密码root..."
  if docker exec $DOCKER_NAME mysql -u root -proot -e "SHOW DATABASES;" | grep -q $DB_NAME; then
    MYSQL_ROOT_PASSWORD="root"
    log "成功使用MAMP默认密码连接"
  else
    log "错误: 无法在Docker容器中找到或访问数据库'$DB_NAME'"
    log "正在清理环境..."
    docker stop $DOCKER_NAME
    docker rm $DOCKER_NAME
    sudo chmod -R 700 "$MAMP_DATA_DIR" # 恢复原始权限
    exit 1
  fi
fi

# 导出数据库
log "导出数据库'$DB_NAME'到SQL文件..."
docker exec $DOCKER_NAME mysqldump -u root -p$MYSQL_ROOT_PASSWORD --databases $DB_NAME > "$BACKUP_DIR/${DB_NAME}_dump.sql" || {
  log "错误: 导出数据库失败"
  log "正在清理环境..."
  docker stop $DOCKER_NAME
  docker rm $DOCKER_NAME
  sudo chmod -R 700 "$MAMP_DATA_DIR" # 恢复原始权限
  exit 1
}

# 清理Docker环境
log "停止并移除Docker容器..."
docker stop $DOCKER_NAME
docker rm $DOCKER_NAME

# 恢复MAMP数据目录权限
log "恢复MAMP数据目录权限..."
sudo chmod -R 700 "$MAMP_DATA_DIR"

# 检查导出文件是否存在且有效
if [ ! -s "$BACKUP_DIR/${DB_NAME}_dump.sql" ]; then
  log "错误: 导出的SQL文件为空或不存在"
  exit 1
fi

log "数据库导出成功: $BACKUP_DIR/${DB_NAME}_dump.sql"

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
echo "   mysql -u root -p $DB_NAME < \"$BACKUP_DIR/${DB_NAME}_dump.sql\""
echo "--------------------------------------------------------"

log "迁移脚本执行完成"
