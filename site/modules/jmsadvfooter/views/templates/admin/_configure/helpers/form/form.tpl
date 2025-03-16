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

{extends file="helpers/form/form.tpl"}
{block name="field"}
	{if $input.type == 'map'}
		<div class="row">			
					<div class="col-lg-6">												
						<div class="map-point" id="map-point">
							<img src="{$image_baseurl|escape:'html'}{$fields[0]['form']['map_img']|escape:'html'}" class="img-map" />
							<a id="point" class="point" style="top:{$fields[0]['form']['p_offset_y']|escape:'html'}%;left:{$fields[0]['form']['p_offset_x']|escape:'html'}%;"></a>
						</div>	
					</div>			
				
				<script>
				$(document).ready(function(){
					var _mheight = $("#map-point").height();
					var _mwidth = $("#map-point").width();
					$('.point').draggable({
						// Find position where image is dropped.
						stop: function(event, ui) {
							// Show dropped position.							
							var Stoppos = $(this).position();
							$('#offset_x').val(100*Stoppos.left/_mwidth);							
							$('#offset_y').val(100*Stoppos.top/_mheight);							
						}
					});
					$('#offset_x').change(function(e) {
						var off_x = $(this).val();
						$('.point').css('left',off_x + '%');
					});
					$('#offset_y').change(function(e) {
						var off_y = $(this).val();
						$('.point').css('top',off_y + '%');
					});
				});
			</script>

		</div>
	{/if}
	{$smarty.block.parent}
{/block}