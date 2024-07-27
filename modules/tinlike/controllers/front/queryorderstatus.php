<?php

// include_once(dirname(__FILE__).'/../../alipay.php');
// include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
// include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');
// include_once(dirname(__FILE__).'/../../aop/AlipayTradeQueryRequest.php');

// include_once(dirname(__FILE__).'/../../../alipay/aop/AopCertClient.php'); // 确保已经引入 AopCertClient 类
// include_once(dirname(__FILE__).'/../../../alipay/aop/request/AlipayTradeQueryRequest.php'); // 引入 AlipayTradeQueryRequest 类


// include_once(dirname(__FILE__).'/../../alipay.php');
// include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
// include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');


// include_once(dirname(__FILE__).'/../../../alipay/aop/AopCertClient.php'); // 确保已经引入 AopCertClient 类
// include_once(dirname(__FILE__).'/Users/jackiezheng/mamppro/modules/tinlike/aop/AopCertClient.php'); 
// include_once('/Users/jackiezheng/mamppro/modules/tinlike/aop/AopCertClient.php');
    //    /Users/jackiezheng/mamppro/modules/tinlike/aop/AopCertClient.php
// /Users/jackiezheng/mamppro/modules/alipay/aop/request/AlipayTradeQueryRequest.php
// include_once(dirname(__FILE__).'/../../../alipay/aop/request/AlipayTradeQueryRequest.php'); // 引入 AlipayTradeQueryRequest 类
// include_once(dirname(__FILE__).'/Users/jackiezheng/mamppro/modules/alipay/aop/request/AlipayTradeQueryRequest.php'); 
// include_once('/Users/jackiezheng/mamppro/modules/alipay/aop/request/AlipayTradeQueryRequest.php'); 
    //    /Users/jackiezheng/mamppro/modules/alipay/aop/request/AlipayTradeQueryRequest.php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/request/AlipayTradeQueryRequest.php');

class TinlikeQueryOrderStatusModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        
		$orderNumber = Tools::getValue('orderNumber');

		// var_dump("query order");
		// var_dump($orderNumber);

		// 获取当前用户的 ID
		$userId = Context::getContext()->customer->id;

		// var_dump("user id");
		// var_dump($userId);

		// die;

		// 初始化AopCertClient
		// $aop = new AopCertClient();
		// // $aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";
		// $aop->gatewayUrl = "https://openapi-sandbox.dl.alipaydev.com/gateway.do";
		// // // $aop->appId = "你的应用ID";
		// $aop->appId = "9021000136668066";
		// // // $aop->rsaPrivateKey = '你的应用私钥';
		// $aop->rsaPrivateKey = 'MIIEpQIBAAKCAQEAqpOOdUVLG+GI3j3hg9cmCaRyb1QG9x/G7C8iMl1qGItfUwnQt69cADfyTb/UXGpiakEQ/YzLrH+Ka9/4ucoSIGxMU3n7830yZsFLbzmkbkkb25SRacZN8E4b7SF54fdUZ4OtdymfoGVM4Hk5FumWxS3zcRuXY2pu5AuLWhpck6ujI68koHIFbkNAPfjvD03qjMt5Sszyi5aT02GiMdIN3FaI8GnoPTV1x5fgQyvq8flzWpyXhAFuUGNtTV3hdQLJvCwiBFDSzcLuHJQFZ2dfpl9+8HPzgiwoKxlPR86wpUwIN0qTGo25OfO/mLRw9ElDDPSvb3NYTDwHVnX8WWsKbQIDAQABAoIBAQCRG8Xs7W3f4hVVOr9GMRkiysqu+oSSZm4LLm2g+ubuymHlekwcdwmFBhMTIUW++KGQUpnpmIUL0dQnwPkO1GBnRLoJqZQ0pyThVT6e+CJxz6/rNJAfs5tJ+qi3KetN1+HtzY8b+ETbZlHoBDgUzdJ9G4IljptS75A2X7vEgviOheN1qE0N5KqY60T3GXB6LTs5pJmoT/W4MzAYG2dd29PeWHSn8uk3sA1pIEVppcQg2Cd1kjvBNCGNbfEWT5mzBXiMwKFlZfEcUIPwR3jZXqTU0bRdyVKODBjLU6CZMtxCFSnBpRRUJ6ZbWClfPGlaHGfv4A9IY8rFgSzgB02rtIYBAoGBAPp8DdFrvQnZot4WIJRVLWSnBSpWdwt+efdTaYogMnZ/fdiXk7ukx06ZzLByi3FLBboxYdKozpWpu8DPV6JW0iLtPKiyUTvfoQzKCyi+NpxTbmNi9jnjYPJ4r5WfITidWRGqDPyL8W8BK+q8crLu2QL9GUM6BHk1UAbRF2dK5w/dAoGBAK5VEkUbuElblpXK/RcoC8e68YeAnZ3W41dstFJu/KF9xu64PLGZAx+IZAHjdPSbi3hyLPzSwBOHUrbxJVw8bRAT/XplB5q9fSnLjs7Fg8pTBaL0+1FC9vckMeh5BIDvS0EXOB/A2DEU+L1actpjArMhV7KzDLQRZMXZ4B4GPYPRAoGBAPj9e9bi3AUAnE9be4M3sGnPROkzDh8U2DSsa8rr+n2kefplomryf1R4uenj0w0JYGYXVIBNYR2QnZwp/5jV6Qji/ltK9kkoITVPWgxkGHEI1kBhTRV6GxKsOQ3oIuPeNX3DpikdCyAm7/rk3LdVic7YvNYAxBWgky5ThoodANbZAoGAe2/5E73g6vBS25VzRyYv0ShpRIypDc3OA2UQ+R1k++PXK8iAETBKqdUlGsE3WsuYIZyWhh2jqzAyPR7aWUjf4HaHEFbg34w0R5e+cmIgQu4uG4hjOtKzk6KpQ/YMXk8RdfE+6Bzf90DmLw0QLdnVW4jMU9e7svRt6jmvGxNIE0ECgYEAq5m53Xqr1Wx+W/W6sPskxwG+f8faH6aiHx+HoLylop1hocJWn0u37UrOiYx+Ov13Q1qjjoWTepLZp6dezlc9qEBxPSz5lVH1HWd8sEUF8yDqrU0W5uaKuoRc6FQoWsEDnXSe6YMwegdepkc07UTXA7s912e9wUEaJuGR/6D0c8A=';
		// // // $appCertPath = "/path/to/appCertPublicKey.crt";
		// $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/appPublicCert.crt";
		// // // $alipayCertPath = "/path/to/alipayCertPublicKey_RSA2.crt";
		// $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/alipayPublicCert.crt";
		// // // $rootCertPath = "/path/to/alipayRootCert.crt";
		// $rootCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/alipayRootCert.crt";
		// $aop->alipayrsaPublicKey = $aop->getPublicKey($alipayCertPath);
		// $aop->isCheckAlipayPublicCert = true;
		// $aop->appCertSN = $aop->getCertSN($appCertPath);
		// $aop->alipayRootCertSN = $aop->getRootCertSN($rootCertPath);
		// $aop->signType = 'RSA2';
		// $aop->charset = 'utf-8'; 
		
		// // 创建订单查询请求
		// $request = new AlipayTradeQueryRequest();
		// // $request = new  AlipayTradePagePayRequest();
		// $request->setBizContent(json_encode([
		// 	"out_trade_no" => $orderNumber,
		// ]));
		
		// die;
		// 执行请求并获取响应
		// $response = $aop->execute($request);
		// $responseArray = json_decode($response->getBody(), true);
		// $responseArray = json_decode($responseBody, true);
		// $responseArray = True;


		// if (json_last_error() !== JSON_ERROR_NONE) {
        //     // 处理JSON解析错误
        //     var_dump("JSON解析错误");
        //     return "API请求失败";
        // }


		// 确保响应对象有效
		// if ($response === false) {
		// 	// 处理请求失败
		// 	var_dump("请求失败");
		// 	return "API请求失败";
		// }

		// // 检查响应是否是一个对象，并获取响应主体
		// $responseBody = null;
		// var_dump("response before");
		// var_dump($response);
		// die;
		// if (is_object($response) && method_exists($response, 'getBody')) {
		// 	$responseBody = $response->getBody();
		// } else {
		// 	var_dump("响应无效");
		// 	return "API请求失败";
		// }

		// // 输出返回的数据，调试用
		// var_dump("响应数据：", $responseBody);

		// $responseArray = json_decode($responseBody, true);

		// if (json_last_error() !== JSON_ERROR_NONE) {
		// 	// 处理JSON解析错误
		// 	var_dump("JSON解析错误");
		// 	return "API请求失败";
		// }

		// $this->queryOrderStatus($orderNumber, $responseArray);
		$this->queryOrderStatus($orderNumber, $userId);
        
    }


    // function queryOrderStatus($orderNumber, $responseArray)
	function queryOrderStatus($orderNumber, $userId)  
	{
        
		// var_dump("queryOrderStatus");
		// die;
		// 处理响应
		// if(isset($responseArray['alipay_trade_query_response'])){
			
		// 	$result = $responseArray['alipay_trade_query_response'];
			
		// 	// 连接数据库
		// 	$db = Db::getInstance();

		// 	// 查询订单信息
		// 	$sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($reference) . '\'';
		// 	$order = $db->getRow($sql);
	
		// 	if (!$order) {
		// 		// 如果未找到订单
		// 		return $this->l('未找到订单');
		// 	}

		// 	// 获取订单支付状态
		// 	$orderPaymentState = (int)$order['current_state'];

		// 	// 定义支付状态常量
		// 	$paymentSuccessState = Configuration::get('PS_OS_PAYMENT'); // 支付成功状态
		// 	$paymentPendingState = Configuration::get('PS_OS_PENDING'); // 支付待处理状态
		// 	$paymentFailedState = Configuration::get('PS_OS_ERROR');    // 支付失败状态
		
			
			
		// 	if($result['code'] == '10000' && $result['trade_status'] == 'TRADE_SUCCESS'){
		// 		// 订单支付成功

		// 		// 订单支付成功
		// 		if ($orderPaymentState != $paymentSuccessState) {
		// 			// 更新订单状态为支付成功
		// 			$history = new OrderHistory();
		// 			$history->id_order = (int)$order['id_order'];
		// 			$history->changeIdOrderState($paymentSuccessState, (int)$order['id_order']);
		// 			$history->add();
		// 		}
		// 		return $this->l('订单支付成功，交易状态：') . $result['trade_status'];

		// 		// return "订单支付成功，交易状态：" . $result['trade_status'];
		// 	} else {
		// 		// 处理其他状态

		// 		// 处理其他状态
		// 		if ($orderPaymentState == $paymentPendingState) {
		// 			// 更新订单状态为支付失败
		// 			$history = new OrderHistory();
		// 			$history->id_order = (int)$order['id_order'];
		// 			$history->changeIdOrderState($paymentFailedState, (int)$order['id_order']);
		// 			$history->add();
		// 		}
		// 		return $this->l('查询失败或订单未支付，错误信息：') . $result['sub_msg'];
		// 		// return "查询失败或订单未支付，错误信息：" . $result['sub_msg'];
		// 	}
		// } else {
		// 	// 处理响应失败
		// 	return "API请求失败";
		// }

		$db = Db::getInstance();

		// var_dump("db init");

		// 查询订单信息
		// $sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($reference) . '\'';
		// $sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($orderNumber) . '\'';
		// $sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($orderNumber) . '\' AND id_customer = ' . (int)$userId;

		// 编写SQL查询语句
		// $sql = '
		// SELECT o.*, c.value AS state_name
		// FROM ' . _DB_PREFIX_ . 'orders o
		// LEFT JOIN ' . _DB_PREFIX_ . 'configuration c ON o.current_state = c.id_configuration
		// WHERE o.reference = \'' . pSQL($orderNumber) . '\'
		// AND o.id_customer = ' . (int)$userId;


		// 编写SQL查询语句
		$sql = '
		SELECT osl.template AS state_template
		FROM ' . _DB_PREFIX_ . 'orders o
		LEFT JOIN ' . _DB_PREFIX_ . 'order_state os ON o.current_state = os.id_order_state
		LEFT JOIN ' . _DB_PREFIX_ . 'order_state_lang osl ON os.id_order_state = osl.id_order_state
		WHERE o.reference = \'' . pSQL($orderNumber) . '\'
		AND o.id_customer = ' . (int)$userId . '
		AND osl.id_lang = ' . (int)$this->context->language->id;
		
		// var_dump($sql);

		$order = $db->getRow($sql);

		// var_dump("order");
		// var_dump($order);

		if (!$order) {
			// 如果未找到订单
			var_dump("query order testing");
			echo json_encode([
				'status' => 'failure',
				'message' => $this->l('未找到订单')
			]);
			return;
		}
	
		// 定义订单状态映射
		// $orderStatusMapping = [
		// 	1 => '等待付款',
		// 	2 => '处理中',
		// 	3 => '支付成功',
		// 	4 => '已发货',
		// 	// 添加其他订单状态映射
		// ];

		// var_dump("order status");

		// 获取订单状态映射
		// $orderStatuses = [
		// 	Configuration::get('PS_OS_CHEQUE') => '等待付款',
		// 	Configuration::get('PS_OS_PAYMENT') => '支付成功',
		// 	Configuration::get('PS_OS_PREPARATION') => '处理中',
		// 	Configuration::get('PS_OS_SHIPPING') => '已发货',
		// 	Configuration::get('PS_OS_DELIVERED') => '已送达',
		// 	Configuration::get('PS_OS_CANCELED') => '已取消',
		// 	Configuration::get('PS_OS_REFUND') => '已退款',
		// 	Configuration::get('PS_OS_ERROR') => '支付错误',
		// 	Configuration::get('PS_OS_OUTOFSTOCK') => '缺货等待',
		// 	Configuration::get('PS_OS_OUTOFSTOCK_PAID') => '缺货已付款',
		// 	Configuration::get('PS_OS_OUTOFSTOCK_UNPAID') => '缺货未付款',
		// ];

		// $orderStatusMapping = [
		// 	Configuration::get('PS_OS_CHEQUE') => '等待付款',
		// 	Configuration::get('PS_OS_PAYMENT') => '支付成功',
		// 	// Configuration::get('PS_OS_PREPARATION') => '处理中',
		// 	Configuration::get('PS_OS_PREPARATION') => 'Preparationg',
		// 	Configuration::get('PS_OS_SHIPPING') => '已发货',
		// 	Configuration::get('PS_OS_DELIVERED') => '已送达',
		// 	Configuration::get('PS_OS_CANCELED') => '已取消',
		// 	Configuration::get('PS_OS_REFUND') => '已退款',
		// 	Configuration::get('PS_OS_ERROR') => '支付错误',
		// 	Configuration::get('PS_OS_OUTOFSTOCK') => '缺货等待',
		// 	Configuration::get('PS_OS_OUTOFSTOCK_PAID') => '缺货已付款',
		// 	Configuration::get('PS_OS_OUTOFSTOCK_UNPAID') => '缺货未付款',
		// ];

		// ('1','3','Awaiting check payment','cheque'),
		// ('2','3','付款成功','payment'),
		// ('3','3','处理中','preparation'),
		// ('4','3','Shipped','shipped'),
		// ('5','3','Delivered',''),
		// ('6','3','Canceled','order_canceled'),
		// ('7','3','Refund','refund'),
		// ('8','3','支付失败','payment_error'),
		// ('9','3','后台支付(成功)','outofstock'),
		// ('10','3','等待电子汇票支付','bankwire'),
		// ('11','3','Awaiting PayPal payment',''),
		// ('12','3','Remote payment accepted','payment'),
		// ('13','3','后台支付(未付款)','outofstock'),
		// ('14','3','Awaiting cod validation','cashondelivery'),

		// var_dump("order status1");
		// var_dump((int)$order['current_state']);
		// var_dump((int)$order['state_name']);
	
		// $orderPaymentState = isset($orderStatusMapping[(int)$order['current_state']]) ? $orderStatusMapping[(int)$order['current_state']] : '未知状态';
		// 获取订单状态
		// $orderPaymentState = $order['state_name'] ? $order['state_name'] : '未知状态';

		// 获取订单状态模板
		$orderStateTemplate = $order['state_template'] ? $order['state_template'] : '未知状态';
		// var_dump("order state template");
		// var_dump($orderStateTemplate);

		
		// var_dump("order status2");
		// var_dump($orderPaymentState);
		// 返回订单支付状态
		// echo json_encode([
		// 	'status' => 'success'
		// 	,
		// 	'order_status' => $orderPaymentState
		// 	,
		// 	'message' => Tools::displayError('订单支付状态：') . $orderPaymentState
		// 	// 'message' => $this->l('订单支付状态：') . $orderPaymentState
		// ]);

		$this->ajaxDie(json_encode([
			
			'status' => 'success'
			,
			// 'order_status' => $orderPaymentState
			// 'order_status' => $orderStateTemplate
			'orderStatus' => $orderStateTemplate
			// ,
			// 'message' => Tools::displayError('订单支付状态：') . $orderPaymentState
			// 'message' => '订单支付状态模板：' . $orderStateTemplate
		]));



		// var_dump("order status3");

		// if (!$order) {
		// 	// 如果未找到订单
		// 	return $this->l('未找到订单');
		// }
		
		// if ($result['code'] == '10000' && $result['trade_status'] == 'TRADE_SUCCESS') {
		// 	// 订单支付成功
		// 	return json_encode([
		// 		'status' => 'success',
		// 		'message' => $this->l('订单支付成功，交易状态：') . $result['trade_status'],
		// 		'trade_status' => $result['trade_status']
		// 	]);
		// } else {
		// 	// 处理其他状态
		// 	return json_encode([
		// 		'status' => 'failure',
		// 		'message' => $this->l('查询失败或订单未支付，错误信息：') . $result['sub_msg'],
		// 		'trade_status' => isset($result['trade_status']) ? $result['trade_status'] : 'UNKNOWN'
		// 	]);
		// }

		// 处理响应
        // if (isset($responseArray['alipay_trade_query_response'])) {
        //     $result = $responseArray['alipay_trade_query_response'];
            
		// 	var_dump("if 1");

		// 	// 连接数据库
		// 	$db = Db::getInstance();

		// 	// 查询订单信息
		// 	$sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($reference) . '\'';
		// 	$order = $db->getRow($sql);
	
		// 	if (!$order) {
		// 		// 如果未找到订单
		// 		return $this->l('未找到订单');
		// 	}
			
        //     if ($result['code'] == '10000' && $result['trade_status'] == 'TRADE_SUCCESS') {
        //         // 订单支付成功
        //         return json_encode([
        //             'status' => 'success',
        //             'message' => $this->l('订单支付成功，交易状态：') . $result['trade_status'],
        //             'trade_status' => $result['trade_status']
        //         ]);
        //     } else {
        //         // 处理其他状态
        //         return json_encode([
        //             'status' => 'failure',
        //             'message' => $this->l('查询失败或订单未支付，错误信息：') . $result['sub_msg'],
        //             'trade_status' => isset($result['trade_status']) ? $result['trade_status'] : 'UNKNOWN'
        //         ]);
        //     }
        // } else {
        //     // 处理响应失败
		// 	var_dump("else");
        //     return json_encode([
        //         'status' => 'error',
        //         'message' => $this->l('API请求失败'),
        //         'trade_status' => 'API_FAILED'
        //     ]);
        // }

	}


}
