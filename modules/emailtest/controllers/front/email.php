<?php

// 引入外部文件
// require_once(_PS_MODULE_DIR_ . 'emailtest/tecentinstallationupdateps.php');

// class EmailTestEmailControllerModuleFrontController extends ModuleFrontController
class EmailTestEmailModuleFrontController extends ModuleFrontController
{
    public function __construct()
    {
        // var_dump("email test construct");
        // var_dump(get_class($this)); // 输出当前控制器的类名

        // die;

        parent::__construct();
        // 添加构造函数调试
        PrestaShopLogger::addLog('EmailTest controller constructed', 1);
    }

    public function init()
    {
        parent::init();
        // 添加初始化调试
        PrestaShopLogger::addLog('EmailTest init called', 1);
    }
    
    public function postProcess()
    {
        if (Tools::isSubmit('submitEmailTest')) {
            $email = Tools::getValue('email');
            $subject = Tools::getValue('subject');
            $message = Tools::getValue('message');

            if (Validate::isEmail($email) && !empty($subject) && !empty($message)) {
                
                // 调用外部方法发送邮件
                $result = sendTestEmail($email, $subject, $message);
                var_dump("print send test end");
                // die;

                if ($result) {
                    $this->success[] = $this->l('邮件发送成功！');
                } else {
                    $this->errors[] = $this->l('邮件发送失败。');
                }
            }
        }
    }

    public function initContent()
    {
        // 添加详细日志
        PrestaShopLogger::addLog('EmailTest initContent start', 1);
        
        parent::initContent();
        
        // 写入系统日志
        error_log('EmailTest initContent executed', 0);
        PrestaShopLogger::addLog('Email template path: ' . _PS_MODULE_DIR_ . 'emailtest/views/templates/front/email.tpl', 1);

        // $this->setTemplate('module:emailtest/views/templates/front/email.tpl');
        // $this->setTemplate('email.tpl');
        $this->setTemplate(_PS_MODULE_DIR_ . '/emailtest/views/templates/front/email.tpl');

        
        PrestaShopLogger::addLog('EmailTest template set', 1);
    }
}
