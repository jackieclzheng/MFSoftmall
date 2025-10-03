{*
 * @package MF Custom Html
 * @version 1.0
 * @Copyright (C) 2009 - 2013 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}

<div id="qrCodeContainer" style="text-align:center;padding:20px;">
    <img id="qrCodeImage" src="{$qrCodeUrl}" alt="支付二维码">
</div>

{* <script src="{$smarty.const._THEME_JS_DIR_}jquery.js"></script> *}
{* <script src="./layui/layui.js"></script> *}
{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
{* <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
<!-- 引入本地的 viewportChecker 插件 -->
{* <script src="{$smarty.const._THEME_JS_DIR_}jquery.viewportchecker.js"></script> *}
{* <script src="themes/jms_auto/js/jquery.min.js"></script> *}
{* <script src="/Users/jackiezheng/mamppro/themes/jms_auto/js/jquery.min.js"></script> *}
{* <script src="themes/jms_auto/js/jquery.viewportchecker.js"></script> *}
{* /Users/jackiezheng/mamppro/themes/jms_auto/js/jquery.viewportchecker.js *}
{* <script src="/Users/jackiezheng/mamppro/themes/jms_auto/js/jquery.viewportchecker.js"></script>
<script src="/themes/jms_auto/js/jquery.viewportchecker.js"></script> *}
{* <script src="/Users/jackiezheng/mamppro/themes/jms_auto/js/jquery.viewportchecker.js"></script> *}
<script src="/modules/tinlike/layui/layui.js"></script>
{* <script src="./jquery.min.js"></script> *}
<script src="/modules/tinlike/jquery.min.js"></script>
{* <script src="./jquery.viewportchecker.js"></script> *}
<script src="/modules/tinlike/jquery.viewportchecker.js"></script>
<script src="/modules/tinlike/global.js"></script>


<script>
    $(document).ready(function() {
        // 检查 jQuery 版本
        console.log("jQuery version: " + jQuery.fn.jquery);

        // 检查 viewportChecker 插件是否加载
        console.log("viewportChecker type: " + typeof $.fn.viewportChecker);

        // 示例代码：使用 viewportChecker 插件
        if (typeof $.fn.viewportChecker !== 'undefined') {
            $('.your-element').addClass("a-hidden").viewportChecker({
                classToAdd: 'a-visible animated fadeInUp',
                offset: 30
            });
        }

        var baseUrl = '{$shopUrl}';
        // var baseUrl = '{$shopUrl}' + 'testing';
        var returnUrl = '{$returnUrl}';
        var paymentNotifyUrl = baseUrl.replace('module/tinlike/queryorderstatus', 'module/tinlike/paymentnotify');
        // var notifyUrl = '{$notifyUrl}';
        console.log("baseUrl : " + baseUrl);
        // console.log("notifyUrl : " + notifyUrl);
        isRequestPending = false;
        // orderNumber = 1;
        orderNumber = '{$orderNumber}';
        var customerEmail = '{$emailAddress}';
        console.log("orderNumber");
        console.log(orderNumber);
        console.log("customerEmail");
        console.log(customerEmail);

        var timerId = setInterval(function() {
            if(!isRequestPending) {
                isRequestPending = true;
                $.ajax({
                    // url: baseUrl + 'module/tinlike/checkOrderStatus',
                    // url: baseUrl + 'modules/tinlike/queryorderstatus',
                    url: baseUrl,
                    // modules/tinlike/controllers/front/queryorderstatus.php
                    method: 'POST',
                    data: { orderNumber: orderNumber },
                    success: function(response) {
                        // if (response.status === 'paid') {
                        // if (response.status === 'success' && response.order_status === '支付成功') {
                        // if (response.status === 'success' && response.orderStatus !== 'preparation') {
                        console.log("ajax success before if");
                        console.log(typeof response);
                        console.log(response);
                        console.log(response.status);
                        console.log(response.orderStatus);
                        var parsedResponse = typeof response === 'string' ? JSON.parse(response) : response;
                        console.log(typeof parsedResponse);
                        console.log(parsedResponse);
                        console.log(parsedResponse.status);
                        console.log(parsedResponse.orderStatus);
                        // if (response.status === 'success' && response.orderStatus !== 'success') {
                        // if (parsedResponse.status === 'success' && parsedResponse.orderStatus !== 'success') {
                        if (parsedResponse.status === 'success' && parsedResponse.orderStatus !== 'preparation') {
                            console.log("ajax success after if");
                            // 跳转前清除定时器
                            clearInterval(timerId);
                            // 异步通知
                            // $.ajax({
                            //     // url: baseUrl + 'modules/tinlike/controllers/front/paymentnotify.php',
                            //     // url: baseUrl + 'modules/tinlike/paymentnotify',
                            //     url: paymentNotifyUrl, 
                            //     // url: baseUrl,
                            //     method: 'POST',
                            //     data: { orderNumber: orderNumber },
                            //     success: function(notifyResponse) {
                            //         // if (notifyResponse.status === 'success' && notifyResponse.order_status === '支付成功') {

                            //             // window.location.href = baseUrl + 'controllers/front/HistoryController.php';
                            //             console.log("Asynchronous notification successful.");

                            //         // }
                            //     },
                            //     error: function(xhr, status, error) {
                            //         console.error("Asynchronous notification failed: " + error);
                            //     }
                            // });
                            // 跳转到指定页面
                            // window.location.href = baseUrl + 'path/to/success_page';
                            // window.location.href = baseUrl + 'controllers/front/HistoryController.php';
                            // window.location.href = baseUrl + 'history?orderNumber=' + orderNumber + '&userId=' + userId + '&static_token=' + staticToken;
                            console.log("go to order history");
                            // window.location.href = baseUrl + 'order-history';
						var langMatch = window.location.pathname.match(/^\/(\w{2})\//);
						var langPrefix = langMatch ? '/' + langMatch[1] + '/' : '/';
						var redirectUrl = window.location.origin + langPrefix + 'guest-tracking?email=' + encodeURIComponent(customerEmail);
						window.location.href = redirectUrl;
                        }
                        isRequestPending = false;
                    },
                    error: function(xhr, status, error) {
                        console.error("Order status check failed: " + error);
                        isRequestPending = false;
                    }
                });
            }
        // }, 5000); // 每5秒检查一次订单状态
        }, 10000); // 每5秒检查一次订单状态
    });
    
    // var baseUrl = '{$shopUrl}';
    // var orderNumber = '{$orderNumber}'; // 根据实际情况获取订单号
    // var isRequestPending = false;  // 用于检查是否有正在进行的请求

    // // 定时检查订单状态
    // setInterval(function() {
    //     if (!isRequestPending) {
    //         isRequestPending = true;
    //         $.ajax({
    //             url: baseUrl + 'module/tinlike/checkOrderStatus',
    //             method: 'POST',
    //             data: { orderNumber: orderNumber },
    //             success: function(response) {
    //                 if (response.status === 'paid') {
    //                     // 跳转到指定页面
    //                     window.location.href = baseUrl + 'path/to/success_page';
    //                 }
    //                 isRequestPending = false;
    //             },
    //             error: function(xhr, status, error) {
    //                 console.error("Order status check failed: " + error);
    //                 isRequestPending = false;
    //             }
    //         });
    //     }
    // }, 5000); // 每5秒检查一次订单状态
</script>

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
