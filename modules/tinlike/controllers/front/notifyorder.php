<?php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/request/AlipayTradeQueryRequest.php');


class TinlikeNotifyOrderModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        // 获取当前系统日期和时间，格式为 Y-m-d H:i:s
		$currentDate = date('Y-m-d H:i:s');

		// 使用PrestaShopLogger记录信息，将当前日期作为日志信息
		PrestaShopLogger::addLog('Current system date and time notify order controller: ' . $currentDate, 1);

		$context = Context::getContext();
		$link = $context->link;
		$moduleName = $this->module->name; 
		// var_dump("wxpay notify order");
		// die;

		// $payment_method = Tools::getValue('paymentMethod');
		// var_dump("payment_method");
		// var_dump($payment_method);

		// $xml = file_get_contents('php://input');
		// $data = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
		// $arrayData = json_decode(json_encode($data), true);

		$json = file_get_contents('php://input');
        $data = json_decode($json, true);

		if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
            $this->errors[] = '收到的JSON数据无效。';
            return;
        }


		// if ($arrayData['return_code'] === 'SUCCESS') {
		// 	$attachData = json_decode($arrayData['attach'], true);
		// 	// 处理订单逻辑
		// 	$orderNumber = $attachData['orderNumber'];
		// }


        if (isset($data['return_code']) && $data['return_code'] === 'SUCCESS') {
            $attachData = isset($data['attach']) ? json_decode($data['attach'], true) : null;
            // 处理订单逻辑
            // $orderNumber = $attachData['orderNumber'] ?? null;

			if (isset($attachData['orderNumber'])) {
				$orderNumber = $attachData['orderNumber'];
			} else {
				$orderNumber = null;
			}

        }

		//使用session传递
		session_start(); // 启动会话

		if (isset($_SESSION['order_number'])) {
			$orderNumber = $_SESSION['order_number'];
			// var_dump("order number");
			// var_dump($orderNumber);
			// die;
		} else {
			$orderNumber = null;
		}
		
		$updateOrderUrl = $link->getModuleLink($moduleName, "updateorderstatus", array('orderNumber' => $orderNumber));
		// Tools::redirect($updateOrderUrl);

		// if ($payment_method == "wxpay"){
		// 	Tools::redirect($updateOrderUrl);
		// }

		// 确保 orderNumber 和 updateOrderUrl 都有效
		if (!empty($orderNumber) && !empty($updateOrderUrl)) {
			Tools::redirect($updateOrderUrl);
		} else {
			// 处理 orderNumber 或 updateOrderUrl 无效的情况
			// $this->errors[] = $this->trans('Invalid order number or URL.', [], 'Modules.YourModule.Shop');
			// $translator = $this->module->getTranslator();
			$errorMsg = Translate::getModuleTranslation($this->module, 'Invalid order number or URL.', 'notifyorder');
			$this->errors[] = $errorMsg;
			// $this->errors[] = $translator->trans('Invalid order number or URL.', [], 'Modules.YourModule.Shop');

			// 可以选择跳转到错误页面或显示错误信息
			// Tools::redirect('index.php?controller=error');
		}

		
    }


}
