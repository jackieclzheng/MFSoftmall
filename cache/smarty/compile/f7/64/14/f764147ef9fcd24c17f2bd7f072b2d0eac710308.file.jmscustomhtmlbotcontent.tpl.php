<?php /* Smarty version Smarty-3.1.19, created on 2023-04-19 01:13:21
         compiled from "/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmscustomhtmlbotcontent/jmscustomhtmlbotcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:552804657643f787109cdc3-51804100%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f764147ef9fcd24c17f2bd7f072b2d0eac710308' => 
    array (
      0 => '/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmscustomhtmlbotcontent/jmscustomhtmlbotcontent.tpl',
      1 => 1441210650,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '552804657643f787109cdc3-51804100',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_botcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643f78710a7565_73312231',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643f78710a7565_73312231')) {function content_643f78710a7565_73312231($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include '/Users/jackiezheng/mamppro/tools/smarty/plugins/modifier.escape.php';
?>
<section class="botcontent">
	<div class="botcontent_center container">
	<?php echo smarty_modifier_escape($_smarty_tpl->tpl_vars['html_botcontent']->value, '');?>

	</div>
</section>
	
<?php }} ?>
