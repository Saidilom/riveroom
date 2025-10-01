<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)
$onrRequiredVersionPHP = '5.6.0';

if (version_compare(PHP_VERSION, $onrRequiredVersionPHP) < 0) {
	header('Content-Type: text/html; charset=utf-8');
	header('X-UA-Compatible: IE=edge,chrome=1');
	$sysDir = './';
	if (function_exists('onrSysDir')) { $sysDir = onrSysDir(); }
	if (isset($_GET['info'])) { phpinfo(); die(); }
	
	$onrPHPErrorPageTranslate = array(
		'ru' => array(
			'title' => 'Ошибка версии PHP - ONRIV Platform',
			'description' => '',
			'header' => 'Ошибка версии PHP - <span>ON</span>RIV Platform',
			'subheader' => 'Текущая версия PHP <span class="orange">' . phpversion() . '</span>, не подходит для работы ONRIV Platform',
			'text' => '<h4>Порядок устранения недостатка:</h4>
						<p>Войдите в панель управления хостингом, найдите раздел &laquo;<strong>PHP версия</strong>&raquo; и выберете версию не ниже <span class="orange"><strong>' . $onrRequiredVersionPHP. '</strong></span>. Или обратитесь в техническую поддержку вашего хостинга.</p>'
		),
		'en' => array(
			'title' => 'PHP version error - ONRIV Platform',
			'description' => '',
			'header' => 'PHP version error - <span>ON</span>RIV Platform',
			'subheader' => 'The current version of PHP is <span class="orange">' . phpversion() . '</span>, not suitable for ONRIV Platform',
			'text' => '<h4>Troubleshooting procedure:</h4>
						<p>Log in to the control panel on your hosting, find the section &laquo;<strong>PHP version</strong>&raquo; and select the version at least <span class="orange"><strong>' . $onrRequiredVersionPHP. '</strong></span>. Or contact the technical support of your hosting.</p>'
		)
	);
	
	$onrUserLanguage = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
	$onrDefaultPageLanguage = 'en';
	if (!array_key_exists($onrUserLanguage, $onrPHPErrorPageTranslate)) {
		if (isset($onrPHPErrorPageTranslate['ru'])) {
			$alt_ru_language = array('by','am','kz','az','md','uz','tj','kg','tm','ge','ua');
			if (in_array($onrUserLanguage, $alt_ru_language)) { 
				$onrUserLanguage = 'ru'; 
			} else { 
				$onrUserLanguage = $onrDefaultPageLanguage; 
			}
		}
	}

	if (isset($onrAPI)) { 
		header('Access-Control-Allow-Origin: *');
		header('X-XSS-Protection: 1');
		header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
		header("Pragma: no-cache"); // HTTP/1.0
		header("Content-Type: application/json;charset=utf-8");
		die('{"error":"Need PHP Version: ' . $onrRequiredVersionPHP .' / Current PHP Version: ' . phpversion() . '"}'); 
	}
?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $onrUserLanguage; ?>" lang="<?php echo $onrUserLanguage; ?>">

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
		
		<title><?php echo $onrPHPErrorPageTranslate[$onrUserLanguage]['title']; ?></title>
		
	</head>
	
	<body>
		
		<div class="main">
			
			<div class="line header">
				<div class="inner logo">
					<img src="<?php echo ONR_SYS_DIR; ?>/img/logo/svg/logo.svg" alt="ONRIV" /><h1><?php echo $onrPHPErrorPageTranslate[$onrUserLanguage]['header']; ?></h1>
				</div>
			</div><!-- header -->
			
			<div class="line content">
				<div class="inner">
				
					<div class="article">
						<h2 class="subtitle"><?php echo $onrPHPErrorPageTranslate[$onrUserLanguage]['subheader']; ?></h2>
					</div>
					
					<div class="article">
						<?php echo $onrPHPErrorPageTranslate[$onrUserLanguage]['text']; ?>
						<br />
						<a href="?info">PHP Info</a>
					</div>
					
				</div>
				
			</div><!-- content -->
			
			<div class="footer">
				<div class="inner center">
					<div class="copy">&copy; <a href="https://onriv.com" target="_blank">ONRIV.COM</a> 2020</div>
				</div>
			</div><!-- footer -->
			
			
		</div><!-- main -->
		
		<script src="<?php echo $sysDir; ?>js/jquery.min.js"></script>
		<script src="<?php echo $sysDir; ?>js/jquery-ui.min.js"></script>
		<script src="<?php echo $sysDir; ?>js/functions.js"></script>
	</body>
</html>
<?php die(); } ?>