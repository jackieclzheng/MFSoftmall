<?php

require_once './config/config.inc.php';

echo "Order Update - No Duplicate History Records\n";
echo "==========================================\n\n";

class NoDuplicateOrderUpdater {
    private $context;
    
    public function __construct() {
        $this->context = Context::getContext();
    }
    
    /**
     * ô°¢U¶‚œòX(î¶°Uô°öô&°ž°U
     */
    public function updateOrderNoDuplicate($orderNumber, $userId, $emailAddress = null)
    {
        echo "Starting order update with no duplicate logic...\n";
        echo "Order: $orderNumber, UserId: $userId, Email: " . ($emailAddress ?: 'none') . "\n\n";
        
        // ‰hÀåguest(7Å{Ð›emailAddress
        if ($userId == 0 && empty($emailAddress)) {
            echo "ERROR: Guest order requires email address\n";
            return false;
        }

        $db = Db::getInstance();
        
        // 9n(7{‹åâ¢U
        if ($userId == 0) {
            // Guest¢UŒÁ
            echo "Processing guest order...\n";
            
            $orderSql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = 0";
            $orderRow = $db->getRow($orderSql);
            
            if (!$orderRow) {
                echo "ERROR: Guest order not found\n";
                return false;
            }
            
            // ŒÁ®±
            $emailSql = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$orderRow['id_order'] . ' LIMIT 1';
            $emailRow = $db->getRow($emailSql);
            
            if (!$emailRow || $emailRow['customer_email'] !== $emailAddress) {
                echo "ERROR: Email verification failed\n";
                return false;
            }
            
            $orderId = $orderRow['id_order'];
            $currentState = $orderRow['current_state'];
            
        } else {
            // èŒ(7¢U
            echo "Processing registered user order...\n";
            
            $orderSql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = " . (int)$userId;
            $orderRow = $db->getRow($orderSql);
            
            if (!$orderRow) {
                echo "ERROR: Registered user order not found\n";
                return false;
            }
            
            $orderId = $orderRow['id_order'];
            $currentState = $orderRow['current_state'];
        }
        
        echo "Order found: ID = $orderId, Current State = $currentState\n";
        
        // ·Ö¶!
        $templateSql = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE id_order_state = ' . (int)$currentState . ' AND id_lang = ' . (int)$this->context->language->id;
        $templateRow = $db->getRow($templateSql);
        $orderStateTemplate = $templateRow ? $templateRow['template'] : null;
        
        echo "Order state template: " . ($orderStateTemplate ?: 'NULL') . "\n";
        
        // Àå/&: preparation ¶
        if ($orderStateTemplate !== 'preparation') {
            echo "Order is not in preparation state, no update needed\n";
            return true;
        }
        
        // ·Öî¶ID
        $paymentStateId = Configuration::get('PS_OS_PAYMENT');
        echo "Target payment state ID: $paymentStateId\n";
        
        try {
            // Àå/&òX(î¶„†ò°U
            $existingHistorySql = "SELECT id_order_history, date_add FROM " . _DB_PREFIX_ . "order_history WHERE id_order = $orderId AND id_order_state = $paymentStateId ORDER BY date_add DESC LIMIT 1";
            $existingHistory = $db->getRow($existingHistorySql);
            
            if ($existingHistory) {
                echo "Found existing history record for payment state (ID: {$existingHistory['id_order_history']})\n";
                echo "Updating existing record instead of creating new one...\n";
                
                // ô°°	°U„öô3
                $updateHistorySql = "UPDATE " . _DB_PREFIX_ . "order_history SET date_add = '" . date('Y-m-d H:i:s') . "' WHERE id_order_history = " . (int)$existingHistory['id_order_history'];
                $updateResult = $db->execute($updateHistorySql);
                
                if ($updateResult) {
                    echo "SUCCESS: Existing history record updated\n";
                } else {
                    echo "ERROR: Failed to update existing history record\n";
                    return false;
                }
                
            } else {
                echo "No existing payment history found, creating new record...\n";
                
                // ú°„†ò°U
                $history = new OrderHistory();
                $history->id_order = $orderId;
                $history->id_employee = 0;
                $history->id_order_state = $paymentStateId;
                $history->date_add = date('Y-m-d H:i:s');
                
                $addResult = $history->add();
                
                if ($addResult) {
                    echo "SUCCESS: New history record created\n";
                } else {
                    echo "ERROR: Failed to create new history record\n";
                    return false;
                }
            }
            
            // ô°¢U¶
            echo "Updating order current_state...\n";
            $updateOrderSql = "UPDATE " . _DB_PREFIX_ . "orders SET current_state = $paymentStateId WHERE id_order = $orderId";
            $orderUpdateResult = $db->execute($updateOrderSql);
            
            if ($orderUpdateResult) {
                echo "SUCCESS: Order state updated to payment\n";
                
                // Ñ®öå
                try {
                    $order = new Order($orderId);
                    $history = new OrderHistory();
                    $emailResult = $history->sendEmail($order);
                    echo "Email notification: " . ($emailResult ? 'SENT' : 'FAILED') . "\n";
                } catch (Exception $emailException) {
                    echo "Email notification failed: " . $emailException->getMessage() . "\n";
                }
                
                return true;
                
            } else {
                echo "ERROR: Failed to update order state\n";
                return false;
            }
            
        } catch (Exception $e) {
            echo "EXCEPTION: " . $e->getMessage() . "\n";
            return false;
        }
    }
}

// KÕ,
echo "Testing no-duplicate order update method...\n\n";

$updater = new NoDuplicateOrderUpdater();

// KÕÂp
$orderNumber = 'IJUNIMZDX';
$orderId = 1229;

// HÍn: preparation ¶ÛLKÕ
echo "=== PREPARING TEST ===\n";
$db = Db::getInstance();
$resetSql = "UPDATE ps_orders SET current_state = 3 WHERE id_order = $orderId";
$resetResult = $db->execute($resetSql);

if ($resetResult) {
    echo "Order reset to preparation state for testing\n\n";
    
    // gLô°KÕ
    echo "=== TESTING UPDATE ===\n";
    $result = $updater->updateOrderNoDuplicate($orderNumber, 0, 'ghjfg@dsafas.com');
    
    echo "\n=== TEST RESULT ===\n";
    echo "Update result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";
    
    // ŒÁÓœ
    echo "\n=== VERIFICATION ===\n";
    $verifyOrderSql = "SELECT current_state FROM ps_orders WHERE id_order = $orderId";
    $currentState = $db->getValue($verifyOrderSql);
    echo "Final order state: $currentState\n";
    
    $verifyHistorySql = "SELECT id_order_state, date_add FROM ps_order_history WHERE id_order = $orderId ORDER BY date_add DESC LIMIT 3";
    $historyRecords = $db->executeS($verifyHistorySql);
    
    echo "Recent history records:\n";
    foreach ($historyRecords as $record) {
        echo "- State: {$record['id_order_state']}, Date: {$record['date_add']}\n";
    }
    
} else {
    echo "ERROR: Failed to reset order for testing\n";
}

echo "\nTest completed!\n";

?>