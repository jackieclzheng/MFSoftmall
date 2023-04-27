<?php /* Smarty version Smarty-3.1.19, created on 2023-04-16 23:59:28
         compiled from "/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:617759438643cc420ab9ed5-72831299%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9cb092348a3a7098a0e10b5e93d8fdca04d89979' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/header.tpl',
      1 => 1440053942,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '617759438643cc420ab9ed5-72831299',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'lang_iso' => 0,
    'meta_title' => 0,
    'meta_description' => 0,
    'meta_keywords' => 0,
    'nobots' => 0,
    'nofollow' => 0,
    'favicon_url' => 0,
    'img_update_time' => 0,
    'content_dir' => 0,
    'base_uri' => 0,
    'static_token' => 0,
    'token' => 0,
    'priceDisplayPrecision' => 0,
    'currency' => 0,
    'priceDisplay' => 0,
    'roundMode' => 0,
    'themename' => 0,
    'css_files' => 0,
    'css_uri' => 0,
    'media' => 0,
    'layout' => 0,
    'skin' => 0,
    'js_defer' => 0,
    'js_files' => 0,
    'js_def' => 0,
    'js_uri' => 0,
    'tools' => 0,
    'content_only' => 0,
    'custom_css' => 0,
    'HOOK_HEADER' => 0,
    'page_name' => 0,
    'cart' => 0,
    'body_classes' => 0,
    'hide_left_column' => 0,
    'hide_right_column' => 0,
    'HOOK_TOPNAV' => 0,
    'restricted_country_mode' => 0,
    'geolocation_country' => 0,
    'HOOK_TOP' => 0,
    'base_dir' => 0,
    'shop_name' => 0,
    'HOOK_SLIDESHOW' => 0,
    'HOOK_LEFT_COLUMN' => 0,
    'HOOK_RIGHT_COLUMN' => 0,
    'show_left' => 0,
    'show_right' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643cc420db0258_99988650',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643cc420db0258_99988650')) {function content_643cc420db0258_99988650($_smarty_tpl) {?><?php if (!is_callable('smarty_function_implode')) include '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/tools/smarty/plugins/function.implode.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7 " lang="<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
"> <![endif]-->
<!--[if IE 7]><html class="no-js lt-ie9 lt-ie8 ie7" lang="<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
"> <![endif]-->
<!--[if IE 8]><html class="no-js lt-ie9 ie8" lang="<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
"> <![endif]-->
<!--[if gt IE 8]> <html class="no-js ie9" lang="<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
"> <![endif]-->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
" lang="<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
" class="off-canvas">
	<head>
		<title><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['meta_title']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</title>
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0" />
<?php if (isset($_smarty_tpl->tpl_vars['meta_description']->value)&&$_smarty_tpl->tpl_vars['meta_description']->value) {?>
		<meta name="description" content="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['meta_description']->value, ENT_QUOTES, 'UTF-8', true);?>
" />
<?php }?>
<?php if (isset($_smarty_tpl->tpl_vars['meta_keywords']->value)&&$_smarty_tpl->tpl_vars['meta_keywords']->value) {?>
		<meta name="keywords" content="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['meta_keywords']->value, ENT_QUOTES, 'UTF-8', true);?>
" />
<?php }?>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />		
		<meta name="generator" content="PrestaShop" />
		<meta name="robots" content="<?php if (isset($_smarty_tpl->tpl_vars['nobots']->value)) {?>no<?php }?>index,<?php if (isset($_smarty_tpl->tpl_vars['nofollow']->value)&&$_smarty_tpl->tpl_vars['nofollow']->value) {?>no<?php }?>follow" />
		<link rel="icon" type="image/vnd.microsoft.icon" href="<?php echo $_smarty_tpl->tpl_vars['favicon_url']->value;?>
?<?php echo $_smarty_tpl->tpl_vars['img_update_time']->value;?>
" />
		<link rel="shortcut icon" type="image/x-icon" href="<?php echo $_smarty_tpl->tpl_vars['favicon_url']->value;?>
?<?php echo $_smarty_tpl->tpl_vars['img_update_time']->value;?>
" />
		<script type="text/javascript">
			var baseDir = '<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
';
			var baseUri = '<?php echo $_smarty_tpl->tpl_vars['base_uri']->value;?>
';
			var static_token = '<?php echo $_smarty_tpl->tpl_vars['static_token']->value;?>
';
			var token = '<?php echo $_smarty_tpl->tpl_vars['token']->value;?>
';
			var priceDisplayPrecision = <?php echo $_smarty_tpl->tpl_vars['priceDisplayPrecision']->value*$_smarty_tpl->tpl_vars['currency']->value->decimals;?>
;
			var priceDisplayMethod = <?php echo $_smarty_tpl->tpl_vars['priceDisplay']->value;?>
;
			var roundMode = <?php echo $_smarty_tpl->tpl_vars['roundMode']->value;?>
;
		</script>
<link href='http://fonts.googleapis.com/css?family=Racing+Sans+One' rel='stylesheet' type='text/css'>		
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/bootstrap.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/font-awesome.css" />	
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/animate.css" />					
<?php if (isset($_smarty_tpl->tpl_vars['css_files']->value)) {?>
	<?php  $_smarty_tpl->tpl_vars['media'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['media']->_loop = false;
 $_smarty_tpl->tpl_vars['css_uri'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['css_files']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['media']->key => $_smarty_tpl->tpl_vars['media']->value) {
$_smarty_tpl->tpl_vars['media']->_loop = true;
 $_smarty_tpl->tpl_vars['css_uri']->value = $_smarty_tpl->tpl_vars['media']->key;
?>
	<link href="<?php echo $_smarty_tpl->tpl_vars['css_uri']->value;?>
" rel="stylesheet" type="text/css" media="<?php echo $_smarty_tpl->tpl_vars['media']->value;?>
" />
	<?php } ?>
<?php }?>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/jcarousel.css" />
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/owl.carousel.css" />
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/owl.theme.css" />
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/kefu.css" />

<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/theme-responsive.css" />
<?php if ($_smarty_tpl->tpl_vars['layout']->value=='layout2') {?>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/theme-layout2.css" />
<?php }?>
<?php if ($_smarty_tpl->tpl_vars['skin']->value!='') {?>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/theme-<?php echo $_smarty_tpl->tpl_vars['skin']->value;?>
.css" />
<?php }?>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/css/profile.css" />
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/jmstools/jmstools.css" />
<?php if (isset($_smarty_tpl->tpl_vars['js_defer']->value)&&!$_smarty_tpl->tpl_vars['js_defer']->value&&isset($_smarty_tpl->tpl_vars['js_files']->value)&&isset($_smarty_tpl->tpl_vars['js_def']->value)) {?>
	<?php echo $_smarty_tpl->tpl_vars['js_def']->value;?>

	<?php  $_smarty_tpl->tpl_vars['js_uri'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['js_uri']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['js_files']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['js_uri']->key => $_smarty_tpl->tpl_vars['js_uri']->value) {
$_smarty_tpl->tpl_vars['js_uri']->_loop = true;
?>
	<script type="text/javascript" src="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['js_uri']->value, ENT_QUOTES, 'UTF-8', true);?>
"></script>
	<?php } ?>
<?php }?>
<script type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/js/jquery.jcarousel.min.js"></script>
<script type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/js/owl.carousel.js"></script>
<script type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/js/jquery.cookie.js"></script>
<script type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/js/jquery.viewportchecker.js"></script>
<script type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/js/kefu.js"></script>
<?php if ($_smarty_tpl->tpl_vars['tools']->value&&!$_smarty_tpl->tpl_vars['content_only']->value) {?>
<script type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/jmstools/jmstools.js"></script>
<?php }?>
<style type="text/css"> 
  <?php echo $_smarty_tpl->tpl_vars['custom_css']->value;?>

</style>
<!--[if lt IE 9]>
<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
<?php echo $_smarty_tpl->tpl_vars['HOOK_HEADER']->value;?>

</head>
	
	<body <?php if (isset($_smarty_tpl->tpl_vars['page_name']->value)) {?>id="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['page_name']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
"<?php }?> class="shop-<?php echo $_smarty_tpl->tpl_vars['cart']->value->id_shop;?>
 responsive <?php if (isset($_smarty_tpl->tpl_vars['page_name']->value)) {?><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['page_name']->value, ENT_QUOTES, 'UTF-8', true);?>
<?php }?><?php if (isset($_smarty_tpl->tpl_vars['body_classes']->value)&&count($_smarty_tpl->tpl_vars['body_classes']->value)) {?> <?php echo smarty_function_implode(array('value'=>$_smarty_tpl->tpl_vars['body_classes']->value,'separator'=>' '),$_smarty_tpl);?>
<?php }?><?php if ($_smarty_tpl->tpl_vars['hide_left_column']->value) {?> hide-left-column<?php }?><?php if ($_smarty_tpl->tpl_vars['hide_right_column']->value) {?> hide-right-column<?php }?><?php if ($_smarty_tpl->tpl_vars['content_only']->value) {?> content_only<?php }?> lang_<?php echo $_smarty_tpl->tpl_vars['lang_iso']->value;?>
">
	<div class="loader">
	  <div class="bubblingG">
	  	<img src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/img/ajax-loader.gif" />
	   </div>
	</div>
	<nav id="off-canvas-menu">
		<div id="off-canvas-menu-title">MENU<span id="off-canvas-menu-close" class="fa fa-times-circle"></span></div>
		<?php if (!empty($_smarty_tpl->tpl_vars['HOOK_TOPNAV']->value)) {?>
			<?php echo $_smarty_tpl->tpl_vars['HOOK_TOPNAV']->value;?>
								
		<?php }?>
	</nav>
	<div id="outer">
  		<div id="outer-canvas">
	<?php if (!$_smarty_tpl->tpl_vars['content_only']->value) {?>
		<?php if (isset($_smarty_tpl->tpl_vars['restricted_country_mode']->value)&&$_smarty_tpl->tpl_vars['restricted_country_mode']->value) {?>
		<div id="restricted-country">
			<p><?php echo smartyTranslate(array('s'=>'You cannot place a new order from your country.'),$_smarty_tpl);?>
 <span class="bold"><?php echo $_smarty_tpl->tpl_vars['geolocation_country']->value;?>
</span></p>
		</div>
		<?php }?>
		<div id="page" class="clearfix">
			<!-- Header -->			
			<header>
				<section class="topbar">
					<div class="container">
						<?php echo $_smarty_tpl->tpl_vars['HOOK_TOP']->value;?>

					</div>
				</section>	
				<section class="header-bar">
					<div class="container">
						<div class="header-logo pull-left">
							<div class="navbar-logo">
								<a href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
" id="header-logo" title="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['shop_name']->value, ENT_QUOTES, 'UTF-8', true);?>
"><img alt="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['shop_name']->value, ENT_QUOTES, 'UTF-8', true);?>
" src="<?php echo $_smarty_tpl->tpl_vars['content_dir']->value;?>
themes/<?php echo $_smarty_tpl->tpl_vars['themename']->value;?>
/img/logo.png"></a>						
							</div>
						</div>
						<div class="topnav slidedown pull-left">
							<a id="off-canvas-menu-toggle" href="#"><span class="fa fa-bars"></span></a>
							<?php if (!empty($_smarty_tpl->tpl_vars['HOOK_TOPNAV']->value)) {?>							
								<?php echo $_smarty_tpl->tpl_vars['HOOK_TOPNAV']->value;?>
							
							<?php }?>
						</div>
						<div class="pull-right">
							<?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0][0]->smartyHook(array('h'=>"displayTopColumn"),$_smarty_tpl);?>

						</div>
					</div>
				</section>		
				<div class="top-right pull-right">
					<div class="items">					
						<?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0][0]->smartyHook(array('h'=>"displayNav"),$_smarty_tpl);?>

					</div>					             
				</div>	
			</header>		
			<?php if (!empty($_smarty_tpl->tpl_vars['HOOK_SLIDESHOW']->value)&&$_smarty_tpl->tpl_vars['page_name']->value=='index') {?>
			<section class="slideshow">
					<?php echo $_smarty_tpl->tpl_vars['HOOK_SLIDESHOW']->value;?>
									
			</section>
			<?php }?>			
			<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index') {?>
			<section class="breadcrumbs-section">
					<?php echo $_smarty_tpl->getSubTemplate (((string)$_smarty_tpl->tpl_vars['tpl_dir']->value)."./breadcrumb.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

			</section>
			<?php }?>						
			<!--  Columns -->
			<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index') {?>
			<section class="container page-content">
				<div class="row">							
					<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index'&&$_smarty_tpl->tpl_vars['page_name']->value!='product'&&!$_smarty_tpl->tpl_vars['hide_left_column']->value&&!empty($_smarty_tpl->tpl_vars['HOOK_LEFT_COLUMN']->value)) {?>
					<!-- Left -->
					<aside class="col-sm-4 col-md-4 col-lg-4 content-aside">
						<div class="content-aside-inner"> 
							<?php echo $_smarty_tpl->tpl_vars['HOOK_LEFT_COLUMN']->value;?>

						</div>	
					</aside>					
					<?php }?>
					<!-- Center -->
					<?php $_smarty_tpl->tpl_vars['show_left'] = new Smarty_variable(!$_smarty_tpl->tpl_vars['hide_left_column']->value&&!empty($_smarty_tpl->tpl_vars['HOOK_LEFT_COLUMN']->value), null, 0);?>
					<?php $_smarty_tpl->tpl_vars['show_right'] = new Smarty_variable(!$_smarty_tpl->tpl_vars['hide_right_column']->value&&!empty($_smarty_tpl->tpl_vars['HOOK_RIGHT_COLUMN']->value), null, 0);?>
					<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index'&&$_smarty_tpl->tpl_vars['page_name']->value!='product') {?>
						<?php if ($_smarty_tpl->tpl_vars['show_left']->value&&$_smarty_tpl->tpl_vars['show_right']->value) {?>
							<section class="content-center container">
						<?php } elseif (($_smarty_tpl->tpl_vars['show_left']->value&&!$_smarty_tpl->tpl_vars['show_right']->value)||(!$_smarty_tpl->tpl_vars['show_left']->value&&$_smarty_tpl->tpl_vars['show_right']->value)) {?>
							<section class="col-sm-8 col-md-8 col-lg-8 content-center">
						<?php } else { ?>
							<section class="content-center container">							
						<?php }?>
					
					<?php } else { ?>					
					<section class="content-center container">		
					<?php }?>
			<?php }?>			
	<?php }?>
<?php }} ?>
