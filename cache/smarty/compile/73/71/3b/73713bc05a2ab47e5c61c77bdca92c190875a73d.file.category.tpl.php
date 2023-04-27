<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 02:26:50
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\category.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1728257b7f82abb3c29-16520610%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '73713bc05a2ab47e5c61c77bdca92c190875a73d' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\category.tpl',
      1 => 1439983202,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1728257b7f82abb3c29-16520610',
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
  'unifunc' => 'content_57b7f82ac037c7_46340625',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7f82ac037c7_46340625')) {function content_57b7f82ac037c7_46340625($_smarty_tpl) {?>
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
