<?php /*%%SmartyHeaderCode:1003163290643df1ff6c4643-84661808%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '357363ad7cb636e0b2f70e480a384dfb3ce0e9fd' => 
    array (
      0 => '/Users/jackiezheng/MAMPMinteche/themes/jms_auto/modules/blockcategories/blockcategories.tpl',
      1 => 1439983202,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1003163290643df1ff6c4643-84661808',
  'variables' => 
  array (
    'blockCategTree' => 0,
    'child' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_643df1ff7ef261_67243507',
  'cache_lifetime' => 31536000,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_643df1ff7ef261_67243507')) {function content_643df1ff7ef261_67243507($_smarty_tpl) {?><script type="text/javascript">/* <![CDATA[ */;jQuery(function($){"use strict";$(".expander-list").find("ul").hide().end().find(" .expander").text("+").end().find(".active").each(function(){$(this).parents("li ").each(function(){var $this=$(this),$ul=$this.find("> ul"),$name=$this.find("> .name a"),$expander=$this.find("> .name .expander");$ul.show();$name.css("font-weight","bold");$expander.html("&minus;")})}).end().find(" .expander").each(function(){var $this=$(this),hide=$this.text()==="+",$ul=$this.parent(".name").next("ul"),$name=$this.next("a");$this.click(function(){if($ul.css("display")=="block")$ul.slideUp("slow");else $ul.slideDown("slow");$(this).html(hide?"&minus;":"+");$name.css("font-weight",hide?"700":"normal");hide=!hide})})});/* ]]> */</script><div class="section-divider"></div><?php }} ?>
