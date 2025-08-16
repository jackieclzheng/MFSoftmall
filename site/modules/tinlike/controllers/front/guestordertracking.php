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
            $order_reference = Tools::getValue('order_reference');
            $email = Tools::getValue('email');

            if (empty($order_reference))
                $this->errors[] = Tools::displayError('请提供您的订单编号。');
            elseif (empty($email))
                $this->errors[] = Tools::displayError('请提供有效的邮箱地址。');
            elseif (!Validate::isEmail($email))
                $this->errors[] = Tools::displayError('请提供有效的邮箱地址。');
            else
            {
                // 查询guest订单
                $order_info = $this->getGuestOrderByReference($order_reference, $email);
                
                if (!$order_info)
                    $this->errors[] = Tools::displayError('找不到匹配的订单，请检查订单号和邮箱地址。');
                else
                {
                    $this->assignGuestOrderTracking($order_info);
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

        $this->context->smarty->assign(array(
            'action' => $this->context->link->getModuleLink($this->module->name, 'guestordertracking'),
            'errors' => $this->errors,
        ));
        
        $this->setTemplate('guestordertracking.tpl');
    }

    /**
     * 通过订单号和邮箱查询guest订单
     */
    protected function getGuestOrderByReference($order_reference, $email)
    {
        $sql = "SELECT o.*, od.customer_email 
                FROM " . _DB_PREFIX_ . "orders o 
                LEFT JOIN " . _DB_PREFIX_ . "order_detail od ON o.id_order = od.id_order 
                WHERE o.reference = '" . pSQL($order_reference) . "' 
                AND od.customer_email = '" . pSQL($email) . "' 
                AND o.id_customer = 0
                LIMIT 1";

        $result = Db::getInstance()->getRow($sql);
        
        if ($result) {
            // 获取订单详情
            $order = new Order($result['id_order']);
            if (Validate::isLoadedObject($order)) {
                return $order;
            }
        }
        
        return false;
    }

    /**
     * 分配订单跟踪信息到模板
     */
    protected function assignGuestOrderTracking($order)
    {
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
        
        // 获取订单状态信息
        $order_state = new OrderState($order->id_order_state, $this->context->language->id);
        
        // 记录查询日志
        PrestaShopLogger::addLog('Guest order tracking: ' . $order->reference . ' by email: ' . Tools::getValue('email'), 1);
        
        $this->context->smarty->assign(array(
            'order' => $order,
            'order_state' => $order_state,
            'virtual_products' => $virtual_products,
            'currency' => $order->currency,
            'products' => $order->products,
            'order_history' => $order->order_history,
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