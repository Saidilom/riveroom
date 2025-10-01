<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)
if (session_id() == '') { session_start(); } 
header('Access-Control-Allow-Origin: *');
header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
header('X-XSS-Protection: 1');

ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

//header('Content-Type: text/html; charset=utf-8');
//header('X-UA-Compatible: IE=edge,chrome=1');

$onrIndex = true;

define('ONR_SYS_DIR', '.');
define('ONR_DIRECTORY_SEPARATOR', '/');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'error.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'default-config.php');

$onrTimeZone = 'Europe/Moscow';
if (isset($onrConfig['timezone']) && !empty($onrConfig['timezone']) && is_string($onrConfig['timezone'])) { $onrTimeZone = $onrConfig['timezone']; }
if (isset($_GET['zone']) && !empty($_GET['zone']) && is_string($_GET['zone'])) {
	$onrTimeZone = htmlspecialchars($_GET['zone'], ENT_QUOTES, 'UTF-8');
}
date_default_timezone_set($onrTimeZone);

$onrSessionHoldTime = time();
$onrSessionKeyHoldTime = 'online';
$onrSessionHoldLive = 45; // sec.

if (isset($_SESSION[$onrSessionKeyHoldTime]) && isset($_SESSION[$onrSessionKeyHoldTime]['time']) && (int)$_SESSION[$onrSessionKeyHoldTime]['time'] > 0) {
	if ($onrSessionHoldTime > (int)$_SESSION[$onrSessionKeyHoldTime]['time'] + $onrSessionHoldLive) {
		if (isset($_SESSION[$onrSessionKeyHoldTime]['result'])) { 
			$_SESSION[$onrSessionKeyHoldTime]['result'] = false;
			unset($_SESSION[$onrSessionKeyHoldTime]['result']); 
		}
	}
}

