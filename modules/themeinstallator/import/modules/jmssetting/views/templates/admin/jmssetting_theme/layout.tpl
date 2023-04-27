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

{$toolbar|escape:''} 
<div id="jms_layout" class="clearfix">
	<div class="note">
		<p><i class="icon-info"></i> Drap & Drop module between Hook Box move modules to other Hook.</p>
		<p><i class="icon-info"></i> Move Module to UNHOOK MODULES Box to unhook module.</p>
		<p><i class="icon-info"></i> Move Module from UNHOOK MODULES Box to Hook Box to register that hook.</p>
	</div>	
	<div class="jms_layout_col" id="modules">
		<div class="hookbox">
			<div class="title">{l s='UnHook Modules'  mod='jmssetting'}</div>
			 {foreach from=$modules item=module name=jmssetting}
				<div class="mod" rel="{$module->id|escape:'html'}">
					<div class="mod-inner">
					<img src="{$URI}{$module->name|escape:'html'}/logo.png"/>					
					{$module->displayName|escape:'html'}
					<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module->name|escape:'html'}&configure={$module->name|escape:'html'}" data-mod="{$module->name|escape:'html'}" ></a>					
					</div>
				</div>
			 {/foreach}
		</div>	 
	</div>		
	<div class="jms_layout_col" id="theme_structure">		
		<div id="jms-nav" class="hookbox" data-hook="displayNav">
			<div class="title">HOOK NAV<span class="icon-toggle icon-angle-up"></span></div>
			{if isset($hookModules['displayNav']) && $hookModules['displayNav']['module_count'] > 0}
				{foreach $hookModules['displayNav']['modules'] as $position => $module}
					<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayNav">
						<div class="mod-inner">
						<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
						{$module['instance']->displayName|escape:'html'}
						<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
						</div>
					</div>
				{/foreach}	
			{/if}				
		</div>
		<div id="jms-header-bar" class="clearfix">
			<div id="jms-logo">
				<img src="../modules/jmssetting/img/logo.jpg" />
			</div>
			<div id="jms-top" class="hookbox" data-hook="displayTop">
				<div class="title">HOOK TOP<span class="icon-toggle icon-angle-up"></span></div>
				{if isset($hookModules['displayTop']) && $hookModules['displayTop']['module_count'] > 0}
					{foreach $hookModules['displayTop']['modules'] as $position => $module}
						<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayTop">
							<div class="mod-inner">
							<img src="{$URI|escape:'html'}{$module['name']|escape:'html'}/logo.png"/>
							{$module['instance']->displayName|escape:'html'}
							<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
							</div>
						</div>
					{/foreach}	
				{/if}
			</div>	
		</div>
		<div id="jms-topnav" class="hookbox" data-hook="displayTopNav">
			<div class="title">HOOK TOPNAV<span class="icon-toggle icon-angle-up"></span></div>
			{if isset($hookModules['displayTopNav']) && $hookModules['displayTopNav']['module_count'] > 0}
				{foreach $hookModules['displayTopNav']['modules'] as $position => $module}
					<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayTopNav">
						<div class="mod-inner">
						<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
						{$module['instance']->displayName|escape:'html'}
						<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
						</div>
					</div>
				{/foreach}	
			{/if}
		</div>
		<div id="jms-slideshow" class="hookbox" data-hook="displaySlideshow">
			<div class="title">HOOK SLIDESHOW<span class="icon-toggle icon-angle-up"></span></div>
			{if isset($hookModules['displaySlideshow']) && $hookModules['displaySlideshow']['module_count'] > 0}
				{foreach $hookModules['displaySlideshow']['modules'] as $position => $module}
					<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displaySlideshow">
						<div class="mod-inner">
						<img src="{$URI|escape:'html'}{$module['name']|escape:'html'}/logo.png"/>
						{$module['instance']->displayName|escape:'html'}
						<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
						</div>
					</div>
				{/foreach}	
			{/if}
		</div>
		<div id="jms-topcolumn" class="hookbox" data-hook="displayTopColumn">
			<div class="title">HOOK TOPCOLUMN<span class="icon-toggle icon-angle-up"></span></div>
			{if isset($hookModules['displayTopColumn']) && $hookModules['displayTopColumn']['module_count'] > 0}
				{foreach $hookModules['displayTopColumn']['modules'] as $position => $module}
					<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayTopColumn">
						<div class="mod-inner">
						<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
						{$module['instance']->displayName|escape:'html'}
						<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
						</div>
					</div>
				{/foreach}	
			{/if}
		</div>
		<div id="jms-body" class="clearfix">
			<div id="jms-left" class="hookbox" data-hook="displayLeftColumn">
				<div class="title">HOOK LEFT<span class="icon-toggle icon-angle-up"></span></div>
				{if isset($hookModules['displayLeftColumn']) && $hookModules['displayLeftColumn']['module_count'] > 0}
					{foreach $hookModules['displayLeftColumn']['modules'] as $position => $module}
						<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayLeftColumn">
							<div class="mod-inner">
							<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
							{$module['instance']->displayName|escape:'html'}
							<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
							</div>
						</div>
					{/foreach}	
				{/if}
			</div>
			<div id="jms-maincontent">
				<div id="jms-home" class="hookbox" data-hook="displayHome">
					<div class="title">HOOK HOME<span class="icon-toggle icon-angle-up"></span></div>
					{if isset($hookModules['displayHome']) && $hookModules['displayHome']['module_count'] > 0}
						{foreach $hookModules['displayHome']['modules'] as $position => $module}
							<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayHome">
								<div class="mod-inner">
								<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
								{$module['instance']->displayName|escape:'html'}
								<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
								</div>
							</div>
						{/foreach}	
					{/if}				
				</div>
				<div id="jms-topcontent" class="hookbox" data-hook="displayTopContent">
					<div class="title">HOOK TOPCONTENT<span class="icon-toggle icon-angle-up"></span></div>
					{if isset($hookModules['displayTopContent']) && $hookModules['displayTopContent']['module_count'] > 0}
						{foreach $hookModules['displayTopContent']['modules'] as $position => $module}
							<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayTopContent">
								<div class="mod-inner">
								<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
								{$module['instance']->displayName|escape:'html'}
								<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
								</div>
							</div>
						{/foreach}	
					{/if}
				</div>
				<div id="jms-botcontent" class="hookbox" data-hook="displayBotContent">
					<div class="title">HOOK BOTCONTENT<span class="icon-toggle icon-angle-up"></span></div>
					{if isset($hookModules['displayBotContent']) && $hookModules['displayBotContent']['module_count'] > 0}
						{foreach $hookModules['displayBotContent']['modules'] as $position => $module}
							<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayBotContent">
								<div class="mod-inner">
								<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
								{$module['instance']->displayName|escape:'html'}
								<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
								</div>
							</div>
						{/foreach}	
					{/if}
				</div>
			</div>	
			<div id="jms-right" class="hookbox" data-hook="displayRightColumn">
				<div class="title">HOOK RIGHT<span class="icon-toggle icon-angle-up"></span></div>
				{if isset($hookModules['displayRightColumn']) && $hookModules['displayRightColumn']['module_count'] > 0}
					{foreach $hookModules['displayRightColumn']['modules'] as $position => $module}
						<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayRightColumn">
							<div class="mod-inner">
							<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
							{$module['instance']->displayName|escape:'html'}
							<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
							</div>
						</div>
					{/foreach}	
				{/if}
			</div>
		</div>
		<div id="jms-botsl" class="hookbox" data-hook="displayBotsl">
			<div class="title">HOOK BOTSL<span class="icon-toggle icon-angle-up"></span></div>
			{if isset($hookModules['displayBotsl']) && $hookModules['displayBotsl']['module_count'] > 0}
				{foreach $hookModules['displayBotsl']['modules'] as $position => $module}
					<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayBotsl">
						<div class="mod-inner">
						<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
						{$module['instance']->displayName|escape:'html'}
						<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
						</div>
					</div>
				{/foreach}	
			{/if}
		</div>
		<div id="jms-footer" class="hookbox" data-hook="displayFooter">
			<div class="title">HOOK FOOTER<span class="icon-toggle icon-angle-up"></span></div>
			{if isset($hookModules['displayFooter']) && $hookModules['displayFooter']['module_count'] > 0}
				{foreach $hookModules['displayFooter']['modules'] as $position => $module}
					<div class="mod" rel="{$module['instance']->id|escape:'html'}" data-hook="displayFooter">
						<div class="mod-inner">
						<img src="{$URI}{$module['name']|escape:'html'}/logo.png"/>
						{$module['instance']->displayName|escape:'html'}
						<a class="mod-config icon-edit" href="{$moduleEditURL|escape:'html'}&module_name={$module['name']|escape:'html'}&configure={$module['name']|escape:'html'}" data-mod="{$module['name']|escape:'html'}" ></a>
						</div>
						
					</div>
				{/foreach}	
			{/if}
		</div>	
	</div>		
