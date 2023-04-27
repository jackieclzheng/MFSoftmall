<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 00:51:12
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmssliderlayer\jmssliderlayer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:285625b7cebc01455f1-08528275%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f30519f19106267700c03a596c25685f7074aba3' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmssliderlayer\\jmssliderlayer.tpl',
      1 => 1441210584,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '285625b7cebc01455f1-08528275',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'config' => 0,
    'slides' => 0,
    'slide' => 0,
    'root_url' => 0,
    'layer' => 0,
    'l_index' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5b7cebc035aaa8_90348863',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7cebc035aaa8_90348863')) {function content_5b7cebc035aaa8_90348863($_smarty_tpl) {?>
<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_GOOGLEFONT']) {?>
<link href='http://fonts.googleapis.com/css?family=<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_GOOGLEFONT'];?>
' rel='stylesheet' type='text/css'>
<?php }?>
<div id="jmssliderlayer" <?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_CLASSSUFFIX']) {?>class="<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_CLASSSUFFIX'];?>
"<?php }?>>
<div class="tp-banner-container"><div class="tp-banner">	
<ul>
<?php  $_smarty_tpl->tpl_vars['slide'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['slide']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['slides']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['slide']->key => $_smarty_tpl->tpl_vars['slide']->value) {
$_smarty_tpl->tpl_vars['slide']->_loop = true;
?>
	<li <?php if ($_smarty_tpl->tpl_vars['slide']->value['transition']) {?>data-transition="<?php echo $_smarty_tpl->tpl_vars['slide']->value['transition'];?>
"<?php }?> data-slotamount="<?php echo $_smarty_tpl->tpl_vars['slide']->value['slotamount'];?>
" data-masterspeed="<?php echo $_smarty_tpl->tpl_vars['slide']->value['masterspeed'];?>
" <?php if ($_smarty_tpl->tpl_vars['slide']->value['thumb_img']) {?>data-thumb="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
modules/jmssliderlayer/img/thumbs/<?php echo $_smarty_tpl->tpl_vars['slide']->value['thumb_img'];?>
"<?php } else { ?>data-thumb="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
modules/jmssliderlayer/img/thumb_<?php echo $_smarty_tpl->tpl_vars['slide']->value['main_img'];?>
"<?php }?> data-saveperformance="on"  data-title="<?php echo $_smarty_tpl->tpl_vars['slide']->value['title'];?>
">
		<!-- MAIN IMAGE -->
		<img src="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
modules/jmssliderlayer/img/dummy.png" <?php if ($_smarty_tpl->tpl_vars['slide']->value['bg_type']) {?>data-lazyload="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
modules/jmssliderlayer/img/<?php echo $_smarty_tpl->tpl_vars['slide']->value['main_img'];?>
"<?php } else { ?>style="background-color:<?php echo $_smarty_tpl->tpl_vars['slide']->value['bg_color'];?>
"<?php }?>  <?php if ($_smarty_tpl->tpl_vars['slide']->value['bgposition']) {?>data-bgposition="<?php echo $_smarty_tpl->tpl_vars['slide']->value['bgposition'];?>
"<?php }?> <?php if ($_smarty_tpl->tpl_vars['slide']->value['kenburns']) {?>data-kenburns="on"<?php }?> <?php if ($_smarty_tpl->tpl_vars['slide']->value['bgpositionend']) {?>data-bgpositionend="<?php echo $_smarty_tpl->tpl_vars['slide']->value['bgpositionend'];?>
"<?php }?> data-bgfit="<?php echo $_smarty_tpl->tpl_vars['slide']->value['bgfit'];?>
" <?php if ($_smarty_tpl->tpl_vars['slide']->value['bgfitend']) {?>data-bgfitend="<?php echo $_smarty_tpl->tpl_vars['slide']->value['bgfitend'];?>
"<?php }?> data-bgrepeat="<?php if ($_smarty_tpl->tpl_vars['slide']->value['bgrepeat']) {?>repeat<?php } else { ?>no-repeat<?php }?>">
		<!-- LAYERS -->
		<?php  $_smarty_tpl->tpl_vars['layer'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['layer']->_loop = false;
 $_smarty_tpl->tpl_vars['l_index'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['slide']->value['layers']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['layer']->key => $_smarty_tpl->tpl_vars['layer']->value) {
$_smarty_tpl->tpl_vars['layer']->_loop = true;
 $_smarty_tpl->tpl_vars['l_index']->value = $_smarty_tpl->tpl_vars['layer']->key;
?>
			<div class="tp-caption <?php if ($_smarty_tpl->tpl_vars['layer']->value['data_type']=='vimeovideo'||$_smarty_tpl->tpl_vars['layer']->value['data_type']=='youtubevideo') {?>tp-fade<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['data_type']=='text'||$_smarty_tpl->tpl_vars['layer']->value['layer_class']=='arrowicon'||$_smarty_tpl->tpl_vars['layer']->value['layer_class']=='fullrounded') {?><?php echo $_smarty_tpl->tpl_vars['layer']->value['layer_class'];?>
<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['incoming_class']) {?><?php echo $_smarty_tpl->tpl_vars['layer']->value['incoming_class'];?>
<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['outgoing_class']) {?><?php echo $_smarty_tpl->tpl_vars['layer']->value['outgoing_class'];?>
<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['customin']) {?>customin<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['customout']) {?>customout<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['special_class']) {?><?php echo $_smarty_tpl->tpl_vars['layer']->value['special_class'];?>
<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['video_fullscreen']) {?>fullscreenvideo<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['parallax_class']) {?><?php echo $_smarty_tpl->tpl_vars['layer']->value['parallax_class'];?>
<?php }?>"
			data-x="<?php echo $_smarty_tpl->tpl_vars['layer']->value['data_x'];?>
"
			data-y="<?php echo $_smarty_tpl->tpl_vars['layer']->value['data_y'];?>
"
			data-speed="<?php echo $_smarty_tpl->tpl_vars['layer']->value['speed'];?>
"
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['start']) {?>
			data-start="<?php echo $_smarty_tpl->tpl_vars['layer']->value['start'];?>
"
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['end']) {?>
			data-end="<?php echo $_smarty_tpl->tpl_vars['layer']->value['end'];?>
"
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['customin']) {?>
			data-customin="<?php echo $_smarty_tpl->tpl_vars['layer']->value['customin'];?>
"
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['customout']) {?>
			data-customout="<?php echo $_smarty_tpl->tpl_vars['layer']->value['customout'];?>
"
			<?php }?>
			data-easing="<?php echo $_smarty_tpl->tpl_vars['layer']->value['easing'];?>
"
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['splitin']) {?>
			data-splitin="<?php echo $_smarty_tpl->tpl_vars['layer']->value['splitin'];?>
"
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['splitout']) {?>
			data-splitout="<?php echo $_smarty_tpl->tpl_vars['layer']->value['splitout'];?>
"
			<?php }?>
			data-elementdelay="<?php echo $_smarty_tpl->tpl_vars['layer']->value['elementdelay'];?>
"
			data-endelementdelay="<?php echo $_smarty_tpl->tpl_vars['layer']->value['endelementdelay'];?>
"
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['endspeed']) {?>
			data-endspeed="<?php echo $_smarty_tpl->tpl_vars['layer']->value['endspeed'];?>
"
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['linktoslide']) {?> 
			data-linktoslide="<?php echo $_smarty_tpl->tpl_vars['layer']->value['linktoslide'];?>
"
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['data_type']=='vimeovideo'||$_smarty_tpl->tpl_vars['layer']->value['data_type']=='youtubevideo') {?>
			data-autoplay="<?php if ($_smarty_tpl->tpl_vars['layer']->value['video_autoplay']) {?>true<?php } else { ?>false<?php }?>"
			data-autoplayonlyfirsttime="false"
			<?php }?>
			style="z-index:<?php echo $_smarty_tpl->tpl_vars['l_index']->value+1;?>
