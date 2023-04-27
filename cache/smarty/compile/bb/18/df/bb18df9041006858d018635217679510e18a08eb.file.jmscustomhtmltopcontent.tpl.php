<?php /* Smarty version Smarty-3.1.19, created on 2023-03-28 05:25:57
         compiled from "D:\wwwroot\127.0.0.5\themes\jms_auto\modules\jmscustomhtmltopcontent\views\templates\hook\jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:27306422b2a50a37b9-16712161%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bb18df9041006858d018635217679510e18a08eb' => 
    array (
      0 => 'D:\\wwwroot\\127.0.0.5\\themes\\jms_auto\\modules\\jmscustomhtmltopcontent\\views\\templates\\hook\\jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '27306422b2a50a37b9-16712161',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_6422b2a50adf81_83053123',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6422b2a50adf81_83053123')) {function content_6422b2a50adf81_83053123($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include 'D:\\wwwroot\\127.0.0.5\\tools\\smarty\\plugins\\modifier.escape.php';
?>
<div class="slider-products-title">
	<h3>
		<span><?php echo smartyTranslate(array('s'=>'Special Deals','mod'=>'jms_deal'),$_smarty_tpl);?>
</span>
	</h3>
	<p class="descripion"><?php echo smartyTranslate(array('s'=>'OEM Bearings, Accessries and Wearing Parts with high quality and factory price'),$_smarty_tpl);?>
</p>
</div>  
<div class="top_content_center col-lg-6 col-md-6 col-sm-12">
<?php echo smarty_modifier_escape($_smarty_tpl->tpl_vars['html_topcontent']->value, '');?>

</div><?php }} ?>
