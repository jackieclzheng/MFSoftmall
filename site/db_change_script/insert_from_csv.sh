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
    
    # 移除引号和特殊字符，保留字母、数字和下划线
    col_name=$(echo "$col_name" | tr -d '"' | sed 's/[^a-zA-Z0-9_]/_/g')
    
    # 如果列名为空或只包含特殊字符被转换成下划线
    if [ -z "$col_name" ] || [ "$col_name" = "_" ]; then
        col_name="col_${col_index}"
    fi
    
    # 如果以数字开头，添加前缀
    if [[ $col_name =~ ^[0-9] ]]; then
        col_name="col_${col_name}"
    fi
    
    # 截断列名以确保不超过64个字符（MySQL的限制）
    # 保留前30个字符，然后添加列索引
    if [ ${#col_name} -gt 30 ]; then
        col_name="${col_name:0:30}_${col_index}"
    else
        col_name="${col_name}_${col_index}"
    fi
    
    echo "$col_name"
}

echo "请输入MySQL 8.0 密码:"
read -s MYSQL_PASSWORD
echo ""

# 创建数据库并启用本地数据加载
log_message "创建数据库 $DB_NAME"
$MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci; SET GLOBAL local_infile=1;"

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
    
    # 使用普通数组来处理列名
    declare -a col_names=()
    declare -a col_counts=()
    columns=""
    column_names=""
    column_index=0
    IFS=',' read -ra ADDR <<< "$header"
    
    # 修改列类型处理部分
    for i in "${ADDR[@]}"; do
        ((column_index++))
        clean_column=$(clean_column_name "$i" "$column_index")
        
        # 直接添加到数组
        col_names+=("$clean_column")
        
        # 使用TEXT类型来避免行大小限制
        if [ ${#clean_column} -gt 30 ]; then
            col_type="TEXT"
        else
            col_type="VARCHAR(255)"
        fi
        
        if [ -z "$columns" ]; then
            columns="\`$clean_column\` $col_type"
            column_names="\`$clean_column\`"
        else
            columns="$columns, \`$clean_column\` $col_type"
            column_names="$column_names, \`$clean_column\`"
        fi
    done
    
    # 在创建表之前添加调试输出
    log_message "表 $table_name 的列定义:"
    echo "$columns" | tr ',' '\n' | while read -r col; do
        log_message "  $col"
    done

    # 创建临时SQL文件
    sql_file="/tmp/${table_name}_import.sql"
    
    log_message "创建表结构: $table_name"

    # 在处理CSV文件的循环中添加特殊处理

    if [ "$table_name" = "ps_access" ]; then
        log_message "使用预定义结构创建 ps_access 表"
        cat > "$sql_file" << EOF
SET foreign_key_checks = 0;
DROP TABLE IF EXISTS \`ps_access\`;
CREATE TABLE \`ps_access\` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    profile_id INT NOT NULL,
    auth_item_id INT NOT NULL,
    can_create TINYINT(1) DEFAULT 0,
    can_read TINYINT(1) DEFAULT 0,
    can_update TINYINT(1) DEFAULT 0,
    can_delete TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC;
SET foreign_key_checks = 1;
EOF
        # 继续使用原来的表创建逻辑
        if ! $MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME < "$sql_file" 2>/tmp/mysql_error.log; then
            log_message "错误: 创建表 ps_access 失败"
            cat /tmp/mysql_error.log
            continue
        fi
        # 修改列名变量以匹配预定义结构
        column_names="profile_id, auth_item_id, can_create, can_read, can_update, can_delete"
    else
        # 原来的表创建逻辑
        cat > "$sql_file" << EOF
SET foreign_key_checks = 0;
DROP TABLE IF EXISTS \`$table_name\`;
CREATE TABLE \`$table_name\` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    $columns
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC;
SET foreign_key_checks = 1;
EOF
        # 先创建表结构
        if ! $MYSQL_PATH/bin/mysql -u root -p$MYSQL_PASSWORD $DB_NAME < "$sql_file" 2>/tmp/mysql_error.log; then
            log_message "错误: 创建表 $table_name 失败"
            cat /tmp/mysql_error.log
            continue
        fi
    fi
    
    # 准备导入数据
    log_message "开始导入数据到表: $table_name"
    
    # 创建一个临时文件来存储处理后的CSV数据
    temp_csv="/tmp/${table_name}_temp.csv"
    tail -n +2 "$csv_file" > "$temp_csv"
    
    # 使用 mysql LOAD DATA LOCAL INFILE 代替 mysqlimport
    load_data_sql="LOAD DATA LOCAL INFILE '$temp_csv' 
        INTO TABLE \`$table_name\` 
        FIELDS TERMINATED BY ',' 
        ENCLOSED BY '\"' 
        LINES TERMINATED BY '\n' 
        ($column_names);"
    
    if ! $MYSQL_PATH/bin/mysql --local-infile=1 -u root -p$MYSQL_PASSWORD $DB_NAME -e "$load_data_sql" 2>/tmp/mysql_error.log; then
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