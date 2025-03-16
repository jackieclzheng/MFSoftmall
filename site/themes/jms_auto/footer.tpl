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

		{if !$content_only}
			{if $page_name!='index'}	
				</section>
				{if $page_name!='index' && $page_name!='product' && !$hide_right_column && !empty($HOOK_RIGHT_COLUMN)}						
				<!-- right -->
				<aside class="col-sm-4 col-md-3 col-lg-3 content-aside">
					<div class="content-aside-inner">
					{* {$HOOK_RIGHT_COLUMN} *}
					</div>
				</aside>
				{/if}	
			</div>		
		</section>	
		{/if}			
		<!-- Footer -->
		{if $page_name!='index' && isset($HOOK_BOTSL) && $HOOK_BOTSL|trim}	
		<section class="botsl">
			{* {$HOOK_BOTSL}						 *}
		</section>
		{/if}
		<footer>
				{* {$HOOK_FOOTER}													 *}
		</footer>				
	</div>
	</div></div>
	<div class="back-to-top" id="back-to-top">
	  <span class="fa fa-angle-up"></span>
	</div>
	{/if}
	{if $tools && !$content_only}
	{include file="$tpl_dir./jmstools/theme-tools.tpl"}
	{/if}
	{include file="$tpl_dir./global.tpl"}
    <script type="text/javascript" async="async" defer="defer" data-cfasync="false" src="https://mylivechat.com/chatinline.aspx?hccid=35740905"></script>
	</body>
</html>
