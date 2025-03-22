{*
* 2007-2013 PrestaShop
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
*  @copyright  2007-2013 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7 " lang="{$lang_iso}"> <![endif]-->
<!--[if IE 7]><html class="no-js lt-ie9 lt-ie8 ie7" lang="{$lang_iso}"> <![endif]-->
<!--[if IE 8]><html class="no-js lt-ie9 ie8" lang="{$lang_iso}"> <![endif]-->
<!--[if gt IE 8]> <html class="no-js ie9" lang="{$lang_iso}"> <![endif]-->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="{$lang_iso}" lang="{$lang_iso}" class="off-canvas">
	<head>
		<title>{$meta_title|escape:'htmlall':'UTF-8'}</title>
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0" />
{if isset($meta_description) AND $meta_description}
		<meta name="description" content="{$meta_description|escape:html:'UTF-8'}" />
{/if}
{if isset($meta_keywords) AND $meta_keywords}
		<meta name="keywords" content="{$meta_keywords|escape:html:'UTF-8'}" />
{/if}
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />		
		<meta name="generator" content="PrestaShop" />
		<meta name="robots" content="{if isset($nobots)}no{/if}index,{if isset($nofollow) && $nofollow}no{/if}follow" />
		<link rel="icon" type="image/vnd.microsoft.icon" href="{$favicon_url}?{$img_update_time}" />
		<link rel="shortcut icon" type="image/x-icon" href="{$favicon_url}?{$img_update_time}" />
		<script type="text/javascript">
			var baseDir = '{$content_dir}';
			var baseUri = '{$base_uri}';
			var static_token = '{$static_token}';
			var token = '{$token}';
			var priceDisplayPrecision = {$priceDisplayPrecision*$currency->decimals};
			var priceDisplayMethod = {$priceDisplay};
			var roundMode = {$roundMode};
		</script>
<link href='http://fonts.googleapis.com/css?family=Racing+Sans+One' rel='stylesheet' type='text/css'>		
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/bootstrap.min.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/font-awesome.css" />	
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/animate.css" />					
{if isset($css_files)}
	{foreach from=$css_files key=css_uri item=media}
	<link href="{$css_uri}" rel="stylesheet" type="text/css" media="{$media}" />
	{/foreach}
{/if}
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/jcarousel.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/owl.carousel.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/owl.theme.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/kefu.css" />

<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/theme-responsive.css" />
{if $layout=='layout2'}
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/theme-layout2.css" />
{/if}
{if $skin!=''}
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/theme-{$skin}.css" />
{/if}
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/profile.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/jmstools/jmstools.css" />
{if isset($js_defer) && !$js_defer && isset($js_files) && isset($js_def)}
	{$js_def}
	{foreach from=$js_files item=js_uri}
	<script type="text/javascript" src="{$js_uri|escape:'html':'UTF-8'}"></script>
	{/foreach}
{/if}
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/jquery.jcarousel.min.js"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/owl.carousel.js"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/jquery.cookie.js"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/jquery.viewportchecker.js"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/kefu.js"></script>
{if $tools && !$content_only}
<script type="text/javascript" src="{$content_dir}themes/{$themename}/jmstools/jmstools.js"></script>
{/if}
<style type="text/css"> 
  {$custom_css}
</style>
<!--[if lt IE 9]>
<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
{$HOOK_HEADER}

<head>
    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="keywords" content="OpenAI帐号,ChatGPT帐号在线购买,OpenAI帐号批发,OpenAI定制帐户购买,OpenAI验证码">
    <meta name="description" content="ChatGPT店铺提供OpenAI ChatGPT帐号，源头一手货源，可定制你的openai账户，openai账户批发价格便宜，账号辅助注册，解决验证码问题。">
    <link href="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/favicon.ico" rel="icon">
    <link rel="stylesheet" href="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/bootstrap.min.css">
    <link rel="stylesheet" href="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/font-awesome.min.css">
    <link rel="stylesheet" href="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/i.css">
    <link href="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/Main.css" rel="stylesheet">
    <script src="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/hm.js"></script><script src="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/jquery.min.js"></script>
    <script src="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/acg.js"></script>
    <title>OpenAI ChatGPT账号批发 - ChatGPT店铺</title>
    <!--start::HOOK-->
        <!--end::HOOK-->
    <script>
        const cache_status = parseInt("0");
        const cache_expire = parseInt("60");
    </script>
<script type="text/javascript" src="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/layer.js"></script><link rel="stylesheet" href="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/layer.css" id="layuicss-layer"><script type="text/javascript" src="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/clipboard.js"></script></head>
<body style="background: url(&#39;https://i.imgtg.com/2023/03/27/jRr1N.png&#39;) fixed no-repeat;background-size: cover;">
<div id="app">
    <nav class="navbar navbar-expand-lg navbar-light bg-light" style="background-color: rgba(255,255,255,0.85) !important;">
        <div class="container">
            <div class="navbar-brand">
                <a href="https://buy.bchatgpt.top/">
                    <img src="./OpenAI ChatGPT账号批发 - ChatGPT店铺_files/favicon.ico" height="30px" style="border-radius: 50%;box-shadow: #f0d1d4 1px 1px 1px;">
                     <span style="position: relative;top: 4px;left: 3px;font-weight: bold;color: #1396558a;">  OpenAI ChatGPT店铺               </span></a>

                              </div>
            <div class="row">
                <a class="nav-link" href="https://buy.bchatgpt.top/" style="font-weight: bolder;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> 购物</a>
                <a class="nav-link" href="https://buy.bchatgpt.top/user/index/query" style="font-weight: bolder;"><i class="fa fa-search-plus" aria-hidden="true"></i> 查订单</a>
                
                            </div>
            <!--<div class="navbar-collapse">
                <ul class="navbar-nav mr-auto"></ul>
            </div>-->
        </div>
    </nav>  



</head>
	
	<body {if isset($page_name)}id="{$page_name|escape:'htmlall':'UTF-8'}"{/if} class="shop-{$cart->id_shop} responsive {if isset($page_name)}{$page_name|escape:'html':'UTF-8'}{/if}{if isset($body_classes) && $body_classes|@count} {implode value=$body_classes separator=' '}{/if}{if $hide_left_column} hide-left-column{/if}{if $hide_right_column} hide-right-column{/if}{if $content_only} content_only{/if} lang_{$lang_iso}">
	<div class="loader">
	  <div class="bubblingG">
	  	<img src="{$content_dir}themes/{$themename}/img/ajax-loader.gif" />
	   </div>
	</div>
	<nav id="off-canvas-menu">
		<div id="off-canvas-menu-title">MENU<span id="off-canvas-menu-close" class="fa fa-times-circle"></span></div>
		{if !empty($HOOK_TOPNAV) }
			{* {$HOOK_TOPNAV}								 *}
		{/if}
	</nav>
	<div id="outer">
  		<div id="outer-canvas">
	{if !$content_only}
		{if isset($restricted_country_mode) && $restricted_country_mode}
		<div id="restricted-country">
			<p>{l s='You cannot place a new order from your country.'} <span class="bold">{$geolocation_country}</span></p>
		</div>
		{/if}
		<div id="page" class="clearfix">
			<!-- Header -->			
			{* <header>
				<section class="topbar">
					<div class="container">
						{$HOOK_TOP}
					</div>
				</section>	
				<section class="header-bar">
					<div class="container">
						<div class="header-logo pull-left">
							<div class="navbar-logo">
								<a href="{$base_dir}" id="header-logo" title="{$shop_name|escape:'html':'UTF-8'}"><img alt="{$shop_name|escape:'html':'UTF-8'}" src="{$content_dir}themes/{$themename}/img/logo.png"></a>						
							</div>
						</div>
						<div class="topnav slidedown pull-left">
							<a id="off-canvas-menu-toggle" href="#"><span class="fa fa-bars"></span></a>
							{if !empty($HOOK_TOPNAV) }							
								{$HOOK_TOPNAV}							
							{/if}
						</div>
						<div class="pull-right">
							{hook h="displayTopColumn"}
						</div>
					</div>
				</section>		
				<div class="top-right pull-right">
					<div class="items">					
						{hook h="displayNav"}
					</div>					             
				</div>	
			</header>		 *}
			{if !empty($HOOK_SLIDESHOW) && $page_name=='index'}
			<section class="slideshow">
					{* {$HOOK_SLIDESHOW}									 *}
			</section>
			{/if}			
			{if $page_name!='index' }
			<section class="breadcrumbs-section">
					{* {include file="$tpl_dir./breadcrumb.tpl"} *}
			</section>
			{/if}						
			<!--  Columns -->
			{if $page_name!='index'}
			<section class="container page-content">
				<div class="row">							
					{if $page_name!='index' && $page_name!='product' && !$hide_left_column && !empty($HOOK_LEFT_COLUMN)}
					<!-- Left -->
					<aside class="col-sm-4 col-md-4 col-lg-4 content-aside">
						<div class="content-aside-inner"> 
							{* {$HOOK_LEFT_COLUMN} *}
						</div>	
					</aside>					
					{/if}
					<!-- Center -->
					{$show_left = !$hide_left_column && !empty($HOOK_LEFT_COLUMN)}
					{$show_right = !$hide_right_column && !empty($HOOK_RIGHT_COLUMN)}
					{if $page_name!='index' && $page_name!='product'}
						{if $show_left && $show_right}
							<section class="content-center container">
						{elseif ($show_left && !$show_right) || (!$show_left && $show_right)}
							<section class="col-sm-8 col-md-8 col-lg-8 content-center">
						{else}
							<section class="content-center container">							
						{/if}
					
					{else}					
					<section class="content-center container">		
					{/if}
			{/if}			
	{/if}
