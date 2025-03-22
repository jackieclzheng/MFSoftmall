<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class EmailTest extends Module
{
    public function __construct()
    {
        $this->name = 'emailtest';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = '您的名字';
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = $this->l('Email Test');
        $this->description = $this->l('一个测试发送电子邮件的模块。');
        $this->active = 1;

        $this->ps_versions_compliancy = array('min' => '1.7', 'max' => _PS_VERSION_);
    }

    public function install()
    {
        PrestaShopLogger::addLog('Installing emailtest module', 1);
        
        return parent::install() &&
            $this->registerHook('header') &&
            $this->registerHook('displayHome') &&
            PrestaShopLogger::addLog('Emailtest module installed', 1);
    }

    public function uninstall()
    {
        return parent::uninstall();
    }

    // 在前端页面加载所需的 CSS/JS
    public function hookHeader($params)
    {
        $this->context->controller->addCSS($this->_path . 'views/css/emailtest.css', 'all');
        $this->context->controller->addJS($this->_path . 'views/js/emailtest.js');
    }

    // 示例钩子，可以根据需要更改
    public function hookDisplayHome($params)
    {
        $this->context->smarty->assign(array(
            'module_dir' => $this->_path,
            'emailtest_link' => $this->context->link->getModuleLink('emailtest', 'email')
        ));
        return $this->display(__FILE__, 'views/templates/front/email.tpl');
    }
}
