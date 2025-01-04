<?php
class EmailTestEmailModuleFrontController extends ModuleFrontController
{
    
    public function postProcess()
    {
        if (Tools::isSubmit('submitEmailTest')) {
            $email = Tools::getValue('email');
            $subject = Tools::getValue('subject');
            $message = Tools::getValue('message');

            if (Validate::isEmail($email) && !empty($subject) && !empty($message)) {
                require_once(_PS_MODULE_DIR_ . 'emailtest/tecentinstallationupdateps.php');
                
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
