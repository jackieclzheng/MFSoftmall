<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:18:48
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\socialsharing\socialsharing.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1698596ec18880efb4-27998447%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '87f1090015c6646b0069513c71078148c1a7cd69' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\socialsharing\\socialsharing.tpl',
      1 => 1439983200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1698596ec18880efb4-27998447',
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
  'unifunc' => 'content_596ec188835da2_44498751',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ec188835da2_44498751')) {function content_596ec188835da2_44498751($_smarty_tpl) {?>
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
