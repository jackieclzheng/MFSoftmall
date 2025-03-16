{*
 * @package Jms Drop Megamenu
 * @version 1.0
 * @Copyright (C) 2009 - 2014 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}	
{$menu_html}
<script type="text/javascript">
	jQuery(document).ready(function($) {
    	jQuery('#jms-megamenu').jmsMegaMenu({    			
    		event: {if $drop_event==0} 'hover' {else} 'click' {/if},
    		openspeed: {$openspeed},
    		closespeed: {$closespeed}
    	});    	 	
	});
	
</script>