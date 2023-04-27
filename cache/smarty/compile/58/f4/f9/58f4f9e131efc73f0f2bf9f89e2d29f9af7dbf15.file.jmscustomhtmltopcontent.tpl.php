<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:06:13
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmscustomhtmltopcontent\views\templates\hook\jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:21051596ebe957d6210-59675409%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '58f4f9e131efc73f0f2bf9f89e2d29f9af7dbf15' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmscustomhtmltopcontent\\views\\templates\\hook\\jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '21051596ebe957d6210-59675409',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ebe957e3e07_39726056',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ebe957e3e07_39726056')) {function content_596ebe957e3e07_39726056($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.escape.php';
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
