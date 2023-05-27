/* Scheme for table ps_module */
DROP TABLE IF EXISTS `ps_module`;
CREATE TABLE `ps_module` (
  `id_module` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `active` tinyint(1) unsigned NOT NULL DEFAULT '0',
  `version` varchar(8) NOT NULL,
  PRIMARY KEY (`id_module`),
  KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=95 DEFAULT CHARSET=utf8;

INSERT INTO `ps_module` VALUES
('801','mfgpthtmltop','1','1.8.1'),
('802','chatGptSlider','1','1.8.1'),
('803','chatGptOrder','1','1.8.1');

/* Scheme for table ps_module_access */
DROP TABLE IF EXISTS `ps_module_access`;
CREATE TABLE `ps_module_access` (
  `id_profile` int(10) unsigned NOT NULL,
  `id_module` int(10) unsigned NOT NULL,
  `view` tinyint(1) NOT NULL DEFAULT '0',
  `configure` tinyint(1) NOT NULL DEFAULT '0',
  `uninstall` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_profile`,`id_module`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;


INSERT INTO `ps_module_access` VALUES
('2','802','1','1','1'),
('4','802','1','1','1'),
('1','802','1','0','0'),
('3','802','1','0','0'),
('2','801','1','1','1'),
('4','801','1','1','1'),
('1','801','1','0','0'),
('3','801','1','0','0'),
('2','803','1','1','1'),
('4','803','1','1','1'),
('1','803','1','0','0'),
('3','803','1','0','0');


/* Scheme for table ps_module_group */
DROP TABLE IF EXISTS `ps_module_group`;
CREATE TABLE `ps_module_group` (
  `id_module` int(10) unsigned NOT NULL,
  `id_shop` int(11) unsigned NOT NULL DEFAULT '1',
  `id_group` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id_module`,`id_shop`,`id_group`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `ps_module_group` VALUES
('802','1','1'),
('802','1','2'),
('802','1','3'),
('801','1','1'),
('801','1','2'),
('801','1','3'),
('803','1','1'),
('803','1','2'),
('803','1','3');

/* Scheme for table ps_module_shop */
DROP TABLE IF EXISTS `ps_module_shop`;
CREATE TABLE `ps_module_shop` (
  `id_module` int(11) unsigned NOT NULL,
  `id_shop` int(11) unsigned NOT NULL,
  `enable_device` tinyint(1) NOT NULL DEFAULT '7',
  PRIMARY KEY (`id_module`,`id_shop`),
  KEY `id_shop` (`id_shop`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `ps_module_shop` VALUES
('802','1','7'),
('801','1','7'),
('803','1','7');


/* Scheme for table ps_hook */
DROP TABLE IF EXISTS `ps_hook`;
CREATE TABLE `ps_hook` (
  `id_hook` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `title` varchar(64) NOT NULL,
  `description` text,
  `position` tinyint(1) NOT NULL DEFAULT '1',
  `live_edit` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_hook`),
  UNIQUE KEY `hook_name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=166 DEFAULT CHARSET=utf8;

INSERT INTO `ps_hook` VALUES
('801','displayGptOrder','Order content of GPT page','This hook displays Order elements on the homepage','1','1'),
('802','displayGptTop','Top of GPT pages','This hook displays GPT header at the top of your pages','1','0'),
('803','displayGptSlider','Slider part of the GPT page','This display the slider part of the GPT page','1','0');


/* Scheme for table ps_hook_module */
DROP TABLE IF EXISTS `ps_hook_module`;
CREATE TABLE `ps_hook_module` (
  `id_module` int(10) unsigned NOT NULL,
  `id_shop` int(11) unsigned NOT NULL DEFAULT '1',
  `id_hook` int(10) unsigned NOT NULL,
  `position` tinyint(2) unsigned NOT NULL,
  PRIMARY KEY (`id_module`,`id_hook`,`id_shop`),
  KEY `id_hook` (`id_hook`),
  KEY `id_module` (`id_module`),
  KEY `position` (`id_shop`,`position`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `ps_hook_module` VALUES
('802','1','10','20'),
('802','1','803','1'),
('801','1','802','1'),
('803','1','801','1');

