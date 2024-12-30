<?php
class EmailTestEmailModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        parent::initContent();

        if (Tools::isSubmit('submitEmailTest')) {
            $email = Tools::getValue('email');
            $subject = Tools::getValue('subject');
            $message = Tools::getValue('message');

            if (Validate::isEmail($email) && !empty($subject) && !empty($message)) {
                // 修改这里使用 test_email 模板
                $result = Mail::Send(
                    (int)Configuration::get('PS_LANG_DEFAULT'),
                    'test_email', // 对应 mails/zh/test_email.html
                    $subject,
                    array(
                        '{message}' => $message,
                    ),
                    $email,
                    null,
                    null,
                    null,
                    null,
                    null,
                    dirname(__FILE__).'/../../mails/'
                );
                
                if ($result) {
                    $this->success[] = $this->l('邮件发送成功！');
                } else {
                    $this->errors[] = $this->l('邮件发送失败。');
                }
            }
        }
        
        // $this->setTemplate('module:emailtest/views/templates/front/email.tpl');
    }
}
