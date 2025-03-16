/**
* 2007-2014 PrestaShop
*
* Jms Theme Setting
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

jQuery(function ($) {
    "use strict";
	$(".img-box").click(function() {		
		var img =  $(this).attr('rel');				
		$(this).parent().find('.pick_img_hidden').val(img);
		$(".img-box").removeClass('active');
		$(this).addClass('active');
	});		
	$('input.color').each( function(){
	 	 var input = this;	 	 
	 	 $(input).ColorPicker({	 		 
	 	 	onChange:function (hsb, hex, rgb) {
	 	 		$(input).css('backgroundColor', '#' + hex);
	 	 		$(input).val( hex );	 	 		
	 	 	}
	 	 }).bind('keyup', function(){	 		 
	 		$(input).css('backgroundColor', '#' + this.value); 
	 		$(this).ColorPickerSetColor(this.value);
	 	});
	});
	$('.clear-btn').click( function(){		
		if($(this).hasClass('clear-img')) {			
			var $imgs_box = $(this).next('.imgs-box');			
			$imgs_box.find('.img-box').removeClass('active');
			$imgs_box.find('.pick_img_hidden').val('');
		} else {
			var $parent = $(this).parent();		
			var $input  = $(".color", $parent ); 
			if( $input.val('') ) {			
				$input.attr( 'style','' );
			}	
			$input.val('');
		}
		return false;
	});
}); 
