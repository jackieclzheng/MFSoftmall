<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Emailtest extends Module
{
    public function __construct()
    {
        $this->name = 'emailtest';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Jackie';
        $this->need_instance = 0;
        
        parent::__construct();
        
        $this->displayName = $this->l('邮件测试模块');
        $this->description = $this->l('用于测试邮件发送功能');
    }

    public function install()
    {
        if (!parent::install() || 
            !$this->registerHook('displayHome')) {
            return false;
        }
        return true;
    }

    public function hookDisplayHome()
    {
        if (_PS_MODE_DEV_) {
            try {
                $to = "your-test-email@example.com";
                $subject = "测试邮件 " . date('Y-m-d H:i:s');
                
                $result = Mail::Send(
                    (int)Configuration::get('PS_LANG_DEFAULT'),
                    'test_email',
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

                PrestaShopLogger::addLog(
                    "测试邮件发送" . ($result ? "成功" : "失败"),
                    $result ? 1 : 3,
                    null,
                    'Emailtest'
                );
                
            } catch (Exception $e) {
                PrestaShopLogger::addLog(
                    "邮件发送异常: " . $e->getMessage(),
                    3,
                    null,
                    'Emailtest'
                );
            }
        }
    }

    // 添加配置页面
    public function getContent()
    {
        $output = '';
        
        if (Tools::isSubmit('submit_emailtest')) {
            $this->testEmail();
            $output .= $this->displayConfirmation('测试邮件已发送，请查看日志');
        }
        
        return $output . $this->displayForm();
    }

    // 添加表单
    public function displayForm()
    {
        return '<form action="' . $_SERVER['REQUEST_URI'] . '" method="post">
            <div class="panel">
                <div class="panel-heading">邮件测试</div>
                <button type="submit" name="submit_emailtest" class="btn btn-default">
                    发送测试邮件
                </button>
            </div>
        </form>';
    }

    // 测试方法
    private function testEmail()
    {
        // 将原来 hookDisplayHome 中的测试代码移到这里
        // ...
    }
}
