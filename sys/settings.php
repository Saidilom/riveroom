<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

function onrAddLanguagesListToSettings($onrParams=array()) {
	$onrLanguagesList = onrGetLanguages($onrParams); 
	$options = array();
	foreach ($onrLanguagesList as $k => $tr) {
		$value = $k;
		if (isset($onrParams['languageNames']) && isset($onrParams['languageNames'][$k]) && onrIsString($onrParams['languageNames'][$k])) { 
			$value = $onrParams['languageNames'][$k]; 
		}
		$options[$k] = $value;
	}
	return $options;
}

$onrSettingsLanguagesOption = onrAddLanguagesListToSettings($onrParams); 
$onrSettingsTableName = 'settings';
if (isset($onrTables) && is_array($onrTables)) {
	foreach($onrTables as $tableName => $tableStruct) {
		if (is_array($tableStruct) && isset($tableStruct['config']) && is_array($tableStruct['config']) && isset($tableStruct['config']['settings']) && !empty($tableStruct['config']['settings'])) {
			$onrSettingsTableName = $tableName;
			break;
		}
	}
}
if (isset($onrDB) && isset($onrDB['prefix']) && is_string($onrDB['prefix'])) { 
	$onrSettingsTableName = $onrDB['prefix'] . $onrSettingsTableName; 
}
if (isset($onrParams['tables']) && isset($onrParams['tables'][$onrSettingsTableName]) && isset($onrParams['tables'][$onrSettingsTableName]['requisites'])) {

	$onrParams['tables'][$onrSettingsTableName]['requisites']['languages'] = array(
		'type' => 'checklist',
		'title' => 'Used languages', 
		'value' => '',
		'options' => $onrSettingsLanguagesOption,
		'add-after' => 'description',
		'column-params' => 'JSON NOT NULL'
	);
	$onrParams['tables'][$onrSettingsTableName]['requisites']['language'] = array(
		'type' => 'select',
		'title' => 'Default language',
		'value' => $onrConfig['language'],
		'options' => $onrSettingsLanguagesOption,
		'add-after' => 'languages'
	);
	
}



function onrGetSettings($db=array(), $params=array()) {
	$res = array('config' => array(), 'params' => array());
	if (!is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (!is_array($params)) { $params = array(); }
	if (is_array($params) && !onrEmpty($params)) { $res['params'] = $params; }
	if (isset($params['config']) && is_array($params['config']) && !onrEmpty($params['config'])) { $res['config'] = $params['config']; }
	
	$prefix = '';
	if (isset($db['prefix']) && is_string($db['prefix'])) { $prefix = $db['prefix']; }
	$settingsTable = $prefix . 'settings';

	if (isset($params['tables']) && is_array($params['tables'])) {
		foreach($params['tables'] as $n => $d) {
			if (isset($d['config']) && isset($d['config']['settings']) && !empty($d['config']['settings'])) { $settingsTable = $n; }
		}
	}
	
	$user = onrAuthorization($db, $params);
	$settings = onrGetList($settingsTable, $db, $params);
	if (empty($settings) || !empty($settings) && isset($settings['error'])) { $settings = array(); }
	
	if (isset($settings[0])) { $settings = $settings[0]; }
	if (isset($settings['result']) && is_array($settings['result'])) { $settings = $settings['result']; }
	if (isset($settings['language']) && !onrEmpty($settings['language']) && is_string($settings['language'])) {
		$res['params']['default_lang'] = $settings['language'];
		$lang = onrLanguageCode($res['params']);
		$res['config']['language'] = $lang;
		$res['params']['config']['language'] = $lang;
	}
	
	/* CURRENCY*/
	if (isset($settings['currency']) && !onrEmpty($settings['currency']) && is_string($settings['currency'])) {
		if (isset($params['tables']) && is_array($params['tables']) && isset($params['tables'][$prefix . 'currencies']) && is_array($params['tables'][$prefix . 'currencies']) && !empty($params['tables'][$prefix . 'currencies'])) {
			$res['config']['currency'] = onrGetItem($settings['currency'], $prefix . 'currencies', 'id', $db, $params);
			if (isset($res['config']['currency'][0]) && is_array($res['config']['currency'][0])) {
				$res['config']['currency'] = $res['config']['currency'][0];
			}
		}
	}
	
	/* TIMEZONE */
	
	$timeZone = 'Europe/Moscow';
	if (function_exists('date_default_timezone_get')) { $timeZone = date_default_timezone_get(); }
	
	if (isset($settings['timezone']) && !empty($settings['timezone']) && is_string($settings['timezone'])) { 
		$timeZone = $settings['timezone']; 
	}

	if (isset($user['result']) && isset($user['result']['timezone']) && !empty($user['result']['timezone']) && is_string($user['result']['timezone'])) { 
		$timeZone = $user['result']['timezone']; 
	}
	
	$res['config']['timezone'] = $timeZone; 
	$res['params']['config']['timezone'] = $timeZone;
	
	/* LANGUAGES */
	$usedLanguages = array();
	if (isset($settings['languages']) && !empty($settings['languages'])) {
		if (!is_array($settings['languages'])) { 
			$settings['languages'] = json_decode($settings['languages'], true);
		}
		
		foreach ($settings['languages'] as $code => $name) {
			if (!empty($name) && $name != '0') {
				$usedLanguages[] = $code;
			}
		}
	}
	$res['params']['config']['languages'] = $usedLanguages;
	//onrPR($usedLanguages);
	return $res;
}

$onrMainSettings = onrGetSettings($onrDB, $onrParams);
if (isset($onrMainSettings['config']) && is_array($onrMainSettings['config']) && !onrEmpty($onrMainSettings['config'])) { $onrConfig = $onrMainSettings['config']; }
if (isset($onrMainSettings['params']) && is_array($onrMainSettings['params']) && !onrEmpty($onrMainSettings['params'])) { $onrParams = $onrMainSettings['params']; }

?>