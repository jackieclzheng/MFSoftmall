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
		
		<!-- 防止布局闪烁的关键样式 -->
		<style>
			/* 页面加载时隐藏内容，防止布局闪烁 */
			body { 
				opacity: 0; 
				transition: opacity 0.5s ease-in-out;
				visibility: hidden;
			}
			body.page-loaded { 
				opacity: 1; 
				visibility: visible;
			}
			
			/* 为关键元素设置基础尺寸，防止布局跳动 */
			.loader {
				position: fixed;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				background: #fff;
				z-index: 9999;
				display: flex;
				align-items: center;
				justify-content: center;
			}
			
			/* 基础容器样式 */
			.container { min-height: 50px; }
			#page { min-height: 100vh; }
			
			/* Revolution Slider 基础尺寸 */
			.tp-banner, .slideshow { 
				min-height: 400px; 
				width: 100%; 
				position: relative;
			}
		</style>
		
		<script type="text/javascript">
			var baseDir = '{$content_dir}';
			var baseUri = '{$base_uri}';
			var static_token = '{$static_token}';
			var token = '{$token}';
			var priceDisplayPrecision = {$priceDisplayPrecision*$currency->decimals};
			var priceDisplayMethod = {$priceDisplay};
			var roundMode = {$roundMode};
			
			// 全局错误处理，防止 JS 错误中断页面渲染
			window.addEventListener('error', function(e) {
				console.warn('JavaScript error caught:', e.message, 'at', e.filename, ':', e.lineno);
				return true; // 阻止错误冒泡
			});
		</script>

<!-- 字体加载优化 - 使用本地备用字体 -->
<link href='http://fonts.googleapis.com/css?family=Racing+Sans+One' rel='stylesheet' type='text/css' onerror="this.onerror=null;this.disabled=true;">		

<!-- 核心 CSS 文件 -->
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/bootstrap.min.css" />
{* 注释掉可能有问题的字体文件，使用系统默认字体 *}
{* <link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/font-awesome.css" /> *}
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/font-awesome.min.css" onerror="this.onerror=null;this.disabled=true;">
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/animate.css" />					

{if isset($css_files)}
	{foreach from=$css_files key=css_uri item=media}
	<link href="{$css_uri}" rel="stylesheet" type="text/css" media="{$media}" onerror="this.onerror=null;this.disabled=true;" />
	{/foreach}
{/if}

<!-- 组件样式文件 -->
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/jcarousel.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/owl.carousel.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/owl.theme.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/kefu.css" />
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/theme-responsive.css" />

{* ChatGPT page section css*}
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/i.css">
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/Main.css">
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/layergpt.css">
<link rel="stylesheet" type="text/css" href="{$content_dir}themes/{$themename}/css/layui.css">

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
	<script type="text/javascript" src="{$js_uri|escape:'html':'UTF-8'}" onerror="console.warn('Failed to load:', this.src);"></script>
	{/foreach}
{/if}

<!-- JavaScript 文件加载优化 -->
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/jquery.jcarousel.min.js" onerror="console.warn('jcarousel failed to load');"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/owl.carousel.js" onerror="console.warn('owl.carousel failed to load');"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/jquery.cookie.js"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/jquery.viewportchecker.js"></script>

{* ChatGPT page section js*}
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/hm.js" onerror="console.warn('hm.js failed to load');"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/acg.js" onerror="console.warn('acg.js failed to load');"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/layergpt.js" onerror="console.warn('layergpt.js failed to load');"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/clipboard.js" onerror="console.warn('clipboard.js failed to load');"></script>
<script type="text/javascript" src="{$content_dir}themes/{$themename}/js/layui.js" onerror="console.warn('layui.js failed to load');"></script>

{if $tools && !$content_only}
<script type="text/javascript" src="{$content_dir}themes/{$themename}/jmstools/jmstools.js" onerror="console.warn('jmstools.js failed to load');"></script>
{/if}

<style type="text/css"> 
  {$custom_css}
</style>

<!-- 页面加载完成后的处理脚本 -->
<script type="text/javascript">
(function() {
    var pageLoadComplete = false;
    
    function showPage() {
        if (!pageLoadComplete) {
            pageLoadComplete = true;
            document.body.classList.add('page-loaded');
            
            // 隐藏加载器
            var loader = document.querySelector('.loader');
            if (loader) {
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 300);
            }
        }
    }
    
    // 多种触发方式确保页面能正常显示
    if (document.readyState === 'complete') {
        showPage();
    } else {
        window.addEventListener('load', showPage);
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(showPage, 1000); // 1秒后强制显示
        });
    }
    
    // 兜底方案：3秒后强制显示页面
    setTimeout(function() {
        if (!pageLoadComplete) {
            console.warn('Force showing page after timeout');
            showPage();
        }
    }, 3000);
})();
</script>

<!--[if lt IE 9]>
<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
{* {$HOOK_HEADER} *}
</head>
	
	<body {if isset($page_name)}id="{$page_name|escape:'htmlall':'UTF-8'}"{/if} class="shop-{$cart->id_shop} responsive {if isset($page_name)}{$page_name|escape:'html':'UTF-8'}{/if}{if isset($body_classes) && $body_classes|@count} {implode value=$body_classes separator=' '}{/if}{if $hide_left_column} hide-left-column{/if}{if $hide_right_column} hide-right-column{/if}{if $content_only} content_only{/if} lang_{$lang_iso}">
	
	<!-- 优化后的加载器 -->
	<div class="loader">
	  <div class="bubblingG">
	  	<img src="{$content_dir}themes/{$themename}/img/ajax-loader.gif" alt="Loading..." onerror="this.style.display='none';this.parentNode.innerHTML='Loading...';" />
	   </div>
	</div>
	
	<nav id="off-canvas-menu">
		{* <div id="off-canvas-menu-title">MENU<span id="off-canvas-menu-close" class="fa fa-times-circle"></span></div>
		{if !empty($HOOK_TOPNAV) }
			{$HOOK_TOPNAV}								
		{/if} *}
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
			<header>
				<section class="topbar">
					<div class="container">
						{* {$HOOK_TOP} *}
						{$HOOK_GPT_TOP}
					</div>
				</section>	
				<div class="top-right pull-right">
					<div class="items">					
						{hook h="displayNav"}
					</div>					             
				</div>	
			</header>		
			{* {if !empty($HOOK_SLIDESHOW) && $page_name=='index'} *}
			{if !empty($HOOK_GPT_SLIDE) && $page_name=='index'}
			<section class="slideshow">
					{* {$HOOK_SLIDESHOW} *}
					{$HOOK_GPT_SLIDE}									
			</section>
			{/if}			
	{/if}