;">
			<?php if ($_smarty_tpl->tpl_vars['layer']->value['data_type']=='text') {?>
				<?php echo $_smarty_tpl->tpl_vars['layer']->value['layer_text'];?>

			<?php } elseif ($_smarty_tpl->tpl_vars['layer']->value['data_type']=='img') {?>
				<img src="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
modules/jmssliderlayer/img/dummy.png" <?php if ($_smarty_tpl->tpl_vars['layer']->value['img_hh']) {?>data-hh="<?php echo $_smarty_tpl->tpl_vars['layer']->value['img_hh'];?>
"<?php }?> <?php if ($_smarty_tpl->tpl_vars['layer']->value['img_ww']) {?>data-ww="<?php echo $_smarty_tpl->tpl_vars['layer']->value['img_ww'];?>
"<?php }?> alt="" data-lazyload="<?php echo $_smarty_tpl->tpl_vars['root_url']->value;?>
modules/jmssliderlayer/img/layers/<?php echo $_smarty_tpl->tpl_vars['layer']->value['layer_img'];?>
" />
			<?php } elseif ($_smarty_tpl->tpl_vars['layer']->value['data_type']=='vimeovideo') {?>	
				<iframe src='http://player.vimeo.com/video/<?php echo $_smarty_tpl->tpl_vars['layer']->value['layer_video'];?>
?title=0&byline=0&portrait=0;api=1' <?php if ($_smarty_tpl->tpl_vars['layer']->value['video_fullscreen']) {?>width='100%' height='100%' style='width:100%;height:100%;'<?php } else { ?>width='<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_width'];?>
px' height='<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_height'];?>
px' style='width:<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_width'];?>
px;height:<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_height'];?>
px;'<?php }?>></iframe>
			<?php } else { ?>
				<iframe src="http://www.youtube.com/embed/<?php echo $_smarty_tpl->tpl_vars['layer']->value['layer_video'];?>
?enablejsapi=1&html5=1&hd=1&wmode=opaque&controls=1&showinfo=0;rel=0;" <?php if ($_smarty_tpl->tpl_vars['layer']->value['video_fullscreen']) {?>width='100%' height='100%' style='width:100%;height:100%;'<?php } else { ?>width='<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_width'];?>
px' height='<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_height'];?>
px' style='width:<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_width'];?>
px;height:<?php echo $_smarty_tpl->tpl_vars['layer']->value['video_height'];?>
px;'<?php }?>></iframe>	
			<?php }?>
			</div>
		<?php } ?>	
	</li>
