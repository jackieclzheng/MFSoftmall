<?php
/**
 * Email test module
 *
 * @author Minteche
 * @copyright Minteche
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */

// 首先定义 PrestaShop 根目录
// $dir = dirname(__FILE__);
// while (!file_exists($dir.'/config/config.inc.php')) {
//     if (dirname($dir) == $dir) {
//         die('PrestaShop 配置文件未找到');
//     }
//     $dir = dirname($dir);
// }

// 添加调试函数
// function debug($message, $data = null) {
//     $log = "[" . date('Y-m-d H:i:s') . "] " . $message;
//     if ($data !== null) {
//         $log .= ": " . print_r($data, true);
//     }
//     echo $log . "\n";
//     // 同时写入日志文件
//     file_put_contents(dirname(__FILE__) . '/mail_debug.log', $log . "\n", FILE_APPEND);
// }

// debug("开始执行邮件发送测试...");
// debug("PrestaShop 根目录: " . $dir);

// 加载 PrestaShop 环境
// require_once($dir.'/config/config.inc.php');
// require_once($dir.'/init.php');

// // 在脚本开始处添加
// require_once(dirname(__FILE__).'/../../config/config.inc.php');
// require_once(dirname(__FILE__).'/../../init.php');

// // 确保Context正确初始化
// Context::getContext()->shop = new Shop(Configuration::get('PS_SHOP_DEFAULT'));
// Context::getContext()->language = new Language(Configuration::get('PS_LANG_DEFAULT'));

// 添加调试函数
// function debug($message, $data = null) {
//     $log = "[" . date('Y-m-d H:i:s') . "] " . $message;
//     if ($data !== null) {
//         $log .= ": " . print_r($data, true);
//     }
//     echo $log . "\n";
//     // 同时写入日志文件
//     file_put_contents(dirname(__FILE__) . '/mail_debug.log', $log . "\n", FILE_APPEND);
//     flush();
//     ob_flush();
// }

function debug($message, $data = null) {
    $log = "[" . date('Y-m-d H:i:s') . "] " . $message;
    if ($data !== null) {
        $log .= ": " . print_r($data, true);
    }
    echo $log . "\n";
    // 同时写入日志文件
    file_put_contents(dirname(__FILE__) . '/mail_debug.log', $log . "\n", FILE_APPEND);
    
    // 只在输出缓冲区激活时才刷新
    if (ob_get_level() > 0) {
        ob_flush();
        flush();
    }
}


// 在脚本开始时启动输出缓冲
// ob_start();

