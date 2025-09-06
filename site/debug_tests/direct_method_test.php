<?php
/**
 * Direct method test for updateOrderStatus
 */

// Include PrestaShop bootstrap
require_once(dirname(__FILE__) . '/../config/config.inc.php');
require_once(dirname(__FILE__) . '/../init.php');

echo "Starting direct method test...\n";

// Test the exact SQL queries from the updateOrderStatus method
function testGuestOrderQueries($orderNumber, $emailAddress) {
    echo "=== Testing Guest Order Queries ==="."\n";
    
    $db = Db::getInstance();
    
    // First step: Query orders table for guest order
    $orderOnlySql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = 0";
    $orderOnlySql = str_replace(["\n", "\r", "\t"], ' ', $orderOnlySql);
    $orderOnlySql = preg_replace('/\s+/', ' ', $orderOnlySql);
    $orderOnlySql = trim($orderOnlySql);
    
    echo "Step 1 SQL: " . $orderOnlySql . "\n";
    $guestOrderRow = $db->getRow($orderOnlySql);
    echo "Step 1 result: " . print_r($guestOrderRow, true) . "\n";
    echo "Step 1 result type: " . gettype($guestOrderRow) . "\n";
    echo "Step 1 result empty: " . (empty($guestOrderRow) ? 'YES' : 'NO') . "\n";
    echo "Step 1 result boolean: " . ($guestOrderRow ? 'TRUE' : 'FALSE') . "\n";
    
    if (is_array($guestOrderRow)) {
        echo "Step 1 result count: " . count($guestOrderRow) . "\n";
        echo "Step 1 result keys: " . implode(',', array_keys($guestOrderRow)) . "\n";
    }
    
    if ($guestOrderRow) {
        // Second step: Check email in order_detail table
        $emailCheckSql = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$guestOrderRow['id_order'] . ' LIMIT 1';
        echo "Step 2 SQL: " . $emailCheckSql . "\n";
        
        // Try executeS first
        $emailRows = $db->executeS($emailCheckSql);
        echo "Step 2 executeS result: " . print_r($emailRows, true) . "\n";
        
        $emailRow = $db->getRow($emailCheckSql);
        echo "Step 2 getRow result: " . print_r($emailRow, true) . "\n";
        
        // Use the working method (executeS)
        if ($emailRows && count($emailRows) > 0) {
            $emailRow = $emailRows[0];
        }
        
        if ($emailRow && $emailRow['customer_email'] === $emailAddress) {
            echo "Email verification: PASSED\n";
            return [
                'id_order' => (int)$guestOrderRow['id_order'],
                'current_state' => (int)$guestOrderRow['current_state'],
            ];
        } else {
            echo "Email verification: FAILED\n";
            return false;
        }
    } else {
        echo "Guest order not found\n";
        return false;
    }
}

// Test database connectivity
function testDatabaseConnectivity() {
    echo "=== Testing Database Connectivity ==="."\n";
    
    try {
        $db = Db::getInstance();
        
        // Simple test
        $testResult = $db->getRow("SELECT 1 as test_value");
        echo "Simple query result: " . print_r($testResult, true) . "\n";
        
        // Check orders table
        $orderCount = $db->getValue("SELECT COUNT(*) FROM " . _DB_PREFIX_ . "orders");
        echo "Total orders: " . $orderCount . "\n";
        
        // Check specific order
        $orderCheck = $db->getRow("SELECT id_order, reference, id_customer, current_state FROM " . _DB_PREFIX_ . "orders WHERE reference = 'VGJEWEIXO'");
        echo "Order VGJEWEIXO: " . print_r($orderCheck, true) . "\n";
        
        // Check if order exists with different id_customer values
        $allOrdersWithRef = $db->executeS("SELECT id_order, reference, id_customer, current_state FROM " . _DB_PREFIX_ . "orders WHERE reference = 'VGJEWEIXO'");
        echo "All orders with reference VGJEWEIXO: " . print_r($allOrdersWithRef, true) . "\n";
        
        return true;
    } catch (Exception $e) {
        echo "Database error: " . $e->getMessage() . "\n";
        return false;
    }
}

// Run tests
try {
    // Test database first
    if (!testDatabaseConnectivity()) {
        echo "Database tests failed, aborting.\n";
        exit(1);
    }
    
    // Test the problematic guest order
    $result = testGuestOrderQueries('VGJEWEIXO', 'jackieclzheng@gmail.com');
    echo "Final test result: " . ($result ? 'FOUND ORDER' : 'ORDER NOT FOUND') . "\n";
    
    if ($result) {
        echo "Order details: " . print_r($result, true) . "\n";
    }
    
} catch (Exception $e) {
    echo "Test failed with exception: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "Direct method test completed.\n";
