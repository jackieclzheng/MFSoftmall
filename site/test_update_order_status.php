<?php

// Simple test script for updateOrderStatus method
// Simulates PrestaShop environment

// Mock PrestaShopLogger class
class PrestaShopLogger {
    public static function addLog($message, $level = 1, $context = null, $objectType = null, $objectId = null) {
        $levelNames = [1 => 'INFO', 2 => 'WARNING', 3 => 'ERROR'];
        $levelName = isset($levelNames[$level]) ? $levelNames[$level] : 'UNKNOWN';
        echo "[" . date('Y-m-d H:i:s') . "] [{$levelName}] {$message}\n";
    }
}

// Mock Db class
class Db {
    private static $instance;
    private $connection;
    
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function __construct() {
        try {
            $this->connection = new mysqli('localhost', 'root', 'root', 'prestashop_db');
            if ($this->connection->connect_error) {
                echo "Database connection failed: " . $this->connection->connect_error . "\n";
                echo "Using mock data instead...\n\n";
                $this->connection = null;
            }
        } catch (Exception $e) {
            echo "Database connection exception: " . $e->getMessage() . "\n";
            echo "Using mock data instead...\n\n";
            $this->connection = null;
        }
    }
    
    public function getRow($sql) {
        echo "Executing SQL: {$sql}\n";
        
        if (!$this->connection) {
            // Return mock data
            if (strpos($sql, 'reference = \'ORDER123\'') !== false) {
                return ['id_order' => 1, 'current_state' => 3];
            } elseif (strpos($sql, 'reference = \'ORDER456\'') !== false) {
                return ['id_order' => 2, 'current_state' => 3];
            } elseif (strpos($sql, 'customer_email') !== false) {
                return ['customer_email' => 'guest@example.com'];
            }
            return false;
        }
        
        $result = $this->connection->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }
    
    public function getValue($sql) {
        echo "Executing SQL: {$sql}\n";
        
        if (!$this->connection) {
            // Return mock data
            if (strpos($sql, 'order_state_lang') !== false) {
                return 'preparation';
            } elseif (strpos($sql, 'order_state') !== false) {
                return 'preparation';
            }
            return null;
        }
        
        $result = $this->connection->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_array();
            return $row[0];
        }
        return false;
    }
}

// Mock pSQL function
function pSQL($string) {
    $db = Db::getInstance();
    if (isset($db->connection) && $db->connection) {
        return mysqli_real_escape_string($db->connection, $string);
    }
    return addslashes($string);
}

// Mock Configuration class
class Configuration {
    public static function get($key) {
        if ($key === 'PS_OS_PAYMENT') {
            return 2;
        }
        return null;
    }
}

// Mock Order class
class Order {
    public $id;
    public $current_state;
    
    public function __construct($id) {
        $this->id = $id;
        $this->current_state = 3;
    }
    
    public function setCurrentState($state) {
        echo "Setting order {$this->id} state to {$state}\n";
        $this->current_state = $state;
        return true;
    }
}

// Mock OrderHistory class
class OrderHistory {
    public $id_order;
    public $id_employee;
    public $id_order_state;
    public $date_add;
    
    public function add() {
        echo "Adding order history: Order {$this->id_order}, State {$this->id_order_state}\n";
        return true;
    }
    
    public function sendEmail($order) {
        echo "Sending email notification for order {$order->id}\n";
        return true;
    }
}

// Mock Validate class
class Validate {
    public static function isLoadedObject($object) {
        return isset($object->id) && $object->id > 0;
    }
}

// Mock Context and related classes
class Language {
    public $id = 1;
}

class Context {
    public $language;
    
    public function __construct() {
        $this->language = new Language();
    }
}

// Mock constants
define('_DB_PREFIX_', 'ps_');

// Test class
class TestOrderStatusUpdater {
    private $context;
    
