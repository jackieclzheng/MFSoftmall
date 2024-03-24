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

<div class="home-banner" style="-webkit-font-smoothing: auto; ">
{* {$html_home} *}
    <div class="card">
        <div class="card-header" style="font-size:16px; text-align: left;font-weight: 300;height: 45px; padding-left: 24px;border-bottom: 30;padding-bottom: 0px;border-bottom-width: 0px; padding-right: 24px;">
            <p class="card-title"> OpenAI ChatGPT成品账号自动发货</p>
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
                    {foreach $products as $product}
                    

                        <tr class="itemgpt" style="height: 51px">
                            <td style="padding: 1px; line-height: 24px; font-weight:400; font-size: 14px; border-left-color: transparent; border-right-color: transparent; ">{$product.name}</td>
                            <td style="width:80px; text-align:center;font-size:14px;color: rgb(254,0,220);padding-bottom: 10px;padding-top: 10px; padding-right: 2px; padding-left: 0px; border-right-color: transparent;">{$product.price|string_format:"%.2f"}</td>
                            {* <td style="width:80px; color: rgb(46,194,93); text-align:center; font-weight:400; font-size: 14px; border-right-color: transparent">{$product.availability}</td> *}
                            {* <td style="width:80px; color: rgb(46,194,93); text-align:center; font-weight:400; font-size: 14px; border-right-color: transparent">{$product.quantity}</td> *}
                            <td style="width:80px; color: rgb(46,194,93); text-align:center; font-weight:400; font-size: 14px; border-right-color: transparent">{$product.product_stock}</td>
                            <td style="text-align: center; border-right-color: transparent; padding-left: 0px;padding-right: 0px;">
                                <form id="buy_block" action="" method="post">
                                    <p class="hidden">
                                        <input type="hidden" name="token" value="{$static_token}">
                                        <input type="hidden" name="id_product" value="{$product.id_product}" id="product_page_product_id"> 
                                        {* <input type="hidden" name="id_product" value="{$product->id|intval}" id="product_page_product_id">  *}
                                        <input type="hidden" name="add" value="1"> 
                                        <input type="hidden" name="id_product_attribute" id="idCombination" value="{$product.id_combination}">
                                    </p> 
                                    <a lay-on="test-page-move" style="color: rgb(128, 128, 128);font-size: 14px;border-bottom-style:solid;border-bottom-width: 1px;border-top-width: 1px;padding-top: 2px;padding-bottom: 2px;padding-left: 5px;border-right-width: 1px;border-bottom-color: transparent;border-top-color: transparent;border-left-color: transparent;border-right-color: transparent;border-image-width: 1;width: 58;height: 30;display: inline-block;border-left-width: 1px;margin-bottom: 0px;border-left-style: solid;border-right-style: solid;border-top-style: solid;padding-right: 5px;border-image-outset: 0;border-image-repeat: stretch;border-image-slice: 100%;border-image-source: none;box-shadow: 0 1px 4px 0 #ff99e899;border-bottom-left-radius: 10px;border-bottom-right-radius: 10px;border-top-left-radius: 10px;border-top-right-radius: 10px;">
                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i> 
                                            {* <button type="submit" name="Submit" id="add_to_cart" class="btn btn-default btn-lg"> *}
                                            {* <button type="submit" name="Submit" onClick="uploadFile" style="border-width: 0; background-color: transparent; color: rgb(128, 128, 128); "> *}
                                            {* <input type="button" class="button" onclick="uploadFile();" value="{l s='购买'}" style="display: inline; border-width: 0; background-color: transparent; color: rgb(128, 128, 128);" /> *}
                                            <input type="button" class="button" value="{l s='购买'}" style="display: inline; border-width: 0; background-color: transparent; color: rgb(128, 128, 128);" />
                                            {* <input type="button" class="button" onclick="uploadFile();" style="display: inline;" />   *}
                                                {* <span>  *}
                                                    {* 购买  *}
                                                {* </span>  *}
                                            {* </button> *}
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

{* {include file='./mfgptorderpop.tpl'} *}

