<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 01:33:12
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\socialsharing\socialsharing.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2448457b7eb98aba272-89039165%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2d5f34049fc425694f0339ca5e10f185e1e460ac' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\socialsharing\\socialsharing.tpl',
      1 => 1439983200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2448457b7eb98aba272-89039165',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'PS_SC_TWITTER' => 0,
    'PS_SC_FACEBOOK' => 0,
    'PS_SC_GOOGLE' => 0,
    'PS_SC_PINTEREST' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b7eb98ad45b9_98028600',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7eb98ad45b9_98028600')) {function content_57b7eb98ad45b9_98028600($_smarty_tpl) {?>
<span><?php echo smartyTranslate(array('s'=>'Share'),$_smarty_tpl);?>
</span>
<?php if ($_smarty_tpl->tpl_vars['PS_SC_TWITTER']->value||$_smarty_tpl->tpl_vars['PS_SC_FACEBOOK']->value||$_smarty_tpl->tpl_vars['PS_SC_GOOGLE']->value||$_smarty_tpl->tpl_vars['PS_SC_PINTEREST']->value) {?>			
		<?php if ($_smarty_tpl->tpl_vars['PS_SC_TWITTER']->value) {?>
			<button type="button" data-type="twitter" class="btn-social btn-twitter social-sharing">
				<span class="fa fa-twitter"></span>				
			</button>
		<?php }?>
		<?php if ($_smarty_tpl->tpl_vars['PS_SC_FACEBOOK']->value) {?>
			<button data-type="facebook" type="button" class="btn-social btn-facebook social-sharing">
				<span class="fa fa-facebook"></span>				
			</button>
		<?php }?>
		<?php if ($_smarty_tpl->tpl_vars['PS_SC_GOOGLE']->value) {?>
			<button type="button" data-type="google-plus" class="btn-social btn-google-plus social-sharing">
				<span class="fa fa-google-plus"></span>				
			</button>
		<?php }?>
		<?php if ($_smarty_tpl->tpl_vars['PS_SC_PINTEREST']->value) {?>
			<button type="button" data-type="pinterest" class="btn-social btn-pinterest social-sharing">
				<span class="fa fa-pinterest"></span>				
			</button>
		<?php }?>	
<?php }?><?php }} ?>
