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

class AdminJmssettingThemeController extends ModuleAdminControllerCore {
	var $_html = '';
	var $hookspos = array();
	var $hookalias = array();
	var $_postErrors = array();	
	var $jmsHooks = array();	
	var $theme_name;
	/**
	 * Constructor
	 */
	public function __construct() 
	{
		$this->bootstrap = true;
		$this->table = 'jms_hook_module';
		$this->className = 'JmssettingTheme';
		$this->lang = true;
		$this->context = Context::getContext();
		parent::__construct();
		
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
		$this->theme_name = Context::getContext()->shop->getTheme();
		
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
	}
	
	public function initPageHeaderToolbar()
	{
		if (empty($this->display))
			$this->page_header_toolbar_btn['save'] = array('href' => 'index.php?tab=AdminJmssettingTheme&token='.Tools::getAdminTokenLite('AdminJmssettingTheme').'&action=savepos','id'   => 'savepos','desc' => $this->l('Save Positions'));
		parent::initPageHeaderToolbar();
	}
	
	public function initToolbar()
	{
		$this->context->smarty->assign('toolbar_scroll', 1);
		$this->context->smarty->assign('show_toolbar', 1);
		$this->context->smarty->assign('toolbar_btn', $this->toolbar_btn);
		$this->context->smarty->assign('title', $this->toolbar_title);
	}

	/**
	 * render list of modules following positions in the layout editor.
	 */
	public function renderList()
	{	 
		$this->context->controller->addJqueryUI('ui.sortable');
		$this->context->controller->addCss( __PS_BASE_URI__.str_replace('//', '/', 'modules/jmssetting').'/css/layout.css', 'all');
		$this->context->controller->addJs( __PS_BASE_URI__.str_replace('//', '/', 'modules/jmssetting').'/js/admin_script.js', 'all');		
		$this->initToolbarTitle();
		$this->initToolbar();
		$modules = Module::getModulesInstalled(0);			
		$assoc_modules_id = array();
		$module_instances = array();
		foreach ($modules as $module)
			if ($tmp_instance = Module::getInstanceById((int)$module['id_module']))
			{
				$module_instances[$tmp_instance->displayName] = $tmp_instance;					
				$assoc_modules_id[(int)$module['id_module']] = $tmp_instance->displayName;
			}
		$hooks = Hook::getHooks(true);		
		$hookModules = array();
		$hookspos = $this->hookspos;	
		$hookedModules = array();		
		foreach ($hooks as $hook)
		{			
			$k = $hook['name'];
			
			if (in_array($k, $hookspos))
			{
				// Get all modules for this hook or only the filtered module
				$hookModules[$k]['modules'] = Hook::getModulesFromHook($hook['id_hook'], 0);
				$hookModules[$k]['module_count'] = count($hookModules[$k]['modules']);
				
				if (is_array($hookModules[$k]['modules']) && !empty($hookModules[$k]['modules'])) 
				{
					foreach ($hookModules[$k]['modules'] as $module_key => $module)
					{
						if (isset($assoc_modules_id[$module['id_module']]))
						{
							$hookedModules[] = $module['id_module'];
							$hookModules[$k]['modules'][$module_key]['instance'] = $module_instances[$assoc_modules_id[$module['id_module']]];
						}
					}
				}	
			}	
		}
		
		$instances = array();
		foreach ($modules as $module) 
		{  
			if ($tmp_instance = Module::getInstanceById($module['id_module'])) 
			{
				if (!in_array($module['id_module'], $hookedModules)) 
				{
					foreach ($hookspos as $hk) 
					{
						$retro_hook_name = Hook::getRetroHookName( $hk );
						$hook_callable = is_callable(array($tmp_instance, 'hook'.$hk));
						$hook_retro_callable = is_callable(array($tmp_instance, 'hook'.$retro_hook_name));
						if ($hook_retro_callable || $hook_callable)
						{
							$instances[$tmp_instance->displayName] = $tmp_instance;
							break;
						}
					}	
					
				}
			}
		}
		//print_r($hookModules['displayHome']['modules']); exit;
		ksort($instances);
		$modules = $instances;	
		$tpl = $this->createTemplate('layout.tpl');		
		$tpl->assign( array(
				'toolbar' => $this->context->smarty->fetch('toolbar.tpl'),
				'modules'=> $modules,
				'hookspos'=>$hookspos,
				'URI' => __PS_BASE_URI__.'modules/',
				'hookModules' => $hookModules,
				'noModuleConfig'=> $this->l('No Configuration For This Module'),
				'currentURL' =>  'index.php?tab=AdminJmssettingTheme&token='.Tools::getAdminTokenLite('AdminJmssettingTheme').'',
				'moduleEditURL'=>'index.php?controller=adminmodules&token='.Tools::getAdminTokenLite('AdminModules').'&tab_module=Home',
			));
		return $tpl->fetch();
	}
	
