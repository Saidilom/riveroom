<?php // Shaklein Maksim | onriv.com | 05.01.2023 (c)
if (!isset($onrIndex) || !isset($onrParams)) { die(); }
$onrPeriodReqName = 'booking_range_dates';
$onrPeriodFncName = 'onrPeriodDatesInput';
$onrPeriodClsName = 'onr-dates-field';
$onrPeriodLang = 'en';


if (isset($onrParams['config']) && is_array($onrParams['config'])) {
	if (isset($onrParams['config']['language']) && is_string($onrParams['config']['language']) && !empty($onrParams['config']['language'])) {
		$onrPeriodLang = $onrParams['config']['language']; //ag_log($mw_conf['lang']);
	}
}

if ($onrPeriodLang == 'ru') {
	$onrParams['translate']['check_in'] = 'Заезд';
	$onrParams['translate']['check_out'] = 'Выезд';
	/*...*/
}



if (isset($onrParams) && is_array($onrParams) && isset($onrParams['tables']) && is_array($onrParams['tables'])) {  
	foreach ($onrParams['tables'] as $name_tbl => $tbl) {
		if (is_array($tbl) && isset($tbl['requisites']) && is_array($tbl['requisites'])) {
			foreach ($tbl['requisites'] as $req_name => $req_cfg) {
				if (is_array($req_cfg)) {
					if ($req_name == $onrPeriodReqName || isset($req_cfg['type']) && $req_cfg['type'] == $onrPeriodReqName) {
						
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['title'] = $onrPeriodReqName;
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']) && !is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html'] = array();
						}
						if (!isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) || isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function']) && onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['function'] = $onrPeriodFncName;
						}
						if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && is_string($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className']) && !onrEmpty($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] . ' ' . $onrPeriodClsName;
						} else {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['className'] = $onrPeriodClsName;
						}
						/*
						$onrPeriodAttrDir = '';
						if (isset($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes']) && is_array($onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes'])) {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes']['data-url'] = $onrPeriodAttrDir;
						} else {
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes'] = array();
							$onrParams['tables'][$name_tbl]['requisites'][$req_name]['html']['attributes']['data-url'] = $onrPeriodAttrDir;
						}
						*/
					}
				}
			}
		}
	}
}

?>