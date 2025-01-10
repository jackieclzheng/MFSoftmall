<?php

// 引入外部文件
require_once(_PS_MODULE_DIR_ . 'emailtest/tecentinstallationupdateps.php');

class EmailTestEmailModuleFrontController extends ModuleFrontController
{
    
    public function postProcess()
    {
        if (Tools::isSubmit('submitEmailTest')) {
            $email = Tools::getValue('email');
            $subject = Tools::getValue('subject');
            $message = Tools::getValue('message');

            if (Validate::isEmail($email) && !empty($subject) && !empty($message)) {
                
                // 调用外部方法发送邮件
                $result = sendTestEmail($email, $subject, $message);
                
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
        parent::initContent();
        $this->setTemplate('module:emailtest/views/templates/front/email.tpl');
    }
}
