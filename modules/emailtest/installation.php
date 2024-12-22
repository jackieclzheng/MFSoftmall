<!-- cat > install_emailtest.php << 'EOL' -->
<?php
// 加载 PrestaShop 配置
include(dirname(__FILE__).'/../config/config.inc.php');
include(dirname(__FILE__).'/../init.php');

try {
    echo "开始安装邮件测试模块...\n";
    
    // 实例化模块
    $module = Module::getInstanceByName('emailtest');
    
    if ($module === false) {
        throw new Exception('模块不存在，请确认 emailtest 目录已正确创建');
    }
    
    // 如果模块已安装，先卸载
    if (Module::isInstalled('emailtest')) {
        echo "模块已存在，正在卸载...\n";
        if (!$module->uninstall()) {
            throw new Exception('卸载模块失败');
        }
        echo "模块已成功卸载\n";
    }
    
    // 安装模块
    echo "正在安装模块...\n";
    if ($module->install()) {
        echo "模块安装成功！\n";
        
        // 激活模块
        if ($module->enable()) {
            echo "模块已激活！\n";
        } else {
            echo "警告：模块激活失败\n";
        }
        
        // 注册钩子
        if ($module->registerHook('displayHome')) {
            echo "钩子注册成功！\n";
        } else {
            echo "警告：钩子注册失败\n";
        }
        
    } else {
        throw new Exception('安装模块失败');
    }
    
    echo "安装过程完成！\n";
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
// EOL