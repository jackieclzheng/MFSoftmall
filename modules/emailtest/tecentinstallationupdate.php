<?php
// 开启错误显示
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 添加调试函数
function debug($message, $data = null) {
    echo "[" . date('Y-m-d H:i:s') . "] " . $message;
    if ($data !== null) {
        echo ": " . print_r($data, true);
    }
    echo "\n";
    flush();
    ob_flush();
}

debug("开始执行脚本");

try {
    debug("正在加载 PrestaShop 配置文件...");
    require_once(dirname(__FILE__).'/../../config/config.inc.php');
    require_once(dirname(__FILE__).'/../../init.php');
    debug("PrestaShop 配置加载完成");

    // SMTP 配置
    $smtpConfig = array(
        'server' => 'smtp.exmail.qq.com',
        'port' => 465,
        'username' => 'jackie@minteche.com', // 您的企业邮箱
        'password' => 'zzgky2KYXtvQsDHV',    // 您的密码或授权码
        'encryption' => 'ssl',
        'from_name' => 'Jackie Test'
    );

    // 使用 PHP 内置的 mail 函数测试
    debug("准备发送测试邮件...");
    
    $to = '274175813@qq.com';
    // $subject = '测试邮件 - ' . date('Y-m-d H:i:s');
    $subject = '测试邮件';
    $message = '这是一封测试邮件';
    
    // 设置邮件头
    $headers = array(
        // 'From' => '你的企业邮箱@domain.com',
        'From' => 'jackie@minteche.com',
        // 'Reply-To' => '你的企业邮箱@domain.com',
        'Reply-To' => 'jackie@minteche.com',
        'X-Mailer' => 'PHP/' . phpversion(),
        'Content-Type' => 'text/plain; charset=UTF-8'
    );
    
    debug("邮件参数", array(
        'to' => $to,
        'subject' => $subject,
        'message' => $message,
        'headers' => $headers
    ));
    
    // 尝试发送邮件
    debug("发送邮件...");
    $result = mail($to, $subject, $message, $headers);
    
    debug("邮件发送结果", $result ? "成功" : "失败");
    
    // 检查邮件日志
    if (file_exists('/var/log/mail.log')) {
        debug("最近的邮件日志", shell_exec('tail -n 5 /var/log/mail.log'));
    }
    
    // 检查 SMTP 连接
    debug("测试 SMTP 连接...");
    $smtp = fsockopen('smtp.exmail.qq.com', 465, $errno, $errstr, 30);
    if (!$smtp) {
        debug("SMTP 连接失败", "$errstr ($errno)");
    } else {
        debug("SMTP 连接成功");
        fclose($smtp);
    }
    
} catch (Exception $e) {
    debug("发生错误", array(
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ));
}

debug("脚本执行完成");

// 显示 PHP 信息
debug("PHP 信息", array(
    'version' => phpversion(),
    'loaded_extensions' => get_loaded_extensions(),
    'smtp' => ini_get('SMTP'),
    'smtp_port' => ini_get('smtp_port'),
    'sendmail_path' => ini_get('sendmail_path')
));