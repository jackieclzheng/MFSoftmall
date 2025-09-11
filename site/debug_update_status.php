<?php
require_once './config/config.inc.php';

echo "Debug updateOrderStatus for KHXBRCBBX\n";
echo "=====================================\n\n";

$orderNumber = 'KHXBRCBBX';
$userId = 0;
$emailAddress = 'jackieclzheng@gmail.com';

$db = Db::getInstance();
$context = Context::getContext();

echo "Step 1: Guest order verification\n";
$orderOnlySql = "SELECT o.id_order, o.current_state FROM ps_orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = 0";
$guestOrderRow = $db->getRow($orderOnlySql);
echo "Guest order found: " . ($guestOrderRow ? 'YES' : 'NO') . "\n";
if ($guestOrderRow) {
    echo "- Order ID: " . $guestOrderRow['id_order'] . "\n";
    echo "- Current State: " . $guestOrderRow['current_state'] . "\n";
}

echo "\nStep 2: Email verification\n";
if ($guestOrderRow) {
    $emailCheckSql = 'SELECT customer_email FROM ps_order_detail WHERE id_order = ' . (int)$guestOrderRow['id_order'] . ' LIMIT 1';
    $emailRow = $db->getRow($emailCheckSql);
    echo "Email found: " . ($emailRow ? 'YES' : 'NO') . "\n";
    if ($emailRow) {
        echo "- Email from DB: [" . $emailRow['customer_email'] . "]\n";
        echo "- Email provided: [" . $emailAddress . "]\n";
        echo "- Match: " . ($emailRow['customer_email'] === $emailAddress ? 'YES' : 'NO') . "\n";
    }
}

echo "\nStep 3: State template check\n";
if ($guestOrderRow && $emailRow && $emailRow['customer_email'] === $emailAddress) {
    $stateTemplateSql = 'SELECT template FROM ps_order_state_lang WHERE id_order_state = ' . (int)$guestOrderRow['current_state'] . ' AND id_lang = ' . (int)$context->language->id . ' LIMIT 1';
    $stateTemplate = $db->getValue($stateTemplateSql);
    echo "State template: " . ($stateTemplate ?: 'NULL') . "\n";
    echo "Language ID: " . $context->language->id . "\n";
    
    if (!$stateTemplate) {
        $stateTemplateSql2 = 'SELECT template FROM ps_order_state WHERE id_order_state = ' . (int)$guestOrderRow['current_state'] . ' LIMIT 1';
        $stateTemplate = $db->getValue($stateTemplateSql2);
        echo "State template from main table: " . ($stateTemplate ?: 'NULL') . "\n";
    }
    
    if (!$stateTemplate && (int)$guestOrderRow['current_state'] === 3) {
        $stateTemplate = 'preparation';
        echo "Assigned preparation template based on state ID\n";
    }
    
    echo "Final template: " . ($stateTemplate ?: 'NULL') . "\n";
    echo "Can update (preparation?): " . ($stateTemplate === 'preparation' ? 'YES' : 'NO') . "\n";
} else {
    echo "Failed verification - cannot proceed\n";
}

echo "\nDone.\n";
?>