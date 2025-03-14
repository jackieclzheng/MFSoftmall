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



// 防止重定向到MAMP官网
header_remove('Location');

require(dirname(__FILE__).'/config/config.inc.php');
// echo("index1");
// die;

// 停止任何可能的重定向
if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'mamppro.com') {
    echo "拦截到重定向请求！";
    echo "<pre>";
    print_r(headers_list());
    echo "</pre>";
    exit;
}


Dispatcher::getInstance()->dispatch();
