<?php
/**
* 2007-2014 PrestaShop
*
* Jms Blog
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

if (!defined('_PS_VERSION_'))
	exit;
include_once(_PS_MODULE_DIR_.'jmsblog/JmsBlogItem.php');
include_once(_PS_MODULE_DIR_.'jmsblog/JmsBlogCat.php');
class JmsBlog extends Module
{
	private $_html = '';
	private $_postErrors = array();

	public function __construct()
	{
		$this->name = 'jmsblog';
		$this->tab = 'front_office_features';
		$this->version = '1.1';
		$this->author = 'Joommasters';
		$this->need_instance = 1;		
		$this->bootstrap = true;
		$this->child	= array();
		$this->catselect = array();

		parent::__construct();

		$this->displayName = $this->l('Jms Blog');
		$this->description = $this->l('Displays Blog Content for prestashop site.');
	}

	public function install()
	{
		if (parent::install() && $this->registerHook('displayBotsl') && $this->registerHook('actionShopDataDuplication') && $this->registerHook('header'))
		{					
			$res = Configuration::updateValue('JMS_BLOG_AUTO', '1');	
			$res &= Configuration::updateValue('JMS_BLOG_NAVIGATION', '1');			
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_IMAGE', 1);
			$res &= Configuration::updateValue('JMS_THUMB_WIDTH', 768);
			$res &= Configuration::updateValue('JMS_THUMB_HEIGHT', 512);
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_DATE', 1);												
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_CAT', 0);
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_READMORE', 0);
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_VIEWS', 1);
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_DESC', 1);
			$res &= Configuration::updateValue('JMS_BLOG_TITLE', 'Store News');			
			$res &= Configuration::updateValue('JMS_BLOG_LIMIT', 3);
			/* Creates tables */
			$res &= $this->createTables();
			if ($res)
				$res &=	$this->installSamples();
			return $res;	
		}		
		return false;		
	}
	
	public function uninstall()
	{
		/* Deletes Module */
		if (parent::uninstall())
		{
			/* Deletes tables */
			$res = $this->deleteTables();
			/* Unsets configuration */	
			$res &= Configuration::deleteByName('JMS_BLOG_AUTO');			
			$res &= Configuration::deleteByName('JMS_BLOG_NAVIGATION');			
			$res &= Configuration::deleteByName('JMS_BLOG_SHOW_IMAGE');			
			$res &= Configuration::deleteByName('JMS_THUMB_WIDTH');			
			$res &= Configuration::deleteByName('JMS_THUMB_HEIGHT');			
			$res &= Configuration::deleteByName('JMS_BLOG_SHOW_DATE');			
			$res &= Configuration::deleteByName('JMS_BLOG_SHOW_CAT');			
			$res &= Configuration::deleteByName('JMS_BLOG_SHOW_READMORE');			
			$res &= Configuration::deleteByName('JMS_BLOG_SHOW_VIEWS');			
			$res &= Configuration::deleteByName('JMS_BLOG_SHOW_DESC');			
			$res &= Configuration::deleteByName('JMS_BLOG_TITLE');			
			$res &= Configuration::deleteByName('JMS_BLOG_LIMIT');
			return $res;
		}
		return false;
	}
	/**
	 * Creates tables
	 */
	protected function createTables()
	{	
		$res = true;			
		$res &= Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsblog_cats` (
			  `cat_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `ordering` int(10) unsigned NOT NULL DEFAULT \'0\',			
			  `active` tinyint(1) unsigned NOT NULL DEFAULT \'0\',
			  `parent` int(1) unsigned NOT NULL DEFAULT \'0\',
			  PRIMARY KEY (`cat_id`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');
		$res &= (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsblog_cats_lang` (
				`cat_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_lang` int(10) unsigned NOT NULL,
				`title` varchar(255) NOT NULL,
				`alias` varchar(255) NOT NULL,
			  	`description` text NOT NULL,			  				 
			  	`image` varchar(255) NOT NULL,			  				  	
				PRIMARY KEY (`cat_id`, `id_lang`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');
		$res &= Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsblog_items` (
			  `item_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `ordering` int(10) unsigned NOT NULL DEFAULT \'0\',			
			  `active` tinyint(1) unsigned NOT NULL DEFAULT \'0\',
			  `cat_id` int(1) unsigned NOT NULL DEFAULT \'0\',
			  `created` date NOT NULL,
			  `modified` date NOT NULL,
			  `views` int(1) unsigned NOT NULL DEFAULT \'0\',
			  PRIMARY KEY (`item_id`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');
		$res &= (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'jmsblog_items_lang` (
				`item_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_lang` int(10) unsigned NOT NULL,
				`title` varchar(255) NOT NULL,
				`alias` varchar(255) NOT NULL,
			  	`introtext` text NOT NULL,			  	
			  	`fulltext` text NOT NULL,			  				  	
			  	`meta_desc` text NOT NULL,
			  	`meta_key` text NOT NULL,
			  	`key_ref` text NOT NULL,
			  	`image` varchar(255) NOT NULL,			  				  	
				PRIMARY KEY (`item_id`, `id_lang`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');		
		return $res;
	}

	/**
	 * deletes tables
	 */
	protected function deleteTables()
	{		
		$items = $this->getItems();
		$res = true;
		foreach ($items as $item)
		{
			$to_del = new JmsBlogItem($item['id_item']);
			$res &= $to_del->delete();
		}
		$res &= Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsblog_cats`;');
		$res &= Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsblog_cats_lang`;');
		$res &= Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsblog_items`;');
		$res &= Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'jmsblog_items_lang`;');
		return $res;
	}
	private function installSamples() 
	{
		$languages = Language::getLanguages(false);
		$res = true;
		$images = Array(1 => 'img1.jpg',2 => 'img2.jpg',3 => 'img3.jpg',4 => 'img4.jpg',5 => 'img5.jpg',6 => 'img6.jpg');
		//add categories
		$row = new JmsBlogCat();
		foreach ($languages as $language)
		{
			$row->title[$language['id_lang']] = 'News';
			$row->alias[$language['id_lang']] = 'news';
		}	
		$row->parent = 0;
		$row->active = 1; 
		$row->ordering = 0;
		$res &= $row->add();
		//add Item 
		for	($i = 1; $i < 7; $i++) 
		{
			$item = new JmsBlogItem();
			$item->created = date('Y-m-d'); 
			$item->modified = date('Y-m-d');
			$item->views = 5;				
			$item->ordering = $i;
		
			$item->cat_id = $row->id;
			$item->active = 1;
			/* Sets each langue fields */						
			foreach ($languages as $language)
			{
				$item->title[$language['id_lang']] = 'Vestibulum mattis erat in lacinia';
				$item->alias[$language['id_lang']] = $this->makeAlias($item->title[$language['id_lang']]);							
				$item->introtext[$language['id_lang']] = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur vestibulum elementum sapien nec porta. Praesent bibendum laoreet lorem quis porttitor. Nam eget nisl est. Nunc vel fringilla dui. Sed aliquam enim nec nulla molestie condimentum.';
				$item->fulltext[$language['id_lang']] = 'Praesent neque est, laoreet sit amet nunc ut, consequat fermentum tortor. Pellentesque sed consequat ligula. Aliquam a massa ac ipsum lobortis pulvinar quis vel libero. Suspendisse porta pharetra porttitor. Donec ac augue sit amet sem imperdiet congue ac quis leo. Aliquam dictum egestas euismod. Praesent vestibulum dui vel condimentum semper. Cras est tortor, pretium non sem quis, malesuada gravida turpis. Nam gravida tempus tristique. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.<br /><br />Sed lacus orci, ultricies sit amet diam eu, vestibulum mattis erat. Integer in auctor neque, eget ultrices tortor. Nam eu lectus quis risus vulputate dignissim. Mauris lobortis metus malesuada leo ultricies eleifend. Sed non risus auctor, porta neque at, scelerisque dui. In sit amet varius lorem, in lacinia urna. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Etiam at magna a felis placerat egestas. Phasellus tristique interdum magna, vitae bibendum lectus porta nec. Ut porttitor id neque ut euismod. Mauris condimentum molestie magna, tincidunt egestas mauris convallis eu. Vestibulum tincidunt tristique condimentum. Proin porta neque non vehicula luctus. Donec ut nunc leo. Etiam tempus sed nunc nec volutpat. Nam tincidunt eget lorem ac laoreet.';			
				$item->image[$language['id_lang']] = $images[$i];
			}
			$res	&= $item->add();				
		}
		return $res;	
	}
	
	public function getContent()
	{
		$this->_html .= $this->headerHTML();
		/* Validate & process */
		if (Tools::isSubmit('submitItem') || Tools::isSubmit('delete_id_item') || Tools::isSubmit('submitGallery') || Tools::isSubmit('changeStatus'))
		{
			if ($this->_postValidation())
			{
				$cat = (int)Tools::getValue('cat_id', 0);
				$state = (int)Tools::getValue('state', -1);
				$start = (int)Tools::getValue('start', 0);
				$limit = (int)Tools::getValue('limit', 5);
				$parent = (int)Tools::getValue('parent', $cat);				
				$this->_postProcess();			
				$this->_html .= $this->renderPathway();		
				$this->_html .= $this->renderFilter();		
				$this->_html .= $this->renderItemList($parent, $state, $start, $limit);
				$this->_html .= $this->renderPagination();
			}
			else
				$this->_html .= $this->renderAddForm();

			$this->clearCache();
		}
		elseif (Tools::isSubmit('submitCat') || Tools::isSubmit('delete_id_cat') || Tools::isSubmit('changeCatStatus'))
		{				
			if ($this->_postValidation())
			{							
				$cat = (int)Tools::getValue('cat_id', 0);
				$parent = (int)Tools::getValue('parent', $cat);															
				$this->_postCatProcess();								
				$this->_html .= $this->renderPathway();
				$this->_html .= $this->renderCatList();		
			}
			else													   
				$this->_html .= $this->renderAddCatForm();

			$this->clearCache();
		}
		elseif (Tools::isSubmit('addItem') || (Tools::isSubmit('id_item') && $this->itemExists((int)Tools::getValue('id_item'))))
			$this->_html .= $this->renderAddForm();					
		elseif (Tools::isSubmit('addCat') || (Tools::isSubmit('id_cat') && $this->catExists((int)Tools::getValue('id_cat'))))
			$this->_html .= $this->renderAddCatForm();
		else
		{						
			$cat = (int)Tools::getValue('cat_id', 0);	
			$state = (int)Tools::getValue('state', -1);	
			$start = (int)Tools::getValue('start', 0);
			$limit = (int)Tools::getValue('limit', 5);		
			$parent = (int)Tools::getValue('parent', $cat);
			$this->_html .= $this->renderPathway();	
			$view = Tools::getValue('view', 'categories');
			if ($view == 'categories')				
				$this->_html .= $this->renderCatList();
			if ($view == 'items')
			{
				$this->_html .= $this->renderFilter();								
				$this->_html .= $this->renderItemList($parent, $state, $start, $limit);
				$this->_html .= $this->renderPagination();
			}
			if ($view == 'config')
				$this->_html .= $this->renderForm();
		}

		return $this->_html;
	}
	
	private function _postValidation()
	{
		$errors = array();

		/* Validation for Gallery configuration */
		if (Tools::isSubmit('changeStatus'))
		{
			if (!Validate::isInt(Tools::getValue('item_id')))
				$errors[] = $this->l('Invalid Item');
		}			
		/* Validation for Item */
		elseif (Tools::isSubmit('submitItem'))
		{			
			/* Checks position */
			if (!Validate::isInt(Tools::getValue('ordering')) || (Tools::getValue('ordering') < 0))
				$errors[] = $this->l('Invalid item ordering');
			/* If edit : checks id_item */
			if (Tools::isSubmit('item_id'))
			{					
				if (!Validate::isInt(Tools::getValue('item_id')) && !$this->itemExists(Tools::getValue('item_id')))
					$errors[] = $this->l('Invalid id_item');
			}
			
			$languages = Language::getLanguages(false);
			foreach ($languages as $language)
			{
				if (Tools::strlen(Tools::getValue('title_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The title is too long.');				
				if (Tools::strlen(Tools::getValue('alias_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The URL is too long.');
				if (Tools::strlen(Tools::getValue('introtext_'.$language['id_lang'])) > 4000)
					$errors[] = $this->l('The introtext is too long.');
				if (Tools::strlen(Tools::getValue('fulltext_'.$language['id_lang'])) > 4000)
					$errors[] = $this->l('The fulltext is too long.');				
				if (Tools::getValue('image_'.$language['id_lang']) != null && !Validate::isFileName(Tools::getValue('image_'.$language['id_lang'])))
					$errors[] = $this->l('Invalid filename');
				if (Tools::getValue('image_old_'.$language['id_lang']) != null && !Validate::isFileName(Tools::getValue('image_old_'.$language['id_lang'])))
					$errors[] = $this->l('Invalid filename');
				
			}
			
			$id_lang_default = (int)Configuration::get('PS_LANG_DEFAULT');
			if (Tools::strlen(Tools::getValue('title_'.$id_lang_default)) == 0)
				$errors[] = $this->l('The title is not set.');
		} /* Validation for deletion */
		elseif (Tools::isSubmit('delete_id_item') && (!Validate::isInt(Tools::getValue('delete_id_item')) || !$this->itemExists((int)Tools::getValue('delete_id_item'))))
			$errors[] = $this->l('Invalid id_item');
			
			
		elseif (Tools::isSubmit('changeStatus'))
		{
			if (!Validate::isInt(Tools::getValue('cat_id')))
				$errors[] = $this->l('Invalid Category');
		}			
		/* Validation for Item */
		elseif (Tools::isSubmit('submitCat'))
		{			
			/* Checks position */
			if (!Validate::isInt(Tools::getValue('ordering')) || (Tools::getValue('ordering') < 0))
				$errors[] = $this->l('Invalid item ordering');
			/* If edit : checks id_item */
			if (Tools::isSubmit('cat_id'))
			{					
				if (!Validate::isInt(Tools::getValue('cat_id')) && !$this->catExists(Tools::getValue('cat_id')))
					$errors[] = $this->l('Invalid id_item');
			}
			
			$languages = Language::getLanguages(false);
			foreach ($languages as $language)
			{
				if (Tools::strlen(Tools::getValue('title_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The title is too long.');				
				if (Tools::strlen(Tools::getValue('alias_'.$language['id_lang'])) > 255)
					$errors[] = $this->l('The URL is too long.');
				if (Tools::strlen(Tools::getValue('introtext_'.$language['id_lang'])) > 4000)
					$errors[] = $this->l('The introtext is too long.');
				if (Tools::strlen(Tools::getValue('fulltext_'.$language['id_lang'])) > 4000)
					$errors[] = $this->l('The fulltext is too long.');				
				if (Tools::getValue('image_'.$language['id_lang']) != null && !Validate::isFileName(Tools::getValue('image_'.$language['id_lang'])))
					$errors[] = $this->l('Invalid filename');
				if (Tools::getValue('image_old_'.$language['id_lang']) != null && !Validate::isFileName(Tools::getValue('image_old_'.$language['id_lang'])))
					$errors[] = $this->l('Invalid filename');
				
			}
			
			$id_lang_default = (int)Configuration::get('PS_LANG_DEFAULT');
			if (Tools::strlen(Tools::getValue('title_'.$id_lang_default)) == 0)
				$errors[] = $this->l('The title is not set.');						
				
		} /* Validation for deletion */
		elseif (Tools::isSubmit('delete_id_item') && (!Validate::isInt(Tools::getValue('delete_id_item')) || !$this->itemExists((int)Tools::getValue('delete_id_item'))))
			$errors[] = $this->l('Invalid id_item');
			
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
		$cat_id_current = (int)Tools::getValue('cat_id_current', 0);		
		$state = (int)Tools::getValue('state', -1);
		$start = (int)Tools::getValue('start', 0);		
		$limit = (int)Tools::getValue('limit', 5);		
		$errors = array();		
		/* Processes Gallery */
		if (Tools::isSubmit('submitGallery'))
		{							
			$res = Configuration::updateValue('JMS_BLOG_SHOW_IMAGE', (int)(Tools::getValue('JMS_BLOG_SHOW_IMAGE')));
			$res &= Configuration::updateValue('JMS_THUMB_WIDTH', (int)(Tools::getValue('JMS_THUMB_WIDTH')));
			$res &= Configuration::updateValue('JMS_THUMB_HEIGHT', (int)(Tools::getValue('JMS_THUMB_HEIGHT')));
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_DATE', (int)(Tools::getValue('JMS_BLOG_SHOW_DATE')));												
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_CAT', (int)(Tools::getValue('JMS_BLOG_SHOW_CAT')));
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_READMORE', (int)(Tools::getValue('JMS_BLOG_SHOW_READMORE')));
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_VIEWS', (int)(Tools::getValue('JMS_BLOG_SHOW_VIEWS')));
			$res &= Configuration::updateValue('JMS_BLOG_SHOW_DESC', (int)(Tools::getValue('JMS_BLOG_SHOW_DESC')));
			$res &= Configuration::updateValue('JMS_BLOG_TITLE', (Tools::getValue('JMS_BLOG_TITLE')));			
			$res &= Configuration::updateValue('JMS_BLOG_LIMIT', (int)(Tools::getValue('JMS_BLOG_LIMIT')));
			
			
			$this->clearCache();			
			if (!$res)
				$errors[] = $this->displayError($this->l('The configuration could not be updated.'));
			else
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=6&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=config');
		} /* Process item status */
		elseif (Tools::isSubmit('changeStatus') && Tools::isSubmit('id_item'))
		{
			
			$item = new JmsBlogItem((int)Tools::getValue('id_item'));
			$item->cat_id = $this->item_cat_id((int)Tools::getValue('id_item'));		
			if ($item->active == 0)
				$item->active = 1;
			else
			$item->active = 0;			
			$res = $item->update();			
			$this->clearCache();		
			$cat_id_current = (int)Tools::getValue('cat_id_current', 0);
			$state = (int)Tools::getValue('state', -1);
			$start = (int)Tools::getValue('start', 0);
			$limit = (int)Tools::getValue('limit', 5);						
			$this->_html .= ($res ? $this->displayConfirmation($this->l('Configuration updated')) : $this->displayError($this->l('The configuration could not be updated.')));
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=items&cat_id='.$cat_id_current.'&state='.$state.'&start='.$start.'&limit='.$limit);			
		} /* Processes item */
		elseif (Tools::isSubmit('submitItem'))
		{
			
			/* Sets ID if needed */			
			if (Tools::getValue('id_item'))
			{					
				$item = new JmsBlogItem((int)Tools::getValue('id_item'));
				$item->modified = date('Y-m-d');				
				if (!Validate::isLoadedObject($item))
				{
					$this->_html .= $this->displayError($this->l('Invalid id_item'));
					return;
				}				
			}
			else
			{
				$item = new JmsBlogItem();
				$item->created = date('Y-m-d'); 
				$item->modified = date('Y-m-d');
				$item->views = 0;
			}
			/* Sets ordering */
			$item->ordering = (int)Tools::getValue('ordering');
		
			$item->cat_id = Tools::getValue('cat_id');

			/* Sets active */
			$item->active = (int)Tools::getValue('active');
			/* Sets each langue fields */
			$languages = Language::getLanguages(false);			
			foreach ($languages as $language)
			{
				$item->title[$language['id_lang']] = Tools::getValue('title_'.$language['id_lang']);
				$item->alias[$language['id_lang']] = Tools::getValue('alias_'.$language['id_lang']);	
				if (!$item->alias[$language['id_lang']])
					$item->alias[$language['id_lang']] = $this->makeAlias($item->title[$language['id_lang']]);				
				$item->introtext[$language['id_lang']] = Tools::getValue('introtext_'.$language['id_lang']);
				$item->fulltext[$language['id_lang']] = Tools::getValue('fulltext_'.$language['id_lang']);				
				$item->meta_desc[$language['id_lang']] = Tools::getValue('meta_desc_'.$language['id_lang']);
				$item->meta_key[$language['id_lang']] = Tools::getValue('meta_key_'.$language['id_lang']);
				$item->key_ref[$language['id_lang']] = Tools::getValue('key_ref_'.$language['id_lang']);
				
				/* Uploads image and sets item */
				$type = Tools::strtolower(Tools::substr(strrchr($_FILES['image_'.$language['id_lang']]['name'], '.'), 1));
				$imagesize = array();
				$imagesize = @getimagesize($_FILES['image_'.$language['id_lang']]['tmp_name']);
				if (isset($_FILES['image_'.$language['id_lang']]) && isset($_FILES['image_'.$language['id_lang']]['tmp_name']) && !empty($_FILES['image_'.$language['id_lang']]['tmp_name']) && !empty($imagesize) && in_array(Tools::strtolower(Tools::substr(strrchr($imagesize['mime'], '/'), 1)), array('jpg', 'gif', 'jpeg', 'png')) && in_array($type, array('jpg', 'gif', 'jpeg', 'png')))
				{
					$temp_name = tempnam(_PS_TMP_IMG_DIR_, 'PS');					
					$salt = sha1(microtime());
					if ($error = ImageManager::validateUpload($_FILES['image_'.$language['id_lang']]))
						$errors[] = $error;
					elseif (!$temp_name || !move_uploaded_file($_FILES['image_'.$language['id_lang']]['tmp_name'], $temp_name))
						return false;
					elseif (!ImageManager::resize($temp_name, dirname(__FILE__).'/img/'.Tools::encrypt($_FILES['image_'.$language['id_lang']]['name'].$salt).'.'.$type, null, null, $type))
						$errors[] = $this->displayError($this->l('An error occurred during the image upload process.'));						
					if (isset($temp_name))
						@unlink($temp_name);
					$item->image[$language['id_lang']] = Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type;					
					$this->CreateThumb(dirname(__FILE__).'/img/', Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type, 1280, 850, 'resized_', 0);					
					$this->CreateThumb(dirname(__FILE__).'/img/', Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type, Configuration::get('JMS_THUMB_HEIGHT'), Configuration::get('JMS_THUMB_WIDTH'), 'sthumb_', 0);
					//delete old img
					$old_img = Tools::getValue('image_old_'.$language['id_lang']);
					if	($old_img && file_exists(dirname(__FILE__).'/img/'.$old_img))
						@unlink(dirname(__FILE__).'/img/'.$old_img);
						@unlink(dirname(__FILE__).'/img/resized_'.$old_img);
						@unlink(dirname(__FILE__).'/img/sthumb_'.$old_img);						
				}
				elseif (Tools::getValue('image_old_'.$language['id_lang']) != '')
					$item->image[$language['id_lang']] = Tools::getValue('image_old_'.$language['id_lang']);												
			}
			
			/* Processes if no errors  */			
			if (!$errors)
			{
				
				/* Adds */
				if (!Tools::getValue('id_item'))
				{
					if (!$item->add())
						$errors[] = $this->displayError($this->l('The item could not be added.'));
				}
				/* Update */
				elseif (!$item->update())
					$errors[] = $this->displayError($this->l('The item could not be updated.'));
				$this->clearCache();
			}
		} /* Deletes */
		elseif (Tools::isSubmit('delete_id_item'))
		{
			$item = new JmsBlogItem((int)Tools::getValue('delete_id_item'));
			$res = $item->delete();
			$this->clearCache();
			if (!$res)
			{
				$this->_html .= $this->displayError('Could not delete');
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=items&cat_id='.$cat_id_current.'&state='.$state.'&start='.$start.'&limit='.$limit);
			}
			else				
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=items&cat_id='.$cat_id_current.'&state='.$state.'&start='.$start.'&limit='.$limit);
		}
		
		/* Display errors if needed */
		if (count($errors))
			$this->_html .= $this->displayError(implode('<br />', $errors));
		elseif (Tools::isSubmit('submitItem') && Tools::getValue('id_item'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=items&cat_id='.$cat_id_current.'&state='.$state.'&start='.$start.'&limit='.$limit);
		elseif (Tools::isSubmit('submitItem'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=items&cat_id='.$cat_id_current.'&state='.$state.'&start='.$start.'&limit='.$limit);
	}
	
	private function _postCatProcess()
	{
		$errors = array();		
		/* Processes Gallery */	
		if (Tools::isSubmit('changeCatStatus') && Tools::isSubmit('id_cat'))
		{
			
			$item = new JmsBlogCat((int)Tools::getValue('id_cat'));				
			if ($item->active == 0)
				$item->active = 1;
			else
			$item->active = 0;			
			$res = $item->update();			
			$this->clearCache();
			$this->_html .= ($res ? $this->displayConfirmation($this->l('Configuration updated')) : $this->displayError($this->l('The configuration could not be updated.')));
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=categories');			
		} /* Processes item */
		elseif (Tools::isSubmit('submitCat'))
		{
			
			/* Sets ID if needed */			
			if (Tools::getValue('id_cat'))
			{					
				$item = new JmsBlogCat((int)Tools::getValue('id_cat'));				
				if (!Validate::isLoadedObject($item))
				{
					$this->_html .= $this->displayError($this->l('Invalid id_cat'));
					return;
				}				
			}
			else
			$item = new JmsBlogCat();
			/* Sets ordering */
			$item->ordering = (int)Tools::getValue('ordering');
			/* Sets ordering */			
			$item->parent = Tools::getValue('parent');
			/* Sets active */
			$item->active = (int)Tools::getValue('active');
			/* Sets each langue fields */
			$languages = Language::getLanguages(false);			
			foreach ($languages as $language)
			{
				$item->title[$language['id_lang']] = Tools::getValue('title_'.$language['id_lang']);
				$item->alias[$language['id_lang']] = Tools::getValue('alias_'.$language['id_lang']);
				if (!$item->alias[$language['id_lang']])
					$item->alias[$language['id_lang']] = $this->makeAlias($item->title[$language['id_lang']]);
				$item->description[$language['id_lang']] = Tools::getValue('description_'.$language['id_lang']);								
								
				/* Uploads image and sets item */
				$type = Tools::strtolower(Tools::substr(strrchr($_FILES['image_'.$language['id_lang']]['name'], '.'), 1));
				$imagesize = array();
				$imagesize = @getimagesize($_FILES['image_'.$language['id_lang']]['tmp_name']);
				if (isset($_FILES['image_'.$language['id_lang']]) && isset($_FILES['image_'.$language['id_lang']]['tmp_name']) && !empty($_FILES['image_'.$language['id_lang']]['tmp_name']) && !empty($imagesize) && in_array(Tools::strtolower(Tools::substr(strrchr($imagesize['mime'], '/'), 1)), array('jpg', 'gif', 'jpeg', 'png')) && in_array($type, array('jpg', 'gif', 'jpeg', 'png')))
				{
					$temp_name = tempnam(_PS_TMP_IMG_DIR_, 'PS');					
					$salt = sha1(microtime());
					if ($error = ImageManager::validateUpload($_FILES['image_'.$language['id_lang']]))
						$errors[] = $error;
					elseif (!$temp_name || !move_uploaded_file($_FILES['image_'.$language['id_lang']]['tmp_name'], $temp_name))
						return false;
					elseif (!ImageManager::resize($temp_name, dirname(__FILE__).'/img/'.Tools::encrypt($_FILES['image_'.$language['id_lang']]['name'].$salt).'.'.$type, null, null, $type))
						$errors[] = $this->displayError($this->l('An error occurred during the image upload process.'));						
					if (isset($temp_name))
						@unlink($temp_name);
					$item->image[$language['id_lang']] = Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type;					
					$this->CreateThumb(dirname(__FILE__).'/img/', Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type, Configuration::get('JMS_IMAGEGALLERY_LIGHTBOX_HEIGHT'), Configuration::get('JMS_IMAGEGALLERY_LIGHTBOX_WIDTH'), 'resized_', 0);
					$this->CreateThumb(dirname(__FILE__).'/img/', Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type, Configuration::get('JMS_THUMB_HEIGHT'), Configuration::get('JMS_THUMB_WIDTH'), 'thumb_', 1);
					$this->CreateThumb(dirname(__FILE__).'/img/', Tools::encrypt($_FILES['image_'.($language['id_lang'])]['name'].$salt).'.'.$type, 80, 120, 'sthumb_', 1);
					//delete old img
					$old_img = Tools::getValue('image_old_'.$language['id_lang']);
					if ($old_img && file_exists(dirname(__FILE__).'/img/'.$old_img))
						@unlink(dirname(__FILE__).'/img/'.$old_img);
						@unlink(dirname(__FILE__).'/img/resized_'.$old_img);										
						@unlink(dirname(__FILE__).'/img/thumb_'.$old_img);
						@unlink(dirname(__FILE__).'/img/sthumb_'.$old_img);						
				}
				elseif (Tools::getValue('image_old_'.$language['id_lang']) != '')
					$item->image[$language['id_lang']] = Tools::getValue('image_old_'.$language['id_lang']);												
			}
			
			/* Processes if no errors  */			
			if (!$errors)
			{				
				/* Adds */
				if (!Tools::getValue('id_cat'))
				{
					if (!$item->add())
						$errors[] = $this->displayError($this->l('The item could not be added.'));
				}
				/* Update */
				elseif (!$item->update())
					$errors[] = $this->displayError($this->l('The item could not be updated.'));
				$this->clearCache();
			}
		} /* Deletes */		
		elseif (Tools::isSubmit('delete_id_cat'))
		{
			
			$item = new JmsBlogCat((int)Tools::getValue('delete_id_cat'));
			$res = $item->delete();
			$this->clearCache();
			if (!$res)
				$this->_html .= $this->displayError('Could not delete');
			else
				Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=1&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=categories');
		}

		/* Display errors if needed */
		if (count($errors))
			$this->_html .= $this->displayError(implode('<br />', $errors));
		elseif (Tools::isSubmit('submitCat') && Tools::getValue('id_cat'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=4&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=categories');
		elseif (Tools::isSubmit('submitCat'))
			Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true).'&conf=3&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=categories');
	}
	
	
	public function clearCache()
	{
		$this->_clearCache('jmsblog.tpl');
	}
	public function hookActionShopDataDuplication($params)
	{		
		$this->clearCache();
	}
	public function headerHTML()
	{
		if (Tools::getValue('controller') != 'AdminModules' && Tools::getValue('configure') != $this->name)
			return;
		$this->context->controller->addCSS($this->_path.'css/admin_style.css', 'all');				
		$this->context->controller->addJqueryUI('ui.sortable');
		/* Style & js for fieldset 'slides configuration' */
		$html = '<script type="text/javascript">
			$(function() {
				var $myItems = $("#items");
				$myItems.sortable({
					opacity: 0.6,
					cursor: "move",
					update: function() {
						var order = $(this).sortable("serialize") + "&action=updateItemsOrdering";
						$.post("'.$this->context->shop->physical_uri.$this->context->shop->virtual_uri.'modules/'.$this->name.'/ajax_'.$this->name.'.php", order);
						}
					});
				$myItems.hover(function() {
					$(this).css("cursor","move");
					},
					function() {
					$(this).css("cursor","auto");
				});
			});
		</script>';

		return $html;
	}
	
	public function getItemCountAll($cat_id = 0, $state = -1)
	{				
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;
		$filter = '';
		if	($state != -1) 
			$filter = ' AND hss.`active` = '.$state;				
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT COUNT(hss.`item_id`)
			FROM '._DB_PREFIX_.'jmsblog_items hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_items_lang hssl ON (hss.item_id = hssl.item_id)			
			WHERE hssl.id_lang = '.(int)$id_lang.							
			$filter.
			($cat_id ? ' AND hss.`cat_id` = '.$cat_id : ' ').'
			ORDER BY hss.item_id'
		);
	}
	
	public function getItems($cat_id = 0, $state = -1, $start = 0, $limit = 5)
	{		
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;
		$filter = '';
		if	($state != -1)		
			$filter = ' AND hss.`active` = '.$state;				
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hss.`item_id` as id_item, hssl.`image`,hss.`cat_id`, hss.`ordering`, hss.`active`, hssl.`title`,hssll.`title` as cat_title,
			hssl.`alias`,hssl.`fulltext`,hssl.`introtext`,hssl.`meta_desc`,hssl.`meta_key`,hssl.`key_ref`
			FROM '._DB_PREFIX_.'jmsblog_items hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_items_lang hssl ON (hss.item_id = hssl.item_id)
			LEFT JOIN '._DB_PREFIX_.'jmsblog_cats_lang hssll ON (hss.cat_id = hssll.cat_id)
			WHERE hssl.id_lang = '.(int)$id_lang.	
			' AND hssll.id_lang = '.(int)$id_lang.			
			$filter.	
			($cat_id ? ' AND hss.`cat_id` = '.$cat_id : ' ').'
			ORDER BY hss.item_id 
			LIMIT '.$start.','.$limit
		);
	}
	public function getLastItems($cat_id = 0, $limit = 5)
	{		
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;			
		$filter = ' AND hss.`active` = 1';				
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hss.`item_id` as id_item, hssl.`image`,hss.`cat_id`, hss.`ordering`,hss.`created`,hss.`views`, hss.`active`, hssl.`title`,hssll.`title` as cat_title,
			hssl.`alias`,hssl.`fulltext`,hssl.`introtext`,hssl.`meta_desc`,hssl.`meta_key`,hssl.`key_ref`
			FROM '._DB_PREFIX_.'jmsblog_items hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_items_lang hssl ON (hss.item_id = hssl.item_id)
			LEFT JOIN '._DB_PREFIX_.'jmsblog_cats_lang hssll ON (hss.cat_id = hssll.cat_id)
			WHERE hssl.id_lang = '.(int)$id_lang.	
			' AND hssll.id_lang = '.(int)$id_lang.			
			$filter.	
			($cat_id ? ' AND hss.`cat_id` = '.$cat_id : ' ').'
			ORDER BY hss.created DESC  
			LIMIT 0,'.$limit
		);
	}
	public function getCats($parent = 0, $lvl = 0)
	{
		$lvl ++;
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;				
		$items = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hss.`cat_id` as cat_id, hssl.`image`, hss.`ordering`, hss.`active`, hssl.`title`		
			FROM '._DB_PREFIX_.'jmsblog_cats hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_cats_lang hssl ON (hss.cat_id = hssl.cat_id)
			WHERE hssl.id_lang = '.(int)$id_lang.
			' AND hss.`parent` = '.$parent.' 
			ORDER BY hss.`cat_id` ASC'
		);						
		if (count($items))
		{
			while ($element = current($items)) 
			{	
				$items[key($items)]['lvl'] = $lvl;
				$this->child[] = $items[key($items)];
				$this->getCats($element['cat_id'], $lvl);
				next($items);
			}
		}
	}
	public function getCatSelect($parent = 0, $lvl = 0)
	{
		$lvl ++;
		$str = '';
		for	($i = 1; $i <= $lvl; $i++)
			$str .= '- ';		
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;				
		$items = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hss.`cat_id` as cat_id,hssl.`title`		
			FROM '._DB_PREFIX_.'jmsblog_cats hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_cats_lang hssl ON (hss.cat_id = hssl.cat_id)
			WHERE hssl.id_lang = '.(int)$id_lang.
			' AND hss.`parent` = '.$parent.' 
			ORDER BY hss.`cat_id` ASC'
		);						
		if (count($items))
		{
			while ($element = current($items))
			{
				$items[key($items)]['lvl'] = $lvl;
				$items[key($items)]['title'] = $str.$items[key($items)]['title'];
				$this->catselect[] = $items[key($items)];
				$this->getCatSelect($element['cat_id'], $lvl);
				next($items);
			}
		}
	}
	public function getItemCount($cat_id)
	{
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT COUNT(hss.`item_id`) 			
			FROM '._DB_PREFIX_.'jmsblog_items hss						
			WHERE hss.cat_id = '.(int)$cat_id
		);
	}
	public function getCatOptions()
	{
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;
		
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hss.`cat_id` as cat_id, hssl.`title` as title			
			FROM '._DB_PREFIX_.'jmsblog_cats hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_cats_lang hssl ON (hss.cat_id = hssl.cat_id)
			WHERE hssl.id_lang = '.(int)$id_lang.' 
			ORDER BY hss.ordering'
		);
	}
	
	public function getParentOptions($cat_id = 0)
	{		
		$this->context = Context::getContext();		
		$id_lang = $this->context->language->id;
		$cat_arr = array();
		$cats = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hss.`cat_id` as cat_id, hssl.`title` as title			
			FROM '._DB_PREFIX_.'jmsblog_cats hss			
			LEFT JOIN '._DB_PREFIX_.'jmsblog_cats_lang hssl ON (hss.cat_id = hssl.cat_id)
			WHERE hssl.id_lang = '.(int)$id_lang.' 
			ORDER BY hss.ordering'
		);
		$total_cats = count($cats);
		for	($i = 0; $i < $total_cats; $i++)
		{
			$check = $this->is_child($cat_id, $cats[$i]['cat_id']);
			if (!$check)			
				$cat_arr[] = $cats[$i];			
		}				
		return $cat_arr;
	}
	public function is_child($parent_id, $test_id)
	{
		$is_child = 0;
		if ($parent_id == $test_id)		
			$is_child = 1;		
		else
		{	
			$cat_list = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
				SELECT hss.`cat_id` as cat_id, hss.`parent` as parent			
				FROM '._DB_PREFIX_.'jmsblog_cats hss					
				ORDER BY hss.ordering');
			$cats = array();
			$total_catlist = count($cat_list);
			for ($i = 0; $i < $total_catlist; $i ++)			
				$cats[$cat_list[$i]['cat_id']] = $cat_list[$i]['parent'];			
			while ($cats[$test_id] != 0) 
			{
				if ($cats[$test_id] == $parent_id)				
					$is_child = 1;				
				$test_id = $cats[$test_id];
			}
		}
		return $is_child;
	}
	public function makeAlias($url)
	{
		$url    = preg_replace('/[^a-z A-Z0-9-]*/', '', $url);
		$url    = preg_replace('/-{2,}/', '-', $url);
		$url    = preg_replace('/ /', '-', $url);
		$url    = trim(Tools::strtolower($url));
		$url    = ltrim($url, '-');
		$url    = rtrim($url, '-');
		return $url;
	}
	public function getAllImagesByItemsId($id_items, $active = null)
	{
		$this->context = Context::getContext();
		$images = array();
		
		$results = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT hssl.`image`, hssl.`id_lang`
			FROM '._DB_PREFIX_.'jmssimagegallery_items hss		
			LEFT JOIN '._DB_PREFIX_.'jmssimagegallery_items_lang hssl ON (hss.item_id = hssl.item_id)
			WHERE hss.`item_id` = '.(int)$id_items.
			($active ? ' AND hss.`active` = 1' : ' ')
		);

		foreach ($results as $result)
			$images[$result['id_lang']] = $result['image'];
		return $images;
	}

	public function displayStatus($id_item, $active)
	{
		$cat_id_current = (int)Tools::getValue('cat_id');
		$state = (int)Tools::getValue('state', -1);
		$start = (int)Tools::getValue('start', 0);
		$limit = (int)Tools::getValue('limit', 5);
		$title = ((int)$active == 0 ? $this->l('Disabled') : $this->l('Enabled'));
		$icon = ((int)$active == 0 ? 'icon-remove' : 'icon-check');
		$class = ((int)$active == 0 ? 'btn-danger' : 'btn-success');
		$html = '<a class="btn '.$class.'" href="'.AdminController::$currentIndex.
			'&configure='.$this->name.'
				&token='.Tools::getAdminTokenLite('AdminModules').'
				&changeStatus&cat_id_current='.$cat_id_current.'&state='.$state.'&start='.$start.'&limit='.$limit.'&id_item='.(int)$id_item.'" title="'.$title.'"><i class="'.$icon.'"></i> '.$title.'</a>';

		return $html;
	}
	public function displayCatStatus($id_item, $active)
	{
		$title = ((int)$active == 0 ? $this->l('Disabled') : $this->l('Enabled'));
		$icon = ((int)$active == 0 ? 'icon-remove' : 'icon-check');
		$class = ((int)$active == 0 ? 'btn-danger' : 'btn-success');
		$html = '<a class="btn '.$class.'" href="'.AdminController::$currentIndex.
			'&configure='.$this->name.'
				&token='.Tools::getAdminTokenLite('AdminModules').'
				&changeCatStatus&id_cat='.(int)$id_item.'" title="'.$title.'"><i class="'.$icon.'"></i> '.$title.'</a>';

		return $html;
	}
	public function renderPathway()
	{		
		$this->context->smarty->assign(
			array(				
				'view' => Tools::getValue('view'),
				'link' => $this->context->link				
			)
		);
		return $this->display(__FILE__, 'path.tpl');
	}
	public function getParent($cat_id)
	{		
		$req = 'SELECT hs.`parent` as parent
				FROM `'._DB_PREFIX_.'jmsblog_cats` hs
				WHERE hs.`cat_id` = '.(int)$cat_id;		
		$parent = Db::getInstance(true)->getValue($req);
		if	($parent)
		{
			$cat 	= new JmsBlogCat($parent);
			return $cat;
		}
		else		
			return 0;		
	}
	public function getParentID($cat_id)
	{		
		$req = 'SELECT hs.`parent` as parent
				FROM `'._DB_PREFIX_.'jmsblog_cats` hs
				WHERE hs.`cat_id` = '.(int)$cat_id;		
		$parent = Db::getInstance(true)->getValue($req);
		return $parent;		
	}
	public function item_cat_id($id_item)
	{		
		$req = 'SELECT hs.`cat_id` as cat_id
				FROM `'._DB_PREFIX_.'jmsblog_items` hs
				WHERE hs.`item_id` = '.(int)$id_item;
		$row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);
		$row = Db::getInstance(true)->getValue($req);
		return ($row);
	}
	public function itemExists($id_item)
	{
		$req = 'SELECT hs.`item_id` as id_item
				FROM `'._DB_PREFIX_.'jmsblog_items` hs
				WHERE hs.`item_id` = '.(int)$id_item;		
		$row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);

		return ($row);
	}
	public function catExists($id_cat)
	{
		$req = 'SELECT hs.`cat_id` as cat_id
				FROM `'._DB_PREFIX_.'jmsblog_cats` hs
				WHERE hs.`cat_id` = '.(int)$id_cat;
		$row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);

		return ($row);
	}
	public function renderFilter()
	{
		$current = (int)Tools::getValue('cat_id', 0);
		$state = (int)Tools::getValue('state', -1);		
		$this->getCatSelect(0, 0);
		$cats = $this->catselect;	
		$this->context->smarty->assign(
			array(
				'cats'=>$cats,		
				'state'=>$state,
				'link' => $this->context->link,	
				'current' => $current	
			)
		);
		return $this->display(__FILE__, 'filter.tpl');
	}
	public function renderPagination()
	{
		$current = (int)Tools::getValue('cat_id', 0);
		$state = (int)Tools::getValue('state', -1);		
		$start = (int)Tools::getValue('start', 0);
		$limit = (int)Tools::getValue('limit', 5);
		$total = $this->getItemCountAll($current, $state);
		if ($total % $limit)		
			$page = (int)($total / $limit) + 1;		
		else		
			$page = $total / $limit;		
		$this->context->smarty->assign(
			array(					
				'cat_id'=>$current,
				'state'=>$state,
				'start'=>$start,
				'limit'=>$limit,
				'page'=>$page,
				'total'=>$total,
				'link' => $this->context->link				
			)
		);
		return $this->display(__FILE__, 'pagination.tpl');
	}	
	public function renderItemList($cat_id = 0, $state = -1, $start = 0, $limit = 5)	
	{
		if (!$cat_id)
			$cat_id = (int)Tools::getValue('cat_id', 0);		
		$items = $this->getItems($cat_id, $state, $start, $limit);				
		foreach ($items as $key => $item)
			$items[$key]['status'] = $this->displayStatus($item['id_item'], $item['active']);		
		$this->context->smarty->assign(
			array(
				'cat_id'=>$cat_id,
				'state'=>$state,
				'start'=>$start,
				'limit'=>$limit,
				'link' => $this->context->link,
				'items' => $items,
				'image_baseurl' => $this->_path.'img/'
			)
		);

		return $this->display(__FILE__, 'list.tpl');
	}
	public function renderCatList()
	{			
		$this->getCats(0, 0);
		$items = $this->child;		
		foreach ($items as $key => $item)
		{
			$items[$key]['status'] = $this->displayCatStatus($item['cat_id'], $item['active']);
			$items[$key]['item_count'] = $this->getItemCount($item['cat_id']);
		}		
		$this->context->smarty->assign(
			array(
				'link' => $this->context->link,
				'items' => $items,
				'image_baseurl' => $this->_path.'img/'
			)
		);

		return $this->display(__FILE__, 'catlist.tpl');
	}
	
	public function renderAddForm()
	{						
		$this->getCatSelect(0, 0);
		$cats = $this->catselect;					
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Item informations'),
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
						'type' => 'text',
						'label' => $this->l('Alias'),
						'name' => 'alias',
						'lang' => true,
					),			
					array(
						'type' => 'select',						
						'label' => $this->l('Category'),
						'name' => 'cat_id',
						'desc' => $this->l('Please Select a category'),
						'options' => array('query' => $cats,'id' => 'cat_id','name' => 'title')
					),		
					array(
						'type' => 'textarea',
						'label' => $this->l('Introtext'),
						'name' => 'introtext',
						'autoload_rte' => true,
						'lang' => true,
					),
					array(
						'type' => 'textarea',
						'label' => $this->l('Fulltext'),
						'name' => 'fulltext',
						'autoload_rte' => true,
						'lang' => true,
					),					
					array(
						'type' => 'file_lang',
						'label' => $this->l('Image'),
						'name' => 'image',
						'lang' => true,
						'desc' => $this->l(sprintf('Max image size %s', ini_get('upload_max_filesize')))
					),	
					array(
						'type' => 'text',
						'label' => $this->l('Meta Description'),
						'name' => 'meta_desc',
						'lang' => true,
						'desc' => $this->l('An optional paragraph to be used as the description of the page in the HTML output. This will generally display in the results of search engines.')
					),		
					array(
						'type' => 'text',
						'label' => $this->l('Meta Keywords'),
						'name' => 'meta_key',
						'lang' => true,
						'desc' => $this->l('An optional comma-separated list of keywords and/or phrases to be used in the HTML output.')
					),	
					array(
						'type' => 'text',
						'label' => $this->l('Key Reference'),
						'name' => 'key_ref',
						'lang' => true,
						'desc' => $this->l('Used to store information referring to an external resource .')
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
		
		if (Tools::isSubmit('id_item') && $this->itemExists((int)Tools::getValue('id_item')))
		{
			$item = new JmsBlogItem((int)Tools::getValue('id_item'));			
			$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'id_item');			
			if	(count($item->image) > 0)
				$fields_form['form']['images'] = $item->image;						
			$has_picture = true;			
			foreach (Language::getLanguages(false) as $lang)
				if (!isset($item->image[$lang['id_lang']]))
					$has_picture &= false;
			if ($has_picture)
				$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'has_picture');
		}
		$cat_id_current = (int)Tools::getValue('cat_id_current', 0);	
		$state = (int)Tools::getValue('state', -1);		
		$start = (int)Tools::getValue('start', 0);
		$limit = (int)Tools::getValue('limit', 5);			
		$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'cat_id_current','value' => $cat_id_current);
		$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'state','value' => $state);
		$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'start','value' => $start);
		$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'limit','value' => $limit);
		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->module = $this;
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitItem';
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
			'id_language' => $this->context->language->id,
			'image_baseurl' => $this->_path.'img/'
		);
		$helper->override_folder = '/';		
		return $helper->generateForm(array($fields_form));
	}

	public function renderAddCatForm()
	{				
		$cat_id	= (int)Tools::getValue('id_cat', 0);
		$cats 	= $this->getParentOptions($cat_id);
		if (!count($cats))		
			$cats = array();		
		array_unshift($cats, array ( 'cat_id' => 0,'title' => 'Root Category' ));
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Item informations'),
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
						'type' => 'text',
						'label' => $this->l('Alias'),
						'name' => 'alias',
						'lang' => true,
					),			
					array(
						'type' => 'select',
						'lang' => true,
						'label' => $this->l('Parent Category'),
						'name' => 'parent',
						'desc' => $this->l('Please Select parent category'),
						'options' => array('query' => $cats,'id' => 'cat_id','name' => 'title')
					),		
					array(
						'type' => 'textarea',
						'label' => $this->l('Description'),
						'name' => 'description',
						'autoload_rte' => true,
						'lang' => true,
					),					
					array(
						'type' => 'file_lang',
						'label' => $this->l('Image'),
						'name' => 'image',
						'lang' => true,
						'desc' => $this->l(sprintf('Max image size %s', ini_get('upload_max_filesize')))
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

		if (Tools::isSubmit('id_cat') && $this->catExists((int)Tools::getValue('id_cat')))
		{
			$item = new JmsBlogCat((int)Tools::getValue('id_cat'));									
			$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'id_cat');			
			if (count($item->image) > 0)
				$fields_form['form']['images'] = $item->image;						
			$has_picture = true;			
			foreach (Language::getLanguages(false) as $lang)
				if (!isset($item->image[$lang['id_lang']]))
					$has_picture &= false;					

			if ($has_picture)
				$fields_form['form']['input'][] = array('type' => 'hidden', 'name' => 'has_picture');				
		}
		
		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();
		$helper->module = $this;
		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitCat';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&view=categories';
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		$language = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->tpl_vars = array(
			'base_url' => $this->context->shop->getBaseURL(),
			'language' => array(
				'id_lang' => $language->id,
				'iso_code' => $language->iso_code
			),
			'fields_value' => $this->getAddCatFieldsValues(),
			'languages' => $this->context->controller->getLanguages(),
			'id_language' => $this->context->language->id,
			'image_baseurl' => $this->_path.'img/'
		);

		$helper->override_folder = '/';		
		return $helper->generateForm(array($fields_form));
	}
	
	public function renderForm()
	{	
		$fields_form = array(
			'form' => array(
				'legend' => array(
					'title' => $this->l('Settings'),
					'icon' => 'icon-cogs'
				),
				'input' => array(
					array(
						'type' => 'text',
						'label' => $this->l('Title'),
						'name' => 'JMS_BLOG_TITLE'
					),	
					array(
						'type' => 'text',
						'label' => $this->l('Limit'),
						'name' => 'JMS_BLOG_LIMIT'
					),	
					array(
						'type' => 'switch',
						'label' => $this->l('Show Image'),
						'name' => 'JMS_BLOG_SHOW_IMAGE',
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Enabled')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('Disabled')
							)
						),
					),
					array(
						'type' => 'text',
						'label' => $this->l('Thumb Width'),
						'name' => 'JMS_THUMB_WIDTH'
					),
					array(
						'type' => 'text',
						'label' => $this->l('Thumb Height'),
						'name' => 'JMS_THUMB_HEIGHT'
					),								
					array(
						'type' => 'switch',
						'label' => $this->l('Show Description'),
						'name' => 'JMS_BLOG_SHOW_DESC',
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Enabled')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('Disabled')
							)
						),
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Show Readmore'),
						'name' => 'JMS_BLOG_SHOW_READMORE',
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Enabled')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('Disabled')
							)
						),
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Show Category'),
						'name' => 'JMS_BLOG_SHOW_CAT',
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Enabled')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('Disabled')
							)
						),
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Show Date'),
						'name' => 'JMS_BLOG_SHOW_DATE',
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Enabled')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('Disabled')
							)
						),
					),
					array(
						'type' => 'switch',
						'label' => $this->l('Show Views'),
						'name' => 'JMS_BLOG_SHOW_VIEWS',
						'values' => array(
							array(
								'id' => 'active_on',
								'value' => 1,
								'label' => $this->l('Enabled')
							),
							array(
								'id' => 'active_off',
								'value' => 0,
								'label' => $this->l('Disabled')
							)
						),
					)					
				),				
				'submit' => array(
					'title' => $this->l('Save'),
				)
			),
		);

		$helper = new HelperForm();
		$helper->show_toolbar = false;
		$helper->table = $this->table;
		$lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
		$helper->default_form_language = $lang->id;
		$helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
		$this->fields_form = array();

		$helper->identifier = $this->identifier;
		$helper->submit_action = 'submitGallery';
		$helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		$helper->tpl_vars = array(
			'fields_value' => $this->getConfigFieldsValues(),
			'languages' => $this->context->controller->getLanguages(),
			'id_language' => $this->context->language->id
		);

		return $helper->generateForm(array($fields_form));
	}

	public function getConfigFieldsValues()
	{
		return array(		
			'JMS_BLOG_SHOW_IMAGE' => Tools::getValue('JMS_BLOG_SHOW_IMAGE', Configuration::get('JMS_BLOG_SHOW_IMAGE')),
			'JMS_THUMB_WIDTH' => Tools::getValue('JMS_BLOG_TITLE', Configuration::get('JMS_THUMB_WIDTH')),
			'JMS_THUMB_HEIGHT' => Tools::getValue('JMS_BLOG_TITLE', Configuration::get('JMS_THUMB_HEIGHT')),
			'JMS_BLOG_SHOW_DATE' => Tools::getValue('JMS_BLOG_SHOW_DATE', Configuration::get('JMS_BLOG_SHOW_DATE')),
			'JMS_BLOG_SHOW_CAT' => Tools::getValue('JMS_BLOG_SHOW_CAT', Configuration::get('JMS_BLOG_SHOW_CAT')),
			'JMS_BLOG_SHOW_READMORE' => Tools::getValue('JMS_BLOG_SHOW_READMORE', Configuration::get('JMS_BLOG_SHOW_READMORE')),
			'JMS_BLOG_SHOW_VIEWS' => Tools::getValue('JMS_BLOG_SHOW_VIEWS', Configuration::get('JMS_BLOG_SHOW_VIEWS')),
			'JMS_BLOG_SHOW_DESC' => Tools::getValue('JMS_BLOG_SHOW_DESC', Configuration::get('JMS_BLOG_SHOW_DESC')),
			'JMS_BLOG_LIMIT' => Tools::getValue('JMS_BLOG_LIMIT', Configuration::get('JMS_BLOG_LIMIT')),
			'JMS_BLOG_TITLE' => Tools::getValue('JMS_BLOG_TITLE', Configuration::get('JMS_BLOG_TITLE'))
		);
	}

	public function getAddFieldsValues()
	{
		$fields = array();

		if (Tools::isSubmit('id_item') && $this->itemExists((int)Tools::getValue('id_item')))
		{
			$item = new JmsBlogItem((int)Tools::getValue('id_item'));							
			$fields['id_item'] 	= (int)Tools::getValue('id_item', $item->id);
			$fields['cat_id'] 	= (int)Tools::getValue('cat_id', $item->cat_id);			
		}
		else
			$item = new JmsBlogItem();			
		$fields['active'] = Tools::getValue('active', $item->active);		
		$fields['cat_id'] = (int)Tools::getValue('cat_id', $item->cat_id);		
		$fields['has_picture'] = true;
		$fields['cat_id_current'] = (int)Tools::getValue('cat_id_current', 0);
		$fields['state'] = (int)Tools::getValue('state', -1);
		$fields['start'] = (int)Tools::getValue('start', 0);
		$fields['limit'] = (int)Tools::getValue('limit', 5);

		$languages = Language::getLanguages(false);	
		foreach ($languages as $lang)
		{
			$fields['image'][$lang['id_lang']] = Tools::getValue('image_'.(int)$lang['id_lang']);			
			$fields['title'][$lang['id_lang']] = Tools::getValue('title_'.(int)$lang['id_lang'], $item->title[$lang['id_lang']]);
			$fields['alias'][$lang['id_lang']] = Tools::getValue('alias_'.(int)$lang['id_lang'], $item->alias[$lang['id_lang']]);			
			$fields['introtext'][$lang['id_lang']] = Tools::getValue('introtext_'.(int)$lang['id_lang'], $item->introtext[$lang['id_lang']]);
			$fields['fulltext'][$lang['id_lang']] = Tools::getValue('fulltext_'.(int)$lang['id_lang'], $item->fulltext[$lang['id_lang']]);			
			$fields['meta_desc'][$lang['id_lang']] = Tools::getValue('meta_desc_'.(int)$lang['id_lang'], $item->meta_desc[$lang['id_lang']]);
			$fields['meta_key'][$lang['id_lang']] = Tools::getValue('meta_key_'.(int)$lang['id_lang'], $item->meta_key[$lang['id_lang']]);
			$fields['key_ref'][$lang['id_lang']] = Tools::getValue('key_ref_'.(int)$lang['id_lang'], $item->key_ref[$lang['id_lang']]);
		}
		return $fields;
	}
	
	public function getAddCatFieldsValues()
	{
		$fields = array();

		if (Tools::isSubmit('id_cat') && Tools::isSubmit('edit_cat') && $this->catExists((int)Tools::getValue('id_cat')))
		{
			$item = new JmsBlogCat((int)Tools::getValue('id_cat'));		
			$fields['id_cat'] 	= (int)Tools::getValue('id_cat', $item->id);
		}
		else
			$item = new JmsBlogCat();
		$fields['parent'] 	= (int)Tools::getValue('parent', $item->parent);
		$fields['active'] = Tools::getValue('active', $item->active);	
		$fields['has_picture'] = true;
		
		$languages = Language::getLanguages(false);	
		foreach ($languages as $lang)
		{
			$fields['image'][$lang['id_lang']] = Tools::getValue('image_'.(int)$lang['id_lang']);			
			$fields['title'][$lang['id_lang']] = Tools::getValue('title_'.(int)$lang['id_lang'], $item->title[$lang['id_lang']]);
			$fields['alias'][$lang['id_lang']] = Tools::getValue('alias_'.(int)$lang['id_lang'], $item->alias[$lang['id_lang']]);			
			$fields['description'][$lang['id_lang']] = Tools::getValue('description_'.(int)$lang['id_lang'], $item->description[$lang['id_lang']]);					
		}
			
		return $fields;
	}	
	public function hookHeader($params)
	{
		if (!isset($this->context->controller->php_self) || $this->context->controller->php_self != 'index')
			return;
		$this->context->controller->addCSS($this->_path.'css/latest_news.css', 'all');				
	}	
	public function hookFooter()
	{				
		if (!isset($this->context->controller->php_self) || $this->context->controller->php_self != 'index')
			return;		
			
		$items = $this->getLastItems(0, Configuration::get('JMS_BLOG_LIMIT', 5));		
		$root_url = _PS_BASE_URL_.__PS_BASE_URI__;	
		
		$this->smarty->assign(array(
			'link' => $this->context->link,
			'show_image' => Configuration::get('JMS_BLOG_SHOW_IMAGE'),
			'show_date' => Configuration::get('JMS_BLOG_SHOW_DATE'),
			'show_cat' => Configuration::get('JMS_BLOG_SHOW_CAT'),
			'show_readmore' => Configuration::get('JMS_BLOG_SHOW_READMORE'),
			'show_view' => Configuration::get('JMS_BLOG_SHOW_VIEWS'),
			'show_desc' => Configuration::get('JMS_BLOG_SHOW_DESC'),
			'title' => Configuration::get('JMS_BLOG_TITLE', 'Store News'),
			'items' => $items,
			'root_url' => $root_url,					
			'image_baseurl' => $this->_path.'img/'			
		));		
		return $this->display(__FILE__, 'jmsblog.tpl');
	}
		
	public function hookDisplayBotsl()	
	{
		return $this->hookFooter();
	}
	public function CreateThumb($src, $image, $max_height, $max_width, $resize_name, $crop) 
	{						
		if ($image) 
		{
			if ($crop)
			{
				$imgInfo = getimagesize($src.'/'.$image);
				$width = $imgInfo[0];
				$height = $imgInfo[1];					
				$ratio = max($max_width / $width, $max_height / $height);
				$y = ($height - $max_height / $ratio) / 2;
				$height = $max_height / $ratio;
				$x = ($width - $max_width / $ratio) / 2;
				$width = $max_width / $ratio;			    			  						
				$rzname = $resize_name.$image; // get the file extension
	
				$resized = $src.'/'.$rzname;
	
				switch ($imgInfo[2]) 
				{
					case 1: 
						$im = imagecreatefromgif($src.'/'.$image); 
						break;
					case 2: 
						$im = imagecreatefromjpeg($src.'/'.$image);  
						break;
					case 3: 
						$im = imagecreatefrompng($src.'/'.$image); 
						break;
					default: 
						return '';
				}
				$newImg = imagecreatetruecolor($max_height, $max_height);
	
				/* Check if this image is PNG or GIF, then set if Transparent*/
				if	(($imgInfo[2] == 1) || ($imgInfo[2] == 3))
				{
					imagealphablending($newImg, false);
					imagesavealpha($newImg, true);
					$transparent = imagecolorallocatealpha($newImg, 255, 255, 255, 127);
					imagefilledrectangle($newImg, 0, 0, $max_width, $max_height, $transparent);
				}				
				imagecopyresampled($newImg, $im, 0, 0, $x, $y, $max_width, $max_height, $width, $height);
	
				//Generate the file, and rename it to $newfilename
				switch ($imgInfo[2]) 
				{
					case 1: 
						imagegif($newImg, $resized); 
						break;
					case 2: 
						imagejpeg($newImg, $resized, 90);  
						break;
					case 3: 
						imagepng($newImg, $resized); 
						break;
					default: 
						return '';
				}
				return $src.'/'.$rzname;
			}
			else
			{			
				$imgInfo = getimagesize($src.'/'.$image);
				$width = $imgInfo[0];
				$height = $imgInfo[1];
				if (!$max_width && !$max_height) 
				{
					$max_width = $width;
					$max_height = $height;
				} 
				else
				{
					if (!$max_width) $max_width = 1000;
					if (!$max_height) $max_height = 1000;
				}
				$x_ratio = $max_width / $width;
				$y_ratio = $max_height / $height;
				if (($width <= $max_width) && ($height <= $max_height)) 
				{
					$tn_width = $width;
					$tn_height = $height;
				} 
				else if (($x_ratio * $height) < $max_height) 
				{
					$tn_height = ceil($x_ratio * $height);
					$tn_width = $max_width;
				} 
				else 
				{
					$tn_width = ceil($y_ratio * $width);
					$tn_height = $max_height;
				}
	
				$rzname = $resize_name.$image; // get the file extension
	
				$resized = $src.'/'.$rzname;
	
				switch ($imgInfo[2]) 
				{
					case 1: 
						$im = imagecreatefromgif($src.'/'.$image); 
						break;
					case 2: 
						$im = imagecreatefromjpeg($src.'/'.$image);  
						break;
					case 3: 
						$im = imagecreatefrompng($src.'/'.$image); 
						break;
					default: 
						return '';
				}
	
				$newImg = imagecreatetruecolor($tn_width, $tn_height);
	
				/* Check if this image is PNG or GIF, then set if Transparent*/
				if	(($imgInfo[2] == 1) || ($imgInfo[2] == 3))
				{
					imagealphablending($newImg, false);
					imagesavealpha($newImg, true);
					$transparent = imagecolorallocatealpha($newImg, 255, 255, 255, 127);
					imagefilledrectangle($newImg, 0, 0, $tn_width, $tn_height, $transparent);
				}
				imagecopyresampled($newImg, $im, 0, 0, 0, 0, $tn_width, $tn_height, $imgInfo[0], $imgInfo[1]);
	
				//Generate the file, and rename it to $newfilename
				switch ($imgInfo[2]) 
				{
					case 1: 
						imagegif($newImg, $resized); 
						break;
					case 2: 
						imagejpeg($newImg, $resized, 90);  
						break;
					case 3: 
						imagepng($newImg, $resized); 
						break;
					default: 
						return '';  						
				}
				return $src.'/'.$rzname;
			}
		}
	}
}