<?php } ?>
</ul>
<div class="tp-bannertimer <?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_TIMERBARPOS']=='bottom') {?>tp-bottom<?php }?>"></div>
</div></div>
</div>
<script type="text/javascript">
jQuery(document).ready(function() {
	jQuery('.tp-banner').show().revolution(
	{
		dottedOverlay:"none",
		delay:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_DELAY'];?>
,
		startwidth:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_STARTWIDTH'];?>
,
		startheight:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_STARTHEIGHT'];?>
,
		hideThumbs:200,
		thumbWidth:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_THUMBWIDTH'];?>
,
		thumbHeight:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_THUMBHEIGHT'];?>
,
		thumbAmount:5,
		navigationType:"<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONTYPE'];?>
",
		navigationArrows:"<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONARROWS'];?>
",
		navigationStyle:"<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONSTYLE'];?>
",
		touchenabled:"<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_TOUCHENABLED']) {?>on<?php } else { ?>off<?php }?>",
		onHoverStop:"<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_ONHOVERSTOP']) {?>on<?php } else { ?>off<?php }?>",
		swipe_velocity: 0.7,
		swipe_min_touches: 1,
		swipe_max_touches: 1,
		drag_block_vertical: false,
		parallax:"mouse",
		parallaxBgFreeze:"on",
		parallaxLevels:[7,4,3,2,5,4,3,2,1,0],
		keyboardNavigation:"<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONTYPE']) {?>on<?php } else { ?>off<?php }?>",
		navigationHAlign:"<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONHALIGN'];?>
",
		navigationVAlign:"<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONVALIGN'];?>
",
		navigationHOffset:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONHOFFSET'];?>
,
		navigationVOffset:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_NAVIGATIONVOFFSET'];?>
,
		soloArrowLeftHalign:"left",
		soloArrowLeftValign:"center",
		soloArrowLeftHOffset:20,
		soloArrowLeftVOffset:0,
		soloArrowRightHalign:"right",
		soloArrowRightValign:"center",
		soloArrowRightHOffset:20,
		soloArrowRightVOffset:0,
		shadow:<?php echo $_smarty_tpl->tpl_vars['config']->value['JMS_SL_SHADOW'];?>
,
		fullWidth:"<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_MODE']=='fullwidth') {?>on<?php } else { ?>off<?php }?>",
		fullScreen:"<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_MODE']=='fullscreen') {?>on<?php } else { ?>off<?php }?>",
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
		hideTimerBar:"<?php if ($_smarty_tpl->tpl_vars['config']->value['JMS_SL_HIDETIMERBAR']) {?>on<?php } else { ?>off<?php }?>",						
		fullScreenOffsetContainer: ""
	});
});	//ready
</script>
<?php }} ?>
