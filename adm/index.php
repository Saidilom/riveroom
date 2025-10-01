<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)
//die('<h1>Error 404 Not found</h1>');
if (session_id() == '') { session_start(); }

//ini_set('error_reporting', E_ALL);
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

ini_set('error_reporting', 0);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

//mb_internal_encoding('UTF-8');
//mb_http_output('UTF-8');
//mb_http_input('UTF-8');
//mb_language('uni');
//mb_regex_encoding('UTF-8');
//date_default_timezone_set("UTC");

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

if (!isset($_GET[onrGetQueryName('rest', $onrQueryNames)])) {
	$onrInstallRedirect = '..' . ONR_DIRECTORY_SEPARATOR . 'install' . ONR_DIRECTORY_SEPARATOR . 'index.php';
	if (!onrCheckConnectionDB($onrDB) && file_exists($onrInstallRedirect)) { 
		header("Location: " . $onrInstallRedirect, true, 302);  
	}
}

$onrTimeZone = 'UTC';
if (isset($onrConfig['timezone']) && !empty($onrConfig['timezone']) && is_string($onrConfig['timezone'])) { $onrTimeZone = $onrConfig['timezone']; }
onrSetTimeZone($onrTimeZone);
date_default_timezone_set($onrTimeZone);

include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'modules.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'data.php');

/* auth after modules */
if (!isset($onrAuthorization)) { $onrAuthorization = array(); }
$onrAuth = false;
if (isset($onrAuthorization['result']) && !onrEmpty($onrAuthorization['result'])) {
	$onrAuth = true;
}  
if (!empty($onrAuthorization) && isset($onrAuthorization['error'])) { 
	$onrAuth = false; 
}

$onrImgName = onrGetQueryName('img', $onrQueryNames);

if (empty($onrAuth)) { 
	include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'imgc.php');
} else {
	if (isset($_SESSION['count_captcha'])) { unset($_SESSION['count_captcha']); }
}

$onrJSvars = array();
$languageCode = 'en';
$onrJSvars['url'] = onrUrl();
$onrJSvars['sys'] = ONR_SYS_DIR;
$onrJSvars['config'] = array();

$onrJSvars['languageNames'] = array();
if (isset($onrParams['languageNames'])) { $onrJSvars['languageNames'] = $onrParams['languageNames']; } //$onrLanguageNames;

if (isset($onrConfig)) { 
	$onrJSvars['config'] = $onrConfig; 
	if (isset($onrConfig['language'])) { $languageCode = $onrConfig['language']; } //ag_log($languageCode);
}
$onrJSvars['translate'] = onrLanguage($languageCode, '', $onrParams);
if (isset($onrMenuGroup) && is_array($onrMenuGroup)) { $onrJSvars['groupMenu'] = onrMultisort($onrMenuGroup); }

if (isset($onrQueryNames)) { $onrJSvars['queryNames'] = $onrQueryNames; }
if (isset($onrParams['countItem']) && is_array($onrParams['countItem']) && !onrEmpty($onrParams['countItem'])) { $onrJSvars['countItem'] = $onrParams['countItem']; }
if (isset($onrParams['onlineUpdate'])) { $onrJSvars['onlineUpdate'] = $onrParams['onlineUpdate']; }
$onrJSvars['config']['catalogs'] = array();
if (isset($onrParams['catalogs']) && $onrAuth) { $onrJSvars['config']['catalogs'] = $onrParams['catalogs']; }
$onrJSvars['tables'] = array();
if (isset($onrDB) && isset($onrDB['prefix']) && $onrAuth) { 
	$onrJSvars['prefix'] = $onrDB['prefix'];
	if (isset($onrTables)) { $onrJSvars['tables'] = onrAddPrefix($onrTables, $onrDB); } 
}

if (isset($onrParams['time'])) { $onrJSvars['config']['time'] = $onrParams['time']; }
/*
$onrJSvars['config']['time'] = array();
$onrJSvars['config']['time']['day'] = (int)date('d');
$onrJSvars['config']['time']['month'] = (int)date('m') - 1;
$onrJSvars['config']['time']['year'] = (int)date('Y');
$onrJSvars['config']['time']['hours'] = (int)date('H');
$onrJSvars['config']['time']['minutes'] = (int)date('i');
$onrJSvars['config']['time']['seconds'] = (int)date('s');
*/
$onrJSvars['displayUpdate'] = false;
$onrMainConfig = json_encode($onrJSvars, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); // JSON_PRETTY_PRINT