</div>	
<script type="text/javascript">
$('#jms_layout .hookbox').sortable( {
			connectWith: '#jms_layout .hookbox',
			containment: '#jms_layout',
			forceHelperSize: true,
			forcePlaceholderSize: true,
			placeholder: 'placeholder',
			handle:".mod-inner"
});
$(document).ready( function(){
	$("#page-header-desc-jms_hook_module-save").click( function(){
			var string = 'data';						
			$(".hookbox").each( function(){							
				if( $(this).attr("data-hook") && $(".mod",this).length > 0) {								
					string +="&position[]="+$(this).attr("data-hook")+"|";							 	
					$(".mod",this).each( function(){
						if( $(this).attr("rel") != "" ){
							string += $(this).attr("rel")+"-";
							if($(this).attr("data-hook")!=null)
								string += $(this).attr("data-hook");
							string += ",";	
						}				
					});
					string = string.replace(/\,$/,"");								
				}	
			});						
			var unhook = '&unhook=';
			$("#modules .mod").each( function(){
				if( ($(this).attr("rel") != "") && ($(this).attr("data-hook")!=null)){								
					unhook += $(this).attr("rel")+","+$(this).attr("data-hook")+"|";
				}
			});			
			unhook = unhook.replace(/\,$/,"");			
			$.ajax({
				type: 'POST',
				url: '{$currentURL|escape:''}&savepos=1',
				data: string+unhook,
			  	success: function(){
					window.location.reload(true);
			  	}
			});
			return false; 
	});
	$(".icon-toggle").click( function(){
		$(this).parent().parent('.hookbox').toggleClass('box-hidden');	
		$(this).toggleClass('icon-angle-up');			
		$(this).toggleClass('icon-angle-down');					
	});
});	
var hideHeaderFooter = function(){
 	$('body',$('.fancybox-iframe').contents()).find("#header").hide();
	 		$('body',$('.fancybox-iframe').contents()).find("#footer").hide();
	 		$('body',$('.fancybox-iframe').contents()).find(".page-head, #nav-sidebar ").hide();
	 		$('body',$('.fancybox-iframe').contents()).find("#content.bootstrap").css( 'padding',0).css('margin',0);

 };
$(".mod-config").fancybox({
 	'type':'iframe',
 	'width':860,
 	'height':500,
 	afterLoad:function(   ){
 		if( $('body',$('.fancybox-iframe').contents()).find("#main").length  ){  
	 			hideHeaderFooter();
	 			 $('.fancybox-iframe').load( hideHeaderFooter );

 		}else { 
 			$('body',$('.fancybox-iframe').contents()).find("#psException").html('<div class="alert error">{$noModuleConfig|escape:''}</div>');
 		}
 	}
});
</script>
