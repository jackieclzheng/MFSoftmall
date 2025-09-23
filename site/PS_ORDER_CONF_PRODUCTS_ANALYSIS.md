# PrestaShop Order Confirmation Email Products Variable Analysis and Fix Guide

## 📋 Document Overview

This document provides a deep analysis of how PrestaShop's native code organizes the `{products}` variable in the `order_conf.html` email template, along with fix recommendations for the custom module `modules/tinlike/controllers/front/paymentorder.php`.

## 🔍 Native Implementation Analysis

### Complete Call Chain

```
PaymentModule::validateOrder() 
→ Build $product_var_tpl_list array
→ getEmailTemplateContent('order_conf_product_list.tpl', Mail::TYPE_HTML, $product_var_tpl_list)
→ Smarty template rendering generates HTML
→ $data['{products}'] = $product_list_html
→ Mail::Send() performs template variable replacement
→ Email template {products} is replaced with HTML content
```

### Key Code Locations

1. **Main Logic**: `/classes/PaymentModule.php` lines 466-519
2. **Template Rendering**: `/classes/PaymentModule.php` lines 996-1014
3. **Product List Template**: `/mails/[language]/order_conf_product_list.tpl`
4. **Email Sending**: `/classes/Mail.php` lines 87-390

### Native Data Structure

Standard product data structure:
```php
$product_var_tpl = array(
    'reference' => $product['reference'],           // Product reference number
    'name' => $product['name'] . (isset($product['attributes']) ? ' - ' . $product['attributes'] : ''),  // Product name
    'unit_price' => Tools::displayPrice($product_price, $this->context->currency, false), // Formatted unit price
    'price' => Tools::displayPrice($product_price * $product['quantity'], $this->context->currency, false), // Formatted total price
    'quantity' => $product['quantity'],              // Quantity
    'customization' => array()                        // Customization data
);
```

### Template Rendering Core

```php
protected function getEmailTemplateContent($template_name, $mail_type, $var) {
    // Key: Assign product array as 'list' variable for template use
    $this->context->smarty->assign('list', $var);
    return $this->context->smarty->fetch($default_mail_template_path);
}
```

### Generated HTML Structure

Native implementation generates HTML table structure:
```html
<tr>
    <td style="border:1px solid #D6D4D4;">
        <table class="table">
            <tr>
                <td width="10">&nbsp;</td>
                <td><font size="2" face="Open-sans, sans-serif" color="#555454">
                    {$product['reference']}  <!-- Reference -->
                </font></td>
                <td width="10">&nbsp;</td>
            </tr>
        </table>
    </td>
    
    <!-- Product name, unit price, quantity, total price columns -->
    <!-- Each field has similar nested table structure -->
    
</tr>
```

## ❌ Current Module Issues Analysis

### Issue 1: Wrong Variable Names
```php
// ❌ Wrong
'{product}' => json_encode($summary['products'], JSON_UNESCAPED_UNICODE),
'{discount}' => json_encode($summary['discounts'], JSON_UNESCAPED_UNICODE)

// ✅ Correct
'{products}' => $product_list_html,
'{discounts}' => $cart_rules_list_html
```

### Issue 2: Wrong Data Format
- **Current**: Uses JSON format
- **Should**: Use pre-rendered HTML strings

### Issue 3: Missing Total Variables
```php
// Missing variables
'{total_products}' => Tools::displayPrice($order->total_paid - $order->total_shipping - $order->total_wrapping + $order->total_discounts, $this->context->currency, false),
'{total_discounts}' => Tools::displayPrice($order->total_discounts, $this->context->currency, false)
```

### Issue 4: Not Using Native Template System
- Currently encodes JSON directly
- Should use `getEmailTemplateContent()` method

## 🔧 Fix Recommendations

### Solution Overview

Need to refactor email sending logic in `modules/tinlike/controllers/front/paymentorder.php` to follow PrestaShop native implementation pattern.

### Detailed Fix Steps

#### 1. Refactor Product Data Processing
```php
// Add this code before email sending
$product_var_tpl_list = array();
$virtual_product = true;

// Get order product list
$order_products = $order->getProducts();

foreach ($order_products as $product) {
    // Calculate prices (tax included and excluded)
    $price = Product::getPriceStatic(
        (int)$product['id_product'], 
        false, 
        ($product['id_product_attribute'] ? (int)$product['id_product_attribute'] : null), 
        6, 
        null, 
        false, 
        true, 
        $product['product_quantity']
    );
    
    $price_wt = Product::getPriceStatic(
        (int)$product['id_product'], 
        true, 
        ($product['id_product_attribute'] ? (int)$product['id_product_attribute'] : null), 
        2, 
        null, 
        false, 
        true, 
        $product['product_quantity']
    );

    $product_price = Product::getTaxCalculationMethod() == PS_TAX_EXC ? 
        Tools::ps_round($price, 2) : $price_wt;

    // Build standard product data array
    $product_var_tpl = array(
        'reference' => $product['product_reference'],
        'name' => $product['product_name'] . (isset($product['product_attributes']) ? ' - ' . $product['product_attributes'] : ''),
        'unit_price' => Tools::displayPrice($product_price, $this->context->currency, false),
        'price' => Tools::displayPrice($product_price * $product['product_quantity'], $this->context->currency, false),
        'quantity' => $product['product_quantity'],
        'customization' => array()
    );
    
    $product_var_tpl_list[] = $product_var_tpl;
    
    // Check if virtual product
    if (!$product['is_virtual']) {
        $virtual_product &= false;
    }
}
```

