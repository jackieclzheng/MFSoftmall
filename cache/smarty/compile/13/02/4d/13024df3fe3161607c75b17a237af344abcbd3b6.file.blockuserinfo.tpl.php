<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:06:13
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\blockuserinfo\blockuserinfo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8086596ebe95c3c593-57208378%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '13024df3fe3161607c75b17a237af344abcbd3b6' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\blockuserinfo\\blockuserinfo.tpl',
      1 => 1439983200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '8086596ebe95c3c593-57208378',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'link' => 0,
    'logged' => 0,
    'cookie' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ebe95ca6096_39319136',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ebe95ca6096_39319136')) {function content_596ebe95ca6096_39319136($_smarty_tpl) {?>

<!-- Block user information module HEADER -->
<div class="btn-group compact-hidden pull-right account_header">
	<a data-toggle="dropdown" class="btn-xs dropdown-toggle" href="#">
		<span class="fa fa-user"></span>		
	</a>
	<ul role="menu" class="dropdown-menu">
		<li><a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getPageLink('my-account',true);?>
" title="<?php echo smartyTranslate(array('s'=>'View my customer account','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="account" rel="nofollow"><?php echo smartyTranslate(array('s'=>'Account','mod'=>'blockuserinfo'),$_smarty_tpl);?>
 </a></li>
		<li><a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getPageLink('compare',true);?>
" title="<?php echo smartyTranslate(array('s'=>'View my customer account','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="account" rel="nofollow"><?php echo smartyTranslate(array('s'=>'Compare','mod'=>'blockuserinfo'),$_smarty_tpl);?>
 </a></li>
		<li><a href="index.php?fc=module&module=blockwishlist&controller=mywishlist" title="<?php echo smartyTranslate(array('s'=>'View my Wishlist','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="account" rel="nofollow"><?php echo smartyTranslate(array('s'=>'Wishlist','mod'=>'blockuserinfo'),$_smarty_tpl);?>
 </a></li>
		<li><a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getPageLink('order',true);?>
" title="<?php echo smartyTranslate(array('s'=>'View my customer account','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="account" rel="nofollow"><?php echo smartyTranslate(array('s'=>'Checkout','mod'=>'blockuserinfo'),$_smarty_tpl);?>
 </a></li>
		<li class="divider"></li>
		<?php if ($_smarty_tpl->tpl_vars['logged']->value) {?>			
			<li><a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getPageLink('my-account',true);?>
" title="<?php echo smartyTranslate(array('s'=>'View my customer account','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="account" rel="nofollow"><span><?php echo $_smarty_tpl->tpl_vars['cookie']->value->customer_firstname;?>
 <?php echo $_smarty_tpl->tpl_vars['cookie']->value->customer_lastname;?>
</span></a></li>
			<li><a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getPageLink('index',true,null,"mylogout");?>
" title="<?php echo smartyTranslate(array('s'=>'Log me out','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="logout" rel="nofollow"><?php echo smartyTranslate(array('s'=>'Log out','mod'=>'blockuserinfo'),$_smarty_tpl);?>
</a></li>
		<?php } else { ?>
			<li><a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getPageLink('my-account',true);?>
" title="<?php echo smartyTranslate(array('s'=>'Login to your customer account','mod'=>'blockuserinfo'),$_smarty_tpl);?>
" class="login" rel="nofollow"><?php echo smartyTranslate(array('s'=>'Login','mod'=>'blockuserinfo'),$_smarty_tpl);?>
</a></li>
		<?php }?>
	</ul>
</div>

<?php }} ?>
