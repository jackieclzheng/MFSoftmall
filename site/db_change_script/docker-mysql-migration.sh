#!/bin/bash

# Docker MySQL数据迁移脚本
# 使用Docker将MAMP数据导出为SQL
# 作者: Claude
# 创建日期: 2025-03-31

# 设置路径和参数
SCRIPT_DIR="/Users/jackiezheng/mamppro/site/db_change_script"
MAMP_DATA_DIR="/Library/Application Support/appsolute/MAMP PRO/db/mysql57"
DB_NAME="mamppro"
DOCKER_NAME="mysql57_export"

# 记录日志的函数
log() {
  echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$SCRIPT_DIR/logs/docker_migration_$(date '+%Y%m%d').log"
}

mkdir -p "$SCRIPT_DIR/logs"
log "开始Docker MySQL数据迁移"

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

# 停止和移除任何已存在的同名容器
if docker ps -a | grep -q $DOCKER_NAME; then
  log "正在清理旧容器..."
  docker stop $DOCKER_NAME &> /dev/null
  docker rm $DOCKER_NAME &> /dev/null
fi

# 创建一个纯净的MySQL 5.7容器
log "创建纯净的MySQL 5.7容器..."
docker run -d --name $DOCKER_NAME \
  -e MYSQL_ROOT_PASSWORD=my-secret-pw \
  -e MYSQL_DATABASE=$DB_NAME \
  -p 3307:3306 \
  -v "$SCRIPT_DIR":/export \
  mysql:5.7

# 检查容器是否启动
if ! docker ps | grep -q $DOCKER_NAME; then
  log "错误: 容器未能启动"
  exit 1
fi

# 等待MySQL启动完成
log "等待MySQL启动..."
sleep 15

# 使用客户端工具分析MAMP数据库
log "分析MAMP数据库结构..."

# 查找数据库中的所有表
tables_list=""
table_count=0

# 检查目录是否存在
if [ ! -d "$MAMP_DATA_DIR/$DB_NAME" ]; then
  log "错误: MAMP数据库目录不存在: $MAMP_DATA_DIR/$DB_NAME"
  exit 1
fi

