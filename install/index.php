<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (session_id() == '') { session_start(); }

//ini_set('error_reporting', E_ALL);
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

//ini_set('error_reporting', 0);
//ini_set('display_errors', 0);
//ini_set('display_startup_errors', 0);

//mb_internal_encoding('UTF-8');
//mb_http_output('UTF-8');
//mb_http_input('UTF-8');
//mb_language('uni');
//mb_regex_encoding('UTF-8');
//date_default_timezone_set("UTC");

$onrNowTime = time();

$onrInstallerVersion = '1.0.0';
//$onrInstallerVersion = $onrNowTime;

if (!isset($_GET['done']) && isset($_GET['install']) && (int)$_GET['install'] > 0) {
	if (isset($_GET['attempt'])) { 
		sleep(1); 
	}
}

$onrIndex = true;

define('ONR_DIRECTORY_SEPARATOR', '/');
define('ONR_SYS_DIR', '..' . ONR_DIRECTORY_SEPARATOR . 'sys');

$or_captcha_cookie_name = md5($_SERVER['SERVER_NAME'].date('Ymd').'c_');
define('CAPTCHA_COOKIE', $or_captcha_cookie_name);

//include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'error.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'default-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'url.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'functions.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'php-check.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'db-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'mysql.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'params.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'user.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'settings.php');

if (!isset($onrQueryNames) || isset($onrQueryNames) && !is_array($onrQueryNames)) { $onrQueryNames = array(); }

$onrTimeZone = 'UTC';
$languageCode = 'ru';
if (isset($onrConfig)) { 
	if (isset($onrConfig['language'])) { $languageCode = $onrConfig['language']; } 
	if (isset($onrConfig['timezone']) && !empty($onrConfig['timezone']) && is_string($onrConfig['timezone'])) { $onrTimeZone = $onrConfig['timezone']; }
}
$allLang = onrGetLanguages($onrParams);
if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) && is_string($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
	$onrUserLanguage = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
	$alt_ru_language = array('by','am','kz','az','md','uz','tj','kg','tm','ge','ua');
	if (in_array($onrUserLanguage, $alt_ru_language)) { 
		if (!isset($allLang[$onrUserLanguage])) { 
			$languageCode = 'ru'; 
		} else {
			$languageCode = $onrUserLanguage;
		}
	} else { 
		$languageCode = $onrUserLanguage;
	}
}
$myLang	= null;
if (isset($allLang[$languageCode]) && is_array($allLang[$languageCode])) { $myLang = $allLang[$languageCode]; }
	
onrSetTimeZone($onrTimeZone);
date_default_timezone_set($onrTimeZone);

$installError = '';

// check MySQL version
$onrRequiredVersionMySQL = '5.7.8'; // JSON SUPPORT
$onrMySQLver = onrMySQLVersion($onrDB);
if (!empty($onrMySQLver) && version_compare($onrMySQLver, $onrRequiredVersionMySQL) < 0) {
	$installError = onrTranslate('This version of MySQL is lower than the required One', '', $myLang) . ' (' . $onrMySQLver . ' < ' . $onrRequiredVersionMySQL . ')';
}

// check install DB
$checkTable = onrCheckInstallBD($onrDB, $onrParams);
//if (isset($_GET['install'])) { ag_log(array('db' => $onrDB, 'check' => $checkTable)); }

header('Content-Type: text/html; charset=utf-8');
header('X-UA-Compatible: IE=edge');

$sysDir = '../sys/';
if (function_exists('onrSysDir')) { $sysDir = onrSysDir(); }

$tempPostHost = '';
$tempPostDatabase = '';
$tempPostUser = '';
$tempPostPassword = '';
$tempPostPrefix = '';
$tempPostPort = '';

