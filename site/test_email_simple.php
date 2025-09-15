<?php
// Simple test for OrderHistory addWithemail method
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PrestaShop config
include(dirname(__FILE__).'/config/config.inc.php');

echo "=== Testing OrderHistory addWithemail method ===\n";

$db = Db::getInstance();

// Find recent orders
$orderSql = "SELECT o.id_order, o.reference, o.current_state, o.id_customer, o.id_lang, 
             c.email, c.firstname, c.lastname,
             os.template, os.send_email, os.id_order_state as state_id
             FROM " . _DB_PREFIX_ . "orders o 
             LEFT JOIN " . _DB_PREFIX_ . "customer c ON o.id_customer = c.id_customer 
             LEFT JOIN " . _DB_PREFIX_ . "order_state os ON o.current_state = os.id_order_state
             ORDER BY o.date_add DESC LIMIT 5";

$orders = $db->executeS($orderSql);

echo "Found orders:\n";
foreach ($orders as $order) {
    echo "ID: {$order['id_order']}, Reference: {$order['reference']}, Customer: {$order['email']}, State: {$order['state_id']}, Template: {$order['template']}, SendEmail: {$order['send_email']}\n";
}
echo "\n";

if (empty($orders)) {
    echo "No orders found, exiting test\n";
    exit;
}

// Use first order for testing
$testOrder = $orders[0];
echo "Testing with order {$testOrder['reference']} (ID: {$testOrder['id_order']})\n\n";

// Get payment state ID
$paymentStateId = Configuration::get('PS_OS_PAYMENT');
echo "Payment state ID: " . $paymentStateId . "\n";

// Check payment state config
$paymentStateSql = "SELECT os.id_order_state, os.template, os.send_email, osl.name 
                    FROM " . _DB_PREFIX_ . "order_state os 
                    LEFT JOIN " . _DB_PREFIX_ . "order_state_lang osl ON os.id_order_state = osl.id_order_state 
                    WHERE os.id_order_state = " . (int)$paymentStateId . " AND osl.id_lang = 1";
$paymentState = $db->getRow($paymentStateSql);
echo "Payment state config: " . print_r($paymentState, true) . "\n";

// Check Chinese language
$chineseId = Language::getIdByIso('zh');
echo "Chinese language ID: " . ($chineseId ?: 'NOT_FOUND') . "\n\n";

// Test addWithemail method
echo "=== Testing addWithemail method ===\n";

try {
    // Create OrderHistory object
    $history = new OrderHistory();
    $history->id_order = (int)$testOrder['id_order'];
    $history->id_order_state = (int)$paymentStateId;
    $history->id_employee = 0;
    
    echo "Created OrderHistory object:\n";
    echo "- id_order: " . $history->id_order . "\n";
    echo "- id_order_state: " . $history->id_order_state . "\n";
    echo "- id_employee: " . $history->id_employee . "\n\n";
    
    // Call addWithemail method
    echo "Calling addWithemail method...\n";
    $result = $history->addWithemail(true);
    
    echo "addWithemail result: " . ($result ? 'TRUE' : 'FALSE') . "\n\n";
    
    echo "Check PrestaShop logs for detailed execution info\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== Test completed ===\n";

// Show all order states
echo "\n=== All order states ===\n";
$allStatesSql = "SELECT os.id_order_state, os.template, os.send_email, osl.name 
                 FROM " . _DB_PREFIX_ . "order_state os 
                 LEFT JOIN " . _DB_PREFIX_ . "order_state_lang osl ON os.id_order_state = osl.id_order_state 
                 WHERE osl.id_lang = 1 
                 ORDER BY os.id_order_state";
$allStates = $db->executeS($allStatesSql);
foreach ($allStates as $state) {
    echo "ID: {$state['id_order_state']}, Template: {$state['template']}, SendEmail: {$state['send_email']}, Name: {$state['name']}\n";
}
?>