{*
* Guest Order Tracking Template
* 用于guest用户查询订单信息
*}

{literal}
	<style>
		.table-bordered {
            margin-right: 20px; /* 增加右侧空隙 */
        }
        .table-bordered th, .table-bordered td {
            text-align: center; /* 内容居中 */
        }
        .status-column {
            width: 150px; /* 状态列宽度调整为80px，您可以根据需求调整这个值 */
        }

		#order-list td, #order-list th {
  			vertical-align: middle !important;
		}

		#order-list {
    		table-layout: fixed; /* 添加这个属性 */
    		width: 90%; /* 表格宽度 */
    		margin-left: 75px;
    		margin-right: auto;
  		}

	</style>
{/literal}

{capture name=path}
	<a href="{$link->getPageLink('my-account', true)|escape:'html':'UTF-8'}">
		{l s='My account'}
	</a>
	<span class="navigation-pipe">{$navigationPipe}</span>
	<span class="navigation_page">{l s='订单查询' mod='tinlike'}</span>
{/capture}
{include file="$tpl_dir./errors.tpl"}
<br />
<h1 class="page-heading bottom-indent" style="margin-left: 75px; font-size: 32px">{l s='订单查询' mod='tinlike'}</h1>
<br />

{if isset($orders) && count($orders)}
    <p class="info-title" style="margin-left: 75px; margin-bottom: 10px;">{l s='请参考您当前邮箱下的所有订单历史记录。' mod='tinlike'}</p>
    <div class="block-center" id="block-history">
        <table id="order-list" class="table table-bordered footab" style="width: 90%; margin-left: 75px; margin-right: auto;">
            <thead>
                <tr>
                    <th class="first_item" data-sort-ignore="true">{l s='订单号' mod='tinlike'}</th>
                    <th class="item">{l s='日期' mod='tinlike'}</th>
                    <th data-hide="phone" class="item">{l s='总价' mod='tinlike'}</th>
                    <th data-sort-ignore="true" data-hide="phone,tablet" class="item">{l s='付款方式' mod='tinlike'}</th>
                    <th class="item">{l s='订单状态' mod='tinlike'}</th>
                    <th data-sort-ignore="true" data-hide="phone,tablet" class="last_item status-column">{l s='订单详情' mod='tinlike'}</th>
                </tr>
            </thead>
            <tbody>
                {foreach from=$orders item=order name=myLoop}
                    <tr class="{if $smarty.foreach.myLoop.first}first_item{elseif $smarty.foreach.myLoop.last}last_item{else}item{/if} {if $smarty.foreach.myLoop.index % 2}alternate_item{/if}">
                        <td class="history_link bold">
                            {if isset($order.invoice) && $order.invoice && isset($order.virtual) && $order.virtual}
                                <i class="fa fa-download"></i>
                            {/if}
                            <a class="color-myaccount" href="javascript:showOrder(1, {$order.id_order|intval}, '{$link->getPageLink('order-detail', true)|escape:'html':'UTF-8'}');">
                                {Order::getUniqReferenceOf($order.id_order)}
                            </a>
                        </td>
                        <td data-value="{$order.date_add|regex_replace:"/[\-\:\ ]/":""}" class="history_date bold">
                            {dateFormat date=$order.date_add full=0}
                        </td>
                        <td class="history_price" data-value="{$order.total_paid}">
                            <span class="price">
                                {displayPrice price=$order.total_paid currency=$order.id_currency no_utf8=false convert=false}
                            </span>
                        </td>
                        <td class="history_method">{$order.payment|escape:'html':'UTF-8'}</td>
                        <td data-value="{$order.id_order_state}" class="history_state">
                            {if isset($order.order_state)}
                                <span class="label{if $order.id_order_state == 1 || $order.id_order_state == 10 || $order.id_order_state == 11} label-info{elseif $order.id_order_state == 5 || $order.id_order_state == 2 || $order.id_order_state == 12} label-success{elseif $order.id_order_state == 6 || $order.id_order_state == 7 || $order.id_order_state == 8} label-danger{elseif $order.id_order_state == 3 || $order.id_order_state == 9 || $order.id_order_state == 4} label-warning{/if}" {if $order.id_order_state > 12}style="background-color:{$order.order_state_color};"{/if}>
                                    {$order.order_state|escape:'html':'UTF-8'}
                                </span>
                            {/if}
                        </td>
                        <td class="history_detail">
                            <a href="javascript:showOrder(1, {$order.id_order|intval}, '{$link->getPageLink('order-detail', true)|escape:'html':'UTF-8'}');">
                                <span style="font-size: 14px;">
                                    {l s='详情' mod='tinlike'}
                                </span>
                            </a>
                        </td>
                    </tr>
                {/foreach}
            </tbody>
        </table>
        <div id="block-order-detail" class="unvisible">&nbsp;</div>
    </div>
{elseif isset($order)}
    {* 显示单个订单信息 - 保持原有逻辑 *}
    <p class="info-title" style="margin-left: 75px; margin-bottom: 10px;">{l s='订单详情信息' mod='tinlike'}</p>
    <div class="block-center" id="block-history">
        <table id="order-list" class="table table-bordered footab" style="width: 90%; margin-left: 75px; margin-right: auto;">
            <thead>
                <tr>
                    <th class="first_item" data-sort-ignore="true">{l s='订单号' mod='tinlike'}</th>
                    <th class="item">{l s='日期' mod='tinlike'}</th>
                    <th data-hide="phone" class="item">{l s='总价' mod='tinlike'}</th>
                    <th data-sort-ignore="true" data-hide="phone,tablet" class="item">{l s='付款方式' mod='tinlike'}</th>
                    <th class="item">{l s='订单状态' mod='tinlike'}</th>
                    <th data-sort-ignore="true" data-hide="phone,tablet" class="last_item status-column">{l s='订单详情' mod='tinlike'}</th>
                </tr>
            </thead>
            <tbody>
                <tr class="first_item">
                    <td class="history_link bold">
                        {if isset($order.invoice) && $order.invoice && isset($order.virtual) && $order.virtual}
                            <i class="fa fa-download"></i>
                        {/if}
                        <a class="color-myaccount" href="javascript:showOrder(1, {$order.id_order|intval}, '{$link->getPageLink('order-detail', true)|escape:'html':'UTF-8'}');">
                            {$order->reference}
                        </a>
                    </td>
                    <td data-value="{$order->date_add|regex_replace:"/[\-\:\ ]/":""}" class="history_date bold">
                        {dateFormat date=$order->date_add full=0}
                    </td>
                    <td class="history_price" data-value="{$order->total_paid}">
                        <span class="price">
                            {displayPrice price=$order->total_paid currency=$order->id_currency no_utf8=false convert=false}
                        </span>
                    </td>
                    <td class="history_method">{$order->payment|escape:'html':'UTF-8'}</td>
                    <td data-value="{$order->current_state}" class="history_state">
                        {if isset($order_state)}
                            <span class="label{if $order->current_state == 1 || $order->current_state == 10 || $order->current_state == 11} label-info{elseif $order->current_state == 5 || $order->current_state == 2 || $order->current_state == 12} label-success{elseif $order->current_state == 6 || $order->current_state == 7 || $order->current_state == 8} label-danger{elseif $order->current_state == 3 || $order->current_state == 9 || $order->current_state == 4} label-warning{/if}" {if $order->current_state > 12}style="background-color:{$order_state->color};"{/if}>
                                {$order_state->name|escape:'html':'UTF-8'}
                            </span>
                        {/if}
                    </td>
                    <td class="history_detail">
                        <a href="javascript:showOrder(1, {$order->id|intval}, '{$link->getPageLink('order-detail', true)|escape:'html':'UTF-8'}');">
                            <span style="font-size: 14px;">
                                {l s='详情' mod='tinlike'}
                            </span>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
        <div id="block-order-detail" class="unvisible">&nbsp;</div>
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
    <p class="info-title" style="margin-left: 75px; margin-bottom: 10px;">{l s='请输入下单时填写的邮箱地址来查询您的订单信息:' mod='tinlike'}</p>
    
    <div class="block-center" id="block-history">
        <div class="box search-form-box" style="width: 90%; margin-left: 75px; margin-right: auto; background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 25px; margin-bottom: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <form method="post" action="{$action|escape:'htmlall':'UTF-8'}" class="std">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="email" class="required" style="display: block; margin-bottom: 8px; font-weight: bold;">
                        <i class="icon icon-envelope"></i> {l s='邮箱地址:' mod='tinlike'}
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email"
                           value="{if isset($smarty.post.email)}{$smarty.post.email|escape:'htmlall':'UTF-8'}{/if}" 
                           class="form-control"
                           placeholder="{l s='请输入下单时使用的邮箱地址' mod='tinlike'}"
                           required 
                           style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" />
                    <small class="help-text" style="color: #666; font-size: 12px; margin-top: 5px; display: block;">{l s='请输入下单时填写的邮箱地址，系统将显示该邮箱下的所有订单' mod='tinlike'}</small>
                </div>

                <div class="form-group text-center" style="text-align: center;">
                    <button type="submit" name="submitGuestOrderTracking" class="btn btn-primary btn-lg" style="display: inline-block; padding: 12px 25px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; text-align: center; font-size: 16px; margin: 5px; background-color: #337ab7; color: white;">
                        <i class="icon icon-search"></i> {l s='查询订单' mod='tinlike'}
                    </button>
                </div>
            </form>
            
            <div class="help-section" style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #666;">
                <h4 style="margin-bottom: 10px; color: #333;">{l s='需要帮助?' mod='tinlike'}</h4>
                <p>{l s='如果您遇到任何问题，请联系我们的客服团队。' mod='tinlike'}</p>
            </div>
        </div>
    </div>
{/if}

<ul class="footer_links clearfix">
	<li>
		<a class="btn btn-default" href="{$link->getPageLink('my-account', true)|escape:'html':'UTF-8'}">
			<span style="font-size: 12px; padding: 2px 2px !important; margin: 0px">
				{l s='我的账户' mod='tinlike'}
			</span>
		</a>
	</li>
	<li>
		<a class="btn btn-default" href="{$base_dir}">
			<span style="font-size: 12px; padding: 2px 2px !important; margin: 0px">{l s='首页' mod='tinlike'}</span>
		</a>
	</li>
</ul>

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

{* 保留账号信息显示的自定义样式 *}
<style>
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

.required:after {
    content: " *";
    color: #e74c3c;
}

@media (max-width: 768px) {
    .account-field {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .account-value {
        margin: 5px 0;
        word-break: break-all;
    }
}
</style>