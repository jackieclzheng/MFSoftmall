<?php /* Smarty version Smarty-3.1.19, created on 2023-03-28 05:25:56
         compiled from "D:\wwwroot\127.0.0.5\themes\jms_auto\modules\jmsdropmegamenu\jmsdropmegamenu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:324646422b2a4cbdab2-72191754%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bbae33ded30b835b73cec546eaf9ca53e508e777' => 
    array (
      0 => 'D:\\wwwroot\\127.0.0.5\\themes\\jms_auto\\modules\\jmsdropmegamenu\\jmsdropmegamenu.tpl',
      1 => 1441210599,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '324646422b2a4cbdab2-72191754',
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
  'unifunc' => 'content_6422b2a4ccfcc1_93164082',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6422b2a4ccfcc1_93164082')) {function content_6422b2a4ccfcc1_93164082($_smarty_tpl) {?>	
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