if (isset($_SESSION[$onrSessionKeyHoldTime]) && isset($_SESSION[$onrSessionKeyHoldTime]['result']) && !empty($_SESSION[$onrSessionKeyHoldTime]['result'])) {
	die (json_encode($_SESSION[$onrSessionKeyHoldTime]['result'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'url.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'functions.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'mysql.php');

if (!empty($_GET)) { $_GET = onrHtmlData($_GET); }
if (!empty($_POST)) { $_POST = onrHtmlData($_POST); }
if (!empty($_SESSION)) { $_SESSION = onrHtmlData($_SESSION); }

//-----------------------------------------------------------------------------------

//if (isset($_POST['id'])) { onrLog($_POST); }

//-----------------------------------------------------------------------------------
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'db-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'user.php');
//include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'data.php');

if (!isset($onrDB)) { $onrDB = array(); } // !!!

//-------------------------------------------SET PARAMS
$params = array();
$params['tables'] = array();
if (isset($onrTables) && is_array($onrTables)) { 
	$onrTables = onrRequisites($onrTables, $params, $onrDB); 
	$onrTables = onrAddPrefix($onrTables, $onrDB);
	$params['tables'] = $onrTables; 
} 
if (isset($onrTypes)) { $params['types'] = $onrTypes; }
if (isset($onrConfig)) { $params['config'] = $onrConfig; }
$params['catalogs'] = array();
if (isset($onrCatalogs) && is_array($onrCatalogs)) { $params['catalogs'] = $onrCatalogs; }
$params['queryNames'] = array();
if (isset($onrQueryNames)) { $params['queryNames'] = $onrQueryNames; }
//-------------------------------------------SET PARAMS



if (isset($_GET[onrGetQueryName('keep', $params['queryNames'])]) && isset($params['catalogs']['cache']) && isset($params['catalogs']['sessions'])) {
	$sessionName = onrSessionName();
	$sessionKey = onrGetQueryName('session', $params['queryNames']);
	$rewriteKey = onrGetQueryName('rewrite', $params['queryNames']);
	$rewrite = false;
	if (isset($_GET[$rewriteKey])) { $rewrite = true; }
	$sysDir = onrSysDir();
	$catalog = $sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'];
	if (isset($_SESSION[$sessionName]) && isset($_SESSION[$sessionName][$sessionKey]) && isset($_SESSION[$sessionName][$sessionKey]['sid']) && is_string($_SESSION[$sessionName][$sessionKey]['sid'])) {
		if ($rewrite || !file_exists($catalog . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.json')) {
			$sessionData = $_SESSION[$sessionName][$sessionKey];
			$client = onrClient();
			if (isset($client['ip']) && !empty($client['ip'])) { $sessionData['ip'] = $client['ip']; }
			if (isset($client['user_agent']) && !empty($client['user_agent'])) { $sessionData['user_agent'] = $client['user_agent']; }
			$sessionData['lastmod'] = time();
			$sessionData['keep'] = true;
			
			/*hide contacts*/
			if (isset($sessionData['hidecontact']) && !empty($sessionData['hidecontact'])) {
				unset($sessionData['email']);
				unset($sessionData['phone']);
			}
			
			onrCreateFile($catalog . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.json', $sessionData);
		}
	}
	die();
}



header('Access-Control-Allow-Origin: *');
header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
header('X-XSS-Protection: 1');
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Pragma: no-cache"); // HTTP/1.0
header("Content-Type: application/json;charset=utf-8");



$onrAuthorization = array('error' => onrTranslate('Error'));
$onrAuthorization = onrAuthorization($onrDB, $params);
$result = array();



if (isset($onrAuthorization['error'])) {
	$result = array('error' => array('unauthorized' => $onrAuthorization['error']), 'params' => array()); 
	if (isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['cache']) && isset($onrCatalogs['sessions'])) {
		$onrSessionFileType = 'json';
		if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
			$onrSessionFileType = $params['config']['filesType'];
		}
		$onrSessions = onrFilesList(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['cache'] . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['sessions'], $onrSessionFileType);
		if (isset($onrSessions[0]) && !isset($onrSessions[0]['error'])) { 
			$result['count'] = count($onrSessions);
		}
	}
	if (isset($result['count']) && (int)$result['count'] > 0) {
		$_SESSION[$onrSessionKeyHoldTime]['result'] = $result;
		$_SESSION[$onrSessionKeyHoldTime]['time'] = $onrSessionHoldTime;
	}
	die (json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

if (isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['cache']) && isset($onrCatalogs['sessions'])) {
	$onrSessionFileType = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
		$onrSessionFileType = $params['config']['filesType'];
	}
	$onrSessions = onrFilesList(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['cache'] . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['sessions'], $onrSessionFileType);
	if (isset($onrSessions[0]) && isset($onrSessions[0]['error'])) { die (json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); }

	foreach ($onrSessions as $i => $sess) {
		if (isset($sess['path'])) {
			$sessData = json_decode(file_get_contents($sess['path']), true);
			$sessDisplay = array();
			
			if (isset($sessData['hidecontact']) && !empty($sessData['hidecontact'])) {
				unset($sessData['email']);
				unset($sessData['phone']);
			}
			
			if (isset($sessData['id'])) { $sessDisplay['id'] = $sessData['id']; }
			if (isset($sessData['name'])) { $sessDisplay['name'] = $sessData['name']; }
			if (isset($sessData['lastmod'])) { $sessDisplay['lastmod'] = $sessData['lastmod']; }
			if (isset($sessData['photo'])) { $sessDisplay['photo'] = $sessData['photo']; }
			
			if (isset($sessData['email'])) { $sessDisplay['email'] = $sessData['email']; }
			if (isset($sessData['phone'])) { $sessDisplay['phone'] = $sessData['phone']; }
			
			if (isset($sessData['description'])) { $sessDisplay['description'] = $sessData['description']; }
			if (isset($sessData['start'])) { $sessDisplay['start'] = date('d.m.Y H:i:s', $sessData['start']); }
			$result[] = $sessDisplay;
			
		}
	}
	unset($onrSessions);
	$result = onrMultisort($result, 'start', true);
	$result['count'] = count($result);
	if ($result['count'] > 1) { 
		$_SESSION[$onrSessionKeyHoldTime]['result'] = $result;
		$_SESSION[$onrSessionKeyHoldTime]['time'] = $onrSessionHoldTime;
	}
}
die (json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
?>