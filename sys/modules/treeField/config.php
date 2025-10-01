<?php // Shaklein Maksim | onriv.com | 30.08.2023 (c)
if (!isset($onrIndex) || !isset($onrParams) || !isset($onrDB)) { die(); }

$onrTreeReqType = 'tree';
$onrTreeReqName = 'Tree';
$onrTreeFncName = 'onrTreeField';
$onrTreeClsName = 'onr-tree-field';

$onrTreeConfig = array(
	'cells' => array(
		'active' => 'active'
	),
	'settings' => array(
		'limit' => 1000
	)
);

function onrGetListTreeItems($table='', $db=array(), $params=array()) {
	$res = array();
	if (onrEmpty($table) || !onrIsString($table)) { return $res; }
	if (!is_array($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['settings']) || isset($params['config']['settings']) && !is_array($params['config']['settings'])) { $params['config']['settings'] = array(); }
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix'])) { $prefix = $db['prefix']; }
	$limit = 100;
	$active = 'active';
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active']; 
	}
	if (isset($params['config']['settings']['limit']) && (int)$params['config']['settings']['limit']) { 
		$limit = (int)$params['config']['settings']['limit'];
	}
	$sortOrder = '';
	$order = true;
	$sort = 'sort';
	$params['table'] = $prefix . $table;
	$tableConfig = onrGetTableConfig($params);
	$columns = onrGetColumns($params);
	if (isset($tableConfig['order'])) { $order = $tableConfig['order']; }
	if (isset($tableConfig['sort']) && !empty($tableConfig['sort']) && is_string($tableConfig['sort'])) { $sort = $tableConfig['sort']; }
	if (!empty($columns) && array_key_exists($sort, $columns)) { 
		if ($order === false) { 
			$sortOrder = ' ORDER BY ' . $sort . ' DESC'; 
		} else {
			$sortOrder = ' ORDER BY ' . $sort;
		}
	}
	$query = "SELECT * FROM `" . $prefix . $table . "` WHERE " . $active . "=1" . $sortOrder . " LIMIT " . $limit;
	$link = null;
	try {
		$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database']);
	} catch (Exception $e) {
		//ag_log($e->getMessage());
		return $res;
	}
	if (!$link) { $res['error'] = 'No database connection'; return $res; }
	if ($link->connect_error) { $res['error'] = 'No database connection'; return $res; }
	$params['link'] = $link; 
	onrCharset($db, $params);
	$data = mysqli_query($link, $query);

	if ($data && isset($data->num_rows) && $data->num_rows > 0) {
		while($row = $data->fetch_assoc()) {
			$row = onrDataProcessing($row, $params);
			$res[] = $row;
		}
	}
	mysqli_close($link);
	
	if (onrEmpty($res)) { $res = array(); }
	
	return $res;
}// onrGetListTreeItems



function onrItemsForTree($table='', $db=array(), $params=array()) {
	$res = array();
	if (onrIsString($table)) {
		$a = array($table);
		$table = $a;
	}
	if (onrEmpty($table) || !is_array($table)) { return $res; }
	if (!is_array($db) || onrEmpty($db)) { return $res; }
	if (!is_array($params)) { $params = array(); }
	$items = array();
	$r = array();
	foreach($table as $i => $tableName) {
		$items = onrGetListTreeItems($tableName, $db, $params);
		foreach($items as $n => $item) {
			if (isset($item['id']) && onrIsString($item['id']) && !onrEmpty($item['id'])) {
				$r[$item['id']] = $item;
			}
		}
		$res[$tableName] = $r;
		if (isset($res[$tableName]['error'])) { unset($res[$tableName]); }
		$items = array();
		$r = array();
	}
	return $res;
}// onrItemsForTree



if (isset($onrParams) && is_array($onrParams) && isset($onrParams['tables']) && is_array($onrParams['tables'])) {
	$onrTreeParams = $onrParams;
	if (isset($onrTreeParams['config']) && is_array($onrTreeParams['config'])) { 
		$onrTreeParams['config'] = array_merge($onrTreeConfig, $onrTreeParams['config']);
	} else {
		$onrTreeParams['config'] = $onrTreeConfig;
	}
	foreach ($onrParams['tables'] as $name_tbl => $tbl) {
		if (is_array($tbl) && isset($tbl['requisites']) && is_array($tbl['requisites'])) {
			foreach ($tbl['requisites'] as $req_name => $req_cfg) {
				if (is_array($req_cfg)) {
					if (isset($req_cfg['type']) && $req_cfg['type'] == $onrTreeReqType) {
						
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'] = $onrTreeReqName;
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) && !is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'] = array();
						}
						if (isset($req_cfg['table']) && !empty($req_cfg['table'])) { 
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['items'] = onrItemsForTree($req_cfg['table'], $onrDB, $onrTreeParams); 
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'] = $onrTreeFncName;
						}
						if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && is_string($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && !onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] . ' ' . $onrTreeClsName;
						} else {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrTreeClsName;
						}
					
					}
				}
			}
		}
	}
}

?>