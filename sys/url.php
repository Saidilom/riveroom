<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

define('ONR_WWW', false); // false - remove www from address
define('ONR_INDEX', false); // false - remove index.php from address
define('ONR_PORT', 443); // 80 OR 443
define('ONR_HTTPS', false); // ! true - Only for SSL, else false !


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



function onrRequestGet($url='') {
	$url = str_replace('&amp;', '&', $url); 
    list($url_part, $qs_part) = array_pad(explode('?', $url), 2, ''); 
	parse_str($qs_part, $qs_vars);
	return $qs_vars;
}// onrRequestGet



function onrStepPath($path='', $minus=0) {
	$res = '';
	$minus = (int)$minus;
	if (empty($path)) { return false; }
	
	$a = explode(ONR_DIRECTORY_SEPARATOR, $path);
	$a = array_diff($a, array(''));
	$c = 0;
	foreach ($a as $i => $v) { $c++;
		if ($c == 1) {
			if ($v == 'http:') { $v = 'http:/'; }
			if ($v == 'https:') { $v = 'https:/'; }
			if ($v == 'ftp:') { $v = 'ftp:/'; }
		}
		$res .= $v . '/';
		if ($c == (sizeof($a) - $minus)) { break; }
	}
	return $res;
}// onrStepPath



function onrGetChar($url, $amp=false) {
	$res = '';
	if (strpos($url, '?') === false) { $res = '?'; } else { $res = '&'; if ($amp) { $res = '&'; } }
	return $res;
}// onrGetChar



function onrUrlSalt($length=8) {
	
	$chars = array_merge(range(0,9), range('a', 'z'), range('A', 'Z'));
	$stringlength = count($chars); 
	$randomString = '';
	
	for ($i = 0; $i < $length; $i++ ) {
		$randomString .= $chars[rand(0, $stringlength - 1)];
	}
	
	return $randomString;	
}// onrUrlSalt
	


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



function onrToArrayPath($str='', $sep=',') {
	if (is_array($str)) { return $str; }
	if (!is_string($str)) { return array($str); }
	if (is_object($str)) { return onrObjToArray($str); }
	$str = preg_replace('/\s/', '', $str);
	$array = explode($sep, $str);
	if (!empty($array)) { $array = array_diff($array, array('')); }
	return $array;
}// onrToArray



function onrFindSysDir($depth=5) {
	$sysDir = '';
	if (!empty($depth) && !is_int($depth)) { $depth = 5; }
	if (!empty($depth) && is_int($depth) && $depth < 2) { $depth = 5; }
	if (defined('ONR_SYS_DIR')) { 
		$sysDir = ONR_SYS_DIR; 
		if (empty($sysDir)) { $sysDir = '.' . ONR_DIRECTORY_SEPARATOR; }
		if ($sysDir == '.' . ONR_DIRECTORY_SEPARATOR) { return $sysDir; }
		if (!is_dir($sysDir)) {
			$path = '';
			for ($i = 0; $i <= $depth; $i++) {
				$path = '..' . ONR_DIRECTORY_SEPARATOR . $path; 
				if (is_dir($path . $sysDir)) { return $path . $sysDir . ONR_DIRECTORY_SEPARATOR; break; }
			}
		} else {
			return $sysDir . ONR_DIRECTORY_SEPARATOR;
		}
	}
	return '.' . ONR_DIRECTORY_SEPARATOR;
}// onrSysDir



function onrFindHomeDir($homeURL='', $depth=5) {
	$res = '';
	if (empty($homeURL)) { return $res; }
	$sysDir = onrFindSysDir($depth); 
	$arr = onrToArrayPath($sysDir, ONR_DIRECTORY_SEPARATOR);
	$sysDir = '.';
	$c = 0;
	foreach ($arr as $i => $v) {
		if ($v == '.' || $v == '..') { $c++; }
	} 
	$res = onrStepPath($homeURL, $c); 
	return $res;
}// onrFindHomeDir



