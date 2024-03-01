<?php
// 如果没有自动加载，请手动包含必要的文件
include_once('../../config/config.inc.php');
include_once('../../init.php');
include_once('mfgptorderhtmlhome.php'); // 替换为你的模块类文件的路径

class MfgptorderhtmlhomeMfgptorderhtmllinkModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        
        // $jsonResponse = "testing"; 
        // $this->ajaxDie($jsonResponse);
        // var_dump("debug link");
        // die;

        // 检查是否是AJAX请求
        if ($this->ajax) {
            // 获取POST数据
            $quantity = Tools::getValue('quantity', 1);
            $productPrice = Tools::getValue('productPrice', 0.0);
            $totalPrice = $quantity * $productPrice;

            // 根据实际情况生成支付链接
            $aliPayUrl = "http://example.com/alipay?amount=" . $totalPrice . "&quantity=" . $quantity;
            $wechatPayUrl = "http://example.com/wechatpay?amount=" . $totalPrice . "&quantity=" . $quantity;

            // 返回JSON响应
            $this->ajaxDie(json_encode([
                'totalPrice' => $totalPrice,
                'aliPayUrl' => $aliPayUrl,
                'wechatPayUrl' => $wechatPayUrl
            ]));
        }
    }
}
