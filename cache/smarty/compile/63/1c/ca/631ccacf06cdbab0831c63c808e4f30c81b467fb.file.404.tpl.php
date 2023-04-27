<?php /* Smarty version Smarty-3.1.19, created on 2023-04-16 23:59:28
         compiled from "/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/404.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1698317828643cc420a5a021-65844477%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '631ccacf06cdbab0831c63c808e4f30c81b467fb' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/404.tpl',
      1 => 1439983202,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1698317828643cc420a5a021-65844477',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'base_dir' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643cc420a6cb75_98750669',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643cc420a6cb75_98750669')) {function content_643cc420a6cb75_98750669($_smarty_tpl) {?>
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
