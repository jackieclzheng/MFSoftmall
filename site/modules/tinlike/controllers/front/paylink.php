<?php
// 如果没有自动加载，请手动包含必要的文件
include_once('../../config/config.inc.php');
include_once('../../init.php');
include_once('mfgptorderhtmlhome.php'); // 替换为你的模块类文件的路径

class TinlikePaylinkModuleFrontController extends ModuleFrontController
{
    
    // public function initContent()
    // {
    //     parent::initContent();

    //     // 获取当前店铺的基础URL
    //     $baseUrl = Tools::getShopDomainSsl(true, true).__PS_BASE_URI__;

    //     // 传递到前端的变量中
    //     $this->context->smarty->assign(array(
    //         'base_url' => $baseUrl,
    //     ));

    //     // 加载相应的模板文件
    //     $this->setTemplate('module:yourmodule/views/templates/front/yourtemplate.tpl');
    // }

    
    public function postProcess()
    {
        // 首先，确保您已经获取到了 Context 对象，通常在模块或控制器的上下文中已经有了
        $context = Context::getContext();

        // 获取 Link 对象
        $link = $context->link;

        
        // var_dump("debug link0");
        // $jsonResponse = "testing"; 
        // $this->ajaxDie($jsonResponse);
        // var_dump("debug link");
        // die;

        // $jsonData = array(
		// 	'productName' => $productName,
		// 	'stockQuantity' => $stockQuantity,
		// 	'productPrice' => $productPrice,
		// );

		// var_dump($jsonData);
		// die;

        // $jsonData = "testing";
        

		// 将数组转换为 JSON 格式
		$jsonResponse = Tools::jsonEncode($jsonData);
	
		// 设置 JSON 响应头
		header('Content-Type: application/json');
	
		// 输出 JSON 数据
		// echo $jsonResponse;

        if ($this->ajax) {

            // var_dump("debug link0ajax");
            // die;
            // 获取POST数据
            $quantity = Tools::getValue('quantity', 1);
            $productPrice = Tools::getValue('productPrice', 0.0);
            $productId = Tools::getValue('productId');
            $emailAddress = Tools::getValue('emailAddress');
            // $productId = 10;
            $totalPrice = $quantity * $productPrice;

            // 根据实际情况生成支付链接
            // $aliPayUrl = "http://example.com/alipay?amount=" . $totalPrice . "&quantity=" . $quantity;
            // $wechatPayUrl = "http://example.com/wechatpay?amount=" . $totalPrice . "&quantity=" . $quantity;
            
            // 生成支付链接
            // 注意：这里的 'my_params' 是一个假设的参数数组，您应根据实际情况来定义这些参数
            // $aliPayUrl = $link->getModuleLink($moduleName, "module/tinlike/paymentorder", array('amount' => $totalPrice, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "module/tinlike/paymentorder", array('amount' => $totalPrice, 'quantity' => $quantity));

            $moduleName = "tinlike";

            // $aliPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('amount' => $totalPrice, 'quantity' => $quantity));
            // $aliPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));

            // $aliPayUrl = $link->getModuleLink($moduleName, "validation", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
            // $aliPayUrl = $link->getModuleLink($moduleName, "validation", array('productId' => $productId, 'quantity' => $quantity));
            // $aliPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('productId' => $productId, 'quantity' => $quantity));
            // $aliPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('productId' => $productId, 'quantity' => $quantity, 'paymentMethod' => 'alipay'));
            $aliPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('productId' => $productId, 'quantity' => $quantity, 'paymentMethod' => 'alipay', 'emailAddress' => $emailAddress));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "validation", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "validation", array('productId' => $productId, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "wxpay", array('productId' => $productId, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $orderAmount, 'productId' => $productId, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('productId' => $productId, 'quantity' => $quantity));
            // $wechatPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('productId' => $productId, 'quantity' => $quantity, 'paymentMethod' => 'wxpay'));
            $wechatPayUrl = $link->getModuleLink($moduleName, "paymentorder", array('productId' => $productId, 'quantity' => $quantity, 'paymentMethod' => 'wxpay', 'emailAddress' => $emailAddress));
            // var_dump("wechatpayurl");
            // var_dump($wechatPayUrl);
            // die;
            // $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $orderAmount, 'productId' => $productId, 'quantity' => $quantity));

            // 返回JSON响应
            $this->ajaxDie(json_encode([
                'totalPrice' => $totalPrice,
                'aliPayUrl' => $aliPayUrl,
                'wechatPayUrl' => $wechatPayUrl
            ]));
        }

		// $this->ajaxDie($jsonResponse);

        // die;

        // 检查是否是AJAX请求
        // if ($this->ajax) {

        //     var_dump("debug link0ajax");
        //     // die;
        //     // 获取POST数据
        //     $quantity = Tools::getValue('quantity', 1);
        //     $productPrice = Tools::getValue('productPrice', 0.0);
        //     $totalPrice = $quantity * $productPrice;

        //     // 根据实际情况生成支付链接
        //     $aliPayUrl = "http://example.com/alipay?amount=" . $totalPrice . "&quantity=" . $quantity;
        //     $wechatPayUrl = "http://example.com/wechatpay?amount=" . $totalPrice . "&quantity=" . $quantity;

        //     // 返回JSON响应
        //     $this->ajaxDie(json_encode([
        //         'totalPrice' => $totalPrice,
        //         'aliPayUrl' => $aliPayUrl,
        //         'wechatPayUrl' => $wechatPayUrl
        //     ]));
        // }
    }
}
