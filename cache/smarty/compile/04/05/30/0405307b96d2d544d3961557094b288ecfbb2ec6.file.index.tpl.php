<?php /* Smarty version Smarty-3.1.19, created on 2023-04-17 09:11:20
         compiled from "/Users/jackiezheng/MAMPMinteche/themes/jms_auto/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1498418930643d4578f03683-86640637%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0405307b96d2d544d3961557094b288ecfbb2ec6' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/themes/jms_auto/index.tpl',
      1 => 1440053316,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1498418930643d4578f03683-86640637',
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
  'unifunc' => 'content_643d4579001877_53563561',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643d4579001877_53563561')) {function content_643d4579001877_53563561($_smarty_tpl) {?>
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
