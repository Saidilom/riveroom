<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (!isset($onrIndex)) { die(); }

function onrSetParams($a=array(), $p=array()) {
	
	$onrDB = array();
	$onrTables = array();
	$onrTypes = array();
	$onrConfig = array();
	$onrCatalogs = array();
	$onrReplaces = array();
	$onrMenuGroup = array();
	$onrSessionLive = array();
	$onrQueryNames = array();
	$onrLanguageNames = array();
	$onrValuesInList = array();
	$onrGroupsTable = false;
	$onrAccessRightsActions = array();
	$onrGroupsTableAccessActions = false;
	$isAPI = false;
	
	if (isset($a['db'])) { $onrDB = $a['db']; }
	if (isset($a['tables'])) { $onrTables = $a['tables']; }
	if (isset($a['types'])) { $onrTypes = $a['types']; }
	if (isset($a['config'])) { $onrConfig = $a['config']; }
	if (isset($a['catalogs'])) { $onrCatalogs = $a['catalogs']; }
	if (isset($a['replaces'])) { $onrReplaces = $a['replaces']; }
	if (isset($a['menuGroup'])) { $onrMenuGroup = $a['menuGroup']; }
	if (isset($a['sessionLive'])) { $onrSessionLive = $a['sessionLive']; }
	if (isset($a['queryNames'])) { $onrQueryNames = $a['queryNames']; }
	if (isset($a['languageNames'])) { $onrLanguageNames = $a['languageNames']; }
	if (isset($a['valuesInList'])) { $onrValuesInList = $a['valuesInList']; }
	if (isset($a['groupsTableName'])) { $onrGroupsTableName = $a['groupsTableName']; }
	if (isset($a['accessRightsActionsList'])) { $onrAccessRightsActionsList = $a['accessRightsActionsList']; }
	if (isset($a['groupsTableAccessActionsName'])) { $onrGroupsTableAccessActionsName = $a['groupsTableAccessActionsName']; }

	if (isset($a['API'])) { $isAPI = true; }

	$callBackFunction = false;
	
	$params = array();
	$params['groupsTableAccessActionsName'] = $onrGroupsTableAccessActionsName;
	$params['accessRightsActionsList'] = $onrAccessRightsActionsList;
	$params['valuesInList'] = $onrValuesInList;
	$params['groupsTableName'] = $onrGroupsTableName;
	$params['languageNames'] = $onrLanguageNames;
	$params['deleteUnusedTables'] = false; // !!! delete unused tables
	$params['queryNames'] = array();
	if (isset($onrQueryNames)) { $params['queryNames'] = $onrQueryNames; }
	$params['hidePassword'] = true; // no show password in items
	$params['table'] = '';
	if (isset($_GET[onrGetQueryName('table', $onrQueryNames)]) && !empty($_GET[onrGetQueryName('table', $onrQueryNames)]) && is_string($_GET[onrGetQueryName('table', $onrQueryNames)])) { $params['table'] = $_GET[onrGetQueryName('table', $onrQueryNames)]; }
	if (isset($_GET[onrGetQueryName('filter', $onrQueryNames)]) && !empty($_GET[onrGetQueryName('filter', $onrQueryNames)])) { $params['filter'] = $_GET[onrGetQueryName('filter', $onrQueryNames)]; }
	if (isset($params['filter']) && !is_array($params['filter'])) {
		if ($jsonFilters = json_decode($params['filter'], true)) { $params['filter'] = $jsonFilters; } else { $params['filter'] = false; }
	}
	if (isset($_GET[onrGetQueryName('search', $onrQueryNames)]) && !empty($_GET[onrGetQueryName('search', $onrQueryNames)])) { $params['search'] = $_GET[onrGetQueryName('search', $onrQueryNames)]; }

	if (isset($_GET[onrGetQueryName('id', $onrQueryNames)]) && !empty($_GET[onrGetQueryName('id', $onrQueryNames)])) { 
		$params['id'] = $_GET[onrGetQueryName('id', $onrQueryNames)]; 
		if (is_string($params['id']) && strpos($params['id'], ',')) { $params['id'] = onrToArray($params['id']); }
	}

	$params['page'] = 0;
	if (isset($_GET[onrGetQueryName('page', $onrQueryNames)])) { $params['page'] = (int)$_GET[onrGetQueryName('page', $onrQueryNames)] - 1; }
	if ($params['page'] < 0) { $params['page'] = 0; }

	$params['count'] = 10;
	if (isset($_GET[onrGetQueryName('count', $onrQueryNames)])) { $params['count'] = (int)$_GET[onrGetQueryName('count', $onrQueryNames)]; }
	if ($params['count'] <= 0 && function_exists('onrGetCountTableRows')) { $params['count'] = onrGetCountTableRows($params, $onrDB); }
	if ($params['count'] <= 0) { $params['count'] = 1; }

	$params['first'] = $params['page'] * $params['count'];

	$params['url'] = onrUrl();

	$params['sort'] = 'sort';
	$params['order'] = false;
	$params['mustbe'] = array();
	$params['tables'] = array();
	
	if (isset($onrTypes)) { $params['types'] = $onrTypes; }
	
	if (isset($onrTables) && is_array($onrTables)) {  
		if (function_exists('onrAddPrefix')) { $onrTables = onrAddPrefix($onrTables, $onrDB); }
		if (function_exists('onrTablesSort')) { $onrTables = onrTablesSort($onrTables, $params['sort']); }
		$params['tables'] = $onrTables; 
	} 
	if (isset($onrConfig)) { $params['config'] = $onrConfig; }
	if (isset($params['table']) && isset($onrTables[$params['table']]['requisites'])) {
		if (isset($onrTables[$params['table']]['config'])) {
			if (isset($onrTables[$params['table']]['config']['sort'])) { $params['sort'] = $onrTables[$params['table']]['config']['sort']; }
			if (isset($onrTables[$params['table']]['config']['order'])) { $params['order'] = $onrTables[$params['table']]['config']['order']; }
			if (isset($onrTables[$params['table']]['config']['mustbe'])) { $params['mustbe'] = $onrTables[$params['table']]['config']['mustbe']; }
		}
	}
	if (isset($_GET[onrGetQueryName('sort', $onrQueryNames)]) && !onrEmpty($_GET[onrGetQueryName('sort', $onrQueryNames)]) && is_string($_GET[onrGetQueryName('sort', $onrQueryNames)])) { $params['sort'] = $_GET[onrGetQueryName('sort', $onrQueryNames)]; }
	if (isset($_GET[onrGetQueryName('order', $onrQueryNames)])) { 
		if (!empty($_GET[onrGetQueryName('order', $onrQueryNames)])) { $params['order'] = true; } else { $params['order'] = false; }
	}

	$params['action'] = false;
	if (isset($_POST[onrGetQueryName('id', $onrQueryNames)])) { $params['action'] = 'update'; $params['id'] = $_POST[onrGetQueryName('id', $onrQueryNames)]; }
	if (isset($_GET[onrGetQueryName('add', $onrQueryNames)])) { $params['action'] = 'add'; $params['id'] = onrUniqID(); }
	if (isset($_GET[onrGetQueryName('delete', $onrQueryNames)])) { $params['action'] = 'delete'; $params['id'] = onrToArray($_GET[onrGetQueryName('delete', $onrQueryNames)]); }
	if (isset($_GET[onrGetQueryName('move', $onrQueryNames)]) && isset($_GET[onrGetQueryName('id', $onrQueryNames)])) { 
		$callBackFunction = 'onrMoveSort'; 
		$params['id'] = onrToArray($_GET[onrGetQueryName('id', $onrQueryNames)]); 
	}
	if (isset($_GET[onrGetQueryName('copy', $onrQueryNames)]) && isset($_GET[onrGetQueryName('id', $onrQueryNames)])) { 
		$callBackFunction = 'onrCopyItem'; 
		$params['id'] = onrToArray($_GET[onrGetQueryName('id', $onrQueryNames)]); 
	}

	$params['replaces'] = $onrReplaces;
	$params['notUpdate'] = array('id', 'created', 'author');
	if (isset($_GET[onrGetQueryName('move', $onrQueryNames)])) { 
		$params['notUpdate'] = array('id', 'created', 'author', 'changed', 'editor'); 
	}
	if (isset($onrMenuGroup) && is_array($onrMenuGroup)) { $params['groupMenu'] = onrMultisort($onrMenuGroup); }
	$params['catalogs'] = array();
	if (isset($onrCatalogs) && is_array($onrCatalogs)) { $params['catalogs'] = $onrCatalogs; }
	if (isset($onrSessionLive) && is_array($onrSessionLive)) { $params['sessionLive'] = $onrSessionLive; }
	$params['onlineUpdate'] = 9000;
	if (isset($onrConfig) && is_array($onrConfig) && isset($onrConfig['onlineUpdate']) && (int)$onrConfig['onlineUpdate'] > 1000) { $params['onlineUpdate'] = (int)$onrConfig['onlineUpdate']; }
	if (!empty($p)) {
		//$params = array_replace($params, $p);
		$params = array_merge($params, array_diff($p, $params));
	}
	$params['callBack'] = $callBackFunction;
	
	if (isset($_GET[onrGetQueryName('autosave', $onrQueryNames)])) { $params['autosave'] = $_GET[onrGetQueryName('autosave', $onrQueryNames)]; }

	//$params['session'] = $_SESSION; // !!! for Check
	
	if (isset($params['filter']) && isset($onrTables[$params['table']]) && isset($onrTables[$params['table']]['requisites'])) {
		$params['filter'] = onrFilterValues($params['filter'], $onrTables[$params['table']]['requisites'], $params);
	}
	
	if (isset($_POST[onrGetQueryName('data', $onrQueryNames)])) { $params['data'] = $_POST[onrGetQueryName('data', $onrQueryNames)]; }
	
	if ($isAPI) { $params['isAPI'] = true; }
	$params['php'] = phpversion();
	return $params;
}



