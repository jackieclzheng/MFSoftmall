{*
* Guest Order Tracking Template
* 用于guest用户查询订单信息
*}

{capture name=path}{l s='查询订单' mod='tinlike'}{/capture}

<h1 class="page-heading">{l s='订单查询' mod='tinlike'}</h1>

{if isset($order)}
    {* 显示订单信息 *}
    <div class="box order-info-box">
        <h3 class="page-subheading">{l s='订单信息' mod='tinlike'}</h3>
        
        <div class="row">
            <div class="col-xs-12 col-md-8">
                <ul class="order-details-list">
                    <li><strong>{l s='订单号:' mod='tinlike'}</strong> {$order->reference}</li>
                    <li><strong>{l s='下单时间:' mod='tinlike'}</strong> {dateFormat date=$order->date_add full=1}</li>
                    <li><strong>{l s='订单状态:' mod='tinlike'}</strong> 
                        <span class="order-status" style="color: {if isset($order_state->color)}#{$order_state->color}{/if}">
                            {$order_state->name}
                        </span>
                    </li>
                    <li><strong>{l s='订单金额:' mod='tinlike'}</strong> {displayPrice price=$order->total_paid currency=$currency->id}</li>
                    <li><strong>{l s='支付方式:' mod='tinlike'}</strong> {$order->payment}</li>
                </ul>
            </div>
        </div>
    </div>

    {* 订单历史 *}
    {if $order_history}
    <div class="box order-history-box">
        <h3 class="page-subheading">{l s='订单状态历史' mod='tinlike'}</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th class="text-center">{l s='时间' mod='tinlike'}</th>
                    <th class="text-center">{l s='状态' mod='tinlike'}</th>
                </tr>
            </thead>
            <tbody>
                {foreach $order_history as $state}
                <tr>
                    <td class="text-center">{dateFormat date=$state.date_add full=1}</td>
                    <td class="text-center">
                        <span style="color: #{$state.color}; font-weight: bold;">
                            {$state.ostate_name}
                        </span>
                    </td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {/if}

    {* 产品信息 *}
    {if $products}
    <div class="box products-box">
        <h3 class="page-subheading">{l s='购买的产品' mod='tinlike'}</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>{l s='产品名称' mod='tinlike'}</th>
                    <th class="text-center">{l s='数量' mod='tinlike'}</th>
                    <th class="text-center">{l s='单价' mod='tinlike'}</th>
                    <th class="text-center">{l s='总价' mod='tinlike'}</th>
                </tr>
            </thead>
            <tbody>
                {foreach $products as $product}
                <tr>
                    <td>
                        <strong>{$product.product_name}</strong>
                        {if isset($product.product_reference) && $product.product_reference}
                            <br><small>SKU: {$product.product_reference}</small>
                        {/if}
                    </td>
                    <td class="text-center">{$product.product_quantity}</td>
                    <td class="text-center">{displayPrice price=$product.unit_price_tax_incl currency=$currency->id}</td>
                    <td class="text-center">{displayPrice price=$product.total_price_tax_incl currency=$currency->id}</td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {/if}

    {* 虚拟产品账号信息 - 最重要的部分 *}
    {if $virtual_products}
    <div class="box account-info-box">
        <h3 class="page-subheading">{l s='账号信息' mod='tinlike'}</h3>
        <div class="alert alert-success account-details">
            <h4 class="alert-heading">{l s='您的ChatGPT账号详情' mod='tinlike'}</h4>
            {foreach $virtual_products as $vp}
                {if $vp.product_username}
                <div class="account-item">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="account-field">
                                <i class="icon icon-user"></i>
                                <strong>{l s='用户名:' mod='tinlike'}</strong> 
                                <span class="account-value">{$vp.product_username}</span>
                                <button class="btn btn-xs btn-copy" onclick="copyToClipboard('{$vp.product_username|escape:'javascript'}')" title="复制用户名">
                                    <i class="icon icon-copy"></i>
                                </button>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="account-field">
                                <i class="icon icon-lock"></i>
                                <strong>{l s='密码:' mod='tinlike'}</strong> 
                                <span class="account-value">{$vp.product_password}</span>
                                <button class="btn btn-xs btn-copy" onclick="copyToClipboard('{$vp.product_password|escape:'javascript'}')" title="复制密码">
                                    <i class="icon icon-copy"></i>
                                </button>
                            </p>
                        </div>
                    </div>
                    {if $vp.additional_info}
                    <div class="row">
                        <div class="col-md-12">
                            <p class="account-field">
                                <i class="icon icon-info"></i>
                                <strong>{l s='附加信息:' mod='tinlike'}</strong> 
                                <span class="account-value">{$vp.additional_info}</span>
                            </p>
                        </div>
                    </div>
                    {/if}
                </div>
                {/if}
            {/foreach}
            
            <div class="usage-tips">
                <h5>{l s='使用说明:' mod='tinlike'}</h5>
                <ul>
                    <li>{l s='请使用上述账号信息登录ChatGPT官网' mod='tinlike'}</li>
                    <li>{l s='建议第一次登录后修改密码以确保账号安全' mod='tinlike'}</li>
                    <li>{l s='如有任何问题，请联系客服' mod='tinlike'}</li>
                </ul>
            </div>
        </div>
    </div>
    {/if}

    {* 操作按钮 *}
    <div class="box text-center">
        <a href="{$link->getModuleLink('tinlike', 'guestordertracking')}" class="btn btn-default">
            <i class="icon icon-search"></i> {l s='查询其他订单' mod='tinlike'}
        </a>
        {if $invoiceAllowed && $order->invoice}
        <a href="{$link->getPageLink('pdf-invoice', true, NULL, "id_order={$order->id}")|escape:'html':'UTF-8'}" 
           class="btn btn-primary" target="_blank">
            <i class="icon icon-file-pdf-o"></i> {l s='下载发票' mod='tinlike'}
        </a>
        {/if}
    </div>

