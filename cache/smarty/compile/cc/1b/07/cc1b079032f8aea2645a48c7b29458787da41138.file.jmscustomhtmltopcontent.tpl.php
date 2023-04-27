<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 01:32:53
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmscustomhtmltopcontent\views\templates\hook\jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1138757b7eb856d2168-46408510%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cc1b079032f8aea2645a48c7b29458787da41138' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmscustomhtmltopcontent\\views\\templates\\hook\\jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1138757b7eb856d2168-46408510',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b7eb856da652_11292947',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7eb856da652_11292947')) {function content_57b7eb856da652_11292947($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.escape.php';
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
