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

// 增加执行时间限制，解决超时问题
ini_set('max_execution_time', 300);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 尝试输出一些调试信息
echo "加载配置文件前...<br>";

require(dirname(__FILE__).'/config/config.inc.php');
// echo("index1");
// die;

echo "配置文件已加载，准备分发请求...<br>";

// 临时禁用缓存（如果需要）
// define('_PS_CACHE_ENABLED_', '0');

// 添加一个临时测试函数来检查内存使用情况
function memoryUsage() {
    $mem_usage = memory_get_usage(true);
    if ($mem_usage < 1024) {
        return $mem_usage." bytes";
    } elseif ($mem_usage < 1048576) {
        return round($mem_usage/1024, 2)." KB";
    } else {
        return round($mem_usage/1048576, 2)." MB";
    }
}
echo "内存使用: ".memoryUsage()."<br>";

// 如果想要停止执行并查看到这里，取消下面这行的注释
// die("测试到此处，查看是否有错误");

Dispatcher::getInstance()->dispatch();
