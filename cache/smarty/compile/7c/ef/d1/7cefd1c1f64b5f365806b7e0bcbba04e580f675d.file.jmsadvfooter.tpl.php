<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:06:14
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsadvfooter\jmsadvfooter.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2926596ebe9638d2a4-78088202%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7cefd1c1f64b5f365806b7e0bcbba04e580f675d' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsadvfooter\\jmsadvfooter.tpl',
      1 => 1441210682,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2926596ebe9638d2a4-78088202',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'rows' => 0,
    'row' => 0,
    'i' => 0,
    'blocks' => 0,
    'block' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ebe963c2626_16910004',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ebe963c2626_16910004')) {function content_596ebe963c2626_16910004($_smarty_tpl) {?>
<?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable(0, null, 0);?>
<?php  $_smarty_tpl->tpl_vars['row'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['row']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['rows']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['row']->key => $_smarty_tpl->tpl_vars['row']->value) {
$_smarty_tpl->tpl_vars['row']->_loop = true;
?>
<section class="<?php if ($_smarty_tpl->tpl_vars['row']->value['class']) {?><?php echo $_smarty_tpl->tpl_vars['row']->value['class'];?>
<?php }?>">
<div class="container content">
<div class="footer-row">
	<?php  $_smarty_tpl->tpl_vars['block'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['block']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['blocks']->value[$_smarty_tpl->tpl_vars['i']->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['block']->key => $_smarty_tpl->tpl_vars['block']->value) {
$_smarty_tpl->tpl_vars['block']->_loop = true;
?>
		<div class="footer-block" style="width:<?php echo $_smarty_tpl->tpl_vars['block']->value['width'];?>
%">
			<?php if ($_smarty_tpl->tpl_vars['block']->value['show_title']) {?><h4 class="title_block"><?php echo $_smarty_tpl->tpl_vars['block']->value['title'];?>
</h4><?php }?>
			<div class="block-content">
			<?php echo $_smarty_tpl->tpl_vars['block']->value['return_value'];?>

			</div>			
		</div>
	<?php } ?>
</div>
</section>
<?php $_smarty_tpl->tpl_vars['i'] = new Smarty_variable($_smarty_tpl->tpl_vars['i']->value+1, null, 0);?>
<?php } ?><?php }} ?>
