<?php /* Smarty version Smarty-3.1.19, created on 2015-11-26 05:15:35
         compiled from "/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/pagination.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4915559145656dbc778e595-88803413%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '82fc8301b5e70b846bacae3ad33d2425b7918662' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/modules/jmsblog/views/templates/hook/pagination.tpl',
      1 => 1430480076,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '4915559145656dbc778e595-88803413',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'total' => 0,
    'limit' => 0,
    'page' => 0,
    'foo' => 0,
    'start' => 0,
    'link' => 0,
    'cat_id' => 0,
    'state' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5656dbc780fdc0_67774408',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5656dbc780fdc0_67774408')) {function content_5656dbc780fdc0_67774408($_smarty_tpl) {?>
<style>
.jms-blog-pagination{
	width:100%;
	line-height:30px;
	height:65px;
	text-align:center;
}
.jms-blog-pagination .pagination {
    text-align: center;
    width: 100%;
	margin:0;
}
.jms-blog-pagination .pagination ul {
    margin: 0;
    padding: 0;
}
.jms-blog-pagination .pagination ul li {
    display: inline;
	margin:0 1px;
}
.jms-blog-pagination .pagination ul li a {
    border: 1px solid #dddddd;
    color: #555;
    font-weight: normal;
    padding: 0 6px;
    text-align: center;
    text-decoration: none !important;
}
.jms-blog-pagination .pagination ul li.active a {
    background: none repeat scroll 0 0 #ddd;
    color: #fff;
}
.jms-blog-pagination .counter-div{}
.jms-blog-pagination .counter-div span{}

</style>
<script type="text/javascript">

</script>
<div class="jms-blog-pagination">	
	<?php if ($_smarty_tpl->tpl_vars['total']->value>$_smarty_tpl->tpl_vars['limit']->value) {?>
	<div class="pagination">
		<ul>
		<?php $_smarty_tpl->tpl_vars['foo'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['foo']->step = 1;$_smarty_tpl->tpl_vars['foo']->total = (int) ceil(($_smarty_tpl->tpl_vars['foo']->step > 0 ? $_smarty_tpl->tpl_vars['page']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['page']->value)+1)/abs($_smarty_tpl->tpl_vars['foo']->step));
if ($_smarty_tpl->tpl_vars['foo']->total > 0) {
for ($_smarty_tpl->tpl_vars['foo']->value = 1, $_smarty_tpl->tpl_vars['foo']->iteration = 1;$_smarty_tpl->tpl_vars['foo']->iteration <= $_smarty_tpl->tpl_vars['foo']->total;$_smarty_tpl->tpl_vars['foo']->value += $_smarty_tpl->tpl_vars['foo']->step, $_smarty_tpl->tpl_vars['foo']->iteration++) {
$_smarty_tpl->tpl_vars['foo']->first = $_smarty_tpl->tpl_vars['foo']->iteration == 1;$_smarty_tpl->tpl_vars['foo']->last = $_smarty_tpl->tpl_vars['foo']->iteration == $_smarty_tpl->tpl_vars['foo']->total;?>
			<li class="<?php if (($_smarty_tpl->tpl_vars['foo']->value-1)*$_smarty_tpl->tpl_vars['limit']->value==$_smarty_tpl->tpl_vars['start']->value) {?>active<?php }?>"><a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getAdminLink('AdminModules'), ENT_QUOTES, 'UTF-8', true);?>
&configure=jmsblog&view=items&cat_id=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cat_id']->value, ENT_QUOTES, 'UTF-8', true);?>
&state=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['state']->value, ENT_QUOTES, 'UTF-8', true);?>
&start=<?php echo ($_smarty_tpl->tpl_vars['foo']->value-1)*$_smarty_tpl->tpl_vars['limit']->value;?>
&limit=<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['limit']->value, ENT_QUOTES, 'UTF-8', true);?>
"><?php echo $_smarty_tpl->tpl_vars['foo']->value;?>
</a></li>
		<?php }} ?>
		</ul>
	</div>
	<?php }?>
	<div class="counter-div">
		<span>Total : <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['total']->value, ENT_QUOTES, 'UTF-8', true);?>
 items</span>
	</div>
</div><?php }} ?>
