<?php /* Smarty version Smarty-3.1.19, created on 2018-08-22 00:51:12
         compiled from "D:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\modules\jmstestimonials\jmstestimonials.tpl" */ ?>
<?php /*%%SmartyHeaderCode:125735b7cebc0032682-92096308%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0dcd053d35462ac437113d34463e02e34066c458' => 
    array (
      0 => 'D:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmstestimonials\\jmstestimonials.tpl',
      1 => 1441210575,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '125735b7cebc0032682-92096308',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'jmsitems' => 0,
    'page_name' => 0,
    'Testimonials' => 0,
    'show_image' => 0,
    'product' => 0,
    'image_url' => 0,
    'show_office' => 0,
    'show_date' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5b7cebc00a01e9_68210947',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5b7cebc00a01e9_68210947')) {function content_5b7cebc00a01e9_68210947($_smarty_tpl) {?>

<script type="text/javascript">
jQuery(function ($) {
    "use strict";
	var numbercat = <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['jmsitems']->value, ENT_QUOTES, 'UTF-8', true);?>
;
	var productCarousel = $(".product-new-carousel1"),
	container = $(".container");	
	if (productCarousel.length > 0) productCarousel.each(function () {
	var items = numbercat,
	    itemsDesktop = 1,
	    itemsDesktopSmall = 1,
	    itemsTablet = 1,
	    itemsMobile = 1;
	if ($("body").hasClass("noresponsive")) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-md-8.col-lg-9").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-lg-9").length > 0) var items =1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 2, itemsMobile = 1;
	else if ($(this).closest("section.col-sm-12.col-lg-6").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-lg-6").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-sm-12.col-lg-3").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	else if ($(this).closest("section.col-lg-3").length > 0) var items = 1,
	itemsDesktop = 1, itemsDesktopSmall = 1, itemsTablet = 1, itemsMobile = 1;
	$(this).owlCarousel({
	    items: items,
	    itemsDesktop: [1199, itemsDesktop],
	    itemsDesktopSmall: [980, itemsDesktopSmall],
	    itemsTablet: [768, itemsTablet],
	    itemsTabletSmall: false,
	    itemsMobile: [480, itemsMobile],
	    navigation: false,
	    pagination: true,
	    rewindNav: true,
	    navigationText: ["", ""],
	    scrollPerPage: true,
	    slideSpeed: 500,
	    beforeInit: function rtlSwapItems(el) {
	        if ($("body").hasClass("rtl")) el.children().each(function (i, e) {
	            $(e).parent().prepend($(e))
	        })
	    },
	    afterInit: function afterInit(el) {
	        if ($("body").hasClass("rtl")) this.jumpTo(1000)
	    }
	})
	});
});	
</script>
<?php if ($_smarty_tpl->tpl_vars['page_name']->value=='index') {?>
<div class="jms_testimonials">
	<div class="container">
		<div class="slider-products-title blog-title">
			<h3 class="title_block">Our Clients</h3>
		</div>
		<div class="proverbs">
			<div class="pr_left_bottom product-new-carousel1">
				<?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['product']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['Testimonials']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value) {
$_smarty_tpl->tpl_vars['product']->_loop = true;
?>	
				
					<div class="item">
						<div class="testimonials-preview pr_bt" <?php if ($_smarty_tpl->tpl_vars['show_image']->value==0) {?> class="no-image"<?php }?>>
						<?php if ($_smarty_tpl->tpl_vars['show_image']->value) {?>
						<div class="hexagon hexagon1">
							<div class="hexagon-in1">
								<div class="testimonials_img hexagon-in2">
									<a href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['link'], ENT_QUOTES, 'UTF-8', true);?>
" class="preview-image product_img_link">
										<img class="img-responsive" src="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['image_url']->value, ENT_QUOTES, 'UTF-8', true);?>
resized_<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['image'], ENT_QUOTES, 'UTF-8', true);?>
" />
									</a>
								</div>
							</div>
						</div>
						<?php }?>
							<div class="testimonials_author" <?php if ($_smarty_tpl->tpl_vars['show_office']->value==0) {?> class="no-office"<?php }?>>
								<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['author'], ENT_QUOTES, 'UTF-8', true);?>
<?php if ($_smarty_tpl->tpl_vars['show_office']->value) {?> - <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['office'], ENT_QUOTES, 'UTF-8', true);?>
 <?php }?>
							</div>
							<div class="testimonials_date" <?php if ($_smarty_tpl->tpl_vars['show_date']->value==0) {?> class="no-date"<?php }?>>
								<?php if ($_smarty_tpl->tpl_vars['show_date']->value) {?>
									(<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['posttime'], ENT_QUOTES, 'UTF-8', true);?>
)
								<?php }?>
							</div>
							<div class="testimonials_comment" >
								<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['product']->value['comment'], ENT_QUOTES, 'UTF-8', true);?>

							</div>
						</div>
					</div>
				<?php } ?>	
			</div>
		</div>
	</div>
</div>
<?php }?><?php }} ?>