//-------------------------------------------SET PARAMS
$onrCallBackFunction = 'onrDataSort';
$onrSetParams = array();
if (isset($onrDB)) { $onrSetParams['db'] = $onrDB; }
if (isset($onrTables)) { $onrSetParams['tables'] = $onrTables; }
if (isset($onrTypes)) { $onrSetParams['types'] = $onrTypes; }
if (isset($onrConfig)) { $onrSetParams['config'] = $onrConfig; }
if (isset($onrCatalogs)) { $onrSetParams['catalogs'] = $onrCatalogs; }
if (isset($onrReplaces)) { $onrSetParams['replaces'] = $onrReplaces; }
if (isset($onrMenuGroup)) { $onrSetParams['menuGroup'] = $onrMenuGroup; }
if (isset($onrSessionLive)) { $onrSetParams['sessionLive'] = $onrSessionLive; }
if (isset($onrQueryNames)) { $onrSetParams['queryNames'] = $onrQueryNames; } else { $onrQueryNames = array(); $onrSetParams['queryNames'] = $onrQueryNames; }
if (isset($onrLanguageNames)) { $onrSetParams['languageNames'] = $onrLanguageNames; }
if (isset($onrValuesInList)) { $onrSetParams['valuesInList'] = $onrValuesInList; }
if (isset($onrGroupsTableName)) { $onrSetParams['groupsTableName'] = $onrGroupsTableName; }
if (isset($onrAccessRightsActionsList)) { $onrSetParams['accessRightsActionsList'] = $onrAccessRightsActionsList; }
if (isset($onrGroupsTableAccessActionsName)) { $onrSetParams['groupsTableAccessActionsName'] = $onrGroupsTableAccessActionsName; }

if (isset($onrAPI) && !empty($onrAPI)) { $onrSetParams['API'] = true; }

$onrParams = array();
if (!isset($onrOther)) { $onrOther = array(); }
if (function_exists('onrSetParams')) { $onrParams = onrSetParams($onrSetParams, $onrOther); }
if (!isset($onrNoDisplayParams)) { $onrNoDisplayParams = array(); }
//-------------------------------------------SET PARAMS
?>