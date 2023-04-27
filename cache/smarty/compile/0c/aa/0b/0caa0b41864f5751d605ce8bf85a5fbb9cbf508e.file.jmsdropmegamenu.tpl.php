<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 01:32:53
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsdropmegamenu\jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2287957b7eb854b2226-55621373%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0caa0b41864f5751d605ce8bf85a5fbb9cbf508e' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsdropmegamenu\\jmsdropmegamenu.tpl',
      1 => 1441210599,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2287957b7eb854b2226-55621373',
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
  'unifunc' => 'content_57b7eb854bee40_09963199',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7eb854bee40_09963199')) {function content_57b7eb854bee40_09963199($_smarty_tpl) {?>	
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
