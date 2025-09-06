<?php
/**
 * Test script for updateOrderStatus method
 * This script tests the updateOrderStatus method from TinlikeNotifyOrderModuleFrontController
 */

// Include PrestaShop bootstrap
require_once(dirname(__FILE__) . '/config/config.inc.php');
require_once(dirname(__FILE__) . '/init.php');

// Include the controller file
echo "Checking if controller file exists...\n";
$controllerFile = dirname(__FILE__) . '/modules/tinlike/controllers/front/notifyorder.php';
if (file_exists($controllerFile)) {
    echo "Controller file found: $controllerFile\n";
    require_once($controllerFile);
    echo "Controller file included successfully\n";
} else {
    echo "Controller file NOT found: $controllerFile\n";
    exit(1);
}

class TestUpdateOrderStatus
{
    private $controller;
    
    public function __construct()
    {
        echo "Setting up test environment...\n";
        
        // Set up basic context
        $context = Context::getContext();
        if (!$context->language) {
            try {
                $context->language = new Language(1);
                echo "Language context set\n";
            } catch (Exception $e) {
                echo "Warning: Could not set language context: " . $e->getMessage() . "\n";
            }
        }
        
        // Initialize the controller with minimal setup
        try {
            echo "Creating controller instance...\n";
            $this->controller = new TinlikeNotifyOrderModuleFrontController();
            echo "Controller created successfully\n";
        } catch (Exception $e) {
            echo "Failed to create controller: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
    
    /**
     * Test guest order update with valid email
     */
    public function testGuestOrderUpdate()
    {
        echo "=== Testing Guest Order Update ===\n";
        
        // $orderNumber = 'VGJEWEIXQ'; // From the logs VGJEWEIXO
        $orderNumber = 'VGJEWEIXO'; 
        $userId = 0; // Guest user
        $emailAddress = 'jackieclzheng@gmail.com'; // From the logs
        
        echo "Testing with:\n";
        echo "- Order Number: {$orderNumber}\n";
        echo "- User ID: {$userId}\n";
        echo "- Email: {$emailAddress}\n\n";
        
        // Use reflection to access the private method
        $reflection = new ReflectionClass($this->controller);
        $method = $reflection->getMethod('updateOrderStatus');
        $method->setAccessible(true);
        
        try {
            $result = $method->invoke($this->controller, $orderNumber, $userId, $emailAddress);
            echo "Result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";
        } catch (Exception $e) {
            echo "Exception: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    /**
     * Test registered user order update
     */
    public function testRegisteredUserOrderUpdate()
    {
        echo "=== Testing Registered User Order Update ===\n";
        
        // You can modify these values based on actual data in your system
        $orderNumber = 'TEST123'; 
        $userId = 1; // Registered user ID
        $emailAddress = null; // Not required for registered users
        
        echo "Testing with:\n";
        echo "- Order Number: {$orderNumber}\n";
        echo "- User ID: {$userId}\n";
        echo "- Email: " . ($emailAddress ?: 'null') . "\n\n";
        
        // Use reflection to access the private method
        $reflection = new ReflectionClass($this->controller);
        $method = $reflection->getMethod('updateOrderStatus');
        $method->setAccessible(true);
        
        try {
            $result = $method->invoke($this->controller, $orderNumber, $userId, $emailAddress);
            echo "Result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";
        } catch (Exception $e) {
            echo "Exception: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    /**
     * Test guest order without email (should fail)
     */
    public function testGuestOrderWithoutEmail()
    {
        echo "=== Testing Guest Order Without Email (Should Fail) ===\n";
        
        $orderNumber = 'VGJEWEIXQ';
        $userId = 0; // Guest user
        $emailAddress = null; // No email provided
        
        echo "Testing with:\n";
        echo "- Order Number: {$orderNumber}\n";
        echo "- User ID: {$userId}\n";
        echo "- Email: null\n\n";
        
        // Use reflection to access the private method
        $reflection = new ReflectionClass($this->controller);
        $method = $reflection->getMethod('updateOrderStatus');
        $method->setAccessible(true);
        
        try {
            $result = $method->invoke($this->controller, $orderNumber, $userId, $emailAddress);
            echo "Result: " . ($result ? 'SUCCESS' : 'FAILED') . " (Expected: FAILED)\n";
        } catch (Exception $e) {
            echo "Exception: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    /**
     * Test with non-existent order
     */
    public function testNonExistentOrder()
    {
        echo "=== Testing Non-Existent Order ===\n";
        
        $orderNumber = 'NONEXISTENT123';
        $userId = 0;
        $emailAddress = 'test@example.com';
        
        echo "Testing with:\n";
        echo "- Order Number: {$orderNumber}\n";
        echo "- User ID: {$userId}\n";
        echo "- Email: {$emailAddress}\n\n";
        
        // Use reflection to access the private method
        $reflection = new ReflectionClass($this->controller);
        $method = $reflection->getMethod('updateOrderStatus');
        $method->setAccessible(true);
        
        try {
            $result = $method->invoke($this->controller, $orderNumber, $userId, $emailAddress);
            echo "Result: " . ($result ? 'SUCCESS' : 'FAILED') . " (Expected: FAILED)\n";
        } catch (Exception $e) {
            echo "Exception: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    /**
     * Test database connection and basic query
     */
    public function testDatabaseConnection()
    {
        echo "=== Testing Database Connection ===\n";
        
        try {
            $db = Db::getInstance();
            
            // Test simple query
            $testResult = $db->getRow("SELECT 1 as test_value");
            echo "Simple query test: " . print_r($testResult, true) . "\n";
            
            // Test orders table access
            $orderCount = $db->getValue("SELECT COUNT(*) FROM " . _DB_PREFIX_ . "orders");
            echo "Total orders in database: " . $orderCount . "\n";
            
            // Test specific order from logs
            $orderCheck = $db->getRow("SELECT id_order, reference, id_customer, current_state FROM " . _DB_PREFIX_ . "orders WHERE reference = 'VGJEWEIXQ'");
            echo "Order VGJEWEIXQ check: " . print_r($orderCheck, true) . "\n";
            
        } catch (Exception $e) {
            echo "Database test failed: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    /**
     * Run all tests
     */
    public function runAllTests()
    {
        echo "Starting UpdateOrderStatus Test Suite\n";
        echo "=====================================\n\n";
        
        $this->testDatabaseConnection();
        $this->testGuestOrderUpdate();
        $this->testGuestOrderWithoutEmail();
        $this->testNonExistentOrder();
        $this->testRegisteredUserOrderUpdate();
        
        echo "All tests completed. Check the logs for detailed information.\n";
    }
}

// Run the tests
echo "Starting test execution...\n";

try {
    echo "Creating TestUpdateOrderStatus instance...\n";
    $tester = new TestUpdateOrderStatus();
    echo "Running all tests...\n";
    $tester->runAllTests();
} catch (Exception $e) {
    echo "Test setup failed: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    echo "Make sure PrestaShop is properly configured and the database is accessible.\n";
}

echo "Test execution completed.\n";