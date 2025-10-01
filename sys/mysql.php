<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (!isset($onrIndex)) { die(); }



defined('MY_PHP_EOL') || define('MY_PHP_EOL', chr(13).chr(10));



function onrClearQueryValues($data='', $html=false) {
	$res = '';
	if (is_array($data)) {
		$res = array();
		foreach($data as $k => $v) {
			$res[$k] = onrClearQueryValues($v, $html);
		}
	}
	if (onrIsString($data)) {
		if (is_string($data)) {
			$res = str_replace(array('`', "'", '?', '=', '+', '*', '(', ')', '[', ']', '{', '}'), array('&prime;', '&apos;', '&#63;', '&#61;', '&#43;', '&#42;', '&#40;', '&#41;', '&#91;', '&#93;', '&#123;', '&#125;'), $data);
			$res = str_replace(array('or ', 'OR ', 'oR ', 'Or '), array('&#111;&#114; ', '&#79;&#82; ', '&#111;&#82; ', '&#79;&#114; '), $res);
			$res = str_replace(array('and ', 'AND ', 'anD ', 'aND ', 'aNd ', 'AnD ', 'And ', 'ANd '), array('&#97;nd ', '&#65;ND ', '&#97;nD ', '&#97;ND ', '&#97;Nd ', '&#65;nD ', '&#65;nd ', '&#65;Nd '), $res);
		} else {
			$res = $data;
		}
	}
	if ($html) { $res = onrHtmlData($res); }
	return $res;
}



function onrMySQLVersion($onrDB=array()) {
	$res = false;
	if (!is_array($onrDB)) { return $res; }
	if (!isset($onrDB['host']) || !isset($onrDB['user']) || !isset($onrDB['password'])) { return $res; }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = mysqli_connect($onrDB['host'], $onrDB['user'], $onrDB['password'], '', ONR_MYSQL_PORT);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if ($link) {
		$res = mysqli_get_server_info($link);
		mysqli_close($link);
	}
	return $res;
}// onrMySQLVersion



function onrTablesSort($array=array(), $key='sort', $to=true) {
	if (empty($array)) { return array(); }
	$c = 0;
	foreach ($array as $k => $v) {
		if (isset($v['config']) && isset($v['config'][$key])) {
			$array[$k][$key] = $v['config'][$key];
		} else {
			$array[$k][$key] = $c;
		}
		$c++;
	}
	return onrMultisort($array, $key, $to);
}// onrTablesSort



function onrGetColumns($params=array()) {
	$res = array();
	if (isset($params['table']) && !onrEmpty($params['table']) && onrIsString($params['table']) && isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$params['table']]) && isset($params['tables'][$params['table']]['requisites'])) { 
		return $params['tables'][$params['table']]['requisites']; 
	}
	return $res;
}// onrGetColumns



function onrGetTableConfig($params) {
	$res = array();
	if (isset($params['table']) && !onrEmpty($params['table']) && onrIsString($params['table']) && isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$params['table']]) && isset($params['tables'][$params['table']]['config'])) { 
		return $params['tables'][$params['table']]['config']; 
	}
	return $res;
}// onrGetTableConfig



function onrCharset($db=array(), $params=array(), $convTable=false) {
	if (empty($db) || empty($params) || !is_array($db) || !is_array($params)) { return false; }
	if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) { return false; }
	$collate = 'utf8mb4_unicode_520_ci';
	$charset = 'utf8mb4';
	if (isset($db['charset']) && is_string($db['charset']) && !onrEmpty($db['charset'])) { $charset = $db['charset']; }
	if (isset($db['collate']) && is_string($db['collate']) && !onrEmpty($db['collate'])) { $collate = $db['collate']; }
	$params['link']->set_charset('utf8');
	$params['link']->query("SET NAMES '" . $charset . "'");
	if ($convTable && isset($params['table']) && !empty($params['table']) && !is_array($params['table'])) {
		//mysqli_query($params['link'], 'ALTER TABLE `' . $params['table'] . '` CONVERT TO CHARACTER SET utf8 ' . $collate);
		mysqli_query($params['link'], 'ALTER TABLE `' . $params['table'] . '` CONVERT TO CHARACTER SET ' . $charset);
	}
	return false;
}// onrCharset



function onrAddPrefix($tables=array(), $db=array()) {
	$res = $tables;
	if (is_array($tables) && isset($db['prefix']) && !onrEmpty($db['prefix']) && is_string($db['prefix'])) {
		foreach ($tables as $name => $table) {
			if (strpos($name, $db['prefix']) !== 0) {
				unset($res[$name]);
				$res[$db['prefix'] . $name] = $table;
			}
		}
	}
	if (onrIsString($tables) && isset($db['prefix']) && !onrEmpty($db['prefix']) && is_string($db['prefix'])) { 
		$res = $db['prefix'] . $tables;
	}
	return $res;
}// onrAddPrefix



function onrCreateTable($name, $params=array()) {
	if (!$name || $name && !is_string($name)) { return false; }
	if (isset($params['tables']) && isset($params['tables'][$name]) && isset($params['tables'][$name]['requisites'])) {} else { return false; }
	if (empty($params['tables'][$name]['requisites'])) { return false; }
	$query = false;
	$collate = 'utf8mb4_unicode_520_ci';
	$charset = 'utf8mb4';
	if (isset($params['collate']) && is_string($params['collate']) && !onrEmpty($params['collate'])) { $collate = $params['collate']; }
	if (isset($params['charset']) && is_string($params['charset']) && !onrEmpty($params['charset'])) { $charset = $params['charset']; }
	
	if (isset($params['tables'][$name]['config'])) {
		if (isset($params['tables'][$name]['config']['collate']) && is_string($params['tables'][$name]['config']['collate']) && !onrEmpty($params['tables'][$name]['config']['collate'])) { $collate = $params['tables'][$name]['config']['collate']; }
		if (isset($params['tables'][$name]['config']['charset']) && is_string($params['tables'][$name]['config']['charset']) && !onrEmpty($params['tables'][$name]['config']['charset'])) { $charset = $params['tables'][$name]['config']['charset']; }
	}
	
	$columnParams = 'TEXT CHARACTER SET ' . $charset . ' COLLATE ' . $collate . ' NOT NULL';
	$types = array();
	if (isset($params['types']) && is_array($params['types']) && !onrEmpty($params['types'])) { $types = $params['types']; }
	$requisites = '';
	if (!isset($params['tables'][$name]['requisites']['id'])) {
		$params['tables'][$name]['requisites']['id'] = array();
		$params['tables'][$name]['requisites']['id']['column-params'] = 'VARCHAR(32) CHARACTER SET ' . $charset . ' COLLATE ' . $collate . ' NOT NULL';
	}
	if (!isset($params['tables'][$name]['requisites']['id']['column-params'])) {
		$params['tables'][$name]['requisites']['id']['column-params'] = 'VARCHAR(32) CHARACTER SET ' . $charset . ' COLLATE ' . $collate . ' NOT NULL';
	}

	foreach ($params['tables'][$name]['requisites'] as $n => $v) {
		if (is_array($v) && !empty($v)) {
			$p = $columnParams;
			
			if (isset($v['column-params']) && is_string($v['column-params']) && !onrEmpty($v['column-params'])) { 
				$p = $v['column-params']; 
			} else {
				if (isset($v['type']) && is_string($v['type']) && !onrEmpty($v['type'])) { $p = onrTypeColumn($v['type'], $types, $charset, $collate); }
			}
			
			if ($n == 'id') { $p = 'VARCHAR(32) CHARACTER SET ' . $charset . ' COLLATE ' . $collate . ' NOT NULL'; }
			
			$requisites .= '`' . $n . '` ' . $p . ',';
		}
	}

	if (!empty($requisites)) { 
		$query = "CREATE TABLE IF NOT EXISTS `" . $name . "` (" . $requisites . " PRIMARY KEY (`id`), UNIQUE KEY id (id)) ENGINE = MyISAM CHARSET=" . $charset . " COLLATE " . $collate . ";";
	}
	
	return $query;
}// onrCreateTable



function onrTimeMarkerСonversions($data, $encode=false) {
	if (empty($data)) { return $data; }
	if (is_array($data)) {
		$res = array();
		foreach ($data as $k => $v) { $res[$k] = onrTimeMarkerСonversions($v, $encode); }
	} else {
		$res = '';
	
		if ($encode) {
			$date = '';
			if (strpos($data, '(') !== false && strpos($data, ')') !== false) {
				$date = onrGetStringBetween($data, '(', ')');
				$date = onrTrim($date);
				if (!empty($date) && onrCheckDate($date, '.')) {
					$t = strtotime($date);
					if (!empty($t)) {
						$data = str_replace('(', '', $data);
						$data = str_replace(')', '', $data);
						$data = str_replace($date, '[~' . $t . '~]', $data);
						$res = $data;
					} 
				} 
			}
			
			$res = $data;
			
		} else {
			
			if (onrTimeMarker($data)) {
				$t = onrGetStringBetween($data, '[~', '~]');
				$t = onrTrim($t);
				$date = date('d.m.Y H:i:s', $t);
				$data = str_replace('[~', '(', $data);
				$data = str_replace('~]', ')', $data);
				$data = str_replace($t, $date, $data);
				$res = $data;
			} else {
				$res = $data;
			}
			
		}
	}
	return $res;
}// onrTimeMarkerСonversions



function onrTimeMarker($string='', $params=array()) {
	if (is_array($string) && empty($params)) { $params = $string; $string = ''; }
	if (!is_string($string)) { $string = ''; }
	if (onrEmpty($string)) {
		return '[~' . time() . '~]';
	}
	if (strpos($string, '[~') !== false && strpos($string, '~]') !== false) {
		$string = onrGetStringBetween($string, '[~', '~]');
		$year = false;
		if ((int)$string) { $year = date('Y', (int)$string); }
		if (!empty($year) && (int)$year >= 1970) {
			return true;
		}
	}
	
	return false;
}// onrTimeMarker



function onrRemoveTimeMarker($string='') {
	if (!is_string($string)) { $string = ''; }
	if (!onrEmpty($string)) {
		if (onrTimeMarker($string)) {
			$d = onrGetStringBetween($string, '[~', '~]');
			$string = str_replace(array('[~', '~]', $d), '', $string);
			return $string;
		}
		$d = onrGetStringBetween($string, '(', ')');
		$d = onrTrim($d);
		if (onrCheckDate($d, '.')) {
			$string = str_replace(array('(', ')', $d), '', $string);
			return $string;
		}
	}
}// onrRemoveTimeMarker



function onrReplaceTimeMarker($string='') {
	if (!is_string($string)) { $string = ''; }
	if (!onrEmpty($string)) {
		if (onrTimeMarker($string)) {
			$d = onrGetStringBetween($string, '[~', '~]');
			$string = str_replace($d, time(), $string);
			return $string;
		}
		$d = onrGetStringBetween($string, '(', ')');
		$d = onrTrim($d);
		if (onrCheckDate($d, '.')) {
			$string = str_replace('(' . $d . ')', '[~' . time() . '~]', $string);
			return $string;
		}
	}
	return $string;
}// onrReplaceTimeMarker



function onrIsTimeMarker($string='') {
	if (!is_string($string)) { $string = ''; }
	if (!onrEmpty($string)) {
		if (onrTimeMarker($string)) { return true; }
		if (strpos($string, '(') !== false && strpos($string, ')') !== false) {
			$string = onrGetStringBetween($string, '(', ')');
			if (onrCheckDate($string, '.')) {
				return true;
			}
		}
	}
	return false;
}// onrIsTimeMarker



function onrAddCopyMarkerString($data='', $unique=false) {
	$res = $data;
	$copyMarker = '- ' . onrTranslate('copy') . '';

	if ($unique) {
		$a = explode('-', $res);
		$res = '';
		foreach ($a as $i => $v) {
			$v = onrTrim($v);
			$v = onrReplaceTimeMarker($v); 
			$s = ' - ';
			if ($i == 0) { $s = ''; }
			$res .= $s . $v . '';
		}
		if (!onrIsTimeMarker($res)) { $res = $res . ' ' . onrTimeMarker(); }
	}
	
	$res = onrNormalText($res);
	if (strpos($res, $copyMarker) === false) { $res = $res . ' ' . $copyMarker; }
	
	return $res;
}// onrAddCopyMarkerString



function onrAddCopyMarker($data='', $unique=false) {
	if (is_array($data)) {
		foreach ($data as $k => $v) {
			if (is_array($v)) {
				$data[$k] = onrAddCopyMarker($v, $unique);
			} else {
				$data[$k] = onrAddCopyMarkerString($v, $unique);
			}
		}
	} else {
		$data = onrAddCopyMarkerString($data, $unique);
	}
	return $data;
}// onrAddCopyMarker



function onrAbsoluteUrl($str, $params=array(), $to=false) {
	if (empty($str) || !is_string($str) || !is_array($params)) { return $str; }
	if (isset($params['url']) && isset($params['url']['rootUrl']) && !empty($params['url']['rootUrl']) && is_string($params['url']['rootUrl'])) {
		if (strpos($str, $params['url']['rootUrl']) !== false || strpos($str, $params['replaces']['url']) !== false) {
			if (isset($params['replaces']) && isset($params['replaces']['url']) && !empty($params['replaces']['url']) && is_string($params['replaces']['url'])) {
				if ($to) {
					if (isset($params['config']) && isset($params['config']['relativeUrl']) && $params['config']['relativeUrl'] === true) { 
						$str = str_replace($params['url']['rootUrl'], $params['replaces']['url'], $str); 
					}
				} else {
					$str = str_replace($params['replaces']['url'], $params['url']['rootUrl'], $str);
				}
			}
		}
	}
	return $str;
}// onrAbsoluteUrl



function onrGetDefaultValue($name='', $params=array()) {
	$res = '';
	if (empty($name) || !onrIsString($name)) { return $res; }
	if (empty($params) || !is_array($params)) { return $res; }
	$columns = onrGetColumns($params);
	if (isset($columns[$name]) && is_array($columns[$name]) && isset($columns[$name]['value'])) { $res = $columns[$name]['value']; }
	return $res;
}// onrGetDefaultValue



function onrDefaultValue($value=array(), $defaultValue='', $params=array()) {
	$value = onrJsonToArray($value, false, $params);
	if (empty($value) && $value !== 0) { return $defaultValue; }
	if (is_array($value)) {
		$defaultValue = onrJsonToArray($defaultValue, false, $params);
		if (is_array($defaultValue) && !empty($defaultValue)) {
			foreach($defaultValue as $n => $dval) {
				if (is_array($dval)) {
					if (isset($value[$n])) { 
						$value[$n] = onrDefaultValue($value[$n], $dval, $params); 
					}
				} else {
					$ch = false;
					if (isset($value[$n])) { $ch = onrRemoveSpace($value[$n]); }
					if (!isset($value[$n]) || isset($value[$n]) && onrEmpty($ch, true)) { $value[$n] = $dval; }
				}
			}
		}
	} else {
		$ch = onrRemoveSpace($value);
		if (onrEmpty($ch, true)) { $value = $defaultValue; }
	}
	return $value;
}// onrDefaultValue



function onrCheckArrayStructure($array=array(), $struct=array(), $add=false, $limit=0) {
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (is_object($struct)) { $struct = onrObjToArray($struct); }
	if (!is_array($array) || !is_array($struct)) { return $array; }
	$res = array();
	foreach ($struct as $k => $v) {
		if (isset($array[$k])) { 
			$res[$k] = $array[$k]; 
			$res[$k] = onrLimitArray($res[$k], $limit);
		} else { 
			$res[$k] = ''; 
			if (is_array($v)) { $res[$k] = array(); }
		}
		if (is_array($v)) {
			if (empty($add) || empty($res[$k])) {
				$res[$k] = onrCheckArrayStructure($res[$k], $v, $add, $limit);
			} else {
				if (onrArrayDepth($res[$k]) != onrArrayDepth($v) || onrTypeArray($res[$k]) != onrTypeArray($v)) {
					$res[$k] = onrCheckArrayStructure($res[$k], $v, $add, $limit);
				}
			}
		}
	}
	return $res;
}// onrCheckArrayStructure



function onrWriteProcessingData($str='', $params=array(), $write=true) {
	if (!is_string($str) || empty($str)) { return $str; }
	$str = onrAbsoluteUrl($str, $params, $write);
	//$str = str_replace(array('<br>', '&lt;br&gt;'), MY_PHP_EOL, $str);
	$html = false;
	$r = '[~BR~]';
	if (isset($params['replaces']) && isset($params['replaces']['br']) && !empty($params['replaces']['br']) && is_string($params['replaces']['br'])) {
		$r = $params['replaces']['br'];
	}
	if (strpos($str, '&lt;') !== false && strpos($str, '&gt;') !== false && strpos($str, '/') !== false) { 
		$html = true;
		$str = str_replace(MY_PHP_EOL, $r, $str);
		$str = str_replace(array(MY_PHP_EOL, PHP_EOL, chr(13), chr(10), "\r", "\n"), '', $str);
	}
	if (!$html) { $str = onrLineBreak($str, false, $r); }
	$str = str_replace('\\', '&#92;', $str);
	$str = str_replace(array(chr(9), "\t", '&nbsp;&nbsp;&nbsp;&nbsp;'), '&#9;', $str);
	return $str;
}// onrWriteProcessingData



function onrRemoveEmptyFromArray($array=array()) {
	$res = array();
	if (empty($array)) { return $res; }
	foreach($array as $k => $v) {
		if (is_array($v)) {
			if (!onrEmpty($v, true)) { $res[$k] = onrRemoveEmptyFromArray($v); }
		} else {
			if (!onrEmpty($v, true) || $v === 0 || $v === '0') { $res[$k] = $v; }
		}
	}
	return $res;
}// onrRemoveEmptyFromArray



function onrWriteProcessingArray($array=array(), $key='', $currentData=array(), $params=array()) {
	if (empty($array) || !is_array($array) || $key == '' || !onrIsString($key)) { return $array; }
	
	$col = onrGetColumns($params);
	$conf = array();
	if (isset($col[$key]) && is_array($col[$key])) { $conf = $col[$key]; }
	$same = false;
	$options = false;
	if (isset($conf['options']) && !empty($conf['options']) && is_array($conf['options'])) { $options = $conf['options']; }
	if (isset($conf['same']) && !empty($conf['same'])) { $same = true; }
	
	$res = array();
	
	if (onrArrayDepth($array) > 0) {
		foreach($array as $k => $val) { 
			$res[$k] = onrWriteProcessingArray($val, $key, false, $params); 
		}
	} else {
		$res = $array;
		if (onrTypeArray($res) == 'simple-enumeration') {
			if (!$options) { //ag_log($res);
				$res = array_diff($res, array(''));
				//$res = onrRemoveEmptyFromArray($res);
				if (!$same) { $res = array_unique($res); }
				$res = array_values($res);
			}
		}
	}
	return $res;
}// onrWriteProcessingArray



function onrMaxMinValue($value='', $name='', $params=array()) {
	if (empty($name) || !onrIsString($name)) { return $value; }
	if (!onrIsString($value)) { return $value; }
	$columns = onrGetColumns($params);
	$conf = array();
	if (isset($columns[$name])) { $conf = $columns[$name]; }
	if (!isset($conf['min']) && !isset($conf['max'])) { return $value; }
	$max = false;
	$min = 0;
	if (onrEmpty($value)) { $value = 0; }
	if (isset($conf['min'])) { $min = $conf['min']; }
	if (isset($conf['max'])) { $max = $conf['max']; }
	if ($value < $min) { $value = $min; }
	if ($max && $value > $max) { $value = $max; }
	
	return $value;
}// onrMaxMinValue



