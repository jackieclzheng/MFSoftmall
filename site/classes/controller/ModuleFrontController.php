<?php
/*
* 2007-2015 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2015 PrestaShop SA
*  @license    http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

/**
 * @since 1.5.0
 */
class ModuleFrontControllerCore extends FrontController
{
	/**
	 * @var Module
	 */
	public $module;

	public function __construct()
	{
		// var_dump("module font controller");
		// die;


		$this->controller_type = 'modulefront';

		$this->module = Module::getInstanceByName(Tools::getValue('module'));
		if (!$this->module->active)
			Tools::redirect('index');
			// // 可以选择返回错误信息而不是重定向
			// die('Module not active');
		$this->page_name = 'module-'.$this->module->name.'-'.Dispatcher::getInstance()->getController();

		parent::__construct();

		$in_base = isset($this->page_name) && is_object(Context::getContext()->theme) && Context::getContext()->theme->hasColumnsSettings($this->page_name);

		$tmp = isset($this->display_column_left) ? (bool)$this->display_column_left : true;
		$this->display_column_left = $in_base ? Context::getContext()->theme->hasLeftColumn($this->page_name) : $tmp;

		$tmp = isset($this->display_column_right) ? (bool)$this->display_column_right : true;
		$this->display_column_right = $in_base ? Context::getContext()->theme->hasRightColumn($this->page_name) : $tmp;

	}

	/**
	 * Assign module template
	 *
	 * @param string $template
	 */
	public function setTemplate($template)
	{
		// var_dump("template");
		// var_dump($template);
		// var_dump("path");
		// var_dump($path);
		// var_dump("get template");
		// var_dump($this->getTemplatePath($template));
		// die;	
		
		if (!$path = $this->getTemplatePath($template))
			throw new PrestaShopException("Template '$template' not found");

		// var_dump("template");
		// var_dump($template);
		// die;	

		$this->template = $path;
	}

	/**
	 * Get path to front office templates for the module
	 *
	 * @return string
	 */
	public function getTemplatePath($template)
	{
		// var_dump("getTemplatePath");
		// $template = "wxpay.tpl";
		// var_dump($template);
		// die;
		// modules/mfgptorderhtmlhome/mfgptorderhtmlhome.php
		// $this->module->name = "mfgptorderhtmlhome";

		// var_dump("getTemplatePath11");
		// var_dump(_PS_THEME_DIR_.'modules/'.$this->module->name.'/'.$template);
		// die; 
		// var_dump("getTemplatePath12");
		// var_dump(PS_THEME_DIR_.'modules/'.$this->module->name.'/views/templates/front/'.$template);
		// var_dump("getTemplatePath13");
		// var_dump(_PS_MODULE_DIR_.$this->module->name.'/views/templates/front/'.$template);
		// die;
		if (Tools::file_exists_cache(_PS_THEME_DIR_.'modules/'.$this->module->name.'/'.$template))
			return _PS_THEME_DIR_.'modules/'.$this->module->name.'/'.$template;
		elseif (Tools::file_exists_cache(_PS_THEME_DIR_.'modules/'.$this->module->name.'/views/templates/front/'.$template))
			return _PS_THEME_DIR_.'modules/'.$this->module->name.'/views/templates/front/'.$template;
		elseif (Tools::file_exists_cache(_PS_MODULE_DIR_.$this->module->name.'/views/templates/front/'.$template))
			return _PS_MODULE_DIR_.$this->module->name.'/views/templates/front/'.$template;

		// var_dump("getTemplatePath2");
		// die;
		return false;
	}
}
