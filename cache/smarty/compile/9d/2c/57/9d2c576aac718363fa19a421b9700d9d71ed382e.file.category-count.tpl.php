<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 02:26:42
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\category-count.tpl" */ ?>
<?php /*%%SmartyHeaderCode:788557b7f8224ae602-25682784%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9d2c576aac718363fa19a421b9700d9d71ed382e' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\category-count.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '788557b7f8224ae602-25682784',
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
  'unifunc' => 'content_57b7f8224c7085_04634126',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7f8224c7085_04634126')) {function content_57b7f8224c7085_04634126($_smarty_tpl) {?>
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