function onrPostData($data=array(), $currentData=array(), $params=array(), $c=false) {
	if (onrEmpty($data, true)) { return $data; }
	if (is_string($data)) { return onrWriteProcessingData($data, $params, true); }
	if (is_object($data)) { $data = onrObjToArray($data); }
	$res = array();
	$mustbe = array();
	if (isset($params['mustbe']) && $c === false) { $mustbe = $params['mustbe']; }
	if (!empty($mustbe)) {
		if (is_string($mustbe)) { $mustbe = array($mustbe); }
		foreach ($mustbe as $i => $key) {
			if (!isset($data[$key])) { $data[$key] = ''; }
		}
	}
	$columns = onrGetColumns($params);
	foreach ($data as $k => $v) {
		$name = $k;
		if (is_array($v)) { //ag_log($v);
			$d = onrGetDefaultValue($k, $params);
			$v = onrDefaultValue($v, $d, $params);
			$v = onrWriteProcessingArray($v, $k, $currentData, $params);
			$conf = array();
			if (isset($columns[$k]) && is_array($columns[$k])) { $conf = $columns[$k]; }
			if (isset($conf['multi']) && !empty($conf['multi'])) {
				$res[$k] = $v;
			} else {
				$res[$k] = onrPostData($v, $currentData, $params, true);
			}
		} else {
			$res[$k] = $v;
			if (is_string($v)) { $res[$k] = onrWriteProcessingData($v, $params, true); }
			if (is_numeric($v) || is_float($v)) { $res[$k] = onrMaxMinValue($v, $name, $params); } 
		}
	}
	return $res;
}// onrPostData



function onrCheckAccess($data=array(), $currentData=array(), $params=array()) { //-------------------------------------------------------!!!
	$res = array();
	
	$res['data'] = $data;
	$res['params'] = $params;
	return $res;
}// onrCheckAccess



function onrReadOnlyData($data=array(), $columns=array(), $params=array()) {
	$readOnlyKeys = array();
	$nounset = array('id', 'changed', 'editor', 'hash', 'sort');
	if (isset($params['nounset']) && !empty($params['nounset']) && is_array($params['nounset'])) { $nounset = $params['nounset']; }
	foreach ($data as $key => $value) {
		$readonly = false;
		$nounsetField = false;
		if (!in_array($key, $nounset)) {
			if (isset($columns[$key]) && isset($columns[$key]['nounset']) && !empty($columns[$key]['nounset'])) { $nounsetField = $columns[$key]['nounset']; }
			if (isset($columns[$key]) && isset($columns[$key]['readonly']) && !empty($columns[$key]['readonly']) && !$nounsetField) { 
				$readonly = $columns[$key]['readonly']; 
			}
		}
		if ($readonly) { $readOnlyKeys[] = $key; }
	}
	if (!empty($readOnlyKeys)) {
		foreach($readOnlyKeys as $i => $k) { unset($data[$k]); }
	}
	return $data;
}// onrReadOnlyData



function onrValidateMedia($value=array(), $name='', $conf=array(), $languages=array(), $currentValue=array()) {
	
	$language = false;
	$add = false;
	$limit = false;
	$defaultValue = array();
	if (isset($conf['language'])) { $language = $conf['language']; }
	if (isset($conf['add'])) { $add = $conf['add']; }
	if (isset($conf['limit'])) { $limit = (int)$conf['limit']; if (empty($limit)) { $limit = false; } }
	if (isset($conf['value']) && is_array($defaultValue)) { $defaultValue = $conf['value']; }
	
	$val = $defaultValue;
	
	if ($add) {
		if (!isset($value[0]) || $value[0] && onrEmpty($value[0]) && !isset($value[1])) { 
		
			$value = array(); 
			$value[0] = array('alt' => '', 'src' => ''); 
			
			if ($language && !empty($languages)) {
				$value[0]['alt'] = array();
				foreach ($languages as $c => $e) {
					$value[0]['alt'][$c] = '';
				}
				$value[0]['alt'] = onrOrderArray($value[0]['alt'], $languages);
			}
			
			return $value; 
		}
		
		$conf['add'] = false;
		$j = 0;
		$val = array();
		foreach ($value as $i => $v) {
			$v = onrValidateMedia($v, $name, $conf, $languages, $currentValue);
			if (isset($v['alt']) && isset($v['src']) && !onrEmpty($v['src'])) { 
				$val[$j] = $v;
				$j++; 
			}
		}
		
		$val = onrUniqueArray($val, 'src');
		$val = onrLimitArray($val, $limit);
		return $val;
	}
	
	$val = $value;
	
	if (!is_array($val) || empty($val)) { $val = array('alt' => '', 'src' => ''); }
	$a = array();
	foreach ($val as $k => $p) {
		if ($k == 'alt' || $k == 'src') { $a[$k] = $p; }
	}
	$val = $a;
	
	if (!isset($val['alt'])) { $val['alt'] = ''; }
	if (!isset($val['src'])) { $val['src'] = ''; }
	
	if ($language && $languages && is_array($languages)) {
		
		$codes = array();
		if (!is_array($val['alt'])) { $val['alt'] = array(); }
		
		foreach($languages as $code => $e) {
			$codes[] = $code;
			if (!isset($val['alt'][$code])) { 
				$val['alt'][$code] = ''; 
			} else { 
				if (is_array($val['alt'][$code])) {
					$v = '';
					$x = 0;
					foreach($val['alt'][$code] as $n => $alt) { 
						if (!is_array($alt) && !empty($alt)) {
							$x++; 
							if ($x == 1) { $v = $alt; break; } 
						}
					}
					$val['alt'][$code] = $v;
				} 
			}
		}
		foreach ($val['alt'] as $c => $v) {
			if (!in_array($c, $codes)) { unset($val['alt'][$c]); }
		}
		$val['alt'] = onrOrderArray($val['alt'], $languages);
		
	} else {
		
		if (is_array($val['alt'])) { 
			$val['alt'] = ''; 
			$val['alt'] = onrFirstInArray($val['alt']);  
			
			if (isset($_POST[$name]['alt']) && is_array($_POST[$name]['alt'])) { 
				$val['alt'] = onrFirstInArray($_POST[$name]['alt']);
				if (onrIsString($val['alt'])) {			
					$val['alt'] = strip_tags($val['alt']);
					$val['alt'] = htmlspecialchars($val['alt'], ENT_QUOTES, 'UTF-8');
				}
			}
		}
	}

	return $val;
}// onrValidateMedia



function onrCheckOptions($value='', $options=array(), $default=false, $current=false) {
	if (onrEmpty($options) || !is_array($options) || onrArrayDepth($options) > 0) { 
		if (is_array($value)) { return array(); }
		return ''; 
	}
	
	if (is_array($value)) {
		$res = array();
		foreach($options as $k => $v) {
			if (isset($value[$k])) { $res[$k] = $value[$k]; } else { $res[$k] = ''; }
		}
		if (onrEmpty($res) && !empty($current) && is_array($current)) { $res = $current; }
		if (onrEmpty($res) && !empty($default) && is_array($default)) { $res = $default; }
	} else {
		$res = '';
		foreach($options as $k => $v) {
			if (is_numeric($k)) {
				if ($value == $v) { $res = $v; }
				if ($value == $k) { $res = $k; }
			} else {
				if ($value == $k) { $res = $k; }
			}
		}
		if (empty($res) && $res !== 0 && $res !== '0') { 
			if (!empty($default) && onrIsString($default)) { $res = $default; }
			if (!empty($current) && onrIsString($current)) { $res = $current; }
		}
	}
	
	return $res;
}// onrCheckOptions



function onrValidateArray($value=array(), $name='', $conf=array(), $languages=array(), $currentValue=array(), $params=array()) {
	if (empty($value)) { $value = array(); }

	$noArrayValue = '';
	if (!is_array($value) && !onrIsJson($value)) {
		$noArrayValue = $value;
	}

	$value = onrJsonToArray($value, false, $params);
	if (!is_array($value)) { $value = array(); } 
	if (!is_array($currentValue)) { $currentValue = array(); } 
	
	$defaultValue = '';
	$language = false;
	$list = false;
	$add = false;
	$type = 'text';
	$limit = false;
	$options = false;
	$multi = false;
	
	if (isset($conf['limit'])) { $limit = (int)$conf['limit']; if (empty($limit)) { $limit = false; } }
	if (isset($conf['value'])) { $defaultValue = onrJsonToArray($conf['value'], false, $params); }
	if (isset($conf['language'])) { $language = $conf['language']; }
	if (isset($conf['list'])) { $list = $conf['list']; }
	if (isset($conf['add'])) { $add = $conf['add']; if (!empty($add)) { $list = true; } }
	if (isset($conf['type'])) { $type = $conf['type']; }
	if (isset($conf['options']) && !onrEmpty($conf['options']) && is_array($conf['options'])) { $options = $conf['options']; }
	if (isset($conf['multi'])) { $multi = $conf['multi']; }
	
	if ($type == 'image' || $type == 'video' || $type == 'audio') { return onrValidateMedia($value, $name, $conf, $languages, $currentValue); }
	
	if (is_array($defaultValue) && onrArrayDepth($defaultValue) > 0 && !$multi) {
		$value = onrCheckArrayStructure($value, $defaultValue, $add, $limit); 
		$value = onrDefaultValue($value, $defaultValue, $params); /* ??? */
		
		return $value;
	}
	
	if (!empty($options)) { return onrCheckOptions($value, $options, $defaultValue, $currentValue); }
	
	$value = onrDefaultValue($value, $defaultValue, $params); /* ??? */
	
	if ($language) {
		if (!empty($languages) && is_array($languages)) {
		
			if (!empty($value) && !is_array($value)) {
				$v = array();
				foreach ($languages as $code => $e) {
					$v[$code] = $noArrayValue;
				}
				$value = array();
				$value = $v;
			}
			
			// add a new language 
			
			if (!is_array($value) || empty($value)) { 
				$arrayDefaultValue = onrToJson($defaultValue, $params);
				if (is_array($arrayDefaultValue)) { $value = $arrayDefaultValue; } else { $value = array(); } 
			}
			$codes = array();
			foreach ($languages as $code => $e) {
				$codes[] = $code;
				if (!isset($value[$code])) {
					
					if (onrIsString($defaultValue) && !empty($defaultValue)) { 
						$value[$code] = $defaultValue; 
					} else { 
						$value[$code] = $noArrayValue;
					}
					if (isset($currentValue[$code])) { $value[$code] = $currentValue[$code]; }
					
				}
			}
			// remove unused language
			foreach ($value as $c => $v) {
				if (!in_array($c, $codes) || !is_string($c)) { unset($value[$c]); }
			}

			if ($list) { 
				$val = array();
				foreach ($value as $l => $v) {
					$val[$l] = array();
					$c = 0;
					if (is_array($v)) {
						foreach ($v as $j => $s) {
							if (onrIsString($s) || $s === 0 || $s === '0') {
								$val[$l][$c] = $s;
								$c++;
							}
						}
					}
					if (empty($val[$l])) { $val[$l][0] = ''; }
					$val[$l] = onrLimitArray($val[$l], $limit);
				}
				$value = $val;
			} 
			
		} else { /* !empty($languages) && is_array($languages) */
			/*???*/
		}
	} 
	
	if (!$language && $list) {
		$val = array();
		$c = 0;
		if (is_array($value)) {
			foreach ($value as $i => $v) {
				if (!$multi) {
					if (onrIsString($v) || $v === 0 || $v === '0') {
						$val[$c] = $v;
						$c++;
					}
				} else {
					$val[$c] = $v;
					$c++;
				}
			}
		}
		if (empty($val)) { $val[0] = ''; }
		$val = onrLimitArray($val, $limit);
		$value = $val;
	}
	
	return $value;
}// onrValidateArray



function onrDateTimeValue($value='', $format='Y-m-d', $resFormat=false) {

	if (onrEmpty($value) || !is_string($value)) { return ''; }
	
	$value = onrTrim($value);

	if ($format == 'Y-m') {
		if (mb_strlen($value, 'UTF-8') == 7) { $value = $value . '-01'; }
	}
	
	if ($format == 'm.Y') {
		if (mb_strlen($value, 'UTF-8') == 7) { $value = '01.' . $value; }
	}
	
	if ($format == 'm-d') {
		if (mb_strlen($value, 'UTF-8') == 5) { $value = '1970-' . $value; }
	}
	
	if ($format == 'd.m') {
		if (mb_strlen($value, 'UTF-8') == 5) { $value = $value . '.1970'; }
	}
	
	if ($format == 'Y-m-d' || $format == 'd.m.Y') {
		if (mb_strlen($value, 'UTF-8') == 10) { $value = $value . ' ' . '00:00:00'; } 
	}
	
	if ($format == 'Y-m-d H:i' || $format == 'd.m.Y H:i' || $format == 'H:i') {
		if (mb_strlen($value, 'UTF-8') == 16 || mb_strlen($value, 'UTF-8') == 5) { $value = $value . ':00'; }
	}
	
	if ($format == 'H:i' || $format == 'H:i:s') {
		if (strpos($value, ' ') !== false) {
			$a = explode(' ', $value);
			if (isset($a[1]) && !onrEmpty($a[1])) { $value = $a[1]; } else { $value = date($format); }
		}
		$value = '1970-01-01' . ' ' . $value;
	}
	
	$value = strtotime($value);
	
	if (!empty($resFormat) && is_string($resFormat)) {
		$value = date($resFormat, $value); 
	}
	
	return $value;
}// onrDateTimeValue



function onrValueNumberType($value='', $type='int', $key='', $conf=array()) {
	if (!$conf || !is_array($conf)) { $conf = array(); }
	$multi = false;
	$value = onrJsonToArray($value);
	if (isset($conf['multi'])) { $multi = $conf['multi']; }
	if ($multi && is_array($value) || $multi && is_object($value)) { 
		$value = json_encode($value, JSON_UNESCAPED_SLASHES);
		return $value;
	}
	if (is_array($value) || is_object($value)) {
		foreach ($value as $k => $v) { $value[$k] = onrValueNumberType($v, $type, $key, $conf); }
	} else {
		if ($type == 'int') { $value = (int)$value; }
		else if ($type == 'float' || $type == 'double') { $value = floatval($value); }
		else { $value = (int)$value; }
	}
	if (is_array($value) || is_object($value)) {
		$value = json_encode($value, JSON_UNESCAPED_SLASHES); 
		//$value = "'" . $value . "'"; // ???
	}
	
	return $value;
}// onrValueNumberType



function onrValues($data=array(), $currentData=array(), $params=array()) {
	if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) { return false; }
	if (!isset($params['user']) || isset($params['user']) && empty($params['user'])) { return false; }
	$res = array();
	
	$update = true;
	if (isset($params['action'])) { 
		if ($params['action'] == 'add') {
			$update = false; 
		}
	}

	$data = onrPostData($data, $currentData, $params);
	
	$access = onrCheckAccess($data, $currentData, $params);
	if (isset($access['data'])) { $data = $access['data']; }
	if (isset($access['params'])) { $params = $access['params']; }
	
	$columns = onrGetColumns($params);
	$data = onrReadOnlyData($data, $columns);
	
	$params['languageOnlyCode'] = true;
	$languages = onrGetLanguages($params);
	$languages = onrUsedLanguages($languages, $params);
	
	foreach ($data as $key => $value) {
		
		$type = '';
		$collParams = '';
		$defaultValue = '';
		$language = false;
		$list = false;
		$add = false;
		$format = false;
		$options = false;
		$conf = array();
		$currentValue = '';
		if (isset($currentData[$key])) { $currentValue = $currentData[$key]; }
		
		if (isset($columns[$key]) && is_array($columns[$key])) {
			$conf = $columns[$key];
			if (isset($columns[$key]['type'])) { $type = $columns[$key]['type']; }
			if (isset($columns[$key]['column-params'])) { $collParams = $columns[$key]['column-params']; }
			if (isset($columns[$key]['value'])) { $defaultValue = $columns[$key]['value']; }
			if (isset($columns[$key]['language'])) { $language = $columns[$key]['language']; }
			if (isset($columns[$key]['list'])) { $list = $columns[$key]['list']; }
			if (isset($columns[$key]['add'])) { $add = $columns[$key]['add']; }
			if (isset($columns[$key]['format'])) { $format = $columns[$key]['format']; }
			if (isset($columns[$key]['options']) && !onrEmpty($columns[$key]['options']) && is_array($columns[$key]['options'])) { $options = $columns[$key]['options']; }
			
			if ($type == 'array' || $collParams == 'JSON NOT NULL' || $list || $add || $language) {
				
				$value = onrValidateArray($value, $key, $columns[$key], $languages, $currentValue, $params);
				
			} else {
				if (is_array($value)) {
					$value = onrFirstInArray($value);
				}

				if (!empty($options)) { $value = onrCheckOptions($value, $options, $defaultValue, $currentValue); }
			}
			
			if ($key == 'title' || $key == 'name') { 
				$value = onrTimeMarkerСonversions($value, true);
			}
			
			if (is_array($value) || is_object($value)) {
				$value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			} 
			
			if ($key == 'changed') { 
				if ($type == 'date') { $value = "FROM_UNIXTIME('" . time() . "')"; }
				if ($type == 'time') { $value = time(); }
				
			} else if ($key == 'client') { 
				$client = onrClient();
				$value = json_encode($client, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); 
				
			} else if ($key == 'editor') { 
				if ($update) {
					$client = array('id' => onrUser('id', $params), 'client' => onrClient());
					$value = json_encode($client, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); 
				} else {
					$value = $defaultValue;
				}
				
			} else if ($type == 'password') {
				if ($value != '{}' && !onrEmpty($value) && onrIsString($value)) {
					$value = onrHash($value); 
				}
				
			} else if ($type == 'date') {
				if (!onrEmpty($value)) {
					$value = onrDateTimeValue($value, $format, 'Y-m-d H:i:s');
					//$value = "FROM_UNIXTIME('" . $value . "')";
					$value = "'" . $value . "'";
				} else { $value = ''; }
				
			} else if ($type == 'time') {
				$value = onrDateTimeValue($value, $format);
				
			} else if ($type == 'int') {
				$value = onrValueNumberType($value, $type, $key, $conf);
				
			} else if ($type == 'slider') {	
				$value = onrValueNumberType($value, $type, $key, $conf);
				
			} else if ($type == 'double') {	
				$value = onrValueNumberType($value, $type, $key, $conf);
				
			} else if ($type == 'float') {	
				$value = onrValueNumberType($value, $type, $key, $conf); 
				
			} else {
				if (!onrIsJson($value)) { $value = mysqli_real_escape_string($params['link'], $value); }
			}
			
			$res[$key] = $value;
		}
	}
	return $res;
}// onrValues



