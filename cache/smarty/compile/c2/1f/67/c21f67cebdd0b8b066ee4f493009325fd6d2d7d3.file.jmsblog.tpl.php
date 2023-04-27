<?php /* Smarty version Smarty-3.1.19, created on 2019-05-01 04:01:34
         compiled from "D:\minteche\themes\jms_auto\modules\jmsblog\jmsblog.tpl" */ ?>
<?php /*%%SmartyHeaderCode:152985cc9525eaffb95-74189978%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c21f67cebdd0b8b066ee4f493009325fd6d2d7d3' => 
    array (
      0 => 'D:\\minteche\\themes\\jms_auto\\modules\\jmsblog\\jmsblog.tpl',
      1 => 1441210667,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '152985cc9525eaffb95-74189978',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'items' => 0,
    'show_image' => 0,
    'root_url' => 0,
    'item' => 0,
    'image_baseurl' => 0,
    'show_date' => 0,
    'show_view' => 0,
    'show_desc' => 0,
    'show_readmore' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5cc9525ebaabf9_15821106',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5cc9525ebaabf9_15821106')) {function content_5cc9525ebaabf9_15821106($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_date_format')) include 'D:\\minteche\\tools\\smarty\\plugins\\modifier.date_format.php';
?>
<section class="jms-blog container">	
	<div class="slider-products-title blog-title">
		<h3 class="title_block"><?php echo smartyTranslate(array('s'=>'Latest blogs','mod'=>'jmsblog'),$_smarty_tpl);?>
</h3>
		<p class="descripion"><?php echo smartyTranslate(array('s'=>'Latest news and information of Minteche Engineering Group.'),$_smarty_tpl);?>
</p>
	</div>
	<div class="row blog_posts">	
		<?php  $_smarty_tpl->tpl_vars['item'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['item']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['items']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['item']->key => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->_loop = true;
?>			
			<div class="col-xs-12 col-sm-4 col-md-4 col-cmd-12 blog-item">
				<?php if ($_smarty_tpl->tpl_vars['show_image']->value) {?>			
					<a class="preview-image" href="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
/index.php?fc=module&module=jmsblog&controller=item&item_id=<?php echo $_smarty_tpl->tpl_vars['item']->value['id_item'];?>
">
						<img class="img-responsive" src="<?php echo $_smarty_tpl->tpl_vars['image_baseurl']->value;?>
sthumb_<?php echo $_smarty_tpl->tpl_vars['item']->value['image'];?>
" />
					</a>			
				<?php }?>				
				<h3 class="title">
					<a href="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
/index.php?fc=module&module=jmsblog&controller=item&item_id=<?php echo $_smarty_tpl->tpl_vars['item']->value['id_item'];?>
">
						<?php echo $_smarty_tpl->tpl_vars['item']->value['title'];?>

					</a>
				</h3>			
				<div class="add-info">					
					<?php if ($_smarty_tpl->tpl_vars['show_date']->value) {?><span class="date"><i class="fa fa-clock-o"></i><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['item']->value['created'],"%B %e, %Y");?>
</span><?php }?>  					
					<?php if ($_smarty_tpl->tpl_vars['show_view']->value) {?><span class="view"><i class="fa fa-eye"></i><?php echo $_smarty_tpl->tpl_vars['item']->value['views'];?>
 <?php echo smartyTranslate(array('s'=>'views','mod'=>'jmsblog'),$_smarty_tpl);?>
</span><?php }?>					
				</div>			
				<?php if ($_smarty_tpl->tpl_vars['show_desc']->value) {?>
				<div class="intro-text"><?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_MODIFIER]['truncate'][0][0]->smarty_modifier_truncate(preg_replace('!<[^>]*?>!', ' ', $_smarty_tpl->tpl_vars['item']->value['introtext']),90,'...');?>
</div>
				<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['show_readmore']->value) {?>
				<a class="readmore" href="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
/index.php?fc=module&module=jmsblog&controller=item&item_id=<?php echo $_smarty_tpl->tpl_vars['item']->value['id_item'];?>
"><?php echo smartyTranslate(array('s'=>'Read more','mod'=>'jmsblog'),$_smarty_tpl);?>
 ...</a>
				<?php }?>
			</div>		
		<?php } ?>
	</div>
</section>
<?php }} ?>