$onrTitle = '';
$onrDescription = '';
if (isset($onrConfig['title'])) { $onrTitle = onrTranslate($onrConfig['title']); }
if (isset($onrConfig['description'])) { $onrDescription = onrTranslate($onrConfig['description']); }
if (isset($onrConfig['version'])) { $onrDescription = $onrDescription . ' ' .$onrConfig['version']; }



$onrQueryNamesArr = array();
if (isset($onrQueryNames) && is_array($onrQueryNames)) { $onrQueryNamesArr = $onrQueryNames; }
$onrLoginName = onrGetQueryName('login', $onrQueryNamesArr);
$onrPasswordName = onrGetQueryName('password', $onrQueryNamesArr);
$onrLogoutName = onrGetQueryName('logout', $onrQueryNamesArr);
$onrEmailName = onrGetQueryName('email', $onrQueryNamesArr);
$onrCaptchaName = onrGetQueryName('captcha', $onrQueryNamesArr);
$onrRememberMeName = onrGetQueryName('rememberme', $onrQueryNamesArr);

$onrPostLogin = '';
$onrPostPassword = '';
$onrPostEmail = '';

if (isset($_POST[$onrLoginName]) && !empty($_POST[$onrLoginName]) && onrIsString($_POST[$onrLoginName])) { $onrPostLogin = $_POST[$onrLoginName]; }
if (isset($_POST[$onrPasswordName]) && !empty($_POST[$onrPasswordName]) && onrIsString($_POST[$onrPasswordName])) { $onrPostPassword = $_POST[$onrPasswordName]; }
if (isset($_POST[$onrEmailName]) && !empty($_POST[$onrEmailName]) && onrIsString($_POST[$onrEmailName])) { $onrPostEmail = $_POST[$onrEmailName]; }

if (isset($_GET[onrGetQueryName('auth', $onrQueryNamesArr)]) && $_GET[onrGetQueryName('auth', $onrQueryNamesArr)] == onrGetQueryName('done', $onrQueryNamesArr)) {
	$p = array('delete' => array(onrGetQueryName('auth', $onrQueryNamesArr)));
	$url = onrUrl($p);
	header("Location: " . $url['home']); die; 
}
//onrPR(onrGetLanguages($onrParams));

//modules
$onrModuleJsFiles = '';
$onrModuleCssFiles = '';
if (isset($onrParams['catalogs']) && isset($onrParams['catalogs']['modules']) && onrIsString($onrParams['catalogs']['modules']) && isset($onrParams[$onrParams['catalogs']['modules']]) && is_array($onrParams[$onrParams['catalogs']['modules']])) {
	foreach($onrParams[$onrParams['catalogs']['modules']] as $onrNameModule => $onrFilesModule) {
		if (!empty($onrFilesModule) && is_array($onrFilesModule)) {
			if (isset($onrFilesModule['js']) && is_array($onrFilesModule['js'])) {
				foreach($onrFilesModule['js'] as $numJsFile => $paramJsFile) {
					if (isset($paramJsFile['path']) && is_string($paramJsFile['path']) && !onrEmpty($paramJsFile['path'])) {
						$lastModeJs = '';
						if (isset($paramJsFile['lastmod']) && onrIsString($paramJsFile['lastmod'])) { $lastModeJs = '?' . $paramJsFile['lastmod']; }
						$onrModuleJsFiles .= '<script src="' . $paramJsFile['path'] . $lastModeJs . '"></script>';
					}
				}
			}
			if (isset($onrFilesModule['css']) && is_array($onrFilesModule['css'])) {
				foreach($onrFilesModule['css'] as $numCssFile => $paramCssFile) {
					if (isset($paramCssFile['path']) && is_string($paramCssFile['path']) && !onrEmpty($paramCssFile['path'])) {
						$lastModeCss = '';
						if (isset($paramCssFile['lastmod']) && onrIsString($paramCssFile['lastmod'])) { $lastModeCss = '?' . $paramCssFile['lastmod']; }
						$onrModuleCssFiles .= '<link rel="stylesheet" href="' . $paramCssFile['path'] . $lastModeCss . '">';
					}
				}
			}
		}
	}
}

