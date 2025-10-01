<?php // Shaklein Maksim | onriv.com | 26.12.2023 (c)

if (!isset($onrIndex) || !isset($onrParams)) { die(); }

$mw_conf = array(
	'url' => onrUrl(),
	'name' => basename(__FILE__),
	'dir' => dirname(__FILE__),
	'type' => 'json',
	'id' => 'onr_manual_widget',
	'lang' => 'en',
	'file' => 'data.txt',
	'catalog' => 'data',
	'data' => array()
);

if (isset($onrParams['config']) && is_array($onrParams['config'])) {
	if (isset($onrParams['config']['language']) && is_string($onrParams['config']['language']) && !empty($onrParams['config']['language'])) {
		$mw_conf['lang'] = $onrParams['config']['language']; //ag_log($mw_conf['lang']);
	}
}

if ($mw_conf['lang'] == 'ru') {
	$onrParams['translate']['Manual'] = 'Инструкция';
	$onrParams['translate']['Help Search'] = 'Поиск по справке';
	$onrParams['translate']['Open the help'] = 'Открыть справку';
	/*...*/
}

if (is_string($mw_conf['dir']) && strpos($mw_conf['dir'], '\\')) { /* Windows ! */
	$mw_conf['dir'] = str_replace('\\', '/', $mw_conf['dir']);
	$mws = ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR;
	$mwa = explode($mws, $mw_conf['dir']);
	$mw_conf['dir'] = array_pop($mwa);
}
	
$mw_data_file = $mw_conf['dir'] . ONR_DIRECTORY_SEPARATOR . $mw_conf['catalog'] . ONR_DIRECTORY_SEPARATOR . $mw_conf['lang'] . $mw_conf['file'];
if (!file_exists($mw_data_file)) {
	$mw_data_file = $mw_conf['dir'] . ONR_DIRECTORY_SEPARATOR . $mw_conf['catalog'] . ONR_DIRECTORY_SEPARATOR . $mw_conf['file'];
}

$mw_replaces = array(
	'<URL>' => $mw_conf['url']['rootUrl'],
	'<CODE>' => '<textarea class="onr-code">',
	'</CODE>' => '</textarea>',
	'<CODE=PHP>' => '<textarea class="onr-code" data-name="php">',
	'<CODE=JS>' => '<textarea class="onr-code" data-name="js">',
	'<CODE=CSS>' => '<textarea class="onr-code" data-name="css">',
	'<CODE=HTML>' => '<textarea class="onr-code" data-name="html">',
);

if (file_exists($mw_data_file) && $onrAuthModules) {
	//$mw_content = file($mw_data_file);
	//ag_log($mw_content);
	$mw_data = array();
	$mw_content = file_get_contents($mw_data_file);
	$mw_content = str_replace(array(chr(13), "\r"), "", $mw_content);
	$mw_content = str_replace(array(chr(10), "\n"), '<br>', $mw_content);
	
	//--------------------------
	$mw_beg = '<CODE';
	$mw_end = '</CODE>';
	
	$mw_content = preg_replace_callback('|' . $mw_beg . '(.+)' . $mw_end . '|iU', function($matches) {
		global $mw_beg;
		global $mw_end;
		$fnd = str_replace('<br>', '[BR]', $matches[1]);
		return $mw_beg . $fnd . $mw_end;
	}, $mw_content, -1, $count);
	
	//ag_log($mw_content);
	$mw_content_blocks = explode('<br><br><br>', $mw_content);
	$mw_content_blocks = array_diff($mw_content_blocks, array(''));
	//ag_log($mw_content_blocks);
	foreach($mw_content_blocks as $mw_n => $mw_block) {
		if (!onrEmpty($mw_block)) {
			$mw_data[$mw_n] = array();
			$mw_data[$mw_n]['title'] = substr($mw_block, 0, strpos($mw_block, '<br>'));
			$mw_block = str_replace($mw_data[$mw_n]['title'] . '<br>', '', $mw_block);
			$mw_data[$mw_n]['sections'] = array();
			$mw_content_sections = explode('<br><br>', $mw_block);
			foreach($mw_content_sections as $mw_j => $mw_section) {
				if (!onrEmpty($mw_section)) {
					$mw_data[$mw_n]['sections'][$mw_j] = array();
					$mw_data[$mw_n]['sections'][$mw_j]['title'] = substr($mw_section, 0, strpos($mw_section, '<br>'));
					$mw_section = str_replace($mw_data[$mw_n]['sections'][$mw_j]['title'] . '<br>', '', $mw_section);
					foreach($mw_replaces as $scod => $srep) {
						$mw_section = str_replace($scod, $srep, $mw_section);
					}
					$mw_section = str_replace('[BR]', chr(13) . chr(10), $mw_section);
					$mw_data[$mw_n]['sections'][$mw_j]['paragraphs'] = explode('<br>', $mw_section);
				}
			}
		}
	}
	//ag_log($mw_data);
	$mw_conf['data'] = $mw_data;
}


$mw_modules = 'modules';
if (isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['modules']) && onrIsString($onrCatalogs['modules'])) {
	$mw_modules = $onrCatalogs['modules'];
}
if (isset($onrParams[$mw_modules]) && is_array($onrParams[$mw_modules])) {
	$wf_a = explode('/', $mw_conf['dir']);
	$wf_dir = array_pop($wf_a);
	if (!isset($onrParams[$mw_modules][$wf_dir])) {
		$onrParams[$mw_modules][$wf_dir] = array();
	}
	if (isset($onrParams[$mw_modules][$wf_dir]['path']) && is_string($onrParams[$mw_modules][$wf_dir]['path']) && !empty($onrParams[$mw_modules][$wf_dir]['path'])) {
		$mw_conf['dir'] = $onrParams[$mw_modules][$wf_dir]['path'];
	}
	//ag_log($onrParams[$mw_modules][$wf_dir]);
	if (isset($_GET['mw_update'])) {
		$mw_result = array();
		$onrParams[$mw_modules][$wf_dir]['data'] = $mw_conf;
		header('Access-Control-Allow-Origin: *');
		header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
		header('X-XSS-Protection: 1');
		header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
		header("Pragma: no-cache"); // HTTP/1.0
		header("Content-Type: application/json;charset=utf-8");
		$mw_result['mw'] = $onrParams[$mw_modules][$wf_dir]['mw'];
		$mw_res = json_encode($mw_result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_QUOT);
		die ($mw_res);
	} else {
		$onrParams[$mw_modules][$wf_dir]['data'] = $mw_conf;
	}
}

?>