<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (!isset($onrIndex)) { die(); }
if (!isset($onrParams) || isset($onrParams) && !is_array($onrParams)) { $onrParams = array(); }

if (isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['modules']) && !empty($onrCatalogs['modules']) && !is_array($onrCatalogs['modules'])) {
	$sysDir = onrSysDir();
	if (is_string($onrCatalogs['modules']) && is_dir($sysDir . $onrCatalogs['modules'])) {
		$onrModulesListDir = onrFilesList($sysDir . $onrCatalogs['modules'], 'dir', 'name');
		if (isset($onrModulesListDir[0]) && !isset($onrModulesListDir[0]['error'])) {
			
			$onrAuthForModules = onrAuthorization($onrDB, $onrParams);
			$onrAuthModules = false;
			$onrModulesUser = null;
			$onrModulesIsAdm = false;
			if (isset($onrAuthForModules['result']) && !onrEmpty($onrAuthForModules['result'])) {
				$onrAuthModules = true;
				$onrModulesUser = $onrAuthForModules['result'];
				$onr_modules_adm_key = 'admin';
				if (is_array($onrModulesUser) && isset($onrModulesUser[$onr_modules_adm_key]) && !empty($onrModulesUser[$onr_modules_adm_key])) {
					$onrModulesIsAdm = true;
				}
			}
			
			foreach($onrModulesListDir as $i => $d) {
				if (isset($d['path']) && file_exists($d['path'] . ONR_DIRECTORY_SEPARATOR . 'config.php')) {
					
					$onrModuleName = $i;
					if (isset($d['id'])) { $onrModuleName = $d['id']; }
					$onrModuleJsDir = $d['path'];
					$onrModuleCssDir = $d['path'];
					
					//if (is_dir($d['path'] . ONR_DIRECTORY_SEPARATOR . 'js')) { $onrModuleJsDir = $d['path'] . ONR_DIRECTORY_SEPARATOR . 'js'; }
					//if (is_dir($d['path'] . ONR_DIRECTORY_SEPARATOR . 'css')) { $onrModuleCssDir = $d['path'] . ONR_DIRECTORY_SEPARATOR . 'css'; }
					
					$onrModuleJs = onrFilesList($onrModuleJsDir, 'js', 'name', true, true);
					$onrModuleCss = onrFilesList($onrModuleCssDir, 'css', 'name', true, true);
					$onrModuleJson = onrFilesList($d['path'], 'json', 'name', true, false);
					
					$onrwidgets = array();
					$onrcontent = array();
					if (isset($onrModuleJson[0]) && !isset($onrModuleJson[0]['error'])) {
						foreach($onrModuleJson as $n => $widget) {
							$iswidget = false;
							$iscontent = false;
							if (isset($widget['path']) && !empty($widget['path'])) {
								$wName = $widget['path'];
								if (isset($widget['name']) && !empty($widget['name'])) {
									$wName = $widget['name'];
								}
								if (strpos($wName, 'widget') !== false) { $iswidget = true; }
								if (strpos($wName, 'content') !== false) { $iscontent = true; }
								if (!$iswidget && !$iscontent) { $iswidget = true; }
								if ($widgetContent = json_decode(file_get_contents($widget['path']), true)) { 
									if (isset($widget['catalog'])) { $widgetContent['catalog'] = $widget['catalog']; }
									if ($iswidget) { $onrwidgets[] = $widgetContent; }
									if ($iscontent) { $onrcontent[] = $widgetContent; }
								}
							}
						}
					}
					
					//unset($onrModuleJson);
					
					$onrParams[$onrCatalogs['modules']][$onrModuleName]['path'] = $d['path'];
					$onrParams[$onrCatalogs['modules']][$onrModuleName]['css'] = $onrModuleCss;
					$onrParams[$onrCatalogs['modules']][$onrModuleName]['js'] = $onrModuleJs;
					$onrParams[$onrCatalogs['modules']][$onrModuleName]['widgets'] = $onrwidgets;
					$onrParams[$onrCatalogs['modules']][$onrModuleName]['content'] = $onrcontent;
					
					//unset($onrModuleCss);
					//unset($onrModuleJs);
					//unset($onrwidgets);
					include($d['path'] . ONR_DIRECTORY_SEPARATOR . 'config.php');
				}
			}
			unset($onrModulesListDir);
		}
	} else {
		onrCreateDir($sysDir . $onrCatalogs['modules'], true);
	}
}
?>