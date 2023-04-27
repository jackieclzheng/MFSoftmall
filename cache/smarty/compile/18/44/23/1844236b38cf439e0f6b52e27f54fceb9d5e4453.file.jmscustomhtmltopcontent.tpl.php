<?php /* Smarty version Smarty-3.1.19, created on 2015-11-09 00:00:20
         compiled from "/home/wwwroot/www.minteche.com/themes/jms_auto/modules/jmscustomhtmltopcontent/views/templates/hook/jmscustomhtmltopcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:198690266656402864048736-28798808%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1844236b38cf439e0f6b52e27f54fceb9d5e4453' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/themes/jms_auto/modules/jmscustomhtmltopcontent/views/templates/hook/jmscustomhtmltopcontent.tpl',
      1 => 1441210628,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '198690266656402864048736-28798808',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_topcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5640286406a2b1_01920878',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5640286406a2b1_01920878')) {function content_5640286406a2b1_01920878($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include '/home/wwwroot/www.minteche.com/tools/smarty/plugins/modifier.escape.php';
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
