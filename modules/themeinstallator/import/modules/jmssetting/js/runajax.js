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

(function($) {
    $.JmsAjaxFunc = function() {
        this.requestData = 'jmsajax=1';
    };
    $.JmsAjaxFunc.prototype = {
        processAjax: function() {			
            var myElement = this;      
			myElement.getProductIDs();		
			if(myElement.requestData != "jmsajax=1"){				
            $.ajax({
                type: 'POST',
                headers: {"cache-control": "no-cache"},
                url: baseDir + 'modules/jmssetting/initajax.php' + '?rand=' + new Date().getTime(),
                async: true,
                cache: false,
                dataType: "json",
                data: myElement.requestData,
                success: function(jsonData) {
                    if (jsonData) {						
						
                        if (jsonData.img2arr) {
                            var listProductImg = new Array();
                            for (i = 0; i < jsonData.img2arr.length; i++) {
                                listProductImg[jsonData.img2arr[i].id] = jsonData.img2arr[i].content;
                            }
                            $(".product-img2").each(function() {
                                if (listProductImg[$(this).data("id-product")])
                                    $(this).html('<img class="img-responsive" title="" alt="" src="' + listProductImg[$(this).data("id-product")] + '"/>');
                            });
                        }
                    }
                },
                error: function() {
                }
            });
            }
        },
		getProductIDs: function() {            
            var productimgs = "";
            $(".product-img2").each(function() {
                if (!productimgs)
                    productimgs += $(this).data("id-product");
                else
                    productimgs += "," + $(this).data("id-product");
            });
            if (productimgs) {
                this.requestData += '&productids=' + productimgs;
            }
            return false;
        }
    };
}(jQuery));

