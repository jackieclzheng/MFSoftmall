<?php
 
include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');
// require 'aop/AopCertClient.php';
// require 'aop/request/AlipayTradePagePayRequest.php';

class TinlikePaymentOrderModuleFrontController extends ModuleFrontController
{
	// public function __construct() {
    //     $this->name = 'tinlikepaymentorder';
    //     // $this->tab = 'front_office_features';
    //     // $this->version = '1.0.0';
    //     // $this->author = 'MyName';
    //     // $this->need_instance = 0;
    //     // $this->ps_versions_compliancy = array('min' => '1.6', 'max' => _PS_VERSION_);
    //     // $this->bootstrap = true;

    //     // parent::__construct();

    //     // $this->displayName = $this->l('My Custom Module');
    //     // $this->description = $this->l('Description of my custom module.');

    //     // $this->confirmUninstall = $this->l('Are you sure you want to uninstall?');
    // }
	
	/**
	 * @see FrontController::postProcess()
	 */
	public function postProcess()
	{
		
		// Inside your postProcess method
		// $orderAmountFromUrl = Tools::getValue('orderAmount');
		
		// 验证必要参数
		// if (empty($cart_quantity) || empty($id_product) ||
		// empty($payment_method)) {
		// 	PrestaShopLogger::addLog('Missing required parameters in payment order', 3);
		// 	Tools::redirect('index.php?controller=order&step=1');
		// }

		// // 验证邮箱格式（guest用户必需）
		// if (!$this->context->customer->isLogged(true) && (empty($emailAddress) || !Validate::isEmail($emailAddress))) {
		// 	PrestaShopLogger::addLog('Invalid or missing email for guest checkout', 3);
		// 	Tools::redirect('index.php?controller=order&step=1');
		// }
		
		$cart_quantity = Tools::getValue('quantity');
		$id_product = Tools::getValue('productId');
		$payment_method = Tools::getValue('paymentMethod');
		$emailAddress = Tools::getValue('emailAddress');

		if (empty($cart_quantity) || empty($id_product) ||
		empty($payment_method)) {
			PrestaShopLogger::addLog('Missing required parameters in payment order', 3);
			Tools::redirect('index.php?controller=order&step=1');
		}

		// 验证邮箱格式（guest用户必需）
		if (!$this->context->customer->isLogged(true) && (empty($emailAddress) || !Validate::isEmail($emailAddress))) {
			PrestaShopLogger::addLog('Invalid or missing email for guest checkout', 3);
			Tools::redirect('index.php?controller=order&step=1');
		}
		// Guest 客户处理 - 基于邮箱
		$id_customer = 0; // Guest 用户默认为 0
		$guestEmail = $emailAddress;
		$secure_key = $this->generateGuestSecureKey($guestEmail);
	  
		if (isset($this->context->cookie->id_customer) &&
		$this->context->cookie->id_customer > 0) {
			$id_customer = (int)$this->context->cookie->id_customer;
			$secure_key = $this->context->customer->secure_key;
		}
	  
		var_dump("id_customer (guest support)");
		var_dump($id_customer);
		var_dump("secure_key");
		var_dump($secure_key);
		var_dump("payment_method");
		var_dump($payment_method);
		var_dump("emailAddress before post");
		var_dump($emailAddress);
		var_dump($id_product);
		// die;

		// $product = ProductController::getProductInfoById($id_product);

		// 改为

		

		$productController = new ProductController();
		$product = $productController->getProductInfoById($id_product);


		var_dump("product controller");
		// var_dump($productController);
		var_dump("product");
		// var_dump($product);

		$price = $product["price"];
		var_dump("price");
		var_dump($price);
		$formatPrice = round($price, 2);
		$orderAmountFromUrl = $cart_quantity * $formatPrice;

		$db = Db::getInstance();
		$maxCartIdInOrders = $db->getValue('SELECT MAX(id_cart) FROM ' . _DB_PREFIX_ . 'orders');

		// 如果找到了最大的购物车 ID，则设置新的购物车 ID 为最大值加 1
		if ($maxCartIdInOrders) {
			$newCartId = $maxCartIdInOrders + 1;
		} else {
			// 如果订单表中没有记录，则从 1 开始
			$newCartId = 1;
		}

		// 创建新的购物车对象
		$cart = new Cart();
		$cart->id = $newCartId;

		// if (!$this->context->customer->isLogged(true)) {
		// 	if  (!(int)Configuration::get('PS_GUEST_CHECKOUT_ENABLED'))
		// 		 Tools::redirect('index.php?controller=authentication&back=my-account');
		// }

		// 检查用户登录状态和guest模式
		if (!$this->context->customer->isLogged(true)) {
			// 如果guest结账功能被禁用，强制跳转到登录页面
			if (!(int)Configuration::get('PS_GUEST_CHECKOUT_ENABLED')) {
				Tools::redirect('index.php?controller=authentication&bac
		k=my-account');
			}
			// 如果guest结账启用但没有提供email，跳转到登录页面  
			if (empty($emailAddress) ||
		!Validate::isEmail($emailAddress)) {
				Tools::redirect('index.php?controller=authentication&bac
		k=my-account');
			}
			// 有效的guest用户（有email），可以继续
		}

		// var_dump("cart object");
		// var_dump($cart);
		// PrestaShopLogger::addLog('debug payment order context cart: ' . $this->context->cart->id, 1);
		// PrestaShopLogger::addLog('debug payment order context cart: ' . $this->context->cart->id_cart, 1);
		// $cart = $this->context->cart;
		// PrestaShopLogger::addLog('debug payment order cart: ' . $cart->id, 1);
		var_dump("cart id");
		var_dump($cart->id);
		// $cart->id = 1; 
		// die;
		// if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active){
		// 	// die("cart id customer 0");
		// 	// Tools::redirect('index.php?controller=order&step=1');
		// 	Tools::redirect('index.php?controller=authentication&back=my-account');
		// }
		// die;
			// Tools::redirect('index.php?controller=order&step=1');

		// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
		// $authorized = false;
		// foreach (Module::getPaymentModules() as $module)
		// 	if ($module['name'] == 'tinlike')
		// 	{
		// 		$authorized = true;
		// 		break;
		// 	}
		// if (!$authorized)
		// 	die($this->module->l('This payment method is not available.', 'validation'));
			
		// $customer = new Customer($cart->id_customer);
		
		// if (!Validate::isLoadedObject($customer)){
		// 	// die("customer not loaded");
		// 	// Tools::redirect('index.php?controller=order&step=1');
		// 	Tools::redirect('index.php?controller=authentication&back=my-account');
		// }
			// Tools::redirect('index.php?controller=order&step=1');	
			
		$currency = $this->context->currency;
		// $total = (float)$cart->getOrderTotal(true, Cart::BOTH);
		$total = $orderAmountFromUrl;
		var_dump("total");
		var_dump($total);
		// die;
		
		// $status = Configuration::get('PS_OS_ERROR');

		// $status = Configuration::get('PS_OS_PAYMENT');
		$status = Configuration::get('PS_OS_PREPARATION');
		
		var_dump("order status init");
		var_dump($status);
		
		// die;


		var_dump("status");
		var_dump($status);

		
		// $alipay_config = array(
		// 	'service' => $this->module->service,
		// 	'partner' => $this->module->partner,
		// 	'key' => $this->module->key,
		// );
		
		// $alipay = new Alipay($alipay_config);
		// $verify_result = $alipay->verifyReturn();

		// if($verify_result)
		// {
        //     $status = Configuration::get('PS_OS_PAYMENT');
		// }

		var_dump("validate order");
		// die;

		// $this->module->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key);
		
		// PrestaShopLogger::addLog('debug payment validate order cart post process: ' . $cart, 1);
		// PrestaShopLogger::addLog('debug payment validate order cart post process: ' . $cart->id_customer, 1);
		// PrestaShopLogger::addLog('debug payment validate order post process: ' . $customer->secure_key, 1);

		// $this->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key, NULL, $cart_quantity, $id_product);
		// $orderNumber = $this->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key, NULL, $cart_quantity, $id_product);

		// $orderNumber = $this->validateOrder($cart->id, $status, $total,  $payment_method, NULL, array(), (int)$currency->id, false, $customer->secure_key, NULL, $cart_quantity, $id_product, $emailAddress);
		$orderNumber = $this->validateOrder($cart->id, $status, $total,  $payment_method, NULL, array(), (int)$currency->id, false, $secure_key, NULL, $cart_quantity, $id_product, $emailAddress);
		
		var_dump("order reference");
		var_dump($orderNumber);
		// die;
		var_dump("validation end1");
		// die;
		
		// $cart->id = "20240115";
		// var_dump("cart id");
		// var_dump($cart->id);
		// die;

		// Tools::redirect('index.php?controller=order-confirmation&id_cart='.$cart->id.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key);
		
		// 首先，确保您已经获取到了 Context 对象，通常在模块或控制器的上下文中已经有了
        $context = Context::getContext();

        // 获取 Link 对象
        $link = $context->link;

		session_start(); // 开始会话

		// 存储数据
		$_SESSION['order_number'] = $orderNumber;

		// 读取数据
		$orderNumber = isset($_SESSION['order_number']) ? $_SESSION['order_number'] : null;
		$moduleName = $this->module->name; 
		$notifyUrl = $link->getModuleLink($moduleName, "notifyorder");
		// 生成要跳转的 URL
        // $redirectUrl = $link->getModuleLink('tinlike', 'wxpay', array(
        //     // 'productId' => $productId,
		// 	'productId' => $id_product,
        //     // 'quantity' => $quantity,
		// 	'quantity' => $cart_quantity
        // ));
		$redirectWxUrl = $link->getModuleLink('tinlike', 'wxpay', array(
            // 'productId' => $productId,
			'productId' => $id_product,
            // 'quantity' => $quantity,
			'quantity' => $cart_quantity,
			'orderNumber' => $orderNumber,
			'emailAddress' => $emailAddress
        ));
		$redirectAliUrl = $link->getModuleLink('tinlike', 'validation', array(
            // 'productId' => $productId,
			'productId' => $id_product,
            // 'quantity' => $quantity,
			'quantity' => $cart_quantity,
			'orderNumber' => $orderNumber
        ));
		// var_dump($redirectUrl);
		// die;

        // 跳转到生成的 URL
		// $redirectUrl = "http://mamppro.com/en/module/tinlike/wxpay?productId=$id_product&quantity=$cart_quantity";
        // Tools::redirect($redirectUrl);
		if ($payment_method == "wxpay"){
			Tools::redirect($redirectWxUrl);
			// Tools::redirect($notifyUrl);
		}
		if ($payment_method == "alipay"){
			Tools::redirect($redirectAliUrl);
		}
		// Tools::redirect("http://mamppro.com/en/module/tinlike/wxpay?productId=12&quantity=1");
		// Tools::redirect('index.php?controller=order-confirmation&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key);
		// Tools::redirect('index.php?controller=history');
		// Tools::redirect('index.php?controller=history');
		// index.php?controller=history

		// var_dump("validation end2");
		// die;

	}

	public function validateOrder($id_cart, $id_order_state, $amount_paid, $payment_method = 'Unknown',
		$message = null, $extra_vars = array(), $currency_special = null, $dont_touch_amount = false,
		$secure_key = false, Shop $shop = null, $cart_quantity, $id_product, $emailAddress)
	{

		PrestaShopLogger::addLog('debug payment validate order: ' . $secure_key, 1);
		var_dump("amount_paid");
		var_dump($amount_paid);
		// die;

		var_dump("validate order function");
		// die;

		// $id_cart = 1;
		
		// if (self::DEBUG_MODE)
		// 	PrestaShopLogger::addLog('PaymentModule::validateOrder - Function called', 1, null, 'Cart', (int)$id_cart, true);

		if (!isset($this->context))
			$this->context = Context::getContext();

		var_dump("validate order function0");
		var_dump($this->context);
		var_dump("this context id lang");
		// var_dump($this->context->cart->id_lang);
		var_dump($this->context->language->id);
		// die;

		// $this->context->cart = new Cart($id_cart);
		// $this->context->customer = new Customer($this->context->cart->id_customer);
		// The tax cart is loaded before the customer so re-cache the tax calculation method
		// $this->context->cart->setTaxCalculationMethod();

		var_dump("validate order function01");

		// $this->context->language = new Language($this->context->cart->id_lang);
		var_dump("validate order function02");

		$host = $_SERVER['HTTP_HOST'];
		$db = Db::getInstance();
		$sql = 'SELECT id_shop FROM ' . _DB_PREFIX_ . 'shop_url WHERE domain = "' . pSQL($host) . '"';
		$shop_id = $db->getValue($sql);

		if ($shop_id) {
			$shop = new Shop($shop_id);
			// Context::getContext()->shop = $shop;
			$this->context->shop = $shop;
		}

		// if ($shop_id) {
		// 	$shop = new Shop($shop_id);
		// 	Context::getContext()->shop = $shop;
		// }
		
		// $this->context->shop = ($shop ? $shop : new Shop($this->context->cart->id_shop));
		var_dump($this->context->shop);
		// die;
		// $this->context->shop = ($shop ? $shop : new Shop($this->context->cart->id_shop));
		var_dump("validate order function03");
		ShopUrl::resetMainDomainCache();
		var_dump("validate order function04");
		$id_currency = $currency_special ? (int)$currency_special : (int)$this->context->cart->id_currency;
		var_dump("validate order function05");
		$this->context->currency = new Currency($id_currency, null, $this->context->shop->id);
		var_dump("validate order function06");
		if (Configuration::get('PS_TAX_ADDRESS_TYPE') == 'id_address_delivery')
			$context_country = $this->context->country;

		var_dump("validate order function07");
		$order_status = new OrderState((int)$id_order_state, (int)$this->context->language->id);

		var_dump("validate order function08");

		if (!Validate::isLoadedObject($order_status))
		{
			PrestaShopLogger::addLog('PaymentModule::validateOrder - Order Status cannot be loaded', 3, null, 'Cart', (int)$id_cart, true);
			throw new PrestaShopException('Can\'t load Order status');
		}

		var_dump("validate order function09");

		$this->active = 1;

		if (!$this->active)
		{
			var_dump("validate order function091");
			// $id_cart = 1;
			PrestaShopLogger::addLog('PaymentModule::validateOrder - Module is not active', 3, null, 'Cart', (int)$id_cart, true);
			die(Tools::displayError());
		}

		var_dump("validate order function10");

		var_dump($secure_key);


		// Does order already exists ?
		// if (Validate::isLoadedObject($this->context->cart) && $this->context->cart->OrderExists() == false)
		// {
			// if ($secure_key !== false && $secure_key != $this->context->cart->secure_key)
		if ($secure_key == false)
		{
			PrestaShopLogger::addLog('PaymentModule::validateOrder - Secure key does not match', 3, null, 'Cart', (int)$id_cart, true);
			die(Tools::displayError());
		}

		// For each package, generate an order
		$delivery_option_list = $this->context->cart->getDeliveryOptionList();
		$package_list = $this->context->cart->getPackageList();
		$cart_delivery_option = $this->context->cart->getDeliveryOption();

		// If some delivery options are not defined, or not valid, use the first valid option
		foreach ($delivery_option_list as $id_address => $package)
			if (!isset($cart_delivery_option[$id_address]) || !array_key_exists($cart_delivery_option[$id_address], $package))
				foreach ($package as $key => $val)
				{
					$cart_delivery_option[$id_address] = $key;
					break;
				}

		$order_list = array();
		$order_detail_list = array();

		do
		$reference = Order::generateReference();
		while (Order::getByReference($reference)->count());

		var_dump("reference");
		var_dump($reference);
		// die;

		$this->currentOrderReference = $reference;

		var_dump("this->currentOrderReference");
		var_dump($this->currentOrderReference);
		// die; 

		$order_creation_failed = false;
		$cart_total_paid = (float)Tools::ps_round((float)$this->context->cart->getOrderTotal(true, Cart::BOTH), 2);

		foreach ($cart_delivery_option as $id_address => $key_carriers)
			foreach ($delivery_option_list[$id_address][$key_carriers]['carrier_list'] as $id_carrier => $data)
				foreach ($data['package_list'] as $id_package)
				{
					// Rewrite the id_warehouse
					$package_list[$id_address][$id_package]['id_warehouse'] = (int)$this->context->cart->getPackageIdWarehouse($package_list[$id_address][$id_package], (int)$id_carrier);
					$package_list[$id_address][$id_package]['id_carrier'] = $id_carrier;
				}
		// Make sure CartRule caches are empty
		// CartRule::cleanCache();
		// $cart_rules = $this->context->cart->getCartRules();
		// foreach ($cart_rules as $cart_rule)
		// {
		// 	if (($rule = new CartRule((int)$cart_rule['obj']->id)) && Validate::isLoadedObject($rule))
		// 	{
		// 		if ($error = $rule->checkValidity($this->context, true, true))
		// 		{
		// 			$this->context->cart->removeCartRule((int)$rule->id);
		// 			if (isset($this->context->cookie) && isset($this->context->cookie->id_customer) && $this->context->cookie->id_customer && !empty($rule->code))
		// 			{
		// 				if (Configuration::get('PS_ORDER_PROCESS_TYPE') == 1)
		// 					Tools::redirect('index.php?controller=order-opc&submitAddDiscount=1&discount_name='.urlencode($rule->code));
		// 				Tools::redirect('index.php?controller=order&submitAddDiscount=1&discount_name='.urlencode($rule->code));
		// 			}
		// 			else
		// 			{
		// 				$rule_name = isset($rule->name[(int)$this->context->cart->id_lang]) ? $rule->name[(int)$this->context->cart->id_lang] : $rule->code;
		// 				$error = Tools::displayError(sprintf('CartRule ID %1s (%2s) used in this cart is not valid and has been withdrawn from cart', (int)$rule->id, $rule_name));
		// 				PrestaShopLogger::addLog($error, 3, '0000002', 'Cart', (int)$this->context->cart->id);
		// 			}
		// 		}
		// 	}
		// }

		$order = new Order();
		// 假设你已经有了产品列表、用户ID、发票地址、送货地址等信息
		// 以下为示例值，你需要根据实际情况替换这些值
		$product_list = []; // 你的产品列表数组
		// $id_customer = 1; // 客户ID
		// $id_customer = (int)$this->context->customer->id;

		
		// 确保这段代码在PrestaShop的上下文中运行
		// if (isset($this->context->cookie->id_customer)) {
		// 	$customerId = (int)$this->context->cookie->id_customer;
		// 	// 现在您有了客户ID
		// 	echo "Customer ID: " . $customerId;
		// } else {
		// 	echo "No customer logged in";
		// }

		// if (isset($this->context->cookie->id_customer)) {
		// 	$id_customer = (int)$this->context->cookie->id_customer;
		// 	// 现在您有了客户ID
		// 	// echo "Customer ID: " . $id_customer;
		// } 
		// else {
		// 	echo "No customer logged in";
		// }

		var_dump("id_customer");
		// var_dump($customerId);
		var_dump($id_customer);
		// die;

		// $id_customer = 2; // 客户ID
		// $id_address_invoice = 1; // 发票地址ID
		// $id_address_delivery = 1; // 送货地址ID
		// $id_currency = 1; // 货币ID
		// $id_lang = $context->language->id ?: Configuration::get('PS_LANG_DEFAULT');
		// $id_lang = $this->context->language->id;
		// $id_lang = 1; // 语言ID
		// var_dump($id_lang);
		// die;

		// Guest用户地址处理
		if ($id_customer == 0) {
			// 为guest用户获取或创建默认地址
			$id_address_invoice =
		(int)Configuration::get('PS_GUEST_CHECKOUT_ADDRESS') ?: 1;
			$id_address_delivery =
		(int)Configuration::get('PS_GUEST_CHECKOUT_ADDRESS') ?: 1;
		} else {
			// 已登录用户使用其默认地址
			$customer = new Customer($id_customer);
			$id_address_invoice = $customer->id_address_invoice ?: 1;
			$id_address_delivery = $customer->id_address_delivery ?: 1;
		}
		$id_currency = 1; // 货币ID
		$id_lang = $this->context->language->id;



		// var_dump("payment order context");

		
		// $id_shop = 1; // 商店ID
		$id_shop_group = 1; // 商店组ID
		// $secure_key = 'some_secure_key'; // 安全密钥
		// $payment_method = 'Some Payment Method'; // 支付方式
		// $amount_paid = 100.00; // 支付金额
		
		$id_carrier = 0;

		$order->product_list = $product_list;

		// 其他代码...
		// 以下是设置订单对象属性的代码，替换为实际的值
		$order->id_customer = (int)$id_customer;
		$order->id_address_invoice = (int)$id_address_invoice;
		$order->id_address_delivery = (int)$id_address_delivery;
		$order->id_currency = $id_currency;
		$order->id_lang = (int)$id_lang;
		// $order->id_shop = (int)$id_shop;

		// $db = Db::getInstance();

		// 查询订单表中最大的购物车 ID
		$maxCartIdInOrders = $db->getValue('SELECT MAX(id_cart) FROM ' . _DB_PREFIX_ . 'orders');

		// if(!$maxCartIdInOrders){

		// 	$this->context->cart->updateQty($this->qty, $this->id_product, $this->id_product_attribute, $this->customization_id, Tools::getValue('op', 'up'), $this->id_address_delivery);
		// }

		// 如果找到了最大的购物车 ID，则设置新的购物车 ID 为最大值加 1
		if ($maxCartIdInOrders) {
			$newCartId = $maxCartIdInOrders + 1;
		} else {
			// 如果订单表中没有记录，则从 1 开始
			$newCartId = 1;

			// $this->qty = 1;
			// $this->id_product = 10;
			// $this->id_product_attribute = 142;
			// $this->customization_id = 1;
			// $this->id_address_delivery = 1; 

			// // $id_cart = 173;
			// $id_cart = 1;
			// $cart = new Cart($id_cart);
			// $this->cart = $cart; 

			// $cart->id_currency = 1; 
			
			// var_dump("cart add");
			// // Cart::add();
			// $cart->add();
			// var_dump("cart add end");

			// var_dump("cart update qyt");
			// // Cart::updateQty($this->qty, $this->id_product, $this->id_product_attribute, $this->customization_id, Tools::getValue('op', 'up'), $this->id_address_delivery);
			// var_dump("cart update qyt end");
			// die;
			// Cart::updateQty($this->qty, $this->id_product, $this->id_product_attribute, $this->customization_id, Tools::getValue('op', 'up'), $this->id_address_delivery);
		}

		// 创建新的购物车对象
		$cart = new Cart();
		$cart->id = $newCartId;
		// 设置其他必要的购物车属性
		// ...

		// 保存新的购物车对象
		// $cart->add();

		// $order->id_cart = 20240108;
		$order->id_cart = $cart->id;
		var_dump("order cart id");
		var_dump($order->id_cart);
		// die;

		$order->id_carrier = 0;
		$order->id_shop_group = (int)$id_shop_group;
		// $order->secure_key = pSQL($secure_key);
		// $order->payment = $payment_method;
		if ($payment_method == 'wxpay') {
			$order->payment = '微信';
		} else {
			// $order->payment = $payment_method;
			$order->payment = "支付宝";
		}
		var_dump("order payment");
		var_dump($order->payment);
		// die;			
		// ... 其他需要设置的属性

		// 假设你已经计算了订单的总额、总重量等
		// $order->total_paid_real = 0.0; // 实际支付总额
		$order->total_paid_real = $amount_paid; // 实际支付总额
		// $order->total_products = 100.00; // 产品总额
		$order->total_products = $amount_paid; // 产品总额
		// $order->total_products_wt = 120.00; // 含税产品总额
		$order->total_products_wt = $amount_paid; // 含税产品总额
		//补其它参数
		// $order->secure_key = ($secure_key ? pSQL($secure_key) : pSQL($this->context->customer->secure_key));
		// var_dump("order secure_key1");
		// var_dump($order->secure_key);
		// $order->secure_key = "40ed06c6b64686145d6d9acc186dc1b7";
		// var_dump("order secure_key2");
		// var_dump($order->secure_key);
		// die;
		// $order->payment = $payment_method;

		// 确保guest用户使用生成的secure_key
		if ($id_customer == 0) {
			// Guest用户始终使用生成的secure_key
			$order->secure_key = pSQL($secure_key);
		} else {
			// 已登录用户使用其secure_key或生成的secure_key
			$order->secure_key = ($secure_key ? pSQL($secure_key) :
			pSQL($this->context->customer->secure_key));
		}

		$this->name = "tinlikepaymentorder";

		if (isset($this->name))
			$order->module = $this->name;

		// var_dump("this name");
		// var_dump($this->name);
		// var_dump("order->module");
		// var_dump($order->module);
		// die;

		$order->recyclable = $this->context->cart->recyclable;
		$order->gift = (int)$this->context->cart->gift;
		$order->gift_message = $this->context->cart->gift_message;
		$order->mobile_theme = $this->context->cart->mobile_theme;
		$order->conversion_rate = $this->context->currency->conversion_rate;
		$amount_paid = !$dont_touch_amount ? Tools::ps_round((float)$amount_paid, 2) : $amount_paid;
		
		var_dump("amount paid2");
		var_dump($amount_paid);

		// die;
		// $order->total_paid_real = 0;
		$order->total_paid_real = $amount_paid;

		// $order->total_products = (float)$this->context->cart->getOrderTotal(false, Cart::ONLY_PRODUCTS, $order->product_list, $id_carrier);
		// $order->total_products = 100.00;
		$order->total_products = $amount_paid;
		// $order->total_products_wt = (float)$this->context->cart->getOrderTotal(true, Cart::ONLY_PRODUCTS, $order->product_list, $id_carrier);
		// $order->total_products_wt = 100.00;
		$order->total_products_wt = $amount_paid;

        // $order->total_discounts_tax_excl = (float)abs($this->context->cart->getOrderTotal(false, Cart::ONLY_DISCOUNTS, $order->product_list, $id_carrier));
        // $order->total_discounts_tax_excl = 100.00;
        $order->total_discounts_tax_excl = 0;
        // $order->total_discounts_tax_incl = (float)abs($this->context->cart->getOrderTotal(true, Cart::ONLY_DISCOUNTS, $order->product_list, $id_carrier));
        // $order->total_discounts_tax_incl = 100.00;
        $order->total_discounts_tax_incl = 0;
        $order->total_discounts = 0;

        // $order->total_shipping_tax_excl = (float)$this->context->cart->getPackageShippingCost((int)$id_carrier, false, null, $order->product_list);
        // $order->total_shipping_tax_excl = 100.00;
        $order->total_shipping_tax_excl = 0;
        // $order->total_shipping_tax_incl = (float)$this->context->cart->getPackageShippingCost((int)$id_carrier, true, null, $order->product_list);
        // $order->total_shipping_tax_incl = 100.00;
        $order->total_shipping_tax_incl = 0;
        $order->total_shipping = 0;

		// if (!is_null($carrier) && Validate::isLoadedObject($carrier))
		// 	$order->carrier_tax_rate = $carrier->getTaxesRate(new Address($this->context->cart->{Configuration::get('PS_TAX_ADDRESS_TYPE')}));
		$order->carrier_tax_rate = 0.01;
        // $order->total_wrapping_tax_excl = (float)abs($this->context->cart->getOrderTotal(false, Cart::ONLY_WRAPPING, $order->product_list, $id_carrier));
        // $order->total_wrapping_tax_excl = 100.00;
        $order->total_wrapping_tax_excl = 0;
        // $order->total_wrapping_tax_incl = (float)abs($this->context->cart->getOrderTotal(true, Cart::ONLY_WRAPPING, $order->product_list, $id_carrier));
        // $order->total_wrapping_tax_incl = 100.00;
        $order->total_wrapping_tax_incl = 0;
        $order->total_wrapping = 0;

		// $order->total_paid_tax_excl = (float)Tools::ps_round((float)$this->context->cart->getOrderTotal(false, Cart::BOTH, $order->product_list, $id_carrier), _PS_PRICE_COMPUTE_PRECISION_);
		// $order->total_paid_tax_excl = 100.00;
		$order->total_paid_tax_excl = $amount_paid;
		// $order->total_paid_tax_incl = (float)Tools::ps_round((float)$this->context->cart->getOrderTotal(true, Cart::BOTH, $order->product_list, $id_carrier), _PS_PRICE_COMPUTE_PRECISION_);
		// $order->total_paid_tax_incl = 100.00;
		$order->total_paid_tax_incl = $amount_paid;
		$order->total_paid = $order->total_paid_tax_incl;
		$order->round_mode = Configuration::get('PS_PRICE_ROUND_MODE');

		$order->invoice_date = '0000-00-00 00:00:00';
		$order->delivery_date = '0000-00-00 00:00:00';
		// ... 其他需要计算的金额

		var_dump("order before creation");
		var_dump($order);
		$order->reference = $reference;
		var_dump("order before creation2");
		var_dump($order);
		// die;

		// 创建订单
		$result = $order->add();

		var_dump("after order");
		var_dump($result);
		// die;


		if (!$result) {
			throw new PrestaShopException('Can\'t save Order');
		}

		// die;

		//  Insert new Order detail list using cart for the current order
		$order_detail = new OrderDetail(null, null, $this->context);
		var_dump("order detail00");
		var_dump($order_detail);
		var_dump("order detail0");
		// die;
		var_dump("order detail order");
		var_dump($order);
		var_dump("order detail cart");
		// $id_cart = 170;
		// $id_cart = 173;
		// $cart = new Cart($id_cart);
		$cart = new Cart();
		$this->cart = $cart; 
		var_dump("this cart");
		var_dump($this->cart);
		var_dump("order detail order state");
		var_dump($id_order_state);
		var_dump("order detail product list");
		var_dump("tools product id");
		// var_dump(Tools::getValue('productId'));
		var_dump($id_product);
		// die;

		var_dump("tools quantity");
		var_dump($cart_quantity);

		$product_list = $this->getProductById($id_product);

		// $cart_quantity = Tools::getValue('quantity');
		$product_list[0]["cart_quantity"] = $cart_quantity;

		// $product_list = $cart->getProducts();
		// $product_list = Cart::getProducts($id_product);
		// $product_list = $cart->getPackageList();
		$order->product_list = $product_list;
		var_dump("order product list");
		var_dump($order->product_list);

		// die;

		$order_detail->createList($order, $this->context->cart, $id_order_state, $order->product_list, 0, true, 0);
		
		// die;

		// 在这里添加email更新代码，更新emailaddress到order detail表中
		if ($emailAddress) {
			// 首先验证email格式
			if (!Validate::isEmail($emailAddress)) {
				PrestaShopLogger::addLog(
					'Invalid email format for order: ' . (int)$order->id,
					3,
					null,
					'Order',
					(int)$order->id
				);
				return false;
			}
		
			try {
				// 更新order_detail记录
				$result = Db::getInstance()->update(
					'order_detail',
					array(
						'customer_email' => pSQL($emailAddress)
					),
					'id_order = ' . (int)$order->id . ' AND product_id = ' . (int)$id_product
				);
		
				if (!$result) {
					PrestaShopLogger::addLog(
						'Failed to update customer_email for order: ' . (int)$order->id,
						3,
						null,
						'Order',
						(int)$order->id
					);
				}
			} catch (Exception $e) {
				PrestaShopLogger::addLog(
					'Exception while updating customer_email: ' . $e->getMessage(),
					3,
					null,
					'Order',
					(int)$order->id
				);
				return false;
			}
		}
		
		var_dump("order detail1");
		var_dump($order_detail);
		$order_detail_list[] = $order_detail;

		var_dump("order detail");
		var_dump($order_detail_list);
		// die;
		var_dump("validate order function1");

		// The country can only change if the address used for the calculation is the delivery address, and if multi-shipping is activated
		if (Configuration::get('PS_TAX_ADDRESS_TYPE') == 'id_address_delivery')
			$this->context->country = $context_country;
		
		var_dump("validate order function10");

		if (!$this->context->country->active)
		{
			PrestaShopLogger::addLog('PaymentModule::validateOrder - Country is not active', 3, null, 'Cart', (int)$id_cart, true);
			throw new PrestaShopException('The order address country is not active.');
		}

		var_dump("validate order function11");

		// if (self::DEBUG_MODE)
		// 	PrestaShopLogger::addLog('PaymentModule::validateOrder - Payment is about to be added', 1, null, 'Cart', (int)$id_cart, true);

		var_dump("validate order function12");

		// Register Payment only if the order status validate the order
		if ($order_status->logable)
		{
			// $order is the last order loop in the foreach
			// The method addOrderPayment of the class Order make a create a paymentOrder
			//     linked to the order reference and not to the order id
			// var_dump("validate order10");
			// die;

			if (isset($extra_vars['transaction_id']))
				$transaction_id = $extra_vars['transaction_id'];
			else
				$transaction_id = null;

			if (!$order->addOrderPayment($amount_paid, null, $transaction_id))
			{
				PrestaShopLogger::addLog('PaymentModule::validateOrder - Cannot save Order Payment', 3, null, 'Cart', (int)$id_cart, true);
				throw new PrestaShopException('Can\'t save Order Payment');
			}
		}

		var_dump("validate order1");
		// die;

		// Next !
		$only_one_gift = false;
		$cart_rule_used = array();
		$products = $this->context->cart->getProducts();

		// Set the order status
		// $new_history = new OrderHistory();
		// $new_history->id_order = (int)$order->id;
		// $new_history->changeIdOrderState((int)$id_order_state, $order, true);
		// $new_history->addWithemail(true, $extra_vars);

		var_dump("validate order2");

		var_dump("configuration get PS_ADVANCED_STOCK_MANAGEMENT");
		var_dump(Configuration::get('PS_ADVANCED_STOCK_MANAGEMENT'));
		// die;

		// updates stock in shops
		if (Configuration::get('PS_ADVANCED_STOCK_MANAGEMENT'))
		{
			var_dump("update order stock0");
			var_dump("order get products");
			var_dump($order->getProducts());
			$product_list = $order->getProducts();


			// var_dump("update order stock01");
			foreach ($product_list as $product)
			{
				var_dump("update order stock02");
				// if the available quantities depends on the physical stock
				if (StockAvailable::dependsOnStock($product['product_id']))
				{
					var_dump("update order stock03");
					// synchronizes
					StockAvailable::synchronize($product['product_id'], $order->id_shop);
				}
			}
		}

		var_dump("update order stock");
		// die;
		var_dump("validate order22");
		// Update Order Details Tax in case cart rules have free shipping
		foreach ($order->getOrderDetailList() as $detail)
		{
			$order_detail = new OrderDetail($detail['id_order_detail']);
				$order_detail->updateTaxAmount($order);
		}

		var_dump("validate order3");
		// Use the last order as currentOrder
		if (isset($order) && $order->id)
			$this->currentOrder = (int)$order->id;

		// if (self::DEBUG_MODE)
		// 	PrestaShopLogger::addLog('PaymentModule::validateOrder - End of validateOrder', 1, null, 'Cart', (int)$id_cart, true);

		// die;

		// return true;
		if($result){
				
			// return $reference;

			// 1. 先创建订单历史记录并发送待付款邮件
			// $new_history = new OrderHistory();
			// $new_history->id_order = (int)$order->id;
			// var_dump('准备插入order_history, order_id:', $order->id, 'state:', $id_order_state);
			// $ok = $new_history->changeIdOrderState($id_order_state, $order, true);
			// var_dump('changeIdOrderState result:', $ok);
			// if (!$ok) {
			// 	PrestaShopLogger::addLog('changeIdOrderState failed for order_id='.$order->id.', state='.$id_order_state, 3);
			// }

			$new_history = new OrderHistory();
			$new_history->id_order = (int)$order->id;
			$new_history->id_order_state = (int)$id_order_state; // 必须设置
			$new_history->date_add = date('Y-m-d H:i:s'); // 可选，通常会自动填充
			$ok = $new_history->add();
			var_dump('order_history add result:', $ok);
			if (!$ok) {
				PrestaShopLogger::addLog('order_history add failed for order_id='.$order->id.', state='.$id_order_state, 3);
			}

			var_dump("email to before");
			var_dump($emailAddress);
			// die;

			// 设置密送地址数组
			$bcc = array(
				'274175813@qq.com',
				'jackieclzheng@icloud.com',
				'jackie@minteche.com'
			);

			// 使用逗号分隔，并确保没有空格
			$bcc_string = trim(implode(',', $bcc));

			try {
				// 1. 准备产品数据 - 手动构建标准格式数组
				$product_var_tpl_list = array();
				
				// 获取产品信息
				$product_info = $this->getProductById($id_product);
				if (!empty($product_info)) {
					$product = $product_info[0];
					
					// 计算价格
					$unit_price = $product['price'];
					$total_price = $unit_price * $cart_quantity;
					
					// 构建标准产品数据数组（兼容PrestaShop原生邮件模板格式）
					$product_var_tpl = array(
						'order_reference' => $order->reference,
						'reference' => isset($product['supplier_reference']) ? $product['supplier_reference'] : (isset($product['product_reference']) ? $product['product_reference'] : ''),
						'name' => $product['name'],
						'unit_price' => Tools::displayPrice($unit_price, $this->context->currency, false),
						'price' => Tools::displayPrice($total_price, $this->context->currency, false),
						'quantity' => $cart_quantity,
						'customization' => array()
					);
					
					$product_var_tpl_list[] = $product_var_tpl;
				}
				
				// 2. 生成产品列表HTML（使用原生模板系统）
				$product_list_html = '';
				$product_list_txt = '';
				if (count($product_var_tpl_list) > 0) {
					// 为Smarty模板分配变量
					$this->context->smarty->assign('list', $product_var_tpl_list);
					
					// 获取邮件模板路径
					$default_mail_template_path = _PS_MAIL_DIR_ . $this->context->language->iso_code . '/order_conf_product_list.tpl';
					if (!file_exists($default_mail_template_path)) {
						$default_mail_template_path = _PS_MAIL_DIR_ . 'en/order_conf_product_list.tpl';
					}
					
					// 渲染HTML产品列表
					$product_list_html = $this->context->smarty->fetch($default_mail_template_path);
					
					// 渲染文本产品列表
					$default_mail_template_path_txt = _PS_MAIL_DIR_ . $this->context->language->iso_code . '/order_conf_product_list.txt';
					if (!file_exists($default_mail_template_path_txt)) {
						$default_mail_template_path_txt = _PS_MAIL_DIR_ . 'en/order_conf_product_list.txt';
					}
					
					$product_list_txt = $this->context->smarty->fetch($default_mail_template_path_txt);
				}
				
				// 3. 准备折扣数据
				$cart_rules_list = array();
				$cart_rules = $order->getCartRules();
                foreach ($cart_rules as $cart_rule) {
                    $cart_rules_list[] = array(
                        'voucher_name' => $cart_rule['name'],
                        'voucher_reduction' => Tools::displayPrice($cart_rule['value'], $this->context->currency, false)
                    );
                }
				
				// 4. 生成折扣列表HTML
				$cart_rules_list_html = '';
				$cart_rules_list_txt = '';
				if (count($cart_rules_list) > 0) {
					$this->context->smarty->assign('list', $cart_rules_list);
					
					// 渲染HTML折扣列表
					$discount_template_path = _PS_MAIL_DIR_ . $this->context->language->iso_code . '/order_conf_cart_rules.tpl';
					if (!file_exists($discount_template_path)) {
						$discount_template_path = _PS_MAIL_DIR_ . 'en/order_conf_cart_rules.tpl';
					}
					$cart_rules_list_html = $this->context->smarty->fetch($discount_template_path);
					
					// 渲染文本折扣列表
					$discount_template_path_txt = _PS_MAIL_DIR_ . $this->context->language->iso_code . '/order_conf_cart_rules.txt';
					if (!file_exists($discount_template_path_txt)) {
						$discount_template_path_txt = _PS_MAIL_DIR_ . 'en/order_conf_cart_rules.txt';
					}
					$cart_rules_list_txt = $this->context->smarty->fetch($discount_template_path_txt);
				}
				
				// 5. 构建完整的模板变量（使用原生PrestaShop格式）
				$templateVars = array(
					// 用户信息
					'{firstname}' => ($id_customer == 0 ? 'Guest' : $this->context->customer->firstname),
					'{lastname}' => ($id_customer == 0 ? 'Customer' : $this->context->customer->lastname),
					'{email}' => $emailAddress,
					
					// 订单信息
					'{order_name}' => $order->reference,
					'{order_status}' => $order_status->name,
					'{payment}' => $order->payment,
					'{total_paid}' => Tools::displayPrice($order->total_paid, $this->context->currency),
					'{id_order}' => $order->id,
					'{date}' => Tools::displayDate(date('Y-m-d H:i:s')),
					
					// 产品信息（使用原生模板生成的HTML）
					'{products}' => $product_list_html,
					'{products_txt}' => $product_list_txt,
					
					// 总计信息
					'{total_products}' => Tools::displayPrice(
						$order->total_paid - $order->total_shipping - $order->total_wrapping + $order->total_discounts,
						$this->context->currency,
						false
					),
					'{total_discounts}' => Tools::displayPrice($order->total_discounts, $this->context->currency, false),
					
					// 折扣信息（使用原生模板生成的HTML）
					'{discounts}' => $cart_rules_list_html,
					'{discounts_txt}' => $cart_rules_list_txt,
					
					// 商店信息
					'{shop_name}' => Configuration::get('PS_SHOP_NAME')
				);
				
				$mailResult = Mail::Send(
					(int)$this->context->language->id,
					'order_conf',
					'订单确认',
					$templateVars,
					$emailAddress,
					null,
					null,
					null,
					null,
					null,
					_PS_MAIL_DIR_,
					false,
					null,
					// $bcc_string
					$bcc
				);
				
				if(!$result) {
					Logger::addLog("邮件发送失败: " . $emailAddress);
				}
			} catch(Exception $e) {
				Logger::addLog("邮件发送异常: " . $e->getMessage());
			}
			

			// 2. 确保客户邮箱地址正确设置
			// if ($emailAddress && Validate::isEmail($emailAddress)) {
			// 	// 临时保存原始客户邮箱
			// 	$original_email = $this->context->customer->email;
				
			// 	// 临时修改客户邮箱为指定邮箱
			// 	$this->context->customer->email = $emailAddress;
				
			// 	// 发送邮件到指定邮箱
			// 	$new_history->addWithemail(true);
				
			// 	// 恢复原始客户邮箱
			// 	$this->context->customer->email = $original_email;
			// } else {
			// 	PrestaShopLogger::addLog(
			// 		'Invalid email address for order notification: ' . $emailAddress,
			// 		3,
			// 		null,
			// 		'Order',
			// 		(int)$order->id
			// 	);
			// }
			
			// 获取未使用的虚拟产品账号
			var_dump("after email send");
			// die;
			$sql = "SELECT * FROM "._DB_PREFIX_."virtual_product 
            WHERE id_product = ".(int)$id_product." 
            AND is_used = 0 
            LIMIT 1";
    
			$virtual_product = Db::getInstance()->getRow($sql);
			
			if ($virtual_product) {
				// 更新订单详情表，关联虚拟产品ID
				$sql = "UPDATE "._DB_PREFIX_."order_detail 
						SET id_virtual_product = ".(int)$virtual_product['id_virtual_product']." 
						WHERE id_order = ".(int)$order->id." 
						AND product_id = ".(int)$id_product;
				
				Db::getInstance()->execute($sql);
				
				// 标记虚拟产品为已使用
				$sql = "UPDATE "._DB_PREFIX_."virtual_product 
						SET is_used = 1 
						WHERE id_virtual_product = ".(int)$virtual_product['id_virtual_product'];
				
				Db::getInstance()->execute($sql);

				// 记录到订单历史
				// $new_history = new OrderHistory();
				// $new_history->id_order = (int)$order->id;
				// $new_history->changeIdOrderState($id_order_state, $order, true);
				// $new_history->addWithemail(true, array(
				// 	'product_username' => $virtual_product['product_username'],
				// 	'product_password' => $virtual_product['product_password']
				// ));
			}

    		return $order->reference;
			
		}
		else {
			return false;
		}
		
		// 在订单创建成功后的代码中修改
		if($result){
			try {
				// 1. 获取未使用或使用次数<=4的虚拟产品账号
				$sql = 'SELECT vp.* 
						FROM `'._DB_PREFIX_.'virtual_product` vp 
						WHERE vp.`id_product` = '.(int)$id_product.' 
						AND (vp.`is_used` <= 4)  
						ORDER BY vp.`is_used` ASC  
						LIMIT 1';

				$virtual_product = Db::getInstance()->getRow($sql);
				
				if ($virtual_product) {
					// 2. 更新order_detail表
					$sql = 'UPDATE `'._DB_PREFIX_.'order_detail` 
							SET `id_virtual_product` = '.(int)$virtual_product['id_virtual_product'].' 
							WHERE `id_order` = '.(int)$order->id.' 
							AND `product_id` = '.(int)$id_product.'
							LIMIT 1';
					
					$update_result = Db::getInstance()->execute($sql);
					
					if ($update_result) {
						// 3. 增加使用次数
						$sql = 'UPDATE `'._DB_PREFIX_.'virtual_product` 
								SET `is_used` = `is_used` + 1 
								WHERE `id_virtual_product` = '.(int)$virtual_product['id_virtual_product'];
						
						Db::getInstance()->execute($sql);
						
						// 4. 添加日志
						PrestaShopLogger::addLog(
							'Virtual product assigned - Order: '.(int)$order->id.
							', Product: '.(int)$id_product.
							', Virtual product: '.(int)$virtual_product['id_virtual_product'].
							', Usage count: '.($virtual_product['is_used'] + 1),
							1
						);
					} else {
						PrestaShopLogger::addLog(
							'Failed to update order_detail with virtual product - Order: '.(int)$order->id,
							3
						);
					}
				} else {
					PrestaShopLogger::addLog(
						'No available virtual product found for product ID: '.(int)$id_product,
						2
					);
				}
			} catch (Exception $e) {
				PrestaShopLogger::addLog(
					'Error assigning virtual product: '.$e->getMessage(),
					3
				);
			}
		}
	}

	

	public function getProductById($id_product)
	{
		$this->context = Context::getContext();

		// 设置语言ID
		$id_lang = 1; // 或者根据需要从 $this->context 或其他位置获取

		// 构建查询
		$sql = new DbQuery();

		// 构建 SELECT
		// $sql->select('cp.`id_product_attribute`, cp.`id_product`, SUM(cp.`quantity`) AS cart_quantity, cp.id_shop, pl.`name`, p.`is_virtual`, p.`quantity` AS product_quantity,
		$sql->select('cp.`id_product_attribute`, cp.`id_product`, cp.`quantity` AS cart_quantity, cp.id_shop, pl.`name`, p.`is_virtual`, p.`quantity` AS product_quantity,
							pl.`description_short`, pl.`available_now`, pl.`available_later`, product_shop.`id_category_default`, p.`id_supplier`,
							p.`id_manufacturer`, product_shop.`on_sale`, product_shop.`ecotax`, product_shop.`additional_shipping_cost`,
							product_shop.`available_for_order`, product_shop.`price`, product_shop.`active`, product_shop.`unity`, product_shop.`unit_price_ratio`,
							stock.`quantity` AS quantity_available, p.`width`, p.`height`, p.`depth`, stock.`out_of_stock`, p.`weight`,
							p.`date_add`, p.`date_upd`, IFNULL(stock.quantity, 0) as quantity, pl.`link_rewrite`, cl.`link_rewrite` AS category,
							CONCAT(LPAD(cp.`id_product`, 10, 0), LPAD(IFNULL(cp.`id_product_attribute`, 0), 10, 0), IFNULL(cp.`id_address_delivery`, 0)) AS unique_id, cp.id_address_delivery,
							product_shop.advanced_stock_management, ps.product_supplier_reference supplier_reference, IFNULL(sp.`reduction_type`, 0) AS reduction_type');

		// 构建 FROM
		$sql->from('cart_product', 'cp');

		// 构建 JOIN
		$sql->leftJoin('product', 'p', 'p.`id_product` = cp.`id_product`');
		$sql->innerJoin('product_shop', 'product_shop', '(product_shop.`id_shop` = cp.`id_shop` AND product_shop.`id_product` = p.`id_product`)');
		$sql->leftJoin('product_lang', 'pl', 'p.`id_product` = pl.`id_product` AND pl.`id_lang` = ' . (int)$id_lang);
		$sql->leftJoin('category_lang', 'cl', 'product_shop.`id_category_default` = cl.`id_category` AND cl.`id_lang` = ' . (int)$id_lang);
		$sql->leftJoin('product_supplier', 'ps', 'ps.`id_product` = cp.`id_product` AND ps.`id_product_attribute` = cp.`id_product_attribute` AND ps.`id_supplier` = p.`id_supplier`');
		$sql->leftJoin('specific_price', 'sp', 'sp.`id_product` = cp.`id_product`');
		$sql->join(Product::sqlStock('cp', 'cp')); // 构建 WHERE 子句
		$sql->where('cp.`id_product` = ' . (int)$id_product);
		$sql->where('p.`id_product` IS NOT NULL'); // 构建 GROUP BY
		// $sql->groupBy('cp.`id_product`, cp.`id_product_attribute`, cp.`id_shop`, cp.`id_address_delivery`, pl.`name`, p.`is_virtual`, p.`quantity`, pl.`description_short`, pl.`available_now`, pl.`available_later`, product_shop.`id_category_default`, p.`id_supplier`, p.`id_manufacturer`, product_shop.`on_sale`, product_shop.`ecotax`, product_shop.`additional_shipping_cost`, product_shop.`available_for_order`, product_shop.`price`, product_shop.`active`, product_shop.`unity`, product_shop.`unit_price_ratio`, stock.`quantity`, p.`width`, p.`height`, p.`depth`, stock.`out_of_stock`, p.`weight`, p.`date_add`, p.`date_upd`, pl.`link_rewrite`, cl.`link_rewrite`, cp.id_address_delivery, product_shop.advanced_stock_management, ps.product_supplier_reference, sp.`reduction_type`'); // 构建 GROUP BY
		$sql->groupBy('cp.`id_product`, cp.`id_product_attribute`, cp.`quantity`, cp.`id_shop`, cp.`id_address_delivery`, pl.`name`, p.`is_virtual`, p.`quantity`, pl.`description_short`, pl.`available_now`, pl.`available_later`, product_shop.`id_category_default`, p.`id_supplier`, p.`id_manufacturer`, product_shop.`on_sale`, product_shop.`ecotax`, product_shop.`additional_shipping_cost`, product_shop.`available_for_order`, product_shop.`price`, product_shop.`active`, product_shop.`unity`, product_shop.`unit_price_ratio`, stock.`quantity`, p.`width`, p.`height`, p.`depth`, stock.`out_of_stock`, p.`weight`, p.`date_add`, cp.`date_add`, p.`date_upd`, pl.`link_rewrite`, cl.`link_rewrite`, cp.id_address_delivery, product_shop.advanced_stock_management, ps.product_supplier_reference, sp.`reduction_type`'); // 构建 GROUP BY
		$sql->orderBy('cp.`date_add`, p.`id_product`, cp.`id_product_attribute` ASC LIMIT 1');

		// 执行查询
		$result = Db::getInstance()->executeS($sql);
		// die;

		// 如果没有结果，则返回空数组
		if (empty($result)) {
			return array();
		}

		// 返回第一个结果（因为应该只有一个）
		return $result;
	}

	function queryOrderStatus($orderNumber) {
		// 初始化AopCertClient
		$aop = new AopCertClient();
		$aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";
		$aop->appId = "你的应用ID";
		$aop->rsaPrivateKey = '你的应用私钥';
		$appCertPath = "/path/to/appCertPublicKey.crt";
		$alipayCertPath = "/path/to/alipayCertPublicKey_RSA2.crt";
		$rootCertPath = "/path/to/alipayRootCert.crt";
		$aop->alipayrsaPublicKey = $aop->getPublicKey($alipayCertPath);
		$aop->isCheckAlipayPublicCert = true;
		$aop->appCertSN = $aop->getCertSN($appCertPath);
		$aop->alipayRootCertSN = $aop->getRootCertSN($rootCertPath);
		$aop->signType = 'RSA2';
		$aop->charset = 'utf-8';
	
		// 创建订单查询请求
		$request = new AlipayTradeQueryRequest();
		$request->setBizContent(json_encode([
			"out_trade_no" => $orderNumber,
		]));
	
		// 执行请求并获取响应
		$response = $aop->execute($request);
		$responseArray = json_decode($response->getBody(), true);
	
		// 处理响应
		if(isset($responseArray['alipay_trade_query_response'])){
			$result = $responseArray['alipay_trade_query_response'];
			
			if($result['code'] == '10000' && $result['trade_status'] == 'TRADE_SUCCESS'){
				// 订单支付成功
				return "订单支付成功，交易状态：" . $result['trade_status'];
			} else {
				// 处理其他状态
				return "查询失败或订单未支付，错误信息：" . $result['sub_msg'];
			}
		} else {
			// 处理响应失败
			return "API请求失败";
		}
	}

	private function generateGuestSecureKey($email) {
			return md5($email . date('Y-m-d H:i:s') .
		Tools::getRemoteAddr() . mt_rand());
  }


	
	
}
