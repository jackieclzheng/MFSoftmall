{*
* 2007-2014 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2014 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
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
	<span class="navigation_page">{l s='Order history1'}</span>
	{* <h1 class="page-heading" style="margin-left: 75px; font-size: 32px">{l s='订单确认'}</h1> *}
{/capture}
{include file="$tpl_dir./errors.tpl"}
{* <h1 class="page-heading bottom-indent">{l s='Order history1'}</h1> *}
{* <br /> *}
<br />
<h1 class="page-heading bottom-indent" style="margin-left: 75px; font-size: 32px">{l s='订单历史'}</h1>
<br />
{* <p class="info-title">{l s='Here are the orders you\'ve placed since your account was created.'}</p> *}
<p class="info-title" style="margin-left: 75px;  margin-bottom: 10px;">{l s='请参考您当前的账号创建的所有订单历史记录。'}</p>
{* <br /> *}
{if $slowValidation}
	<div class="alert alert-warning"><button data-dismiss="alert" type="button" class="close">X</button>{l s='If you have just placed an order, it may take a few minutes for it to be validated. Please refresh this page if your order is missing.'}</div>
{/if}
<div class="block-center" id="block-history">
	{if $orders && count($orders)}
		{* <table id="order-list" class="table table-bordered footab" style="margin-left: 75px; margin-right: 40px; !important; width: 100%;"> *}
		<table id="order-list" class="table table-bordered footab" style="width: 90%; margin-left: 75px; margin-right: auto;">
			<thead>
				<tr>
					{* <th class="first_item" data-sort-ignore="true">{l s='Order reference'}</th> *}
					{* <th class="first_item status-column" data-sort-ignore="true">{l s='订单号'}</th> *}
					<th class="first_item" data-sort-ignore="true">{l s='订单号'}</th>
					{* <th class="item">{l s='Date'}</th> *}
					{* <th class="item status-column">{l s='日期'}</th> *}
					<th class="item">{l s='日期'}</th>
					{* <th data-hide="phone" class="item">{l s='Total price'}</th> *}
					{* <th data-hide="phone" class="item status-column">{l s='总价'}</th> *}
					<th data-hide="phone" class="item">{l s='总价'}</th>
					{* <th data-sort-ignore="true" data-hide="phone,tablet" class="item">{l s='Payment'}</th> *}
					{* <th data-sort-ignore="true" data-hide="phone,tablet" class="item status-column">{l s='付款方式'}</th> *}
					<th data-sort-ignore="true" data-hide="phone,tablet" class="item">{l s='付款方式'}</th>
					{* <th class="item">{l s='Status'}</th> *}
					{* <th class="item status-column">{l s='订单状态'}</th> *}
					<th class="item">{l s='订单状态'}</th>
					{* <th data-sort-ignore="true" data-hide="phone,tablet" class="item">{l s='Invoice'}</th> *}
					{* <th data-sort-ignore="true" data-hide="phone,tablet" class="last_item">&nbsp;</th> *}
					<th data-sort-ignore="true" data-hide="phone,tablet" class="last_item status-column">{l s='订单详情'}</th>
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
						{* <td class="history_invoice">
							{if (isset($order.invoice) && $order.invoice && isset($order.invoice_number) && $order.invoice_number) && isset($invoiceAllowed) && $invoiceAllowed == true}
								<a class="link-button" href="{$link->getPageLink('pdf-invoice', true, NULL, "id_order={$order.id_order}")|escape:'html':'UTF-8'}" title="{l s='Invoice'}" target="_blank">
									<i class="fa fa-file-text large"></i>{l s='PDF'}
								</a>
							{else}
								-
							{/if}
						</td> *}
						<td class="history_detail">
							{* <a class="btn btn-default" href="javascript:showOrder(1, {$order.id_order|intval}, '{$link->getPageLink('order-detail', true)|escape:'html':'UTF-8'}');"> *}
							<a href="javascript:showOrder(1, {$order.id_order|intval}, '{$link->getPageLink('order-detail', true)|escape:'html':'UTF-8'}');">
								<span style="font-size: 14px;">
									{* {l s='Details'} *}
									{l s='详情'}
								</span>
							</a>
							{* {if isset($opc) && $opc}
								<a class="link-button" href="{$link->getPageLink('order-opc', true, NULL, "submitReorder&id_order={$order.id_order}")|escape:'html':'UTF-8'}" title="{l s='Reorder'}">
							{else}
								<a class="link-button" href="{$link->getPageLink('order', true, NULL, "submitReorder&id_order={$order.id_order}")|escape:'html':'UTF-8'}" title="{l s='Reorder'}">
							{/if}
		                        <i class="icon-refresh"></i>{l s='Reorder'} *}
							</a>
						</td>
					</tr>
				{/foreach}
			</tbody>
		</table>
		<div id="block-order-detail" class="unvisible">&nbsp;</div>
	{else}
		<p class="alert alert-warning">{l s='You have not placed any orders.'}</p>
	{/if}
</div>
<ul class="footer_links clearfix">
	<li>
		<a class="btn btn-default" href="{$link->getPageLink('my-account', true)|escape:'html':'UTF-8'}">
			{* <span style="font-size: 12px; font-weight: bold;"> *}
			<span style="font-size: 12px; padding: 2px 2px !important; margin: 0px">
				{* {l s='Back to Your Account'} *}
				{l s='我的账户'}
			</span>
		</a>
	</li>
	<li>
		<a class="btn btn-default" href="{$base_dir}">
			{* <span>{l s='Home'}</span> *}
			{* <span style="font-size: 12px; font-weight: bold;">{l s='首页'}</span> *}
			<span style="font-size: 12px; padding: 2px 2px !important; margin: 0px">{l s='首页'}</span>
		</a>
	</li>
</ul>