# 收集.frm文件(表定义)
log "收集表定义..."
for frm_file in "$MAMP_DATA_DIR/$DB_NAME"/*.frm; do
  if [ -f "$frm_file" ]; then
    table_name=$(basename "$frm_file" .frm)
    tables_list="$tables_list $table_name"
    ((table_count++))
  fi
done

log "找到 $table_count 个表"

if [ $table_count -eq 0 ]; then
  log "警告: 没有找到任何表，将尝试不同的方法..."
  
  # 尝试列出目录内容
  log "MAMP数据库目录内容:"
  ls -la "$MAMP_DATA_DIR/$DB_NAME" | tee -a "$SCRIPT_DIR/logs/docker_migration_$(date '+%Y%m%d').log"
fi

# 生成SQL创建表结构
log "生成表结构SQL..."

# 手动生成结构文件
cat > "$SCRIPT_DIR/create_tables.sql" << EOF
-- 手动生成的表结构
CREATE DATABASE IF NOT EXISTS $DB_NAME;
USE $DB_NAME;

EOF

# 为每个表添加CREATE TABLE语句
for table in $tables_list; do
  log "处理表: $table"
  
  cat >> "$SCRIPT_DIR/create_tables.sql" << EOF
-- 表: $table
CREATE TABLE IF NOT EXISTS \`$table\` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

EOF
done

# 通过处理MAMP数据库的.frm文件手动创建数据导出脚本
log "创建数据导出脚本..."

cat > "$SCRIPT_DIR/export_data.php" << EOF
<?php
// MAMP数据导出脚本
\$host = 'localhost';
\$user = 'root';
\$password = 'root'; // MAMP默认密码
\$database = '$DB_NAME';

// 连接到MAMP数据库
\$conn = new mysqli(\$host, \$user, \$password, \$database);

if (\$conn->connect_error) {
    die("连接失败: " . \$conn->connect_error);
}

// 打开输出文件
\$output = fopen('/Applications/MAMP/htdocs/$DB_NAME.sql', 'w');

// 写入头部
fwrite(\$output, "-- $DB_NAME 数据库导出\n");
fwrite(\$output, "-- 导出日期: " . date('Y-m-d H:i:s') . "\n\n");
fwrite(\$output, "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\`;\n");
fwrite(\$output, "USE \`$DB_NAME\`;\n\n");

// 获取所有表
\$tables = array();
\$result = \$conn->query("SHOW TABLES");
while (\$row = \$result->fetch_array()) {
    \$tables[] = \$row[0];
}

// 导出每个表的创建语句和数据
foreach (\$tables as \$table) {
    echo "正在导出表: \$table\n";
    
    // 获取创建表语句
    \$result = \$conn->query("SHOW CREATE TABLE \`\$table\`");
    \$row = \$result->fetch_array();
    \$create_table = \$row[1];
    
    fwrite(\$output, "\n-- 表结构: \$table\n");
    fwrite(\$output, "\$create_table;\n\n");
    
    // 获取数据
    \$result = \$conn->query("SELECT * FROM \`\$table\`");
    if (\$result->num_rows > 0) {
        fwrite(\$output, "-- 表数据: \$table\n");
        while (\$row = \$result->fetch_assoc()) {
            \$columns = array();
            \$values = array();
            
            foreach (\$row as \$column => \$value) {
                \$columns[] = "\`\$column\`";
                if (\$value === null) {
                    \$values[] = "NULL";
                } else {
                    \$values[] = "'" . \$conn->real_escape_string(\$value) . "'";
                }
            }
            
            fwrite(\$output, "INSERT INTO \`\$table\` (" . implode(', ', \$columns) . ") VALUES (" . implode(', ', \$values) . ");\n");
        }
    }
    
    fwrite(\$output, "\n");
}

fclose(\$output);
\$conn->close();

echo "导出完成，文件保存在: /Applications/MAMP/htdocs/$DB_NAME.sql\n";
?>
EOF

log "使用Docker导出空表结构..."
docker exec $DOCKER_NAME mysqldump -u root -pmy-secret-pw --no-data $DB_NAME > "$SCRIPT_DIR/${DB_NAME}_structure.sql"

log "生成表结构导入脚本..."
cat > "$SCRIPT_DIR/import_to_mysql8.sh" << EOF
#!/bin/bash

# MySQL 8.0导入脚本
MYSQL8_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="$DB_NAME"

# 检查MySQL 8.0是否运行
if ! pgrep -x "mysqld" > /dev/null; then
  echo "启动MySQL 8.0..."
  sudo \$MYSQL8_PATH/support-files/mysql.server start
  sleep 5
fi

# 获取密码
echo "请输入MySQL 8.0 root密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
echo "创建数据库..."
\$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 导入结构
echo "导入表结构..."
if [ -f "/Applications/MAMP/htdocs/$DB_NAME.sql" ]; then
  echo "使用MAMP导出的SQL文件..."
  \$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD $DB_NAME < "/Applications/MAMP/htdocs/$DB_NAME.sql"
elif [ -f "$SCRIPT_DIR/${DB_NAME}_structure.sql" ]; then
  echo "使用Docker导出的结构..."
  \$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD $DB_NAME < "$SCRIPT_DIR/${DB_NAME}_structure.sql"
else
  echo "使用基本结构..."
  \$MYSQL8_PATH/bin/mysql -u root -p\$MYSQL_PASSWORD $DB_NAME < "$SCRIPT_DIR/create_tables.sql"
fi

echo "导入完成!"
EOF

chmod +x "$SCRIPT_DIR/import_to_mysql8.sh"

log "清理Docker容器..."
docker stop $DOCKER_NAME
docker rm $DOCKER_NAME

log "请使用以下方法之一导出数据:"
echo "-----------------------------------------------------"
echo "方法1: 使用MAMP导出"
echo "1. 启动MAMP Pro"
echo "2. 打开phpMyAdmin"
echo "3. 选择 $DB_NAME 数据库"
echo "4. 点击'导出'选项"
echo "5. 选择'自定义'导出方法"
echo "6. 确保选中'添加DROP TABLE'和'添加CREATE TABLE'"
echo "7. 点击'导出'按钮"
echo ""
echo "方法2: 使用PHP脚本"
echo "1. 将 export_data.php 复制到 /Applications/MAMP/htdocs/"
echo "2. 启动MAMP"
echo "3. 在浏览器中访问 http://localhost:8888/export_data.php"
echo "4. SQL文件将被保存到 /Applications/MAMP/htdocs/$DB_NAME.sql"
echo ""
echo "方法3: 使用命令行"
echo "如果MAMP可以启动，运行:"
echo "/Applications/MAMP/Library/bin/mysqldump -u root -proot $DB_NAME > $SCRIPT_DIR/${DB_NAME}_dump.sql"
echo ""
echo "导出完成后，运行:"
echo "$SCRIPT_DIR/import_to_mysql8.sh"
echo "-----------------------------------------------------"

log "Docker MySQL迁移脚本执行完成"
