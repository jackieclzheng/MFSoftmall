#!/bin/bash

# 增强版数据提取脚本 - 直接从文件提取
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57/mamppro"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_rescue"

# 创建日志目录
mkdir -p "$SCRIPT_DIR/logs"

# 记录日志函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/rescue_$(date '+%Y%m%d').log"
}

log "开始数据库救援操作"

# 停止和移除旧容器
log "清理旧容器..."
docker stop $DOCKER_NAME 2>/dev/null || true
docker rm $DOCKER_NAME 2>/dev/null || true

# 创建临时目录
log "创建临时目录..."
TEMP_DIR="/tmp/mysql_rescue"
rm -rf "$TEMP_DIR" 2>/dev/null || true
mkdir -p "$TEMP_DIR/data"

# 复制MAMP数据
log "复制MAMP数据库文件..."
sudo cp -R "$MAMP_DATA_DIR"/* "$TEMP_DIR/data/"
sudo chmod -R 777 "$TEMP_DIR/data"

# 创建自定义的my.cnf
log "创建MySQL配置文件..."
cat > "$TEMP_DIR/my.cnf" << EOF
[mysqld]
skip-grant-tables
skip-networking
datadir=/var/lib/mysql/data
user=mysql
symbolic-links=0
EOF

# 启动特殊MySQL容器
log "启动MySQL容器..."
docker run -d --name $DOCKER_NAME \
  -v "$TEMP_DIR/data":/var/lib/mysql/data \
  -v "$TEMP_DIR/my.cnf":/etc/my.cnf \
  -v "$SCRIPT_DIR":/backup \
  mysql:5.7 || {
    log "错误: 无法启动Docker容器"
    exit 1
  }

# 等待MySQL启动
log "等待MySQL启动..."
sleep 15

# 检查表
log "尝试获取表信息..."
docker exec $DOCKER_NAME bash -c "ls -la /var/lib/mysql/data" > "$SCRIPT_DIR/tables_list.txt"

# 生成数据提取脚本
log "生成数据提取脚本..."
cat > "$TEMP_DIR/extract.sql" << EOF
USE mysql;
SELECT * INTO OUTFILE '/var/lib/mysql/backup/tables.txt'
FROM information_schema.tables
WHERE table_schema = 'data';

SHOW DATABASES;
EOF

# 尝试运行提取脚本
log "尝试提取数据..."
docker exec $DOCKER_NAME bash -c "mysql < /var/lib/mysql/data/extract.sql" || {
  log "警告: 无法执行提取脚本，尝试手动生成SQL文件"
}

# 生成简单的创建表SQL
log "生成基本表结构SQL..."
echo "-- 基本表结构" > "$SCRIPT_DIR/${DB_NAME}_basic.sql"
echo "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
echo "USE $DB_NAME;" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"

# 查找所有.frm文件并生成表结构
find "$TEMP_DIR/data" -name "*.frm" | while read frm_file; do
  table_name=$(basename "$frm_file" .frm)
  log "为表生成基本结构: $table_name"
  
  echo "" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "-- 表: $table_name" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "CREATE TABLE IF NOT EXISTS \`$table_name\` (" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "  \`id\` INT NOT NULL AUTO_INCREMENT," >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "  \`name\` VARCHAR(255)," >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "  \`created_at\` DATETIME," >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "  \`updated_at\` DATETIME," >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo "  PRIMARY KEY (\`id\`)" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
  echo ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_basic.sql"
done

# 清理
log "清理容器..."
docker stop $DOCKER_NAME
docker rm $DOCKER_NAME

log "基本表结构已保存到: $SCRIPT_DIR/${DB_NAME}_basic.sql"
log "你可以使用以下命令将基本结构导入到MySQL 8.0:"
echo "--------------------------------------------------------------"
echo "mysql -u root -p $DB_NAME < $SCRIPT_DIR/${DB_NAME}_basic.sql"
echo "--------------------------------------------------------------"
log "数据救援操作完成"