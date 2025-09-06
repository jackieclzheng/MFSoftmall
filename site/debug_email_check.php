<?php
require_once('config/config.inc.php');
require_once('init.php');

$db = Db::getInstance();

echo "=== Checking Order Detail Table ===\n";

// ÀåhÓ„
$columns = $db->executeS("SHOW COLUMNS FROM ps_order_detail");
echo "Columns containing 'email':\n";
foreach ($columns as $column) {
    if (stripos($column['Field'], 'email') !== false) {
        echo "- " . $column['Field'] . " (" . $column['Type'] . ")\n";
    }
}

// åâ¢U 1223 „@	Wµ
echo "\nOrder 1223 details:\n";
$orderDetail = $db->getRow("SELECT * FROM ps_order_detail WHERE id_order = 1223 LIMIT 1");
if ($orderDetail) {
    foreach ($orderDetail as $key => $value) {
        if (stripos($key, 'email') !== false) {
            echo "$key: '$value'\n";
        }
    }
} else {
    echo "No order details found for order 1223\n";
}

// KÕwS„åâ
echo "\nTesting specific email query:\n";
$email = $db->getValue("SELECT customer_email FROM ps_order_detail WHERE id_order = 1223 LIMIT 1");
echo "Email result: '$email'\n";
echo "Email type: " . gettype($email) . "\n";

$emailRow = $db->getRow("SELECT customer_email FROM ps_order_detail WHERE id_order = 1223 LIMIT 1");
echo "Email row result: " . print_r($emailRow, true) . "\n";