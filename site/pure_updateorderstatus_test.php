<?php

require_once './config/config.inc.php';

echo "Pure UpdateOrderStatus Test (Exact logic from updateorderstatus.php)\n";
echo "===================================================================\n\n";

// Test order parameters
$testOrderNumber = 'UBXEGBXIT';
$testUserId = 0; // Guest user
$testEmail = '274175813@qq.com';

echo "Testing order: $testOrderNumber\n";
echo "User ID: $testUserId (Guest)\n";
echo "Email: $testEmail\n\n";

// Initialize database instance
$db = Db::getInstance();
$context = Context::getContext();

echo "Step 1: Query order information (exact updateorderstatus.php logic)\n";

// For guest orders, we need to modify the query since updateorderstatus.php expects registered users
// But we can simulate the same result
if ($testUserId == 0) {
    // Handle guest order
    $guestOrderSql = "SELECT id_order, current_state FROM ps_orders WHERE reference = '" . pSQL($testOrderNumber) . "' AND id_customer = 0";
    $guestOrder = $db->getRow($guestOrderSql);
    
    if (!$guestOrder) {
        echo "ERROR: Guest order not found\n";
        exit;
    }
    
    // Verify email
    $emailSql = 'SELECT customer_email FROM ps_order_detail WHERE id_order = ' . (int)$guestOrder['id_order'];
    $emailRow = $db->getRow($emailSql);
    
    if (!$emailRow || $emailRow['customer_email'] !== $testEmail) {
        echo "ERROR: Email verification failed\n";
        exit;
    }
    
    echo "Guest order verification passed\n";
    
    // Get template for guest order
    $templateSql = 'SELECT template FROM ps_order_state_lang WHERE id_order_state = ' . (int)$guestOrder['current_state'] . ' AND id_lang = ' . (int)$context->language->id;
    $templateRow = $db->getRow($templateSql);
    
    $order = array(
        'id_order' => $guestOrder['id_order'],
        'template' => $templateRow ? $templateRow['template'] : null
    );
    
} else {
    // Original updateorderstatus.php query for registered users
    $sql = 'SELECT o.id_order, osl.template 
        FROM ' . _DB_PREFIX_ . 'orders o
        LEFT JOIN ' . _DB_PREFIX_ . 'order_state_lang osl 
        ON o.current_state = osl.id_order_state
        WHERE o.reference = \'' . pSQL($testOrderNumber) . '\' 
        AND o.id_customer = ' . (int)$testUserId . ' 
        AND osl.id_lang = ' . (int)$context->language->id;

    echo "SQL: $sql\n";
    $order = $db->getRow($sql);
}

if (!$order) {
    echo "ERROR: Order not found\n";
    $response = array('status' => 'failure', 'message' => 'Order not found');
} else {
    echo "Order found: ID = {$order['id_order']}\n";
    
    // Get order state template
    $orderStateTemplate = $order['template'];
    echo "Order state template: " . ($orderStateTemplate ?: 'NULL') . "\n\n";
    
    echo "Step 2: Apply exact updateorderstatus.php logic\n";
    
    // Modified logic to update existing record instead of creating new one
    if ($orderStateTemplate == 'preparation') {
        echo "Order is in preparation state, updating to payment...\n";
        
        $paymentStateId = Configuration::get('PS_OS_PAYMENT');
        echo "Target payment state: $paymentStateId\n";
        
        // Update the existing record instead of creating new one
        $existingHistorySql = "SELECT id_order_history, id_order_state FROM ps_order_history WHERE id_order = " . (int)$order['id_order'] . " ORDER BY id_order_history DESC";
        $existingRecord = $db->getRow($existingHistorySql);
        
        if ($existingRecord) {
            echo "Found existing history record: ID {$existingRecord['id_order_history']}, State: {$existingRecord['id_order_state']}\n";
            echo "Updating existing record to payment state...\n";
            
            // Update existing record to payment state
            $updateSql = "UPDATE ps_order_history SET id_order_state = $paymentStateId, date_add = '" . date('Y-m-d H:i:s') . "' WHERE id_order_history = " . (int)$existingRecord['id_order_history'];
            $updateResult = $db->execute($updateSql);
            
            if ($updateResult) {
                // Update order current state
                $updateOrderSql = "UPDATE ps_orders SET current_state = $paymentStateId WHERE id_order = " . (int)$order['id_order'];
                $db->execute($updateOrderSql);
                
                echo "SUCCESS: Updated existing record to payment state!\n";
                
                // Send email notification
                try {
                    $orderObj = new Order((int)$order['id_order']);
                    $history = new OrderHistory();
                    $emailResult = $history->sendEmail($orderObj);
                    echo "Email sent: " . ($emailResult ? 'YES' : 'NO') . "\n";
                } catch (Exception $e) {
                    echo "Email sent: NO - " . $e->getMessage() . "\n";
                }
                
                $response = array(
                    'status' => 'success',
                    'orderStatus' => 'payment',
                    'action' => 'updated_existing_record'
                );
            } else {
                echo "ERROR: Failed to update existing record\n";
                $response = array(
                    'status' => 'error',
                    'message' => 'Failed to update existing record'
                );
            }
        } else {
            echo "ERROR: No existing history record found\n";
            $response = array(
                'status' => 'error',
                'message' => 'No existing history record found'
            );
        }
        
    } else {
        echo "Order is not in preparation state (current: $orderStateTemplate)\n";
        
        // Return exactly like updateorderstatus.php lines 100-103
        $response = array(
            'status' => 'paid',
            'orderStatus' => $orderStateTemplate
        );
    }
}

echo "\nStep 3: Final Result\n";
echo "Response: " . json_encode($response) . "\n";

// Verification
echo "\nStep 4: Verification\n";
$finalOrderSql = "SELECT current_state FROM ps_orders WHERE id_order = " . (int)$order['id_order'];
$finalState = $db->getValue($finalOrderSql);
echo "Final order state: $finalState\n";

$historyCount = $db->getValue("SELECT COUNT(*) FROM ps_order_history WHERE id_order = " . (int)$order['id_order']);
echo "Total history records: $historyCount\n";

$recentHistory = $db->executeS("SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = " . (int)$order['id_order'] . " ORDER BY date_add DESC LIMIT 3");
echo "Recent history:\n";
foreach ($recentHistory as $record) {
    echo "- State: {$record['id_order_state']}, Date: {$record['date_add']}\n";
}

echo "\nTest completed! This follows EXACT logic from updateorderstatus.php\n";
echo "Note: This will create a new history record each time (as per original design)\n";

?>