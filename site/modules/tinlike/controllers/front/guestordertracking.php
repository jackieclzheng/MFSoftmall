<?php

class TinlikeGuestOrderTrackingModuleFrontController extends ModuleFrontController
{
    public $ssl = true;
    public $php_self = 'guestordertracking';

    /**
     * 初始化guest订单跟踪控制器
     * @see FrontController::init()
     */
    public function init()
    {
        parent::init();
        if ($this->context->customer->isLogged())
            Tools::redirect('history.php');
    }

    /**
     * 处理表单提交
     * @see FrontController::postProcess()
     */
    public function postProcess()
    {
        if (Tools::isSubmit('submitGuestOrderTracking'))
        {
            $email = Tools::getValue('email');

            if (empty($email))
                $this->errors[] = Tools::displayError('请提供有效的邮箱地址。');
            elseif (!Validate::isEmail($email))
                $this->errors[] = Tools::displayError('请输入有效的邮箱地址。');
            else
            {
                // 查询guest订单 - 只基于邮箱查询
                $orders = $this->getGuestOrdersByEmail($email);
                
                if (!$orders || count($orders) == 0)
                    $this->errors[] = Tools::displayError('该邮箱下没有找到任何订单。');
                else
                {
                    $this->assignGuestOrderTracking($orders);
                }
            }
        }
    }

    /**
     * 初始化内容
     * @see FrontController::initContent()
     */
    public function initContent()
    {
        parent::initContent();

        /* 防止暴力攻击 */
        if (count($this->errors))
            sleep(1);

        // 检查是否有从URL传递过来的邮箱参数
        $emailFromUrl = Tools::getValue('email');
        if ($emailFromUrl && Validate::isEmail($emailFromUrl)) {
            // 自动查询该邮箱下的订单
            $orders = $this->getGuestOrdersByEmail($emailFromUrl);
            if ($orders && count($orders) > 0) {
                $this->assignGuestOrderTracking($orders);
            }
        }

        $this->context->smarty->assign(array(
            'action' => $this->context->link->getModuleLink($this->module->name, 'guestordertracking'),
            'errors' => $this->errors,
            'emailFromUrl' => $emailFromUrl,
        ));
        
        $this->setTemplate('guestordertracking.tpl');
    }

    /**
     * 通过邮箱查询guest订单列表
     */
    protected function getGuestOrdersByEmail($email)
    {
        $sql = "SELECT DISTINCT o.id_order, o.reference, o.date_add, o.total_paid, o.payment, o.id_currency, o.current_state
                FROM " . _DB_PREFIX_ . "orders o 
                LEFT JOIN " . _DB_PREFIX_ . "order_detail od ON o.id_order = od.id_order 
                WHERE od.customer_email = '" . pSQL($email) . "' 
                AND o.id_customer = 0
                ORDER BY o.date_add DESC";

        $results = Db::getInstance()->executeS($sql);
        
        if ($results) {
            $orders = array();
            foreach ($results as $result) {
                $order = new Order($result['id_order']);
                if (Validate::isLoadedObject($order)) {
                    // 获取订单状态信息
                    $order_state = new OrderState($order->current_state, $this->context->language->id);
                    $order->order_state = $order_state->name;
                    $order->order_state_color = $order_state->color;
                    $orders[] = $order;
                }
            }
            return $orders;
        }
        
        return false;
    }

    /**
     * 分配订单跟踪信息到模板
     */
    protected function assignGuestOrderTracking($orders)
    {
        // 记录查询日志
        $email = Tools::getValue('email');
        $orderCount = count($orders);
        PrestaShopLogger::addLog('Guest order tracking: found ' . $orderCount . ' orders for email: ' . $email, 1);
        
        // 处理订单列表
        $processedOrders = array();
        foreach ($orders as $order) {
            // 获取订单状态
            $order->id_order_state = (int)$order->getCurrentState();
            $order->invoice = (OrderState::invoiceAvailable((int)$order->id_order_state) && $order->invoice_number);
            $order->order_history = $order->getHistory((int)$this->context->language->id, false, true);
            
            // 获取承运商信息
            $order->carrier = new Carrier((int)$order->id_carrier, (int)$order->id_lang);
            
            // 获取地址信息
            $order->address_invoice = new Address((int)$order->id_address_invoice);
            $order->address_delivery = new Address((int)$order->id_address_delivery);
            
            // 获取货币信息
            $order->currency = new Currency($order->id_currency);
            
            // 获取产品信息
            $order->products = $order->getProducts();
            
            // 获取虚拟产品账号信息
            $sql = "SELECT vp.product_username, vp.product_password, vp.additional_info 
                    FROM " . _DB_PREFIX_ . "order_detail od 
                    LEFT JOIN " . _DB_PREFIX_ . "virtual_product vp ON od.id_virtual_product = vp.id_virtual_product 
                    WHERE od.id_order = " . (int)$order->id;
            
            $virtual_products = Db::getInstance()->executeS($sql);
            $order->virtual_products = $virtual_products;
            
            $processedOrders[] = $order;
        }
        
        $this->context->smarty->assign(array(
            'orders' => $processedOrders,
            'invoiceAllowed' => (int)Configuration::get('PS_INVOICE'),
            'is_guest' => true,
        ));
    }

    public function setMedia()
    {
        parent::setMedia();
        $this->addCSS(_THEME_CSS_DIR_.'history.css');
        $this->addCSS(_THEME_CSS_DIR_.'addresses.css');
    }
}