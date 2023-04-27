<?php /* Smarty version Smarty-3.1.19, created on 2018-08-24 14:35:38
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsblog\item.tpl" */ ?>
<?php /*%%SmartyHeaderCode:248385b804ffa58dff7-87112793%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fa552da1214856b5bd5210c71c8cedf697eb8c00' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsblog\\item.tpl',
      1 => 1441210667,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '248385b804ffa58dff7-87112793',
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
  'unifunc' => 'content_5b804ffa5f6a92_99814845',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b804ffa5f6a92_99814845')) {function content_5b804ffa5f6a92_99814845($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_date_format')) include 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.date_format.php';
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