{else}
    {* 显示查询表单 *}
    {include file="$tpl_dir./errors.tpl"}
    
    <div class="box search-form-box">
        <h3 class="page-subheading">{l s='请输入查询信息' mod='tinlike'}</h3>
        <p class="info-text">{l s='请输入您的订单号和下单时填写的邮箱地址来查询订单信息:' mod='tinlike'}</p>
        
        <form method="post" action="{$action|escape:'htmlall':'UTF-8'}" class="std">
            <div class="form-group">
                <label for="order_reference" class="required">
                    <i class="icon icon-bookmark"></i> {l s='订单号:' mod='tinlike'}
                </label>
                <input type="text" 
                       name="order_reference" 
                       id="order_reference"
                       value="{if isset($smarty.post.order_reference)}{$smarty.post.order_reference|escape:'htmlall':'UTF-8'}{/if}" 
                       class="form-control"
                       placeholder="{l s='例如: QIIXJXNUI' mod='tinlike'}"
                       required />
                <small class="help-text">{l s='订单号可在确认邮件中找到' mod='tinlike'}</small>
            </div>

            <div class="form-group">
                <label for="email" class="required">
                    <i class="icon icon-envelope"></i> {l s='邮箱地址:' mod='tinlike'}
                </label>
                <input type="email" 
                       name="email" 
                       id="email"
                       value="{if isset($smarty.post.email)}{$smarty.post.email|escape:'htmlall':'UTF-8'}{/if}" 
                       class="form-control"
                       placeholder="{l s='请输入下单时使用的邮箱地址' mod='tinlike'}"
                       required />
                <small class="help-text">{l s='请输入下单时填写的邮箱地址' mod='tinlike'}</small>
            </div>

            <div class="form-group text-center">
                <button type="submit" name="submitGuestOrderTracking" class="btn btn-primary btn-lg">
                    <i class="icon icon-search"></i> {l s='查询订单' mod='tinlike'}
                </button>
            </div>
        </form>
        
        <div class="help-section">
            <h4>{l s='需要帮助?' mod='tinlike'}</h4>
            <p>{l s='如果您找不到订单号或遇到其他问题，请联系我们的客服团队。' mod='tinlike'}</p>
        </div>
    </div>
{/if}

