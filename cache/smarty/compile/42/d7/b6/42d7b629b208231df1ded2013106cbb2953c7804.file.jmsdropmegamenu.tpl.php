<?php /* Smarty version Smarty-3.1.19, created on 2023-04-19 01:13:20
         compiled from "/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1026012073643f7870a11d56-08455387%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '42d7b629b208231df1ded2013106cbb2953c7804' => 
    array (
      0 => '/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmsdropmegamenu/jmsdropmegamenu.tpl',
      1 => 1441210600,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1026012073643f7870a11d56-08455387',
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
  'unifunc' => 'content_643f7870a28274_46233186',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643f7870a28274_46233186')) {function content_643f7870a28274_46233186($_smarty_tpl) {?>	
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
