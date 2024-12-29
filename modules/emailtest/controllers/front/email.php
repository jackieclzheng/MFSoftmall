<?php
class EmailTestEmailModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        parent::initContent();

        // 处理表单提交
        if (Tools::isSubmit('submitEmailTest')) {
            $email = Tools::getValue('email');
            $subject = Tools::getValue('subject');
            $message = Tools::getValue('message');

            if (Validate::isEmail($email) && !empty($subject) && !empty($message)) {
                // 发送电子邮件
                $result = Mail::Send(
                    (int)Configuration::get('PS_LANG_DEFAULT'),
                    'emailtest_template', // 邮件模板名，无需扩展名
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
                    _PS_MODULE_DIR_ . 'emailtest/mails/'
                );

                if ($result) {
                    $this->context->smarty->assign('confirmation', '邮件发送成功！');
                } else {
                    $this->context->smarty->assign('error', '邮件发送失败，请重试。');
                }
            } else {
                $this->context->smarty->assign('error', '请填写所有必填项并确保电子邮件格式正确。');
            }
        }

        $this->setTemplate('module:emailtest/views/templates/front/email.tpl');
    }
}
