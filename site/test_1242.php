<?php
// Test specific order 1242
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(dirname(__FILE__).'/config/config.inc.php');

echo "=== Testing Order 1242 Email ===\n";

$db = Db::getInstance();
$testOrderId = 1242;
$paymentStateId = 2; // Payment state

// First check if we can get the data correctly
$testSql = "SELECT osl.`template`, 
    COALESCE(c.`lastname`, od.`customer_lname`) AS lastname,
    COALESCE(c.`firstname`, od.`customer_fname`) AS firstname,
    COALESCE(c.`email`, od.`customer_email`) AS email, 
    os.`module_name`, os.`id_order_state`, os.`pdf_invoice`, os.`pdf_delivery`, os.`send_email`
    FROM `ps_orders` o 
    LEFT JOIN `ps_customer` c ON o.`id_customer` = c.`id_customer`
    LEFT JOIN `ps_order_detail` od ON o.`id_order` = od.`id_order`
    LEFT JOIN `ps_order_state` os ON os.`id_order_state` = $paymentStateId
    LEFT JOIN `ps_order_state_lang` osl ON (os.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = o.`id_lang`)
    WHERE o.`id_order` = $testOrderId";

echo "Test SQL:\n$testSql\n\n";

$result = $db->getRow($testSql);
echo "Test result:\n";
print_r($result);

if (isset($result['template']) && Validate::isEmail($result['email'])) {
    echo "\nEmail conditions MET!\n";
    echo "Template: " . $result['template'] . "\n";
    echo "Email: " . $result['email'] . "\n";
    echo "Send email flag: " . $result['send_email'] . "\n";
    
    // Check Chinese language
    $chineseId = Language::getIdByIso('zh');
    echo "Chinese language ID: " . $chineseId . "\n";
    
    if ($chineseId) {
        echo "\nTesting Mail::Send...\n";
        
        $topic = "Payment Confirmation";
        $data = array(
            '{lastname}' => $result['lastname'],
            '{firstname}' => $result['firstname'],
            '{id_order}' => $testOrderId,
            '{order_name}' => 'YQCRGATUC'
        );
        
        $mailResult = Mail::Send(
            $chineseId,
            $result['template'],
            $topic,
            $data,
            $result['email'],
            $result['firstname'] . ' ' . $result['lastname'],
            null,
            null,
            null,
            null,
            _PS_MAIL_DIR_,
            false,
            1
        );
        
        echo "Mail::Send result: " . ($mailResult ? 'SUCCESS' : 'FAILED') . "\n";
    }
} else {
    echo "\nEmail conditions NOT met:\n";
    echo "Template exists: " . (isset($result['template']) ? 'YES' : 'NO') . "\n";
    echo "Email valid: " . (isset($result['email']) && Validate::isEmail($result['email']) ? 'YES' : 'NO') . "\n";
}

echo "\n=== Test completed ===\n";
?>