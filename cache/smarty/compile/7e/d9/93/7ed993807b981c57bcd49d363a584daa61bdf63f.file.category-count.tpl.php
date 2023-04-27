<?php /* Smarty version Smarty-3.1.19, created on 2023-03-28 05:27:12
         compiled from "D:\wwwroot\127.0.0.5\themes\jms_auto\category-count.tpl" */ ?>
<?php /*%%SmartyHeaderCode:104746422b2f0bf4735-10456743%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7ed993807b981c57bcd49d363a584daa61bdf63f' => 
    array (
      0 => 'D:\\wwwroot\\127.0.0.5\\themes\\jms_auto\\category-count.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '104746422b2f0bf4735-10456743',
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
  'unifunc' => 'content_6422b2f0c23712_81539975',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6422b2f0c23712_81539975')) {function content_6422b2f0c23712_81539975($_smarty_tpl) {?>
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
