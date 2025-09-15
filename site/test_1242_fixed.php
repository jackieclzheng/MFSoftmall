<?php
// Test order 1242 with correct field names
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(dirname(__FILE__).'/config/config.inc.php');

echo "=== Testing Order 1242 Email (Fixed) ===\n";

$db = Db::getInstance();
$testOrderId = 1242;
$paymentStateId = 2;

// Corrected SQL - order_detail table doesn't have customer_fname/customer_lname
$testSql = "SELECT osl.`template`, 
    COALESCE(c.`lastname`, '') AS lastname,
    COALESCE(c.`firstname`, '') AS firstname,
    COALESCE(c.`email`, od.`customer_email`) AS email, 
    os.`module_name`, os.`id_order_state`, os.`pdf_invoice`, os.`pdf_delivery`, os.`send_email`,
    osl.`name` as osname
    FROM `ps_orders` o 
    LEFT JOIN `ps_customer` c ON o.`id_customer` = c.`id_customer`
    LEFT JOIN `ps_order_detail` od ON o.`id_order` = od.`id_order`
    LEFT JOIN `ps_order_state` os ON os.`id_order_state` = $paymentStateId
    LEFT JOIN `ps_order_state_lang` osl ON (os.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = o.`id_lang`)
    WHERE o.`id_order` = $testOrderId";

echo "Fixed SQL:\n$testSql\n\n";

$result = $db->getRow($testSql);
echo "Result:\n";
print_r($result);

if (isset($result['template']) && Validate::isEmail($result['email'])) {
    echo "\n Email conditions MET!\n";
    echo "Template: " . $result['template'] . "\n";
    echo "Email: " . $result['email'] . "\n";
    echo "Send email flag: " . $result['send_email'] . "\n";
    echo "Topic: " . $result['osname'] . "\n";
    
    // Check Chinese language
    $chineseId = Language::getIdByIso('zh');
    echo "Chinese language ID: " . $chineseId . "\n";
    
    if ($chineseId) {
        echo "\n>� Testing Mail::Send...\n";
        
        $topic = $result['osname'];
        $data = array(
            '{lastname}' => $result['lastname'] ?: 'Guest',
            '{firstname}' => $result['firstname'] ?: 'Customer',
            '{id_order}' => $testOrderId,
            '{order_name}' => 'YQCRGATUC',
            '{total_paid}' => '15.00'
        );
        
        echo "Mail data:\n";
        print_r($data);
        
        $mailResult = Mail::Send(
            $chineseId,
            $result['template'],
            $topic,
            $data,
            $result['email'],
            ($result['firstname'] ?: 'Customer') . ' ' . ($result['lastname'] ?: 'Guest'),
            null,
            null,
            null,
            null,
            _PS_MAIL_DIR_,
            false,
            1
        );
        
        echo "\n=� Mail::Send result: " . ($mailResult ? ' SUCCESS' : 'L FAILED') . "\n";
        
        if (!$mailResult) {
            echo "Check mail configuration and templates\n";
        }
    }
} else {
    echo "\nL Email conditions NOT met:\n";
    echo "Template exists: " . (isset($result['template']) ? 'YES (' . $result['template'] . ')' : 'NO') . "\n";
    echo "Email valid: " . (isset($result['email']) && Validate::isEmail($result['email']) ? 'YES (' . $result['email'] . ')' : 'NO') . "\n";
    echo "Send email: " . ($result['send_email'] ?? 'N/A') . "\n";
}

echo "\n=== Test completed ===\n";
?>