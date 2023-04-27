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
<script type="text/javascript">
jQuery(function ($) {
    "use strict"; 
	 $(".blogs-widget").jcarousel({
            vertical: true,
			items: 'ul.slides li',
            scroll: 3,
            auto: 0,
            buttonNextHTML: '<a></a>',
            buttonPrevHTML: '<a></a>'
	   });
});
</script>
<div class="jms-blog">	
	<h4 class="title_block">{$title|escape:'html'}</h4>
	<div class="blogs-widget jcarousel-skin-previews vertical">
	<ul class="blogs">
		{foreach from=$items item=item}	
		<li {if $show_image == 0}class="no-image"{/if}>
			<div class="blog-item">
			{if $show_image}			
				<a class="preview-image" href="{$root_url|escape:'html'}/index.php?fc=module&module=jmsblog&controller=item&item_id={$item.id_item|escape:'html'}">
					<img class="img-responsive" src="{$image_baseurl|escape:'html'}sthumb_{$item.image|escape:'html'}" />
				</a>			
			{/if}
				<h3 class="item-title">
					<a href="{$root_url|escape:'html'}/index.php?fc=module&module=jmsblog&controller=item&item_id={$item.id_item|escape:'html'}">
						{$item.title|escape:'html'}
					</a>
				</h3>			
				<div class="add-info">
					{if $show_cat}
					<a href="{$root_url}/index.php?fc=module&module=jmsblog&controller=cat&item_id={$item.cat_id}">{$item.cat_title|escape:'html'}</a>
					{/if}
					{if $show_date || $show_view }
					<span>{if $show_view}{$item.created|escape:'html'}{/if} {if $show_date && $show_view } - {/if}{if $show_view}{$item.views|escape:'html'} views{/if}</span>
					{/if} 					
				</div>
				{if $show_desc}
				<div class="intro-text">{$item.introtext|strip_tags|truncate:90:'...'}</div>
				{/if}
				{if $show_readmore}
				<a class="read-more" href="{$root_url}/index.php?fc=module&module=jmsblog&controller=item&item_id={$item.id_item|escape:'html'}">Readmore</a>
				{/if}
			</div>
		</li>
		{/foreach}
	</ul>
</div>
