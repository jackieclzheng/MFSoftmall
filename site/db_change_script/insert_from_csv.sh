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

# 清理列名函数
clean_column_name() {
    local col_name=$1
    local col_index=$2
    # 移除引号和特殊字符
    col_name=$(echo "$col_name" | tr -d '"' | sed 's/[^a-zA-Z0-9_]/_/g')
    # 如果以数字开头或为空，添加前缀和索引
    if [[ $col_name =~ ^[0-9] ]] || [ -z "$col_name" ]; then
        col_name="col_${col_index}_${col_name}"
    fi
    echo "$col_name"
}

echo "请输入MySQL 8.0 密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库
log_message "创建数据库 $DB_NAME"
$MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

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
    
    # 首先读取CSV的头部来创建表结构
    header=$(head -n 1 "$csv_file" | tr -d '\r\n')
    if [ -z "$header" ]; then
        log_message "警告: $csv_file 没有表头，跳过"
        continue
    fi
    
    # 处理列名，去重并优化类型
    declare -A col_name_count
    columns=""
    column_names=""
    column_index=0
    IFS=',' read -ra ADDR <<< "$header"
    for i in "${ADDR[@]}"; do
        ((column_index++))
        clean_column=$(clean_column_name "$i" "$column_index")
        # 列名去重
        if [[ -n "${col_name_count[$clean_column]}" ]]; then
            col_name_count[$clean_column]=$((col_name_count[$clean_column]+1))
            clean_column="${clean_column}_${col_name_count[$clean_column]}"
        else
            col_name_count[$clean_column]=1
        fi
        # 字段类型优化
        if [ $column_index -le 20 ]; then
            col_type="VARCHAR(255)"
        else
            col_type="TEXT"
        fi
        if [ -z "$columns" ]; then
            columns="$clean_column $col_type"
            column_names="$clean_column"
        else
            columns="$columns, $clean_column $col_type"
            column_names="$column_names, $clean_column"
        fi
    done
    
    # 创建临时SQL文件
    sql_file="/tmp/${table_name}_import.sql"
    
    log_message "创建表结构: $table_name"
    cat > "$sql_file" << EOF
SET foreign_key_checks = 0;
DROP TABLE IF EXISTS \`$table_name\`;
CREATE TABLE \`$table_name\` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    $columns
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SET foreign_key_checks = 1;
EOF
    
    # 先创建表结构
    if ! $MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME < "$sql_file" 2>/tmp/mysql_error.log; then
        log_message "错误: 创建表 $table_name 失败"
        cat /tmp/mysql_error.log
        continue
    fi
    
    # 准备导入数据
    log_message "开始导入数据到表: $table_name"
    
    # 创建一个临时文件来存储处理后的CSV数据
    temp_csv="/tmp/${table_name}_temp.csv"
    tail -n +2 "$csv_file" > "$temp_csv"
    
    # 使用 mysqlimport 导入数据
    if ! $MYSQL_PATH/bin/mysqlimport \
        --local \
        --fields-terminated-by=',' \
        --fields-enclosed-by='"' \
        --lines-terminated-by='\n' \
        --user=root \
        --password=$MYSQL_PASSWORD \
        --columns="$column_names" \
        $DB_NAME \
        "$temp_csv" 2>/tmp/mysql_error.log; then
        
        log_message "错误: 导入数据到 $table_name 失败"
        cat /tmp/mysql_error.log
        rm -f "$temp_csv"
        continue
    fi
    
    # 清理临时文件
    rm -f "$temp_csv"
    rm -f "$sql_file"
    
    # 显示导入的记录数
    count=$($MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME -N -e "SELECT COUNT(*) FROM \`$table_name\`")
    log_message "表 $table_name 中导入了 $count 条记录"
done

log_message "所有表处理完成!"