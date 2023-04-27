<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 00:51:12
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmscustomhtmltopcontent\views\templates\hook\jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:155515b7cebc08a3a36-40651126%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'eac7e1a5e80da1cc9db02bc04b27bf693f5bad41' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmscustomhtmltopcontent\\views\\templates\\hook\\jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '155515b7cebc08a3a36-40651126',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5b7cebc08b19a7_12433822',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7cebc08b19a7_12433822')) {function content_5b7cebc08b19a7_12433822($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.escape.php';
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
