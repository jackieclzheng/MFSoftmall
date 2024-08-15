<?php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/request/AlipayTradeQueryRequest.php');


class TinlikeNotifyOrderModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        $context = Context::getContext();
		$link = $context->link;
		$moduleName = $this->module->name; 

		$payment_method = Tools::getValue('paymentMethod');
		var_dump("payment_method");
		var_dump($payment_method);

		$xml = file_get_contents('php://input');
		$data = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
		$arrayData = json_decode(json_encode($data), true);

		if ($arrayData['return_code'] === 'SUCCESS') {
			$attachData = json_decode($arrayData['attach'], true);
			// 处理订单逻辑
			$orderNumber = $attachData['orderNumber'];
		}

		//使用session传递
		session_start(); // 启动会话

		if (isset($_SESSION['order_number'])) {
			$orderNumber = $_SESSION['order_number'];
		} else {
			$orderNumber = null;
		}
		
		$updateOrderUrl = $link->getModuleLink($moduleName, "updateorderstatus", array('orderNumber' => $orderNumber));

		if ($payment_method == "wxpay"){
			Tools::redirect($updateOrderUrl);
		}
		
    }


}
