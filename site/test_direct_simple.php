<?php
/**
 * Simple direct test
 */
echo "=== Simple Direct Test ===\n";

require_once dirname(__FILE__) . '/config/config.inc.php';
require_once dirname(__FILE__) . '/modules/tinlike/controllers/front/notifyorder.php';

class DirectCaller {
    private $controller;
    
    public function __construct() {
        $this->controller = new TinlikeNotifyOrderModuleFrontController();
    }
    
    public function callUpdateMethod($orderNumber, $userId, $email) {
        try {
            $reflection = new ReflectionClass($this->controller);
            $method = $reflection->getMethod('updateOrderStatus'); 
            $method->setAccessible(true);
            return $method->invoke($this->controller, $orderNumber, $userId, $email);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function checkOrderPre($orderNumber) {
        $db = Db::getInstance();
        return $db->getRow("SELECT id_order, reference, current_state FROM ps_orders WHERE reference = ?", [$orderNumber]);
    }
}

// Execute test
try {
    echo "Executing direct method call...\n";
    
    $caller = new DirectCaller();
    
    echo "Current order state:\n";
    $current = $caller->checkOrderPre("VGJEWEIXO");
    echo json_encode($current) . "\n";
    
    echo "Calling updateOrderStatus method...\n";
    $result = $caller->callUpdateMethod("VGJEWEIXO", 0, "jackieclzheng@gmail.com");
    
    echo "Result: " . ($result ? "SUCCESS" : "FAILED") . "\n";
    
} catch (Exception $e) {
    echo "Fatal error: " . $e->getMessage() . "\n";
}
