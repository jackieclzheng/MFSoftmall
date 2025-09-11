<?php

require_once './config/config.inc.php';

echo "Direct Order Update for IJUNIMZDX\n";
echo "=================================\n\n";

// ô¥( PrestaShop API ô°¢U
try {
    $orderId = 1229;
    $newStateId = 2; // Payment state
    
    //  }¢U
    $order = new Order($orderId);
    
    if (!Validate::isLoadedObject($order)) {
        echo "ERROR: Cannot load order\n";
        exit;
    }
    
    echo "Order loaded: ID $orderId, Current State: {$order->current_state}\n";
    
    // ŒÁÙ/guest¢Uemailcn
    if ($order->id_customer != 0) {
        echo "ERROR: This is not a guest order\n";
        exit;
    }
    
    // ÀåSM¶
    if ($order->current_state != 3) {
        echo "ERROR: Order is not in preparation state. Current: {$order->current_state}\n";
        exit;
    }
    
    echo "Updating order state from {$order->current_state} to $newStateId\n";
    
    // ô°¢U¶
    $result = $order->setCurrentState($newStateId);
    
    if ($result) {
        echo "SUCCESS: Order state updated!\n";
        
        // ŒÁô°
        $verifyOrder = new Order($orderId);
        echo "Verified new state: {$verifyOrder->current_state}\n";
        
        // °Uå×
        PrestaShopLogger::addLog("Order IJUNIMZDX (ID: $orderId) updated from state 3 to $newStateId via direct script", 1);
        
    } else {
        echo "ERROR: Failed to update order state\n";
    }
    
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}

echo "\nDirect update completed.\n";

?>