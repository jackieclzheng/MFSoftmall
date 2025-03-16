
<head>
{* <link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/layui.css"> *}
</head>


<script> 
layui.use(function(){
  var $ = layui.$;
  var layer = layui.layer;
  var util = layui.util;
  var form = layui.form;
  // 事件
  util.on('lay-on', {
    'test-page-move': function(){
      layer.open({
        type: 1,
        area: ['620px', '615px'], // 宽高
        title: false,
        content: ['<div style="padding: 20px;">',
                    '<div class="layout commodity-di" style="">', 
                        '<div class="layout-content __html">',
                            '<form class="commodity-form">',
                                '<p class="commodity_name" style="margin-bottom: 16px; font-size: 24px; text-align: center; margin-bottom: 20px; padding-bottom: 15px">ChatGPT个人独享[自动发货] - 封号包补 - 人工注册 - 质保180天 - 5刀余额</p>',
                                '<p class="share_url" style="margin-bottom: 16px; line-height: 24px; font-weight: bold;" data-clipboard-text="http://www.mfmooc.com"><i class="fa fa-share"></i> 将宝贝分享给好友</p>',
                                // '<p class="description" style="margin-bottom: 16px">',
                                '<p>OpenAI个人独享，自行登陆提取key</p>',
                                '<p>先看教程<a href="http://www.mfmooc.com/" target="_blank" style="font-size: 14px;">http://www.mfmooc.com</a></p>',
                                '<p><font size="5">支付异常加QQ：274175813</font></p>',
                                '<p>工作时间：早九晚八</p>',
                                // '</p>',
                                '<p class="seckill general" style="display: none; margin-bottom: 16px">限时秒杀：<span class="seckill_timer"></span></p>',
                                '<p class="general" style="margin-bottom: 16px">商品单价：<span class="price">¥99 </span></p>',
                                '<p class="general" style="margin-bottom: 16px">发货方式：<span class="delivery_way delivery_way_auto">自动发货</span></p>',
                                '<p class="general" style="margin-bottom: 16px">联系方式：<input class="acg-input contact" type="text" name="contact" placeholder="请输入您的邮箱"></p>',
                                '<p class="password general" style="display: none; margin-bottom: 16px">查询密码：<input class="acg-input" type="text" name="password" placeholder="请设置查询密码"></p>',
                                '<p class="widget general" style="margin-bottom: 16px;"></p>',
                                '<p class="coupon general" style="display: none; margin-bottom: 16px">优惠代卷：<input class="acg-input" type="text" name="coupon" placeholder="没有可不填写" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"></p>',
                                '<p class="general race-view" style="display: none; margin-bottom: 16px">选择种类：<span></span></p>',
                                '<p class="general" style="margin-bottom: 16px">购买数量：<input class="acg-input purchase_num" type="number" name="num" value="1" onchange="acg.API.tradeAmountPerform(&#39;.trade_amount&#39;)"> <span class="kucun">库存：<span class="card_count card_count_general">一般</span></span></p>',
                                '<p class="general captcha_status" style="display: none; margin-bottom: 16px">人机验证：<input class="acg-input captcha-input" name="captcha" type="text" placeholder="请输入验证码"> <img class="captcha"></p>',
                                '<p class="purchase_count general" style="display: none; margin-bottom: 16px"></p>',
                                '<p class="general" style="margin-bottom: 16px">订单金额：<span class="trade_amount">¥99</span></p>',
                                '<p class="general" style="margin-bottom: 16px">售前客服：<a target="_blank" class="qq-service" href="https://wpa.qq.com/msgrd?v=1&amp;uin=735323047"><i class="fa fa-qq"></i> QQ客服</a><a target="_blank" class="web-service" href="https://buy.bchatgpt.top/"><i class="fa fa-user-plus"></i> 网页客服</a></p>',
                                '<p class="lot" style="display: none; margin-bottom: 16px"></p>',
                                '<p class="draft_status" style="display: none; margin-bottom: 16px"></p>',
                            '</form>',
                        '</div>',
                    '</div>', 
                    '<div class="layout pay-content">',
                        '<label><i class="fa fa-shopping-cart"></i> 付款</label>',
                        '<div class="pay_list">',
                            '<a class="pay-button" onclick="acg.API.tradePerform(10)" style="line-height: 22px;"><img src="/assets/cache/images/202303132031168684016.jpg"> 微信支付 debug</a>',
                        '</div>',
                    '</div>',
        '</div>'].join(''),
        move: '#ID-test-layer-move'
      });
    },
  })
});
</script>