<?php
echo "Simple PHP test started\n";

try {
    // Try to include basic PrestaShop files
    require_once(dirname(__FILE__) . '/config/config.inc.php');
    echo "config.inc.php loaded successfully\n";
    
    require_once(dirname(__FILE__) . '/init.php');
    echo "init.php loaded successfully\n";
    
    // Test database connection
    $db = Db::getInstance();
    $result = $db->getRow("SELECT 1 as test");
    echo "Database test result: " . print_r($result, true) . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "Simple test completed\n";
