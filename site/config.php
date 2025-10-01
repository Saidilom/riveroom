<?php
if (!isset($onrIndex)) { die(); }

if (!isset($onrConfig) || isset($onrConfig) && !is_array($onrConfig)) { $onrConfig = array(); }
$onrConfig['path'] = array(
	'site' => 'site',
	'themes' => 'themes',
	'specificity' => 'specificity'
);
$onrConfig['theme'] = 'default';
?>