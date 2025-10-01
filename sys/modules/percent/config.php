<?php // Shaklein Maksim | onriv.com | 05.01.2023 (c)
if (!isset($onrIndex) || !isset($onrParams)) { die(); }
$onrPercentReqConf = 'percent';
$onrPercentFncName = 'onrShowValuePercent';
$onrPercentClsName = 'onr-percent-field';

if (isset($onrParams) && is_array($onrParams) && isset($onrParams['tables']) && is_array($onrParams['tables'])) {  
	foreach ($onrParams['tables'] as $name_tbl => $tbl) {
		if (is_array($tbl) && isset($tbl['requisites']) && is_array($tbl['requisites'])) {
			foreach ($tbl['requisites'] as $req_name => $req_cfg) {
				if (is_array($req_cfg)) {
					if (isset($req_cfg[$onrPercentReqConf]) && !empty($req_cfg[$onrPercentReqConf]) && onrIsString($req_cfg[$onrPercentReqConf])) {
						
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) && !is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'] = array();
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'] = $onrPercentFncName;
						}
						if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && is_string($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && !onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] . ' ' . $onrPercentClsName;
						} else {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrPercentClsName;
						}
						
					}
				}
			}
		}
	}
}

?>