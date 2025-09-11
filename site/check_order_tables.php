<?php
require_once './config/config.inc.php';

echo "Checking order tables for KHXBRCBBX\n";
echo "====================================\n\n";

$db = Db::getInstance();
$orderNumber = 'KHXBRCBBX';

echo "1. Checking ps_orders table:\n";
$orderSql = "SELECT * FROM ps_orders WHERE reference = '" . pSQL($orderNumber) . "'";
$orderResult = $db->getRow($orderSql);

if ($orderResult) {
    echo "Found order with " . count($orderResult) . " fields:\n";
    foreach ($orderResult as $field => $value) {
        if (strpos(strtolower($field), 'email') !== false || $field === 'id_customer' || $field === 'current_state') {
            echo "- $field: $value\n";
        }
    }
} else {
    echo "Order not found!\n";
}

echo "\n2. Checking ps_order_detail table:\n";
$detailSql = "SELECT * FROM ps_order_detail WHERE id_order = 1207 LIMIT 1";
$detailResult = $db->getRow($detailSql);

if ($detailResult) {
    echo "Found order detail record\n";
    foreach ($detailResult as $field => $value) {
        if (strpos(strtolower($field), 'email') !== false) {
            echo "- $field: [$value]\n";
        }
    }
} else {
    echo "Order detail not found!\n";
}

echo "\n3. Let me try a different approach - check all order detail fields:\n";
$allDetailSql = "SHOW COLUMNS FROM ps_order_detail";
$columns = $db->executeS($allDetailSql);
echo "ps_order_detail table columns:\n";
foreach ($columns as $col) {
    echo "- " . $col['Field'] . "\n";
}

echo "\nDone.\n";
?>