<?php

// phpinfo();

// 获取 PrestaShop 安装根目录
$prestashopRootDir = dirname(__DIR__, 4); // 从 wxpay.php 文件的目录向上四级

// 加载 PrestaShop 配置文件
require_once $prestashopRootDir . '/config/config.inc.php';
require_once $prestashopRootDir . '/init.php';
// require_once $prestashopRootDir . '/vendor/autoload.php'; // 确保路径指向正确的autoload.php文件
// require_once $prestashopRootDir . '/config/autoload.php'; // 确保路径指向正确的autoload.php文件
require_once $prestashopRootDir . '/config/vendor/autoload.php'; // 确保路径指向正确的autoload.php文件
// require_once $prestashopRootDir . '/vendor/autoload.php'; // 确保路径指向正确的autoload.php文件

// require_once(dirname(__FILE__).'/../../config/config.inc.php');
// require_once(dirname(__FILE__).'/../../init.php');
// require_once(__DIR__ . '/vendor/autoload.php'); // 确保路径指向正确的autoload.php文件


use WeChatPay\Builder;
use WeChatPay\Util\PemUtil;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel;
// use Endroid\QrCode\QrCode;
// use Endroid\QrCode\Writer\PngWriter;
// use Endroid\QrCode\Encoding\Encoding;
// use Endroid\QrCode\Encoding;
// use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
// use Endroid\QrCode\Encoding;

 
// 接下来可以这样使用Encoding类
// $encoding = new Encoding();

// 配置参数
// $config = [
//     // 'mchid'      => 'your_merchant_id',
//     'mchid'      => '1596921721',
//     // 'serial'     => 'your_certificate_serial',
//     'serial'     => '79292E21107E2E87FF02B4DBB9ABF74908F9B606',
//     // 'privateKey' => PemUtil::loadPrivateKey('/path/to/merchant/private/key.pem'),
//     'privateKey' => PemUtil::loadPrivateKey('/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_key.pem'),
//     'certs'      => [
//         // 'your_certificate_serial' => PemUtil::loadCertificate('/path/to/wechatpay/certificate.pem')
//         'your_certificate_serial' => PemUtil::loadCertificate('/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_cert.pem')
//     ],
//     'secret'     => 'APIv3_key', // APIv3密钥
//     'merchant' => [
//         // 可选，设置商户证书序列号
//         // 'serial' => 'your_certificate_serial',
//         'serial' => '79292E21107E2E87FF02B4DBB9ABF74908F9B606',
//         // 'privateKey' => PemUtil::loadPrivateKey('/path/to/merchant/private/key.pem'),
//         'privateKey' => PemUtil::loadPrivateKey('/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_key.pem'),
//     ],
//     'wechatpay' => [
//         // 可选，设置微信支付平台证书序列号
//         // 'serial' => 'wechat_certificate_serial',
//         'serial' => '3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28',
//         'certs' => [
//             // 'wechat_certificate_serial' => PemUtil::loadCertificate('/path/to/wechatpay/certificate.pem')
//             'wechat_certificate_serial' => PemUtil::loadCertificate('/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_cert.pem')
//         ],
//     ]
// ];

// 配置参数
// $config = [
//     'mchid'      => '1596921721',
//     'serial'     => '79292E21107E2E87FF02B4DBB9ABF74908F9B606',
//     'privateKey' => PemUtil::loadPrivateKey('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_key.pem'),
//     'certs'      => [
//         // '3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28' => PemUtil::loadCertificate('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_cert.pem')
//         '3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28' => PemUtil::loadCertificate('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_cert.pem')
//     ],
//     'secret'     => 'APIv3_key',
// ];


// // 创建支付实例
// $app = Builder::factory($config);

// // 例如，创建一个支付订单
// // $response = $app->v3->pay->transactions->jsapi->post([
// //     'json' => [
// //         // 'appid' => 'wx1234567890abcdef', // 公众号ID
// //         'appid' => 'wxc89a623029f611e1', // 公众号ID
// //         'mchid' => $config['mchid'],
// //         'description' => '商品描述',
// //         'out_trade_no' => '12345678901234567890',
// //         'notify_url' => 'https://yourdomain.com/path/to/notify.php',
// //         'amount' => [
// //             'total' => 100,
// //             'currency' => 'CNY'
// //         ],
// //         'payer' => [
// //             'openid' => '用户的openid'
// //         ],
// //     ]
// // ]);

