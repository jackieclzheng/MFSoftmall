<?php

// require 'vendor/autoload.php';

// use GuzzleHttp\Client;
// use WeChatPay\Crypto\Rsa;
// // use WeChatPay\Rsa;
// // use WeChatPay\Crypto\PemUtil;
// use WeChatPay\Util\PemUtil;
// use WeChatPay\Formatter;

// // 加载商户私钥
// $mchPrivateKey = PemUtil::loadPrivateKey('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_key.pem');
// $merchantCertSerial = '79292E21107E2E87FF02B4DBB9ABF74908F9B606'; // 商户证书序列号
// $mchid = '1596921721'; // 商户号
// $apiV3Key = 'APIv3_key'; // APIv3密钥

// $client = new Client(['base_uri' => 'https://api.mch.weixin.qq.com']);

// // 生成请求头所需信息
// $timestamp = time();
// $nonceStr = bin2hex(random_bytes(16));
// $body = '';

// // $signature = Rsa::sign(
// //     Formatter::nonce($nonceStr) .
// //     Formatter::timestamp($timestamp) .
// //     Formatter::url('GET', '/v3/certificates') .
// //     Formatter::body($body),
// //     $mchPrivateKey
// // );

// $signature = Rsa::sign(
//     $nonceStr .
//     Formatter::timestamp($timestamp) .
//     Formatter::url('GET', '/v3/certificates') .
//     Formatter::body($body),
//     $mchPrivateKey
// );


// $authHeader = 'WECHATPAY2-SHA256-RSA2048 ' . sprintf(
//     'mchid="%s",nonce_str="%s",signature="%s",timestamp="%d",serial_no="%s"',
//     $mchid, $nonceStr, $signature, $timestamp, $merchantCertSerial
// );

// $response = $client->request('GET', '/v3/certificates', [
//     'headers' => [
//         'Authorization' => $authHeader,
//         'Accept' => 'application/json',
//     ],
// ]);

// $body = $response->getBody()->getContents();
// $certificates = json_decode($body, true);

// foreach ($certificates['data'] as $certData) {
//     $serialNo = $certData['serial_no'];
//     $effectiveTime = $certData['effective_time'];
//     $expireTime = $certData['expire_time'];
//     $encryptedCert = $certData['encrypt_certificate'];

//     // 解密证书内容
//     $certContent = Rsa::decrypt(
//         base64_decode($encryptedCert['ciphertext']),
//         $mchPrivateKey,
//         $encryptedCert['nonce'],
//         $encryptedCert['associated_data']
//     );

//     // 保存证书到文件
//     // $certPath = "/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/wechatpay_cert_{$serialNo}.pem";
//     $certPath = "/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_cert1.pem";
    
//     file_put_contents($certPath, $certContent);

//     echo "Certificate saved at {$certPath}\n";
// }


require 'vendor/autoload.php';

use GuzzleHttp\Client;
use WeChatPay\Crypto\Rsa;
// use WeChatPay\Crypto\PemUtil;
// use WeChatPay\PemUtil;
use WeChatPay\Util\PemUtil;

// 加载商户私钥
$mchPrivateKey = PemUtil::loadPrivateKey('file:///Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/apiclient_key.pem');
$merchantCertSerial = '79292E21107E2E87FF02B4DBB9ABF74908F9B606'; // 商户证书序列号
$mchid = '1596921721'; // 商户号
$apiV3Key = 'APIv3_key'; // APIv3密钥

$client = new Client(['base_uri' => 'https://api.mch.weixin.qq.com']);

// 生成请求头所需信息
$timestamp = time();
$nonceStr = bin2hex(random_bytes(16));
$body = '';

// 构造签名串
$httpMethod = 'GET';
$requestUrl = '/v3/certificates';
$message = "$httpMethod\n$requestUrl\n$timestamp\n$nonceStr\n$body\n";

$signature = Rsa::sign($message, $mchPrivateKey);

$authHeader = 'WECHATPAY2-SHA256-RSA2048 ' . sprintf(
    'mchid="%s",nonce_str="%s",signature="%s",timestamp="%d",serial_no="%s"',
    $mchid, $nonceStr, $signature, $timestamp, $merchantCertSerial
);

$response = $client->request('GET', $requestUrl, [
    'headers' => [
        'Authorization' => $authHeader,
        'Accept' => 'application/json',
    ],
]);

$body = $response->getBody()->getContents();
$certificates = json_decode($body, true);

foreach ($certificates['data'] as $certData) {
    $serialNo = $certData['serial_no'];
    $effectiveTime = $certData['effective_time'];
    $expireTime = $certData['expire_time'];
    $encryptedCert = $certData['encrypt_certificate'];

    // 解密证书内容
    // $certContent = Rsa::decrypt(
    //     base64_decode($encryptedCert['ciphertext']),
    //     $mchPrivateKey,
    //     $encryptedCert['nonce'],
    //     $encryptedCert['associated_data']
    // );

    $certContent = Rsa::decrypt(
        base64_decode($encryptedCert['ciphertext']),
        $mchPrivateKey,
        OPENSSL_PKCS1_OAEP_PADDING,  // 使用支持的填充模式
        $encryptedCert['nonce'],
        $encryptedCert['associated_data']
    );
    

    // 保存证书到文件
    $certPath = "/Users/jackiezheng/mamppro/modules/tinlike/wxcert/mf/wechatpay_cert_{$serialNo}.pem";
    file_put_contents($certPath, $certContent);

    echo "Certificate saved at {$certPath}\n";
}

