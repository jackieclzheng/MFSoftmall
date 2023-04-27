<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 00:51:13
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:136515b7cebc12ddfd9-97086228%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ec3b3fca5c9dc797e478b5e4f4ebab69c815ec83' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\index.tpl',
      1 => 1440053316,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '136515b7cebc12ddfd9-97086228',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'HOOK_HOME' => 0,
    'HOOK_TOPCONTENT' => 0,
    'HOOK_BOTCONTENT' => 0,
    'HOOK_BOTSL' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5b7cebc1317209_78894665',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7cebc1317209_78894665')) {function content_5b7cebc1317209_78894665($_smarty_tpl) {?>
<section class="topsl">
<div class="container">
<?php if (isset($_smarty_tpl->tpl_vars['HOOK_HOME']->value)&&trim($_smarty_tpl->tpl_vars['HOOK_HOME']->value)) {?>	
	<?php echo $_smarty_tpl->tpl_vars['HOOK_HOME']->value;?>

<?php }?>
</div>
</section>
<?php if (isset($_smarty_tpl->tpl_vars['HOOK_TOPCONTENT']->value)&&trim($_smarty_tpl->tpl_vars['HOOK_TOPCONTENT']->value)) {?>	
<section class="deal_content">
	<div class="container">		
		<?php echo $_smarty_tpl->tpl_vars['HOOK_TOPCONTENT']->value;?>
				
	</div>
</section>
<?php }?>
<?php if (isset($_smarty_tpl->tpl_vars['HOOK_BOTCONTENT']->value)&&trim($_smarty_tpl->tpl_vars['HOOK_BOTCONTENT']->value)) {?>	
		<?php echo $_smarty_tpl->tpl_vars['HOOK_BOTCONTENT']->value;?>

<?php }?>
<?php if (isset($_smarty_tpl->tpl_vars['HOOK_BOTSL']->value)&&trim($_smarty_tpl->tpl_vars['HOOK_BOTSL']->value)) {?>	
<section class="botsl">
	<?php echo $_smarty_tpl->tpl_vars['HOOK_BOTSL']->value;?>
						
</section>
<?php }?><?php }} ?>
