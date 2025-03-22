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
	<h2>{$item.title}</h2>			
	<div class="blog-img"><img class="img-responsive" src="{$image_baseurl}{$item.image}" /></div>
	<div id="item-fulltext">			
		<ul class="item-info">
			<li><i class="fa fa-file"></i><a class="cat-link" href="index.php?fc=module&module=jmsblog&controller=cat&cat_id={$cat.cat_id}">{l s='Category' mod='jmsblog'} : {$cat.title}</a></li>
			<li><i class="fa fa-clock-o"></i> <span class="item-info-span">{l s='Posted on' mod='jmsblog'} {$item.created|date_format:"%B %e, %Y"}</span></li>
			<li><i class="fa fa-eye"></i><span class="item-info-span"> {$item.views} {l s='Views' mod='jmsblog'}</span></li>
		</ul>
		{$item.fulltext}		
	</div>
</div>


