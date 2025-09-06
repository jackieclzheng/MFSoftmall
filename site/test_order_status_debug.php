<?php
/**
 * Debug version of test_update_order_status.php
 * With enhanced error reporting
 */

// Include PrestaShop bootstrap with error tracking
echo "=== Debug Test for updateOrderStatus Method ===\n";
echo "Starting at: " . date('Y-m-d H:i:s') . "\n";

// Track execution time
$startTime = microtime(true);

// Include config with error handling
echo "Loading PrestaShop configuration...\n";
try {
    if (file_exists('./config/config.inc.php')) {
        echo "✓ Found config.inc.php\n";
        require_once('./config/config.inc.php');
        echo "✓ Config loaded\n";
    } else {
        echo "✗ config.inc.php not found\n";
        exit(1);
    }
    
    if (file_exists('./init.php')) {
        echo "✓ Found init.php\n";
        require_once('./init.php');
        echo "✓ Init loaded\n";
    } else {
        echo "⚠ init.php not found, continuing...\n";
    }
} catch (Exception $e) {
    echo "✗ Error loading PrestaShop: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}

// Include controller
echo "\nLoading controller...\n";
$controllerFile = './modules/tinlike/controllers/front/notifyorder.php';
if (file_exists($controllerFile)) {
    echo "✓ Controller file found: $controllerFile\n";
    try {
        require_once($controllerFile);
        echo "✓ Controller loaded\n";
    } catch (Exception $e) {
        echo "✗ Error loading controller: " . $e->getMessage() . "\n";
        exit(1);
    }
} else {
    echo "✗ Controller file NOT found: $controllerFile\n";
    exit(1);
}

/**
 * Debug test class
 */
class DebugTestUpdateOrderStatus
{
    private $controller;
    private $connectionEstablished = false;
    
    public function __construct()
    {
        echo "\n=== Setting up test environment ===\n";
        
        // Try to set up PrestaShop context
        try {
            echo "Setting up PrestaShop context...\n";
            
            // Ensure Language class exists
            if (\!class_exists('Language')) {
                echo "✗ Language class not found\n";
                throw new Exception("PrestaShop classes not loaded properly");
            }
            
            // Set up context
            $context = Context::getContext();
            echo "✓ Got PrestaShop context\n";
            
            if (\!$context->language) {
                try {
                    echo "Setting up language context...\n";
                    $context->language = new Language(1);
                    echo "✓ Language context set\n";
                } catch (Exception $e) {
                    echo "⚠ Warning: Could not set language context: " . $e->getMessage() . "\n";
                }
            }
            
        } catch (Exception $e) {
            echo "⚠ Context setup issue: " . $e->getMessage() . "\n";
        }
        
        // Create controller with detailed error tracking
        echo "Creating controller instance...\n";
        try {
            if (\!class_exists('TinlikeNotifyOrderModuleFrontController')) {
                echo "✗ Controller class TinlikeNotifyOrderModuleFrontController not found\n";
                echo "Available classes containing 'order':\n";
                $classes = get_declared_classes();
                foreach ($classes as $class) {
                    if (stripos($class, 'order') \!== false) {
                        echo "  - $class\n";
                    }
                }
                throw new Exception("Controller class not found");
            }
            
            echo "✓ Controller class found, creating instance...\n";
            $this->controller = new TinlikeNotifyOrderModuleFrontController();
            echo "✓ Controller instance created successfully\n";
            
        } catch (Exception $e) {
            echo "✗ Failed to create controller: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . "::" . $e->getLine() . "\n";
            echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
            throw $e;
        }
    }
    
    /**
     * Test guest order update with detailed reporting
     */
    public function testGuestOrderUpdateDebug()
    {
        echo "\n=== Debug: Testing Guest Order Update ===\n";
        
        $orderNumber = 'VGJEWEIXO';
        $userId = 0;
        $emailAddress = 'jackieclzheng@gmail.com';
        
        echo "Test parameters:\n";
        echo "- Order Number: $orderNumber\n";
        echo "- User ID: $userId\n";
        echo "- Email: $emailAddress\n\n";
        
        // Check if controller has the method
        echo "Checking controller methods...\n";
        $reflection = new ReflectionClass($this->controller);
        $methods = $reflection->getMethods();
        
        echo "Controller has " . count($methods) . " methods:\n";
        $updateOrderMethod = null;
        foreach ($methods as $method) {
            if ($method->getName() === 'updateOrderStatus') {
                $updateOrderMethod = $method;
                echo "  ✓ Found: " . $method->getName() . "\n";
            } else {
                echo "  - " . $method->getName() . "\n";
            }
        }
        
        if (\!$updateOrderMethod) {
            echo "✗ Method updateOrderStatus not found in controller\n";
            return false;
        }
        
        echo "✓ Method found, checking accessibility...\n";
        echo "Method visibility: " . ($updateOrderMethod->isPrivate() ? 'private' : ($updateOrderMethod->isProtected() ? 'protected' : 'public')) . "\n";
        
        $updateOrderMethod->setAccessible(true);
        echo "✓ Method is now accessible\n";
        
        try {
            echo "Invoking updateOrderStatus method...\n";
            $result = $updateOrderMethod->invoke($this->controller, $orderNumber, $userId, $emailAddress);
            echo "✓ Method executed successfully\n";
            echo "Result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";
            return $result;
        } catch (Exception $e) {
            echo "✗ Exception during method execution: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . "::" . $e->getLine() . "\n";
            echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
            return false;
        }
    }
    
    /**
     * Test database connection
     */
    public function testDatabaseDebug()
    {
        echo "\n=== Debug: Testing Database Connection ===\n";
        
        try {
            if (\!class_exists('Db')) {
                echo "✗ Db class not found\n";
                return false;
            }
            
            echo "Getting database instance...\n";
            $db = Db::getInstance();
            echo "✓ Database instance obtained\n";
            
            echo "Testing basic query...\n";
            $testResult = $db->getRow("SELECT 1 as test_value");
            echo "✓ Simple query test result: " . print_r($testResult, true) . "\n";
            
            echo "Testing orders table...\n";
            $orderCount = $db->getValue("SELECT COUNT(*) FROM " . _DB_PREFIX_ . "orders");
            echo "✓ Total orders in database: " . $orderCount . "\n";
            
            echo "Testing specific order...\n";
            $orderCheck = $db->getRow("SELECT id_order, reference, id_customer, current_state FROM " . _DB_PREFIX_ . "orders WHERE reference = 'VGJEWEIXO'");
            echo "✓ Order VGJEWEIXO check: " . print_r($orderCheck, true) . "\n";
            
            return true;
            
        } catch (Exception $e) {
            echo "✗ Database test failed: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . "::" . $e->getLine() . "\n";
            return false;
        }
    }
}

// Execute the debug test
try {
    echo "\n=== Starting Debug Test Execution ===\n";
    $tester = new DebugTestUpdateOrderStatus();
    $tester->testDatabaseDebug();
    $tester->testGuestOrderUpdateDebug();
    
    $endTime = microtime(true);
    echo "\n=== Debug Test finished successfully ===\n";
    echo "Total execution time: " . number_format($endTime - $startTime, 3) . " seconds\n";
    
} catch (Exception $e) {
    $endTime = microtime(true);
    echo "\n✗ Debug Test failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "::" . $e->getLine() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    echo "Execution time: " . number_format($endTime - $startTime, 3) . " seconds\n";
    exit(1);
}

echo "\nDebug test completed.\n";
EOF < /dev/null