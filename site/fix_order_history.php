<?php

require_once './config/config.inc.php';

echo "Fix Order History for IJUNIMZDX\n";
echo "===============================\n\n";

try {
    $orderReference = 'IJUNIMZDX';
    $orderId = 1229;
    $newStateId = 2;
    
    $order = new Order($orderId);
    if (!Validate::isLoadedObject($order)) {
        echo "ERROR: Cannot load order\n";
        exit;
    }
    
    echo "Order ID: $orderId\n";
    echo "Current State in Order object: {$order->current_state}\n";
    
    $db = Db::getInstance();
    $latestHistorySql = "SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY date_add DESC LIMIT 1";
    $latestHistory = $db->getRow($latestHistorySql);
    
    echo "Latest history state: " . ($latestHistory ? $latestHistory['id_order_state'] : 'none') . "\n";
    echo "Latest history date: " . ($latestHistory ? $latestHistory['date_add'] : 'none') . "\n\n";
    
    $historyCheckSql = "SELECT COUNT(*) as count FROM ps_order_history WHERE id_order = $orderId AND id_order_state = $newStateId";
    $historyExists = $db->getValue($historyCheckSql);
    
    if ($historyExists > 0) {
        echo "Payment status already exists in order history\n";
    } else {
        echo "Adding payment status to order history...\n";
        
        $history = new OrderHistory();
        $history->id_order = $orderId;
        $history->id_employee = 0;
        $history->id_order_state = $newStateId;
        $history->date_add = date('Y-m-d H:i:s');
        
        $result = $history->add();
        
        if ($result) {
            echo "SUCCESS: Order history updated!\n";
            
            $verifyHistorySql = "SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY date_add DESC LIMIT 2";
            $verifyHistory = $db->executeS($verifyHistorySql);
            
            echo "\nUpdated order history:\n";
            foreach ($verifyHistory as $hist) {
                echo "- State: {$hist['id_order_state']}, Date: {$hist['date_add']}\n";
            }
            
            PrestaShopLogger::addLog("Order history updated for $orderReference (ID: $orderId) - added state $newStateId", 1);
            
        } else {
            echo "ERROR: Failed to add order history\n";
        }
    }
    
    echo "\nChecking order state display:\n";
    $stateNameSql = "SELECT name FROM ps_order_state_lang WHERE id_order_state = $newStateId AND id_lang = 1 LIMIT 1";
    $stateName = $db->getValue($stateNameSql);
    echo "State $newStateId name: " . ($stateName ?: 'not found') . "\n";
    
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}

echo "\nHistory fix completed.\n";

?>