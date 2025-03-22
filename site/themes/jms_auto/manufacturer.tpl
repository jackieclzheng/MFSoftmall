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

{include file="$tpl_dir./breadcrumb.tpl"}
{include file="$tpl_dir./errors.tpl"}

{if !isset($errors) OR !sizeof($errors)}
<h1 class="page-heading">{l s='List of products by manufacturer'}&nbsp;{$manufacturer->name|escape:'htmlall':'UTF-8'}</h1>
{if !empty($manufacturer->description) || !empty($manufacturer->short_description)}
<div class="description_box block">
	{if !empty($manufacturer->short_description)}
		<p>{$manufacturer->short_description}</p>
		<p class="hide_desc">{$manufacturer->description}</p>
		<a href="#" class="lnk_more" onclick="$(this).prev().slideDown('slow'); $(this).hide(); return false;">{l s='More'}</a>
	{else}
		<p>{$manufacturer->description}</p>
	{/if}
</div>
{/if}
{if $products}
<div class="filters-panel">
	<div class="row">
				<div class="col-md-4 col-lg-4 hidden-sm hidden-xs view-mode">
					<label>{l s='View as'}:</label>&nbsp; <a class="view-grid" href="#"><span class="fa fa-th"></span></a> <a class="view-list" href="#"><span class="fa fa-th-list"></span></a>
				</div>
				<div class="col-sm-6 col-md-4 col-lg-4 product-sort">
					{include file="./product-sort.tpl"}				
				</div>	
				<div class="col-sm-6 col-md-4 col-lg-4 hidden-xs compare-box">
					{include file="./product-compare.tpl"}
				</div>
	</div>
</div>	
{include file="./product-list.tpl" products=$products}	
<div class="filters-panel-bottom">
	<div class="row">
		{include file="./pagination.tpl"}
	</div>	
</div>	
{else}
<div class="alert alert-warning"><button data-dismiss="alert" type="button" class="close">X</button>{l s='No products for this manufacturer.'}</div>
{/if} 
{/if}
