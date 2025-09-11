<?php

require_once './config/config.inc.php';

echo "Updating Order IJUNIMZDX\n";
echo "========================\n";

try {
    // Load the order
    $orderReference = 'IJUNIMZDX';
    $guestEmail = 'ghjfg@dsafas.com';
    
    // Find order by reference
    $db = Db::getInstance();
    $orderSql = "SELECT o.id_order, o.current_state FROM ps_orders o WHERE o.reference = '$orderReference' AND o.id_customer = 0";
    echo "SQL: $orderSql\n";
    $orderData = $db->getRow($orderSql);
    
    if (!$orderData) {
        echo "ERROR: Order not found\n";
        exit;
    }
    
    echo "Found order ID: " . $orderData['id_order'] . ", current state: " . $orderData['current_state'] . "\n";
    
    // Verify email
    $emailSql = "SELECT customer_email FROM ps_order_detail WHERE id_order = " . (int)$orderData['id_order'] . " LIMIT 1";
    echo "Email SQL: $emailSql\n";
    $emailData = $db->getRow($emailSql);
    
    echo "Email from DB: '" . ($emailData ? $emailData['customer_email'] : 'NULL') . "'\n";
    echo "Expected email: '$guestEmail'\n";
    echo "Email match: " . (($emailData && $emailData['customer_email'] === $guestEmail) ? 'YES' : 'NO') . "\n";
    
    if (!$emailData || $emailData['customer_email'] !== $guestEmail) {
        echo "ERROR: Email verification failed\n";
        exit;
    }
    
    echo "Email verified: " . $emailData['customer_email'] . "\n";
    
    // Check if order is in preparation state (3)
    if ($orderData['current_state'] != 3) {
        echo "ERROR: Order is not in preparation state. Current state: " . $orderData['current_state'] . "\n";
        exit;
    }
    
    // Load Order object
    $order = new Order((int)$orderData['id_order']);
    if (!Validate::isLoadedObject($order)) {
        echo "ERROR: Cannot load order object\n";
        exit;
    }
    
    echo "Order object loaded successfully\n";
    
    // Get payment state ID
    $paymentStateId = Configuration::get('PS_OS_PAYMENT');
    echo "Payment state ID: $paymentStateId\n";
    
    // Update order state
    echo "Updating order state from " . $order->current_state . " to $paymentStateId\n";
    $result = $order->setCurrentState($paymentStateId);
    
    if ($result) {
        echo "SUCCESS: Order $orderReference updated to payment status!\n";
        
        // Verify the update
        $verifyOrder = new Order((int)$orderData['id_order']);
        echo "Verified new state: " . $verifyOrder->current_state . "\n";
        
    } else {
        echo "ERROR: Failed to update order state\n";
    }
    
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}

echo "\nUpdate process completed.\n";

?>