<?php /* Smarty version Smarty-3.1.19, created on 2023-04-16 23:59:27
         compiled from "/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:280389306643cc41fa3f7b9-83009423%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f19c41970ce8d8ba3e5884b712806b368e1b0a22' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl',
      1 => 1441210600,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '280389306643cc41fa3f7b9-83009423',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'menu_html' => 0,
    'drop_event' => 0,
    'openspeed' => 0,
    'closespeed' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643cc41fa7e148_03424098',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643cc41fa7e148_03424098')) {function content_643cc41fa7e148_03424098($_smarty_tpl) {?>	
<?php echo $_smarty_tpl->tpl_vars['menu_html']->value;?>

<script type="text/javascript">
	jQuery(document).ready(function($) {
    	jQuery('#jms-megamenu').jmsMegaMenu({    			
    		event: <?php if ($_smarty_tpl->tpl_vars['drop_event']->value==0) {?> 'hover' <?php } else { ?> 'click' <?php }?>,
    		openspeed: <?php echo $_smarty_tpl->tpl_vars['openspeed']->value;?>
,
    		closespeed: <?php echo $_smarty_tpl->tpl_vars['closespeed']->value;?>

    	});    	 	
	});
	
</script><?php }} ?>
