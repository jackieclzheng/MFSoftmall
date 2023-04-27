<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 01:32:56
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\breadcrumb.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1417157b7eb883e44d9-90537962%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9deb03017eb283f6d5de9b96f2c3affbad87bddd' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\breadcrumb.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1417157b7eb883e44d9-90537962',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'category' => 0,
    'scenes' => 0,
    'link' => 0,
    'categoryNameComplement' => 0,
    'base_dir' => 0,
    'path' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b7eb884393e4_15670058',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7eb884393e4_15670058')) {function content_57b7eb884393e4_15670058($_smarty_tpl) {?>

<!-- Breadcrumb -->
<?php if ($_smarty_tpl->tpl_vars['category']->value->id&&$_smarty_tpl->tpl_vars['category']->value->active) {?>						
	<?php if ($_smarty_tpl->tpl_vars['scenes']->value||$_smarty_tpl->tpl_vars['category']->value->description||$_smarty_tpl->tpl_vars['category']->value->id_image) {?>
		<div class="content_scene_cat block" <?php if ($_smarty_tpl->tpl_vars['category']->value->id_image) {?>style="background-image:url(<?php echo $_smarty_tpl->tpl_vars['link']->value->getCatImageLink($_smarty_tpl->tpl_vars['category']->value->link_rewrite,$_smarty_tpl->tpl_vars['category']->value->id_image,'category_default');?>
);background-repeat:no-repeat;background-size:cover;"<?php }?>>
			<div class="container">
				<div class="cat-info">
					<div class="cat-info-inner">
						<h2 class="page-heading">
							<span>
							<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['category']->value->name, ENT_QUOTES, 'UTF-8', true);?>
<?php if (isset($_smarty_tpl->tpl_vars['categoryNameComplement']->value)) {?><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['categoryNameComplement']->value, ENT_QUOTES, 'UTF-8', true);?>
<?php }?>
							</span>
						</h2>
					</div>	
				</div> 
			</div>
		</div>
	<?php }?>		
<?php }?>
<?php if (isset(Smarty::$_smarty_vars['capture']['path'])) {?><?php $_smarty_tpl->tpl_vars['path'] = new Smarty_variable(Smarty::$_smarty_vars['capture']['path'], null, 0);?><?php }?>
<div class="container">
	<div class="breadcrumbs">
		<a href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
" title="<?php echo smartyTranslate(array('s'=>'Return to Home'),$_smarty_tpl);?>
"><span class="fa fa-home"></span><?php echo smartyTranslate(array('s'=>'Home'),$_smarty_tpl);?>
</a>
		<?php if (isset($_smarty_tpl->tpl_vars['path']->value)&&$_smarty_tpl->tpl_vars['path']->value) {?>
			<span class="fa fa-angle-right" <?php if (isset($_smarty_tpl->tpl_vars['category']->value)&&isset($_smarty_tpl->tpl_vars['category']->value->id_category)&&$_smarty_tpl->tpl_vars['category']->value->id_category==1) {?>style="display:none;"<?php }?>></span>
			<?php if (!strpos($_smarty_tpl->tpl_vars['path']->value,'span')) {?>
				<?php echo $_smarty_tpl->tpl_vars['path']->value;?>

			<?php } else { ?>
				<?php echo $_smarty_tpl->tpl_vars['path']->value;?>

			<?php }?>
		<?php }?>
	</div>
</div>

<!-- /Breadcrumb --><?php }} ?>