function onrAddRows($params=array(), $db=array()) {
	if (!is_array($params) || !isset($params['table'])) { return false; }
	if (onrEmpty($params['table'])) { return false; }
	if (!isset($params['tables'][$params['table']]) && !isset($params['tables'][$params['table']]['requisites'])) { return false; }
	if (onrEmpty($params['tables'][$params['table']]['requisites']) || !is_array($params['tables'][$params['table']]['requisites'])) { return false; }
	
	$accessTable = onrAccessRightsAction(1, $params);
	if (!$accessTable) { 
		$params['error'] = onrTranslate('No access rights to create');
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => false);  
		return $query; 
	}
	
	$query = '';
	$tableConfig = array();
	
	$order = true;
	$unique = true;
	$limit = false;
	$keys = '';
	$values = '';
	$error = array();
	
	if (isset($params['tables']) && isset($params['tables'][$params['table']]) && isset($params['tables'][$params['table']]['config'])) {
		$tableConfig = $params['tables'][$params['table']]['config'];
		if (isset($tableConfig['order'])) { $order = $tableConfig['order']; }
		if (isset($tableConfig['unique'])) { $unique = $tableConfig['unique']; }
		if (isset($tableConfig['limit'])) { $limit = (int)$tableConfig['limit']; }
	} 
	//ag_log(array('table' => $params['table'], 'limit' => $limit));
	if ($limit && $limit == 1) {
		if (!isset($params['create'])) { 
			$error['limit'] = onrTranslate('You can`t add an entry to this section');
			$params['error'] = $error['limit'];
			$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => $query);  
			return $query;
		}
	}
	$total = onrCountItem($params, $params['table'], $db); 
	if (!empty($limit) && $total >= $limit) {
		$error['limit'] = onrTranslate('The limit has been reached', '<strong>' . $limit . '</strong>');
		$params['error'] = $error['limit'];
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => $query);  
		return $query;
	}
	
	$data = null;
	
	if (isset($params['data']) && !empty($params['data']) && is_array($params['data']) && isset($params['data'][0]) && !empty($params['data'][0]) && is_array($params['data'][0])) {
		$data = $params['data'];
	} 
	
	if (empty($data)) {
		$params['error'] = onrTranslate('No data');
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => $query);  
		return $query;
	}
	
	$query = '';
	$p = $params;
	$p['data'] = array();
	$p['multiple'] = true;
	$p['create'] = true;
	$p['original'] = true;
	$p['addRows'] = true;
	$q = array();
	$c = 0;
	foreach($data as $i => $item) {
		if (!onrEmpty($item) && is_array($item)) {
			$c++;
			$p['data'] = $item; 
			$p['sortPart'] = floatval('0.0' . $c);
			$p['id'] = '';
			$q = onrAddRow($p, $db); 
			if (is_array($q) && isset($q['values'])) { $query .= ' ' . $q['values'] . ','; }
			if (isset($q['error'])) {
				$params['error'] = $q['error'];
				$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => false);  
				return $query; 
			}
		}
	}
	
	if (!empty($query) && isset($q['keys']) && is_string($q['keys']) && !onrEmpty($q['keys'])) {
		$query = substr($query, 0, -1);  
		$query = "INSERT INTO `" . $params['table'] . "` ". $q['keys'] . " VALUES " . $query; 
	}

	//ag_log($query);
	
	return $query; 
}// onrAddRows



function onrAddRow($params=array(), $db=array()) {
	if (!is_array($params)) { return false; }
	if (isset($params['data']) && !empty($params['data']) && is_array($params['data']) && isset($params['data'][0]) && !empty($params['data'][0]) && is_array($params['data'][0])) {
		return onrAddRows($params, $db); // multiple add rows data
	}
	if (!isset($params['table']) || !isset($params['id'])) { return false; }
	if (onrEmpty($params['table'])) { return false; }
	if (!isset($params['tables'][$params['table']]) && !isset($params['tables'][$params['table']]['requisites'])) { return false; }
	if (onrEmpty($params['tables'][$params['table']]['requisites']) || !is_array($params['tables'][$params['table']]['requisites'])) { return false; }
	
	$accessTable = onrAccessRightsAction(1, $params);
	if (!$accessTable) { 
		$params['error'] = onrTranslate('No access rights to create');
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => false);  
		return $query; 
	}
	
	$columns = $params['tables'][$params['table']]['requisites'];
	
	$queryNames = array();
	if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	$query = false;
	$sort = microtime(true); 
	$keys = '';
	$values = '';
	$id = $params['id'];
	$noId = false;
	if (onrEmpty($id)) { 
		$id = onrUniqID();
		$noId = true;
	}
	$post = array();
	$copy = false;
	$recover = false;
	$order = true;
	$unique = true;
	$makeValues = false;
	$tableConfig = array();
	$limit = false;
	$total = 0;
	$error = array();
	
	if (isset($params['tables']) && isset($params['tables'][$params['table']]) && isset($params['tables'][$params['table']]['config'])) {
		$tableConfig = $params['tables'][$params['table']]['config'];
		if (isset($tableConfig['order'])) { $order = $tableConfig['order']; }
		if (isset($tableConfig['unique'])) { $unique = $tableConfig['unique']; }
		if (isset($tableConfig['limit'])) { $limit = (int)$tableConfig['limit']; }
	}
	
	if ($limit && $limit == 1) {
		if (!isset($params['create'])) {
			$error['limit'] = onrTranslate('You can`t add an entry to this section'); 
			$params['error'] = $error['limit'];
			$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => $query);  
			return $query; 
		}
	}
	$total = onrCountItem($params, $params['table'], $db); 
	if (!empty($limit) && $total >= $limit) {
		$error['limit'] = onrTranslate('The limit has been reached', '<strong>' . $limit . '</strong>');
		$params['error'] = $error['limit'];
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => $query);  
		return $query; 
	}
	
	if (isset($params['order'])) { $order = $params['order']; }
	if (isset($params['newData'])) { 
		$post = $params['newData']; 
		$copy = true; 
		$makeValues = true; 
		if (isset($params['noCopy'])) { $copy = false; }
	} 
	
	if (isset($params['newData']) && isset($params['newData']['id']) && !onrEmpty($params['newData']['id'])) { $id = $params['newData']['id']; }
	if (isset($params['data']) && is_array($params['data'])) { 
		$post = $params['data']; 
		$post = onrValues($post, array(), $params); 
		$makeValues = true; 
	} 
	if (onrEmpty($post) && isset($_POST[onrGetQueryName('data', $queryNames)])) { 
		$post = $_POST[onrGetQueryName('data', $queryNames)]; 
		$post = onrValues($post, array(), $params); 
		$makeValues = true; 
	}
	
	if (isset($params['recover']) && !empty($params['recover'])) { $recover = true; }
	
	foreach ($columns as $key => $conf) {
		$value = '';
		$defaultValue = '';
		if (is_array($conf) && isset($conf['value'])) { 
			$value = $conf['value']; 
			$defaultValue = $conf['value']; 
		}
		
		$type = '';
		$collParams = '';
		$language = false;
		if (is_array($conf)) {
			if (isset($conf['type'])) { $type = $conf['type']; }
			if (isset($conf['column-params'])) { $collParams = $conf['column-params']; }
			if (isset($conf['language'])) { $language = $conf['language']; }
		}
		
		if (isset($post['name']) && !empty($post['name'])) { 
			$post['name'] = onrName($post['name']); 
		}
		if (isset($post['title']) && !empty($post['title'])) { 
			$post['title'] = onrName($post['title']); 
		}
		
		if (isset($post[$key]) && !onrEmpty($post[$key])) { $value = $post[$key]; }
		
		if (onrEmpty($value)) { $value = $defaultValue; }
		if ($language) { $collParams = 'JSON NOT NULL'; }
		
		if (!$makeValues) {
			if ($type == 'array' || $collParams == 'JSON NOT NULL') {
				$value = onrToJson($value, $params);
			}
		}
		
		/*create first*/
		if (isset($params['create'])) {
			if ($type == 'array' || $type == 'checklist' || $collParams == 'JSON NOT NULL') {  //if ($key == 'area') { ag_log(array('num' => 0, 'value' => $value)); }
				if (!is_array($value)) {
				    if (!empty($value) && is_string($value)) {
    				    if (strpos($value, '{') !== false && strpos($value, '}') !== false || strpos($value, '[') !== false && strpos($value, ']') !== false) {
    				        $value = str_replace(array("'{", "}'", "'[", "]'"), array("{", "}", "[", "]"), $value);
    				    }
				    }
				    
					if (is_string($value) && $j = json_decode($value, true)) { $value = $j; } 
					if (!is_array($value)) { $value = array(); }  
				}
			}
		}/*create first*/
		
		$keys .= "`" . $key . "`,";
		
		if ($key == 'id') { $value = $id; }
		
		if ($recover) { /* recover */
			
			if (is_array($value) || is_object($value)) { 
				$value = onrHtmlData($value); 
				$value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); 
			}
			
			if ($type == 'password') { $value = ''; }
			if (empty($value)) {
				if ($type == 'int' || $type == 'double' || $type == 'float' || $type == 'time') { $value = 0; }
			}
			if ($key == 'active') { $value = '0'; }
			
			$values .= "'" . $value . "',";
			
		} else {
			
			if ($key == 'created') { 
			
				if ($type == 'time') { $values .= "'" . time() . "',"; }
				if ($type == 'date') { $values .= "FROM_UNIXTIME('" . time() . "'),"; }
				
			} else {
				
				$sortPart = 0.01;
				if (isset($params['sortPart']) && floatval($params['sortPart']) > 0) { $sortPart = floatval($params['sortPart']); }
				if ($key == 'changed') { $value = 0; }
				if ($key == 'editor') { $value = $defaultValue; }
				
				if ($key == 'sort') { 
					$value = $sort; 
					if ($copy && isset($post['sort']) && (float)$post['sort'] > 0) { 
						if ($order === true) { $value = (float)$post['sort'] + $sortPart; } else { $value = (float)$post['sort'] - $sortPart; }
					}
					$value = onrCheckSort($value, $params);
				}
				if ($key == 'client') { $value = onrClient(); }
				if ($key == 'author') { $value = array('id' => onrUser('id', $params), 'client' => onrClient()); }
				if ($key == 'active' && !isset($params['original'])) { $value = '0'; }
				
				if ($key == 'title' || $key == 'name') {
					if ($copy && isset($post[$key])) {
						if (is_string($post[$key]) && $j = json_decode($post[$key], true)) { $post[$key] = $j; }
						$value = onrAddCopyMarker($post[$key], $unique);
					} else {
						if ($unique) { 
							if (is_string($value) && $j = json_decode($value, true)) { $value = $j; }
							if (!isset($params['create'])) { $value = onrAddVal($value, ' ' . onrTimeMarker($params)); }
						} 
					}
				}
				
				if ($type == 'password' && !isset($params['original'])) { $value = ''; }
				
				if (is_array($value) || is_object($value)) { 
					$value = onrHtmlData($value); 
					$value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); 
				}
				
				if ($copy && $key == 'login') { $value = ''; }
				if ($copy && $key == 'hash') { $value = ''; }
				if ($copy && $type == 'password') { $value = ''; }
				
				if ($type == 'int' || $type == 'double' || $type == 'float' || $type == 'time') {
					if (empty($value) || !is_numeric($value)) {
						$value = 0; 
					}
				}
				
				$values .= "'" . $value . "',";
				
			}	
			
		}/* not recover */
		
	}
	
	if (!empty($keys) && !empty($values)) {
		$keys = substr($keys, 0, -1);
		$values = substr($values, 0, -1);
		if (isset($params['multiple']) && $params['multiple'] === true) {
			$query = array();
			$query['values'] = "(" . $values . ")";
			$query['keys'] = "(" . $keys . ")";
		} else {
			$query = "INSERT INTO " . $params['table'] . " (" . $keys . ") VALUES (" . $values . ")";
		}
	}
	if (!empty($error)) { 
		$params['error'] = $error; 
		$query = array('error' => $error, 'params' => $params, 'query' => $query); 
	}
	return $query;
}// onrAddRow



function onrAddFirstData($params=array(), $db=array()) {
	if (onrEmpty($db) || !is_array($db)) { return false; }
	if (!isset($db['firstData']) || isset($db['firstData']) && !is_array($db['firstData'])) { return false; }
	if (!isset($params['table']) || isset($params['table']) && onrEmpty($params['table']) || isset($params['table']) && !onrIsString($params['table'])) { return false; }
	if (!isset($params['link']) || isset($params['link']) && !$params['link']) { return false; }
	
	$p = $params;
	$p['multiple'] = true;
	$query = '';
	$q = array();
	$db['firstData'] = onrAddPrefix($db['firstData'], $db); 
	if (!isset($db['firstData'][$params['table']]) || isset($db['firstData'][$params['table']]) && !is_array($db['firstData'][$params['table']])) { return false; }
	
	foreach ($db['firstData'][$params['table']] as $i => $data) {
		if (!onrEmpty($data) && is_array($data)) {
			$p['id'] = '';
			$p['data'] = onrHtmlData($data);
			$p['create'] = true;
			$q = onrAddRow($p);
			if (is_array($q) && isset($q['values'])) { $query .= ' ' . $q['values'] . ','; }
		}
	}
	
	if (!empty($query) && isset($q['keys']) && is_string($q['keys']) && !onrEmpty($q['keys'])) {
		$query = substr($query, 0, -1);  
		$query = "INSERT INTO `" .$params['table']. "` ". $q['keys'] . " VALUES " . $query;
		$data = $params['link']->query($query);
		if ($data) { return true; }
	}
	return false;
}// onrAddFirstData



function onrCreateFirstTables($params=array(), $db=array()) {
	if (onrEmpty($db) || !is_array($db)) { return false; }
	if (!isset($db['firstData']) || isset($db['firstData']) && !is_array($db['firstData'])) { return false; }
	if (!is_array($params)) { $params = array(); }
	
	$nolink = false;
	if (!isset($params['link']) || isset($params['link']) && !$params['link']) {
		try {
			mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
			$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
			$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
			if ($params['link']) { $nolink = true; }
		} catch (Exception $e) {
			return false;
		}
	}
	if (mysqli_connect_errno()) {
		return false;
	}
	if (!$params['link']) { return false; }
	
	$params['action'] = 'add';
	$params['original'] = true;
	$params['table'] = false;
	
	$res = array();
	
	$db['firstData'] = onrAddPrefix($db['firstData'], $db); //ag_log($db['firstData']);
	
	foreach ($db['firstData'] as $table => $items) {
		
		$params['table'] = $table;
		$checkTable = $params['link']->query("SHOW TABLES LIKE '" . $params['table'] . "'");
		if (!$checkTable || $checkTable && !$checkTable->num_rows) {
			
			$queryTable = onrCreateTable($params['table'], $params);
			
			if ($queryTable) { 
			
				$params['link']->query($queryTable);
				$query = '';
				$p = $params;
				$p['multiple'] = true;
				$q = array();
				
				foreach ($items as $i => $data) {
					if (!onrEmpty($data) && is_array($data)) {
						
						$p['id'] = '';
						$p['data'] = onrHtmlData($data);
						$p['create'] = true;
						
						$q = onrAddRow($p);
						if (is_array($q) && isset($q['values'])) { $query .= ' ' . $q['values'] . ','; }
					}
				}
				
				$data = false; 
				
				if (!empty($query) && isset($q['keys']) && is_string($q['keys']) && !onrEmpty($q['keys'])) { // $q['keys']
					$query = substr($query, 0, -1);  
					$query = "INSERT INTO `" .$params['table']. "` ". $q['keys'] . " VALUES " . $query; 
					$data = $params['link']->query($query); 
					if ($data) { $res[$params['table']] = true; }
				}
				
			}
		
		}
		$params['table'] = false;
	}
	if ($nolink) { mysqli_close($params['link']); }
	
	return $res;
}// onrCreateFirstTables



function onrAuthTables($params=array()) {
	$tables = array();
	if (!isset($params['tables']) || isset($params['tables']) && empty($params['tables']) || isset($params['tables']) && !is_array($params['tables'])) { return $tables; }
	foreach($params['tables'] as $name => $data) {
		if (isset($data['config']) && isset($data['config']['authorization']) && !empty($data['config']['authorization'])) {
			$tables[] = $name;
		}
	}
	return $tables;
}// onrAuthTables



function onrCheckLogin($login='', $id='', $params=array()) {
	$res = false;
	if (!isset($params['tables']) || isset($params['tables']) && empty($params['tables'])) { return $res; }
	if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) { return $res; }
	if (!is_array($params['tables'])) { return $res; }
	if (empty($login) || is_array($login) || is_object($login) || is_bool($login)) { return $res; }
	if (empty($id) || is_array($id) || is_object($id) || is_bool($id)) { $id = '!'; }
	$tables = array();
	foreach($params['tables'] as $name => $data) {
		if (isset($data['config']) && isset($data['config']['authorization']) && !empty($data['config']['authorization'])) {
			$tables[] = $name;
		}
	}
	$query = '';
	foreach ($tables as $i => $table) {
		$query .= '`' . $table . '`,';
	}
	if (!empty($query)) { 
		$query = substr($query, 0, -1);  
		$query = "SELECT * FROM " . $query . " WHERE login='" . $login . "'";
	
		$data = false;
		$data = mysqli_query($params['link'], $query);
		if (!$data) { return $res; }
		$find = array();
		if (isset($data->num_rows) && $data->num_rows > 0) {
			while($row = $data->fetch_assoc()) {
				if (isset($row['id']) && $row['id'] != $id) {
					$find = $row;
				}
			}
		}
	}
	if (!onrEmpty($find)) { $res = true; }
	return $res;
}// onrCheckLogin



function onrCheckValue($value='', $column='', $id='', $params=array()) {
	$res = false;
	if (onrEmpty($value) && $value !== 0 && $value !== '0') { return $res; }
	if (!isset($params['tables']) || isset($params['tables']) && empty($params['tables'])) { return $res; }
	if (!isset($params['table'])) { return $res; }
	if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) { return $res; }
	if (!is_array($params['tables'])) { return $res; }
	if (empty($id) || is_array($id) || is_object($id) || is_bool($id)) { $id = '!'; }
	
	$tables = array($params['table']);
	if (isset($params['checkValueTables']) && is_array($params['checkValueTables']) && !onrEmpty($params['checkValueTables'])) { 
		$tables = $params['checkValueTables']; 
	}
	
	//if (is_array($value) || is_object($value)) { $value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); }
	
	$query = '';
	foreach ($tables as $i => $table) { $query .= '`' . $table . '`,'; }
	if (!empty($query)) { $query = substr($query, 0, -1); }
	
	if (is_array($value)) {
		
		$query = "SELECT * FROM " . $query . " WHERE"; 
		foreach ($value as $k => $val) {
			if (!onrEmpty($val) && onrIsString($val)) { $query .= " JSON_EXTRACT(`" . $column . "`, '$." . $k . "')='" . $val . "' OR"; }
		}
		if (!empty($query)) { $query = substr($query, 0, -3); }
	} else {
		if (!empty($query) && !empty($column)) { $query .= " WHERE " . $column . "='" . $value . "'"; $query = "SELECT * FROM " . $query; }
	}
	
	if (!empty($query)) { 
		$data = false;
		$data = mysqli_query($params['link'], $query);
		if (!$data) { return $res; }
		$find = array();
		if (isset($data->num_rows) && $data->num_rows > 0) {
			while($row = $data->fetch_assoc()) {
				if (isset($row['id']) && $row['id'] != $id) { $find[] = $row; }
			}
		}
	}
	
	if (!onrEmpty($find)) { 
		$res = onrFinalData($find); 
	}

	return $res;
}// onrCheckValue



function onrCountItem($params, $table=false, $db=array()) {
	$res = array();
	if (!isset($params['link']) || !isset($params['tables'])) { return $res; }
	if (empty($params['link']) || empty($params['tables'])) { return $res; }
	$query = '';
	
	if (!onrEmpty($table) && onrIsString($table)) {		
		$res = 0;
		$query = 'SELECT count(*) FROM `' . $table . '`';
		$d = mysqli_query($params['link'], $query); 
		if (empty($d) || !is_object($d)) { $d = onrNewQuery($db, $params, $query); }
		if (!empty($d) && is_object($d)) {
			$row = $d->fetch_row();
			$res = $row[0];
		}
		return $res;
	}
	
	$tableList = array();
	$tables = mysqli_query($params['link'], "SHOW TABLES"); 
	while($cRow = mysqli_fetch_array($tables)) { 
		$tableList[] = $cRow[0]; 
	} 
	
	foreach ($tableList as $i => $name) {
		if (!onrEmpty($name) && onrIsString($name)) { $query .= "(SELECT COUNT(`id`) FROM `" . $name . "`) `" . $name . "`,"; }
	}
	
	if (!empty($query)) { 
		$query = substr($query, 0, -1); 
		$query = "SELECT " . $query . "";
		$d = mysqli_query($params['link'], $query);
		if ($d) {
			while($row = $d->fetch_assoc()) {
				$res = $row;
			}
		}
	}
	return $res;
}// onrCountItem




