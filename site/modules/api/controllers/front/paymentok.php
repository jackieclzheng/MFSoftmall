<?php
/*
* 2007-2015 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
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
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

/**
 * @since 1.5.0
 */
 
include dirname(__FILE__).'/api/pagepay.php';
class AlipayPaymentokModuleFrontController extends ModuleFrontController
{
	public $ssl = true;
	public $display_column_left = false;

	/**
	 * @see FrontController::initContent()
	 */
	public function initContent()
	{
		parent::initContent();
	
		$data = array();
        $data['out_trade_no'] = Tools::getValue('WIDout_trade_no');
        $data['total_amount'] = Tools::getValue('WIDtotal_amount');
		$data['subject'] = Tools::getValue('WIDsubject');
		$data['body'] = Tools::getValue('WIDbody');
		//支付宝所需参数
		$alipay_config = array(
			'app_id' => Configuration::get('APP_ID'),
			'merchant_private_key' => Configuration::get('MERCHANT_PRIVATE_KEY'),
			'notify_url' => Configuration::get('NOTIFY_URL'),
			'return_url' => Configuration::get('RETURN_URL'),
			'charset' => Configuration::get('CHARSET'),
			'sign_type' => Configuration::get('SIGN_TYPE'),
			'gatewayUrl' => Configuration::get('GATEWAYURL'),
			'alipay_public_key' => Configuration::get('ALIPAY_PUBLIC_KEY')
		);
		
		$pagepay = new Pagepay($alipay_config,$data);
		$response = $pagepay->buildRequestPara();
		
	}
}