#### 2. Use Native Template System
```php
// Generate product list HTML
$product_list_html = '';
$product_list_txt = '';

if (count($product_var_tpl_list) > 0) {
    $product_list_html = $this->getEmailTemplateContent(
        'order_conf_product_list.tpl', 
        Mail::TYPE_HTML, 
        $product_var_tpl_list
    );
    
    $product_list_txt = $this->getEmailTemplateContent(
        'order_conf_product_list.txt', 
        $product_var_tpl_list
    );
}
```

#### 3. Refactor Template Variables
```php
// Complete template variable array
$templateVars = array(
    // User information
    '{firstname}' => ($id_customer == 0 ? 'Guest' : $this->context->customer->firstname),
    '{lastname}' => ($id_customer == 0 ? 'Customer' : $this->context->customer->lastname),
    '{email}' => $emailAddress,
    
    // Order information
    '{order_name}' => $order->reference,
    '{order_status}' => $order_status->name,
    '{payment}' => $order->payment,
    '{total_paid}' => Tools::displayPrice($order->total_paid, $this->context->currency),
    '{id_order}' => $order->id,
    '{date}' => Tools::displayDate(date('Y-m-d H:i:s')),
    
    // Product and discount info (using native template-generated HTML)
    '{products}' => $product_list_html,
    '{products_txt}' => $product_list_txt,
    
    // Total information
    '{total_products}' => Tools::displayPrice(
        $order->total_paid - $order->total_shipping - $order->total_wrapping + $order->total_discounts, 
        $this->context->currency, 
        false
    ),
    '{total_discounts}' => Tools::displayPrice($order->total_discounts, $this->context->currency, false),
    
    // Shop information
    '{shop_name}' => Configuration::get('PS_SHOP_NAME')
);
```

#### 4. Handle Discount Information
```php
// Get cart rules (discount information)
$cart_rules_list = array();
$cart_rules = $order->getCartRules();

foreach ($cart_rules as $cart_rule) {
    $cart_rules_list[] = array(
        'voucher_name' => $cart_rule['name'],
        'voucher_discount' => Tools::displayPrice($cart_rule['value'], $this->context->currency, false)
    );
}

// Generate discount list HTML
$cart_rules_list_html = '';
$cart_rules_list_txt = '';

if (count($cart_rules_list) > 0) {
    $cart_rules_list_html = $this->getEmailTemplateContent(
        'order_conf_cart_rules.tpl', 
        Mail::TYPE_HTML, 
        $cart_rules_list
    );
    
    $cart_rules_list_txt = $this->getEmailTemplateContent(
        'order_conf_cart_rules.txt', 
        Mail::TYPE_TEXT, 
        $cart_rules_list
    );
}

// Add to template variables
$templateVars['{discounts}'] = $cart_rules_list_html;
$templateVars['{discounts_txt}'] = $cart_rules_list_txt;
```

### Complete Modified Code Structure

```php
// In payment success email sending section
try {
    // 1. Prepare product data
    $product_var_tpl_list = $this->prepareProductDataForEmail($order);
    
    // 2. Generate product list HTML
    $product_list_html = $this->getEmailTemplateContent(
        'order_conf_product_list.tpl', 
        Mail::TYPE_HTML, 
        $product_var_tpl_list
    );
    
    // 3. Prepare discount data
    $cart_rules_list_html = $this->prepareDiscountDataForEmail($order);
    
    // 4. Build complete template variables
    $templateVars = $this->buildEmailTemplateVariables($order, $product_list_html, $cart_rules_list_html);
    
    // 5. Send email
    $mailResult = Mail::Send(
        (int)$this->context->language->id,
        'order_conf',
        'Order Confirmation',
        $templateVars,
        $emailAddress,
        null,
        null,
        null,
        null,
        null,
        _PS_MAIL_DIR_,
        false,
        null,
        $bcc
    );
    
} catch (Exception $e) {
    Logger::addLog("Email sending exception: " . $e->getMessage());
}
```

## 📊 Expected Fix Results

### Pre-fix Issues:
- ❌ `{products}` shows as variable name
- ❌ `{discounts}` shows as variable name  
- ❌ `{total_products}` shows as variable name
- ❌ `{total_discounts}` shows as variable name
- ❌ Product info displays as JSON

