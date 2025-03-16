<?php
/**
* 2007-2014 PrestaShop
*
* Jms Advance Footer
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

if (!defined('_PS_VERSION_'))
	exit;
include_once(_PS_MODULE_DIR_.'jmsadvfooter/JmsRow.php');
include_once(_PS_MODULE_DIR_.'jmsadvfooter/JmsBlock.php');
include_once(_PS_MODULE_DIR_.'jmsadvfooter/JmsLink.php');
class JmsAdvfooter extends Module
{
	private $_html = '';
	private $_postErrors = array();
	public $hookAssign = array();
	public function __construct()
	{
		$this->name = 'jmsadvfooter';
		$this->tab = 'front_office_features';
		$this->version = '0.1';
		$this->author = 'Joommasters';
		$this->need_instance = 0;
		$this->secure_key = Tools::encrypt($this->name);		
		$this->bootstrap = true;

		parent::__construct();

		$this->displayName = $this->l('Jms Advance Footer.');
		$this->description = $this->l('Easy to create footer with multiple row and multiple block.');
		$this->hookAssign = array('rightcolumn','leftcolumn','home','top','footer');
	}

	public function install()
	{
		if (parent::install() && $this->registerHook('displayFooter') && $this->registerHook('actionShopDataDuplication'))
		{
			$res = true;
			/* Creates tables */
			$res &= $this->createTables();
			if ($res)
				$this->installSamples();
			return $res;	
		}		
		return false;		
	}
	private function installSamples()
	{		
		$languages = Language::getLanguages(false);
		$context = Context::getContext();	
		$res = true;
		//add row 1
		$row = new JmsRow();
		$row->title = 'Footer Row';
		$row->class = 'footer-navbar';		
		$row->active = 1;
		$row->ordering = 0;
		$row->id_shop = $context->shop->id;	
		$res &= $row->add();	
		
		//add block 1 row 1
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 16.67;
		$block->show_title = 1;
		$block->block_type = 'custom_html';
		$block->hook_name = 'footer';		
		$block->module_id = 0;		
		$block->active = 1;
		$block->ordering = 0;
		$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks` (`id_row`,`width`,`show_title`,`block_type`,`hook_name`,`module_id`,`active`,`ordering` )
			VALUES('.$block->id_row.','.$block->width.','.$block->show_title.',"'.$block->block_type.'","'.$block->hook_name.'",'.$block->module_id.','.$block->active.','.$block->ordering.')'
		);
		
		$results = Db::getInstance()->getRow('SELECT * FROM `'._DB_PREFIX_.'jmsadvf_blocks` WHERE `id_row`= '.$block->id_row.' AND `block_type`="'.$block->block_type.'" AND `hook_name`="'.$block->hook_name.'" AND `ordering` ='.$block->ordering);
		
		$result = $results['id_block'];
		foreach ($languages as $language)
		{
			$block->title[$language['id_lang']] = 'Vehicles';
			
			$abc = '<div class=\"block-content\">
			<ul>
			<li><a href=\"#\">Compacts</a></li>
			<li><a href=\"#\">Sedans</a></li>
			<li><a href=\"#\">SUVs</a></li>
			<li><a href=\"#\">Pickups</a></li>
			<li><a href=\"#\">Vans & trucks</a></li>
			</ul>
			</div>';
						
			$block->html_content[$language['id_lang']] = $abc;
			
			$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks_lang` (`id_block`,`id_lang`,`title`,`html_content`)
			VALUES('.$result.','.$language['id_lang'].',"'.$block->title[$language['id_lang']].'","'.$abc.'")'
			);
		}
		
		//add block 2 row 1
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 16.67;
		$block->show_title = 1;
		$block->block_type = 'custom_html';
		$block->hook_name = 'footer';		
		$block->module_id = 0;		
		$block->active = 1;
		$block->ordering = 1;
		$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks` (`id_row`,`width`,`show_title`,`block_type`,`hook_name`,`module_id`,`active`,`ordering` )
			VALUES('.$block->id_row.','.$block->width.','.$block->show_title.',"'.$block->block_type.'","'.$block->hook_name.'",'.$block->module_id.','.$block->active.','.$block->ordering.')'
		);
		
		$results = Db::getInstance()->getRow('SELECT * FROM `'._DB_PREFIX_.'jmsadvf_blocks` WHERE `id_row`= '.$block->id_row.' AND `block_type`="'.$block->block_type.'" AND `hook_name`="'.$block->hook_name.'" AND `ordering` ='.$block->ordering);
		
		$result = $results['id_block'];
		foreach ($languages as $language)
		{
			$block->title[$language['id_lang']] = 'Services';
			
			$abc = '<div class=\"block-content\">
			<ul>
			<li><a href=\"#\">Buy a car</a></li>
			<li><a href=\"#\">Repair & care</a></li>
			<li><a href=\"#\">Buy back</a></li>
			<li><a href=\"#\">Sell your car</a></li>
			<li><a href=\"#\">Other</a></li>
			</ul>
			</div>';
						
			$block->html_content[$language['id_lang']] = $abc;
			
			$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks_lang` (`id_block`,`id_lang`,`title`,`html_content`)
			VALUES('.$result.','.$language['id_lang'].',"'.$block->title[$language['id_lang']].'","'.$abc.'")'
			);
		}
		
		//add block 3 row 1
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 16.67;
		$block->show_title = 1;
		$block->block_type = 'custom_html';
		$block->hook_name = 'footer';		
		$block->module_id = 0;		
		$block->active = 1;
		$block->ordering = 2;
		$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks` (`id_row`,`width`,`show_title`,`block_type`,`hook_name`,`module_id`,`active`,`ordering` )
			VALUES('.$block->id_row.','.$block->width.','.$block->show_title.',"'.$block->block_type.'","'.$block->hook_name.'",'.$block->module_id.','.$block->active.','.$block->ordering.')'
		);
		
		$results = Db::getInstance()->getRow('SELECT * FROM `'._DB_PREFIX_.'jmsadvf_blocks` WHERE `id_row`= '.$block->id_row.' AND `block_type`="'.$block->block_type.'" AND `hook_name`="'.$block->hook_name.'" AND `ordering` ='.$block->ordering);
		
		$result = $results['id_block'];
		foreach ($languages as $language)
		{
			$block->title[$language['id_lang']] = 'Categories';
			
			$abc = '<div class=\"block-content\">
			<ul>
			<li><a href=\"#\">Driving school</a></li>
			<li><a href=\"#\">Old timer</a></li>
			<li><a href=\"#\">VIP customer</a></li>
			<li><a href=\"#\">Generak</a></li>
			<li><a href=\"#\">Sport car</a></li>
			</ul>
			</div>';
						
			$block->html_content[$language['id_lang']] = $abc;
			
			$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks_lang` (`id_block`,`id_lang`,`title`,`html_content`)
			VALUES('.$result.','.$language['id_lang'].',"'.$block->title[$language['id_lang']].'","'.$abc.'")'
			);
		}
		
		//add block 4 row 1
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 16.67;
		$block->show_title = 1;
		$block->block_type = 'custom_html';
		$block->hook_name = 'footer';		
		$block->module_id = 0;		
		$block->active = 1;
		$block->ordering = 3;
		$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks` (`id_row`,`width`,`show_title`,`block_type`,`hook_name`,`module_id`,`active`,`ordering` )
			VALUES('.$block->id_row.','.$block->width.','.$block->show_title.',"'.$block->block_type.'","'.$block->hook_name.'",'.$block->module_id.','.$block->active.','.$block->ordering.')'
		);
		
		$results = Db::getInstance()->getRow('SELECT * FROM `'._DB_PREFIX_.'jmsadvf_blocks` WHERE `id_row`= '.$block->id_row.' AND `block_type`="'.$block->block_type.'" AND `hook_name`="'.$block->hook_name.'" AND `ordering` ='.$block->ordering);
		
		$result = $results['id_block'];
		foreach ($languages as $language)
		{
			$block->title[$language['id_lang']] = 'Articles';
			
			$abc = '<div class=\"block-content\">
			<ul>
			<li><a href=\"#\">Best car of year</a></li>
			<li><a href=\"#\">Road assistance</a></li>
			<li><a href=\"#\">Car capital</a></li>
			<li><a href=\"#\">Insurance</a></li>
			<li><a href=\"#\">Staff pick</a></li>
			</ul>
			</div>';
						
			$block->html_content[$language['id_lang']] = $abc;
			
			$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks_lang` (`id_block`,`id_lang`,`title`,`html_content`)
			VALUES('.$result.','.$language['id_lang'].',"'.$block->title[$language['id_lang']].'","'.$abc.'")'
			);
		}
		//add block 5 row 1		
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 33.3;
		$block->show_title = 1;
		$block->block_type = 'module';
		$block->hook_name = 'footer';		
		$module_cms_id = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT m.`id_module`
		FROM '._DB_PREFIX_.'module m					
		WHERE m.name = "blockcontactinfos"');
		$block->module_id = $module_cms_id['id_module'];
		$block->active = 1;
		$block->ordering = 4;
		foreach ($languages as $language)
			$block->title[$language['id_lang']] = 'Information';
		$block->add();
		
		//add row 2
		$row = new JmsRow();
		$row->title = 'Social sharing';
		$row->class = 'social_sharing';		
		$row->active = 1;
		$row->ordering = 1;
		$row->id_shop = $context->shop->id;	
		$res &= $row->add();		
		
		//add block 5 row 1		
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 100;
		$block->show_title = 0;
		$block->block_type = 'module';
		$block->hook_name = 'footer';		
		$module_cms_id = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT m.`id_module`
		FROM '._DB_PREFIX_.'module m					
		WHERE m.name = "blocksocial"');
		$block->module_id = $module_cms_id['id_module'];
		$block->active = 1;
		$block->ordering = 0;
		foreach ($languages as $language)
			$block->title[$language['id_lang']] = 'Social';
		$block->add();
		
		//add row 3
		$row = new JmsRow();
		$row->title = 'Copyright Row';
		$row->class = 'footer-bottom-block';		
		$row->active = 1;
		$row->ordering = 3;
		$row->id_shop = $context->shop->id;	
		$res &= $row->add();		
		
		//add block 1 row 3		
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 30;
		$block->show_title = 0;
		$block->block_type = 'module';
		$block->hook_name = 'footer';		
		$module_cms_id = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT m.`id_module`
		FROM '._DB_PREFIX_.'module m					
		WHERE m.name = "blockpaymentlogo"');
		$block->module_id = $module_cms_id['id_module'];
		$block->active = 1;
		$block->ordering = 0;
		foreach ($languages as $language)
			$block->title[$language['id_lang']] = 'Payment';
		$block->add();
		
		//add copyright block
		$block = new JmsBlock();
		$block->id_row = $row->id;
		$block->width = 70;
		$block->show_title = 0;
		$block->block_type = 'custom_html';
		$block->hook_name = 'footer';		
		$block->module_id = 0;		
		$block->active = 1;
		$block->ordering = 1;
		$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks` (`id_row`,`width`,`show_title`,`block_type`,`hook_name`,`module_id`,`active`,`ordering` )
			VALUES('.$block->id_row.','.$block->width.','.$block->show_title.',"'.$block->block_type.'","'.$block->hook_name.'",'.$block->module_id.','.$block->active.','.$block->ordering.')'
		);
		$results = Db::getInstance()->getRow('SELECT id_block FROM `'._DB_PREFIX_.'jmsadvf_blocks` WHERE `id_row`= '.$block->id_row.' AND `block_type`="'.$block->block_type.'" AND `hook_name`="'.$block->hook_name.'" AND `ordering`='.$block->ordering);
		$result = $results['id_block'];
		foreach ($languages as $language)
		{
			$block->title[$language['id_lang']] = 'Copyright text';
			$abc = 'All Rights Reserved.Designed by <a href=\"#\">Joommasters.com</a>. Powered by <a href=\"#\">Prestashop</a>.';
						
			$block->html_content[$language['id_lang']] = $abc;
			$res &= Db::getInstance()->execute('
			INSERT INTO `'._DB_PREFIX_.'jmsadvf_blocks_lang` (`id_block`,`id_lang`,`title`,`html_content`)
			VALUES('.$result.','.$language['id_lang'].',"'.$block->title[$language['id_lang']].'","'.$abc.'")'
			);
		}
		return $res;		
	}
	
	public function uninstall()
	{
		/* Deletes Module */
		if (parent::uninstall())
		{
			/* Deletes tables */
			$res = $this->deleteTables();
			/* Unsets configuration */						
			return $res;
		}
		return false;
	}
	/**
	 * Creates tables
	 */
	protected function createTables()
	{	
		$res = (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsadvf_rows` (
				`id_row` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_shop` int(10) unsigned NOT NULL,
				`title` varchar(255) NOT NULL,
				`class` varchar(50) NOT NULL,
				`active` tinyint(1) unsigned NOT NULL DEFAULT \'0\',
				`ordering` int(10) unsigned NOT NULL,		
				PRIMARY KEY (`id_row`, `id_shop`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');
		
		$res &= Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsadvf_blocks` (
			  `id_block` int(10) unsigned NOT NULL AUTO_INCREMENT,			  
			  `id_row` int(10) unsigned NOT NULL,
			  `width` float NOT NULL,
  			  `show_title` tinyint(1) unsigned NOT NULL,
			  `block_type` varchar(25) NOT NULL,
			  `hook_name` varchar(30) NOT NULL,			  			  
			  `module_id` int(10) unsigned NOT NULL,  			  
			  `active` tinyint(1) unsigned NOT NULL DEFAULT \'0\',
			  `ordering` int(10) unsigned NOT NULL,			  			  
			  PRIMARY KEY (`id_block`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');
		$res &= (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsadvf_blocks_lang` (
				`id_block` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_lang` int(10) unsigned NOT NULL,
				`title` varchar(255) NOT NULL,
			  	`html_content` text NOT NULL,			  				  	
				PRIMARY KEY (`id_block`, `id_lang`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');		
		$res &= (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsadvf_links` (
				`id_link` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_block` int(10) unsigned NOT NULL,
				`value` varchar(255) NOT NULL,				
				`active` tinyint(1) unsigned NOT NULL DEFAULT \'0\',
				`ordering` int(10) unsigned NOT NULL,			  			  		  				  	
				PRIMARY KEY (`id_link`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');	
		$res &= (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsadvf_links_lang` (
  				`id_link` int(10) unsigned NOT NULL,
  				`id_lang` int(10) unsigned NOT NULL,
  				`title` varchar(255) NOT NULL,
  				PRIMARY KEY (`id_link`,`id_lang`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;
		');	
		return $res;
	}

	/**
	 * deletes tables
	 */
	protected function deleteTables()
	{
		$rows = $this->getRows();
		
		foreach ($rows as $row)
		{
			$to_del = new JmsRow($row['id_row']);
			$to_del->delete();
		}
		
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsadvf_rows`;');
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsadvf_blocks`;');
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsadvf_blocks_lang`;');
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsadvf_links`;');
		Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsadvf_links_lang`;');
		return true;
	}
	
	public function getContent()
	{
		$this->_html .= $this->headerHTML();		
		/* Validate & process */
		if (Tools::isSubmit('submitRow') || Tools::isSubmit('delete_id_row') || Tools::isSubmit('submitAdvFooter') || Tools::isSubmit('changeRowStatus') || Tools::isSubmit('submitBlock') || Tools::isSubmit('delete_id_block') || Tools::isSubmit('changeBlockStatus') || Tools::isSubmit('changeLinkStatus') || Tools::isSubmit('submitLink') || Tools::isSubmit('delete_id_link'))
		{
			if ($this->_postValidation())
			{				
				$this->_postProcess();
				$this->_html .= $this->renderList();
			}
			else 
			{
				$this->_html .= $this->renderNavigation();
				$this->_html .= $this->renderList();
			}	

			$this->clearCache();
		}
		elseif (Tools::isSubmit('addLink') || (Tools::isSubmit('id_link') && $this->linkExists((int)Tools::getValue('id_link')))) 
		{
			$this->_html .= $this->renderNavigation();
			$this->_html .= $this->renderLinkAddForm();			
		}
		elseif (Tools::isSubmit('addBlock') || (Tools::isSubmit('id_block') && $this->blockExists((int)Tools::getValue('id_block')))) 
		{
			$this->_html .= $this->renderNavigation();
			$this->_html .= $this->renderBlockAddForm();
			$this->_html .= $this->renderLinkList((int)Tools::getValue('id_block'), (int)Tools::getValue('id_row'));
		}					
		elseif (Tools::isSubmit('addRow') || (Tools::isSubmit('id_row') && $this->rowExists((int)Tools::getValue('id_row')))) 
		{
			$this->_html .= $this->renderNavigation();
			$this->_html .= $this->renderAddForm();
			$this->_html .= $this->renderBlockList((int)Tools::getValue('id_row'));
		}
		else					
			$this->_html .= $this->renderList();
		return $this->_html;
	}
	
	private function _postValidation()
	{
		$errors = array();

		/* Validation for configuration */
		if (Tools::isSubmit('changeRowStatus'))
		{
			if (!Validate::isInt(Tools::getValue('id_row')))
				$errors[] = $this->l('Invalid row');
		}
		/* Validation for Point */
		elseif (Tools::isSubmit('submitRow'))
		{	
			/* If edit : checks id_row */
			if (Tools::isSubmit('id_row'))
			{					
				if (!Validate::isInt(Tools::getValue('id_row')) && !$this->rowExists(Tools::getValue('id_row')))
					$errors[] = $this->l('Invalid id_row');
			}
			if (Tools::strlen(Tools::getValue('title')) > 255)
				$errors[] = $this->l('The title is too long.');
			if (Tools::strlen(Tools::getValue('title')) == 0)
				$errors[] = $this->l('The title is not set.');
		}
		elseif (Tools::isSubmit('changeBlockStatus')) 
		{
			if (!Validate::isInt(Tools::getValue('id_block')))
				$errors[] = $this->l('Invalid block');
		}
		elseif (Tools::isSubmit('submitBlock')) 
		{
			/* If edit : checks id_row */
			if (Tools::isSubmit('id_block'))
			{					
				if (!Validate::isInt(Tools::getValue('id_block')) && !$this->blockExists(Tools::getValue('id_block')))
					$errors[] = $this->l('Invalid id_block');
			}
			$languages = Language::getLanguages(false);
			foreach ($languages as $language)
			{
				if (Tools::strlen(Tools::getValue('title_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The title is too long.');				
			}
			$id_lang_default = (int)Configuration::get('PS_LANG_DEFAULT');
			if (Tools::strlen(Tools::getValue('title_'.$id_lang_default)) == 0)
				$errors[] = $this->l('The title is not set.');
		}		
		elseif (Tools::isSubmit('changeLinkStatus')) 
		{
			if (!Validate::isInt(Tools::getValue('id_link')))
				$errors[] = $this->l('Invalid link');
		}		
		elseif (Tools::isSubmit('submitLink')) 
		{
			/* If edit : checks id_row */
			if (Tools::isSubmit('id_link'))
			{					
				if (!Validate::isInt(Tools::getValue('id_link')) && !$this->linkExists(Tools::getValue('id_link')))
					$errors[] = $this->l('Invalid id_link');
			}
			$languages = Language::getLanguages(false);
			foreach ($languages as $language)
			{
				if (Tools::strlen(Tools::getValue('title_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The title is too long.');				
			}
			$id_lang_default = (int)Configuration::get('PS_LANG_DEFAULT');
			if (Tools::strlen(Tools::getValue('title_'.$id_lang_default)) == 0)
				$errors[] = $this->l('The title is not set.');								
		} /* Validation for deletion */
		elseif (Tools::isSubmit('delete_id_row'))
		{
			if	((!Validate::isInt(Tools::getValue('delete_id_row')) || !$this->rowExists((int)Tools::getValue('delete_id_row'))))
				$errors[] = $this->l('Invalid id_row');			
			else 
			{
				$_blocks = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
				SELECT hs.`id_block`, hsl.`title`, hs.`active`,hs.`id_row`
				FROM '._DB_PREFIX_.'jmsadvf_blocks hs
				LEFT JOIN '._DB_PREFIX_.'jmsadvf_blocks_lang hsl ON (hsl.id_block = hs.id_block)			
				WHERE hs.id_row = '.(int)Tools::getValue('delete_id_row'));
				if	(count($_blocks) > 0) 
				{					
					$errors[] = $this->l('You cant delele Row has blocks');
					$this->_html .= $this->displayError('You cant delele Row has blocks');
					//Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
					return false;
				}
			}	
		}	
		elseif (Tools::isSubmit('delete_id_block') && (!Validate::isInt(Tools::getValue('delete_id_block')) || !$this->blockExists((int)Tools::getValue('delete_id_block'))))
			$errors[] = $this->l('Invalid id_block');		
		elseif (Tools::isSubmit('delete_id_link') && (!Validate::isInt(Tools::getValue('delete_id_link')) || !$this->linkExists((int)Tools::getValue('delete_id_link'))))		
			$errors[] = $this->l('Invalid id_link');		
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
		$context = Context::getContext();		
		
		if (Tools::isSubmit('changeRowStatus') && Tools::isSubmit('id_row'))
		{			
			$row = new JmsRow((int)Tools::getValue('id_row'));
			if ($row->active == 0)
				$row->active = 1;
			else
				$row->active = 0;
			$res = $row->update();
			$this->clearCache();
			$this->_html .= ($res ? $this->displayConfirmation($this->l('status updated')) : $this->displayError($this->l('The status could not be updated.')));
		} /* Processes row */
		elseif (Tools::isSubmit('submitRow'))
		{	
			/* Sets ID if needed */			
			if (Tools::getValue('id_row'))
			{					
				$row = new JmsRow((int)Tools::getValue('id_row'));
				if (!Validate::isLoadedObject($row))
				{
					$this->_html .= $this->displayError($this->l('Invalid id_row'));
					return;
				}				
			}
			else
				$row = new JmsRow();			
			/* Sets title */			
			$row->title = Tools::getValue('title');
			/* Sets active */
			$row->active = (int)Tools::getValue('active');			
			$row->ordering = Tools::getValue('ordering');
			$row->class = Tools::getValue('class');
			$row->id_shop = $context->shop->id;							
			
			/* Processes if no errors  */			
			if (!$errors)
			{				
				/* Adds */
				if (!Tools::getValue('id_row'))
				{
					if (!$row->add())
						$errors[] = $this->displayError($this->l('The row could not be added.'));
				}
				/* Update */
				elseif (!$row->update())
					$errors[] = $this->displayError($this->l('The row could not be updated.'));
				$this->clearCache();
			}
		} /* Deletes */
		elseif (Tools::isSubmit('delete_id_row'))
		{			
			$row = new JmsRow((int)Tools::getValue('delete_id_row'));
			$res = $row->delete();
			$this->clearCache();
			if (!$res)
				$this->_html .= $this->displayError('Could not delete');
			else
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
		}
		elseif (Tools::isSubmit('changeBlockStatus') && Tools::isSubmit('id_block'))
		{
			$id_row = (int)Tools::getValue('id_row');	
			$block = new JmsBlock((int)Tools::getValue('id_block'));
			if ($block->active == 0)
				$block->active = 1;
			else
				$block->active = 0;
			$res = $block->update();
			$this->clearCache();
			$this->_html .= ($res ? $this->displayConfirmation($this->l('status updated')) : $this->displayError($this->l('The status could not be updated.')));
		} /* Processes row */
		elseif (Tools::isSubmit('submitBlock'))
		{	
			$id_row = (int)Tools::getValue('id_row');	
			/* Sets ID if needed */			
			if (Tools::getValue('id_block'))
			{					
				$block = new JmsBlock((int)Tools::getValue('id_block'));
				if (!Validate::isLoadedObject($block))
				{
					$this->_html .= $this->displayError($this->l('Invalid id_block'));
					return;
				}				
			}
			else
				$block = new JmsBlock();			
			/* Sets title */			
			$block->id_row = $id_row;
			/* Sets active */
			$block->active = (int)Tools::getValue('active');			
			$block->ordering = Tools::getValue('ordering');
			$block->block_type = Tools::getValue('block_type');
			$block->module_id = Tools::getValue('module_id');
			$block->hook_name = Tools::getValue('hook_name');
			$block->width = Tools::getValue('width');
			$block->show_title = Tools::getValue('show_title');
			/* Sets each langue fields */
			$languages = Language::getLanguages(false);			
			foreach ($languages as $language)
			{
				$block->title[$language['id_lang']] = Tools::getValue('title_'.$language['id_lang']);
				$block->html_content[$language['id_lang']] = Tools::getValue('html_content_'.$language['id_lang']);
			}							
			//print_r($block);exit;
			/* Processes if no errors  */			
			if (!$errors)
			{
				
				/* Adds */
				if (!Tools::getValue('id_block'))
				{
					if (!$block->add())
						$errors[] = $this->displayError($this->l('The block could not be added.'));
				}
				/* Update */
				elseif (!$block->update())
					$errors[] = $this->displayError($this->l('The block could not be updated.'));
				$this->clearCache();
			}
		} /* Deletes */
		elseif (Tools::isSubmit('delete_id_block'))
		{
			$id_row = (int)Tools::getValue('id_row');
			$block = new JmsBlock((int)Tools::getValue('delete_id_block'));
			$res = $block->delete();
			$this->clearCache();
			if (!$res)
				$this->_html .= $this->displayError('Block could not delete');
			else
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
		}
		elseif (Tools::isSubmit('changeLinkStatus') && Tools::isSubmit('id_link'))
		{
			$id_row = (int)Tools::getValue('id_row');	
			$id_block = (int)Tools::getValue('id_block');
			$link = new JmsLink((int)Tools::getValue('id_link'));
			if ($link->active == 0)
				$link->active = 1;
			else
				$link->active = 0;
			$res = $link->update();
			$this->clearCache();
			$this->_html .= ($res ? $this->displayConfirmation($this->l('status updated')) : $this->displayError($this->l('The status could not be updated.')));
		} /* Processes row */
		elseif (Tools::isSubmit('submitLink'))
		{	
			$id_row = (int)Tools::getValue('id_row');	
			$id_block = (int)Tools::getValue('id_block');
			/* Sets ID if needed */			
			if (Tools::getValue('id_link'))
			{					
				$link = new JmsLink((int)Tools::getValue('id_link'));
				if (!Validate::isLoadedObject($link))
				{
					$this->_html .= $this->displayError($this->l('Invalid id_link'));
					return;
				}				
			}
			else
				$link = new JmsLink();			
			/* Sets title */			
			$link->id_block = $id_block;
			/* Sets active */
			$link->active = (int)Tools::getValue('active');			
			$link->ordering = Tools::getValue('ordering');
			$link->value = Tools::getValue('value');			
			/* Sets each langue fields */
			$languages = Language::getLanguages(false);			
			foreach ($languages as $language)
				$link->title[$language['id_lang']] = Tools::getValue('title_'.$language['id_lang']);							
			
			/* Processes if no errors  */			
			if (!$errors)
			{
				
				/* Adds */
				if (!Tools::getValue('id_link'))				
					if (!$link->add())
						$errors[] = $this->displayError($this->l('The link could not be added.'));				
				/* Update */
				elseif (!$link->update())
					$errors[] = $this->displayError($this->l('The link could not be updated.'));
				$this->clearCache();
			}
		} /* Deletes */
		elseif (Tools::isSubmit('delete_id_link'))
		{
			$id_row = (int)Tools::getValue('id_row');
			$id_block = (int)Tools::getValue('id_block');
			$link = new JmsLink((int)Tools::getValue('delete_id_link'));
			$res = $link->delete();
			$this->clearCache();
			if (!$res)
				$this->_html .= $this->displayError('Link could not delete');
			else
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&id_row='.$id_row.'&id_block='.$id_block);
		}
		
		/* Display errors if needed */
		
		if (count($errors))
			$this->_html .= $this->displayError(implode('<br />', $errors));
		elseif (Tools::isSubmit('submitLink') && Tools::getValue('id_link'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=4&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&id_row='.$id_row.'&id_block='.$id_block);
		elseif (Tools::isSubmit('submitLink'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=3&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&id_row='.$id_row.'&id_block='.$id_block);	
		elseif (Tools::isSubmit('submitBlock') && Tools::getValue('id_block'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=4&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
		elseif (Tools::isSubmit('submitBlock'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=3&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);		
		elseif (Tools::isSubmit('submitRow') && Tools::getValue('id_row'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=4&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
		elseif (Tools::isSubmit('submitRow'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=3&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
		elseif (Tools::isSubmit('changeBlockStatus'))	
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=3&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name);
		elseif (Tools::isSubmit('changeLinkStatus'))	
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=3&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&id_row='.$id_row.'&id_block='.$id_block);	
	}
	public function clearCache()
	{
		$this->_clearCache('jmsadfooter.tpl');
	}
	public function hookActionShopDataDuplication($params)
	{
		Db::getInstance()->execute('
		INSERT IGNORE INTO '._DB_PREFIX_.'jmsadvf_rows (id_row, id_shop)
		SELECT id_row, '.(int)$params['new_id_shop'].'
		FROM '._DB_PREFIX_.'jmsadvf_rows
		WHERE id_shop = '.(int)$params['old_id_shop']);
		$this->clearCache();
	}
	public function headerHTML()
	{
		if (Tools::getValue('controller') != 'AdminModules' && Tools::getValue('configure') != $this->name)
			return;

		$this->context->controller->addJqueryUI('ui.sortable');
		/* Style & js for fieldset 'rows configuration' */
		$html = '<script type="text/javascript">
			$(function() {
				var $myRows = $("#rows");
				$myRows.sortable({
					opacity: 0.6,
					cursor: "move",
					update: function() {
						var order = $(this).sortable("serialize") + "&action=updateRowsOrdering";
						$.post("'.$this->context->shop->physical_uri.$this->context->shop->virtual_uri.'modules/'.$this->name.'/ajax_'.$this->name.'.php?secure_key='.$this->secure_key.'", order);
						}
					});
				$myRows.hover(function() {
					$(this).css("cursor","move");
					},
					function() {
					$(this).css("cursor","auto");
				});
				var $myblocks = $(".blocks");
				$myblocks.sortable({
					opacity: 0.6,
					cursor: "move",
					update: function() {
						var order = $(this).sortable("serialize") + "&action=updateBlocksOrdering";
						$.post("'.$this->context->shop->physical_uri.$this->context->shop->virtual_uri.'modules/'.$this->name.'/ajax_'.$this->name.'.php?secure_key='.$this->secure_key.'", order);
						}
					});
				$myblocks.hover(function() {
					$(this).css("cursor","move");
					},
					function() {
					$(this).css("cursor","auto");
				});
				var $myLinks = $("#links");
				$myLinks.sortable({
					opacity: 0.6,
					cursor: "move",
					update: function() {
						var order = $(this).sortable("serialize") + "&action=updateLinksOrdering";
						$.post("'.$this->context->shop->physical_uri.$this->context->shop->virtual_uri.'modules/'.$this->name.'/ajax_'.$this->name.'.php?secure_key='.$this->secure_key.'", order);
						}
					});
				$myLinks.hover(function() {
					$(this).css("cursor","move");
					},
					function() {
					$(this).css("cursor","auto");
				});
			});
		</script>';

		return $html;
	}

	public function getRows($active = null)
	{
		$this->context = Context::getContext();
		$id_shop = $this->context->shop->id;		
		
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hs.`id_row`, hs.`title`, hs.`active`,hs.`class`
			FROM '._DB_PREFIX_.'jmsadvf_rows hs			
			WHERE id_shop = '.(int)$id_shop.
			($active ? ' AND hs.`active` = 1' : ' ').'
			ORDER BY hs.ordering'
		);
	}
	
	public function getBlocks($id_row, $active = null) 
	{
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;			
		$_blocks = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hs.`id_block`, hsl.`title`, hs.`active`,hs.`id_row`,hs.`block_type`,hs.`hook_name`,hs.`module_id`,hsl.`html_content`
			FROM '._DB_PREFIX_.'jmsadvf_blocks hs
			LEFT JOIN '._DB_PREFIX_.'jmsadvf_blocks_lang hsl ON (hsl.id_block = hs.id_block)			
			WHERE hsl.id_lang = '.(int)$id_lang.
			' AND hs.id_row = '.(int)$id_row.
			($active ? ' AND hs.`active` = 1' : ' ').'
			ORDER BY hs.ordering'
		);		
		foreach ($_blocks as $key => $_block) 
			$_blocks[$key]['status'] = $this->displayBlockStatus($_block['id_block'], $id_row, $_block['active']);
		return $_blocks;
	}
	public function getActBlocks($id_row) 
	{
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;
		
		// $sql = '
		// SELECT hs.`id_block`, hsl.`title`, hs.`active`,hs.`id_row`,hs.`block_type`,hs.`hook_name`,hs.`module_id`,hsl.`html_content`,hs.`width`,hs.`show_title`
		// FROM '._DB_PREFIX_.'jmsadvf_blocks hs
		// LEFT JOIN '._DB_PREFIX_.'jmsadvf_blocks_lang hsl ON (hsl.id_block = hs.id_block)			
		// WHERE hsl.id_lang = '.(int)$id_lang.
		// ' AND hs.id_row = '.(int)$id_row.			
		// ' AND hs.`active` = 1
		// ORDER BY hs.ordering' ;

		// var_dump($sql);
		// die;
		
		$_blocks = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hs.`id_block`, hsl.`title`, hs.`active`,hs.`id_row`,hs.`block_type`,hs.`hook_name`,hs.`module_id`,hsl.`html_content`,hs.`width`,hs.`show_title`
			FROM '._DB_PREFIX_.'jmsadvf_blocks hs
			LEFT JOIN '._DB_PREFIX_.'jmsadvf_blocks_lang hsl ON (hsl.id_block = hs.id_block)			
			WHERE hsl.id_lang = '.(int)$id_lang.
			' AND hs.id_row = '.(int)$id_row.			
			' AND hs.`active` = 1
			ORDER BY hs.ordering'
		);
		
		foreach ($_blocks as $key => $_block) 
		{
			if	($_block['block_type'] == 'custom_html') 
				$_blocks[$key]['return_value'] = $_block['html_content'];			
			else if	($_block['block_type'] == 'module') 
			{				
				$module_id = $_block['module_id'];
				$_blocks[$key]['return_value'] = $this->exec($_block['hook_name'], array(), $module_id);
				
			} 
			else if	($_block['block_type'] == 'link') 
				$_blocks[$key]['return_value'] = $this->getActLinks($_block['id_block']);			
		}
		
		// var_dump($_blocks);
		// die;

		return $_blocks;
	}
	public function getLinks($id_block, $active = null) 
	{
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;
		
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hs.`id_link`, hsl.`title`, hs.`active`
			FROM '._DB_PREFIX_.'jmsadvf_links hs
			LEFT JOIN '._DB_PREFIX_.'jmsadvf_links_lang hsl ON (hsl.id_link = hs.id_link)			
			WHERE hsl.id_lang = '.(int)$id_lang.
			' AND hs.id_block = '.(int)$id_block.
			($active ? ' AND hs.`active` = 1' : ' ').'
			ORDER BY hs.ordering'
		);
	}
	public function getActLinks($id_block) 
	{
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;		
		$urls = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hs.`id_link`, hsl.`title`, hs.`active`,hs.`value`
			FROM '._DB_PREFIX_.'jmsadvf_links hs
			LEFT JOIN '._DB_PREFIX_.'jmsadvf_links_lang hsl ON (hsl.id_link = hs.id_link)			
			WHERE hsl.id_lang = '.(int)$id_lang.
			' AND hs.id_block = '.(int)$id_block.			
			' ORDER BY hs.ordering'
		);
		$html = '<ul>';
		foreach ($urls as $url) 
			$html .= '<li><a href="'.$url['value'].'">'.$url['title'].'</a></li>';		
		$html .= '</ul>';
		return $html;
	}
	public function displayRowStatus($id_row, $active)
	{
		$title = ((int)$active == 0 ? $this->l('Disabled') : $this->l('Enabled'));
		$icon = ((int)$active == 0 ? 'icon-remove' : 'icon-check');
		$class = ((int)$active == 0 ? 'btn-danger' : 'btn-success');
		$html = '<a class="btn '.$class.'" href="'.AdminController::$currentIndex.
			'&configure='.$this->name.'
				&token='.Tools::getAdminTokenLite('AdminModules').'
				&changeRowStatus&id_row='.(int)$id_row.'" title="'.$title.'"><i class="'.$icon.'"></i> '.$title.'</a>';

		return $html;
	}
	public function displayBlockStatus($id_block, $id_row, $active)
	{
		$title = ((int)$active == 0 ? $this->l('Disabled') : $this->l('Enabled'));
		$icon = ((int)$active == 0 ? 'icon-remove' : 'icon-check');
		$class = ((int)$active == 0 ? 'btn-danger' : 'btn-success');
		$html = '<a class="btn '.$class.'" href="'.AdminController::$currentIndex.
			'&configure='.$this->name.'
				&token='.Tools::getAdminTokenLite('AdminModules').'
				&changeBlockStatus&id_row='.$id_row.'&id_block='.(int)$id_block.'" title="'.$title.'"><i class="'.$icon.'"></i> '.$title.'</a>';

		return $html;
	}
	public function displayLinkStatus($id_link, $id_block, $id_row, $active)
	{
		$title = ((int)$active == 0 ? $this->l('Disabled') : $this->l('Enabled'));
		$icon = ((int)$active == 0 ? 'icon-remove' : 'icon-check');
		$class = ((int)$active == 0 ? 'btn-danger' : 'btn-success');
		$html = '<a class="btn '.$class.'" href="'.AdminController::$currentIndex.
			'&configure='.$this->name.'
				&token='.Tools::getAdminTokenLite('AdminModules').'
				&changeLinkStatus&id_row='.$id_row.'&id_block='.(int)$id_block.'&id_link='.$id_link.'" title="'.$title.'"><i class="'.$icon.'"></i> '.$title.'</a>';

		return $html;
	}
	public function rowExists($id_row)
	{
		$req = 'SELECT hs.`id_row`
				FROM `'._DB_PREFIX_.'jmsadvf_rows` hs
				WHERE hs.`id_row` = '.(int)$id_row;
		$row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);

		return ($row);
	}
	public function blockExists($id_block)
	{
		$req = 'SELECT hs.`id_block`
				FROM `'._DB_PREFIX_.'jmsadvf_blocks` hs
				WHERE hs.`id_block` = '.(int)$id_block;
		$block = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);

		return ($block);
	}
	public function linkExists($id_link)
	{
		$req = 'SELECT hs.`id_link`
				FROM `'._DB_PREFIX_.'jmsadvf_links` hs
				WHERE hs.`id_link` = '.(int)$id_link;
		$link = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);

		return ($link);
	}
	public function renderList()
	{
		$this->context->controller->addCSS(($this->_path).'/css/admin_style.css', 'all');
		$this->context->controller->addJqueryUI('ui.draggable');
		$rows = $this->getRows();
		$blocks = array();
		foreach ($rows as $key => $row) 
		{
			$rows[$key]['status'] = $this->displayRowStatus($row['id_row'], $row['active']);
			$blocks[$key] = $this->getBlocks($row['id_row']);
		}	

		$this->context->smarty->assign(
			array(
				'link' => $this->context->link,
				'rows' => $rows,
				'blocks' => $blocks,
				)
		);
		
		return $this->display(__FILE__, 'list.tpl');
	}
	
	public function renderAddForm()
	{	
		$this->context->controller->addCSS(($this->_path).'/css/admin_style.css', 'all');
		$this->context->controller->addJqueryUI('ui.draggable');
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Row informations'),
					'icon' => 'icon-cogs'
				),
				'input' => array(								
					array(
						'type' => 'text',
						'label' => $this->l('Title'),
						'name' => 'title'
					),
					array(
						'type' => 'text',
						'label' => $this->l('Class'),
						'name' => 'class'
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Active'),
						'name' => 'active',
						'is_bool' => true,
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Yes')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('No')
							)
						),
					),
				),
				'submit' => array(
					'title' => $this->l('Save'),
				)
			),
		);

		if (Tools::isSubmit('id_row') && $this->rowExists((int)Tools::getValue('id_row')))
			$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'id_row');		
		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->module = $this;
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitRow';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		$language = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->tpl_vars = array(
			'base_url' => $this->context->shop->getBaseURL(),
			'language' => array(
				'id_lang' => $language->id,
				'iso_code' => $language->iso_code
			),
			'fields_value' => $this->getAddFieldsValues(),
			'languages' => $this->context->controller->getLanguages(),
			'id_language' => $this->context->language->id			
		);

		$helper->override_folder = '/';		
		return $helper->generateForm(array($fields_form));
	}
	private function getModules()
	{	
		$id_shop = $this->context->shop->id;
		
		return Db::getInstance()->ExecuteS('
		SELECT m.*
		FROM `'._DB_PREFIX_.'module` m
		JOIN `'._DB_PREFIX_.'module_shop` ms ON (m.`id_module` = ms.`id_module` AND ms.`id_shop` = '.(int)($id_shop).')
		');
		//$modules = Hook::getHookModuleExecList();
		//return $modules;
		
	}
	public function renderBlockList($id_row)
	{
		$this->context->controller->addCSS(($this->_path).'/css/admin_style.css', 'all');
		$blocks = $this->getBlocks($id_row);
		foreach ($blocks as $key => $block)
			$blocks[$key]['status'] = $this->displayBlockStatus($block['id_block'], $block['id_row'], $block['active']);

		$this->context->smarty->assign(
			array(
				'link' => $this->context->link,
				'blocks' => $blocks,
				'id_row' => $id_row,
				)
		);
		
		return $this->display(__FILE__, 'blocklist.tpl');
	}
	public function renderLinkList($id_block, $id_row)
	{
		$this->context->controller->addCSS(($this->_path).'/css/admin_style.css', 'all');
		$links = $this->getLinks($id_block);
		
		foreach ($links as $key => $link)
			$links[$key]['status'] = $this->displayLinkStatus($link['id_link'], $id_block, $id_row, $link['active']);
		
		$this->context->smarty->assign(
			array(
				'link' => $this->context->link,
				'urls' => $links,
				'id_block' => $id_block,
				'id_row' => $id_row,
				)
		);
		
		return $this->display(__FILE__, 'linklist.tpl');
	}
	public function renderBlockAddForm()
	{
		$this->context->controller->addCSS(($this->_path).'/css/admin_style.css', 'all');
		$this->context->controller->addJS(($this->_path).'/js/admin_script.js', 'all');
		$this->context->controller->addJqueryUI('ui.draggable');
		$btypes = array();
		$btypes[] = array('value' => 'custom_html','title' => 'Custom Html');
		$btypes[] = array('value' => 'module','title' => 'Assign Module');
		$btypes[] = array('value' => 'link','title' => 'Link');
		$modules = array();			  
		$hmodules = $this->getModules();		 
		foreach ($hmodules as $_module) 
			if	($this->checkModuleCallable($_module['id_module']))
				$modules[] = $_module;
		$hookAssign = array();
		$hookAssign[] = array('name' => 'rightcolumn');
		$hookAssign[] = array('name' => 'leftcolumn');
		$hookAssign[] = array('name' => 'home');
		$hookAssign[] = array('name' => 'top');
		$hookAssign[] = array('name' => 'footer');		
		$rows = $this->getRows();			  			  
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Block informations'),
					'icon' => 'icon-cogs'
					
				),
				'input' => array(								
					array(
						'type' => 'text',
						'label' => $this->l('Title'),
						'name' => 'title',
						'lang' => true,
						
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Show Title'),
						'name' => 'show_title',
						'is_bool' => true,
						'values' => array(
							array(
								'id' => 'show_on',
								'value' => 1,
								'label' => $this->l('Yes')
							),
							array(
								'id' => 'show_off',
								'value' => 0,
								'label' => $this->l('No')
							)
						),
					),
					array(
						'type' => 'text',
						'label' => $this->l('Width(%)'),
						'name' => 'width',
						'desc' => $this->l('Enter Width'),						
					),
					
					array(
						'type' => 'select',
						'lang' => true,
						'label' => $this->l('Row'),
						'name' => 'id_row',
						'desc' => $this->l('Select Row'),
						'options' => array('query' => $rows,'id' => 'id_row','name' => 'title'
						)
					),
					array(
						'type' => 'select',
						'lang' => true,
						'label' => $this->l('Block Type'),
						'name' => 'block_type',
						'desc' => $this->l('Select Block Type'),
						'options' => array('query' => $btypes,'id' => 'value','name' => 'title'
						)
					),	
					array(
						'type' => 'textarea',
						'label' => $this->l('Html Content'),
						'name' => 'html_content',
						'autoload_rte' => true,
						'lang' => true,
						'form_group_class' => 'html_content',
					),
					array(
						'type' => 'select',
						'lang' => true,
						'label' => $this->l('Module Assign'),
						'name' => 'module_id',
						'desc' => $this->l('Select a Module'),
						'form_group_class' => 'module',
						'options' => array('query' => $modules,'id' => 'id_module','name' => 'name'
						)
					),
					array(
						'type' => 'select',
						'lang' => true,
						'label' => $this->l('Hook'),
						'name' => 'hook_name',
						'desc' => $this->l('Select a Hook'),
						'form_group_class' => 'module',
						'options' => array('query' => $hookAssign,'id' => 'name','name' => 'name')
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Active'),
						'name' => 'active',
						'is_bool' => true,
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Yes')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('No')
							)
						),
					),
				),
				'submit' => array(
					'title' => $this->l('Save'),
				)
			),
		);

		if (Tools::isSubmit('id_block') && $this->blockExists((int)Tools::getValue('id_block')))
			$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'id_block');
		
		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->module = $this;
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitBlock';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		$language = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->tpl_vars = array(
			'base_url' => $this->context->shop->getBaseURL(),
			'language' => array(
				'id_lang' => $language->id,
				'iso_code' => $language->iso_code
			),
			'fields_value' => $this->getAddBlockFieldsValues(),
			'languages' => $this->context->controller->getLanguages(),
			'id_language' => $this->context->language->id			
		);

		$helper->override_folder = '/';		
		return $helper->generateForm(array($fields_form));
	}
	public function renderLinkAddForm()
	{		
		$this->context->controller->addCSS(($this->_path).'/css/admin_style.css', 'all');
		$this->context->controller->addJqueryUI('ui.draggable');
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Link informations'),
					'icon' => 'icon-cogs'
				),
				'input' => array(								
					array(
						'type' => 'text',
						'label' => $this->l('Title'),
						'name' => 'title',
						'lang' => true,
					),
					array(
						'type' => 'hidden',
						'label' => $this->l('ID Row'),
						'name' => 'id_row',
						'lang' => true,
					),
					array(
						'type' => 'text',
						'label' => $this->l('URL'),
						'name' => 'value',
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Active'),
						'name' => 'active',
						'is_bool' => true,
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Yes')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('No')
							)
						),
					),
				),
				'submit' => array(
					'title' => $this->l('Save'),
				)
			),
		);

		if (Tools::isSubmit('id_block') && $this->blockExists((int)Tools::getValue('id_block')))
			$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'id_block');
		
		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->module = $this;
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitLink';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		$language = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->tpl_vars = array(
			'base_url' => $this->context->shop->getBaseURL(),
			'language' => array(
				'id_lang' => $language->id,
				'iso_code' => $language->iso_code
			),
			'fields_value' => $this->getAddLinkFieldsValues(),
			'languages' => $this->context->controller->getLanguages(),
			'id_language' => $this->context->language->id			
		);

		$helper->override_folder = '/';		
		return $helper->generateForm(array($fields_form));
	}
	public function renderNavigation()
	{		
		$html = '<div class="navigation">';
		$html .= '<a class="btn btn-default" href="'.AdminController::$currentIndex.
			'&configure='.$this->name.'
				&token='.Tools::getAdminTokenLite('AdminModules').'" title="Back to Dashboard"><i class="icon-home"></i>Back to Dashboard</a>';
		$html .= '</div>';
		return $html;
	}

	public function getAddFieldsValues()
	{
		$fields = array();

		if (Tools::isSubmit('id_row') && $this->rowExists((int)Tools::getValue('id_row')))
		{
			$row = new JmsRow((int)Tools::getValue('id_row'));
			$fields['id_row'] = (int)Tools::getValue('id_row', $row->id);
		}
		else
			$row = new JmsRow();
		
		$fields['active'] = Tools::getValue('active', $row->active);
		$fields['title'] = Tools::getValue('title', $row->title);					
		$fields['class'] = Tools::getValue('class', $row->class);
		return $fields;
	}
	public function getAddBlockFieldsValues()
	{
		$fields = array();

		if (Tools::isSubmit('id_block') && $this->blockExists((int)Tools::getValue('id_block')))
		{
			$block = new JmsBlock((int)Tools::getValue('id_block'));
			$fields['id_block'] = (int)Tools::getValue('id_block', $block->id);
			$fields['id_row'] = (int)Tools::getValue('id_row', $block->id_row);
		}
		else
			$block = new JmsBlock();

		$fields['active'] 		= Tools::getValue('active', $block->active);		
		$fields['block_type'] 	= Tools::getValue('block_type', $block->block_type);					
		$fields['module_id'] 	= Tools::getValue('module_id', $block->module_id);
		$fields['hook_name'] 	= Tools::getValue('hook_name', $block->hook_name);
		$fields['width'] 		= Tools::getValue('width', $block->width);
		$fields['show_title'] 	= Tools::getValue('show_title', $block->show_title);
		
		$languages = Language::getLanguages(false);

		foreach ($languages as $lang)
		{	
			$fields['title'][$lang['id_lang']] = Tools::getValue('title_'.(int)$lang['id_lang'], $block->title[$lang['id_lang']]);			
			$fields['html_content'][$lang['id_lang']] = Tools::getValue('html_content_'.(int)$lang['id_lang'], $block->html_content[$lang['id_lang']]);
		}
		return $fields;
	}
	public function getAddLinkFieldsValues()
	{
		$fields = array();

		if (Tools::isSubmit('id_link') && $this->linkExists((int)Tools::getValue('id_link')))
		{
			$link = new JmsLink((int)Tools::getValue('id_link'));
			$fields['id_link'] = (int)Tools::getValue('id_link', $link->id);
			$fields['id_block'] = (int)Tools::getValue('id_block', $link->id_block);
			$fields['id_row'] = (int)Tools::getValue('id_row', $link->id_row);
		}
		else
			$link = new JmsLink();
		$fields['id_block'] = (int)Tools::getValue('id_block', $link->id_block);
		$fields['id_row'] = (int)Tools::getValue('id_row', $link->id_row);
		$fields['active'] = Tools::getValue('active', $link->active);		
		$fields['value'] = Tools::getValue('value', $link->value);					
		$fields['ordering'] = Tools::getValue('ordering', $link->ordering);
		
		$languages = Language::getLanguages(false);

		foreach ($languages as $lang)
			$fields['title'][$lang['id_lang']] = Tools::getValue('title_'.(int)$lang['id_lang'], $link->title[$lang['id_lang']]);		
		return $fields;
	}	
	public static function exec($hook_name, $hookArgs = array(), $id_module = null)
	{				
		if ((!empty($id_module) && !Validate::isUnsignedId($id_module)) || !Validate::isHookName($hook_name))
			die(Tools::displayError());
		$context = Context::getContext();
		if (!isset($hookArgs['cookie']) || !$hookArgs['cookie'])
			$hookArgs['cookie'] = $context->cookie;
		if (!isset($hookArgs['cart']) || !$hookArgs['cart'])
			$hookArgs['cart'] = $context->cart;
			
				
		if (!($moduleInstance = Module::getInstanceByID($id_module)))
			return;
		$retro_hook_name = Hook::getRetroHookName($hook_name);
		
		$hook_callable = is_callable(array($moduleInstance, 'hook'.$hook_name));
		$hook_retro_callable = is_callable(array($moduleInstance, 'hook'.$retro_hook_name));		
		$output = '';
		
		if (($hook_callable || $hook_retro_callable) && Module::preCall($moduleInstance->name))
		{
		
			if ($hook_callable)
				$output = $moduleInstance->{'hook'.$hook_name}($hookArgs);
			else if ($hook_retro_callable)
				$output = $moduleInstance->{'hook'.$retro_hook_name}($hookArgs);
		}
		return $output;
	}
	public static function checkModuleCallable($id_module) 
	{
		if (!($moduleInstance = Module::getInstanceByID($id_module)))
			return false;
		$hooks = array();
		$hookAssign = array('rightcolumn','leftcolumn','home','top','footer');				
		foreach ($hookAssign as $hook)
		{
			$retro_hook_name = Hook::getRetroHookName($hook);
			if (is_callable(array($moduleInstance, 'hook'.$hook)) || is_callable(array($moduleInstance, 'hook'.$retro_hook_name)))			
				$hooks[] = $retro_hook_name;			
		}
		$results = self::getHookByArrName( $hooks );
		return $results;
			
	}
	public static function getHookByArrName($arrName)
	{
		$result = Db::getInstance()->ExecuteS('
		SELECT `id_hook`, `name`
		FROM `'._DB_PREFIX_.'hook` 
		WHERE `name` IN (\''.implode("','", $arrName).'\')');
		return $result;
	}
	public function hookFooter()
	{	
		$this->context->controller->addCSS(($this->_path).'css/style.css', 'all');	
		$rows = $this->getRows(1);
		$blocks = array();

		// var_dump($rows);
		// die;

		foreach ($rows as $key => $row)
			$blocks[$key] = $this->getActBlocks($row['id_row']);		
		$this->smarty->assign(array(
			'rows' => $rows,
			'blocks' => $blocks		
		));
		
		// var_dump($blocks[0]);
		// die;
		
		return $this->display(__FILE__, 'jmsadvfooter.tpl');
	}
	public function hookdisplayBotsl() 
	{		
		return $this->hookFooter();
	}
	
}
