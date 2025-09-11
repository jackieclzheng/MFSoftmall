<?php
require_once './config/config.inc.php';

echo "Checking email for order KHXBRCBBX\n";
echo "==================================\n\n";

$db = Db::getInstance();
$orderNumber = 'KHXBRCBBX';

// åâ¢UæÅ
$orderSql = "SELECT id_order, reference, id_customer, current_state FROM ps_orders WHERE reference = '" . pSQL($orderNumber) . "'";
$orderResult = $db->getRow($orderSql);

if ($orderResult) {
    echo "Order found:\n";
    echo "- ID: " . $orderResult['id_order'] . "\n";
    echo "- Reference: " . $orderResult['reference'] . "\n";
    echo "- Customer ID: " . $orderResult['id_customer'] . "\n";
    echo "- Current State: " . $orderResult['current_state'] . "\n\n";
    
    // åâ®±0@
    $emailSql = 'SELECT customer_email FROM ps_order_detail WHERE id_order = ' . (int)$orderResult['id_order'] . ' LIMIT 1';
    $emailResult = $db->getRow($emailSql);
    
    if ($emailResult) {
        echo "Email found: [" . $emailResult['customer_email'] . "]\n";
        echo "Email length: " . strlen($emailResult['customer_email']) . " characters\n\n";
        
        // ÀåÍïý„®±<
        $possibleEmails = [
            'jackieclzheng@gmail.com',
            'jackieclzheng@gmai',
            trim($emailResult['customer_email'])
        ];
        
        echo "Testing email matches:\n";
        foreach ($possibleEmails as $email) {
            $match = ($emailResult['customer_email'] === $email);
            echo "- '$email': " . ($match ? 'MATCH' : 'NO MATCH') . "\n";
        }
    } else {
        echo "No email found in order_detail table\n";
    }
} else {
    echo "Order KHXBRCBBX not found!\n";
}

echo "\nDone.\n";
?>