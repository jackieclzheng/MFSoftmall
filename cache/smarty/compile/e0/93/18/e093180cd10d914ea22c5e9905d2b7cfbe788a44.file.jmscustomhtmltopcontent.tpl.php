<?php /* Smarty version Smarty-3.1.19, created on 2016-08-15 05:00:30
         compiled from "C:\inetpub\wwwroot\com\www.minteche.com\themes\jms_auto\modules\jmscustomhtmltopcontent\views\templates\hook\jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:383757b184ae8d7bb2-77081701%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e093180cd10d914ea22c5e9905d2b7cfbe788a44' => 
    array (
      0 => 'C:\\inetpub\\wwwroot\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmscustomhtmltopcontent\\views\\templates\\hook\\jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '383757b184ae8d7bb2-77081701',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b184ae8e1008_96998541',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b184ae8e1008_96998541')) {function content_57b184ae8e1008_96998541($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include 'C:\\inetpub\\wwwroot\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.escape.php';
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
