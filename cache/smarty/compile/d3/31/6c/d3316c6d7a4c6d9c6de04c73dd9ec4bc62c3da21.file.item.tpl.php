<?php /* Smarty version Smarty-3.1.19, created on 2016-08-21 05:04:58
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsblog\item.tpl" */ ?>
<?php /*%%SmartyHeaderCode:184157b96ebacfaa34-40200999%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd3316c6d7a4c6d9c6de04c73dd9ec4bc62c3da21' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsblog\\item.tpl',
      1 => 1441210667,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '184157b96ebacfaa34-40200999',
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
  'unifunc' => 'content_57b96ebad464f2_38932016',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b96ebad464f2_38932016')) {function content_57b96ebad464f2_38932016($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_date_format')) include 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.date_format.php';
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
