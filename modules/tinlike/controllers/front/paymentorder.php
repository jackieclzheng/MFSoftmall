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
		$cart_quantity = Tools::getValue('quantity');
		$id_product = Tools::getValue('productId');
		$payment_method = Tools::getValue('paymentMethod');
		$emailAddress = Tools::getValue('emailAddress');
		var_dump("payment_method");
		var_dump($payment_method);
		// die;

		$product = ProductController::getProductInfoById($id_product);
		$price = $product["price"];
		$formatPrice = round($price, 2);
		$orderAmountFromUrl = $cart_quantity * $formatPrice;

		// var_dump("cart object");
		// var_dump($cart);
		PrestaShopLogger::addLog('debug payment order context cart: ' . $this->context->cart->id, 1);
		// PrestaShopLogger::addLog('debug payment order context cart: ' . $this->context->cart->id_cart, 1);
		$cart = $this->context->cart;
		PrestaShopLogger::addLog('debug payment order cart: ' . $cart->id, 1);
		// var_dump($cart->id);
		// die;
		if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active){
			// die("cart id customer 0");
			// Tools::redirect('index.php?controller=order&step=1');
			Tools::redirect('index.php?controller=authentication&back=my-account');
		}
			// Tools::redirect('index.php?controller=order&step=1');

		// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
		$authorized = false;
		foreach (Module::getPaymentModules() as $module)
			if ($module['name'] == 'tinlike')
			{
				$authorized = true;
				break;
			}
		if (!$authorized)
			die($this->module->l('This payment method is not available.', 'validation'));
			
		$customer = new Customer($cart->id_customer);
		
		if (!Validate::isLoadedObject($customer)){
			// die("customer not loaded");
			// Tools::redirect('index.php?controller=order&step=1');
			Tools::redirect('index.php?controller=authentication&back=my-account');
		}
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


		// var_dump($status);

		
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
		PrestaShopLogger::addLog('debug payment validate order cart post process: ' . $cart->id_customer, 1);
		PrestaShopLogger::addLog('debug payment validate order post process: ' . $customer->secure_key, 1);

		// $this->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key, NULL, $cart_quantity, $id_product);
		// $orderNumber = $this->validateOrder($cart->id, $status, $total, $this->module->displayName, NULL, array(), (int)$currency->id, false, $customer->secure_key, NULL, $cart_quantity, $id_product);

		$orderNumber = $this->validateOrder($cart->id, $status, $total,  $payment_method, NULL, array(), (int)$currency->id, false, $customer->secure_key, NULL, $cart_quantity, $id_product);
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
			'orderNumber' => $orderNumber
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
		$secure_key = false, Shop $shop = null, $cart_quantity, $id_product)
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

		if (isset($this->context->cookie->id_customer)) {
			$id_customer = (int)$this->context->cookie->id_customer;
			// 现在您有了客户ID
			// echo "Customer ID: " . $id_customer;
		} 
		// else {
		// 	echo "No customer logged in";
		// }

		var_dump("id_customer");
		// var_dump($customerId);
		var_dump($id_customer);
		// die;

		// $id_customer = 2; // 客户ID
		$id_address_invoice = 1; // 发票地址ID
		$id_address_delivery = 1; // 送货地址ID
		$id_currency = 1; // 货币ID
		// $id_lang = $context->language->id ?: Configuration::get('PS_LANG_DEFAULT');
		$id_lang = $this->context->language->id;
		// $id_lang = 1; // 语言ID
		var_dump($id_lang);
		// die;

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
		$order->secure_key = ($secure_key ? pSQL($secure_key) : pSQL($this->context->customer->secure_key));
		var_dump("order secure_key1");
		var_dump($order->secure_key);
		// $order->secure_key = "40ed06c6b64686145d6d9acc186dc1b7";
		var_dump("order secure_key2");
		var_dump($order->secure_key);
		// die;
		// $order->payment = $payment_method;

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
		$order->total_discounts_tax_excl = $amount_paid;
		// $order->total_discounts_tax_incl = (float)abs($this->context->cart->getOrderTotal(true, Cart::ONLY_DISCOUNTS, $order->product_list, $id_carrier));
		// $order->total_discounts_tax_incl = 100.00;
		$order->total_discounts_tax_incl = $amount_paid;;
		$order->total_discounts = $order->total_discounts_tax_incl;

		// $order->total_shipping_tax_excl = (float)$this->context->cart->getPackageShippingCost((int)$id_carrier, false, null, $order->product_list);
		// $order->total_shipping_tax_excl = 100.00;
		$order->total_shipping_tax_excl = $amount_paid;;
		// $order->total_shipping_tax_incl = (float)$this->context->cart->getPackageShippingCost((int)$id_carrier, true, null, $order->product_list);
		// $order->total_shipping_tax_incl = 100.00;
		$order->total_shipping_tax_incl = $amount_paid;;
		$order->total_shipping = $order->total_shipping_tax_incl;

		// if (!is_null($carrier) && Validate::isLoadedObject($carrier))
		// 	$order->carrier_tax_rate = $carrier->getTaxesRate(new Address($this->context->cart->{Configuration::get('PS_TAX_ADDRESS_TYPE')}));
		$order->carrier_tax_rate = 0.01;
		// $order->total_wrapping_tax_excl = (float)abs($this->context->cart->getOrderTotal(false, Cart::ONLY_WRAPPING, $order->product_list, $id_carrier));
		// $order->total_wrapping_tax_excl = 100.00;
		$order->total_wrapping_tax_excl = $amount_paid;
		// $order->total_wrapping_tax_incl = (float)abs($this->context->cart->getOrderTotal(true, Cart::ONLY_WRAPPING, $order->product_list, $id_carrier));
		// $order->total_wrapping_tax_incl = 100.00;
		$order->total_wrapping_tax_incl = $amount_paid;
		$order->total_wrapping = $order->total_wrapping_tax_incl;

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

		// $product_list = array(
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

		// $product_list = $order->getProducts();
		// $product_list = Cart::getProducts();
		// $id_product = 10; 
		// $id_product = 15; 
		// $id_product = Tools::get();

		var_dump("tools product id");
		// var_dump(Tools::getValue('productId'));
		var_dump($id_product);
		// die;

		var_dump("tools quantity");
		var_dump($cart_quantity);

		// var_dump(Tools::getValue('quantity'));

		// die;

		// $id_product = Tools::getValue('productId');


		// $product_list = $cart->getProducts($id_product);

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
		
		var_dump("order detail1");
		var_dump($order_detail);
		$order_detail_list[] = $order_detail;

		var_dump("order detail");
		var_dump($order_detail_list);
		// die;


		// 根据需要添加其他逻辑，例如处理订单详情、运输信息等


		// foreach ($package_list as $id_address => $packageByAddress)
		// 	foreach ($packageByAddress as $id_package => $package)
		// 	{
		// 		$order = new Order();
		// 		$order->product_list = $package['product_list'];

		// 		if (Configuration::get('PS_TAX_ADDRESS_TYPE') == 'id_address_delivery')
		// 		{
		// 			$address = new Address($id_address);
		// 			$this->context->country = new Country($address->id_country, $this->context->cart->id_lang);
		// 			if (!$this->context->country->active)
		// 				throw new PrestaShopException('The delivery address country is not active.');
		// 		}

		// 		$carrier = null;
		// 		if (!$this->context->cart->isVirtualCart() && isset($package['id_carrier']))
		// 		{
		// 			$carrier = new Carrier($package['id_carrier'], $this->context->cart->id_lang);
		// 			$order->id_carrier = (int)$carrier->id;
		// 			$id_carrier = (int)$carrier->id;
		// 		}
		// 		else
		// 		{
		// 			$order->id_carrier = 0;
		// 			$id_carrier = 0;
		// 		}

		// 		$order->id_customer = (int)$this->context->cart->id_customer;
		// 		$order->id_address_invoice = (int)$this->context->cart->id_address_invoice;
		// 		$order->id_address_delivery = (int)$id_address;
		// 		$order->id_currency = $this->context->currency->id;
		// 		$order->id_lang = (int)$this->context->cart->id_lang;
		// 		$order->id_cart = (int)$this->context->cart->id;
		// 		$order->reference = $reference;
		// 		$order->id_shop = (int)$this->context->shop->id;
		// 		$order->id_shop_group = (int)$this->context->shop->id_shop_group;

		// 		$order->secure_key = ($secure_key ? pSQL($secure_key) : pSQL($this->context->customer->secure_key));
		// 		$order->payment = $payment_method;
		// 		if (isset($this->name))
		// 			$order->module = $this->name;
		// 		$order->recyclable = $this->context->cart->recyclable;
		// 		$order->gift = (int)$this->context->cart->gift;
		// 		$order->gift_message = $this->context->cart->gift_message;
		// 		$order->mobile_theme = $this->context->cart->mobile_theme;
		// 		$order->conversion_rate = $this->context->currency->conversion_rate;
		// 		$amount_paid = !$dont_touch_amount ? Tools::ps_round((float)$amount_paid, 2) : $amount_paid;
		// 		$order->total_paid_real = 0;

		// 		$order->total_products = (float)$this->context->cart->getOrderTotal(false, Cart::ONLY_PRODUCTS, $order->product_list, $id_carrier);
		// 		$order->total_products_wt = (float)$this->context->cart->getOrderTotal(true, Cart::ONLY_PRODUCTS, $order->product_list, $id_carrier);

		// 		$order->total_discounts_tax_excl = (float)abs($this->context->cart->getOrderTotal(false, Cart::ONLY_DISCOUNTS, $order->product_list, $id_carrier));
		// 		$order->total_discounts_tax_incl = (float)abs($this->context->cart->getOrderTotal(true, Cart::ONLY_DISCOUNTS, $order->product_list, $id_carrier));
		// 		$order->total_discounts = $order->total_discounts_tax_incl;

		// 		$order->total_shipping_tax_excl = (float)$this->context->cart->getPackageShippingCost((int)$id_carrier, false, null, $order->product_list);
		// 		$order->total_shipping_tax_incl = (float)$this->context->cart->getPackageShippingCost((int)$id_carrier, true, null, $order->product_list);
		// 		$order->total_shipping = $order->total_shipping_tax_incl;

		// 		if (!is_null($carrier) && Validate::isLoadedObject($carrier))
		// 			$order->carrier_tax_rate = $carrier->getTaxesRate(new Address($this->context->cart->{Configuration::get('PS_TAX_ADDRESS_TYPE')}));

		// 		$order->total_wrapping_tax_excl = (float)abs($this->context->cart->getOrderTotal(false, Cart::ONLY_WRAPPING, $order->product_list, $id_carrier));
		// 		$order->total_wrapping_tax_incl = (float)abs($this->context->cart->getOrderTotal(true, Cart::ONLY_WRAPPING, $order->product_list, $id_carrier));
		// 		$order->total_wrapping = $order->total_wrapping_tax_incl;

		// 		$order->total_paid_tax_excl = (float)Tools::ps_round((float)$this->context->cart->getOrderTotal(false, Cart::BOTH, $order->product_list, $id_carrier), _PS_PRICE_COMPUTE_PRECISION_);
		// 		$order->total_paid_tax_incl = (float)Tools::ps_round((float)$this->context->cart->getOrderTotal(true, Cart::BOTH, $order->product_list, $id_carrier), _PS_PRICE_COMPUTE_PRECISION_);
		// 		$order->total_paid = $order->total_paid_tax_incl;
		// 		$order->round_mode = Configuration::get('PS_PRICE_ROUND_MODE');

		// 		$order->invoice_date = '0000-00-00 00:00:00';
		// 		$order->delivery_date = '0000-00-00 00:00:00';

		// 		if (self::DEBUG_MODE)
		// 			PrestaShopLogger::addLog('PaymentModule::validateOrder - Order is about to be added', 1, null, 'Cart', (int)$id_cart, true);

		// 		var_dump("creating order before");
		// 		// die;


		// 		// Creating order
		// 		$result = $order->add();
		// 		// var_dump($result);
		// 		// die;

		// 		var_dump("creating order after");
		// 		// var_dump($result);
		// 		// die;

		// 		if (!$result)
		// 		{
		// 			PrestaShopLogger::addLog('PaymentModule::validateOrder - Order cannot be created', 3, null, 'Cart', (int)$id_cart, true);
		// 			throw new PrestaShopException('Can\'t save Order');
		// 		}

		// 		// Amount paid by customer is not the right one -> Status = payment error
		// 		// We don't use the following condition to avoid the float precision issues : http://www.php.net/manual/en/language.types.float.php
		// 		// if ($order->total_paid != $order->total_paid_real)
		// 		// We use number_format in order to compare two string
		// 		if ($order_status->logable && number_format($cart_total_paid, _PS_PRICE_COMPUTE_PRECISION_) != number_format($amount_paid, _PS_PRICE_COMPUTE_PRECISION_))
		// 			$id_order_state = Configuration::get('PS_OS_ERROR');

		// 		$order_list[] = $order;

		// 		if (self::DEBUG_MODE)
		// 			PrestaShopLogger::addLog('PaymentModule::validateOrder - OrderDetail is about to be added', 1, null, 'Cart', (int)$id_cart, true);

		// 		// Insert new Order detail list using cart for the current order
		// 		$order_detail = new OrderDetail(null, null, $this->context);
		// 		$order_detail->createList($order, $this->context->cart, $id_order_state, $order->product_list, 0, true, $package_list[$id_address][$id_package]['id_warehouse']);
		// 		$order_detail_list[] = $order_detail;

		// 		if (self::DEBUG_MODE)
		// 			PrestaShopLogger::addLog('PaymentModule::validateOrder - OrderCarrier is about to be added', 1, null, 'Cart', (int)$id_cart, true);

		// 		// Adding an entry in order_carrier table
		// 		if (!is_null($carrier))
		// 		{
		// 			$order_carrier = new OrderCarrier();
		// 			$order_carrier->id_order = (int)$order->id;
		// 			$order_carrier->id_carrier = (int)$id_carrier;
		// 			$order_carrier->weight = (float)$order->getTotalWeight();
		// 			$order_carrier->shipping_cost_tax_excl = (float)$order->total_shipping_tax_excl;
		// 			$order_carrier->shipping_cost_tax_incl = (float)$order->total_shipping_tax_incl;
		// 			$order_carrier->add();
		// 		}
		// 	}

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
		$new_history = new OrderHistory();
		$new_history->id_order = (int)$order->id;
		$new_history->changeIdOrderState((int)$id_order_state, $order, true);
		$new_history->addWithemail(true, $extra_vars);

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


		// Make sure CarRule caches are empty
		// CartRule::cleanCache();
		// foreach ($order_detail_list as $key => $order_detail)
		// {
		// 	// var_dump("validate order3");
		// 	// die;
		// 	$order = $order_list[$key];
		// 	var_dump("order detail list for each");
		// 	var_dump("order detail list for each order");
		// 	var_dump($order);
		// 	var_dump("order detail list for each order list");
		// 	var_dump($order_list);
		// 	var_dump("order detail list for each order id");
		// 	var_dump($order->id);
		// 	var_dump("order detail list for each order creation failed");
		// 	var_dump($order_creation_failed);
		// 	// die;
		// 	if (!$order_creation_failed && isset($order->id))
		// 	{
		// 		if (!$secure_key)
		// 			$message .= '<br />'.Tools::displayError('Warning: the secure key is empty, check your payment account before validation');
		// 		// Optional message to attach to this order
		// 		if (isset($message) & !empty($message))
		// 		{
		// 			$msg = new Message();
		// 			$message = strip_tags($message, '<br>');
		// 			if (Validate::isCleanHtml($message))
		// 			{
		// 				if (self::DEBUG_MODE)
		// 					PrestaShopLogger::addLog('PaymentModule::validateOrder - Message is about to be added', 1, null, 'Cart', (int)$id_cart, true);
		// 				$msg->message = $message;
		// 				$msg->id_order = intval($order->id);
		// 				$msg->private = 1;
		// 				$msg->add();
		// 			}
		// 		}

		// 		// Insert new Order detail list using cart for the current order
		// 		//$orderDetail = new OrderDetail(null, null, $this->context);
		// 		//$orderDetail->createList($order, $this->context->cart, $id_order_state);

		// 		// Construct order detail table for the email
		// 		$products_list = '';
		// 		$virtual_product = true;

		// 		$product_var_tpl_list = array();
		// 		foreach ($order->product_list as $product)
		// 		{
		// 			$price = Product::getPriceStatic((int)$product['id_product'], false, ($product['id_product_attribute'] ? (int)$product['id_product_attribute'] : null), 6, null, false, true, $product['cart_quantity'], false, (int)$order->id_customer, (int)$order->id_cart, (int)$order->{Configuration::get('PS_TAX_ADDRESS_TYPE')});
		// 			$price_wt = Product::getPriceStatic((int)$product['id_product'], true, ($product['id_product_attribute'] ? (int)$product['id_product_attribute'] : null), 2, null, false, true, $product['cart_quantity'], false, (int)$order->id_customer, (int)$order->id_cart, (int)$order->{Configuration::get('PS_TAX_ADDRESS_TYPE')});

		// 			$product_price = Product::getTaxCalculationMethod() == PS_TAX_EXC ? Tools::ps_round($price, 2) : $price_wt;

		// 			$product_var_tpl = array(
		// 				'reference' => $product['reference'],
		// 				'name' => $product['name'].(isset($product['attributes']) ? ' - '.$product['attributes'] : ''),
		// 				'unit_price' => Tools::displayPrice($product_price, $this->context->currency, false),
		// 				'price' => Tools::displayPrice($product_price * $product['quantity'], $this->context->currency, false),
		// 				'quantity' => $product['quantity'],
		// 				'customization' => array()
		// 			);

		// 			$customized_datas = Product::getAllCustomizedDatas((int)$order->id_cart);
		// 			if (isset($customized_datas[$product['id_product']][$product['id_product_attribute']]))
		// 			{
		// 				$product_var_tpl['customization'] = array();
		// 				foreach ($customized_datas[$product['id_product']][$product['id_product_attribute']][$order->id_address_delivery] as $customization)
		// 				{
		// 					$customization_text = '';
		// 					if (isset($customization['datas'][Product::CUSTOMIZE_TEXTFIELD]))
		// 						foreach ($customization['datas'][Product::CUSTOMIZE_TEXTFIELD] as $text)
		// 							$customization_text .= $text['name'].': '.$text['value'].'<br />';

		// 					if (isset($customization['datas'][Product::CUSTOMIZE_FILE]))
		// 						$customization_text .= sprintf(Tools::displayError('%d image(s)'), count($customization['datas'][Product::CUSTOMIZE_FILE])).'<br />';

		// 					$customization_quantity = (int)$product['customization_quantity'];

		// 					$product_var_tpl['customization'][] = array(
		// 						'customization_text' => $customization_text,
		// 						'customization_quantity' => $customization_quantity,
		// 						'quantity' => Tools::displayPrice($customization_quantity * $product_price, $this->context->currency, false)
		// 					);
		// 				}
		// 			}

		// 			$product_var_tpl_list[] = $product_var_tpl;
		// 			// Check if is not a virutal product for the displaying of shipping
		// 			if (!$product['is_virtual'])
		// 				$virtual_product &= false;

		// 		} // end foreach ($products)

		// 		$product_list_txt = '';
		// 		$product_list_html = '';
		// 		if (count($product_var_tpl_list) > 0)
		// 		{
		// 			$product_list_txt = $this->getEmailTemplateContent('order_conf_product_list.txt', Mail::TYPE_TEXT, $product_var_tpl_list);
		// 			$product_list_html = $this->getEmailTemplateContent('order_conf_product_list.tpl', Mail::TYPE_HTML, $product_var_tpl_list);
		// 		}

		// 		$cart_rules_list = array();
		// 		$total_reduction_value_ti = 0;
		// 		$total_reduction_value_tex = 0;
		// 		foreach ($cart_rules as $cart_rule)
		// 		{
		// 			$package = array('id_carrier' => $order->id_carrier, 'id_address' => $order->id_address_delivery, 'products' => $order->product_list);
		// 			$values = array(
		// 				'tax_incl' => $cart_rule['obj']->getContextualValue(true, $this->context, CartRule::FILTER_ACTION_ALL_NOCAP, $package),
		// 				'tax_excl' => $cart_rule['obj']->getContextualValue(false, $this->context, CartRule::FILTER_ACTION_ALL_NOCAP, $package)
		// 			);

		// 			// If the reduction is not applicable to this order, then continue with the next one
		// 			if (!$values['tax_excl'])
		// 				continue;

		// 			// IF
		// 			//     This is not multi-shipping
		// 			//     The value of the voucher is greater than the total of the order
		// 			//     Partial use is allowed
		// 			//     This is an "amount" reduction, not a reduction in % or a gift
		// 			// THEN
		// 			//     The voucher is cloned with a new value corresponding to the remainder
		// 			if (count($order_list) == 1 && $values['tax_incl'] > ($order->total_products_wt - $total_reduction_value_ti) && $cart_rule['obj']->partial_use == 1 && $cart_rule['obj']->reduction_amount > 0)
		// 			{
		// 				// Create a new voucher from the original
		// 				$voucher = new CartRule($cart_rule['obj']->id); // We need to instantiate the CartRule without lang parameter to allow saving it
		// 				unset($voucher->id);

		// 				// Set a new voucher code
		// 				$voucher->code = empty($voucher->code) ? substr(md5($order->id.'-'.$order->id_customer.'-'.$cart_rule['obj']->id), 0, 16) : $voucher->code.'-2';
		// 				if (preg_match('/\-([0-9]{1,2})\-([0-9]{1,2})$/', $voucher->code, $matches) && $matches[1] == $matches[2])
		// 					$voucher->code = preg_replace('/'.$matches[0].'$/', '-'.(intval($matches[1]) + 1), $voucher->code);

		// 				// Set the new voucher value
		// 				if ($voucher->reduction_tax)
		// 				{
		// 					$voucher->reduction_amount = ($total_reduction_value_ti + $values['tax_incl']) - $order->total_products_wt;

		// 					// Add total shipping amout only if reduction amount > total shipping
		// 					if ($voucher->free_shipping == 1 && $voucher->reduction_amount >= $order->total_shipping_tax_incl)
		// 						$voucher->reduction_amount -= $order->total_shipping_tax_incl;
		// 				}
		// 				else
		// 				{
		// 					$voucher->reduction_amount =  ($total_reduction_value_tex + $values['tax_excl']) - $order->total_products;

		// 					// Add total shipping amout only if reduction amount > total shipping
		// 					if ($voucher->free_shipping == 1 && $voucher->reduction_amount >= $order->total_shipping_tax_excl)
		// 						$voucher->reduction_amount -= $order->total_shipping_tax_excl;
		// 				}
		// 				if ($voucher->reduction_amount <= 0)
		// 					continue;

		// 				$voucher->id_customer = $order->id_customer;
		// 				$voucher->quantity = 1;
		// 				$voucher->quantity_per_user = 1;
		// 				$voucher->free_shipping = 0;
		// 				if ($voucher->add())
		// 				{
		// 					// If the voucher has conditions, they are now copied to the new voucher
		// 					CartRule::copyConditions($cart_rule['obj']->id, $voucher->id);

		// 					$params = array(
		// 						'{voucher_amount}' => Tools::displayPrice($voucher->reduction_amount, $this->context->currency, false),
		// 						'{voucher_num}' => $voucher->code,
		// 						'{firstname}' => $this->context->customer->firstname,
		// 						'{lastname}' => $this->context->customer->lastname,
		// 						'{id_order}' => $order->reference,
		// 						'{order_name}' => $order->getUniqReference()
		// 					);
		// 					Mail::Send(
		// 						(int)$order->id_lang,
		// 						'voucher',
		// 						sprintf(Mail::l('New voucher for your order %s', (int)$order->id_lang), $order->reference),
		// 						$params,
		// 						$this->context->customer->email,
		// 						$this->context->customer->firstname.' '.$this->context->customer->lastname,
		// 						null, null, null, null, _PS_MAIL_DIR_, false, (int)$order->id_shop
		// 					);
		// 				}

		// 				$values['tax_incl'] = $order->total_products_wt - $total_reduction_value_ti;
		// 				$values['tax_excl'] = $order->total_products - $total_reduction_value_tex;

		// 			}
		// 			$total_reduction_value_ti += $values['tax_incl'];
		// 			$total_reduction_value_tex += $values['tax_excl'];

		// 			$order->addCartRule($cart_rule['obj']->id, $cart_rule['obj']->name, $values, 0, $cart_rule['obj']->free_shipping);

		// 			if ($id_order_state != Configuration::get('PS_OS_ERROR') && $id_order_state != Configuration::get('PS_OS_CANCELED') && !in_array($cart_rule['obj']->id, $cart_rule_used))
		// 			{
		// 				$cart_rule_used[] = $cart_rule['obj']->id;

		// 				// Create a new instance of Cart Rule without id_lang, in order to update its quantity
		// 				$cart_rule_to_update = new CartRule($cart_rule['obj']->id);
		// 				$cart_rule_to_update->quantity = max(0, $cart_rule_to_update->quantity - 1);
		// 				$cart_rule_to_update->update();
		// 			}

		// 			$cart_rules_list[] = array(
		// 				'voucher_name' => $cart_rule['obj']->name,
		// 				'voucher_reduction' => ($values['tax_incl'] != 0.00 ? '-' : '').Tools::displayPrice($values['tax_incl'], $this->context->currency, false)
		// 			);
		// 		}

		// 		$cart_rules_list_txt = '';
		// 		$cart_rules_list_html = '';
		// 		if (count($cart_rules_list) > 0)
		// 		{
		// 			$cart_rules_list_txt = $this->getEmailTemplateContent('order_conf_cart_rules.txt', Mail::TYPE_TEXT, $cart_rules_list);
		// 			$cart_rules_list_html = $this->getEmailTemplateContent('order_conf_cart_rules.tpl', Mail::TYPE_HTML, $cart_rules_list);
		// 		}

		// 		// Specify order id for message
		// 		$old_message = Message::getMessageByCartId((int)$this->context->cart->id);
		// 		if ($old_message)
		// 		{
		// 			$update_message = new Message((int)$old_message['id_message']);
		// 			$update_message->id_order = (int)$order->id;
		// 			$update_message->update();

		// 			// Add this message in the customer thread
		// 			$customer_thread = new CustomerThread();
		// 			$customer_thread->id_contact = 0;
		// 			$customer_thread->id_customer = (int)$order->id_customer;
		// 			$customer_thread->id_shop = (int)$this->context->shop->id;
		// 			$customer_thread->id_order = (int)$order->id;
		// 			$customer_thread->id_lang = (int)$this->context->language->id;
		// 			$customer_thread->email = $this->context->customer->email;
		// 			$customer_thread->status = 'open';
		// 			$customer_thread->token = Tools::passwdGen(12);
		// 			$customer_thread->add();

		// 			$customer_message = new CustomerMessage();
		// 			$customer_message->id_customer_thread = $customer_thread->id;
		// 			$customer_message->id_employee = 0;
		// 			$customer_message->message = $update_message->message;
		// 			$customer_message->private = 0;

		// 			if (!$customer_message->add())
		// 				$this->errors[] = Tools::displayError('An error occurred while saving message');
		// 		}

		// 		if (self::DEBUG_MODE)
		// 			PrestaShopLogger::addLog('PaymentModule::validateOrder - Hook validateOrder is about to be called', 1, null, 'Cart', (int)$id_cart, true);

		// 		// Hook validate order
		// 		Hook::exec('actionValidateOrder', array(
		// 			'cart' => $this->context->cart,
		// 			'order' => $order,
		// 			'customer' => $this->context->customer,
		// 			'currency' => $this->context->currency,
		// 			'orderStatus' => $order_status
		// 		));

		// 		foreach ($this->context->cart->getProducts() as $product)
		// 			if ($order_status->logable)
		// 				ProductSale::addProductSale((int)$product['id_product'], (int)$product['cart_quantity']);

		// 		if (self::DEBUG_MODE)
		// 			PrestaShopLogger::addLog('PaymentModule::validateOrder - Order Status is about to be added', 1, null, 'Cart', (int)$id_cart, true);

		// 		// Set the order status
		// 		$new_history = new OrderHistory();
		// 		$new_history->id_order = (int)$order->id;
		// 		$new_history->changeIdOrderState((int)$id_order_state, $order, true);
		// 		$new_history->addWithemail(true, $extra_vars);

		// 		// Switch to back order if needed
		// 		if (Configuration::get('PS_STOCK_MANAGEMENT') && $order_detail->getStockState())
		// 		{
		// 			$history = new OrderHistory();
		// 			$history->id_order = (int)$order->id;
		// 			$history->changeIdOrderState(Configuration::get($order->valid ? 'PS_OS_OUTOFSTOCK_PAID' : 'PS_OS_OUTOFSTOCK_UNPAID'), $order, true);
		// 			$history->addWithemail();
		// 		}

		// 		unset($order_detail);

		// 		// Order is reloaded because the status just changed
		// 		$order = new Order($order->id);

		// 		// Send an e-mail to customer (one order = one email)
		// 		if ($id_order_state != Configuration::get('PS_OS_ERROR') && $id_order_state != Configuration::get('PS_OS_CANCELED') && $this->context->customer->id)
		// 		{
		// 			$invoice = new Address($order->id_address_invoice);
		// 			$delivery = new Address($order->id_address_delivery);
		// 			$delivery_state = $delivery->id_state ? new State($delivery->id_state) : false;
		// 			$invoice_state = $invoice->id_state ? new State($invoice->id_state) : false;

		// 			$data = array(
		// 			'{firstname}' => $this->context->customer->firstname,
		// 			'{lastname}' => $this->context->customer->lastname,
		// 			'{email}' => $this->context->customer->email,
		// 			'{delivery_block_txt}' => $this->_getFormatedAddress($delivery, "\n"),
		// 			'{invoice_block_txt}' => $this->_getFormatedAddress($invoice, "\n"),
		// 			'{delivery_block_html}' => $this->_getFormatedAddress($delivery, '<br />', array(
		// 				'firstname'	=> '<span style="font-weight:bold;">%s</span>',
		// 				'lastname'	=> '<span style="font-weight:bold;">%s</span>'
		// 			)),
		// 			'{invoice_block_html}' => $this->_getFormatedAddress($invoice, '<br />', array(
		// 					'firstname'	=> '<span style="font-weight:bold;">%s</span>',
		// 					'lastname'	=> '<span style="font-weight:bold;">%s</span>'
		// 			)),
		// 			'{delivery_company}' => $delivery->company,
		// 			'{delivery_firstname}' => $delivery->firstname,
		// 			'{delivery_lastname}' => $delivery->lastname,
		// 			'{delivery_address1}' => $delivery->address1,
		// 			'{delivery_address2}' => $delivery->address2,
		// 			'{delivery_city}' => $delivery->city,
		// 			'{delivery_postal_code}' => $delivery->postcode,
		// 			'{delivery_country}' => $delivery->country,
		// 			'{delivery_state}' => $delivery->id_state ? $delivery_state->name : '',
		// 			'{delivery_phone}' => ($delivery->phone) ? $delivery->phone : $delivery->phone_mobile,
		// 			'{delivery_other}' => $delivery->other,
		// 			'{invoice_company}' => $invoice->company,
		// 			'{invoice_vat_number}' => $invoice->vat_number,
		// 			'{invoice_firstname}' => $invoice->firstname,
		// 			'{invoice_lastname}' => $invoice->lastname,
		// 			'{invoice_address2}' => $invoice->address2,
		// 			'{invoice_address1}' => $invoice->address1,
		// 			'{invoice_city}' => $invoice->city,
		// 			'{invoice_postal_code}' => $invoice->postcode,
		// 			'{invoice_country}' => $invoice->country,
		// 			'{invoice_state}' => $invoice->id_state ? $invoice_state->name : '',
		// 			'{invoice_phone}' => ($invoice->phone) ? $invoice->phone : $invoice->phone_mobile,
		// 			'{invoice_other}' => $invoice->other,
		// 			'{order_name}' => $order->getUniqReference(),
		// 			'{date}' => Tools::displayDate(date('Y-m-d H:i:s'), null, 1),
		// 			'{carrier}' => ($virtual_product || !isset($carrier->name)) ? Tools::displayError('No carrier') : $carrier->name,
		// 			'{payment}' => Tools::substr($order->payment, 0, 32),
		// 			'{products}' => $product_list_html,
		// 			'{products_txt}' => $product_list_txt,
		// 			'{discounts}' => $cart_rules_list_html,
		// 			'{discounts_txt}' => $cart_rules_list_txt,
		// 			'{total_paid}' => Tools::displayPrice($order->total_paid, $this->context->currency, false),
		// 			'{total_products}' => Tools::displayPrice($order->total_paid - $order->total_shipping - $order->total_wrapping + $order->total_discounts, $this->context->currency, false),
		// 			'{total_discounts}' => Tools::displayPrice($order->total_discounts, $this->context->currency, false),
		// 			'{total_shipping}' => Tools::displayPrice($order->total_shipping, $this->context->currency, false),
		// 			'{total_wrapping}' => Tools::displayPrice($order->total_wrapping, $this->context->currency, false),
		// 			'{total_tax_paid}' => Tools::displayPrice(($order->total_products_wt - $order->total_products) + ($order->total_shipping_tax_incl - $order->total_shipping_tax_excl), $this->context->currency, false));

		// 			if (is_array($extra_vars))
		// 				$data = array_merge($data, $extra_vars);

		// 			// Join PDF invoice
		// 			if ((int)Configuration::get('PS_INVOICE') && $order_status->invoice && $order->invoice_number)
		// 			{
		// 				$pdf = new PDF($order->getInvoicesCollection(), PDF::TEMPLATE_INVOICE, $this->context->smarty);
		// 				$file_attachement['content'] = $pdf->render(false);
		// 				$file_attachement['name'] = Configuration::get('PS_INVOICE_PREFIX', (int)$order->id_lang, null, $order->id_shop).sprintf('%06d', $order->invoice_number).'.pdf';
		// 				$file_attachement['mime'] = 'application/pdf';
		// 			}
		// 			else
		// 				$file_attachement = null;

		// 			if (self::DEBUG_MODE)
		// 				PrestaShopLogger::addLog('PaymentModule::validateOrder - Mail is about to be sent', 1, null, 'Cart', (int)$id_cart, true);

		// 			if (Validate::isEmail($this->context->customer->email))
		// 				Mail::Send(
		// 					(int)$order->id_lang,
		// 					'order_conf',
		// 					Mail::l('Order confirmation', (int)$order->id_lang),
		// 					$data,
		// 					$this->context->customer->email,
		// 					$this->context->customer->firstname.' '.$this->context->customer->lastname,
		// 					null,
		// 					null,
		// 					$file_attachement,
		// 					null, _PS_MAIL_DIR_, false, (int)$order->id_shop
		// 				);
		// 		}

		// 		// updates stock in shops
		// 		if (Configuration::get('PS_ADVANCED_STOCK_MANAGEMENT'))
		// 		{
		// 			$product_list = $order->getProducts();
		// 			foreach ($product_list as $product)
		// 			{
		// 				// if the available quantities depends on the physical stock
		// 				if (StockAvailable::dependsOnStock($product['product_id']))
		// 				{
		// 					// synchronizes
		// 					StockAvailable::synchronize($product['product_id'], $order->id_shop);
		// 				}
		// 			}
		// 		}
		// 	}
		// 	else
		// 	{
		// 		$error = Tools::displayError('Order creation failed');
		// 		PrestaShopLogger::addLog($error, 4, '0000002', 'Cart', intval($order->id_cart));
		// 		die($error);
		// 	}
		// } // End foreach $order_detail_list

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

			// 获取未使用的虚拟产品账号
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
				$new_history = new OrderHistory();
				$new_history->id_order = (int)$order->id;
				$new_history->changeIdOrderState($id_order_state, $order, true);
				$new_history->addWithemail(true, array(
					'product_username' => $virtual_product['product_username'],
					'product_password' => $virtual_product['product_password']
				));
			}

    		return $order->reference;
			
		}
		else {
			return false;
		}
		// }
		// else
		// {
		// 	$error = Tools::displayError('Cart cannot be loaded or an order has already been placed using this cart');
		// 	PrestaShopLogger::addLog($error, 4, '0000001', 'Cart', intval($this->context->cart->id));
		// 	die($error);
		// }

		// var_dump("validate order end");
		// die;
	}

	// public function getProductList() {
	// 	static $cache = array();
	
	// 	// 如果缓存存在并且未刷新，则直接返回缓存结果
	// 	if (isset($cache[$this->id]) && !$flush) {
	// 		return $cache[$this->id];
	// 	}
	
	// 	// 获取购物车中的产品列表
	// 	$product_list = $this->getProducts();
	
	// 	// 将产品列表保存到缓存中并返回
	// 	$cache[$this->id] = $product_list;
	// 	return $product_list;
	// }

	// public function getProductById($id_product)
	// {
		
	// 	$this->context = Context::getContext();

	// 	var_dump("this context");
	// 	var_dump($this->context);
	// 	// $id_lang = $this->context->id_lang;
	// 	// $id_lang = $this->context->language->id;
	// 	$id_lang = 1;
	// 	var_dump("id lang");
	// 	var_dump($id_lang);
	// 	// die;
	// 	// Build query
	// 	$sql = new DbQuery();

	// 	// Build SELECT
	// 	$sql->select('cp.`id_product_attribute`, cp.`id_product`, cp.`quantity` AS cart_quantity, cp.id_shop, pl.`name`, p.`is_virtual`, p.`quantity` AS product_quantity,
	// 						pl.`description_short`, pl.`available_now`, pl.`available_later`, product_shop.`id_category_default`, p.`id_supplier`,
	// 						p.`id_manufacturer`, product_shop.`on_sale`, product_shop.`ecotax`, product_shop.`additional_shipping_cost`,
	// 						product_shop.`available_for_order`, product_shop.`price`, product_shop.`active`, product_shop.`unity`, product_shop.`unit_price_ratio`,
	// 						stock.`quantity` AS quantity_available, p.`width`, p.`height`, p.`depth`, stock.`out_of_stock`, p.`weight`,
	// 						p.`date_add`, p.`date_upd`, IFNULL(stock.quantity, 0) as quantity, pl.`link_rewrite`, cl.`link_rewrite` AS category,
	// 						CONCAT(LPAD(cp.`id_product`, 10, 0), LPAD(IFNULL(cp.`id_product_attribute`, 0), 10, 0), IFNULL(cp.`id_address_delivery`, 0)) AS unique_id, cp.id_address_delivery,
	// 						product_shop.advanced_stock_management, ps.product_supplier_reference supplier_reference, IFNULL(sp.`reduction_type`, 0) AS reduction_type');
		
	// 	// Build FROM
	// 	$sql->from('cart_product', 'cp');

		

	// 	// Build JOIN
	// 	$sql->leftJoin('product', 'p', 'p.`id_product` = cp.`id_product`');
	// 	$sql->innerJoin('product_shop', 'product_shop', '(product_shop.`id_shop` = cp.`id_shop` AND product_shop.`id_product` = p.`id_product`)');
	// 	$sql->leftJoin('product_lang', 'pl', '
	// 		p.`id_product` = pl.`id_product`
	// 		AND pl.`id_lang` = '.(int)$id_lang
	// 	);

	// 	// AND pl.`id_lang` = '.(int)$this->id_lang.Shop::addSqlRestrictionOnLang('pl', 'cp.id_shop')

	// 	$sql->leftJoin('category_lang', 'cl', '
	// 		product_shop.`id_category_default` = cl.`id_category`
	// 		AND cl.`id_lang` = '.(int)$this->id_lang.Shop::addSqlRestrictionOnLang('cl', 'cp.id_shop') );
			
	// 	$sql->leftJoin('product_supplier', 'ps', 'ps.`id_product` = cp.`id_product` AND ps.`id_product_attribute` = cp.`id_product_attribute` AND ps.`id_supplier` = p.`id_supplier`'); 
	// 	$sql->leftJoin('specific_price', 'sp', 'sp.`id_product` = cp.`id_product`'); 
	// 	// AND 'sp.`id_shop` = cp.`id_shop` 
	// 	// @todo test if everything is ok, then refactorise call of this method 
	// 	$sql->join(Product::sqlStock('cp', 'cp')); // Build WHERE clauses 
	// 	$sql->where('cp.`id_product` = '.(int)$id_product); $sql->where('p.`id_product` IS NOT NULL'); 
	// 	// Build GROUP BY 
	// 	$sql->groupBy('unique_id'); 
	// 	// Build ORDER BY 
	// 	$sql->orderBy('cp.`date_add`, p.`id_product`, cp.`id_product_attribute` ASC LIMIT 1'); 
	// 	// $sql->orderBy('cp.`date_add`, p.`id_product`, cp.`id_product_attribute` ASC');

	// 	// Execute query 
		
	// 	// var_dump("get product sql");
	// 	// var_dump($sql);

	// 	$result = Db::getInstance()->executeS($sql); // If no result found, return empty array 
	// 	if (empty($result)) { 
			
	// 		return array(); 
	// 	} 
		
	// 	// Return the first result (since it should be only one) 
		
	// 	return $result; 

	// }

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


	
	
}