if (isset($onrDB['port']) && (int)$onrDB['port']) { $tempPostPort = ':' . (int)$onrDB['port']; }
if (isset($onrDB['host']) && onrIsString($onrDB['host'])) { $tempPostHost = $onrDB['host'] . $tempPostPort; }
if (isset($onrDB['database']) && onrIsString($onrDB['database'])) { $tempPostDatabase = $onrDB['database']; }
if (isset($onrDB['user']) && onrIsString($onrDB['user'])) { $tempPostUser = $onrDB['user']; }
if (isset($onrDB['password']) && onrIsString($onrDB['password'])) { $tempPostPassword = $onrDB['password']; }
if (isset($onrDB['prefix']) && onrIsString($onrDB['prefix'])) { $tempPostPrefix = $onrDB['prefix']; }

$errorSubmitForm = array();

if (empty($checkTable)) {
	$onrNewConnectData = array();
	if (!empty($_POST)) { 
		$_POST = onrHtmlData($_POST);
		$_SESSION['install'] = $_POST;
	} else {
		if (isset($_SESSION['install']) && !empty($_SESSION['install']) && is_array($_SESSION['install'])) {
			$_POST = $_SESSION['install'];
			if (isset($_GET['fail']) || isset($_GET['done'])) {
				$_SESSION['install'] = false;
				unset($_SESSION['install']);
			}
		}
	}
	if (isset($_POST['host']) && onrIsString($_POST['host'])) {
		$tempPostHost = $_POST['host'];
		if (!onrEmpty($_POST['host'])) {
			$onrNewConnectData['host'] = $_POST['host'];
		}
	}
	if (isset($_POST['database']) && onrIsString($_POST['database'])) {
		$tempPostDatabase = $_POST['database'];
		if (!onrEmpty($_POST['database'])) {
			$onrNewConnectData['database'] = $_POST['database'];
		}
	}
	if (isset($_POST['user']) && onrIsString($_POST['user'])) {
		$tempPostUser = $_POST['user'];
		if (!onrEmpty($_POST['user'])) {
			$onrNewConnectData['user'] = $_POST['user'];
		}
	}
	if (isset($_POST['password']) && onrIsString($_POST['password'])) {
		$tempPostPassword = $_POST['password'];
		if (!onrEmpty($_POST['password'])) {
			$onrNewConnectData['password'] = $_POST['password'];
		}
	}
	if (isset($_POST['prefix']) && onrIsString($_POST['prefix'])) {
		if (!onrEmpty($_POST['prefix'])) {
			if (strpos($_POST['prefix'], '_') === false) { $_POST['prefix'] = $_POST['prefix'] . '_'; }
			$tempPostPrefix = $_POST['prefix'];
			$onrNewConnectData['prefix'] = $_POST['prefix'];
		}
	}
	
	if (!empty($onrNewConnectData) && isset($onrDB['file']) && is_string($onrDB['file'])) {
		foreach($onrNewConnectData as $key => $value) {
			if (!isset($onrDB[$key])) { $onrNewConnectData[$key] = false; }
		}
		if (!isset($onrNewConnectData['host']) || isset($onrNewConnectData['host']) && onrEmpty($onrNewConnectData['host'])) { $errorSubmitForm['host'] = true; }
		if (!isset($onrNewConnectData['database']) || isset($onrNewConnectData['database']) && onrEmpty($onrNewConnectData['database'])) { $errorSubmitForm['database'] = true; }
		if (!isset($onrNewConnectData['user']) || isset($onrNewConnectData['user']) && onrEmpty($onrNewConnectData['user'])) { $errorSubmitForm['user'] = true; }
		if (!isset($onrNewConnectData['password']) || isset($onrNewConnectData['password']) && onrEmpty($onrNewConnectData['password'])) { $errorSubmitForm['password'] = true; }
		if (!isset($onrNewConnectData['prefix']) || isset($onrNewConnectData['prefix']) && onrEmpty($onrNewConnectData['prefix'])) { $errorSubmitForm['prefix'] = true; }
		if (onrEmpty($errorSubmitForm)) {
			// save config
			$onrNewConnectData['client'] = onrClient();
			if (onrCreateFile($onrDB['file'], $onrNewConnectData, true) && isset($onrDB['firstData']) && is_array($onrDB['firstData']) && !onrEmpty($onrDB['firstData'])) {
				//ag_log($onrDB['firstData']);
				$onrDB['host'] = $onrNewConnectData['host'];
				if (strpos($onrNewConnectData['host'], ':') > 0) {
					$a = onrToArray($onrNewConnectData['host'], ':');
					if (isset($a[0]) && !empty($a[0])) { $onrDB['host'] = $a[0]; }
					if (isset($a[1]) && !empty($a[1]) && (int)$a[1] > 0) { 
						$onrDB['port'] = (int)$a[1];
					}
				}
				$onrDB['database'] = $onrNewConnectData['database'];
				$onrDB['user'] = $onrNewConnectData['user'];
				$onrDB['password'] = $onrNewConnectData['password'];
				$onrDB['prefix'] = $onrNewConnectData['prefix'];
				if (!isset($onrDB['port'])) { $onrDB['port'] = ONR_MYSQL_PORT; }
				$onrParams['link'] = null;
				try {
					mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
					$onrParams['link'] = new mysqli($onrDB['host'], $onrDB['user'], $onrDB['password'], $onrDB['database'], $onrDB['port']);
					$onrParams['link']->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
				} catch (Exception $e) {
					//ag_log($e->getMessage());
					$onrParams['link'] = null;
				}
				if (mysqli_connect_errno()) {
					header("Location: " . myHomeUrl() . "?install=" . $onrNowTime . '&fail', true, 302);
					die();
				}
				$onrParams['original'] = true;
				if ($onrParams['link'] && is_object($onrParams['link']) && $onrParams['link']->ping()) { //ag_log('PING!');
					onrCharset($onrDB, $onrParams);
					$onrParams['user'] = array();
					$onrParams['user']['active'] = 1;
					$onrParams['user']['admin'] = 1;
					$onrParams['user']['id'] = 'system';
					$onrInstallCreateTables = onrCreateFirstTables($onrParams, $onrDB);
					$onrParams['link']->close();
					$onrParams['link'] = null;
					//ag_log(array('create' => $onrInstallCreateTables));
					if (!empty($onrInstallCreateTables)) {
						header("Location: " . myHomeUrl() . "?install=" . $onrNowTime . '&done=1', true, 302);
						die();
					} else {
						$attempt = 1;
						if (isset($_GET['attempt']) && (int)$_GET['attempt'] > 0) {
							if ((int)$_GET['attempt'] >= 3) {
								header("Location: " . myHomeUrl() . "?install=" . $onrNowTime . '&fail', true, 302);
								die();
							}
							$attempt = (int)$_GET['attempt'] + 1; 
						}
						header("Location: " . myHomeUrl() . "?install=" . $onrNowTime . '&attempt=' . $attempt, true, 302);
						//header("Location: " . myHomeUrl() . "?install=" . $onrNowTime . '&fail', true, 302);
						die();
					}
				} else {
					header("Location: " . myHomeUrl() . "?install=" . $onrNowTime . '&fail', true, 302);
					die();
				}
			} else {
				$installError = onrTranslate('System failure', '', $myLang);
			}
		}
	}
} // $checkTable is empty

