#!/bin/bash

# 将MAMP Pro数据文件复制到Docker MySQL的尝试脚本
# 作者: Claude
# 创建日期: 2025-04-04

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_test"
MYSQL_ROOT_PASSWORD="password"  # Docker MySQL实例的root密码

# 创建必要的目录
mkdir -p "$SCRIPT_DIR/logs"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/docker_test_$(date '+%Y%m%d').log"
}

log "开始Docker MySQL测试流程"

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

# 创建一个MySQL 5.7容器并初始化
log "创建MySQL 5.7容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD \
  -e MYSQL_DATABASE=$DB_NAME \
  -p 3306:3306 \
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

# 获取容器中MySQL数据目录的路径
log "获取MySQL数据目录路径..."
DOCKER_MYSQL_DATA_DIR=$(docker exec $DOCKER_NAME bash -c "mysql -u root -p$MYSQL_ROOT_PASSWORD -e \"SHOW VARIABLES LIKE 'datadir';\" | grep datadir | awk '{print \$2}'")
log "Docker MySQL数据目录: $DOCKER_MYSQL_DATA_DIR"

# 停止容器中的MySQL服务
log "停止容器中的MySQL服务..."
docker exec $DOCKER_NAME bash -c "service mysql stop"
sleep 5

# 复制MAMP数据库文件到Docker容器
log "复制MAMP数据库文件到Docker容器..."
docker exec $DOCKER_NAME bash -c "rm -rf ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/*"
find "$MAMP_DATA_DIR/$DB_NAME" -type f | while read file; do
  filename=$(basename "$file")
  log "复制文件: $filename"
  docker cp "$file" "$DOCKER_NAME:${DOCKER_MYSQL_DATA_DIR}${DB_NAME}/$filename"
done

# 设置正确的文件权限
log "设置文件权限..."
docker exec $DOCKER_NAME bash -c "chown -R mysql:mysql ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}"
docker exec $DOCKER_NAME bash -c "chmod -R 660 ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}"
docker exec $DOCKER_NAME bash -c "chmod 700 ${DOCKER_MYSQL_DATA_DIR}${DB_NAME}"

# 尝试启动MySQL服务
log "尝试启动MySQL服务..."
docker exec $DOCKER_NAME bash -c "service mysql start"
sleep 10

# 检查MySQL是否成功启动
if ! docker exec $DOCKER_NAME bash -c "mysqladmin -u root -p$MYSQL_ROOT_PASSWORD ping" &> /dev/null; then
  log "错误: MySQL服务无法启动，查看MySQL错误日志..."
  docker exec $DOCKER_NAME bash -c "cat /var/log/mysql/error.log" | tail -n 30 > "$SCRIPT_DIR/logs/mysql_error.log"
  log "MySQL错误日志已保存到: $SCRIPT_DIR/logs/mysql_error.log"
else
  log "MySQL服务成功启动!"
  
  # 尝试导出数据库
  log "尝试导出数据库..."
  docker exec $DOCKER_NAME bash -c "mysqldump -u root -p$MYSQL_ROOT_PASSWORD $DB_NAME > /tmp/${DB_NAME}_dump.sql"
  docker cp "$DOCKER_NAME:/tmp/${DB_NAME}_dump.sql" "$SCRIPT_DIR/${DB_NAME}_dump.sql"
  
  log "导出文件大小:"
  ls -lh "$SCRIPT_DIR/${DB_NAME}_dump.sql"
  
  if [ -s "$SCRIPT_DIR/${DB_NAME}_dump.sql" ]; then
    log "数据库导出成功！文件已保存到: $SCRIPT_DIR/${DB_NAME}_dump.sql"
  else
    log "警告: 导出文件为空或不存在"
  fi
fi

log "保持Docker容器运行以供检查..."
log "你可以使用以下命令手动检查数据库:"
echo "docker exec -it $DOCKER_NAME bash"
echo "mysql -u root -p$MYSQL_ROOT_PASSWORD"

log "完成后，请使用以下命令清理Docker容器:"
echo "docker stop $DOCKER_NAME"
echo "docker rm $DOCKER_NAME"

log "Docker MySQL测试流程执行完成"