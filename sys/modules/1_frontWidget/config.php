<?php // Shaklein Maksim | onriv.com | 22.10.2023 (c)

if (!isset($onrIndex) || !isset($onrParams)) { die(); }

error_reporting(E_ERROR);

$fw_conf = array(
	'url' => onrUrl(),
	'name' => basename(__FILE__),
	'dir' => dirname(__FILE__),
	'type' => 'json',
	'id' => 'onr_front_widget',
	'lang' => 'en'
);

if (isset($onrParams['config']) && is_array($onrParams['config'])) {
	if (isset($onrParams['config']['language']) && is_string($onrParams['config']['language']) && !empty($onrParams['config']['language'])) {
		$fw_conf['lang'] = $onrParams['config']['language']; //ag_log($fw_conf['lang']);
	}
	if (isset($onrParams['config']['admin']) && is_string($onrParams['config']['admin']) && !empty($onrParams['config']['admin'])) {
		$fw_conf['admin'] = $onrParams['config']['admin'];
	}
}

function wf_get_screenshot($conf=array(), $update=false, $auth=false) {
	if (!$auth) { return false; }
	if (!is_array($conf)) { $conf = array(); }
	$url = '';
	$getLang = 'language';
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang']) && !empty($conf['lang'])) {
		$lang = $conf['lang'];
	}
	if (isset($conf['url']) && is_array($conf['url'])) {
		$a = '';
		$p = '';
		if (isset($conf['url']['home']) && is_string($conf['url']['home'])) { $a = $conf['url']['home']; }
		if (isset($conf['url']['path']) && is_string($conf['url']['path'])) { $p = $conf['url']['path']; }
		if (isset($conf['admin']) && is_string($conf['admin'])) {
			$p = '/' . $conf['admin'];
		}
		$url = str_replace($p, '', $a);
		$url = str_replace('//', '/', $url);
		$url = str_replace('http:/', 'http://', $url);
		$url = str_replace('https:/', 'https://', $url);
		if (substr($url, -1) != '/') { $url = $url . '/'; }
		$url = $url . '?' . $getLang . '=' . $lang . '&time=' . time();
		//ag_log($url);
		//rootUrl
	}
	$noscreen = false;
	$dir = '';
	if (isset($conf['dir']) && !empty($conf['dir']) && is_string($conf['dir'])) { 
		$dir = $conf['dir']; 
		if (strpos($dir, '\\')) { /* Windows ! */
			$dir = str_replace('\\', '/', $dir);
			$s = ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR;
			$a = explode($s, $dir);
			$dir = array_pop($a);
		}
	}
	if (empty($dir)) { return $noscreen; }
	if (file_exists($dir . '/' . 'noscreen.svg')) { $noscreen = $dir . '/' . 'noscreen.svg'; }
	if (!$url) { return $noscreen; }
	$url = urlencode($url);
	$viewport = '1800x1800';
	$path = $dir . '/' . 'screen.png';
	$days = 3;
	if (!$update && file_exists($path)) {
		$now = time();
		$mod = filectime($path);
		$upd = strtotime("+$days days", $mod);
		if ($upd > $now) { return $path . '?' . $mod; }
	}
	
	//ag_log('update');

	$api = 'http://mini.s-shot.ru/' . $viewport . '/800/png/?' . $url;
	
	$img = null;
	$err = false;
	
	try {
		$img = file_get_contents($api);
		
		$fh = fopen('php://memory', 'w+b');
		fwrite($fh, $img);
		$mime = mime_content_type($fh);
		fclose($fh);
		if ($mime != 'image/png') {
			$img = null;
			$err = 'Invalid file type';
		}
		
	} catch (Exception $e) {
		$err = $e->getMessage();
		//return $noscreen;
	}

	if (empty($err)) {
		if (!empty($img)) {
			if (file_exists($path)) { unlink($path); }
			file_put_contents($path, $img);
			if (file_exists($path)) { return $path . '?' . time(); }
		}
	}
	
	//return $noscreen;
	
	/*ag_log(array('err' => $err, 'img' => $img));*/
	
	//from https://screenshotlayer.com/
	
	$key = 'fc094a2cd190ddf3315e79d8679ad8e8';
	$api = 'http://api.screenshotlayer.com/api/capture?access_key=' . $key . '&url=' . $url . '&viewport=' . $viewport . '&fullpage=0&format=PNG';
	try {
		$img = file_get_contents($api);
		
		$fh = fopen('php://memory', 'w+b');
		fwrite($fh, $img);
		$mime = mime_content_type($fh);
		fclose($fh);
		if ($mime != 'image/png') {
			$img = null;
			$err = 'Invalid file type';
		}

	} catch (Exception $e) {
		//ag_log($e->getMessage());
		$err = $e->getMessage();
		return $noscreen;
	}
	/*ag_log(array('err' => $err, 'img' => $img));*/
	if ($img) {
		if (file_exists($path)) { unlink($path); }
		file_put_contents($path, $img);
		if (file_exists($path)) { return $path . '?' . time(); }
	}
	
	return $noscreen;
}



$fw_modules = 'modules';
if (isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['modules']) && onrIsString($onrCatalogs['modules'])) {
	$fw_modules = $onrCatalogs['modules'];
}
if (isset($onrParams[$fw_modules]) && is_array($onrParams[$fw_modules])) {
	if (strpos($fw_conf['dir'], '\\')) { /* Windows ! */
		$fw_conf['dir'] = str_replace('\\', '/', $fw_conf['dir']);
	}
	$wf_a = explode('/', $fw_conf['dir']);
	$wf_dir = array_pop($wf_a);
	if (!isset($onrParams[$fw_modules][$wf_dir])) {
		$onrParams[$fw_modules][$wf_dir] = array();
	}
	if (isset($onrParams[$fw_modules][$wf_dir]['path']) && is_string($onrParams[$fw_modules][$wf_dir]['path']) && !empty($onrParams[$fw_modules][$wf_dir]['path'])) {
		$fw_conf['dir'] = $onrParams[$fw_modules][$wf_dir]['path'];
	}
	//ag_log($onrParams[$fw_modules][$wf_dir]);
	if (isset($_GET['fw_update'])) {
		$onrParams[$fw_modules][$wf_dir]['screen'] = wf_get_screenshot($fw_conf, true, $onrAuthModules);
		header('Access-Control-Allow-Origin: *');
		header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
		header('X-XSS-Protection: 1');
		header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
		header("Pragma: no-cache"); // HTTP/1.0
		header("Content-Type: application/json;charset=utf-8");
		die (json_encode(array('screen' => $onrParams[$fw_modules][$wf_dir]['screen']), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	} else {
		$onrParams[$fw_modules][$wf_dir]['screen'] = wf_get_screenshot($fw_conf, false, $onrAuthModules);
	}
}

?>