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
<div id="itemsContent">
	<h2>{$cat.title}</h2>
	<div id="items" class="row blog_posts">
		{foreach from=$items item=image}
		<div class="col-xs-12 col-sm-4 col-md-4 col-cmd-12 blog-item-wrap"> 
			<div class="blog-item">
				<a class="preview-image" href="index.php?fc=module&module=jmsblog&controller=item&item_id={$image.id_item}"><img class="img-responsive" src="{$image_baseurl}sthumb_{$image.image}" alt="{$image.title}" class="img-thumbnail" /></a>			 		
				<h3 class="title"><a href="index.php?fc=module&module=jmsblog&controller=item&item_id={$image.id_item}">{$image.title}</a></h3>
				<div class="add-info">											
					<span class="date"><i class="fa fa-clock-o"></i>{$image.created|date_format:"%B %e, %Y"}</span>
					<span class="view"><i class="fa fa-eye"></i>{$image.views} {l s='Views' mod='jmsblog'}</span>
				</div>
				<div class="intro-text">{$image.introtext|strip_tags|truncate:90:'...'}</div>
				<a class="readmore" href="index.php?fc=module&module=jmsblog&controller=item&item_id={$image.id_item}">{l s='Read more' mod='jmsblog'}</a>
			</div>	
		</div>	
		{/foreach}
	</div>
</div>


