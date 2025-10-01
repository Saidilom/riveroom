<?php
if (!isset($onrIndex)) { die(); }

include_once(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'devdetect.php');
$mobile = false;
$dev_detect = new Mobile_Detect;
if ($dev_detect->isMobile()) { $mobile = true; }
if (!isset($onrConfig) || isset($onrConfig) && !is_array($onrConfig)) { die('Config not found (' . basename(__FILE__) . ')'); }
if (!isset($onrConfig['path']) || isset($onrConfig['path']) && !is_array($onrConfig['path']) || isset($onrConfig['path']) && is_array($onrConfig['path']) && !isset($onrConfig['path']['themes']) || isset($onrConfig['path']) && is_array($onrConfig['path']) && isset($onrConfig['path']['themes']) && !onrIsString($onrConfig['path']['themes'])) { die('Error in config (' . basename(__FILE__) . ')'); }
if (!is_dir($onrConfig['path']['themes'])) { die('Themes catalog not found (' . basename(__FILE__) . ')'); }
$onrThemePath = $onrConfig['path']['themes'] . OR_DIRECTORY_SEPARATOR . 'default';
if (isset($onrConfig['theme']) && onrIsString($onrConfig['theme']) && is_dir($onrConfig['path']['themes'] . OR_DIRECTORY_SEPARATOR . $onrConfig['theme'])) {
	$onrThemePath = $onrConfig['path']['themes'] . OR_DIRECTORY_SEPARATOR . $onrConfig['theme'];
} 
if (!is_dir($onrThemePath)) { die('Default theme not found (' . basename(__FILE__) . ')'); }
if (!file_exists($onrThemePath . OR_DIRECTORY_SEPARATOR . 'theme.php')) {
	die($onrThemePath . ' not found. Error in theme structure (' . basename(__FILE__) . ')');
} else {
	include_once($onrThemePath . OR_DIRECTORY_SEPARATOR . 'theme.php');
}
?>