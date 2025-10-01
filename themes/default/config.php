<?php // home page test data
if (!isset($onrIndex)) { die(); }

$version = '1.1.7';
//$version = time();
if (isset($_GET['nocache'])) { $version = time(); }
$url = onrUrl();
$myurl = $url['url'];

/* INSTALL ? */

function checkConnectionDB($db=array()) {
	if (!$db || !is_array($db)) { return 0; }
	if (!isset($db['host']) || !isset($db['database']) || !isset($db['user']) || !isset($db['password'])) { return 0; }
	if (empty($db['host']) || empty($db['database']) || empty($db['user']) || empty($db['password'])) { return 0; }
	$res = false;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
		//$link = mysqli_connect($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if (!$link || !is_object($link)) { return $res; }
	if (mysqli_connect_errno()) {
		return $res;
	}
	if ($link->ping()) { $res = true; }
	$link->close();
	return $res;
}// checkConnectionDB

if (!isset($_GET[onrGetQueryName('rest', $onrQueryNames)])) {
	$onrInstallRedirect = 'install' . ONR_DIRECTORY_SEPARATOR . 'index.php';
	if (!checkConnectionDB($onrDB) && file_exists($onrInstallRedirect)) { 
		//header("Location: " . $onrInstallRedirect, true, 302);
		onrRedirect($onrInstallRedirect, 302);
	}
}



$homePageMenu = true; // dark top mob and menu on top image #293b56 // #0E2D45
$homePageNoHeader = false;
$coverContentCenter = false;

$mainSettings = array();
if (!isset($onrConfig) || isset($onrConfig) && !is_array($onrConfig)) { $onrConfig = array(); }
if (!isset($onrThemeConfig) || isset($onrThemeConfig) && !is_array($onrThemeConfig)) { $onrThemeConfig = array(); }
if (isset($onrConfig['settings']) && is_array($onrConfig['settings'])) { $mainSettings = $onrConfig['settings']; }
if (isset($mainSettings['cover_center']) && !empty($mainSettings['cover_center'])) {
	$coverContentCenter = true;
}
if (isset($mainSettings['menu_on_cover']) && !empty($mainSettings['menu_on_cover'])) {
	$homePageMenu = false;
}
if (isset($mainSettings['no_header']) && !empty($mainSettings['no_header'])) {
	$homePageNoHeader = true;
	$homePageMenu = true;
}
/* title description */
$title = onrTranslate('Untitled');
//$description = onrTranslate('Without description'); 
$description = '';
/* settings */
if (isset($mainSettings['name']) && !onrEmpty($mainSettings['name'])) { $title = onrlangStr($mainSettings['name'], $onrThemeConfig); }
if (isset($mainSettings['description']) && !onrEmpty($mainSettings['description'])) { $description = onrlangStr($mainSettings['description'], $onrThemeConfig); }
$pageTitle = $title;
$pageDescription = $description;
$metaTitle = $title;
$metaDescription = $description;

$favicon = 'favicon.ico';
$ogimage = 'sys/img/logo/png/logo300.png';
$lang = $onrThemeConfig['lang'];
$emptyImg = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'empty.svg';
$logo = '';
$logoDark = '';
$logoDefault = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'logo-default-light.svg?v=' . $version;
$logoDarkDefault = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'logo-default-dark.svg?v=' . $version;

$getLogoConf = $onrThemeConfig;
$getLogoConf['noimage'] = '';

/* favicon */

if (isset($mainSettings['favicon'])) {
	if (is_array($mainSettings['favicon']) && isset($mainSettings['favicon']['src'])) {
		$favicon = onrGetMyImage($mainSettings['favicon']['src'], $getLogoConf, false, false);
	} else if (is_string($mainSettings['logo'])) {
		$favicon = onrGetMyImage($mainSettings['favicon'], $getLogoConf, false, false);
	}
}

/* ogimage */

if (isset($mainSettings['ogimage'])) {
	if (is_array($mainSettings['ogimage']) && isset($mainSettings['ogimage']['src'])) {
		$ogimage = onrAbsoluteUrl($mainSettings['ogimage']['src'], $getLogoConf);
	} else if (is_string($mainSettings['logo'])) {
		$ogimage = onrAbsoluteUrl($mainSettings['ogimage'], $getLogoConf);
	}
}

/* logo */

