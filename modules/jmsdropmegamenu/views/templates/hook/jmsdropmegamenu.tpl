{*
 * @package Jms Drop Megamenu
 * @version 1.0
 * @Copyright (C) 2009 - 2013 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}

{$menu_html|escape:'':'UTF-8'}
<script type="text/javascript">
	jQuery(document).ready(function($) {
    	jQuery('#jms-megamenu').jmsMegaMenu({    			
    		event: {if $drop_event==0} 'hover' {else} 'click' {/if},
    		openspeed: {$openspeed|intval},
    		closespeed: {$closespeed|intval}
    	});		
	});
	function window_resize_handler(maxwidth) {
		var length = $(window).width();
		if (length > maxwidth) {
			$('#jmsmenuwrap').removeClass('mobile-menu');
			$('#jms-megamenu').show();
			$('#jmsresmenu_dropdown').hide();			
		} else {		
			$('#jmsresmenu_dropdown').show();
			$('#jms-megamenu').hide();		
			$('#jmsmenuwrap').addClass('mobile-menu');	
		}
	}

	window_resize_handler(768);
	$(window).resize(function() {
		 window_resize_handler(768);
	});	
</script>