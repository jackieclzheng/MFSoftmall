<?php
// 包含 PrestaShop 配置文件
include(dirname(__FILE__).'/../../config/config.inc.php');
include(dirname(__FILE__).'/../../init.php');

try {
    // 更新SMTP服务器设置
    // Configuration::updateValue('PS_MAIL_SERVER', 'smtp.exmail.qq.com');
    // Configuration::updateValue('PS_MAIL_METHOD', '1');
    // Configuration::updateValue('PS_MAIL_SMTP_ENCRYPTION', 'ssl');
    // Configuration::updateValue('PS_MAIL_SMTP_PORT', '465');
    // Configuration::updateValue('PS_MAIL_USER', '你的企业邮箱地址@你的域名');
    // Configuration::updateValue('PS_MAIL_PASSWD', '你的邮箱密码或授权码');
    
    // echo "SMTP 配置已更新\n";

    

    // 测试邮件发送
    // $to = "接收邮箱@domain.com";
    $to = "274175813@qq.com";
    $subject = "测试邮件";
    $message = "这是一封测试邮件";
    
    $result = Mail::Send(
        (int)(Configuration::get('PS_LANG_DEFAULT')), // 默认语言ID
        'contact', // 邮件模板名
        $subject,
        array(
            '{email}' => $to,
            '{message}' => $message
        ),
        $to,
        null,
        Configuration::get('PS_MAIL_USER'), // 发件人邮箱
        Configuration::get('PS_SHOP_NAME'),  // 发件人名称
        null,
        null,
        _PS_MAIL_DIR_,
        false
    );
    
    echo $result ? "邮件发送成功\n" : "邮件发送失败\n";
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}