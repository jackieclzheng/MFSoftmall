<?php

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/AlipayTradePagePayRequest.php');

class TinlikePaymentNotifyModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        var_dump("payment notify");
        $notifyParams = $_POST;
        $params = $_REQUEST;
        var_dump("post参数");
        var_dump($notifyParams);
        var_dump("REQUEST参数");
        var_dump($params);
        // 记录post参数到日志
        PrestaShopLogger::addLog('post参数: ' . print_r($notifyParams, true), 1);
        // 记录request参数到日志
        PrestaShopLogger::addLog('REQUEST参数: ' . print_r($params, true), 1);

        // 检查请求方法
        // if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        //     $notifyParams = $_POST;
        // } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        //     $notifyParams = $_GET;
        // } else {
        //     die(json_encode(['success' => false, 'message' => 'Invalid request method']));
        // }

        $orderNumber = Tools::getValue('orderNumber');
        var_dump("order number");
        var_dump($orderNumber);
        // die;

        $moduleDir = dirname(__DIR__, 2); 

        $aop = new AopCertClient;
        $aop->gatewayUrl = "https://openapi-sandbox.dl.alipaydev.com/gateway.do";
        $aop->appId = "9021000136668066";
        // $aop->rsaPrivateKey = 'YOUR_RSA_PRIVATE_KEY';
        $aop->rsaPrivateKey = 'MIIEpQIBAAKCAQEAqpOOdUVLG+GI3j3hg9cmCaRyb1QG9x/G7C8iMl1qGItfUwnQt69cADfyTb/UXGpiakEQ/YzLrH+Ka9/4ucoSIGxMU3n7830yZsFLbzmkbkkb25SRacZN8E4b7SF54fdUZ4OtdymfoGVM4Hk5FumWxS3zcRuXY2pu5AuLWhpck6ujI68koHIFbkNAPfjvD03qjMt5Sszyi5aT02GiMdIN3FaI8GnoPTV1x5fgQyvq8flzWpyXhAFuUGNtTV3hdQLJvCwiBFDSzcLuHJQFZ2dfpl9+8HPzgiwoKxlPR86wpUwIN0qTGo25OfO/mLRw9ElDDPSvb3NYTDwHVnX8WWsKbQIDAQABAoIBAQCRG8Xs7W3f4hVVOr9GMRkiysqu+oSSZm4LLm2g+ubuymHlekwcdwmFBhMTIUW++KGQUpnpmIUL0dQnwPkO1GBnRLoJqZQ0pyThVT6e+CJxz6/rNJAfs5tJ+qi3KetN1+HtzY8b+ETbZlHoBDgUzdJ9G4IljptS75A2X7vEgviOheN1qE0N5KqY60T3GXB6LTs5pJmoT/W4MzAYG2dd29PeWHSn8uk3sA1pIEVppcQg2Cd1kjvBNCGNbfEWT5mzBXiMwKFlZfEcUIPwR3jZXqTU0bRdyVKODBjLU6CZMtxCFSnBpRRUJ6ZbWClfPGlaHGfv4A9IY8rFgSzgB02rtIYBAoGBAPp8DdFrvQnZot4WIJRVLWSnBSpWdwt+efdTaYogMnZ/fdiXk7ukx06ZzLByi3FLBboxYdKozpWpu8DPV6JW0iLtPKiyUTvfoQzKCyi+NpxTbmNi9jnjYPJ4r5WfITidWRGqDPyL8W8BK+q8crLu2QL9GUM6BHk1UAbRF2dK5w/dAoGBAK5VEkUbuElblpXK/RcoC8e68YeAnZ3W41dstFJu/KF9xu64PLGZAx+IZAHjdPSbi3hyLPzSwBOHUrbxJVw8bRAT/XplB5q9fSnLjs7Fg8pTBaL0+1FC9vckMeh5BIDvS0EXOB/A2DEU+L1actpjArMhV7KzDLQRZMXZ4B4GPYPRAoGBAPj9e9bi3AUAnE9be4M3sGnPROkzDh8U2DSsa8rr+n2kefplomryf1R4uenj0w0JYGYXVIBNYR2QnZwp/5jV6Qji/ltK9kkoITVPWgxkGHEI1kBhTRV6GxKsOQ3oIuPeNX3DpikdCyAm7/rk3LdVic7YvNYAxBWgky5ThoodANbZAoGAe2/5E73g6vBS25VzRyYv0ShpRIypDc3OA2UQ+R1k++PXK8iAETBKqdUlGsE3WsuYIZyWhh2jqzAyPR7aWUjf4HaHEFbg34w0R5e+cmIgQu4uG4hjOtKzk6KpQ/YMXk8RdfE+6Bzf90DmLw0QLdnVW4jMU9e7svRt6jmvGxNIE0ECgYEAq5m53Xqr1Wx+W/W6sPskxwG+f8faH6aiHx+HoLylop1hocJWn0u37UrOiYx+Ov13Q1qjjoWTepLZp6dezlc9qEBxPSz5lVH1HWd8sEUF8yDqrU0W5uaKuoRc6FQoWsEDnXSe6YMwegdepkc07UTXA7s912e9wUEaJuGR/6D0c8A=';
        $aop->format = "json";
        $aop->charset = "utf-8";
        $aop->signType = "RSA2";
        // $appCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/appPublicCert.crt";
        $appCertPath = $moduleDir . '/zgccertlive/sandbox/appPublicCert.crt';
        // $alipayCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/alipayPublicCert.crt";
        $alipayCertPath = $moduleDir . '/zgccertlive/sandbox/alipayPublicCert.crt';
        // $rootCertPath = "/Users/jackiezheng/mamppro/modules/tinlike//zgccertlive/sandbox/alipayRootCert.crt";
        $rootCertPath = $moduleDir . '/zgccertlive/sandbox/alipayRootCert.crt';
        // $aop->alipayrsaPublicKey = $aop->getPublicKey('/path/to/alipayPublicCert.crt');
        $aop->alipayrsaPublicKey = $aop->getPublicKey($alipayCertPath);
        $aop->isCheckAlipayPublicCert = true;
        // $aop->appCertSN = $aop->getCertSN('/path/to/appPublicCert.crt');
        // $aop->alipayRootCertSN = $aop->getRootCertSN('/path/to/alipayRootCert.crt');

        // /** 调用getCertSN获取证书序列号 **/
		$aop->appCertSN = $aop->getCertSN($appCertPath);

		// /** 调用getRootCertSN获取支付宝根证书序列号 **/
		$aop->alipayRootCertSN = $aop->getRootCertSN($rootCertPath);


        $notifyParams = $_POST;
        $params = $_REQUEST;
        var_dump("post参数");
        var_dump($notifyParams);
        var_dump("REQUEST参数");
        var_dump($params);
        // 记录post参数到日志
        PrestaShopLogger::addLog('post参数: ' . print_r($notifyParams, true), 1);
        // 记录request参数到日志
        PrestaShopLogger::addLog('REQUEST参数: ' . print_r($params, true), 1);

        var_dump("支付宝支付后验证");
        // var_dump($aop->rsaCheckV1($notifyParams, $aop->alipayrsaPublicKey, $aop->signType));
        // var_dump($aop->rsaCheckV1($params, $aop->alipayrsaPublicKey, $aop->signType));
        // var_dump($aop->rsaCheckV2($params, $aop->alipayrsaPublicKey, $aop->signType));
        // var_dump($aop->rsaCheckV2($params, $aop->alipayrsaPublicKey, $aop->signType));
        $orderNumber = Tools::getValue('out_trade_no');
        $tradeStatus = Tools::getValue('trade_status');
        $tradeStatus = "TRADE_SUCCESS";
        var_dump("trade status");
        var_dump($tradeStatus);
        $result = $this->updateOrderStatus($orderNumber, $tradeStatus);

        // 签名验证
        // $rsaCheck = $aop->rsaCheckV2($params, $aop->alipayrsaPublicKey, $aop->signType);
        $rsaCheck = $aop->rsaCheckV1($params, $aop->alipayrsaPublicKey, $aop->signType);
        //RSA2密钥验签
        // $flag = $aop->rsaCheckV1("异步通知", "支付宝公钥数据", $sign_type);
        //公钥证书验签
        // $flag = $aop->rsaCheckV1("异步通知", "支付宝公钥证书路径", $sign_type);
        var_dump($rsaCheck);

        // 记录签名验证结果到日志
        PrestaShopLogger::addLog('支付宝支付后验证: ' . ($rsaCheck ? '验证成功' : '验证失败'), 1);

        die(json_encode($result));
        // die;
        if ($aop->rsaCheckV1($notifyParams, $aop->alipayrsaPublicKey, $aop->signType)) {
        // if ($aop->rsaCheckV2($notifyParams, $aop->alipayrsaPublicKey, $aop->signType)) {
            $orderNumber = Tools::getValue('out_trade_no');
            $tradeStatus = Tools::getValue('trade_status');
            // 根据交易状态更新订单
            // if ($trade_status == 'TRADE_SUCCESS') {
            //     // 支付成功，更新订单状态为成功
            //     // updateOrderStatus($out_trade_no, 'paid');
            //     $status = Configuration::get('PS_OS_PAYMENT');
            //     // updateOrderStatus($out_trade_no, $status);
            //     $result = $this->updateOrderStatus($orderNumber, $status);
            // } elseif ($trade_status == 'TRADE_FINISHED') {
            //     // 交易完成，更新订单状态
            //     // updateOrderStatus($out_trade_no, 'finished');
            //     $status = Configuration::get('PS_OS_DELIVERED');
            //     // updateOrderStatus($out_trade_no, $status);
            //     $result = $this->updateOrderStatus($orderNumber, $status);
            // } elseif ($trade_status == 'TRADE_CLOSED') {
            //     // 交易关闭，更新订单状态
            //     // updateOrderStatus($out_trade_no, 'closed');
            //     $status = Configuration::get('PS_OS_CANCELED');
            //     // updateOrderStatus($out_trade_no, $status);
            //     $result = $this->updateOrderStatus($orderNumber, $status);
            // } elseif ($trade_status == 'WAIT_BUYER_PAY') {
            //     // 等待付款
            //     // updateOrderStatus($out_trade_no, 'pending');
            //     $status = Configuration::get('PS_OS_PREPARATION');
            //     // updateOrderStatus($out_trade_no, $status);
            //     $result = $this->updateOrderStatus($orderNumber, $status);
            // }
            $result = $this->updateOrderStatus($orderNumber, $tradeStatus);
            die(json_encode($result));
        } else {
            die(json_encode(['success' => false, 'message' => 'Verification failed']));
        }
    }

    public function updateOrderStatus($orderNumber, $tradeStatus)
    {
        if ($orderNumber && $tradeStatus) {
            // $orderId = Order::getOrderByCartId((int)$orderNumber);
            // $order = new Order($orderId);
            $orderId = Db::getInstance()->getValue('SELECT id_order FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \''.pSQL($orderNumber).'\'');
            if ($orderId) {
                $order = new Order($orderId);
                // 你的后续代码处理
            } else {
                // 处理订单不存在的情况
                return ['success' => false, 'message' => 'Invalid parameters'];
            }
            if (Validate::isLoadedObject($order)) {
                
                // var_dump("trande status");
                // var_dump($tradeStatus);
                // if ($tradeStatus == 'TRADE_SUCCESS' || $tradeStatus == 'TRADE_FINISHED') {
                //     $order->setCurrentState(Configuration::get('PS_OS_PAYMENT'));
                // } 
                // 根据交易状态更新订单
                if ($tradeStatus == 'TRADE_SUCCESS') {
                    // 支付成功，更新订单状态为成功
                    // updateOrderStatus($out_trade_no, 'paid');
                    $status = Configuration::get('PS_OS_PAYMENT');
                    // updateOrderStatus($out_trade_no, $status);
                    // $result = $this->updateOrderStatus($orderNumber, $status);
                    $order->setCurrentState($status);
                } elseif ($tradeStatus == 'TRADE_FINISHED') {
                    // 交易完成，更新订单状态
                    // updateOrderStatus($out_trade_no, 'finished');
                    $status = Configuration::get('PS_OS_DELIVERED');
                    // updateOrderStatus($out_trade_no, $status);
                    $order->setCurrentState($status);
                } elseif ($tradeStatus == 'TRADE_CLOSED') {
                    // 交易关闭，更新订单状态
                    // updateOrderStatus($out_trade_no, 'closed');
                    $status = Configuration::get('PS_OS_CANCELED');
                    // updateOrderStatus($out_trade_no, $status);
                    $order->setCurrentState($status);
                } elseif ($tradeStatus == 'WAIT_BUYER_PAY') {
                    // 等待付款
                    // updateOrderStatus($out_trade_no, 'pending tesitng');
                    $status = Configuration::get('PS_OS_PREPARATION');
                    // updateOrderStatus($out_trade_no, $status);
                    $order->setCurrentState($status);
                }
                else { 
                    // $order->setCurrentState(Configuration::get('PS_OS_ERROR'));
                    $status = Configuration::get('PS_OS_ERROR');
                    $order->setCurrentState($status);

                }
                $order->save();
                return ['success' => true, 'message' => 'Order status updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Order not found'];
            }
        } else {
            return ['success' => false, 'message' => 'Invalid parameters'];
        }
    }
    
}
