<!-- -- 更新SMTP服务器设置 -->
<!-- UPDATE ps_configuration SET value = 'smtp.exmail.qq.com' WHERE name = 'PS_MAIL_SERVER';
UPDATE ps_configuration SET value = '1' WHERE name = 'PS_MAIL_METHOD';
UPDATE ps_configuration SET value = 'ssl' WHERE name = 'PS_MAIL_SMTP_ENCRYPTION';
UPDATE ps_configuration SET value = '465' WHERE name = 'PS_MAIL_SMTP_PORT';
UPDATE ps_configuration SET value = '你的企业邮箱地址@你的域名' WHERE name = 'PS_MAIL_USER';
UPDATE ps_configuration SET value = '你的邮箱密码或授权码' WHERE name = 'PS_MAIL_PASSWD'; -->


// 测试代码
$to = "接收邮箱@domain.com";
$subject = "测试邮件";
$message = "这是一封测试邮件";
$headers = "From: 你的企业邮箱地址@你的域名";

Mail::Send(
    (int)(Configuration::get('PS_LANG_DEFAULT')), // 默认语言ID
    'contact', // 邮件模板名
    $subject,
    array(
        '{email}' => $to,
        '{message}' => $message
    ),
    $to,
    null,
    null,
    null,
    null,
    null,
    _PS_MAIL_DIR_,
    false
);