<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:18:48
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\productscategory\productscategory.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20631596ec18850bc33-56039990%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f6e7e3003c92f4a4ce18955c7913b71f32573ecd' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\productscategory\\productscategory.tpl',
      1 => 1441339512,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20631596ec18850bc33-56039990',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'categoryProducts' => 0,
    'categoryProduct' => 0,
    'link' => 0,
    'PS_CATALOG_MODE' => 0,
    'restricted_country_mode' => 0,
    'priceDisplay' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ec1885c4134_62156369',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ec1885c4134_62156369')) {function content_596ec1885c4134_62156369($_smarty_tpl) {?>

<?php if (isset($_smarty_tpl->tpl_vars['categoryProducts']->value)&&count($_smarty_tpl->tpl_vars['categoryProducts']->value)>0&&$_smarty_tpl->tpl_vars['categoryProducts']->value!==false) {?>
<section class="slider-products content-box">	
	<div class="slider-products-title">
		<h3 class="title_block">
			<?php echo smartyTranslate(array('s'=>'Related Products.','mod'=>'productscategory'),$_smarty_tpl);?>

		</h3>
		<p class="descripion"><?php echo smartyTranslate(array('s'=>'The related or similar products you may be intereted in.'),$_smarty_tpl);?>
</p>
	</div>
	<div class="row">
		<div class="product-carousel2 productscategory">		
			<?php  $_smarty_tpl->tpl_vars['categoryProduct'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['categoryProduct']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['categoryProducts']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['categoryProduct']->key => $_smarty_tpl->tpl_vars['categoryProduct']->value) {
$_smarty_tpl->tpl_vars['categoryProduct']->_loop = true;
?>
			<div class="ajax_block_product">
				<div class="product-preview">
					<div class="preview"> 
						<a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getProductLink($_smarty_tpl->tpl_vars['categoryProduct']->value['id_product'],$_smarty_tpl->tpl_vars['categoryProduct']->value['link_rewrite'],$_smarty_tpl->tpl_vars['categoryProduct']->value['category'],$_smarty_tpl->tpl_vars['categoryProduct']->value['ean13']);?>
" class="preview-image product_img_link">
							<img class="img-responsive" src="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getImageLink($_smarty_tpl->tpl_vars['categoryProduct']->value['link_rewrite'],$_smarty_tpl->tpl_vars['categoryProduct']->value['id_image'],'home_default'), ENT_QUOTES, 'UTF-8', true);?>
" alt="">
						</a>
						<?php if (isset($_smarty_tpl->tpl_vars['categoryProduct']->value['on_sale'])&&$_smarty_tpl->tpl_vars['categoryProduct']->value['on_sale']&&isset($_smarty_tpl->tpl_vars['categoryProduct']->value['show_price'])&&$_smarty_tpl->tpl_vars['categoryProduct']->value['show_price']&&!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?>
						    <span class="label label-sale"><?php echo smartyTranslate(array('s'=>'Sale'),$_smarty_tpl);?>
</span>
						<?php } elseif (isset($_smarty_tpl->tpl_vars['categoryProduct']->value['new'])&&$_smarty_tpl->tpl_vars['categoryProduct']->value['new']==1) {?>
						    <span class="label label-new"><?php echo smartyTranslate(array('s'=>'New'),$_smarty_tpl);?>
</span>										
						<?php }?>						 
					</div>
					<div class="product-info">
						<div class="info_top">
							<?php if ($_smarty_tpl->tpl_vars['categoryProduct']->value['show_price']&&!isset($_smarty_tpl->tpl_vars['restricted_country_mode']->value)&&!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?>					
							<?php if (isset($_smarty_tpl->tpl_vars['categoryProduct']->value['specific_prices'])&&$_smarty_tpl->tpl_vars['categoryProduct']->value['specific_prices']&&isset($_smarty_tpl->tpl_vars['categoryProduct']->value['specific_prices']['reduction'])&&$_smarty_tpl->tpl_vars['categoryProduct']->value['specific_prices']['reduction']>0) {?>
								<span class="old price">
									<?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['displayWtPrice'][0][0]->displayWtPrice(array('p'=>$_smarty_tpl->tpl_vars['categoryProduct']->value['price_without_reduction']),$_smarty_tpl);?>

								</span>							
							<?php }?>
							<span class="price new"><?php if (!$_smarty_tpl->tpl_vars['priceDisplay']->value) {?><?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['convertPrice'][0][0]->convertPrice(array('price'=>$_smarty_tpl->tpl_vars['categoryProduct']->value['price']),$_smarty_tpl);?>
<?php } else { ?><?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['convertPrice'][0][0]->convertPrice(array('price'=>$_smarty_tpl->tpl_vars['categoryProduct']->value['price_tax_exc']),$_smarty_tpl);?>
<?php }?></span>	
							<?php }?>	
						</div>	
						<div class="info_center">	
							<h3 class="title">
								<a href="<?php echo $_smarty_tpl->tpl_vars['link']->value->getProductLink($_smarty_tpl->tpl_vars['categoryProduct']->value['id_product'],$_smarty_tpl->tpl_vars['categoryProduct']->value['link_rewrite'],$_smarty_tpl->tpl_vars['categoryProduct']->value['category'],$_smarty_tpl->tpl_vars['categoryProduct']->value['ean13']);?>
"><?php echo htmlspecialchars($_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_MODIFIER]['truncate'][0][0]->smarty_modifier_truncate($_smarty_tpl->tpl_vars['categoryProduct']->value['name'],20,'...'), ENT_QUOTES, 'UTF-8', true);?>
</a>						
							</h3>							
						</div>		
					</div>
				</div>				
			</div>
			<?php } ?>
		</div>
	</div>	
</section>
<?php }?>
<?php }} ?>
