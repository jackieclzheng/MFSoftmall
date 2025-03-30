#!/bin/bash

RECOVERY_DIR=~/Desktop/mysql_recovery/mamppro
OUTPUT_FILE=~/Desktop/mamppro_tables.txt

find $RECOVERY_DIR -name "*.frm" | sort | while read file; do
  table_name=$(basename "$file" .frm)
  echo $table_name >> $OUTPUT_FILE
done

echo "表名列表已保存到: $OUTPUT_FILE"