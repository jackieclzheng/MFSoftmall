<?php


class TinlikePaymentNotifyModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        var_dump("payment notify");
        $orderNumber = Tools::getValue('orderNumber');
        var_dump("order number");
        var_dump($orderNumber);
        // die;

        $aop = new AopCertClient;
        $aop->gatewayUrl = "https://openapi-sandbox.dl.alipaydev.com/gateway.do";
        $aop->appId = "9021000136668066";
        $aop->rsaPrivateKey = 'YOUR_RSA_PRIVATE_KEY';
        $aop->format = "json";
        $aop->charset = "utf-8";
        $aop->signType = "RSA2";
        $aop->alipayrsaPublicKey = $aop->getPublicKey('/path/to/alipayPublicCert.crt');
        $aop->isCheckAlipayPublicCert = true;
        $aop->appCertSN = $aop->getCertSN('/path/to/appPublicCert.crt');
        $aop->alipayRootCertSN = $aop->getRootCertSN('/path/to/alipayRootCert.crt');

        $notifyParams = $_POST;
        if ($aop->rsaCheckV1($notifyParams, $aop->alipayrsaPublicKey, $aop->signType)) {
            $orderNumber = Tools::getValue('out_trade_no');
            $tradeStatus = Tools::getValue('trade_status');
            $result = $this->updateOrderStatus($orderNumber, $tradeStatus);
            die(json_encode($result));
        } else {
            die(json_encode(['success' => false, 'message' => 'Verification failed']));
        }
    }

    public function updateOrderStatus($orderNumber, $tradeStatus)
    {
        if ($orderNumber && $tradeStatus) {
            $orderId = Order::getOrderByCartId((int)$orderNumber);
            $order = new Order($orderId);
            if (Validate::isLoadedObject($order)) {
                if ($tradeStatus == 'TRADE_SUCCESS' || $tradeStatus == 'TRADE_FINISHED') {
                    $order->setCurrentState(Configuration::get('PS_OS_PAYMENT'));
                } else {
                    $order->setCurrentState(Configuration::get('PS_OS_ERROR'));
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
