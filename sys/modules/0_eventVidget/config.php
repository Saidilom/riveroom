<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (!isset($onrIndex) || !isset($onrParams)) { die(); }

$ecUrl = onrUrl(); 
$ecName = basename(__FILE__);
$ecDir = dirname(__FILE__);
$ecType = 'json';
$ecDataDir = 'data';
$ecResult = array('error' => onrTranslate('unauthorized'));
$ecId = 'onr_event_calendar';

if (!isset($onrParams['config'])) { $onrParams['config'] = array(); }
if (!isset($onrParams['translate'])) { $onrParams['translate'] = array(); }

$onrECLang = 'en';
if (isset($onrParams['config']['language']) && !empty($onrParams['config']['language']) && is_string($onrParams['config']['language'])) {
	$onrECLang = $onrParams['config']['language'];
}

if ($onrECLang == 'ru') {
	$onrParams['translate']['Event calendar'] = 'Календарь событий';
	$onrParams['translate']['Add event'] = 'Добавить событие';
}
if ($onrECLang == 'de') {
	$onrParams['translate']['Event calendar'] = 'Veranstaltungskalender';
	$onrParams['translate']['Add event'] = 'Ereignis hinzufügen';
}
if ($onrECLang == 'it') {
	$onrParams['translate']['Event calendar'] = 'Calendario eventi';
	$onrParams['translate']['Add event'] = 'Aggiungi evento';
}
if ($onrECLang == 'es') {
	$onrParams['translate']['Event calendar'] = 'Calendario de eventos';
	$onrParams['translate']['Add event'] = 'Añadir evento';
}
if ($onrECLang == 'fr') {
	$onrParams['translate']['Event calendar'] = 'Calendrier des événements';
	$onrParams['translate']['Add event'] = 'Ajouter un événement';
}

if (!is_dir($ecDir . ONR_DIRECTORY_SEPARATOR . $ecDataDir)) { onrCreateDir($ecDir . ONR_DIRECTORY_SEPARATOR . $ecDataDir, true); }

/* add event */
if (isset($_POST['days']) && isset($_POST['date']) && is_string($_POST['date']) && isset($_POST[$ecId]) && !empty($_POST['days']) && isset($_POST['data']) && is_array($_POST['data'])) {
	
	$_POST['data'] = onrHtmlData($_POST['data']);
	$_POST['date'] = onrHtmlData($_POST['date']);
	$_POST['days'] = onrHtmlData($_POST['days']);
	
	if (isset($_POST['data']['title'])) { $_POST['data']['title'] = onrTextCut($_POST['data']['title'], 60, '...'); }
	if (isset($_POST['data']['content'])) { 
		$_POST['data']['content'] = onrTextCut($_POST['data']['content'], 300, '...'); 
		$_POST['data']['content'] = onrLineBreak($_POST['data']['content']);
		$_POST['data']['content'] = html_entity_decode($_POST['data']['content'], ENT_QUOTES, 'UTF-8');
		$_POST['data']['content'] = strip_tags($_POST['data']['content'], '<a><b><strong><i><em><u><small><span><sup><br>');
	}
	
	$ecEditId = false;
	if (isset($_POST['eventid'])) { $ecEditId = $_POST['eventid']; }
	
	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	$ecError = '';
	
	if (empty($onrAuthForModules) || !empty($onrAuthForModules) && isset($onrAuthForModules['error']) || !isset($onrAuthForModules['result']) || isset($onrAuthForModules['result']) && empty($onrAuthForModules['result'])) { 
		die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); 
	}
	
	if (empty($_POST['data']['title'])) {
		$ecError .= '<li>' . onrTranslate('The required field cannot be empty', '<strong>&laquo;' . onrTranslate('title') . '&raquo;</strong>') . '</li>';
	} 
	
	if (empty($_POST['data']['content'])) {
		$ecError .= '<li>' . onrTranslate('The required field cannot be empty', '<strong>&laquo;' . onrTranslate('content'). '&raquo;</strong>') . '</li>';
	}
	
	if (!empty($ecError)) {
		$ecError = '<ul>' . $ecError . '</ul>';
		$ecResult = array('error' => $ecError);
		die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); 
	}
	
	$ecDateDir = $ecDir . ONR_DIRECTORY_SEPARATOR . $ecDataDir . ONR_DIRECTORY_SEPARATOR . $_POST['date'];
	if (!is_dir($ecDateDir)) { onrCreateDir($ecDateDir, true); }
	$ecContent = array();
	if ($ecEditId) { 
		$ecEventID = $ecEditId; 
		if (file_exists($ecDateDir . ONR_DIRECTORY_SEPARATOR . $ecEventID . '.' . $ecType)) {
			$ecContent = json_decode(file_get_contents($ecDateDir . ONR_DIRECTORY_SEPARATOR . $ecEventID . '.' . $ecType), true);
			
			$onrEWUserId = false;
			$ecMyEvnt = false;
			if ($ecContent['author'] && isset($ecContent['author']['id']) && !empty($ecContent['author']['id'])) {
				$onrEWUserId = $ecContent['author']['id'];
			}
			if (isset($onrAuthForModules['result']) && isset($onrAuthForModules['result']['id']) && !empty($onrAuthForModules['result']['id']) && !empty($onrEWUserId) && $onrEWUserId == $onrAuthForModules['result']['id']) {
				$ecMyEvnt = true;
			}
			
			if (!$onrModulesIsAdm && !$ecMyEvnt) {
				$ecError .= '<li>' . onrTranslate('There are no access rights to perform this action') . '</li>';
			}
		}
	} else { 
		$ecEventID = onrUniqID(); 
	}
	$ecFile = $ecDateDir . ONR_DIRECTORY_SEPARATOR . $ecEventID . '.' . $ecType;
	$ecData = $_POST;
	$ecData['author'] = array();
	if (isset($ecContent['author'])) {
		$ecData['author'] = $ecContent['author'];
	} else {
		if (isset($onrAuthForModules['result']['id'])) { $ecData['author']['id'] = $onrAuthForModules['result']['id']; }
		if (isset($onrAuthForModules['result']['login'])) { $ecData['author']['name'] = $onrAuthForModules['result']['login']; }
		if (isset($onrAuthForModules['result']['name']) && !empty($onrAuthForModules['result']['name'])) { $ecData['author']['name'] = $onrAuthForModules['result']['name']; }
	}
	
	if (!empty($ecError)) {
		$ecError = '<ul>' . $ecError . '</ul>';
		$ecResult = array('error' => $ecError);
		die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); 
	}
	
	if (onrCreateFile($ecFile, $ecData)) {
		$ecData['id'] = $ecEventID;
		$ecResult = array('result' => $ecData);
	}
	die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}


