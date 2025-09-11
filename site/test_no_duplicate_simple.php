<?php

require_once './config/config.inc.php';

echo "Simple No-Duplicate Order Update Test\n";
echo "====================================\n\n";

$orderNumber = 'IJUNIMZDX';
$orderId = 1229;
$emailAddress = 'ghjfg@dsafas.com';

// Step 1: Reset order state for testing
echo "Step 1: Reset to preparation state\n";
$db = Db::getInstance();
$resetSql = "UPDATE ps_orders SET current_state = 3 WHERE id_order = $orderId";
$db->execute($resetSql);
echo "Order reset to preparation\n\n";

// Step 2: Check current history records
echo "Step 2: Current history records\n";
$currentHistorySql = "SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY date_add DESC";
$currentHistory = $db->executeS($currentHistorySql);
foreach ($currentHistory as $record) {
    echo "- State: {$record['id_order_state']}, Date: {$record['date_add']}\n";
}
echo "\n";

// Step 3: Check if payment state (2) already exists
$paymentStateId = 2;
echo "Step 3: Check existing payment state records\n";
$existingPaymentSql = "SELECT id_order_history, date_add FROM ps_order_history WHERE id_order = $orderId AND id_order_state = $paymentStateId ORDER BY date_add DESC LIMIT 1";
$existingPayment = $db->getRow($existingPaymentSql);

if ($existingPayment) {
    echo "Found existing payment record: ID {$existingPayment['id_order_history']}, Date: {$existingPayment['date_add']}\n";
    echo "Will UPDATE existing record instead of creating new one\n\n";
    
    // Update existing record
    echo "Step 4: Update existing record timestamp\n";
    $newTimestamp = date('Y-m-d H:i:s');
    $updateSql = "UPDATE ps_order_history SET date_add = '$newTimestamp' WHERE id_order_history = " . (int)$existingPayment['id_order_history'];
    $updateResult = $db->execute($updateSql);
    
    if ($updateResult) {
        echo "SUCCESS: Updated existing record to $newTimestamp\n";
    } else {
        echo "ERROR: Failed to update existing record\n";
    }
    
} else {
    echo "No existing payment record found\n";
    echo "Will CREATE new record\n\n";
    
    // Create new record
    echo "Step 4: Create new history record\n";
    $history = new OrderHistory();
    $history->id_order = $orderId;
    $history->id_employee = 0;
    $history->id_order_state = $paymentStateId;
    $history->date_add = date('Y-m-d H:i:s');
    
    $createResult = $history->add();
    
    if ($createResult) {
        echo "SUCCESS: Created new history record\n";
    } else {
        echo "ERROR: Failed to create new record\n";
    }
}

// Step 5: Update order current state
echo "\nStep 5: Update order current state\n";
$updateOrderSql = "UPDATE ps_orders SET current_state = $paymentStateId WHERE id_order = $orderId";
$orderResult = $db->execute($updateOrderSql);

if ($orderResult) {
    echo "SUCCESS: Order state updated to payment\n";
} else {
    echo "ERROR: Failed to update order state\n";
}

// Step 6: Verify final results
echo "\nStep 6: Verify final results\n";
$finalOrderSql = "SELECT current_state FROM ps_orders WHERE id_order = $orderId";
$finalState = $db->getValue($finalOrderSql);
echo "Final order state: $finalState\n";

$finalHistorySql = "SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY date_add DESC LIMIT 3";
$finalHistory = $db->executeS($finalHistorySql);
echo "Final history records:\n";
foreach ($finalHistory as $record) {
    echo "- State: {$record['id_order_state']}, Date: {$record['date_add']}\n";
}

echo "\nTest completed!\n";

?>