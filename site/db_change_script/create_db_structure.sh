!/bin/bash

OUTPUT_FILE=~/Desktop/mamppro_structure.sql

echo "-- MySQL 数据库结构脚本" > $OUTPUT_FILE
echo "CREATE DATABASE IF NOT EXISTS mamppro CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;" >> $OUTPUT_FILE
echo "USE mamppro;" >> $OUTPUT_FILE
echo "" >> $OUTPUT_FILE

# 读取表名列表文件
while read table_name; do
  echo "-- 表: $table_name" >> $OUTPUT_FILE
  echo "CREATE TABLE IF NOT EXISTS \`$table_name\` (" >> $OUTPUT_FILE
  echo "  \`id\` int NOT NULL AUTO_INCREMENT," >> $OUTPUT_FILE
  echo "  \`created_at\` datetime DEFAULT NULL," >> $OUTPUT_FILE
  echo "  \`updated_at\` datetime DEFAULT NULL," >> $OUTPUT_FILE
  echo "  PRIMARY KEY (\`id\`)" >> $OUTPUT_FILE
  echo ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;" >> $OUTPUT_FILE
  echo "" >> $OUTPUT_FILE
done < ~/Desktop/mamppro_tables.txt

echo "完成! 表结构框架已保存到: $OUTPUT_FILE"