    public function __construct() {
        $this->context = new Context();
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

            if ($guestOrderRow) {
                $emailCheckSql = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$guestOrderRow['id_order'] . ' LIMIT 1';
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
            $sql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = " . (int)$userId . " LIMIT 1";
        }

        $sql = str_replace(["\n", "\r", "\t"], ' ', $sql);
        $sql = preg_replace('/\s+/', ' ', $sql);
        $sql = trim($sql);
        
        PrestaShopLogger::addLog('updateOrderStatus sql: ' . $sql, 1);
        
        if ($userId != 0) {
            $order = $db->getRow($sql);
            PrestaShopLogger::addLog('Registered user getRow executed - SQL: ' . $sql . ', Result: ' . print_r($order, true), 1);
        } else {
            PrestaShopLogger::addLog('Guest order already processed in two-step verification, skipping getRow', 1);
        }
        
        if ($order) {
            $stateTemplateSql = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE id_order_state = ' . (int)$order['current_state'] . ' AND id_lang = ' . (int)$this->context->language->id . ' LIMIT 1';
            $stateTemplate = $db->getValue($stateTemplateSql);
            PrestaShopLogger::addLog('State template result with lang: ' . ($stateTemplate ?: 'NULL'), 1);
            
            if (!$stateTemplate) {
                $stateTemplateSql2 = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state WHERE id_order_state = ' . (int)$order['current_state'] . ' LIMIT 1';
                $stateTemplate = $db->getValue($stateTemplateSql2);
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
            return false;
        }
    
        $orderStateTemplate = $order['template'];
        PrestaShopLogger::addLog('Current order state template: ' . $orderStateTemplate, 1);
    
        PrestaShopLogger::addLog('Checking if order can be updated. Current state: ' . $orderStateTemplate . ', required state: preparation', 1);
        
        if ($orderStateTemplate == 'preparation') {
            try {
                $paymentStateId = Configuration::get('PS_OS_PAYMENT');
                PrestaShopLogger::addLog('Payment state ID: ' . $paymentStateId, 1);
                
                $orderObj = new Order((int)$order['id_order']);
                PrestaShopLogger::addLog('Order object loaded - ID: ' . $orderObj->id . ', current_state: ' . $orderObj->current_state, 1);
                
                if (!Validate::isLoadedObject($orderObj)) {
                    throw new Exception('Cannot load order object');
                }
                
                PrestaShopLogger::addLog('Before setCurrentState - Order ID: ' . $orderObj->id . ', new state: ' . $paymentStateId, 1);
                $setStateResult = $orderObj->setCurrentState($paymentStateId);
                PrestaShopLogger::addLog('setCurrentState result: ' . ($setStateResult ? 'SUCCESS' : 'FAILED'), 1);
                
                $history = new OrderHistory();
                $history->id_order = (int)$order['id_order'];
                $history->id_employee = 0;
                $history->id_order_state = $paymentStateId;
                $history->date_add = date('Y-m-d H:i:s');
                
                PrestaShopLogger::addLog('Creating OrderHistory - order_id: ' . $history->id_order . ', state: ' . $history->id_order_state, 1);
                
                $historyResult = $history->add();
                PrestaShopLogger::addLog('OrderHistory add result: ' . ($historyResult ? 'SUCCESS' : 'FAILED'), 1);
                
                if (!$historyResult) {
                    throw new Exception('Failed to add order history');
                }
                
                try {
                    $emailResult = $history->sendEmail($orderObj);
                    PrestaShopLogger::addLog('Email notification result: ' . ($emailResult ? 'SUCCESS' : 'FAILED') . ' for order: ' . $orderNumber, 1);
                } catch (Exception $emailException) {
                    PrestaShopLogger::addLog('Email notification exception: ' . $emailException->getMessage(), 2);
                }
                
                PrestaShopLogger::addLog('Order status updated successfully to PAYMENT for order: ' . $orderNumber, 1);
                
                echo "\n=== SUCCESS RESPONSE ===\n";
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Order status updated successfully'
                ]) . "\n";
                
                return true;
                
            } catch (Exception $e) {
                PrestaShopLogger::addLog('Failed to update order status: ' . $e->getMessage(), 3);
                
                echo "\n=== ERROR RESPONSE ===\n";
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Failed to update order status: ' . $e->getMessage()
                ]) . "\n";
                
                return false;
            }
        } else {
            PrestaShopLogger::addLog('Order ' . $orderNumber . ' cannot be updated. Current state: ' . $orderStateTemplate . '. Only preparation status can be updated to payment.', 2);
            
            if ($orderStateTemplate == 'payment') {
                echo "\n=== ALREADY PAID RESPONSE ===\n";
                echo json_encode([
                    'status' => 'already_paid',
                    'orderStatus' => $orderStateTemplate
                ]) . "\n";
            } else {
                echo "\n=== STATE NOT ALLOWED RESPONSE ===\n";
                echo json_encode([
                    'status' => 'state_not_allowed',
                    'currentStatus' => $orderStateTemplate,
                    'expectedStatus' => 'preparation'
                ]) . "\n";
            }
            
            return true;
        }
    }
    
    public function testUpdateOrderStatus($orderNumber, $userId, $emailAddress = null) {
        echo "=== TESTING UPDATE ORDER STATUS ===\n";
        echo "Order Number: {$orderNumber}\n";
        echo "User ID: {$userId}\n";
        echo "Email: " . ($emailAddress ?: 'none') . "\n";
        echo "=================================\n\n";
        
        return $this->updateOrderStatus($orderNumber, $userId, $emailAddress);
    }
}

// Run tests
echo "Order Status Update Test Script\n";
echo "================================\n\n";

$tester = new TestOrderStatusUpdater();

echo "TEST 1: Registered User Order\n";
echo "------------------------------\n";
$tester->testUpdateOrderStatus('ORDER123', 42, 'user@example.com');

echo "\n\n";

echo "TEST 2: Guest User Order\n";
echo "------------------------\n";
$tester->testUpdateOrderStatus('ORDER456', 0, 'guest@example.com');

echo "\n\n";

echo "TEST 3: Guest User Order Without Email (Should Fail)\n";
echo "---------------------------------------------------\n";
$tester->testUpdateOrderStatus('ORDER789', 0, null);

echo "\n\nTest completed!\n";

?>