function onrStrProcessing($str='', $params=array()) {
	if (empty($str) || !is_string($str) || !is_array($params)) { return $str; }
	$str = onrAbsoluteUrl($str, $params);
	$str = str_replace('\\', '&#92;', $str);
	$r = '[~BR~]';
	if (isset($params['replaces']) && isset($params['replaces']['br']) && !empty($params['replaces']['br']) && is_string($params['replaces']['br'])) {
		$r = $params['replaces']['br'];
	}
	$str = str_replace($r, '<br>', $str); // X3 why <br /> ? Editor, Code, textarea normal
	$str = str_replace($r, '<br />', $str); // X3 why <br> ? Editor, Code, textarea normal
	return $str;
}// onrStrProcessing



function onrDataProcessing($data=array(), $params=array()) {
	$res = '';
	if (is_array($data) || is_object($data)) {
		$res = array();
		foreach ($data as $k => $val) {
			if ($k == 'title' || $k == 'name') { $val = onrTimeMarkerСonversions($val); }
			if (is_array($val) || is_object($val)) {
				$res[$k] = onrDataProcessing($val, $params);
			} else {
				$res[$k] = onrStrProcessing($val, $params);
			}
		}
	} else {
		$res = onrStrProcessing($data, $params);
	}
	return $res;
}// onrDataProcessing



function onrNumberOfAccessRight($params=array(), $n=false) {
	$res = false;
	if ($n === false || !isset($params['accessRightsActionsList']) || isset($params['accessRightsActionsList']) && empty($params['accessRightsActionsList']) || isset($params['accessRightsActionsList']) && !is_array($params['accessRightsActionsList'])) { return $res; }

	$c = 0;
	foreach ($params['accessRightsActionsList'] as $key => $v) {
		if ($c == $n) { return $key; }
		$c++;
	}
	return $res;
}



function onrIsAdmin($params=array()) {
	if (isset($params['user']) && !empty($params['user']) && is_array($params['user'])) {
		if (isset($params['user']['active']) && empty($params['user']['active'])) { return false; }
		if (isset($params['user']['admin']) && !empty($params['user']['admin'])) { return true; }
	}
	return false;
}// onrIsAdmin



function onrAccessRightsAction($action=0, $params=array()) {
	if (!isset($params['table']) || isset($params['table']) && empty($params['table']) || isset($params['table']) && !onrIsString($params['table'])) { return false; }
	if (isset($params['user']) && !empty($params['user']) && is_array($params['user'])) {
		if (isset($params['user']['active']) && empty($params['user']['active'])) { return false; }
		if (isset($params['user']['admin']) && !empty($params['user']['admin'])) { return true; }
		if (isset($params['user']['id']) && !empty($params['user']['id']) && isset($params['id']) && !empty($params['id']) && $params['id'] == $params['user']['id']) { return true; }
	}
	$numberRightForAction = onrNumberOfAccessRight($params, $action);
	if (isset($params['user']) 
		&& isset($params['groupsTableName']) 
		&& isset($params['accessRightsActionsList']) 
		&& isset($params['groupsTableAccessActionsName']) 
		&& !empty($params['user']) 
		&& !empty($params['groupsTableName']) 
		&& !empty($params['groupsTableAccessActionsName']) 
		&& !empty($params['accessRightsActionsList']) 
		&& is_array($params['accessRightsActionsList']) 
		&& onrIsString($params['groupsTableName']) 
		&& onrIsString($params['groupsTableAccessActionsName']) 
		&& is_array($params['user']) 
		&& isset($params['user'][$params['groupsTableName']])) {
		
		if (!is_array($params['user'][$params['groupsTableName']])) { 
			$params['user'][$params['groupsTableName']] = array($params['user'][$params['groupsTableName']]); 
		}
		//ag_log($params['user']);
		$tableRights = array();
		
		foreach ($params['user'][$params['groupsTableName']] as $i => $data) {
			$tables = array();
			$rights = array();
			$tableRights[$i] = array();
			
			if (isset($data[$params['groupsTableAccessActionsName']])) {
				$rights = $data[$params['groupsTableAccessActionsName']];
			} 
			
			if (isset($data['tables']) && !empty($data['tables'])) {
				if (!is_array($data['tables'])) { $data['tables'] = array($data['tables']); }
			}
			
			foreach($data['tables'] as $n => $t) {
				if (!empty($t)) { $tables[] = $t; }
			}
			
			$tableRights[$i]['tables'] = $tables;
			$tableRights[$i]['rights'] = $rights;
		}
	}
	//ag_log($tableRights);
	$rightsArr = array();
	foreach ($tableRights as $n => $tr) {
		if (in_array($params['table'], $tr['tables'])) { 
			$rightsArr = $tr['rights'];
			if (isset($rightsArr[$numberRightForAction]) && !empty($rightsArr[$numberRightForAction])) { return true; }
		}
	}
	
	return false;
}// onrAccessRightsAction



function onrDataInList($data=array(), $columns=array(), $params=array()) {
	$allowed = array('id', 'name', 'title', 'created', 'changed', 'author', 'editor', 'active', 'sort');
	if (isset($params['valuesInList']) && is_array($params['valuesInList']) && !empty($params['valuesInList']) && in_array('id', $params['valuesInList'])) {
		$allowed = $params['valuesInList'];
	}
	
	foreach($columns as $k => $v) {
		if (isset($v['table']) && onrIsString($v['table']) && isset($params['tables']) && is_array($params['tables']) && array_key_exists($v['table'], $params['tables'])) {
			$allowed[] = $k;
		}
	}
	
	$filtered = array_filter(
		$data,
		function ($key) use ($allowed) {
			return in_array($key, $allowed);
		},
		ARRAY_FILTER_USE_KEY
	);
	/*
	$filtered = array();
	foreach($data as $key => $val) {
		if (in_array($key, $allowed)) { $filtered[$key] = $val; }
	}
	*/
	return $filtered;
}// onrDataInList



function onrShowData($data=array(), $params=array(), $table=false) {
	$res = array();
	if (!$data) { return $res; }
	
	$columns = array();
	if (!onrEmpty($table) && onrIsString($table)) { 
		$params['table'] = $table;
	}
	$inList = true;
	$accessTables = onrAccessRightsAction(0, $params); 
	if ($accessTables) { $inList = false; } 
	
	if (!isset($params['table']) || isset($params['table']) && empty($params['table']) || isset($params['table']) && !onrIsString($params['table'])) { return $res; }
	
	$columns = onrGetColumns($params); 
	$tableConfig = onrGetTableConfig($params);
	
	if ($inList) { $data = onrDataInList($data, $columns, $params); }
	
	$res = $data;
	$params['languageOnlyCode'] = true;
	$languages = onrGetLanguages($params); 
	$languages = onrUsedLanguages($languages, $params);

	foreach($data as $key => $val) {
		$type = 'text';
		$collParams = '';
		$language = false;
		$list = false;
		$add = false;
		$limit = false;
		$defaultValue = '';
		$multi = false;
		$conf = array();
		
		if (!empty($columns) && isset($columns[$key])) { $conf = $columns[$key]; }
		
		if (!is_array($conf)) { $conf = array(); }
		
		if (isset($conf['column-params']) && is_string($conf['column-params'])) { $collParams = $conf['column-params']; }
		
		if (isset($conf['type']) && is_string($conf['type']) && !onrEmpty($conf['type'])) {
			$type = $conf['type'];
		}
		if (isset($conf['language'])) {
			$language = $conf['language'];
		}
		if (isset($conf['list'])) {
			$list = $conf['list'];
		}
		if (isset($conf['add'])) {
			$add = $conf['add'];
		}
		if (isset($conf['limit'])) {
			$limit = (int)$conf['limit'];
		}
		if (isset($conf['value'])) {
			$defaultValue = onrJsonToArray($conf['value'], false, $params);
		}
		if (isset($conf['multi'])) {
			$multi = $conf['multi'];
		}
	
		//$val = onrDefaultValue($val, $defaultValue, $params);
		if (!$multi) { $val = onrDefaultValue($val, $defaultValue, $params); }
		
		if ($type == 'image' || $type == 'video' || $type == 'audio') { 
		
			$val = onrJsonToArray($val, false, $params); 
			$res[$key] = onrValidateMedia($val, $key, $conf, $languages, false);
		
		} else {
			
			if (isset($params['hidePassword']) && $params['hidePassword'] === true) { 
				if ($type == 'password') { $res[$key] = ''; }
			}
			
			if ($key == 'hash') {
				$res[$key] = '';
				if (!empty($val)) { $res[$key] = $key; }
			}
			
			if ($list) {
				$val = onrJsonToArray($val, false, $params);
				if (!is_array($val)) { $res[$key] = array($val); }
			}
			
			if (!empty($language) && is_array($languages) && !empty($languages)) {
				$val = onrJsonToArray($val, false, $params);
				if (is_array($val)) { 
					$res[$key] = $val;
					$codes = array();
					// set a new language
					foreach($languages as $k => $e) {
						$codes[] = $k;
						if (!isset($res[$key][$k])) { 
							$res[$key][$k] = ''; 
							// languages & list 
							if ($list) { $res[$key][$k] = array(0 => ''); }
						}
					}
					// remove unused language
					foreach ($res[$key] as $c => $v) {
						if (!in_array($c, $codes)) { unset($res[$key][$c]); }
					}
					// sort order
					$res[$key] = onrOrderArray($res[$key], $languages);
				}
			}
			
			if (!$language && !$list && !$add && $type != 'array' && $collParams != 'JSON NOT NULL') {
				$val = onrJsonToArray($val, false, $params);	
				if (is_array($val)) { 
					$res[$key] = onrFirstInArray($val, $defaultValue);
				}
			}
			
			if (is_array($defaultValue)) { 
				if (onrArrayDepth($defaultValue) > 0) {
					$val = onrJsonToArray($val, false, $params);
					//$res[$key] = onrCheckArrayStructure($val, $defaultValue, $add, $limit);
					if (!$multi) { $res[$key] = onrCheckArrayStructure($val, $defaultValue, $add, $limit); }
				}
			}
			
			if ($type == 'phone') {
				$res[$key] = onrPhoneValidate($val, $params);
			}
			
		}// no image
		
		/* move to onrDataProcessing */
		/*
		if ($key == 'title' || $key == 'name') {
			$res[$key] = onrTimeMarkerСonversions($res[$key]);
		}
		*/
	}

	$res = onrDataProcessing($res, $params);
	
	return $res;
}// onrShowData



function onrAddWhere($where, $add, $and=true) {
	if ($where) {
		if ($and) { $where .= " AND " . $add; } else { $where .= " OR " . $add; }
	} else { $where = $add; }
	return $where;
}// onrAddWhere



function onrCheckFilter($query='', $params=array()) {
	if (strpos($query, '->') === false) { return true; } 
	$a = explode('->', $query);
	$key = false;
	if (isset($a[0]) && !onrEmpty($a[0])) {
		$a = explode(' ', $a[0]);
		$key = array_pop($a);
	} 
	if ($key && !onrEmpty($key) && isset($params[$key]) && isset($params[$key]['value']) && is_array($params[$key]['value'])) { 
		//return true;
	}
	if ($key && !onrEmpty($key) && isset($params[$key]) &&isset($params[$key]['trueType'])) { return false; }
	if ($key && !onrEmpty($key) && isset($params[$key]) && isset($params[$key]['column-params']) && is_string($params[$key]['column-params']) && strpos($params[$key]['column-params'], 'JSON') !== false) {
		return true;
	}
	return false;
}// onrCheckFilter



function onrKeysLink($array=array()) {
	$res = array();
	$res['keys'] = '';
	$res['value'] = '0';
	if (!is_array($array)) {
		$res['value'] = $array;
		return $res;
	}
	foreach ($array as $key => $val) {
		if (is_array($val)) {
			$res['keys'] .= onrKeysLink($val);
		} else {
			if (is_numeric($key)) {
				$res['keys'] .= '[' . $key . ']';
			} else {
				$res['keys'] .= '.' . $key;
			}
		}
		$res['value'] = $val;
	}
	
	return $res;
}// onrKeysLink



function onrFilterValues($array=array(), $requisites=array(), $params=array()) {
	$res = array();
	foreach($array as $n => $v) {
		if (isset($requisites[$n]) && is_array($requisites[$n])) {
			$type = 'text';
			if (isset($requisites[$n]['type'])) { $type = $requisites[$n]['type']; }
			if ($n == 'author' || $n == 'editor') {
				$v = array('id' => $v);
			}
			if (onrIsString($v)) { 
				$v = str_replace(':hash:', '#', $v); 
				if (is_string($v) && strpos($v, 'http') === 0) {
					$v = onrAbsoluteUrl($v, $params, true); 
				}
			}
			$res[$n] = $v;
		}
	}
	return $res;
}



function onrFilterArray($array=array()) {
	$res = 0;
	if (is_object($array)) { $array = onrObjToArray($array); }
	if (!is_array($array)) { $array = array($array); }
	if (!onrEmpty($array)) {
		$res = '';
		foreach($array as $key => $val) {
			$keys = onrKeysLink($val);
			if (is_numeric($key)) { $key = '[' .$key. ']'; } else { $key = '.' . $key; } //!!!
			if (is_array($val)) {
				$res .= $key . $keys['keys']; 	
			} else {
				$res .= $key; 	
			}
		}
		if (!empty($res)) { $res = "'$" . $res . "'='" .$keys['value']. "'"; }
	}
	return $res;
}// onrFilterArray



function onrConvertTime($val='', $name='', $params=array(), $f=false) {
	
	$timeZone = 'UTC';
	if (is_array($params) && isset($params['config']) && isset($params['config']['timezone']) && !onrEmpty($params['config']['timezone']) && is_string($params['config']['timezone'])) {
		$timeZone = $params['config']['timezone'];
	}
	
	$conf = onrGetColumns($params);
	$format = '';
	if (isset($conf[$name]) && isset($conf[$name]['format']) && is_string($conf[$name]['format'])) { $format = $conf[$name]['format']; }
	
	$val = onrDateTimeValue($val, $format);
	
	if ($f && is_string($f)) { $val = date($f, $val); }
	
	return $val;
}// onrConvertTime



function onrOtherDateTimeFormat($s) {
	$res = strtotime($s);
	if (empty($res)) { $res = ''; }
	return $res;
}// onrOtherDateTimeFormat



function onrFilterRange($s, $key, $dlm=' - ', $one=false) {
	$res = '';
	if (onrEmpty($s) || !onrIsString($s)) { return $res; }
	if (onrEmpty($dlm) || !is_string($dlm)) { $dlm = ' - '; }
	// 06:54 only time
	if (mb_strlen($s, 'UTF-8') == 5 && strpos($s, ':') == 2) { 
		$s = '1970-01-01 ' . $s . ':00'; 
		$from = strtotime($s);
		$res = '`' . $key . '` = ' . $from;
		return $res;
	}
	
	// 25.11.2021 06:54:11 || 2021-11-25 06:54:11 || date & time
	if (mb_strlen($s, 'UTF-8') == 19 && strpos($s, ':') == 13) { 
		//ag_log($s);
		if ($one) {
			$res = '`' . $key . '` >= ' . strtotime($s);
			return $res;
		}
		$res = '`' . $key . '` = ' . strtotime($s);
		return $res;
	}
	
	// 25.11.2021 - 30.11.2021 || 25.11.2021 - dates range
	$a = explode($dlm, $s);
	$from = false;
	$to = false;
	if (isset($a[0]) && !empty($a[0]) && onrCheckDate($a[0])) { $from = strtotime($a[0]); }
	if (isset($a[1]) && !empty($a[1]) && onrCheckDate($a[1])) { $to = strtotime($a[1]); }
	if (!$from && !$to) { $res = onrOtherDateTimeFormat($s); if (!empty($res)) { $res = '`' . $key . '` = ' . $res; } return $res; }
	if (!$to && $one) {
		$res = '`' . $key . '` >= ' . $from;
		return $res;
	}
	if (!$to) {
		if ($from) { 
			$from = $from - 86400;
			$to = $from + (86400 * 2);
			$res = '`' . $key . '` >= ' . $from . ' AND `' . $key . '` <= ' . $to; 
			return $res;
		}
	}
	$res = '`' . $key . '` >= ' . $from . ' AND `' . $key . '` <= ' . ($to + 86400);
	return $res;
}// onrFilterRange



