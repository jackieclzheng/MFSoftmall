<?php
include(dirname(__FILE__).'/config/config.inc.php');

// 强制重设邮件配置（确保使用最新值）
// Configuration::updateValue('PS_MAIL_METHOD', 2);
// Configuration::updateValue('PS_MAIL_SERVER', '127.0.0.1');
// Configuration::updateValue('PS_MAIL_SMTP_PORT', 1025);
// Configuration::updateValue('PS_MAIL_SMTP_ENCRYPTION', 'off');
// Configuration::updateValue('PS_MAIL_USER', '');
// Configuration::updateValue('PS_MAIL_PASSWD', '');

// 打印邮件配置
echo "<pre>Mail配置 ：\n";
echo "METHOD : " . Configuration::get('PS_MAIL_METHOD') . "\n";
echo "SERVER: " . Configuration::get('PS_MAIL_SERVER') . "\n";
echo "PORT: " . Configuration::get('PS_MAIL_SMTP_PORT') . "\n";
echo "</pre>";

// 尝试发送测试邮件
// $result = Mail::Send(
//     (int)Configuration::get('PS_LANG_DEFAULT'),
//     'contact', // 模板名称
//     '测试邮件 ' . time(), // 主题
//     array('{email}' => 'test@example.com', '{message}' => '这是一封测试邮件'),
//     'test@example.com', // 收件人
//     null, // 收件人名称
//     null, // 发件人邮箱
//     null, // 发件人名称
//     null, // 附件
//     null, // 不使用BCC
//     _PS_MAIL_DIR_, // 邮件模板目录
//     false // 非异步
// );

// echo "<pre>发送结果: " . ($result ? "成功" : "失败") . "</pre>";


// 在BCC测试前后添加明显的标记
echo "<pre>开始BCC测试...</pre>";
// 使用逗号分隔的BCC测试
// $bcc = 'jackieclzheng@gmail.com,jackieclzheng@icloud.com,jackie@minteche.com';
// $bcc = '274175813@qq.com';
// $bcc = '274175813@qq.com,chenliang@rayootech.com';
$bcc = array('274175813@qq.com', 'chenliang@rayootech.com');
echo "<pre>BCC值: " . $bcc . "</pre>";

$result_bcc = Mail::Send(
    (int)Configuration::get('PS_LANG_DEFAULT'),
    'contact',
    'Test with BCC ' . time(),
    array('{email}' => 'jackieclzheng@gmail.com', '{message}' => '这是一封带BCC的测试邮件'),
    'jackieclzheng@gmail.com',
    // 'chenliang@rayootech.com',
    null,
    null,
    null,
    null,
    $bcc,
    _PS_MAIL_DIR_,
    false
);
echo "<pre>BCC邮件发送结果: " . ($result_bcc ? "成功" : "失败") . "</pre>";
echo "<pre>BCC测试完成</pre>";

// 如果失败，尝试获取更多信息
if (!$result) {
    echo "<pre>尝试诊断问题...</pre>";
    
    // 检查Mail类是否存在
    echo "<pre>Mail类存在: " . (class_exists('Mail') ? "是" : "否") . "</pre>";
    
    // 检查邮件模板目录
    echo "<pre>邮件模板目录: " . _PS_MAIL_DIR_ . "</pre>";
    echo "<pre>目录存在: " . (is_dir(_PS_MAIL_DIR_) ? "是" : "否") . "</pre>";
    
    // 尝试使用PHP mail()函数
    echo "<pre>尝试使用PHP mail()函数发送测试邮件...</pre>";
    $php_mail_result = @mail('274175813@qq.com', '测试邮件 PHP', '这是一封测试邮件');
    echo "<pre>PHP mail()结果: " . ($php_mail_result ? "成功" : "失败") . "</pre>";
}