function sendTestEmail($email, $subject, $message) 
{
    // ob_start();
    try {
        // debug("开始执行邮件发送测试...");
        
        // include_once(_PS_CONFIG_DIR_.'config.inc.php');
        // include_once(_PS_ROOT_DIR_.'/init.php');
        
        // debug("PrestaShop 环境加载完成");
    
        // SMTP 配置
        // $smtpConfig = array(
        //     'server' => 'smtp.exmail.qq.com',
        //     'port' => 465,
        //     'username' => 'jackie@minteche.com',
        //     'password' => 'zzgky2KYXtvQsDHV',
        //     'encryption' => 'ssl',
        //     'from_name' => 'Jackie Test'
        // );
    
        $smtpConfig = array(
            'server' => Configuration::get('PS_MAIL_SERVER'),
            'port' => (int)Configuration::get('PS_MAIL_SMTP_PORT'),
            'username' => Configuration::get('PS_MAIL_USER'),
            'password' => Configuration::get('PS_MAIL_PASSWD'),
            'encryption' => Configuration::get('PS_MAIL_SMTP_ENCRYPTION'),
            'from_name' => Configuration::get('PS_SHOP_NAME')  // 使用商店名称作为发件人名称
        );
        
        // debug("SMTP 配置信息", $smtpConfig);
    
        // 设置 PrestaShop 邮件配置
        // Configuration::updateValue('PS_MAIL_METHOD', 2); // 使用 SMTP
        // Configuration::updateValue('PS_MAIL_SERVER', $smtpConfig['server']);
        // Configuration::updateValue('PS_MAIL_SMTP_PORT', $smtpConfig['port']);
        // Configuration::updateValue('PS_MAIL_USER', $smtpConfig['username']);
        // Configuration::updateValue('PS_MAIL_PASSWD', $smtpConfig['password']);
        // Configuration::updateValue('PS_MAIL_SMTP_ENCRYPTION', $smtpConfig['encryption']);
        
        // debug("PrestaShop 邮件配置已更新");
    
        $to = '274175813@qq.com';
        // $subject = '测试邮件 - ' . date('Y-m-d H:i:s');
        // $subject = '测试邮件 - 1225';
        $subject = '测试邮件 - 250119 自定义模块整体测试';
        $message = '这是一封自定义模块测试邮件 Jackie Zheng update250119' . date('Y-m-d H:i:s');
        
        // debug("准备发送邮件", array(
        //     'to' => $to,
        //     'subject' => $subject,
        //     'message' => $message
        // ));
    
        // 测试 SMTP 连接
        // debug("测试 SMTP 连接...");
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);
        
        $smtp = @stream_socket_client(
            "ssl://{$smtpConfig['server']}:{$smtpConfig['port']}", 
            $errno, 
            $errstr, 
            30, 
            STREAM_CLIENT_CONNECT, 
            $context
        );
        
        // if (!$smtp) {
        //     debug("SMTP 连接测试失败", "错误: $errstr ($errno)");
        // } else {
        //     debug("SMTP 连接测试成功");
        //     fclose($smtp);
        // }
    
        // 使用 PrestaShop Mail 类发送
        // debug("使用 PrestaShop Mail 类发送邮件...");
        // 使用 PrestaShop Mail 类发送邮件
        // 确保使用正确的 SMTP 设置
        // Mail::$configuration['PS_MAIL_METHOD'] = 2;
        // Mail::$configuration['PS_MAIL_SERVER'] = $smtpConfig['server'];
        // Mail::$configuration['PS_MAIL_SMTP_PORT'] = $smtpConfig['port'];
        // Mail::$configuration['PS_MAIL_USER'] = $smtpConfig['username'];
        // Mail::$configuration['PS_MAIL_PASSWD'] = $smtpConfig['password'];
        // Mail::$configuration['PS_MAIL_SMTP_ENCRYPTION'] = $smtpConfig['encryption'];
    
        // 在发送邮件前添加更多调试信息
        // debug("Mail 类配置验证", array(
        //     'PS_MAIL_METHOD' => Mail::$configuration['PS_MAIL_METHOD'],
        //     'PS_MAIL_SERVER' => Mail::$configuration['PS_MAIL_SERVER'],
        //     'PS_MAIL_SMTP_PORT' => Mail::$configuration['PS_MAIL_SMTP_PORT']
        // ));
    
        // 确保邮件模板目录存在
        // $templatePath = _PS_MODULE_DIR_ . 'emailtest/mails/';
        // $templatePath = _PS_MODULE_DIR_ . 'emailtest/mails/zh/';
        // if (!is_dir($templatePath)) {
        //     debug("创建邮件模板目录");
        //     mkdir($templatePath, 0755, true);
        // }
    
        $templatePath = _PS_MODULE_DIR_ . 'emailtest/mails/zh/test_email.html';
        // if (file_exists($templatePath)) {
        //     debug("邮件模板存在: " . $templatePath);
        // } else {
        //     debug("邮件模板不存在: " . $templatePath);
        // }
    
        $templatePathTxt = _PS_MODULE_DIR_ . 'emailtest/mails/zh/test_email.txt';
        // if (file_exists($templatePathTxt)) {
        //     debug("邮件文本模板存在: " . $templatePathTxt);
        // } else {
        //     debug("邮件文本模板不存在: " . $templatePathTxt);
        // }
    
        // 复制一个已知可用的邮件模板
        // $templateSource = _PS_MAIL_DIR_ . '/zh/preparation.html';
        // $templateDest = _PS_MODULE_DIR_ . 'emailtest/mails/test_email.html';
    
        // if (!file_exists($templateDest)) {
        //     if (!is_dir(dirname($templateDest))) {
        //         mkdir(dirname($templateDest), 0755, true);
        //     }
        //     copy($templateSource, $templateDest);
        // }
    
    
        // $result = Mail::Send(
        //     (int)Context::getContext()->language->id,
        //     'test_email', // 模板名称
        //     $subject,
        //     array(
        //         '{message}' => $message,
        //         '{email}' => $to
        //     ),
        //     $to,
        //     null, // 收件人名称
        //     $smtpConfig['username'], // 发件人邮箱
        //     $smtpConfig['from_name'], // 发件人名称
        //     null, // 附件
        //     null, // mode
        //     _PS_MODULE_DIR_ . 'emailtest/mails/', // 模板路径
        //     false, // die
        //     null, // id_shop
        //     null, // bcc
        //     null  // reply_to
        // );
    
        // if ($result === false) {
        //     // $errors = Mail::getErrors(); // 获取 PrestaShop 的邮件错误
        //     debug("Mail::Send 发送失败", Mail::l('邮件发送失败'));
        // } else {
        //     debug("Mail::Send 返回结果", $result);
        // }
    
        try {
            // var_dump("print tecentinstallationupdateps mail before send");
            // die;
            $result = Mail::Send(
                // (int)Context::getContext()->language->id,
                3,
                'test_email', // 模板名称
                $subject,
                array(
                    '{message}' => $message,
                    '{email}' => $to
                ),
                $to,
                null, // 收件人名称
                $smtpConfig['username'], // 发件人邮箱
                $smtpConfig['from_name'], // 发件人名称
                null, // 附件
                null, // mode
                _PS_MODULE_DIR_ . 'emailtest/mails/', // 模板路径
                // _PS_MODULE_DIR_ . 'emailtest/mails/zh/', // 模板路径
                false, // die
                null, // id_shop
                null, // bcc
                null  // reply_to
            );
        
            // if ($result === false) {
            //     // debug("Mail::Send 发送失败", "未知错误");
            //     $error = error_get_last();
            //     // debug("Mail::Send 发送失败", $error);
            // } else {
            //     debug("Mail::Send 返回结果", $result);
            // }
        } 
        catch (Exception $e) {
            debug("Mail::Send 异常", array(
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ));
        }
    
    //     try {
    //         // 1. 确保完整的上下文初始化
    //         // $context = Context::getContext();
    //         // if (!isset($context->employee)) {
    //         //     $context->employee = new Employee(1); // 使用ID为1的员工账号
    //         // }
    //         // if (!isset($context->shop)) {
    //         //     $context->shop = new Shop(Configuration::get('PS_SHOP_DEFAULT'));
    //         // }
    
    //         // die("mail send12");
            
    //         // 2. 确保邮件配置正确加载
    //         // Mail::$configuration = array(
    //         //     'PS_MAIL_METHOD' => Configuration::get('PS_MAIL_METHOD'),
    //         //     'PS_MAIL_SERVER' => Configuration::get('PS_MAIL_SERVER'),
    //         //     'PS_MAIL_SMTP_PORT' => Configuration::get('PS_MAIL_SMTP_PORT'),
    //         //     'PS_MAIL_USER' => Configuration::get('PS_MAIL_USER'),
    //         //     'PS_MAIL_PASSWD' => Configuration::get('PS_MAIL_PASSWD'),
    //         //     'PS_MAIL_SMTP_ENCRYPTION' => Configuration::get('PS_MAIL_SMTP_ENCRYPTION'),
    //         //     'PS_SHOP_EMAIL' => Configuration::get('PS_SHOP_EMAIL'),
    //         //     'PS_SHOP_NAME' => Configuration::get('PS_SHOP_NAME')
    //         // );
        
    //         // 3. 准备邮件变量
    //         $template_vars = array(
    //             '{firstname}' => 'Test',
    //             '{lastname}' => 'User',
    //             '{email}' => $to,
    //             '{message}' => $message,
    //             '{shop_name}' => Configuration::get('PS_SHOP_NAME'),
    //             '{shop_url}' => $context->shop->getBaseURL(),
    //             '{shop_logo}' => _PS_IMG_DIR_ . Configuration::get('PS_LOGO')
    //         );
    //         // die("mail send11");
        
    //         // 4. 使用完整参数发送邮件
    //         $result = Mail::Send(
    //             (int)$context->language->id,  // 语言ID
    //             'test_email',                 // 模板名称
    //             $subject,                     // 主题
    //             $template_vars,               // 模板变量
    //             $to,                         // 收件人
    //             null,                        // 收件人名称
    //             Configuration::get('PS_SHOP_EMAIL'),  // 发件人
    //             Configuration::get('PS_SHOP_NAME'),   // 发件人名称
    //             null,                        // 附件
    //             null,                        // mode
    //             _PS_MODULE_DIR_ . 'emailtest/mails/',  // 模板目录
    //             false,                       // die on error
    //             $context->shop->id,          // shop ID
    //             null,                        // BCC
    //             null                         // reply to
    //         );
        
    //         // 5. 添加详细的错误信息
    //         if (!$result) {
    //             debug("Mail::Send 发送失败", array(
    //                 'last_error' => error_get_last(),
    //                 'mail_errors' => Mail::$error,
    //                 'smtp_config' => Mail::$configuration,
    //                 'context' => array(
    //                     'shop_id' => $context->shop->id,
    //                     'lang_id' => $context->language->id,
    //                     'employee_id' => $context->employee->id
    //                 )
    //             ));
    //         } else {
    //             debug("邮件发送成功");
    //         }
        
    //     } catch (Exception $e) {
    //         debug("邮件发送异常", array(
    //             'message' => $e->getMessage(),
    //             'code' => $e->getCode(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //             'trace' => $e->getTraceAsString()
    //         ));
    //     }
        
    //     // 6. 添加更多系统信息调试
    //     debug("系统环境信息", array(
    //         'PS_VERSION' => _PS_VERSION_,
    //         'PHP_VERSION' => PHP_VERSION,
    //         'OPENSSL' => extension_loaded('openssl'),
    //         'CURL' => extension_loaded('curl'),
    //         'memory_limit' => ini_get('memory_limit'),
    //         'max_execution_time' => ini_get('max_execution_time')
    //     ));
        
    //     debug("Mail::Send 返回结果", $result);
    
    //     // 检查邮件日志
    //     if (file_exists('/var/log/mail.log')) {
    //         debug("系统邮件日志", shell_exec('tail -n 10 /var/log/mail.log'));
    //     }
    
    //     // 显示 PHP 邮件相关配置
    //     debug("PHP 邮件配置", array(
    //         'SMTP' => ini_get('SMTP'),
    //         'smtp_port' => ini_get('smtp_port'),
    //         'sendmail_path' => ini_get('sendmail_path')
    //     ));
    
    } catch (Exception $e) {
        debug("发送过程中出现错误", array(
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ));
    }
    
    // 显示 PrestaShop 的实际邮件配置
    // debug("PrestaShop 邮件配置", array(
    //     'PS_MAIL_METHOD' => Configuration::get('PS_MAIL_METHOD'),
    //     'PS_MAIL_SERVER' => Configuration::get('PS_MAIL_SERVER'),
    //     'PS_MAIL_SMTP_PORT' => Configuration::get('PS_MAIL_SMTP_PORT'),
    //     'PS_MAIL_USER' => Configuration::get('PS_MAIL_USER'),
    //     'PS_MAIL_SMTP_ENCRYPTION' => Configuration::get('PS_MAIL_SMTP_ENCRYPTION')
    // ));
    
    // 显示当前使用的 SMTP 配置
    // debug("当前 SMTP 配置", $smtpConfig);
    
    // 显示 PHP 邮件配置（这个只是系统默认值，实际不会使用）
    // debug("PHP 系统默认邮件配置", array(
    //     'SMTP' => ini_get('SMTP'),
    //     'smtp_port' => ini_get('smtp_port'),
    //     'sendmail_path' => ini_get('sendmail_path')
    // ));
    
    // debug("脚本执行完成");
}

