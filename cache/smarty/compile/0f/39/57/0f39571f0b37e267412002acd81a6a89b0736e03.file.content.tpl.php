<?php /* Smarty version Smarty-3.1.19, created on 2023-04-26 23:15:43
         compiled from "/Users/jackiezheng/mamppro/MFSoftTech/themes/default/template/content.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7327135566449e8df63c398-17525090%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0f39571f0b37e267412002acd81a6a89b0736e03' => 
    array (
      0 => '/Users/jackiezheng/mamppro/MFSoftTech/themes/default/template/content.tpl',
      1 => 1425640160,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7327135566449e8df63c398-17525090',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'content' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_6449e8df64d8d7_10804769',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6449e8df64d8d7_10804769')) {function content_6449e8df64d8d7_10804769($_smarty_tpl) {?>
<div id="ajax_confirmation" class="alert alert-success hide"></div>

<div id="ajaxBox" style="display:none"></div>


<div class="row">
	<div class="col-lg-12">
		<?php if (isset($_smarty_tpl->tpl_vars['content']->value)) {?>
			<?php echo $_smarty_tpl->tpl_vars['content']->value;?>

		<?php }?>
	</div>
</div><?php }} ?>