{* <script src="./layui/layui.js"></script>  *}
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

        // 事件
        util.on('lay-on', {
            'test-page-move': function(){
                
                alert("testing");

                // var formData = new FormData(document.getElementById('buy_block'));
                var formData = new FormData();
                // formData.append("ajax", "true");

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

            //     layer.open({
            //         type: 1,
            //         // area: ['580px', '590'], // 宽高
            //         area: ['580px', '580'], // 宽高
            //         title: false,
            //         content: [
            //             // '<div class="layui-layer layui-layer-page" id="layui-layer100001" type="page" times="100001" showtime="0" contype="string" style="z-index: 19991015; width: 580px; height: 590px; position: fixed; top: 13px; left: 63.5px;">',
            //             '<div style="padding: 20px;">',
            //                     '<div class="layout commodity-di" style="">', 
            //                         '<div class="layout-content __html">',
            //                             '<form class="commodity-form">',
            //                                 '<p class="commodity_name" style="margin-bottom: 16px; font-size: 24px; text-align: center; margin-bottom: 20px; padding-bottom: 15px">',
            //                                 popProductName,
            //                                 '</p>',
            //                                 '<p class="share_url" style="margin-bottom: 16px; line-height: 24px; font-weight: bold;" data-clipboard-text="http://www.mfmooc.com"><i class="fa fa-share"></i> 将宝贝分享给好友</p>',
            //                                 // '<p class="description" style="margin-bottom: 16px">',
            //                                 '<p>OpenAI个人独享，自行登陆提取key</p>',
            //                                 '<p>先看教程<a href="http://www.mfmooc.com/" target="_blank" style="font-size: 14px;">http://www.mfmooc.com</a></p>',
            //                                 '<p><font size="5">支付异常加QQ：274175813</font></p>',
            //                                 '<p>工作时间：早九晚八</p>',
            //                                 // '</p>',
            //                                 '<p class="seckill general" style="display: none; margin-bottom: 16px">限时秒杀：<span class="seckill_timer"></span></p>',
            //                                 // '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price" id="productPrice" value="99"> ¥99 </span></p>',
            //                                 // '<p class="general" style="margin-bottom: 16px">商品单价：<input type="number" id="productPrice" value="99" readonly> </p>',
            //                                 // '<p>商品价格: <input type="number" id="productPrice" value="99" readonly></p>',
            //                                 // '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price" id="productPrice"> ￥' + data.products[0].unitPrice + '</span></p>',
            //                                 '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price" id="productPrice" value="',
            //                                 popUnitPrice,
            //                                 '"> ￥',
            //                                 popUnitPrice,
            //                                 '</span></p>',
            //                                 '<p class="general" style="margin-bottom: 16px">发货方式：<span class="delivery_way delivery_way_auto">自动发货</span></p>',
            //                                 '<p class="general" style="margin-bottom: 16px">联系方式：<input class="acg-input contact" type="text" name="contact" placeholder="请输入您的邮箱"></p>',
            //                                 '<p class="password general" style="display: none; margin-bottom: 16px">查询密码：<input class="acg-input" type="text" name="password" placeholder="请设置查询密码"></p>',
            //                                 '<p class="widget general" style="margin-bottom: 16px;"></p>',
            //                                 // '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"></p>',
            //                                 '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写"></p>',
            //                                 '<p class="general race-view" style="display: none; margin-bottom: 16px">选择种类：<span></span></p>',
            //                                 // '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"> <span class="kucun">库存：<span class="card_count card_count_general">一般</span></span></p>',
            //                                 '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" id="quantity"> <span class="kucun">库存：<span class="card_count card_count_general">', 
            //                                 popProductQuantity,
            //                                 '</span></span></p>',
            //                                 '<p class="general captcha_status" style="display: none; margin-bottom: 16px">人机验证：<input class="acg-input captcha-input" name="captcha" type="text" placeholder="请输入验证码"> <img class="captcha"></p>',
            //                                 '<p class="purchase_count general" style="display: none; margin-bottom: 16px"></p>',
            //                                 '<p class="general" style="margin-bottom: 16px">订单金额：<span class="trade_amount" id="totalPrice"> ￥' + popUnitPrice + '</span></p>',
            //                                 '<input type="hidden" id="hiddenTotalPrice" value="'  + popUnitPrice + '">' , 
            //                                 '<p class="general" style="margin-bottom: 16px">售前客服：<a target="_blank" class="qq-service" href="http://www.mfmooc.com"><i class="fa fa-qq"></i> QQ客服</a><a target="_blank" class="web-service" href="http://www.mfmooc.com"><i class="fa fa-user-plus"></i> 网页客服</a></p>',
            //                                 '<p class="lot" style="display: none; margin-bottom: 16px"></p>',
            //                                 '<p class="draft_status" style="display: none; margin-bottom: 16px"></p>',
            //                                 // '<input type="hidden" id="hiddenTotalPrice" name="totalPrice" value="10.00">' ,
            //                             '</form>',
            //                         '</div>',
            //                     '</div>', 
            //                     '<div class="layout pay-content">',
            //                         '<label><i class="fa fa-shopping-cart"></i> 付款</label>',
            //                         '<div class="pay_list">',
            //                             // '<a class="pay-button" href="http://mamppro.com/index.php?controller=order-detail&id_order=1" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/202303132031168684016.jpg"> 微信支付</a>',
            //                             // '<a class="pay-button" href="http://mamppro.com/en/module/tinlike/validation" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/202303132031168684016.jpg"> 微信支付</a>',
            //                             '<button id="wechatPayButton" class="pay-button" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/wechat.jpg">微信支付</button>',
            //                             '<button id="aliPayButton" class="pay-button" style="line-height: 22px;"><img src="{$content_dir}themes/{$themename}/images/chatGpt/alipay.jpg">支付宝支付</button>' ,
            //                         '</div>',
            //                     '</div>',
            //         // '</div>',
            //         '</div>'].join(''), 

            //         success: function(layero, index) {
            //                     var productPrice = layero.find('#productPrice')[0];
            //                     var quantity = layero.find('#quantity')[0];
            //                     var totalPrice = layero.find('#totalPrice')[0];
            //                     console.log(layero.find('#productPrice')[0]);
            //                     console.log(layero.find('#quantity')[0]);
            //                     console.log(layero.find('#totalPrice')[0]);
            //                     console.log(layero.find('#productPrice')[0].value);
            //                     console.log(layero.find('#productPrice')[0].getAttribute('value'));
            //                     console.log(layero.find('#quantity')[0].value);
            //                     console.log(layero.find('#totalPrice')[0].value);
            //                     console.log(productPrice.value);
            //                     console.log(totalPrice.textContent);

            //                     function handleWechatPay() {
            //                         orderAmountValue = layero.find('#productPrice')[0].getAttribute('value');
            //                         // console.log(layero.find('#productPrice')[0].value);
            //                         console.log(layero.find('#productPrice')[0].getAttribute('value'));
            //                         console.log(orderAmountValue);
            //                         // orderAmountFloat = parseFloat(orderAmountValue);
            //                         var orderAmountFloat = parseFloat(document.getElementById('hiddenTotalPrice').value);
            //                         console.log(orderAmountFloat);

            //                         // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmount;
            //                         var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmountFloat;
            //                         // 使用 window.location.href 跳转到微信支付链接
            //                         console.log(wechatPayUrl);
            //                         window.location.href = wechatPayUrl;
            //                     }

            //                     function handleAliPay() {
                
            //                         // var orderAmount = parseFloat($("#totalPrice").text().replace("¥", "")); // 获取订单金额
            //                         // console.log("order amount");
            //                         // console.log(orderAmount);
            //                         orderAmountValue = layero.find('#productPrice')[0].getAttribute('value');
                                    

            //                         // console.log(layero.find('#productPrice')[0].value);
            //                         console.log(layero.find('#productPrice')[0].getAttribute('value'));
            //                         console.log(orderAmountValue);
            //                         // orderAmountFloat = parseFloat(orderAmountValue);
            //                         var orderAmountFloat = parseFloat(document.getElementById('hiddenTotalPrice').value);
            //                         console.log(orderAmountFloat);

            //                         // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmount;
            //                         var aliPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmountFloat;
            //                         // 使用 window.location.href 跳转到微信支付链接
            //                         console.log(aliPayUrl);
            //                         window.location.href = aliPayUrl;
            //                     }
                                
            //                     // 当购买数量改变时更新合计金额
            //                     quantity.addEventListener('input', function() {
                                    
            //                         var productPriceValue = parseFloat(productPrice.getAttribute('value'));
            //                         // var total = productPrice.value * quantity.value;
            //                         // var total = productPrice.getAttribute('value') * quantity.value;
            //                         var total = productPriceValue * this.value;
            //                         // var total = priceNumber * quantity.value;

            //                         var formattedTotal = total.toFixed(2);

            //                         // totalPrice.textContent = "订单金额：   ¥" + total;
            //                         // totalPrice.textContent = "¥" + total;
            //                         // totalPrice.textContent = total;
            //                         totalPrice.textContent = "￥" + formattedTotal;

            //                         // document.getElementById('hiddenTotalPrice').value = total; // 更新隐藏域的值
            //                         document.getElementById('hiddenTotalPrice').value = formattedTotal;
            //                     });

            //                     layero.find('#wechatPayButton').on('click', handleWechatPay);
            //                     // aliPayButton
            //                     layero.find('#aliPayButton').on('click', handleAliPay);
            //         },
            //         move: '#ID-test-layer-move',
            //         offset: '10px'
            //     });
            // }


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
                    // console.log(data.products);
                    // var popUnitPrice = data.products[0].unitPrice; 
                    // var popUnitPrice = data.productPrice; 
                    // var roundedPrice = popUnitPrice.toFixed(2);
                    // var popUnitPrice = popUnitPrice.toFixed(2);
                    // console.log(roundedPrice);
                    // console.log(popUnitPrice);

                    console.log("parse float");
                    var popUnitPrice = parseFloat(data.productPrice);
                    if (!isNaN(popUnitPrice)) {
                        var popUnitPrice = popUnitPrice.toFixed(2);
                        console.log("popUnitPrice");
                        console.log(popUnitPrice);
                    } else {
                        console.error('data.productPrice is not a valid number');
                    }


                    // var popProductName = data.products[0].name; 
                    var popProductName = data.productName; 
                    // var popProductQuantity = data.products[0].product_quantity;
                    var popProductQuantity = data.stockQuantity;
                    console.log(popProductQuantity); 
                    // alert(unitPriceAlert); 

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
                                                    '<p class="password general" style="display: none; margin-bottom: 16px">查询密码：<input class="acg-input" type="text" name="password" placeholder="请设置查询密码"></p>',
                                                    '<p class="widget general" style="margin-bottom: 16px;"></p>',
                                                    // '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"></p>',
                                                    '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写"></p>',
                                                    '<p class="general race-view" style="display: none; margin-bottom: 16px">选择种类：<span></span></p>',
                                                    // '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"> <span class="kucun">库存：<span class="card_count card_count_general">一般</span></span></p>',
                                                    '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" id="quantity"> <span class="kucun">库存：<span class="card_count card_count_general">', 
                                                    popProductQuantity,
                                                    '</span></span></p>',
                                                    '<input type="hidden" id="hiddenQuantity" name="quantity" value="1">',
                                                    // '<input type="hidden" id="hiddenTotalPrice" value="'  + popUnitPrice + '">' ,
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
                                        var productPrice = layero.find('#productPrice')[0];
                                        var quantity = layero.find('#quantity')[0];
                                        var totalPrice = layero.find('#totalPrice')[0];
                                        console.log(layero.find('#productPrice')[0]);
                                        console.log(layero.find('#quantity')[0]);
                                        console.log(layero.find('#totalPrice')[0]);
                                        console.log(layero.find('#productPrice')[0].value);
                                        console.log(layero.find('#productPrice')[0].getAttribute('value'));
                                        console.log(layero.find('#quantity')[0].value);
                                        console.log(layero.find('#totalPrice')[0].value);
                                        console.log(productPrice.value);
                                        console.log(totalPrice.textContent);

                                        // function handleWechatPay() {
                                            
                                        
                                        //     var quantity = document.getElementById('hiddenQuantity').value;
                                            
                                        //     orderAmountValue = layero.find('#productPrice')[0].getAttribute('value');
                                        //     // console.log(layero.find('#productPrice')[0].value);
                                        //     console.log(layero.find('#productPrice')[0].getAttribute('value'));
                                        //     console.log(orderAmountValue);
                                        //     // orderAmountFloat = parseFloat(orderAmountValue);
                                        //     var orderAmountFloat = parseFloat(document.getElementById('hiddenTotalPrice').value);
                                        //     console.log(orderAmountFloat);

                                        //     // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmount;
                                        //     // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmountFloat;
                                        //     // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat;
                                        //     // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;
                                        //     var wechatPayUrl = baseUrl + '/' + languageCode + '/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;
                                        //     // 使用 window.location.href 跳转到微信支付链接
                                        //     console.log(wechatPayUrl);
                                        //     alert(wechatPayUrl); 
                                        //     window.location.href = wechatPayUrl;
                                        // }

                                        // function handleAliPay() {
                        
                                        //     var quantity = document.getElementById('hiddenQuantity').value;

                                        //     // var orderAmount = parseFloat($("#totalPrice").text().replace("¥", "")); // 获取订单金额
                                        //     // console.log("order amount");
                                        //     // console.log(orderAmount);
                                        //     orderAmountValue = layero.find('#productPrice')[0].getAttribute('value');
                                            

                                        //     // console.log(layero.find('#productPrice')[0].value);
                                        //     console.log(layero.find('#productPrice')[0].getAttribute('value'));
                                        //     console.log(orderAmountValue);
                                        //     // orderAmountFloat = parseFloat(orderAmountValue);
                                        //     var orderAmountFloat = parseFloat(document.getElementById('hiddenTotalPrice').value);
                                        //     console.log(orderAmountFloat);

                                        //     // var wechatPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmount;
                                        //     // var aliPayUrl = 'http://mamppro.com/en/module/tinlike/validation?order_amount=' + orderAmountFloat;
                                        //     // var aliPayUrl = 'http://mamppro.com/en/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat;
                                        //     // var aliPayUrl = 'http://mamppro.com/en/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;
                                        //     var aliPayUrl = baseUrl + '/' + languageCode + '/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;
                                        //     // 使用 window.location.href 跳转到微信支付链接
                                        //     console.log("aliPayUrl");
                                        //     console.log(aliPayUrl);
                                        //     alert("aliPayUrl");
                                        //     alert(aliPayUrl);
                                        //     window.location.href = aliPayUrl;
                                        // }

                                        // function getLanguageFromUrl() {
                                        //     var matches = window.location.pathname.match(/\/([a-zA-Z]{2})\//);
                                        //     return matches ? matches[1] : 'en'; // 默认为英语，如果URL中没有找到语言代码
                                        // }

                                        // // 获取当前页面的协议和主机名（例如 'http://mamppro.com'）
                                        // var baseUrl = window.location.protocol + '//' + window.location.host;

                                        // // 获取当前页面的语言代码
                                        // var languageCode = getLanguageFromUrl();

                                        // // 动态构建wechatPayUrl，包括域名、语言代码、订单金额、产品ID和数量
                                        // var wechatPayUrl = baseUrl + '/' + languageCode + '/module/tinlike/paymentorder?orderAmount=' + orderAmountFloat + '&productId=' + productId + '&quantity=' + quantity;

                                        // // 打印或使用wechatPayUrl
                                        // console.log(wechatPayUrl);
                                        
                                        // 当购买数量改变时更新合计金额
                                        // quantity.addEventListener('input', function() {
                                            
                                            
                                        //     document.getElementById('hiddenQuantity').value = this.value;

                                        //     // alert(document.getElementById('hiddenQuantity').value);

                                        //     var productPriceValue = parseFloat(productPrice.getAttribute('value'));
                                        //     // var total = productPrice.value * quantity.value;
                                        //     // var total = productPrice.getAttribute('value') * quantity.value;
                                        //     var total = productPriceValue * this.value;
                                        //     // var total = priceNumber * quantity.value;

                                        //    var formattedTotal = total.toFixed(2);

                                        //     // totalPrice.textContent = "订单金额：   ¥" + total;
                                        //     // totalPrice.textContent = "¥" + total;
                                        //     // totalPrice.textContent = total;
                                        //     totalPrice.textContent = "￥" + formattedTotal;

                                        //     // document.getElementById('hiddenTotalPrice').value = total; // 更新隐藏域的值
                                        //     document.getElementById('hiddenTotalPrice').value = formattedTotal;

                                        //     // var quantity = $(this).val(); // 获取当前输入的购买数量
                                        //     // var productPrice = $('#productPrice').attr('value'); // 假设产品价格是从某个元素获取的

                                        //     // // 发起 AJAX 请求，向后端发送当前的数量和产品价格
                                        //     // $.ajax({
                                        //     //     type: 'POST',
                                        //     //     // url: '/modules/mfgptorderhtmlhome/mfgptorderhtmllink.php', // 后端处理文件的路径
                                        //     //     url: '/index.php?fc=module&module=mfgptorderhtmlhome&controller=mfgptorderhtmllink',

                                        //     //     data: { 
                                        //     //         action: 'updatePaymentLink', // 可用于后端判断具体执行哪个操作
                                        //     //         quantity: quantity, 
                                        //     //         productPrice: productPrice
                                        //     //     },
                                        //     //     success: function(response) {
                                        //     //         // 假设后端返回的response是一个包含aliPayUrl、wechatPayUrl和totalPrice的JSON对象
                                        //     //         var data = JSON.parse(response);

                                        //     //         // 更新订单总金额显示
                                        //     //         $('#totalPrice').text("￥" + data.totalPrice);

                                        //     //         // 更新隐藏的总价格字段，用于支付时提交
                                        //     //         $('#hiddenTotalPrice').val(data.totalPrice);

                                        //     //         // 更新支付宝和微信支付的按钮点击事件，以使用新的支付链接
                                        //     //         $('#aliPayButton').off('click').on('click', function() {
                                        //     //             window.location.href = data.aliPayUrl;
                                        //     //         });
                                        //     //         $('#wechatPayButton').off('click').on('click', function() {
                                        //     //             window.location.href = data.wechatPayUrl;
                                        //     //         });
                                        //     //     },
                                        //     //     error: function(xhr, status, error) {
                                        //     //         // 错误处理
                                        //     //         console.error("AJAX Error: " + error);
                                        //     //     }
                                        //     // });
                                        // });

                                        $(document).ready(function() {
                                            // 当购买数量改变时更新合计金额并发起 AJAX 请求
                                            $('#quantity').on('input', function() {
                                                var quantity = $(this).val(); // 获取当前输入的购买数量
                                                var productPrice = $('#productPrice').attr('value'); // 假设产品价格是从页面元素获取的

                                                var controllerLink = '{$controllerLink|escape:'javascript'}';

                                                console.log("controllerLink");
                                                console.log(controllerLink);

                                                // var fullUrl = baseUrl + 'module/' + moduleName + '/' + controllerName; // 构建完整的 URL
                                                var fullUrl = baseUrl + controllerLink; // 构建完整的 URL

                                                console.log("fullUrl");
                                                console.log(fullUrl);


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
                                                            window.location.href = data.wechatPayUrl;

                                                        });
                                                        $('#aliPayButton').off('click').on('click', function() {
                                                            // aliPayUrlUpdate = data.aliPayUrl + '&productId=' + productId + '&quantity=' + quantity;
                                                            window.location.href = data.wechatPayUrl;
                                                            // window.location.href = aliPayUrlUpdate;
                                                        });
                                                    },
                                                    error: function(xhr, status, error) {
                                                        console.error("AJAX Error: " + error);
                                                    }
                                                });
                                            });

                                            // 其他代码 ...
                                        });


                                        // layero.find('#wechatPayButton').on('click', handleWechatPay);
                                        // // aliPayButton
                                        // layero.find('#aliPayButton').on('click', handleAliPay);
                            },
                            move: '#ID-test-layer-move',
                            offset: '10px'
                        });
                },
                error: function(jqXHR, textStatus, errorThrown){

                    // console.log(jqXHR.status);
                    // console.log(jqXHR.statusText);
                    console.log(jqXHR.responseText);
                    console.log(textStatus);
                    console.log(errorThrown);
                    alert("error"); 
                }
            });

            }
        });
    });
    // });

    //upload file
    // function uploadFile() {
        
    //     alert("testing");

    //     var formData = new FormData(document.getElementById('buy_block1'));

    //     // var tokens = document.getElementsByName("token");
    //     // if (tokens.length > 0){            
    //     //     var token = tokens[0].value;
    //     // }

    //     // var idProducts = document.getElementsByName("id_product");
    //     // if (idProducts.length > 0){            
    //     //     var idProduct = idProducts[0].value;
    //     // }

    //     // var tags = document.getElementsByName("add");
    //     // if (tags.length > 0){            
    //     //     var tag = tags[0].value;
    //     // }

    //     // var productAttributes = document.getElementsByName("id_product_attribute");
    //     // if (productAttributes.length > 0){            
    //     //     var productAttribute = productAttributes[0].value;
    //     // }

        
    //     // formData.append("token", token);
    //     // formData.append("id", idProduct);
    //     // formData.append("tag", tag);
    //     // formData.append("productAttribute", productAttribute);

    //     $.ajax({
    //                 type: 'post',
    //                 url: 'index.php?controller=cart',
    //                 data: formData,
    //                 dataType: "json",
    //                 contentType: false,
    //                 processData: false,
    //                 async: true,
    //                 cache: false,
    //                 success: function(data){
    //                     alert("success");
    //                 },
    //                 error: function(jqXHR, textStatus, errorThrown){

    //                     // console.log(jqXHR.status);
    //                     // console.log(jqXHR.statusText);
    //                     console.log(jqXHR.responseText);
    //                     console.log(textStatus);
    //                     console.log(errorThrown);
    //                     alert("error"); 
    //                 }
    //     });
        
    //     // if (isClick){
    //     //     isClick = false;
    //     //     add_loading(true)
    //     //     var name = tableName;
    //     //     var reportId = $("#draftReportId").val();
    //     //     if (document.getElementById('lefile').files[0]){
    //     //         var formData = new FormData(document.getElementById('filetest'));
    //     //         formData.append('frm_filename', document.getElementById('lefile').files[0]);
    //     //         formData.append('op', 'uploadfile');
    //     //         formData.append('columnName', columnName);
    //     //         formData.append('tableName', tableName);
    //     //         formData.append('id', id);
    //     //         formData.append('reportId', reportId);
    //     //         $.ajax({
    //     //             type: 'post',
    //     //             url: '/sharp/Govtinspection/file/uploadfile',
    //     //             data: formData,
    //     //             dataType: "json",
    //     //             contentType: false,
    //     //             processData: false,
    //     //             async: true,
    //     //             cache: false,
    //     //             success: function(data){
    //     //                 if (data.res==1){
    //     //                     let op = 'del';
    //     //                     if ($(name).selector == 'service_govt_insp_report'){
    //     //                         if ($('#file_list').find('li').is('.file_group')){
    //     //                             var className = $('#file_list').find('.file_group')[0]['className'];
    //     //                             var folderId = className.replace(/[^0-9]/ig,"");
    //     //                             $('.del_line_'+folderId+'').before('<li class="del_line_'+data.aFileInfo.id+'"><i class="tk-icon icon-tk-document"></i><span>'+document.getElementById('lefile').files[0].name+'</span>'
    //     //                                 +'<div class="pull-right"><a class="tk-icon a-icon icon-tk-download" onclick="downloadFile('+data.aFileInfo.id+',\''+name+'\','+id+',\''+data.aFileInfo.FilenameOriginal+'\')"></a>'
    //     //                                 +'<?php if (in_array("SERVICE_GOVT_INSPECTION_UPLOAD_FILE",$this->aUserPermission)){ ?><i class="tk-icon a-icon icon-tk-delete btn-left" onclick="delline(this,'+data.aFileInfo.id+',\''+name+'\',\''+op+'\',\''+columnName+'\',\''+id+'\',\''+data.aFileInfo.FilenameOriginal+'\')" data-original-title title></i><?php }else{ ?><i class="tk-icon icon-tk-delete btn-left" ></i><?php } ?></div></li>')
    //     //                         }else {
    //     //                             $('#file_list').append('<li class="del_line_'+data.aFileInfo.id+'"><i class="tk-icon icon-tk-document"></i><span>'+document.getElementById('lefile').files[0].name+'</span>'
    //     //                                 +'<div class="pull-right"><a class="tk-icon a-icon icon-tk-download" onclick="downloadFile('+data.aFileInfo.id+',\''+name+'\','+id+',\''+data.aFileInfo.FilenameOriginal+'\')"></a>'
    //     //                                 +'<?php if (in_array("SERVICE_GOVT_INSPECTION_UPLOAD_FILE",$this->aUserPermission)){ ?><i class="tk-icon a-icon icon-tk-delete btn-left" onclick="delline(this,'+data.aFileInfo.id+',\''+name+'\',\''+op+'\',\''+columnName+'\',\''+id+'\',\''+data.aFileInfo.FilenameOriginal+'\')" data-original-title title></i><?php }else{ ?><i class="tk-icon icon-tk-delete btn-left" ></i><?php } ?></div></li>');
    //     //                         }
    //     //                         files_show(this,'001');
    //     //                         $('#show_icon').addClass('show_icon');
    //     //                     }else if ($(name).selector == 'service_govt_insp_violation'){
    //     //                         $('#UploadImg').append('<tr>\n' +
    //     //                             '<td class="cus_th">\n' +
    //     //                             '<p class="file-upload-name" title="' +data.aFileInfo.FilenameOriginal+ '">' +data.aFileInfo.FilenameOriginal+ '</p>\n' +
    //     //                             '</td>\n' +
    //     //                             '<td class="text-center">' + data.history.CreatedDate + '</td>\n' +
    //     //                             '<td class="text-center">\n' +
    //     //                             '<div class="min_icon_box" >\n' +
    //     //                             '<a class="tk-icon a-icon icon-tk-download" onclick="downloadFile('+data.aFileInfo.id+',\''+name+'\','+id+',\'' +data.aFileInfo.FilenameOriginal+ '\')"></a>\n' +
    //     //                             '<?php if (in_array("SERVICE_GOVT_INSPECTION_UPLOAD_FILE",$this->aUserPermission)){ ?><i class="tk-icon a-icon icon-tk-delete" onclick="delline(this,'+data.aFileInfo.id+',\''+name+'\',\''+op+'\',\''+columnName+'\',\''+id+'\',\''+data.aFileInfo.FilenameOriginal+'\')" ><?php }else{ ?><i class="tk-icon a-icon icon-tk-delete"><?php } ?></i>\n' +
    //     //                             '</div>\n' +
    //     //                             '</td>\n' +
    //     //                             '</tr>');
    //     //                     }
    //     //                     isClick = true;
    //     //                     $('#historyLog').append('<tr>\n' +
    //     //                         ' <td class="text-center">'+data.history.Action+'</td>\n' +
    //     //                         ' <td class="text-center">'+data.history.CreatedDate+'</td>\n' +
    //     //                         ' <td class="text-center">'+data.history.CreatedBy+'</td>\n' +
    //     //                         ' <td class="text-center">'+data.history.reportStatus+'</td>\n' +
    //     //                         ' <td class="text-center"></td>\n' +
    //     //                         ' </tr>');
    //     //                 }
    //     //                 add_loading(false);
    //     //             },
    //     //             error: function(request){

    //     //             }
    //     //         });
    //     //     }else{
    //     //         $("[id=prompt-box]").modal("show");
    //     //         $("[id=prompt-box]").find('.modal-body').html('<p><?php echo html_xlate("Please select file",$modId); ?></p>');
    //     //         $("[id=prompt-box]").find('.modal-footer').find('.btn-primary').removeAttr('onclick');
    //     //         $("[id=prompt-box]").find('.modal-footer').find('.btn-primary').click(function(){
    //     //             $("[id=prompt-box]").modal("hide");
    //     //             textname(columnName,tableName);
    //     //             $("[id=prompt-box]").find('.modal-footer').find('.btn-primary').unbind();
    //     //         });
    //     //         return;
    //     //     }
    //     // }
    // }





</script>