<?php

require_once './config/config.inc.php';

echo "Testing updateOrderStatus method\n";
echo "================================\n\n";

$testOrderNumber = 'TRDTPXCEO';
$testUserId = 0;
$testEmail = 'jackieclzheng@gmail.com';

echo "Test parameters:\n";
echo "Order Number: $testOrderNumber\n";
echo "User ID: $testUserId (Guest)\n";
echo "Email: $testEmail\n\n";

class OrderStatusTester 
{
    public $context;
    
    public function __construct() {
        $this->context = Context::getContext();
    }
    
    private function updateOrderStatus($orderNumber, $userId, $emailAddress = null)
    {
        PrestaShopLogger::addLog('Starting updateOrderStatus for order: ' . $orderNumber . ', userId: ' . $userId . ', email: ' . $emailAddress, 1);

        if ($userId == 0 && empty($emailAddress)) {
            PrestaShopLogger::addLog('SECURITY ERROR: Guest order update rejected - emailAddress is required for guest orders. Order: ' . $orderNumber, 3);
            return false;
        }

        $db = Db::getInstance();
        
        if ($userId == 0) {
            PrestaShopLogger::addLog('Querying guest order (two-step) with email verification: ' . $orderNumber . ', email: ' . $emailAddress, 1);
            
            $orderOnlySql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = 0";
            $orderOnlySql = str_replace(["\n", "\r", "\t"], ' ', $orderOnlySql);
            $orderOnlySql = preg_replace('/\s+/', ' ', $orderOnlySql);
            $orderOnlySql = trim($orderOnlySql);
            PrestaShopLogger::addLog('Guest step 1 SQL: ' . $orderOnlySql, 1);
            $guestOrderRow = $db->getRow($orderOnlySql);
            PrestaShopLogger::addLog('Guest step 1 result: ' . print_r($guestOrderRow, true), 1);
            PrestaShopLogger::addLog('Guest step 1 result type: ' . gettype($guestOrderRow), 1);
            PrestaShopLogger::addLog('Guest step 1 result empty: ' . (empty($guestOrderRow) ? 'YES' : 'NO'), 1);
            PrestaShopLogger::addLog('Guest step 1 result boolean: ' . ($guestOrderRow ? 'TRUE' : 'FALSE'), 1);
            if (is_array($guestOrderRow)) {
                PrestaShopLogger::addLog('Guest step 1 result count: ' . count($guestOrderRow), 1);
                PrestaShopLogger::addLog('Guest step 1 result keys: ' . implode(',', array_keys($guestOrderRow)), 1);
            }

            if ($guestOrderRow) {
                $emailCheckSql = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$guestOrderRow['id_order'];
                PrestaShopLogger::addLog('Guest step 2 SQL: ' . $emailCheckSql, 1);
                $emailRow = $db->getRow($emailCheckSql);
                PrestaShopLogger::addLog('Guest step 2 result: ' . print_r($emailRow, true), 1);
                
                if ($emailRow && $emailRow['customer_email'] === $emailAddress) {
                    $order = [
                        'id_order' => (int)$guestOrderRow['id_order'],
                        'current_state' => (int)$guestOrderRow['current_state'],
                    ];
                    PrestaShopLogger::addLog('Guest two-step verification passed. Order located: ' . print_r($order, true), 1);
                } else {
                    $order = false;
                    PrestaShopLogger::addLog('Guest two-step verification failed: email not matched or missing', 2);
                }
            } else {
                $order = false;
                PrestaShopLogger::addLog('Guest step 1: order not found by reference/id_customer', 2);
            }

            $sql = $orderOnlySql . ' /* two-step followed by email check */';
        } else {
            PrestaShopLogger::addLog('Querying registered user order: ' . $orderNumber . ', userId: ' . $userId, 1);
            $sql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = " . (int)$userId;
        }

        $sql = str_replace(["\n", "\r", "\t"], ' ', $sql);
        $sql = preg_replace('/\s+/', ' ', $sql);
        $sql = trim($sql);
        
        PrestaShopLogger::addLog('updateOrderStatus sql: ' . $sql, 1);
        
        PrestaShopLogger::addLog('SQL Debug - orderNumber: [' . $orderNumber . ']', 1);
        PrestaShopLogger::addLog('SQL Debug - emailAddress: [' . $emailAddress . ']', 1);
        PrestaShopLogger::addLog('SQL Debug - context language id: [' . $this->context->language->id . ']', 1);
        PrestaShopLogger::addLog('SQL Debug - _DB_PREFIX_: [' . _DB_PREFIX_ . ']', 1);
        
        $testSimpleSQL = "SELECT 1 as test_value";
        $testResult = $db->getRow($testSimpleSQL);
        PrestaShopLogger::addLog('getRow method test - simple SQL result: ' . print_r($testResult, true), 1);

        PrestaShopLogger::addLog('About to execute SQL: ' . $sql, 1);
        PrestaShopLogger::addLog('SQL hex dump: ' . bin2hex($sql), 1);
        PrestaShopLogger::addLog('SQL length: ' . strlen($sql), 1);
        PrestaShopLogger::addLog('pSQL orderNumber result: [' . pSQL($orderNumber) . ']', 1);
        PrestaShopLogger::addLog('pSQL emailAddress result: [' . pSQL($emailAddress) . ']', 1);
        
        if ($userId != 0) {
            $order = $db->getRow($sql);
            PrestaShopLogger::addLog('Registered user getRow executed - SQL: ' . $sql . ', Result: ' . print_r($order, true), 1);
        } else {
            PrestaShopLogger::addLog('Guest order already processed in two-step verification, skipping getRow', 1);
        }
        
        if (!$order) {
            $checkOrderSql = "SELECT id_order, reference, id_customer, current_state FROM " . _DB_PREFIX_ . "orders WHERE reference = '" . pSQL($orderNumber) . "'";
            $checkOrder = $db->getRow($checkOrderSql);
            PrestaShopLogger::addLog('Order existence check SQL: ' . $checkOrderSql, 1);
            PrestaShopLogger::addLog('Order existence check result: ' . print_r($checkOrder, true), 1);
            
            if ($checkOrder) {
                PrestaShopLogger::addLog('ORDER FOUND but id_customer mismatch. Expected: 0, Found: ' . $checkOrder['id_customer'], 1);
            } else {
                PrestaShopLogger::addLog('ORDER NOT FOUND in database with reference: ' . $orderNumber, 3);
            }
        }
        
        PrestaShopLogger::addLog('Query result: ' . print_r($order, true), 1);
        PrestaShopLogger::addLog('Query result type: ' . gettype($order), 1);
        PrestaShopLogger::addLog('Is order empty: ' . (empty($order) ? 'YES' : 'NO'), 1);
        
        if (!$order && $userId == 0) {
            $orderExistsSQL = "SELECT id_order, reference, id_customer FROM " . _DB_PREFIX_ . "orders WHERE reference = '" . pSQL($orderNumber) . "'";
            $orderExists = $db->getRow($orderExistsSQL);
            PrestaShopLogger::addLog('Order exists check: ' . print_r($orderExists, true), 1);
            
            if ($orderExists) {
                $orderDetailSQL = "SELECT id_order, customer_email FROM " . _DB_PREFIX_ . "order_detail WHERE id_order = " . (int)$orderExists['id_order'];
                $orderDetail = $db->getRow($orderDetailSQL);
                PrestaShopLogger::addLog('Order detail check: ' . print_r($orderDetail, true), 1);
                
                if ($orderDetail && $orderDetail['customer_email']) {
                    $emailMatch = ($orderDetail['customer_email'] === $emailAddress);
                    PrestaShopLogger::addLog('Email match check: expected [' . $emailAddress . '], found [' . $orderDetail['customer_email'] . '], match: ' . ($emailMatch ? 'YES' : 'NO'), 1);
                }
            }
        }
        
        if (!$order && $userId == 0) {
            $testSql1 = 'SELECT id_order, current_state FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($orderNumber) . '\' AND id_customer = 0';
            $testResult1 = $db->getRow($testSql1);
            PrestaShopLogger::addLog('Test 1 - Order only: ' . print_r($testResult1, true), 1);
            
            if ($testResult1) {
                $testSql2 = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$testResult1['id_order'];
                $testResult2 = $db->getRow($testSql2);
                PrestaShopLogger::addLog('Test 2 - Order detail: ' . print_r($testResult2, true), 1);
            }
        }
        
        if ($order) {
            $stateTemplateSql = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE id_order_state = ' . (int)$order['current_state'] . ' AND id_lang = ' . (int)$this->context->language->id;
            $stateTemplate = $db->getValue($stateTemplateSql);
            PrestaShopLogger::addLog('State template SQL with lang: ' . $stateTemplateSql, 1);
            PrestaShopLogger::addLog('State template result with lang: ' . ($stateTemplate ?: 'NULL'), 1);
            
            if (!$stateTemplate) {
                $stateTemplateSql2 = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state WHERE id_order_state = ' . (int)$order['current_state'];
                $stateTemplate = $db->getValue($stateTemplateSql2);
                PrestaShopLogger::addLog('State template SQL main: ' . $stateTemplateSql2, 1);
                PrestaShopLogger::addLog('State template result main: ' . ($stateTemplate ?: 'NULL'), 1);
            }
            
            if (!$stateTemplate) {
                PrestaShopLogger::addLog('No template found, using direct state ID comparison. Current state: ' . $order['current_state'], 1);
                $preparationStateId = 3;
                if ((int)$order['current_state'] === $preparationStateId) {
                    $stateTemplate = 'preparation';
                    PrestaShopLogger::addLog('Assigned preparation template based on state ID: ' . $order['current_state'], 1);
                }
            }
            
            $order['template'] = $stateTemplate;
            PrestaShopLogger::addLog('Final state template: ' . ($stateTemplate ?: 'NULL'), 1);
        }

        if (!$order) {
            PrestaShopLogger::addLog('Order not found for orderNumber: ' . $orderNumber, 3);
            
            $orderCheck = 'SELECT id_order, reference, id_customer, current_state FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($orderNumber) . '\'';
            $orderResult = $db->getRow($orderCheck);
            PrestaShopLogger::addLog('Step 1 - Order exists check: ' . print_r($orderResult, true), 1);
            
            if ($orderResult) {
                $emailCheck = 'SELECT id_order, customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$orderResult['id_order'];
                $emailResult = $db->getRow($emailCheck);
                PrestaShopLogger::addLog('Step 2 - Email check: ' . print_r($emailResult, true), 1);
                
                $stateCheck = 'SELECT id_order_state, template, name FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE id_order_state = ' . (int)$orderResult['current_state'] . ' AND id_lang = ' . (int)$this->context->language->id;
                $stateResult = $db->getRow($stateCheck);
                PrestaShopLogger::addLog('Step 3 - State lang check: ' . print_r($stateResult, true), 1);
                
                $noLangQuery = 'SELECT o.id_order, os.template FROM ' . _DB_PREFIX_ . 'orders o LEFT JOIN ' . _DB_PREFIX_ . 'order_state os ON o.current_state = os.id_order_state LEFT JOIN ' . _DB_PREFIX_ . 'order_detail od ON o.id_order = od.id_order WHERE o.reference = \'' . pSQL($orderNumber) . '\' AND o.id_customer = 0 AND od.customer_email = \'' . pSQL($emailAddress) . '\' LIMIT 1';
                $noLangResult = $db->getRow($noLangQuery);
                PrestaShopLogger::addLog('Step 4 - Query without language: ' . print_r($noLangResult, true), 1);
            }
            
            return false;
        }

        $orderStateTemplate = $order['template'];
        PrestaShopLogger::addLog('Current order state template: ' . $orderStateTemplate, 1);

        PrestaShopLogger::addLog('Checking if order can be updated. Current state: ' . $orderStateTemplate . ', required state: preparation', 1);
        
        if ($orderStateTemplate == 'preparation') {
            try {
                $paymentStateId = Configuration::get('PS_OS_PAYMENT');
                PrestaShopLogger::addLog('Payment state ID: ' . $paymentStateId, 1);
                
                $existingHistorySql = "SELECT id_order_history, id_order_state FROM " . _DB_PREFIX_ . "order_history WHERE id_order = " . (int)$order['id_order'] . " ORDER BY id_order_history DESC";
                $existingRecord = $db->getRow($existingHistorySql);
                
                if ($existingRecord) {
                    PrestaShopLogger::addLog('Found existing history record: ID ' . $existingRecord['id_order_history'] . ', State: ' . $existingRecord['id_order_state'], 1);
                    PrestaShopLogger::addLog('Updating existing record to payment state instead of creating new one...', 1);
                    
                    $updateSql = "UPDATE " . _DB_PREFIX_ . "order_history SET id_order_state = " . (int)$paymentStateId . ", date_add = '" . date('Y-m-d H:i:s') . "' WHERE id_order_history = " . (int)$existingRecord['id_order_history'];
                    $updateResult = $db->execute($updateSql);
                    
                    if ($updateResult) {
                        PrestaShopLogger::addLog('SUCCESS: Updated existing history record ID ' . $existingRecord['id_order_history'] . ' to payment state', 1);
                        
                        $updateOrderSql = "UPDATE " . _DB_PREFIX_ . "orders SET current_state = " . (int)$paymentStateId . " WHERE id_order = " . (int)$order['id_order'];
                        $db->execute($updateOrderSql);
                        PrestaShopLogger::addLog('Order current_state updated to payment', 1);
                        
                        try {
                            $orderObj = new Order((int)$order['id_order']);
                            $history = new OrderHistory();
                            $emailResult = $history->sendEmail($orderObj);
                            PrestaShopLogger::addLog('Email notification result: ' . ($emailResult ? 'SUCCESS' : 'FAILED') . ' for order: ' . $orderNumber, 1);
                        } catch (Exception $emailException) {
                            PrestaShopLogger::addLog('Email notification exception: ' . $emailException->getMessage(), 2);
                        }
                        
                        PrestaShopLogger::addLog('Order status updated successfully to PAYMENT for order: ' . $orderNumber . ' (updated existing record)', 1);
                        
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Order status updated successfully',
                            'action' => 'updated_existing_record'
                        ]);
                        
                        return true;
                        
                    } else {
                        throw new Exception('Failed to update existing history record');
                    }
                } else {
                    PrestaShopLogger::addLog('No existing history record found, using updateorderstatus.php logic', 1);
                    
                    $history = new OrderHistory();
                    $history->id_order = (int)$order['id_order'];
                    $history->changeIdOrderState(Configuration::get('PS_OS_PAYMENT'), (int)$order['id_order']);
                    
                    try {
                        $historyResult = $history->addWithemail(true);
                        $emailSent = true;
                        PrestaShopLogger::addLog('SUCCESS: Updated order status with changeIdOrderState + addWithemail', 1);
                    } catch (Exception $e) {
                        PrestaShopLogger::addLog(
                            'Failed to send payment success email: ' . $e->getMessage(),
                            3,
                            null,
                            'Order',
                            (int)$order['id_order']
                        );
                        $emailSent = false;
                        $historyResult = true;
                    }
                    
                    if ($historyResult) {
                        PrestaShopLogger::addLog('Order status updated successfully to PAYMENT for order: ' . $orderNumber . ' (used PrestaShop standard method)', 1);
                        
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Order status updated successfully',
                            'action' => 'prestashop_standard_update'
                        ]);
                        
                        return true;
                    } else {
                        throw new Exception('Failed to update order status with PrestaShop standard method');
                    }
                }
                
            } catch (Exception $e) {
                PrestaShopLogger::addLog(
                    'Failed to update order status: ' . $e->getMessage(),
                    3,
                    null,
                    'Order',
                    (int)$order['id_order']
                );
                
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Failed to update order status: ' . $e->getMessage()
                ]);
                
                return false;
            }
        } else {
            PrestaShopLogger::addLog('Order ' . $orderNumber . ' cannot be updated. Current state: ' . $orderStateTemplate . '. Only preparation status can be updated to payment.', 2);
            
            if ($orderStateTemplate == 'payment') {
                PrestaShopLogger::addLog('Order ' . $orderNumber . ' is already in payment status, no update needed', 1);
                echo json_encode([
                    'status' => 'already_paid',
                    'orderStatus' => $orderStateTemplate
                ]);
            } else {
                PrestaShopLogger::addLog('Order ' . $orderNumber . ' is in unexpected state: ' . $orderStateTemplate . '. Expected preparation status.', 3);
                echo json_encode([
                    'status' => 'state_not_allowed',
                    'currentStatus' => $orderStateTemplate,
                    'expectedStatus' => 'preparation'
                ]);
            }
            
            return true;
        }
    }
    
    public function runTest($orderNumber, $userId, $emailAddress = null) {
        echo "Calling updateOrderStatus method...\n";
        return $this->updateOrderStatus($orderNumber, $userId, $emailAddress);
    }
}

$tester = new OrderStatusTester();
echo "Starting test execution...\n\n";

try {
    $result = $tester->runTest($testOrderNumber, $testUserId, $testEmail);
    echo "\nTest completed successfully!\n";
    echo "Method returned: " . ($result ? 'true' : 'false') . "\n";
} catch (Exception $e) {
    echo "\nTest failed with exception: " . $e->getMessage() . "\n";
}

echo "\nTest finished.\n";

?>