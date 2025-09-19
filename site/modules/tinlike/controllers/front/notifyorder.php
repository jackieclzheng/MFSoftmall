<?php

// 获取 PrestaShop 安装根目录
$prestashopRootDir = dirname(__DIR__, 4); // 从当前代码文件的目录向上四级

include_once(dirname(__FILE__).'/../../alipay.php');
include_once(dirname(__FILE__).'/../../aop/AopCertClient.php');
include_once(dirname(__FILE__).'/../../aop/request/AlipayTradeQueryRequest.php');
require_once $prestashopRootDir . '/config/vendor/autoload.php'; // 确保路径指向正确的autoload.php文件
use WeChatPay\Crypto\AesGcm; // 引入微信支付 SDK 的加密类



class TinlikeNotifyOrderModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        
		// 获取当前系统日期和时间，格式为 Y-m-d H:i:s
		$currentDate = date('Y-m-d H:i:s');

		// 使用PrestaShopLogger记录信息，将当前日期作为日志信息
		PrestaShopLogger::addLog('Current system date and time notify order controller: ' . $currentDate, 1);

		$context = Context::getContext();
		$link = $context->link;
		$moduleName = $this->module->name; 
		// 获取当前用户的 ID
		$userId = $context->customer->id;
		PrestaShopLogger::addLog('notify url userId: ' . $userId, 1);
		// var_dump("wxpay notify order");
		// die;

		// $payment_method = Tools::getValue('paymentMethod');
		// var_dump("payment_method");
		// var_dump($payment_method);

		// $xml = file_get_contents('php://input');
		// $data = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
		// $arrayData = json_decode(json_encode($data), true);

		$json = file_get_contents('php://input');

		PrestaShopLogger::addLog('debug wxpay notify order json data original: ' . $json, 1);

        $data = json_decode($json, true);

		PrestaShopLogger::addLog('debug wxpay notify order json_decode result: ' . print_r($data, true), 1);

		// 获取加密的 resource 数据
		if (isset($data['resource'])) {
			PrestaShopLogger::addLog('debug wxpay notify resource: ' . print_r($data['resource'], true), 1);
			$ciphertext = $data['resource']['ciphertext']; // 加密的文本
			$associatedData = $data['resource']['associated_data']; // 关联数据
			$nonce = $data['resource']['nonce']; // 随机数

			// 使用 APIv3 密钥进行解密 B7fGh9W3N8yL2P4uQ7eJ6tX1vM5zR2cX
			$apiV3Key = 'B7fGh9W3N8yL2P4uQ7eJ6tX1vM5zR2cX'; // 你的 APIv3 密钥
			PrestaShopLogger::addLog('debug wxpay notify decryptedArray before: ' . $associatedData, 1);
			
			try {
				$decryptedData = AesGcm::decrypt($ciphertext, $apiV3Key, $nonce, $associatedData);
				$decryptedArray = json_decode($decryptedData, true);

				if (!$decryptedArray) {
					PrestaShopLogger::addLog('decryptedArray is empty, decryptedData: ' . $decryptedData, 3);
					return;
				}

				if (!isset($decryptedArray['attach'])) {
					PrestaShopLogger::addLog('attach not found in decryptedArray: ' . print_r($decryptedArray, true), 3);
					return;
				}

				PrestaShopLogger::addLog('debug wxpay notify decryptedArray: ' . print_r($decryptedArray, true), 1);
				// 解析 attach 字段
				$attachData = json_decode($decryptedArray['attach'], true);
				PrestaShopLogger::addLog('debug wxpay notify attach data: ' . print_r($attachData, true), 1);
				
				// Detailed logging for each attach field
				PrestaShopLogger::addLog('debug wxpay notify attach - productId: ' . ($attachData['productId'] ?? 'NOT_SET'), 1);
				PrestaShopLogger::addLog('debug wxpay notify attach - quantity: ' . ($attachData['quantity'] ?? 'NOT_SET'), 1);
				PrestaShopLogger::addLog('debug wxpay notify attach - orderNumber: ' . ($attachData['orderNumber'] ?? 'NOT_SET'), 1);
				PrestaShopLogger::addLog('debug wxpay notify attach - userId: ' . ($attachData['userId'] ?? 'NOT_SET'), 1);
				PrestaShopLogger::addLog('debug wxpay notify attach - emailAddress: ' . (isset($attachData['emailAddress']) ? ($attachData['emailAddress'] ?: 'EMPTY_STRING') : 'NOT_SET'), 1);
				
				if (isset($attachData['orderNumber']) && !empty($attachData['orderNumber'])) {
					$orderNumber = $attachData['orderNumber'];
					$userId = (!empty($attachData['userId'])) ? $attachData['userId'] : 0;  // Guest用户设为0
					$emailAddress = (!empty($attachData['emailAddress'])) ? $attachData['emailAddress'] : null; // 提取 emailAddress
					PrestaShopLogger::addLog('debug wxpay notify processing order: ' . $orderNumber . ' userId: ' . $userId . ' email: ' . ($emailAddress ?: 'none'), 1);
					
					// 如果是guest订单但emailAddress为空，尝试从数据库获取
					if ($userId == 0 && empty($emailAddress)) {
						$db = Db::getInstance();
						$emailQuery = 'SELECT od.customer_email FROM ' . _DB_PREFIX_ . 'order_detail od LEFT JOIN ' . _DB_PREFIX_ . 'orders o ON od.id_order = o.id_order WHERE o.reference = \'' . pSQL($orderNumber) . '\' LIMIT 1';
						$emailFromDb = $db->getValue($emailQuery);
						if ($emailFromDb) {
							$emailAddress = $emailFromDb;
							PrestaShopLogger::addLog('Retrieved emailAddress from database: ' . $emailAddress, 1);
						}
					}
				} else {
					PrestaShopLogger::addLog('debug wxpay notify attach data no order number: ' . print_r($attachData, true), 1);
					$orderNumber = null;
				}
				
				// 验证支付状态是否为成功
				if (isset($decryptedArray['trade_state']) && $decryptedArray['trade_state'] === 'SUCCESS') {
					PrestaShopLogger::addLog('Payment successful for order: ' . $orderNumber, 1);
					
					// 验证必要参数并调用订单状态更新
					if (!empty($orderNumber)) {
						// 对于guest用户(userId=0)，必须有emailAddress才能更新订单
						if ($userId == 0) {
							if (!empty($emailAddress)) {
								PrestaShopLogger::addLog('Guest order update - orderNumber: ' . $orderNumber . ', email: ' . $emailAddress, 1);
								$this->updateOrderStatus($orderNumber, $userId, $emailAddress);
							} else {
								PrestaShopLogger::addLog('ERROR: Guest order cannot be updated - emailAddress is empty for order: ' . $orderNumber, 3);
							}
						} else {
							// 注册用户订单可以不需要email（使用userId验证）
							PrestaShopLogger::addLog('Registered user order update - orderNumber: ' . $orderNumber . ', userId: ' . $userId, 1);
							$this->updateOrderStatus($orderNumber, $userId, $emailAddress);
						}
					} else {
						PrestaShopLogger::addLog('ERROR: orderNumber is empty, cannot update order status', 3);
					}
				} else {
					$tradeState = isset($decryptedArray['trade_state']) ? $decryptedArray['trade_state'] : 'UNKNOWN';
					PrestaShopLogger::addLog('Payment not successful. Trade state: ' . $tradeState, 2);
				}
			} catch (Exception $e) {
				PrestaShopLogger::addLog('Decryption failed: ' . $e->getMessage(), 3);
				return;
			}
		} else {
			PrestaShopLogger::addLog('Resource field not found in the request.', 3);
			return;
		}

		// claude的写法

		// $apiV3Key = 'B7fGh9W3N8yL2P4uQ7eJ6tX1vM5zR2cX'; // 您的 APIv3 密钥

		// $resource = $data['resource'];
		// $ciphertext = $resource['ciphertext'];
		// $associatedData = $resource['associated_data'];
		// $nonce = $resource['nonce'];

		// $decrypted = decryptToString($associatedData, $nonce, $ciphertext, $apiV3Key);

		// $data_string1 = var_export($data, true);
		// PrestaShopLogger::addLog('debug wxpay notify order json data1: ' . $data_string1, 1);
		// $data_string2 = json_encode($data, JSON_PRETTY_PRINT);
		// PrestaShopLogger::addLog('debug wxpay notify order json data2: ' . $data_string2, 1);
		// $data_string3 = serialize($data);
		// PrestaShopLogger::addLog('debug wxpay notify order json data3: ' . $data_string3, 1);

		// // PrestaShopLogger::addLog('debug wxpay notify order json data: ' . $data, 1);

		// // var_dump($data);
		// // die;

		// if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        //     $this->errors[] = '收到的JSON数据无效。';
        //     return;
        // }

		// if ($decrypted !== false) {
		// 	$decryptedData = json_decode($decrypted, true);
		// 	if (isset($decryptedData['attach'])) {
		// 		$attachData = json_decode($decryptedData['attach'], true);
				
		// 		// 现在 $attachData 包含了您在支付请求中设置的自定义数据
		// 		if (isset($attachData['productId'])) {
		// 			$productId = $attachData['productId'];
		// 		} else {
		// 			$productId = null;
		// 		}
				
		// 		if (isset($attachData['quantity'])) {
		// 			$quantity = $attachData['quantity'];
		// 		} else {
		// 			$quantity = null;
		// 		}
				
		// 		if (isset($attachData['customField'])) {
		// 			$customField = $attachData['customField'];
		// 		} else {
		// 			$customField = null;
		// 		}
				
		// 		if (isset($attachData['orderNumber'])) {
		// 			$orderNumber = $attachData['orderNumber'];
		// 		} else {
		// 			$orderNumber = null;
		// 		}
				
				
		// 		// 使用这些数据进行后续处理
		// 		// ...
		// 	} else {
		// 		// attach 字段不存在
		// 		error_log('Attach field not found in the decrypted data.');
		// 	}
		// } else {
		// 	// 解密失败
		// 	error_log('Failed to decrypt the data.');
		// }


		// if ($arrayData['return_code'] === 'SUCCESS') {
		// 	$attachData = json_decode($arrayData['attach'], true);
		// 	// 处理订单逻辑
		// 	$orderNumber = $attachData['orderNumber'];
		// }


        // if (isset($data['return_code']) && $data['return_code'] === 'SUCCESS') {
        //     $attachData = isset($data['attach']) ? json_decode($data['attach'], true) : null;
        //     // 处理订单逻辑
        //     // $orderNumber = $attachData['orderNumber'] ?? null;

		// 	if (isset($attachData['orderNumber'])) {
		// 		$orderNumber = $attachData['orderNumber'];
		// 	} else {
		// 		$orderNumber = null;
		// 	}

        // }

		//使用session传递
		// session_start(); // 启动会话

		// PrestaShopLogger::addLog('debug wxpay notify order sesson data:' . $_SESSION['order_number'], 1);

		// if (isset($_SESSION['order_number'])) {
		// 	$orderNumber = $_SESSION['order_number'];
		// 	// var_dump("order number");
		// 	// var_dump($orderNumber);
		// 	// die;
		// } else {
		// 	$orderNumber = null;
		// }
		// 订单状态更新逻辑已移至支付成功验证后的位置

		
    }

	function decryptToString($associatedData, $nonce, $ciphertext, $apiV3Key)
	{
		$ciphertext = base64_decode($ciphertext);
		$authTag = substr($ciphertext, -16);
		$ciphertext = substr($ciphertext, 0, -16);
		
		return openssl_decrypt(
			$ciphertext,
			'aes-256-gcm',
			$apiV3Key,
			OPENSSL_RAW_DATA,
			$nonce,
			$authTag,
			$associatedData
		);
	}

	/**
	 * 直接更新订单状态
	 */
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
            // PrestaShopLogger::addLog('Guest step 1 result type: ' . gettype($guestOrderRow), 1);
            // PrestaShopLogger::addLog('Guest step 1 result empty: ' . (empty($guestOrderRow) ? 'YES' : 'NO'), 1);
            // PrestaShopLogger::addLog('Guest step 1 result boolean: ' . ($guestOrderRow ? 'TRUE' : 'FALSE'), 1);
            if (is_array($guestOrderRow)) {
                PrestaShopLogger::addLog('Guest step 1 result count: ' . count($guestOrderRow), 1);
                PrestaShopLogger::addLog('Guest step 1 result keys: ' . implode(',', array_keys($guestOrderRow)), 1);
            }

            if ($guestOrderRow) {
                $emailCheckSql = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$guestOrderRow['id_order'];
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
            $sql = "SELECT o.id_order, o.current_state FROM " . _DB_PREFIX_ . "orders o WHERE o.reference = '" . pSQL($orderNumber) . "' AND o.id_customer = " . (int)$userId;
        }

        $sql = str_replace(["\n", "\r", "\t"], ' ', $sql);
        $sql = preg_replace('/\s+/', ' ', $sql);
        $sql = trim($sql);
        
        PrestaShopLogger::addLog('updateOrderStatus sql: ' . $sql, 1);
        
        PrestaShopLogger::addLog('SQL Debug - orderNumber: [' . $orderNumber . ']', 1);
        // PrestaShopLogger::addLog('SQL Debug - emailAddress: [' . $emailAddress . ']', 1);
        // PrestaShopLogger::addLog('SQL Debug - context language id: [' . $this->context->language->id . ']', 1);
        // PrestaShopLogger::addLog('SQL Debug - _DB_PREFIX_: [' . _DB_PREFIX_ . ']', 1);
        
        $testSimpleSQL = "SELECT 1 as test_value";
        $testResult = $db->getRow($testSimpleSQL);
        PrestaShopLogger::addLog('getRow method test - simple SQL result: ' . print_r($testResult, true), 1);

        PrestaShopLogger::addLog('About to execute SQL: ' . $sql, 1);
        PrestaShopLogger::addLog('SQL hex dump: ' . bin2hex($sql), 1);
        // PrestaShopLogger::addLog('SQL length: ' . strlen($sql), 1);
        PrestaShopLogger::addLog('pSQL orderNumber result: [' . pSQL($orderNumber) . ']', 1);
        // PrestaShopLogger::addLog('pSQL emailAddress result: [' . pSQL($emailAddress) . ']', 1);
        
        if ($userId != 0) {
            $order = $db->getRow($sql);
            PrestaShopLogger::addLog('Registered user getRow executed - SQL: ' . $sql . ', Result: ' . print_r($order, true), 1);
        } else {
            PrestaShopLogger::addLog('Guest order already processed in two-step verification, skipping getRow', 1);
        }
        
        if (!$order) {
            $checkOrderSql = "SELECT id_order, reference, id_customer, current_state FROM " . _DB_PREFIX_ . "orders WHERE reference = '" . pSQL($orderNumber) . "'";
            $checkOrder = $db->getRow($checkOrderSql);
            PrestaShopLogger::addLog('Order existence check SQL: ' . $checkOrderSql, 1);
            PrestaShopLogger::addLog('Order existence check result: ' . print_r($checkOrder, true), 1);
            
            if ($checkOrder) {
                PrestaShopLogger::addLog('ORDER FOUND but id_customer mismatch. Expected: 0, Found: ' . $checkOrder['id_customer'], 1);
            } else {
                PrestaShopLogger::addLog('ORDER NOT FOUND in database with reference: ' . $orderNumber, 3);
            }
        }
        
        PrestaShopLogger::addLog('Query result: ' . print_r($order, true), 1);
        // PrestaShopLogger::addLog('Query result type: ' . gettype($order), 1);
        // PrestaShopLogger::addLog('Is order empty: ' . (empty($order) ? 'YES' : 'NO'), 1);
        
        if (!$order && $userId == 0) {
            $orderExistsSQL = "SELECT id_order, reference, id_customer FROM " . _DB_PREFIX_ . "orders WHERE reference = '" . pSQL($orderNumber) . "'";
            $orderExists = $db->getRow($orderExistsSQL);
            PrestaShopLogger::addLog('Order exists check: ' . print_r($orderExists, true), 1);
            
            if ($orderExists) {
                $orderDetailSQL = "SELECT id_order, customer_email FROM " . _DB_PREFIX_ . "order_detail WHERE id_order = " . (int)$orderExists['id_order'];
                $orderDetail = $db->getRow($orderDetailSQL);
                PrestaShopLogger::addLog('Order detail check: ' . print_r($orderDetail, true), 1);
                
                if ($orderDetail && $orderDetail['customer_email']) {
                    $emailMatch = ($orderDetail['customer_email'] === $emailAddress);
                    PrestaShopLogger::addLog('Email match check: expected [' . $emailAddress . '], found [' . $orderDetail['customer_email'] . '], match: ' . ($emailMatch ? 'YES' : 'NO'), 1);
                }
            }
        }
        
        if (!$order && $userId == 0) {
            $testSql1 = 'SELECT id_order, current_state FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($orderNumber) . '\' AND id_customer = 0';
            $testResult1 = $db->getRow($testSql1);
            PrestaShopLogger::addLog('Test 1 - Order only: ' . print_r($testResult1, true), 1);
            
            if ($testResult1) {
                $testSql2 = 'SELECT customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$testResult1['id_order'];
                $testResult2 = $db->getRow($testSql2);
                PrestaShopLogger::addLog('Test 2 - Order detail: ' . print_r($testResult2, true), 1);
            }
        }
        
        if ($order) {
            $stateTemplateSql = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE id_order_state = ' . (int)$order['current_state'] . ' AND id_lang = ' . (int)$this->context->language->id;
            $stateTemplate = $db->getValue($stateTemplateSql);
            PrestaShopLogger::addLog('State template SQL with lang: ' . $stateTemplateSql, 1);
            PrestaShopLogger::addLog('State template result with lang: ' . ($stateTemplate ?: 'NULL'), 1);
            
            if (!$stateTemplate) {
                $stateTemplateSql2 = 'SELECT template FROM ' . _DB_PREFIX_ . 'order_state WHERE id_order_state = ' . (int)$order['current_state'];
                $stateTemplate = $db->getValue($stateTemplateSql2);
                PrestaShopLogger::addLog('State template SQL main: ' . $stateTemplateSql2, 1);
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
            
            $orderCheck = 'SELECT id_order, reference, id_customer, current_state FROM ' . _DB_PREFIX_ . 'orders WHERE reference = \'' . pSQL($orderNumber) . '\'';
            $orderResult = $db->getRow($orderCheck);
            PrestaShopLogger::addLog('Step 1 - Order exists check: ' . print_r($orderResult, true), 1);
            
            if ($orderResult) {
                $emailCheck = 'SELECT id_order, customer_email FROM ' . _DB_PREFIX_ . 'order_detail WHERE id_order = ' . (int)$orderResult['id_order'];
                $emailResult = $db->getRow($emailCheck);
                PrestaShopLogger::addLog('Step 2 - Email check: ' . print_r($emailResult, true), 1);
                
                $stateCheck = 'SELECT id_order_state, template, name FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE id_order_state = ' . (int)$orderResult['current_state'] . ' AND id_lang = ' . (int)$this->context->language->id;
                $stateResult = $db->getRow($stateCheck);
                PrestaShopLogger::addLog('Step 3 - State lang check: ' . print_r($stateResult, true), 1);
                
                $noLangQuery = 'SELECT o.id_order, os.template FROM ' . _DB_PREFIX_ . 'orders o LEFT JOIN ' . _DB_PREFIX_ . 'order_state os ON o.current_state = os.id_order_state LEFT JOIN ' . _DB_PREFIX_ . 'order_detail od ON o.id_order = od.id_order WHERE o.reference = \'' . pSQL($orderNumber) . '\' AND o.id_customer = 0 AND od.customer_email = \'' . pSQL($emailAddress) . '\' LIMIT 1';
                $noLangResult = $db->getRow($noLangQuery);
                PrestaShopLogger::addLog('Step 4 - Query without language: ' . print_r($noLangResult, true), 1);
            }
            
            return false;
        }

        $orderStateTemplate = $order['template'];
        // PrestaShopLogger::addLog('Current order state template: ' . $orderStateTemplate, 1);

        // PrestaShopLogger::addLog('Checking if order can be updated. Current state: ' . $orderStateTemplate . ', required state: preparation', 1);
        
        if ($orderStateTemplate == 'preparation') {
            try {
                $paymentStateId = Configuration::get('PS_OS_PAYMENT');
                PrestaShopLogger::addLog('Payment state ID: ' . $paymentStateId, 1);
                
                $history = new OrderHistory();
                $history->id_order = (int)$order['id_order'];
                PrestaShopLogger::addLog('SUCCESS: Updated order status with changeIdOrderState (includes email notification before)', 1);
                $historyResult = $history->changeIdOrderState(Configuration::get('PS_OS_PAYMENT'), (int)$order['id_order']);
                
                PrestaShopLogger::addLog('SUCCESS: Updated order status with changeIdOrderState (includes email notification)', 1);
                
                

                if ($historyResult !== false) {
                    PrestaShopLogger::addLog('Order status updated successfully to PAYMENT for order: ' . $orderNumber, 1);
                    
                    // Send payment success email using our custom method
                    $emailSent = $this->sendPaymentSuccessEmail((int)$order['id_order'], $orderNumber);
                    
                    if ($emailSent) {
                        PrestaShopLogger::addLog('Payment success email sent for order: ' . $orderNumber, 1);
                    } else {
                        PrestaShopLogger::addLog('Failed to send payment success email for order: ' . $orderNumber, 2);
                    }

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Order status updated successfully',
                        'action' => 'prestashop_standard_update'
                    ]);
                    
                    return true;
                } else {
                    throw new Exception('Failed to update order status with PrestaShop standard method');
                }
                
            } catch (Exception $e) {
                PrestaShopLogger::addLog(
                    'Failed to update order status: ' . $e->getMessage(),
                    3,
                    null,
                    'Order',
                    (int)$order['id_order']
                );
                
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Failed to update order status: ' . $e->getMessage()
                ]);
                
                return false;
            }
        } else {
            PrestaShopLogger::addLog('Order ' . $orderNumber . ' cannot be updated. Current state: ' . $orderStateTemplate . '. Only preparation status can be updated to payment.', 2);
            
            if ($orderStateTemplate == 'payment') {
                PrestaShopLogger::addLog('Order ' . $orderNumber . ' is already in payment status, no update needed', 1);
                echo json_encode([
                    'status' => 'already_paid',
                    'orderStatus' => $orderStateTemplate
                ]);
            } else {
                PrestaShopLogger::addLog('Order ' . $orderNumber . ' is in unexpected state: ' . $orderStateTemplate . '. Expected preparation status.', 3);
                echo json_encode([
                    'status' => 'state_not_allowed',
                    'currentStatus' => $orderStateTemplate,
                    'expectedStatus' => 'preparation'
                ]);
            }
            
            return true;
        }
	}

	/**
	 * Send payment success email based on successful test script logic
	 */
	private function sendPaymentSuccessEmail($orderId, $orderReference) {
		$db = Db::getInstance();
		$paymentStateId = Configuration::get('PS_OS_PAYMENT');
		
		PrestaShopLogger::addLog('sendPaymentSuccessEmail called for order: ' . $orderReference . ' (ID: ' . $orderId . ')', 1);

		// Get order and email info using the query structure from the test script
		$sql = "SELECT osl.`template`, 
			COALESCE(c.`lastname`, '') AS lastname,
			COALESCE(c.`firstname`, '') AS firstname,
			COALESCE(c.`email`, od.`customer_email`) AS email, 
			os.`module_name`, os.`id_order_state`, os.`pdf_invoice`, os.`pdf_delivery`, os.`send_email`,
			osl.`name` as osname,
			o.`total_paid`,
			o.`reference`
			FROM `" . _DB_PREFIX_ . "orders` o 
			LEFT JOIN `" . _DB_PREFIX_ . "customer` c ON o.`id_customer` = c.`id_customer`
			LEFT JOIN `" . _DB_PREFIX_ . "order_detail` od ON o.`id_order` = od.`id_order`
			LEFT JOIN `" . _DB_PREFIX_ . "order_state` os ON os.`id_order_state` = " . (int)$paymentStateId . "
			LEFT JOIN `" . _DB_PREFIX_ . "order_state_lang` osl ON (os.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = o.`id_lang`)
			WHERE o.`id_order` = " . (int)$orderId;

		$result = $db->getRow($sql);
		PrestaShopLogger::addLog('Email query result: ' . print_r($result, true), 1);

		if ($result && isset($result['template']) && Validate::isEmail($result['email'])) {
			PrestaShopLogger::addLog('Email conditions met. Template: ' . $result['template'] . ', Email: ' . $result['email'], 1);
			
			// Get Chinese language ID
			$chineseId = Language::getIdByIso('zh');
			if (!$chineseId) {
				// Fallback to context language if Chinese not available
				$chineseId = $this->context->language->id;
			}
			PrestaShopLogger::addLog('Using language ID: ' . $chineseId, 1);

			// Prepare email data
			$topic = $result['osname'];
			$data = array(
				'{lastname}' => $result['lastname'] ?: 'Guest',
				'{firstname}' => $result['firstname'] ?: 'Customer',
				'{id_order}' => $orderId,
				'{order_name}' => $orderReference,
				'{total_paid}' => $result['total_paid']
			);
			
			PrestaShopLogger::addLog('Sending email with data: ' . print_r($data, true), 1);


			// 设置密送地址数组
			$bcc = array(
				'274175813@qq.com',
				'jackieclzheng@icloud.com',
				'jackie@minteche.com'
			);

			try {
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
					(int)Configuration::get('PS_SHOP_DEFAULT'),					// $bcc_string
					$bcc
				);

				if ($mailResult) {
					PrestaShopLogger::addLog('Payment success email sent successfully to: ' . $result['email'], 1);
					return true;
				} else {
					PrestaShopLogger::addLog('Failed to send payment success email to: ' . $result['email'], 3);
					return false;
				}
			} catch (Exception $e) {
				PrestaShopLogger::addLog('Exception while sending payment success email: ' . $e->getMessage(), 3);
				return false;
			}
		} else {
			PrestaShopLogger::addLog('Email conditions not met. Template exists: ' . (isset($result['template']) ? 'YES' : 'NO') . 
				', Email valid: ' . (isset($result['email']) && Validate::isEmail($result['email']) ? 'YES' : 'NO'), 2);
			return false;
		}
	}

}
