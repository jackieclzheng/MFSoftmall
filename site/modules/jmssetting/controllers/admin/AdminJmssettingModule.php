<?php
/**
* 2007-2014 PrestaShop
*
* Jms Theme Setting
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

if (!defined('_PS_VERSION_'))
	exit;

class AdminJmssettingModuleController extends ModuleAdminControllerCore {
	

	public function __construct()
	{
		$url = 'index.php?controller=adminmodules&configure=jmssetting&token='.Tools::getAdminTokenLite('AdminModules').'&tab_module=front_office_features&module_name=jmssetting';
		Tools::redirectAdmin( $url );
		$this->bootstrap = true;
		$this->className = 'Configuration';
		$this->table = 'configuration';
		$this->themeName = Context::getContext()->shop->getTheme();
		parent::__construct();
	}
}
?>