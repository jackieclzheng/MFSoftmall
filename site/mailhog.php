<?php
// 简单的SMTP连接测试脚本

// 设置错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "开始测试SMTP连接到MailHog...\n";

try {
    // 尝试连接到MailHog SMTP服务器
    $smtp = @fsockopen('127.0.0.1', 1025, $errno, $errstr, 30);
    
    // 检查连接是否成功
    if ($smtp) {
        echo "SMTP连接成功！\n";
        
        // 尝试读取SMTP服务器的欢迎消息
        $welcome = fgets($smtp, 1024);
        echo "服务器响应: " . $welcome . "\n";
        
        // 发送EHLO命令
        fputs($smtp, "EHLO localhost\r\n");
        $response = fgets($smtp, 1024);
        echo "EHLO响应: " . $response . "\n";
        
        // 发送简单的测试邮件
        echo "尝试发送测试邮件...\n";
        
        fputs($smtp, "MAIL FROM:<test@example.com>\r\n");
        $response = fgets($smtp, 1024);
        echo "MAIL FROM响应: " . $response . "\n";
        
        fputs($smtp, "RCPT TO:<recipient@example.com>\r\n");
        $response = fgets($smtp, 1024);
        echo "RCPT TO响应: " . $response . "\n";
        
        fputs($smtp, "DATA\r\n");
        $response = fgets($smtp, 1024);
        echo "DATA响应: " . $response . "\n";
        
        fputs($smtp, "Subject: 测试邮件\r\n");
        fputs($smtp, "From: test@example.com\r\n");
        fputs($smtp, "To: recipient@example.com\r\n");
        fputs($smtp, "\r\n");
        fputs($smtp, "这是一封测试邮件，检测SMTP连接是否正常工作。\r\n");
        fputs($smtp, ".\r\n");
        $response = fgets($smtp, 1024);
        echo "邮件发送响应: " . $response . "\n";
        
        // 结束连接
        fputs($smtp, "QUIT\r\n");
        $response = fgets($smtp, 1024);
        echo "QUIT响应: " . $response . "\n";
        
        // 关闭SMTP连接
        fclose($smtp);
        echo "SMTP连接已关闭。\n";
    } else {
        echo "SMTP连接失败: $errstr ($errno)\n";
    }
} catch (Exception $e) {
    echo "发生异常: " . $e->getMessage() . "\n";
}

echo "测试完成。\n";
?>