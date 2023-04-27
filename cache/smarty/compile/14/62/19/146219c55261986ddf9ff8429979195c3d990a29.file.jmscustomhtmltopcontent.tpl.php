<?php /* Smarty version Smarty-3.1.19, created on 2023-04-17 09:11:20
         compiled from "/Users/jackiezheng/MAMPMinteche/themes/jms_auto/modules/jmscustomhtmltopcontent/views/templates/hook/jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:280334653643d457815c6a8-69704968%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '146219c55261986ddf9ff8429979195c3d990a29' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/themes/jms_auto/modules/jmscustomhtmltopcontent/views/templates/hook/jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '280334653643d457815c6a8-69704968',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643d45781734d0_42983496',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643d45781734d0_42983496')) {function content_643d45781734d0_42983496($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include '/Users/jackiezheng/MAMPMinteche/tools/smarty/plugins/modifier.escape.php';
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
