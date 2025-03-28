<?php

define('_PS_CACHING_SYSTEM_', 'CacheMemcache');
define('_PS_CACHE_ENABLED_', '1');
define('_DB_NAME_', 'mamppro');
define('_MYSQL_ENGINE_', 'InnoDB');
// define('_DB_SERVER_', '127.0.0.1:3306');
// define('_DB_SERVER_', 'localhost:3306');
define('_DB_SERVER_', 'localhost');
define('_DB_USER_', 'root');
define('_DB_PREFIX_', 'ps_');
define('_DB_PASSWD_', 'Kmust_173996');
define('_COOKIE_KEY_', 'obVycfCZo5R9xerDtOdaIAYfIGB4hzvCwD1tSa6uDwcXyi4pIGAaxNUd');
define('_COOKIE_IV_', 'mco6Yx2s');
define('_PS_CREATION_DATE_', '2015-05-01');
define('_RIJNDAEL_KEY_', 'MRxdXKfzDYHIYKOAMK7Ue7CfEWT9jde4');
define('_RIJNDAEL_IV_', 'AV0T+/vj10xuLUVoN1OPig==');

/* Email 配置 */
define('_PS_MAIL_METHOD_', 2);           // 2 表示使用 SMTP
define('_PS_MAIL_SERVER_', '127.0.0.1'); // MailHog 服务器地址
define('_PS_MAIL_USER_', '');            // 无需用户名
define('_PS_MAIL_PASSWD_', '');          // 无需密码
define('_PS_MAIL_SMTP_ENCRYPTION_', 'off'); // 不使用加密
define('_PS_MAIL_SMTP_PORT_', '1025');   // MailHog 默认端口


if (!defined('_PS_VERSION_'))
	define('_PS_VERSION_', '1.6.0.14');
