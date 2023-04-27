<?php /* Smarty version Smarty-3.1.19, created on 2023-04-16 23:59:28
         compiled from "/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/modules/blockcurrencies/blockcurrencies.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1728245636643cc4205a3d78-99399590%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0223995bd57482ef3864ddbf1b5f077cae9db06f' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/modules/blockcurrencies/blockcurrencies.tpl',
      1 => 1439983200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1728245636643cc4205a3d78-99399590',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'currencies' => 0,
    'cookie' => 0,
    'f_currency' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643cc4205e54e7_71988412',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643cc4205e54e7_71988412')) {function content_643cc4205e54e7_71988412($_smarty_tpl) {?>
<!-- Block currencies module -->
<?php if (count($_smarty_tpl->tpl_vars['currencies']->value)>1) {?>
<div class="btn-group compact-hidden pull-right">	
	<a href="#"  class="btn-xs dropdown-toggle" data-toggle="dropdown">				
		<?php  $_smarty_tpl->tpl_vars['f_currency'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['f_currency']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['currencies']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['f_currency']->key => $_smarty_tpl->tpl_vars['f_currency']->value) {
$_smarty_tpl->tpl_vars['f_currency']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['f_currency']->key;
?>
			<?php if ($_smarty_tpl->tpl_vars['cookie']->value->id_currency==$_smarty_tpl->tpl_vars['f_currency']->value['id_currency']) {?><span class="selected fa"><?php echo $_smarty_tpl->tpl_vars['f_currency']->value['sign'];?>
</span><?php }?>
		<?php } ?>		 
	</a>	
	<ul class="dropdown-menu" role="menu">
		<?php  $_smarty_tpl->tpl_vars['f_currency'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['f_currency']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['currencies']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['f_currency']->key => $_smarty_tpl->tpl_vars['f_currency']->value) {
$_smarty_tpl->tpl_vars['f_currency']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['f_currency']->key;
?>
			<li <?php if ($_smarty_tpl->tpl_vars['cookie']->value->id_currency==$_smarty_tpl->tpl_vars['f_currency']->value['id_currency']) {?>class="selected"<?php }?>>
				<a href="javascript:setCurrency(<?php echo $_smarty_tpl->tpl_vars['f_currency']->value['id_currency'];?>
);" rel="nofollow" title="<?php echo $_smarty_tpl->tpl_vars['f_currency']->value['name'];?>
">
					(<?php echo $_smarty_tpl->tpl_vars['f_currency']->value['sign'];?>
) <?php echo $_smarty_tpl->tpl_vars['f_currency']->value['name'];?>

				</a>
			</li>
		<?php } ?>
	</ul>
</div>
<?php }?>
<!-- /Block currencies module --><?php }} ?>
