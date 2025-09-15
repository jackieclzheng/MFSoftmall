<?php
// Final test for OrderHistory addWithemail
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(dirname(__FILE__).'/config/config.inc.php');

echo "=== Final OrderHistory addWithemail Test ===\n";

$db = Db::getInstance();

// Use specific order 1242
$testOrderId = 1242;
$paymentStateId = Configuration::get('PS_OS_PAYMENT');

echo "Testing order ID: $testOrderId\n";
echo "Payment state ID: $paymentStateId\n\n";

// Get order details
$order = $db->getRow("SELECT o.id_order, o.reference, o.current_state, o.id_customer, od.customer_email 
                      FROM ps_orders o 
                      LEFT JOIN ps_order_detail od ON o.id_order = od.id_order 
                      WHERE o.id_order = $testOrderId");

echo "Order details:\n";
print_r($order);

// Check payment state config and enable send_email if needed
$paymentState = $db->getRow("SELECT id_order_state, template, send_email 
                             FROM ps_order_state 
                             WHERE id_order_state = $paymentStateId");

echo "Payment state config:\n";
print_r($paymentState);

if ($paymentState['send_email'] != 1) {
    echo "Enabling send_email for payment state...\n";
    $db->execute("UPDATE ps_order_state SET send_email = 1 WHERE id_order_state = $paymentStateId");
}

// Check Chinese language
$chineseId = Language::getIdByIso('zh');
echo "Chinese language ID: " . ($chineseId ?: 'NOT_FOUND') . "\n\n";

echo "=== Running addWithemail test ===\n";

try {
    $history = new OrderHistory();
    $history->id_order = $testOrderId;
    $history->id_order_state = $paymentStateId;
    $history->id_employee = 0;
    
    echo "Calling addWithemail...\n";
    $result = $history->addWithemail(true);
    
    echo "Result: " . ($result ? 'TRUE' : 'FALSE') . "\n";
    echo "Check PrestaShop logs for details\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== Test completed ===\n";
?>