if (isset($mainSettings['logo'])) {
	if (is_array($mainSettings['logo']) && isset($mainSettings['logo']['src'])) {
		$logoDark = onrGetMyImage($mainSettings['logo']['src'], $getLogoConf);
	} else if (is_string($mainSettings['logo'])) {
		$logoDark = onrGetMyImage($mainSettings['logo'], $getLogoConf);
	}
}
if (isset($mainSettings['logo_dark'])) {
	if (is_array($mainSettings['logo_dark']) && isset($mainSettings['logo_dark']['src'])) {
		$logo = onrGetMyImage($mainSettings['logo_dark']['src'], $getLogoConf);
	} else if (is_string($mainSettings['logo_dark'])) {
		$logo = onrGetMyImage($mainSettings['logo_dark'], $getLogoConf);
	}
}
if (empty($logo) && !empty($logoDark)) { $logo = $logoDark; }
if (empty($logoDark)) {
	$logoDark = $logo; 
} else {
	if (!isHome() || $homePageMenu) { $logo = $logoDark; }
}
$logoWidth = 42;
$logoHeight = 42;
$logoExt = '';
if ($logo) {
	$logoExt = onrExt($logo);
	if ($mobile) {
		/* mob or page */
		$logoWidth = 30;
		$logoHeight = 30;
		$logoSize = onrGetImageSize($logo, false, $logoHeight);
		if ($logoSize['width'] && $logoSize['height']) {
			$logoWidth = $logoSize['width'];
			$logoHeight = $logoSize['height'];
		}
	} else {
		$logoSize = onrGetImageSize($logo, false, $logoHeight);
		if ($logoSize['width'] && $logoSize['height']) {
			$logoWidth = $logoSize['width'];
			$logoHeight = $logoSize['height'];
		}
	}
}

$ogimageWidth = 256;
$ogimageHeight = 256;
if ($ogimage) {
	$ogimageSize = onrGetImageSize($ogimage);
	if ($ogimageSize['width'] && $ogimageSize['height']) {
		$ogimageWidth = $ogimageSize['width'];
		$ogimageHeight = $ogimageSize['height'];
	}
}

$mainColor = ''; // #2695c1
$homeTopBackgroundColor = '#2381b3'; // #21304a or #0E2D45 or #2381b3
$homeTabColor = '';
$footerColor = '';
$footerClass = '';
if (isset($mainSettings['color']) && !onrEmpty($mainSettings['color']) && is_string($mainSettings['color'])) { $mainColor = $mainSettings['color']; }
if (isset($mainSettings['header_color']) && !onrEmpty($mainSettings['header_color']) && is_string($mainSettings['header_color'])) { $homeTopBackgroundColor = $mainSettings['header_color']; }
if (isset($mainSettings['footer_color']) && !onrEmpty($mainSettings['footer_color']) && is_string($mainSettings['footer_color'])) { $footerColor = $mainSettings['footer_color']; }
if (isset($mainSettings['footer_bending']) && !onrEmpty($mainSettings['footer_bending'])) { $footerClass = 'bending'; }

if (!empty($mainColor)) { $homeTabColor = $mainColor; }

$topBackgroundGradientsLight = array();
$topBackgroundGradientsDark = array();
$backgroundOpacity = 1;
$homeTopBackgroundImage = '';
$homeTopBackgroundImageDefault = '';
$homeTopRightImage = '';

$homeTopBendingClass = ''; // ' bending'
if (isset($mainSettings['cover_bending']) && !onrEmpty($mainSettings['cover_bending'])) { $homeTopBendingClass = 'bending'; }

$homeTopRightImageWidth = 0;
$homeTopRightImageHeight = 0;
/*
if (!$homeTopBackgroundColor && $mainColor) {
	$htbc = onrColorTones($mainColor, 6, 3, true, true);
	$homeTopBackgroundColor = $htbc[3];
}
*/
if ($homeTopBackgroundColor) {
	$topBackgroundGradientsLight = onrColorTones($homeTopBackgroundColor, 6, 6, true, false);
	$topBackgroundGradientsDark = onrColorTones($homeTopBackgroundColor, 6, 6, true, true);
	$homeTopBackgroundImageDefault = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'lowpoly.svg.php?color=' . str_replace('#', '', $homeTopBackgroundColor);
	if (empty($homeTabColor) && isset($topBackgroundGradientsLight[1])) { $homeTabColor = $topBackgroundGradientsLight[1]; }
}


$onrThemeConfig['color'] = $mainColor;
$onrThemeConfig['header_color'] = $homeTopBackgroundColor;

$currentFontColor = '#fff';
if (onrIsColorLight($mainColor)) { $currentFontColor = '#000'; }
$onrThemeConfig['font_color'] = $currentFontColor;
	