if (!isset($onrConfig)) { $onrConfig = array(); }
if (!isset($onrConfig['product'])) { $onrConfig['product'] = 'ONRIV'; }
if (!isset($onrConfig['version'])) { $onrConfig['version'] = '1.0.0'; }

$onrTimeCreateDBFile = 0;
$onrCreateDBToday = false;
$onrTestCreateDBData = null;
if (isset($onrDB['file']) && file_exists($onrDB['file'])) {
	$onrTestCreateDBData = onrGetContent($onrDB['file'], true);
	$onrTimeCreateDBFile = filectime($onrDB['file']);
	$fileTime = $onrTimeCreateDBFile;
	if ($onrNowTime < strtotime("+3 hours", $onrTimeCreateDBFile)) { $onrCreateDBToday = true; }
	if (empty($checkTable)) {
		if ($onrNowTime > strtotime("+15 seconds", $onrTimeCreateDBFile)) {
			unlink($onrDB['file']);
			header("Location: " . myHomeUrl() . "?return=" . $onrNowTime, true, 302);
			die();
		}
	}
}

$onrFirstLoginData = null;
if (!empty($checkTable)) {
	if (isset($onrDB['firstData']) && is_array($onrDB['firstData']) && !onrEmpty($onrDB['firstData'])) {
		$tableName = false;
		if (isset($onrParams['tables']) && is_array($onrParams['tables'])) {
			foreach($onrParams['tables'] as $name => $conf) {
				if (!empty($name) && !empty($conf) && is_array($conf) && isset($conf['config']) && is_array($conf['config']) && isset($conf['config']['authorization']) && !empty($conf['config']['authorization'])) {
					$tableName = $name;
					break;
				}
			}
		}
		if ($tableName && isset($onrDB['prefix']) && onrIsString($onrDB['prefix'])) {
			$tableName = str_replace($onrDB['prefix'], '', $tableName);
		}
		if ($tableName && isset($onrDB['firstData'][$tableName]) && is_array($onrDB['firstData'][$tableName]) && isset($onrDB['firstData'][$tableName][0]) && is_array($onrDB['firstData'][$tableName][0])) {
			if (isset($onrDB['firstData'][$tableName][0]['login']) && onrIsString($onrDB['firstData'][$tableName][0]['login']) && !empty($onrDB['firstData'][$tableName][0]['login']) && isset($onrDB['firstData'][$tableName][0]['password']) && onrIsString($onrDB['firstData'][$tableName][0]['password']) && !empty($onrDB['firstData'][$tableName][0]['password'])) {
				$onrFirstLoginData = array();
				$onrFirstLoginData['login'] = $onrDB['firstData'][$tableName][0]['login'];
				$onrFirstLoginData['password'] = $onrDB['firstData'][$tableName][0]['password'];
			}
		}
	}
}

