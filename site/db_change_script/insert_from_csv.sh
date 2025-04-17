#!/bin/bash

MYSQL_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"
# CSV_DIR="/Users/jackiezheng/mamppro/site/db_change_script/mamppro_exports_0409/mysql-files"
CSV_DIR="/Users/jackiezheng/mamppro/site/db_change_script/mysql-files"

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
  echo "处理表: $table_name"
  
  # 创建一个包含数据内容的SQL文件
  echo "-- 为 $table_name 生成SQL" > "/tmp/${table_name}_import.sql"
  echo "CREATE TABLE IF NOT EXISTS \`$table_name\` (id INT AUTO_INCREMENT PRIMARY KEY, data TEXT);" >> "/tmp/${table_name}_import.sql"
  
  # 读取CSV，转换为INSERT语句
  awk -F, 'NR>1 {gsub(/"/, "\\\"", $0); print "INSERT INTO `'"$table_name"'` (data) VALUES (\"" $0 "\");"}' "$csv_file" >> "/tmp/${table_name}_import.sql"
  
  # 导入SQL文件
  $MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME < "/tmp/${table_name}_import.sql"
  
  echo "完成导入表: $table_name"
done

echo "所有表导入完成!"