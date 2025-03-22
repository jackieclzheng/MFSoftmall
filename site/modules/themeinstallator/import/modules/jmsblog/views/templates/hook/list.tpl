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
<div class="panel"><h3><i class="icon-list-ul"></i> {l s='Item list' mod='jmsblog'}
	<span class="panel-heading-action">
		<a id="desc-product-new" class="list-toolbar-btn" href="{$link->getAdminLink('AdminModules')|escape:'html'}&configure=jms_blog&addItem=1&cat_id_current={$cat_id|escape:'html'}">
			<span title="" data-toggle="tooltip" class="label-tooltip" data-original-title="Add new" data-html="true">
				<i class="process-icon-new "></i>
			</span>
		</a>
	</span>
	</h3>
	<div id="itemsContent">
		<div id="items1">					
				<div class="panel" style="margin-bottom:4px;padding:4px;box-shadow:none;" >
					<div class="row">						
						<div class="col-md-2">
							<h4 class="pull-left">
								IMG
							</h4>
						</div>
						<div class="col-md-4">
							<h4 class="pull-left">
								Title
							</h4>							
						</div>
						<div class="col-md-3">
							<h4 class="pull-left">
								Category
							</h4>							
						</div>
						<div class="col-md-3">
							<h4 class="pull-left">
								Action
							</h4>							
						</div>
					</div>
				</div>
			{foreach from=$items item=image}				
				<div id="items_{$image.id_item|escape:'html'}" class="panel" style="margin-bottom:4px;padding:4px;box-shadow:none;" >
					<div class="row">						
						<div class="col-md-2">
							<img src="{$image_baseurl|escape:'html'}sthumb_{$image.image|escape:'html'}" alt="{$image.title|escape:'html'}" class="" />
						</div>
						<div class="col-md-4">
							<h4 class="pull-left">
								<a href="{$link->getAdminLink('AdminModules')|escape:'html'}&configure=jmsblog&id_item={$image.id_item|escape:'html'}&cat_id_current={$cat_id|escape:'html'}&state={$state|escape:'html'}&start={$start|escape:'html'}&limit={$limit|escape:'html'}">
									#{$image.id_item|escape:'html'} - {$image.title|escape:'html'}
								</a>
							</h4>
						</div>
						<div class="col-md-3">
							{$image.cat_title|escape:'html'}
						</div>
						<div class="col-md-3">							
							<div class="btn-group-action pull-left" style="padding:11px 0;">
								{$image.status|escape:''}								
								<a class="btn btn-default"
									href="{$link->getAdminLink('AdminModules')|escape:'html'}&configure=jmsblog&id_item={$image.id_item|escape:'html'}&cat_id_current={$cat_id|escape:'html'}&state={$state|escape:'html'}&start={$start|escape:'html'}&limit={$limit|escape:'html'}">
									<i class="icon-edit"></i>
									{l s='Edit' mod='jmsblog'}
								</a>
								<a class="btn btn-default"
									href="{$link->getAdminLink('AdminModules')|escape:'html'}&configure=jmsblog&delete_id_item={$image.id_item|escape:'html'}&cat_id_current={$cat_id|escape:'html'}&state={$state|escape:'html'}&start={$start|escape:'html'}&limit={$limit|escape:'html'}">
									<i class="icon-trash"></i>
									{l s='Delete' mod='jmsblog'}
								</a>
							</div>
						</div>
					</div>
				</div>
			{/foreach}
		</div>
	</div>
</div>