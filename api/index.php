<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)
if (session_id() == '') { session_start(); }
//header('Access-Control-Allow-Origin: *');
//header('X-XSS-Protection: 1');

//ini_set('error_reporting', E_ALL);
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

ini_set('error_reporting', 0);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

$onrIndex = true;
$onrAPI = true;

define('ONR_SYS_DIR', '../sys');
define('ONR_DIRECTORY_SEPARATOR', '/');

include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'error.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'default-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'url.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'functions.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'php-check.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'db-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'mysql.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'params.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'user.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'settings.php');

$onrTimeZone = 'UTC';
if (isset($onrConfig['timezone']) && !empty($onrConfig['timezone']) && is_string($onrConfig['timezone'])) { $onrTimeZone = $onrConfig['timezone']; }
onrSetTimeZone($onrTimeZone);
date_default_timezone_set($onrTimeZone);

include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'modules.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'data.php');
?>