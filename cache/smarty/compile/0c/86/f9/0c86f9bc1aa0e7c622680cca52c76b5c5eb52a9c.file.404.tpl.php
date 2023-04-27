<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 01:32:56
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\404.tpl" */ ?>
<?php /*%%SmartyHeaderCode:164257b7eb88381197-54721994%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0c86f9bc1aa0e7c622680cca52c76b5c5eb52a9c' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\404.tpl',
      1 => 1439983201,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '164257b7eb88381197-54721994',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'base_dir' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b7eb883b4662_17397678',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7eb883b4662_17397678')) {function content_57b7eb883b4662_17397678($_smarty_tpl) {?>
<div class="pagenotfound">
	<h1><?php echo smartyTranslate(array('s'=>'This page is not available'),$_smarty_tpl);?>
</h1>
	<div id="error-code">404</div>
	<p>
		<?php echo smartyTranslate(array('s'=>'We\'re sorry, but the Web address you\'ve entered is no longer available.'),$_smarty_tpl);?>

	</p>	
</div>
<ul class="footer_links clearfix">	
		<li><a class="btn btn-default" href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
"><span class="icon-arrow-left-4 "></span> <?php echo smartyTranslate(array('s'=>'Home'),$_smarty_tpl);?>
</a></li>
</ul><?php }} ?>
