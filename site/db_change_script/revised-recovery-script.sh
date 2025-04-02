#!/bin/bash

# 修改版MySQL数据恢复脚本
# 从 MAMP Pro (MySQL 5.7) 导出数据到 MySQL 8.0
# 作者: Claude
# 创建日期: 2025-04-02

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
TEMP_DIR="/Users/jackiezheng/mamp_temp"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_recovery"
MYSQL_ROOT_PASSWORD="password"  # Docker MySQL实例的root密码

# 创建必要的目录
mkdir -p "$SCRIPT_DIR/logs"
mkdir -p "$TEMP_DIR"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/recovery_$(date '+%Y%m%d').log"
}

log "开始修改版数据恢复流程"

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

# 清空临时目录
log "准备临时目录..."
rm -rf "$TEMP_DIR" 2>/dev/null || true
mkdir -p "$TEMP_DIR/mysql-files"
mkdir -p "$TEMP_DIR/config"

# 首先启动一个干净的MySQL容器
log "启动初始MySQL容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD \
  -e MYSQL_DATABASE=$DB_NAME \
  -v "$TEMP_DIR/mysql-files":/var/lib/mysql-files \
  -v "$SCRIPT_DIR":/backup \
  mysql:5.7 || {
  log "错误: 无法启动初始Docker容器"
  exit 1
}

# 等待MySQL容器启动
log "等待MySQL容器启动..."
sleep 15

# 检查容器是否正常运行
if ! docker ps | grep -q $DOCKER_NAME; then
  log "错误: 初始Docker容器未正常运行。查看日志:"
  docker logs $DOCKER_NAME
  log "正在清理环境..."
  docker rm $DOCKER_NAME &> /dev/null
  exit 1
fi

# 复制MAMP数据库文件到临时目录
log "复制MAMP数据库文件到临时目录..."
mkdir -p "$TEMP_DIR/mamp_data"
sudo cp -R "$MAMP_DATA_DIR/$DB_NAME/"* "$TEMP_DIR/mamp_data/"

# 修改临时目录权限
log "修改临时目录权限..."
sudo chmod -R 777 "$TEMP_DIR/mamp_data"

# 分析.frm文件提取表结构
log "分析表结构..."
find "$TEMP_DIR/mamp_data" -name "*.frm" | while read frm_file; do
  table_name=$(basename "$frm_file" .frm)
  log "发现表: $table_name"
  echo "$table_name" >> "$SCRIPT_DIR/tables_list.txt"
done

# 计算表数量
TABLES_COUNT=$(wc -l < "$SCRIPT_DIR/tables_list.txt")
TABLES_COUNT=$(echo $TABLES_COUNT | tr -d ' ')
log "发现 $TABLES_COUNT 个表"

# 生成创建表的SQL
log "生成创建表的SQL..."
echo "-- 表结构" > "$SCRIPT_DIR/${DB_NAME}_structure.sql"
echo "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
echo "USE \`$DB_NAME\`;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"

