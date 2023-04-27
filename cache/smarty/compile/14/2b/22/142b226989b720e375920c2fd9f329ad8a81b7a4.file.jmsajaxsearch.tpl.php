<?php /* Smarty version Smarty-3.1.19, created on 2023-03-28 05:25:57
         compiled from "D:\wwwroot\127.0.0.5\themes\jms_auto\modules\jmsajaxsearch\jmsajaxsearch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:202946422b2a5f10f69-98757343%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '142b226989b720e375920c2fd9f329ad8a81b7a4' => 
    array (
      0 => 'D:\\wwwroot\\127.0.0.5\\themes\\jms_auto\\modules\\jmsajaxsearch\\jmsajaxsearch.tpl',
      1 => 1441210674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '202946422b2a5f10f69-98757343',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_6422b2a5f1d7d7_31630506',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6422b2a5f1d7d7_31630506')) {function content_6422b2a5f1d7d7_31630506($_smarty_tpl) {?>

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
