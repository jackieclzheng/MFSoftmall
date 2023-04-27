<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 01:53:21
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\category-count.tpl" */ ?>
<?php /*%%SmartyHeaderCode:177515b7cfa518c0ff3-01942504%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '05a3d954f971b4151f11afab31a47886196d9b15' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\category-count.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '177515b7cfa518c0ff3-01942504',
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
  'unifunc' => 'content_5b7cfa518eaa65_09316619',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7cfa518eaa65_09316619')) {function content_5b7cfa518eaa65_09316619($_smarty_tpl) {?>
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
