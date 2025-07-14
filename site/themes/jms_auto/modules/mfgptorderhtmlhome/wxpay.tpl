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
        // 全局状态管理 - 在脚本最开始就设置
        if (!window.orderSystemState) {
            window.orderSystemState = {
                isPaymentComplete: false,
                isRedirecting: false,
                checkerInstances: new Set(),
                allIntervals: new Set(),
                allRequests: new Set()
            };
        }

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
        var successPageUrl = '{$successPageUrl}'; // 建议在模板中定义

        // 全局清理函数
        function globalCleanup() {
            console.log('=== GLOBAL CLEANUP TRIGGERED ===');
            window.orderSystemState.isPaymentComplete = true;
            window.orderSystemState.allIntervals.forEach(function(intervalId) {
                clearInterval(intervalId);
            });
            window.orderSystemState.allIntervals.clear();
            window.orderSystemState.allRequests.forEach(function(request) {
                if (request && request.abort) {
                    request.abort();
                }
            });
            window.orderSystemState.allRequests.clear();
            window.orderSystemState.checkerInstances.forEach(function(instance) {
                if (instance && instance.destroy) {
                    instance.destroy();
                }
            });
            window.orderSystemState.checkerInstances.clear();
            $(window).off('.orderSystem');
            $(document).off('.orderSystem');
            console.log('=== GLOBAL CLEANUP COMPLETED ===');
        }

        // 如果已经完成支付，直接返回
        if (window.orderSystemState.isPaymentComplete) {
            console.log('Payment already completed, skipping checker initialization');
            return;
        }

        (function() {
            var uniqueKey = 'orderChecker_' + orderNumber + '_' + Date.now();
            var checkerInstance = {
                id: uniqueKey,
                isDestroyed: false,
                isRequestPending: false,
                intervalId: null,
                currentRequest: null,
                destroy: function() {
                    if (this.isDestroyed) return;
                    console.log('Destroying checker instance:', this.id);
                    this.isDestroyed = true;
                    if (this.intervalId) {
                        clearInterval(this.intervalId);
                        window.orderSystemState.allIntervals.delete(this.intervalId);
                        this.intervalId = null;
                    }
                    if (this.currentRequest) {
                        this.currentRequest.abort();
                        window.orderSystemState.allRequests.delete(this.currentRequest);
                        this.currentRequest = null;
                    }
                    window.orderSystemState.checkerInstances.delete(this);
                    if (window[this.id]) {
                        delete window[this.id];
                    }
                },
                redirectToSuccess: function() {
                    if (window.orderSystemState.isRedirecting || window.orderSystemState.isPaymentComplete) {
                        console.log('Redirect already in progress or payment already completed');
                        return;
                    }
                    console.log('=== PAYMENT DETECTED - INITIATING REDIRECT ===');
                    window.orderSystemState.isRedirecting = true;
                    window.orderSystemState.isPaymentComplete = true;
                    globalCleanup();
                    setTimeout(function() {
                        try {
                            window.location.href = baseUrl + successPageUrl;
                        } catch (e) {
                            console.error('Redirect failed:', e);
                            window.location.replace(baseUrl + successPageUrl);
                        }
                    }, 50);
                },
                checkOrderStatus: function() {
                    var self = this;
                    if (self.isDestroyed || 
                        window.orderSystemState.isPaymentComplete || 
                        window.orderSystemState.isRedirecting) {
                        console.log('Checker stopped - payment complete or redirecting');
                        self.destroy();
                        return;
                    }
                    if (self.isRequestPending) {
                        console.log('Previous request still pending, skipping check');
                        return;
                    }
                    console.log('Checking order status...');
                    self.isRequestPending = true;
                    self.currentRequest = $.ajax({
                        url: baseUrl + 'module/tinlike/checkOrderStatus',
                        method: 'POST',
                        data: { orderNumber: orderNumber },
                        timeout: 8000,
                        beforeSend: function(xhr) {
                            if (window.orderSystemState.isPaymentComplete) {
                                xhr.abort();
                                return false;
                            }
                        },
                        success: function(response) {
                            if (self.isDestroyed || 
                                window.orderSystemState.isPaymentComplete || 
                                window.orderSystemState.isRedirecting) {
                                console.log('State changed during request, ignoring response');
                                return;
                            }
                            if (typeof response === 'string') {
                                try {
                                    response = JSON.parse(response);
                                } catch (e) {
                                    console.error('JSON parse error:', e);
                                    self.isRequestPending = false;
                                    return;
                                }
                            }
                            console.log('Order status response:', response);
                            if (response.status === 'success' && response.orderStatus === 'payment') {
                                console.log('=== PAYMENT CONFIRMED ===');
                                self.redirectToSuccess();
                                return;
                            }
                            self.isRequestPending = false;
                        },
                        error: function(xhr, status, error) {
                            if (self.isDestroyed || status === 'abort') {
                                console.log('Request aborted or checker destroyed');
                                return;
                            }
                            console.error('Order status check failed:', error);
                            self.isRequestPending = false;
                        },
                        complete: function() {
                            if (self.currentRequest) {
                                window.orderSystemState.allRequests.delete(self.currentRequest);
                                self.currentRequest = null;
                            }
                        }
                    });
                    if (self.currentRequest) {
                        window.orderSystemState.allRequests.add(self.currentRequest);
                    }
                }
            };
            window.orderSystemState.checkerInstances.add(checkerInstance);
            window[uniqueKey] = checkerInstance;
            checkerInstance.intervalId = setInterval(function() {
                checkerInstance.checkOrderStatus();
            }, 5000);
            window.orderSystemState.allIntervals.add(checkerInstance.intervalId);
            $(window).on('beforeunload.orderSystem', function() {
                console.log('Page unloading, cleaning up...');
                globalCleanup();
            });
            $(document).on('visibilitychange.orderSystem', function() {
                if (document.hidden) {
                    console.log('Page hidden, cleaning up...');
                    globalCleanup();
                }
            });
            $(window).on('popstate.orderSystem', function() {
                console.log('Navigation detected, cleaning up...');
                globalCleanup();
            });
            checkerInstance.checkOrderStatus();
            window.destroyOrderChecker = globalCleanup;
            console.log('Order checker initialized:', uniqueKey);
        })();
    });
</script>

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}

{* <script src="https://cdn.bootcdn.net/ajax/libs/jQuery-viewport-checker/1.8.8/jquery.viewportchecker.min.js"></script> *}
