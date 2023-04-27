<?php /* Smarty version Smarty-3.1.19, created on 2023-04-16 23:59:29
         compiled from "/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/footer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1749565178643cc421088668-34248044%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9d6df450e86008f839bf6ab0552c459d64064757' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/MAMPMinteche.com/themes/jms_auto/footer.tpl',
      1 => 1441736266,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1749565178643cc421088668-34248044',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'content_only' => 0,
    'page_name' => 0,
    'hide_right_column' => 0,
    'HOOK_RIGHT_COLUMN' => 0,
    'HOOK_BOTSL' => 0,
    'HOOK_FOOTER' => 0,
    'tools' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643cc4210d9f22_45098254',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643cc4210d9f22_45098254')) {function content_643cc4210d9f22_45098254($_smarty_tpl) {?>

		<?php if (!$_smarty_tpl->tpl_vars['content_only']->value) {?>
			<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index') {?>	
				</section>
				<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index'&&$_smarty_tpl->tpl_vars['page_name']->value!='product'&&!$_smarty_tpl->tpl_vars['hide_right_column']->value&&!empty($_smarty_tpl->tpl_vars['HOOK_RIGHT_COLUMN']->value)) {?>						
				<!-- right -->
				<aside class="col-sm-4 col-md-3 col-lg-3 content-aside">
					<div class="content-aside-inner">
					<?php echo $_smarty_tpl->tpl_vars['HOOK_RIGHT_COLUMN']->value;?>

					</div>
				</aside>
				<?php }?>	
			</div>		
		</section>	
		<?php }?>			
		<!-- Footer -->
		<?php if ($_smarty_tpl->tpl_vars['page_name']->value!='index'&&isset($_smarty_tpl->tpl_vars['HOOK_BOTSL']->value)&&trim($_smarty_tpl->tpl_vars['HOOK_BOTSL']->value)) {?>	
		<section class="botsl">
			<?php echo $_smarty_tpl->tpl_vars['HOOK_BOTSL']->value;?>
						
		</section>
		<?php }?>
		<footer>
				<?php echo $_smarty_tpl->tpl_vars['HOOK_FOOTER']->value;?>
													
		</footer>				
	</div>
	</div></div>
	<div class="back-to-top" id="back-to-top">
	  <span class="fa fa-angle-up"></span>
	</div>
	<?php }?>
	<?php if ($_smarty_tpl->tpl_vars['tools']->value&&!$_smarty_tpl->tpl_vars['content_only']->value) {?>
	<?php echo $_smarty_tpl->getSubTemplate (((string)$_smarty_tpl->tpl_vars['tpl_dir']->value)."./jmstools/theme-tools.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	<?php }?>
	<?php echo $_smarty_tpl->getSubTemplate (((string)$_smarty_tpl->tpl_vars['tpl_dir']->value)."./global.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

    <script type="text/javascript" async="async" defer="defer" data-cfasync="false" src="https://mylivechat.com/chatinline.aspx?hccid=35740905"></script>
	</body>
</html>
<?php }} ?>
