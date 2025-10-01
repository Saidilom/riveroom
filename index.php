<?php // author: Шаклеин Максим (Shaklein Maksim) (c) dec 2022
if (session_id() == '') { session_start(); }
defined('OR_DIRECTORY_SEPARATOR') || define('OR_DIRECTORY_SEPARATOR', '/');
define('OR_SYS_DIR', 'sys');
define('OR_SITE_DIR', 'site');
define('ONR_SYS_DIR', OR_SYS_DIR);
define('ONR_DIRECTORY_SEPARATOR', OR_DIRECTORY_SEPARATOR);
$onrIndex = true;
$onrFileManagerIndex = true;

ini_set('error_reporting', 0);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

//include(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'error.php'); // DEBUG
include(OR_SITE_DIR . OR_DIRECTORY_SEPARATOR . 'functions.php');
include(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'default-config.php');
include(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'db-config.php');
include(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'params.php');
include(OR_SITE_DIR . OR_DIRECTORY_SEPARATOR . 'config.php');
include(OR_SITE_DIR . OR_DIRECTORY_SEPARATOR . 'data.php');
include(OR_SITE_DIR . OR_DIRECTORY_SEPARATOR . 'themes.php');
?>