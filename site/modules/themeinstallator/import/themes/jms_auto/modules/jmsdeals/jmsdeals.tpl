{*
* 2007-2014 PrestaShop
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
*  @copyright  2007-2014 PrestaShop SA
*  @version  Release: $Revision$
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}
{if isset($products) AND $products}
<script type="text/javascript">
jQuery(function ($) {
    "use strict"; 
	 $(".products-widget").jcarousel({
            vertical: true,
			items: 'ul.slides li',
            scroll: 1,
            buttonNextHTML: '<a></a>',
            buttonPrevHTML: '<a></a>'
	   });
});
</script>
{/if}
<div class="deal_home col-lg-6 col-md-6 col-sm-12">
<h3>{l s='Products'}</h3>
<div class="products-widget jcarousel-skin-previews vertical">
			{if isset($products) AND $products}
			<ul class="slides">
				{foreach from=$products item=product key=k name=jmsdeals}	
				<li>
					<div class="item ajax_block_product animation">
						<div class="product-preview">
							<div class="preview"> 
								<a href="{$product.link|escape:'html'}" class="preview-image product_img_link"><img class="animate scale img-responsive" src="{$link->getImageLink($product.link_rewrite, $product.id_image, 'home_default')|escape:'html'}" alt="" /></a>
								<div class="countdown" id="countdown-{$deals[$k].id_deal|escape:'html'}">{$deals[$k].expire_time|escape:'html'}
								</div>	
							</div>
							<div class="product-info">			
								<div class="price-product-home">
									{if isset($product.specific_prices) && $product.specific_prices && isset($product.specific_prices.reduction) && $product.specific_prices.reduction > 0}
									{hook h="displayProductPriceBlock" product=$product type="old_price"}								
									<span class="old price">
										{displayWtPrice p=$product.price_without_reduction}
									</span>		
									{/if}
									{if $product.show_price AND !isset($restricted_country_mode) AND !$PS_CATALOG_MODE}<span class="price new ">{if !$priceDisplay}{convertPrice price=$product.price}{else}{convertPrice price=$product.price_tax_exc}{/if}</span>{else}{/if}	
								</div>	
								<div class="deal_left">
									<h3 class="title"><a href="{$product.link|escape:'html'}">{$product.name|truncate:25:'...'|escape:'html':'UTF-8'}</a></h3>
									{if isset($product.features)}
										<div class="features">
											{foreach from=$product.features item=feature}
												<div class="feature_content">{$feature.name}: <span>{$feature.value}</span></div>
											{/foreach}
										</div>
									{/if}
								</div>
								<div class="compare-cart-wish">
								{if ($product.id_product_attribute == 0 OR (isset($add_prod_display) AND ($add_prod_display == 1))) AND $product.available_for_order AND !isset($restricted_country_mode) AND $product.minimal_quantity == 1 AND $product.customizable != 2 AND !$PS_CATALOG_MODE}
									{if ($product.quantity > 0 OR $product.allow_oosp)}
									<a class="ajax_add_to_cart_button product-btn cart-button button_deal" rel="ajax_id_product_{$product.id_product}" href="{$link->getPageLink('cart')|escape:'html'}?qty=1&amp;id_product={$product.id_product}&amp;token={$static_token}&amp;add" title="{l s='Add to cart' mod='jmsdeals'}">
										<span>{l s='Add to cart' mod='jmsdeals'}</span><i class="fa fa-check"></i>
									</a>
									{else}
									<a href="#" class="disable product-btn cart-button" title="{l s='Add to cart' mod='jmsdeals'}">
										<span>{l s='Add to cart' mod='jmsdeals'}</span>
									</a>
									{/if}													
								{/if}
								<br/>
								<a href="{$product.link|escape:'html'}" class="button_deal product-btn">
								<span>{l s='More Details'}</span>
								</a>
								</div>	
							</div>
						</div>
					</div>
					</li>
				{/foreach}
			</ul>
			{else}
				<p class="no-deal">{l s='No deal product' mod='jmsdeals'}</p>
			{/if}
</div>
</div>