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
        // 'password' => 'zzgky2KYXtvQsDHV1',    // 您的密码或授权码
        'encryption' => 'ssl',
        'from_name' => 'Jackie Test'
    );

    // 使用 PHP 内置的 mail 函数测试
    debug("准备发送测试邮件...");
    
    $to = '274175813@qq.com';
    // $subject = '测试邮件 - ' . date('Y-m-d H:i:s');
    $subject = '测试邮件';
    $message = '这是一封测试邮件1225';

    // 创建 SMTP 连接
    debug("创建 SMTP 连接...");
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $smtp = stream_socket_client(
        "ssl://{$smtpConfig['server']}:{$smtpConfig['port']}", 
        $errno, 
        $errstr, 
        30, 
        STREAM_CLIENT_CONNECT, 
        $context
    );

    if (!$smtp) {
        throw new Exception("SMTP 连接失败: $errstr ($errno)");
    }
    debug("SMTP 连接成功");

    // SMTP 会话
    $response = fgets($smtp);
    debug("服务器响应", $response);

    // EHLO
    fwrite($smtp, "EHLO {$smtpConfig['server']}\r\n");
    $response = fgets($smtp);
    while ($response[3] === '-') {
        $response = fgets($smtp);
    }
    debug("EHLO 响应", $response);

    // AUTH LOGIN
    fwrite($smtp, "AUTH LOGIN\r\n");
    $response = fgets($smtp);
    debug("AUTH 响应", $response);

    fwrite($smtp, base64_encode($smtpConfig['username']) . "\r\n");
    $response = fgets($smtp);
    debug("用户名响应", $response);

    fwrite($smtp, base64_encode($smtpConfig['password']) . "\r\n");
    $response = fgets($smtp);
    debug("密码响应", $response);

    // MAIL FROM
    fwrite($smtp, "MAIL FROM:<{$smtpConfig['username']}>\r\n");
    $response = fgets($smtp);
    debug("发件人响应", $response);

    // RCPT TO
    fwrite($smtp, "RCPT TO:<$to>\r\n");
    $response = fgets($smtp);
    debug("收件人响应", $response);

    // DATA
    fwrite($smtp, "DATA\r\n");
    $response = fgets($smtp);
    debug("数据准备响应", $response);
    
    // 设置邮件头
//     $headers = array(
//         // 'From' => '你的企业邮箱@domain.com',
//         'From' => 'jackie@minteche.com',
//         // 'Reply-To' => '你的企业邮箱@domain.com',
//         'Reply-To' => 'jackie@minteche.com',
//         'X-Mailer' => 'PHP/' . phpversion(),
//         'Content-Type' => 'text/plain; charset=UTF-8'
//     );
    
//     debug("邮件参数", array(
//         'to' => $to,
//         'subject' => $subject,
//         'message' => $message,
//         'headers' => $headers
//     ));
    
//     // 尝试发送邮件
//     debug("发送邮件...");
//     $result = mail($to, $subject, $message, $headers);
    
//     debug("邮件发送结果", $result ? "成功" : "失败");
    
//     // 检查邮件日志
//     if (file_exists('/var/log/mail.log')) {
//         debug("最近的邮件日志", shell_exec('tail -n 5 /var/log/mail.log'));
//     }
    
//     // 检查 SMTP 连接
//     debug("测试 SMTP 连接...");
//     $smtp = fsockopen('smtp.exmail.qq.com', 465, $errno, $errstr, 30);
//     if (!$smtp) {
//         debug("SMTP 连接失败", "$errstr ($errno)");
//     } else {
//         debug("SMTP 连接成功");
//         fclose($smtp);
//     }
    
// } catch (Exception $e) {
//     debug("发生错误", array(
//         'message' => $e->getMessage(),
//         'file' => $e->getFile(),
//         'line' => $e->getLine(),
//         'trace' => $e->getTraceAsString()
//     ));
// }

// debug("脚本执行完成");

// // 显示 PHP 信息
// debug("PHP 信息", array(
//     'version' => phpversion(),
//     'loaded_extensions' => get_loaded_extensions(),
//     'smtp' => ini_get('SMTP'),
//     'smtp_port' => ini_get('smtp_port'),
//     'sendmail_path' => ini_get('sendmail_path')
// ));

 // 邮件内容
    $headers = array(
        "Date: " . date("r"),
        "From: {$smtpConfig['from_name']} <{$smtpConfig['username']}>",
        "To: $to",
        "Subject: $encoded_subject",
        "MIME-Version: 1.0",
        "Content-Type: text/plain; charset=UTF-8",
        "Content-Transfer-Encoding: base64",
        "X-Mailer: PHP/" . phpversion(),
        // 移除所有可能导致显示代发的头部
        "",
        base64_encode($message)
    );

    debug("发送邮件内容");
    fwrite($smtp, implode("\r\n", $headers) . "\r\n.\r\n");
    $response = fgets($smtp);
    debug("发送结果", $response);

    // QUIT
    fwrite($smtp, "QUIT\r\n");
    fclose($smtp);

    debug("邮件发送完成");

} catch (Exception $e) {
    debug("发生错误", array(
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ));
}

debug("脚本执行完成");