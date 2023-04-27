<?php
/**
* 2007-2014 PrestaShop
*
* Jms Drop Mega menu module
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

if (!defined('_PS_VERSION_'))
	exit;
include_once(_PS_MODULE_DIR_.'jmsdropmegamenu/JmsMenu.php');
include_once(_PS_MODULE_DIR_.'jmsdropmegamenu/JmsHelper.php');
include_once(_PS_MODULE_DIR_.'jmsdropmegamenu/megamenu.php');
class JmsDropMegaMenu extends Module
{
	private $_html = '';
	private $_postErrors = array();	
	public function __construct()
	{
		$this->name = 'jmsdropmegamenu';
		$this->tab = 'front_office_features';
		$this->version = '0.1';
		$this->author = 'Joommasters';		
		$this->need_instance = 0;
		$this->configure = 'jmsdropmegamenu';
		$this->type = array();
		$this->type[] = array('value'=>'product','text'=>'product'); 
		$this->type[] = array('value'=>'category','text'=>'category');
		$this->type[] = array('value'=>'cms','text'=>'cms');
		$this->type[] = array('value'=>'link','text'=>'link');
		$this->type[] = array('value'=>'manufacturer','text'=>'manufacturer');
		$this->type[] = array('value'=>'supplier','text'=>'supplier');
		$this->type[] = array('value'=>'module','text'=>'module');
		$this->type[] = array('value'=>'seperator','text'=>'seperator');
		$this->type[] = array('value'=>'html','text'=>'html');
		parent::__construct();

		$this->displayName = $this->l('Jms Drop MegaMenu.');
		$this->description = $this->l('Drop Megamenu for prestashop site.');
	}

	public function install()
	{
		if (parent::install() && $this->registerHook('displayTopNav') && $this->registerHook('header'))
		{
			$res = Configuration::updateValue('JMSDROPMEGAMENU_DROP_EVENT', '0');
			$res &= Configuration::updateValue('JMSDROPMEGAMENU_OPENSPEED', '100');
			$res &= Configuration::updateValue('JMSDROPMEGAMENU_CLOSESPEED', '400');
			$res &= Configuration::updateValue('JMSMENUTYPE', '0');
			/* Creates tables */
			$res &= $this->createTables();	
			if ($res)
				$this->installSamples();	
			return $res;
		}		
		return false;	
	}
	public function installSamples()
	{
		$context = Context::getContext();
		$id_shop = $context->shop->id;
		$languages = Language::getLanguages(false);
		//creat home menu
		$menu = new JmsMenu();
		$menu->id_shop		= $id_shop;
		$menu->parent_id = 0;
		$menu->ordering = 0;
		$menu->group = 0;
		$menu->target = '_self';
		$menu->width = 0;
		$menu->value = 'index.php';
		$menu->type = 'link';
		$menu->active = 1;
		$menu->show_title 	 = 1;
		$menu->subwidth 	 = 200;
		$menu->cols 	 = 1;
		$menu->fullwidth 	= 0;
		$menu->menu_icon 	= 0;
		$menu->icon_class 		= '';
		foreach ($languages as $language)
		
			$menu->name[$language['id_lang']] = 'Home';
		
		$menu->add();		
		//creat categories menu
		$languages = Language::getLanguages(false);
		$menu = new JmsMenu();
		$menu->id_shop		= $id_shop;
		$menu->parent_id = 0;
		$menu->ordering = 1;
		$menu->group = 0;
		$menu->target = '_self';
		$menu->width = 0;
		$menu->mclass = '';
		$menu->value = '3';
		$menu->type = 'category';
		$menu->active = 1;
		$menu->show_title 	 = 1;
		$menu->subwidth 	 = 200;
		$menu->cols 	 = 2;
		$menu->fullwidth 	= 0;
		$menu->menu_icon 	= 0;
		$menu->icon_class 		= '';
			
		foreach ($languages as $language)
		
			$menu->name[$language['id_lang']] = 'Categories';
		
		$menu->add();
		$new_id = $menu->id;
		for ($i = 1; $i < 3; ++$i)
		{
			$menu = new JmsMenu();
			$menu->id_shop	= $id_shop;
			$menu->parent_id = $new_id;
			$menu->group = 0;
			$menu->ordering = $i;
			$menu->target = '_self';
			$menu->width = 0;
			$menu->mclass = '';
			$menu->value = '#';
			$menu->type = 'link';
			$menu->active = 1;
			$menu->show_title 	 = 1;
			$menu->subwidth 	 = 200;
			$menu->cols 	 = 1;
			$menu->fullwidth 	= 0;
			$menu->menu_icon 	= 0;
			$menu->icon_class 		= '';
			foreach ($languages as $language)
			
				$menu->name[$language['id_lang']] = 'Demo-'.$i;
			
			$menu->add();
			$new_id2 = $menu->id;
			for ($j = 1; $j < 5; ++$j)
			{
				$menu = new JmsMenu();
				$menu->id_shop	= $id_shop;
				$menu->parent_id = $new_id2;
				$menu->group = 0;
				$menu->ordering = $j;
				$menu->target = '_self';
				$menu->width = 0;
				$menu->mclass = '';
				$menu->value = '#';
				$menu->type = 'link';
				$menu->active = 1;
				$menu->show_title 	 = 1;
				$menu->subwidth 	 = 200;
				$menu->cols 	 = 1;
				$menu->fullwidth 	= 0;
				$menu->menu_icon 	= 0;
				$menu->icon_class 		= '';
				foreach ($languages as $language)
				
					$menu->name[$language['id_lang']] = 'Demo-'.$j;
				
				$menu->add();
			}
		}
		//creat new products menu
		$languages = Language::getLanguages(false);
		$menu = new JmsMenu();
		$menu->id_shop		= $id_shop;
		$menu->parent_id = 0;
		$menu->ordering = 2;
		$menu->group = 0;
		$menu->target = '_self';
		$menu->width = 0;
		$menu->value = 'index.php?controller=new-products';
		$menu->type = 'link';
		$menu->active = 1;
		$menu->show_title 	 = 1;
		$menu->subwidth 	 = 200;
		$menu->cols 	 = 1;
		$menu->fullwidth 	= 0;
		$menu->menu_icon 	= 0;
		$menu->icon_class 		= '';
		foreach ($languages as $language)
		
			$menu->name[$language['id_lang']] = 'New Products';
		
		$menu->add();
		//creat contact menu
		$languages = Language::getLanguages(false);
		$menu = new JmsMenu();
		$menu->id_shop		= $id_shop;
		$menu->parent_id = 0;
		$menu->ordering = 3;
		$menu->group = 0;
		$menu->target = '_self';
		$menu->width = 0;
		$menu->value = 'index.php?controller=contact';
		$menu->type = 'link';
		$menu->active = 1;
		$menu->show_title 	 = 1;
		$menu->subwidth 	 = 200;
		$menu->cols 	 = 1;
		$menu->fullwidth 	= 0;
		$menu->menu_icon 	= 0;
		$menu->icon_class 		= '';
		foreach ($languages as $language)
		
			$menu->name[$language['id_lang']] = 'Contact Us';
		
		$menu->add();
	}
	public function uninstall()
	{
		/* Deletes Module */
		if (parent::uninstall())
		{
			/* Deletes tables */
			$res = $this->deleteTables();
			/* Unsets configuration */
			$res &= Configuration::deleteByName('JMSDROPMEGAMENU_DROP_EVENT');
			$res &= Configuration::deleteByName('JMSDROPMEGAMENU_OPENSPEED');			
			$res &= Configuration::deleteByName('JMSDROPMEGAMENU_CLOSESPEED');			
			return $res;
		}
		return false;
	}
	/**
	 * Creates tables
	 */
	protected function createTables()
	{
		/* Slides */
		$res = (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsdropmegamenu` (
				`mitem_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_shop` INT(11) UNSIGNED NOT NULL,
				`parent_id` int(10) unsigned NOT NULL,
			  	`group` tinyint(1) NOT NULL DEFAULT \'0\',
			  	`type` varchar(15) NOT NULL,
			  	`value` varchar(255) NOT NULL,
			  	`show_title` tinyint(1) NOT NULL DEFAULT \'1\',
			  	`menu_icon` tinyint(1) NOT NULL DEFAULT \'0\',
			  	`icon_class` varchar(100) NOT NULL,
			  	`html_content` text NOT NULL,
			  	`cols` int(11) NOT NULL,
			  	`fullwidth` tinyint(1) NOT NULL DEFAULT \'0\',
			  	`subwidth` int(11) NOT NULL,
			  	`width` int(11) NOT NULL,			  	
			  	`mclass` varchar(50) NOT NULL,
			  	`active` tinyint(1) NOT NULL,
		  		`target` varchar(25) NOT NULL,
			  	`ordering` int(10) unsigned NOT NULL DEFAULT \'0\',
				PRIMARY KEY (`mitem_id`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');		
		if (!$res)
			return $res;
		$res = (bool)Db::getInstance()->execute('
		CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsdropmegamenu_lang` (
		  `mitem_id` int(11) NOT NULL,
		  `id_lang` int(11) NOT NULL,
		  `name` varchar(50) NOT NULL,
		  `description` text NOT NULL
		) ENGINE=InnoDB DEFAULT CHARSET=utf8;
		');
				
		return $res;
	}

	/**
	 * deletes tables
	 */
	protected function deleteTables()
	{
		$menus = $this->getMenus();
		foreach ($menus as $menu)
		{
			$to_del = new JmsMenu($menu['mitem_id']);
			$to_del->delete();
		}
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsdropmegamenu`;');
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsdropmegamenu_lang`;');
		return true;
	}
	
	public function getContent()
	{
		$this->_html .= $this->headerHTML();
		$this->_html .= '<h2>'.$this->displayName.'.</h2>';
		$output = '<h2>'.$this->displayName.'</h2>';
		if (Tools::isSubmit('submitMenu') || Tools::isSubmit('deleteMenu') || Tools::isSubmit('submitConfig') || Tools::isSubmit('cStatus'))
		{
			if ($this->_postValidation())
				$this->_postProcess();
			$this->_displayForm();
		} 
		else if (Tools::isSubmit('reorder') || Tools::isSubmit('saveorder'))
		{
			$this->_postProcess();
			$this->_displayForm();
		} 
		elseif (Tools::isSubmit('addMenu') || (Tools::isSubmit('mitem_id'))) 
			$this->_displayAddForm();
		
		else 
			$this->_displayForm();
		
		
		return $this->_html;
	}
	
	private function _postValidation()
	{
		$errors = array();

		/* Validation for Slider configuration */
		if (Tools::isSubmit('submitConfig'))
		{
			if (!Validate::isInt(Tools::getValue('JMSDROPMEGAMENU_OPENSPEED')) || !Validate::isInt(Tools::getValue('JMSDROPMEGAMENU_CLOSESPEED')))
					$errors[] = $this->l('Invalid values');		
		/* Validation for Slide */
		}			
		elseif (Tools::isSubmit('submitMenu'))
		{						
			/* Checks position */
			if (!Validate::isInt(Tools::getValue('ordering')) || (Tools::getValue('ordering') < 0))
				$errors[] = $this->l('Invalid Menu ordering');
			/* If edit : checks id_slide */
			if (Tools::isSubmit('mitem_id'))
			{					
				if (!Validate::isInt(Tools::getValue('mitem_id')))
					$errors[] = $this->l('Invalid mitem_id');
			}
			
			$languages = Language::getLanguages(false);
			foreach ($languages as $language)
			
				if (Tools::strlen(Tools::getValue('name_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The name is too long.');			
					
			
			
			$id_lang_default = (int)Configuration::get('PS_LANG_DEFAULT');
			if (Tools::strlen(Tools::getValue('name_'.$id_lang_default)) == 0)
				$errors[] = $this->l('The name is not set.');		
			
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
			$res = Configuration::updateValue('JMSDROPMEGAMENU_DROP_EVENT', (int)(Tools::getValue('drop_event')));
			$res &= Configuration::updateValue('JMSDROPMEGAMENU_OPENSPEED', (int)(Tools::getValue('openspeed')));
			$res &= Configuration::updateValue('JMSDROPMEGAMENU_CLOSESPEED', (int)(Tools::getValue('closespeed')));			
			$this->clearCache();			
			if (!$res)
				$errors[] = $this->displayError($this->l('The configuration could not be updated.'));
			$this->_html .= $this->displayConfirmation($this->l('Configuration updated'));
		} 
		/* Processes Slide */
		elseif (Tools::isSubmit('submitMenu'))
		{
			/* Sets ID if needed */
			if (Tools::getValue('mitem_id'))
			{
				$menu = new JmsMenu((int)Tools::getValue('mitem_id'));
				if (!Validate::isLoadedObject($menu))
				{
					$this->_html .= $this->displayError($this->l('Invalid mitem_id'));
					return;
				}				
			}
			else
				$menu = new JmsMenu();
			/* Sets ordering */
			$context = Context::getContext();
			$id_shop = $context->shop->id;
			$menu->id_shop		= $id_shop;
			$menu->parent_id 	= (int)Tools::getValue('parent_id');
			if (Tools::getValue('mitem_id')) 
				$menu->ordering 	= (int)Tools::getValue('ordering');
			
			else 
				$menu->ordering = $this->getNextPosition((int)$menu->parent_id);
							
			$menu->active 		= (int)Tools::getValue('active');			
			$menu->group 		= (int)Tools::getValue('group');
			$menu->type 		= Tools::getValue('type');
			$menu->target 		= Tools::getValue('target');
			$menu->cols 		= (int)Tools::getValue('cols') ? (int)Tools::getValue('cols') : 1;
			$menu->subwidth 	= (int)Tools::getValue('subwidth');
			$menu->width 		= (int)Tools::getValue('width');
			$menu->mclass 		= Tools::getValue('mclass');
			$menu->show_title 	= (int)Tools::getValue('show_title');
			$menu->fullwidth 	= (int)Tools::getValue('fullwidth');
			$menu->menu_icon 	= (int)Tools::getValue('menu_icon');
			$menu->icon_class 		= Tools::getValue('icon_class');
			switch ($menu->type)
			{
				case 'product':
					$menu->value = Tools::getValue('product_id');
					break;
				case 'category':
					$menu->value = Tools::getValue('category_id');
					break;
				case 'cms':
					$menu->value = Tools::getValue('cms_id');
					break;
				case 'link':
					$menu->value = Tools::getValue('link');
					break;	
				case 'manufacturer':
					$menu->value = Tools::getValue('manufacturer_id');
					break;
				case 'supplier':
					$menu->value = Tools::getValue('supplier_id');
					break;
				case 'module':
					$menu->value = Tools::getValue('hook_name');
					break;
				case 'seperator':
					$menu->value = '#';
					break;	
				case 'html':
					$menu->value = 'html_content_';					
					$menu->html_content = Tools::getValue('html_content');
					break;								
					
			}
				
			/* Sets each langue fields */
			$languages = Language::getLanguages(false);			
			foreach ($languages as $language)
			
				$menu->name[$language['id_lang']] = Tools::getValue('name_'.$language['id_lang']);
			
			
			/* Processes if no errors  */			
			if (!$errors)
			{
				
				/* Adds */
				if (!Tools::getValue('mitem_id'))
				{
					if (!$menu->add())
						$errors[] = $this->displayError($this->l('The menu could not be added.'));
				}
				/* Update */
				elseif (!$menu->update())
					$errors[] = $this->displayError($this->l('The menu could not be updated.'));
				$this->clearCache();
			}
		} /* Deletes */
		elseif (Tools::isSubmit('deleteMenu'))
		{
			$cid = Tools::getValue('cid');	
			$count_cid = count($cid);			
			for ($i = 0; $i < $count_cid; $i++)
			{
				if ($this->hasChild((int)$cid[$i]))
				{
					$this->_html .= $this->displayError('Could not delete item has childs');
					$res = false;
				}
				else
				{
					$menu = new JmsMenu((int)$cid[$i]);
					$res = $menu->delete();
				}	
			}			
			$this->clearCache();
			if (!$res)
				$this->_html .= $this->displayError('Could not delete');
			else
				$this->_html .= $this->displayConfirmation($this->l('Menu Items deleted'));
		} elseif (Tools::isSubmit('cStatus')) 
		{
			$cid = Tools::getValue('cid');			
			$status = Tools::getValue('status');
			$sql = 'UPDATE '._DB_PREFIX_.'jmsdropmegamenu ';
			$sql .= 'SET active = '.$status.' WHERE mitem_id IN ('.implode(',', $cid).')';
			$res = Db::getInstance(_PS_USE_SQL_SLAVE_)->execute($sql);						
			$this->clearCache();
			if (!$res)
				$this->_html .= $this->displayError('Could not change status');
			else
				$this->_html .= $this->displayConfirmation($this->l('Menu Items change status'));
		} elseif (Tools::isSubmit('saveorder')) 
		{
			$order = Tools::getValue('order');
			$cid = Tools::getValue('cid');
			$total		= count($cid);	
			for ($i = 0; $i < $total; $i ++)
			{
				$menu = new JmsMenu((int)$cid[$i]);
				$menu->ordering = $order[$i];
				$res = $menu->update();
			}
			if (!$res)
				$this->_html .= $this->displayError('Could not change order');
			else
				$this->_html .= $this->displayConfirmation($this->l('Menu Items change orders'));		
		} 
		elseif (Tools::isSubmit('reorder'))
		{
			$mitem_id = Tools::getValue('boxchecked');
			$direction = Tools::getValue('direction');
			$res = JmsHelper::reorder($mitem_id, $direction);
			if (!$res)
				$this->_html .= $this->displayError('Could not change order');
			else
				$this->_html .= $this->displayConfirmation($this->l('Menu Items change orders'));	
		}
		/* Display errors if needed */
		if (count($errors))
			$this->_html .= $this->displayError(implode('<br />', $errors));
		elseif (Tools::isSubmit('submitMenu') && Tools::getValue('mitem_id'))
			$this->_html .= $this->displayConfirmation($this->l('Menu updated'));
		elseif (Tools::isSubmit('submitMenu'))
			$this->_html .= $this->displayConfirmation($this->l('Menu added'));
	}
	public function hasChild($mitem_id)
	{
		$sql = 'SELECT count(*) FROM '._DB_PREFIX_.'jmsdropmegamenu ';
		$sql .= 'WHERE parent_id = $mitem_id ';
		$result = Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue($sql);		
		return $result;
	}
	public function clearCache()
	{
		$this->_clearCache('jmsdropmegamenu.tpl');
	}
	public function headerHTML()
	{
		if (Tools::getValue('controller') != 'AdminModules' && Tools::getValue('configure') != $this->name)
			return;
		$html = '';
		return $html;
	}
	
	public function getNextPosition($parent_id = 0)
	{		
		$sql = 'SELECT MAX(a.`ordering`) AS `next_position`
				FROM `'._DB_PREFIX_.'jmsdropmegamenu` a
				WHERE a.`id_shop` = '.(int)$this->context->shop->id.' AND parent_id = '.(int)$parent_id;		
		$row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($sql);		
		return (++$row['next_position']);
	}
	
	public function getMenus($active = null)
	{
		$this->context = Context::getContext();
		$id_shop = $this->context->shop->id;
		$id_lang = $this->context->language->id;
		
		$sql = 'SELECT *
			FROM '._DB_PREFIX_.'jmsdropmegamenu AS a
			INNER JOIN '._DB_PREFIX_.'jmsdropmegamenu_lang AS b
			ON a.mitem_id = b.mitem_id	 		
			WHERE parent_id = 0 AND (a.id_shop = '.(int)$id_shop.')
			AND b.id_lang = '.(int)$id_lang.
			' ORDER BY a.ordering';
		
		$rows = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);		
		$jmshelper = new JmsHelper();
		$menus = $jmshelper->getListTree($rows);
		return $menus;
	}
	
	
	private function _displayForm()
	{
		/* Gets Slides */
		$menus = $this->getMenus();
		$this->context->controller->addCSS(($this->_path).'css/admin_style.css', 'all');
		$this->context->controller->addJS(($this->_path).'js/admin_script.js', 'all');		
		$this->_html .= '		
			<fieldset><legend><img src="'.$this->_path.'logo.gif" alt="" title="" />'.$this->l('Settings').'</legend>				
				<form action="'.Tools::safeOutput($_SERVER['REQUEST_URI']).'" method="post">				
				<label>'.$this->l('Menu activate Event.').'</label>
				<div class="margin-form">
					<input type="radio" name="drop_event" id="drop_event_hover" value="0" '.(!Tools::getValue('drop_event', Configuration::get('JMSDROPMEGAMENU_DROP_EVENT')) ? 'checked="checked" ' : '').'/>
					<label class="t" for="drop_event_hover">'.$this->l('Hover').'</label>
					<input type="radio" name="drop_event" id="drop_event_click" value="1" '.(Tools::getValue('drop_event', Configuration::get('JMSDROPMEGAMENU_DROP_EVENT')) ? 'checked="checked" ' : '').'/>
					<label class="t" for="drop_event_click">'.$this->l('Click').'</label>					
					<p class="clear">'.$this->l('Menu activate Event Click/Hover').'</p>

				</div>
				<label>'.$this->l('Open Speed.').'</label>
				<div class="margin-form">
					<input type="text" size="5" name="openspeed" value="'.Tools::safeOutput(Tools::getValue('openspeed', (int)(Configuration::get('JMSDROPMEGAMENU_OPENSPEED')))).'" />
					<p class="clear">'.$this->l('The speed at which the dropdown menu will open').'</p>

				</div>								
				<label>'.$this->l('Close Speed.').'</label>
				<div class="margin-form">
					<input type="text" size="5" name="closespeed" value="'.Tools::safeOutput(Tools::getValue('closespeed', (int)(Configuration::get('JMSDROPMEGAMENU_CLOSESPEED')))).'" />
					<p class="clear">'.$this->l('The speed at which the dropdown menu will close').'</p>

				</div>		
				<center><input type="submit" name="submitConfig" value="'.$this->l('Save').'" class="button" /></center>
				</form>
			</fieldset>';
		$this->_html .= '		
			<br /><fieldset><legend><img src="'.$this->_path.'logo.gif" alt="" title="" />'.$this->l('Menus').'</legend>				
				<form name="adminForm" action="'.Tools::safeOutput($_SERVER['REQUEST_URI']).'" method="post">
				<div id="jms-toolbar">				
				<a class="jms-tool" onclick="submitform(\'add\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'&addMenu\');">
					<img src="'._PS_ADMIN_IMG_.'add.gif" alt="" /> '.$this->l('Add').'
				</a>
				<a class="jms-tool" onclick="submitform(\'edit\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'\');">
					<img src="'._PS_ADMIN_IMG_.'edit.gif" alt="" /> '.$this->l('Edit').'
				</a>
				<a class="jms-tool" onclick="submitform(\'deleteMenu\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'\');" >
					<img src="'._PS_ADMIN_IMG_.'delete.gif" alt="" /> '.$this->l('Delete').'
				</a>
				<a class="jms-tool" onclick="submitform(\'cStatus\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'&cStatus&status=1\');" >
					<img src="'._PS_ADMIN_IMG_.'enabled.gif" alt="" /> '.$this->l('Active').'
				</a>
				<a class="jms-tool" onclick="submitform(\'cStatus\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'&cStatus&status=0\');" >
					<img src="'._PS_ADMIN_IMG_.'disabled.gif" alt="" /> '.$this->l('UnActive').'
				</a>			 	
			 	</div>';
		/* Display notice if there are no slides yet */
		if (!$menus)
			$this->_html .= '<p style="margin-left: 40px;">'.$this->l('You have not yet added any menu items.').'</p>';
		else /* Display slides */
		{
			$this->_html .= '<table class="adminlist">';
			$this->_html .= '<tr>
								<th width="1%"><input type="checkbox" onclick="checkAll(this)" title="Check All" value="" name="checkall-toggle"></th>
								<th class="left">Name</th>
								<th>Type</th>
								<th width="10%">Ordering<a class="saveorder" onclick="saveorder(\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'\');"></a></th>
								<th>Active</th>
							</tr>';
			$count_menus = count($menus);
			for ($i = 0; $i < $count_menus; $i++)
			{
				$menu = $menus[$i];	
						
				$this->_html .= '<tr class="row'.($i % 2).'">
					<td><input type="checkbox" class="jms-checkbox" title="Checkbox" onclick="isChecked(this);" value="'.$menu['mitem_id'].'" name="cid[]" id="cb'.$i.'"></td>
					<td class="left"><a href="'.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'&editMenu&mitem_id='.$menu['mitem_id'].'">'.$menu['name'].'</a></td>
					<td>'.$menu['type'].'</td>
					<td><div class="order-arrow">'.JmsHelper::orderUpIcon($i, ($menu['parent_id'] == @$menus[$i - 1]['parent_id']), AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules')).JmsHelper::orderDownIcon($i, ($menu['parent_id'] == @$menus[$i + 1]['parent_id']), AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules')).'</div><input type="text" class="text-area-order" value="'.$menu['ordering'].'" size="2" name="order[]"></td>				
					<td>';
					if ($menu['active'])
					$this->_html .= '<a onclick="cStatus(\'cb'.$i.'\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'\',0)"><img src="'._PS_ADMIN_IMG_.'enabled.gif" alt="Yes" title="Yes" /></a>';
					else
					$this->_html .= '<a onclick="cStatus(\'cb'.$i.'\',\''.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'\',1)"><img src="'._PS_ADMIN_IMG_.'disabled.gif" alt="No" title="No" /></a>';
					'</td>
					</tr>';
			}
			$this->_html .= '</table>';
		}
		// End fieldset
		$this->_html .= '
		<input type="hidden" name="token" value="'.Tools::getAdminTokenLite('AdminModules').'" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" value="" name="boxchecked">
		</form>
			</fieldset>';
		return $this->_html;
	}
	
	public function _displayAddForm()
	{
		$this->context->controller->addCSS(($this->_path).'admin_style.css', 'all');
		$this->context->controller->addJS(($this->_path).'js/admin_script.js', 'all');	
		$id_lang = (int)Context::getContext()->language->id;
		/* Sets Menu Item : depends if edited or added */
		$menu = null;
		if (Tools::isSubmit('mitem_id'))
			$menu = new JmsMenu((int)Tools::getValue('mitem_id'));
		//print_r($menu); exit;
		/* Checks if directory is writable */		
		if (!is_writable('.'))
			$this->adminDisplayWarning(sprintf($this->l('Modules %s must be writable (CHMOD 755 / 777)'), $this->name));

		/* Gets languages and sets which div requires translations */
		$id_lang_default = (int)Configuration::get('PS_LANG_DEFAULT');
		$languages = Language::getLanguages(false);
		$divLangName = 'name';
		$this->_html .= '<script type="text/javascript">id_language = Number('.$id_lang_default.');</script>';

		/* Form */
		$this->_html .= '<form action="'.Tools::safeOutput($_SERVER['REQUEST_URI']).'" method="post" enctype="multipart/form-data">';
		/* Fieldset edit/add */
		$this->_html .= '<fieldset class="width3">';
		if (Tools::isSubmit('addMenu')) /* Configure legend */
			$this->_html .= '<legend><img src="'._PS_ADMIN_IMG_.'add.gif" alt="" /> 2 - '.$this->l('Add Menu Item').'</legend>';
		elseif (Tools::isSubmit('mitem_id')) /* Edit legend */
			$this->_html .= '<legend><img src="'._PS_BASE_URL_.__PS_BASE_URI__.'modules/'.$this->name.'/logo.gif" alt="" /> 2 - '.$this->l('Edit Menu Item').'</legend>';
		/* Sets id slide as hidden */
		if ($menu && Tools::getValue('mitem_id'))
			$this->_html .= '<input type="hidden" name="mitem_id" value="'.$menu->id.'" id="slide_id" />';
		/* Sets position as hidden */
		$this->_html .= '<input type="hidden" name="ordering" value="'.(($menu != null) ? ($menu->ordering) : 0).'" id="ordering" />';

		/* Form content */
		/* Title */
		$this->_html .= '<br /><label>'.$this->l('Name:').' * </label><div class="margin-form">';
		foreach ($languages as $language)
		
			$this->_html .= '
					<div id="name_'.$language['id_lang'].'" style="display: '.($language['id_lang'] == $id_lang_default ? 'block' : 'none').';float: left;">
						<input type="text" name="name_'.$language['id_lang'].'" id="name_'.$language['id_lang'].'" size="30" value="'.(isset($menu->name[$language['id_lang']]) ? $menu->name[$language['id_lang']] : '').'"/>
					</div>';
		
		$this->_html .= $this->displayFlags($languages, $id_lang_default, $divLangName, 'name', true);
		$this->_html .= '</div><br /><br />';
		/* Parent */
		$jmshelper = new JmsHelper();
		if ($menu) 
			$parent_html = $jmshelper->getParentList($menu->parent_id, $menu->id);
		else 
			$parent_html = $jmshelper->getParentList();
			
		$this->_html .= '
		<label for="active_on">'.$this->l('Parent:').'</label>
		<div class="margin-form">'.$parent_html.'</div>';		
		/* Menu Type */
		if ($menu) 
			$type_html = $jmshelper->genList($this->type, 'type', $menu->type);
		else 
			$type_html = $jmshelper->genList($this->type, 'type');
		$this->_html .= '
		<label for="active_on">'.$this->l('Menu Type:').'</label>
		<div class="margin-form">'.$type_html.'
		</div>';
		$this->_html .= '<div id="jms-product" class="jms-box"><label for="active_on">'.$this->l('Product ID:').'</label>
		<div class="margin-form"><input type="text" name="product_id" class="jms-inputbox" value="';
		if ($menu && ($menu->type == 'product')) $this->_html .= $menu->value;
		$this->_html .= '" /></div></div>';
		//Show Title
		$this->_html .= '<div id="jms-show-title"><label for="active_on">'.$this->l('Show Title:').'</label>
		<div class="margin-form">';
		$this->_html .= '<img src="../img/admin/enabled.gif" alt="Yes" title="Yes" />
			<input type="radio" name="show_title" id="show_title_on" '.(($menu && (isset($menu->show_title) && (int)$menu->show_title == 1) || !$menu) ? 'checked="checked" ' : '').' value="1" />
			<label class="t" for="show_title_on">'.$this->l('Yes').'</label>
			<img src="../img/admin/disabled.gif" alt="No" title="No" style="margin-left: 10px;" />
			<input type="radio" name="show_title" id="show_title_off" '.(($menu && (isset($menu->show_title) && (int)$menu->show_title == 0)) ? 'checked="checked" ' : '').' value="0" />
			<label class="t" for="show_title_off">'.$this->l('No').'</label>';
		$this->_html .= '</div></div>';
		//menu Icon
		$this->_html .= '<div id="jms-menu-icon"><label for="active_on">'.$this->l('Menu Icon:').'</label>
		<div class="margin-form">';		
		//echo (int)$menu->menu_icon; exit;
		$this->_html .= '<img src="../img/admin/enabled.gif" alt="Yes" title="Yes" />
			<input type="radio" name="menu_icon" id="menu_icon_on" '.((!isset($menu) || (int)$menu->menu_icon == 0) ? '' : 'checked="checked"').' value="1" />
			<label class="t" for="menu_icon_on">'.$this->l('Yes').'</label>
			<img src="../img/admin/disabled.gif" alt="No" title="No" style="margin-left: 10px;" />
			<input type="radio" name="menu_icon" id="menu_icon_off" '.((!isset($menu) || (int)$menu->menu_icon == 0) ? 'checked="checked" ' : '').' value="0" />
			<label class="t" for="menu_icon_off">'.$this->l('No').'</label>';
		$this->_html .= '</div></div>';
		/* Class */
		$this->_html .= '<div id="jms-icon-class">
		<label for="active_on">'.$this->l('Icon Class').'</label>
		<div class="margin-form"><input type="text" name="icon_class" class="jms-inputbox" value="'.(($menu != null) ? ($menu->icon_class) : '').'" />
		<p>Class for span icon</p>';
		$this->_html .= '</div></div>';
		//Full width
		$this->_html .= '<div id="jms-fullwidth"><label for="active_on">'.$this->l('Full Width:').'</label>
		<div class="margin-form">';
		$this->_html .= '<img src="../img/admin/enabled.gif" alt="Yes" title="Yes" />
			<input type="radio" name="fullwidth" id="fullwidth_on" '.(($menu && (isset($menu->fullwidth) && (int)$menu->fullwidth == 1) || !$menu) ? 'checked="checked" ' : '').' value="1" />
			<label class="t" for="fullwidth_on">'.$this->l('Yes').'</label>
			<img src="../img/admin/disabled.gif" alt="No" title="No" style="margin-left: 10px;" />
			<input type="radio" name="fullwidth" id="fullwidth_off" '.(($menu && (isset($menu->fullwidth) && (int)$menu->fullwidth == 0)) ? 'checked="checked" ' : '').' value="0" />
			<label class="t" for="fullwidth_off">'.$this->l('No').'</label>';
		$this->_html .= '</div></div>';		
		//Category
		$this->_html .= '<div id="jms-category" class="jms-box"><label for="active_on">'.$this->l('Category:').'</label>
		<div class="margin-form">';
		$this->_html .= '<select name="category_id" id="category" class="jms-inputbox">';
		if ($menu && ($menu->type == 'category')) 
			$selected_cat = (int)$menu->value;
		else 		
			$selected_cat = 0;
		$this->getCategoryOption(1, (int)$id_lang, (int)Shop::getContextShopID(), $selected_cat);
		$this->_html .= '</select>';
		$this->_html .= '</div></div>';
		//CMS
		$this->_html .= '<div id="jms-cms" class="jms-box"><label>'.$this->l('CMS:').'</label>
		<div class="margin-form">';
		$this->_html .= '<select name="cms_id" id="cms" class="jms-inputbox">';
		if ($menu)				
			$this->getCMSOptions(0, 1, $id_lang, $menu->value);
		else 	
			$this->getCMSOptions(0, 1, $id_lang);
		$this->_html .= '</select>';
		$this->_html .= '</div></div>';
		//Manufacturer
		$this->_html .= '<div id="jms-manufacturer" class="jms-box"><label>'.$this->l('Manufacturer').'</label>';
		$this->_html .= '<div class="margin-form"><select name="manufacturer_id" id="manufacturer" class="jms-inputbox">';
		if ($menu && ($menu->type == 'manufacturer'))				
			$this->getManufacturers($id_lang, $menu->value);
		else 	
			$this->getManufacturers($id_lang);
		
		$this->_html .= '</select>';
		$this->_html .= '</div></div>';		
		//SUPPLIER
		$this->_html .= '<div id="jms-supplier" class="jms-box"><label>'.$this->l('Supplier').'</label>';
		$this->_html .= '<div class="margin-form"><select name="supplier_id" id="supplier" class="jms-inputbox">';
		if ($menu && ($menu->type == 'supplier'))				
			$this->getSuppliers($id_lang, $menu->value);
		else 	
			$this->getSuppliers($id_lang);
		$this->_html .= '</select>';
		$this->_html .= '</div></div>';
		//LINK			
		$this->_html .= '<div id="jms-link" class="jms-box"><label for="active_on">'.$this->l('Menu Link:').'</label>
		<div class="margin-form"><input type="text" name="link" class="jms-inputbox" value="';
		if ($menu && ($menu->type == 'link')) $this->_html .= $menu->value;
		$this->_html .= '" /></div></div>';
		//MODULE
		$this->_html .= '<div id="jms-module" class="jms-box"><label>'.$this->l('Module(Hook)').'</label>';				
		if ($menu && ($menu->type == 'module'))				
			$this->getModules(trim($menu->value));
		else 	
			$this->getModules();	
		$this->_html .= '</select>';
		$this->_html .= '</div></div>';
		//HTML		
		$this->_html .= '<div id="jms-html" class="jms-box"><label>'.$this->l('HTML').'</label>';
		if ($menu && ($menu->type == 'html')) $this->getHTML($menu->html_content);
		else 	
			$this->getHTML();
		$this->_html .= '</div></div>';				
		/* Group */
		$this->_html .= '
		<label for="active_on">'.$this->l('Group:').'</label>
		<div class="margin-form">
			<img src="../img/admin/enabled.gif" alt="Yes" title="Yes" />
			<input type="radio" name="group" id="group_on" '.(($menu && (isset($menu->group) && (int)$menu->group == 0)) ? '' : 'checked="checked" ').' value="1" />
			<label class="t" for="group_on">'.$this->l('Yes').'</label>
			<img src="../img/admin/disabled.gif" alt="No" title="No" style="margin-left: 10px;" />
			<input type="radio" name="group" id="group_off" '.(($menu && (isset($menu->group) && (int)$menu->group == 0) || !$menu) ? 'checked="checked" ' : '').' value="0" />
			<label class="t" for="group_off">'.$this->l('No').'</label>
		</div>';
		//Columns of submenus			
		if ($menu && isset($menu->cols))  
			$cols = (int)$menu->cols;
		
		else 
			$cols = 1;
					
		$this->_html .= '<label for="active_on">'.$this->l('Column of Sub menus:').'</label>
		<div class="margin-form">
			<select class="jms-inputbox" name="cols">
				<option value="1" '.(($cols == 1) ? 'selected="selected" ' : '').'>1</option>
				<option value="2" '.(($cols == 2) ? 'selected="selected" ' : '').'>2</option>
				<option value="3" '.(($cols == 3) ? 'selected="selected" ' : '').'>3</option>
				<option value="4" '.(($cols == 4) ? 'selected="selected" ' : '').'>4</option>
				<option value="6" '.(($cols == 6) ? 'selected="selected" ' : '').'>6</option>
				<option value="12" '.(($cols == 12) ? 'selected="selected" ' : '').'>12</option>
			</select>
		</div>';
		//Width of submenus					
		$this->_html .= '<label for="active_on">'.$this->l('Width of Sub menus:').'</label>
		<div class="margin-form"><input type="text" name="subwidth" class="jms-inputbox" value="'.(($menu != null) ? ($menu->subwidth) : '200').'" /> px</div>';
		//Width	
		$width = 12;
		if ($menu && isset($menu->width))  
			$width = (int)$menu->width;
		
		else 
			$cols = 1;
						
		$this->_html .= '<label for="active_on">'.$this->l('Width:').'</label>
		<div class="margin-form">
		<select class="jms-inputbox" name="width">
				<option value="12" '.(($width == 12) ? 'selected="selected" ' : '').'>12</option>
				<option value="11" '.(($width == 11) ? 'selected="selected" ' : '').'>11</option>
				<option value="10" '.(($width == 10) ? 'selected="selected" ' : '').'>10</option>
				<option value="9" '.(($width == 9) ? 'selected="selected" ' : '').'>9</option>
				<option value="8" '.(($width == 8) ? 'selected="selected" ' : '').'>8</option>
				<option value="7" '.(($width == 7) ? 'selected="selected" ' : '').'>7</option>
				<option value="6" '.(($width == 6) ? 'selected="selected" ' : '').'>6</option>
				<option value="5" '.(($width == 5) ? 'selected="selected" ' : '').'>5</option>
				<option value="4" '.(($width == 4) ? 'selected="selected" ' : '').'>4</option>
				<option value="3" '.(($width == 3) ? 'selected="selected" ' : '').'>3</option>
				<option value="2" '.(($width == 2) ? 'selected="selected" ' : '').'>2</option>
				<option value="1" '.(($width == 1) ? 'selected="selected" ' : '').'>1</option>
		</select>		
		<p>Have 12 colums for menu grid </p></div>';		
		/* Target */
		if ($menu && isset($menu->group))
		$target = $menu->target;
		else
		$target = '';
		$this->_html .= '
		<label for="active_on">'.$this->l('Target:').'</label>
		<div class="margin-form">
			<select name="target" id="target">
				<option value="_self" '.(($target == '_self') ? 'selected="selected" ' : '').'>'.$this->l('Self').'</option>
				<option value="_parent" '.(($target == '_parent') ? 'selected="selected" ' : '').'>'.$this->l('Parent').'</option>
				<option value="_blank" '.(($target == '_blank') ? 'selected="selected" ' : '').'>'.$this->l('Blank').'</option>
				<option value="_top" '.(($target == '_top') ? 'selected="selected" ' : '').'>'.$this->l('Top').'</option>
			</select>			
		</div>';
		/* Class */
		$this->_html .= '
		<label for="active_on">'.$this->l('Menu Class Suffix:').'</label>
		<div class="margin-form"><input type="text" name="mclass" class="jms-inputbox" value="'.(($menu != null) ? ($menu->mclass) : '').'" />
		<p>Class suffix for menu item</p></div>';
		/* Active */
		$this->_html .= '
		<label for="active_on">'.$this->l('Active:').'</label>
		<div class="margin-form">
			<img src="../img/admin/enabled.gif" alt="Yes" title="Yes" />
			<input type="radio" name="active" id="active_on" '.(($menu && (isset($menu->active) && (int)$menu->active == 1) || !$menu) ? 'checked="checked" ' : '').' value="1" />
			<label class="t" for="active_on">'.$this->l('Yes').'</label>
			<img src="../img/admin/disabled.gif" alt="No" title="No" style="margin-left: 10px;" />
			<input type="radio" name="active" id="active_off" '.(($menu && (isset($menu->active) && (int)$menu->active == 0)) ? 'checked="checked" ' : '').' value="0" />
			<label class="t" for="active_off">'.$this->l('No').'</label>
		</div>';
		/* Save */
		$this->_html .= '
		<p class="center">
			<input type="submit" class="button" name="submitMenu" value="'.$this->l('Save').'" />
			<a class="button" style="position:relative; padding:3px 3px 4px 3px; top:1px" href="'.AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'">'.$this->l('Cancel').'</a>
		</p>';

		/* End of fieldset & form */
		$this->_html .= '
			<p>*'.$this->l('Required fields').'</p>
			</fieldset>
		</form>';
	}
	private function getHTML($selected_value = '')
	{
		$this->_html .= '<div class="margin-form">
		<textarea name="html_content" rows="4" cols="44">'.$selected_value.'</textarea>';	
		
	}
	private function getCategoryOption($id_category = 1, $id_lang = false, $id_shop = false, $selected_cat = 0, $recursive = true)
	{
		$id_lang = $id_lang ? (int)$id_lang : (int)Context::getContext()->language->id;
		$category = new Category((int)$id_category, (int)$id_lang, (int)$id_shop);		
		if (is_null($category->id))
			return;

		if ($recursive)
		{
			$children = Category::getChildren((int)$id_category, (int)$id_lang, true, (int)$id_shop);
			$spacer = str_repeat('&nbsp;', 2 * (int)$category->level_depth);
		}

		$shop = (object)Shop::getShop((int)$category->getShopID());
		$this->_html .= '<option value="'.(int)$category->id.'" '.(($category->id == $selected_cat) ? 'selected="selected"' : '').'>'.(isset($spacer) ? $spacer : '').$category->name.' ('.$shop->name.')</option>';

		if (isset($children) && count($children))
			foreach ($children as $child)
			
				$this->getCategoryOption((int)$child['id_category'], (int)$id_lang, (int)$child['id_shop'], $selected_cat);
			
	}
	
	private function getCMSOptions($parent = 0, $depth = 1, $id_lang = false, $selected_value = '')
	{
		$selected_value = trim($selected_value);		
		$id_lang = $id_lang ? (int)$id_lang : (int)Context::getContext()->language->id;

		$categories = $this->getCMSCategories(false, (int)$parent, (int)$id_lang);
		$pages = $this->getCMSPages((int)$parent, false, (int)$id_lang);

		$spacer = str_repeat('&nbsp;', 2 * (int)$depth);

		foreach ($categories as $category)
		{
			$this->_html .= '<option value="CMS_CAT'.$category['id_cms_category'].'" '.(($selected_value == 'CMS_CAT'.$category['id_cms_category']) ? 'selected="selected"' : '').' style="font-weight: bold;">'.$spacer.$category['name'].'</option>';
			$this->getCMSOptions($category['id_cms_category'], (int)$depth + 1, (int)$id_lang, $selected_value);
		}

		foreach ($pages as $page)
			$this->_html .= '<option value="CMS'.$page['id_cms'].'" '.(($selected_value == ('CMS'.$page['id_cms'])) ? 'selected="selected"' : '').'>'.$spacer.$page['meta_title'].'</option>';
	}
	
	private function getCMSCategories($recursive = false, $parent = 1, $id_lang = false)
	{
		$id_lang = $id_lang ? (int)$id_lang : (int)Context::getContext()->language->id;
		$categories = array();
		if ($recursive === false)
		{
			$sql = 'SELECT bcp.`id_cms_category`, bcp.`id_parent`, bcp.`level_depth`, bcp.`active`, bcp.`position`, cl.`name`, cl.`link_rewrite`
				FROM `'._DB_PREFIX_.'cms_category` bcp
				INNER JOIN `'._DB_PREFIX_.'cms_category_lang` cl
				ON (bcp.`id_cms_category` = cl.`id_cms_category`)
				WHERE cl.`id_lang` = '.(int)$id_lang.'
				AND bcp.`id_parent` = '.(int)$parent;

			return Db::getInstance()->executeS($sql);
		}
		else
		{
			$sql = 'SELECT bcp.`id_cms_category`, bcp.`id_parent`, bcp.`level_depth`, bcp.`active`, bcp.`position`, cl.`name`, cl.`link_rewrite`
				FROM `'._DB_PREFIX_.'cms_category` bcp
				INNER JOIN `'._DB_PREFIX_.'cms_category_lang` cl
				ON (bcp.`id_cms_category` = cl.`id_cms_category`)
				WHERE cl.`id_lang` = '.(int)$id_lang.'
				AND bcp.`id_parent` = '.(int)$parent;

			$results = Db::getInstance()->executeS($sql);
			foreach ($results as $result)
			{
				$sub_categories = $this->getCMSCategories(true, $result['id_cms_category'], (int)$id_lang);
				if ($sub_categories && count($sub_categories) > 0)
					$result['sub_categories'] = $sub_categories;
				$categories[] = $result;
			}

			return isset($categories) ? $categories : false;
		}

	}
	
	private function getCMSPages($id_cms_category, $id_shop = false, $id_lang = false)
	{
		$id_shop = ($id_shop !== false) ? (int)$id_shop : (int)Context::getContext()->shop->id;
		$id_lang = $id_lang ? (int)$id_lang : (int)Context::getContext()->language->id;

		$sql = 'SELECT c.`id_cms`, cl.`meta_title`, cl.`link_rewrite`
			FROM `'._DB_PREFIX_.'cms` c
			INNER JOIN `'._DB_PREFIX_.'cms_shop` cs
			ON (c.`id_cms` = cs.`id_cms`)
			INNER JOIN `'._DB_PREFIX_.'cms_lang` cl
			ON (c.`id_cms` = cl.`id_cms`)
			WHERE c.`id_cms_category` = '.(int)$id_cms_category.'
			AND cs.`id_shop` = '.(int)$id_shop.'
			AND cl.`id_lang` = '.(int)$id_lang.'
			AND c.`active` = 1
			ORDER BY `position`';

		return Db::getInstance()->executeS($sql);
	}
	private function getModules($selected_value = '')
	{
		$this->_html .= '<div class="margin-form"><select name="hook_name" id="hook" class="jms-inputbox">';
		$headermodules = Hook::getHookModuleExecList('displayHeader');	
		$count_headermodules = count($headermodules);
		for ($i = 0; $i < $count_headermodules; $i++)
		{
			$module = $headermodules[$i];
			if ($module['id_module'])
				$this->_html .= '<option value="displayHeader-'.$module['id_module'].'" '.(($selected_value == 'displayHeader-'.$module['id_module']) ? 'selected="selected"' : '').'>'.$module['module'].' (displayHeader)</option>';	 
		}
		$topmodules = Hook::getHookModuleExecList('displayTop');
		$count_topmodules = count($topmodules);			
		for ($i = 0; $i < $count_topmodules; $i++)
		{
			$module = $topmodules[$i];
			if ($module['id_module'])
				$this->_html .= '<option value="displayTop-'.$module['id_module'].'" '.(($selected_value == 'displayTop-'.$module['id_module']) ? 'selected="selected"' : '').'>'.$module['module'].' (displayTop)</option>';	 
		}
		$leftmodules = Hook::getHookModuleExecList('displayLeftColumn');
		$count_leftmodules = count($leftmodules);
		for ($i = 0; $i < $count_leftmodules; $i++)
		{
			$module = $leftmodules[$i];
			if ($module['id_module'])
				$this->_html .= '<option value="displayLeftColumn-'.$module['id_module'].'" '.(($selected_value == 'displayLeftColumn-'.$module['id_module']) ? 'selected="selected"' : '').'>'.$module['module'].' (displayLeftColumn)</option>';	 
		}
		$rightmodules = Hook::getHookModuleExecList('displayRightColumn');	
		$count_rightmodules = count($rightmodules);
		for ($i = 0; $i < $count_rightmodules; $i++)
		{
			$module = $rightmodules[$i];
			if ($module['id_module'])
				$this->_html .= '<option value="displayRightColumn-'.$module['id_module'].'" '.(($selected_value == 'displayRightColumn-'.$module['id_module']) ? 'selected="selected"' : '').'>'.$module['module'].' (displayRightColumn)</option>';	 
		}
					
		$footermodules = Hook::getHookModuleExecList('displayFooter');
		$count_footermodules = count($footermodules);
		for ($i = 0; $i < $count_footermodules; $i++)
		{
			$module = $footermodules[$i];
			if ($module['id_module'])
				$this->_html .= '<option value="displayFooter-'.$module['id_module'].'" '.(($selected_value == 'displayFooter-'.$module['id_module']) ? 'selected="selected"' : '').'>'.$module['module'].' (displayFooter)</option>';	 
		}
	}	
	private function getManufacturers($id_lang = false, $selected_value = 0)
	{
		$manufacturers = Manufacturer::getManufacturers(false, $id_lang);
		foreach ($manufacturers as $manufacturer)
			$this->_html .= '<option value="'.$manufacturer['id_manufacturer'].'" '.(($selected_value == $manufacturer['id_manufacturer']) ? 'selected="selected"' : '').'>'.$manufacturer['name'].'</option>';
	}
	private function getSuppliers($id_lang = false, $selected_value = 0)
	{
		$suppliers = Supplier::getSuppliers(false, $id_lang);
		foreach ($suppliers as $supplier)
			$this->_html .= '<option value="'.$supplier['id_supplier'].'" '.(($selected_value == $supplier['id_supplier']) ? 'selected="selected"' : '').'>'.$supplier['name'].'</option>';
	}		
	public function hookHeader()
	{
		if (Configuration::get('PS_CATALOG_MODE'))
			return;

		$this->context->controller->addJS(($this->_path).'js/jquery.hoverIntent.minified.js');			
		$this->context->controller->addJS(($this->_path).'js/jquery.jmsmegamenu.js');
		$this->context->controller->addCSS(($this->_path).'css/style.css', 'all');		
		$this->context->controller->addCSS(($this->_path).'css/off-canvas.css', 'all');		
	}		
	public function hookDisplayTop()
	{
		$this->context->controller->addJS($this->_path.'js/jquery.hoverIntent.minified.js');			
		$this->context->controller->addJS($this->_path.'js/jquery.jmsmegamenu.js');		
		$this->context->controller->addCSS(($this->_path).'css/style.css', 'all');		
		$this->context->controller->addCSS(($this->_path).'css/off-canvas.css', 'all');
		$jmsmegamenu = new JmsMegamenu();			
		
		
		$menu_html = $jmsmegamenu->render(true);					
		$this->smarty->assign(array(
			'menu_html' => $menu_html,			
			'drop_event' => Configuration::get('JMSDROPMEGAMENU_DROP_EVENT'),
			'openspeed' => Configuration::get('JMSDROPMEGAMENU_OPENSPEED'),
			'closespeed' => Configuration::get('JMSDROPMEGAMENU_CLOSESPEED')
		));		
		return $this->display(__FILE__, 'jmsdropmegamenu.tpl');
	}
	public function hookDisplayTopNav()
	{
		return $this->hookDisplayTop();
	}
}
