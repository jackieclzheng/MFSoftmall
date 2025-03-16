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
<section class="jms-blog container">	
	<div class="slider-products-title blog-title">
		<h3 class="title_block">{l s='Latest blogs' mod='jmsblog'}</h3>
		<p class="descripion">{l s='Pellentesque cursus, tortor eget vehicula tristique, risus diam ultrices ante, semper dignissim lectus.'}</p>
	</div>
	<div class="row blog_posts">	
		{foreach from=$items item=item}			
			<div class="col-xs-12 col-sm-4 col-md-4 col-cmd-12 blog-item">
				{if $show_image}			
					<a class="preview-image" href="{$root_url}/index.php?fc=module&module=jmsblog&controller=item&item_id={$item.id_item}">
						<img class="img-responsive" src="{$image_baseurl}sthumb_{$item.image}" />
					</a>			
				{/if}				
				<h3 class="title">
					<a href="{$root_url}/index.php?fc=module&module=jmsblog&controller=item&item_id={$item.id_item}">
						{$item.title}
					</a>
				</h3>			
				<div class="add-info">					
					{if $show_date}<span class="date"><i class="fa fa-clock-o"></i>{$item.created|date_format:"%B %e, %Y"}</span>{/if}  					
					{if $show_view}<span class="view"><i class="fa fa-eye"></i>{$item.views} {l s='views' mod='jmsblog'}</span>{/if}					
				</div>			
				{if $show_desc}
				<div class="intro-text">{$item.introtext|strip_tags|truncate:90:'...'}</div>
				{/if}
				{if $show_readmore}
				<a class="readmore" href="{$root_url}/index.php?fc=module&module=jmsblog&controller=item&item_id={$item.id_item}">{l s='Read more' mod='jmsblog'} ...</a>
				{/if}
			</div>		
		{/foreach}
	</div>
</section>
