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

class JmsRow extends ObjectModel
{
	public $id_shop;
	public $title;	
	public $class;
	public $active;		
	public $ordering;		

	public static $definition = array(
		'table' => 'jmsadvf_rows',
		'primary' => 'id_row',		
		'fields' => array(			
			'id_shop' =>		array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
			'active' =>			array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => true),						
			'ordering' =>		array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
			'title' =>			array('type' => self::TYPE_STRING, 'validate' => 'isCleanHtml', 'required' => true, 'size' => 255),
			'class' =>			array('type' => self::TYPE_STRING, 'validate' => 'isCleanHtml', 'required' => false, 'size' => 50),						
		)
	);

	public	function __construct($id_row = null, $id_lang = null, $id_shop = null)
	{
		parent::__construct($id_row, $id_lang, $id_shop);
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