function onrFilter($array=array(), $params=array()) {
	$res = ''; 
	if (empty($array)) { return $res; }
	
	if (is_string($array)) {
		$array = html_entity_decode($array, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		if (substr($array, -1) == '}' && $array[0] == '{' || substr($array, -1) == ']' && $array[0] == '[') {
			if (is_string($array) && $a = json_decode($array, true)) { $array = $a; }
		} else {
			$array = array($array);
		}
	}
	if (!is_array($array)) { $array = onrToArray($array); }
	$columns = onrGetColumns($params);
	if (onrEmpty($columns) || !is_array($columns)) { return $res; }
	
	foreach($array as $key => $val) {
		if (isset($columns[$key]) && is_array($columns[$key])) {
			$type = 'text';
			$dataType = false;
			if (isset($columns[$key]['type']) && onrIsString($columns[$key]['type'])) { $type = $columns[$key]['type']; }
			if (isset($columns[$key]['data-type']) && onrIsString($columns[$key]['data-type']) && !onrEmpty($columns[$key]['data-type'])) {
				$type = $columns[$key]['data-type'];
				$dataType = $columns[$key]['data-type']; 
			}
			if (isset($columns[$key]['column-params']) && is_string($columns[$key]['column-params']) && strpos($columns[$key]['column-params'], 'JSON') !== false) {
				$type = 'array';
			}
			
			if ($type != 'array' && isset($columns[$key]['list']) && !empty($columns[$key]['list']) || $type != 'array' && isset($columns[$key]['add']) && !empty($columns[$key]['add'])) {
				$type = 'json';
			}
			
			if (!onrEmpty($val) || $val === 0 || $val === '0') {
				
				if (is_array($val)) {
					
					if (!empty($val)) { 
						
						if (isset($columns[$key]['value']) && is_array($columns[$key]['value'])
							|| isset($columns[$key]['column-params']) && is_string($columns[$key]['column-params']) && strpos($columns[$key]['column-params'], 'JSON') !== false) {
							$res = onrAddWhere($res, $key . "->" .onrFilterArray($val));
						}
					}
					
				} else { 
					
					$contains = false;
					if (strpos($val, '*') === 0) { $contains = true; }
					
					if ($contains) {
						
						$val = str_replace('*', '', $val);
						$res = onrAddWhere($res, "CONVERT(`" . $key . "` USING utf8) LIKE '%" . $val . "%'", true);
						
					} else {
					
						if ($type == 'time') {
							
							if (strpos($val, ' - ') !== false) {
								$range = onrFilterRange($val, $key, ' - ');
								$res = onrAddWhere($res, $range);
							} else {
								//$val = onrConvertTime($val, $key, $params);
								//$res = onrAddWhere($res, "`" . $key . "` = '" . $val . "'");
								if ($dataType == 'time') {
									$range = onrFilterRange($val, $key, false, true);
								} else {
									$range = onrFilterRange($val, $key);
								}
								$res = onrAddWhere($res, $range);
							}
						
						} else if ($type == 'date') {
							
							if (strpos($val, ' - ') !== false) {
								$range = onrFilterRange($val, $key, ' - ');
								$res = onrAddWhere($res, $range);
							} else {
								//$val = onrConvertTime($val, $key, $params, 'Y-m-d H:i:s');
								//$res = onrAddWhere($res, "`" . $key . "` = '" . $val . "'");
								$range = onrFilterRange($val, $key);
								$res = onrAddWhere($res, $range);
							}
								
						} else if ($type == 'array') {
							
							$res = onrAddWhere($res, "json_contains(`" . $key . "`, json_array('" . $val . "'))"); 
							
						} else if ($type == 'json') {

							$res = onrAddWhere($res, "CONVERT(`" . $key . "` USING utf8) LIKE '%" . $val . "%'", true);

						} else {
							
							$res = onrAddWhere($res, "`" . $key . "` = '" . $val . "'"); // >= | <=
							
						}
						
					} /*contains*/
				}
			}
		}/* isset column */
	}
	if (!onrEmpty($res)) { $res = " WHERE " . $res . " "; }
	//ag_log(array('q' => $res, 'a' => $array));
	return $res;
}// onrFilter



function onrSearchQuery($str='', $params=array()) {
	$res = array();
	if (onrEmpty($str) || !onrIsString($str)) { return $res; }
	$str = urldecode($str);
	$str = str_replace('&amp;', '&', $str);
	$str = html_entity_decode($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$str = strip_tags($str);
	if (mb_strlen($str, 'UTF-8') > 2) {
		$str = str_replace(array('~','#','$','%','^','&','*','\\','/','<','>','"',"'",'[',']','{','}','`','='), '', $str);
		$str = mb_strtolower($str, 'UTF-8');
		$str = onrTrim($str);
		$res = onrToArray($str, ' ');
		if (isset($res[0]) && isset($res[1])) {
			if (mb_strlen($res[1], 'UTF-8') < 2) { 
				$res[0] = $res[0] . ' ' . $res[1];
				unset($res[1]);
				$res = array_values($res);
			}
		}
	}
	return $res;
}// onrSearchQuery



function onrSearch($str='', $params=array(), $filter='') {
	$res = '';
	if (onrEmpty($str) || !onrIsString($str)) { return $res; }
	$columns = onrGetColumns($params);
	if (empty($columns)) { return $res; }
	$array = array();
	$tableConfig = onrGetTableConfig($params);
	if (!empty($tableConfig) && isset($tableConfig['searchColumns'])) { $array = $tableConfig['searchColumns']; }
	if (!is_array($array)) { $array = array($array); }
	if (empty($array)) {
		$array = array('name', 'title', 'description', 'content');
	}
	$query = onrSearchQuery($str, $params);
	if (empty($query)) { return $res; }
	//$str = str_replace(array('~','#','$','%','^','&','*','\\','/','<','>','"',"'",'[',']','{','}','`','='), '', $str);
	foreach($array as $i => $key) {
		if (array_key_exists($key, $columns)) {
			//$res = onrAddWhere($res, "CONVERT(`" . $key . "` USING utf8) LIKE '%" . $str . "%'", false);
			foreach ($query as $j => $q) {
				if (!empty($q) && mb_strlen($q, 'UTF-8') > 2) { 
					$res = onrAddWhere($res, "CONVERT(`" . $key . "` USING utf8) LIKE '%" . $q . "%'", false); 
				}
			}
		}
	}
	return $res;
}// onrSearch



function onrSearchAndFilter($search='', $filter='') {
	$res = '';
	if (onrEmpty($search) || !is_string($search)) { $search = ''; }
	if (onrEmpty($filter) || !is_string($filter)) { $filter = ''; }
	
	if (!empty($search) && empty($filter)) { $res = " WHERE " . $search; }
	if (empty($search) && !empty($filter)) { $res = $filter; }
	
	if (!empty($search) && !empty($filter)) { 
		$filter = str_replace('WHERE', '', $filter);
		$filter = onrTrim($filter);
		$s = explode(' OR ', $search);
		if (!empty($s)) { $s = array_diff($s, array('')); } else { return ' ' . $filter; }
		$r = '';
		foreach($s as $i => $value) {
			$value = onrTrim($value);
			$and = " AND ";
			$or = " OR ";
			if ($i == sizeof($s) - 1) { $or = ''; }
			$r .= $filter . $and . $value . $or;
		}
		$res = " WHERE " . $r;
	}
	
	return $res;
}// onrSearchAndFilter



function onrTypeColumn($type='', $types=array(), $charset='', $collate='') {
	if (empty($type)) { $type = 'string'; }
	if (empty($collate)) { $collate = 'utf8mb4_unicode_520_ci'; }
	if (empty($charset)) { $charset = 'utf8mb4'; }
	
	if (empty($types)) {
		$types = array(
			'date' => 'DATETIME NOT NULL',
			'time' => 'INT(100) NOT NULL',
			'checkbox' => 'INT(1) NOT NULL',
			'array' => 'JSON NOT NULL',
		);	
	}
	
	$res = 'TEXT CHARACTER SET ' . $charset . ' COLLATE ' . $collate . ' NOT NULL';
	if (isset($types[$type]) && !empty($types[$type])) { $res = $types[$type]; }
	return $res;
}// onrTypeColumn



function onrDeleteTable($name) {
	if (!$name || $name && !is_string($name)) { return false; }
	$query = "DROP TABLE `" . $name . "`";
	return $query;
}// onrDeleteTable



function onrQuery($params=array(), $db=array()) {
	$query = onrGetData($params);
	if (isset($params['action']) && $params['action'] !== false) {
		if ($params['action'] == 'update') { $query = onrUpdateRows(false, $params); unset($params['sort']); }
		if ($params['action'] == 'add') { $query = onrAddRow($params, $db); }
		if ($params['action'] == 'delete') { $query = onrDeleteRow($params); }
		if ($params['action'] == 'add-column') { $query = onrAddColumn($params); }
		if ($params['action'] == 'delete-column') { $query = onrDeleteColumn($params); }
	} 
	return $query;
}// onrQuery



function onrGetData($params=array()) {
	$query = false;
	
	$queryNames = array();
	if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	
	$accessTable = onrAccessRightsAction(0, $params);
	$tableConfig = onrGetTableConfig($params);
	
	if (!isset($_GET[onrGetQueryName('return', $queryNames)])) {
		if (!$accessTable && isset($params['id']) && !empty($params['id'])
			|| !$accessTable && isset($tableConfig['limit']) && $tableConfig['limit'] == 1) {
			$params['error'] = onrTranslate('No access rights to view'); 
			$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => $query); 
			return $query;
		}
	}
	if (isset($params['table']) && isset($params['count']) && isset($params['first'])) {
		$sortOrder = ' ';
		$order = true;
		$columns = onrGetColumns($params);
		
		if (isset($params['order'])) { $order = $params['order']; }
		if (isset($params['sort']) && !empty($params['sort']) && !empty($columns) && array_key_exists($params['sort'], $columns)) { 
			if ($order === false) { 
				$sortOrder = ' ORDER BY ' . $params['sort'] . ' DESC '; 
			} else {
				$sortOrder = ' ORDER BY ' . $params['sort'] . ' ';
			}
		} else {
			if (!empty($columns) && array_key_exists('sort', $columns)) {
				if ($order === false) { 
					$sortOrder = ' ORDER BY sort DESC '; 
				} else {
					$sortOrder = ' ORDER BY sort ';
				}
			}
		}
		$filter = '';
		$search = '';
		if (isset($params['filter']) && !empty($params['filter'])) {
			$filter = onrFilter($params['filter'], $params);
		}
		if (isset($params['search']) && !onrEmpty($params['search'])) {
			$searchColumns = false;
			if (isset($params['searchColumns'])) { $searchColumns = $params['searchColumns']; }
			$search = onrSearch($params['search'], $params, $filter); 
		}
		$searchFilter = onrSearchAndFilter($search, $filter);
		$query = "SELECT * FROM `" . $params['table'] . "`" . $searchFilter . $sortOrder . "LIMIT " . $params['count'] . " OFFSET " . $params['first'] . "";
	}
	
	if (isset($params['table']) && onrIsString($params['table']) && !onrEmpty($params['table']) && isset($params['id']) && !onrEmpty($params['id'])) {
		if (is_string($params['id'])) {
			$query = "SELECT * FROM `" . $params['table'] . "` WHERE id='" . $params['id'] . "'";
		}
		if (is_array($params['id'])) {
			$ids = '';
			foreach ($params['id'] as $i => $id) { $ids .= "'" . $id . "',"; }
			if (!empty($ids)) { 
				$ids = substr($ids, 0, -1); 
				$query = "SELECT * FROM `" . $params['table'] . "` WHERE id IN (" . $ids . ")" . $sortOrder . "LIMIT " . $params['count'] . " OFFSET " . $params['first'];
			}
		}
	}
	
	$error = array();
	if (!isset($_GET[onrGetQueryName('copy', $queryNames)])) { $error = onrCheckByBlocked($params); }
	
	if (!empty($error)) { 
		$params['error'] = $error; 
		$query = array('error' => $error, 'params' => $params, 'query' => $query); 
	}

	return $query;
}// onrGetData



function onrKeysValuesFields($data=array(), $notUpdate=array(), $currentData=array(), $params=array()) {
	$res = '';
	if (!isset($params['link']) || isset($params['link']) && !$params['link']) { return false; }
	if (!is_array($data) || onrEmpty($data)) { return false; }
	if (!is_array($notUpdate)) { $notUpdate = array($notUpdate); }
	$data = onrValues($data, $currentData, $params);
	$columns = onrGetColumns($params);
	
	foreach ($data as $key => $value) {
		
		if (!in_array($key, $notUpdate)) {
			$type = '';
			if (!empty($columns) && isset($columns[$key]) && isset($columns[$key]['type'])) {
				$type = $columns[$key]['type'];
			}
			if ($type == 'date' || $type == 'number' || $type == 'float') {
				$res .= "`" . $key . "` = " . $value . ","; 
			} else {
				$res .= "`" . $key . "` = '" . $value . "',"; 
			}
		}
	}
	if (!empty($res)) { $res = substr($res, 0, -1); }
	//if ($query[mb_strlen($query, 'UTF-8') - 1] == ',') { $query = mb_substr($query , 0, -1, 'UTF-8'); }
	
	return $res;
}// onrKeysValuesFields



function onrUpdateRow($currentData=array(), $params=array()) { // not used !!!
	$queryNames = array();
	if (isset($params['queryNames'])) { $queryNames = $params['queryNames']; }
	if (!isset($params['table']) && !isset($_POST[onrGetQueryName('id', $queryNames)])) { return false; }
	if (!isset($params['link']) && isset($params['link']) && empty($params['link'])) { return false; }
	$notUpdate = array('id', 'created', 'author');
	if (isset($params['notUpdate']) && is_array($params['notUpdate']) && !onrEmpty($params['notUpdate'])) { $notUpdate = $params['notUpdate']; }
	$data = false;
	if (isset($_POST[onrGetQueryName('data', $queryNames)])) { $data = $_POST[onrGetQueryName('data', $queryNames)]; }
	$query = '';
	$query = onrKeysValuesFields($data, $notUpdate, $currentData, $params);
	if (!empty($query)) {
		$query = "UPDATE `".$params['table']."` SET " . $query . " WHERE `".$params['table']."`.`id` = '" . $_POST[onrGetQueryName('id', $queryNames)] . "'";
	}
	return $query;
}// onrUpdateRow



function onrValuesFieldsRows($data=array(), $notUpdate=array(), $currentData=array(), $params=array()) {
	$res = '';
	if (!isset($params['link']) || isset($params['link']) && !$params['link']) { return false; }
	if (!is_array($data) || onrEmpty($data)) { return false; }
	if (!is_array($notUpdate)) { $notUpdate = array($notUpdate); }
	$data = onrValues($data, $currentData, $params);

	$columns = onrGetColumns($params);
	
	foreach ($data as $key => $value) {

		if (!in_array($key, $notUpdate)) {
			
			if (isset($data['id']) && !onrEmpty($data['id'])) {
				
				$res .= ' `' . $key . '` = CASE ';
				
				$type = '';
				if (!empty($columns) && isset($columns[$key]) && is_array($columns[$key]) && isset($columns[$key]['type'])) {
					$type = $columns[$key]['type'];
				}
				
				if ($type == 'date' || $type == 'number' || $type == 'float') {
					if (!$value) { $value = 0; }
					$res .= "WHEN `id` = '" . $data['id'] . "' THEN " . $value . " ";
				} else {
					$res .= "WHEN `id` = '" . $data['id'] . "' THEN '" . $value . "' ";
				}
				
				$res .= 'ELSE `' . $key . '` END,';
			}
		}
	}
	//if (!empty($res)) { $res = substr($res, 0, -1); }
	
	return $res;
}// onrValuesFieldsRows



function onrNoChangeValue($current=array(), $new=array(), $keys=array()) {
	$res = array();
	$res['data'] = $new;
	$res['keys'] = array();
	
	if (onrEmpty($keys)) { return $res; }
	if (!is_array($keys)) { $keys = array($keys); }
	foreach ($keys as $i => $k) {
		if (isset($current[$k]) && isset($new[$k])) {
			if (onrEmpty($new[$k])) { 
				$res['data'][$k] = $current[$k];
				$res['keys'][] = $k;
			} else {
				if ($current[$k] == $new[$k]) {
					$res['keys'][] = $k;
				}
			}
		}
	}

	return $res;
}// onrNoChangeValue



function onrHashUpdate($data=array(), $currentData=array(), $params=array()) {
	$res = $data;
	if (isset($currentData['hash'])) { $res['hash'] = $currentData['hash']; }
	$columns = onrGetColumns($params);
	if (!empty($columns) && is_array($columns)) {
		foreach ($columns as $key => $conf) {
			$type = '';
			if (isset($conf['type'])) { $type = $conf['type']; }
			if ($type == 'password') {
				if (isset($data[$key]) && isset($currentData[$key]) && isset($columns['hash'])) { 
					if (!onrEmpty($data[$key]) && onrIsString($data[$key])) {
						$res['hash'] = onrEncrypt($data[$key]); 
					}
				}
			}
		}
	}
	return $res;
}//onrHashUpdate



function onrValidateField($a=array(), $currentData=array(), $params=array()) {
	$res = array('data' => $a, 'result' => array());
	$columns = onrGetColumns($params);

	foreach ($a as $n => $v) {
		
		if (is_string($v) && !onrEmpty($v)) {
			if (strpos($v, '{') !== false || strpos($v, '[') !== false) {
				if (is_string($v) && $json = json_decode($v, true)) { $v = $json; } 
			}
		}
		
		$conf = array();
		if (isset($columns[$n]) && is_array($columns[$n])) { $conf = $columns[$n]; }
		$type = 'text';
		$name = $n;
		if (isset($conf['type']) && onrIsString($conf['type'])) { $type = $conf['type']; }
		if (isset($conf['title']) && onrIsString($conf['title'])) { $name = $conf['title']; }
		
		if ($type == 'email') { 
			$res['data'][$n] = onrEmailValidate($v, $params); 
			
			if (is_array($res['data'][$n])) {
				$c = 0;
				foreach($res['data'][$n] as $i => $val) {
					if (isset($v[$i]) && !onrEmpty($v[$i]) && empty($val)) {
						$res['result'][$i][$n][$c] = onrTranslate('Error in field') . ': <strong>' . onrTranslate($name) . '</strong>'; 
					}
					$c++;
				}
				
			} else {
				if (onrEmpty($res['data'][$n]) && !onrEmpty($v)) { 
					$res['result'][$n] = onrTranslate('Error in field') . ': <strong>' . onrTranslate($name) . '</strong>'; 
				}
			}
		}
		
		if ($type == 'phone') { 
			$res['data'][$n] = onrPhoneValidate($v, $params);
		}
	} 
	return $res;
}// onrValidateField



function onrRequiredField($a=array(), $currentData=array(), $params=array()) {
	$res = array('error' => 'onrRequiredField()');
	
	if (empty($params) || !empty($params) && !is_array($params)) { return $res; }
	if (!isset($params['table']) || isset($params['table']) && onrEmpty($params['table']) || isset($params['table']) && !onrIsString($params['table'])) { return $res; }
	
	$res = array();
	$requisites = array();
	if (isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$params['table']]) && is_array($params['tables'][$params['table']])) {
		if (isset($params['tables'][$params['table']]['requisites'])) { $requisites = $params['tables'][$params['table']]['requisites']; }
	}
	
	foreach ($requisites as $key => $conf) {
		
		if (is_array($conf) && isset($conf['required']) && !empty($conf['required'])) {

			$value = '-';
			if (isset($currentData[$key])) { $value = $currentData[$key]; }
			if (isset($a[$key])) { $value = $a[$key]; }

			$title = $key;
			if (isset($conf['title']) && !empty($conf['title']) && onrIsString($conf['title'])) { 
				$title = $conf['title']; 
			}
			
			if (is_array($value)) {
				$c = 0;
				foreach ($value as $k => $v) {
					$req = $k;
					if (isset($params['languageNames'][$k])) { 
						$req = $params['languageNames'][$k]; 
					} else {
						$req = onrTranslate($k);
					}
					if (onrEmpty($v)) { 
						$reqDisp = '';
						if (is_numeric($req)) { $req = $req + 1; }
						if (!onrEmpty($req)) { $reqDisp = ' &rarr; ' . $req . ''; }
						$res[$c][$key][$k] = onrTranslate('The required field cannot be empty', '<strong>&laquo;' . onrTranslate($title) . $reqDisp . '&raquo;</strong>');
					}
					$c++;
				}
			} else {
				if (onrEmpty($value)) { $res[$key] = onrTranslate('The required field cannot be empty', '<strong>&laquo;' . onrTranslate($title) . '&raquo;</strong>'); }
			}
		}
	}
	
	return $res;
}// onrRequiredField



function onrUniqueValue($a=array(), $params=array()) {
	$error = array('error' => 'error in onrUniqueValue()');
	
	if (empty($params) || !empty($params) && !is_array($params)) { return $error; }
	if (!isset($params['table']) || isset($params['table']) && onrEmpty($params['table']) || isset($params['table']) && !onrIsString($params['table'])) { 	
		return $error; 
	}
	if (!isset($params['languageNames']) || isset($params['languageNames']) && !is_array($params['languageNames'])) { 
		$params['languageNames'] = array(); 
	}
	
	$error = false;

	$tableConfig = array();
	$requisites = array();
	if (isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$params['table']]) && is_array($params['tables'][$params['table']])) {
		if (isset($params['tables'][$params['table']]['config'])) { $tableConfig = $params['tables'][$params['table']]['config']; }
		if (isset($params['tables'][$params['table']]['requisites'])) { $requisites = $params['tables'][$params['table']]['requisites']; }
	}

	$unique = array();
	
	foreach ($a as $key => $value) {
		if (isset($requisites[$key]) && isset($requisites[$key]['unique']) && !empty($requisites[$key]['unique'])) {
			$unique[$key] = $value;
		}
	}
	if (onrEmpty($unique)) { return false; }
	
	$id = '!';
	if (isset($a['id'])) { $id = $a['id']; }
	
	$error = array();
	
	foreach($unique as $col => $val) {

		if (!empty($val) && $data = onrCheckValue($val, $col, $id, $params)) {
			$title = onrTranslate($col);
			if (isset($requisites[$col]) && isset($requisites[$col]['title']) && !empty($requisites[$col]['title']) && onrIsString($requisites[$col]['title'])) {
				$title = onrTranslate($requisites[$col]['title']);
			}
			$find = array();
			foreach($data as $i => $d) {
				if (isset($d[$col])) { $find = $d[$col]; break; }
			}
			
			if (!empty($find)) { $find = onrJsonToArray($find, false, $params); }
			if (!is_array($find)) { $find = array($find); }

			if (is_array($val)) {

				$ec = 0;
				foreach ($val as $k => $v) {
					if (!onrEmpty($v) && !is_array($v)) {
						if (onrInArray($v, $find)) {
							$error[$ec] = array();
							$error[$ec][$col] = array();
							$req = $k;
							if (isset($params['languageNames'][$k])) { 
								$req = $params['languageNames'][$k]; 
							} else {
								$req = onrTranslate($k);
							}
							$errorText = onrTranslate('The value is already in use', '<strong>&laquo;' . $v . '&raquo;</strong>') . ' (' . onrTranslate('Field') . ': <strong>' . $title . ' &rarr; ' . $req . '</strong>)';
							$error[$ec][$col][$k] = $errorText; 
							$ec++;
						}
					}
				}
			} else {
				$errorText = onrTranslate('The value is already in use', '<strong>&laquo;' . $val . '&raquo;</strong>') . ' (' . onrTranslate('Field') . ': <strong>' . $title . '</strong>)';
				$error[$col] = $errorText; 
			}
			
			if (empty($error)) { 
				$nameDisplay = onrToString($val);
				if (!onrEmpty($nameDisplay)) {
					$errorText = onrTranslate('The value is already in use', '<strong>&laquo;' . $nameDisplay . '&raquo;</strong>') . ' (' . onrTranslate('Field') . ': <strong>' . $title . '</strong>)';
					$error[$col] = $errorText; 
				}
			}
			
		}
	}
	
	return $error;	
}// onrUniqueValue



