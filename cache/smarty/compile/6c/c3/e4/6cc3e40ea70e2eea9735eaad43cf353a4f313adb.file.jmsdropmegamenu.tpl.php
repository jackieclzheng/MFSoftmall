<?php /* Smarty version Smarty-3.1.19, created on 2023-04-17 09:11:19
         compiled from "/Users/jackiezheng/MAMPMinteche/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:625568325643d4577a46059-04331446%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6cc3e40ea70e2eea9735eaad43cf353a4f313adb' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl',
      1 => 1441210600,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '625568325643d4577a46059-04331446',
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
  'unifunc' => 'content_643d4577a5e169_29383514',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643d4577a5e169_29383514')) {function content_643d4577a5e169_29383514($_smarty_tpl) {?>	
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
