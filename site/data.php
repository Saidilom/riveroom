<?php
if (!isset($onrIndex)) { die(); }
if (!isset($onrConfig) || isset($onrConfig) && !is_array($onrConfig)) { die('Config error'); }



function onrBookClient() {
	$res = array();
	$res['ip'] = '';
	$res['user_agent'] = '';
	if (isset($_SERVER['HTTP_X_REAL_IP'])) {
		$res['ip'] = $_SERVER['HTTP_X_REAL_IP'];
	}
	if (empty($res['ip'])) { $res['ip'] = $_SERVER['REMOTE_ADDR']; }
	if (isset($_POST['ONR_REAL_IP']) && !onrEmpty($_POST['ONR_REAL_IP']) && onrIsString($_POST['ONR_REAL_IP'])) {
		$res['ip'] = $_POST['ONR_REAL_IP'];
		$res['ip'] = str_replace('\r\n', '', $res['ip']);
		$res['ip'] = htmlspecialchars($res['ip'], ENT_QUOTES, 'UTF-8'); 
	}
	if (isset($_SERVER['HTTP_USER_AGENT'])) { 
		$res['user_agent'] = $_SERVER['HTTP_USER_AGENT']; 
		$res['user_agent'] = str_replace('\r\n', '', $res['user_agent']);
	}
	$res['referer'] = '';
	if (isset($_SERVER['HTTP_REFERER'])) { 
		$res['referer'] = $_SERVER['HTTP_REFERER']; 
		$res['referer'] = str_replace('\r\n', '', $res['referer']);
	}	
	return $res;
}// onrBookClient



