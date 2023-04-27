<?php /* Smarty version Smarty-3.1.19, created on 2016-08-15 05:00:30
         compiled from "C:\inetpub\wwwroot\com\www.minteche.com\themes\jms_auto\modules\jmscustomhtmltopsl\jmscustomhtmltopsl.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2064857b184ae283181-69795320%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e77140587f568fc74b475fb5862bc98e8bd01aeb' => 
    array (
      0 => 'C:\\inetpub\\wwwroot\\com\\www.minteche.com\\themes\\jms_auto\\modules\\jmscustomhtmltopsl\\jmscustomhtmltopsl.tpl',
      1 => 1441210617,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2064857b184ae283181-69795320',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_57b184ae2d19a4_81209216',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57b184ae2d19a4_81209216')) {function content_57b184ae2d19a4_81209216($_smarty_tpl) {?>
<div class="jms_select">
	<div class="container">
		<form action="index.php?controller=search&orderby=position&orderway=desc&search_query=blou" method= post name="select"> 
			<select name="manufacturer">
				<option value="manufacturer" selected>Minteche</option>
				
                
			</select>
			<select name="model">
				<option value="model" selected>Select Model</option>
				<option value="Butgatti">PE Series Jaw Crusher</option>
				<option value="Mercedes">PEX Series Jaw Crusher</option>
				<option value="BMW-series">PF Series Impact Crusher</option>
				<option value="Audi-R">SG Series Cone Crusher</option>
				<option value="Lamborghini">H Series Cone Crusher</option>
				<option value="Other">Other</option>
			</select>
			<select name="price">
				<option value="price" selected>Select Price</option>
				<option value="0">$2000.00 - $5000.00</option>
				<option value="1">$5000.00 - $10000.00</option>
				<option value="2">$10000.00 - $20000.00</option>
				<option value="3">$20000.00 - $30000.00</option>
				<option value="5">$30000.00 - $40000.00</option>
			</select>
			<select name="Year">
				<option value="Year" selected>Select Year</option>
				<option value="1995">1995</option>
				<option value="1995">1995</option>
				<option value="2007">2007</option>
				<option value="2008">2008</option>
				<option value="2012">2012</option>
				<option value="2014">2014</option>
			</select>
			<input type="submit" value="Filter Products > "/>
		</form>
	</div>
</div><?php }} ?>
