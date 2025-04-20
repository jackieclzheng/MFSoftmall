#!/bin/bash

MYSQL_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"
CSV_DIR="/Users/jackiezheng/mamppro/site/db_change_script/mysql-files"

# 定义要跳过的表
SKIP_TABLES="ps_log"

echo "请输入MySQL 8.0 密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
$MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 处理每个CSV文件
for csv_file in "$CSV_DIR"/*.csv; do
  if [ ! -f "$csv_file" ]; then
    continue
  fi
  
  table_name=$(basename "$csv_file" .csv)
  
  # 检查是否是需要跳过的表
  if [[ "$SKIP_TABLES" == *"$table_name"* ]]; then
    echo "跳过表: $table_name"
    continue
  fi
  
  echo "处理表: $table_name"
  
  # 首先读取CSV的头部来创建表结构
  header=$(head -n 1 "$csv_file" | tr -d '\r\n')
  
  # 处理列名，移除引号并正确格式化
  columns=""
  IFS=',' read -ra ADDR <<< "$header"
  for i in "${ADDR[@]}"; do
    # 移除引号并清理列名
    clean_column=$(echo "$i" | tr -d '"' | sed 's/[^a-zA-Z0-9_]/_/g')
    if [ -z "$columns" ]; then
      columns="$clean_column VARCHAR(255)"
    else
      columns="$columns, $clean_column VARCHAR(255)"
    fi
  done
  
  # 创建列名列表（用于 LOAD DATA INFILE）
  load_columns=$(echo "$header" | tr -d '"' | sed 's/[^a-zA-Z0-9_,]/_/g')
  
  # 创建建表和导入数据的SQL
  cat > "/tmp/${table_name}_import.sql" << EOF
  CREATE TABLE IF NOT EXISTS \`$table_name\` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    $columns
  );
  
  LOAD DATA INFILE '$csv_file'
  INTO TABLE \`$table_name\`
  FIELDS TERMINATED BY ','
  ENCLOSED BY '"'
  LINES TERMINATED BY '\n'
  IGNORE 1 LINES
  ($load_columns);
EOF
  
  # 导入SQL文件
  $MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME < "/tmp/${table_name}_import.sql"
  
  echo "完成导入表: $table_name"
done

echo "所有表导入完成!"