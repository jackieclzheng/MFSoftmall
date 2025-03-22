{*
 * @package Jms Custom Html
 * @version 1.0
 * @Copyright (C) 2009 - 2014 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
*}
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
</div>