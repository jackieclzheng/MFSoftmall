<?php

require_once './config/config.inc.php';

echo "Simple Order Status Update Test (Based on updateorderstatus.php)\n";
echo "================================================================\n\n";

// Test order parameters
$testOrderNumber = 'UZSRTSGQQ';
$testOrderId = 1226;
$testEmail = 'chenliang@rayootech.com';

echo "Testing order: $testOrderNumber (ID: $testOrderId)\n\n";

// Step 1: Reset order to preparation state for testing
echo "Step 1: Reset order to preparation state\n";
$db = Db::getInstance();
$resetSql = "UPDATE ps_orders SET current_state = 3 WHERE id_order = $testOrderId";
$db->execute($resetSql);
echo "Order reset to preparation state\n\n";

// Step 2: Query order info (exactly like updateorderstatus.php)
echo "Step 2: Query order information\n";
$context = Context::getContext();

// Since this is a guest order, we need to handle it differently
// First check if it's a guest order
$guestCheckSql = "SELECT id_order, current_state FROM ps_orders WHERE reference = '" . pSQL($testOrderNumber) . "' AND id_customer = 0";
$guestOrder = $db->getRow($guestCheckSql);

if ($guestOrder) {
    echo "Found guest order: ID {$guestOrder['id_order']}\n";
    
    // Verify email
    $emailSql = 'SELECT customer_email FROM ps_order_detail WHERE id_order = ' . (int)$guestOrder['id_order'];
    $emailRow = $db->getRow($emailSql);
    
    if ($emailRow && $emailRow['customer_email'] === $testEmail) {
        echo "Email verification passed: {$emailRow['customer_email']}\n";
        
        // Get state template
        $templateSql = 'SELECT template FROM ps_order_state_lang WHERE id_order_state = ' . (int)$guestOrder['current_state'] . ' AND id_lang = ' . (int)$context->language->id;
        $templateRow = $db->getRow($templateSql);
        
        $order = array(
            'id_order' => $guestOrder['id_order'],
            'template' => $templateRow ? $templateRow['template'] : null
        );
        
        echo "Order state template: " . ($order['template'] ?: 'NULL') . "\n\n";
        
        // Step 3: Apply modified logic - update existing record instead of creating new one
        if ($order['template'] == 'preparation') {
            echo "Step 3: Order is in preparation state, updating...\n";
            
            try {
                $paymentStateId = Configuration::get('PS_OS_PAYMENT');
                echo "Payment state ID: $paymentStateId\n";
                
                // Check if payment state record already exists
                $existingPaymentSql = "SELECT id_order_history, date_add FROM ps_order_history WHERE id_order = " . (int)$order['id_order'] . " AND id_order_state = $paymentStateId ORDER BY id_order_history DESC";
                $existingPayment = $db->getRow($existingPaymentSql);
                
                if ($existingPayment) {
                    echo "Found existing payment record: ID {$existingPayment['id_order_history']}\n";
                    echo "Updating existing record instead of creating new one...\n";
                    
                    // Update existing record timestamp
                    $newTimestamp = date('Y-m-d H:i:s');
                    $updateSql = "UPDATE ps_order_history SET date_add = '$newTimestamp' WHERE id_order_history = " . (int)$existingPayment['id_order_history'];
                    $updateResult = $db->execute($updateSql);
                    
                    if ($updateResult) {
                        echo "SUCCESS: Updated existing payment record to $newTimestamp\n";
                        
                        // Update order current state
                        $updateOrderSql = "UPDATE ps_orders SET current_state = $paymentStateId WHERE id_order = " . (int)$order['id_order'];
                        $db->execute($updateOrderSql);
                        
                        $response = array(
                            'status' => 'success',
                            'orderStatus' => 'payment',
                            'action' => 'updated_existing'
                        );
                    } else {
                        echo "ERROR: Failed to update existing record\n";
                        $response = array(
                            'status' => 'error',
                            'message' => 'Failed to update existing record'
                        );
                    }
                } else {
                    echo "No existing payment record found, creating new one...\n";
                    
                    // Use original logic to create new record
                    $history = new OrderHistory();
                    $history->id_order = (int)$order['id_order'];
                    
                    $history->changeIdOrderState($paymentStateId, (int)$order['id_order']);
                    
                    echo "Adding history with email notification...\n";
                    $result = $history->addWithemail(true);
                    
                    if ($result) {
                        echo "SUCCESS: Created new payment record!\n";
                        $response = array(
                            'status' => 'success',
                            'orderStatus' => 'payment',
                            'action' => 'created_new'
                        );
                    } else {
                        echo "ERROR: Failed to create new record\n";
                        $response = array(
                            'status' => 'error',
                            'message' => 'Failed to create new record'
                        );
                    }
                }
                
            } catch (Exception $e) {
                echo "EXCEPTION: " . $e->getMessage() . "\n";
                $response = array(
                    'status' => 'error',
                    'message' => $e->getMessage()
                );
            }
            
        } else {
            echo "Step 3: Order is not in preparation state\n";
            $response = array(
                'status' => 'paid',
                'orderStatus' => $order['template']
            );
        }
        
    } else {
        echo "ERROR: Email verification failed\n";
        $response = array('status' => 'failure', 'message' => 'Email verification failed');
    }
    
} else {
    echo "ERROR: Guest order not found\n";
    $response = array('status' => 'failure', 'message' => 'Order not found');
}

// Step 4: Display result
echo "\nStep 4: Test Result\n";
echo "Response: " . json_encode($response) . "\n\n";

// Step 5: Verify update
echo "Step 5: Verification\n";
$finalState = $db->getValue("SELECT current_state FROM ps_orders WHERE id_order = $testOrderId");
echo "Final order state: $finalState\n";

$historyRecords = $db->executeS("SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $testOrderId ORDER BY date_add DESC LIMIT 3");
echo "Latest history records:\n";
foreach ($historyRecords as $record) {
    echo "- State: {$record['id_order_state']}, Date: {$record['date_add']}\n";
}

echo "\nTest completed!\n";
echo "This test follows the exact logic from updateorderstatus.php\n";

?>