	/** 
	 * Process posting data
	 */
	public function postProcess() 
	{	
		if (Tools::isSubmit('savepos'))
		{		
			$id_shop = Context::getContext()->shop->id;
			$positions = Tools::getValue('position');
			$unhook = Tools::getValue('unhook');
			$tmps = explode('|', $unhook);			
			if (is_array($tmps))
			{
				foreach ($tmps as $tmp)
				{
					$tmp2 = explode(',', $tmp);
					$module = Module::getInstanceById($tmp2[0]);
					if (Validate::isLoadedObject($module)) 
					{
						!$module->unregisterHook($tmp2[1], array($id_shop));
						$this->JmsunregisterHook((int)$tmp2[0]);
					}
				}
			}
			if (is_array($positions) && !empty($positions))
			{
				foreach ($positions as $pos)
				{
					$tmp = explode('|', $pos);
					if (count($tmp) == 2 && $tmp[0] && $tmp[1])
					{
						$hookname = $tmp[0];
						$hookId = Hook::getIdByName($hookname);
						$modhooks = explode(',', $tmp[1]);
						$i = 0;
						foreach ($modhooks as $modhook) 
						{
							$tmp2 = explode('-', $modhook);
							$module_id = $tmp2[0];
							$module = Module::getInstanceById($module_id);
							$oldhookname = $tmp2[1];
							if (!isset($oldhookname))
								$module->registerHook($hookname, array($id_shop));							
							elseif (trim($oldhookname) != $hookname) 
							{
								$module->unregisterHook( $oldhookname, array($id_shop) );
								$module->registerHook( $hookname, array($id_shop));
							}
							$this->JmsupdateHook($module_id, $hookname, array($id_shop));
							$module->updatePosition($hookId, 0, $i + 1);
							$i++;
						}
					}
				}
			}
			die('done');	
		}
	}
	public function JmsupdateHook($module_id, $hookname, $shop_list = null) 
	{
		if (is_null($shop_list))
			$shop_list = Shop::getShops(true, null, true);
		$old_hook = '';			
		if (in_array($hookname, array('displayTopRight','displayTopNav','displaySlideshow','displayTopsl','displayTopContent'))) 
			$old_hook = 'displayTop';		
		if (in_array($hookname, array('displayBotsl','displayFootLeft','displayFootRight','displayBotContent')))
			$old_hook = 'displayFooter';		
		if (in_array($hookname, array('displayTop','displayTopColumn','displayHome','displayHomeTabContent','displayLeftColumn','displayRightColumn','displayFooter','displayNav','displayBanner'))) 			
			$this->JmsunregisterHook($module_id);
		if ($old_hook == '') 
			return; 
		foreach ($shop_list as $shop_id) 
		{
			//check if have in table
			$sql = 'SELECT `module_id` FROM `'._DB_PREFIX_.'jms_hook_module`
			WHERE `module_id` = '.$module_id.' AND  id_shop = '.(int)$shop_id;
			if (Db::getInstance()->getRow($sql))
				Db::getInstance()->update('jms_hook_module', array('current_hook' => $hookname,'old_hook' => $old_hook), 'module_id = '.$module_id.' AND id_shop = '.(int)$shop_id);			
			else			
				Db::getInstance()->insert('jms_hook_module', array('module_id' => (int)$module_id,'id_shop' =>(int)$shop_id,'current_hook' => $hookname,'old_hook' => $old_hook));			
		}	
	}
	public function JmsunregisterHook($module_id) 
	{
		Db::getInstance()->delete('jms_hook_module', 'module_id='.$module_id);
	}
}
?>