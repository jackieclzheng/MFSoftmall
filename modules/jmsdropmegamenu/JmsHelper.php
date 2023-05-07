<?php
/**
* 2007-2014 PrestaShop
*
* Jms Drop Mega menu module
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

class JmsHelper 
{
	var $treearr = array();
	public function tree($parent, $ident, $tree, $current_id = 0)
	{
		$context = Context::getContext();
		$id_lang = $context->language->id;
		$sql = 'SELECT a.*,b.name FROM '._DB_PREFIX_.'jmsdropmegamenu AS a ';
		$sql .= 'INNER JOIN '._DB_PREFIX_.'jmsdropmegamenu_lang AS b ON a.mitem_id = b.mitem_id ';
		$sql .= 'WHERE a.parent_id ='.(int)$parent.' AND b.id_lang ='.$id_lang;
		if ($current_id != 0)
		$sql .= ' AND a.mitem_id != '.$current_id;
		$sql .= ' ORDER BY ordering';
		$rows = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
		foreach ($rows as $v)
		{
			$v['name'] = $ident.'.&nbsp;&nbsp;<sup>L</sup>&nbsp;'.$v['name'];
			$v['name'] = str_replace('.&nbsp;&nbsp;<sup>L</sup>&nbsp;', '.&nbsp;&nbsp;&nbsp;&nbsp;', $v['name']);
			$x = strrpos($v['name'], '.&nbsp;&nbsp;&nbsp;&nbsp;');
			$v['name'] = substr_replace($v['name'], '.&nbsp;&nbsp;<sup>L</sup>&nbsp;', $x, 7);
			$this->treearr[] = $v;
			$this->tree($v['mitem_id'], $ident.'.&nbsp;&nbsp;<sup>L</sup>&nbsp;', $tree, $current_id);
		}
	}
	public function getListTree($menus)
	{
		$tree = array();
		foreach ($menus as $v)
		{
			$ident = '';
			$this->treearr[] = $v;
			$this->tree($v['mitem_id'], $ident, $tree);
		}
		$tree = array_slice($this->treearr, 0);
		return $tree;
	}
	public function delptree($parent, $level, $tree)
	{
		$context = Context::getContext();
		$id_lang = $context->language->id;
		$sql = 'SELECT a.*,b.name FROM '._DB_PREFIX_.'jmsdropmegamenu AS a ';
		$sql .= 'INNER JOIN '._DB_PREFIX_.'jmsdropmegamenu_lang AS b ON a.mitem_id = b.mitem_id ';
		$sql .= 'WHERE a.active = 1 AND a.parent_id ='.$parent.' AND b.id_lang ='.$id_lang;
		$sql .= ' ORDER BY ordering';
		// var_dump($sql);
		// die;
		$rows = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
		// var_dump($rows);
		// die;
		foreach ($rows as $v)
		{
			$v['level'] = $level + 1;
			$this->treearr[] = $v;
			$this->delptree($v['mitem_id'], $level + 1, $tree);
		}

		// var_dump($this->treearr);
		// die;
	}
	public function getMenuTree($menus)
	{
		// var_dump($menus);
		// die;

		$tree = array();
		foreach ($menus as $v)
		{
			$level = 0;
			$v['level'] = $level;
			$this->treearr[] = $v;
			$this->delptree($v['mitem_id'], $level, $tree);
		}

		// var_dump($this->treearr);
		// die;
		
		$tree = array_slice($this->treearr, 0);

		// var_dump($tree);
		// die;

		return $tree;
	}
	public function getParentList($current_parent = 0, $mitem_id = 0)
	{
		$context = Context::getContext();
		$id_shop = $context->shop->id;
		$id_lang = $context->language->id;
		$sql = 'SELECT *';
		$sql .= '	FROM '._DB_PREFIX_.'jmsdropmegamenu AS a';
		$sql .= '	INNER JOIN '._DB_PREFIX_.'jmsdropmegamenu_lang AS b	';
		$sql .= '	ON a.mitem_id = b.mitem_id 	';
		$sql .= '	WHERE parent_id = 0 AND a.mitem_id != '.$mitem_id.' AND (a.id_shop = '.(int)$id_shop.')';
		$sql .= '	AND b.id_lang = '.(int)$id_lang;
		$sql .= ' ORDER BY a.ordering';
		$rows = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
		$tree = array();
		foreach ($rows as $v)
		{
			$ident = '';
			$this->treearr[] = $v;
			$this->tree($v['mitem_id'], $ident, $tree, $mitem_id);
		}
		$tree = array_slice($this->treearr, 0);
		$html = '<select name = "parent_id" id = "parent_id">';
		$html .= '<option value = "0" '.(($current_parent == 0) ? 'selected = "selected"' : '').'>--SELECT PARENT--</option>';
		$count_tree = count($tree);
		for ($i = 0; $i < $count_tree; $i++)
		{
			$row = $tree[$i];
			$html .= '<option value = "'.$row['mitem_id'].'" '.(($current_parent == $row['mitem_id']) ? 'selected = "selected"' : '').'>'.$row['name'].'</option>';
		}
		$html .= '</select>';
		return $html;
	}
	public static function genList($src_list, $select_name, $selected_value = '')
	{
		$html = '<select name = "'.$select_name.'" id = "type">';
		$count_src_list = count($src_list);
		for ($i = 0; $i < $count_src_list; $i++)
		{
			$row = $src_list[$i];
			$html .= '<option value = "'.$row['value'].'" '.(($selected_value == $row['value']) ? 'selected = "selected"' : '').'>'.$row['text'].'</option>';
		}
		$html .= '</select>';
		return $html;
	}
	public static function orderUpIcon($i, $condition = true, $link)
	{
		if ($condition)
		$html = '<a title = "Move Up" onclick = "changeOrder(\'cb'.$i.'\',\'orderup\',\''.$link.'\')" class = "jgrid"><span class = "state uparrow"></span></a>';
		else
		$html = '&#160;';
		return $html;
	}
	public static function orderDownIcon($i, $condition = true, $link)
	{
		if ($condition)
			$html = '<a title = "Move Down" onclick = "changeOrder(\'cb'.$i.'\',\'orderdown\',\''.$link.'\')" class = "jgrid"><span class = "state downarrow"></span></a>';
		else
			$html = '&#160;';
		return $html;
	}
	
	public static function reorder($mitem_id, $direction)
	{
		$sql = 'SELECT ordering FROM '._DB_PREFIX_.'jmsdropmegamenu ';
		$sql .= 'WHERE mitem_id =  $mitem_id ORDER BY ordering ASC ';
		$ordering = Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue($sql);
		
		$sql = 'UPDATE '._DB_PREFIX_.'jmsdropmegamenu ';
		if ($direction == 'orderdown') 
			$new_ordering = $ordering + 1;
		
		else
			if ($ordering >= 1)
				$new_ordering = $ordering - 1;
			else 
				$new_ordering = 0;
			
		
		$sql .= ' SET ordering = '.$new_ordering;
		$sql .= ' WHERE mitem_id = '.$mitem_id;
		
		$res = Db::getInstance(_PS_USE_SQL_SLAVE_)->execute($sql);
		return $res;
	}
	
	
}
