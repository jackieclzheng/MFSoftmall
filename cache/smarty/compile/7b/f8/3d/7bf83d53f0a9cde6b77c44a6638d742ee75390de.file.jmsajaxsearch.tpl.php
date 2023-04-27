<?php /* Smarty version Smarty-3.1.19, created on 2016-08-15 05:00:31
         compiled from "C:\inetpub\wwwroot\com\www.minteche.com\themes\jms_auto\modules\jmsajaxsearch\jmsajaxsearch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:491357b184af55c652-55127435%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7bf83d53f0a9cde6b77c44a6638d742ee75390de' => 
    array (
      0 => 'C:\\inetpub\\wwwroot\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsajaxsearch\\jmsajaxsearch.tpl',
      1 => 1441210674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '491357b184af55c652-55127435',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b184af5687d9_17917352',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b184af5687d9_17917352')) {function content_57b184af5687d9_17917352($_smarty_tpl) {?>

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
