<?php /*%%SmartyHeaderCode:1193123840564037294a9692-02683332%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6b2a31c361f0e04ad7496b4e3b340a5658e50062' => 
    array (
      0 => '/home/wwwroot/www.minteche.com/themes/jms_auto/modules/blockcategories/blockcategories.tpl',
      1 => 1439983201,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1193123840564037294a9692-02683332',
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_56702560bde426_20574919',
  'has_nocache_code' => false,
  'cache_lifetime' => 31536000,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_56702560bde426_20574919')) {function content_56702560bde426_20574919($_smarty_tpl) {?><script type="text/javascript">/* <![CDATA[ */;jQuery(function($){"use strict";$(".expander-list").find("ul").hide().end().find(" .expander").text("+").end().find(".active").each(function(){$(this).parents("li ").each(function(){var $this=$(this),$ul=$this.find("> ul"),$name=$this.find("> .name a"),$expander=$this.find("> .name .expander");$ul.show();$name.css("font-weight","bold");$expander.html("&minus;")})}).end().find(" .expander").each(function(){var $this=$(this),hide=$this.text()==="+",$ul=$this.parent(".name").next("ul"),$name=$this.next("a");$this.click(function(){if($ul.css("display")=="block")$ul.slideUp("slow");else $ul.slideDown("slow");$(this).html(hide?"&minus;":"+");$name.css("font-weight",hide?"700":"normal");hide=!hide})})});/* ]]> */</script><div class="section-divider"></div><?php }} ?>
