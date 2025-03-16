<?php
/**
* 2007-2014 PrestaShop
*
* Slider Layer module for prestashop
*
*  @author    Joommasters <joommasters@gmail.com>
*  @copyright 2007-2014 Joommasters
*  @license   license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
*  @Website: http://www.joommasters.com
*/

$query = "CREATE TABLE IF NOT EXISTS `_DB_PREFIX_jms_sliderlayer` (
  `slide_id` int(11) NOT NULL AUTO_INCREMENT,
  `id_shop` int(11) NOT NULL,
  PRIMARY KEY (`slide_id`)
) ENGINE=_MYSQL_ENGINE_  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

INSERT INTO `_DB_PREFIX_jms_sliderlayer` (`slide_id`, `id_shop`) VALUES
(2, 1),
(3, 1),
(4, 1);

CREATE TABLE IF NOT EXISTS `_DB_PREFIX_jms_sliderlayer_layers` (
  `layer_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slide_id` int(11) NOT NULL,
  `layer_class` varchar(100) NOT NULL,
  `parallax_class` varchar(30) NOT NULL,
  `data_x` varchar(20) NOT NULL,
  `data_y` varchar(20) NOT NULL,
  `speed` int(11) NOT NULL,
  `start` int(11) NOT NULL,
  `easing` varchar(100) NOT NULL,
  `endspeed` int(11) NOT NULL,
  `end` int(11) NOT NULL,
  `endeasing` varchar(100) NOT NULL,
  `incoming_class` varchar(20) NOT NULL,
  `outgoing_class` varchar(20) NOT NULL,
  `special_class` varchar(100) NOT NULL,
  `customin` varchar(300) NOT NULL,
  `customout` varchar(300) NOT NULL,
  `splitin` varchar(20) NOT NULL,
  `splitout` varchar(20) NOT NULL,
  `elementdelay` float NOT NULL,
  `endelementdelay` float NOT NULL,
  `linktoslide` varchar(20) NOT NULL,
  `data_type` varchar(30) NOT NULL,
  `layer_img` varchar(100) NOT NULL,
  `img_ww` int(11) NOT NULL,
  `img_hh` int(11) NOT NULL,
  `layer_video` varchar(50) NOT NULL,
  `video_width` int(11) NOT NULL,
  `video_height` int(11) NOT NULL,
  `video_autoplay` tinyint(1) NOT NULL,
  `video_fullscreen` tinyint(1) NOT NULL,
  `layer_text` text NOT NULL,
  `ordering` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL,
  PRIMARY KEY (`layer_id`)
) ENGINE=_MYSQL_ENGINE_  DEFAULT CHARSET=latin1 AUTO_INCREMENT=106 ;

