<?php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');

class TinlikeQueryOrderStatusModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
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
		queryOrderStatus($orderNumber, $responseArray);
        
    }


    function queryOrderStatus($orderNumber, $responseArray) 
	{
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