function onrUrl($params=array()) {
	$res = array();
	$amp = false;
	$port = '';
	if (isset($params['amp'])) { $amp = $params['amp']; }
	$a = '&';
	if ($amp) { $a = '&'; }
	
	$res['port'] = $_SERVER['SERVER_PORT'];
	$port = $res['port'];
	if (isset($params['port'])) { $port = (int)$params['port']; }
	if ($port == ONR_PORT) { 
		$port = ''; 
	} else { 
		if (!empty($port)) { $port = ':' . $port; }
	}
	$port = ''; // NO
	
	$res['referer'] = '';
	if (isset($_SERVER['HTTP_REFERER'])) { $res['referer'] = $_SERVER['HTTP_REFERER']; }
	
	$res['protocol'] = 'http://';
	if (isset($_SERVER['HTTPS']) && !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' || isset($_SERVER['HTTP_HTTPS']) && !empty($_SERVER['HTTP_HTTPS']) && $_SERVER['HTTP_HTTPS'] != 'off') { $res['protocol'] = 'https://'; }
	if (isset($params['protocol']) && !empty($params['protocol'])) { $res['protocol'] = $params['protocol']; }
	
	//$res['root'] = $_SERVER['DOCUMENT_ROOT'];
	$res['host'] = $_SERVER['HTTP_HOST'];
	//$res['host'] = str_replace('www.', '', $res['host']);
	
	$res['script'] = explode(ONR_DIRECTORY_SEPARATOR, $_SERVER['SCRIPT_FILENAME']);
	$res['script'] = array_pop($res['script']);
	
	$res['self'] = $_SERVER['PHP_SELF'];
	$res['path'] = str_replace($res['script'], '', $res['self']);
	
	$res['ip'] = $_SERVER['SERVER_ADDR'];
	
	if (isset($_SERVER['SERVER_NAME'])) { 
		$res['name'] = $_SERVER['SERVER_NAME']; 
	} else {
		$res['name'] = str_replace('www.', '', $res['host']);
	}
	if (function_exists('mb_strtolower')) { $res['name'] = mb_strtolower($res['name'], 'UTF-8'); } else { $res['name'] = strtolower($res['name']); }
	if (!isset($params['www'])) { $params['www'] = ONR_WWW; }
	if ($params['www'] === false) { 
		$res['name'] = str_replace('www.', '', $res['name']); 
	}
	$res['request_url'] = $_SERVER['REQUEST_URI'];
	$res['get'] = str_replace(array($res['path'], $res['script']), '', $_SERVER['REQUEST_URI']);
	//$res['path'] = $_SERVER['PATH_INFO'];
	
	$res['url'] = $res['protocol'] . $res['name'] . $port . $res['path'] . $res['script'] . $res['get'];
	if (!isset($params['index'])) { $params['index'] = ONR_INDEX; }
	if (isset($params['index']) && $params['index'] === false && $res['script'] == 'index.php') { 
		$res['url'] = $res['protocol'] . $res['name'] . $port . $res['path'] . $res['get']; 
	}
	
	$res['home'] = str_replace($res['get'], '', $res['url']);
	$home = $res['home'];
	if (function_exists('mb_strtolower')) { $home = mb_strtolower($home, 'UTF-8'); } else { $home = strtolower($home); }
	if (substr($home, strlen($home) - strlen('.php')) != '.php') {
		if (substr($res['home'], -1) != ONR_DIRECTORY_SEPARATOR) { $res['home'] = $res['home'] . ONR_DIRECTORY_SEPARATOR; }
	} else {
		$res['home'] = str_replace($res['script'], '', $res['home']);
	}
	if (isset($params['delete']) && !empty($params['delete'])) { 
		if (is_array($params['delete'])) {
			foreach ($params['delete'] as $i => $val) {
				$res['url'] = onrDeleteGet($res['url'], $val, $amp); 
			}
		} else {
			$res['url'] = onrDeleteGet($res['url'], $params['delete'], $amp); 
		}
	}
	if (isset($params['step']) && !empty($params['step'])) { $res['url'] = onrStepPath($res['url'], (int)$params['step']); }
	
	if (isset($params['get']) && !empty($params['get'])) {
		if (is_array($params['get'])) {
			$addGet = onrAddGet($params['get'], $amp);
			if (!empty($addGet)) {
				$res['url'] = $res['url'] . onrGetChar($res['url'], $amp) . $addGet;
			}
		} else {
			$res['url'] = $res['url'] . onrGetChar($res['url'], $amp) . $params['get'];
		}
	}
	
	if (isset($params['salt']) && !empty($params['salt'])) { 
		$res['url'] = onrDeleteGet($res['url'], $params['salt'], $amp);
		$res['url'] = $res['url'] . onrGetChar($res['url'], $amp) . $params['salt']. '=' . onrUrlSalt();
	}
	
	$dirArr = onrToArrayPath($res['path'], ONR_DIRECTORY_SEPARATOR);
	$res['lastDirectory'] = array_pop($dirArr);
	$res['sysDirectory'] = onrFindSysDir();
	$res['rootUrl'] = onrFindHomeDir($res['home']);
	$res['rootUrl'] = str_replace(ONR_DIRECTORY_SEPARATOR . $res['script'], '', $res['rootUrl']);
	$res['rootDirectory'] = str_replace(array($res['protocol'].$res['host'], 'www.', $port), '', $res['home']);
	$res['request'] = onrRequestGet($res['url']);
	$res['url'] = str_replace('=' . $a, $a, $res['url']);
	
	return $res;
}// onrUrl



function onrShowUrl($url='') {
	if (empty($url) || !is_string($url)) { return ''; }
	if (function_exists('idn_to_utf8') && strpos($url, 'xn--') === 0) {
		$url = idn_to_utf8($url);
	}
	return $url;
}// onrShowUrl



$onrUrl = onrUrl();
if (ONR_INDEX === false) {
	$onrThisUrl = explode('?', $onrUrl['request_url']);
	if (isset($onrThisUrl[0])) { //echo $onrThisUrl[0];
		if (substr($onrThisUrl[0], strlen($onrThisUrl[0]) - strlen('index.php')) == 'index.php') {
			$onrUrl = onrUrl(array('www' => ONR_WWW, 'index' => ONR_INDEX));
			//header("Location: " . $onrUrl['url']); die; 
		}
	}
}
if (ONR_WWW === false && strpos($onrUrl['host'], 'www.') === 0) { 
	$onrUrl = onrUrl(array('www' => ONR_WWW, 'index' => ONR_INDEX));
	//header("Location: " . $onrUrl['url']); die; 
}
if (ONR_HTTPS === true && $onrUrl['protocol'] == 'http://') {
	$onrUrl = onrUrl(array('www' => ONR_WWW, 'index' => ONR_INDEX, 'protocol' => 'https://'));
	//header("Location: " . $onrUrl['url']); die; 
}

//Use test
//$p = array('www' => false, 'index' => false, 'delete' => 'get', 'step' => 3);
//$p = array('www' => false, 'index' => false, 'salt' => 'random');
//$p = array('www' => false, 'index' => false, 'delete' => array('add', 'foo', 'bar'), 'get' => array('done' => '123'));
//$url = onrUrl($p);
//echo '<pre>';
//print_r($onrUrl);
//echo '</pre>';
?>