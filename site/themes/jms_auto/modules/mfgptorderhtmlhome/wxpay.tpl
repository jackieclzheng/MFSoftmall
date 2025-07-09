{*
 * @package MF Custom Html
 * @version 1.0
 * @Copyright (C) 2009 - 2013 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}

<div id="qrCodeContainer" style="text-align:center;padding:20px;">
    test aaaaaaaaaaaaaa
    aaaaaaaaaaaaaaaaaaa
    aaaaaaaaaaaaaaaaa
    sdfafsadfasdfsafsafads
    sdfasfdfaaaaaddddddddddd
    <img id="qrCodeImage" src="{$qrCodeUrl}" alt="支付二维码">
</div>

<script src="{$smarty.const._THEME_JS_DIR_}jquery.js"></script>
<script src="./layui/layui.js"></script>
{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
{* <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
<!-- 引入本地的 viewportChecker 插件 -->
<script src="{$smarty.const._THEME_JS_DIR_}jquery.viewportchecker.js"></script>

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

        // 定时检查订单状态
    //     var intervalId = setInterval(function() {
    //         if(!isRequestPending) {
    //             isRequestPending = true;
    //             $.ajax({
    //                 url: baseUrl + 'module/tinlike/checkOrderStatus',
    //                 method: 'POST',
    //                 data: { orderNumber: orderNumber },
    //                 success: function(response) {
    //                     // 如果是字符串，先转成对象
    //                     if (typeof response === 'string') {
    //                         try {
    //                             response = JSON.parse(response);
    //                         } catch (e) {
    //                             console.error('JSON parse error:', e, response);
    //                             isRequestPending = false;
    //                             return;
    //                         }
    //                     }
    //                     if (response.status === 'success' && response.orderStatus === 'payment') {
    //                         console.log('order paid');
    //                         clearInterval(intervalId);
    //                         window.location.href = baseUrl + 'path/to/success_page';
    //                         return;
    //                     }
    //                     isRequestPending = false;
    //                 },
    //                 error: function(xhr, status, error) {
    //                     console.error("Order status check failed: " + error);
    //                     isRequestPending = false;
    //                 }
    //             });
    //         }
    //     }, 5000); // 每5秒检查一次订单状态
    // });

    // 定时检查订单状态 - 最终修复版本
    var intervalId = setInterval(function() {
        if(!isRequestPending) {
            isRequestPending = true;
            $.ajax({
                url: baseUrl + 'module/tinlike/checkOrderStatus',
                method: 'POST',
                data: { orderNumber: orderNumber },
                success: function(response) {
                    // 如果是字符串，先转成对象
                    if (typeof response === 'string') {
                        try {
                            response = JSON.parse(response);
                        } catch (e) {
                            console.error('JSON parse error:', e, response);
                            isRequestPending = false;
                            return;
                        }
                    }
                    
                    if (response.status === 'success' && response.orderStatus === 'payment') {
                        console.log('order paid');
                        
                        // 立即设置标志位，防止后续请求
                        isRequestPending = true;
                        
                        // 立即清理定时器
                        clearInterval(intervalId);
                        
                        // 延迟跳转，确保定时器完全清理
                        setTimeout(function() {
                            window.location.href = baseUrl + 'path/to/success_page';
                        }, 100);
                        
                        return;
                    }
                    
                    isRequestPending = false;
                },
                error: function(xhr, status, error) {
                    console.error("Order status check failed: " + error);
                    isRequestPending = false;
                }
            });
        }
    }, 5000); // 每5秒检查一次订单状态

    // 页面离开时清理定时器
    $(window).on('beforeunload', function() {
        if (typeof intervalId !== 'undefined') {
            clearInterval(intervalId);
        }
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
