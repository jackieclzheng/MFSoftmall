<?php
/**
* 2007-2014 PrestaShop
*
* Custom html Home hook
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

if (!defined('_PS_VERSION_'))
	exit;
include_once(_PS_MODULE_DIR_.'mfgptorderhtmlhome/Mfhtmlhome.php');	
class MfGptorderhtmlHome extends Module
{
	private $_html = '';
	private $_postErrors = array();

	public function __construct()
	{
		$this->name = 'mfgptorderhtmlhome';
		$this->tab = 'front_office_features';
		$this->version = '1.1';
		$this->author = 'Joommasters';
		$this->bootstrap = true;
		$this->need_instance = 0;
		parent::__construct();
		$this->displayName = $this->l('Mf Custom Html Home.');
		$this->description = $this->l('Enter html codes and show them in Home position of your theme.');
		$this->ps_versions_compliancy = array('min' => '1.6', 'max' => _PS_VERSION_);
	}

	public function install()
	{
		if (parent::install() && $this->registerHook('displayHome')) 
		{								
			$res = $this->createTables();
			$res  &= $this->installFixtures();
			return $res;
		}
		return false;			
	}
	
	
	public function uninstall()
	{
		/* Deletes Module */
		if (parent::uninstall() && $this->deleteTables())
			return true;		
		return false;
	}
	/**
	 * Creates tables
	 */
	protected function createTables()
	{
		/* Slides */
		$res = (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'mfhtml_home` (
				`html_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_shop` int(10) unsigned NOT NULL,				
				PRIMARY KEY (`html_id`, `id_shop`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');
		
		$res = (bool)Db::getInstance()->execute('
			CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'mfhtml_home_lang` (
				`html_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
				`id_lang` int(10) unsigned NOT NULL,				
			  	`html` text NOT NULL,
				PRIMARY KEY (`html_id`, `id_lang`)
			) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=UTF8;
		');		

		return $res;
	}
	
	/**
	 * deletes tables
	 */
	protected function deleteTables()
	{
		$res = Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'mfhtml_home`;');
		$res &= Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'mfhtml_home_lang`;');
		return $res;
	}
	public function getContent()
	{
		$html_id = $this->getHtmlID();		
		$html = '';		 
		if (Tools::isSubmit('savehtmlhome'))
		{	
			if ($html_id) 
				$info = new MfHtmlHome((int)$html_id);
			else 							
				$info = new MfHtmlHome();
				
			$info->id_shop = $this->context->shop->id;
			
			$languages = Language::getLanguages(false);
			foreach ($languages as $language)
				$info->html[$language['id_lang']] = Tools::getValue('html_'.$language['id_lang']);				
			
			if ($info->validateFields(false))
			{
				$info->save();
				$this->_clearCache('mfcustomhtmlhome.tpl');
			}
			else
				$html .= '<div class="conf error">'.$this->l('An error occurred while attempting to save.').'</div>';			
		}
		$helper = $this->initForm();
		foreach (Language::getLanguages(false) as $lang)
			if ($html_id)
			{
				$info = new MfHtmlHome((int)$html_id);
				$helper->fields_value['html'][(int)$lang['id_lang']] = $info->html[(int)$lang['id_lang']];
			}
			else
				$helper->fields_value['html'][(int)$lang['id_lang']] = Tools::getValue('html_'.(int)$lang['id_lang'], '');		
		return $html.$helper->generateForm($this->fields_form);
	}
	
	
	public function initForm()
	{
		$default_lang = (int)Configuration::get('PS_LANG_DEFAULT');
		$this->fields_form[0]['form'] = array(
			'tinymce' => true,
			'legend' => array(
				'title' => $this->l('custom Html Home block'),
			),
			'input' => array(
				array(
					'type' => 'textarea',
					'label' => $this->l('Text'),
					'lang' => true,
					'name' => 'html',
					'cols' => 40,
					'rows' => 10,
					'class' => 'rte',
					'autoload_rte' => true,

				)
			),
			'submit' => array(
				'title' => $this->l('Save'),
			)
		);

		$helper = new HelperForm();
		$helper->module = $this;
		$helper->name_controller = 'mfcustomhtmlhome';
		$helper->identifier = $this->identifier;
		$helper->token = Tools::getAdminTokenLite('AdminModules');
		foreach (Language::getLanguages(false) as $lang)
			$helper->languages[] = array(
				'id_lang' => $lang['id_lang'],
				'iso_code' => $lang['iso_code'],
				'name' => $lang['name'],
				'is_default' => ($default_lang == $lang['id_lang'] ? 1 : 0)
			);

		$helper->currentIndex = AdminController::$currentIndex.'&configure='.$this->name;
		$helper->default_form_language = $default_lang;
		$helper->allow_employee_form_lang = $default_lang;
		$helper->toolbar_scroll = true;
		$helper->title = $this->displayName;
		$helper->submit_action = 'savehtmlhome';
		$helper->toolbar_btn = array(
			'save' =>
				array(
					'desc' => $this->l('Save'),
					'href' => AdminController::$currentIndex.'&configure='.$this->name.'&save'.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules'),
				)
		);
		
		return $helper;		
	}
	public function getHtmlID() 
	{
		$this->context = Context::getContext();
		$id_shop = $this->context->shop->id;
		$id_lang = $this->context->language->id;
		
		$sql = 'SELECT hs.`html_id` as html_id
			FROM '._DB_PREFIX_.'mfhtml_home hs
			LEFT JOIN '._DB_PREFIX_.'mfhtml_home_lang hsl ON (hs.html_id = hsl.html_id)
			WHERE (id_shop = '.(int)$id_shop.')
			AND hsl.id_lang = '.(int)$id_lang;
		
		return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue($sql);
	}
	public function hookGptOrder() 
	{
		$this->context = Context::getContext();
		$id_shop = $this->context->shop->id;
		$id_lang = $this->context->language->id;
		
		// // 获取Context和Link对象
		// $context = Context::getContext();
		// $link = $context->link;

		// // 生成支付页面的URL
		// $aliPayUrl = $link->getModuleLink('tinlike', 'paymentorder', array(
		// 	'orderAmount' => $orderAmountFloat,
		// 	'productId' => $productId,
		// 	'quantity' => $quantity
		// ), true); // true表示使用SSL，如果您的网站支持的话

		// // 现在您可以将$aliPayUrl传递给前端

		
		
		// $languageId = $context->language->id;
		// // 获取完整的店铺URL，包括协议和域名
		// $shopUrl = $context->shop->getBaseURL();

		// 获取Link对象
		$link = Context::getContext()->link;

		// 使用Link对象获取店铺的主页URL
		$shopUrl = $link->getPageLink('index', true);

		// var_dump($shopUrl);
		// die;

		$sql = 'SELECT hsl.`html`
			FROM '._DB_PREFIX_.'mfhtml_home hs
			LEFT JOIN '._DB_PREFIX_.'mfhtml_home_lang hsl ON (hs.html_id = hsl.html_id)
			WHERE (id_shop = '.(int)$id_shop.') AND id_lang = '. (int)$id_lang;	
		// var_dump("order module sql");
		// var_dump($sql);
		// die;	
		$html = Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue($sql);		
		
		// var_dump($html);

		// $products = array(1, 2, 3, 4);

		$products = Product::getProducts($id_lang, 0, 11, 'id_product', 'ASC', $id_category=false, true);


		// $product = new Product($idProduct, true, $this->context->language->id);


		// $product_stock = StockAvailable::getQuantityAvailableByProduct($id_product);
		// var_dump($products);
		// die;

		foreach($products as &$product){

			// $product['availability'] = '充足';
			$product['product_stock'] = StockAvailable::getQuantityAvailableByProduct($product["id_product"]);
			// $product['available_for_order'] = '33';

			// var_dump($product);
			// var_dump($products[0]);
			// var_dump($product['available_for_order']);
			// var_dump($products[0]['available_for_order']);

		}

		// var_dump("product stock");
		// var_dump($products);
		// die;

		// var_dump($products[0]);

		// var_dump($products);

		// die;


		// $products = $this->getProducts($this->context->language->id, 0, 10, 'name', 'ASC', $id_category, true);
		// public static function getProducts($id_lang, $start, $limit, $order_by, $order_way, $id_category = false,
		// $only_active = false, Context $context = null)

		// var_dump($products[0]['available_for_order']);
		// var_dump($products);
		// die;


		// $products = array(
		// 	array(
		// 		'name' => 'ChatGPT个人独享[自动发货] - 封号包补 - 人工注册 - 质保60天 - 5刀余额',
		// 		'price' => '￥39.9',
		// 		'availability' => '充足',
		// 		'id_product' => '10',
		// 		// 'unitPrice' => '10',
		// 		'id_combination' => '135'
		// 	),
		// 	array(
		// 		'name' => 'ChatGPT个人独享[自动发货] - 封号包补 - 人工注册 - 质保15天 - 5刀余额',
		// 		'price' => '￥35.9',
		// 		'availability' => '充足',
		// 		'id_product' => '15',
		// 		// 'unitPrice' => '10',
		// 		'id_combination' => '105'
		// 	),
		// 	array(
		// 		'name' => 'ChatGPT个人独享[自动发货] - 5刀余额 - 无质保 - 适合老手拍 - 无售后',
		// 		'price' => '￥19.9',
		// 		'availability' => '充足',
		// 		'id_product' => '12',
		// 		// 'unitPrice' => '10',
		// 		'id_combination' => '103'
		// 	),
		// 	array(
		// 		'name' => 'ChatGPT企业号[自动发货] - 封号包补 - 人工注册 - 质保60天 - 2500刀余额',
		// 		'price' => '￥7500',
		// 		'availability' => '充足',
		// 		'id_product' => '14',
		// 		// 'unitPrice' => '2500',
		// 		'id_combination' => '104'
		// 	),
		// 	// 添加其他产品信息...
		// );

		// var_dump($products);
		// die;

		
		// 将变量传递到模板
		$this->context->smarty->assign('products', $products);

		// $products['availability'] = '充足';

		// var_dump("gpt order");
		// var_dump($products);
		// die;

		// $controllerLink = "module/tinlike/paylink";
		// $controllerLink = $link->getModuleLink('tinlike', 'validation');
		// $controllerLink = "module/tinlike/validation";
		// $paymentLink = "module/tinlike/paymentorder";
		// $paymentLink = "module/tinlike/validation";
		// $alipaymentLink = "module/tinlike/validation";
		// $wxpaymentLink = "module/tinlike/wxpay";
		// 'http://mamppro.com/en/module/tinlike/paylink',

		// 首先，确保您已经获取到了 Context 对象，通常在模块或控制器的上下文中已经有了
        $context = Context::getContext();

        // 获取 Link 对象
        $link = $context->link;

		$controllerLink = $link->getModuleLink('tinlike', 'paylink');
		// $alipaymentLink = $link->getModuleLink('tinlike', 'paymentorder');
		// $wxpaymentLink = $link->getModuleLink('tinlike', 'paymentorder');
		$defaultPaymentLink = $link->getModuleLink('tinlike', 'paymentorder');



		// $alipaymentLink = "module/tinlike/validation";
		// $wxpaymentLink = "module/tinlike/wxpay";
		
		// 生成要跳转的 URL
        // $redirectUrl = $link->getModuleLink('tinlike', 'wxpay', array(
        //     // 'productId' => $productId,
		// 	'productId' => $id_product,
        //     // 'quantity' => $quantity,
		// 	'quantity' => $cart_quantity
        // ));

		$this->smarty->assign(array(			
			'products' => $products,
			'html_home' => $html,
			// 'products' => $products
			'shopUrl' => $shopUrl,
			// 'languageId' => $languageId
			'languageCode' => $id_lang,
			'controllerLink' => $controllerLink,
			// 'paymentLink' => $paymentLink
			// 'alipaymentLink' => $alipaymentLink,
			// 'wxpaymentLink' => $wxpaymentLink
			'defaultPaymentLink' => $defaultPaymentLink
		));

		// // 获取当前上下文
		// $context = Context::getContext();

		// // 获取当前语言ID
		// $languageId = $context->language->id;

		// // 获取完整的店铺URL，包括协议和域名
		// $shopUrl = $context->shop->getBaseURL();

		// // 传递变量到Smarty
		// $this->context->smarty->assign(array(
		// 	'shopUrl' => $shopUrl,
		// 	'languageId' => $languageId,
		// ));
		
		// var_dump("order module before return");

		// var_dump(__FILE__);
		// var_dump($this->display(__FILE__, 'mfgptorderhtmlhome.tpl'));
		
		return $this->display(__FILE__, 'mfgptorderhtmlhome.tpl');
	}	
	
	public function installFixtures()
	{
		$return = true;
		$html_demo = '<div class="home_center">
					<h3>Welcome to super auto</h3>
					<p class="descripion">Pellentesque cursus, tortor eget vehicula tristique, risus diam ultrices ante, semper dignissim lectus turpis vel purus. Sed leo dui, ultrices non nibh eget, cursus eleifend turpis.</p>
					<div class="row">
					<div class="col-md-3 col-lg-3 col-sm-6 home_detail">
					<div class="hexagon hexagon1">
					<div class="hexagon-in1">
					<div class="hexagon-in2 hexagon_img1">
					<p>anh 1</p>
					</div>
					</div>
					</div>
					<a title="" href="#">Sedans</a>
					<p class="detail">Duis porttitor, tortor vel posuere laoreet,nulla molestie felis, sed blandit leo.</p>
					<div class="button btn-default"><a title="" href="#">View More</a></div>
					</div>
					<div class="col-md-3 col-lg-3 col-sm-6 home_detail">
					<div class="hexagon hexagon1">
					<div class="hexagon-in1">
					<div class="hexagon-in2 hexagon_img2">
					<p>anh 2</p>
					</div>
					</div>
					</div>
					<a title="" href="#">Sport Cars</a>
					<p class="detail">Duis porttitor, tortor vel posuere laoreet,nulla molestie felis, sed blandit leo.</p>
					<div class="button btn-default"><a title="" href="#">View More</a></div>
					</div>
					<div class="col-md-3 col-lg-3 col-sm-6 home_detail">
					<div class="hexagon hexagon1">
					<div class="hexagon-in1">
					<div class="hexagon-in2 hexagon_img3">
					<p>anh 3</p>
					</div>
					</div>
					</div>
					<a title="" href="#">Pickup & SUVs</a>
					<p class="detail">Duis porttitor, tortor vel posuere laoreet,nulla molestie felis, sed blandit leo.</p>
					<div class="button btn-default"><a title="" href="#">View More</a></div>
					</div>
					<div class="col-md-3 col-lg-3 col-sm-6 home_detail">
					<div class="hexagon hexagon1">
					<div class="hexagon-in1">
					<div class="hexagon-in2 hexagon_img4">
					<p>anh 3</p>
					</div>
					</div>
					</div>
					<a title="" href="#">Vans & Trucks</a>
					<p class="detail">Duis porttitor, tortor vel posuere laoreet,nulla molestie felis, sed blandit leo.</p>
					<div class="button btn-default"><a title="" href="#">View More</a></div>
					</div>
					</div>
					</div>';
		$info = new MfHtmlHome();
		foreach (Language::getLanguages(false) as $lang)
			$info->html[$lang['id_lang']] = $html_demo;
		$info->id_shop = $this->context->shop->id;
		$return &= $info->save();

		return $return;
	}	
}
