<?php

require_once './config/config.inc.php';

echo "Test Improved OrderHistory Method\n";
echo "=================================\n\n";

// Test the improved method from updateorderstatus.php
$orderNumber = 'IJUNIMZDX';
$orderId = 1229;

echo "Testing order: $orderNumber (ID: $orderId)\n\n";

// Step 1: Reset order to preparation state for testing
echo "Step 1: Reset order to preparation state\n";
$db = Db::getInstance();
$resetSql = "UPDATE ps_orders SET current_state = 3 WHERE id_order = $orderId";
$resetResult = $db->execute($resetSql);

if (!$resetResult) {
    echo "ERROR: Failed to reset order state\n";
    exit;
}
echo "Order reset to preparation state\n\n";

// Step 2: Get order template (like updateorderstatus.php does)
echo "Step 2: Get order template\n";
$templateSql = 'SELECT o.id_order, osl.template 
    FROM ps_orders o
    LEFT JOIN ps_order_state_lang osl 
    ON o.current_state = osl.id_order_state
    WHERE o.id_order = ' . $orderId . ' 
    AND osl.id_lang = 1';

$order = $db->getRow($templateSql);
echo "Order template: " . ($order['template'] ?: 'NULL') . "\n\n";

// Step 3: Apply the improved method
if ($order['template'] == 'preparation') {
    echo "Step 3: Update order using improved method\n";
    
    try {
        // Use OrderHistory with the improved approach
        $history = new OrderHistory();
        $history->id_order = $orderId;
        
        // Set new state
        $paymentStateId = Configuration::get('PS_OS_PAYMENT');
        echo "Payment state ID: $paymentStateId\n";
        
        // Change order state
        $history->changeIdOrderState($paymentStateId, $orderId);
        
        // Add history with email
        echo "Adding history record with email...\n";
        $result = $history->addWithemail(true);
        
        if ($result) {
            echo "SUCCESS: Order updated with improved method!\n";
        } else {
            echo "ERROR: Failed to update order\n";
        }
        
    } catch (Exception $e) {
        echo "EXCEPTION: " . $e->getMessage() . "\n";
    }
    
} else {
    echo "Order is not in preparation state: " . $order['template'] . "\n";
}

// Step 4: Verify results
echo "\nStep 4: Verify results\n";
$verifyOrderSql = "SELECT current_state FROM ps_orders WHERE id_order = $orderId";
$currentState = $db->getValue($verifyOrderSql);
echo "Current order state: $currentState\n";

$verifyHistorySql = "SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY date_add DESC LIMIT 1";
$latestHistory = $db->getRow($verifyHistorySql);
echo "Latest history: State = " . ($latestHistory['id_order_state'] ?: 'none') . ", Date = " . ($latestHistory['date_add'] ?: 'none') . "\n";

echo "\nTest completed!\n";

?>