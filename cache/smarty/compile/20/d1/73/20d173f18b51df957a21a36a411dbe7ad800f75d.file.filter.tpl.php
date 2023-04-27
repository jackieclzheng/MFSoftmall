<?php /* Smarty version Smarty-3.1.19, created on 2015-11-26 05:15:35
         compiled from "/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/filter.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16675007895656dbc76465c4-10070340%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '20d173f18b51df957a21a36a411dbe7ad800f75d' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/filter.tpl',
      1 => 1430480076,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16675007895656dbc76465c4-10070340',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
    'cats' => 0,
    'cat' => 0,
    'current' => 0,
    'state' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5656dbc76d7421_47830860',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5656dbc76d7421_47830860')) {function content_5656dbc76d7421_47830860($_smarty_tpl) {?>
<style>
.jms-blog-filter{
	width:100%;
	height:40px;
	margin-bottom:10px;
}
.jms-blog-filter span {
    float: left;
    line-height: 40px;
    margin: 0 10px 0 15px;
}
.jms-blog-filter select {
    float: left;
    margin-top: 9px;
    width: 210px;
}
#filter-bt {
    background: none repeat scroll 0 0 #4f5964;
    border: 0 none;
    color: #fff;
    float: left;
    height: 26px;
    margin: 9px 0 0 10px;
    padding: 0 20px;
}
</style>
<script type="text/javascript">
$( document ).ready(function() {
	$( "#cat_id" ).change(function() {
		filterchange();
	});
	$( "#state" ).change(function() {
		filterchange();
	});
});
function filterchange(){
	var cat = $( "#cat_id" ).val();
	var state = $( "#state" ).val()
	window.location = "<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&view=items&cat_id="+cat+"&state="+state;
}
</script>
<div class="jms-blog-filter">
	<span>Category </span>
	<select id="cat_id">
		<option value="0">Select Category</option>
		<?php  $_smarty_tpl->tpl_vars['cat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['cat']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['cats']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['cat']->key => $_smarty_tpl->tpl_vars['cat']->value) {
$_smarty_tpl->tpl_vars['cat']->_loop = true;
?>
		<option <?php if ($_smarty_tpl->tpl_vars['cat']->value['cat_id']==$_smarty_tpl->tpl_vars['current']->value) {?>selected<?php }?> value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat']->value['cat_id'], ENT_QUOTES, 'UTF-8', true);?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</option>
		<?php } ?>
	</select>
	
	<span>Status </span>
	<select id="state">
		<option <?php if ($_smarty_tpl->tpl_vars['state']->value==-1) {?>selected<?php }?> value="-1">Select Status</option>		
		<option <?php if ($_smarty_tpl->tpl_vars['state']->value==1) {?>selected<?php }?> value="1">Enabled</option>		
		<option <?php if ($_smarty_tpl->tpl_vars['state']->value==0) {?>selected<?php }?> value="0">Disabled</option>
	</select>
</div><?php }} ?>
