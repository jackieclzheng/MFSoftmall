<?php /* Smarty version Smarty-3.1.19, created on 2017-07-19 01:03:11
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsblog\item.tpl" */ ?>
<?php /*%%SmartyHeaderCode:182596ee80f1864e0-65367636%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a48007115ab3f178e4c46baaaf39cd3ebce089a5' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsblog\\item.tpl',
      1 => 1441210667,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '182596ee80f1864e0-65367636',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'item' => 0,
    'image_baseurl' => 0,
    'cat' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ee80f1e94e2_47110419',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ee80f1e94e2_47110419')) {function content_596ee80f1e94e2_47110419($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_date_format')) include 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.date_format.php';
?>
	<h2><?php echo $_smarty_tpl->tpl_vars['item']->value['title'];?>
</h2>			
	<div class="blog-img"><img class="img-responsive" src="<?php echo $_smarty_tpl->tpl_vars['image_baseurl']->value;?>
<?php echo $_smarty_tpl->tpl_vars['item']->value['image'];?>
" /></div>
	<div id="item-fulltext">			
		<ul class="item-info">
			<li><i class="fa fa-file"></i><a class="cat-link" href="index.php?fc=module&module=jmsblog&controller=cat&cat_id=<?php echo $_smarty_tpl->tpl_vars['cat']->value['cat_id'];?>
"><?php echo smartyTranslate(array('s'=>'Category','mod'=>'jmsblog'),$_smarty_tpl);?>
 : <?php echo $_smarty_tpl->tpl_vars['cat']->value['title'];?>
</a></li>
			<li><i class="fa fa-clock-o"></i> <span class="item-info-span"><?php echo smartyTranslate(array('s'=>'Posted on','mod'=>'jmsblog'),$_smarty_tpl);?>
 <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['item']->value['created'],"%B %e, %Y");?>
</span></li>
			<li><i class="fa fa-eye"></i><span class="item-info-span"> <?php echo $_smarty_tpl->tpl_vars['item']->value['views'];?>
 <?php echo smartyTranslate(array('s'=>'Views','mod'=>'jmsblog'),$_smarty_tpl);?>
</span></li>
		</ul>
		<?php echo $_smarty_tpl->tpl_vars['item']->value['fulltext'];?>
		
	</div>
</div>


<?php }} ?>
