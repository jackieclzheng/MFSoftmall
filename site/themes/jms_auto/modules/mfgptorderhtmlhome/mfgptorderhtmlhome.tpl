{*
 * @package MF Custom Html
 * @version 1.0
 * @Copyright (C) 2009 - 2013 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}

{* <head>
  <link href="./layui/css/layui.css" rel="stylesheet">
</head> *}
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/validateemail.js"></script>


<div class="home-banner" style="-webkit-font-smoothing: auto; ">
{* {$html_home} *}
    <div class="card">
        <div class="card-header" style="font-size:16px; text-align: left;font-weight: 300;height: 45px; padding-left: 24px;border-bottom: 30;padding-bottom: 0px;border-bottom-width: 0px; padding-right: 24px;">
            <p class="card-title"> OpenAI ChatGPT成品账号自动发货11</p>
        </div>
        <div class="card-block">
            <table class="layui-table" style="background-color: transparent">
                <tbody class="category-list">
                    <tr class="head" style="height: 44px">
                        <th style="font-weight: 700; font-size:14px; line-height: 24px; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent"><i class="fa fa-ioxhost" aria-hidden="true"></i> 商品名称</th>
                        <th style="width:80px; font-size:14px; text-align:center; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent"><i class="fa fa-buysellads" aria-hidden="true"></i> 单价</th>
                        <th style="width:80px; font-size:14px; text-align:center; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent"><i class="fa" aria-hidden="true"></i> 库存</th>
                        <th style="width:60px; border-top-color: transparent; border-left-color: transparent; border-bottom-color: transparent; border-right-color: transparent"></th>
                    </tr>

                    {* {var_dump($products);} *}
                    {* {$products = [1, 2, 3]; } *}
                    {foreach from=$products item=product name=productLoop}
                        <tr class="itemgpt" style="height: 51px">
                            <td style="padding: 1px; line-height: 24px; font-weight:400; font-size: 14px; border-left-color: transparent; border-right-color: transparent; ">{$product.name}</td>
                            {* <td style="width:80px; text-align:center;font-size:14px;color: rgb(254,0,220);padding-bottom: 10px;padding-top: 10px; padding-right: 2px; padding-left: 0px; border-right-color: transparent;">{$product.price|string_format:"%.2f"}</td> *}
                            <td style="width:80px; text-align:center;font-size:14px;color: #FE00DC;padding-bottom: 10px;padding-top: 10px; padding-right: 2px; padding-left: 0px; border-right-color: transparent;">{$product.price|string_format:"%.2f"}</td>
                            <td style="width:80px; color: rgb(46,194,93); text-align:center; font-weight:400; font-size: 14px; border-right-color: transparent">{$product.product_stock}</td>
                            <td style="text-align: center; border-right-color: transparent; padding-left: 0px;padding-right: 0px;">
                                <form id="buy_block_{$product.id_product}" action="" method="post">
                                    <p class="hidden">
                                        <input type="hidden" name="token" value="{$static_token}">
                                        <input type="hidden" name="id_product" value="{$product.id_product}" id="product_page_product_id_{$product.id_product}"> 
                                        <input type="hidden" name="add" value="1"> 
                                        <input type="hidden" name="id_product_attribute" id="idCombination_{$product.id_product}" value="{$product.id_combination|default:'0'}">
                                    </p>
                                    <a lay-on="test-page-move" style="color: rgb(128, 128, 128);font-size: 14px;border-bottom-style:solid;border-bottom-width: 1px;border-top-width: 1px;padding-top: 2px;padding-bottom: 2px;padding-left: 5px;border-right-width: 1px;border-bottom-color: transparent;border-top-color: transparent;border-left-color: transparent;border-right-color: transparent;border-image-width: 1;width: 58;height: 30;display: inline-block;border-left-width: 1px;margin-bottom: 0px;border-left-style: solid;border-right-style: solid;border-top-style: solid;padding-right: 5px;border-image-outset: 0;border-image-repeat: stretch;border-image-slice: 100%;border-image-source: none;box-shadow: 0 1px 4px 0 #ff99e899;border-bottom-left-radius: 10px;border-bottom-right-radius: 10px;border-top-left-radius: 10px;border-top-right-radius: 10px;">
                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i> 
                                            <input type="button" class="button" value="{l s='购买'}" style="display: inline; border-width: 0; background-color: transparent; color: rgb(128, 128, 128);" />
                                    </a>
                                </form>
                            </td>
                        </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    
    var baseUrl = '{$shopUrl}';
    var languageCode = '{$languageCode}';
    console.log("baseurl");
    console.log(baseUrl);
    layui.use(function(){
        var $ = layui.$;
        var layer = layui.layer;
        var util = layui.util;
        var form = layui.form;
        var isRequestPending = false; 
        // 事件
        util.on('lay-on', {
            'test-page-move': function(){
                
                alert("testing");
                var formData = new FormData();
                console.log(formData);
                // 获取当前行的数据
                var row = $(this).closest('tr');
                var productName = row.find('td:first').text(); // 产品名称
                var productPrice = row.find('td:nth-child(2)').text(); // 产品价格
                var availability = row.find('td:nth-child(3)').text(); // 产品库存状态
                var token = row.find('input[name="token"]').val(); // token
                var add = row.find('input[name="add"]').val(); // token
                var productId = row.find('input[name="id_product"]').val(); // 产品ID
                var productAttributeId = row.find('input[name="id_product_attribute"]').val(); // 产品属性ID
                console.log(row);
                console.log(productName);
                console.log(add);
                formData.append("token", token);
                formData.append("id_product", productId);
                formData.append("add", add);
                formData.append("id_product_attribute", productAttributeId);
                // formData.append("add", add);
                formData.append("ajax", "true");
                $.ajax({
                    type: 'post',
                    // url: 'index.php?controller=cart',
                    url: 'index.php?controller=product',
                    data: formData,
                    dataType: "json",
                    contentType: false,
                    processData: false,
                    async: true,
                    cache: false,
                    success: function(data){
                        alert("success");
                        // alert(data.hasError);
                        console.log("success");
                        console.log(data);
                        console.log(data.productName);
                        console.log(data.stockQuantity);
                        console.log(data.productPrice);
                        console.log("end");
                        console.log("baseurl");
                        console.log(baseUrl);
                        console.log("parse float");
                        var popUnitPrice = parseFloat(data.productPrice);
                        if (!isNaN(popUnitPrice)) {
                            var popUnitPrice = popUnitPrice.toFixed(2);
                            console.log("popUnitPrice");
                            console.log(popUnitPrice);
                        } else {
                            console.error('data.productPrice is not a valid number');
                        }
                        var popProductName = data.productName; 
                        // var popProductQuantity = data.products[0].product_quantity;
                        var popProductQuantity = data.stockQuantity;
                        console.log(popProductQuantity); 
                        layer.open({
                            type: 1,
                            // area: ['580px', '590'], // 宽高
                            area: ['580px', '580'], // 宽高
                            title: false,
                            content: [
                                // '<div class="layui-layer layui-layer-page" id="layui-layer100001" type="page" times="100001" showtime="0" contype="string" style="z-index: 19991015; width: 580px; height: 590px; position: fixed; top: 13px; left: 63.5px;">',
                                '<div style="padding: 20px;">',
                                        '<div class="layout commodity-di" style="">', 
                                            '<div class="layout-content __html">',
                                                '<form class="commodity-form">',
                                                    '<p class="commodity_name" style="margin-bottom: 16px; font-size: 24px; text-align: center; margin-bottom: 20px; padding-bottom: 15px">',
                                                    popProductName,
                                                    '</p>',
                                                    '<p class="share_url" style="margin-bottom: 16px; line-height: 24px; font-weight: bold;" data-clipboard-text="http://www.mfmooc.com"><i class="fa fa-share"></i> 将宝贝分享给好友</p>',
                                                    // '<p class="description" style="margin-bottom: 16px">',
                                                    '<p>OpenAI个人独享，自行登陆提取key</p>',
                                                    '<p>先看教程<a href="http://www.mfmooc.com/" target="_blank" style="font-size: 14px;">http://www.mfmooc.com</a></p>',
                                                    '<p><font size="5">支付异常加QQ：274175813</font></p>',
                                                    '<p>工作时间：早九晚八</p>',
                                                    // '</p>',
                                                    '<p class="seckill general" style="display: none; margin-bottom: 16px">限时秒杀：<span class="seckill_timer"></span></p>',
                                                    // '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price" id="productPrice" value="99"> ¥99 </span></p>',
                                                    // '<p class="general" style="margin-bottom: 16px">商品单价：<input type="number" id="productPrice" value="99" readonly> </p>',
                                                    // '<p>商品价格: <input type="number" id="productPrice" value="99" readonly></p>',
                                                    // '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price" id="productPrice"> ￥' + data.products[0].unitPrice + '</span></p>',
                                                    '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price" id="productPrice" value="',
                                                    popUnitPrice,
                                                    '"> ￥',
                                                    popUnitPrice,
                                                    '</span></p>',
                                                    '<p class="general" style="margin-bottom: 16px">发货方式：<span class="delivery_way delivery_way_auto">自动发货</span></p>',
                                                    '<p class="general" style="margin-bottom: 16px">联系方式：<input class="acg-input contact" type="text" name="contact" placeholder="请输入您的邮箱"></p>',
                                                    '<p class="password general" style="display: none; margin-bottom: 16px">查询密码：<input class="acg-input" type="text" name="password" placeholder="请设置查询密码" required></p>',
                                                    '<p class="widget general" style="margin-bottom: 16px;"></p>',
                                                    // '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"></p>',
                                                    '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写"></p>',
                                                    '<p class="general race-view" style="display: none; margin-bottom: 16px">选择种类：<span></span></p>',
                                                    // '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"> <span class="kucun">库存：<span class="card_count card_count_general">一般</span></span></p>',
                                                    '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" id="quantity_{$product.id_product}"> <span class="kucun">库存：<span class="card_count card_count_general">', 
                                                    popProductQuantity,
                                                    '</span></span></p>',
                                                    '<input type="hidden" id="hiddenQuantity_{$product.id_product}" name="quantity" value="1">',
                                                    '<input type="hidden" id="hiddenTotalPrice_{$product.id_product}" value="{$popUnitPrice}">',
                                                    '<p class="general captcha_status" style="display: none; margin-bottom: 16px">人机验证：<input class="acg-input captcha-input" name="captcha" type="text" placeholder="请输入验证码"> <img class="captcha"></p>',
                                                    '<p class="purchase_count general" style="display: none; margin-bottom: 16px"></p>',
                                                    '<p class="general" style="margin-bottom: 16px">订单金额：<span class="trade_amount" id="totalPrice"> ￥' + popUnitPrice + '</span></p>',
                                                    '<input type="hidden" id="hiddenTotalPrice" value="'  + popUnitPrice + '">' , 
                                                    '<p class="general" style="margin-bottom: 16px">售前客服：<a target="_blank" class="qq-service" href="http://www.mfmooc.com"><i class="fa fa-qq"></i> QQ客服</a><a target="_blank" class="web-service" href="http://www.mfmooc.com"><i class="fa fa-user-plus"></i> 网页客服</a></p>',
                                                    '<p class="lot" style="display: none; margin-bottom: 16px"></p>',
                                                    '<p class="draft_status" style="display: none; margin-bottom: 16px"></p>',
                                                    // '<input type="hidden" id="hiddenTotalPrice" name="totalPrice" value="10.00">' ,
                                                '</form>',
                                            '</div>',
                                        '</div>', 
                                        '<div class="layout pay-content">',
                                            '<label><i class="fa fa-shopping-cart"></i> 付款</label>',
                                            '<div class="pay_list">',
                                                // '<a class="pay-button" href="http://mamppro.com/index.php?controller=order-detail&id_order=1" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/202303132031168684016.jpg"> 微信支付</a>',
                                                // '<a class="pay-button" href="http://mamppro.com/en/module/tinlike/validation" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/202303132031168684016.jpg"> 微信支付</a>',
                                                '<button id="wechatPayButton" class="pay-button" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/wechat.jpg">微信支付</button>',
                                                '<button id="aliPayButton" class="pay-button" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/alipay.jpg">支付宝支付</button>' ,
                                            '</div>',
                                        '</div>',
                            // '</div>',
                            '</div>'].join(''), 
                            success: function(layero, index) {
                               
                                // 移除默认的错误提示
                                layero.find('.layui-layer-dialog').remove();

                                var defaultPaymentLink = '{$defaultPaymentLink|escape:'javascript'}';
                                console.log("defaultPaymentLink");
                                console.log(defaultPaymentLink);
                                var roundedPopUnitPrice = Math.round(popUnitPrice);
                                console.log("roundedPopUnitPrice");
                                console.log(roundedPopUnitPrice);
                                // var wxDefaultLink = defaultPaymentLink + "?productId=" + productId + "&quantity=1" + "&paymentMethod=wxpay" ;
                                // var aliDefaultLink = defaultPaymentLink + "?productId=" + productId + "&quantity=1" + "&paymentMethod=alipay";
                                var wxDefaultLink = defaultPaymentLink + "&productId=" + productId + "&quantity=1" + "&paymentMethod=wxpay" ;
                                var aliDefaultLink = defaultPaymentLink + "&productId=" + productId + "&quantity=1" + "&paymentMethod=alipay";
                                console.log("wxDefaultLink");
                                console.log(wxDefaultLink);
                                // 微信支付按钮点击事件
                                // layero.find('#wechatPayButton').on('click', function() {
                                layero.find('#wechatPayButton').on('click', function(e) {
                                    // alert(wxDefaultLink);
                                    // window.location.href = wxDefaultLink;
                                    
                                    e.preventDefault(); // 阻止默认行为

                                    var contactInput = layero.find('.contact');
                                    if (!validateContact(contactInput.val())) {
                                        // e.preventDefault(); // 阻止默认行为
                                        event.preventDefault();
                                        highlightError(contactInput);
                                        layer.msg('请输入有效联系方式');
                                        return false;
                                    }
                                    // alert(wxDefaultLink);
                                    // window.location.href = wxDefaultLink;

                                    // 拼接邮箱参数到支付链接
                                    emailAddress = contactInput.val();
                                    var wxPayUrl = wxDefaultLink + "&emailAddress=" + encodeURIComponent(emailAddress);
                                    alert(wxPayUrl);
                                    window.location.href = wxPayUrl;

                                });
                                // 支付宝支付按钮点击事件
                                // layero.find('#aliPayButton').on('click', function() {
                                layero.find('#aliPayButton').on('click', function(e) {
                                    
                                    e.preventDefault(); // 阻止默认行为
                                    
                                    var contactInput = layero.find('.contact');
                                    if (!validateContact(contactInput.val())) {
                                        // e.preventDefault();
                                        event.preventDefault();
                                        highlightError(contactInput);
                                        layer.msg('请输入有效联系方式');
                                        return false;
                                    }
                                    // alert(aliDefaultLink);
                                    // window.location.href = aliDefaultLink;

                                    // 拼接邮箱参数到支付链接
                                    emailAddress = contactInput.val();
                                    var aliPayUrl = aliDefaultLink + "&emailAddress=" + encodeURIComponent(emailAddress);
                                    alert(aliPayUrl);
                                    window.location.href = aliPayUrl;
                                });
                                // 添加输入框样式处理
                                layero.find('.contact').on('input', function() {
                                    clearErrorStyle($(this));
                                });
                                // 错误高亮
                                function highlightError(input) {
                                    input.css({
                                        'border': '1px solid #ff4d4f',
                                        'box-shadow': '0 0 3px rgba(255,77,79,0.3)'
                                    });
                                }
                                var productPrice = layero.find('#productPrice')[0];
                                var quantity = layero.find('#quantity')[0];
                                var totalPrice = layero.find('#totalPrice')[0];
                                var quantity = $('#quantity_' + productId).val();
                                var hiddenQuantity = $('#hiddenQuantity_' + productId);
                                var hiddenTotalPrice = $('#hiddenTotalPrice_' + productId);
                                // layer.open({
                                //         type: 1,
                                //         // isOutAnim: false,
                                //         title: false,
                                //         closeBtn: 0,
                                //         // 禁用遮罩层
                                //         shade: 0,
                                //         // 或者设置遮罩层但允许点击穿透
                                //         // shade: [0.8, '#393D49'],
                                //         // shadeClose: true,
                                //         // 确保弹窗可以点击
                                //         // isOutAnim: false,
                                //         // anim: -1,
                                //         // scrollbar: true,
                                //         // // 允许页面滚动
                                //         // scrolling: 'yes',
                                //         success: function(layero, index) {

                                //             // 使用setTimeout确保在弹窗完全加载后移除对话框
                                //             // setTimeout(function() {
                                //             //     layero.find('.layui-layer-dialog').remove();
                                //             // }, 0);
                                //             layero.find('.layui-layer-dialog').remove();

                                //             var isRequestPending = false;  // 用于检查是否有正在进行的请求
                                //             console.log("ready before1");
                                //             // 3. 验证选择器
                                //             // var quantityInput = $('#quantity_' + productId);
                                //             // console.log('找到数量输入框:', quantityInput.length);
                                            
                                //             // 移除默认的错误提示
                                //             layero.find('.layui-layer-dialog').remove();
                                            
                                //             // 使用多个选择器确保能找到元素
                                //             const quantityInput = layero.find('.purchase_num, #quantity_' + productId);
                                //             console.log("找到的数量输入框：", quantityInput.length);
                                //             // 当购买数量改变时更新合计金额并发起 AJAX 请求
                                //             // $('#quantity').on('input', function() {
                                //             // $('#quantity_' + productId).on('input', function() {
                                //             // 4. 使用change事件替代input
                                //             quantityInput.on('change', function() {
                                //                 console.log("ready");
                                //                 // 限制输入为正整数
                                //                 var currentQuantity = parseInt($(this).val(), 10);
                                //                 console.log(currentQuantity);
                                //                 if (isNaN(currentQuantity) || currentQuantity < 1) {
                                //                     $(this).val(1);  // 如果输入非数字或小于1，则重置为1
                                //                     currentQuantity = 1;  // 确保currentQuantity变量也是正确的
                                //                 } else if (currentQuantity > popProductQuantity) {
                                //                     alert("输入的数量超过了库存上限！");
                                //                     $(this).val(popProductQuantity);  // 将值设置为库存上限
                                //                     currentQuantity = popProductQuantity;  // 确保currentQuantity变量也是正确的
                                //                 }
                                //                 if(!isRequestPending){

                                //                     console.log("isRequestPending");
                                //                     isRequestPending = true;

                                //                     // 禁用按钮
                                //                     // $('#quantity').prop('disabled', true);

                                //                     // 修复按钮禁用
                                //                     $('#quantity_' + productId).prop('disabled', true);

                                                    
                                //                     var quantity = $(this).val(); // 获取当前输入的购买数量
                                //                     var productPrice = $('#productPrice').attr('value'); // 假设产品价格是从页面元素获取的

                                //                     var controllerLink = '{$controllerLink|escape:'javascript'}';

                                //                     console.log("controllerLink2");
                                //                     console.log(controllerLink);

                                //                     // var fullUrl = baseUrl + 'module/' + moduleName + '/' + controllerName; // 构建完整的 URL
                                //                     // var fullUrl = baseUrl + controllerLink; // 构建完整的 URL
                                //                     var fullUrl = controllerLink; // 构建完整的 URL

                                //                     console.log("fullUrl");
                                //                     console.log(fullUrl);

                                //                     // AJAX 请求获取更新的支付链接
                                //                     $.ajax({
                                //                         type: 'POST',
                                //                         // url: '/index.php?fc=module&module=mfgptorderhtmlhome&controller=mfgptorderhtmllink',
                                //                         // url: '/index.php?module=mfgptorderhtmlhome&controller=mfgptorderhtmllink',
                                //                         // url: 'http://mamppro.com/en/module/tinlike/mfgptorderhtmllink',
                                //                         // url: 'http://mamppro.com/en/module/tinlike/paylink',
                                //                         url: fullUrl,
                                //                         // http://mamppro.com/en/module/tinlike/validation
                                //                         data: { 
                                //                             action: 'updatePaymentLink',
                                //                             quantity: quantity,
                                //                             productPrice: productPrice,
                                //                             productId: productId,
                                //                             // formData.append("ajax", "true");
                                //                             ajax: 'true'
                                //                         },
                                //                         success: function(response) {
                                //                             // var data = JSON.parse(response);

                                //                             data = response; 

                                //                             // 更新订单总金额显示
                                //                             $('#totalPrice').text("￥" + data.totalPrice);
                                //                             $('#hiddenTotalPrice').val(data.totalPrice); // 更新隐藏的总价格字段，用于支付时提交

                                //                             // var orderAmountFloat = 20;
                                //                             console.log("paylink");
                                //                             // console.log(data.wechatPayUrl + 'orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity);
                                //                             console.log(data.wechatPayUrl);



                                //                             // 更新支付链接
                                //                             // 注意：根据您的需求更新链接，以下代码为示例
                                //                             $('#wechatPayButton').off('click').on('click', function() {

                                //                                 // wechatPayUrlUpdate = data.wechatPayUrl + '&productId=' + productId + '&quantity=' + quantity;
                                //                                 // wechatPayUrlUpdate = data.wechatPayUrl;
                                //                                 // wechatPayUrlUpdate = data.wechatPayUrl + 'orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;     
                                //                                 // window.location.href = wechatPayUrlUpdate;

                                //                                 // 新增校验逻辑
                                //                                 var contactInput = layero.find('.contact');
                                //                                 if (!validateContact(contactInput.val())) {
                                //                                     // e.preventDefault(); // 阻止默认行为
                                //                                     event.preventDefault();
                                //                                     highlightError(contactInput);
                                //                                     layer.msg('请输入有效联系方式');
                                //                                     return false;
                                //                                 }

                                //                                 alert(data.wechatPayUrl);
                                //                                 window.location.href = data.wechatPayUrl;

                                //                             });
                                //                             $('#aliPayButton').off('click').on('click', function() {
                                //                                 // aliPayUrlUpdate = data.aliPayUrl + '&productId=' + productId + '&quantity=' + quantity;
                                                                
                                //                                 var contactInput = layero.find('.contact');
                                //                                 if (!validateContact(contactInput.val())) {
                                //                                     // e.preventDefault();
                                //                                     event.preventDefault();
                                //                                     highlightError(contactInput);
                                //                                     layer.msg('请输入有效联系方式');
                                //                                     return false;
                                //                                 }
                                                                
                                //                                 alert(data.aliPayUrl);
                                //                                 window.location.href = data.aliPayUrl;
                                //                                 // window.location.href = aliPayUrlUpdate;
                                //                             });

                                //                             isRequestPending = false;  // 请求完成，重置请求状态


                                //                         },
                                //                         error: function(xhr, status, error) {
                                //                             console.error("AJAX Error: " + error);
                                //                             isRequestPending = false;  // 请求完成，重置请求状态
                                //                         },
                                //                         complete: function() {
                                //                             isRequestPending = false;  // 请求完成，无论成功还是失败，重置请求状态
                                //                             // 重新启用按钮
                                //                             $('#quantity').prop('disabled', false);
                                //                         }
                                            
                                //                     });
                                //                 };
                                //             });
                                //         }
                                // });
                                // 移除多余的嵌套layer.open
                                // 直接在这里处理数量输入框逻辑
                                const quantityInput = layero.find('.purchase_num, #quantity_' + productId);
                                console.log("选择器:", '.purchase_num, #quantity_' + productId);
                                console.log("找到的元素:", quantityInput);
                                // console.log("DOM结构:", layero.html());
                                // 确保元素存在后再绑定事件
                                if(quantityInput.length > 0) {
                                    quantityInput.on('change', function() {
                                        console.log("ready");
                                        var $currentInput = $(this);  // 保存当前输入框的引用
                                        // 限制输入为正整数
                                        var currentQuantity = parseInt($(this).val(), 10);
                                        console.log(currentQuantity);
                                        if (isNaN(currentQuantity) || currentQuantity < 1) {
                                            //$(this).val(1);  // 如果输入非数字或小于1，则重置为1
                                            $currentInput.val(1);
                                            currentQuantity = 1;  // 确保currentQuantity变量也是正确的
                                        } else if (currentQuantity > popProductQuantity) {
                                            alert("输入的数量超过了库存上限！");
                                            // $(this).val(popProductQuantity);  // 将值设置为库存上限
                                            $currentInput.val(popProductQuantity);
                                            currentQuantity = popProductQuantity;  // 确保currentQuantity变量也是正确的
                                        }
                                        if(!isRequestPending){
                                            console.log("isRequestPending");
                                            isRequestPending = true;
                                            // 禁用按钮
                                            // $('#quantity').prop('disabled', true);
                                            // 禁用输入框
                                            $currentInput.prop('disabled', true);
                                            // 禁用支付按钮
                                            // $('#wechatPayButton, #aliPayButton').prop('disabled', true);
            

                                            // 修复按钮禁用
                                            $('#quantity_' + productId).prop('disabled', true);

                                            
                                            var quantity = $(this).val(); // 获取当前输入的购买数量
                                            var productPrice = $('#productPrice').attr('value'); // 假设产品价格是从页面元素获取的

                                            var controllerLink = '{$controllerLink|escape:'javascript'}';

                                            console.log("controllerLink2");
                                            console.log(controllerLink);

                                            // var fullUrl = baseUrl + 'module/' + moduleName + '/' + controllerName; // 构建完整的 URL
                                            // var fullUrl = baseUrl + controllerLink; // 构建完整的 URL
                                            var fullUrl = controllerLink; // 构建完整的 URL

                                            console.log("fullUrl");
                                            console.log(fullUrl);

                                            emailAddress =  layero.find('.contact').val();
                                            console.log("emailAddress");
                                            console.log(emailAddress);

                                            // AJAX 请求获取更新的支付链接
                                            $.ajax({
                                                type: 'POST',
                                                // url: '/index.php?fc=module&module=mfgptorderhtmlhome&controller=mfgptorderhtmllink',
                                                // url: '/index.php?module=mfgptorderhtmlhome&controller=mfgptorderhtmllink',
                                                // url: 'http://mamppro.com/en/module/tinlike/mfgptorderhtmllink',
                                                // url: 'http://mamppro.com/en/module/tinlike/paylink',
                                                url: fullUrl,
                                                // http://mamppro.com/en/module/tinlike/validation
                                                data: { 
                                                    action: 'updatePaymentLink',
                                                    quantity: quantity,
                                                    productPrice: productPrice,
                                                    productId: productId,
                                                    emailAddress: emailAddress, 
                                                    // formData.append("ajax", "true");
                                                    ajax: 'true'
                                                },
                                                success: function(response) {
                                                    // var data = JSON.parse(response);

                                                    data = response; 

                                                    // 更新订单总金额显示
                                                    $('#totalPrice').text("￥" + data.totalPrice);
                                                    $('#hiddenTotalPrice').val(data.totalPrice); // 更新隐藏的总价格字段，用于支付时提交

                                                    // var orderAmountFloat = 20;
                                                    console.log("paylink");
                                                    // console.log(data.wechatPayUrl + 'orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity);
                                                    console.log(data.wechatPayUrl);



                                                    // 更新支付链接
                                                    // 注意：根据您的需求更新链接，以下代码为示例
                                                    $('#wechatPayButton').off('click').on('click', function() {

                                                        // wechatPayUrlUpdate = data.wechatPayUrl + '&productId=' + productId + '&quantity=' + quantity;
                                                        // wechatPayUrlUpdate = data.wechatPayUrl;
                                                        // wechatPayUrlUpdate = data.wechatPayUrl + 'orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;     
                                                        // window.location.href = wechatPayUrlUpdate;

                                                        // 新增校验逻辑
                                                        var contactInput = layero.find('.contact');
                                                        if (!validateContact(contactInput.val())) {
                                                            // e.preventDefault(); // 阻止默认行为
                                                            event.preventDefault();
                                                            highlightError(contactInput);
                                                            layer.msg('请输入有效联系方式');
                                                            return false;
                                                        }

                                                        alert(data.wechatPayUrl);
                                                        window.location.href = data.wechatPayUrl;

                                                    });
                                                    $('#aliPayButton').off('click').on('click', function() {
                                                        // aliPayUrlUpdate = data.aliPayUrl + '&productId=' + productId + '&quantity=' + quantity;
                                                        
                                                        var contactInput = layero.find('.contact');
                                                        if (!validateContact(contactInput.val())) {
                                                            // e.preventDefault();
                                                            event.preventDefault();
                                                            highlightError(contactInput);
                                                            layer.msg('请输入有效联系方式');
                                                            return false;
                                                        }
                                                        
                                                        alert(data.aliPayUrl);
                                                        window.location.href = data.aliPayUrl;
                                                        // window.location.href = aliPayUrlUpdate;
                                                    });

                                                    isRequestPending = false;  // 请求完成，重置请求状态


                                                },
                                                error: function(xhr, status, error) {
                                                    console.error("AJAX Error: " + error);
                                                    isRequestPending = false;  // 请求完成，重置请求状态
                                                },
                                                complete: function() {
                                                    isRequestPending = false;  // 请求完成，无论成功还是失败，重置请求状态
                                                    // 重新启用按钮
                                                    //$('#quantity').prop('disabled', false);
                                                    $currentInput.prop('disabled', false);
                                                }
                                    
                                            });
                                        };
                                    });
                                }

                            }
                        });
                    },
                    move: '#ID-test-layer-move',
                    offset: '10px',
                });
            },
            error: function(jqXHR, textStatus, errorThrown){
                
                console.log(jqXHR.responseText);
                console.log(textStatus);
                console.log(errorThrown);
                alert("error"); 
            }
        });
    });

</script>