$homeTopFontColor = '#fff';
$homeTopFontInvColor = '#000';
if (onrIsColorLight($homeTopBackgroundColor)) { 
	$homeTopFontColor = '#000';
	$homeTopFontInvColor = '#fff';
}
$onrThemeConfig['header_font_color'] = $homeTopFontColor;
$onrThemeConfig['header_font_color_inv'] = $homeTopFontInvColor;

/* home */
if ($homeTopBackgroundColor) { $homeTopBackgroundImage = $homeTopBackgroundImageDefault; }
/* home background image */
$homeTopBackgroundImageSize = false;
if ($mobile) { $homeTopBackgroundImageSize = $onrCatalogs['middle']; }

$homeTopRightImageOpacity = 1;
//$homeTopRightImage = 'storage/files/images/own.png'; // 
//$homeTopRightImage = 'storage/files/images/sailboat.svg';

if (isset($mainSettings['photo']) && !onrEmpty($mainSettings['photo']) && is_array($mainSettings['photo']) && isset($mainSettings['photo']['src']) && !onrEmpty($mainSettings['photo']['src']) && is_string($mainSettings['photo']['src'])) {
	$homeTopBackgroundImage = onrGetMyImage($mainSettings['photo']['src'], $onrThemeConfig, $homeTopBackgroundImageSize); 
}

if (isset($mainSettings['opacity']) && (int)$mainSettings['opacity'] > 0) {
	$backgroundOpacity = $mainSettings['opacity'] / 100;
}


/* home background video */
$homeTopBackgroundVideoOpacity = 1;
$homeTopBackgroundVideo = '';
$homeNoVideoMobile = false;
if ($mobile && isset($mainSettings['no_video_mob']) && !onrEmpty($mainSettings['no_video_mob'])) {
	$homeNoVideoMobile = true;
}
if (!$homeNoVideoMobile && isset($mainSettings['video']) && !onrEmpty($mainSettings['video']) && is_array($mainSettings['video']) && isset($mainSettings['video']['src']) && !onrEmpty($mainSettings['video']['src']) && is_string($mainSettings['video']['src'])) {
	$homeTopBackgroundVideo = onrGetMyVideo($mainSettings['video']['src'], $onrThemeConfig);
}

if (isset($mainSettings['opacity_video']) && (int)$mainSettings['opacity_video'] > 0) {
	$homeTopBackgroundVideoOpacity = $mainSettings['opacity_video'] / 100;
}

if ($homeTopBackgroundVideo && $homeTopBackgroundImage == $homeTopBackgroundImageDefault) { $homeTopBackgroundImage = ''; }
/* home top right image */
if ($mobile) { $homeTopRightImage = ''; }
if ($homeTopRightImage) {
	$homeTopRightImage = onrGetMyImage($homeTopRightImage, $onrThemeConfig, $homeTopBackgroundImageSize);
	$homeTopRightImageSize = onrGetImageSize($homeTopRightImage, false, 360);
	if ($homeTopRightImageSize['width'] && $homeTopRightImageSize['height']) {
		$homeTopRightImageWidth = $homeTopRightImageSize['width'];
		$homeTopRightImageHeight = $homeTopRightImageSize['height'];
	} else {
		$homeTopRightImageWidth = 240;
		$homeTopRightImageHeight = 240;
	}
}

/* top text */

$homeTopTitle = '';
$homeTopDescription = '';
if (isset($mainSettings['cover_title']) && !onrEmpty($mainSettings['cover_title'])) {
	$homeTopTitle = onrlangStr($mainSettings['cover_title'], $onrThemeConfig);
}
if (isset($mainSettings['cover_description']) && !onrEmpty($mainSettings['cover_description'])) {
	$homeTopDescription = onrlangStr($mainSettings['cover_description'], $onrThemeConfig);
}
if (!$homeTopTitle && $homeTopDescription) {
	$homeTopTitle = $homeTopDescription;
	$homeTopDescription = '';
}

/* default share */

$allowShare = 0;
if (isset($mainSettings['share']) && !onrEmpty($mainSettings['share'])) {
	$allowShare = 1;
}

/* footer */

$footerContent = '';
if (isset($mainSettings['footer'])) {
	$footerContent = onrlangStr($mainSettings['footer'], $onrThemeConfig);
	if (!onrEmpty($footerContent)) {
		$footerContent = onrDisplayContent($footerContent, $onrParams);
	} else {
		$footerContent = '';
	}
}

/* SETTINGS */
?>