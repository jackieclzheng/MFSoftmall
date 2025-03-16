<?php

// 引入外部文件
require_once(_PS_MODULE_DIR_ . 'emailtest/tecentinstallationupdateps.php');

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

    // public function getProcess()
    // {
    //         // 获取表单数据
    //         // $formData = array(
    //         //     'email' => Tools::getValue('email'),
    //         //     'subject' => Tools::getValue('subject'),
    //         //     'message' => Tools::getValue('message')
    //         // );
            
    //         // 验证数据
    //         $errors = array();
    //         if (!Validate::isEmail($formData['email'])) {
    //             $errors[] = $this->l('邮箱格式不正确');
    //         }
    //         if (empty($formData['subject'])) {
    //             $errors[] = $this->l('主题不能为空');
    //         }
    //         if (empty($formData['message'])) {
    //             $errors[] = $this->l('消息内容不能为空');
    //         }

    //         $result = sendTestEmail($email, $subject, $message);
    //                     var_dump("print send test end");
    //                     // die;

    //                     if ($result) {
    //                         $this->success[] = $this->l('邮件发送成功！');
    //                     } else {
    //                         $this->errors[] = $this->l('邮件发送失败。');
    //                     }

    //         $this->setTemplate('email.tpl');
            
    //         // return array(
    //         //     'data' => $formData,
    //         //     'errors' => $errors,
    //         //     'isValid' => empty($errors)
    //         // );
    // }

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
                // var_dump("print send test end");
                // die;

                // if ($result) {
                //     $this->success[] = $this->l('邮件发送成功！');
                // } else {
                //     $this->errors[] = $this->l('邮件发送失败。');
                // }

                // if ($result) {
                //     $this->success[] = $this->trans('邮件发送成功！', [], 'Modules.Emailtest.Shop');
                // } else {
                //     $this->errors[] = $this->trans('邮件发送失败。', [], 'Modules.Emailtest.Shop');
                // }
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
        // $this->setTemplate(_PS_MODULE_DIR_ . 'emailtest/views/templates/front/email.tpl');

        
        PrestaShopLogger::addLog('EmailTest template set', 1);
    }

    public function display()
    {
        
        // 分配模板变量
        $this->context->smarty->assign([
            // 'emailtest_title' => $this->l('发送电子邮件'),
            'errors' => $this->errors,
            // 'success' => $this->success,
            'email_link' => $this->context->link->getModuleLink('emailtest', 'email')
        ]);
        
        
        // 设置默认模板
        // $this->setTemplate('module:emailtest/views/templates/front/email.tpl');
        $this->setTemplate('email.tpl');
        // $this->setTemplate('email2.tpl');
        
        
        
        // 调试日志
        PrestaShopLogger::addLog('Template display called', 1);
        
        // 返回父类渲染
        return parent::display();
    }
}
