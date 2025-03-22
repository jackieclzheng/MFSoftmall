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

class JmsBlock extends ObjectModel
{	
	public $id_row;	
	public $title;
	public $width;
	public $show_title;
	public $html_content;	
	public $block_type;
	public $hook_name;
	public $module_id;
	public $active;		
	public $ordering;		

	public static $definition = array(
		'table' => 'jmsadvf_blocks',
		'primary' => 'id_block',		
		'multilang' => true,
		'fields' => array(						
			'id_row' =>			array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
			'active' =>			array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => true),
			'width' =>			array('type' => self::TYPE_FLOAT, 'validate' => 'isFloat'),
			'show_title' =>		array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => true),						
			'ordering' =>		array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
			'block_type' =>		array('type' => self::TYPE_STRING, 'validate' => 'isCleanHtml', 'required' => true, 'size' => 30),
			'hook_name' =>		array('type' => self::TYPE_STRING, 'validate' => 'isCleanHtml', 'required' => false, 'size' => 30),
			'module_id' =>		array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => false, 'size' => 30),			
			'title' =>			array('type' => self::TYPE_STRING, 'lang' => true, 'validate' => 'isCleanHtml', 'required' => true, 'size' => 255),						
			'html_content' =>	array('type' => self::TYPE_HTML, 'lang' => true, 'validate' => 'isCleanHtml', 'size' => 4000),
		)
	);

	public	function __construct($id_block = null, $id_lang = null, $id_shop = null)
	{
		parent::__construct($id_block, $id_lang, $id_shop);
	}

	public function add($autodate = true, $null_values = false)
	{
		$res = true;
		
		$res = parent::add($autodate, $null_values);		
		
		return $res;
	}
	
	public function delete()
	{
		$res = true;		
		$res &= Db::getInstance()->execute('DELETE '._DB_PREFIX_.'jmsadvf_links,'._DB_PREFIX_.'jmsadvf_links_lang 
				FROM '._DB_PREFIX_.'jmsadvf_links INNER JOIN '._DB_PREFIX_.'jmsadvf_links_lang ON '._DB_PREFIX_.'jmsadvf_links.id_link = '._DB_PREFIX_.'jmsadvf_links_lang.id_link 
				WHERE '._DB_PREFIX_.'jmsadvf_links.id_block = '.(int)$this->id
		);
		$res &= parent::delete();
		return $res;
	}

}
