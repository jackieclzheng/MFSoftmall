<?php /* Smarty version Smarty-3.1.19, created on 2016-10-03 00:02:56
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\store_infos.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3144257f1d8703d8e22-73814166%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5ae65e599eff65337a89bf245d5973407feadd07' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\store_infos.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3144257f1d8703d8e22-73814166',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'days_datas' => 0,
    'one_day' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57f1d8704e4117_52611809',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57f1d8704e4117_52611809')) {function content_57f1d8704e4117_52611809($_smarty_tpl) {?>

<br />
<br />
<span id="store_hours"><?php echo smartyTranslate(array('s'=>'working hours'),$_smarty_tpl);?>
</span>
<table style="font-size: 9px;">
	<?php  $_smarty_tpl->tpl_vars['one_day'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['one_day']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['days_datas']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['one_day']->key => $_smarty_tpl->tpl_vars['one_day']->value) {
$_smarty_tpl->tpl_vars['one_day']->_loop = true;
?>
	<tr>
		<td style="width: 70px;"><?php echo smartyTranslate(array('s'=>$_smarty_tpl->tpl_vars['one_day']->value['day']),$_smarty_tpl);?>
</td><td><?php echo $_smarty_tpl->tpl_vars['one_day']->value['hours'];?>
</td>
	</tr>
	<?php } ?>
</table>
<?php }} ?>