// $response = $app->v3->pay->transactions->native->post([
//     'json' => [
//         'appid' => 'wxc89a623029f611e1',  // 公众号ID或者小程序ID
//         'mchid' => $config['mchid'],
//         'description' => '商品描述',
//         'out_trade_no' => '12345678901234567890',
//         'notify_url' => 'https://yourdomain.com/path/to/notify.php',
//         'amount' => [
//             'total' => 100,
//             'currency' => 'CNY'
//         ]
//     ]
// ]);


// // 输出结果
// echo json_encode($response->toArray());

// $moduleName = $this->module->name; 
// // $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
// $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $orderAmount, 'productId' => $productId, 'quantity' => $quantity));


class TinlikeWxpayModuleFrontController extends ModuleFrontController{

    // public function init() {
    //     parent::init();
    //     // 检查用户是否登录
    //     if (!$this->context->customer->isLogged()) {
    //         // 如果用户未登录，重定向到登录页面
    //         Tools::redirect('index.php?controller=authentication&back=' . urlencode($this->context->link->getModuleLink($this->module->name, $this->controller_name)));
    //     }
    // }

    // public function init() {
    //     parent::init();
    //     $this->context->smarty->assign('page_name', 'wxpay');
    // }
    
    
    public function postProcess(){

        // $moduleDir = dirname(__FILE__);
        $moduleDir = dirname(__DIR__, 2); // 从 controllers/front 回退两级，回到 modules/tinlike 目录


        PrestaShopLogger::addLog('debug wxpay module dir: ' . $moduleDir, 1);

        $context = Context::getContext();
		$link = $context->link;
		$quantity = Tools::getValue('quantity', 1);
		// $productPrice = Tools::getValue('productPrice', 0.0);
		$productId = Tools::getValue('productId');
        $orderNumber = Tools::getValue('orderNumber');
        $emailAddress = Tools::getValue('emailAddress'); // 获取emailAddress参数
        
		// $orderAmount = Tools::getValue('order_amount');
		// $orderAmount = Tools::getValue('orderAmount');
		// $totalPrice = $quantity * $productPrice;
		// $orderAmount = $quantity * $productPrice;
		// $orderAmount = 10;

        // 获取当前用户的 ID
		$userId = $context->customer->id;

        $productController = new ProductController();
        $product = $productController->getProductInfoById($productId);
		// $product = ProductController::getProductInfoById($productId);
		// var_dump("product");
		// var_dump($product);
        // 检查产品信息是否正确获取
        if ($product) {
            $price = $product['price'];
            $formatPrice = round($price, 2);

            // 其他代码处理...
        } else {
            // 处理未找到产品的情况
            $this->errors[] = $this->trans('Product not found.', [], 'Modules.TinlikeWxpay.Shop');
        }
		// $price = $product["price"];
		// $formatPrice = (float)number_format($price, 2);
		// $price = 5000.01;
		// $formatPrice = round($price, 2);
		// var_dump("price");
		// var_dump($price);
		// var_dump("formatPrice");
		// var_dump($formatPrice);
		// die;
		$orderAmount = $quantity * $formatPrice;
        
        // 配置参数
        $config = [
            // 'mchid'      => '1596921721',
            'mchid'      => '1719895665',
            // 'serial'     => '79292E21107E2E87FF02B4DBB9ABF74908F9B606',
            // 'serial'     => '3DBEE08E648E4FB09450A307C06AFA7218B6D531', 
            'serial'     => '670156B734B36D4E902EFD09CB59BD75887DB4B0',            
            // 'privateKey' => PemUtil::loadPrivateKey('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/latest/apiclient_key.pem'),
            // 'privateKey' => PemUtil::loadPrivateKey($moduleDir . '/wxcert/mf/latest/apiclient_key.pem'),
            'privateKey' => PemUtil::loadPrivateKey($moduleDir . '/wxcert/jysz/apiclient_key.pem'),
            'certs'      => [
                // '3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28' => PemUtil::loadCertificate('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_cert.pem')
                // '3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28' => PemUtil::loadCertificate('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/latest/wechatpay_3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28.pem')
                // '3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28' => PemUtil::loadCertificate($moduleDir . '/wxcert/mf/latest/wechatpay_3F6E9677D3867B5A5053C7C1E1763CBA89DE7A28.pem')
                '500ECAD716E8627BF3F8C88E46D15A72EEA4422A' => PemUtil::loadCertificate($moduleDir . '/wxcert/jysz/wechatpay_500ECAD716E8627BF3F8C88E46D15A72EEA4422A.pem')
            ],
            // 'secret'     => 'APIv3_key',
            'secret'     => 'B7fGh9W3N8yL2P4uQ7eJ6tX1vM5zR2cX',
        ];
    
    
        // 创建支付实例
        $app = Builder::factory($config);
    
        // 例如，创建一个支付订单
        // $response = $app->v3->pay->transactions->jsapi->post([
        //     'json' => [
        //         // 'appid' => 'wx1234567890abcdef', // 公众号ID
        //         'appid' => 'wxc89a623029f611e1', // 公众号ID
        //         'mchid' => $config['mchid'],
        //         'description' => '商品描述',
        //         'out_trade_no' => '12345678901234567890',
        //         'notify_url' => 'https://yourdomain.com/path/to/notify.php',
        //         'amount' => [
        //             'total' => 100,
        //             'currency' => 'CNY'
        //         ],
        //         'payer' => [
        //             'openid' => '用户的openid'
        //         ],
        //     ]
        // ]);

        $moduleName = $this->module->name; 
        // $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
        // $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $orderAmount, 'productId' => $productId, 'quantity' => $quantity));

        // $orderNumber = date('YmdHis') . rand(1000, 9999);
        // $notifyUrl = $link->getModuleLink($moduleName, "updateorderstatus", array('orderNumber' => $orderNumber));
        // $notifyUrl = $link->getModuleLink($moduleName, "updateorderstatus", array('orderNumber' => $orderNumber), true, null, null, true);
        // $orderNumber = urlencode($orderNumber); // 对参数进行 URL 编码
        // $notifyUrl = $link->getModuleLink($moduleName, "updateorderstatus", array('orderNumber' => $orderNumber));
        // $notifyUrl = $link->getModuleLink($moduleName, "updateorderstatus");
        $notifyUrl = $link->getModuleLink($moduleName, "notifyorder");
        // var_dump("notifyUrl");
        // var_dump($notifyUrl);
        // die;

        // 强制使用https
        // if (strpos($notifyUrl, '//') === 0) {
        //     $notifyUrl = 'https:' . $notifyUrl;
        // }

        // 强制使用https
        if (strpos($notifyUrl, 'http://') === 0) {
            $notifyUrl = 'https://' . substr($notifyUrl, 7);
        } elseif (strpos($notifyUrl, '//') === 0) {
            $notifyUrl = 'https:' . $notifyUrl;
        }
        
        // var_dump("notifyUrl");
        // var_dump($notifyUrl);
        // die;

        // 获取商店的 URL 信息
        // $shopUrl = Tools::getShopDomainSsl(true);  // 获取带 https 前缀的商店域名
        // 获取商店的 http 域名
        // $shopUrl = Tools::getShopDomain(true);  // 获取带 http 前缀的商店域名


        // PrestaShopLogger::addLog('debug wxpay shop url: ' . $shopUrl, 1);

        // 动态构建 notify_url
        // $notifyUrl = $shopUrl . '/zh/module/tinlike/notifyorder';

        // PrestaShopLogger::addLog('debug wxpay notify url: ' . $notifyUrl, 1);
        
    
        // $response = $app->v3->pay->transactions->native->post([
        //     'json' => [
        //         'appid' => 'wxc89a623029f611e1',  // 公众号ID或者小程序ID
        //         'mchid' => $config['mchid'],
        //         'description' => '商品描述',
        //         // 'out_trade_no' => '12345678901234567891',
        //         'out_trade_no' => $orderNumber,
        //         // 'notify_url' => 'https://yourdomain.com/path/to/notify.php',
        //         // 'notify_url' => $notifyUrl,
        //         // 'notify_url' => 'https://9619m667x0.zicp.fun/',
        //         // ./cpolar http 192.168.2.11:80
        //         // 'notify_url' => 'https://da70d0a.r12.cpolar.top/zh/module/tinlike/notifyorder',
        //         'notify_url' => $notifyUrl,
        //         // 'notify_url' => $returnUrl,
        //         // 'return_url' => $returnUrl,
        //         'amount' => [
        //             // 'total' => 100,
        //             'total' => $orderAmount,
        //             'currency' => 'CNY'
        //         ],
        //         // 使用 attach 字段传递自定义数据
        //         'attach' => json_encode([
        //             'productId' => $productId,
        //             'quantity' => $quantity,
        //             'customField' => 'customValue', // 可以添加更多的自定义字段
        //             'orderNumber' => $orderNumber, // 可以添加更多的自定义字段
        //             'userId' => $userId // 可以添加更多的自定义字段
        //         ]),
        //     ]
        // ]);

        
        // 调试：打印即将发送到微信支付API的请求数据
        $requestData = [
            'appid' => 'wxc89a623029f611e1',  // 公众号ID或者小程序ID 沐课学堂
            'mchid' => $config['mchid'],
            'description' => '商品描述',
            'out_trade_no' => $orderNumber,
            'notify_url' => $notifyUrl,
            'amount' => [
                'total' => $orderAmount,
                'currency' => 'CNY'
            ],
            'attach' => json_encode([
                'productId' => $productId,
                'quantity' => $quantity,
                'customField' => 'customValue',
                'orderNumber' => $orderNumber,
                'userId' => $userId,
                'emailAddress' => $emailAddress
            ]),
        ];
        PrestaShopLogger::addLog('debug wxpay request data: ' . json_encode($requestData), 1);

        try {
            $response = $app->v3->pay->transactions->native->post([
                'json' => $requestData
            ]);

            PrestaShopLogger::addLog('debug wxpay response status code: ' . $response->getStatusCode(), 1);
            $responseBody = $response->getBody()->getContents();
            PrestaShopLogger::addLog('debug wxpay response body: ' . $responseBody, 1);

            // 检查响应状态码是否为 200
            if ($response->getStatusCode() === 200) {
                $responseArray = json_decode($responseBody, true);

                if (isset($responseArray['code_url'])) {
                    // **原始的成功处理逻辑开始**

                    // 创建二维码对象
                    $qrCode = new QrCode($responseArray['code_url']);
                    $qrCode->setSize(300);
                    $qrCode->setMargin(10);

                    $writer = new PngWriter();
                    $qrCodeImage = $writer->writeString($qrCode);

                    $qrCodeBase64 = base64_encode($qrCodeImage);
                    $qrCodeDataUri = 'data:image/png;base64,' . $qrCodeBase64;
                    
                    $shopUrl = $link->getModuleLink($this->module->name, 'queryorderstatus');

                    // 将二维码数据 URI 和返回 URL 分配给模板
                    $this->context->smarty->assign([
                        'qrCodeUrl' => $qrCodeDataUri,
                        'returnUrl' => $link->getPageLink('history', true),
                        'orderNumber' => $orderNumber,
                        'shopUrl' => $shopUrl
                    ]);
                    $this->setTemplate('wxpay.tpl');
                    return;

                    // **原始的成功处理逻辑结束**

                } else {
                    // API 响应成功（200），但未返回 code_url，通常意味着业务逻辑错误
                    $errorMessage = $this->trans('Failed to get QR code URL. Please try again or contact customer service.', [], 'Modules.TinlikeWxpay.Shop');
                    if (isset($responseArray['code']) && isset($responseArray['message'])) {
                        // 如果微信API返回了具体的业务错误码和信息，可以更详细地记录
                        PrestaShopLogger::addLog('debug wxpay business error: Code=' . $responseArray['code'] . ' Message=' . $responseArray['message'], 2);
                        $errorMessage = $this->trans('Payment failed: %s. Please try again or contact customer service.', [$responseArray['message']], 'Modules.TinlikeWxpay.Shop');
                    }
                    $this->errors[] = $errorMessage;
                    // 重定向到购物车或订单历史，并显示错误
                    Tools::redirect($link->getPageLink('order', true, null, ['step' => 3])); // 或者其他合适的错误页面
                    return;
                }

            } else {
                // API 响应非 200 状态码 (例如 403, 500 等)
                $errorMessage = $this->trans('Payment request failed due to an API error. Please try again or contact customer service.', [], 'Modules.TinlikeWxpay.Shop');
                $errorDetails = json_decode($responseBody, true);
                if (isset($errorDetails['code']) && isset($errorDetails['message'])) {
                    // 提取微信支付 API 返回的具体错误信息
                    $detailedErrorMessage = $this->trans('Payment failed: %s (%s). Please try again or contact customer service.', [$errorDetails['message'], $errorDetails['code']], 'Modules.TinlikeWxpay.Shop');
                    PrestaShopLogger::addLog('debug wxpay API error: HTTP Status=' . $response->getStatusCode() . ' Response=' . $responseBody, 3);
                    $errorMessage = $detailedErrorMessage;
                } else {
                    PrestaShopLogger::addLog('debug wxpay API error: HTTP Status=' . $response->getStatusCode() . ' Response=' . $responseBody, 3);
                }
                $this->errors[] = $errorMessage;
                // 重定向到购物车或订单历史，并显示错误
                Tools::redirect($link->getPageLink('order', true, null, ['step' => 3])); // 或者其他合适的错误页面
                return;
            }

        } catch (\Exception $e) {
            // 捕获 Guzzle 或其他底层异常 (例如网络连接问题、证书问题)
            PrestaShopLogger::addLog('debug wxpay API exception: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString(), 3);
            $this->errors[] = $this->trans('Payment processing error: %s. Please try again or contact customer service.', [$e->getMessage()], 'Modules.TinlikeWxpay.Shop');
            // 重定向到购物车或订单历史，并显示错误
            Tools::redirect($link->getPageLink('order', true, null, ['step' => 3])); // 或者其他合适的错误页面
            return;
        }


        // var_dump($response);
        // var_dump("after response");
        // die;

        if ($response->getStatusCode() === 200) {
            // $responseBody = json_decode($response->getBody(), true);
            // if (isset($responseBody['code_url'])) {
            //     $codeUrl = $responseBody['code_url'];
            //     // 生成二维码并显示
            //     // 你可以使用类似 PHP QR Code 库生成二维码并在页面上显示
            //     echo '<img src="生成二维码的URL">';
            // } else {
            //     $this->errors[] = $this->trans('Failed to get payment code URL.', [], 'Modules.TinlikeWxpay.Shop');
            // }
            $responseArray = json_decode($response->getBody()->getContents(), true);

            if (isset($responseArray['code_url'])) {
                $codeUrl = $responseArray['code_url'];

                // var_dump("code url");
                // var_dump($codeUrl);
                // die; 
                // 生成二维码并显示
                // use Endroid\QrCode\QrCode;
                // use Endroid\QrCode\Writer\PngWriter;

                // $qrCode = QrCode::create($codeUrl);
                // $writer = new PngWriter();
                // $result = $writer->write($qrCode);
                // $qrCodeImage = $result->getString();

                // // 输出二维码图像
                // header('Content-Type: image/png');
                // echo $qrCodeImage;
                // exit;

                // 创建二维码对象
                // $qrCode = QrCode::create($codeUrl)->setEncoding(new Encoding('UTF-8'))
                // ->setErrorCorrectionLevel(new ErrorCorrectionLevelLow())
                // ->setSize(300)
                // ->setMargin(10)
                // ->setRoundBlockSizeMode(new RoundBlockSizeModeMargin())
                // ->setLogoPath(__DIR__.'/path/to/logo.png')
                // ->setLabel(Label::create('Scan the code')->setTextColor(new Color(255, 0, 0)));

                // $qrCode = new QrCode($codeUrl);
                // $qrCode->setEncoding(new Encoding('UTF-8'))
                // ->setErrorCorrectionLevel(new ErrorCorrectionLevelLow())
                // ->setSize(300)
                // ->setMargin(10);

                // $qrCode = QrCode::create($codeUrl)
                // ->setErrorCorrectionLevel(new ErrorCorrectionLevelLow())
                // ->setRoundBlockSizeMode(new RoundBlockSizeModeMargin());

                $qrCode = new QrCode($codeUrl);
                $qrCode->setSize(300);
                $qrCode->setMargin(10);
                // $qrCode->setErrorCorrectionLevel(new ErrorCorrectionLevelLow());

                // 生成二维码图片
                // $writer = new PngWriter();
                // $result = $writer->write($qrCode);

                $writer = new PngWriter();
                $qrCodeImage = $writer->writeString($qrCode);

                // 输出二维码图片
                // header('Content-Type: '.$result->getMimeType());
                // echo $result->getString();
                // exit;

                $qrCodeBase64 = base64_encode($qrCodeImage);
                $qrCodeDataUri = 'data:image/png;base64,' . $qrCodeBase64;

                // var_dump($qrCodeDataUri);
                // die;

                
                
                // $returnUrl = $link->getModuleLink($this->module->name, 'paymentorder', array(
                //     'orderAmount' => $orderAmount,
                //     'productId' => $productId,
                //     'quantity' => $quantity
                // ));

                // die(json_encode([
                //     'qrCodeUrl' => $qrCodeDataUri,
                //     'returnUrl' => $returnUrl
                // ]));

                // header('Content-Type: image/png');
                // echo $qrCodeImage;
                // exit;

                // $orderNumber = 2;

                $shopUrl = $link->getModuleLink($this->module->name, 'queryorderstatus');

                // 将二维码数据 URI 和返回 URL 分配给模板
                $this->context->smarty->assign([
                    'qrCodeUrl' => $qrCodeDataUri,
                    // 'returnUrl' => $link->getModuleLink($this->module->name, 'paymentorder', [
                    //     'orderAmount' => $orderAmount,
                    //     'productId' => $productId,
                    //     'quantity' => $quantity
                    //     // 'orderNumber' => $orderNumber
                    // ]),
                    'returnUrl' => $link->getPageLink('history', true),
                    // 'page_name' => "wxpay",
                    'orderNumber' => $orderNumber,
                    'shopUrl' => $shopUrl
                ]);

                // die;
                // var_dump("smarty_THEME_JS_DIR_");
                // var_dump($smarty._THEME_JS_DIR_);

                // if (!file_exists('/Users/jackiezheng/mamppro/themes/jms_auto/modules/mfgptorderhtmlhome/wxpay.tpl')) {
                //     die('模板文件不存在。');
                // }

                // die;
                

                // $this->setTemplate('module:tinlike/views/templates/front/wxpay.tpl');
                $this->setTemplate('wxpay.tpl');
                // $this->setTemplate('themes/jms_auto/modules/mfgptorderhtmlhome/wxpay.tpl');
                // $this->setTemplate('/Users/jackiezheng/mamppro/themes/jms_auto/modules/mfgptorderhtmlhome/wxpay.tpl');

                // die;
                return;


            } else {
                // 处理没有 code_url 的情况
                // die(json_encode(['error' => 'Failed to get QR code URL.']));
                // var_dump($responseArray);
                // die('未能获取到支付二维码URL');

                $this->errors[] = $this->trans('Failed to get QR code URL.', [], 'Modules.TinlikeWxpay.Shop');
            }

        } else {
            // die(json_encode(['error' => 'Payment request failed.']));
            // $this->errors[] = $this->trans('Payment request failed.', [], 'Modules.TinlikeWxpay.Shop');
            $this->errors[] = $this->trans('Payment request failed.', [], 'Modules.TinlikeWxpay.Shop');
        }


        // die;

        $moduleName = $this->module->name; 
        // $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $totalPrice, 'productId' => $productId, 'quantity' => $quantity));
        $returnUrl = $link->getModuleLink($moduleName, "paymentorder", array('orderAmount' => $orderAmount, 'productId' => $productId, 'quantity' => $quantity));
        
        // 同步跳转地址示例
        // $returnUrl = 'https://yourdomain.com/path/to/return.php';
        // $returnUrl = 'http://mamppro.com/zh/order-history';
        echo "<script>window.location.href='{$returnUrl}';</script>";
    
        // 输出结果
        // echo json_encode($response->toArray());
    
       
    
    
    }

}



?>
