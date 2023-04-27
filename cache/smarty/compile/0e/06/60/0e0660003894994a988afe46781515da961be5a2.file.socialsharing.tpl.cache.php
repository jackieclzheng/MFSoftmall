<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 10:54:02
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\socialsharing\socialsharing.tpl" */ ?>
<?php /*%%SmartyHeaderCode:326265b7d790a30e0e8-13350716%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0e0660003894994a988afe46781515da961be5a2' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\socialsharing\\socialsharing.tpl',
      1 => 1439983200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '326265b7d790a30e0e8-13350716',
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
  'unifunc' => 'content_5b7d790a335f20_18178897',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7d790a335f20_18178897')) {function content_5b7d790a335f20_18178897($_smarty_tpl) {?>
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
