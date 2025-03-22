<?php
include(dirname(__FILE__).'/../../config/config.inc.php');
include(dirname(__FILE__).'/../../init.php');

// 实例化模块
$module = Module::getInstanceByName('emailtest');

// 添加错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);

// // 检查模块是否已存在
// if (Module::isInstalled('emailtest')) {
//     echo "Module already installed. Uninstalling first...\n";
//     $module->uninstall();
// }

// 安装模块
if ($module->install()) {
    echo "Module installed successfully\n";
} else {
    echo "Installation failed\n";
    // 显示具体错误信息
    if (!empty($module->_errors)) {
        echo "Errors:\n";
        print_r($module->_errors);
    }
}