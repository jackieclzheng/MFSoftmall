<?php /* Smarty version Smarty-3.1.19, created on 2023-04-17 09:11:23
         compiled from "/Users/jackiezheng/MAMPMinteche/themes/jms_auto/404.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1642896824643d457b4f4855-98037649%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '389a108eb45f5a73607797007f30ecceda832fb6' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/themes/jms_auto/404.tpl',
      1 => 1439983202,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1642896824643d457b4f4855-98037649',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'base_dir' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643d457b6b8d04_49013772',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643d457b6b8d04_49013772')) {function content_643d457b6b8d04_49013772($_smarty_tpl) {?>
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
