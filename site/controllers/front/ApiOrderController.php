<?php
require_once 'ApiBaseController.php';

class ApiOrderController extends ApiBaseController
{
    public function postProcess()
    {
        $action = Tools::getValue('action');
        
        switch ($action) {
            case 'create':
                $this->createGuestOrder();
                break;
            case 'detail':
                $this->getOrderDetail();
                break;
            case 'track':
                $this->trackOrder();
                break;
            default:
                $this->returnError('Invalid action');
        }
    }
    
    private function createGuestOrder()
    {
        // 获取订单数据
        $products = Tools::getValue('products'); // 商品数组
        $customer_info = Tools::getValue('customer');
        $address_info = Tools::getValue('address');
        $payment_method = Tools::getValue('payment_method', 'cod');
        
        // 验证必要数据
        if (\!$products || \!is_array($products) || empty($products)) {
            $this->returnError('Products are required');
        }
        
        if (\!$this->validateCustomerInfo($customer_info)) {
            $this->returnError('Customer information is required');
        }
        
        if (\!$this->validateAddressInfo($address_info)) {
            $this->returnError('Address information is required');
        }
        
        try {
            // 创建临时地址用于订单
            $address = $this->createGuestOrderAddress($address_info);
            
            // 创建guest购物车（id_customer = 0）
            $cart = $this->createGuestCart($products, $address['id_address']);
            
            // 计算订单总额
            $order_total = $this->calculateOrderTotal($products);
            
            // 创建guest订单
            $order_id = $this->createGuestOrder_Internal($cart, $order_total, $payment_method, $customer_info);
            
            if (\!$order_id) {
                $this->returnError('Failed to create order');
            }
            
            $order = new Order($order_id);
            
            $order_data = [
                'id' => $order->id,
                'reference' => $order->reference,
                'total' => (float)$order->total_paid,
                'payment_method' => $payment_method,
                'created_at' => $order->date_add,
                'tracking_info' => [
                    'order_id' => $order->id,
                    'order_reference' => $order->reference,
                    'email' => $customer_info['email'],
                    'tracking_url' => $this->context->link->getModuleLink('tinlike', 'guestordertracking')
                ]
            ];
            
            // 如果是微信支付，返回支付信息
            if ($payment_method == 'wechatpay' || $payment_method == 'tinlike') {
                $order_data['payment_info'] = [
                    'payment_url' => $this->context->link->getModuleLink($payment_method, 'payment', [
                        'order_id' => $order->id,
                        'key' => $order->secure_key
                    ])
                ];
            }
            
            $this->returnSuccess($order_data, 'Order created successfully');
            
        } catch (Exception $e) {
            $this->returnError('Order creation failed: ' . $e->getMessage());
        }
    }
    
    private function validateCustomerInfo($customer_info)
    {
        $required_fields = ['firstname', 'lastname', 'email'];
        
        if (\!is_array($customer_info)) {
            return false;
        }
        
        foreach ($required_fields as $field) {
            if (empty($customer_info[$field])) {
                return false;
            }
        }
        
        return Validate::isEmail($customer_info['email']);
    }
    
    private function validateAddressInfo($address_info)
    {
        $required_fields = ['address1', 'city', 'phone'];
        
        if (\!is_array($address_info)) {
            return false;
        }
        
        foreach ($required_fields as $field) {
            if (empty($address_info[$field])) {
                return false;
            }
        }
        
        return true;
    }
    
    private function createGuestOrderAddress($address_info)
    {
        $address = new Address();
        $address->id_customer = 0; // Guest订单地址的customer_id为0
        $address->firstname = $address_info['firstname'];
        $address->lastname = $address_info['lastname'];
        $address->address1 = $address_info['address1'];
        $address->address2 = $address_info['address2'] ?? '';
        $address->city = $address_info['city'];
        $address->phone = $address_info['phone'];
        $address->id_country = $address_info['id_country'] ?? 1; // 默认国家
        $address->id_state = $address_info['id_state'] ?? 0;
        $address->postcode = $address_info['postcode'] ?? '';
        $address->alias = 'Guest Order Address';
        $address->add();
        
        return ['id_address' => $address->id];
    }
    
    private function createGuestCart($products, $id_address)
    {
        $cart = new Cart();
        $cart->id_customer = 0; // Guest购物车的customer_id为0
        $cart->id_address_delivery = $id_address;
        $cart->id_address_invoice = $id_address;
        $cart->id_lang = $this->context->language->id;
        $cart->id_currency = $this->context->currency->id;
        $cart->add();
        
        // 添加商品到购物车
        foreach ($products as $product) {
            $id_product = (int)$product['id_product'];
            $qty = (int)$product['qty'];
            
            if ($id_product && $qty > 0) {
                $cart->updateQty($qty, $id_product);
            }
        }
        
        $cart->update();
        
        return $cart;
    }
    
    private function calculateOrderTotal($products)
    {
        $total = 0;
        
        foreach ($products as $product) {
            $id_product = (int)$product['id_product'];
            $qty = (int)$product['qty'];
            
            $product_obj = new Product($id_product, true, $this->context->language->id);
            if (Validate::isLoadedObject($product_obj)) {
                $price = $product_obj->getPrice();
                $total += $price * $qty;
            }
        }
        
        return $total;
    }
    
