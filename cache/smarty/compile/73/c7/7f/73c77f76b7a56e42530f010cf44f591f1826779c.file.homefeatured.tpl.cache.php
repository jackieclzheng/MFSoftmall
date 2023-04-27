<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 00:51:12
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\homefeatured\homefeatured.tpl" */ ?>
<?php /*%%SmartyHeaderCode:326945b7cebc0ead585-52553312%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '73c77f76b7a56e42530f010cf44f591f1826779c' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\homefeatured\\homefeatured.tpl',
      1 => 1441210690,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '326945b7cebc0ead585-52553312',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'products' => 0,
    'nbLi' => 0,
    'nbItemsPerLine' => 0,
    'nbLines' => 0,
    'liHeight' => 0,
    'product' => 0,
    'link' => 0,
    'productlist_op' => 0,
    'PS_CATALOG_MODE' => 0,
    'restricted_country_mode' => 0,
    'priceDisplay' => 0,
    'add_prod_display' => 0,
    'static_token' => 0,
    'comparator_max_item' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5b7cebc10c3fb1_25555535',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7cebc10c3fb1_25555535')) {function content_5b7cebc10c3fb1_25555535($_smarty_tpl) {?><?php if (!is_callable('smarty_function_math')) include 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\function.math.php';
if (!is_callable('smarty_modifier_escape')) include 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\tools\\smarty\\plugins\\modifier.escape.php';
?>
<div class="featured-section row">
<!-- MODULE Home Featured Products -->
<div class="slider-products-title">
	<h3><?php echo smartyTranslate(array('s'=>'Featured Products','mod'=>'homefeatured'),$_smarty_tpl);?>
<span><?php echo smartyTranslate(array('s'=>'','mod'=>'homefeatured'),$_smarty_tpl);?>
</h3>
	<p class="descripion"><?php echo smartyTranslate(array('s'=>'The most significant produtcs with unique selling points'),$_smarty_tpl);?>
</p>
</div>      
<div class="product-carousel">
      			<?php $_smarty_tpl->tpl_vars['liHeight'] = new Smarty_variable(250, null, 0);?>
				<?php $_smarty_tpl->tpl_vars['nbItemsPerLine'] = new Smarty_variable(4, null, 0);?>
				<?php $_smarty_tpl->tpl_vars['nbLi'] = new Smarty_variable(count($_smarty_tpl->tpl_vars['products']->value), null, 0);?>
				<?php echo smarty_function_math(array('equation'=>"nbLi/nbItemsPerLine",'nbLi'=>$_smarty_tpl->tpl_vars['nbLi']->value,'nbItemsPerLine'=>$_smarty_tpl->tpl_vars['nbItemsPerLine']->value,'assign'=>'nbLines'),$_smarty_tpl);?>

				<?php echo smarty_function_math(array('equation'=>"nbLines*liHeight",'nbLines'=>ceil($_smarty_tpl->tpl_vars['nbLines']->value),'liHeight'=>$_smarty_tpl->tpl_vars['liHeight']->value,'assign'=>'ulHeight'),$_smarty_tpl);?>

				<?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['product']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['products']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value) {
$_smarty_tpl->tpl_vars['product']->_loop = true;
?>
					<div class="item ajax_block_product animation">
						<div class="product-preview">
							<div class="preview"> 
								<a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['link'], ENT_QUOTES, 'UTF-8', true);?>
" class="preview-image product_img_link">
								<img class="img-responsive animate scale" src="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getImageLink($_smarty_tpl->tpl_vars['product']->value['link_rewrite'],$_smarty_tpl->tpl_vars['product']->value['id_image'],'home_default'), ENT_QUOTES, 'UTF-8', true);?>
" alt="" />
								<?php if ($_smarty_tpl->tpl_vars['productlist_op']->value['hoverimage']) {?>
								<div class="product-img2" data-id-product="<?php echo $_smarty_tpl->tpl_vars['product']->value['id_product'];?>
"></div>
								<?php }?>
								</a>									
								<?php if (isset($_smarty_tpl->tpl_vars['product']->value['on_sale'])&&$_smarty_tpl->tpl_vars['product']->value['on_sale']&&isset($_smarty_tpl->tpl_vars['product']->value['show_price'])&&$_smarty_tpl->tpl_vars['product']->value['show_price']&&!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?>
				                	<span class="label label-sale"><?php echo smartyTranslate(array('s'=>'Sale'),$_smarty_tpl);?>
</span>
				                <?php } elseif (isset($_smarty_tpl->tpl_vars['product']->value['new'])&&$_smarty_tpl->tpl_vars['product']->value['new']==1) {?>
				                	<span class="label label-new"><?php echo smartyTranslate(array('s'=>'New'),$_smarty_tpl);?>
</span>										
								<?php }?>
							</div>
							<div class="product-info">	
								<div class="info_top">
									<?php if (isset($_smarty_tpl->tpl_vars['product']->value['specific_prices'])&&$_smarty_tpl->tpl_vars['product']->value['specific_prices']&&isset($_smarty_tpl->tpl_vars['product']->value['specific_prices']['reduction'])&&$_smarty_tpl->tpl_vars['product']->value['specific_prices']['reduction']>0) {?>
									<?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0][0]->smartyHook(array('h'=>"displayProductPriceBlock",'product'=>$_smarty_tpl->tpl_vars['product']->value,'type'=>"old_price"),$_smarty_tpl);?>
								
									<span class="old price">
										<?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['displayWtPrice'][0][0]->displayWtPrice(array('p'=>$_smarty_tpl->tpl_vars['product']->value['price_without_reduction']),$_smarty_tpl);?>

									</span>		
									<?php }?>
									<?php if ($_smarty_tpl->tpl_vars['product']->value['show_price']&&!isset($_smarty_tpl->tpl_vars['restricted_country_mode']->value)&&!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?><span class="price new "><?php if (!$_smarty_tpl->tpl_vars['priceDisplay']->value) {?><?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['convertPrice'][0][0]->convertPrice(array('price'=>$_smarty_tpl->tpl_vars['product']->value['price']),$_smarty_tpl);?>
<?php } else { ?><?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['convertPrice'][0][0]->convertPrice(array('price'=>$_smarty_tpl->tpl_vars['product']->value['price_tax_exc']),$_smarty_tpl);?>
<?php }?></span><?php } else { ?><?php }?>
									<?php if ($_smarty_tpl->tpl_vars['productlist_op']->value['rating']) {?>
									<?php echo $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0][0]->smartyHook(array('h'=>'displayProductListReviews','product'=>$_smarty_tpl->tpl_vars['product']->value),$_smarty_tpl);?>

									<?php }?>								
								</div>
								<div class="info_center">								
									<h3 class="title"><a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['link'], ENT_QUOTES, 'UTF-8', true);?>
"><?php echo htmlspecialchars($_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_MODIFIER]['truncate'][0][0]->smarty_modifier_truncate($_smarty_tpl->tpl_vars['product']->value['name'],25,'...'), ENT_QUOTES, 'UTF-8', true);?>
</a></h3>
									<?php if ($_smarty_tpl->tpl_vars['product']->value['description_short']) {?>
										<div id="short_description_content" class="rte align_justify" itemprop="description">
											<?php echo smarty_modifier_escape($_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_MODIFIER]['truncate'][0][0]->smarty_modifier_truncate($_smarty_tpl->tpl_vars['product']->value['description_short'],50,''), '');?>

										</div>
									<?php }?>								
									<div class="compare-cart-wish">               				
										<?php if (($_smarty_tpl->tpl_vars['product']->value['id_product_attribute']==0||(isset($_smarty_tpl->tpl_vars['add_prod_display']->value)&&($_smarty_tpl->tpl_vars['add_prod_display']->value==1)))&&$_smarty_tpl->tpl_vars['product']->value['available_for_order']&&!isset($_smarty_tpl->tpl_vars['restricted_country_mode']->value)&&$_smarty_tpl->tpl_vars['product']->value['minimal_quantity']==1&&$_smarty_tpl->tpl_vars['product']->value['customizable']!=2&&!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?>
											<?php if (($_smarty_tpl->tpl_vars['product']->value['quantity']>0||$_smarty_tpl->tpl_vars['product']->value['allow_oosp'])) {?>
											<a class="ajax_add_to_cart_button product-btn cart-button" rel="ajax_id_product_<?php echo $_smarty_tpl->tpl_vars['product']->value['id_product'];?>
" href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getPageLink('cart'), ENT_QUOTES, 'UTF-8', true);?>
?qty=1&amp;id_product=<?php echo $_smarty_tpl->tpl_vars['product']->value['id_product'];?>
&amp;token=<?php echo $_smarty_tpl->tpl_vars['static_token']->value;?>
&amp;add" title="<?php echo smartyTranslate(array('s'=>'Add to cart','mod'=>'homefeatured'),$_smarty_tpl);?>
"><span><?php echo smartyTranslate(array('s'=>'Add to cart'),$_smarty_tpl);?>
</span><i class="fa fa-check"></i></a>
											<?php } else { ?>
											<a href="#" class="disable product-btn cart-button" title="<?php echo smartyTranslate(array('s'=>'Add to cart','mod'=>'homefeatured'),$_smarty_tpl);?>
"><span><?php echo smartyTranslate(array('s'=>'Add to cart'),$_smarty_tpl);?>
</span></a>
											<?php }?>																		
										 <?php }?>
										 <?php if ($_smarty_tpl->tpl_vars['productlist_op']->value['atwishlist']) {?>
										 <a class="addToWishlist product-btn" href="#" onclick="WishlistCart('wishlist_block_list', 'add', '<?php echo $_smarty_tpl->tpl_vars['product']->value['id_product'];?>
', false, 1); return false;" rel="<?php echo $_smarty_tpl->tpl_vars['product']->value->id_product;?>
" title="<?php echo smartyTranslate(array('s'=>'Add to Wishlist'),$_smarty_tpl);?>
"><i class="fa fa-heart"></i></a>
										 <?php }?>
										<?php if (isset($_smarty_tpl->tpl_vars['comparator_max_item']->value)&&$_smarty_tpl->tpl_vars['comparator_max_item']->value&&$_smarty_tpl->tpl_vars['productlist_op']->value['atcompare']) {?>						
											<a class="add_to_compare product-btn" href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['link'], ENT_QUOTES, 'UTF-8', true);?>
" data-id-product="<?php echo $_smarty_tpl->tpl_vars['product']->value['id_product'];?>
" title="<?php echo smartyTranslate(array('s'=>'Add to Compare'),$_smarty_tpl);?>
"><i class="fa fa-retweet"></i><i class="fa fa-check"></i></a>						
										<?php }?>
										<?php if ($_smarty_tpl->tpl_vars['productlist_op']->value['quickview']) {?>
										<a rel="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['link'], ENT_QUOTES, 'UTF-8', true);?>
" class="quick-view product-btn hidden-xs" title="<?php echo smartyTranslate(array('s'=>'Quick View'),$_smarty_tpl);?>
"><i class="fa fa-external-link"></i></a> 
										<?php }?>
									</div>
								</div>	
								
							</div>
						</div>
					</div>
				<?php } ?>
</div>
</div>
<!-- /MODULE Home Featured Products -->
<?php }} ?>
