{foreach $list as $product}
<tr>
    <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
        <font size="2" face="Open-sans, sans-serif" color="#555454">
            {$product['order_reference']}
        </font>
    </td>
    <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
        <font size="2" face="Open-sans, sans-serif" color="#555454">
            <strong>{$product['name']}</strong>
        </font>
    </td>
    <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
        <font size="2" face="Open-sans, sans-serif" color="#555454">
            {$product['unit_price']}
        </font>
    </td>
    <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
        <font size="2" face="Open-sans, sans-serif" color="#555454">
            {$product['quantity']}
        </font>
    </td>
    <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
        <font size="2" face="Open-sans, sans-serif" color="#555454">
            {$product['price']}
        </font>
    </td>
</tr>
    {foreach $product['customization'] as $customization}
        <tr>
            <td colspan="2" style="border:1px solid #D6D4D4; text-align: center;" align="center">
                <font size="2" face="Open-sans, sans-serif" color="#555454">
                    <strong>{$product['name']}</strong><br>
                    {$customization['customization_text']}
                </font>
            </td>
            <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
                <font size="2" face="Open-sans, sans-serif" color="#555454">
                    {$product['unit_price']}
                </font>
            </td>
            <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
                <font size="2" face="Open-sans, sans-serif" color="#555454">
                    {$customization['customization_quantity']}
                </font>
            </td>
            <td style="border:1px solid #D6D4D4; text-align: center;" align="center">
                <font size="2" face="Open-sans, sans-serif" color="#555454">
                    {$customization['quantity']}
                </font>
            </td>
        </tr>
    {/foreach}
{/foreach}