/* get edit */
if (isset($_GET['edit']) && isset($_GET['event']) && !empty($_GET['event']) && isset($_GET['dir']) && !empty($_GET['dir']) && is_string($_GET['event']) && is_string($_GET['dir'])) {
	$_GET['event'] = onrHtmlData($_GET['event']);
	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	
	$ecError = '';
	
	$ecDirEdit = $ecDir . ONR_DIRECTORY_SEPARATOR . $ecDataDir . ONR_DIRECTORY_SEPARATOR . $_GET['dir'];
	
	if (!file_exists($ecDirEdit . ONR_DIRECTORY_SEPARATOR . $_GET['event'] . '.' . $ecType)) {
		$ecResult = array('error' => onrTranslate('Not found'));
		die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); 
	}
	
	$ecContent = json_decode(file_get_contents($ecDirEdit . ONR_DIRECTORY_SEPARATOR . $_GET['event'] . '.' . $ecType), true);
	
	$onrEWUserId = false;
	$ecMyEvnt = false;
	if ($ecContent['author'] && isset($ecContent['author']['id']) && !empty($ecContent['author']['id'])) {
		$onrEWUserId = $ecContent['author']['id'];
	}
	if (isset($onrAuthForModules['result']) && isset($onrAuthForModules['result']['id']) && !empty($onrAuthForModules['result']['id']) && !empty($onrEWUserId) && $onrEWUserId == $onrAuthForModules['result']['id']) {
		$ecMyEvnt = true;
	}
	
	if (!$onrModulesIsAdm && !$ecMyEvnt) {
		$ecError .= '<li>' . onrTranslate('There are no access rights to perform this action') . '</li>';
	}
	
	if (!empty($ecError)) {
		$ecError = '<ul>' . $ecError . '</ul>';
		$ecResult = array('error' => $ecError);
		die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); 
	}
	
	if (isset($ecContent['data']['content'])) { $ecContent['data']['content'] = onrLineBreak($ecContent['data']['content'], true); }
	$ecResult = array('result' => $ecContent);
	die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}


