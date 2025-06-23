<?php

// include_once(dirname(__FILE__).'/../../alipay.php');
// include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
// include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');

include_once(dirname(__FILE__).'/../../modules/tinlike/alipay.php');
include_once(dirname(__FILE__).'/../../modules/tinlike/aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../modules/tinlike/aop/AlipayTradePagePayRequest.php');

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
				{
					$order['virtual'] = $myOrder->isVirtual(false);

					// 查订单状态名称
					// $order_state = OrderState::getOrderState($order['current_state'], $this->context->language->id);
					// $order['order_state'] = $order_state['name'];
					// $order['order_state_color'] = $order_state['color']; // 如果你需要颜色
					// $order['id_order_state'] = $order['current_state'];  // 保证模板能用

					// 日志调试
					PrestaShopLogger::addLog('订单ID: '.$order['id_order'].' 状态ID: '.$order['current_state'].' 状态名称: '.$order['order_state'], 1);
				}
			}
		$this->context->smarty->assign(array(
			'orders' => $orders,
			'invoiceAllowed' => (int)Configuration::get('PS_INVOICE'),
			'reorderingAllowed' => !(int)Configuration::get('PS_DISALLOW_HISTORY_REORDERING'),
			'slowValidation' => Tools::isSubmit('slowvalidation')
		));

        // 调试输出 $orders 数组的内容
        // error_log(print_r($orders, true));

		// var_dump("history");
		// die;

		$this->setTemplate(_PS_THEME_DIR_.'history.tpl');
	}

	public function postProcess()
    {
        // 获取URL参数
        // var_dump("history post process begin");
        

        // 获取 URL 参数
        // $params = $_GET;
        // var_dump($params);
        // die;

        // $orderAmount = Tools::getValue('orderAmount');
        // $orderNumber = Tools::getValue('orderNumber');
        // $charset = Tools::getValue('charset');
        // $out_trade_no = Tools::getValue('out_trade_no');
        // $method = Tools::getValue('method');
        // $total_amount = Tools::getValue('total_amount');
        // $sign = Tools::getValue('sign');
        // $trade_no = Tools::getValue('trade_no');
        // $auth_app_id = Tools::getValue('auth_app_id');
        // $version = Tools::getValue('version');
        // $app_id = Tools::getValue('app_id');
        // $sign_type = Tools::getValue('sign_type');
        // $seller_id = Tools::getValue('seller_id');
        // $timestamp = Tools::getValue('timestamp');

        // die;
        // 调用支付宝SDK进行签名验证
        // $aop = new AopCertClient;
        // // $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/appPublicCert.crt";
        // $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike/zgccertlive/sandbox/appPublicCert.crt";
        // $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/alipayPublicCert.crt";
        // $rootCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/alipayRootCert.crt";
        // $aop->rsaPrivateKey = 'MIIEpQIBAAKCAQEAqpOOdUVLG+GI3j3hg9cmCaRyb1QG9x/G7C8iMl1qGItfUwnQt69cADfyTb/UXGpiakEQ/YzLrH+Ka9/4ucoSIGxMU3n7830yZsFLbzmkbkkb25SRacZN8E4b7SF54fdUZ4OtdymfoGVM4Hk5FumWxS3zcRuXY2pu5AuLWhpck6ujI68koHIFbkNAPfjvD03qjMt5Sszyi5aT02GiMdIN3FaI8GnoPTV1x5fgQyvq8flzWpyXhAFuUGNtTV3hdQLJvCwiBFDSzcLuHJQFZ2dfpl9+8HPzgiwoKxlPR86wpUwIN0qTGo25OfO/mLRw9ElDDPSvb3NYTDwHVnX8WWsKbQIDAQABAoIBAQCRG8Xs7W3f4hVVOr9GMRkiysqu+oSSZm4LLm2g+ubuymHlekwcdwmFBhMTIUW++KGQUpnpmIUL0dQnwPkO1GBnRLoJqZQ0pyThVT6e+CJxz6/rNJAfs5tJ+qi3KetN1+HtzY8b+ETbZlHoBDgUzdJ9G4IljptS75A2X7vEgviOheN1qE0N5KqY60T3GXB6LTs5pJmoT/W4MzAYG2dd29PeWHSn8uk3sA1pIEVppcQg2Cd1kjvBNCGNbfEWT5mzBXiMwKFlZfEcUIPwR3jZXqTU0bRdyVKODBjLU6CZMtxCFSnBpRRUJ6ZbWClfPGlaHGfv4A9IY8rFgSzgB02rtIYBAoGBAPp8DdFrvQnZot4WIJRVLWSnBSpWdwt+efdTaYogMnZ/fdiXk7ukx06ZzLByi3FLBboxYdKozpWpu8DPV6JW0iLtPKiyUTvfoQzKCyi+NpxTbmNi9jnjYPJ4r5WfITidWRGqDPyL8W8BK+q8crLu2QL9GUM6BHk1UAbRF2dK5w/dAoGBAK5VEkUbuElblpXK/RcoC8e68YeAnZ3W41dstFJu/KF9xu64PLGZAx+IZAHjdPSbi3hyLPzSwBOHUrbxJVw8bRAT/XplB5q9fSnLjs7Fg8pTBaL0+1FC9vckMeh5BIDvS0EXOB/A2DEU+L1actpjArMhV7KzDLQRZMXZ4B4GPYPRAoGBAPj9e9bi3AUAnE9be4M3sGnPROkzDh8U2DSsa8rr+n2kefplomryf1R4uenj0w0JYGYXVIBNYR2QnZwp/5jV6Qji/ltK9kkoITVPWgxkGHEI1kBhTRV6GxKsOQ3oIuPeNX3DpikdCyAm7/rk3LdVic7YvNYAxBWgky5ThoodANbZAoGAe2/5E73g6vBS25VzRyYv0ShpRIypDc3OA2UQ+R1k++PXK8iAETBKqdUlGsE3WsuYIZyWhh2jqzAyPR7aWUjf4HaHEFbg34w0R5e+cmIgQu4uG4hjOtKzk6KpQ/YMXk8RdfE+6Bzf90DmLw0QLdnVW4jMU9e7svRt6jmvGxNIE0ECgYEAq5m53Xqr1Wx+W/W6sPskxwG+f8faH6aiHx+HoLylop1hocJWn0u37UrOiYx+Ov13Q1qjjoWTepLZp6dezlc9qEBxPSz5lVH1HWd8sEUF8yDqrU0W5uaKuoRc6FQoWsEDnXSe6YMwegdepkc07UTXA7s912e9wUEaJuGR/6D0c8A=';
        // // $aop->alipayrsaPublicKey = $aop->getPublicKey('/path/to/alipayPublicCert.crt');
        // $aop->alipayrsaPublicKey = $aop->getPublicKey($alipayCertPath);
        
        // $aop->isCheckAlipayPublicCert = true;
        // // $aop->appCertSN = $aop->getCertSN('/path/to/appPublicCert.crt');
        // $aop->appCertSN = $aop->getCertSN($appCertPath);
        // // $aop->alipayRootCertSN = $aop->getRootCertSN('/path/to/alipayRootCert.crt');
        // $aop->alipayRootCertSN = $aop->getRootCertSN($rootCertPath);
        // $aop->signType = 'RSA2';
        // $aop->charset = 'utf-8';

        // $params = $_GET;
        $params = $_REQUEST;
        // var_dump("history post process");
        // var_dump($params);
        
        // $valid = $aop->rsaCheckV2($params, $aop->alipayrsaPublicKey, $aop->signType);

        // var_dump("history controller valid");
        // var_dump($valid);
        // die;  
        
        // if ($isValid) {
        //     var_dump("签名校验成功");
        //     // 获取静态 token
        //     $static_token = Tools::getToken(false);

        //     // 构建新的 URL
        //     $baseUrl = $this->context->link->getPageLink('history', true);
        //     $queryString = http_build_query($params);
        //     $newUrl = $baseUrl . '?' . $queryString . '&static_token=' . $static_token;

        //     var_dump("history new url");
        //     var_dump($newUrl);

        //     // 进行重定向
        //     Tools::redirect($newUrl);
        // } else {
        //     var_dump("签名校验失败");
        //     echo "Authentication error";
        //     die;
        // }


        // 移除 method 参数

        if (isset($params['method'])){

            // unset($params['method']);

            // var_dump("history1");

            // 保留 auth_key 参数，移除其他参数
            // $auth_key = isset($params['auth_key']) ? $params['auth_key'] : '';
            // $newParams = array('auth_key' => $auth_key);

            // 获取静态 token
            // $static_token = Tools::getToken(false);

            // $static_token = "5ihWloQki81K32oA9UTIur0rakUjmdzcxn9DJP6Y";

            // $_SESSION['auth_key'] = $static_token;

            // 构建新的 URL
            // $baseUrl = $this->context->link->getPageLink('history', true);
            // $queryString = http_build_query($params);
            // $newUrl = $baseUrl . '?' . $queryString . '&static_token=' . $static_token;

            // $returnUrl = $link->getPageLink('history', true) . '?auth_key=' . $static_token;

            $baseUrl = $this->context->link->getPageLink('history', true);
            // $queryString = http_build_query($newParams);
            // $newUrl = $baseUrl . '?' . $queryString . '&static_token=' . $static_token;
            // $newUrl = $baseUrl . '?' . $queryString . $static_token;

            // var_dump("new url");
            // var_dump($newUrl);
            // die;


            // Tools::redirect($newUrl);
            Tools::redirect($baseUrl);

            // var_dump("history new url");
            // var_dump($newUrl);
            // die;

            
            
        //     // // 记录日志
        //     // PrestaShopLogger::addLog('Alipay Verification: ' . ($valid ? 'Valid' : 'Invalid'), 1);
        //     // PrestaShopLogger::addLog('Alipay Parameters: ' . json_encode($params), 1);

        //     // // 验证签名是否成功
        //     // if ($valid) {
        //     //     // 签名验证成功后的处理逻辑
        //     //     $orderId = Order::getOrderByCartId((int)$out_trade_no);
        //     //     $order = new Order($orderId);
        //     //     // 根据业务需求更新订单状态等
        //     //     $order->setCurrentState(Configuration::get('PS_OS_PAYMENT'));
        //     // } else {
        //     //     // 签名验证失败的处理逻辑
        //     //     die('Authentication error');
        //     // }
        //     // die;

            parent::postProcess();

        }
        
    }
}