function searchQuery($str='') {
	$res = array();
	if (onrEmpty($str) || !onrIsString($str)) { return $res; }
	$str = urldecode($str);
	$str = str_replace('&amp;', '&', $str);
	$str = html_entity_decode($str, ENT_QUOTES, 'UTF-8');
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



function getDataPart($data=array(), $part=0, $limit=0) {
	if (!is_array($data) || empty($data)) { return array(); }
	$count = count($data);
	if (!$count) { return array(); }
	$part = (int)$part;
	$limit = (int)$limit;
	if (!$part) { $part = 0; }
	if ($part >= 1) { $part = $part - 1; }
	if (!$limit) { return $data; }
	if ($part < 0 || $limit < 0) { return $data; }
	if ($limit >= $count && $part < 1) { return $data; }
	$temp = array_chunk($data, $limit);
	$data = null;
	$res = array();
	if ($temp && isset($temp[$part])) { $res = $temp[$part]; }
	return $res;
}// getDataPart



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


/* MySQL */



function addWhere($where, $add, $and=true) {
	if ($where) {
		if ($and) { $where .= " AND " . $add; } else { $where .= " OR " . $add; }
	} else { $where = $add; }
	return $where;
}// onrAddWhere



function clearQueryValues($data='', $html=false) {
	$res = '';
	if (is_array($data)) {
		$res = array();
		foreach($data as $k => $v) {
			$res[$k] = clearQueryValues($v, $html);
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



function onrCharset($db=array(), $params=array(), $convTable=false) {
	if (empty($db) || empty($params) || !is_array($db) || !is_array($params)) { return false; }
	if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) { return false; }
	if (!is_object($params['link'])) { return false; }
	if (mysqli_connect_errno()) {
		return false;
	}
	$collate = 'utf8mb4_unicode_520_ci';
	$charset = 'utf8mb4';
	if (isset($db['charset']) && is_string($db['charset']) && !onrEmpty($db['charset'])) { $charset = $db['charset']; }
	if (isset($db['collate']) && is_string($db['collate']) && !onrEmpty($db['collate'])) { $collate = $db['collate']; }
	try {
		//$params['link']->set_charset('utf8');
		//$params['link']->query("SET NAMES '" . $charset . "'");
		mysqli_set_charset($params['link'], 'utf8');
		mysqli_query($params['link'], "SET NAMES '" . $charset . "'");
		if ($convTable && isset($params['table']) && !empty($params['table']) && !is_array($params['table'])) {
			//mysqli_query($params['link'], 'ALTER TABLE `' . $params['table'] . '` CONVERT TO CHARACTER SET utf8 ' . $collate);
			mysqli_query($params['link'], 'ALTER TABLE `' . $params['table'] . '` CONVERT TO CHARACTER SET ' . $charset);
		}
	} catch (Exception $e) {
		return false;
	}
	return false;
}// onrCharset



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
	if ($query) {
		$data = $link->query($query);
		if ($data && isset($data->num_rows)) {
			return $data->num_rows;
		}
	} else {
		$all = mysqli_query($link, "SELECT * FROM `" . $prefix . $table . "`");
		if ($all) { $res = mysqli_num_rows($all); }
	}
	mysqli_close($link);
	return $res;
}// onrGetTableTotal



function onrGetQueryData($db=array(), $params=array(), $query='', $extra=null) {
	$res = null;
	if (empty($query) || !is_string($query)) { return $res; }
	if (empty($db) || !is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (!is_array($params)) { $params = array(); }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	$error = mysqli_connect_error();
	if (!empty($error)) { 
		$res = array();
		$res['error'] = $error;
	}
	if (!$link) { return $res; }
	if (!is_array($extra)) { $extra = null; }
	$params['link'] = $link;
	$data = null;
	onrCharset($db, $params);
	try {
		$data = $link->query($query);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		mysqli_close($link);
		$res = array();
		$res['error'] = onrTranslate('No data');
		return $res;
	}
	if ($data && isset($data->num_rows) && $data->num_rows > 0) {
		$res = array();
		while($row = $data->fetch_assoc()) {
			if (!empty($extra)) {
				foreach($extra as $k => $v) {
					$row[$k] = $v;
				}
			}
			$res[] = $row;
		}
	}
	mysqli_close($link);
	if (isset($params['asId']) && !empty($params['asId'])) {
		$res = onrFinalData($res);
		$r = array();
		foreach ($res as $i => $item) {
			if (isset($item['id']) && onrIsString($item['id']) && !empty($item['id'])) {
				$r[$item['id']] = $item;
			}
		}
		return $r;
	} else {
		return onrFinalData($res);
	}
}// onrGetQueryData



function onrSetQueryData($db=array(), $params=array(), $query='', $extra=array()) {
	$res = null;
	if (onrEmpty($query) || !is_string($query)) { return $res; }
	if (empty($db) || !is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($extra)) { $extra = array(); }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	$error = mysqli_connect_error();
	if (!empty($error)) { 
		$res = array();
		$res['error'] = $error;
		return $res;
	}
	if (!$link) { return false; }
	$params['link'] = $link;
	$data = null;
	onrCharset($db, $params);
	try {
		$data = $link->query($query);
	} catch (Exception $e) {
		ag_log($e->getMessage());
		mysqli_close($link);
		$res = array();
		$res['error'] = onrTranslate('Error');
		return $res;
	}
	mysqli_close($link);
	if (isset($params['return_data']) && !empty($params['return_data'])) {
		if ($data) {
			$res = array();
			if (isset($data->num_rows) && $data->num_rows > 0) {
				while($row = $data->fetch_assoc()) {
					if (!empty($extra)) {
						foreach($extra as $k => $v) {
							$row[$k] = $v;
						}
					}
					$res[] = $row;
				}
			}
			if (empty($res)) { $res = true; }
		}
		return $res;
	}
	if ($data) { return true; }
	return false;
}// onrSetQueryData



function onrGetSettings($db=array(), $params=array()) {
	$res = array();
	if (empty($db) || !is_array($db)) { return $res; }
	if (!is_array($params)) { $params = array(); }
	$settingsTable = 'settings';
	if (isset($params['tables']) && is_array($params['tables'])) {
		foreach($params['tables'] as $tableName => $tableStruct) {
			if (is_array($tableStruct) && isset($tableStruct['config']) && is_array($tableStruct['config']) && isset($tableStruct['config']['settings']) && !empty($tableStruct['config']['settings'])) {
				$settingsTable = $tableName;
			}
		}
	}
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$settingsTable = $prefix . $settingsTable;
	$query = "SELECT * FROM " . $settingsTable . " LIMIT 1";
	$list = onrGetQueryData($db, $params, $query); //ag_log($list);
	if (isset($list[0]) && is_array($list[0])) { $res = $list[0]; }
	return $res;
}



function onrGetItem($value='', $table='', $key='id', $db=array(), $params=array()) {
	$res = null;
	if (onrEmpty($value) || !is_array($db) || onrEmpty($db)) { return $res; }
	if (onrEmpty($key) || !onrIsString($key)) { $key = 'id'; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (empty($table) || !is_string($table)) { return $res; }
	if (!is_array($params)) { $params = array(); }
	$prefix = '';
	if (!isset($params['noprefix']) && isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$link = null;
	try {
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
		$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	$error = mysqli_connect_error();
	if (!empty($error)) {
		$res = array();		
		$res['error'] = $error;
	}
	if ($link->connect_error) { $res['error'] = onrTranslate('No database connection'); return $res; }
	if (!$link) { $res['error'] = onrTranslate('No database connection'); return $res; }
	$params['link'] = $link; 
	onrCharset($db, $params);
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
		$query = "SELECT * FROM `" . $prefix . $table . "` WHERE " . $key . " IN (" . $value . ")"; 
	} else {
		$query = "SELECT * FROM `" . $prefix . $table . "` WHERE " . $key . "=" . $value;
	}
	
	$data = null;
	try {
		$data = mysqli_query($link, $query);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		mysqli_close($link);
		$res = array();		
		$res['error'] = $table . ' - ' . onrTranslate('Not found');
		return $res;
	}
	if ($data && isset($data->num_rows) && $data->num_rows > 0) {
		while($row = $data->fetch_assoc()) {
			$res[] = $row;
		}
	}
	mysqli_close($link);
	return onrFinalData($res);
}// onrGetItem



function addDataToBD($table='', $data=array(), $db=array(), $params=array()) {
	//ag_log($table);
	if (onrEmpty($table) || !onrIsString($table)) { return false; }
	if (!is_array($params) || !is_array($data) || !is_array($db) || empty($params) || empty($data) || empty($db)) { return false; }
	if (!isset($params['tables'][$table]) || isset($params['tables'][$table]) && !is_array($params['tables'][$table])) { return false; }
	if (!isset($params['tables'][$table]['requisites']) || isset($params['tables'][$table]['requisites']) && !is_array($params['tables'][$table]['requisites'])) { return false; }
	if (onrEmpty($params['tables'][$table]['requisites'])) { return false; }
	//ag_log(array('data' => $data, 'table' => $params['tables'][$table]['requisites']));
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$columns = $params['tables'][$table]['requisites'];
	$query = false;
	$sort = microtime(true); 
	$keys = '';
	$values = '';
	$id = onrUniqID();
	$post = clearQueryValues($data);
	foreach ($columns as $key => $conf) {
		$value = '';
		$defaultValue = '';
		if (is_array($conf) && isset($conf['value'])) { 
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
		if (isset($post[$key]) && !onrEmpty($post[$key])) { $value = $post[$key]; }
		
		if (!empty($value) && is_string($value)) {
			if (strpos($value, '{') !== false && strpos($value, '}') !== false || strpos($value, '[') !== false && strpos($value, ']') !== false) {
				$value = str_replace(array("'{", "}'", "'[", "]'"), array("{", "}", "[", "]"), $value);
			}
		}
		$author = 'System'; //or Client
		if (strpos($table, 'order') !== false) { $author = 'Client'; }
		if (onrEmpty($value)) { $value = $defaultValue; }
		if ($language) { $collParams = 'JSON NOT NULL'; }
		if ($type == 'array' || $collParams == 'JSON NOT NULL') { $value = onrToJson($value, $params); }
		if ($key == 'client') { $value = onrBookClient(); }
		if ($key == 'author') { $value = array('id' => $author, 'client' => onrBookClient()); }
		if ($key == 'sort') { $value = $sort; }
		if ($key == 'active') { $value = '1'; }
		
		if (is_array($value) || is_object($value)) { 
			$value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}
		
		$keys .= "`" . $key . "`,";
		
		if ($key == 'id') { $value = $id; }
		if ($key == 'created') { 
			if ($type == 'time') { $values .= "'" . time() . "',"; }
			if ($type == 'date') { $values .= "FROM_UNIXTIME('" . time() . "'),"; }
		} else {
			$values .= "'" . $value . "',";
		}
		if ($type == 'int' || $type == 'double' || $type == 'float' || $type == 'time') {
			if (empty($value) || !is_numeric($value)) {
				$value = 0; 
			}
		}
	}
	
	if (!empty($keys) && !empty($values)) {
		$keys = substr($keys, 0, -1);
		$values = substr($values, 0, -1);
		$query = "INSERT INTO `" . $prefix . $table . "` (" . $keys . ") VALUES (" . $values . ")";
	}
	//ag_log($query);
	if (empty($query)) { return false; }
	$a = onrSetQueryData($db, $params, $query);
	if (!$a) {
		return false;
	}
	if (is_array($a) && isset($a['error'])) {
		return array('error' => $a['error']);
	}
	return $id;
}// dataToBD



$onrSpecificityDir = 'specificity';
if (isset($onrConfig['path']) && is_array($onrConfig['path']) && isset($onrConfig['path']['specificity']) && onrIsString($onrConfig['path']['specificity'])) {
	$onrSpecificityDir = $onrConfig['path']['specificity'];
}
$onrSpecificity = $onrSpecificityDir . OR_DIRECTORY_SEPARATOR . 'index.php';
if (!file_exists($onrSpecificity)) { die('Specificity error'); }

/* settings */

$onrConfig['settings'] = onrGetSettings($onrDB, $onrParams);

/* language */

$_usedLanguages = array('en' => 'en');
if (isset($onrConfig['settings']['languages']) && is_array($onrConfig['settings']['languages'])) {
	$rempUsedLangs = array();
	foreach($onrConfig['settings']['languages'] as $langCode => $flag) {
		if (is_string($langCode) && !empty($flag)) {
			$rempUsedLangs[$langCode] = $langCode;
		}
	}
	if (!empty($rempUsedLangs)) { $_usedLanguages = $rempUsedLangs; }
}
if (isset($onrConfig['settings']['language']) && is_string($onrConfig['settings']['language'])) {
	$onrConfig['language'] = $onrConfig['settings']['language'];
}
$onrParams['default_lang'] = $onrConfig['language'];
$onrConfig['language'] = onrLanguageCode($onrParams);

//include_once($onrSpecificity); // included in theme.php
?>