/* delete */
if (isset($_GET['delete']) && isset($_GET['event']) && !empty($_GET['event']) && isset($_GET['dir']) && !empty($_GET['dir']) && is_string($_GET['event']) && is_string($_GET['dir'])) {
	$_GET['event'] = onrHtmlData($_GET['event']);
	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	
	$ecDirDel = $ecDir . ONR_DIRECTORY_SEPARATOR . $ecDataDir . ONR_DIRECTORY_SEPARATOR . $_GET['dir'];
	
	$ecContent = json_decode(file_get_contents($ecDirDel . ONR_DIRECTORY_SEPARATOR . $_GET['event'] . '.' . $ecType), true);
	$ecError = '';
	$onrEWUserId = false;
	$ecMyEvnt = false;
	if ($ecContent['author'] && isset($ecContent['author']['id']) && !empty($ecContent['author']['id'])) {
		$onrEWUserId = $ecContent['author']['id'];
	}
	if (isset($onrAuthForModules['result']) && isset($onrAuthForModules['result']['id']) && !empty($onrAuthForModules['result']['id']) && !empty($onrEWUserId) && $onrEWUserId == $onrAuthForModules['result']['id']) {
		$ecMyEvnt = true;
	}
	
	if (!$onrModulesIsAdm && !$ecMyEvnt) {
		$ecError .= '<li>' . onrTranslate('There are no access rights to perform this action') . '</li>';
	}
	
	if (!empty($ecError)) {
		$ecError = '<ul>' . $ecError . '</ul>';
		$ecResult = array('error' => $ecError);
		die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); 
	}
	
	if (file_exists($ecDirDel . ONR_DIRECTORY_SEPARATOR . $_GET['event'] . '.' . $ecType)) { unlink($ecDirDel . ONR_DIRECTORY_SEPARATOR . $_GET['event'] . '.' . $ecType); }
	$ecResult = array('done' => $_GET['event']);
	die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

/* return event */
if (isset($_GET['events']) && $_GET['events'] == $ecId && isset($_GET['date']) && !empty($_GET['date']) && is_string($_GET['date'])) {
	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	
	$ecResult = array('result' => array());
	$ecEventDir = $ecDir . ONR_DIRECTORY_SEPARATOR . $ecDataDir . ONR_DIRECTORY_SEPARATOR . $_GET['date'];
	$ecSortOrder = false;
	if (isset($_GET['order']) && !empty($_GET['order'])) { $ecSortOrder = true; }
	$ecEventsFiles = onrFilesList($ecEventDir, $ecType, 'lastmod', $ecSortOrder);
	if (isset($ecEventsFiles[0]) && isset($ecEventsFiles[0]['error'])) { die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); }
	
	foreach ($ecEventsFiles as $ei => $ef) {
		$ecContent = array();
		if (isset($ef['path'])) { 
			$ecContent = json_decode(file_get_contents($ef['path']), true);
		}
		if (!empty($ecContent) && isset($ecContent['days'])) {
			$ecContentDays = $ecContent['days'];
			if (isset($ef['lastmod'])) { $ecContent['create'] = $ef['lastmod']; }
			if (isset($ef['id'])) { $ecContent['id'] = $ef['id']; }
			
			$ecForAll = false;
			$onrEWUserId = false;
			$ecMyEvnt = false;
			if (isset($ecContent['data']) && isset($ecContent['data']['forall']) && !empty($ecContent['data']['forall'])) { $ecForAll = true; }
			if (isset($ecContent['author']) && isset($ecContent['author']['id']) && !empty($ecContent['author']['id'])) { $onrEWUserId = $ecContent['author']['id']; }
			if (isset($onrAuthForModules['result']) && isset($onrAuthForModules['result']['id']) && !empty($onrAuthForModules['result']['id']) && !empty($onrEWUserId) && $onrEWUserId == $onrAuthForModules['result']['id']) {
				$ecMyEvnt = true;
			}
			
			if ($ecMyEvnt || $ecForAll) {
				foreach($ecContentDays as $d => $dv) {
					if (!isset($ecResult['result'][$d])) { $ecResult['result'][$d] = array(); }
					$ecContent['day'] = $dv;
					$ecResult['result'][$d][] = $ecContent;
					//unset($ecContent);
				}
				//unset($ecContentDays);
			}
		}
	}
	unset($ecEventsFiles);
	die (json_encode($ecResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
?>