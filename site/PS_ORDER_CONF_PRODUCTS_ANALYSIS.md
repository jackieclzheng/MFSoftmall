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


## 🛠 实操修改建议（中文）

以下为最小且可落地的修改建议，仅说明改哪里与如何改，不直接改代码。

### 1) 邮件模板表头去除“订单号”列

- 文件：`mails/zh/order_conf.html`
- 位置：产品汇总表头（约 L109-L114）
- 原因：`{products}` 是预渲染HTML块，不包含“订单号”列；订单号已在“订单详细”中由 `{order_name}` 显示。
- 建议：删除“订单号”这列的 `<th>`，保留“产品 / 单价 / 数量 / 总价”。

示例（说明性片段，按你文件实际行号定位）：

```html
<!-- 删除这一行 -->
<th ...>订单号</th>

<!-- 保留这四列 -->
<th ...>产品</th>
<th ...>单价</th>
<th ...>数量</th>
<th ...>总价</th>
```

### 2) 控制器里折扣/运费/包装金额不要赋值为 `$amount_paid`

- 文件：`modules/tinlike/controllers/front/paymentorder.php`
- 位置A（折扣）：约 L694-L701 一带
  - 问题：`total_discounts_tax_excl`、`total_discounts_tax_incl`、`total_discounts` 被设成 `$amount_paid`。
  - 建议：若无优惠券，改为 `0`；若有，按真实计算（可使用注释里原生API示例）。

- 位置A（运费/包装）：约 L702-L709、L713-L719 一带
  - 问题：`total_shipping_*`、`total_wrapping_*` 被设成 `$amount_paid`。
  - 建议：若无运费/包装，改为 `0`；若有，按真实计算。并确保：
    - `total_shipping = total_shipping_tax_incl`
    - `total_wrapping = total_wrapping_tax_incl`
    - `total_discounts = total_discounts_tax_incl`

说明性对照（请据此替换为你的真实计算或置零）：

```php
// 原（问题）：
$order->total_discounts_tax_excl = $amount_paid;
$order->total_discounts_tax_incl = $amount_paid;
$order->total_discounts = $order->total_discounts_tax_incl;

$order->total_shipping_tax_excl = $amount_paid;
$order->total_shipping_tax_incl = $amount_paid;
$order->total_shipping = $order->total_shipping_tax_incl;

$order->total_wrapping_tax_excl = $amount_paid;
$order->total_wrapping_tax_incl = $amount_paid;
$order->total_wrapping = $order->total_wrapping_tax_incl;

// 建议（无则置0，有则按真实计算）：
$order->total_discounts_tax_excl = 0; // 或真实折扣(不含税)
$order->total_discounts_tax_incl = 0; // 或真实折扣(含税)
$order->total_discounts = $order->total_discounts_tax_incl;

$order->total_shipping_tax_excl = 0; // 或真实运费(不含税)
$order->total_shipping_tax_incl = 0; // 或真实运费(含税)
$order->total_shipping = $order->total_shipping_tax_incl;

$order->total_wrapping_tax_excl = 0; // 或真实包装费(不含税)
$order->total_wrapping_tax_incl = 0; // 或真实包装费(含税)
$order->total_wrapping = $order->total_wrapping_tax_incl;
```

### 3) 折扣列表字段名与模板对齐

- 文件：`modules/tinlike/controllers/front/paymentorder.php`
- 位置B：约 L1051-L1054
- 问题：使用了 `voucher_discount`，而模板 `order_conf_cart_rules.tpl` 期望 `voucher_reduction`。
- 建议：把键名改为 `voucher_reduction`。

说明性对照：

```php
// 原（问题）：
$cart_rules_list[] = array(
  'voucher_name' => $cart_rule['name'],
  'voucher_discount' => Tools::displayPrice($cart_rule['value'], $this->context->currency, false)
);

// 建议（修正）：
$cart_rules_list[] = array(
  'voucher_name' => $cart_rule['name'],
  'voucher_reduction' => Tools::displayPrice($cart_rule['value'], $this->context->currency, false)
);
```

### 4) 总计区域变量来源核对

- 文件：`mails/zh/order_conf.html`（总计区域，约 L145 与 L173）
- `{total_products}`、`{total_discounts}` 为控制器传入的已格式化价格字符串。
- 只要第2步金额来源修正，这里会自动显示正确小计与折扣。

### 5) 订单号的正确展示位置

- 文件：`mails/zh/order_conf.html`（“订单详细”区，约 L93）
- `{order_name}` 已正确显示订单号；无需在产品表格中重复增加一列。

---

以上改动为“最小必要集”，先确保金额语义与模板字段对齐，再考虑是否自定义 `{products}` 子模板结构。这样能解决“订单号列无值”和“折扣显示为产品价”的两大问题。 


## 📐 表头与数据不对齐的原因与修复建议

### 现象
邮件里“订单号 / 产品 / 单价 / 数量 / 总价”的表头与下方产品行对不齐，出现空白或错位。

