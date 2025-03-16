<?php
/**
* 2007-2014 PrestaShop
*
* Jms Advance Footer
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

include_once('../../config/config.inc.php');
include_once('../../init.php');
include_once('jmsadvfooter.php');

$context = Context::getContext();
$rows = array();


if (Tools::getValue('action') == 'updateRowsOrdering' && Tools::getValue('rows'))
{

	$rows = Tools::getValue('rows');
	
	foreach ($rows as $position => $id_row)
	{
		$res = Db::getInstance()->execute('
			UPDATE `'._DB_PREFIX_.'jmsadvf_rows` SET `ordering` = '.(int)$position.'
			WHERE `id_row` = '.(int)$id_row
		);

	}
	$jms_row = new JmsRow();
	$jms_row->clearCache();
}
if (Tools::getValue('action') == 'updateBlocksOrdering' && Tools::getValue('blocks'))
{

	$blocks = Tools::getValue('blocks');	
	foreach ($blocks as $position => $id_block)
	{
		$res = Db::getInstance()->execute('
			UPDATE `'._DB_PREFIX_.'jmsadvf_blocks` SET `ordering` = '.(int)$position.'
			WHERE `id_block` = '.(int)$id_block
		);

	}
	$jms_block = new JmsBlock();
	$jms_block->clearCache();
}
if (Tools::getValue('action') == 'updateLinksOrdering' && Tools::getValue('links'))
{

	$links = Tools::getValue('links');	
	foreach ($links as $position => $id_link)
	{
		$res = Db::getInstance()->execute('
			UPDATE `'._DB_PREFIX_.'jmsadvf_links` SET `ordering` = '.(int)$position.'
			WHERE `id_link` = '.(int)$id_link
		);

	}
	$jms_link = new JmsLink();
	$jms_link->clearCache();
}