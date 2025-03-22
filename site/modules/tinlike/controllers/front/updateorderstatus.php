<?php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/request/AlipayTradeQueryRequest.php');

class TinlikeUpdateOrderStatusModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        
		$orderNumber = Tools::getValue('orderNumber');

		PrestaShopLogger::addLog('Current system date and time updateurl order number' . $orderNumber, 1);
		// var_dump("query order");
		// var_dump($orderNumber);

		// 获取当前用户的 ID
		// $userId = Context::getContext()->customer->id;
		$userId = Tools::getValue('userId');
        if (!$userId) {
            PrestaShopLogger::addLog('User ID is missing or invalid', 3);
            return;
        }

		// $xml = file_get_contents('php://input');
		// $data = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
		// $arrayData = json_decode(json_encode($data), true);

		// if ($arrayData['return_code'] === 'SUCCESS') {
		// 	$attachData = json_decode($arrayData['attach'], true);
		// 	$productId = $attachData['productId'];
		// 	$quantity = $attachData['quantity'];
		// 	// 处理订单逻辑
		// }


		// $this->queryOrderStatus($orderNumber, $responseArray);

		// 初始化数据库实例
		$db = Db::getInstance();


		
		// 查询订单信息，仅返回 id_order 字段
		$sql = 'SELECT o.id_order, osl.template 
        FROM ' . _DB_PREFIX_ . 'orders o
        LEFT JOIN ' . _DB_PREFIX_ . 'order_state_lang osl 
        ON o.current_state = osl.id_order_state
        WHERE o.reference = \'' . pSQL($orderNumber) . '\' 
        AND o.id_customer = ' . (int)$userId . ' 
        AND osl.id_lang = ' . (int)$this->context->language->id;

		PrestaShopLogger::addLog('updateurl sql' . $sql, 1);

		$order = $db->getRow($sql);
	
		if (!$order) {
			// 如果未找到订单
			PrestaShopLogger::addLog('updateurl if order' . $order, 1);
			$this->ajaxDie(json_encode([
				'status' => 'failure',
				'message' => Tools::displayError('未找到订单')
			]));
		}
	
		// 获取订单状态模板
		$orderStateTemplate = $order['template'];
	
		// 模拟支付成功的逻辑，可以替换为真实的支付成功逻辑
		if ($orderStateTemplate == 'preparation') { // 这里假设 'preparation' 是处理中状态
			// 更新订单状态为支付成功
			$history = new OrderHistory();
			$history->id_order = (int)$order['id_order'];
			$history->changeIdOrderState(Configuration::get('PS_OS_PAYMENT'), (int)$order['id_order']);
			// $history->add();

			try {
				$history->addWithemail(true);
				$emailSent = true;
			} catch (Exception $e) {
				PrestaShopLogger::addLog(
					'Failed to send payment success email: ' . $e->getMessage(),
					3,
					null,
					'Order',
					(int)$order['id_order']
				);
				$emailSent = false;
			}
	
			// 返回订单支付状态
			$this->ajaxDie(json_encode([
				'status' => 'success',
				// 'orderStatus' => '支付成功'
				'orderStatus' => 'payment'
			]));
		} else {
			// 返回订单当前状态
			$this->ajaxDie(json_encode([
				'status' => 'paid',
				'orderStatus' => $orderStateTemplate
			]));
		}
		
    }


}
