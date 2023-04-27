<?php /* Smarty version Smarty-3.1.19, created on 2016-08-15 05:00:31
         compiled from "C:\inetpub\wwwroot\com\www.minteche.com\themes\jms_auto\modules\jmsblog\cat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1722657b184af2bc0f8-36562255%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5d1df1907316278b19958feeeb2c03673616fe5d' => 
    array (
      0 => 'C:\\inetpub\\wwwroot\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsblog\\cat.tpl',
      1 => 1441210667,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1722657b184af2bc0f8-36562255',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'cat' => 0,
    'items' => 0,
    'image' => 0,
    'image_baseurl' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b184af2edf79_24640496',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b184af2edf79_24640496')) {function content_57b184af2edf79_24640496($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_date_format')) include 'C:\\inetpub\\wwwroot\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.date_format.php';
?>
<div id="itemsContent">
	<h2><?php echo $_smarty_tpl->tpl_vars['cat']->value['title'];?>
</h2>
	<div id="items" class="row blog_posts">
		<?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['image']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['items']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value) {
$_smarty_tpl->tpl_vars['image']->_loop = true;
?>
		<div class="col-xs-12 col-sm-4 col-md-4 col-cmd-12 blog-item-wrap"> 
			<div class="blog-item">
				<a class="preview-image" href="index.php?fc=module&module=jmsblog&controller=item&item_id=<?php echo $_smarty_tpl->tpl_vars['image']->value['id_item'];?>
"><img class="img-responsive" src="<?php echo $_smarty_tpl->tpl_vars['image_baseurl']->value;?>
sthumb_<?php echo $_smarty_tpl->tpl_vars['image']->value['image'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['image']->value['title'];?>
" class="img-thumbnail" /></a>			 		
				<h3 class="title"><a href="index.php?fc=module&module=jmsblog&controller=item&item_id=<?php echo $_smarty_tpl->tpl_vars['image']->value['id_item'];?>
"><?php echo $_smarty_tpl->tpl_vars['image']->value['title'];?>
</a></h3>
				<div class="add-info">											
					<span class="date"><i class="fa fa-clock-o"></i><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['image']->value['created'],"%B %e, %Y");?>
</span>
					<span class="view"><i class="fa fa-eye"></i><?php echo $_smarty_tpl->tpl_vars['image']->value['views'];?>
 <?php echo smartyTranslate(array('s'=>'Views','mod'=>'jmsblog'),$_smarty_tpl);?>
</span>
				</div>
				<div class="intro-text"><?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_MODIFIER]['truncate'][0][0]->smarty_modifier_truncate(preg_replace('!<[^>]*?>!', ' ', $_smarty_tpl->tpl_vars['image']->value['introtext']),90,'...');?>
</div>
				<a class="readmore" href="index.php?fc=module&module=jmsblog&controller=item&item_id=<?php echo $_smarty_tpl->tpl_vars['image']->value['id_item'];?>
"><?php echo smartyTranslate(array('s'=>'Read more','mod'=>'jmsblog'),$_smarty_tpl);?>
</a>
			</div>	
		</div>	
		<?php } ?>
	</div>
</div>


<?php }} ?>
