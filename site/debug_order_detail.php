<?php
require_once './config/config.inc.php';

$db = Db::getInstance();

echo "Debugging order detail for KHXBRCBBX (ID: 1207)\n";
echo "===============================================\n\n";

$detailSql = "SELECT id_order_detail, id_order, customer_email, product_name FROM ps_order_detail WHERE id_order = 1207";
$detailResults = $db->executeS($detailSql);

if ($detailResults) {
    echo "Found " . count($detailResults) . " detail records:\n";
    foreach ($detailResults as $detail) {
        echo "- Detail ID: " . $detail['id_order_detail'] . "\n";
        echo "  Email: [" . $detail['customer_email'] . "]\n";
        echo "  Product: " . substr($detail['product_name'], 0, 50) . "\n\n";
    }
    
    if (!empty($detailResults[0]['customer_email'])) {
        echo "Using email: " . $detailResults[0]['customer_email'] . "\n";
    }
} else {
    echo "No order detail records found for order ID 1207\n";
    
    $anyDetailSql = "SELECT COUNT(*) as count FROM ps_order_detail WHERE id_order = 1207";
    $count = $db->getValue($anyDetailSql);
    echo "Total detail records count: $count\n";
}
?>