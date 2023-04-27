<?php
/**
* 2007-2014 PrestaShop
*
* Jms Blog
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

include_once('../../config/config.inc.php');
include_once('../../init.php');
include_once('jmsblog.php');

$context = Context::getContext();
$items = array();


if (Tools::getValue('action') == 'updateItemsOrdering' && Tools::getValue('items'))
{

	$items = Tools::getValue('items');

	foreach ($items as $position => $id_item)
	{
		$res = Db::getInstance()->execute('
			UPDATE `'._DB_PREFIX_.'jmsblog_items` SET `ordering` = '.(int)$position.'
			WHERE `item_id` = '.(int)$id_item
		);

	}
	$jms_blog = new JmsBlog();
	$jms_blog->clearCache();
}
if (Tools::getValue('action') == 'updateCatsOrdering' && Tools::getValue('cats'))
{
	$cats = Tools::getValue('cats');
	foreach ($cats as $position => $id_cat)
	{
		$res = Db::getInstance()->execute('
			UPDATE `'._DB_PREFIX_.'jmsblog_cats` SET `ordering` = '.(int)$position.'
			WHERE `cat_id` = '.(int)$id_cat
		);
	}
	$jms_blog = new JmsBlog();
	$jms_blog->clearCache();
}