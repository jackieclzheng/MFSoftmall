<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 02:29:42
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\best-sales.tpl" */ ?>
<?php /*%%SmartyHeaderCode:558257b7f8d61c4217-35755420%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'eacd2e0d59ddf90adfd3b140daf1c38a1ebc4643' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\best-sales.tpl',
      1 => 1439983202,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '558257b7f8d61c4217-35755420',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'products' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b7f8d620a890_76350347',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7f8d620a890_76350347')) {function content_57b7f8d620a890_76350347($_smarty_tpl) {?>

<?php $_smarty_tpl->_capture_stack[0][] = array('path', null, null); ob_start(); ?><?php echo smartyTranslate(array('s'=>'Top sellers'),$_smarty_tpl);?>
<?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>

<h1 class="page-heading"><?php echo smartyTranslate(array('s'=>'Top sellers'),$_smarty_tpl);?>
</h1>
<?php if ($_smarty_tpl->tpl_vars['products']->value) {?>
	<div class="filters-panel">
			<div class="row">
				<div class="col-md-4 col-lg-4 hidden-sm hidden-xs view-mode">
					<label><?php echo smartyTranslate(array('s'=>'View as'),$_smarty_tpl);?>
:</label>&nbsp; <a class="view-grid" href="#"><span class="fa fa-th"></span></a> <a class="view-list" href="#"><span class="fa fa-th-list"></span></a>
				</div>
				<div class="col-sm-6 col-md-4 col-lg-4 product-sort">
					<?php echo $_smarty_tpl->getSubTemplate ("./product-sort.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
				
				</div>	
				<div class="col-sm-6 col-md-4 col-lg-4 hidden-xs compare-box">
					<?php echo $_smarty_tpl->getSubTemplate ("./product-compare.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

				</div>
			</div>
	</div>
	<?php echo $_smarty_tpl->getSubTemplate ("./product-list.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array('products'=>$_smarty_tpl->tpl_vars['products']->value), 0);?>
	
	<div class="filters-panel-bottom">
		<div class="row">
			<?php echo $_smarty_tpl->getSubTemplate ("./pagination.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

		</div>	
	</div>
<?php } else { ?>
<div class="alert alert-warning"><button data-dismiss="alert" type="button" class="close">X</button><?php echo smartyTranslate(array('s'=>'No top sellers for the moment.'),$_smarty_tpl);?>
&nbsp;</div>
<?php }?>
<?php }} ?>
