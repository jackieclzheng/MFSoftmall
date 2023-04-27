<?php /* Smarty version Smarty-3.1.19, created on 2023-04-16 23:59:28
         compiled from "/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/modules/jmsajaxsearch/jmsajaxsearch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2133785393643cc420dc2cd5-33395736%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '70ca45e1db6a37174330773a34cfe51ff0583da1' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/modules/jmsajaxsearch/jmsajaxsearch.tpl',
      1 => 1441210674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2133785393643cc420dc2cd5-33395736',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643cc420dd0c56_14638381',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643cc420dd0c56_14638381')) {function content_643cc420dd0c56_14638381($_smarty_tpl) {?>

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
