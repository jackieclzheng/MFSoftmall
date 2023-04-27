<?php /* Smarty version Smarty-3.1.19, created on 2023-04-17 21:33:15
         compiled from "/Users/jackiezheng/MAMPMinteche/themes/jms_auto/category-count.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1883871180643df35bce19e7-84321757%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1fc6dbcd83a0768c36f89334e2a5f62916455c18' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/themes/jms_auto/category-count.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1883871180643df35bce19e7-84321757',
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
  'unifunc' => 'content_643df35bdd72e3_33360050',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643df35bdd72e3_33360050')) {function content_643df35bdd72e3_33360050($_smarty_tpl) {?>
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
