<?php /* Smarty version Smarty-3.1.19, created on 2023-03-28 05:25:57
         compiled from "D:\wwwroot\127.0.0.5\themes\jms_auto\index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:258036422b2a5c26413-96318471%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '924d1513b7934c5127a77225eb03dd1b045b81c4' => 
    array (
      0 => 'D:\\wwwroot\\127.0.0.5\\themes\\jms_auto\\index.tpl',
      1 => 1440053316,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '258036422b2a5c26413-96318471',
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
  'unifunc' => 'content_6422b2a5c57842_36807547',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6422b2a5c57842_36807547')) {function content_6422b2a5c57842_36807547($_smarty_tpl) {?>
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