### 根因
- `mails/zh/order_conf_product_list.tpl` 原本第一列输出的是 `{$product['reference']}`（产品参考号）。
- 我们为了显示订单号，新增了首列 `{$product['order_reference']}`，但没有移除原“参考”列，因此子模板现在有 5+1 列：
  1) 订单号（新增）
  2) 参考（原来第一列）
  3) 产品名称
  4) 单价
  5) 数量
  6) 总价
- 而 `mails/zh/order_conf.html` 的表头只有 5 列：
  1) 订单号
  2) 产品
  3) 单价
  4) 数量
  5) 总价
  与子模板的列数不一致，导致显示错位。

### 修复思路（两选一）
- 方案A（推荐）：在 `mails/zh/order_conf_product_list.tpl` 移除"参考"这一整列，仅保留 5 列：订单号 / 产品 / 单价 / 数量 / 总价。这样无需改邮件表头。
- 方案B：在 `mails/zh/order_conf.html` 的表头恢复"参考"列，使表头变为 6 列，与子模板保持一致。但这会改变整体布局，不推荐。

### 已修复
- 已按方案A执行：删除了 `mails/zh/order_conf_product_list.tpl` 中的"参考"列（`{$product['reference']}`），现在子模板只有 5 列，与表头完全对齐。

### 结构关系补充
- `mails/zh/order_conf.html` 在表头后有一行：`<td colspan="5">{products}</td>`。`{products}` 内部会渲染为一个或多个 `<tr>`，每个 `<tr>` 的 `<td>` 数量必须与表头一致才能视觉对齐。因此，子模板列数必须严格匹配表头的列数。


## 🎯 产品行“居中显示”问题与建议

### 现象
邮件中的产品列表行（订单号、产品名称、单价、数量、总价）默认不是居中显示。

### 根因
- `mails/zh/order_conf_product_list.tpl` 的外层数据单元格 `<td>` 仅有边框样式：`style="border:1px solid #D6D4D4;"`，未设置居中。
- 单价、数量、总价列的内层 `<td>` 使用了 `align="right"`，而订单号、产品名称列未设置对齐（默认左对齐），导致整行对齐不一致。
- 邮件客户端对 CSS 支持有限，需优先使用内联样式保证一致显示。

### 建议（保持结构不变，仅统一居中）
- 在子模板 `mails/zh/order_conf_product_list.tpl` 中，为每个外层 `<td>` 增加 `text-align: center;`：
  - 订单号列：约 L3 外层 `<td>`
  - 产品列：约 L16 外层 `<td>`
  - 单价列：约 L29 外层 `<td>`
  - 数量列：约 L42 外层 `<td>`
  - 总价列：约 L55 外层 `<td>`
  示例：`<td style="border:1px solid #D6D4D4; text-align: center;">`

- 同时将内层对齐统一为居中（避免右对齐影响视觉）：
  - 将这些位置的 `align="right"` 改为 `align="center"` 或添加 `style="text-align: center;"`：
    - 单价列内层 `<td>`：约 L33
    - 数量列内层 `<td>`：约 L46
    - 总价列内层 `<td>`：约 L60

### 邮件兼容性提示
- 使用内联 CSS（`style="text-align: center;"`）比依赖全局样式更稳妥。
- 避免复杂的 CSS 选择器；尽量就地设置在每个 `<td>` 上。

## 🔗 “游客追踪”链接跳转到模块页面的方案

### 目标
邮件底部“游客追踪”链接目前使用 `{guest_tracking_url}?id_order={order_name}`，默认指向 PrestaShop 原生的访客跟踪控制器。希望改为跳转到模块页面 `modules/tinlike/views/templates/front/guestordertracking.tpl`。

### 需要具备的模块控制器
- 新增（或确认存在）前台控制器：`modules/tinlike/controllers/front/guestordertracking.php`
  - 在控制器里设置模板：`$this->setTemplate('guestordertracking.tpl');`
  - 模板文件放在：`modules/tinlike/views/templates/front/guestordertracking.tpl`

### 生成跳转链接的方法
- 使用 PrestaShop 的链接生成器：`Link::getModuleLink('tinlike', 'guestordertracking', $params)`
  - 例如：
    - `$link = Context::getContext()->link;`
    - `$url = $link->getModuleLink('tinlike', 'guestordertracking', array('orderNumber' => $order->reference));`
  - 这会生成类似：`/module/tinlike/guestordertracking?orderNumber=XXXX` 的URL，并自动经过路由。

### 在邮件模板中的替换方式
- 在发送邮件前，把生成的 `$url` 放入模板变量，给一个占位符（例如 `{module_guest_tracking_url}`）。
- 修改 `mails/zh/order_conf.html` 的链接为：
  - `<a href="{module_guest_tracking_url}" ...>游客追踪</a>`
- 这样邮件中的“游客追踪”即可跳转到模块页面 `guestordertracking.tpl`。

### 注意
- 邮件中的URL必须是绝对地址（含域名），`Link::getModuleLink` 会基于当前店铺域生成；若存在多店铺或HTTPS强制，请在生成链接的上下文中确认店铺与协议配置正确。