<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:28:10
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\category.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2188596ec3baddb671-76243675%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e4c77952b9f1bf931165e36ef041d7316a3767b3' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\category.tpl',
      1 => 1439983202,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2188596ec3baddb671-76243675',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'category' => 0,
    'products' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ec3bae10cb1_68445404',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ec3bae10cb1_68445404')) {function content_596ec3bae10cb1_68445404($_smarty_tpl) {?>
<?php echo $_smarty_tpl->getSubTemplate (((string)$_smarty_tpl->tpl_vars['tpl_dir']->value)."./errors.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php if (isset($_smarty_tpl->tpl_vars['category']->value)) {?>
	<?php if ($_smarty_tpl->tpl_vars['category']->value->id&&$_smarty_tpl->tpl_vars['category']->value->active) {?>		
		<?php if ($_smarty_tpl->tpl_vars['products']->value) {?>
		<div class="filters-panel">
			<div class="row">
				<div class="col-sm-6 col-md-6 col-lg-6 product-sort pull-left">
					<?php echo $_smarty_tpl->getSubTemplate ("./product-sort.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
				
				</div>
				<div class="col-md-6 col-lg-6 hidden-sm hidden-xs view-mode pull-right">
					<label><?php echo smartyTranslate(array('s'=>'View as'),$_smarty_tpl);?>
:</label>&nbsp; 
					<a class="view-grid" href="#"><span class="fa fa-th"></span></a> 
					<a class="view-list" href="#"><span class="fa fa-th-list"></span></a>
				</div>	
			</div>
		</div>
		<?php echo $_smarty_tpl->getSubTemplate ("./product-list.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array('products'=>$_smarty_tpl->tpl_vars['products']->value), 0);?>

		<div class="filters-panel-bottom">
			<div class="row">
				<?php echo $_smarty_tpl->getSubTemplate ("./pagination.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

			</div>	
		</div>
		<?php }?>
	<?php } elseif ($_smarty_tpl->tpl_vars['category']->value->id) {?>
		<div class="alert alert-warning"><button data-dismiss="alert" type="button" class="close">X</button><?php echo smartyTranslate(array('s'=>'This category is currently unavailable.'),$_smarty_tpl);?>
</div>
	<?php }?>
<?php }?>
<?php }} ?>
