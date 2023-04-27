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

class JmsLink extends ObjectModel
{	
	public $id_block;	
	public $title;		
	public $value;	
	public $active;		
	public $ordering;		

	public static $definition = array(
		'table' => 'jmsadvf_links',
		'primary' => 'id_link',		
		'multilang' => true,
		'fields' => array(						
			'id_block' =>		array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
			'active' =>			array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => true),						
			'ordering' =>		array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
			'value' =>			array('type' => self::TYPE_STRING, 'validate' => 'isCleanHtml', 'required' => true, 'size' => 255),						
			'title' =>			array('type' => self::TYPE_STRING, 'lang' => true, 'validate' => 'isCleanHtml', 'required' => true, 'size' => 255),
		)
	);

	public	function __construct($id_link = null, $id_lang = null, $id_shop = null)
	{
		parent::__construct($id_link, $id_lang, $id_shop);
	}

	public function add($autodate = true, $null_values = false)
	{
		$res = true;		
		$res &= parent::add($autodate, $null_values);				
		return $res;
	}
	
	public function delete()
	{
		$res = true;		
		$res &= parent::delete();
		return $res;
	}

}
