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
else {
	@ini_set("display_errors", "off");
	@error_reporting(E_ALL & ~E_NOTICE);
}


//------------------------------------------------
// Define variables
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
define ('CHMOD_FILE',	$conf['chmod_file']);


//------------------------------------------------
// Instantiate the Benchmark class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.benchmark.php';
$BM = new Benchmark();
$BM->set_pointer('start_engine');


//------------------------------------------------
// Include functions
//------------------------------------------------
include SYS_PATH . 'includes/fns/fns.misc.php';


//------------------------------------------------
// Instantiate the database class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.mysql.php';


//------------------------------------------------
// Instantiate the cache class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.cache.php';


//------------------------------------------------
// Instantiate the preferences class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.prefs.php';


//------------------------------------------------
// Define time
//------------------------------------------------
define ('SYS_TIME', $PREFS->conf['timezone']);


//------------------------------------------------
// Instantiate the session class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.session.php';


//------------------------------------------------
// Instantiate the template class
//------------------------------------------------
include SYS_PATH . 'includes/core/core.template.php';
$TEMPLATE->ext_dir = 'includes/ext/';


//------------------------------------------------
// Authenticate user
//------------------------------------------------
if ($SESSION->login()  ||  $SESSION->is_loggedin())
{
	//------------------------------------------------
	// Set default session
	//------------------------------------------------
	$TEMPLATE->assign("logged_in", 1);


	//------------------------------------------------
	// Set default session values
	//------------------------------------------------
	$SESSION->conf['template']   = isset($PREFS->conf['templates'][$SESSION->conf['template_id']]) ? $PREFS->conf['templates'][$SESSION->conf['template_id']] : $PREFS->conf['templates'][$PREFS->conf['template_id']];
	$SESSION->conf['language']   = isset($PREFS->conf['languages'][$SESSION->conf['language_id']]) ? $PREFS->conf['languages'][$SESSION->conf['language_id']] : $PREFS->conf['languages'][$PREFS->conf['language_id']];
}
else
{
	//------------------------------------------------
	// Set default session
	//------------------------------------------------
	$TEMPLATE->assign("logged_in", 0);


	//------------------------------------------------
	// Set default session values
	//------------------------------------------------
	$SESSION->conf['member_id']  = 0;
	$SESSION->conf['template']   = $PREFS->conf['templates'][$PREFS->conf['template_id']];
	$SESSION->conf['language']   = $PREFS->conf['languages'][$PREFS->conf['language_id']];
	$SESSION->conf['timezone']   = $PREFS->conf['timezone'];
	$SESSION->conf['timeformat'] = $PREFS->conf['timeformat'];
}


//------------------------------------------------
// Set template
//------------------------------------------------
if ( (isset($_GET['template']) || isset($_SESSION['custtemplate'])) && $SESSION->conf['can_change_template'] && !$PREFS->conf['override_template'] ) {
	if ( isset($_GET['template']) && in_array($_GET['template'], $PREFS->conf['templates']) ) {
		$_SESSION['custtemplate'] = $_GET['template'];
	}
}
if ( isset($_SESSION['custtemplate']) && $_SESSION['custtemplate'] && $SESSION->conf['can_change_template'] && !$PREFS->conf['override_template'] ) {
	$SESSION->conf['template'] = $_SESSION['custtemplate'];
	$SESSION->conf['template_id'] = array_search($SESSION->conf['template'], $PREFS->conf['templates']);
}
else {
	if ( $PREFS->conf['override_template'] || !isset($PREFS->conf['templates'][$SESSION->conf['template_id']]) ) {
		$SESSION->conf['template'] = $PREFS->conf['templates'][$PREFS->conf['template_id']];
		$SESSION->conf['template_id'] = $PREFS->conf['template_id'];
	}
	else {
		$SESSION->conf['template'] = $PREFS->conf['templates'][$SESSION->conf['template_id']];
	}
}
$TEMPLATE->assign("template", $SESSION->conf['template']);
$TEMPLATE->tpl_dir = SYS_TPL_PATH . $SESSION->conf['template'] . '/';
$TEMPLATE->cpl_dir = SYS_TPL_PATH . $SESSION->conf['template'] . '/tmp/';


//------------------------------------------------
// Set language
//------------------------------------------------
$LANG = array();
if ( (isset($_GET['language']) || isset($_SESSION['custlanguage'])) && $SESSION->conf['can_change_language'] && !$PREFS->conf['override_language'] ) {
	if ( isset($_GET['language']) && in_array($_GET['language'], $PREFS->conf['languages']) ) {
		$_SESSION['custlanguage'] = $_GET['language'];
	}
}
if ( isset($_SESSION['custlanguage']) && $_SESSION['custlanguage'] && $SESSION->conf['can_change_language'] && !$PREFS->conf['override_language'] ) {
	$SESSION->conf['language'] = $_SESSION['custlanguage'];
	$SESSION->conf['language_id'] = array_search($SESSION->conf['language'], $PREFS->conf['languages']);
}
else {
	if ( $PREFS->conf['override_language'] || !isset($SESSION->conf['language_id']) ) {
		$SESSION->conf['language'] = $PREFS->conf['languages'][$PREFS->conf['language_id']];
		$SESSION->conf['language_id'] = $PREFS->conf['language_id'];
	}
	else {
		$SESSION->conf['language'] = $PREFS->conf['languages'][$SESSION->conf['language_id']];
	}
}
$_SESSION['language'] = $SESSION->conf['language'];
$TEMPLATE->assign("language", $SESSION->conf['language']);
define ('SYS_LANG', $SESSION->conf['language']);
include_once SYS_PATH . 'includes/languages/' . SYS_LANG . '/lang.core.php';
include_once SYS_PATH . 'includes/languages/' . SYS_LANG . '/lang.custom.php';


//-----------------------------------------------------
// Assign session defaults
//-----------------------------------------------------
$PREFS->compile('session', $SESSION->conf['language']);
if ( $SESSION->auth ) {
	$SESSION->do_firstvisit();
	$SESSION->get_common_data();
}
$TEMPLATE->set_session_defaults();


//------------------------------------------------
// Include functions selector
//------------------------------------------------
if ( isset($_GET['hp']) && $_GET['hp'] ) {
	include SYS_PATH . 'includes/hp.php';
}
else {
	include SYS_PATH . 'includes/lib.php';
}


//-----------------------------------------------------
// Display global message
//-----------------------------------------------------
$TEMPLATE->output_message();


//-----------------------------------------------------
// Output our template
//-----------------------------------------------------
$BM->set_pointer('start_template');
$template = $TEMPLATE->result();
$BM->set_pointer('end_template');
header('Content-Type: text/html; charset=utf-8');
echo $template;
$BM->set_pointer('end_engine');


//------------------------------------------------------------
// Disconnect from the database
//------------------------------------------------------------
$DB->disconnect_db();

if ( $PREFS->conf['debug'] == 2 && 1 == 0 ) {
	echo "<div style='position:fixed;bottom:0px;left:0px;background:white;border-top:1px solid #000000;text-align:center;width:100%;line-height:25px;'>";
	echo 'Load time: '.$BM->get_time('start_engine','end_engine')." seconds &nbsp;&nbsp;&nbsp;";
	echo 'Queries: '.$DB->totalqueries." &nbsp;&nbsp;&nbsp;";
	echo 'Peak: ' . number_format(memory_get_peak_usage(), 0, '.', ',') . " bytes &nbsp;&nbsp;&nbsp;";
	echo 'End: ' . number_format(memory_get_usage(), 0, '.', ',') . " bytes";
}

?>