    private function createGuestOrder_Internal($cart, $order_total, $payment_method, $customer_info)
    {
        // 使用PaymentModule创建订单
        $payment_module = Module::getInstanceByName($payment_method);
        if (\!$payment_module) {
            // 如果支付模块不存在，使用默认方式
            $payment_module = new PaymentModule();
        }
        
        $order_state = Configuration::get('PS_OS_PREPARATION'); // 订单准备中状态
        
        $order_id = $payment_module->validateOrder(
            $cart->id,
            $order_state,
            $order_total,
            $payment_method,
            null,
            array(),
            null,
            false,
            0  // Guest订单的customer_id为0
        );
        
        // 更新订单详情中的邮箱信息
        if ($payment_module->currentOrder) {
            $this->updateOrderDetailWithEmail($payment_module->currentOrder, $customer_info['email']);
        }
        
        return $payment_module->currentOrder;
    }
    
    private function updateOrderDetailWithEmail($order_id, $email)
    {
        // 更新order_detail表中的customer_email字段
        $sql = 'UPDATE '._DB_PREFIX_.'order_detail 
                SET customer_email = "'.pSQL($email).'"
                WHERE id_order = '.(int)$order_id;
        
        Db::getInstance()->execute($sql);
    }
    
    private function getOrderDetail()
    {
        $order_reference = Tools::getValue('order_reference');
        $email = Tools::getValue('email');
        
        if (\!$order_reference || \!$email) {
            $this->returnError('Order reference and email are required');
        }
        
        // 使用与guestordertracking相同的查询逻辑
        $sql = "SELECT o.*, od.customer_email 
                FROM " . _DB_PREFIX_ . "orders o 
                LEFT JOIN " . _DB_PREFIX_ . "order_detail od ON o.id_order = od.id_order 
                WHERE o.reference = '" . pSQL($order_reference) . "' 
                AND od.customer_email = '" . pSQL($email) . "' 
                AND o.id_customer = 0
                LIMIT 1";
                
        $order_data = Db::getInstance()->getRow($sql);
        
        if (\!$order_data) {
            $this->returnError('Order not found', 404);
        }
        
        $order = new Order($order_data['id_order']);
        $order_details = $order->getOrderDetailList();
        
        // 获取虚拟产品信息
        $virtual_products_sql = "SELECT vp.product_username, vp.product_password, vp.additional_info, od.product_name
                                FROM " . _DB_PREFIX_ . "order_detail od 
                                LEFT JOIN " . _DB_PREFIX_ . "virtual_product vp ON od.id_virtual_product = vp.id_virtual_product 
                                WHERE od.id_order = " . (int)$order->id;
        
        $virtual_products = Db::getInstance()->executeS($virtual_products_sql);
        
        $formatted_order = [
            'id' => $order->id,
            'reference' => $order->reference,
            'total' => (float)$order->total_paid,
            'status' => $this->getOrderStatusName($order->getCurrentState()),
            'created_at' => $order->date_add,
            'products' => [],
            'virtual_products' => $virtual_products,
            'order_history' => $order->getHistory((int)$this->context->language->id, false, true)
        ];
        
        foreach ($order_details as $detail) {
            $formatted_order['products'][] = [
                'name' => $detail['product_name'],
                'quantity' => (int)$detail['product_quantity'],
                'price' => (float)$detail['unit_price_tax_incl'],
                'total' => (float)$detail['total_price_tax_incl']
            ];
        }
        
        $this->returnSuccess($formatted_order);
    }
    
    private function trackOrder()
    {
        $order_reference = Tools::getValue('order_reference');
        $email = Tools::getValue('email');
        
        if (\!$order_reference || \!$email) {
            $this->returnError('Order reference and email are required');
        }
        
        // 防暴力攻击延迟
        if (\!Validate::isEmail($email)) {
            sleep(1);
            $this->returnError('Invalid email format');
        }
        
        // 使用与guestordertracking相同的查询逻辑
        $sql = "SELECT o.id_order, o.reference, o.current_state, o.date_add
                FROM " . _DB_PREFIX_ . "orders o 
                LEFT JOIN " . _DB_PREFIX_ . "order_detail od ON o.id_order = od.id_order 
                WHERE o.reference = '" . pSQL($order_reference) . "' 
                AND od.customer_email = '" . pSQL($email) . "' 
                AND o.id_customer = 0
                LIMIT 1";
        
        $order_data = Db::getInstance()->getRow($sql);
        
        if (\!$order_data) {
            sleep(1); // 防暴力攻击延迟
            $this->returnError('Order not found', 404);
        }
        
        // 记录查询日志
        PrestaShopLogger::addLog('API Guest order tracking: ' . $order_reference . ' by email: ' . $email, 1);
        
        $this->returnSuccess([
            'order_id' => (int)$order_data['id_order'],
            'reference' => $order_data['reference'],
            'status' => $this->getOrderStatusName($order_data['current_state']),
            'created_at' => $order_data['date_add']
        ]);
    }
    
    private function getOrderStatusName($id_order_state)
    {
        $order_state = new OrderState($id_order_state, $this->context->language->id);
        return $order_state->name;
    }
}
EOF < /dev/null