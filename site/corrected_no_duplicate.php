<?php

require_once './config/config.inc.php';

echo "Corrected No-Duplicate Order Update Test\n";
echo "=======================================\n\n";

$orderNumber = 'ESLJSYFCM';
$orderId = 1228;
$paymentStateId = 2;

// Step 1: Reset order state for testing
echo "Step 1: Reset to preparation state\n";
$db = Db::getInstance();
$resetSql = "UPDATE ps_orders SET current_state = 3 WHERE id_order = $orderId";
$db->execute($resetSql);
echo "Order reset to preparation\n\n";

// Step 2: Check for existing payment records (no LIMIT 1 because getRow adds it)
echo "Step 2: Check for existing payment records\n";
$existingPaymentSql = "SELECT id_order_history, date_add FROM ps_order_history WHERE id_order = $orderId AND id_order_state = $paymentStateId ORDER BY id_order_history DESC";
$existingPayment = $db->getRow($existingPaymentSql);

if ($existingPayment) {
    echo "Found existing payment record: ID {$existingPayment['id_order_history']}, Date: {$existingPayment['date_add']}\n";
    echo "Will UPDATE this record instead of creating new one\n\n";
    
    // Update the existing record
    echo "Step 3: Update existing record timestamp\n";
    $newTimestamp = date('Y-m-d H:i:s');
    $updateSql = "UPDATE ps_order_history SET date_add = '$newTimestamp' WHERE id_order_history = " . (int)$existingPayment['id_order_history'];
    $updateResult = $db->execute($updateSql);
    
    if ($updateResult) {
        echo "SUCCESS: Updated record ID {$existingPayment['id_order_history']} to $newTimestamp\n";
    } else {
        echo "ERROR: Failed to update existing record\n";
    }
    
} else {
    echo "No existing payment records found, creating new one\n\n";
    
    // Create new record
    echo "Step 3: Create new history record\n";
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

// Step 4: Update order current state
echo "\nStep 4: Update order current state\n";
$updateOrderSql = "UPDATE ps_orders SET current_state = $paymentStateId WHERE id_order = $orderId";
$orderResult = $db->execute($updateOrderSql);

if ($orderResult) {
    echo "SUCCESS: Order state updated to payment\n";
} else {
    echo "ERROR: Failed to update order state\n";
}

// Step 5: Verify final results
echo "\nStep 5: Verify final results\n";
$finalOrderSql = "SELECT current_state FROM ps_orders WHERE id_order = $orderId";
$finalState = $db->getValue($finalOrderSql);
echo "Final order state: $finalState\n";

$finalHistorySql = "SELECT id_order_history, id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY id_order_history DESC";
$finalHistory = $db->executeS($finalHistorySql);
echo "Final history records:\n";
$count = 0;
foreach ($finalHistory as $record) {
    if ($count < 4) { // Show only first 4 records
        echo "- ID: {$record['id_order_history']}, State: {$record['id_order_state']}, Date: {$record['date_add']}\n";
    }
    $count++;
}

// Count records to verify no duplicates were created
$finalCountSql = "SELECT COUNT(*) as count FROM ps_order_history WHERE id_order = $orderId AND id_order_state = $paymentStateId";
$finalCount = $db->getValue($finalCountSql);
echo "\nTotal payment state records: $finalCount\n";
echo "(Should be same count as before - no new duplicates created)\n";

echo "\nTest completed!\n";

?>