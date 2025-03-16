<?php
/*
* 2007-2015 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2015 PrestaShop SA
*  @license    http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

class RijndaelCore
{
	protected $_key;
	protected $_iv;

	// public function __construct($key, $iv)
	// {
	// 	$this->_key = $key;
	// 	$this->_iv = base64_decode($iv);
	// }

	public function __construct($key, $iv)
    {
        $this->_key = $key;
        $this->_iv = $iv;
    }

	/**
	 * Base64 is not required, but it is be more compact than urlencode
	 *
	 * @param string $plaintext
	 * @return bool|string
	 */
	// public function encrypt($plaintext)
	// {
	// 	$length = (ini_get('mbstring.func_overload') & 2) ? mb_strlen($plaintext, ini_get('default_charset')) : strlen($plaintext);

    //     if ($length >= 1048576)
	// 		return false;
	// 	return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $this->_key, $plaintext, MCRYPT_MODE_ECB, $this->_iv)).sprintf('%06d', $length);
	// }

	// public function encrypt($plaintext)
	// {
	// 	$length = (ini_get('mbstring.func_overload') & 2) ? mb_strlen($plaintext, ini_get('default_charset')) : strlen($plaintext);

	// 	if ($length >= 1048576)
	// 		return false;

	// 	// 确保密钥和 IV 长度正确
	// 	$key = substr($this->_key, 0, 16);  // AES-128 需要 16 字节密钥
	// 	$iv = openssl_random_pseudo_bytes(16);  // 生成 16 字节随机 IV

	// 	// 使用 OpenSSL 加密
	// 	$ciphertext = openssl_encrypt($plaintext, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, $iv);

	// 	// 返回 Base64 编码的加密字符串和长度
	// 	return base64_encode($ciphertext) . sprintf('%06d', $length);
	// }

	// public function encrypt($plaintext)
	// {
	// 	// 生成随机密钥和 IV
	// 	$key = sodium_crypto_secretbox_keygen();
	// 	$nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

	// 	// 使用 Sodium 加密
	// 	$ciphertext = sodium_crypto_secretbox($plaintext, $nonce, $key);

	// 	// 将 nonce 和密文一起返回，并使用 Base64 编码以便存储或传输
	// 	return base64_encode($nonce . $ciphertext);
	// }

	public function encrypt($plaintext)
    {
        $length = (ini_get('mbstring.func_overload') & 2) ? mb_strlen($plaintext, ini_get('default_charset')) : strlen($plaintext);
        if ($length >= 1048576) {
            return false;
        }
        $ciphertext = sodium_crypto_secretbox($plaintext, $this->_iv, $this->_key);
        return base64_encode($ciphertext) . sprintf('%06d', $length);
    }



	// public function decrypt($ciphertext)
	// {
	// 	if (ini_get('mbstring.func_overload') & 2)
	// 	{
	// 		$length = intval(mb_substr($ciphertext, -6, 6, ini_get('default_charset')));
	// 		$ciphertext = mb_substr($ciphertext, 0, -6, ini_get('default_charset'));
	// 		return mb_substr(
	// 			mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $this->_key, base64_decode($ciphertext), MCRYPT_MODE_ECB, $this->_iv),
	// 			0,
	// 			$length,
	// 			ini_get('default_charset')
	// 		);
	// 	}
	// 	else
	// 	{
	// 		$length = intval(substr($ciphertext, -6));
	// 		$ciphertext = substr($ciphertext, 0, -6);
	// 		return substr(mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $this->_key, base64_decode($ciphertext), MCRYPT_MODE_ECB, $this->_iv), 0, $length);
	// 	}
	// }

	// public function decrypt($ciphertext)
	// {
	// 	// 确保密钥和 IV 长度适用于 AES-128-CBC
	// 	$key = substr($this->_key, 0, 16); // 调整密钥大小为 128 位
	// 	$iv = substr($this->_iv, 0, 16);   // IV 必须精确为 128 位（16 字节）

	// 	// 从 Base64 解码
	// 	$ciphertext = base64_decode($ciphertext);

	// 	// 移除最后 6 个字节的长度信息
	// 	if (ini_get('mbstring.func_overload') & 2) {
	// 		$length = intval(mb_substr($ciphertext, -6, 6, ini_get('default_charset')));
	// 		$ciphertext = mb_substr($ciphertext, 0, -6, ini_get('default_charset'));
	// 	} else {
	// 		$length = intval(substr($ciphertext, -6));
	// 		$ciphertext = substr($ciphertext, 0, -6);
	// 	}

	// 	// 使用 OpenSSL 解密密文
	// 	// $decrypted = openssl_decrypt($citext, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, $iv);
	// 	$decrypted = openssl_decrypt($ciphertext, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, $iv);

	// 	// 将解密后的消息截断为正确的长度
	// 	if (ini_get('mbstring.func_overload') & 2) {
	// 		return mb_substr($decrypted, 0, $length, ini_get('default_charset'));
	// 	} else {
	// 		return substr($decrypted, 0, $length);
	// 	}
	// }

	// public function decrypt($ciphertext)
	// {
	// 	$decoded = base64_decode($ciphertext);

	// 	// 提取 nonce 和密文
	// 	$nonce = substr($decoded, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
	// 	$ciphertext = substr($decoded, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

	// 	// 使用相同的密钥进行解密
	// 	$plaintext = sodium_crypto_secretbox_open($ciphertext, $nonce, $key);

	// 	if ($plaintext === false) {
	// 		throw new Exception("Decryption failed.");
	// 	}

	// 	return $plaintext;
	// }

	public function decrypt($ciphertext)
    {
        if (ini_get('mbstring.func_overload') & 2) {
            $length = intval(mb_substr($ciphertext, -6, 6, ini_get('default_charset')));
            $ciphertext = mb_substr($ciphertext, 0, -6, ini_get('default_charset'));
            $plaintext = sodium_crypto_secretbox_open(base64_decode($ciphertext), $this->_iv, $this->_key);
            return mb_substr($plaintext, 0, $length, ini_get('default_charset'));
        } else {
            $length = intval(substr($ciphertext, -6));
            $ciphertext = substr($ciphertext, 0, -6);
            $plaintext = sodium_crypto_secretbox_open(base64_decode($ciphertext), $this->_iv, $this->_key);
            return substr($plaintext, 0, $length);
        }
    }


}

