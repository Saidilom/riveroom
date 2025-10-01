<?php
ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

header('Content-Type: text/html; charset=utf-8');
header('X-UA-Compatible: IE=edge,chrome=1');

$onrIndex = true;

define('ONR_SYS_DIR', '../../sys');
define('ONR_DIRECTORY_SEPARATOR', '/');

include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'error.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'default-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'url.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'functions.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'db-config.php');

$user_language = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);

$dirs_language = onrFilesList('.' . ONR_DIRECTORY_SEPARATOR, 'dir');

$used_language = array();
foreach ($dirs_language as $i => $p) {
	if (isset($p['id']) && is_string($p['id'])) { 
		$p['id'] = mb_strtolower($p['id'], 'UTF-8');
		$p['id'] = onrTrim($p['id']);
		$used_language[] = $p['id']; 
	}
}

$default_to = 'en';
$redirect_to = false;
if (in_array($user_language, $used_language)) { 
	$redirect_to = $user_language;
} else {
	if (in_array($default_to, $used_language)) { 
		$redirect_to = $default_to; 
	}
	if (in_array('ru', $used_language)) {
		$alt_ru_language = array('by','am','kz','az','md','uz','tj','kg','tm','ge','ua');
		if (in_array($user_language, $alt_ru_language)) { $redirect_to = 'ru'; }
	}
}
if ($redirect_to) {
	$url = onrUrl($p);
	header("Location: " . $url['url'] . ONR_DIRECTORY_SEPARATOR . $redirect_to, true, 302); 
} else {
	header("HTTP/1.0 404 Not Found");
	die('<h1>Error!</h1><h2>The page in your language was not found.</h2>');
}
?>