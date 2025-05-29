{*
 * @package Mf Slider Layer
 * @version 1.0
 * @Copyright (C) 2009 - 2014 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}
{if $config.MF_SL_GOOGLEFONT}
<link href='http://fonts.googleapis.com/css?family={$config.MF_SL_GOOGLEFONT}' rel='stylesheet' type='text/css'>
{/if}
<div id="mfsliderlayer" {if $config.MF_SL_CLASSSUFFIX}class="{$config.MF_SL_CLASSSUFFIX}"{/if}>
{* <div id="mfsliderlayer" {if $config.MF_SL_CLASSSUFFIX}class="{$config.MF_SL_CLASSSUFFIX}"{/if} style="margin-right: 200px; width: calc(100% - 200px);"> *}
<div class="tp-banner-container"><div class="tp-banner">	
<ul>
{foreach from=$slides item=slide name=mfsliderlayer}
	<li {if $slide.transition}data-transition="{$slide.transition}"{/if} data-slotamount="{$slide.slotamount}" data-masterspeed="{$slide.masterspeed}" {if $slide.thumb_img}data-thumb="{$root_url}modules/mfsliderlayer/img/thumbs/{$slide.thumb_img}"{else}data-thumb="{$root_url}modules/mfsliderlayer/img/thumb_{$slide.main_img}"{/if} data-saveperformance="on"  data-title="{$slide.title}">
		<!-- MAIN IMAGE -->
		<img src="{$root_url}modules/mfsliderlayer/img/dummy.png" {if $slide.bg_type}data-lazyload="{$root_url}modules/mfsliderlayer/img/{$slide.main_img}"{else}style="background-color:{$slide.bg_color}"{/if}  {if $slide.bgposition}data-bgposition="{$slide.bgposition}"{/if} {if $slide.kenburns}data-kenburns="on"{/if} {if $slide.bgpositionend}data-bgpositionend="{$slide.bgpositionend}"{/if} data-bgfit="{$slide.bgfit}" {if $slide.bgfitend}data-bgfitend="{$slide.bgfitend}"{/if} data-bgrepeat="{if $slide.bgrepeat}repeat{else}no-repeat{/if}">
		<!-- LAYERS -->
		{foreach from=$slide.layers item=layer name=mfsliderlayer key=l_index}
			<div class="tp-caption {if $layer.data_type=='vimeovideo' || $layer.data_type=='youtubevideo'}tp-fade{/if} {if $layer.data_type=='text' || $layer.layer_class=='arrowicon' || $layer.layer_class=='fullrounded'}{$layer.layer_class}{/if} {if $layer.incoming_class}{$layer.incoming_class}{/if} {if $layer.outgoing_class}{$layer.outgoing_class}{/if} {if $layer.customin}customin{/if} {if $layer.customout}customout{/if} {if $layer.special_class}{$layer.special_class}{/if} {if $layer.video_fullscreen}fullscreenvideo{/if} {if $layer.parallax_class}{$layer.parallax_class}{/if}"
			data-x="{$layer.data_x}"
			data-y="{$layer.data_y}"
			data-speed="{$layer.speed}"
			{if $layer.start}
			data-start="{$layer.start}"
			{/if}
			{if $layer.end}
			data-end="{$layer.end}"
			{/if}
			{if $layer.customin}
			data-customin="{$layer.customin}"
			{/if}
			{if $layer.customout}
			data-customout="{$layer.customout}"
			{/if}
			data-easing="{$layer.easing}"
			{if $layer.splitin}
			data-splitin="{$layer.splitin}"
			{/if}
			{if $layer.splitout}
			data-splitout="{$layer.splitout}"
			{/if}
			data-elementdelay="{$layer.elementdelay}"
			data-endelementdelay="{$layer.endelementdelay}"
			{if $layer.endspeed}
			data-endspeed="{$layer.endspeed}"
			{/if}
			{if $layer.linktoslide} 
			data-linktoslide="{$layer.linktoslide}"
			{/if}
			{if $layer.data_type=='vimeovideo' || $layer.data_type=='youtubevideo'}
			data-autoplay="{if $layer.video_autoplay}true{else}false{/if}"
			data-autoplayonlyfirsttime="false"
			{/if}
			style="z-index:{$l_index + 1};">
			{if $layer.data_type=='text'}
				{$layer.layer_text}
			{elseif $layer.data_type=='img'}
				<img src="{$root_url}modules/mfsliderlayer/img/dummy.png" {if $layer.img_hh}data-hh="{$layer.img_hh}"{/if} {if $layer.img_ww}data-ww="{$layer.img_ww}"{/if} alt="" data-lazyload="{$root_url}modules/mfsliderlayer/img/layers/{$layer.layer_img}" />
			{elseif $layer.data_type=='vimeovideo'}	
				<iframe src='http://player.vimeo.com/video/{$layer.layer_video}?title=0&byline=0&portrait=0;api=1' {if $layer.video_fullscreen}width='100%' height='100%' style='width:100%;height:100%;'{else}width='{$layer.video_width}px' height='{$layer.video_height}px' style='width:{$layer.video_width}px;height:{$layer.video_height}px;'{/if}></iframe>
			{else}
				<iframe src="http://www.youtube.com/embed/{$layer.layer_video}?enablejsapi=1&html5=1&hd=1&wmode=opaque&controls=1&showinfo=0;rel=0;" {if $layer.video_fullscreen}width='100%' height='100%' style='width:100%;height:100%;'{else}width='{$layer.video_width}px' height='{$layer.video_height}px' style='width:{$layer.video_width}px;height:{$layer.video_height}px;'{/if}></iframe>	
			{/if}
			</div>
		{/foreach}	
	</li>
{/foreach}
</ul>
<div class="tp-bannertimer {if $config.MF_SL_TIMERBARPOS =='bottom'}tp-bottom{/if}"></div>
</div></div>
</div>
<script type="text/javascript">
jQuery(document).ready(function() {
	jQuery('.tp-banner').show().revolution(
	{
		dottedOverlay:"none",
		delay:{$config.MF_SL_DELAY},
		startwidth:{$config.MF_SL_STARTWIDTH},
		startheight:{$config.MF_SL_STARTHEIGHT},
		hideThumbs:200,
		thumbWidth:{$config.MF_SL_THUMBWIDTH},
		thumbHeight:{$config.MF_SL_THUMBHEIGHT},
		thumbAmount:5,
		navigationType:"{$config.MF_SL_NAVIGATIONTYPE}",
		navigationArrows:"{$config.MF_SL_NAVIGATIONARROWS}",
		navigationStyle:"{$config.MF_SL_NAVIGATIONSTYLE}",
		touchenabled:"{if $config.MF_SL_TOUCHENABLED}on{else}off{/if}",
		onHoverStop:"{if $config.MF_SL_ONHOVERSTOP}on{else}off{/if}",
		swipe_velocity: 0.7,
		swipe_min_touches: 1,
		swipe_max_touches: 1,
		drag_block_vertical: false,
		parallax:"mouse",
		parallaxBgFreeze:"on",
		parallaxLevels:[7,4,3,2,5,4,3,2,1,0],
		keyboardNavigation:"{if $config.MF_SL_NAVIGATIONTYPE}on{else}off{/if}",
		navigationHAlign:"{$config.MF_SL_NAVIGATIONHALIGN}",
		navigationVAlign:"{$config.MF_SL_NAVIGATIONVALIGN}",
		navigationHOffset:{$config.MF_SL_NAVIGATIONHOFFSET},
		navigationVOffset:{$config.MF_SL_NAVIGATIONVOFFSET},
		soloArrowLeftHalign:"left",
		soloArrowLeftValign:"center",
		soloArrowLeftHOffset:20,
		soloArrowLeftVOffset:0,
		soloArrowRightHalign:"right",
		soloArrowRightValign:"center",
		soloArrowRightHOffset:20,
		soloArrowRightVOffset:0,
		shadow:{$config.MF_SL_SHADOW},
		fullWidth:"{if $config.MF_SL_MODE == 'fullwidth'}on{else}off{/if}",
		fullScreen:"{if $config.MF_SL_MODE == 'fullscreen'}on{else}off{/if}",
		spinner:"",
		stopLoop:"off",
		stopAfterLoops:-1,
		stopAtSlide:-1,
		shuffle:"off",
		autoHeight:"off",
		forceFullWidth:"off",
		hideThumbsOnMobile:"off",
		hideNavDelayOnMobile:1500,
		hideBulletsOnMobile:"off",
		hideArrowsOnMobile:"off",
		hideThumbsUnderResolution:0,
		hideSliderAtLimit:0,
		hideCaptionAtLimit:0,
		hideAllCaptionAtLilmit:0,
		startWithSlide:0,
		hideTimerBar:"{if $config.MF_SL_HIDETIMERBAR}on{else}off{/if}",						
		fullScreenOffsetContainer: ""
	});
});	//ready
</script>
