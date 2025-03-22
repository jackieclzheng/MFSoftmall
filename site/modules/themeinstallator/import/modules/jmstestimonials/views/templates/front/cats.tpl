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

<div class="panel">	
	<div id="itemsContent">
		<div id="items">
			{foreach from=$cats item=image}
			 <div class="jms_cat_wp">
			 	<dir class="jms_cat_img">
			 		<a href="index.php?fc=module&module=jmstestimonials&controller=cat&cat_id={$image.cat_id|escape:'html'}"><img src="{$image_baseurl|escape:'html'}thumb_{$image.image|escape:'html'}" alt="{$image.title|escape:'html'}" class="img-thumbnail" /></a>			 		
			 	</dir>
			 	<dir class="jms_cat_info">
			 		<h3><a href="index.php?fc=module&module=jmstestimonials&controller=cat&cat_id={$image.cat_id}">{$image.title|escape:'html'}</a></h3>
			 		<div class="jms_cat_desc">{$image.description|escape:'html'}</div>
			 		<a class="readmore" href="index.php?fc=module&module=jmstestimonials&controller=cat&cat_id={$image.cat_id|escape:'html'}">Readmore</a>
			 	</dir>
			 </div>
			{/foreach}
		</div>
	</div>
</div>