$log_temp_file = 'log.txt';
if (file_exists($log_temp_file)) { unlink($log_temp_file); }
if (file_exists('..' . ONR_DIRECTORY_SEPARATOR . $log_temp_file)) { unlink('..' . ONR_DIRECTORY_SEPARATOR . $log_temp_file); }
?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $languageCode; ?>" lang="<?php echo $languageCode; ?>">
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="robots" content="noindex, nofollow" />
		
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/reset.css" />
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/fontello.css" />
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/animation.css" />
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/jquery-ui.css" />
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/style.css" />
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/form.css" />
		<link rel="stylesheet" href="<?php echo $sysDir; ?>css/install.css?v=<?php echo $onrInstallerVersion; ?>" />
		
		<noscript>
			<style>#wait{display:none!important}</style>
		</noscript>
		
		<title><?php echo onrTranslate('Install', '', $myLang); ?> <?php echo $onrConfig['product']; ?> <?php echo $onrConfig['version']; ?></title>
	</head>
	<body>
		<?php if (empty($checkTable)) { ?>
		
		<header>
			<div class="line">
				<div class="inner">
					
						<div class="table">
							<div class="row">
								<div class="cell logo"><img src="<?php echo $sysDir; ?>img/logo/svg/logo.svg" width="72" height="46" alt="ONRIV" class="logo"></div>
								<div class="cell">
									<h1><?php echo $onrConfig['product']; ?> <?php echo $onrConfig['version']; ?></h1>
									<h2><?php echo onrTranslate('Install', '', $myLang); ?></h2>
								</div>
							</div>
						</div>
					
				</div>
			</div>
		</header>
		
		<?php if (!empty($installError)) { // error mysql version ?>
		
			<div class="line">
				<div class="inner">
					<h3><?php echo $installError; ?></h3>
				</div>
			</div>
		
		<?php } else { ?>
		
		<div class="line">
			<div class="inner">
				
				<div class="left">
					<h3><?php echo onrTranslate('Database connection parameters', '', $myLang); ?>:</h3>
					<?php if (!empty($onrTestCreateDBData)) { ?>
					<div class="message error">
						<p><?php echo onrTranslate('Connection failed according to the specified parameters. Please check the correctness of the entered data', '', $myLang); ?>.</p>
					</div>
					<?php } ?>
					<form id="dbinstall" method="post" class="form">
						
						<div class="field" title="<?php echo onrTranslate('Required', '', $myLang); ?>">
							<span class="field-title"><?php echo onrTranslate('Host', '', $myLang); ?>:<span class="required-mark"><i class="icon-asterisk"></i></span></span>
							<label><input type="text" name="host" value="<?php echo $tempPostHost; ?>" class="input<?php if (isset($errorSubmitForm['host'])) { echo ' error'; } ?>"></label>
						</div>
						
						<div class="field" title="<?php echo onrTranslate('Required', '', $myLang); ?>">
							<span class="field-title"><?php echo onrTranslate('Database name', '', $myLang); ?>:<span class="required-mark"><i class="icon-asterisk"></i></span></span>
							<label><input type="text" name="database" value="<?php echo $tempPostDatabase; ?>" class="input<?php if (isset($errorSubmitForm['database'])) { echo ' error'; } ?>"></label>
						</div>
						
						<div class="field" title="<?php echo onrTranslate('Required', '', $myLang); ?>">
							<span class="field-title"><?php echo onrTranslate('User name', '', $myLang); ?>:<span class="required-mark"><i class="icon-asterisk"></i></span></span>
							<label><input type="text" name="user" value="<?php echo $tempPostUser; ?>" class="input<?php if (isset($errorSubmitForm['user'])) { echo ' error'; } ?>"></label>
						</div>
						
						<div class="field" title="<?php echo onrTranslate('Required', '', $myLang); ?>">
							<span class="field-title"><?php echo onrTranslate('Password', '', $myLang); ?>:<span class="required-mark"><i class="icon-asterisk"></i></span></span>
							<label><input type="password" name="password" value="<?php echo $tempPostPassword; ?>" class="input<?php if (isset($errorSubmitForm['password'])) { echo ' error'; } ?>" autocomplete="off"><span class="input-tools"><span class="input-tools-btn" tabindex="-1" onclick="showPassword(this, event)"><i class="icon-eye"></i></span></span></label>
						</div>
						
						<div class="field" title="<?php echo onrTranslate('Required', '', $myLang); ?>">
							<span class="field-title"><?php echo onrTranslate('Tables prefix', '', $myLang); ?>:<span class="required-mark"><i class="icon-asterisk"></i></span></span>
							<label><input type="text" name="prefix" value="<?php echo $tempPostPrefix; ?>" class="input<?php if (isset($errorSubmitForm['prefix'])) { echo ' error'; } ?>" readonly="readonly"><span class="input-tools"><span class="input-tools-btn" tabindex="-1" onclick="readInput(this, event)" title="<?php echo onrTranslate('Edit', '', $myLang); ?>"><i class="icon-pencil"></i></span></span></label>
						</div>
						
						<div class="field buttons">
							<button class="button blue"><i class="icon-ok"></i><span><?php echo onrTranslate('Apply', '', $myLang); ?></span></button>
							<div class="clear"></div>
						</div>
						
					</form>
				</div>
				
				<div class="right side">
						
					<div class="part">
						<div class="title"><h4><i class="icon-info-3"></i><span><?php echo onrTranslate('Tip', '', $myLang); ?></span></h4></div>
						<div class="text">
							<p><?php echo onrTranslate('Create a new database in the hosting control panel and specify the connection parameters to it', '', $myLang); ?>.</p>
							<p>&#160;</p>
							<p><?php echo onrTranslate('To get information on how to create a database and find out the connection parameters, you can contact the technical support of your hosting', '', $myLang); ?>.</p>
						</div>
					</div>

				</div>
				
				<div class="clear"></div>
				
			</div>
		</div>
		
		<div id="wait" class="wait" style="display: none;">
			<div>
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin: auto; background: transparent; display: block; shape-rendering: auto;" width="90" height="90" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"><circle cx="50" cy="50" r="32" stroke-width="8" stroke="#77809c" stroke-dasharray="50.26548245743669 50.26548245743669" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;360 50 50"></animateTransform></circle><circle cx="50" cy="50" r="23" stroke-width="8" stroke="#949cb3" stroke-dasharray="36.12831551628262 36.12831551628262" stroke-dashoffset="36.12831551628262" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;-360 50 50"></animateTransform></circle></svg>	
			</div>
		</div>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.min.js"></script>
		<script>
			function showPassword(e, event) {
				var i = $(e).parents("label").eq(0).find("input").eq(0);
				if (i.attr("type") == "password") { 
					i.attr("type", "text");
					$(e).addClass("current");
				} else {
					i.attr("type", "password");
					$(e).removeClass("current");
				}
				return false;
			}
			function readInput(e, event) {
				var i = $(e).parents("label").eq(0).find("input").eq(0);
				if (i.attr("readonly")) { 
					i.removeAttr("readonly");
					$(e).addClass("current");
				} else {
					i.attr("readonly", "readonly");
					$(e).removeClass("current");
				}
				return false;
			}
			$("#dbinstall").on("submit", function(event) {
				if ($(this).attr("data-submit")) {
					$(this).removeAttr("data-submit");
				} else {
					if (event.preventDefault) { 
						event.preventDefault(); 
					} else { 
						event.returnValue = false;
					}
					$("#wait").show();
					$(this).attr("data-submit", 1);
					setTimeout(function() { $("#dbinstall").submit(); });
				}
			});
		</script>
		
		<?php } // no error mysql version ?>
		
		<?php } else { // Installation completed -> ?>
		
		<header>
			
			<div class="line">
				<div class="inner">
					
						<div class="table">
							<div class="row">
								<div class="cell logo"><img src="<?php echo $sysDir; ?>img/logo/svg/logo.svg" width="72" height="46" alt="ONRIV" class="logo"></div>
								<div class="cell">
									<h1><?php echo $onrConfig['product']; ?> <?php echo $onrConfig['version']; ?></h1>
									<h2><?php echo onrTranslate('Install', '', $myLang); ?></h2>
								</div>
							</div>
						</div>
					
				</div>
			</div>
			
		</header>
		
		<?php if (!empty($installError)) { // error mysql version ?>
		
			<div class="line">
				<div class="inner">
					<h3><?php echo $installError; ?></h3>
				</div>
			</div>
		
		<?php } else { ?>
		
		<div class="line done-message">
			<div class="inner">
				<h3 class="install-done-title"><span><?php echo onrTranslate('Installation completed', '', $myLang); ?></span></h3>
				<div class="install-done-icon"><i class="icon-ok"></i></div>
				<div class="text">
				<?php if ($onrCreateDBToday) { ?>
				<?php if ($onrFirstLoginData) { ?>
				<p><?php echo onrTranslate('When you first log in, use', '', $myLang); ?>:</p>
				<ul class="first-login-data">
					<li><?php echo onrTranslate('login', '', $myLang); ?>: <span><?php echo $onrFirstLoginData['login']; ?></span></li>
					<li><?php echo onrTranslate('password', '', $myLang); ?>: <span><?php echo $onrFirstLoginData['password']; ?></span></li>
				</ul>
				<p><?php echo onrTranslate('Be sure to change this username and password, we recommend that you do it immediately', '', $myLang); ?>.</p>
				<?php } // first login data ?>
				<?php if (isset($onrConfig['admin']) && is_string($onrConfig['admin'])) { ?>
				<p>&#160;</p>
				<div class="adm-link"><a href="../<?php echo $onrConfig['admin']; ?>/" class="button green"><i class="icon-right-1"></i><span><?php echo onrTranslate('ONRIV Control panel', '', $myLang); ?></span></a></div>
				<?php } // config admin dir ?>
				<?php } // install today ?>
				</div>
			</div>
		</div>
		
		<?php } // no error mysql version ?>
		
		<?php } ?>
		
	</body>
</html>