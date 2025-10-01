<?php // Shaklein Maksim | onriv.com | 20.06.2023 (c)
if (!isset($onrIndex) || !isset($onrParams)) { die(); }

$onrLocationTblName = 'rooms'; /* if for only one table */
$onrLocationReqName = 'location'; /* if by name */
$onrLocationReqType = 'map'; /* if by type */
$onrLocationFncName = 'onrLocationFieldStart';
$onrLocationClsName = 'onr-location';

if (isset($onrDB) && is_array($onrDB) && isset($onrDB['prefix']) && onrIsString($onrDB['prefix'])) {
	$onrLocationTblName = $onrDB['prefix'] . $onrLocationTblName;
}

if (isset($onrParams) && is_array($onrParams) && isset($onrParams['tables']) && is_array($onrParams['tables'])) { 
	foreach ($onrParams['tables'] as $name_tbl => $tbl) {
		if (/* $name_tbl == $onrLocationTblName && */is_array($tbl) && isset($tbl['requisites']) && is_array($tbl['requisites'])) {
			foreach ($tbl['requisites'] as $req_name => $req_cfg) {
				if (is_array($req_cfg)) {
					if (isset($req_cfg['type']) && $req_cfg['type'] == $onrLocationReqType) { /*if ($req_name == $onrLocationReqName) {*/
						
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'] = $onrLocationReqName;
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) && !is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'] = array();
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'] = $onrLocationFncName;
						}
						if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && is_string($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && !onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] . ' ' . $onrLocationClsName;
						} else {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrLocationClsName;
						}
						
					}
				}
			}
		}
	}
}

?>