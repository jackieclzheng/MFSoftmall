#!/bin/bash

MYSQL_PATH="/usr/local/mysql-8.0.41-macos15-x86_64"
DB_NAME="mamppro"
CSV_DIR="/Users/jackiezheng/mamppro/site/db_change_script/mysql-files"

# 定义要跳过的表
SKIP_TABLES="ps_log ps_page_viewed ps_pagenotfound"

# 添加日志函数
log_message() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1"
}

echo "请输入MySQL 8.0 密码:"
read -s MYSQL_PASSWORD
echo ""

# 首先列出所有要处理的文件
log_message "开始扫描CSV文件..."
csv_files=()
for file in "$CSV_DIR"/*.csv; do
    if [ -f "$file" ]; then
        csv_files+=("$file")
    fi
done
total_files=${#csv_files[@]}
log_message "找到 $total_files 个CSV文件需要处理"

# 处理每个CSV文件
current_file=0
for csv_file in "${csv_files[@]}"; do
    ((current_file++))
    table_name=$(basename "$csv_file" .csv)
    
    log_message "处理第 $current_file/$total_files 个文件: $table_name"
    
    # 检查是否是需要跳过的表
    if [[ "$SKIP_TABLES" == *"$table_name"* ]]; then
        log_message "跳过表: $table_name"
        continue
    fi
    
    # 检查文件是否为空
    if [ ! -s "$csv_file" ]; then
        log_message "警告: $csv_file 是空文件，跳过"
        continue
    fi
    
    # 检查文件权限
    if [ ! -r "$csv_file" ]; then
        log_message "错误: 无法读取文件 $csv_file"
        continue
    fi
    
    # 检查表是否存在
    if ! $MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME -e "DESCRIBE \`$table_name\`" >/dev/null 2>&1; then
        log_message "错误: 表 $table_name 不存在，请先创建表结构"
        continue
    fi
    
    # 获取表的列名
    columns=$($MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME -N -e "
        SELECT GROUP_CONCAT(COLUMN_NAME ORDER BY ORDINAL_POSITION SEPARATOR ', ')
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = '$DB_NAME' AND TABLE_NAME = '$table_name'
        AND COLUMN_NAME != 'id'")
    
    # 准备导入数据
    log_message "开始导入数据到表: $table_name"
    
    # 创建一个临时文件来存储处理后的CSV数据
    temp_csv="/tmp/${table_name}_temp.csv"
    tail -n +2 "$csv_file" > "$temp_csv"
    
    # 使用 mysql LOAD DATA LOCAL INFILE 导入数据
    load_data_sql="LOAD DATA LOCAL INFILE '$temp_csv' 
        INTO TABLE \`$table_name\` 
        FIELDS TERMINATED BY ',' 
        ENCLOSED BY '\"' 
        LINES TERMINATED BY '\n' 
        ($columns);"
    
    if ! $MYSQL_PATH/bin/mysql --local-infile=1 -u root -p$MYSQL_PASSWORD $DB_NAME -e "$load_data_sql" 2>/tmp/mysql_error.log; then
        log_message "错误: 导入数据到 $table_name 失败"
        cat /tmp/mysql_error.log
        rm -f "$temp_csv"
        continue
    fi
    
    # 清理临时文件
    rm -f "$temp_csv"
    
    # 显示导入的记录数
    count=$($MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME -N -e "SELECT COUNT(*) FROM \`$table_name\`")
    log_message "表 $table_name 中导入了 $count 条记录"
done

log_message "所有表处理完成!"