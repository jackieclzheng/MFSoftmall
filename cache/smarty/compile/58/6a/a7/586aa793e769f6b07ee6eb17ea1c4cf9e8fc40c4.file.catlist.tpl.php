<?php /* Smarty version Smarty-3.1.19, created on 2015-11-26 05:15:26
         compiled from "/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/catlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7892610665656dbbeaa3c63-81501627%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '586aa793e769f6b07ee6eb17ea1c4cf9e8fc40c4' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/catlist.tpl',
      1 => 1430480076,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7892610665656dbbeaa3c63-81501627',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
    'items' => 0,
    'image' => 0,
    'image_baseurl' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5656dbbeb28a30_46235922',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5656dbbeb28a30_46235922')) {function content_5656dbbeb28a30_46235922($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include '/home/wwwroot/www.minteche.com/tools/smarty/plugins/modifier.escape.php';
?>
<div class="panel"><h3><i class="icon-list-ul"></i> <?php echo smartyTranslate(array('s'=>'Category list','mod'=>'jmsblog'),$_smarty_tpl);?>

	<span class="panel-heading-action">
		<a id="desc-product-new" class="list-toolbar-btn" href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&addCat=1">
			<span title="" data-toggle="tooltip" class="label-tooltip" data-original-title="Add new" data-html="true">
				<i class="process-icon-new "></i>
			</span>
		</a>
	</span>
	</h3>
	<div id="itemsContent">
		<div id="items1">
			<?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['image']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['items']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value) {
$_smarty_tpl->tpl_vars['image']->_loop = true;
?>
				<div class="panel lvl<?php echo $_smarty_tpl->tpl_vars['image']->value['lvl'];?>
" style="margin-bottom:4px;padding:4px 4px 4px <?php echo $_smarty_tpl->tpl_vars['image']->value['lvl']*25+5;?>
px;box-shadow:none;<?php if ($_smarty_tpl->tpl_vars['image']->value['lvl']>1) {?>background: url(../modules/jmsblog/img/decalage.png) no-repeat <?php echo ($_smarty_tpl->tpl_vars['image']->value['lvl']-1)*25+5;?>
px center;<?php }?>">
					<div class="row">	
						<div class="col-md-2">
							<img src="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image_baseurl']->value, ENT_QUOTES, 'UTF-8', true);?>
sthumb_<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['image'], ENT_QUOTES, 'UTF-8', true);?>
" alt="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
" />
						</div>
						<div class="col-md-10" style="padding:0px;">
							<h4 class="pull-left">
							<a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&edit_cat=1&id_cat=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['cat_id'], ENT_QUOTES, 'UTF-8', true);?>
">
							#<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['cat_id'], ENT_QUOTES, 'UTF-8', true);?>
 - <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['title'], ENT_QUOTES, 'UTF-8', true);?>

							</a>
							(<a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&view=items&cat_id=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['cat_id'], ENT_QUOTES, 'UTF-8', true);?>
">
							<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['item_count'], ENT_QUOTES, 'UTF-8', true);?>
 items
							</a>)
							</h4>							
							<div class="btn-group-action pull-right" style="padding:12px 5px 5px;">
								<?php echo smarty_modifier_escape($_smarty_tpl->tpl_vars['image']->value['status'], '');?>
								
								<a class="btn btn-default"
									href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&edit_cat=1&id_cat=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['cat_id'], ENT_QUOTES, 'UTF-8', true);?>
">
									<i class="icon-edit"></i>
									<?php echo smartyTranslate(array('s'=>'Edit','mod'=>'jmsblog'),$_smarty_tpl);?>

								</a>
								<a class="btn btn-default"
									href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&delete_id_cat=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['cat_id'], ENT_QUOTES, 'UTF-8', true);?>
">
									<i class="icon-trash"></i>
									<?php echo smartyTranslate(array('s'=>'Delete','mod'=>'jmsblog'),$_smarty_tpl);?>

								</a>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
</div><?php }} ?>
