<?php /* Smarty version Smarty-3.1.19, created on 2019-05-01 04:01:36
         compiled from "D:\minteche\themes\jms_auto\modules\jmsadvfooter\jmsadvfooter.tpl" */ ?>
<?php /*%%SmartyHeaderCode:67205cc9526003ab32-40986565%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2ac209f3e7637fb5875530d9203e0ee681a4278f' => 
    array (
      0 => 'D:\\minteche\\themes\\jms_auto\\modules\\jmsadvfooter\\jmsadvfooter.tpl',
      1 => 1441210682,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '67205cc9526003ab32-40986565',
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
  'unifunc' => 'content_5cc952600713f8_78718879',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5cc952600713f8_78718879')) {function content_5cc952600713f8_78718879($_smarty_tpl) {?>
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
