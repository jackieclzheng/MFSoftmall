<?php
require_once(dirname(__FILE__).'/config/settings.inc.php');

echo "数据库配置信息：<br>";
echo "数据库服务器: " . _DB_SERVER_ . "<br>";
echo "数据库名称: " . _DB_NAME_ . "<br>";
echo "数据库用户: " . _DB_USER_ . "<br>";
echo "数据库密码: " . _DB_PASSWD_ . "<br>";

// 尝试手动连接数据库
try {
    $conn = new PDO(
        'mysql:host=' . str_replace(':3306', '', _DB_SERVER_) . ';dbname=' . _DB_NAME_, 
        _DB_USER_, 
        _DB_PASSWD_
    );
    echo "连接成功！";
} catch (PDOException $e) {
    echo "连接失败: " . $e->getMessage();
}
?>