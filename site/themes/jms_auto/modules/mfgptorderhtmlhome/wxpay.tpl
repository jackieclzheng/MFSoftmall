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

        var baseUrl = '{$shopUrl}'; // 确保有定义
        var orderNumber = '{$orderNumber}'; // 确保有定义

        (function() {
            var uniqueKey = 'orderChecker_' + orderNumber + '_' + Date.now();
            if (window[uniqueKey]) {
                console.log('Order checker already running for this order');
                return;
            }
            var checkerState = {
                isDestroyed: false,
                isRequestPending: false,
                intervalId: null,
                hasFoundPayment: false
            };
            window[uniqueKey] = checkerState;
            function destroyChecker() {
                if (checkerState.isDestroyed) return;
                console.log('Destroying order checker:', uniqueKey);
                checkerState.isDestroyed = true;
                if (checkerState.intervalId) {
                    clearInterval(checkerState.intervalId);
                    checkerState.intervalId = null;
                }
                delete window[uniqueKey];
            }
            function checkOrderStatus() {
                if (checkerState.isDestroyed || checkerState.hasFoundPayment) {
                    destroyChecker();
                    return;
                }
                if (checkerState.isRequestPending) {
                    return;
                }
                checkerState.isRequestPending = true;
                $.ajax({
                    url: baseUrl + 'module/tinlike/checkOrderStatus',
                    method: 'POST',
                    data: { orderNumber: orderNumber },
                    success: function(response) {
                        if (checkerState.isDestroyed || checkerState.hasFoundPayment) {
                            return;
                        }
                        if (typeof response === 'string') {
                            try {
                                response = JSON.parse(response);
                            } catch (e) {
                                console.error('JSON parse error:', e, response);
                                checkerState.isRequestPending = false;
                                return;
                            }
                        }
                        if (response.status === 'success' && response.orderStatus === 'payment') {
                            console.log('order paid - destroying checker');
                            checkerState.hasFoundPayment = true;
                            destroyChecker();
                            window.location.replace(baseUrl + 'path/to/success_page');
                            return;
                        }
                        checkerState.isRequestPending = false;
                    },
                    error: function(xhr, status, error) {
                        if (checkerState.isDestroyed) return;
                        console.error("Order status check failed: " + error);
                        checkerState.isRequestPending = false;
                    }
                });
            }
            checkerState.intervalId = setInterval(checkOrderStatus, 5000);
            $(window).on('beforeunload.orderChecker', function() {
                destroyChecker();
            });
            $(document).on('visibilitychange.orderChecker', function() {
                if (document.hidden) {
                    destroyChecker();
                }
            });
            window.destroyOrderChecker = destroyChecker;
            console.log('Order checker initialized:', uniqueKey);
        })();
    });
</script>

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
