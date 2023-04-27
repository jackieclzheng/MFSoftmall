<?php /* Smarty version Smarty-3.1.19, created on 2015-11-09 00:00:19
         compiled from "/home/wwwroot/www.minteche.com/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:144307695656402863b4f692-13341242%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3084e41832a72dab2238cca045904e4441cad67c' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl',
      1 => 1441210599,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '144307695656402863b4f692-13341242',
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
  'unifunc' => 'content_56402863b77417_26824318',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_56402863b77417_26824318')) {function content_56402863b77417_26824318($_smarty_tpl) {?>	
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
