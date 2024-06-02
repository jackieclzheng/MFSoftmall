{*
 * @package MF Custom Html
 * @version 1.0
 * @Copyright (C) 2009 - 2013 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}

{* <div class="home-banner" style="-webkit-font-smoothing: auto;">
    <div class="card">
        <div class="card-header" style="font-size:16px; text-align: left;font-weight: 300;height: 45px; padding-left: 24px;border-bottom: 30;padding-bottom: 0px;border-bottom-width: 0px; padding-right: 24px;">
            <p class="card-title"> OpenAI ChatGPT成品账号自动发货</p>
        </div>
        <div class="card-block">
            <table class="layui-table" style="background-color: transparent">
                <tbody class="category-list">
                    <tr class="head" style="height: 44px">
                        <th style="font-weight: 700; font-size:14px; line-height: 24px; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent">
                            <i class="fa fa-ioxhost" aria-hidden="true"></i> 商品名称
                        </th>
                        <th style="width:80px; font-size:14px; text-align:center; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent">
                            <i class="fa fa-buysellads" aria-hidden="true"></i> 单价
                        </th>
                        <th style="width:80px; font-size:14px; text-align:center; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent">
                            <i class="fa" aria-hidden="true"></i> 库存
                        </th>
                        <th style="width:60px; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent"></th>
                    </tr> *}
                    {* {foreach $products as $product}
                    <tr class="itemgpt" style="height: 51px">
                        <td style="padding: 1px; line-height: 24px; font-weight:400; font-size: 14px; border-left-color: transparent; border-right-color: transparent;">{$product.name}</td>
                        <td style="width:80px; text-align:center;font-size:14px;color: rgb(254,0,220);padding-bottom: 10px;padding-top: 10px; padding-right: 2px; padding-left: 0px; border-right-color: transparent;">{$product.price|string_format:"%.2f"}</td>
                        <td style="width:80px; color: rgb(46,194,93); text-align:center; font-weight:400; font-size: 14px; border-right-color: transparent">{$product.product_stock}</td>
                        <td style="text-align: center; border-right-color: transparent; padding-left: 0px;padding-right: 0px;">
                            <form id="buy_block" action="" method="post">
                                <p class="hidden">
                                    <input type="hidden" name="token" value="{$static_token}">
                                    <input type="hidden" name="id_product" value="{$product.id_product}" id="product_page_product_id">
                                    <input type="hidden" name="add" value="1">
                                    <input type="hidden" name="id_product_attribute" id="idCombination" value="{$product.id_combination}">
                                </p>
                                <button type="button" class="button buy-button" style="color: rgb(128, 128, 128);font-size: 14px;">
                                    <i class="fa fa-shopping-cart" aria-hidden="true"></i> 购买
                                </button>
                            </form>
                        </td>
                    </tr>
                    {/foreach} *}
                {* </tbody>
            </table>
        </div>
    </div>
</div> *}

{* <div id="qrCodeContainer" style="display: none; text-align: center; padding: 20px;">
    <img id="qrCodeImage" src="" alt="支付二维码">
</div> *}

<div id="qrCodeContainer" style="text-align:center;padding:20px;">
        {* <img id="qrCodeImage" src="{$qrCodeUrl}" alt="支付二维码"> *}
</div>

<script src="./layui/layui.js"></script>
<script src="{$smarty.const._THEME_JS_DIR_}jquery.js"></script>
<script src="{$smarty.const._THEME_JS_DIR_}layui.js"></script>
<script src="path/to/jquery.min.js"></script>
<script src="path/to/jquery.viewportchecker.min.js"></script>

<script>
        var baseUrl = '{$shopUrl}';

        // 定时检查订单状态
        // setInterval(function() {
        //     if(!isRequestPending) {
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
{* <script>
    var baseUrl = '{$shopUrl}';
    var isRequestPending = false;
    var orderNumber = ''; // 订单号

    layui.use(['jquery', 'layer'], function(){
        var $ = layui.$;
        var layer = layui.layer;

        $('.buy-button').on('click', function() {
            var row = $(this).closest('tr');
            var productId = row.find('input[name="id_product"]').val();
            var quantity = 1; // 默认购买数量为1

            // 生成支付链接并显示二维码
            $.ajax({
                type: 'POST',
                url: baseUrl + 'module/tinlike/createPayment',
                data: {
                    action: 'createPayment',
                    productId: productId,
                    quantity: quantity
                },
                success: function(response) {
                    if(response.wechatPayUrl && response.orderNumber) {
                        orderNumber = response.orderNumber;
                        $('#qrCodeImage').attr('src', response.wechatPayUrl);
                        $('#qrCodeContainer').show();

                        // 定时检查订单状态
                        setInterval(function() {
                            if(!isRequestPending) {
                                isRequestPending = true;
                                $.ajax({
                                    url: baseUrl + 'module/tinlike/checkOrderStatus',
                                    method: 'POST',
                                    data: { orderNumber: orderNumber },
                                    success: function(response) {
                                        if (response.status === 'paid') {
                                            // 跳转到指定页面
                                            window.location.href = baseUrl + 'path/to/success_page';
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
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error creating payment: " + error);
                }
            });
        });
    });
</script> *}
{* </body>
</html> *}
