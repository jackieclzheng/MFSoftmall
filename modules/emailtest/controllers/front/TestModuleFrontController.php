<?php
class EmailtestTestModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        parent::initContent();
        
        try {
            $to = "your-email@example.com"; // 替换为你的邮箱地址
            $subject = "测试邮件 " . date('Y-m-d H:i:s');
            
            $result = Mail::Send(
                (int)Configuration::get('PS_LANG_DEFAULT'),
                'test_email', // 邮件模板名称
                $subject,
                array(
                    '{email}' => $to,
                    '{message}' => "这是一封测试邮件\n发送时间：" . date('Y-m-d H:i:s')
                ),
                $to,
                null,
                Configuration::get('PS_SHOP_EMAIL'),
                Configuration::get('PS_SHOP_NAME')
            );
            
            die(json_encode([
                'success' => true,
                'message' => '邮件发送' . ($result ? '成功' : '失败'),
                'time' => date('Y-m-d H:i:s')
            ]));
            
        } catch (Exception $e) {
            die(json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]));
        }
    }
}
