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
<style>
.jms-blog-filter{
	width:100%;
	height:40px;
	margin-bottom:10px;
}
.jms-blog-filter span {
    float: left;
    line-height: 40px;
    margin: 0 10px 0 15px;
}
.jms-blog-filter select {
    float: left;
    margin-top: 9px;
    width: 210px;
}
#filter-bt {
    background: none repeat scroll 0 0 #4f5964;
    border: 0 none;
    color: #fff;
    float: left;
    height: 26px;
    margin: 9px 0 0 10px;
    padding: 0 20px;
}
</style>
<script type="text/javascript">
$( document ).ready(function() {
	$( "#cat_id" ).change(function() {
		filterchange();
	});
	$( "#state" ).change(function() {
		filterchange();
	});
});
function filterchange(){
	var cat = $( "#cat_id" ).val();
	var state = $( "#state" ).val()
	window.location = "{$link->getAdminLink('AdminModules')|escape:'html'}&configure=jmsblog&view=items&cat_id="+cat+"&state="+state;
}
</script>
<div class="jms-blog-filter">
	<span>Category </span>
	<select id="cat_id">
		<option value="0">Select Category</option>
		{foreach from=$cats item=cat}
		<option {if $cat.cat_id == $current}selected{/if} value="{$cat.cat_id|escape:'html'}">{$cat.title|escape:'html'}</option>
		{/foreach}
	</select>
	
	<span>Status </span>
	<select id="state">
		<option {if $state == -1}selected{/if} value="-1">Select Status</option>		
		<option {if $state == 1}selected{/if} value="1">Enabled</option>		
		<option {if $state == 0}selected{/if} value="0">Disabled</option>
	</select>
</div>