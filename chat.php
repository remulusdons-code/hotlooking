<?php
/*
=====================================================
vldPersonals - by VLD Interactive
----------------------------------------------------
http://www.vldpersonals.com/
http://www.vldinteractive.com/
-----------------------------------------------------
Copyright (c) 2005-2011 VLD Interactive
=====================================================
THIS IS COPYRIGHTED SOFTWARE
PLEASE READ THE LICENSE AGREEMENT
http://www.vldpersonals.com/agreement/
=====================================================
*/

//------------------------------------------------
// Start session and turn off runtime magic quotes
//------------------------------------------------
session_start();
if ( PHP_VERSION < 5.3 ) @set_magic_quotes_runtime(0);


//------------------------------------------------
// Turn off script execution time limit
//------------------------------------------------
if (function_exists('set_time_limit') == 1  &&  @ini_get('safe_mode') == 0) @set_time_limit(0);


//------------------------------------------------
// Fetch config file
//------------------------------------------------
require 'includes/config.php';
if (!isset($conf)) exit('The system does not appear to be installed.');


//------------------------------------------------
// Set error reporting to "ALL" if specified in the config file
//------------------------------------------------
if ($conf['debug'] > 0) {
	@ini_set("display_errors", "on");
	@error_reporting(E_ALL);
}


//------------------------------------------------
// Define paths
//------------------------------------------------
define ('SYS_PATH',	 $conf['system_path']);
define ('SYS_PIC_PATH', $conf['system_pic_path']);
define ('SYS_TPL_PATH', $conf['system_tpl_path']);
define ('VIR_PATH',	 $conf['virtual_path']);
define ('VIR_CP_PATH',  $conf['virtual_cp_path']);
define ('VIR_PIC_PATH', $conf['virtual_pic_path']);
define ('VIR_TPL_PATH', $conf['virtual_tpl_path']);
define ('DB_PREFIX',	$conf['db_prefix']);
define ('TN_PREFIX',	$conf['thumbnail_prefix']);


//------------------------------------------------
// Instantiate the database class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.mysql.php';


//------------------------------------------------
// Include functions
//------------------------------------------------
include SYS_PATH . 'includes/fns/fns.misc.php';


//------------------------------------------------
// Instantiate the Cache class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.cache.php';


//------------------------------------------------
// Instantiate the Preferences class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.prefs.php';


//------------------------------------------------
// Include functions selector
//------------------------------------------------
include SYS_PATH . 'includes/lib/lib.account_chat.php';


//------------------------------------------------------------
// Disconnect from the database
//------------------------------------------------------------
$DB->disconnect_db();


?>