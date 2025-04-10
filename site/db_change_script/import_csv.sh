#!/bin/bash

# 设置变量
MYSQL_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"
CSV_DIR="/Users/jackiezheng/mamppro/site/db_change_script/mamppro_exports_0409/mysql-files"  # 修改后的CSV文件路径
MYSQL_USER="root"

# 创建数据库（如果不存在）
echo "请输入 MySQL 8.0 密码:"
read -s MYSQL_PASSWORD
echo ""

# 确保数据库存在
$MYSQL_PATH/bin/mysql -u $MYSQL_USER -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# 为每个 CSV 文件创建表并导入数据
for csv_file in "$CSV_DIR"/*.csv; do
  # 获取表名（文件名去掉.csv后缀）
  table_name=$(basename "$csv_file" .csv)
  echo "正在处理表: $table_name"
  
  # 检查 CSV 文件的第一行以获取列名
  header=$(head -n 1 "$csv_file")
  
  # 创建表（如果表已存在，会先删除）
  $MYSQL_PATH/bin/mysql -u $MYSQL_USER -p$MYSQL_PASSWORD $DB_NAME -e "DROP TABLE IF EXISTS \`$table_name\`;"
  
  # 根据 CSV 生成创建表的 SQL
  create_table="CREATE TABLE \`$table_name\` ("
  
  # 默认列定义，如果 CSV 格式不完整或无法解析
  create_table="${create_table}
    \`id\` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    \`data\` TEXT
  );"
  
  # 执行创建表操作
  $MYSQL_PATH/bin/mysql -u $MYSQL_USER -p$MYSQL_PASSWORD $DB_NAME -e "$create_table"
  
  # 导入 CSV 数据
  $MYSQL_PATH/bin/mysql -u $MYSQL_USER -p$MYSQL_PASSWORD $DB_NAME -e "
    LOAD DATA INFILE '$csv_file' 
    INTO TABLE \`$table_name\` 
    FIELDS TERMINATED BY ',' 
    ENCLOSED BY '\"' 
    LINES TERMINATED BY '\n'
    IGNORE 1 LINES;"
  
  if [ $? -ne 0 ]; then
    echo "警告: 导入 $table_name 时遇到问题，尝试替代方法..."
    
    # 替代方法：使用本地文件导入
    $MYSQL_PATH/bin/mysql -u $MYSQL_USER -p$MYSQL_PASSWORD $DB_NAME -e "
      LOAD DATA LOCAL INFILE '$csv_file' 
      INTO TABLE \`$table_name\` 
      FIELDS TERMINATED BY ',' 
      ENCLOSED BY '\"' 
      LINES TERMINATED BY '\n'
      IGNORE 1 LINES;"
  fi
done

echo "导入完成!"