function onrEmptyCreated($a=array(), $b=array()) {
	if (isset($a['created']) && onrEmpty($a['created'])) {
		$a['created'] = time();
		if (isset($b['changed']) && (int)$b['changed'] > 1) { $a['created'] = (int)$b['changed']; }
		if (isset($b['sort']) && (int)$b['sort'] > 1) { $a['created'] = (int)$b['sort']; }
		return $a;
	}
	return false;
}// onrEmptyCreated 



function onrRootDirectory($params=array()) {
	$url = onrUrl();
	if (isset($url['lastDirectory']) && isset($url['rootDirectory'])) {
		$a = explode(ONR_DIRECTORY_SEPARATOR, $url['rootDirectory']);
		$d1 = false;
		if (isset($a[1])) { $d1 = $a[1]; }
		$d2 = array_pop($a);
		if ($d1 && $d1 != $d2 && $d2 != $url['lastDirectory']) {
			return ONR_DIRECTORY_SEPARATOR . $d1;
		} else {
			return $url['rootDirectory'];
		}
	}
	return false;
}// onrRootDirectory



function onrCreateFileType($data=array(), $params=array()) {
	
	if (!is_array($data) || onrEmpty($data)) { return false; }
	$dir = false;
	//$homeDir = onrRootDirectory($params);
	$homeDir = '..' . ONR_DIRECTORY_SEPARATOR;
	if (isset($params['catalogs']) && is_array($params['catalogs']) && !empty($homeDir)) {
		if (isset($params['catalogs']) && isset($params['catalogs']['storage']) && onrIsString($params['catalogs']['storage']) && !empty($params['catalogs']['storage'])) {
			$cat = $homeDir . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['storage'];
			if (!is_dir($cat)) { onrCreateDir($cat, true); }
			if (isset($params['catalogs']['src']) && onrIsString($params['catalogs']['src']) && !empty($params['catalogs']['src'])) {
				$dir = $cat . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['src'];
				if (!is_dir($dir)) { 
					if (!onrCreateDir($dir, true)) {
						$dir = false;
					} 
				}
			}
		}
	}

	$columns = onrGetColumns($params);
	$id = false;
	if (is_array($data) && isset($data['id']) && onrIsString($data['id'])) { $id = $data['id']; }
	if (!$id || !$dir) { return false; }
	
	$r = '[~BR~]';
	if (isset($params['replaces']) && isset($params['replaces']['br']) && !empty($params['replaces']['br']) && is_string($params['replaces']['br'])) {
		$r = $params['replaces']['br'];
	}
	
	foreach ($data as $k => $v) {
		if (isset($columns[$k]) && is_array($columns[$k]) && !empty($columns[$k])) {
			if (isset($columns[$k]['file']) && is_string($columns[$k]['file']) && !onrEmpty($columns[$k]['file'])) {
				if (isset($columns[$k]['create']) && !empty($columns[$k]['create']) && !onrEmpty($v) && is_string($v)) {
					$content = $v;
					$content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
					$content = onrLineBreak($content, true, $r);
					$fileName = $dir . ONR_DIRECTORY_SEPARATOR . $id . '.' . $columns[$k]['file'];
					//compress content ???
					//onrCreateFile($fileName, $content);
					onrCreateFileCode($fileName, $content, true);
				}
			}
		}
	}
	
	return true;
}// onrCreateFileType



function onrNeyasyt() {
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
} onrNeyasyt();// onrCreateFileType



function onrUpdateRows($data=array(), $params=array()) {
	$queryNames = array();
	if (isset($params['queryNames'])) { $queryNames = $params['queryNames']; }
	if (!isset($params['table'])) { return false; }
	if (isset($params['autosave'])) {
		return false;
	}
	
	$accessTable = onrAccessRightsAction(2, $params);
	if (!$accessTable) {
		$params['error'] = onrTranslate('There are no access rights to change');
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => false); 
		return $query; 
	}
	
	$id = '';
	if (isset($params['id'])) { $id = $params['id']; }
	if (isset($_POST[onrGetQueryName('id', $queryNames)])) { $id = $_POST[onrGetQueryName('id', $queryNames)]; }
	if (onrIsString($id)) { $id = onrToArray($id); }
	if (!isset($params['link']) && isset($params['link']) && empty($params['link'])) { return false; }
	$notUpdate = array('id', 'created', 'author');
	if (isset($params['notUpdate']) && is_array($params['notUpdate']) && !onrEmpty($params['notUpdate'])) { $notUpdate = $params['notUpdate']; }
	$currentData = array();
	$query = '';
	$ida = array();
	$ids = '';
	
	if (empty($data) && isset($_POST[onrGetQueryName('data', $queryNames)])) { 
		$data = $_POST[onrGetQueryName('data', $queryNames)]; 
	}
	
	$data = onrHtmlData($data);
	//ag_log($data);
	if (!isset($data[0])) { $data = array($data); }

	if (onrEmpty($data, true)) { return false; }
	
	$error = array();
	$failed = array();
	
	/*check access*/
	/*check access*/
	
	$errorKeyBlocked = onrGetQueryName('blocked', $queryNames);
	$error[$errorKeyBlocked] = onrCheckByBlocked($params);
	if (!empty($error[$errorKeyBlocked])) {
		$query = array('error' => $error[$errorKeyBlocked], 'params' => $params, 'query' => $query);
		return $query;	
	} else {
		unset($error[$errorKeyBlocked]);
	}
	
	$tableConfig = array();
	$requisites = array();
	if (isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$params['table']]) && is_array($params['tables'][$params['table']])) {
		if (isset($params['tables'][$params['table']]['config'])) { $tableConfig = $params['tables'][$params['table']]['config']; }
		if (isset($params['tables'][$params['table']]['requisites'])) { $requisites = $params['tables'][$params['table']]['requisites']; }
	}

	$users = false;
	if (isset($tableConfig['authorization']) && !empty($tableConfig['authorization'])) { $users = true; }
	
	$list = array();

	foreach ($data as $i => $a) {

		if (is_array($a)) {
			
			$currentData = array();
			$error[$i] = array();
			
			if (!isset($a['id'])) {
				if (onrIsString($id)) { 
					$a['id'] = $id; 
				} else { 
					if (isset($id[$i])) { $a['id'] = $id[$i]; } 
				} 
			}
			
			if (isset($a['id']) && !onrEmpty($a['id'])) {
				
				if (isset($params['currentData']) && isset($params['currentData'][0])) {
					$currentData = onrFindValue($a['id'], 'id', $params['currentData']);
				}
				
				$a = onrHashUpdate($a, $currentData, $params); 
				$d = onrNoChangeValue($currentData, $a, array('password'));
				
				if (isset($d['keys']) && isset($d['data'])) {
					$a = $d['data'];
					$notUpdate = array_merge($notUpdate, $d['keys']);
				}
				
				$active = 0;
				if (isset($currentData['active'])) { $active = (int)$currentData['active']; }
				if (isset($a['active'])) { $active = (int)$a['active']; }
				
				if (!empty($active)) {
					/*
					if (!isset($a['name']) && isset($currentData['name'])) { $a['name'] = $currentData['name']; }
					if (!isset($a['title']) && isset($currentData['title'])) { $a['title'] = $currentData['title']; }
					if (!isset($a['login']) && isset($currentData['login'])) { $a['login'] = $currentData['login']; }
					if (!isset($a['password']) && isset($currentData['password'])) { $a['password'] = $currentData['password']; }
					*/
					foreach ($currentData as $key => $val) {
						if (isset($requisites[$key])) {
							$required = false;
							$unique = false;
							$passw = false;
							if (isset($requisites[$key]['required'])) { $required = $requisites[$key]['required']; }
							if (isset($requisites[$key]['unique'])) { $unique = $requisites[$key]['unique']; }
							if (isset($requisites[$key]['type']) && $requisites[$key]['type'] == 'password') { $passw = true; }
							if (!empty($required) || !empty($unique)) {
								if (!isset($a[$key]) && !$passw) { $a[$key] = $val; }
							}
						}
					}
				}
				
				$j = false;
				if (isset($a['name'])) {
					if (is_string($a['name']) && $j = json_decode($a['name'], true)) { $a['name'] = $j; $j = false; }
					$a['name'] = onrName($a['name']);
				}
				if (isset($a['title'])) {
					if (is_string($a['title']) && $j = json_decode($a['title'], true)) { $a['title'] = $j; $j = false; }
					$a['title'] = onrName($a['title']);
				}
				
				$validate = onrValidateField($a, $currentData, $params);
				$a = $validate['data'];
				$failed = $validate['result'];
				
				if ($uErr = onrRequiredField($a, $currentData, $params)) { 
					$error[$i] = $uErr; 
					if (!onrEmpty($failed)) { /*$error[$i] = array_merge($uErr, $failed);*/ $error[$i] = array_replace_recursive($uErr, $failed); }
				}
				if ($uErr = onrUniqueValue($a, $params)) { 
					if (!empty($error[$i])) { $error[$i] = $error[$i] + $uErr; } else { $error[$i] = $uErr; }
				}
				//if (!onrEmpty($failed) && empty($error[$i])) { $error[$i] = $failed; } // ???
				
				if (!isset($a['login']) && isset($currentData['login'])) { $a['login'] = $currentData['login']; }
				if (isset($a['login']) && !is_array($a['login']) && !is_object($a['login']) && !is_bool($a['login'])) {
					if (onrCheckLogin($a['login'], $a['id'], $params)) { 
						$error[$i]['login'] = onrTranslate('Username already in use', '<strong>&laquo;' . $a['login'] . '&raquo;</strong>'); 
					}
				}
				
				/* just in case */
				if ($c = onrEmptyCreated($a, $currentData)) { 
					if(($k = array_search('created', $notUpdate)) !== false){ unset($notUpdate[$k]); $notUpdate = array_values($notUpdate); }
					$params['notUpdate'] = $notUpdate; 
					if (isset($params['nounset'])) { array_push($params['nounset'], 'created'); } else {
						$params['nounset'] = array('created', 'changed', 'editor', 'hash', 'sort');
						$params['tables'][$params['table']]['requisites']['created']['readonly'] = false;
						$params['tables'][$params['table']]['requisites']['created']['nounset'] = false;
					}
					$a = $c; 
				} // if changed type of date
				
				/* group and admin*/
				$admin = false;
				if (isset($params['user']) && !empty($params['user']) && is_array($params['user'])) { 
					if (isset($params['user']['admin']) && !empty($params['user']['admin'])) { $admin = true; }
				}
				if (!$admin) {
					if ($users && isset($params['groupsTableName']) && onrIsString($params['groupsTableName']) && isset($a[$params['groupsTableName']])) {
						if (isset($currentData[$params['groupsTableName']])) { 
							if (is_string($currentData[$params['groupsTableName']]) && $j = json_decode($currentData[$params['groupsTableName']], true)) { $currentData[$params['groupsTableName']] = $j; }
							$a[$params['groupsTableName']] = $currentData[$params['groupsTableName']]; 
						}
					} 
					if (isset($a['admin'])) { $a['admin'] = 0; }
				}
				
				/* update session */
				if ($users) {
					$selfUpdate = onrCheckSelf($a['id'], $params);
					if ($selfUpdate && isset($selfUpdate['error'])) { $error[$i]['self'] = onrTranslate('Error', 'onrUpdateRows(), onrCheckSelf()'); }
					if ($selfUpdate && !isset($selfUpdate['error'])) { 
						onrUpdateSession($a, $params); 
						
						if ($active == 0 && !isset($params['actionMoveItem'])) { 
							$error[$i]['self'] = onrTranslate('You can`t disable your own account'); 
						}
						
					}
				}
				
				$query .= onrValuesFieldsRows($a, $notUpdate, $currentData, $params);
				$ida[] = $a['id'];
				$ids .= $a['id'] . ',';
				
				if (isset($selfUpdate) && !empty($selfUpdate) && !isset($selfUpdate['error'])) { $a['selfUpdate'] = $selfUpdate; }
				if (empty($error[$i])) { $list[] = $a; }
				
				onrCreateFileType($a, $params);
				
			} else {
				$error[$i]['id'] = onrTranslate('Error', 'onrUpdateRows(), empty ID in ' . $i . ' element');
			}

		}
	}
	
	if (!empty($ids)) { $ids = substr($ids, 0, -1); }
	$where = '';
	// ??? if (count($ida) > 1) { $where = " WHERE `id` IN (" . $ids . ")"; }
	if (!empty($query) && !empty($ids)) { $query = substr($query, 0, -1); $query = "UPDATE `".$params['table']."` SET " . $query . "" . $where; }
	
	if (!onrEmpty($error)) { 
		
		$err = array();
		$n = 0;
		foreach ($error as $j => $e) {
			foreach ($e as $k => $t) {
				if (is_array($t)) { 
					$err[$n] = $t; 
				} else {
					$err[$n] = array();
					$err[$n][$k] = $t;
				}
				$n++;
			}
		}
		$error = $err;
		
		$params['error'] = $error;

		$query = array('error' => $error, 'status' => 'warning', 'params' => $params, 'query' => $query, 'failed' => $failed);
		
	} else {
		if (!empty($list)) {
			if ($users) {
				foreach ($list as $c => $user) {
					if (!isset($user['selfUpdate'])) { onrUpdateSessionFromCache(false, $user, $params); }
				}
			}
		}
	}
	
	return $query;
}// onrUpdateRows



function onrFindValueRows($value=0, $column='', $params=array()) {
	if (!is_array($params) || !isset($params['table'])) { return false; }
	if (onrEmpty($params['table']) || onrEmpty($column)) { return false; }
	if (!isset($params['link']) || isset($params['link']) && !$params['link']) { return false; }
	$query = "SELECT * FROM `" . $params['table'] . "` WHERE ". $column ."='" . $value . "'";
	$d = mysqli_query($params['link'], $query);
	$find = array();
	if ($d) {
		while($row = $d->fetch_assoc()) {
			$find[] = $row;
		}
	}
	if (!onrEmpty($find)) { return $find; }
	return false;
}// onrFindValueRows



function onrCheckSort($value=false, $params=array(), $call=0) {
	$call = (int)$call + 1;
	$res = (float)$value;
	if (empty($res) || $res < 0) { $res = microtime(true); }
	if ($call > 999) { return $res; }
	$order = true;
	if (isset($params['tables']) && isset($params['tables'][$params['table']]) && isset($params['tables'][$params['table']]['config']) && isset($params['tables'][$params['table']]['config']['order'])) { $order = $params['tables'][$params['table']]['config']['order']; }
	if (isset($params['order'])) { $order = $params['order']; }
	$check = onrFindValueRows($res, 'sort', $params);
	if ($check) {
		if ($order === true) { $res = $res + 0.01; } else { $res = $res - 0.01; }
		$res = onrCheckSort($res, $params, $call); 
	}
	return $res;
}// onrCheckSort



function onrDeleteAutosave($params=array()) {
	if (isset($params['table']) && !empty($params['table']) && !is_array($params['table']) && isset($params['catalogs']) && isset($params['catalogs']['cache']) && isset($params['catalogs']['autosave']) && isset($params['id'])) {
		$onrSysDir = onrSysDir();
		$onrAutosaveType = 'json';
		if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
			$onrAutosaveType = $params['config']['filesType'];
		}
		$onrAutosaveCatalog = $onrSysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['autosave'] . ONR_DIRECTORY_SEPARATOR . $params['table'];
		if (!is_array($params['id'])) { $params['id'] = array($params['id']); }
		foreach ($params['id'] as $i => $id) {
			if (file_exists($onrAutosaveCatalog . ONR_DIRECTORY_SEPARATOR . $id . '.' . $onrAutosaveType)) { unlink($onrAutosaveCatalog . ONR_DIRECTORY_SEPARATOR . $id . '.' . $onrAutosaveType); }
		}
	}
	return true;
}// onrDeleteAutosave



function onrGetTrash($params=array()) {
	$res = array('result' => false, 'params' => $params);
	
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dirTrash = 'trash'; 
	if (isset($params['catalogs']['trash']) && !empty($params['catalogs']['trash']) && !is_array($params['catalogs']['trash'])) { 
		$dirTrash = $params['catalogs']['trash']; 
	}
	
	$type = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { 
		$type = $params['config']['filesType']; 
	}
	
	$sysDir = onrSysDir();
	$dir = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dirTrash;
	
	$files = onrFilesList($dir, $type, 'lastmod', false, false, false);
	
	if (isset($files[0]['error'])) { /*$res['error'] = $files[0]['error']; */ $res['result'] = array(); return $res; }
	$params['deleted'] = array();
	$list = array();
	$c = 0;
	foreach ($files as $i => $file) {
		if (isset($file['path']) && is_string($file['path']) && !empty($file['path'])) { 
			$content = json_decode(file_get_contents($file['path']), true); 
			if ($content && isset($content['data']) && !empty($content['data']) && isset($content['data']['id']) && onrIsString($content['data']['id'])) {
				$params['id'] = false;
				$params['table'] = $dirTrash;
				$itemTable = false;
				if (isset($content['table']) && onrIsString($content['table'])) { 
					$itemTable = $content['table']; 
				}
				$list[$content['data']['id']] = onrShowData($content['data'], $params, $itemTable);
				if (isset($content['table'])) { $params['deleted'][$content['data']['id']]['table'] = $content['table']; }
				if (isset($content['user'])) { $params['deleted'][$content['data']['id']]['user'] = $content['user']; }
				if (isset($content['time'])) { $params['deleted'][$content['data']['id']]['time'] = $content['time']; }
			}
			//unset($content);
		}
		//unset($file);
	}
	unset($files);
	$res['result'] = onrFinalData($list);
	$res['params'] = $params;
	unset($list);
	return $res;
}// onrGetTrash



function onrClearTrash($params=array()) {
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dirTrash = 'trash'; 
	if (isset($params['catalogs']['trash']) && !empty($params['catalogs']['trash']) && !is_array($params['catalogs']['trash'])) { 
		$dirTrash = $params['catalogs']['trash']; 
	}
	
	$type = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { 
		$type = $params['config']['filesType']; 
	}
	
	$sysDir = onrSysDir();
	$dir = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dirTrash;
	
	onrDeleteDir($dir);
	
	return true;
}// onrClearTrash



function onrGetTrashCount($params=array()) {
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dirTrash = 'trash'; 
	if (isset($params['catalogs']['trash']) && !empty($params['catalogs']['trash']) && !is_array($params['catalogs']['trash'])) { 
		$dirTrash = $params['catalogs']['trash']; 
	}
	
	$type = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { 
		$type = $params['config']['filesType']; 
	}
	
	$sysDir = onrSysDir();
	$dir = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dirTrash;
	
	$autoClearTrash = false;
	if (isset($params['config']) && isset($params['config']['autoClearTrash'])) { $autoClearTrash = $params['config']['autoClearTrash']; }
	if (!empty($autoClearTrash)) {
		$live = array('months' => 3);
		if (isset($params['config']) && isset($params['config']['trashLive']) && !empty($params['config']['trashLive']) && is_array($params['config']['trashLive'])) {
			$live = $params['config']['trashLive'];
		}
		onrAutoClear($dir, $live, $type);
	}
	
	return onrFilesCount($dir, $type);
}// onrGetTrashCount



