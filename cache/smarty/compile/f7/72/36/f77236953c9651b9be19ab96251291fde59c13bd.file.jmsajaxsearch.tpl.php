<?php /* Smarty version Smarty-3.1.19, created on 2016-08-20 01:32:53
         compiled from "E:\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmsajaxsearch\jmsajaxsearch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:709857b7eb86020702-74562179%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f77236953c9651b9be19ab96251291fde59c13bd' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmsajaxsearch\\jmsajaxsearch.tpl',
      1 => 1441210674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '709857b7eb86020702-74562179',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b7eb86029dc9_22489727',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b7eb86029dc9_22489727')) {function content_57b7eb86029dc9_22489727($_smarty_tpl) {?>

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
