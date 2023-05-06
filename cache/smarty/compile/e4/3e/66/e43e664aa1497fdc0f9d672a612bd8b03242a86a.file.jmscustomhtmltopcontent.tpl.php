<?php /* Smarty version Smarty-3.1.19, created on 2023-04-30 07:39:59
         compiled from "/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmscustomhtmltopcontent/views/templates/hook/jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1610936718643f7871195a72-32477734%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e43e664aa1497fdc0f9d672a612bd8b03242a86a' => 
    array (
      0 => '/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmscustomhtmltopcontent/views/templates/hook/jmscustomhtmltopcontent.tpl',
      1 => 1682854768,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1610936718643f7871195a72-32477734',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643f78711b1c91_50103188',
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643f78711b1c91_50103188')) {function content_643f78711b1c91_50103188($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include '/Users/jackiezheng/mamppro/tools/smarty/plugins/modifier.escape.php';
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

</div>	<?php }} ?>
