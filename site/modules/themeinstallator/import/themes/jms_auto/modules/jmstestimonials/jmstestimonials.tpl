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

<script type="text/javascript">
jQuery(function ($) {
    "use strict";
	var numbercat = {$jmsitems|escape:'html'};
	var productCarousel = $(".product-new-carousel1"),
	container = $(".container");	
	if (productCarousel.length > 0) productCarousel.each(function () {
	var items = numbercat,
	    itemsDesktop = 1,
	    itemsDesktopSmall = 1,
	    itemsTablet = 1,
	    itemsMobile = 1;
	if ($("body").hasClass("noresponsive")) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-md-8.col-lg-9").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-lg-9").length > 0) var items =1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 2, itemsMobile = 1;
	else if ($(this).closest("section.col-sm-12.col-lg-6").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-lg-6").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-sm-12.col-lg-3").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-lg-3").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	$(this).owlCarousel({
	    items: items,
	    itemsDesktop: [1199, itemsDesktop],
	    itemsDesktopSmall: [980, itemsDesktopSmall],
	    itemsTablet: [768, itemsTablet],
	    itemsTabletSmall: false,
	    itemsMobile: [480, itemsMobile],
	    navigation: false,
	    pagination: true,
	    rewindNav: true,
	    navigationText: ["", ""],
	    scrollPerPage: true,
	    slideSpeed: 500,
	    beforeInit: function rtlSwapItems(el) {
	        if ($("body").hasClass("rtl")) el.children().each(function (i, e) {
	            $(e).parent().prepend($(e))
	        })
	    },
	    afterInit: function afterInit(el) {
	        if ($("body").hasClass("rtl")) this.jumpTo(1000)
	    }
	})
	});
});	
</script>
{if $page_name=='index'}
<div class="jms_testimonials">
	<div class="container">
		<div class="slider-products-title blog-title">
			<h3 class="title_block">Our Clients</h3>
		</div>
		<div class="proverbs">
			<div class="pr_left_bottom product-new-carousel1">
				{foreach from=$Testimonials item=product name=myLoop}	
				
					<div class="item">
						<div class="testimonials-preview pr_bt" {if $show_image == 0} class="no-image"{/if}>
						{if $show_image}
						<div class="hexagon hexagon1">
							<div class="hexagon-in1">
								<div class="testimonials_img hexagon-in2">
									<a href="{$product.link|escape:'html'}" class="preview-image product_img_link">
										<img class="img-responsive" src="{$image_url|escape:'html'}resized_{$product.image|escape:'html'}" />
									</a>
								</div>
							</div>
						</div>
						{/if}
							<div class="testimonials_author" {if $show_office == 0} class="no-office"{/if}>
								{$product.author|escape:'html'}{if $show_office} - {$product.office|escape:'html'} {/if}
							</div>
							<div class="testimonials_date" {if $show_date == 0} class="no-date"{/if}>
								{if $show_date}
									({$product.posttime|escape:'html'})
								{/if}
							</div>
							<div class="testimonials_comment" >
								{$product.comment|escape:'html'}
							</div>
						</div>
					</div>
				{/foreach}	
			</div>
		</div>
	</div>
</div>
{/if}