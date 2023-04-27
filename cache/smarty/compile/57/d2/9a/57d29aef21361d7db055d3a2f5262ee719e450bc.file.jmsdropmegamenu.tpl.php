<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:06:13
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsdropmegamenu\jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8991596ebe954022a0-85010237%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '57d29aef21361d7db055d3a2f5262ee719e450bc' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsdropmegamenu\\jmsdropmegamenu.tpl',
      1 => 1441210599,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '8991596ebe954022a0-85010237',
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
  'unifunc' => 'content_596ebe954178c3_23271978',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ebe954178c3_23271978')) {function content_596ebe954178c3_23271978($_smarty_tpl) {?>	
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
