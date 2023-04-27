<?php /*%%SmartyHeaderCode:1586257b7f82233eb16-65315224%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '207770979a5f989f0ac7f3cb7a04d62ac6193b33' => 
    array (
      0 => 'E:\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\modules\\blockcategories\\blockcategories.tpl',
      1 => 1439983201,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1586257b7f82233eb16-65315224',
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_5880bc4bab64c4_81797895',
  'has_nocache_code' => false,
  'cache_lifetime' => 31536000,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5880bc4bab64c4_81797895')) {function content_5880bc4bab64c4_81797895($_smarty_tpl) {?><script type="text/javascript">/* <![CDATA[ */;jQuery(function($){"use strict";$(".expander-list").find("ul").hide().end().find(" .expander").text("+").end().find(".active").each(function(){$(this).parents("li ").each(function(){var $this=$(this),$ul=$this.find("> ul"),$name=$this.find("> .name a"),$expander=$this.find("> .name .expander");$ul.show();$name.css("font-weight","bold");$expander.html("&minus;")})}).end().find(" .expander").each(function(){var $this=$(this),hide=$this.text()==="+",$ul=$this.parent(".name").next("ul"),$name=$this.next("a");$this.click(function(){if($ul.css("display")=="block")$ul.slideUp("slow");else $ul.slideDown("slow");$(this).html(hide?"&minus;":"+");$name.css("font-weight",hide?"700":"normal");hide=!hide})})});/* ]]> */</script><div class="section-divider"></div><?php }} ?>
