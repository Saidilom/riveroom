<?php // Shaklein Maksim | onriv.com | 20.06.2023 (c)
if (!isset($onrIndex) || !isset($onrParams)) { die(); }
$onrAggregatorTblName = 'settings';
$onrAggregatorReqName = 'siteslist';
$onrAggregatorFncName = 'onrAggregatorField';
$onrAggregatorClsName = 'onr-siteslist-field';

if (isset($onrDB) && is_array($onrDB) && isset($onrDB['prefix']) && onrIsString($onrDB['prefix'])) {
	$onrAggregatorTblName = $onrDB['prefix'] . $onrAggregatorTblName;
}

if (isset($onrParams) && is_array($onrParams) && isset($onrParams['tables']) && is_array($onrParams['tables'])) {  
	foreach ($onrParams['tables'] as $name_tbl => $tbl) {
		if ($name_tbl == $onrAggregatorTblName/* only table */ && is_array($tbl) && isset($tbl['requisites']) && is_array($tbl['requisites'])) {
			foreach ($tbl['requisites'] as $req_name => $req_cfg) {
				if (is_array($req_cfg)) {
					if ($req_name == $onrAggregatorReqName) {
						
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'] = $onrAggregatorReqName;
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) && !is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'] = array();
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'] = $onrAggregatorFncName;
						}
						if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && is_string($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && !onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] . ' ' . $onrAggregatorClsName;
						} else {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrAggregatorClsName;
						}
						
					}
				}
			}
		}
	}
}

?>