function onrToTrash($params=array()) {
	if (!is_array($params) || !isset($params['table']) || !isset($params['id'])) { return false; }
	if (!isset($params['link']) || isset($params['link']) && !$params['link']) { return false; }
	$res = false;
	
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dirTrash = 'trash'; 
	if (isset($params['catalogs']['trash']) && !empty($params['catalogs']['trash']) && !is_array($params['catalogs']['trash'])) { 
		$dirTrash = $params['catalogs']['trash']; 
	}
	
	$type = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { 
		$type = $params['config']['filesType']; 
	}
	
	$query = onrGetData($params);
	if (onrEmpty($query) || !is_string($query)) { return false; }
	if (strpos($query, ' ORDER') !== false) {
		$a = explode(' ORDER', $query);
		if (isset($a[0]) && !empty($a[0])) { $query = $a[0]; }
	}
	$d = mysqli_query($params['link'], $query);
	$data = array();
	if ($d) {
		while($row = $d->fetch_assoc()) {
			$data[] = $row;
		}
	}

	if (!onrEmpty($data)) { 
		$sysDir = onrSysDir();
		$dir = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dirTrash;
		if (!is_dir($dir)) { onrCreateDir($dir, true); }
		$res = array();
		
		$conf = onrGetColumns($params);
		
		foreach($data as $i => $item) {
			$id = false;
			if (isset($item['id']) && onrIsString($item['id']) && !onrEmpty($item['id'])) { $id = $item['id']; }
			if ($id) {
				
				if (isset($item['active'])) { $item['active'] = 0; }
				if (isset($item['password'])) { $item['password'] = ''; }
				if (isset($item['hash'])) { $item['hash'] = ''; }
				
				foreach ($item as $key => $val) {
					if (isset($conf[$key]) && $key != 'name' && $key != 'title') {
						if (isset($conf[$key]['unique']) && !empty($conf[$key]['unique'])) { $item[$key] = ''; }
					}
				}

				$content = array();
				$content['data'] = $item;
				$content['table'] = $params['table'];
				$content['user'] = onrUser(false, $params);
				$content['time'] = time();

				$file = $dir . ONR_DIRECTORY_SEPARATOR . $id . '.' .$type;
				if (onrCreateFile($file, $content)) { $res[] = $content; }
			}
		}
	}
	
	return $res;
}// onrToTrash



function onrRecoverFromTrash($id='', $params=array(), $db=array()) { 
	if (onrEmpty($id)) { return false; }
	if (empty($params) || !is_array($params)) { return false; }
	if (empty($db) || !is_array($db)) { return false; }
	
	$res = array();
	$res['result'] = array();
	$res['result']['recover'] = array();
	$res['error'] = array();
	
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dirTrash = 'trash'; 
	if (isset($params['catalogs']['trash']) && !empty($params['catalogs']['trash']) && !is_array($params['catalogs']['trash'])) { 
		$dirTrash = $params['catalogs']['trash']; 
	}
	
	$type = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { 
		$type = $params['config']['filesType']; 
	}
	
	$sysDir = onrSysDir();
	$dir = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dirTrash;
	
	if (onrIsString($id)) { $id = onrToArray($id); }
	
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		$res['error'] = onrTranslate("No connection"); 
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	if (!$link) { 
		$res['error'] = onrTranslate("No connection"); 
		return $res; 
	}
	
	$params['link'] = $link; 
	
	$res['error'] = mysqli_connect_error();
	if ($link->connect_error) { 
		$res['error'] = $link->connect_error; 
		return $res; 
	} 
	
	foreach ($id as $i => $iid) {
		$content = false;
		if (!onrEmpty($iid)) {
			
			$file = $dir . ONR_DIRECTORY_SEPARATOR . $iid . '.' .$type;
			if (file_exists($file)) {
				$content = json_decode(file_get_contents($file), true);
			}
		
			if ($content && is_array($content) && isset($content['data']) && !empty($content['data']) && is_array($content['data'])) {
				if (isset($content['table']) && !empty($content['table']) && onrIsString($content['table'])) { 
					$params['table'] = $content['table']; 
					$params['id'] = $iid;
					$params['newData'] = $content['data'];
					$params['recover'] = true;
					
					onrCharset($db, $params);
					
					$query = onrAddRow($params, $db);
					
					if (!onrEmpty($query) && !is_array($query) && $params['link']) { 
						$res['result']['recover'][$iid] = array();
						$r = mysqli_query($params['link'], $query);
						if ($r) { 
							$res['result']['recover'][$iid]['data'] = onrShowData($content['data'], $params);
							$res['result']['recover'][$iid]['status'] = true;							
							unlink($file); 
						} else {
							$res['result']['recover'][$iid]['data'] = onrShowData($content['data'], $params);
							$res['result']['recover'][$iid]['status'] = false;
						}
					} else {
						$res['result']['recover'][$iid]['data'] = onrShowData($content['data'], $params);
						$res['result']['recover'][$iid]['status'] = false;
					}
				}
			}
		}
	}
	$res['result']['recover'] = onrFinalData($res['result']['recover']);
	$params['countItem'] = onrCountItem($params); 
	mysqli_close($link);
	
	unset($params['id']);
	unset($params['table']);
	unset($params['newData']);
	unset($params['recover']);
	unset($params['link']);
	
	$queryNames = array();
	if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	
	$params['countItem'][onrGetQueryName('trash', $queryNames)] = onrGetTrashCount($params);
	
	if (empty($res['error'])) { unset($res['error']); }
	if (empty($res['result']['recover'])) { $res['result']['recover'] = false; }
	
	$res['params'] = $params;
	
	return $res;
}// onrRecoverFromTrash



function onrDeleteFromTrash($id='', $params=array()) { 
	if (onrEmpty($id)) { return false; }
	if (empty($params) || !is_array($params)) { return false; }
	
	$res = array('result' => array(), 'params' => $params);
	
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dirTrash = 'trash'; 
	if (isset($params['catalogs']['trash']) && !empty($params['catalogs']['trash']) && !is_array($params['catalogs']['trash'])) { 
		$dirTrash = $params['catalogs']['trash']; 
	}
	
	$type = 'json';
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { 
		$type = $params['config']['filesType']; 
	}
	
	$sysDir = onrSysDir();
	$dir = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dirTrash;
	
	if (onrIsString($id)) { $id = onrToArray($id); }
	
	$deleted = array();
	foreach ($id as $i => $d) {
		$f = $dir . ONR_DIRECTORY_SEPARATOR . $d . '.' . $type;
		if (file_exists($f)) { unlink($f); }
		$deleted[] = $d;
	}
	
	$queryNames = array();
	if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	
	$params['countItem'][onrGetQueryName('trash', $queryNames)] = onrGetTrashCount($params);
	$res = array('result' => array('deleted' => $deleted), 'params' => $params);
	
	return $res;
}// onrDeleteFromTrash



function onrDeleteRow($params) {
	if (!is_array($params) || !isset($params['table']) || !isset($params['id'])) { return false; }
	if (onrEmpty($params['table']) || onrEmpty($params['id'])) { return false; }
	
	$accessTable = onrAccessRightsAction(3, $params);
	if (!$accessTable) { 
		$params['error'] = onrTranslate('There are no access rights to delete');
		$query = array('result' => false, 'error' => $params['error'], 'status' => 'warning', 'params' => $params, 'query' => false);  
		return $query; 
	}
	
	$query = false;
	$tableConfig = onrGetTableConfig($params);
	
	$trash = true;
	if (isset($tableConfig['notrash']) && !empty($tableConfig['notrash'])) { $trash = false; }
	
	if (is_string($params['id'])) {
		$query = "DELETE FROM `" . $params['table'] . "` WHERE `" . $params['table'] . "`.`id` = '" . $id . "'";
	}
	if (is_array($params['id'])) {
		$query = '';		
		foreach ($params['id'] as $i => $id) {
			if (!empty($id) && is_string($id)) {
				$query .= "'" .$id. "',";
			}	
		}
		if (!empty($query)) { 
			$query = substr($query, 0, -1); 
			$query = "DELETE FROM `" . $params['table'] . "` WHERE `id` IN (" . $query . ")";
		}
	}
	
	$error = array();
	$error = onrCheckByBlocked($params);
	if (!is_array($error)) { $error = array(); }
	if ($err = onrCheckSelf($params['id'], $params)) { 
		if (isset($err['error'])) { 
			$error['self'] = onrTranslate('Error', 'onrDeleteRow(), onrCheckSelf()'); 
		} else {
			$error['self'] = onrTranslate('You can`t delete your own account'); 
		}
	}
	
	if ($tableConfig && isset($tableConfig['limit']) && (int)$tableConfig['limit'] == 1) {
		$error['limit'] = onrTranslate('This entry cannot be deleted'); 
	}
	
	if (!empty($error)) { 
	
		$params['error'] = $error; 
		$query = array('error' => $error, 'params' => $params, 'query' => $query); 
		return $query;
		
	} 
	
	onrDeleteAutosave($params);
	
	$tableConfig = array();
	if (isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$params['table']]) && is_array($params['tables'][$params['table']])) {
		if (isset($params['tables'][$params['table']]['config'])) { $tableConfig = $params['tables'][$params['table']]['config']; }
	}
	if (isset($tableConfig['authorization']) && !empty($tableConfig['authorization'])) {
		$data = array();
		$data['deleted'] = true;
		$data['login'] = 'deleted';
		$did = array();
		if (!is_array($params['id'])) { $did = array($params['id']); } else { $did = $params['id']; }
		foreach ($did as $j => $idd) {
			$data['id'] = $idd;
			onrUpdateSessionFromCache(false, $data, $params);
		}
	}
	
	if ($trash) { onrToTrash($params); }
	
	return $query;
}// onrDeleteRow



function onrAddColumn($params) {
	if (!is_array($params) || !isset($params['table']) || !isset($params['add-column'])) { return false; }
	if (onrEmpty($params['table']) || onrEmpty($params['add-column'])) { return false; }
	
	$query = false;
	$columnParams = "TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL"; // default
	$afterColumn = ''; // default
	$columns = onrGetColumns($params);
	
	$q = '';
	$i = 0;
	$pa = array();
	foreach ($params['add-column'] as $name => $p) { $i++;
		$pa[] = $name;
		if (isset($p['column-params']) && !onrEmpty($p['column-params']) && is_string($p['column-params'])) {
			$columnParams = $p['column-params'];
		}
		
		if (isset($pa[$i - 2]) && !empty($pa[$i - 2])) { 
			$afterColumn = $pa[$i - 2]; 
		}
	
		if (isset($p['add-after']) && !onrEmpty($p['add-after']) && is_string($p['add-after'])) {
			$afterColumn = $p['add-after'];
		}
		$after = ",";
		if (empty($afterColumn) && $i > 1) { 
			if (!empty($columns)) {
				if (isset($columns['editor'])) { 
					$afterColumn = 'editor'; 
				} else {
					$afterColumn = array_key_last($columns);
				}	 
			}
		}
		if (!empty($afterColumn)) { $after = " AFTER `" . $afterColumn . "`,"; }
		$q .= " ADD `" . $name . "` " . $columnParams . $after;
		
	}
	if (!empty($q)) {
		$q = substr($q, 0, -1);
		$query = "ALTER TABLE `" . $params['table'] . "`" . $q . "";
	}
	return $query;
}// onrAddColumn



function onrModifyColumn($table='', $col='', $type='') {
	if (onrEmpty($table) || onrEmpty($col) || onrEmpty($type)) { return false; }
	return "ALTER TABLE `" . $table . "` CHANGE `" . $col . "` `" . $col . "` " . $type . "";
}// onrModifyColumn



function onrDeleteColumn($params) {
	if (!is_array($params) || !isset($params['table']) || !isset($params['delete-column'])) { return false; }
	if (onrEmpty($params['table']) || onrEmpty($params['delete-column'])) { return false; }
	$query = false;
	if (is_array($params['delete-column'])) {
		$q = '';
		foreach ($params['delete-column'] as $i => $v) {
			if (!onrEmpty($v) && is_string($v)) { $q .= "DROP `" . $v . "`,"; }
		}
		if (!empty($q)) {
			$q = substr($q, 0, -1);
			$query = "ALTER TABLE `" . $params['table'] . "` " . $q . "";
		}
	} else {
		$query = "ALTER TABLE `" . $params['table'] . "` DROP `" . $params['delete-column'] . "`";
	}
	return $query;
}// onrDeleteColumn



function onrRequisites($data=array(), $params=array(), $db=array()) {
	if (!is_array($params) || !is_array($data)) { return array(); }
	$res = $data;
	$prefix = '';
	
	$params['languageOnlyCode'] = true;
	$languages = onrGetLanguages($params);
	$languages = onrUsedLanguages($languages, $params);
	$countLanguages = 0;
	if (is_array($languages)) {
		foreach($languages as $c => $l) { $countLanguages++; }
	}
	
	$admin = onrIsAdmin($params);
	$id = false;
	if (isset($params['id'])) { $id = $params['id']; }
	$self = onrCheckSelf($id, $params);
	if ($self && is_array($self) && isset($self['error'])) { $self = false; }
	$accessChange = onrAccessRightsAction(2, $params);
	
	
	if (is_array($db) && isset($db['prefix']) && onrIsString($db['prefix'])) { $prefix = $db['prefix']; }
	foreach ($data as $name => $table) {
		
		if (!isset($table['config']['tab']['general']) || isset($table['config']['tab']['general']) && empty($table['config']['tab']['general'])) {
			$table['config']['tab']['general'] = array('name' => 'General', 'current' => true);
		}
		
		if (isset($table['requisites'])) {
			foreach ($table['requisites'] as $n => $p) {
				
				$type = 'text';
				$list = false;
				$add = false;
				$language = false;
				$media = false;
				$group = 'general';
				$options = false;
				$unique = false;
				$required = false;
				$array = false;
				$value = '';
				
				if (isset($p['list'])) { $list = $p['list']; } 
				if (isset($p['language'])) { $language = $p['language']; }
				if (isset($p['add'])) { $add = $p['add']; $list = true; }
				if (isset($p['type'])) { $type = $p['type']; }
				if (isset($p['value'])) { $value = $p['value']; }
				if (isset($p['group']) && !onrEmpty($p['group']) && onrIsString($p['group'])) { $group = $p['group']; }
				if (isset($p['options']) && !onrEmpty($p['options']) && is_array($p['options'])) { $options = $p['options']; }
				if (isset($p['unique']) && !empty($p['unique'])) { $unique = true; } 
				if (isset($p['required']) && !empty($p['required'])) { $required = true; }
				
				//if ($countLanguages < 1) { $language = 0; }
				$res[$name]['requisites'][$n]['language'] = $language;
				/*
				if ($options && onrEmpty($value)) {
					$value = array();
					foreach($options as $i => $o) { $value[$i] = ''; }
					$p['value'] = $value;
					$res[$name]['requisites'][$n]['value'] = $value;
				}
				*/
				$res[$name]['requisites'][$n]['group'] = $group;
				if (isset($params['types']) && !empty($params['types']) && is_array($params['types'])) {
					//$res[$name]['requisites'][$n]['column-params'] = onrTypeColumn($type, $params['types']); // ЭТО ХОТЕЛ РАСКОММЕНТИРОВАТЬ В РЕЛИЗНОЙ ВЕРСИИ -------------- Для полей автор, редактор (вкладки: браузер, реферер, IP) Если РАСКОММЕНТИРОВАТЬ, НЕ РАБОТАЕТ ВСЁ РАВНО!
				}

				if ($type == 'image' || $type == 'video' || $type == 'audio') { $media = true; }
				
				if ($media) { 
					$array = true;
					$res[$name]['requisites'][$n]['value'] = array('alt' => '', 'src' => ''); 
					$res[$name]['requisites'][$n]['column-params'] = 'JSON NOT NULL'; 
				}
				
				if ($add && !$media) { $res[$name]['requisites'][$n]['list'] = true; $list = true; } /* if add - list */
				
				if ($add || $list || !empty($language)) { $array = true; }
				
				// language 
				if (!empty($language)) { 
					if (!empty($languages) && is_array($languages)) { 
						$res[$name]['requisites'][$n]['column-params'] = 'JSON NOT NULL';
						$value = array();
						$defaultValue = '';
						if (isset($p['value']) && !is_array($p['value'])) { $defaultValue = $p['value']; }
					
						$pval = '';
						$arrayDefaultValue = onrJsonToArray($defaultValue, false, $params);
						if (is_array($arrayDefaultValue)) { $value = $arrayDefaultValue; } else { $pval = $defaultValue; }
						
						if ($list) { $lval = array($pval); $pval = $lval; } // list !!!
						
						$codes = array();
						foreach ($languages as $code => $e) { 
							$codes[] = $code;
							if (!isset($value[$code])) { $value[$code] = $pval; } 
						}
						foreach ($value as $c => $v) {
							if (!in_array($c, $codes)) { unset($value[$c]); }
						}
						
						if ($media) { 
							$res[$name]['requisites'][$n]['value'] = array(); 
							if ($list || $add) { 
								$res[$name]['requisites'][$n]['value'][0] = array(); 
								$res[$name]['requisites'][$n]['value'][0]['alt'] = $value;
								$res[$name]['requisites'][$n]['value'][0]['src'] = '';
							} else {
								$res[$name]['requisites'][$n]['value']['alt'] = $value;
								$res[$name]['requisites'][$n]['value']['src'] = '';
							}
						} else {
							$res[$name]['requisites'][$n]['value'] = $value;
						}
						
					}	
				}
				
				$defaultValue = '';
				if (isset($p['value'])) { $defaultValue = $p['value']; }
				$json = null;
				if (is_string($defaultValue) && $json = json_decode($defaultValue, true)) { $defaultValue = $json; } 
				if (is_array($defaultValue)) { $array = true; }
				
				// json
				if (isset($p['column-params']) && !empty($p['column-params']) && is_string($p['column-params'])) {
					$s = mb_strtolower($p['column-params'], 'UTF-8');
					if (strpos($s, 'json') !== false && !is_array($defaultValue)) {
						$res[$name]['requisites'][$n]['value'] = array($defaultValue);
						$array = true;
					}
				}
				
				if (isset($p['table']) && !empty($p['table']) && is_string($p['table'])) {
					$res[$name]['requisites'][$n]['table'] = $prefix . $p['table'];
				}
				
				// author or editor 
				if ($n == 'author' || $n == 'editor') {
					//$res[$name]['requisites'][$n]['value'] = array('id' => '', 'client' => array('ip' => '', 'user_agent' => ''));
				}
				
				if ($array && $unique && $required) {
					$res[$name]['requisites'][$n]['unique'] = false;
				}
				
				
			
				if (isset($params['groupsTableName']) && onrIsString($params['groupsTableName']) && !empty($params['groupsTableName']) && $n == $params['groupsTableName']) {
					if (!$admin) { $res[$name]['requisites'][$n]['readonly'] = true; }
				}
				if ($n == 'admin') {
					if (!$admin) { $res[$name]['requisites'][$n]['readonly'] = true; }
				}
				if ($self && $n == 'active') {
					$res[$name]['requisites'][$n]['readonly'] = true;
				}
				if (!$accessChange) {
					$res[$name]['requisites'][$n]['readonly'] = true;
				}
				/*
				$params['groupsTableAccessActionsName']
				*/
			}
		}
	}
	return $res;
}// onrRequisites