if (!isset($onrThisUser)) { $onrThisUser = $onrAuthorization['result']; }
$onrThisUserId = '';
$onrThisUserName = '';
$onrUserTable = '';
$onrAllAuthTables = onrAuthTables($onrParams);
$onrThisUserPhoto = ONR_SYS_DIR . '/img/svg/gray/user.svg';

if (isset($onrAllAuthTables[0]) && !empty($onrAllAuthTables[0]) && onrIsString($onrAllAuthTables[0])) { $onrUserTable = $onrAllAuthTables[0]; }
if (isset($onrThisUser['id']) && onrIsString($onrThisUser['id'])) { $onrThisUserId = $onrThisUser['id']; }
if (isset($onrThisUser['name'])) { $onrThisUserName = onrTranslateData($onrThisUser['name'], $languageCode); }

if (isset($onrParams['user']['photo']) && !empty($onrParams['user']['photo'])) { $onrThisUserPhoto = $onrParams['user']['photo']; }

//$onrDistVersion = '?' . time();
$onrDistVersion = '?ver=0.1.1';
header('Content-Type: text/html; charset=utf-8');
header('X-UA-Compatible: IE=edge');
?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $languageCode; ?>" lang="<?php echo $languageCode; ?>">
	<head>
		<script>var onrStartTime=(new Date).getTime();</script>
		<title><?php echo $onrTitle; ?></title>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	
		<meta name="format-detection" content="telephone=no">
		<meta name="msapplication-tap-highlight" content="no">
	
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="title" content="<?php echo $onrTitle; ?>">
		<meta name="description" content="<?php echo $onrDescription; ?>">
		<meta property="og:title" content="<?php echo $onrTitle; ?>">
		<meta property="og:description" content="<?php echo $onrDescription; ?>">
		<meta property="og:type" content="website">
		<style>body{margin:0;padding:0;width:100%;height:100%;max-width:100%;max-height:100%;overflow:hidden;position:relative;background:#F0F2F8}
		[class^="icon-"]:before,[class*=" icon-"]:before{content:"\2742";font-style:normal;font-weight:normal; font-family:Arial,Tahoma,Verdana,Helvetica;text-align:center;display:inline-block;width:auto;min-width:1em;margin:0 auto}
		</style>
		
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/jquery-ui.css">
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/js/datetimepicker/jquery-ui-timepicker-addon.min.css">
		<link rel="stylesheet" href="css/ui-custom.css<?php echo $onrDistVersion; ?>">
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/js/codemirror/lib/codemirror.css">
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/dialog/dialog.css">
		
		<noscript>
			<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/reset.css">
			<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/fontello.css">
			<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/animation.css">
			<link rel="stylesheet" href="css/common.css<?php echo $onrDistVersion; ?>">
			<link rel="stylesheet" href="css/form.css<?php echo $onrDistVersion; ?>">
		</noscript>
		
		<?php echo $onrModuleCssFiles; ?>
		
		<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
		<link rel="icon" href="favicon.ico" type="image/x-icon">
		<link rel="image_src" href="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png">
		<link rel="icon" href="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" type="image/png">
		<link rel="apple-touch-icon" href="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" type="image/png">
		<meta name="msapplication-TileImage" content="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png">
		<meta name="msapplication-square300x300logo" content="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png">
		<meta property="og:image" content="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png">
		<meta name="theme-color" content="#3c9dd0">
		<?php if (!isset($_GET[onrGetQueryName('noscript', $onrQueryNamesArr)])) { ?>
		<noscript><meta http-equiv="refresh" content="0; url=?<?php echo onrGetQueryName('noscript', $onrQueryNamesArr); ?>"></noscript>
		<?php } ?>
		<!-- focus for iphone --><script>document.addEventListener("click",function(event){if(event.target.matches("button")){event.target.focus();}});</script>
		<meta name="robots" content="noindex, nofollow">
		
		<link rel="preload" href="<?php echo ONR_SYS_DIR; ?>/fonts/YandexSansText-Regular/YandexSansText-Regular.woff" as="font" type="font/woff" crossorigin="anonymous">
		<link rel="preload" href="fonts/fontello/fontello.woff" as="font" type="font/woff" crossorigin="anonymous">
	</head>
	
	<body class="onr-tag-body">
		
	<?php if (isset($_GET[onrGetQueryName('noscript', $onrQueryNamesArr)])) { ?>
		<div class="onr-window-body">
			<div class="onr-line onr-content">
				<div class="onr-line-inner">
					<div class="onr-fatal-error">
						<div class="onr-div-inner">
							<p><?php echo onrTranslate('In your browser JavaScript is disabled. The functionality of the web page is unavailable.'); ?></p>
							<a href="<?php echo $onrJSvars['url']['home']; ?>" class="onr-button onr-orange"><i class="icon-spin3"></i><span><?php echo onrTranslate('Refresh page'); ?></span></a>
							<p class="onr-clear"></p>
						</div>
					</div>
				</div>
			</div>
		</div>
			
	</body>
	<?php die; } ?>
			
		<div class="onr-body" id="onr_load_document">
		
			<script>document.getElementById("onr_load_document").style.opacity = 0;</script>
		
			<?php if ($onrAuth === true) { ?>
			
			<div class="onr-window-body">
			
				<div class="onr-line onr-white-background onr-header">
					<div class="onr-line-inner">
						
						<div class="onr-logo-title">
							<img src="<?php echo ONR_SYS_DIR; ?>/img/logo/svg/logo.svg" alt="<?php echo $onrTitle; ?>" class="onr-logo"><h4><?php echo $onrTitle; ?></h4>
						</div>
						
						<div class="onr-my-profile">
							<span class="onr-view-list" tabindex="-1">
								<i class="onr-profile-icon icon-user-1"></i><span class="onr-profile-title"><?php echo onrTranslate('My profile'); ?></span>
							</span>
							<div class="onr-hidden-list">
								<ul>
								<li class="onr-user-name" tabindex="-1" data-table="<?php echo $onrUserTable; ?>" data-id="<?php echo $onrThisUserId; ?>" data-title="<?php echo $onrThisUserName; ?>" onclick="onrGetItem(this, event, false)"><span><?php echo $onrThisUserName; ?></span></li>
								<li class="onr-user-photo" tabindex="-1" data-table="<?php echo $onrUserTable; ?>" data-id="<?php echo $onrThisUserId; ?>" data-title="<?php echo $onrThisUserName; ?>" data-tab="photo" onclick="onrGetItem(this, event, false)"><div><img src="<?php echo $onrThisUserPhoto; ?>" alt="<?php echo $onrThisUserName; ?>"></div></li>
								
								<li class="onr-logout"><a href="?<?php echo $onrLogoutName; ?>"><i class="icon-logout"></i><span><?php echo onrTranslate('Logout'); ?></span></a></li>
								</ul>
							</div>
						</div>
						<div class="onr-clear"></div>
						
					</div>
				</div>
			
				<div class="onr-line onr-content onr-main">
				
					<div class="onr-top-content">
						<div class="onr-line onr-line-inner">
							
							<div class="onr-fast-open">
								<label>
									<input id="onr_fast_start" type="text" value="" onkeyup="onrFastStart(this,event)" placeholder="<?php echo onrTranslate('Fast start'); ?>">
									<span tabindex="-1" onclick="onrFastStart(this,event)"><i class="icon-play-circled2"></i></span>
								</label>
							</div>
							
							<div class="onr-who-online">
								<div class="onr-inner">
									<div class="onr-view-list" tabindex="-1">
										<i class="icon-group"></i>
										<span><?php echo onrTranslate('Users online'); ?></span>
									</div>
									<div class="onr-hidden-list"><ul><li>...</li></ul></div>
								</div>
							</div>
							
						</div>
					</div>

					<div class="onr-line-inner onr-menu-inner">
					
						<div class="onr-content-modules"></div>
						
						<div class="onr-right-content">
							<div id="onr_clock" class="onr-clock"><span id="onr_time"></span></div>
							<div class="onr-right-menu"></div>
						</div>
						
						<div class="onr-main-menu"></div>
						<div class="onr-clear"></div>
					</div>
					
					<div class="onr-line onr-under">
						<div class="onr-menu-line">
							<div class="onr-line-inner">
								<div class="onr-under-menu"></div>
							</div>
						</div>
						<div class="onr-footer-line">
							<div class="onr-line-inner">
								<div class="onr-copyright"><span><?php echo $onrTitle; ?> &copy; <?php echo date('Y'); ?></span></div>
							</div>
						</div>
					</div>
					
				</div>
			
			</div>
			
			<?php } else { ?>
			
			<div class="onr-window-body">
			
				<div class="onr-line onr-white-background onr-header">
					<div class="onr-line-inner">
						<div class="onr-logo-title">
							<img src="<?php echo ONR_SYS_DIR; ?>/img/logo/svg/logo.svg" alt="<?php echo $onrTitle; ?>" class="onr-logo"><h2><?php echo onrTranslate('Authorization'); ?></h2>
						</div>
					</div>
				</div>
				
				<div class="onr-line onr-content">
					<div class="onr-line-inner">
						<form method="post" id="onr_authorization" onsubmit="onrAuth(this, event)">
							<div class="onr-authorization-form onr-form">
						
								<div class="onr-field onr-login">
									<div class="onr-field-title"><span><?php echo onrTranslate('Login'); ?>:</span></div>
									<label class="onr-label" data-name=""><input type="text" name="<?php echo $onrLoginName; ?>" value="<?php echo $onrPostLogin; ?>" placeholder="<?php echo onrTranslate('Login'); ?>:" class="onr-input onr-input-login"><span class="onr-field-icon"><i class="icon-user-1"></i></span></label>
								</div>
								
								<div class="onr-field onr-password">
									<div class="onr-field-title"><span><?php echo onrTranslate('Password'); ?>:</span></div>
									<label class="onr-label" data-name=""><input type="password" name="<?php echo $onrPasswordName; ?>" value="<?php echo $onrPostPassword; ?>" placeholder="<?php echo onrTranslate('Password'); ?>:" autocomplete="off" class="onr-input onr-input-password"><span class="onr-field-icon"><i class="icon-key"></i></span></label>
								</div>
								
								<div class="onr-button-area onr-login-buttons">
									<button type="submit" class="onr-button onr-submit onr-main-btn"><i class="icon-right-1"></i><span><?php echo onrTranslate('Enter'); ?></span></button>
									<button class="onr-button onr-light onr-remember" title="<?php echo onrTranslate('I don`t remember how to log in'); ?>" onclick="onrRememberForm(this,event)"><i class="icon-frown"></i></button>
									<div class="onr-clear"></div>
								</div>
								
								<!-- Remember Form -->
								
								<div class="onr-field onr-email" style="display:none">
									<div class="onr-field-title"><span><?php echo onrTranslate('Email'); ?>:</span></div>
									<label class="onr-label"><input type="text" name="<?php echo $onrEmailName; ?>" value="<?php echo $onrPostEmail; ?>" placeholder="<?php echo onrTranslate('Email'); ?>:" class="onr-input onr-input-email"><span class="onr-field-icon"><i class="icon-mail-1"></i></span></label>
								</div>
								
								<div class="onr-field onr-protect" style="display:none">
									<label class="onr-label"><input type="text" name="<?php echo $onrCaptchaName; ?>" value="" placeholder="<?php echo onrTranslate('Captcha'); ?>:" autocomplete="off" class="onr-input onr-input-protect"><span class="onr-field-icon"><i class="icon-keyboard-1"></i></span></label>
									<div class="captcha"><div class="captcha-img" style="background-image:url('?<?php echo $onrImgName; ?>&id=<?php echo time(); ?>');background-repeat:no-repeat;min-width:150px;min-height:45px;" onclick="this.style.backgroundImage='url(?<?php echo $onrImgName; ?>&id='+Math.round(Math.random()*(99999-10000)+10000)+')'" tabindex="-1" title="<?php echo onrTranslate('Refresh'); ?>"></div><span class="captcha-refresh" tabindex="-1" title="<?php echo onrTranslate('Refresh'); ?>"><i class="icon-cw"></i></span></div>
								</div>
								
								<div class="onr-button-area onr-remember-buttons" style="display:none">
									<button type="submit" class="onr-button onr-main-btn" onclick="onrSendLoginData(this,event)"><i class="icon-ok-2"></i><span><?php echo onrTranslate('Send'); ?></span></button>
									<button class="onr-button onr-light onr-back" title="<?php echo onrTranslate('Back'); ?>" onclick="onrBackToLogin(this,event)"><i class="icon-left-1"></i></button>
									<div class="onr-clear"></div>
								</div>
								
								<div class="onr-clear"></div>
							
							</div>
							
							<div class="onr-form-bottom">
								<div class="onr-inner">
								
									<div class="onr-rememberme">
										<label><span><?php echo onrTranslate('Remember me'); ?>:</span><input type="checkbox" name="<?php echo $onrRememberMeName; ?>" id="rememberme" value="1"><i class="icon onr-icon"></i></label>
									</div>
									
									<div class="onr-clear"></div>
								</div>
							</div>
							
						</form>
						
					</div>
					
					<div class="onr-online-count">
						<span><?php echo onrTranslate('Users online'); ?>:</span>
						<span class="onr-count"><i class="icon-spin3 animate-spin"></i></span>
					</div>
					
				</div>	
			</div>
			<?php } ?>
			
		</div><!-- onr-body -->
		
		<div id="time"></div>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/start.js<?php echo $onrDistVersion; ?>"></script>
		
		<script>
			var onrStartParams = {};
			onrStartParams.css = {};
			onrStartParams.css.dir = "";
			onrStartParams.css.primary = ["<?php echo ONR_SYS_DIR; ?>/css/reset.css","<?php echo ONR_SYS_DIR; ?>/css/fontello.css","<?php echo ONR_SYS_DIR; ?>/css/animation.css","css/common.css","css/form.css"];
			onrStartParams.css.secondary = false;
			onrStartParams.nocache = true;
			/*onrStartParams.log = true;*/
			<?php if (!$onrAuth) { ?>
			documentStart(onrStartParams, function(prm) {
				setTimeout(function() { $("#onr_load_document").addClass("onr-loaded").removeAttr("style"); }, 300);
			}); 
			<?php } ?>
		</script>
		
		<script><?php echo 'var mainConfig = ' . $onrMainConfig . ';'; ?></script>
		<script>var userID = "<?php echo $onrThisUserId; ?>";</script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery-ui.min.js"></script>
		<?php if (file_exists(ONR_SYS_DIR . '/js/datepicker/' . $languageCode . '.js')) { ?>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datepicker/<?php echo $languageCode; ?>.js"></script>
		<?php } ?>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datetimepicker/jquery-ui-timepicker-addon.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datetimepicker/jquery-ui-sliderAccess.min.js"></script>
		<?php if (file_exists(ONR_SYS_DIR . '/js/datetimepicker/i18n/jquery-ui-timepicker-' . $languageCode . '.js')) { ?>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datetimepicker/i18n/jquery-ui-timepicker-<?php echo $languageCode; ?>.js"></script>
		<?php } ?>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.datepicker.extension.range.min.js<?php echo $onrDistVersion; ?>"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.ui.touch-punch.js<?php echo $onrDistVersion; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.touchSwipe.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/gsap.min.js"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/tinymce/tinymce.min.js"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.waitforimages.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.serializejson.min.js"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/functions.js<?php echo $onrDistVersion; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/data.js<?php echo $onrDistVersion; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/dates.js<?php echo $onrDistVersion; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/color.js<?php echo $onrDistVersion; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/hover-light.js<?php echo $onrDistVersion; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/custom-title.js<?php echo $onrDistVersion; ?>"></script>
		
		<?php if ($onrAuth === true) { ?>
	
		<script src="js/list.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/form.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/fields.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/editor.js<?php echo $onrDistVersion; ?>"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/lib/codemirror.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/mode/xml/xml.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/mode/javascript/javascript.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/mode/css/css.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/mode/htmlmixed/htmlmixed.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/mode/clike/clike.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/mode/php/php.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/edit/matchbrackets.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/dialog/dialog.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/search/searchcursor.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/search/search.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/selection/active-line.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/edit/matchtags.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/fold/xml-fold.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/addon/display/panel.js"></script>

		<script src="<?php echo ONR_SYS_DIR; ?>/js/codemirror/buttons.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/code.js<?php echo $onrDistVersion; ?>"></script>
		
		<script src="js/windows.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/dialog.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/animate.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/filter.js<?php echo $onrDistVersion; ?>"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/moment.min.js"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.drawrpalette.js<?php echo $onrDistVersion; ?>"></script>
		
		<?php echo $onrModuleJsFiles; ?>
		
		<?php } else { ?>
		
		<script src="js/auth.js<?php echo $onrDistVersion; ?>"></script>
		<script src="js/dialog.js<?php echo $onrDistVersion; ?>"></script>
		
		<?php } ?>
		
	</body>
</html>