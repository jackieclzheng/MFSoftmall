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
.jms-blog-pagination{
	width:100%;
	line-height:30px;
	height:65px;
	text-align:center;
}
.jms-blog-pagination .pagination {
    text-align: center;
    width: 100%;
	margin:0;
}
.jms-blog-pagination .pagination ul {
    margin: 0;
    padding: 0;
}
.jms-blog-pagination .pagination ul li {
    display: inline;
	margin:0 1px;
}
.jms-blog-pagination .pagination ul li a {
    border: 1px solid #dddddd;
    color: #555;
    font-weight: normal;
    padding: 0 6px;
    text-align: center;
    text-decoration: none !important;
}
.jms-blog-pagination .pagination ul li.active a {
    background: none repeat scroll 0 0 #ddd;
    color: #fff;
}
.jms-blog-pagination .counter-div{}
.jms-blog-pagination .counter-div span{}

</style>
<script type="text/javascript">

</script>
<div class="jms-blog-pagination">	
	{if $total > $limit}
	<div class="pagination">
		<ul>
		{for $foo=1 to $page}
			<li class="{if ($foo-1)*$limit == $start}active{/if}"><a href="{$link->getAdminLink('AdminModules')|escape:'html'}&configure=jmsblog&view=items&cat_id={$cat_id|escape:'html'}&state={$state|escape:'html'}&start={($foo-1)*$limit}&limit={$limit|escape:'html'}">{$foo}</a></li>
		{/for}
		</ul>
	</div>
	{/if}
	<div class="counter-div">
		<span>Total : {$total|escape:'html'} items</span>
	</div>
</div>