### Post-fix Results:
- ✅ `{products}` shows complete product table (reference, product, unit price, quantity, total)
- ✅ `{discounts}` shows discount information
- ✅ `{total_products}` shows merchandise total
- ✅ `{total_discounts}` shows discount total
- ✅ Format consistent with PrestaShop native emails

## 🔐 Important Notes

1. **Compatibility**: Ensure modified code is compatible with existing payment flow
2. **Performance**: Native implementation has extensive optimizations, maintain performance
3. **Testing**: Need thorough testing of different product types and discount scenarios after modification
4. **Multi-language**: Ensure support for multi-language email templates
5. **Backup**: Always backup original files before modification

## 🚨 Field Value Swapping Issue Analysis

### Problem Description
After implementing the native PrestaShop email format fix, testing revealed that the discount values and individual product values in email templates are swapped - the discount field shows individual product values, while the individual product field shows discount values.

### Root Cause Analysis

#### Template Field Name Mismatch
**Critical Discovery**: Incorrect field name mapping between generated data and template expectations.

**Template Expectations**:
- **Product Template** (`mails/en/order_conf_product_list.tpl`):
  ```smarty
  {$product['unit_price']}   // Unit price
  {$product['price']}        // Total price
  ```

- **Discount Template** (`mails/en/order_conf_cart_rules.tpl`):
  ```smarty  
  {$cart_rule['voucher_name']}     // Discount name
  {$cart_rule['voucher_reduction']} // Discount amount
  ```

**Current Code Implementation**:
```php
// Product data (✅ Correct field names)
$product_var_tpl = array(
    'reference' => $reference,
    'name' => $name,
    'unit_price' => Tools::displayPrice($unit_price, $currency, false),
    'price' => Tools::displayPrice($total_price, $currency, false),
    'quantity' => $quantity,
    'customization' => array()
);

// Discount data (❌ Wrong field name)
$cart_rules_list[] = array(
    'voucher_name' => $cart_rule['name'],
    'voucher_discount' => Tools::displayPrice($cart_rule['value'], $currency, false)
    // ^^^ Should be 'voucher_reduction' to match template
);
```

#### The Swapping Mechanism

**What's Happening**:
1. **Discount template** tries to access `{$cart_rule['voucher_reduction']}` 
2. **Discount data** provides `'voucher_discount'` (non-existent field)  
3. **Smarty** finds mismatch and renders empty/nothing for discount amount
4. **Product data** is correctly formatted with expected field names
5. **Result**: Values appear "swapped" because discount field shows nothing while product fields work correctly

#### Specific Technical Details

**Location**: `modules/tinlike/controllers/front/paymentorder.php` lines 1051-1054:
```php
$cart_rules_list[] = array(
    'voucher_name' => $cart_rule['name'],
    'voucher_discount' => Tools::displayPrice($cart_rule['value'], $this->context->currency, false)
);
```

**Template accessing**: `{$cart_rule['voucher_reduction']}` in `order_conf_cart_rules.tpl`

**Field name mismatch**: `'voucher_discount'` vs `'voucher_reduction'`

### Impact on Email Templates

1. **Discount Field Empty**: `{discounts}` shows blank or incorrect values due to field name mismatch
2. **Product Fields Work**: `{products}` displays correctly with proper field names
3. **Apparent Swapping**: User perception that values are swapped, but actually discount data not reaching template

### Quick Fix Solution

Change line 1053 in paymentorder.php:
```php
// FROM
'voucher_discount' => Tools::displayPrice($cart_rule['value'], $currency, false)

// TO
'voucher_reduction' => Tools::displayPrice($cart_rule['value'], $currency, false)
```

This aligns the data field name with template expectation (`voucher_reduction`).

### Long-term Solution

Implement data mapping layer to ensure template variable consistency:
```php
$dataMapping = array(
    'voucher_name' => $cart_rule['name'],
    'voucher_reduction' => Tools::displayPrice($cart_rule['value'], $currency, false),
    'voucher_type' => $cart_rule['type'], // Additional fields as needed
);
```

### Testing Recommendation

After field name fix:
1. Verify `{discounts}` displays actual discount names and amounts
2. Confirm `{products}` continues working with product details
3. Test with multiple discount codes/cart rules
4. Validate total calculations remain correct

This analysis identifies the specific field naming issue causing the perceived value swapping in email templates.

## 🎯 Summary

PrestaShop native implementation uses layered architecture:
- **Data Layer**: `validateOrder()` builds standardized product array
- **Template Layer**: `getEmailTemplateContent()` uses Smarty to render HTML
- **Replacement Layer**: `Mail::Send()` performs string replacement

The core of the fix is following native patterns: using correct variable names and data formats, and fully utilizing the existing template system. This not only solves the problem but also maintains consistency with PrestaShop native behavior.