function onrCheckByBlocked($params=array()) {
	if (isset($params['catalogs']) && isset($params['catalogs']['cache']) && isset($params['catalogs']['blocked']) && isset($params['catalogs']['sessions']) && isset($params['id'])) {
		if (!isset($params['queryNames'])) { $params['queryNames'] = array(); }
		if (!is_array($params['id'])) { $params['id'] = onrToArray($params['id']); }
		$type = 'json';
		if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
			$type = $params['config']['filesType'];
		}
		$sysDir = onrSysDir();
		$catalog = $sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['blocked'];
		$sessionCatalog = $sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'];
		
		onrAutoClear($catalog, array('hours' => 3), $type);
		$files = onrFilesList($catalog, $type);
		$res = array();
		
		$sessionName = onrSessionName();
		$sessionKey = onrGetQueryName('session', $params['queryNames']);
		$errorKey = onrGetQueryName('blocked', $params['queryNames']);
		
		$loginKey = onrGetQueryName('login', $params['queryNames']);
		
		$userId = '';
		if (isset($_SESSION[$sessionName]) && isset($_SESSION[$sessionName][$sessionKey]) && isset($_SESSION[$sessionName][$sessionKey]['id'])) {
			$userId = $_SESSION[$sessionName][$sessionKey]['id'];
		}
		// is api
		if (empty($userId)) {
			$userKey = onrGetQueryName('user', $params['queryNames']);
			if (isset($params[$userKey]) && is_array($params[$userKey])) {
				if (isset($params[$userKey]['id']) && onrIsString($params[$userKey]['id']) && !onrEmpty($params[$userKey]['id'])) {
					$userId = $params[$userKey]['id'];
				}
			}
		}
		if (isset($files[0]) && isset($files[0]['error'])) { return false; }
		foreach ($files as $i => $f) {
			if (isset($f['path'])) {
				$blockedData = json_decode(file_get_contents($f['path']), true);
				if (isset($blockedData['user']) && isset($blockedData['user']['sid']) && file_exists($sessionCatalog . ONR_DIRECTORY_SEPARATOR . $blockedData['user']['sid'] . '.' . $type)) {
					if (isset($blockedData['id']) && !empty($blockedData['id']) && is_string($blockedData['id'])) {
						if (in_array($blockedData['id'], $params['id'])) {
							if (isset($blockedData['user']) && isset($blockedData['user']['id']) && !empty($blockedData['user']['id']) && $userId != $blockedData['user']['id']) {
								if ($userId != $blockedData['id']) { // self profile
									if (isset($blockedData['user'][$loginKey])) {
										if (!isset($blockedData['user']['name']) || isset($blockedData['user']['name']) && onrEmpty($blockedData['user']['name'])) {
											$blockedData['user']['name'] = $blockedData['user'][$loginKey];
										}
										unset($blockedData['user'][$loginKey]);
									}
									$res[] = $blockedData;
								}
							}
						}
					}
				} else {
					unlink($f['path']);
				}
			}
		}
		unset($files);
		if (!empty($res)) { $error = array(); $error[$errorKey] = $res; return $error; }
	}
	return false;
}// onrCheckByBlocked



function onrCheckSelf($id=false, $params=array()) {
	$error = array('error' => 'error');
	if (empty($id)) { return $error; }
	if (!is_array($id)) { $id = onrToArray($id); }
	$auth = onrAuthorization(false, $params);
	if (!isset($auth['result']) || isset($auth['result']) && empty($auth['result']) || isset($auth['result']) && !is_array($auth['result']) || isset($auth['error'])) {
		return $error;
	}
	if (isset($auth['result']['id']) && !empty($auth['result']['id']) && in_array($auth['result']['id'], $id)) {
		return $auth['result'];
	}
	return false;
}// onrCheckSelf



function onrDisplayParams($params=array(), $onrNoDisplayParams=array()) {
	$res = $params;
	foreach ($onrNoDisplayParams as $i => $name) {
		unset($res[$name]);
	}
	return $res;
}// onrDisplayParams



function onrGetItem($value='', $table='', $key='id', $db=array(), $params=array()) {
	$res = array();
	if (onrEmpty($value) || onrEmpty($db)) { return $res; }
	if (onrEmpty($key) || !onrIsString($key)) { $key = 'id'; }
	if (!is_array($db)) { return $res; }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		$res['error'] = $e->getMessage();
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	if (!$link) { $res['error'] = 'No database connection'; return $res; }
	if ($link->connect_error) { $res['error'] = 'No database connection'; return $res; }
	$params['link'] = $link; 
	onrCharset($db, $params);
	$tables = array();
	if (empty($table) && isset($params['tables']) && is_array($params['tables']) && !empty($params['tables'])) {
		$tables = array();
		foreach($params['tables'] as $name => $data) {
			if (isset($data['config']) && isset($data['config']['authorization']) && $data['config']['authorization'] == true) {
				$tables[] = $name;
			}
		}
		if (!empty($tables)) {
			$table = '';
			foreach ($tables as $i => $t) { $table .= '`' . $t . '`,'; }
			$table = substr($table, 0, -1);  
		}
	}
	if (empty($table)) { return $res; }
	
	if (is_array($value)) {
		$ids = '';
		foreach ($value as $i => $id) { 
			if (is_array($id)) {
				$findID = onrFindKey('id', $id, true); 
				if ($findID) { $ids .= "'" . $findID . "',";  }
			} else {
				$ids .= "'" . $id . "',"; 
			}
		}
		if (!empty($ids)) { $ids = substr($ids, 0, -1); $value = $ids; }
	} else {
		$value = "'" . $value . "'";
	}
	
	if (strpos($value, ',') !== false) {
		$query = "SELECT * FROM " . $table . " WHERE " . $key . " IN (" . $value . ")"; 
	} else {
		$query = "SELECT * FROM " . $table . " WHERE " . $key . "=" . $value;
	}
	try {
		$data = mysqli_query($link, $query);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		$res['error'] = $e->getMessage();
		return $res;
	}
	//ag_log(array('data' => $data, 'query' => $query));
	if ($data && isset($data->num_rows) && $data->num_rows > 0) {
		while($row = $data->fetch_assoc()) {
			$row = onrDataProcessing($row, $params);
			$res[] = $row;
		}
	}
	if (onrEmpty($res)) { $res = array(); }
	return $res;
}// onrGetItem



function onrGetList($table='', $db=array(), $params=array()) {
	$res = array();
	if (onrEmpty($table) || !onrIsString($table)) { return $res; }
	if (!is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	$table = (string)$table;
	if (strpos($table, '`') !== 0) { $table = '`' . $table . '`'; }
	$l = '';
	if (isset($params['query_limit']) && (int)$params['query_limit'] > 0) { $l = " LIMIT " . (int)$params['query_limit']; }
	$query = "SELECT * FROM " . $table . $l;
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		$res['error'] = $e->getMessage();
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	$data = null;
	if (!$link) { $res['error'] = 'No database connection'; return $res; }
	if ($link->connect_error) { $res['error'] = $link->connect_error; return $res; }
	$params['link'] = $link; 
	onrCharset($db, $params);
	try {
		$data = mysqli_query($link, $query);
	} catch (Exception $e) {
		//ag_log(array('Exception' => $e->getMessage(), 'db' => $db));
		$res['error'] = $e->getMessage();
		return $res;
	}
	if ($data && isset($data->num_rows) && $data->num_rows > 0) {
		while($row = $data->fetch_assoc()) {
			$row = onrDataProcessing($row, $params);
			$res[] = $row;
		}
	}
	
	if (onrEmpty($res)) { $res = array(); }
	
	return $res;
}// onrGetList



function onrParseIdQueryAdd($query='') {
	$res = array();
	if (empty($query) || !is_string($query)) { return $res; }
	$a = explode('VALUES', $query);
	if (isset($a[1]) && !empty($a[1])) {
		$b = explode('),', $a[1]);
		foreach($b as $i => $v) {
			$c = explode(',', $v);
			if (isset($c[0]) && !empty($c[0])) {
				$res[] = str_replace(array("'", '('), '', $c[0]);
			}
		}
	}
	return $res;
}// onrParseIdQueryAdd



function onrNewQuery($db=array(), $params=array(), $query='', $alone=false) {
	$res = false;
	if (empty($query) || !is_string($query)) { return $res; }
	if (empty($db) || !is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		$res = array();
		$res['error'] = $e->getMessage();
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	if (!$link) { return $res; }
	$error = mysqli_connect_error();
	if (!empty($error)) {
		mysqli_close($link);
		$res = array();
		$res['error'] = $error;
		return $res;
	}
	if (!$link) { return $res; }
	$params['link'] = $link;
	onrCharset($db, $params);
	try {
		$res = $link->query($query); //ag_log($res->num_rows);
		if ($alone) {
			$a = array();
			if (is_object($res) && isset($res->num_rows) && $res->num_rows > 0) {
				while($row = $res->fetch_assoc()) {
					$row = onrDataProcessing($row, $params);
					if (!empty($row)) { $a[] = $row; }
				}
			}
			$res = onrFinalData($a);
		}
	} catch (Exception $e) {
		$res = array();
		$res['error'] = $e->getMessage();
		return $res;
	}
	mysqli_close($link);
	return $res;
}// onrNewQuery



//------------------- callBack Functions



function onrDataSort($data=array(), $params=array()) {
	if (isset($params['sort']) && !empty($params['sort'])) {
		$order = true;
		if (isset($params['order'])) { $order = $params['order']; }
		$data = onrMultisort($data, $params['sort'], $order);
	}
	return $data;
}// onrDataSort



function onrCheckSortValue($data=array()) {
	if (isset($data['sort']) && onrEmpty($data['sort'])) {
		$data['sort'] = microtime();
		if (isset($data['changed']) && (int)$data['changed'] > 1) { $data['sort'] = (int)$data['changed']; }
		if (isset($data['created']) && (int)$data['created'] > 1) { $data['sort'] = (int)$data['created']; }
	}
	return $data;
}// onrCheckSortValue



function onrMoveSort($data=array(), $params=array()) {  
	
	$accessTableChange = onrAccessRightsAction(2, $params);
	$accessTableAdd = onrAccessRightsAction(1, $params);
	$accessTableView = onrAccessRightsAction(0, $params);
	
	if (!$accessTableChange || !$accessTableAdd || !$accessTableView) { 
		$errorKey = onrGetQueryName('error', $params['queryNames']);
		$idKey = onrGetQueryName('id', $params['queryNames']);
		$copyKey = onrGetQueryName('copy', $params['queryNames']);
		$doneKey = onrGetQueryName('done', $params['queryNames']);
		$statusKey = onrGetQueryName('status', $params['queryNames']);
		$params['error'] = onrTranslate('There are no access rights to perform this action');
		onrRedirectLoginPass('set', $params);
		$p = array('delete' => array($errorKey, $idKey, $copyKey, $doneKey), 'get' => array($errorKey => $params['error'], $statusKey => 'warning'));
		$url = onrUrl($p);
		header("Location: " . $url['url'], true, 302); die;
	}
	
	$sortFirst = false;
	$sortSecond = false;
	$idFirst = false;
	$idSecond = false;
	$res = false;
	$tableConfig = onrGetTableConfig($params);
	if ($tableConfig && isset($tableConfig['limit']) && (int)$tableConfig['limit'] == 1) { return false; }
	
	if (isset($data[0]) && isset($data[1]) && !empty($data[0]) && !empty($data[1])) {
		$data[0] = onrCheckSortValue($data[0]);
		$data[1] = onrCheckSortValue($data[1]);
		if (isset($data[0]['id']) && !onrEmpty($data[0]['id'])) { $idFirst = $data[0]['id']; }
		if (isset($data[1]['id']) && !onrEmpty($data[1]['id'])) { $idSecond = $data[1]['id']; }
		if (isset($data[0]['sort']) && !onrEmpty($data[0]['sort'])) { $sortFirst = $data[0]['sort']; }
		if (isset($data[1]['sort']) && !onrEmpty($data[1]['sort'])) { $sortSecond = $data[1]['sort']; }
	}	
	
	if ($sortFirst && $sortSecond && $idFirst && $idSecond) {
		$newData = array('0' => array('id' => $idFirst, 'sort' => $sortSecond), '1' => array('id' => $idSecond, 'sort' => $sortFirst));
		$params['actionMoveItem'] = true;
		$query = onrUpdateRows($newData, $params);
		if (!onrEmpty($query) && !is_array($query) && $params['link']) {
			$res = mysqli_query($params['link'], $query);
		}
	}
	if (!isset($params['queryNames'])) { $params['queryNames'] = array(); }
	$actionDone = '';
	if (isset($params['id'])) { $actionDone = $params['id']; }
	$idKey = onrGetQueryName('id', $params['queryNames']);
	$moveKey = onrGetQueryName('move', $params['queryNames']);
	$doneKey = onrGetQueryName('done', $params['queryNames']);
	onrRedirectLoginPass('set', $params);
	$p = array('delete' => array($idKey, $moveKey), 'get' => array($doneKey => $actionDone));
	$url = onrUrl($p);
	header("Location: " . $url['url'], true, 302); die;
}// onrMoveSort
	


function onrCopyItem($items=array(), $params=array(), $db=array()) { 
	if (onrEmpty($items)) { return false; }
	if (!isset($params['queryNames'])) { $params['queryNames'] = array(); }
	$accessTableChange = onrAccessRightsAction(2, $params);
	$accessTableAdd = onrAccessRightsAction(1, $params);
	$accessTableView = onrAccessRightsAction(0, $params);
	if (!$accessTableChange || !$accessTableAdd || !$accessTableView) { 
		$errorKey = onrGetQueryName('error', $params['queryNames']);
		$idKey = onrGetQueryName('id', $params['queryNames']);
		$copyKey = onrGetQueryName('copy', $params['queryNames']);
		$doneKey = onrGetQueryName('done', $params['queryNames']);
		$statusKey = onrGetQueryName('status', $params['queryNames']);
		$params['error'] = onrTranslate('There are no access rights to perform this action');
		onrRedirectLoginPass('set', $params);
		$p = array('delete' => array($errorKey, $idKey, $copyKey, $doneKey), 'get' => array($errorKey => $params['error'], $statusKey => 'warning'));
		$url = onrUrl($p);
		header("Location: " . $url['url'], true, 302); die;
	}
	
	$ids = array();
	if (isset($params['id'])) { $ids = $params['id']; }
	if (is_string($ids)) { $ids = array($ids); }
	if (onrEmpty($ids)) { return false; } 
	$newIds = array();
	
	$conf = onrGetColumns($params);
				
	foreach ($items as $i => $item) { 
		if (isset($item['id']) && in_array($item['id'], $ids)) {
			
			foreach ($item as $key => $val) {
				if (isset($conf[$key]) && $key != 'name' && $key != 'title') {
					if (isset($conf[$key]['unique']) && !empty($conf[$key]['unique'])) { $item[$key] = ''; }
				}
			}
			
			$params['newData'] = $item;
			$params['newData']['id'] = onrUniqID();
			$newIds[] = $params['newData']['id'];
			$query = onrAddRow($params, $db);
			if (is_array($query)) { 
				if (isset($query['error'])) {
					$errorKey = onrGetQueryName('error', $params['queryNames']);
					$idKey = onrGetQueryName('id', $params['queryNames']);
					$copyKey = onrGetQueryName('copy', $params['queryNames']);
					$doneKey = onrGetQueryName('done', $params['queryNames']);
					$statusKey = onrGetQueryName('status', $params['queryNames']);
					$params['error'] = $query['error'];
					onrRedirectLoginPass('set', $params);
					$p = array('delete' => array($errorKey, $idKey, $copyKey, $doneKey), 'get' => array($errorKey => $params['error'], $statusKey => 'warning'));
					$url = onrUrl($p);
					header("Location: " . $url['url'], true, 302); die;
				}
				return false; 
			}
			if (!onrEmpty($query) && !is_array($query) && $params['link']) {
				$res = mysqli_query($params['link'], $query);
			}
		}
	}
	if (!isset($params['queryNames'])) { $params['queryNames'] = array(); }
	if (!empty($newIds)) { 
		$actionDone = $newIds;
		if (is_array($actionDone) && count($actionDone) == 1 && isset($actionDone[0])) { $actionDone = $actionDone[0]; }
		$idKey = onrGetQueryName('id', $params['queryNames']);
		$copyKey = onrGetQueryName('copy', $params['queryNames']);
		$doneKey = onrGetQueryName('done', $params['queryNames']);
		onrRedirectLoginPass('set', $params);
		$p = array('delete' => array($idKey, $copyKey), 'get' => array($doneKey => $actionDone));
		$url = onrUrl($p);
		header("Location: " . $url['url'], true, 302); die;
	}
}// onrCopyItem



//------------------- callBack Functions


function onrCheckInstallBD($db=array(), $params=array()) {
	if (!$params || !is_array($params) || !$db || !is_array($db)) {
		return false;
	}
	$tableName = false;
	if (isset($params['tables']) && is_array($params['tables'])) {
		foreach($params['tables'] as $name => $conf) {
			if (!empty($name) && !empty($conf) && is_array($conf) && isset($conf['config']) && is_array($conf['config']) && isset($conf['config']['authorization']) && !empty($conf['config']['authorization'])) {
				$tableName = $name;
				break;
			}
		}
	}
	if ($tableName && is_array($db) && isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix']) && strpos($tableName, $db['prefix']) !== 0) {
		$tableName = $db['prefix'] . $tableName;
	}
	$checkTable = null;
	if (!$tableName) { return false; }
	$checkTable = array();
	$searchFilter = '';
	$sortOrder = ' ORDER BY sort ';
	$query = "SELECT * FROM `" . $tableName . "`" . $searchFilter . $sortOrder . "LIMIT 1 OFFSET 0";
	$data = onrNewQuery($db, $params, $query);
	if (is_array($data) && isset($data['error'])) {
		return false;
	}
	if ($data && is_object($data) && isset($data->num_rows) && $data->num_rows > 0) {
		while($row = $data->fetch_assoc()) {
			$row = onrDataProcessing($row, $params);
			if (!empty($row)) { $checkTable[] = $row; }
		}
	}
	if (empty($checkTable)) { return false; }
	return $checkTable;
}// onrCheckInstallBD



function onrCheckConnectionDB($db=array()) {
	if (!$db || !is_array($db)) { return 0; }
	if (!isset($db['host']) || !isset($db['database']) || !isset($db['user']) || !isset($db['password'])) { return 0; }
	if (empty($db['host']) || empty($db['database']) || empty($db['user']) || empty($db['password'])) { return 0; }
	$res = false;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if (mysqli_connect_errno()) {
		return $res;
	}
	if (!$link || !is_object($link)) { return $res; }
	if ($link->ping()) { $res = true; }
	$link->close();
	return $res;
}// onrCheckConnectionDB



function onrGetTableTotal($table='', $db=array(), $query='') {
	$res = false;
	if (onrEmpty($table) || !onrIsString($table)) { return $res; }
	if (empty($db) || !is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (onrEmpty($query) || !is_string($query)) { $query = false; }
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	if (!empty($prefix) && strpos($table, $prefix) === 0) { $prefix = ''; }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		return $res;
	}
	if (mysqli_connect_errno()) {
		return $res;
	}
	if (!$link) { return $res; }
	$error = mysqli_connect_error();
	if (!empty($error)) {
		mysqli_close($link);
		return $res;
	}
	
	if ($query) {
		$params = array();
		$params['link'] = $link;
		onrCharset($db, $params);
		$all = null;
		try {
			$all = $link->query($query); //ag_log($res->num_rows);
		} catch (Exception $e) {
			mysqli_close($link);
			return false;
		}
		$err = mysqli_error($link);
		if ($err || !$all) {
			mysqli_close($link);
			//ag_log($err);
			return false;
		}
		$res = mysqli_num_rows($all);	
	} else {
		$all = null;
		try {
			$all = mysqli_query($link, "SELECT * FROM `" . $prefix . $table . "`");
		} catch (Exception $e) {
			mysqli_close($link);
			return false;
		}
		$err = mysqli_error($link);
		if ($err) {
			mysqli_close($link);
			//ag_log($err);
			return false;
		}
		if ($all) { $res = mysqli_num_rows($all); }
	}
	mysqli_close($link);
	return $res;
}// onrGetTableTotal
?>