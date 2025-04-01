<?php
// MAMP数据导出脚本
$host = 'localhost';
$user = 'root';
$password = 'root'; // MAMP默认密码
$database = 'mamppro';

// 连接到MAMP数据库
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("连接失败: " . $conn->connect_error);
}

// 打开输出文件
$output = fopen('/Applications/MAMP/htdocs/mamppro.sql', 'w');

// 写入头部
fwrite($output, "-- mamppro 数据库导出\n");
fwrite($output, "-- 导出日期: " . date('Y-m-d H:i:s') . "\n\n");
fwrite($output, "CREATE DATABASE IF NOT EXISTS `mamppro`;\n");
fwrite($output, "USE `mamppro`;\n\n");

// 获取所有表
$tables = array();
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

// 导出每个表的创建语句和数据
foreach ($tables as $table) {
    echo "正在导出表: $table\n";
    
    // 获取创建表语句
    $result = $conn->query("SHOW CREATE TABLE `$table`");
    $row = $result->fetch_array();
    $create_table = $row[1];
    
    fwrite($output, "\n-- 表结构: $table\n");
    fwrite($output, "$create_table;\n\n");
    
    // 获取数据
    $result = $conn->query("SELECT * FROM `$table`");
    if ($result->num_rows > 0) {
        fwrite($output, "-- 表数据: $table\n");
        while ($row = $result->fetch_assoc()) {
            $columns = array();
            $values = array();
            
            foreach ($row as $column => $value) {
                $columns[] = "`$column`";
                if ($value === null) {
                    $values[] = "NULL";
                } else {
                    $values[] = "'" . $conn->real_escape_string($value) . "'";
                }
            }
            
            fwrite($output, "INSERT INTO `$table` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n");
        }
    }
    
    fwrite($output, "\n");
}

fclose($output);
$conn->close();

echo "导出完成，文件保存在: /Applications/MAMP/htdocs/mamppro.sql\n";
?>
