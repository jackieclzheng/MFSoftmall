-- MySQL dump 10.13  Distrib 5.7.44, for Linux (x86_64)
--
-- Host: localhost    Database: mamppro
-- ------------------------------------------------------
-- Server version	5.7.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ps_hook`
--

DROP TABLE IF EXISTS `ps_hook`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ps_hook` (
  `id_hook` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `title` varchar(64) NOT NULL,
  `description` text,
  `position` tinyint(1) NOT NULL DEFAULT '1',
  `live_edit` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_hook`),
  UNIQUE KEY `hook_name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=804 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ps_hook`
--

LOCK TABLES `ps_hook` WRITE;
/*!40000 ALTER TABLE `ps_hook` DISABLE KEYS */;
INSERT INTO `ps_hook` VALUES (1,'displayPayment','Payment','This hook displays new elements on the payment page',1,1),(2,'actionValidateOrder','New orders',NULL,1,0),(3,'displayMaintenance','Maintenance Page','This hook displays new elements on the maintenance page',1,0),(4,'actionPaymentConfirmation','Payment confirmation','This hook displays new elements after the payment is validated',1,0),(5,'displayPaymentReturn','Payment return',NULL,1,0),(6,'actionUpdateQuantity','Quantity update','Quantity is updated only when a customer effectively places their order',1,0),(7,'displayRightColumn','Right column blocks','This hook displays new elements in the right-hand column',1,1),(8,'displayLeftColumn','Left column blocks','This hook displays new elements in the left-hand column',1,1),(9,'displayHome','Homepage content','This hook displays new elements on the homepage',1,1),(10,'Header','Pages html head section','This hook adds additional elements in the head section of your pages (head section of html)',1,0),(11,'actionCartSave','Cart creation and update','This hook is displayed when a product is added to the cart or if the cart\'s content is modified',1,0),(12,'actionAuthentication','Successful customer authentication','This hook is displayed after a customer successfully signs in',1,0),(13,'actionProductAdd','Product creation','This hook is displayed after a product is created',1,0),(14,'actionProductUpdate','Product update','This hook is displayed after a product has been updated',1,0),(15,'displayTop','Top of pages','This hook displays additional elements at the top of your pages',1,0),(16,'displayRightColumnProduct','New elements on the product page (right column)','This hook displays new elements in the right-hand column of the product page',1,0),(17,'actionProductDelete','Product deletion','This hook is called when a product is deleted',1,0),(18,'displayFooterProduct','Product footer','This hook adds new blocks under the product\'s description',1,1),(19,'displayInvoice','Invoice','This hook displays new blocks on the invoice (order)',1,0),(20,'actionOrderStatusUpdate','Order status update - Event','This hook launches modules when the status of an order changes.',1,0),(21,'displayAdminOrder','Display new elements in the Back Office, tab AdminOrder','This hook launches modules when the AdminOrder tab is displayed in the Back Office',1,0),(22,'displayAdminOrderTabOrder','Display new elements in Back Office, AdminOrder, panel Order','This hook launches modules when the AdminOrder tab is displayed in the Back Office and extends / override Order panel tabs',1,0),(23,'displayAdminOrderTabShip','Display new elements in Back Office, AdminOrder, panel Shipping','This hook launches modules when the AdminOrder tab is displayed in the Back Office and extends / override Shipping panel tabs',1,0),(24,'displayAdminOrderContentOrder','Display new elements in Back Office, AdminOrder, panel Order','This hook launches modules when the AdminOrder tab is displayed in the Back Office and extends / override Order panel content',1,0),(25,'displayAdminOrderContentShip','Display new elements in Back Office, AdminOrder, panel Shipping','This hook launches modules when the AdminOrder tab is displayed in the Back Office and extends / override Shipping panel content',1,0),(26,'displayFooter','Footer','This hook displays new blocks in the footer',1,0),(27,'displayPDFInvoice','PDF Invoice','This hook allows you to display additional information on PDF invoices',1,0),(28,'displayAdminCustomers','Display new elements in the Back Office, tab AdminCustomers','This hook launches modules when the AdminCustomers tab is displayed in the Back Office',1,0),(29,'displayOrderConfirmation','Order confirmation page','This hook is called within an order\'s confirmation page',1,0),(30,'actionCustomerAccountAdd','Successful customer account creation','This hook is called when a new customer creates an account successfully',1,0),(31,'displayCustomerAccount','Customer account displayed in Front Office','This hook displays new elements on the customer account page',1,0),(32,'displayCustomerIdentityForm','Customer identity form displayed in Front Office','This hook displays new elements on the form to update a customer identity',1,0),(33,'actionOrderSlipAdd','Order slip creation','This hook is called when a new credit slip is added regarding client order',1,0),(34,'displayProductTab','Tabs on product page','This hook is called on the product page\'s tab',1,0),(35,'displayProductTabContent','Tabs content on the product page','This hook is called on the product page\'s tab',1,0),(36,'displayShoppingCartFooter','Shopping cart footer','This hook displays some specific information on the shopping cart\'s page',1,0),(37,'displayCustomerAccountForm','Customer account creation form','This hook displays some information on the form to create a customer account',1,0),(38,'displayAdminStatsModules','Stats - Modules',NULL,1,0),(39,'displayAdminStatsGraphEngine','Graph engines',NULL,1,0),(40,'actionOrderReturn','Returned product','This hook is displayed when a customer returns a product ',1,0),(41,'displayProductButtons','Product page actions','This hook adds new action buttons on the product page',1,0),(42,'displayBackOfficeHome','Administration panel homepage','This hook is displayed on the admin panel\'s homepage',1,0),(43,'displayAdminStatsGridEngine','Grid engines',NULL,1,0),(44,'actionWatermark','Watermark',NULL,1,0),(45,'actionProductCancel','Product cancelled','This hook is called when you cancel a product in an order',1,0),(46,'displayLeftColumnProduct','New elements on the product page (left column)','This hook displays new elements in the left-hand column of the product page',1,0),(47,'actionProductOutOfStock','Out-of-stock product','This hook displays new action buttons if a product is out of stock',1,0),(48,'actionProductAttributeUpdate','Product attribute update','This hook is displayed when a product\'s attribute is updated',1,0),(49,'displayCarrierList','Extra carrier (module mode)',NULL,1,0),(50,'displayShoppingCart','Shopping cart - Additional button','This hook displays new action buttons within the shopping cart',1,0),(51,'actionSearch','Search',NULL,1,0),(52,'displayBeforePayment','Redirect during the order process','This hook redirects the user to the module instead of displaying payment modules',1,0),(53,'actionCarrierUpdate','Carrier Update','This hook is called when a carrier is updated',1,0),(54,'actionOrderStatusPostUpdate','Post update of order status',NULL,1,0),(55,'displayCustomerAccountFormTop','Block above the form for create an account','This hook is displayed above the customer\'s account creation form',1,0),(56,'displayBackOfficeHeader','Administration panel header','This hook is displayed in the header of the admin panel',1,0),(57,'displayBackOfficeTop','Administration panel hover the tabs','This hook is displayed on the roll hover of the tabs within the admin panel',1,0),(58,'displayBackOfficeFooter','Administration panel footer','This hook is displayed within the admin panel\'s footer',1,0),(59,'actionProductAttributeDelete','Product attribute deletion','This hook is displayed when a product\'s attribute is deleted',1,0),(60,'actionCarrierProcess','Carrier process',NULL,1,0),(61,'actionOrderDetail','Order detail','This hook is used to set the follow-up in Smarty when an order\'s detail is called',1,0),(62,'displayBeforeCarrier','Before carriers list','This hook is displayed before the carrier list in Front Office',1,0),(63,'displayOrderDetail','Order detail','This hook is displayed within the order\'s details in Front Office',1,0),(64,'actionPaymentCCAdd','Payment CC added',NULL,1,0),(65,'displayProductComparison','Extra product comparison',NULL,1,0),(66,'actionCategoryAdd','Category creation','This hook is displayed when a category is created',1,0),(67,'actionCategoryUpdate','Category modification','This hook is displayed when a category is modified',1,0),(68,'actionCategoryDelete','Category deletion','This hook is displayed when a category is deleted',1,0),(69,'actionBeforeAuthentication','Before authentication','This hook is displayed before the customer\'s authentication',1,0),(70,'displayPaymentTop','Top of payment page','This hook is displayed at the top of the payment page',1,0),(71,'actionHtaccessCreate','After htaccess creation','This hook is displayed after the htaccess creation',1,0),(72,'actionAdminMetaSave','After saving the configuration in AdminMeta','This hook is displayed after saving the configuration in AdminMeta',1,0),(73,'displayAttributeGroupForm','Add fields to the form \'attribute group\'','This hook adds fields to the form \'attribute group\'',1,0),(74,'actionAttributeGroupSave','Saving an attribute group','This hook is called while saving an attributes group',1,0),(75,'actionAttributeGroupDelete','Deleting attribute group','This hook is called while deleting an attributes  group',1,0),(76,'displayFeatureForm','Add fields to the form \'feature\'','This hook adds fields to the form \'feature\'',1,0),(77,'actionFeatureSave','Saving attributes\' features','This hook is called while saving an attributes features',1,0),(78,'actionFeatureDelete','Deleting attributes\' features','This hook is called while deleting an attributes features',1,0),(79,'actionProductSave','Saving products','This hook is called while saving products',1,0),(80,'actionProductListOverride','Assign a products list to a category','This hook assigns a products list to a category',1,0),(81,'displayAttributeGroupPostProcess','On post-process in admin attribute group','This hook is called on post-process in admin attribute group',1,0),(82,'displayFeaturePostProcess','On post-process in admin feature','This hook is called on post-process in admin feature',1,0),(83,'displayFeatureValueForm','Add fields to the form \'feature value\'','This hook adds fields to the form \'feature value\'',1,0),(84,'displayFeatureValuePostProcess','On post-process in admin feature value','This hook is called on post-process in admin feature value',1,0),(85,'actionFeatureValueDelete','Deleting attributes\' features\' values','This hook is called while deleting an attributes features value',1,0),(86,'actionFeatureValueSave','Saving an attributes features value','This hook is called while saving an attributes features value',1,0),(87,'displayAttributeForm','Add fields to the form \'attribute value\'','This hook adds fields to the form \'attribute value\'',1,0),(88,'actionAttributePostProcess','On post-process in admin feature value','This hook is called on post-process in admin feature value',1,0),(89,'actionAttributeDelete','Deleting an attributes features value','This hook is called while deleting an attributes features value',1,0),(90,'actionAttributeSave','Saving an attributes features value','This hook is called while saving an attributes features value',1,0),(91,'actionTaxManager','Tax Manager Factory',NULL,1,0),(92,'displayMyAccountBlock','My account block','This hook displays extra information within the \'my account\' block\"',1,0),(93,'actionModuleInstallBefore','actionModuleInstallBefore',NULL,1,0),(94,'actionModuleInstallAfter','actionModuleInstallAfter',NULL,1,0),(95,'displayHomeTab','Home Page Tabs','This hook displays new elements on the homepage tabs',1,1),(96,'displayHomeTabContent','Home Page Tabs Content','This hook displays new elements on the homepage tabs content',1,1),(97,'displayTopColumn','Top column blocks','This hook displays new elements in the top of columns',1,1),(98,'displayBackOfficeCategory','Display new elements in the Back Office, tab AdminCategories','This hook launches modules when the AdminCategories tab is displayed in the Back Office',1,0),(99,'displayProductListFunctionalButtons','Display new elements in the Front Office, products list','This hook launches modules when the products list is displayed in the Front Office',1,0),(100,'displayNav','Navigation',NULL,1,1),(101,'displayOverrideTemplate','Change the default template of current controller',NULL,1,0),(102,'actionObjectProductUpdateAfter','actionObjectProductUpdateAfter',NULL,0,0),(103,'actionObjectProductDeleteAfter','actionObjectProductDeleteAfter',NULL,0,0),(104,'displayCompareExtraInformation','displayCompareExtraInformation',NULL,1,1),(105,'displayBanner','displayBanner',NULL,1,1),(106,'actionObjectLanguageAddAfter','actionObjectLanguageAddAfter',NULL,0,0),(107,'displayPaymentEU','displayPaymentEU',NULL,1,1),(108,'actionCartListOverride','actionCartListOverride',NULL,0,0),(109,'actionAdminMetaControllerUpdate_optionsBefore','actionAdminMetaControllerUpdate_optionsBefore',NULL,0,0),(110,'actionAdminLanguagesControllerStatusBefore','actionAdminLanguagesControllerStatusBefore',NULL,0,0),(111,'actionObjectCmsUpdateAfter','actionObjectCmsUpdateAfter',NULL,0,0),(112,'actionObjectCmsDeleteAfter','actionObjectCmsDeleteAfter',NULL,0,0),(113,'actionShopDataDuplication','actionShopDataDuplication',NULL,0,0),(114,'actionAdminStoresControllerUpdate_optionsAfter','actionAdminStoresControllerUpdate_optionsAfter',NULL,0,0),(115,'actionObjectManufacturerDeleteAfter','actionObjectManufacturerDeleteAfter',NULL,0,0),(116,'actionObjectManufacturerAddAfter','actionObjectManufacturerAddAfter',NULL,0,0),(117,'actionObjectManufacturerUpdateAfter','actionObjectManufacturerUpdateAfter',NULL,0,0),(118,'actionModuleRegisterHookAfter','actionModuleRegisterHookAfter',NULL,0,0),(119,'actionModuleUnRegisterHookAfter','actionModuleUnRegisterHookAfter',NULL,0,0),(120,'displayMyAccountBlockfooter','My account block','Display extra informations inside the \"my account\" block',1,0),(121,'displayMobileTopSiteMap','displayMobileTopSiteMap',NULL,1,1),(122,'actionObjectSupplierDeleteAfter','actionObjectSupplierDeleteAfter',NULL,0,0),(123,'actionObjectSupplierAddAfter','actionObjectSupplierAddAfter',NULL,0,0),(124,'actionObjectSupplierUpdateAfter','actionObjectSupplierUpdateAfter',NULL,0,0),(125,'actionObjectCategoryUpdateAfter','actionObjectCategoryUpdateAfter',NULL,0,0),(126,'actionObjectCategoryDeleteAfter','actionObjectCategoryDeleteAfter',NULL,0,0),(127,'actionObjectCategoryAddAfter','actionObjectCategoryAddAfter',NULL,0,0),(128,'actionObjectCmsAddAfter','actionObjectCmsAddAfter',NULL,0,0),(129,'actionObjectProductAddAfter','actionObjectProductAddAfter',NULL,0,0),(130,'dashboardZoneOne','dashboardZoneOne',NULL,0,0),(131,'dashboardData','dashboardData',NULL,0,0),(132,'actionObjectOrderAddAfter','actionObjectOrderAddAfter',NULL,0,0),(133,'actionObjectCustomerAddAfter','actionObjectCustomerAddAfter',NULL,0,0),(134,'actionObjectCustomerMessageAddAfter','actionObjectCustomerMessageAddAfter',NULL,0,0),(135,'actionObjectCustomerThreadAddAfter','actionObjectCustomerThreadAddAfter',NULL,0,0),(136,'actionObjectOrderReturnAddAfter','actionObjectOrderReturnAddAfter',NULL,0,0),(137,'actionAdminControllerSetMedia','actionAdminControllerSetMedia',NULL,0,0),(138,'dashboardZoneTwo','dashboardZoneTwo',NULL,0,0),(139,'displayProductListReviews','displayProductListReviews',NULL,1,1),(140,'actionAdminMetaControllerUpdate_optionsAfter','actionAdminMetaControllerUpdate_optionsAfter',NULL,0,0),(141,'actionAdminPerformanceControllerSaveAfter','actionAdminPerformanceControllerSaveAfter',NULL,0,0),(142,'actionObjectCarrierAddAfter','actionObjectCarrierAddAfter',NULL,0,0),(143,'actionObjectContactAddAfter','actionObjectContactAddAfter',NULL,0,0),(144,'actionAdminThemesControllerUpdate_optionsAfter','actionAdminThemesControllerUpdate_optionsAfter',NULL,0,0),(145,'actionObjectShopUpdateAfter','actionObjectShopUpdateAfter',NULL,0,0),(146,'actionAdminPreferencesControllerUpdate_optionsAfter','actionAdminPreferencesControllerUpdate_optionsAfter',NULL,0,0),(147,'actionObjectShopAddAfter','actionObjectShopAddAfter',NULL,0,0),(148,'actionObjectShopGroupAddAfter','actionObjectShopGroupAddAfter',NULL,0,0),(149,'actionObjectCartAddAfter','actionObjectCartAddAfter',NULL,0,0),(150,'actionObjectEmployeeAddAfter','actionObjectEmployeeAddAfter',NULL,0,0),(151,'actionObjectImageAddAfter','actionObjectImageAddAfter',NULL,0,0),(152,'actionObjectCartRuleAddAfter','actionObjectCartRuleAddAfter',NULL,0,0),(153,'actionAdminStoresControllerSaveAfter','actionAdminStoresControllerSaveAfter',NULL,0,0),(154,'actionAdminWebserviceControllerSaveAfter','actionAdminWebserviceControllerSaveAfter',NULL,0,0),(155,'displayTopNav','displayTopNav',NULL,1,0),(156,'displayTopRight','displayTopRight',NULL,1,0),(157,'displaySlideshow','displaySlideshow',NULL,1,0),(158,'displayTopsl','displayTopsl',NULL,1,0),(159,'displayBotsl','displayBotsl',NULL,1,0),(160,'displayTopContent','displayTopContent',NULL,1,0),(161,'displayBotContent','displayBotContent',NULL,1,0),(162,'displayFootLeft','displayFootLeft',NULL,1,0),(163,'displayFootRight','displayFootRight',NULL,1,0),(164,'advancedPaymentApi','advancedPaymentApi',NULL,0,0),(165,'displaySocialSharing','displaySocialSharing',NULL,1,1),(801,'displayGptOrder','Order content of GPT page','This hook displays Order elements on the homepage',1,1),(802,'displayGptTop','Top of GPT pages','This hook displays GPT header at the top of your pages',1,0),(803,'displayGptSlider','Slider part of the GPT page','This display the slider part of the GPT page',1,0);
/*!40000 ALTER TABLE `ps_hook` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-08  2:48:02
-- MySQL dump 10.13  Distrib 5.7.44, for Linux (x86_64)
--
-- Host: localhost    Database: mamppro
-- ------------------------------------------------------
-- Server version	5.7.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ps_hook_alias`
--

DROP TABLE IF EXISTS `ps_hook_alias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ps_hook_alias` (
  `id_hook_alias` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `alias` varchar(64) NOT NULL,
  `name` varchar(64) NOT NULL,
  PRIMARY KEY (`id_hook_alias`),
  UNIQUE KEY `alias` (`alias`)
) ENGINE=MyISAM AUTO_INCREMENT=814 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ps_hook_alias`
--

LOCK TABLES `ps_hook_alias` WRITE;
/*!40000 ALTER TABLE `ps_hook_alias` DISABLE KEYS */;
INSERT INTO `ps_hook_alias` VALUES (1,'payment','displayPayment'),(2,'newOrder','actionValidateOrder'),(3,'paymentConfirm','actionPaymentConfirmation'),(4,'paymentReturn','displayPaymentReturn'),(5,'updateQuantity','actionUpdateQuantity'),(6,'rightColumn','displayRightColumn'),(7,'leftColumn','displayLeftColumn'),(8,'home','displayHome'),(9,'displayHeader','Header'),(10,'cart','actionCartSave'),(11,'authentication','actionAuthentication'),(12,'addproduct','actionProductAdd'),(13,'updateproduct','actionProductUpdate'),(14,'top','displayTop'),(15,'extraRight','displayRightColumnProduct'),(16,'deleteproduct','actionProductDelete'),(17,'productfooter','displayFooterProduct'),(18,'invoice','displayInvoice'),(19,'updateOrderStatus','actionOrderStatusUpdate'),(20,'adminOrder','displayAdminOrder'),(21,'footer','displayFooter'),(22,'PDFInvoice','displayPDFInvoice'),(23,'adminCustomers','displayAdminCustomers'),(24,'orderConfirmation','displayOrderConfirmation'),(25,'createAccount','actionCustomerAccountAdd'),(26,'customerAccount','displayCustomerAccount'),(27,'orderSlip','actionOrderSlipAdd'),(28,'productTab','displayProductTab'),(29,'productTabContent','displayProductTabContent'),(30,'shoppingCart','displayShoppingCartFooter'),(31,'createAccountForm','displayCustomerAccountForm'),(32,'AdminStatsModules','displayAdminStatsModules'),(33,'GraphEngine','displayAdminStatsGraphEngine'),(34,'orderReturn','actionOrderReturn'),(35,'productActions','displayProductButtons'),(36,'backOfficeHome','displayBackOfficeHome'),(37,'GridEngine','displayAdminStatsGridEngine'),(38,'watermark','actionWatermark'),(39,'cancelProduct','actionProductCancel'),(40,'extraLeft','displayLeftColumnProduct'),(41,'productOutOfStock','actionProductOutOfStock'),(42,'updateProductAttribute','actionProductAttributeUpdate'),(43,'extraCarrier','displayCarrierList'),(44,'shoppingCartExtra','displayShoppingCart'),(45,'search','actionSearch'),(46,'backBeforePayment','displayBeforePayment'),(47,'updateCarrier','actionCarrierUpdate'),(48,'postUpdateOrderStatus','actionOrderStatusPostUpdate'),(49,'createAccountTop','displayCustomerAccountFormTop'),(50,'backOfficeHeader','displayBackOfficeHeader'),(51,'backOfficeTop','displayBackOfficeTop'),(52,'backOfficeFooter','displayBackOfficeFooter'),(53,'deleteProductAttribute','actionProductAttributeDelete'),(54,'processCarrier','actionCarrierProcess'),(55,'orderDetail','actionOrderDetail'),(56,'beforeCarrier','displayBeforeCarrier'),(57,'orderDetailDisplayed','displayOrderDetail'),(58,'paymentCCAdded','actionPaymentCCAdd'),(59,'extraProductComparison','displayProductComparison'),(60,'categoryAddition','actionCategoryAdd'),(61,'categoryUpdate','actionCategoryUpdate'),(62,'categoryDeletion','actionCategoryDelete'),(63,'beforeAuthentication','actionBeforeAuthentication'),(64,'paymentTop','displayPaymentTop'),(65,'afterCreateHtaccess','actionHtaccessCreate'),(66,'afterSaveAdminMeta','actionAdminMetaSave'),(67,'attributeGroupForm','displayAttributeGroupForm'),(68,'afterSaveAttributeGroup','actionAttributeGroupSave'),(69,'afterDeleteAttributeGroup','actionAttributeGroupDelete'),(70,'featureForm','displayFeatureForm'),(71,'afterSaveFeature','actionFeatureSave'),(72,'afterDeleteFeature','actionFeatureDelete'),(73,'afterSaveProduct','actionProductSave'),(74,'productListAssign','actionProductListOverride'),(75,'postProcessAttributeGroup','displayAttributeGroupPostProcess'),(76,'postProcessFeature','displayFeaturePostProcess'),(77,'featureValueForm','displayFeatureValueForm'),(78,'postProcessFeatureValue','displayFeatureValuePostProcess'),(79,'afterDeleteFeatureValue','actionFeatureValueDelete'),(80,'afterSaveFeatureValue','actionFeatureValueSave'),(81,'attributeForm','displayAttributeForm'),(82,'postProcessAttribute','actionAttributePostProcess'),(83,'afterDeleteAttribute','actionAttributeDelete'),(84,'afterSaveAttribute','actionAttributeSave'),(85,'taxManager','actionTaxManager'),(86,'myAccountBlock','displayMyAccountBlock'),(87,'topnav','displayTopNav'),(88,'topright','displayTopRight'),(89,'slideshow','displaySlideshow'),(90,'topsl','displayTopsl'),(91,'botsl','displayBotsl'),(92,'topcontent','displayTopContent'),(93,'botcontent','displayBotContent'),(94,'footleft','displayFootLeft'),(95,'footright','displayFootRight'),(811,'gpttop','displayGptTop'),(812,'gptslider','displayGptSlider'),(813,'gptorder','displayGptOrder');
/*!40000 ALTER TABLE `ps_hook_alias` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-08  2:48:03
-- MySQL dump 10.13  Distrib 5.7.44, for Linux (x86_64)
--
-- Host: localhost    Database: mamppro
-- ------------------------------------------------------
-- Server version	5.7.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ps_hook_module`
--

DROP TABLE IF EXISTS `ps_hook_module`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ps_hook_module`
--

LOCK TABLES `ps_hook_module` WRITE;
/*!40000 ALTER TABLE `ps_hook_module` DISABLE KEYS */;
INSERT INTO `ps_hook_module` VALUES (1,1,104,1),(1,1,102,1),(1,1,16,1),(1,1,103,1),(1,1,10,1),(90,1,107,2),(90,1,5,3),(84,1,159,3),(88,1,1,2),(82,1,160,2),(75,1,159,1),(83,1,159,2),(82,1,10,21),(87,1,113,1),(77,1,10,20),(5,1,100,1),(5,1,108,1),(5,1,10,2),(77,1,157,1),(6,1,10,3),(7,1,109,1),(7,1,110,1),(72,1,155,1),(7,1,98,1),(7,1,68,1),(7,1,67,1),(7,1,10,4),(7,1,8,1),(7,1,66,1),(8,1,15,3),(8,1,10,5),(10,1,10,6),(10,1,15,4),(11,1,89,1),(11,1,88,1),(11,1,87,1),(11,1,85,1),(11,1,84,1),(11,1,83,1),(11,1,82,1),(11,1,80,1),(11,1,81,1),(11,1,86,1),(11,1,79,1),(11,1,78,1),(11,1,77,1),(11,1,76,1),(11,1,75,1),(11,1,74,1),(11,1,73,1),(11,1,68,2),(11,1,67,2),(11,1,66,2),(11,1,10,7),(11,1,8,2),(11,1,90,1),(64,1,132,3),(90,1,1,4),(17,1,119,1),(17,1,118,1),(17,1,10,8),(18,1,119,2),(18,1,118,2),(18,1,10,9),(86,1,13,1),(20,1,30,1),(20,1,10,10),(21,1,10,11),(86,1,14,1),(86,1,18,1),(86,1,17,1),(86,1,10,14),(26,1,10,12),(26,1,8,3),(28,1,15,2),(28,1,10,13),(92,1,10,23),(30,1,1,1),(30,1,107,1),(30,1,5,1),(35,1,39,1),(35,1,137,1),(36,1,43,1),(92,1,13,3),(92,1,14,3),(92,1,17,3),(92,1,67,3),(92,1,95,1),(92,1,96,1),(92,1,9,2),(40,1,15,5),(40,1,38,1),(41,1,15,6),(41,1,38,2),(42,1,38,3),(43,1,38,4),(44,1,38,5),(45,1,38,6),(46,1,38,7),(47,1,38,8),(48,1,38,9),(49,1,38,10),(91,1,56,5),(89,1,5,2),(51,1,38,11),(52,1,38,12),(53,1,38,13),(54,1,38,14),(55,1,38,15),(56,1,38,16),(57,1,38,17),(58,1,38,18),(59,1,38,19),(60,1,51,2),(60,1,38,20),(61,1,38,21),(62,1,38,22),(89,1,1,3),(88,1,56,4),(88,1,18,2),(64,1,94,1),(88,1,50,1),(88,1,29,1),(88,1,10,22),(88,1,21,1),(64,1,56,2),(64,1,129,2),(66,1,46,2),(66,1,34,1),(66,1,35,1),(66,1,139,1),(66,1,65,1),(66,1,10,15),(67,1,10,17),(67,1,46,3),(68,1,118,3),(68,1,119,3),(68,1,56,3),(91,1,29,2),(91,1,26,3),(64,1,133,2),(64,1,140,1),(64,1,141,1),(64,1,142,1),(64,1,114,2),(64,1,143,1),(64,1,144,1),(64,1,145,1),(64,1,146,1),(64,1,147,1),(64,1,148,1),(64,1,20,1),(64,1,149,1),(64,1,135,2),(64,1,150,1),(64,1,151,1),(64,1,128,2),(64,1,152,1),(64,1,2,1),(64,1,153,1),(64,1,154,1),(71,1,26,1),(71,1,10,19),(73,1,161,2),(76,1,10,16),(87,1,26,2),(76,1,97,1),(80,1,161,1),(78,1,15,1),(79,1,9,1),(80,1,14,2),(80,1,13,2),(80,1,10,18),(80,1,17,2),(81,1,160,1),(85,1,158,1),(85,1,157,2),(94,1,26,4),(94,1,10,24),(1,1,165,1),(802,1,10,20),(802,1,803,1),(801,1,802,1),(803,1,801,1),(28,1,802,1),(8,1,802,1),(10,1,802,1),(40,1,802,1),(41,1,802,1),(89,1,64,2),(806,1,9,3);
/*!40000 ALTER TABLE `ps_hook_module` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-08  2:48:04
-- MySQL dump 10.13  Distrib 5.7.44, for Linux (x86_64)
--
-- Host: localhost    Database: mamppro
-- ------------------------------------------------------
-- Server version	5.7.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ps_hook_module_exceptions`
--

DROP TABLE IF EXISTS `ps_hook_module_exceptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ps_hook_module_exceptions` (
  `id_hook_module_exceptions` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_shop` int(11) unsigned NOT NULL DEFAULT '1',
  `id_module` int(10) unsigned NOT NULL,
  `id_hook` int(10) unsigned NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_hook_module_exceptions`),
  KEY `id_module` (`id_module`),
  KEY `id_hook` (`id_hook`)
) ENGINE=MyISAM AUTO_INCREMENT=186 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ps_hook_module_exceptions`
--

LOCK TABLES `ps_hook_module_exceptions` WRITE;
/*!40000 ALTER TABLE `ps_hook_module_exceptions` DISABLE KEYS */;
INSERT INTO `ps_hook_module_exceptions` VALUES (1,1,4,8,'category'),(2,1,16,8,'category'),(3,1,17,8,'category'),(4,1,21,8,'category'),(5,1,25,8,'category'),(6,1,7,8,'orderopc'),(7,1,7,8,'contact'),(8,1,7,8,'cms'),(9,1,7,8,'cart'),(10,1,7,8,'stores'),(11,1,7,8,'cart'),(12,1,7,8,'orderopc'),(13,1,7,8,'contact'),(14,1,7,8,'contact'),(15,1,7,8,'order'),(16,1,7,8,'contact'),(17,1,7,8,'stores'),(18,1,7,8,'order'),(19,1,7,8,'password'),(20,1,7,8,'stores'),(21,1,7,8,'contact'),(22,1,7,8,'orderslip'),(23,1,7,8,'contact'),(24,1,7,8,'product'),(25,1,7,8,'order'),(26,1,7,8,'password'),(27,1,7,8,'product'),(28,1,7,8,'cms'),(29,1,7,8,'password'),(30,1,7,8,'orderslip'),(31,1,7,8,'product'),(32,1,7,8,'orderslip'),(33,1,7,8,'orderfollow'),(34,1,7,8,'product'),(35,1,7,8,'cms'),(36,1,7,8,'orderfollow'),(37,1,7,8,'discount'),(38,1,7,8,'cms'),(39,1,7,8,'product'),(40,1,7,8,'addresses'),(41,1,7,8,'product'),(42,1,7,8,'index'),(43,1,7,8,'orderfollow'),(44,1,7,8,'discount'),(45,1,7,8,'index'),(46,1,7,8,'myaccount'),(47,1,7,8,'discount'),(48,1,7,8,'addresses'),(49,1,7,8,'address'),(50,1,7,8,'addresses'),(51,1,7,8,'index'),(52,1,7,8,'myaccount'),(53,1,7,8,'compare'),(54,1,7,8,'pagenotfound'),(55,1,7,8,'myaccount'),(56,1,7,8,'address'),(57,1,7,8,'pagenotfound'),(58,1,7,8,'auth'),(59,1,7,8,'address'),(60,1,7,8,'compare'),(61,1,7,8,'identity'),(62,1,7,8,'compare'),(63,1,7,8,'sitemap'),(64,1,7,8,'pagenotfound'),(65,1,7,8,'auth'),(66,1,7,8,'sitemap'),(67,1,7,8,'cms'),(68,1,7,8,'auth'),(69,1,7,8,'identity'),(70,1,7,8,'cart'),(71,1,7,8,'identity'),(72,1,7,8,'orderopc'),(73,1,7,8,'sitemap'),(74,1,7,8,'cms'),(75,1,26,8,'order'),(76,1,26,8,'myaccount'),(77,1,26,8,'compare'),(78,1,26,8,'identity'),(79,1,26,8,'password'),(80,1,26,8,'index'),(81,1,26,8,'sitemap'),(82,1,26,8,'orderslip'),(83,1,26,8,'order'),(84,1,26,8,'pagenotfound'),(85,1,26,8,'address'),(86,1,26,8,'orderopc'),(87,1,26,8,'myaccount'),(88,1,26,8,'address'),(89,1,26,8,'pagenotfound'),(90,1,26,8,'contact'),(91,1,26,8,'cart'),(92,1,26,8,'stores'),(93,1,26,8,'stores'),(94,1,26,8,'sitemap'),(95,1,26,8,'contact'),(96,1,26,8,'identity'),(97,1,26,8,'orderfollow'),(98,1,26,8,'discount'),(99,1,26,8,'cart'),(100,1,26,8,'orderslip'),(101,1,26,8,'addresses'),(102,1,26,8,'cms'),(103,1,26,8,'order'),(104,1,26,8,'orderfollow'),(105,1,26,8,'password'),(106,1,26,8,'auth'),(107,1,26,8,'index'),(108,1,26,8,'addresses'),(109,1,26,8,'orderslip'),(110,1,26,8,'product'),(111,1,26,8,'orderopc'),(112,1,26,8,'product'),(113,1,26,8,'orderopc'),(114,1,26,8,'auth'),(115,1,26,8,'address'),(116,1,26,8,'discount'),(117,1,26,8,'cart'),(118,1,26,8,'cms'),(119,1,26,8,'password'),(120,1,26,8,'identity'),(121,1,26,8,'sitemap'),(122,1,26,8,'contact'),(123,1,26,8,'myaccount'),(124,1,26,8,'compare'),(125,1,26,8,'identity'),(126,1,26,8,'address'),(127,1,26,8,'cms'),(128,1,26,8,'myaccount'),(129,1,26,8,'orderfollow'),(130,1,26,8,'pagenotfound'),(131,1,26,8,'order'),(132,1,26,8,'pagenotfound'),(133,1,26,8,'contact'),(134,1,26,8,'product'),(135,1,26,8,'orderfollow'),(136,1,26,8,'password'),(137,1,26,8,'stores'),(138,1,26,8,'stores'),(139,1,26,8,'sitemap'),(140,1,26,8,'addresses'),(141,1,26,8,'discount'),(142,1,26,8,'order'),(143,1,26,8,'cms'),(144,1,26,8,'discount'),(145,1,26,8,'cart'),(146,1,26,8,'orderslip'),(147,1,26,8,'index'),(148,1,26,8,'sitemap'),(149,1,26,8,'orderslip'),(150,1,26,8,'myaccount'),(151,1,26,8,'orderopc'),(152,1,26,8,'identity'),(153,1,26,8,'auth'),(154,1,26,8,'auth'),(155,1,26,8,'addresses'),(156,1,26,8,'address'),(157,1,26,8,'pagenotfound'),(158,1,26,8,'cart'),(159,1,26,8,'pagenotfound'),(160,1,26,8,'product'),(161,1,26,8,'orderopc'),(162,1,26,8,'identity'),(163,1,26,8,'orderfollow'),(164,1,26,8,'contact'),(165,1,26,8,'stores'),(166,1,26,8,'compare'),(167,1,26,8,'sitemap'),(168,1,26,8,'password'),(169,1,26,8,'myaccount'),(170,1,26,8,'orderfollow'),(171,1,26,8,'discount'),(172,1,26,8,'order'),(173,1,26,8,'orderslip'),(174,1,26,8,'address'),(175,1,26,8,'cms'),(176,1,26,8,'product'),(177,1,26,8,'orderopc'),(178,1,26,8,'password'),(179,1,26,8,'auth'),(180,1,26,8,'stores'),(181,1,26,8,'addresses'),(182,1,26,8,'contact'),(183,1,26,8,'cms'),(184,1,26,8,'product'),(185,1,26,8,'c');
/*!40000 ALTER TABLE `ps_hook_module_exceptions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-08  2:48:04
-- MySQL dump 10.13  Distrib 5.7.44, for Linux (x86_64)
--
-- Host: localhost    Database: mamppro
-- ------------------------------------------------------
-- Server version	5.7.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ps_jms_hook_module`
--

DROP TABLE IF EXISTS `ps_jms_hook_module`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ps_jms_hook_module` (
  `module_id` int(11) NOT NULL,
  `id_shop` int(11) NOT NULL,
  `current_hook` varchar(100) NOT NULL,
  `old_hook` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ps_jms_hook_module`
--

LOCK TABLES `ps_jms_hook_module` WRITE;
/*!40000 ALTER TABLE `ps_jms_hook_module` DISABLE KEYS */;
INSERT INTO `ps_jms_hook_module` VALUES (72,1,'displayTopNav','displayTop'),(85,1,'displaySlideshow','displayTop'),(81,1,'displayTopContent','displayTop'),(80,1,'displayBotContent','displayFooter'),(73,1,'displayBotContent','displayFooter'),(77,1,'displaySlideshow','displayTop'),(82,1,'displayTopContent','displayTop'),(83,1,'displayBotsl','displayFooter'),(75,1,'displayBotsl','displayFooter'),(84,1,'displayBotsl','displayFooter'),(802,1,'displayGptSlider','displayTop');
/*!40000 ALTER TABLE `ps_jms_hook_module` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-08  2:48:05
