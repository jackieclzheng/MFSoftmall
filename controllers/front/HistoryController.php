<?php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');

/*
* 2007-2015 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2015 PrestaShop SA
*  @license    http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

class HistoryControllerCore extends FrontController
{
	public $auth = true;
	public $php_self = 'history';
	public $authRedirection = 'history';
	public $ssl = true;

	public function setMedia()
	{
		parent::setMedia();
		$this->addCSS(array(
			_THEME_CSS_DIR_.'history.css',
			_THEME_CSS_DIR_.'addresses.css'
		));
		$this->addJS(array(
			_THEME_JS_DIR_.'history.js',
			_THEME_JS_DIR_.'tools.js' // retro compat themes 1.5
		));
		$this->addJqueryPlugin(array('scrollTo', 'footable','footable-sort'));
	}

	/**
	 * Assign template vars related to page content
	 * @see FrontController::initContent()
	 */
	public function initContent()
	{
		parent::initContent();

		if ($orders = Order::getCustomerOrders($this->context->customer->id))
			foreach ($orders as &$order)
			{
				$myOrder = new Order((int)$order['id_order']);
				if (Validate::isLoadedObject($myOrder))
					$order['virtual'] = $myOrder->isVirtual(false);
			}
		$this->context->smarty->assign(array(
			'orders' => $orders,
			'invoiceAllowed' => (int)Configuration::get('PS_INVOICE'),
			'reorderingAllowed' => !(int)Configuration::get('PS_DISALLOW_HISTORY_REORDERING'),
			'slowValidation' => Tools::isSubmit('slowvalidation')
		));

		// var_dump("history");
		// die;

		$this->setTemplate(_PS_THEME_DIR_.'history.tpl');
	}

	public function postProcess()
    {
        // 获取URL参数
        $orderAmount = Tools::getValue('orderAmount');
        $orderNumber = Tools::getValue('orderNumber');
        $charset = Tools::getValue('charset');
        $out_trade_no = Tools::getValue('out_trade_no');
        $method = Tools::getValue('method');
        $total_amount = Tools::getValue('total_amount');
        $sign = Tools::getValue('sign');
        $trade_no = Tools::getValue('trade_no');
        $auth_app_id = Tools::getValue('auth_app_id');
        $version = Tools::getValue('version');
        $app_id = Tools::getValue('app_id');
        $sign_type = Tools::getValue('sign_type');
        $seller_id = Tools::getValue('seller_id');
        $timestamp = Tools::getValue('timestamp');

        // 调用支付宝SDK进行签名验证
        $aop = new AopCertClient;
        $aop->alipayrsaPublicKey = $aop->getPublicKey('/path/to/alipayPublicCert.crt');
        $aop->isCheckAlipayPublicCert = true;
        $aop->appCertSN = $aop->getCertSN('/path/to/appPublicCert.crt');
        $aop->alipayRootCertSN = $aop->getRootCertSN('/path/to/alipayRootCert.crt');
        $aop->signType = 'RSA2';
        $aop->charset = 'utf-8';

        $params = $_GET;
        $valid = $aop->rsaCheckV2($params, $aop->alipayrsaPublicKey, $aop->signType);

        // 记录日志
        PrestaShopLogger::addLog('Alipay Verification: ' . ($valid ? 'Valid' : 'Invalid'), 1);
        PrestaShopLogger::addLog('Alipay Parameters: ' . json_encode($params), 1);

        // 验证签名是否成功
        if ($valid) {
            // 签名验证成功后的处理逻辑
            $orderId = Order::getOrderByCartId((int)$out_trade_no);
            $order = new Order($orderId);
            // 根据业务需求更新订单状态等
            $order->setCurrentState(Configuration::get('PS_OS_PAYMENT'));
        } else {
            // 签名验证失败的处理逻辑
            die('Authentication error');
        }

        parent::postProcess();
    }
}
