<?php /* Smarty version Smarty-3.1.19, created on 2019-05-01 04:01:35
         compiled from "D:\minteche\themes\jms_auto\modules\jmscustomhtmlbotcontent\jmscustomhtmlbotcontent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:108125cc9525f517e83-00729956%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f3a6356e196688aa6ca85cb41e8e8c4534962d6d' => 
    array (
      0 => 'D:\\minteche\\themes\\jms_auto\\modules\\jmscustomhtmlbotcontent\\jmscustomhtmlbotcontent.tpl',
      1 => 1441210650,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '108125cc9525f517e83-00729956',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'html_botcontent' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5cc9525f520f69_45677598',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5cc9525f520f69_45677598')) {function content_5cc9525f520f69_45677598($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_escape')) include 'D:\\minteche\\tools\\smarty\\plugins\\modifier.escape.php';
?>
<section class="botcontent">
	<div class="botcontent_center container">
	<?php echo smarty_modifier_escape($_smarty_tpl->tpl_vars['html_botcontent']->value, '');?>

	</div>
</section>
	
<?php }} ?>
