<?php /* Smarty version Smarty-3.1.19, created on 2015-11-09 01:58:59
         compiled from "/home/wwwroot/www.minteche.com/themes/jms_auto/modules/socialsharing/socialsharing.tpl" */ ?>
<?php /*%%SmartyHeaderCode:50855999956404433518b17-20535591%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cd07d5ccfae6e3287acad81078208bd4e1c089a9' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/themes/jms_auto/modules/socialsharing/socialsharing.tpl',
      1 => 1439983200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '50855999956404433518b17-20535591',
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
  'unifunc' => 'content_56404433539204_30567192',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_56404433539204_30567192')) {function content_56404433539204_30567192($_smarty_tpl) {?>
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
