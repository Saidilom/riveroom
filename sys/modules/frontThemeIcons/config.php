<?php // Shaklein Maksim | onriv.com | 05.01.2023 (c)
if (!isset($onrIndex) || !isset($onrParams)) { die(); }
$onrIconReqName = 'icon';
$onrIconFncName = 'onrIconsInput';
$onrIconClsName = 'onr-icons-field';
$onrIconAttrDir = '../themes/default/icons';
/*
$onrIconAttrDir = dirname(__FILE__);
$onrIconAttrUrl = onrUrl();
if (!empty($onrIconAttrDir)) {
	$iconsTempVar = explode(ONR_DIRECTORY_SEPARATOR, $onrIconAttrDir);
	$onrIconAttrDir = array_pop($iconsTempVar);
}
*/
if (is_dir($onrIconAttrDir)) {
	if (isset($onrParams) && is_array($onrParams) && isset($onrParams['tables'])) {  
		foreach ($onrParams['tables'] as $name_tbl => $tbl) {
			if (is_array($tbl) && isset($tbl['requisites']) && is_array($tbl['requisites'])) {
				foreach ($tbl['requisites'] as $req_name => $req_cfg) {
					if (is_array($req_cfg)) {
						if ($req_name == $onrIconReqName || isset($req_cfg['type']) && $req_cfg['type'] == $onrIconReqName) {
							
							if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'])) {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'] = $onrIconReqName;
							}
							if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) && !is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'])) {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'] = array();
							}
							if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'])) {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'] = $onrIconFncName;
							}
							if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && is_string($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && !onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'])) {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] . ' ' . $onrIconClsName;
							} else {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrIconClsName;
							}
							if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes']) && is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes'])) {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes']['data-url'] = $onrIconAttrDir;
							} else {
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes'] = array();
								$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes']['data-url'] = $onrIconAttrDir;
							}
						}
					}
				}
			}
		}
	}
}
?>