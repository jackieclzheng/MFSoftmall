<?php
/**
* 2007-2014 PrestaShop
*
* Jms Theme Setting
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

if (!defined('_PS_VERSION_'))
	exit;
class JmsSetting extends Module
{
	private $_html = '';
	private $hookspos = array();
	private $hookalias = array();
	private $_postErrors = array();
	private $_themelayouts = array();
	private $_themeskins = array('ecstasy','flamingo','medium_purple','shamrock');
	private $_themepatterns = array('pattern1','pattern2','pattern3','pattern4','pattern5','pattern6','pattern7','pattern8','pattern9','pattern10','pattern11','pattern12','pattern13');
	private $jmsHooks = array();
	private $fields_options = array();
	public function __construct()
	{
		$this->name = 'jmssetting';
		$this->tab = 'front_office_features';
		$this->version = '1.1';
		$this->author = 'Joommasters';
		$this->need_instance = 0;		
		$this->configure = 'jmssetting';
		$this->bootstrap = true;
		parent::__construct();

		$this->displayName = $this->l('Jms Theme Setting');
		$this->description = $this->l('Setting for jms themes.');
		$this->hookspos = array(
				'displayTop',
				'displayTopColumn',
				'displayTopNav',
				'displayTopRight',
				'displayNav',
				'displaySlideshow',
				'displayTopsl',
				'displayRightColumn',
				'displayLeftColumn',
				'displayHome',
				'displayHomeTabContent',
				'displayBanner',
				'displayFooter',
				'displayBotsl',
				'displayTopContent',
				'displayBotContent',
				'displayFootLeft',
				'displayFootRight'
			); 
		$this->hookscustom = array(				
				'displayTopNav',
				'displayTopRight',				
				'displaySlideshow',
				'displayTopsl',
				'displayBotsl',
				'displayTopContent',
				'displayBotContent',
				'displayFootLeft',
				'displayFootRight'
		);
		$this->hookalias = array(				
				'displayTopNav' => 'topnav',
				'displayTopRight' => 'topright',
				'displaySlideshow' => 'slideshow',
				'displayTopsl' => 'topsl',				
				'displayBotsl' => 'botsl',
				'displayTopContent' => 'topcontent',
				'displayBotContent' => 'botcontent',
				'displayFootLeft' => 'footleft',
				'displayFootRight' => 'footright'
			);	
		$sql = "SHOW TABLES LIKE '"._DB_PREFIX_."jms_hook_module'";	
		if (Db::getInstance()->executeS($sql)) 
		{
			$sql = 'SELECT *
					FROM `'._DB_PREFIX_.'jms_hook_module` WHERE id_shop='.(int)($this->context->shop->id);	
			$result = Db::getInstance()->executeS($sql);
			if ($result)
				foreach ($result as $row)
					$this->jmsHooks[$row['module_id']] = $row['old_hook'];				
		}	
		$this->_themepatterns = $this->getPatternImgs();
	}

	public function install()
	{
		if (parent::install() && $this->registerHook('displayHeader') && $this->registerHook('displayFooter') && $this->_installHook()) 
		{			
			$res = Configuration::updateValue('JMSSETTING_SKIN', '');			
			$res &= Configuration::updateValue('JMSSETTING_WIDTH', '1170');
			$res &= Configuration::updateValue('JMSSETTING_LAYOUT', '');						
			$res &= Configuration::updateValue('JMSSETTING_TOOLS', '1');
			$res &= Configuration::updateValue('JMSSETTING_FONTSIZE', '');
			$res &= Configuration::updateValue('JMSSETTING_CUSTOMFONT', '0');
			$res &= Configuration::updateValue('JMSSETTING_FONT1_SOURCE', 'local');
			$res &= Configuration::updateValue('JMSSETTING_FONT1_LOCAL', 'Arial, Helvetica, sans-serif');
			$res &= Configuration::updateValue('JMSSETTING_FONT1_GOOGLE', '');
			$res &= Configuration::updateValue('JMSSETTING_FONT2_SOURCE', 'local');						
			$res &= Configuration::updateValue('JMSSETTING_FONT2_LOCAL', 'Arial, Helvetica, sans-serif');
			$res &= Configuration::updateValue('JMSSETTING_FONT2_GOOGLE', '');
			$res &= Configuration::updateValue('JMSSETTING_HOVERIMAGE', '0');
			$res &= Configuration::updateValue('JMSSETTING_RATING', '1');
			$res &= Configuration::updateValue('JMSSETTING_QUICKVIEW', '1');
			$res &= Configuration::updateValue('JMSSETTING_ATCOMPARE', '1');
			$res &= Configuration::updateValue('JMSSETTING_ATWISHLIST', '1');
			$res &= Configuration::updateValue('JMSSETTING_HEADER_BG_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_HEADER_BG_IMG', '');
			$res &= Configuration::updateValue('JMSSETTING_HEADER_LI_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_HEADER_TX_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_HEADER_IC_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_BG_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_BG_IMG', '');
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_LI_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_TX_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_IC_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_BG_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_BG_IMG', '');			
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_TX_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_LI_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_LIH_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_IC_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_DROPDOWN_BG_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_SUBMENU_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_GROUP_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_SUBMENUH_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_BG_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_BG_IMG', '');			
			$res &= Configuration::updateValue('JMSSETTING_BODY_LI_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_TX_CL', '');			
			$res &= Configuration::updateValue('JMSSETTING_BODY_LIH_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_PRICE_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_PRODUCTNAME_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_BLOGTITLE_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_BODY_BLOGDATEVIEW_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_BG_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_BG_IMG', '');
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_LI_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_BLOCKTITLE_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_TX_CL', '');
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_IC_CL', '');			
			
			/* Creates tables */
			$res &= $this->createTables();
			$id_tab1 = $this->addTab('Jms Setting', 'dashboard');			
			$this->addTab('Jms Theme Setting', 'module', $id_tab1);			
			$this->addTab('Jms Theme Position', 'theme', $id_tab1);			
			return $res;
		}	
		return false;		
	}
	
	public function uninstall()
	{
		/* Deletes Module */
		if (parent::uninstall())
		{
			$res = $this->deleteTables();			
			/* Unsets configuration */			
			$res &= Configuration::deleteByName('JMSSETTING_SKIN');		
			$res &= Configuration::deleteByName('JMSSETTING_WIDTH');
			$res &= Configuration::deleteByName('JMSSETTING_LAYOUT');
			$res &= Configuration::deleteByName('JMSSETTING_TOOLS');
			$res &= Configuration::deleteByName('JMSSETTING_FONTSIZE');	
			$res &= Configuration::deleteByName('JMSSETTING_CUSTOMFONT');	
			$res &= Configuration::deleteByName('JMSSETTING_FONT1_SOURCE');	
			$res &= Configuration::deleteByName('JMSSETTING_FONT1_LOCAL');
			$res &= Configuration::deleteByName('JMSSETTING_FONT1_GOOGLE');				
			$res &= Configuration::deleteByName('JMSSETTING_FONT2_SOURCE');	
			$res &= Configuration::deleteByName('JMSSETTING_FONT2_LOCAL');
			$res &= Configuration::deleteByName('JMSSETTING_FONT2_GOOGLE');	
			$res &= Configuration::deleteByName('JMSSETTING_HOVERIMAGE');	
			$res &= Configuration::deleteByName('JMSSETTING_QUICKVIEW');	
			$res &= Configuration::deleteByName('JMSSETTING_RATING');	
			$res &= Configuration::deleteByName('JMSSETTING_ATCOMPARE');	
			$res &= Configuration::deleteByName('JMSSETTING_ATWISHLIST');				
			$res &= Configuration::deleteByName('JMSSETTING_HEADER_BG_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_HEADER_BG_IMG');		
			$res &= Configuration::deleteByName('JMSSETTING_HEADER_LI_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_HEADER_TX_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_HEADER_IC_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_TOPBAR_BG_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_TOPBAR_BG_IMG');		
			$res &= Configuration::deleteByName('JMSSETTING_TOPBAR_LI_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_TOPBAR_TX_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_TOPBAR_IC_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_BG_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_BG_IMG');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_TX_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_LI_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_LIH_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_IC_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_DROPDOWN_BG_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_SUBMENU_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_GROUP_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_MAINMENU_SUBMENUH_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_BG_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_BG_IMG');					
			$res &= Configuration::deleteByName('JMSSETTING_BODY_LI_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_TX_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_LIH_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_PRICE_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_PRODUCTNAME_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_BLOGTITLE_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_BODY_BLOGDATEVIEW_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_FOOTER_BG_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_FOOTER_BG_IMG');		
			$res &= Configuration::deleteByName('JMSSETTING_FOOTER_LI_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_FOOTER_BLOCKTITLE_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_FOOTER_TX_CL');		
			$res &= Configuration::deleteByName('JMSSETTING_FOOTER_IC_CL');		
			//remove custom Hook
			$res &= $this->_removeCustomHook();
			$this->removeTab('module');	
			$this->removeTab('theme');				
			$this->removeTab('dashboard');							
			return $res;
		}
		return false;
	}
	protected function createTables()
	{
		/* Slides */
		$res = (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jms_hook_module` (
				`module_id` int(11) NOT NULL,
				 `id_shop` int(11) NOT NULL,
				 `current_hook` varchar(100) NOT NULL,
				 `old_hook` varchar(100) NOT NULL
			) ENGINE=InnoDB DEFAULT CHARSET=latin1;
		');	
		return $res;
	}
	protected function deleteTables()
	{		
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jms_hook_module`;');
		return true;
	}
	
	private function removeTab($class_sfx = '')
	{
		$tabClass = 'Admin'.Tools::ucfirst($this->name).Tools::ucfirst($class_sfx);
		$idTab = Tab::getIdFromClassName($tabClass);
		if ($idTab != 0)
		{
			$tab = new Tab($idTab);
			$tab->delete();
			return true;
		}
		return false;
	}
	
	private function addTab($title, $class_sfx = '', $parent_id = 0)
	{
		$class = 'Admin'.Tools::ucfirst($this->name).Tools::ucfirst($class_sfx);
		@copy(_PS_MODULE_DIR_.$this->name.'/logo.gif', _PS_IMG_DIR_.'t/'.$class.'.gif');
		$_tab = new Tab();
		$_tab->class_name = $class;
		$_tab->module = $this->name;
		$_tab->id_parent = $parent_id;
		$langs = Language::getLanguages(false);
		foreach ($langs as $l)
			$_tab->name[$l['id_lang']] = $title;		
		if ($parent_id == -1)
		{
			$_tab->id_parent = -1;
			$_tab->add();
		}
		else
			$_tab->add(true, false);
		return $_tab->id;
	}
	
	public function headerHTML()
	{
		if (Tools::getValue('controller') != 'AdminModules' && Tools::getValue('configure') != $this->name)
			return;			
	}
	
	public function getContent()
	{
		$this->_html .= $this->headerHTML();
		
		/* Validate & process */
		if (Tools::isSubmit('submitConfig'))
		{						
			if ($this->_postValidation())
			{
				$this->_postProcess();				
				$this->_html .= $this->renderForm();							
			} 
			else
				$this->_html .= $this->renderForm();
		
			$this->clearCache();
		}
		else
			$this->_html .= $this->renderForm();		
		return $this->_html;
	}
	
	private function _postValidation()
	{
		$errors = array();
	
		/* Validation for Slider configuration */
		if (Tools::isSubmit('submitConfig'))
		{
			if (!Validate::isInt(Tools::getValue('JMSSETTING_WIDTH')))
				$errors[] = $this->l('Invalid width');
		}	
		/* Display errors if needed */
		if (count($errors))
		{
			$this->_html .= $this->displayError(implode('<br />', $errors));
			return false;
		}
		/* Returns if validation is ok */
		return true;
	}
	private function _postProcess()
	{
		$errors = array();
		/* Processes Slider */
		if (Tools::isSubmit('submitConfig'))
		{
			$res = Configuration::updateValue('JMSSETTING_SKIN', Tools::getValue('JMSSETTING_SKIN'));
			$res &= Configuration::updateValue('JMSSETTING_WIDTH', (int)Tools::getValue('JMSSETTING_WIDTH'));
			$res &= Configuration::updateValue('JMSSETTING_LAYOUT', Tools::getValue('JMSSETTING_LAYOUT'));			
			$res &= Configuration::updateValue('JMSSETTING_TOOLS', (int)(Tools::getValue('JMSSETTING_TOOLS')));						
			
			$res &= Configuration::updateValue('JMSSETTING_FONTSIZE', Tools::getValue('JMSSETTING_FONTSIZE'));
			$res &= Configuration::updateValue('JMSSETTING_CUSTOMFONT', (int)Tools::getValue('JMSSETTING_CUSTOMFONT'));
			$res &= Configuration::updateValue('JMSSETTING_FONT1_SOURCE', Tools::getValue('JMSSETTING_FONT1_SOURCE'));
			$res &= Configuration::updateValue('JMSSETTING_FONT1_LOCAL', Tools::getValue('JMSSETTING_FONT1_LOCAL'));
			$res &= Configuration::updateValue('JMSSETTING_FONT1_GOOGLE', Tools::getValue('JMSSETTING_FONT1_GOOGLE'));
			$res &= Configuration::updateValue('JMSSETTING_FONT2_SOURCE', Tools::getValue('JMSSETTING_FONT2_SOURCE'));
			$res &= Configuration::updateValue('JMSSETTING_FONT2_LOCAL', Tools::getValue('JMSSETTING_FONT2_LOCAL'));
			$res &= Configuration::updateValue('JMSSETTING_FONT2_GOOGLE', Tools::getValue('JMSSETTING_FONT2_GOOGLE'));
			
			$res &= Configuration::updateValue('JMSSETTING_HOVERIMAGE', (int)Tools::getValue('JMSSETTING_HOVERIMAGE'));
			$res &= Configuration::updateValue('JMSSETTING_QUICKVIEW', (int)Tools::getValue('JMSSETTING_QUICKVIEW'));
			$res &= Configuration::updateValue('JMSSETTING_RATING', (int)Tools::getValue('JMSSETTING_RATING'));
			$res &= Configuration::updateValue('JMSSETTING_ATCOMPARE', (int)Tools::getValue('JMSSETTING_ATCOMPARE'));
			$res &= Configuration::updateValue('JMSSETTING_ATWISHLIST', (int)Tools::getValue('JMSSETTING_ATWISHLIST'));
			
			$res &= Configuration::updateValue('JMSSETTING_HEADER_BG_CL', Tools::getValue('JMSSETTING_HEADER_BG_CL'));
			$res &= Configuration::updateValue('JMSSETTING_HEADER_BG_IMG', Tools::getValue('JMSSETTING_HEADER_BG_IMG'));
			$res &= Configuration::updateValue('JMSSETTING_HEADER_LI_CL', Tools::getValue('JMSSETTING_HEADER_LI_CL'));
			$res &= Configuration::updateValue('JMSSETTING_HEADER_TX_CL', Tools::getValue('JMSSETTING_HEADER_TX_CL'));
			$res &= Configuration::updateValue('JMSSETTING_HEADER_IC_CL', Tools::getValue('JMSSETTING_HEADER_IC_CL'));
			
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_BG_CL', Tools::getValue('JMSSETTING_TOPBAR_BG_CL'));
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_BG_IMG', Tools::getValue('JMSSETTING_TOPBAR_BG_IMG'));
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_LI_CL', Tools::getValue('JMSSETTING_TOPBAR_LI_CL'));
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_TX_CL', Tools::getValue('JMSSETTING_TOPBAR_TX_CL'));
			$res &= Configuration::updateValue('JMSSETTING_TOPBAR_IC_CL', Tools::getValue('JMSSETTING_TOPBAR_IC_CL'));
			
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_BG_CL', Tools::getValue('JMSSETTING_MAINMENU_BG_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_BG_IMG', Tools::getValue('JMSSETTING_MAINMENU_BG_IMG'));			
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_TX_CL', Tools::getValue('JMSSETTING_MAINMENU_TX_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_LI_CL', Tools::getValue('JMSSETTING_MAINMENU_LI_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_LIH_CL', Tools::getValue('JMSSETTING_MAINMENU_LIH_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_IC_CL', Tools::getValue('JMSSETTING_MAINMENU_IC_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_DROPDOWN_BG_CL', Tools::getValue('JMSSETTING_MAINMENU_DROPDOWN_BG_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG', Tools::getValue('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_SUBMENU_CL', Tools::getValue('JMSSETTING_MAINMENU_SUBMENU_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_GROUP_CL', Tools::getValue('JMSSETTING_MAINMENU_GROUP_CL'));
			$res &= Configuration::updateValue('JMSSETTING_MAINMENU_SUBMENUH_CL', Tools::getValue('JMSSETTING_MAINMENU_SUBMENUH_CL'));
			
			$res &= Configuration::updateValue('JMSSETTING_BODY_BG_CL', Tools::getValue('JMSSETTING_BODY_BG_CL'));
			$res &= Configuration::updateValue('JMSSETTING_BODY_BG_IMG', Tools::getValue('JMSSETTING_BODY_BG_IMG'));						
			$res &= Configuration::updateValue('JMSSETTING_BODY_LI_CL', Tools::getValue('JMSSETTING_BODY_LI_CL'));
			$res &= Configuration::updateValue('JMSSETTING_BODY_TX_CL', Tools::getValue('JMSSETTING_BODY_TX_CL'));			
			$res &= Configuration::updateValue('JMSSETTING_BODY_LIH_CL', Tools::getValue('JMSSETTING_BODY_LIH_CL'));
			$res &= Configuration::updateValue('JMSSETTING_BODY_PRICE_CL', Tools::getValue('JMSSETTING_BODY_PRICE_CL'));
			$res &= Configuration::updateValue('JMSSETTING_BODY_PRODUCTNAME_CL', Tools::getValue('JMSSETTING_BODY_PRODUCTNAME_CL'));
			$res &= Configuration::updateValue('JMSSETTING_BODY_BLOGTITLE_CL', Tools::getValue('JMSSETTING_BODY_BLOGTITLE_CL'));
			$res &= Configuration::updateValue('JMSSETTING_BODY_BLOGDATEVIEW_CL', Tools::getValue('JMSSETTING_BODY_BLOGDATEVIEW_CL'));			
			
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_BG_CL', Tools::getValue('JMSSETTING_FOOTER_BG_CL'));
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_BG_IMG', Tools::getValue('JMSSETTING_FOOTER_BG_IMG'));
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_LI_CL', Tools::getValue('JMSSETTING_FOOTER_LI_CL'));
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_TX_CL', Tools::getValue('JMSSETTING_FOOTER_TX_CL'));
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_BLOCKTITLE_CL', Tools::getValue('JMSSETTING_FOOTER_BLOCKTITLE_CL'));
			$res &= Configuration::updateValue('JMSSETTING_FOOTER_IC_CL', Tools::getValue('JMSSETTING_FOOTER_IC_CL'));
			$this->clearCache();
			if (!$res)
				$errors[] = $this->displayError($this->l('The configuration could not be updated.'));			
			else 
			{
				//gen profile css file for theme
				$this->gen_profile_css();
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=6&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
			}	
		}		
		if (count($errors))
			$this->_html .= $this->displayError(implode('<br />', $errors));
		elseif (Tools::isSubmit('savepos'))
		Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=4&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);		
	}
	public function getPatternImgs() 
	{
		$dir = _PS_THEME_DIR_.'img/patterns/';
		
		//get all image files with all extension.
		$files = glob($dir.'*.{jpg,png,gif}', GLOB_BRACE);
		$images = array();
		$i = 0;
		foreach ($files as $img) 
		{
			$images[] = Tools::substr($img, Tools::strlen($dir), Tools::strlen($img) - Tools::strlen($dir));
			$i++;
		}
		return $images;
			
	
	}
	public function gen_profile_css() 
	{				
		$myfile = fopen(_PS_THEME_DIR_.'css/profile.css', 'w');
		$css_content = '';		
		$config = $this->getConfigFieldsValues();	
		//body
		$css_content .= 'body {';
		if ($config['JMSSETTING_BODY_BG_IMG']) 
			$css_content .= 'background-image:url(../img/patterns/'.$config['JMSSETTING_BODY_BG_IMG'].');';		
		elseif ($config['JMSSETTING_BODY_BG_CL']) 		
			$css_content .= 'background-color:#'.$config['JMSSETTING_BODY_BG_CL'].';';		
			
		if ($config['JMSSETTING_BODY_TX_CL']) 		
			$css_content .= 'color:#'.$config['JMSSETTING_BODY_TX_CL'].';';
		
		if ($config['JMSSETTING_FONTSIZE']) 
			$css_content .= 'font-size:'.$config['JMSSETTING_FONTSIZE'].'px;';		
		$css_content .= '}';
		
		if ($config['JMSSETTING_BODY_LI_CL']) 		
			$css_content .= 'a { color:#'.$config['JMSSETTING_BODY_LI_CL'].';}';		
		if ($config['JMSSETTING_BODY_LIH_CL'])		
			$css_content .= 'a:hover,a:focus { color:#'.$config['JMSSETTING_BODY_LIH_CL'].';}';
		
		if ($config['JMSSETTING_BODY_PRICE_CL'])
			$css_content .= '.price { color:#'.$config['JMSSETTING_BODY_PRICE_CL'].';}';
		
		if ($config['JMSSETTING_BODY_PRODUCTNAME_CL'])
			$css_content .= '.product-preview .title a { color:#'.$config['JMSSETTING_BODY_PRODUCTNAME_CL'].';}';
		if ($config['JMSSETTING_BODY_BLOGTITLE_CL'])
			$css_content .= '.blog_posts .title a { color:#'.$config['JMSSETTING_BODY_BLOGTITLE_CL'].';}';
		if ($config['JMSSETTING_BODY_BLOGDATEVIEW_CL'])
			$css_content .= '.blog_posts .add-info { color:#'.$config['JMSSETTING_BODY_BLOGDATEVIEW_CL'].';}';
		//header 	
		$css_content .= 'header {';		 
		if ($config['JMSSETTING_HEADER_BG_IMG'])
			$css_content .= 'background-image:url(../img/patterns/'.$config['JMSSETTING_HEADER_BG_IMG'].');';
		elseif ($config['JMSSETTING_HEADER_BG_CL'])
			$css_content .= 'background-color:#'.$config['JMSSETTING_HEADER_BG_CL'].';';
		if ($config['JMSSETTING_HEADER_TX_CL'])
			$css_content .= 'color:#'.$config['JMSSETTING_HEADER_TX_CL'].';';
		$css_content .= '}';
		if ($config['JMSSETTING_HEADER_LI_CL'])
			$css_content .= 'header a { color:#'.$config['JMSSETTING_HEADER_LI_CL'].';}';
		if ($config['JMSSETTING_HEADER_IC_CL'])
			$css_content .= 'header .fa { color:#'.$config['JMSSETTING_HEADER_IC_CL'].';}';
		//top bar
		$css_content .= '.topbar {';
		if ($config['JMSSETTING_TOPBAR_BG_IMG'])
			$css_content .= 'background-image:url(../img/patterns/'.$config['JMSSETTING_TOPBAR_BG_IMG'].');';
		elseif ($config['JMSSETTING_TOPBAR_BG_CL'])
			$css_content .= 'background-color:#'.$config['JMSSETTING_TOPBAR_BG_CL'].';';
		if ($config['JMSSETTING_TOPBAR_TX_CL'])
			$css_content .= 'color:#'.$config['JMSSETTING_TOPBAR_TX_CL'].';';
		$css_content .= '}';
		if ($config['JMSSETTING_TOPBAR_LI_CL'])
			$css_content .= '.topbar a { color:#'.$config['JMSSETTING_TOPBAR_LI_CL'].';}';
		if ($config['JMSSETTING_TOPBAR_IC_CL'])
			$css_content .= '.topbar .fa { color:#'.$config['JMSSETTING_TOPBAR_IC_CL'].';}';
		//mainmenu
		$css_content .= '.topnav {';
		if ($config['JMSSETTING_MAINMENU_BG_IMG'])
			$css_content .= 'background-image:url(../img/patterns/'.$config['JMSSETTING_MAINMENU_BG_IMG'].');';
		elseif ($config['JMSSETTING_MAINMENU_BG_CL'])
			$css_content .= 'background-color:#'.$config['JMSSETTING_MAINMENU_BG_CL'].';';
		
		if ($config['JMSSETTING_MAINMENU_TX_CL'])
			$css_content .= '.topnav a { color:#'.$config['JMSSETTING_MAINMENU_TX_CL'].';}';
		
		$css_content .= '}';
		if ($config['JMSSETTING_MAINMENU_LI_CL'])
			$css_content .= '.topnav a { color:#'.$config['JMSSETTING_MAINMENU_LI_CL'].';}';
		if ($config['JMSSETTING_MAINMENU_LIH_CL'])
			$css_content .= '.topnav .jms-megamenu .nav > li > a:hover,.topnav .jms-megamenu .nav > li.open > a,.topnav .jms-megamenu .nav > li:hover > a,.topnav .jms-megamenu .nav > li.active > a { color:#'.$config['JMSSETTING_MAINMENU_LIH_CL'].';}';
		
		if ($config['JMSSETTING_MAINMENU_IC_CL'])
			$css_content .= '.topnav .fa { color:#'.$config['JMSSETTING_MAINMENU_IC_CL'].';}';
		if ($config['JMSSETTING_MAINMENU_DROPDOWN_BG_IMG'])
			$css_content .= '.topnav .jms-megamenu .nav > li > .dropdown-menu,.topnav .no-mega .mega-nav > li:hover > ul, .topnav .no-mega .mega-nav > li.open > ul { background:#:url(../img/patterns/'.$config['JMSSETTING_MAINMENU_DROPDOWN_BG_IMG'].');}';		
		elseif ($config['JMSSETTING_MAINMENU_DROPDOWN_BG_CL'])
			$css_content .= '.topnav .jms-megamenu .nav > li > .dropdown-menu,.topnav .no-mega .mega-nav > li:hover > ul, .topnav .no-mega .mega-nav > li.open > ul {background-color:#'.$config['JMSSETTING_MAINMENU_DROPDOWN_BG_CL'].';}';
		
		if ($config['JMSSETTING_MAINMENU_SUBMENU_CL'])
			$css_content .= '.topnav .mega-nav > li > ul > li > ul > li a, .topnav .mega-nav > li > ul > li > a, .topnav .mega-nav > li > a{ color:#'.$config['JMSSETTING_MAINMENU_SUBMENU_CL'].';}';
		
		if ($config['JMSSETTING_MAINMENU_SUBMENUH_CL'])
			$css_content .= '.topnav .mega-nav > li > ul > li > ul > li.open a,.topnav .mega-nav > li > ul > li.open > a,.topnav .mega-nav > li.open > a,.topnav .mega-nav > li > ul > li > ul > li a:hover,.topnav .mega-nav > li > ul > li > a:hover,.topnav .mega-nav > li > a:hover{ color:#'.$config['JMSSETTING_MAINMENU_SUBMENUH_CL'].';}';
		if ($config['JMSSETTING_MAINMENU_GROUP_CL'])
			$css_content .= '.topnav .mega-nav > li > ul > li.group > a, .topnav .mega-nav > li.group > a{ color:#'.$config['JMSSETTING_MAINMENU_GROUP_CL'].';}';
		//footer
		$css_content .= 'footer {';
		if ($config['JMSSETTING_FOOTER_BG_IMG'])
			$css_content .= 'background-image:url(../img/patterns/'.$config['JMSSETTING_FOOTER_BG_IMG'].');';
		elseif ($config['JMSSETTING_FOOTER_BG_CL'])
			$css_content .= 'background-color:#'.$config['JMSSETTING_FOOTER_BG_CL'].';';
		if ($config['JMSSETTING_FOOTER_TX_CL'])
			$css_content .= 'color:#'.$config['JMSSETTING_FOOTER_TX_CL'].';';
		$css_content .= '}';
		if ($config['JMSSETTING_FOOTER_LI_CL'])
			$css_content .= 'footer a { color:#'.$config['JMSSETTING_FOOTER_LI_CL'].';}';
		if ($config['JMSSETTING_FOOTER_BLOCKTITLE_CL'])
			$css_content .= 'footer h4,footer h4 a { color:#'.$config['JMSSETTING_FOOTER_BLOCKTITLE_CL'].';}';
		if ($config['JMSSETTING_FOOTER_IC_CL'])
			$css_content .= 'footer .fa { color:#'.$config['JMSSETTING_FOOTER_IC_CL'].';}';
		
		fwrite($myfile, $css_content);
		fclose($myfile);	
	}
	
	public function gen_usercookie_css() 
	{
		$css_content = '';
		//body		
		$css_content .= 'body {';
		if ($this->context->cookie->body_bg_img) 
			$css_content .= 'background-image:url('.__PS_BASE_URI__.'themes/'._THEME_NAME_.'/img/patterns/'.$this->context->cookie->body_bg_img.');';
		
		elseif ($this->context->cookie->body_bg_color)  		
			$css_content .= 'background-color:#'.$this->context->cookie->body_bg_color.';';
		
		if ($this->context->cookie->body_text_color) 		
			$css_content .= 'color:#'.$this->context->cookie->body_text_color.';';
		
		if ($this->context->cookie->body_fontsize) 
			$css_content .= 'font-size:'.$this->context->cookie->body_fontsize.'px;';
		
		$css_content .= '}';
		if ($this->context->cookie->body_link_color) 
			$css_content .= 'a { color:#'.$this->context->cookie->body_link_color.';}';
		
		if ($this->context->cookie->body_link_hover_color) 		
			$css_content .= 'a:hover,a:focus { color:#'.$this->context->cookie->body_link_hover_color.';}';
		
		if ($this->context->cookie->body_price_color) 		
			$css_content .= '.price { color:#'.$this->context->cookie->body_price_color.';}';
		
		if ($this->context->cookie->body_productname_color) 		
			$css_content .= '.product-preview .title a { color:#'.$this->context->cookie->body_productname_color.';}';
		
		if ($this->context->cookie->body_blogtitle_color) 		
			$css_content .= '.blog_posts .title a { color:#'.$this->context->cookie->body_blogtitle_color.';}';
		
		if ($this->context->cookie->body_dateview_color) 		
			$css_content .= '.blog_posts .add-info { color:#'.$this->context->cookie->body_dateview_color.';}';
		
		//header
		$css_content .= 'header {';
		if ($this->context->cookie->header_bg_img) 		
			$css_content .= 'background-image:url('.__PS_BASE_URI__.'themes/'._THEME_NAME_.'/img/patterns/'.$this->context->cookie->header_bg_img.');';
		
		elseif ($this->context->cookie->header_bg_color) 		
			$css_content .= 'background-color:#'.$this->context->cookie->header_bg_color.';';
		
		if ($this->context->cookie->header_text_color) 		
			$css_content .= 'color:#'.$this->context->cookie->header_text_color.';';
		
		$css_content .= '}';
		if ($this->context->cookie->header_link_color) 		
			$css_content .= 'header a { color:#'.$this->context->cookie->header_link_color.';}';
		
		if ($this->context->cookie->header_icon_color) 		
			$css_content .= 'header .fa { color:#'.$this->context->cookie->header_icon_color.';}';
		
		//topbar
		$css_content .= '.topbar {';
		if ($this->context->cookie->topbar_bg_img) 		
			$css_content .= 'background-image:url('.__PS_BASE_URI__.'themes/'._THEME_NAME_.'/img/patterns/'.$this->context->cookie->topbar_bg_img.');';		
		elseif ($this->context->cookie->topbar_bg_color)
			$css_content .= 'background-color:#'.$this->context->cookie->topbar_bg_color.';';
		
		if ($this->context->cookie->topbar_text_color)
			$css_content .= 'color:#'.$this->context->cookie->topbar_text_color.';';
		
		$css_content .= '}';
		if ($this->context->cookie->topbar_link_color) 		
			$css_content .= '.topbar a { color:#'.$this->context->cookie->topbar_link_color.';}';
		
		if ($this->context->cookie->topbar_icon_color)
			$css_content .= '.topbar .fa { color:#'.$this->context->cookie->topbar_icon_color.';}';
		
		//mainmenu
		$css_content .= '.topnav {';
		if ($this->context->cookie->mainmenu_bg_img) 		
			$css_content .= 'background-image:url('.__PS_BASE_URI__.'themes/'._THEME_NAME_.'/img/patterns/'.$this->context->cookie->mainmenu_bg_img.');';		
		elseif ($this->context->cookie->mainmenu_bg_color)
			$css_content .= 'background-color:#'.$this->context->cookie->mainmenu_bg_color.';';
		
		if ($this->context->cookie->mainmenu_text_color)
			$css_content .= 'color:#'.$this->context->cookie->mainmenu_text_color.';';
		$css_content .= '}';
		if ($this->context->cookie->mainmenu_link_color)
			$css_content .= '.topnav a { color:#'.$this->context->cookie->mainmenu_link_color.';}';
		
		if ($this->context->cookie->mainmenu_link_hover_color) 
			$css_content .= '.topnav .jms-megamenu .nav > li > a:hover,.topnav .jms-megamenu .nav > li.open > a,.topnav .jms-megamenu .nav > li:hover > a,.topnav .jms-megamenu .nav > li.active > a { color:#'.$this->context->cookie->mainmenu_link_hover_color.';}';
		
		if ($this->context->cookie->mainmenu_icon_color) 		
			$css_content .= '.topnav .fa { color:#'.$this->context->cookie->mainmenu_icon_color.';}';
		
		if ($this->context->cookie->mainmenu_submenu_color)
			$css_content .= '.topnav .mega-nav > li > ul > li > ul > li a, .topnav .mega-nav > li > ul > li > a, .topnav .mega-nav > li > a{ color:#'.$this->context->cookie->mainmenu_submenu_color.';}';
		
		if ($this->context->cookie->mainmenu_group_color)
			$css_content .= '.topnav .mega-nav > li > ul > li.group > a, .topnav .mega-nav > li.group > a{ color:#'.$this->context->cookie->mainmenu_submenu_color.';}';
		
		if ($this->context->cookie->mainmenu_submenu_color)
			$css_content .= '.topnav .mega-nav > li > ul > li > ul > li a, .topnav .mega-nav > li > ul > li > a, .topnav .mega-nav > li > a{ color:#'.$this->context->cookie->mainmenu_submenu_color.';}';
		
		if ($this->context->cookie->mainmenu_dropdown_bg_img)
			$css_content .= '.topnav .jms-megamenu .nav > li > .dropdown-menu,.topnav .no-mega .mega-nav > li:hover > ul, .topnav .no-mega .mega-nav > li.open > ul { background-image:url('.__PS_BASE_URI__.'themes/'._THEME_NAME_.'/img/patterns/'.$this->context->cookie->mainmenu_dropdown_bg_img.');}';		
		elseif ($this->context->cookie->mainmenu_bg_color) 		
			$css_content .= '.topnav .jms-megamenu .nav > li > .dropdown-menu,.topnav .no-mega .mega-nav > li:hover > ul, .topnav .no-mega .mega-nav > li.open > ul {background-color:#'.$this->context->cookie->mainmenu_bg_color.';}';
		
		
		//footer
		$css_content .= 'footer {';
		if ($this->context->cookie->footer_bg_img) 		
			$css_content .= 'background-image:url('.__PS_BASE_URI__.'themes/'._THEME_NAME_.'/img/patterns/'.$this->context->cookie->footer_bg_img.');';		
		elseif ($this->context->cookie->footer_bg_color) 		
			$css_content .= 'background-color:#'.$this->context->cookie->footer_bg_color.';';
		
		if ($this->context->cookie->footer_text_color) 		
			$css_content .= 'color:#'.$this->context->cookie->footer_text_color.';';
		
		$css_content .= '}';
		if ($this->context->cookie->footer_link_color) 		
			$css_content .= 'footer a { color:#'.$this->context->cookie->footer_link_color.';}';		
		if ($this->context->cookie->footer_blocktitle_color) 		
			$css_content .= 'footer h4,footer h4 a { color:#'.$this->context->cookie->footer_blocktitle_color.';}';		
		if ($this->context->cookie->footer_icon_color) 		
			$css_content .= 'footer .fa { color:#'.$this->context->cookie->footer_icon_color.';}';
		
		return $css_content;	
	}
	
	public function get_custom_cookie() 
	{
		$config = $this->getConfigFieldsValues();
		$custom_c = array();
		
		//body		
		if ($this->context->cookie->body_bg_color)
			$custom_c['body_bg_color'] = $this->context->cookie->body_bg_color;
		else 
			$custom_c['body_bg_color'] = $config['JMSSETTING_HEADER_BG_CL'];
		
		if ($this->context->cookie->body_bg_img)
			$custom_c['body_bg_img'] = $this->context->cookie->body_bg_img;
		else
			$custom_c['body_bg_img'] = $config['JMSSETTING_BODY_BG_IMG'];
		
		if ($this->context->cookie->body_fontsize)
			$custom_c['body_fontsize'] = $this->context->cookie->body_fontsize;
		else
			$custom_c['body_fontsize'] = $config['JMSSETTING_FONTSIZE'];
		
		if ($this->context->cookie->body_text_color)
			$custom_c['body_text_color'] = $this->context->cookie->body_text_color;
		else
			$custom_c['body_text_color'] = $config['JMSSETTING_BODY_TX_CL'];
				
		if ($this->context->cookie->body_link_color)
			$custom_c['body_link_color'] = $this->context->cookie->body_link_color;
		else
			$custom_c['body_link_color'] = $config['JMSSETTING_BODY_LI_CL'];
		
		if ($this->context->cookie->body_link_hover_color)
			$custom_c['body_link_hover_color'] = $this->context->cookie->body_link_hover_color;
		else
			$custom_c['body_link_hover_color'] = $config['JMSSETTING_BODY_LIH_CL'];
		
		if ($this->context->cookie->body_price_color)
			$custom_c['body_price_color'] = $this->context->cookie->body_price_color;
		else
			$custom_c['body_price_color'] = $config['JMSSETTING_BODY_PRICE_CL'];
		
		if ($this->context->cookie->body_productname_color)
			$custom_c['body_productname_color'] = $this->context->cookie->body_productname_color;
		else
			$custom_c['body_productname_color'] = $config['JMSSETTING_BODY_PRODUCTNAME_CL'];
		
		if ($this->context->cookie->body_blogtitle_color)
			$custom_c['body_blogtitle_color'] = $this->context->cookie->body_blogtitle_color;
		else
			$custom_c['body_blogtitle_color'] = $config['JMSSETTING_BODY_BLOGTITLE_CL'];
		
		if ($this->context->cookie->body_blogtitle_color)
			$custom_c['body_dateview_color'] = $this->context->cookie->body_dateview_color;
		else
			$custom_c['body_dateview_color'] = $config['JMSSETTING_BODY_BLOGDATEVIEW_CL'];
		
		//header
		if ($this->context->cookie->header_bg_color)
			$custom_c['header_bg_color'] = $this->context->cookie->header_bg_color;
		else
			$custom_c['header_bg_color'] = $config['JMSSETTING_HEADER_BG_CL'];
		
		if ($this->context->cookie->header_bg_img)
			$custom_c['header_bg_img'] = $this->context->cookie->header_bg_img;
		else
			$custom_c['header_bg_img'] = $config['JMSSETTING_HEADER_BG_IMG'];
		
		if ($this->context->cookie->header_text_color)
			$custom_c['header_text_color'] = $this->context->cookie->header_text_color;
		else
			$custom_c['header_text_color'] = $config['JMSSETTING_HEADER_TX_CL'];
		
		if ($this->context->cookie->header_link_color)
			$custom_c['header_link_color'] = $this->context->cookie->header_link_color;
		else
			$custom_c['header_link_color'] = $config['JMSSETTING_HEADER_LI_CL'];
		
		if ($this->context->cookie->header_icon_color)
			$custom_c['header_icon_color'] = $this->context->cookie->header_icon_color;
		else
			$custom_c['header_icon_color'] = $config['JMSSETTING_HEADER_IC_CL'];
		
		//topbar
		if ($this->context->cookie->topbar_bg_color)
			$custom_c['topbar_bg_color'] = $this->context->cookie->topbar_bg_color;
		else
			$custom_c['topbar_bg_color'] = $config['JMSSETTING_TOPBAR_BG_CL'];
		
		if ($this->context->cookie->topbar_bg_img)
			$custom_c['topbar_bg_img'] = $this->context->cookie->topbar_bg_img;
		else
			$custom_c['topbar_bg_img'] = $config['JMSSETTING_TOPBAR_BG_IMG'];
		
		if ($this->context->cookie->topbar_text_color)
			$custom_c['topbar_text_color'] = $this->context->cookie->topbar_text_color;
		else
			$custom_c['topbar_text_color'] = $config['JMSSETTING_TOPBAR_TX_CL'];
		
		if ($this->context->cookie->topbar_link_color)
			$custom_c['topbar_link_color'] = $this->context->cookie->topbar_link_color;
		else
			$custom_c['topbar_link_color'] = $config['JMSSETTING_TOPBAR_LI_CL'];
		
		if ($this->context->cookie->topbar_icon_color)
			$custom_c['topbar_icon_color'] = $this->context->cookie->topbar_icon_color;
		else
			$custom_c['topbar_icon_color'] = $config['JMSSETTING_MAINMENU_IC_CL'];
		
		//mainmenu
		if ($this->context->cookie->mainmenu_bg_color)
			$custom_c['mainmenu_bg_color'] = $this->context->cookie->mainmenu_bg_color;
		else
			$custom_c['mainmenu_bg_color'] = $config['JMSSETTING_MAINMENU_BG_CL'];
		
		if ($this->context->cookie->mainmenu_bg_img)
			$custom_c['mainmenu_bg_img'] = $this->context->cookie->mainmenu_bg_img;
		else
			$custom_c['mainmenu_bg_img'] = $config['JMSSETTING_MAINMENU_BG_IMG'];
		
		if ($this->context->cookie->mainmenu_text_color)
			$custom_c['mainmenu_text_color'] = $this->context->cookie->mainmenu_text_color;
		else
			$custom_c['mainmenu_text_color'] = $config['JMSSETTING_MAINMENU_TX_CL'];
		
		if ($this->context->cookie->mainmenu_link_color)
			$custom_c['mainmenu_link_color'] = $this->context->cookie->mainmenu_link_color;
		else
			$custom_c['mainmenu_link_color'] = $config['JMSSETTING_MAINMENU_LI_CL'];
		
		if ($this->context->cookie->mainmenu_link_hover_color)
			$custom_c['mainmenu_link_hover_color'] = $this->context->cookie->mainmenu_link_hover_color;
		else
			$custom_c['mainmenu_link_hover_color'] = $config['JMSSETTING_MAINMENU_LIH_CL'];
		
		if ($this->context->cookie->mainmenu_icon_color)
			$custom_c['mainmenu_icon_color'] = $this->context->cookie->mainmenu_icon_color;
		else
			$custom_c['mainmenu_icon_color'] = $config['JMSSETTING_MAINMENU_IC_CL'];
		
		if ($this->context->cookie->mainmenu_dropdown_bg_color)
			$custom_c['mainmenu_dropdown_bg_color'] = $this->context->cookie->mainmenu_dropdown_bg_color;
		else
			$custom_c['mainmenu_dropdown_bg_color'] = $config['JMSSETTING_MAINMENU_DROPDOWN_BG_CL'];
		
		if ($this->context->cookie->mainmenu_dropdown_bg_img)
			$custom_c['mainmenu_dropdown_bg_img'] = $this->context->cookie->mainmenu_dropdown_bg_img;
		else
			$custom_c['mainmenu_dropdown_bg_img'] = $config['JMSSETTING_MAINMENU_DROPDOWN_BG_IMG'];
		
		if ($this->context->cookie->mainmenu_submenu_color)
			$custom_c['mainmenu_submenu_color'] = $this->context->cookie->mainmenu_submenu_color;
		else
			$custom_c['mainmenu_submenu_color'] = $config['JMSSETTING_MAINMENU_SUBMENU_CL'];
		
		if ($this->context->cookie->mainmenu_submenu_hover_color)
			$custom_c['mainmenu_submenu_hover_color'] = $this->context->cookie->mainmenu_submenu_hover_color;
		else
			$custom_c['mainmenu_submenu_hover_color'] = $config['JMSSETTING_MAINMENU_SUBMENUH_CL'];
		
		if ($this->context->cookie->mainmenu_group_color)
			$custom_c['mainmenu_group_color'] = $this->context->cookie->mainmenu_group_color;
		else
			$custom_c['mainmenu_group_color'] = $config['JMSSETTING_MAINMENU_GROUP_CL'];
		//footer
		if ($this->context->cookie->footer_bg_color)
			$custom_c['footer_bg_color'] = $this->context->cookie->footer_bg_color;
		else
			$custom_c['footer_bg_color'] = $config['JMSSETTING_FOOTER_BG_CL'];
		
		if ($this->context->cookie->footer_bg_img)
			$custom_c['footer_bg_img'] = $this->context->cookie->footer_bg_img;
		else
			$custom_c['footer_bg_img'] = $config['JMSSETTING_FOOTER_BG_IMG'];
		
		if ($this->context->cookie->footer_text_color)
			$custom_c['footer_text_color'] = $this->context->cookie->footer_text_color;
		else
			$custom_c['footer_text_color'] = $config['JMSSETTING_FOOTER_TX_CL'];
		
		if ($this->context->cookie->footer_link_color)
			$custom_c['footer_link_color'] = $this->context->cookie->footer_link_color;
		else
			$custom_c['footer_link_color'] = $config['JMSSETTING_FOOTER_LI_CL'];
		
		if ($this->context->cookie->footer_blocktitle_color)
			$custom_c['footer_blocktitle_color'] = $this->context->cookie->footer_blocktitle_color;
		else
			$custom_c['footer_blocktitle_color'] = $config['JMSSETTING_FOOTER_BLOCKTITLE_CL'];
		
		if ($this->context->cookie->footer_icon_color)
			$custom_c['footer_icon_color'] = $this->context->cookie->footer_icon_color;
		else
			$custom_c['footer_icon_color'] = $config['JMSSETTING_FOOTER_IC_CL'];
		
		return $custom_c;
	}
	public function clearCache()
	{
		$this->_clearCache('jmssetting.tpl');
	}
	public function JmsaddHookAlias($hook_name, $hook_alias) 
	{
			$res = true;
			$res &= Db::getInstance()->insert('hook_alias', array('alias' => $hook_alias,'name' =>$hook_name));
			return $res;
	}
	
	private function _installHook()
	{
		$res = true;
		$hookspos = $this->hookspos;
		$hookalias = $this->hookalias;
		foreach ($hookspos as $hook)
		{
			$id_hook = (int)Hook::getIdByName($hook);
			if ($id_hook <= 0)
			{
				$new_hook = new Hook();
				$new_hook->name = pSQL($hook);
				$new_hook->title = pSQL($hook);
				$new_hook->position = 1;
				$res &= $new_hook->add();				
				$res &= $this->JmsaddHookAlias($hook, $hookalias[$hook]);
			}
		}
		return $res;
	}	
	
	private function _removeCustomHook()
	{
		$_res = true;
		$hookscustom = $this->hookscustom;		
		foreach ($hookscustom as $hook)
		{
			$id_hook = Hook::getIdByName($hook);		
			if ($id_hook)
			{
				$_res &= Db::getInstance()->delete('hook_module', 'id_hook='.$id_hook);
				$_res &= Db::getInstance()->delete('hook_module_exceptions', 'id_hook='.$id_hook);				 
				$_res &= Db::getInstance()->delete('hook', 'id_hook='.$id_hook);
				$_res &= Db::getInstance()->delete('hook_alias', "name='".$hook."'");
			} 
		}
		return $_res;
	}
	
	public function exec($hook_name, $hook_args = array(), $id_module = null)	
	{	
		
		// var_dump("Jms begin");
		// var_dump($hook_name);
		// Check arguments validity
		if (($id_module && !is_numeric($id_module)) || !Validate::isHookName($hook_name))
			// var_dump("hook exec01");
			throw new PrestaShopException('Invalid id_module or hook_name');

		// If no modules associated to hook_name or recompatible hook name, we stop the function
	
		if (!$module_list = Hook::getHookModuleExecList($hook_name))
			// var_dump("hook exec02");
			// var_dump($module_list);
			return '';
		
		// Check if hook exists
		if (!$id_hook = Hook::getIdByName($hook_name))
			// var_dump("hook exec03");
			return false;
		
		// Store list of executed hooks on this page
		Hook::$executed_hooks[$id_hook] = $hook_name;
			
		$live_edit = false;
		$context = Context::getContext();
		if (!isset($hook_args['cookie']) || !$hook_args['cookie'])
			$hook_args['cookie'] = $context->cookie;
		if (!isset($hook_args['cart']) || !$hook_args['cart'])
			$hook_args['cart'] = $context->cart;

		$retro_hook_name = Hook::getRetroHookName($hook_name);

		// var_dump($retro_hook_name);
		// Look on modules list
		$altern = 0;
		$output = '';

		// var_dump($module_list);

		foreach ($module_list as $array)
		{			
			// var_dump("begin foreach");
			// var_dump($id_module);
			// var_dump($array['id_module']);
			// var_dump($id_module && $id_module != $array['id_module']);	
			// Check errors
			if ($id_module && $id_module != $array['id_module'])
				// var_dump("begin foreach01");
				continue;

			// var_dump("get instance by name");
			// var_dump(Module::getInstanceByName($array['module']));

			if (!($moduleInstance = Module::getInstanceByName($array['module'])))
				// var_dump("begin foreach02");
				continue;
			
			// var_dump("begin foreach2");	
			// Check permissions
			$exceptions = $moduleInstance->getExceptions($array['id_hook']);
			if (in_array(Dispatcher::getInstance()->getController(), $exceptions))
				continue;
			if (Validate::isLoadedObject($context->employee) && !$moduleInstance->getPermission('view', $context->employee))
				continue;
			
			// Check which / if method is callable
			
			// var_dump("begin foreach3");
			$hook_callable = is_callable(array($moduleInstance, 'hook'.$hook_name));
			
			// var_dump("hook callable");
			// var_dump($hook_callable);

			$ohook = $orhook = '';
			$hook_retro_callable = is_callable(array($moduleInstance, 'hook'.$retro_hook_name));
			
			// var_dump("hook retro callable");
			// var_dump($hook_retro_callable);
			// var_dump($moduleInstance->id);
			// var_dump($this->jmsHooks);

			if (array_key_exists($moduleInstance->id, $this->jmsHooks))
			{
				// var_dump("begin foreach4");
				$ohook = Hook::getRetroHookName($this->jmsHooks[$moduleInstance->id]);				
				$orhook = ($this->jmsHooks[$moduleInstance->id]);				
				$hook_callable = is_callable(array($moduleInstance, 'hook'.$orhook));				
				$hook_retro_callable = is_callable(array($moduleInstance, 'hook'.$ohook));
				// var_dump("begin foreach5");
								
			} 
			else if (in_array($hook_name, array('displayTopRight','displayTopNav','displaySlideshow','displayTopsl','displayTopContent')))
			{
				// var_dump("begin foreach6");
				$jms_old_hook = 'Top';
				$jms_retro_hook = Hook::getRetroHookName($jms_old_hook);
				$hook_callable = is_callable(array($moduleInstance, 'hook'.$jms_old_hook));
				$hook_retro_callable = is_callable(array($moduleInstance, 'hook'.$jms_retro_hook));
				// var_dump("begin foreach7");
						
			} 
			else if (in_array($hook_name, array('displayBotsl','displayFootLeft','displayFootRight','displayBotContent')))
			{				
				// var_dump("begin foreach8");
				$jms_old_hook = 'Footer';
				$jms_retro_hook = Hook::getRetroHookName($jms_old_hook);
				$hook_callable = is_callable(array($moduleInstance, 'hook'.$jms_old_hook));
				$hook_retro_callable = is_callable(array($moduleInstance, 'hook'.$jms_retro_hook));
				// var_dump("begin foreach9");
			}
				
			if (($hook_callable || $hook_retro_callable || $jms_retro_hook) && Module::preCall($moduleInstance->name))
			{
			
				// var_dump("begin foreach10");
				$hook_args['altern'] = ++$altern;
				if (array_key_exists($moduleInstance->id, $this->jmsHooks)) 
				{
					
					// var_dump("begin foreach11");
					if ($hook_callable){
						// var_dump("begin foreach11-1");
						$display = $moduleInstance->{'hook'.$orhook}($hook_args);
					}
					else if ($hook_retro_callable){
						// var_dump("begin foreach11-2");
						$display = $moduleInstance->{'hook'.$ohook}($hook_args);
					}
				}
				else 
				{
					// var_dump("begin foreach12");
					// Call hook method
					if ($hook_callable)
						$display = $moduleInstance->{'hook'.$jms_old_hook}($hook_args);		
					else if ($hook_retro_callable)				
						$display = $moduleInstance->{'hook'.$jms_retro_hook}($hook_args);
					
				}
				// Live edit
				if ($array['live_edit'] && Tools::isSubmit('live_edit') && Tools::getValue('ad') && Tools::getValue('liveToken') == Tools::getAdminToken('AdminModulesPositions'.(int)Tab::getIdFromClassName('AdminModulesPositions').(int)Tools::getValue('id_employee')))
				{
					// var_dump("begin foreach13");
					$live_edit = true;
					$output .= self::wrapLiveEdit($display, $moduleInstance, $array['id_hook']);
				}
				else
					// var_dump("begin foreach14");
					$output .= $display;
			}

		}

		// var_dump("JMS end");
		// var_dump($output);
		// Return html string
		return ($live_edit ? '<script type="text/javascript">hooks_list.push(\''.$hook_name.'\'); </script>
				<div id="'.$hook_name.'" class="dndHook" style="min-height:50px">' : '').$output.($live_edit ? '</div>' : '');
	}
	public function renderForm()
	{	
		$this->context->controller->addCSS(($this->_path).'css/colorpicker.css', 'all');
		$this->context->controller->addJS(($this->_path).'js/colorpicker.js', 'all');
		$this->context->controller->addJS(($this->_path).'js/admin_script.js', 'all');
		$this->context->controller->addCSS(($this->_path).'css/admin_style.css', 'all');	
		$fonts = array(
			array('id' => 'Verdana', 'font' => htmlspecialchars('Verdana, Geneva, sans-serif'), 'name' => 'Verdana'),
			array('id' => 'Georgia', 'font' => htmlspecialchars('Georgia, "Times New Roman", Times, serif'), 'name' => 'Georgia'),
			array('id' => 'Arial', 'font' => htmlspecialchars('Arial, Helvetica, sans-serif'), 'name' => 'Arial'),
			array('id' => 'Impact', 'font' => htmlspecialchars('Impact, Arial, Helvetica, sans-serif'), 'name' => 'Impact'),
			array('id' => 'Tahoma', 'font' => htmlspecialchars('Tahoma, Geneva, sans-serif'), 'name' => 'Tahoma'),
			array('id' => 'Trebuchet', 'font' => htmlspecialchars('"Trebuchet MS", Arial, Helvetica, sans-serif'), 'name' => 'Trebuchet MS'),
			array('id' => 'Arial', 'font' => htmlspecialchars('"Arial Black", Gadget, sans-serif'), 'name' => 'Arial Black'),
			array('id' => 'Times', 'font' => htmlspecialchars('Times, "Times New Roman", serif'), 'name' => 'Times'),
			array('id' => 'Palatino', 'font' => htmlspecialchars('"Palatino Linotype", "Book Antiqua", Palatino, serif'), 'name' => 'Palatino Linotype'),
			array('id' => 'Lucida', 'font' => htmlspecialchars('"Lucida Sans Unicode", "Lucida Grande", sans-serif'), 'name' => 'Lucida Sans Unicode'),
			array('id' => 'MS', 'font' => htmlspecialchars('"MS Serif", "New York", serif'), 'name' => 'MS Serif'),
			array('id' => 'Comic', 'font' => htmlspecialchars('"Comic Sans MS", cursive'), 'name' => 'Comic Sans MS'),
			array('id' => 'Courier', 'font' => htmlspecialchars('"Courier New", Courier, monospace'), 'name' => 'Courier New'),
			array('id' => 'Lucida', 'font' => htmlspecialchars('"Lucida Console", Monaco, monospace'), 'name' => 'Lucida Console')
		);	
		$general_fields = array();	
		$_layouts = array();
		foreach ($this->_themelayouts as $ltkey => $ltvalue)
			$_layouts[] = array('id' => $ltkey, 'name' => $ltvalue);		
		$general_fields = array(
			array(
				'type' => 'theme_skin',
				'label' => $this->l('Theme Skin'),
				'name' => 'JMSSETTING_SKIN',						
				'img_list' => $this->_themeskins,
				'selected' => Configuration::get('JMSSETTING_SKIN'),
				'default_img' => true,	
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/skin-icons',
				'tab' => 'general'	
			),					
			array(
				'type' => 'text',
				'label' => $this->l('Theme Width'),
				'name' => 'JMSSETTING_WIDTH',
				'desc' => $this->l('Width(in pixel) default for theme'),
				'class' => ' fixed-width-xl',
				'tab' => 'general'	
			),
			array(
				'type' => 'select',
				'label' => $this->l('Theme Layout'),
				'name' => 'JMSSETTING_LAYOUT',						
				'options' => array('query' => $_layouts,'id' => 'id','name' => 'name'),
				'tab' => 'general'	
			),		
			array(
				'type' => 'switch',
				'label' => $this->l('Setting Panel'),
				'name' => 'JMSSETTING_TOOLS',
				'desc' => $this->l('Show or Hide setting panel on front.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Enabled')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('Disabled'))
				),
				'tab' => 'general'	
			),	
			array(
				'type' => 'select',
				'label' => $this->l('Font Size'),
				'name' => 'JMSSETTING_FONTSIZE',						
				'options' => array('query' => array(0 => array('id' => '','name'=>'INHERIT'),1 => array('id' => '9','name'=>'9px'),2 => array('id' => '10','name'=>'10px'),3 => array('id' => '11','name'=>'11px'),4 => array('id' => '12','name'=>'12px'),5 => array('id' => '13','name'=>'13px'),6 => array('id' => '14','name'=>'14px'),7 => array('id' => '15','name'=>'15px'),8 => array('id' => '16','name'=>'16px')),'name' => 'name'),
				'tab' => 'fonts'
			),
			array(
				'type' => 'switch',
				'label' => $this->l('Use Custom Font'),
				'name' => 'JMSSETTING_CUSTOMFONT',
				'desc' => $this->l('Show or Hide setting panel on front.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Yes')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('No'))
				),
				'tab' => 'fonts'	
			),
			array(
				'type' => 'select',
				'label' => $this->l('Font 1 Source'),
				'name' => 'JMSSETTING_FONT1_SOURCE',
				'options' => array('query' => array(0 => array('id' => 'local','name'=>'Local'),1 => array('id' => 'google','name'=>'Google Fonts')),'id' => 'id','name' => 'name'),
				'tab' => 'fonts',
				'class' => 'fontsource'	
			),
			array(
				'type' => 'select',
				'label' => $this->l('Font 1 Local'),
				'name' => 'JMSSETTING_FONT1_LOCAL',
				'default' => 'Arial',
				'options' => array('query' => $fonts, 'id' => 'id', 'name' => 'name'),
				'tab' => 'fonts',
				'class' => 'localfont'
			),
			array(
				'type' => 'text',
				'label' => $this->l('Font 1 Google Link'),
				'name' => 'JMSSETTING_FONT1_GOOGLE',
				'class' => 'googlefont',
				'desc' => 'Example: http://fonts.googleapis.com/css?family=Roboto+Slab:100,700,400,300',
				'tab' => 'fonts',
			),
			array(
				'type' => 'select',
				'label' => $this->l('Font 2 Source'),
				'name' => 'JMSSETTING_FONT2_SOURCE',
				'options' => array('query' => array(0 => array('id' => 'local','name'=>'Local'),1 => array('id' => 'google','name'=>'Google Fonts')),'id' => 'id','name' => 'name'),
				'tab' => 'fonts',
				'class' => 'fontsource'	
			),
			array(
				'type' => 'select',
				'label' => $this->l('Font 2 Local'),
				'name' => 'JMSSETTING_FONT2_LOCAL',
				'default' => 'Arial',
				'options' => array('query' => $fonts, 'id' => 'id', 'name' => 'name'),
				'tab' => 'fonts',
				'class' => 'localfont'
			),
			array(
				'type' => 'text',
				'label' => $this->l('Font 2 Google Link'),
				'name' => 'JMSSETTING_FONT2_GOOGLE',
				'class' => 'googlefont',
				'desc' => 'Example: http://fonts.googleapis.com/css?family=Roboto+Slab:100,700,400,300',
				'tab' => 'fonts',
			),
			array(
				'type' => 'switch',
				'label' => $this->l('Hover Image On Product List'),
				'name' => 'JMSSETTING_HOVERIMAGE',
				'desc' => $this->l('Enable/Disable Hover Effect to show second Image.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Yes')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('No'))
				),
				'tab' => 'productlist_op'	
			),
			array(
				'type' => 'switch',
				'label' => $this->l('Show Rating'),
				'name' => 'JMSSETTING_RATING',
				'desc' => $this->l('Show/Hide Rating.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Show')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('Hide'))
				),
				'tab' => 'productlist_op'	
			),	
			array(
				'type' => 'switch',
				'label' => $this->l('Quick View'),
				'name' => 'JMSSETTING_QUICKVIEW',
				'desc' => $this->l('Enable/Disable Quick View function.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Enable')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('Disable'))
				),
				'tab' => 'productlist_op'	
			),	
			array(
				'type' => 'switch',
				'label' => $this->l('Add To Compare'),
				'name' => 'JMSSETTING_ATCOMPARE',
				'desc' => $this->l('Enable/Disable Add To Compare.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Enable')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('Disable'))
				),
				'tab' => 'productlist_op'	
			),
			array(
				'type' => 'switch',
				'label' => $this->l('Add To Wishlist'),
				'name' => 'JMSSETTING_ATWISHLIST',
				'desc' => $this->l('Enable/Disable Add To Wishlist.'),
				'values'    => array(
					array('id'    => 'active_on','value' => 1,'label' => $this->l('Enable')),
					array('id'    => 'active_off','value' => 0,'label' => $this->l('Disable'))
				),
				'tab' => 'productlist_op'	
			),
		);
		/* RENDER */
		$this->fields_options[0]['form'] = array(
			'tinymce' => true,
			'tabs' => array('general' => 'General','fonts' => 'Fonts','productlist_op' => 'Product List'),
			'legend' => array('title' => '<span class="label label-info">'.$this->l('General Setting').'</span>','icon' => 'icon-cogs',),
			'description' => 'General Setting : Theme Skin, Layout, Setting Panel show hide on frontend, ...',
			'input' => $general_fields,
			'submit' => array('title' => $this->l('Save'), 'class' => 'button btn btn-primary'),
		);
		
		$custom_fields = array();	
		$custom_fields = array(
			array(
				'type' => 'pick_color',
				'label' => $this->l('Background Color'),
				'name' => 'JMSSETTING_HEADER_BG_CL',													
				'tab' => 'header_cs'							
			),
			array(
				'type' => 'pick_img',
				'label' => $this->l('Background Image'),
				'name' => 'JMSSETTING_HEADER_BG_IMG',
				'img_list' => $this->_themepatterns,
				'selected' => Configuration::get('JMSSETTING_HEADER_BG_IMG'),
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/img/patterns',
				'tab' => 'header_cs'
			),					
			array(
				'type' => 'pick_color',
				'label' => $this->l('Text Color'),
				'name' => 'JMSSETTING_HEADER_TX_CL',						
				'tab' => 'header_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Color'),
				'name' => 'JMSSETTING_HEADER_LI_CL',						
				'tab' => 'header_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Icon Color'),
				'name' => 'JMSSETTING_HEADER_IC_CL',						
				'tab' => 'header_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Background Color'),
				'name' => 'JMSSETTING_BODY_BG_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_img',
				'label' => $this->l('Background Image'),
				'name' => 'JMSSETTING_BODY_BG_IMG',
				'img_list' => $this->_themepatterns,
				'selected' => Configuration::get('JMSSETTING_BODY_BG_IMG'),
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/img/patterns',
				'tab' => 'body_cs'
			),			
			array(
				'type' => 'pick_color',
				'label' => $this->l('Text Color'),
				'name' => 'JMSSETTING_BODY_TX_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Color'),
				'name' => 'JMSSETTING_BODY_LI_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Hover Color'),
				'name' => 'JMSSETTING_BODY_LIH_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Price Color'),
				'name' => 'JMSSETTING_BODY_PRICE_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Product Name Color'),
				'name' => 'JMSSETTING_BODY_PRODUCTNAME_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Blog Title Color'),
				'name' => 'JMSSETTING_BODY_BLOGTITLE_CL',
				'tab' => 'body_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Blog Date/View Color'),
				'name' => 'JMSSETTING_BODY_BLOGDATEVIEW_CL',
				'tab' => 'body_cs'
			),	
			array(
				'type' => 'pick_color',
				'label' => $this->l('Background Color'),
				'name' => 'JMSSETTING_TOPBAR_BG_CL',						
				'tab' => 'topbar_cs'							
			),	
			array(
				'type' => 'pick_img',
				'label' => $this->l('Background Image'),
				'name' => 'JMSSETTING_TOPBAR_BG_IMG',
				'img_list' => $this->_themepatterns,
				'selected' => Configuration::get('JMSSETTING_TOPBAR_BG_IMG'),
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/img/patterns',
				'tab' => 'topbar_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Text Color'),
				'name' => 'JMSSETTING_TOPBAR_TX_CL',						
				'tab' => 'topbar_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Color'),
				'name' => 'JMSSETTING_TOPBAR_LI_CL',						
				'tab' => 'topbar_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Icon Color'),
				'name' => 'JMSSETTING_TOPBAR_IC_CL',						
				'tab' => 'topbar_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Background Color'),
				'name' => 'JMSSETTING_MAINMENU_BG_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_img',
				'label' => $this->l('Background Image'),
				'name' => 'JMSSETTING_MAINMENU_BG_IMG',
				'img_list' => $this->_themepatterns,
				'selected' => Configuration::get('JMSSETTING_MAINMENU_BG_IMG'),
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/img/patterns',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Text Color'),
				'name' => 'JMSSETTING_MAINMENU_TX_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Color'),
				'name' => 'JMSSETTING_MAINMENU_LI_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Hover Color'),
				'name' => 'JMSSETTING_MAINMENU_LIH_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Icon Color'),
				'name' => 'JMSSETTING_MAINMENU_IC_CL',
				'tab' => 'mainmenu_cs'
			),					
			array(
				'type' => 'pick_color',
				'label' => $this->l('SubMenu Link Color'),
				'name' => 'JMSSETTING_MAINMENU_SUBMENU_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('SubMenu Link Hover Color'),
				'name' => 'JMSSETTING_MAINMENU_SUBMENUH_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Dropdown Background Color'),
				'name' => 'JMSSETTING_MAINMENU_DROPDOWN_BG_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_img',
				'label' => $this->l('Dropdown Background Image'),
				'name' => 'JMSSETTING_MAINMENU_DROPDOWN_BG_IMG',
				'img_list' => $this->_themepatterns,
				'selected' => Configuration::get('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG'),
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/img/patterns',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Group Color'),
				'name' => 'JMSSETTING_MAINMENU_GROUP_CL',
				'tab' => 'mainmenu_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Background Color'),
				'name' => 'JMSSETTING_FOOTER_BG_CL',						
				'tab' => 'footer_cs'
			),
			array(
				'type' => 'pick_img',
				'label' => $this->l('Background Image'),
				'name' => 'JMSSETTING_FOOTER_BG_IMG',
				'img_list' => $this->_themepatterns,
				'selected' => Configuration::get('JMSSETTING_FOOTER_BG_IMG'),
				'img_url' => $this->context->shop->getBaseURL().'themes/'._THEME_NAME_.'/img/patterns',
				'tab' => 'footer_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Block Title Color'),
				'name' => 'JMSSETTING_FOOTER_BLOCKTITLE_CL',
				'tab' => 'footer_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Text Color'),
				'name' => 'JMSSETTING_FOOTER_TX_CL',						
				'tab' => 'footer_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Link Color'),
				'name' => 'JMSSETTING_FOOTER_LI_CL',						
				'tab' => 'footer_cs'
			),
			array(
				'type' => 'pick_color',
				'label' => $this->l('Icon Color'),
				'name' => 'JMSSETTING_FOOTER_IC_CL',						
				'tab' => 'footer_cs'
			),
		);
		/* RENDER */
		$this->fields_options[1]['form'] = array(
			'tinymce' => true,
			'tabs' => array('body_cs' => 'Body','header_cs' => 'Header','topbar_cs' => 'Topbar','mainmenu_cs' => 'Main Menu','footer_cs' => 'Footer'),
			'legend' => array('title' => '<span class="label label-info">'.$this->l('Theme Customize').'</span>','icon' => 'icon-pencil',),
			'description' => 'Theme Custom Config : Unlimit to customize background, color for site layout ...',
			'input' => $custom_fields,
			'submit' => array('title' => $this->l('Save'), 'class' => 'button btn btn-primary'),
		);
		
		$helper = new HelperForm();
		$helper->show_toolbar = false;		
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->module = $this;
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitConfig';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
		$helper->token = Tools::getAdminTokenLite('AdminModules');		
		
		$helper->tpl_vars = array(			
			'base_url' => $this->context->shop->getBaseURL(),			
			'fields_value' => $this->getConfigFieldsValues(),						
		);

		$helper->override_folder = '/';		
		//return $helper->generateForm(array($fields_form));
		return $helper->generateForm($this->fields_options);
	}

	public function getConfigFieldsValues()
	{
		return array(
			'JMSSETTING_SKIN' => Tools::getValue('JMSSETTING_SKIN', Configuration::get('JMSSETTING_SKIN')),
			'JMSSETTING_WIDTH' => Tools::getValue('JMSSETTING_WIDTH', Configuration::get('JMSSETTING_WIDTH')),
			'JMSSETTING_LAYOUT' => Tools::getValue('JMSSETTING_LAYOUT', Configuration::get('JMSSETTING_LAYOUT')),			
			'JMSSETTING_TOOLS' => Tools::getValue('JMSSETTING_TOOLS', Configuration::get('JMSSETTING_TOOLS')),			
			
			'JMSSETTING_FONTSIZE' => Tools::getValue('JMSSETTING_FONTSIZE', Configuration::get('JMSSETTING_FONTSIZE')),
			'JMSSETTING_CUSTOMFONT' => Tools::getValue('JMSSETTING_CUSTOMFONT', Configuration::get('JMSSETTING_CUSTOMFONT')),
			'JMSSETTING_FONT1_SOURCE' => Tools::getValue('JMSSETTING_FONT1_SOURCE', Configuration::get('JMSSETTING_FONT1_SOURCE')),
			'JMSSETTING_FONT1_LOCAL' => Tools::getValue('JMSSETTING_FONT1_LOCAL', Configuration::get('JMSSETTING_FONT1_LOCAL')),
			'JMSSETTING_FONT1_GOOGLE' => Tools::getValue('JMSSETTING_FONT1_GOOGLE', Configuration::get('JMSSETTING_FONT1_GOOGLE')),
			'JMSSETTING_FONT2_SOURCE' => Tools::getValue('JMSSETTING_FONT2_SOURCE', Configuration::get('JMSSETTING_FONT2_SOURCE')),
			'JMSSETTING_FONT2_LOCAL' => Tools::getValue('JMSSETTING_FONT2_LOCAL', Configuration::get('JMSSETTING_FONT2_LOCAL')),
			'JMSSETTING_FONT2_GOOGLE' => Tools::getValue('JMSSETTING_FONT2_GOOGLE', Configuration::get('JMSSETTING_FONT2_GOOGLE')),
			
			'JMSSETTING_HOVERIMAGE' => Tools::getValue('JMSSETTING_HOVERIMAGE', Configuration::get('JMSSETTING_HOVERIMAGE')),
			'JMSSETTING_QUICKVIEW' => Tools::getValue('JMSSETTING_QUICKVIEW', Configuration::get('JMSSETTING_QUICKVIEW')),
			'JMSSETTING_RATING' => Tools::getValue('JMSSETTING_RATING', Configuration::get('JMSSETTING_RATING')),
			'JMSSETTING_ATCOMPARE' => Tools::getValue('JMSSETTING_ATCOMPARE', Configuration::get('JMSSETTING_ATCOMPARE')),
			'JMSSETTING_ATWISHLIST' => Tools::getValue('JMSSETTING_ATWISHLIST', Configuration::get('JMSSETTING_ATWISHLIST')),
			
			'JMSSETTING_HEADER_BG_CL' => Tools::getValue('JMSSETTING_HEADER_BG_CL', Configuration::get('JMSSETTING_HEADER_BG_CL')),
			'JMSSETTING_HEADER_BG_IMG' => Tools::getValue('JMSSETTING_HEADER_BG_IMG', Configuration::get('JMSSETTING_HEADER_BG_IMG')),
			'JMSSETTING_HEADER_LI_CL' => Tools::getValue('JMSSETTING_HEADER_LI_CL', Configuration::get('JMSSETTING_HEADER_LI_CL')),
			'JMSSETTING_HEADER_TX_CL' => Tools::getValue('JMSSETTING_HEADER_TX_CL', Configuration::get('JMSSETTING_HEADER_TX_CL')),
			'JMSSETTING_HEADER_IC_CL' => Tools::getValue('JMSSETTING_HEADER_IC_CL', Configuration::get('JMSSETTING_HEADER_IC_CL')),
				
			'JMSSETTING_TOPBAR_BG_CL' => Tools::getValue('JMSSETTING_TOPBAR_BG_CL', Configuration::get('JMSSETTING_TOPBAR_BG_CL')),
			'JMSSETTING_TOPBAR_BG_IMG' => Tools::getValue('JMSSETTING_TOPBAR_BG_IMG', Configuration::get('JMSSETTING_TOPBAR_BG_IMG')),
			'JMSSETTING_TOPBAR_LI_CL' => Tools::getValue('JMSSETTING_TOPBAR_LI_CL', Configuration::get('JMSSETTING_TOPBAR_LI_CL')),
			'JMSSETTING_TOPBAR_TX_CL' => Tools::getValue('JMSSETTING_TOPBAR_TX_CL', Configuration::get('JMSSETTING_TOPBAR_TX_CL')),			
			'JMSSETTING_TOPBAR_IC_CL' => Tools::getValue('JMSSETTING_TOPBAR_IC_CL', Configuration::get('JMSSETTING_TOPBAR_IC_CL')),
				
			'JMSSETTING_MAINMENU_BG_CL' => Tools::getValue('JMSSETTING_MAINMENU_BG_CL', Configuration::get('JMSSETTING_MAINMENU_BG_CL')),
			'JMSSETTING_MAINMENU_BG_IMG' => Tools::getValue('JMSSETTING_MAINMENU_BG_IMG', Configuration::get('JMSSETTING_MAINMENU_BG_IMG')),
			'JMSSETTING_MAINMENU_LI_CL' => Tools::getValue('JMSSETTING_MAINMENU_LI_CL', Configuration::get('JMSSETTING_MAINMENU_LI_CL')),
			'JMSSETTING_MAINMENU_LIH_CL' => Tools::getValue('JMSSETTING_MAINMENU_LIH_CL', Configuration::get('JMSSETTING_MAINMENU_LIH_CL')),
			'JMSSETTING_MAINMENU_TX_CL' => Tools::getValue('JMSSETTING_MAINMENU_TX_CL', Configuration::get('JMSSETTING_MAINMENU_TX_CL')),
			'JMSSETTING_MAINMENU_IC_CL' => Tools::getValue('JMSSETTING_MAINMENU_IC_CL', Configuration::get('JMSSETTING_MAINMENU_IC_CL')),
			'JMSSETTING_MAINMENU_DROPDOWN_BG_CL' => Tools::getValue('JMSSETTING_MAINMENU_DROPDOWN_BG_CL', Configuration::get('JMSSETTING_MAINMENU_DROPDOWN_BG_CL')),
			'JMSSETTING_MAINMENU_DROPDOWN_BG_IMG' => Tools::getValue('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG', Configuration::get('JMSSETTING_MAINMENU_DROPDOWN_BG_IMG')),			
			'JMSSETTING_MAINMENU_SUBMENU_CL' => Tools::getValue('JMSSETTING_MAINMENU_SUBMENU_CL', Configuration::get('JMSSETTING_MAINMENU_SUBMENU_CL')),
			'JMSSETTING_MAINMENU_SUBMENUH_CL' => Tools::getValue('JMSSETTING_MAINMENU_SUBMENUH_CL', Configuration::get('JMSSETTING_MAINMENU_SUBMENUH_CL')),
			'JMSSETTING_MAINMENU_GROUP_CL' => Tools::getValue('JMSSETTING_MAINMENU_GROUP_CL', Configuration::get('JMSSETTING_MAINMENU_GROUP_CL')),
				
			'JMSSETTING_BODY_BG_CL' => Tools::getValue('JMSSETTING_BODY_BG_CL', Configuration::get('JMSSETTING_BODY_BG_CL')),
			'JMSSETTING_BODY_BG_IMG' => Tools::getValue('JMSSETTING_BODY_BG_IMG', Configuration::get('JMSSETTING_BODY_BG_IMG')),			
			'JMSSETTING_BODY_LI_CL' => Tools::getValue('JMSSETTING_BODY_LI_CL', Configuration::get('JMSSETTING_BODY_LI_CL')),
			'JMSSETTING_BODY_TX_CL' => Tools::getValue('JMSSETTING_BODY_TX_CL', Configuration::get('JMSSETTING_BODY_TX_CL')),				
			'JMSSETTING_BODY_LIH_CL' => Tools::getValue('JMSSETTING_BODY_LIH_CL', Configuration::get('JMSSETTING_BODY_LIH_CL')),
			'JMSSETTING_BODY_PRICE_CL' => Tools::getValue('JMSSETTING_BODY_PRICE_CL', Configuration::get('JMSSETTING_BODY_PRICE_CL')),
			'JMSSETTING_BODY_PRODUCTNAME_CL' => Tools::getValue('JMSSETTING_BODY_PRODUCTNAME_CL', Configuration::get('JMSSETTING_BODY_PRODUCTNAME_CL')),
			'JMSSETTING_BODY_BLOGTITLE_CL' => Tools::getValue('JMSSETTING_BODY_BLOGTITLE_CL', Configuration::get('JMSSETTING_BODY_BLOGTITLE_CL')),
			'JMSSETTING_BODY_BLOGDATEVIEW_CL' => Tools::getValue('JMSSETTING_BODY_BLOGDATEVIEW_CL', Configuration::get('JMSSETTING_BODY_BLOGDATEVIEW_CL')),			
							
			'JMSSETTING_FOOTER_BG_CL' => Tools::getValue('JMSSETTING_FOOTER_BG_CL', Configuration::get('JMSSETTING_FOOTER_BG_CL')),
			'JMSSETTING_FOOTER_BG_IMG' => Tools::getValue('JMSSETTING_FOOTER_BG_IMG', Configuration::get('JMSSETTING_FOOTER_BG_IMG')),
			'JMSSETTING_FOOTER_BLOCKTITLE_CL' => Tools::getValue('JMSSETTING_FOOTER_BLOCKTITLE_CL', Configuration::get('JMSSETTING_FOOTER_BLOCKTITLE_CL')),
			'JMSSETTING_FOOTER_LI_CL' => Tools::getValue('JMSSETTING_FOOTER_LI_CL', Configuration::get('JMSSETTING_FOOTER_LI_CL')),
			'JMSSETTING_FOOTER_TX_CL' => Tools::getValue('JMSSETTING_FOOTER_TX_CL', Configuration::get('JMSSETTING_FOOTER_TX_CL')),
			'JMSSETTING_FOOTER_IC_CL' => Tools::getValue('JMSSETTING_FOOTER_IC_CL', Configuration::get('JMSSETTING_FOOTER_IC_CL')),
		);
	}
	private function setting_reset() 
	{		
		$this->context->cookie->__unset('jms_skin');
		$this->context->cookie->__unset('jms_width');
		//body
		$this->context->cookie->__unset('body_bg_color');
		$this->context->cookie->__unset('body_bg_img');
		$this->context->cookie->__unset('body_fontsize');
		$this->context->cookie->__unset('body_text_color');
		$this->context->cookie->__unset('body_link_color');
		$this->context->cookie->__unset('body_link_hover_color');
		$this->context->cookie->__unset('body_price_color');
		$this->context->cookie->__unset('body_productname_color');
		$this->context->cookie->__unset('body_blogtitle_color');
		$this->context->cookie->__unset('body_dateview_color');
		//header
		$this->context->cookie->__unset('header_bg_color');
		$this->context->cookie->__unset('header_bg_img');
		$this->context->cookie->__unset('header_text_color');
		$this->context->cookie->__unset('header_link_color');
		$this->context->cookie->__unset('header_icon_color');
		//topbar
		$this->context->cookie->__unset('topbar_bg_color');
		$this->context->cookie->__unset('topbar_bg_img');
		$this->context->cookie->__unset('topbar_text_color');
		$this->context->cookie->__unset('topbar_link_color');
		$this->context->cookie->__unset('topbar_icon_color');
		//mainmenu
		$this->context->cookie->__unset('mainmenu_bg_color');
		$this->context->cookie->__unset('mainmenu_bg_img');
		$this->context->cookie->__unset('mainmenu_text_color');
		$this->context->cookie->__unset('mainmenu_link_color');
		$this->context->cookie->__unset('mainmenu_link_hover_color');
		$this->context->cookie->__unset('mainmenu_icon_color');
		$this->context->cookie->__unset('mainmenu_submenu_color');
		$this->context->cookie->__unset('mainmenu_submenu_hover_color');
		$this->context->cookie->__unset('mainmenu_dropdown_bg_color');
		$this->context->cookie->__unset('mainmenu_dropdown_bg_img');
		$this->context->cookie->__unset('mainmenu_group_color');
		//footer
		$this->context->cookie->__unset('footer_bg_color');
		$this->context->cookie->__unset('footer_bg_img');
		$this->context->cookie->__unset('footer_text_color');
		$this->context->cookie->__unset('footer_link_color');
		$this->context->cookie->__unset('footer_blocktitle_color');
		$this->context->cookie->__unset('footer_icon_color');
	}
	public function hookdisplayHeader()	
	{					 
		if (Tools::isSubmit('settingdemo') && (int)(Tools::getValue('settingdemo')) == 1) 
		{
			if (Tools::isSubmit('jmsskin')) $this->context->cookie->jms_skin = Tools::getValue('jmsskin');						
			if (Tools::isSubmit('jmswidth')) $this->context->cookie->jms_width = (int)(Tools::getValue('jmswidth'));
			if (Tools::isSubmit('jmslayout')) $this->context->cookie->jms_layout = Tools::getValue('jmslayout');
			//get cookie user
			$custom_c = array();
			if (Tools::isSubmit('body_bg_color')) $this->context->cookie->body_bg_color = Tools::getValue('body_bg_color');
			if (Tools::isSubmit('body_bg_img')) $this->context->cookie->body_bg_img = Tools::getValue('body_bg_img');
			if (Tools::isSubmit('body_fontsize')) $this->context->cookie->body_fontsize = Tools::getValue('body_fontsize');
			if (Tools::isSubmit('body_text_color')) $this->context->cookie->body_text_color = Tools::getValue('body_text_color');
			if (Tools::isSubmit('body_link_color')) $this->context->cookie->body_link_color = Tools::getValue('body_link_color');
			if (Tools::isSubmit('body_link_hover_color')) $this->context->cookie->body_link_hover_color = Tools::getValue('body_link_hover_color');
			if (Tools::isSubmit('body_price_color')) $this->context->cookie->body_price_color = Tools::getValue('body_price_color');
			if (Tools::isSubmit('body_productname_color')) $this->context->cookie->body_productname_color = Tools::getValue('body_productname_color');
			if (Tools::isSubmit('body_blogtitle_color')) $this->context->cookie->body_blogtitle_color = Tools::getValue('body_blogtitle_color');
			if (Tools::isSubmit('body_dateview_color')) $this->context->cookie->body_dateview_color = Tools::getValue('body_dateview_color');
			
			if (Tools::isSubmit('header_bg_color')) $this->context->cookie->header_bg_color = Tools::getValue('header_bg_color');
			if (Tools::isSubmit('header_bg_img')) $this->context->cookie->header_bg_img = Tools::getValue('header_bg_img');
			if (Tools::isSubmit('header_text_color')) $this->context->cookie->header_text_color = Tools::getValue('header_text_color');
			if (Tools::isSubmit('header_link_color')) $this->context->cookie->header_link_color = Tools::getValue('header_link_color');
			if (Tools::isSubmit('header_icon_color')) $this->context->cookie->header_icon_color = Tools::getValue('header_icon_color');
			
			if (Tools::isSubmit('topbar_bg_color')) $this->context->cookie->topbar_bg_color = Tools::getValue('topbar_bg_color');
			if (Tools::isSubmit('topbar_bg_img')) $this->context->cookie->topbar_bg_img = Tools::getValue('topbar_bg_img');
			if (Tools::isSubmit('topbar_text_color')) $this->context->cookie->topbar_text_color = Tools::getValue('topbar_text_color');
			if (Tools::isSubmit('topbar_link_color')) $this->context->cookie->topbar_link_color = Tools::getValue('topbar_link_color');
			if (Tools::isSubmit('topbar_icon_color')) $this->context->cookie->topbar_icon_color = Tools::getValue('topbar_icon_color');
			
			if (Tools::isSubmit('mainmenu_bg_color')) $this->context->cookie->mainmenu_bg_color = Tools::getValue('mainmenu_bg_color');
			if (Tools::isSubmit('mainmenu_bg_img')) $this->context->cookie->mainmenu_bg_img = Tools::getValue('mainmenu_bg_img');
			if (Tools::isSubmit('mainmenu_text_color')) $this->context->cookie->mainmenu_text_color = Tools::getValue('mainmenu_text_color');
			if (Tools::isSubmit('mainmenu_link_color')) $this->context->cookie->mainmenu_link_color = Tools::getValue('mainmenu_link_color');
			if (Tools::isSubmit('mainmenu_link_hover_color')) $this->context->cookie->mainmenu_link_hover_color = Tools::getValue('mainmenu_link_hover_color');
			if (Tools::isSubmit('mainmenu_icon_color')) $this->context->cookie->mainmenu_icon_color = Tools::getValue('mainmenu_icon_color');
			if (Tools::isSubmit('mainmenu_submenu_color')) $this->context->cookie->mainmenu_submenu_color = Tools::getValue('mainmenu_submenu_color');
			if (Tools::isSubmit('mainmenu_submenu_hover_color')) $this->context->cookie->mainmenu_submenu_hover_color = Tools::getValue('mainmenu_submenu_hover_color');
			if (Tools::isSubmit('mainmenu_dropdown_bg_color')) $this->context->cookie->mainmenu_dropdown_bg_color = Tools::getValue('mainmenu_dropdown_bg_color');
			if (Tools::isSubmit('mainmenu_dropdown_bg_img')) $this->context->cookie->mainmenu_dropdown_bg_img = Tools::getValue('mainmenu_dropdown_bg_img');
			if (Tools::isSubmit('mainmenu_group_color')) $this->context->cookie->mainmenu_group_color = Tools::getValue('mainmenu_group_color');
			
			if (Tools::isSubmit('footer_bg_color')) $this->context->cookie->footer_bg_color = Tools::getValue('footer_bg_color');
			if (Tools::isSubmit('footer_bg_img')) $this->context->cookie->footer_bg_img = Tools::getValue('footer_bg_img');
			if (Tools::isSubmit('footer_text_color')) $this->context->cookie->footer_text_color = Tools::getValue('footer_text_color');
			if (Tools::isSubmit('footer_link_color')) $this->context->cookie->footer_link_color = Tools::getValue('footer_link_color');
			if (Tools::isSubmit('footer_blocktitle_color')) $this->context->cookie->footer_blocktitle_color = Tools::getValue('footer_blocktitle_color');
			if (Tools::isSubmit('footer_icon_color')) $this->context->cookie->footer_icon_color = Tools::getValue('footer_icon_color');
			Tools::redirect($_SERVER['HTTP_REFERER']);
		} 
		elseif (Tools::isSubmit('settingreset')) 
		{
			$this->setting_reset();
			Tools::redirect($_SERVER['HTTP_REFERER']);
		}
		
		if ($this->context->cookie->jms_skin != '') 
			$skin = $this->context->cookie->jms_skin;
		else 		
			$skin = Configuration::get('JMSSETTING_SKIN');
		if ((int)$this->context->cookie->jms_width != 0) 
			$cwidth = (int)$this->context->cookie->jms_width;
		else 		
			$cwidth = Configuration::get('JMSSETTING_WIDTH');			
		if ($skin == 'default' || $skin == 'preset1') 
			$skin = '';
		if ($this->context->cookie->jms_layout != '') 
			$layout = $this->context->cookie->jms_layout;
		else 		
			$layout = Configuration::get('JMSSETTING_LAYOUT');	
		//print_r($layout); exit;		
		$custom_css = $this->gen_usercookie_css();
		$custom_c = $this->get_custom_cookie();		
		if (Configuration::get('JMSSETTING_TOOLS')) 
		{
			$this->context->controller->addCSS(($this->_path).'css/colorpicker.css', 'all');
			$this->context->controller->addJS(($this->_path).'js/colorpicker.js', 'all');
		}
		$productlist_op = array();		
		$productlist_op['hoverimage'] = (int)Configuration::get('JMSSETTING_HOVERIMAGE');
		$productlist_op['quickview'] = (int)Configuration::get('JMSSETTING_QUICKVIEW');
		$productlist_op['rating'] = (int)Configuration::get('JMSSETTING_RATING');
		$productlist_op['atcompare'] = (int)Configuration::get('JMSSETTING_ATCOMPARE');
		$productlist_op['atwishlist'] = (int)Configuration::get('JMSSETTING_ATWISHLIST');
		
		// echo("jmssetting");
		// die;

		$this->context->smarty->assign('productlist_op', $productlist_op);
		// die;
		$this->context->smarty->assign('HOOK_TOPSL', $this->exec('displayTopsl'));
		// die;
		$this->context->smarty->assign('HOOK_BOTSL', $this->exec('displayBotsl'));
		// die;
		// var_dump("JMS Slidershowvardump");
		// var_dump($this->exec('displaySlideshow'));
		// die;
		
		$this->context->smarty->assign('HOOK_SLIDESHOW', $this->exec('displaySlideshow'));

		// die;

		// $this->context->smarty->assign('HOOK_GPT_SLIDE', $this->exec('displaySlideshow'));
		
		// var_dump($this->exec('displaySlideshow'));
		// var_dump("JMS displayGptSlider");
		// var_dump($this->exec('displayGptSlider'));
		// die;
		
		$this->context->smarty->assign('HOOK_GPT_SLIDE', $this->exec('displayGptSlider'));

		// die;

		$this->context->smarty->assign('HOOK_TOPNAV', $this->exec('displayTopNav'));		
		$this->context->smarty->assign('HOOK_BOTCONTENT', $this->exec('displayBotContent'));		
		// $this->context->smarty->assign('HOOK_TOPCONTENT', $this->exec('displayTopContent'));		
		$this->context->smarty->assign('HOOK_FOOTLEFT', $this->exec('displayFootLeft'));
		$this->context->smarty->assign('HOOK_FOOTRIGHT', $this->exec('displayFootRight'));			
		$this->context->smarty->assign('themename', _THEME_NAME_);
		// var_dump(_THEME_NAME_);
		// die;			
		$this->context->smarty->assign('themeskins', $this->_themeskins);
		$this->context->smarty->assign('themepatterns', $this->_themepatterns);
		if (count($this->_themelayouts)) 
			$this->context->smarty->assign('themelayouts', $this->_themelayouts);	
		$this->context->smarty->assign('custom_css', $custom_css);
		$this->context->smarty->assign('custom_c', $custom_c);
		$this->context->smarty->assign('skin', $skin);
		$this->context->smarty->assign('layout', $layout);
		$this->context->smarty->assign('cwidth', $cwidth);		
		$this->context->smarty->assign('tools', Configuration::get('JMSSETTING_TOOLS'));				
	}
	public function hookFooter()
	{
		$hoverimg_op = Configuration::get('JMSSETTING_HOVERIMAGE');
		$this->smarty->assign(array(
			'hoverimg_op'	=>	$hoverimg_op			
		));
		$this->context->controller->addJS(($this->_path).'runajax.js');		
		return $this->display(__FILE__, 'footer.tpl');
	}
	public function getAllImages($id_lang, $where, $order)
	{
		$sql = 'SELECT i.`id_product`, image_shop.`cover`, i.`id_image`, il.`legend`, i.`position`,pl.`link_rewrite`
				FROM `'._DB_PREFIX_.'image` i
				'.Shop::addSqlAssociation('image', 'i').'
				LEFT JOIN `'._DB_PREFIX_.'product_lang` pl ON (i.`id_product` = pl.`id_product`) 
				LEFT JOIN `'._DB_PREFIX_.'image_lang` il ON (i.`id_image` = il.`id_image` AND il.`id_lang` = '.(int)$id_lang.')'.$where.' '.$order;
		
		return Db::getInstance()->executeS($sql);
	}
	
	public function getSecondImgs($productids)
	{
		$link = $this->context->link;
		$id_lang = Context::getContext()->language->id;
		$where  = ' WHERE i.`id_product` IN ('.$productids.') AND i.`cover`=0';
		$order  = ' ORDER BY i.`id_product`,`position`';
		$limit  = ' LIMIT 0,1';
		//get product info\
		$listImg = $this->getAllImages($id_lang, $where, $order, $limit);
		$savedImg = array();
		$obj = array();
		$this->smarty->assign(array('homeSize' => Image::getSize(ImageType::getFormatedName('home')),'mediumSize' => Image::getSize(ImageType::getFormatedName('medium')),'smallSize' => Image::getSize(ImageType::getFormatedName('small'))));
		foreach ($listImg as $product)
		{
			if (!in_array($product['id_product'], $savedImg))
				$obj[] = array('id'=>$product['id_product'],'content'=>($link->getImageLink($product['link_rewrite'], $product['id_image'], 'home_default')));
			$savedImg[] = $product['id_product'];
		}
		return $obj;
	}
}