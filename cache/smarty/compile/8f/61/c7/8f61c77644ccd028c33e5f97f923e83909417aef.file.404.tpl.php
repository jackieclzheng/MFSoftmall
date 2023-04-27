<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:06:17
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\404.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18862596ebe99eea080-84360262%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8f61c77644ccd028c33e5f97f923e83909417aef' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\404.tpl',
      1 => 1439983201,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18862596ebe99eea080-84360262',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'base_dir' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ebe99f27587_52579382',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ebe99f27587_52579382')) {function content_596ebe99f27587_52579382($_smarty_tpl) {?>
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