{* 复制功能的JavaScript *}
<script>
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            showMessage('已复制到剪贴板');
        });
    } else {
        // 兼容旧浏览器
        var textArea = document.createElement("textarea");
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showMessage('已复制到剪贴板');
    }
}

function showMessage(message) {
    var msg = document.createElement('div');
    msg.innerHTML = message;
    msg.style.cssText = 'position:fixed;top:20px;right:20px;background:#28a745;color:white;padding:10px 15px;border-radius:4px;z-index:9999;';
    document.body.appendChild(msg);
    setTimeout(function() {
        document.body.removeChild(msg);
    }, 2000);
}
</script>

{* 自定义样式 *}
<style>
.box {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.page-subheading {
    border-bottom: 2px solid #337ab7;
    padding-bottom: 10px;
    margin-bottom: 20px;
    color: #337ab7;
    font-weight: bold;
}

.order-details-list {
    list-style: none;
    padding: 0;
}

.order-details-list li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.order-details-list li:last-child {
    border-bottom: none;
}

.alert-success {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 20px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.account-item {
    background: rgba(255,255,255,0.7);
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 15px;
    border: 1px solid rgba(0,0,0,0.1);
}

.account-field {
    margin: 8px 0;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

.account-field i {
    margin-right: 8px;
    width: 16px;
}

.account-value {
    font-family: monospace;
    background: rgba(0,0,0,0.05);
    padding: 4px 8px;
    border-radius: 3px;
    margin: 0 8px;
    font-weight: bold;
}

.btn-copy {
    background: #17a2b8;
    color: white;
    border: none;
    padding: 2px 6px;
    border-radius: 3px;
    cursor: pointer;
    font-size: 11px;
}

.btn-copy:hover {
    background: #138496;
}

.usage-tips {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid rgba(0,0,0,0.1);
}

.usage-tips ul {
    margin: 10px 0;
    padding-left: 20px;
}

.usage-tips li {
    margin: 5px 0;
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.form-control:focus {
    border-color: #337ab7;
    outline: none;
    box-shadow: 0 0 5px rgba(51,122,183,0.3);
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    font-size: 14px;
    margin: 5px;
}

.btn-primary {
    background-color: #337ab7;
    color: white;
}

.btn-primary:hover {
    background-color: #286090;
    color: white;
}

.btn-default {
    background-color: #f8f9fa;
    color: #333;
    border: 1px solid #ddd;
}

.btn-default:hover {
    background-color: #e9ecef;
    color: #333;
}

.btn-lg {
    padding: 12px 25px;
    font-size: 16px;
}

.help-text {
    color: #666;
    font-size: 12px;
    margin-top: 5px;
    display: block;
}

.info-text {
    color: #666;
    margin-bottom: 20px;
    line-height: 1.5;
}

.help-section {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
    text-align: center;
    color: #666;
}

.help-section h4 {
    margin-bottom: 10px;
    color: #333;
}

.required:after {
    content: " *";
    color: #e74c3c;
}

.text-center {
    text-align: center;
}

.order-status {
    font-weight: bold;
    padding: 3px 8px;
    border-radius: 3px;
    background: rgba(0,0,0,0.05);
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
}

.table th,
.table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}

.table th {
    background-color: #f8f9fa;
    font-weight: bold;
}

.table-striped tbody tr:nth-child(odd) {
    background-color: #f9f9f9;
}

@media (max-width: 768px) {
    .box {
        padding: 15px;
        margin-bottom: 15px;
    }
    
    .account-field {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .account-value {
        margin: 5px 0;
        word-break: break-all;
    }
    
    .btn {
        width: 100%;
        margin: 5px 0;
    }
    
    .table {
        font-size: 12px;
    }
    
    .table th,
    .table td {
        padding: 8px 4px;
    }
}
</style>