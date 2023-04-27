<?php /* Smarty version Smarty-3.1.19, created on 2023-04-19 01:13:22
         compiled from "/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmsajaxsearch/jmsajaxsearch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1224195557643f7872b0ab59-43276632%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7bda92f257750241819f76eca26d138bf29de943' => 
    array (
      0 => '/Users/jackiezheng/mamppro/themes/jms_auto/modules/jmsajaxsearch/jmsajaxsearch.tpl',
      1 => 1441210674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1224195557643f7872b0ab59-43276632',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643f7872b2e510_67655693',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643f7872b2e510_67655693')) {function content_643f7872b2e510_67655693($_smarty_tpl) {?>

<div id="jms_ajax_search">
	<div class="search-box">
		<a>	
			<span class="fa fa-search"></span>
		</a>	
		<form method="get" action="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getPageLink('search'), ENT_QUOTES, 'UTF-8', true);?>
" id="searchbox">
		<input type="hidden" name="controller" value="search" />
		<input type="hidden" name="orderby" value="position" />
		<input type="hidden" name="orderway" value="desc" />
		<input type="text" id="ajax_search" name="search_query" placeholder="Search" class="form-control" />
		</form>
		<div id="search_result">
		</div>
	</div>	
</div>
<?php }} ?>
