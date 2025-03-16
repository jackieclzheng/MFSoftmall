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
<div id="setting-overlay"></div>
<div id="jmstools" class="jmsclose hidden-xs hidden-sm">
	<a id="jmstools-arrow" class="pull-right">&nbsp;</a>
	<div id="jmstools-content" class="pull-left">
		<form action="index.php" method="POST">
			<div class="form-group">
				<label class="form-label">Theme Skin</label>
					<a class="skin-box {if $skin=='default' || $skin==''}active{/if}" title="Default" rel="">
					<img src="{$content_dir}themes/{$themename}/skin-icons/default.png" />
					</a>
				{foreach from=$themeskins item=sk}
					<a class="skin-box {if $skin=={$sk}}active{/if}" title="{$sk}" rel="{$sk}">
					<img src="{$content_dir}themes/{$themename}/skin-icons/{$sk}.png" />
					</a>					
				{/foreach}
			</div>
			{if isset($themelayouts)}
			<div class="form-group">
					<label>Layout</label>
					<select name="jmslayout" id="jmslayout">
					{foreach from=$themelayouts item=lt key=ltkey}
						<option value="{$ltkey}" {if $layout=={$ltkey}}selected="selected"{/if}>{$lt}</option>
					</a>					
					{/foreach}	
					</select>
			</div>
			{/if}
			<input id="jmsskin" type="hidden" name="jmsskin" value="{$skin}" />
			<div class="panel-group" id="accordion">
   				<div class="panel panel-primary">
			        <div class="panel-heading">            
			            <a data-toggle="collapse" data-parent="#accordion" href="#accordion-body">Body</a>           
			        </div>		
			        <div id="accordion-body" class="panel-collapse collapse in">
			          <div class="panel-body">  
			          		<div class="form-group">
			          			<label>Background Color</label>  
			          			<input type="text" class="color" name="body_bg_color" value="{$custom_c.body_bg_color}" {if $custom_c.body_bg_color}style="background-color:#{$custom_c.body_bg_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div> 
			          		<div class="form-group">
			          			<label>Background Image</label>
			          			<a class="clear-img clear-btn">Clear</a>
								<div class="info">
									<i class="fa fa-info"></i>
									<div class="info-content">Those Images in folder <strong>CURRENTTHEME/img/patterns/</strong></div>
								</div>
			          			<div class="imgs-box">
			          			{foreach from=$themepatterns item=im}
									<a class="img-box {if $im == $custom_c.body_bg_img}active{/if}" title="{$im}" rel="{$im}">
										<img src="{$content_dir}themes/{$themename}/img/patterns/{$im}" />
									</a>					
								{/foreach}
								<input type="hidden" name="body_bg_img" class="pick_img_hidden" value="{$custom_c.body_bg_img}" />	
								</div> 
			          		</div>			          		
			          		<div class="form-group">
			          			<label>Font Size</label>
			          			<select name="body_fontsize">
			          				<option value="">Inherit</option>
			          				{foreach item=i from=9|@range:16}
								        <option value="{$i}" {if $custom_c.body_fontsize==$i}selected="selected"{/if}>{$i}px</option>
								    {/foreach}			          				
			          			</select>			          			 
			          		</div>			          		
			          		<div class="form-group">
			          			<label>Text Color</label>  
			          			<input type="text" class="color" name="body_text_color" value="{$custom_c.body_text_color}" {if $custom_c.body_text_color}style="background-color:#{$custom_c.body_text_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Link Color</label>  
			          			<input type="text" class="color" name="body_link_color" value="{$custom_c.body_link_color}" {if $custom_c.body_link_color}style="background-color:#{$custom_c.body_link_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>	
			          		<div class="form-group">
			          			<label>Link Hover Color</label>  
			          			<input type="text" class="color" name="body_link_hover_color" value="{$custom_c.body_link_hover_color}" {if $custom_c.body_link_hover_color}style="background-color:#{$custom_c.body_link_hover_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Price Color</label>  
			          			<input type="text" class="color" name="body_price_color" value="{$custom_c.body_price_color}" {if $custom_c.body_price_color}style="background-color:#{$custom_c.body_price_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Product Name Color</label>  
			          			<input type="text" class="color" name="body_productname_color" value="{$custom_c.body_productname_color}" {if $custom_c.body_productname_color}style="background-color:#{$custom_c.body_productname_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Blog Title Color</label>  
			          			<input type="text" class="color" name="body_blogtitle_color" value="{$custom_c.body_blogtitle_color}" {if $custom_c.body_blogtitle_color}style="background-color:#{$custom_c.body_blogtitle_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Date/View Color</label>  
			          			<input type="text" class="color" name="body_dateview_color" value="{$custom_c.body_dateview_color}" {if $custom_c.body_dateview_color}style="background-color:#{$custom_c.body_dateview_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>			          		      
			          </div>
			        </div>
  				</div>
   				<div class="panel">
		          <div class="panel-heading">         
		            <a data-toggle="collapse" data-parent="#accordion" href="#accordion-header">Header</a>          
		          </div>
		          <div id="accordion-header" class="panel-collapse collapse">
			          <div class="panel-body">
			          		<div class="form-group">
			          			<label>Background Color</label>  
			          			<input type="text" class="color" name="header_bg_color" value="{$custom_c.header_bg_color}" {if $custom_c.header_bg_color}style="background-color:#{$custom_c.header_bg_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div> 
			          		<div class="form-group">
			          			<label>Background Image</label>
			          			<a class="clear-img clear-btn">Clear</a>
								<div class="info">
									<i class="fa fa-info"></i>
									<div class="info-content">Those Images in folder <strong>CURRENTTHEME/img/patterns/</strong></div>
								</div>
			          			<div class="imgs-box">
			          			{foreach from=$themepatterns item=im}
									<a class="img-box {if $im == $custom_c.header_bg_img}active{/if}" title="{$im}" rel="{$im}">
										<img src="{$content_dir}themes/{$themename}/img/patterns/{$im}" />
									</a>					
								{/foreach}
								<input type="hidden" name="header_bg_img" class="pick_img_hidden" value="{$custom_c.header_bg_img}" />	
								</div> 
			          		</div>
			          		<div class="form-group">
			          			<label>Text Color</label>  
			          			<input type="text" class="color" name="header_text_color" value="{$custom_c.header_text_color}" {if $custom_c.header_text_color}style="background-color:#{$custom_c.header_text_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Link Color</label>  
			          			<input type="text" class="color" name="header_link_color" value="{$custom_c.header_link_color}" {if $custom_c.header_link_color}style="background-color:#{$custom_c.header_link_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Icon Color</label>  
			          			<input type="text" class="color" name="header_icon_color" value="{$custom_c.header_icon_color}" {if $custom_c.header_icon_color}style="background-color:#{$custom_c.header_icon_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>		          
			          </div>
		        	</div>
  			 	</div>
  			 	<div class="panel">
		          <div class="panel-heading">         
		            <a data-toggle="collapse" data-parent="#accordion" href="#accordion-topbar">Topbar</a>          
		          </div>
		          <div id="accordion-topbar" class="panel-collapse collapse">
			          <div class="panel-body">
			          		<div class="form-group">
			          			<label>Background Color</label>  
			          			<input type="text" class="color" name="topbar_bg_color" value="{$custom_c.topbar_bg_color}" {if $custom_c.topbar_bg_color}style="background-color:#{$custom_c.topbar_bg_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div> 
			          		<div class="form-group">
			          			<label>Background Image</label>
			          			<a class="clear-img clear-btn">Clear</a>
								<div class="info">
									<i class="fa fa-info"></i>
									<div class="info-content">Those Images in folder <strong>CURRENTTHEME/img/patterns/</strong></div>
								</div>
			          			<div class="imgs-box">
			          			{foreach from=$themepatterns item=im}
									<a class="img-box {if $im == $custom_c.topbar_bg_img}active{/if}" title="{$im}" rel="{$im}">
										<img src="{$content_dir}themes/{$themename}/img/patterns/{$im}" />
									</a>					
								{/foreach}
								<input type="hidden" name="topbar_bg_img" class="pick_img_hidden" value="{$custom_c.topbar_bg_img}" />	
								</div> 
			          		</div>
			          		<div class="form-group">
			          			<label>Text Color</label>  
			          			<input type="text" class="color" name="topbar_text_color" value="{$custom_c.topbar_text_color}" {if $custom_c.topbar_text_color}style="background-color:#{$custom_c.topbar_text_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Link Color</label>  
			          			<input type="text" class="color" name="topbar_link_color" value="{$custom_c.topbar_link_color}" {if $custom_c.topbar_link_color}style="background-color:#{$custom_c.topbar_link_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>
			          		<div class="form-group">
			          			<label>Icon Color</label>  
			          			<input type="text" class="color" name="topbar_icon_color" value="{$custom_c.topbar_icon_color}" {if $custom_c.topbar_icon_color}style="background-color:#{$custom_c.topbar_icon_color}"{/if} />
			          			<a class="clear-color clear-btn">Clear</a> 
			          		</div>		          
			          </div>
			       </div>   
		        </div>
		        <div class="panel">
			      	<div class="panel-heading">         
			      		<a data-toggle="collapse" data-parent="#accordion" href="#accordion-mainmenu">Main Menu</a>          
			        </div>
		          	<div id="accordion-mainmenu" class="panel-collapse collapse">
				        <div class="panel-body">
				        		<div class="form-group">
				          			<label>Background Color</label>  
				          			<input type="text" class="color" name="mainmenu_bg_color" value="{$custom_c.mainmenu_bg_color}" {if $custom_c.mainmenu_bg_color}style="background-color:#{$custom_c.mainmenu_bg_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div> 
				          		<div class="form-group">
				          			<label>Background Image</label>
				          			<a class="clear-img clear-btn">Clear</a>
									<div class="info">
										<i class="fa fa-info"></i>
										<div class="info-content">Those Images in folder <strong>CURRENTTHEME/img/patterns/</strong></div>
									</div>
				          			<div class="imgs-box">
				          			{foreach from=$themepatterns item=im}
										<a class="img-box {if $im == $custom_c.mainmenu_bg_img}active{/if}" title="{$im}" rel="{$im}">
											<img src="{$content_dir}themes/{$themename}/img/patterns/{$im}" />
										</a>					
									{/foreach}
									<input type="hidden" name="mainmenu_bg_img" class="pick_img_hidden" value="{$custom_c.mainmenu_bg_img}" />	
									</div> 
				          		</div>
				          		<div class="form-group">
				          			<label>Text Color</label>  
				          			<input type="text" class="color" name="mainmenu_text_color" value="{$custom_c.mainmenu_text_color}" {if $custom_c.mainmenu_text_color}style="background-color:#{$custom_c.mainmenu_text_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Link Color</label>  
				          			<input type="text" class="color" name="mainmenu_link_color" value="{$custom_c.mainmenu_link_color}" {if $custom_c.mainmenu_link_color}style="background-color:#{$custom_c.mainmenu_link_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Link Hover Color</label>  
				          			<input type="text" class="color" name="mainmenu_link_hover_color" value="{$custom_c.mainmenu_link_hover_color}" {if $custom_c.mainmenu_link_hover_color}style="background-color:#{$custom_c.mainmenu_link_hover_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Icon Color</label>  
				          			<input type="text" class="color" name="mainmenu_icon_color" value="{$custom_c.mainmenu_icon_color}" {if $custom_c.mainmenu_icon_color}style="background-color:#{$custom_c.mainmenu_icon_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>SubMenu Color</label>  
				          			<input type="text" class="color" name="mainmenu_submenu_color" value="{$custom_c.mainmenu_submenu_color}" {if $custom_c.mainmenu_submenu_color}style="background-color:#{$custom_c.mainmenu_submenu_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>SubMenu Hover</label>  
				          			<input type="text" class="color" name="mainmenu_submenu_hover_color" value="{$custom_c.mainmenu_submenu_hover_color}" {if $custom_c.mainmenu_submenu_hover_color}style="background-color:#{$custom_c.mainmenu_submenu_hover_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Dropdown Bg</label>  
				          			<input type="text" class="color" name="mainmenu_dropdown_bg_color" value="{$custom_c.mainmenu_dropdown_bg_color}" {if $custom_c.mainmenu_dropdown_bg_color}style="background-color:#{$custom_c.mainmenu_dropdown_bg_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>	
				          		<div class="form-group">
				          			<label>Dropdown Bg Image</label>
				          			<a class="clear-img clear-btn">Clear</a>
									<div class="info">
										<i class="fa fa-info"></i>
										<div class="info-content">Those Images in folder <strong>CURRENTTHEME/img/patterns/</strong></div>
									</div>
				          			<div class="imgs-box">
				          			{foreach from=$themepatterns item=im}
										<a class="img-box {if $im == $custom_c.mainmenu_dropdown_bg_img}active{/if}" title="{$im}" rel="{$im}">
											<img src="{$content_dir}themes/{$themename}/img/patterns/{$im}" />
										</a>					
									{/foreach}
									<input type="hidden" name="mainmenu_dropdown_bg_img" class="pick_img_hidden" value="{$custom_c.mainmenu_dropdown_bg_img}" />	
									</div> 
				          		</div>
				          		<div class="form-group">
				          			<label>Group Color</label>  
				          			<input type="text" class="color" name="mainmenu_group_color" value="{$custom_c.mainmenu_group_color}" {if $custom_c.mainmenu_group_color}style="background-color:#{$custom_c.mainmenu_group_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>		          
				          	</div>
		        		</div>
		        </div>
  			 	<div class="panel">
			      	<div class="panel-heading">         
			      		<a data-toggle="collapse" data-parent="#accordion" href="#accordion-footer">Footer</a>          
			        </div>
		          	<div id="accordion-footer" class="panel-collapse collapse">
				        <div class="panel-body">
				        		<div class="form-group">
				          			<label>Background Color</label>  
				          			<input type="text" class="color" name="footer_bg_color" value="" />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div> 
				          		<div class="form-group">
				          			<label>Background Image</label>
				          			<a class="clear-img clear-btn">Clear</a>
									<div class="info">
										<i class="fa fa-info"></i>
										<div class="info-content">Those Images in folder <strong>CURRENTTHEME/img/patterns/</strong></div>
									</div>
				          			<div class="imgs-box">
				          			{foreach from=$themepatterns item=im}
										<a class="img-box {if $im == $custom_c.footer_bg_img}active{/if}" title="{$im}" rel="{$im}">
											<img src="{$content_dir}themes/{$themename}/img/patterns/{$im}" />
										</a>					
									{/foreach}
									<input type="hidden" name="footer_bg_img" class="pick_img_hidden" value="{$custom_c.footer_bg_img}" />	
									</div> 
				          		</div>
				          		<div class="form-group">
				          			<label>Text Color</label>  
				          			<input type="text" class="color" name="footer_text_color" value="{$custom_c.footer_text_color}" {if $custom_c.footer_text_color}style="background-color:#{$custom_c.footer_text_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Link Color</label>  
				          			<input type="text" class="color" name="footer_link_color" value="{$custom_c.footer_link_color}" {if $custom_c.footer_link_color}style="background-color:#{$custom_c.footer_link_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Block Title Color</label>  
				          			<input type="text" class="color" name="footer_blocktitle_color" value="{$custom_c.footer_blocktitle_color}" {if $custom_c.footer_blocktitle_color}style="background-color:#{$custom_c.footer_blocktitle_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>
				          		<div class="form-group">
				          			<label>Icon Color</label>  
				          			<input type="text" class="color" name="footer_icon_color" value="{$custom_c.footer_icon_color}" {if $custom_c.footer_icon_color}style="background-color:#{$custom_c.footer_icon_color}"{/if} />
				          			<a class="clear-color clear-btn">Clear</a> 
				          		</div>			          
				          	</div>
		        		</div>
		        	</div>
  			</div>
			<div class="form-group btn-action">
				<button type="submit" class="btn" name="apply" value="1">Apply</button>
				<a type="reset" class="btn" href="index.php?settingreset=1">Reset</a>
			</div>
			<input type="hidden" name="settingdemo" value="1" />
		</form>	
	</div>
</div>