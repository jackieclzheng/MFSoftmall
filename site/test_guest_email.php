<?php
// Test OrderHistory addWithemail for guest orders
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(dirname(__FILE__).'/config/config.inc.php');

echo "=== Testing OrderHistory addWithemail for Guest Orders ===\n";

$db = Db::getInstance();

// Get order details including guest email from order_detail table
$orderSql = "SELECT o.id_order, o.reference, o.current_state, o.id_customer, o.id_lang,
             od.customer_email, od.customer_fname, od.customer_lname,
             os.template, os.send_email, os.id_order_state as state_id, osl.name as state_name
             FROM " . _DB_PREFIX_ . "orders o 
             LEFT JOIN " . _DB_PREFIX_ . "order_detail od ON o.id_order = od.id_order
             LEFT JOIN " . _DB_PREFIX_ . "order_state os ON o.current_state = os.id_order_state
             LEFT JOIN " . _DB_PREFIX_ . "order_state_lang osl ON os.id_order_state = osl.id_order_state AND osl.id_lang = 1
             WHERE o.id_customer = 0
             ORDER BY o.date_add DESC LIMIT 1";

$orders = $db->executeS($orderSql);

echo "Found guest orders:\n";
foreach ($orders as $order) {
    echo "ID: {$order['id_order']}, Reference: {$order['reference']}, Email: {$order['customer_email']}\n";
    echo "State: {$order['state_id']} ({$order['state_name']}), Template: {$order['template']}, SendEmail: {$order['send_email']}\n";
}
echo "\n";

if (empty($orders)) {
    echo "No guest orders found\n";
    exit;
}

$testOrder = $orders[0];
echo "Testing with guest order {$testOrder['reference']} (ID: {$testOrder['id_order']})\n";
echo "Guest email: {$testOrder['customer_email']}\n\n";

// Get payment state ID  
$paymentStateId = Configuration::get('PS_OS_PAYMENT');
echo "Payment state ID: " . $paymentStateId . "\n";

// Check payment state config
$paymentStateSql = "SELECT os.id_order_state, os.template, os.send_email, osl.name 
                    FROM " . _DB_PREFIX_ . "order_state os 
                    LEFT JOIN " . _DB_PREFIX_ . "order_state_lang osl ON os.id_order_state = osl.id_order_state 
                    WHERE os.id_order_state = " . (int)$paymentStateId . " AND osl.id_lang = 1";
$paymentState = $db->getRow($paymentStateSql);
echo "Payment state config:\n";
print_r($paymentState);

// Check Chinese language
$chineseId = Language::getIdByIso('zh');
echo "Chinese language ID: " . ($chineseId ?: 'NOT_FOUND') . "\n\n";

// Check if payment state has send_email enabled
if ($paymentState['send_email'] != 1) {
    echo "WARNING: Payment state send_email is {$paymentState['send_email']}, enabling it for test...\n";
    $db->execute("UPDATE " . _DB_PREFIX_ . "order_state SET send_email = 1 WHERE id_order_state = " . (int)$paymentStateId);
    echo "Updated send_email to 1 for payment state\n\n";
}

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
    
    echo "=== Check logs ===\n";
    echo "Please check PrestaShop logs for detailed execution information\n";
    
    // Also check if order_history was created
    $historyCheck = $db->getValue("SELECT id_order_history FROM " . _DB_PREFIX_ . "order_history WHERE id_order = " . (int)$testOrder['id_order'] . " AND id_order_state = " . (int)$paymentStateId . " ORDER BY date_add DESC LIMIT 1");
    echo "New order_history ID: " . ($historyCheck ?: 'NOT_CREATED') . "\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== Test completed ===\n";
?>