INSERT INTO `_DB_PREFIX_jms_sliderlayer_layers` (`layer_id`, `title`, `slide_id`, `layer_class`, `parallax_class`, `data_x`, `data_y`, `speed`, `start`, `easing`, `endspeed`, `end`, `endeasing`, `incoming_class`, `outgoing_class`, `special_class`, `customin`, `customout`, `splitin`, `splitout`, `elementdelay`, `endelementdelay`, `linktoslide`, `data_type`, `layer_img`, `img_ww`, `img_hh`, `layer_video`, `video_width`, `video_height`, `video_autoplay`, `video_fullscreen`, `layer_text`, `ordering`, `active`) VALUES
(82, 'Laptop', 5, '', '', 'center', '178', 500, 500, 'easeOutBack', 0, 0, '', 'lft', 'stt', '', '', '', '', '', 0, 0, '', 'img', 'slide3-laptop.png', 0, 0, '', 0, 0, 0, 0, '', 0, 1),
(83, 'Video', 5, '', '', 'center', '200', 500, 1500, 'easeOutBack', 0, 0, '', 'fade', 'stt', '', '', '', '', '', 0, 0, '', 'vimeovideo', '', 0, 0, '76127035', 575, 372, 0, 0, '', 0, 1),
(84, 'Videos with API', 5, 'large_bold_grey', '', 'center', '50', 1500, 0, 'easeInExpo', 0, 0, '', 'lfr', 'fadeout', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'Videos with API functions', 0, 1),
(85, 'new layer', 5, 'thinheadline_dark', '', 'center', '125', 1500, 0, 'easeOutBack', 0, 0, '', 'lfl', 'fadeout', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'Support vimeo and youtube, auto play on off, full screen mode ', 0, 1),
(91, 'Layer page', 6, '', '', '667', '76', 1000, 0, 'easeOutBack', 0, 0, '', 'lfb', 'stb', '', '', '', '', '', 0, 0, '', 'img', 'setting3.png', 0, 0, '', 0, 0, 0, 0, '', 0, 1),
(92, 'Setting Page', 6, '', '', '-84', '117', 1000, 0, 'easeOutBack', 0, 0, '', 'lfl', 'stl', '', '', '', '', '', 0, 0, '', 'img', 'setting2.png', 0, 0, '', 0, 0, 0, 0, '', 0, 1),
(94, 'Easy to use ', 6, 'large_text', '', '79', '43', 1200, 0, 'easeOutBack', 0, 0, '', 'lft', 'stt', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'Easy to use ', 0, 1),
(95, 'new layer', 6, 'medium_text', '', '76', '90', 1200, 0, 'easeOutBack', 0, 0, '', 'lfl', 'stl', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'Take full control quickly and easily', 0, 1),
(96, 'new layer', 2, 'racing_72', '', '0', '293', 1000, 3000, 'easeOutBack', 0, 7000, '', 'sfl', 'str', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'MERCEDES BENZ A45 <br />\r\nAMG 2014', 0, 1),
(98, 'new layer', 2, 'big_button', '', '0', '664', 1000, 3000, 'easeOutBack', 0, 7000, '', 'sfb', 'stb', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, '<a href=\"#\">Details</a>', 0, 1),
(99, 'new layer', 2, 'arial_30', '', '0', '530', 1000, 3000, 'easeOutBack', 0, 7000, '', 'sfl', 'str', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'Super sedan with best price and latest in 2014', 0, 1),
(100, 'new layer', 3, 'racing_72', '', '330', '308', 1000, 3000, 'easeOutBack', 0, 7000, '', 'sfl', 'stl', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'BENTLY CONTINENTAL <br />\r\nFLYING SPUR', 0, 1),
(101, 'new layer', 3, 'arial_30', '', '330', '541', 1000, 3000, 'easeOutBack', 0, 7000, '', 'sfr', 'str', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'Bring into light those versions that speak a lot on their own', 0, 1),
(102, 'new layer', 3, 'big_button', '', '330', '667', 1000, 3000, 'easeOutBack', 0, 7000, '', 'lfb', 'ltb', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, '<a href=\"#\">Details</a>', 0, 1),
(103, 'new layer', 4, 'racing_72', '', '60', '334', 1000, 3000, 'easeOutBack', 0, 7000, '', 'randomrotate', 'randomrotateout', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'ASTON MARTIN <br />\r\nVANQUISH', 0, 1),
(104, 'new layer', 4, 'arial_30', '', '59', '586', 1000, 3000, 'easeOutBack', 0, 7000, '', 'randomrotate', 'randomrotateout', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, 'The Ultimate Grand Tourer, Luxury Redefined', 0, 1),
(105, 'new layer', 4, 'big_button', '', '60', '701', 1000, 3000, 'easeOutBack', 0, 7000, '', 'fade', 'fadeout', '', '', '', '', '', 0, 0, '', 'text', '', 0, 0, '', 0, 0, 0, 0, '<a href=\"#\">Details</a>', 0, 1);

CREATE TABLE IF NOT EXISTS `_DB_PREFIX_jms_sliderlayer_slides` (
  `slide_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `transition` varchar(30) NOT NULL,
  `slotamount` int(11) NOT NULL,
  `masterspeed` int(11) NOT NULL,
  `delay` int(11) NOT NULL,
  `link` varchar(255) NOT NULL,
  `target` varchar(10) NOT NULL,
  `bg_type` tinyint(1) NOT NULL,
  `main_img` varchar(255) NOT NULL,
  `bg_color` varchar(7) NOT NULL,
  `thumb_img` varchar(100) NOT NULL,
  `kenburns` tinyint(1) NOT NULL,
  `duration` int(11) NOT NULL,
  `ease` varchar(100) NOT NULL,
  `bgrepeat` varchar(20) NOT NULL,
  `bgfit` varchar(20) NOT NULL,
  `bgfitend` varchar(20) NOT NULL,
  `bgposition` varchar(30) NOT NULL,
  `bgpositionend` varchar(30) NOT NULL,
  `ordering` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL,
  PRIMARY KEY (`slide_id`)
) ENGINE=_MYSQL_ENGINE_  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

INSERT INTO `_DB_PREFIX_jms_sliderlayer_slides` (`slide_id`, `title`, `transition`, `slotamount`, `masterspeed`, `delay`, `link`, `target`, `bg_type`, `main_img`, `bg_color`, `thumb_img`, `kenburns`, `duration`, `ease`, `bgrepeat`, `bgfit`, `bgfitend`, `bgposition`, `bgpositionend`, `ordering`, `active`) VALUES
(2, 'Slide 1', 'fade', 7, 500, 7000, '#', '_blank', 1, 'f36d247157c3e66636bc1e70f61b0928.jpg', '#ffffff', '', 0, 0, '', '1', 'cover', '', 'center top', '', 0, 1),
(3, 'Slide 2', 'fade', 7, 2000, 9000, '#', '_blank', 1, 'fe652e58a638f3a1a5d76f512dfdbe9b.jpg', '#FFFFFF', '', 0, 12000, '', '0', 'cover', '100', 'right top', 'center bottom', 1, 1),
(4, 'Slide 3', 'slideup', 7, 1000, 5000, '#', '_blank', 1, '6ff68a9d2b107e50b8ce3b22a2381c30.jpg', '#FFFFFF', '', 0, 0, '', '0', 'cover', '', 'center top', '', 2, 1);";
?>