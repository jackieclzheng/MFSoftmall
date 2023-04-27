<?php /* Smarty version Smarty-3.1.19, created on 2015-11-09 00:00:20
         compiled from "/home/wwwroot/www.minteche.com/themes/jms_auto/modules/blockcurrencies/blockcurrencies.tpl" */ ?>
<?php /*%%SmartyHeaderCode:102956580356402864413515-40184512%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a68dcc729fe907084a3f84bb846e287ee9bdafde' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/themes/jms_auto/modules/blockcurrencies/blockcurrencies.tpl',
      1 => 1439983199,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '102956580356402864413515-40184512',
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
  'unifunc' => 'content_56402864453429_73662063',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_56402864453429_73662063')) {function content_56402864453429_73662063($_smarty_tpl) {?>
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
