<?php /* Smarty version Smarty-3.1.19, created on 2015-11-26 21:59:51
         compiled from "/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/list.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11997587895656dbc76eaed3-72674276%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3297f439f1a4628cc90d0005a7f019d9a3f971c8' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/list.tpl',
      1 => 1448592951,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11997587895656dbc76eaed3-72674276',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5656dbc777f171_68084574',
  'variables' => 
  array (
    'link' => 0,
    'cat_id' => 0,
    'items' => 0,
    'image' => 0,
    'image_baseurl' => 0,
    'state' => 0,
    'start' => 0,
    'limit' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5656dbc777f171_68084574')) {function content_5656dbc777f171_68084574($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include '/home/wwwroot/www.minteche.com/tools/smarty/plugins/modifier.escape.php';
?>
<div class="panel"><h3><i class="icon-list-ul"></i> <?php echo smartyTranslate(array('s'=>'Item list','mod'=>'jmsblog'),$_smarty_tpl);?>

	<span class="panel-heading-action">
		<a id="desc-product-new" class="list-toolbar-btn" href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&addItem=1&cat_id_current=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat_id']->value, ENT_QUOTES, 'UTF-8', true);?>
">
			<span title="" data-toggle="tooltip" class="label-tooltip" data-original-title="Add new" data-html="true">
				<i class="process-icon-new "></i>
			</span>
		</a>
	</span>
	</h3>
	<div id="itemsContent">
		<div id="items1">					
				<div class="panel" style="margin-bottom:4px;padding:4px;box-shadow:none;" >
					<div class="row">						
						<div class="col-md-2">
							<h4 class="pull-left">
								IMG
							</h4>
						</div>
						<div class="col-md-4">
							<h4 class="pull-left">
								Title
							</h4>							
						</div>
						<div class="col-md-3">
							<h4 class="pull-left">
								Category
							</h4>							
						</div>
						<div class="col-md-3">
							<h4 class="pull-left">
								Action
							</h4>							
						</div>
					</div>
				</div>
			<?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['image']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['items']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value) {
$_smarty_tpl->tpl_vars['image']->_loop = true;
?>				
				<div id="items_<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['id_item'], ENT_QUOTES, 'UTF-8', true);?>
" class="panel" style="margin-bottom:4px;padding:4px;box-shadow:none;" >
					<div class="row">						
						<div class="col-md-2">
							<img src="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image_baseurl']->value, ENT_QUOTES, 'UTF-8', true);?>
sthumb_<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['image'], ENT_QUOTES, 'UTF-8', true);?>
" alt="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
" class="" />
						</div>
						<div class="col-md-4">
							<h4 class="pull-left">
								<a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&id_item=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['id_item'], ENT_QUOTES, 'UTF-8', true);?>
&cat_id_current=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat_id']->value, ENT_QUOTES, 'UTF-8', true);?>
&state=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['state']->value, ENT_QUOTES, 'UTF-8', true);?>
&start=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['start']->value, ENT_QUOTES, 'UTF-8', true);?>
&limit=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['limit']->value, ENT_QUOTES, 'UTF-8', true);?>
">
									#<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['id_item'], ENT_QUOTES, 'UTF-8', true);?>
 - <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['title'], ENT_QUOTES, 'UTF-8', true);?>

								</a>
							</h4>
						</div>
						<div class="col-md-3">
							<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['cat_title'], ENT_QUOTES, 'UTF-8', true);?>

						</div>
						<div class="col-md-3">							
							<div class="btn-group-action pull-left" style="padding:11px 0;">
								<?php echo smarty_modifier_escape($_smarty_tpl->tpl_vars['image']->value['status'], '');?>
								
								<a class="btn btn-default"
									href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&id_item=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['id_item'], ENT_QUOTES, 'UTF-8', true);?>
&cat_id_current=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat_id']->value, ENT_QUOTES, 'UTF-8', true);?>
&state=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['state']->value, ENT_QUOTES, 'UTF-8', true);?>
&start=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['start']->value, ENT_QUOTES, 'UTF-8', true);?>
&limit=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['limit']->value, ENT_QUOTES, 'UTF-8', true);?>
">
									<i class="icon-edit"></i>
									<?php echo smartyTranslate(array('s'=>'Edit','mod'=>'jmsblog'),$_smarty_tpl);?>

								</a>
								<a class="btn btn-default"
									href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&delete_id_item=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image']->value['id_item'], ENT_QUOTES, 'UTF-8', true);?>
&cat_id_current=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat_id']->value, ENT_QUOTES, 'UTF-8', true);?>
&state=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['state']->value, ENT_QUOTES, 'UTF-8', true);?>
&start=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['start']->value, ENT_QUOTES, 'UTF-8', true);?>
&limit=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['limit']->value, ENT_QUOTES, 'UTF-8', true);?>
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
