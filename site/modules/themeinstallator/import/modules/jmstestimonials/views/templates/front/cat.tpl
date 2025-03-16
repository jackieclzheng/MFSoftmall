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
		<h2>{$cat.title|escape:'html'}</h2>
		<div id="items">
			{foreach from=$items item=image}
			 <div class="jms_cat_wp">
			 	<dir class="jms_cat_img">
			 		<a href="index.php?fc=module&module=jmsblog&controller=item&item_id={$image.id_item|escape:'html'}"><img src="{$image_baseurl|escape:'html'}sthumb_{$image.image|escape:'html'}" alt="{$image.title|escape:'html'}" class="img-thumbnail" /></a>			 		
			 	</dir>
			 	<dir class="jms_cat_info">
			 		<h3><a href="index.php?fc=module&module=jmsblog&controller=item&item_id={$image.id_item|escape:'html'}">{$image.title|escape:'html'}</a></h3>
			 		<div class="item-info">
						<span class="item-info-span">{l s='Created' mod=jmstestimonials'} : {$image.created|date_format:"%A, %B %e, %Y"}</span> - 
						<span class="item-info-span">{l s='Views' mod=jmstestimonials'} : {$image.views|escape:'html'}</span>
					</div>
			 		<div class="jms_cat_desc">{$image.introtext|escape:'html'}</div>
			 		<a class="readmore" href="index.php?fc=module&module=jmsblog&controller=item&item_id={$image.id_item|escape:'html'}">{l s='Read more' mod=jmstestimonials'} ...</a>
			 	</dir>
			 </div>
			{/foreach}
		</div>
	</div>


