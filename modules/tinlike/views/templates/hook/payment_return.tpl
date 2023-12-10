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
	/* .custom-underline {
		display: inline-block; 
		border-bottom: 1px solid #7a7878; 
		padding-bottom: 0px; 
		width: auto;
		max-width: 90%;
	} */


	.small-text {
    	font-size: 13px; /* 或者使用像素值，例如 12px */
	}


	.custom-underline {
		position: relative; /* 设置定位上下文 */
		display: inline-block; /* 确保元素根据内容调整宽度 */
	}

	.custom-underline:after {
		content: ''; /* 伪元素内容为空 */
		position: absolute; /* 绝对定位，相对于父元素进行定位 */
		left: 50%; /* 从左边开始 */
		bottom: 0px; /* 下划线距离文字的距离 */
		width: 90%; /* 下划线的宽度，可以自由调整 */
		height: 0.5px; /* 下划线的高度 */
		background: #000; /* 下划线的颜色 */
		transform: translateX(-50%);
		/* 如果需要下划线居中对齐，可以使用以下两个属性 */
		/* margin-left: auto; */
		/* margin-right: auto; */
	}


	</style>
{/literal}

	
{if $status == 'ok'}
	<div class="box">
		
		{* <br /> *}
		<br />
		<p class="cheque-indent">
			{* <strong class="dark">{l s='Your order on %s is complete.' sprintf=$shop_name mod='tinlike'}</strong> *}
			<strong class="dark" style="margin-left: 78px;">{l s='您在%s的订单已完成。' sprintf=$shop_name mod='tinlike'}</strong>
		</p>
		{* <br /> <strong>{l s='Your order will be sent as soon as we receive payment.' mod='tinlike'}</strong> *}
		{* <br /> <strong>&nbsp;&nbsp;&nbsp;&nbsp;{l s='稍后我们会将订单以电子邮件的方式发送到您的邮箱。' mod='tinlike'}</strong> *}
		<strong style="margin-left: 78px;">{l s='稍后我们会将订单以电子邮件的方式发送到您的邮箱。' mod='tinlike'}</strong>
		{* <br />{l s='If you have questions, comments or concerns, please contact our' mod='tinlike'} <a href="{$link->getPageLink('contact', true)|escape:'html':'UTF-8'}">{l s='expert customer support team. ' mod='tinlike'}</a>. *}
		{* <br />&nbsp;&nbsp;&nbsp;&nbsp;{l s='如您有任何疑问，请联系我们的' mod='tinlike'|trim}<a href="{$link->getPageLink('contact', true)|escape:'html':'UTF-8'}"><span class="custom-underline small-text">{l s='客服人员' mod='tinlike'}</span>。</a> *}
		<br /><span style="margin-left: 78px;">{l s='如您有任何疑问，请联系我们的' mod='tinlike'|trim}</span><a href="{$link->getPageLink('contact', true)|escape:'html':'UTF-8'}"><span class="custom-underline small-text">{l s='客服人员' mod='tinlike'}</span></a>。
		<br />
		<br />
		
	</div>
{else}
	<p class="alert alert-warning">
		{* {l s='We noticed a problem with your order. If you think this is an error, feel free to contact our' mod='tinlike'} *}
		{l s='抱歉，您的订单付款失败，请联系我们的' mod='tinlike'} 
		{* <a href="{$link->getPageLink('contact', true)|escape:'html':'UTF-8'}">{l s='expert customer support team. ' mod='tinlike'}</a>. *}
		<a href="{$link->getPageLink('contact', true)|escape:'html':'UTF-8'}">{l s='客服人员。' mod='tinlike'}</a>.
	</p>
{/if}


