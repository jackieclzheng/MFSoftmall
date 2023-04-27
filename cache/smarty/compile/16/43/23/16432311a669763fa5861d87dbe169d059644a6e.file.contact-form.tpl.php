<?php /* Smarty version Smarty-3.1.19, created on 2018-08-23 17:42:01
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\contact-form.tpl" */ ?>
<?php /*%%SmartyHeaderCode:232175b7f2a298cf058-60082355%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '16432311a669763fa5861d87dbe169d059644a6e' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\contact-form.tpl',
      1 => 1440052728,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '232175b7f2a298cf058-60082355',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'confirmation' => 0,
    'base_dir' => 0,
    'alreadySent' => 0,
    'request_uri' => 0,
    'customerThread' => 0,
    'contacts' => 0,
    'contact' => 0,
    'email' => 0,
    'PS_CATALOG_MODE' => 0,
    'isLogged' => 0,
    'orderList' => 0,
    'order' => 0,
    'orderedProductList' => 0,
    'id_order' => 0,
    'products' => 0,
    'product' => 0,
    'fileupload' => 0,
    'message' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5b7f2a29a86805_53901170',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7f2a29a86805_53901170')) {function content_5b7f2a29a86805_53901170($_smarty_tpl) {?>

<?php $_smarty_tpl->_capture_stack[0][] = array('path', null, null); ob_start(); ?><?php echo smartyTranslate(array('s'=>'Contact'),$_smarty_tpl);?>
<?php list($_capture_buffer, $_capture_assign, $_capture_append) = array_pop($_smarty_tpl->_capture_stack[0]);
if (!empty($_capture_buffer)) {
 if (isset($_capture_assign)) $_smarty_tpl->assign($_capture_assign, ob_get_contents());
 if (isset( $_capture_append)) $_smarty_tpl->append( $_capture_append, ob_get_contents());
 Smarty::$_smarty_vars['capture'][$_capture_buffer]=ob_get_clean();
} else $_smarty_tpl->capture_error();?>
<div class="col-lg-6 col-md-6 col-sm-6 our_contact">
	<h3 class="page-subheading"><?php echo smartyTranslate(array('s'=>'Our Location Information'),$_smarty_tpl);?>
</h3>
	<div class="contacts-form">
		<img src="http://www.minteche.com/themes/jms_auto/img/demo/contact.jpg" alt=""/>
		<div class="contact_content">
			<ul>
				<li class="fa fa-map-marker"><p>North Fute Road, Shanghai Free Trade Zone, China</p></li>
				<li class="fa fa-phone">
				  <p>+86.183 2111 6956</p></li>
				<li class="fa fa-fax">
				  <p>+86.21 5198 7020</p></li>
				<li class="fa fa-envelope"><p>sales@minteche.com</p></li>
			</ul>
		</div>
	</div>
</div>
<div class="col-lg-6 col-md-6 col-sm-6 our_contact">
	<div class="form-group">
		<h3 class="page-subheading"><?php echo smartyTranslate(array('s'=>'Send a message'),$_smarty_tpl);?>
</h3>
	</div>
	<?php if (isset($_smarty_tpl->tpl_vars['confirmation']->value)) {?>
		<p><?php echo smartyTranslate(array('s'=>'Your message has been successfully sent to our team.'),$_smarty_tpl);?>
</p>
		<ul class="footer_links">
			<li><a href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
"><span class="fa fa-home"></span></a><a href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
"><?php echo smartyTranslate(array('s'=>'Home'),$_smarty_tpl);?>
</a></li>
		</ul>
	<?php } elseif (isset($_smarty_tpl->tpl_vars['alreadySent']->value)) {?>
		<p><?php echo smartyTranslate(array('s'=>'Your message has already been sent.'),$_smarty_tpl);?>
</p>
		<ul class="footer_links">
			<li><a href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
"><span class="fa fa-home"></span></a><a href="<?php echo $_smarty_tpl->tpl_vars['base_dir']->value;?>
"><?php echo smartyTranslate(array('s'=>'Home'),$_smarty_tpl);?>
</a></li>
		</ul>
	<?php } else { ?>	
		<?php echo $_smarty_tpl->getSubTemplate (((string)$_smarty_tpl->tpl_vars['tpl_dir']->value)."./errors.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

		<form action="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['request_uri']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" method="post" class="std form-horizontal" enctype="multipart/form-data">
			<div class="contacts-form">			
				<div class="wrap-paper">
					<div class="paper">
							
						<div class="select form-group">
							<label for="id_contact" class="control-label"><?php echo smartyTranslate(array('s'=>'Subject Heading'),$_smarty_tpl);?>
</label>
						<?php if (isset($_smarty_tpl->tpl_vars['customerThread']->value['id_contact'])) {?>
							<div class="">
							<?php  $_smarty_tpl->tpl_vars['contact'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['contact']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['contacts']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['contact']->key => $_smarty_tpl->tpl_vars['contact']->value) {
$_smarty_tpl->tpl_vars['contact']->_loop = true;
?>
								<?php if ($_smarty_tpl->tpl_vars['contact']->value['id_contact']==$_smarty_tpl->tpl_vars['customerThread']->value['id_contact']) {?>
									<input type="text" id="contact_name" name="contact_name" class="form-control" value="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['contact']->value['name'], ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" readonly />
									<input type="hidden" name="id_contact" value="<?php echo $_smarty_tpl->tpl_vars['contact']->value['id_contact'];?>
" />
								<?php }?>
							<?php } ?>
							</div>
						</div>
						<?php } else { ?>
							<div class="">
								<select id="id_contact" name="id_contact" class="form-control" onchange="showElemFromSelect('id_contact', 'desc_contact')">
									<option value="0"><?php echo smartyTranslate(array('s'=>'-- Choose --'),$_smarty_tpl);?>
</option>
								<?php  $_smarty_tpl->tpl_vars['contact'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['contact']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['contacts']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['contact']->key => $_smarty_tpl->tpl_vars['contact']->value) {
$_smarty_tpl->tpl_vars['contact']->_loop = true;
?>
									<option value="<?php echo intval($_smarty_tpl->tpl_vars['contact']->value['id_contact']);?>
" <?php if (isset($_POST['id_contact'])&&$_POST['id_contact']==$_smarty_tpl->tpl_vars['contact']->value['id_contact']) {?>selected="selected"<?php }?>><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['contact']->value['name'], ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</option>
								<?php } ?>
								</select>
							</div>	
						</div>			
							<?php  $_smarty_tpl->tpl_vars['contact'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['contact']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['contacts']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['contact']->key => $_smarty_tpl->tpl_vars['contact']->value) {
$_smarty_tpl->tpl_vars['contact']->_loop = true;
?>
								<p id="desc_contact<?php echo intval($_smarty_tpl->tpl_vars['contact']->value['id_contact']);?>
" class="desc_contact col-sm-offset-4 col-sm-8" style="display:none;">
									<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['contact']->value['description'], ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>

								</p>
							<?php } ?>
						<?php }?>
					
						<div class="text form-group">
							<label for="email" class="control-label"><?php echo smartyTranslate(array('s'=>'Email address'),$_smarty_tpl);?>
</label>
							<div>
							<?php if (isset($_smarty_tpl->tpl_vars['customerThread']->value['email'])) {?>
								<input type="text" id="email" class="form-control" name="from" value="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['customerThread']->value['email'], ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" readonly />
							<?php } else { ?>
								<input type="text" id="email" class="form-control" name="from" value="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['email']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" />
							<?php }?>
							</div>
						</div>
					<?php if (!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?>
						<?php if ((!isset($_smarty_tpl->tpl_vars['customerThread']->value['id_order'])||$_smarty_tpl->tpl_vars['customerThread']->value['id_order']>0)) {?>
						<div class="text select form-group">
							<label for="id_order" class="control-label"><?php echo smartyTranslate(array('s'=>'Order reference'),$_smarty_tpl);?>
</label>
							<div>
								<?php if (!isset($_smarty_tpl->tpl_vars['customerThread']->value['id_order'])&&isset($_smarty_tpl->tpl_vars['isLogged']->value)&&$_smarty_tpl->tpl_vars['isLogged']->value==1) {?>
									<select name="id_order" class="form-control">
										<option value="0"><?php echo smartyTranslate(array('s'=>'-- Choose --'),$_smarty_tpl);?>
</option>
										<?php  $_smarty_tpl->tpl_vars['order'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['order']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['orderList']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['order']->key => $_smarty_tpl->tpl_vars['order']->value) {
$_smarty_tpl->tpl_vars['order']->_loop = true;
?>
											<option value="<?php echo intval($_smarty_tpl->tpl_vars['order']->value['value']);?>
" <?php if (intval($_smarty_tpl->tpl_vars['order']->value['selected'])) {?>selected="selected"<?php }?>><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['order']->value['label'], ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</option>
										<?php } ?>
									</select>
								<?php } elseif (!isset($_smarty_tpl->tpl_vars['customerThread']->value['id_order'])&&!isset($_smarty_tpl->tpl_vars['isLogged']->value)) {?>
									<input type="text" name="id_order" class="form-control" id="id_order" value="<?php if (isset($_smarty_tpl->tpl_vars['customerThread']->value['id_order'])&&$_smarty_tpl->tpl_vars['customerThread']->value['id_order']>0) {?><?php echo intval($_smarty_tpl->tpl_vars['customerThread']->value['id_order']);?>
<?php } else { ?><?php if (isset($_POST['id_order'])) {?><?php echo intval($_POST['id_order']);?>
<?php }?><?php }?>" />
								<?php } elseif ($_smarty_tpl->tpl_vars['customerThread']->value['id_order']>0) {?>
									<input type="text" name="id_order" class="form-control" id="id_order" value="<?php echo intval($_smarty_tpl->tpl_vars['customerThread']->value['id_order']);?>
" readonly />
								<?php }?>
							</div>	
						</div>
						<?php }?>
						<?php if (isset($_smarty_tpl->tpl_vars['isLogged']->value)&&$_smarty_tpl->tpl_vars['isLogged']->value) {?>
						<div class="text select form-group">
						<label for="id_product" class="control-label"><?php echo smartyTranslate(array('s'=>'Product'),$_smarty_tpl);?>
</label>
							<div>
							<?php if (!isset($_smarty_tpl->tpl_vars['customerThread']->value['id_product'])) {?>
							<?php  $_smarty_tpl->tpl_vars['products'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['products']->_loop = false;
 $_smarty_tpl->tpl_vars['id_order'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['orderedProductList']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['products']->index=-1;
foreach ($_from as $_smarty_tpl->tpl_vars['products']->key => $_smarty_tpl->tpl_vars['products']->value) {
$_smarty_tpl->tpl_vars['products']->_loop = true;
 $_smarty_tpl->tpl_vars['id_order']->value = $_smarty_tpl->tpl_vars['products']->key;
 $_smarty_tpl->tpl_vars['products']->index++;
 $_smarty_tpl->tpl_vars['products']->first = $_smarty_tpl->tpl_vars['products']->index === 0;
 $_smarty_tpl->tpl_vars['smarty']->value['foreach']['products']['first'] = $_smarty_tpl->tpl_vars['products']->first;
?>
								<select name="id_product" id="<?php echo $_smarty_tpl->tpl_vars['id_order']->value;?>
_order_products" class="product_select form-control" style="width:300px;<?php if (!$_smarty_tpl->getVariable('smarty')->value['foreach']['products']['first']) {?> display:none; <?php }?>" <?php if (!$_smarty_tpl->getVariable('smarty')->value['foreach']['products']['first']) {?>disabled="disabled" <?php }?>>
									<option value="0"><?php echo smartyTranslate(array('s'=>'-- Choose --'),$_smarty_tpl);?>
</option>
									<?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['product']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['products']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value) {
$_smarty_tpl->tpl_vars['product']->_loop = true;
?>
										<option value="<?php echo intval($_smarty_tpl->tpl_vars['product']->value['value']);?>
"><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['label'], ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</option>
									<?php } ?>
								</select>
							<?php } ?>
							<?php } elseif ($_smarty_tpl->tpl_vars['customerThread']->value['id_product']>0) {?>
								<input type="text" name="id_product" id="id_product" class="form-control" value="<?php echo intval($_smarty_tpl->tpl_vars['customerThread']->value['id_product']);?>
" readonly />
							<?php }?>
							</div>
						</div>
						<?php }?>
					<?php }?>
					<?php if ($_smarty_tpl->tpl_vars['fileupload']->value==1) {?>
						<div class="text form-group">
							<label for="fileUpload" class="control-label"><?php echo smartyTranslate(array('s'=>'Attach File'),$_smarty_tpl);?>
</label>
							<div>
								<input type="hidden" name="MAX_FILE_SIZE" value="2000000" />
								<div class="form-control fileupload">
									<input type="file" name="fileUpload" id="fileUpload" />
								</div>
							</div>
						</div>	
					<?php }?>
					<div class="textarea form-group">
						<label for="message" class="control-label"><?php echo smartyTranslate(array('s'=>'Message'),$_smarty_tpl);?>
</label>
						<div>
							<textarea id="message" name="message" class="form-control" rows="2" cols="10"><?php if (isset($_smarty_tpl->tpl_vars['message']->value)) {?><?php echo stripslashes(mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['message']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8'));?>
<?php }?></textarea>
						 </div>	
					</div>
					<div class="submit form-group">
						<div>
							<input type="submit" name="submitMessage" id="submitMessage" value="<?php echo smartyTranslate(array('s'=>'Send'),$_smarty_tpl);?>
" class="btn btn-default btn-mega" />
						</div>	
					</div>
				</div>		
			</div>	
		</div>
		
	</form>
	<?php }?>
</div>
<?php }} ?>
