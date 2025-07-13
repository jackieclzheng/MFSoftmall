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

{* <script>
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
</script> *}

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
            
            // 检查是否已经在跳转中或已完成支付
            if (window[uniqueKey] || window.isOrderPaid || window.isRedirecting) {
                console.log('Order checker already running or order already paid');
                return;
            }
            
            var checkerState = {
                isDestroyed: false,
                isRequestPending: false,
                intervalId: null,
                hasFoundPayment: false,
                isRedirecting: false
            };
            
            window[uniqueKey] = checkerState;
            
            function destroyChecker() {
                if (checkerState.isDestroyed) return;
                console.log('Destroying order checker:', uniqueKey);
                checkerState.isDestroyed = true;
                
                // 清理定时器
                if (checkerState.intervalId) {
                    clearInterval(checkerState.intervalId);
                    checkerState.intervalId = null;
                }
                
                // 清理事件监听器
                $(window).off('beforeunload.orderChecker');
                $(document).off('visibilitychange.orderChecker');
                
                // 清理全局变量
                delete window[uniqueKey];
                
                // 中止所有待处理的 AJAX 请求
                if (checkerState.currentRequest) {
                    checkerState.currentRequest.abort();
                }
            }
            
            function redirectToSuccess() {
                if (checkerState.isRedirecting) return;
                
                console.log('Redirecting to success page...');
                checkerState.isRedirecting = true;
                window.isRedirecting = true;
                window.isOrderPaid = true;
                
                // 立即销毁检查器
                destroyChecker();
                
                // 延迟跳转，确保当前请求完成
                setTimeout(function() {
                    window.location.replace(baseUrl + 'path/to/success_page');
                }, 100);
            }
            
            function checkOrderStatus() {
                // 多重检查确保不会重复执行
                if (checkerState.isDestroyed || 
                    checkerState.hasFoundPayment || 
                    checkerState.isRedirecting || 
                    window.isOrderPaid || 
                    window.isRedirecting) {
                    destroyChecker();
                    return;
                }
                
                if (checkerState.isRequestPending) {
                    console.log('Previous request still pending, skipping...');
                    return;
                }
                
                checkerState.isRequestPending = true;
                
                // 保存当前请求的引用，以便需要时可以中止
                checkerState.currentRequest = $.ajax({
                    url: baseUrl + 'module/tinlike/checkOrderStatus',
                    method: 'POST',
                    data: { orderNumber: orderNumber },
                    timeout: 10000, // 10秒超时
                    success: function(response) {
                        // 再次检查状态
                        if (checkerState.isDestroyed || 
                            checkerState.hasFoundPayment || 
                            checkerState.isRedirecting || 
                            window.isOrderPaid) {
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
                            console.log('Payment detected - stopping all checks');
                            checkerState.hasFoundPayment = true;
                            redirectToSuccess();
                            return;
                        }
                        
                        checkerState.isRequestPending = false;
                    },
                    error: function(xhr, status, error) {
                        if (checkerState.isDestroyed) return;
                        
                        // 如果是手动中止的请求，不记录错误
                        if (status === 'abort') {
                            console.log('Request aborted');
                            return;
                        }
                        
                        console.error("Order status check failed: " + error);
                        checkerState.isRequestPending = false;
                    },
                    complete: function() {
                        checkerState.currentRequest = null;
                    }
                });
            }
            
            // 页面可见性变化时的处理
            $(document).on('visibilitychange.orderChecker', function() {
                if (document.hidden) {
                    console.log('Page hidden, destroying checker');
                    destroyChecker();
                } else {
                    // 页面重新可见时，检查是否需要重新开始轮询
                    console.log('Page visible again');
                    if (!checkerState.isDestroyed && !checkerState.hasFoundPayment && !window.isOrderPaid) {
                        checkOrderStatus();
                    }
                }
            });
            
            // 页面卸载时的清理
            $(window).on('beforeunload.orderChecker', function() {
                destroyChecker();
            });
            
            // 检查 URL 变化（如果支持 pushState）
            if (window.history && window.history.pushState) {
                var originalPushState = history.pushState;
                history.pushState = function() {
                    originalPushState.apply(history, arguments);
                    if (window.location.pathname.includes('order-history')) {
                        console.log('Navigated to order history, destroying checker');
                        destroyChecker();
                    }
                };
            }
            
            // 启动轮询
            checkerState.intervalId = setInterval(checkOrderStatus, 5000);
            
            // 立即执行一次检查
            checkOrderStatus();
            
            // 提供手动销毁的全局方法
            window.destroyOrderChecker = destroyChecker;
            
            console.log('Order checker initialized:', uniqueKey);
        })();
    });
</script>

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
