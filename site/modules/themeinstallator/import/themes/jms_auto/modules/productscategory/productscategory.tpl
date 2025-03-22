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
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

{if isset($categoryProducts) && count($categoryProducts) > 0 && $categoryProducts !== false}
<section class="slider-products content-box">	
	<div class="slider-products-title">
		<h3 class="title_block">
			{l s='Similar Vehicles' mod='productscategory'}
		</h3>
		<p class="descripion">{l s='Pellentesque cursus, tortor eget vehicula tristique, risus diam ultrices ante, semper dignissim lectus.'}</p>
	</div>
	<div class="row">
		<div class="product-carousel2 productscategory">		
			{foreach from=$categoryProducts item='categoryProduct' name=categoryProduct}
			<div class="ajax_block_product">
				<div class="product-preview">
					<div class="preview"> 
						<a href="{$link->getProductLink($categoryProduct.id_product, $categoryProduct.link_rewrite, $categoryProduct.category, $categoryProduct.ean13)}" class="preview-image product_img_link">
							<img class="img-responsive" src="{$link->getImageLink($categoryProduct.link_rewrite, $categoryProduct.id_image, 'home_default')|escape:'html'}" alt="">
						</a>
						{if isset($categoryProduct.on_sale) && $categoryProduct.on_sale && isset($categoryProduct.show_price) && $categoryProduct.show_price && !$PS_CATALOG_MODE}
						    <span class="label label-sale">{l s='Sale'}</span>
						{elseif isset($categoryProduct.new) && $categoryProduct.new == 1}
						    <span class="label label-new">{l s='New'}</span>										
						{/if}						 
					</div>
					<div class="product-info">
						<div class="info_top">
							{if $categoryProduct.show_price AND !isset($restricted_country_mode) AND !$PS_CATALOG_MODE}					
							{if isset($categoryProduct.specific_prices) && $categoryProduct.specific_prices && isset($categoryProduct.specific_prices.reduction) && $categoryProduct.specific_prices.reduction > 0}
								<span class="old price">
									{displayWtPrice p=$categoryProduct.price_without_reduction}
								</span>							
							{/if}
							<span class="price new">{if !$priceDisplay}{convertPrice price=$categoryProduct.price}{else}{convertPrice price=$categoryProduct.price_tax_exc}{/if}</span>	
							{/if}	
						</div>	
						<div class="info_center">	
							<h3 class="title">
								<a href="{$link->getProductLink($categoryProduct.id_product, $categoryProduct.link_rewrite, $categoryProduct.category, $categoryProduct.ean13)}">{$categoryProduct.name|truncate:20:'...'|escape:'html':'UTF-8'}</a>						
							</h3>							
						</div>		
					</div>
				</div>				
			</div>
			{/foreach}
		</div>
	</div>	
</section>
{/if}
