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
				<option value="manufacturer" selected>Select Manufacturer</option>
				<option value="Audi">Audi</option>
				<option value="BMW">BMW</option>
				<option value="Nissan">Nissan</option>
				<option value="Volkswagen">Volkswagen</option>
				<option value="Other">Other</option>
			</select>
			<select name="model">
				<option value="model" selected>Select Model</option>
				<option value="Butgatti">Butgatti</option>
				<option value="Mercedes">Mercedes AMG</option>
				<option value="BMW-series">BMW series</option>
				<option value="Audi-R">Audi R</option>
				<option value="Lamborghini">Lamborghini</option>
				<option value="Other">Other</option>
			</select>
			<select name="price">
				<option value="price" selected>Select Price</option>
				<option value="0">$20.00 - $50.00</option>
				<option value="1">$50.00 - $100.00</option>
				<option value="2">$100.00 - $200.00</option>
				<option value="3">$200.00 - $300.00</option>
				<option value="5">$300.00 - $400.00</option>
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
			<input type="submit" value="Filter Vehicles  > "/>
		</form>
	</div>
</div>