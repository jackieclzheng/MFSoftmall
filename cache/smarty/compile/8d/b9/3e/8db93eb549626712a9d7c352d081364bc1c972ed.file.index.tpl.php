<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:06:14
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4623596ebe96405db3-48746550%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8db93eb549626712a9d7c352d081364bc1c972ed' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\index.tpl',
      1 => 1440053316,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '4623596ebe96405db3-48746550',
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
  'unifunc' => 'content_596ebe9643dfc9_35955052',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ebe9643dfc9_35955052')) {function content_596ebe9643dfc9_35955052($_smarty_tpl) {?>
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
