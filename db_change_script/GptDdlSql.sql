
INSERT INTO `ps_module` VALUES
('801','mfgpthtmltop','1','1.8.1'),
('802','mfsliderlayer','1','1.8.1'),
('803','mfgptorderhtmlhome','1','1.8.1');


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


INSERT INTO `ps_module_shop` VALUES
('802','1','7'),
('801','1','7'),
('803','1','7');

INSERT INTO `ps_hook` VALUES
('801','displayGptOrder','Order content of GPT page','This hook displays Order elements on the homepage','1','1'),
('802','displayGptTop','Top of GPT pages','This hook displays GPT header at the top of your pages','1','0'),
('803','displayGptSlider','Slider part of the GPT page','This display the slider part of the GPT page','1','0');


INSERT INTO `ps_hook_module` VALUES
('802','1','10','20'),
('802','1','803','1'),
('801','1','802','1'),

('28','1','802','1'),
('8','1','802','1'),
('10','1','802','1'),
('40','1','802','1'),
('41','1','802','1');




('803','1','801','1');


INSERT INTO `ps_hook_alias` VALUES
('811','gpttop','displayGptTop'),
('812','gptslider','displayGptSlider'),
('813','gptorder','displayGptOrder');


INSERT INTO `ps_jms_hook_module` 
(`module_id`, `id_shop`, `current_hook`, `old_hook`) 
VALUES (802, 1, 'displayGptSlider', 'displayTop');
