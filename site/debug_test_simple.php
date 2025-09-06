<?php
/**
 * Simplified test for updateOrderStatus method
 * Only tests database connection and order verification
 */

echo "=== Simplified testGuestOrderUpdate Test ===\n";
echo "Running from: " . __FILE__ . "\n";
echo "Working dir: " . getcwd() . "\n";
echo "Date: " . date("Y-m-d H:i:s") . "\n\n";

define("_DB_PREFIX_", "ps_");

// Simulate testGuestOrderUpdate method
echo "=== Simulating testGuestOrderUpdate ===\n";
echo "Test parameters:\n";
echo "- Order Number: VGJEWEIXO\n";
echo "- User ID: 0 (Guest)\n"; 
echo "- Email: jackieclzheng@gmail.com\n\n";

// Test database connection
echo "=== Testing Database Connection ===\n";
try {
    $host = "localhost";
    $dbname = "mamppro";
    $username = "root"; 
    $password = "Test@123456";
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Database connected\n";
    
    // Verify order exists and belongs to guest customer
    echo "=== Checking Order VGJEWEIXO ===\n";
    $stmt = $pdo->prepare("SELECT * FROM ps_orders WHERE reference = ?");
    $stmt->execute(["VGJEWEIXO"]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        echo "✓ Order found:\n";
        echo "  Order ID: " . $order["id_order"] . "\n";
        echo "  Reference: " . $order["reference"] . "\n";
        echo "  Customer ID: " . $order["id_customer"] . "\n";
        echo "  Current State: " . $order["current_state"] . "\n";
        
        // Verify it's a guest order
        if ($order["id_customer"] == 0) {
            echo "✓ Confirmed: Order belongs to guest customer (id=0)\n";
        } else {
            echo "⚠ Warning: Order belongs to registered customer ID=" . $order["id_customer"] . "\n";
        }
        
        // Get state name
        $stmt2 = $pdo->prepare("SELECT name FROM ps_order_state_lang WHERE id_order_state = ? AND id_lang = 1");
        $stmt2->execute([$order["current_state"]]);
        $state = $stmt2->fetch(PDO::FETCH_ASSOC);
        if ($state) {
            echo "  State Name: " . $state["name"] . "\n";
        }
        
        echo "✓ Order verification successful\n";
        
    } else {
        echo "✗ Order VGJEWEIXO not found\n";
        echo "Checking similar orders...\n";
        $stmt3 = $pdo->query("SELECT reference FROM ps_orders WHERE reference LIKE \"%VGJ%\" LIMIT 3");
        while ($row = $stmt3->fetch(PDO::FETCH_ASSOC)) {
            echo "  Found: " . $row["reference"] . "\n";
        }
    }
    
    echo "\n=== Test Results ===\n";
    echo "✓ Database connection: OK\n";
    echo "✓ Order lookup: " . ($order ? "OK" : "FAILED") . "\n";
    echo "✓ Guest verification: " . ($order && $order["id_customer"]==0 ? "OK" : "FAILED") . "\n";
    
    // Show available states for reference
    echo "\n=== Available Order States ===\n";
    $result = $pdo->query("SELECT id_order_state, name FROM ps_order_state_lang WHERE id_lang = 1 ORDER BY id_order_state LIMIT 10");
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "ID " . $row["id_order_state"] . ": " . $row["name"] . "\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n=== Test Complete ===\n";
echo "This simulated the core validation logic of testGuestOrderUpdate\n";
EOF < /dev/null