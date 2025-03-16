{*
* 2007-2013 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2013 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

{if isset($products)}
<!-- Products list -->
	<div id="product_list" class="products-list products-list-in-column row">			
	{$i=0}	
	{foreach from=$products item=product name=products}						
		<div class="item ajax_block_product">
			<div class="product-preview">
				<div class="preview"> 
					<a href="{$product.link|escape:'html'}" class="preview-image product_img_link">
					<img class="img-responsive" src="{$link->getImageLink($product.link_rewrite, $product.id_image, 'home_default')|escape:'html'}" alt="" />					
					{if $productlist_op.hoverimage}
					<div class="product-img2" data-id-product="{$product.id_product}"></div>
					{/if}
					</a>	
					{if isset($product.on_sale) && $product.on_sale && isset($product.show_price) && $product.show_price && !$PS_CATALOG_MODE}
				         <span class="label label-sale">{l s='Sale'}</span>
				    {elseif isset($product.new) && $product.new == 1}
				         <span class="label label-new">{l s='New'}</span>										
					{/if} 
				</div>
				<div class="product-info">
					<div class="info_top">				
						{if $product.show_price AND !isset($restricted_country_mode) AND !$PS_CATALOG_MODE}					
							{if isset($product.specific_prices) && $product.specific_prices && isset($product.specific_prices.reduction) && $product.specific_prices.reduction > 0}
								<span class="old price">
									{displayWtPrice p=$product.price_without_reduction}
								</span>								
							{/if}
							<span class="price new">{if !$priceDisplay}{convertPrice price=$product.price}{else}{convertPrice price=$product.price_tax_exc}{/if}</span>	
						{/if}
						{if $productlist_op.rating}
						{hook h='displayProductListReviews' product=$product}
						{/if}
					</div>	
					<div class="info_center">
						<h3 class="title"><a href="{$product.link|escape:'html'}">{$product.name|truncate:25:'...'|escape:'html':'UTF-8'}</a></h3>
						{if $product.description_short}
							<div id="short_description_content" class="rte align_justify" itemprop="description">
								{$product.description_short|truncate:50:''|escape:''}
							</div>
						{/if}
						<div class="compare-cart-wish">
							{if ($product.id_product_attribute == 0 OR (isset($add_prod_display) AND ($add_prod_display == 1))) AND $product.available_for_order AND !isset($restricted_country_mode) AND $product.minimal_quantity == 1 AND $product.customizable != 2 AND !$PS_CATALOG_MODE}
								{if ($product.quantity > 0 OR $product.allow_oosp)}
									<a class="ajax_add_to_cart_button product-btn cart-button" rel="ajax_id_product_{$product.id_product}" href="{$link->getPageLink('cart')|escape:'html'}?qty=1&amp;id_product={$product.id_product}&amp;token={$static_token}&amp;add" title="{l s='Add to cart'}"><span>{l s='Add to cart'}</span><i class="fa fa-check"></i></a>							
								{else}
									<a href="#" class="disable product-btn cart-button" title="{l s='Add to cart'}"><span>{l s='Add to cart'}</span></a>
								{/if}										
							{/if}
							{if $productlist_op.atwishlist}
							<a class="addToWishlist product-btn" href="#" onclick="WishlistCart('wishlist_block_list', 'add', '{$product.id_product}', false, 1); return false;" rel="{$product->id_product}" title="{l s='Add to Wishlist'}"><i class="fa fa-heart"></i></a>
							{/if}
							{if $page_name != 'index' && $productlist_op.atcompare}	 										
								{if isset($comparator_max_item) && $comparator_max_item}						
								<a class="add_to_compare product-btn" href="{$product.link|escape:'html':'UTF-8'}" data-id-product="{$product.id_product}" title="{l s='Add to Compare'}"><i class="fa fa-retweet"></i><i class="fa fa-check"></i></a>						
								{/if}					
							{/if}
							{if $productlist_op.quickview}
							<a rel="{$product.link|escape:'html'}" class="quick-view product-btn hidden-xs" title="{l s='Quick View'}"><i class="fa fa-external-link"></i></a> 
							{/if}
									       					
						</div>
					</div>			
					<div class="list_info">
						<h3 class="title"><a href="{$product.link|escape:'html'}">{$product.name|truncate:25:'...'|escape:'html':'UTF-8'}</a></h3>
						{if $productlist_op.rating}
						{hook h='displayProductListReviews' product=$product}
						{/if}
						<!--description-->
						<div class="list_description">{$product.description_short|strip_tags:'UTF-8'|truncate:260:'...'}</div>
						<div class="list-price">
						{if $product.show_price AND !isset($restricted_country_mode) AND !$PS_CATALOG_MODE}					
							{if isset($product.specific_prices) && $product.specific_prices && isset($product.specific_prices.reduction) && $product.specific_prices.reduction > 0}
								<span class="old price">
									{displayWtPrice p=$product.price_without_reduction}
								</span>															
							{/if}
							<span class="price new">{if !$priceDisplay}{convertPrice price=$product.price}{else}{convertPrice price=$product.price_tax_exc}{/if}</span>	
						{/if}
						</div>	
						<div class="compare-cart-wish">
							{if ($product.id_product_attribute == 0 OR (isset($add_prod_display) AND ($add_prod_display == 1))) AND $product.available_for_order AND !isset($restricted_country_mode) AND $product.minimal_quantity == 1 AND $product.customizable != 2 AND !$PS_CATALOG_MODE}
								{if ($product.quantity > 0 OR $product.allow_oosp)}
									<a class="ajax_add_to_cart_button product-btn cart-button" rel="ajax_id_product_{$product.id_product}" href="{$link->getPageLink('cart')|escape:'html'}?qty=1&amp;id_product={$product.id_product}&amp;token={$static_token}&amp;add" title="{l s='Add to cart' mod='jms_newproducts'}"><i class="fa fa-check"></i>
									<span>{l s='Add to cart'}</span>
									</a>
								{else}
									<a href="#" class="disable product-btn cart-button" title="{l s='Add to cart' mod='jms_newproducts'}"><span>{l s='Add to cart'}</span></a>
								{/if}																		
							{/if}
							{if $productlist_op.atwishlist}
							<a class="addToWishlist product-btn" href="#" onclick="WishlistCart('wishlist_block_list', 'add', '{$product.id_product}', false, 1); return false;" rel="{$product->id_product}" title="{l s='Add to Wishlist'}"><i class="fa fa-heart"></i></a>
							{/if}
							{if isset($comparator_max_item) && $comparator_max_item && $productlist_op.atcompare}						
								<a class="add_to_compare product-btn" href="{$product.link|escape:'html':'UTF-8'}" data-id-product="{$product.id_product}" title="{l s='Add to Compare'}"><i class="fa fa-retweet"></i></a>						
							{/if}
							{if $productlist_op.quickview}
							<a rel="{$product.link|escape:'html'}" class="quick-view product-btn hidden-xs" title="{l s='Quick View'}"><i class="fa fa-external-link"></i></a>
							{/if}
							</div>
					</div>		
					
              	</div>											 
			</div>
		</div>		
		{$i=$i+1}
	{/foreach}
	</div>
	<!-- /Products list -->	
{/if}