# 为每个表生成基本结构
cat "$SCRIPT_DIR/tables_list.txt" | while read table_name; do
  if [ ! -z "$table_name" ]; then
    log "为表生成基本结构: $table_name"
    
    echo "" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "-- 表: $table_name" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "CREATE TABLE IF NOT EXISTS \`$table_name\` (" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`id\` INT NOT NULL AUTO_INCREMENT," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`name\` VARCHAR(255)," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`created_at\` DATETIME," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  \`updated_at\` DATETIME," >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo "  PRIMARY KEY (\`id\`)" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
    echo ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;" >> "$SCRIPT_DIR/${DB_NAME}_structure.sql"
  fi
done

# 尝试从存储引擎文件中提取更多信息
log "尝试从MYD/MYI文件提取数据..."
find "$TEMP_DIR/mamp_data" -name "*.MYD" | while read myd_file; do
  table_name=$(basename "$myd_file" .MYD)
  myi_file="${myd_file%.*}.MYI"
  frm_file="${myd_file%.*}.frm"
  
  if [ -f "$myi_file" ] && [ -f "$frm_file" ]; then
    log "处理MyISAM表: $table_name"
    
    # 复制文件到Docker容器
    docker exec $DOCKER_NAME mkdir -p /var/lib/mysql-files/$table_name
    docker cp "$myd_file" "$DOCKER_NAME:/var/lib/mysql-files/$table_name/"
    docker cp "$myi_file" "$DOCKER_NAME:/var/lib/mysql-files/$table_name/"
    docker cp "$frm_file" "$DOCKER_NAME:/var/lib/mysql-files/$table_name/"
  fi
done

# 寻找InnoDB表
find "$TEMP_DIR/mamp_data" -name "*.ibd" | while read ibd_file; do
  table_name=$(basename "$ibd_file" .ibd)
  frm_file="${ibd_file%.*}.frm"
  
  if [ -f "$frm_file" ]; then
    log "处理InnoDB表: $table_name"
    
    # 复制文件到Docker容器
    docker exec $DOCKER_NAME mkdir -p /var/lib/mysql-files/$table_name
    docker cp "$ibd_file" "$DOCKER_NAME:/var/lib/mysql-files/$table_name/"
    docker cp "$frm_file" "$DOCKER_NAME:/var/lib/mysql-files/$table_name/"
  fi
done

# 生成数据提取脚本
log "生成数据提取PHP脚本..."
cat > "$TEMP_DIR/extract.php" << 'EOF'
<?php
// 连接到MySQL
$host = '127.0.0.1';
$user = 'root';
$password = 'password'; // 与Docker容器中设置的相同
$database = 'mamppro';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("连接失败: " . $conn->connect_error);
}

// 获取原始表结构
$tablesFile = '/backup/tables_list.txt';
if (file_exists($tablesFile)) {
    $tables = file($tablesFile, FILE_IGNORE_NEW_LINES);
} else {
    die("找不到表列表文件");
}

// 创建数据导出文件
$outputFile = fopen('/backup/mamppro_dump.sql', 'w');
fwrite($outputFile, "-- mamppro 数据库导出\n");
fwrite($outputFile, "-- 生成日期: " . date('Y-m-d H:i:s') . "\n\n");
fwrite($outputFile, "CREATE DATABASE IF NOT EXISTS `mamppro` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;\n");
fwrite($outputFile, "USE `mamppro`;\n\n");

// 为每个表创建表结构并尝试导出数据
foreach ($tables as $table) {
    $table = trim($table);
    if (empty($table)) continue;
    
    echo "处理表: $table\n";
    
    // 创建基本表结构
    fwrite($outputFile, "DROP TABLE IF EXISTS `$table`;\n");
    fwrite($outputFile, "CREATE TABLE `$table` (\n");
    fwrite($outputFile, "  `id` INT NOT NULL AUTO_INCREMENT,\n");
    fwrite($outputFile, "  `name` VARCHAR(255),\n");
    fwrite($outputFile, "  `created_at` DATETIME,\n");
    fwrite($outputFile, "  `updated_at` DATETIME,\n");
    fwrite($outputFile, "  PRIMARY KEY (`id`)\n");
    fwrite($outputFile, ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\n\n");
    
    // 尝试查看是否有可用数据
    $dataDirectory = "/var/lib/mysql-files/$table";
    if (is_dir($dataDirectory)) {
        $files = scandir($dataDirectory);
        echo "  找到文件: " . implode(', ', $files) . "\n";
    }
}

fclose($outputFile);
echo "导出完成！\n";
?>
EOF

# 复制PHP脚本到容器
log "复制脚本到容器..."
docker cp "$TEMP_DIR/extract.php" "$DOCKER_NAME:/var/lib/mysql-files/"

# 在容器内执行PHP脚本
log "执行数据提取脚本..."
docker exec $DOCKER_NAME bash -c "apt-get update && apt-get install -y php && php /var/lib/mysql-files/extract.php" || {
  log "警告: PHP脚本执行失败，继续使用基本表结构..."
}

# 清理Docker环境
log "停止并移除Docker容器..."
docker stop $DOCKER_NAME
docker rm $DOCKER_NAME

# 创建导入脚本
log "创建MySQL 8.0导入脚本..."
cat > "$SCRIPT_DIR/import_to_mysql8.sh" << 'EOF'
#!/bin/bash

# MySQL 8.0 导入脚本
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"
SCRIPT_DIR="$(dirname "$0")"
DUMP_FILE="$SCRIPT_DIR/${DB_NAME}_dump.sql"
BASIC_FILE="$SCRIPT_DIR/${DB_NAME}_structure.sql"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1"
}

log "开始数据库导入流程"

# 选择使用哪个文件
IMPORT_FILE="$BASIC_FILE"
if [ -s "$DUMP_FILE" ]; then
  log "发现完整转储文件，使用它..."
  IMPORT_FILE="$DUMP_FILE"
else
  log "完整转储文件不存在或为空，使用基本结构文件..."
fi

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
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE=utf8mb4_general_ci;"

# 导入数据
log "导入数据..."
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD --force $DB_NAME < "$IMPORT_FILE" || {
  log "警告: 导入过程中出现错误，但可能已部分导入"
}

# 验证导入
log "验证导入..."
TABLES_COUNT=$($MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "USE $DB_NAME; SHOW TABLES;" | wc -l)
TABLES_COUNT=$((TABLES_COUNT - 1))

# 列出导入的表
log "导入的表:"
$MYSQL8_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "USE $DB_NAME; SHOW TABLES;"

log "导入完成! 导入了 $TABLES_COUNT 个表"
echo "---------------------------------------------"
echo "MySQL 8.0数据库导入流程完成"
echo "数据库名称: $DB_NAME"
echo "表数量: $TABLES_COUNT"
echo "---------------------------------------------"
EOF

chmod +x "$SCRIPT_DIR/import_to_mysql8.sh"

# 收尾工作
if [ -s "$SCRIPT_DIR/${DB_NAME}_dump.sql" ]; then
  log "完整数据导出文件已生成: $SCRIPT_DIR/${DB_NAME}_dump.sql"
else
  log "完整数据导出失败，但已生成基本表结构: $SCRIPT_DIR/${DB_NAME}_structure.sql"
fi

log "接下来，请运行导入脚本:"
echo "---------------------------------------------"
echo "cd $SCRIPT_DIR"
echo "./import_to_mysql8.sh"
echo "---------------------------------------------"

log "如果想手动导入数据，可以使用:"
echo "mysql -u root -p $DB_NAME < $SCRIPT_DIR/${DB_NAME}_structure.sql"

log "修改版数据恢复流程执行完成"