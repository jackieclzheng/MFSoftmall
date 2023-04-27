<?php /* Smarty version Smarty-3.1.19, created on 2017-07-19 12:31:44
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\category-count.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18992596f8970972968-28985795%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a97ea4e4a855fb5013a2bd34abcc82f2c2334963' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\category-count.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18992596f8970972968-28985795',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'category' => 0,
    'nb_products' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596f897099a7a4_81261156',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596f897099a7a4_81261156')) {function content_596f897099a7a4_81261156($_smarty_tpl) {?>
<?php if ($_smarty_tpl->tpl_vars['category']->value->id==1||$_smarty_tpl->tpl_vars['nb_products']->value==0) {?>
	(<?php echo smartyTranslate(array('s'=>'There are no products in  this category'),$_smarty_tpl);?>
)
<?php } else { ?>
	<?php if ($_smarty_tpl->tpl_vars['nb_products']->value==1) {?>
		(<span><?php echo smartyTranslate(array('s'=>'%d ','sprintf'=>$_smarty_tpl->tpl_vars['nb_products']->value),$_smarty_tpl);?>
</span><?php echo smartyTranslate(array('s'=>'Item'),$_smarty_tpl);?>
)
	<?php } else { ?>
		(<span><?php echo smartyTranslate(array('s'=>'%d ','sprintf'=>$_smarty_tpl->tpl_vars['nb_products']->value),$_smarty_tpl);?>
</span><?php echo smartyTranslate(array('s'=>'Items'),$_smarty_tpl);?>
)
	<?php }?>
<?php }?><?php }} ?>
