<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (!isset($onrIndex)) { die(); }

function onrSession($params=array(), $id=false, $data=array(), $live=array(), $type='json', $rewrite=false) {
	
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dir = 'sessions'; 
	if (isset($params['catalogs']['sessions']) && !empty($params['catalogs']['sessions']) && !is_array($params['catalogs']['sessions'])) { 
		$dir = $params['catalogs']['sessions']; 
	}
	
	if (empty($live)) { $live['minutes'] = 1; }
	if (empty($type)) { $type = 'json'; }
	
	$res = array();
	$sysDir = onrSysDir();
	$catalog = $sysDir . $dirCache;
	if (!is_dir($catalog)) { onrCreateDir($catalog, true); }
	$catalog = $sysDir . $dirCache . ONR_DIRECTORY_SEPARATOR . $dir;
	if (!is_dir($catalog)) { onrCreateDir($catalog, true); }
	
	if (!isset($params['isAPI'])) { onrAutoClear($catalog, $live, $type); } 
	
	if (!$id) { return false; }
	
	if (empty($data)) { return false; }
	
	/*hide contacts*/
	if (isset($data['hidecontact']) && !empty($data['hidecontact'])) {
		unset($data['email']);
		unset($data['phone']);
	}
	
	$file = $catalog . ONR_DIRECTORY_SEPARATOR . $id . '.' .$type;
	if ($rewrite === true) { 
		onrCreateFile($file, $data); 
		return $data;
	}
	if (file_exists($file)) {
		return json_decode(file_get_contents($file), true);
	} else {
		if (onrCreateFile($file, $data)) { return $data; }
	}
	return false;
}// onrSession



function onrRemoveSession($data='', $params=array()) {
	if (empty($params) || !empty($params) && !is_array($params)) { return false; }
	$id = false;
	if (is_array($data) && isset($data['id']) && onrIsString($data['id'])) {
		$id = $data['id'];
	}
	if (onrIsString($data)) {
		$id = $data;
	}

	$type = 'json';
	$sessionName = onrSessionName();
	$sessionKey = 'session';
	$queryNames = array();
	if (isset($params['queryNames']) && !empty($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	
	$sessionKey = onrGetQueryName('session', $queryNames);
	
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { $type = $params['config']['filesType']; }
	if (!isset($params['catalogs']) && !isset($params['catalogs']['cache']) && !isset($params['catalogs']['sessions']) && !isset($params['catalogs']['users'])) { return false; }
	$sysDir = onrSysDir();
	$dataDirUsers = $sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['users'];
	$dataDirSessions = $sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'];
	
	if (is_dir($dataDirUsers) && !onrEmpty($id) && file_exists($dataDirUsers . ONR_DIRECTORY_SEPARATOR . $id . '.' . $type)) { 
		unlink($dataDirUsers . ONR_DIRECTORY_SEPARATOR . $id . '.' . $type);
	}
	
	if (is_dir($dataDirSessions) && isset($_SESSION[$sessionName][$sessionKey]['sid']) && is_string($_SESSION[$sessionName][$sessionKey]['sid'])) {
		if (file_exists($dataDirSessions . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.' . $type)) {
			unlink($dataDirSessions . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.' . $type);
		}
		$_SESSION[$sessionName][$sessionKey] = false;
		return true;
	}
	
	return false; 
}// onrRemoveSession



function onrCheckSession($params=array(), $loginOrId=false, $type='json') {
	if (empty($loginOrId)) { return false; }
	$dirCache = 'cache'; 
	if (isset($params['catalogs']['cache']) && !empty($params['catalogs']['cache']) && !is_array($params['catalogs']['cache'])) { 
		$dirCache = $params['catalogs']['cache']; 
	}
	
	$dir = 'sessions'; 
	if (isset($params['catalogs']['sessions']) && !empty($params['catalogs']['sessions']) && !is_array($params['catalogs']['sessions'])) { 
		$dir = $params['catalogs']['sessions']; 
	}
	
	$dir = $dirCache . ONR_DIRECTORY_SEPARATOR . $dir;
	
	$sysDir = onrSysDir();
	$catalog = $sysDir . $dir;
	$onrSessions = onrFilesList($catalog, $type);
	if (isset($onrSessions[0]) && isset($onrSessions[0]['error'])) { return false; }
	foreach ($onrSessions as $i => $sess) {
		if (isset($sess['path'])) {
			$sessData = json_decode(file_get_contents($sess['path']), true);
			if (isset($sessData['sid']) && isset($sessData['login']) && $sessData['login'] == $loginOrId) { return $sessData['sid']; }
			if (isset($sessData['sid']) && isset($sessData['id']) && $sessData['id'] == $loginOrId) { return $sessData['sid']; }
		}
	}
	
	return false;
}// onrCheckSession




function onrUpdateSessionFromCache($id=false, $data=array(), $params=array()) {
	if (empty($data) && empty($id) || !empty($data) && !is_array($data) && empty($id)) { return false; }
	if (empty($params) || !empty($params) && !is_array($params)) { return false; }
	
	$type = 'json';
	$sessionName = onrSessionName();
	$sessionKey = 'session';
	$queryNames = array();
	if (isset($params['queryNames']) && !empty($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	
	$sessionKey = onrGetQueryName('session', $queryNames);
	
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && onrIsString($params['config']['filesType'])) { $type = $params['config']['filesType']; }
	if (!isset($params['catalogs']) && !isset($params['catalogs']['cache']) && !isset($params['catalogs']['users'])) { return false; }
	$sysDir = onrSysDir();
	$dataDir = $sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['users'];
	if (!is_dir($sysDir . $params['catalogs']['cache'])) { onrCreateDir($sysDir . $params['catalogs']['cache'], true); }
	if (!is_dir($dataDir)) { onrCreateDir($dataDir, true); }
	
	onrAutoClear($dataDir, array('days' => 3), $type);
	
	if (!empty($data) && isset($data['id']) && !empty($data['id']) && onrIsString($data['id'])) {
		if (!isset($data['login']) || isset($data['login']) && onrEmpty($data['login'])) { return false; }
		unset($data['password']);
		unset($data['hash']);
		unset($data['author']);
		unset($data['editor']);
		unset($data['sort']);
		
		/*hide contacts*/
		if (isset($data['hidecontact']) && !empty($data['hidecontact'])) {
			unset($data['email']);
			unset($data['phone']);
		}
		
		$fileName = $data['id'] . '.' . $type;
		if (onrCreateFile($dataDir . ONR_DIRECTORY_SEPARATOR . $fileName, $data)) { return $data; }
	}
	
	$auth = onrAuthorization(false, $params);
	if (!isset($auth['result']) || isset($auth['result']) && empty($auth['result']) || isset($auth['result']) && !is_array($auth['result']) || isset($auth['error'])) {
		return false;
	}
	if (!empty($id) && onrIsString($id) && isset($auth['result']['id']) && $id == $auth['result']['id']) {
		$fileName = $id . '.' . $type;
		if (file_exists($dataDir . ONR_DIRECTORY_SEPARATOR . $fileName)) {
			$data = json_decode(file_get_contents($dataDir . ONR_DIRECTORY_SEPARATOR . $fileName), true);

			if (empty($data) || !empty($data) && isset($data['deleted']) || !empty($data) && isset($data['active']) && empty($data['active'])) {
				onrRemoveSession($data, $params);
				if (isset($_GET[onrGetQueryName('rest', $queryNames)]) || isset($onrAPI)) { 
					header("Content-Type: application/json;charset=utf-8");
					die('{"error":"' . onrTranslate('Authorization is invalid') . '"}');
				} else {
					$p = array('get' => array(onrGetQueryName('logout', $queryNames)));
					$url = onrUrl($p);
					header("Location: " . $url['url']); die; 
				}
				return false;
			} 
			
			$data = array_merge($auth['result'], $data);
			$_SESSION[$sessionName][$sessionKey] = $data;
			onrUpdateSession($data, $params);
			if (file_exists($dataDir . ONR_DIRECTORY_SEPARATOR . $fileName)) { unlink($dataDir . ONR_DIRECTORY_SEPARATOR . $fileName); }
			return $auth['result'];
		}
	}
	
	return false;
}// onrUpdateSessionFromCache



function onrUpdateSession($data=array(), $params=array()) {
	if (empty($data) || !empty($data) && !is_array($data)) { return false; }
	if (!isset($data['login']) || isset($data['login']) && onrEmpty($data['login'])) { return false; }
	if (!isset($data['name']) || isset($data['name']) && onrEmpty($data['name'])) { return false; }
	if (empty($params) || !empty($params) && !is_array($params)) { $params = array(); }
	if (!isset($params['queryNames']) || isset($params['queryNames']) && !is_array($params['queryNames'])) { $params['queryNames'] = array(); }
	$sessionLive = array();
	if (isset($params['sessionLive']) && !empty($params['sessionLive']) && is_array($params['sessionLive'])) { $sessionLive = $params['sessionLive']; }
	$id = false;
	if (isset($data['id'])) { $id = $data['id']; }
	
	$auth = onrAuthorization(false, $params);
	if ($id && isset($auth['result']) && !isset($auth['result']['error']) && isset($auth['result']['id']) && $id == $auth['result']['id'] && isset($auth['result']['sid']) && is_string($auth['result']['sid'])) {
		
		/* update SESSION */
		$sessionName = onrSessionName();
		$sessionKey = onrGetQueryName('session', $params['queryNames']);
		
		if (isset($_SESSION[$sessionName]) && isset($_SESSION[$sessionName][$sessionKey]) && isset($_SESSION[$sessionName][$sessionKey]['id'])) {
			if ($_SESSION[$sessionName][$sessionKey]['id'] == $id) { 
			
				if (isset($data['login']) && isset($data['password']) && !empty($data['login']) && !empty($data['password'])) {
					$_SESSION[$sessionName]['login'] = $data['login'];
					$_SESSION[$sessionName]['password'] = $data['password'];
				}
				
				foreach($_SESSION[$sessionName][$sessionKey] as $k => $v) {
					if (isset($data[$k])) { $_SESSION[$sessionName][$sessionKey][$k] = $data[$k]; }
				}
				
			}
		}
		/* update SESSION */
		
		if (isset($params['catalogs']) && isset($params['catalogs']['sessions'])) {
			unset($data['password']);
			unset($data['hash']);
			unset($data['author']);
			unset($data['editor']);
			unset($data['sort']);
			
			/*hide contacts*/
			if (isset($data['hidecontact']) && !empty($data['hidecontact'])) {
				unset($data['email']);
				unset($data['phone']);
			}
			
			$data['lastmod'] = date('d.m.Y H:i:s');
			$data['sid'] = $auth['result']['sid'];
			if (isset($auth['result']['start'])) { $data['start'] = $auth['result']['start']; }
			$auth['result'] = $data;
			$type = 'json';
			if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
				$type = $params['config']['filesType'];
			}
			return onrSession($params, $auth['result']['sid'], $data, $sessionLive, $type, true);
		}
	}
	return false;
}// onrUpdateSession



function onrLogOut($params=array()) {
	
    onrRedirectLoginPass('delete', $params);
	
	$sessionName = onrSessionName();
	$sessionKey = onrGetQueryName('session', $params['queryNames']);
	$sessionType = 'json';
	
	if (isset($params['config']) && isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
		$sessionType = $params['config']['filesType'];
	}
	
	if (isset($params['catalogs']) && isset($params['catalogs']['cache']) && isset($params['catalogs']['sessions']) && isset($params['queryNames'])) { 
		if (isset($_SESSION[$sessionName][$sessionKey]['sid']) && is_string($_SESSION[$sessionName][$sessionKey]['sid'])) {
			$sysDir = onrSysDir();
			if (file_exists($sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'] . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.' . $sessionType)) {
				unlink($sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'] . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.' . $sessionType);
			}
		} else {
			onrSession($params, false, false, array('seconds' => 12), $sessionType);
		}
	}
	
	$_SESSION[$sessionName] = array();
		
	unset($_SESSION['RF']);
	unset($_SESSION[$sessionName]);
	
	if (isset($_COOKIE[$sessionName])) {
		$_COOKIE[$sessionName] = false;
		$url = onrUrl();
		setcookie($sessionName, '', -1, "/", $url['name'], true);
		setcookie($sessionName, '', -1, "/", $url['rootUrl'], true);
		setcookie($sessionName, '', time()-10000); 
		unset($_COOKIE[$sessionName]); 
	}
	
	return true;
}



function onrRedirectLoginPass($action='get', $params=array()) {
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['queryNames']) || isset($params['queryNames'])  && !is_array($params['queryNames'])) { $params['queryNames'] = array(); }
	$login = false;
	$password = false;
	$sessionName = onrSessionName();
	$sessionKey = onrGetQueryName('session', $params['queryNames']);
	$postLoginName = 'login';
	$postPasswordName = 'password';
	if (!isset($_SESSION[$sessionName]) || isset($_SESSION[$sessionName]) && !is_array($_SESSION[$sessionName])) { $_SESSION[$sessionName] = array(); }
	
	if (isset($_SESSION[$sessionName][$sessionKey]) && !empty($_SESSION[$sessionName][$sessionKey]) && is_array($_SESSION[$sessionName][$sessionKey]) && isset($_SESSION[$sessionName][$sessionKey]['sid']) && is_string($_SESSION[$sessionName][$sessionKey]['sid']) || isset($_COOKIE[$sessionName]) && !empty($_COOKIE[$sessionName]) && is_string($_COOKIE[$sessionName])) {
		return false;
	}
	
	if (isset($params['queryNames']) && isset($params['queryNames']['login']) && !empty($params['queryNames']['login']) && is_string($params['queryNames']['login'])) {
		$postLoginName = $params['queryNames']['login'];
	}
	if (isset($params['queryNames']) && isset($params['queryNames']['password']) && !empty($params['queryNames']['password']) && is_string($params['queryNames']['password'])) {
		$postPasswordName = $params['queryNames']['password'];
	}
	if ($action == 'delete') { 
		if (isset($_SESSION[$sessionName]['redirect'])) {
			$_SESSION[$sessionName]['redirect'] = false;
			unset($_SESSION[$sessionName]['redirect']);
		}
		return false;
	}
	if ($action == 'set') { 
		$_SESSION[$sessionName]['redirect'] = array();
		if (isset($_POST[$postLoginName]) && !empty($_POST[$postLoginName]) && onrIsString($_POST[$postLoginName])) { 
			$_SESSION[$sessionName]['redirect'][$postLoginName] = $_POST[$postLoginName];
		}
		if (isset($_POST[$postPasswordName]) && !empty($_POST[$postPasswordName]) && onrIsString($_POST[$postPasswordName])) { 
			$_SESSION[$sessionName]['redirect'][$postPasswordName] = $_POST[$postPasswordName]; 
		}
		// from params
		if (isset($params[$postLoginName]) && !empty($params[$postLoginName]) && onrIsString($params[$postLoginName])) { 
			$_SESSION[$sessionName]['redirect'][$postLoginName] = $params[$postLoginName];
		}
		if (isset($params[$postPasswordName]) && !empty($params[$postPasswordName]) && onrIsString($params[$postPasswordName])) { 
			$_SESSION[$sessionName]['redirect'][$postPasswordName] = $params[$postPasswordName]; 
		}
	}
	if ($action == 'get') { 
		if (isset($_SESSION[$sessionName]['redirect']) && is_array($_SESSION[$sessionName]['redirect'])) {
			if (isset($_SESSION[$sessionName]['redirect'][$postLoginName]) && !empty($_SESSION[$sessionName]['redirect'][$postLoginName])) { 
				$login = $_SESSION[$sessionName]['redirect'][$postLoginName]; 
			}
			if (isset($_SESSION[$sessionName]['redirect'][$postPasswordName]) && !empty($_SESSION[$sessionName]['redirect'][$postPasswordName])) { 
				$password = $_SESSION[$sessionName]['redirect'][$postPasswordName]; 
			}
		}
		return array('login' => $login, 'password' => $password);
	}
	return false;
}



function onrAuthorization($db=array(), $params=array(), $l=false, $p=false) { 
	$res = array();
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['queryNames']) || isset($params['queryNames'])  && !is_array($params['queryNames'])) { $params['queryNames'] = array(); }
	$login = false;
	$password = false;
	$sessionName = onrSessionName();
	$postLoginName = 'login';
	$postPasswordName = 'password';
	$getLogoutName = 'logout';
	$rememberme = 'rememberme';
	$post = false;
	$client = onrClient();
	$ip = false;
	$userAgent = false;
	$sessionLive = array();
	$sessionKey = onrGetQueryName('session', $params['queryNames']);
	$sessionType = 'json';
	$cookieSep = '|:-+-:|';
	
	if (!isset($_SESSION[$sessionName]) || isset($_SESSION[$sessionName]) && !is_array($_SESSION[$sessionName])) { $_SESSION[$sessionName] = array(); }
	
	if (isset($params['queryNames']) && isset($params['queryNames']['login']) && !empty($params['queryNames']['login']) && is_string($params['queryNames']['login'])) {
		$postLoginName = $params['queryNames']['login'];
	}
	if (isset($params['queryNames']) && isset($params['queryNames']['password']) && !empty($params['queryNames']['password']) && is_string($params['queryNames']['password'])) {
		$postPasswordName = $params['queryNames']['password'];
	}
	
	if (isset($params[$postLoginName])) { $l = $params[$postLoginName]; }
	if (isset($params[$postPasswordName])) { $p = $params[$postPasswordName]; }
	
	// auth after redirect
	$afterRedirect = onrRedirectLoginPass('get', $params); 
	if (is_array($afterRedirect)) { //ag_log($afterRedirect);
		if (isset($afterRedirect['login']) && !empty($afterRedirect['login'])) { $l = $afterRedirect['login']; }
		if (isset($afterRedirect['password']) && !empty($afterRedirect['password'])) { $p = $afterRedirect['password']; }
	}
	
	$setSession = true;
	if ($l !== false || $p !== false) { $setSession = false; }
	
	if (isset($params['config']['filesType']) && !empty($params['config']['filesType']) && is_string($params['config']['filesType'])) {
		$sessionType = $params['config']['filesType'];
	}
	if (isset($params['sessionLive']) && !empty($params['sessionLive']) && is_array($params['sessionLive'])) { $sessionLive = $params['sessionLive']; }
	
	if ($setSession && isset($params['catalogs']) && isset($params['catalogs']['sessions']) && isset($params['queryNames'])) {
		onrSession($params, false, false, $sessionLive, $sessionType);
	}
	
	if (isset($client['ip']) && !empty($client['ip'])) { $ip = onrHash($client['ip']); }
	if (isset($client['user_agent']) && !empty($client['user_agent'])) { $userAgent = onrHash($client['user_agent']); } 
	
	if (isset($params['queryNames']) && isset($params['queryNames']['logout']) && !empty($params['queryNames']['logout']) && is_string($params['queryNames']['logout'])) {
		$getLogoutName = $params['queryNames']['logout'];
	}
	if (isset($params['queryNames']) && isset($params['queryNames']['rememberme']) && !empty($params['queryNames']['rememberme']) && is_string($params['queryNames']['rememberme'])) {
		$rememberme = $params['queryNames']['rememberme'];
	}
	
	/* Logout */
	if (isset($_GET[$getLogoutName])) {
		
		if (isset($params['catalogs']) && isset($params['catalogs']['cache']) && isset($params['catalogs']['sessions']) && isset($params['queryNames'])) { 
			if (isset($_SESSION[$sessionName][$sessionKey]['sid']) && is_string($_SESSION[$sessionName][$sessionKey]['sid'])) {
				$sysDir = onrSysDir();
				if (file_exists($sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'] . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.' . $sessionType)) {
					unlink($sysDir . $params['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $params['catalogs']['sessions'] . ONR_DIRECTORY_SEPARATOR . $_SESSION[$sessionName][$sessionKey]['sid'] . '.' . $sessionType);
				}
			} else {
				onrSession($params, false, false, array('seconds' => 12), $sessionType);
			}
		}
		
		$_SESSION[$sessionName] = array();
		
		unset($_SESSION['RF']);
		unset($_SESSION[$sessionName]);
		
		if (isset($_COOKIE[$sessionName])) {
			$_COOKIE[$sessionName] = false;
			$url = onrUrl();
			setcookie($sessionName, '', -1, "/", $url['name'], true);
			setcookie($sessionName, '', -1, "/", $url['rootUrl'], true);
			setcookie($sessionName, '', time()-10000); 
			unset($_COOKIE[$sessionName]); 
		}
		
		$prm = array('delete' => array($getLogoutName));
		$url = onrUrl($prm);
		header("Location: " . $url['url']); die; 
	}
	/* Logout */
	
	/* check client */
	if ($setSession) {
    	if ($ip !== false && !isset($_SESSION[$sessionName]['ip'])) { $_SESSION[$sessionName]['ip'] = $ip; }
    	if ($userAgent !== false && !isset($_SESSION[$sessionName]['user_agent'])) { $_SESSION[$sessionName]['user_agent'] = $userAgent; }
    
    	if (isset($_SESSION[$sessionName]['ip']) && $_SESSION[$sessionName]['ip'] != $ip) {
    		$_SESSION[$sessionName] = array();
    		$res['status'] = 'error';
    		$res['error'] = onrTranslate('Authorization is invalid'); 
    		return $res; 
    	}
    	
    	if (isset($_SESSION[$sessionName]['user_agent']) && $_SESSION[$sessionName]['user_agent'] != $userAgent) {
    		$_SESSION[$sessionName] = array();
    		$res['status'] = 'error';
    		$res['error'] = onrTranslate('Authorization is invalid'); 
    		return $res; 
    	}
	}
	/* check client */
	
	/*COOKIE*/
	if ($setSession) {
    	if (!isset($_SESSION[$sessionName][$sessionKey]) && isset($_COOKIE[$sessionName]) && !empty($_COOKIE[$sessionName]) && is_string($_COOKIE[$sessionName]) || isset($_SESSION[$sessionName][$sessionKey]) && empty($_SESSION[$sessionName][$sessionKey]) && isset($_COOKIE[$sessionName]) && !empty($_COOKIE[$sessionName]) && is_string($_COOKIE[$sessionName])) { 
    		$strCookie = $_COOKIE[$sessionName];
    		$strCookie = onrDecrypt($strCookie);
    		$arrCookie = explode($cookieSep, $strCookie);
    		$userID = false;
    		$userPass = false;
    		if (isset($arrCookie[0]) && isset($arrCookie[1]) && !empty($arrCookie[0]) && !empty($arrCookie[1])) {
    			$userID = $arrCookie[0];
    			$userPass = $arrCookie[1];
    		} 
    		
    		$url = onrUrl();
    		setcookie($sessionName, '', -1, "/", $url['name'], true);
    		setcookie($sessionName, '', -1, "/", $url['rootUrl'], true);
    		setcookie($sessionName, '', time()-10000); 
    		
    		$tables = array();
    		foreach($params['tables'] as $name => $data) {
    			if (isset($data['config']) && isset($data['config']['authorization']) && $data['config']['authorization'] == true) {
    				$tables[] = $name;
    			}
    		}
    		
    		if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) {
    			if (!empty($db) && is_array($db) && isset($db['host']) && isset($db['user']) && isset($db['password']) && isset($db['database'])) {
						$port = '';
						if (isset($db['port']) && (int)$db['port']) {
							 $port = ':' . (int)$db['port'];
						}
    				$link = new mysqli($db['host'] . $port, $db['user'], $db['password'], $db['database']);
    				$params['link'] = $link; 
    			}
    		} else {
    			$link = $params['link'];
    		}
    		
    		onrCharset($db, $params);
    		
    		if (!$link) {
    			$_SESSION[$sessionName] = array(); 
    			onrLogOut($params);
    			$res['status'] = 'error';
    			$res['error'] = onrTranslate('No database connection'); 
    			return $res;
    		}
    		
    		if ($link->connect_error) {
    			$_SESSION[$sessionName] = array();
    			onrLogOut($params);
    			$res['status'] = 'error';
    			$res['error'] = onrTranslate('No database connection'); 
    			return $res;
    		}
    		
    		$query = '';
    		foreach ($tables as $i => $table) {
    			$query .= '`' . $table . '`,';
    		}
    		if (!empty($query)) { 
    			$query = substr($query, 0, -1);  
    			$query = "SELECT * FROM " . $query . " WHERE id='" . $userID . "'";
    		}
    	
    		$res['result'] = array();
    		$data = false;
    		$data = mysqli_query($link, $query);
    		
    		if (isset($data->num_rows) && $data->num_rows > 0) {
    			while($row = $data->fetch_assoc()) { 
    				$row = onrDataProcessing($row, $params);
    				$res['result'][] = $row;
    			}
    		} 
    
    		mysqli_close($link);
    		
    		if (!onrEmpty($res['result']) && isset($res['result'][0]) && $userID && $userPass) { 
    			$res['result'] = $res['result'][0];
    			if (isset($res['result']['password']) && !onrEmpty($res['result']['password']) && $res['result']['password'] == $userPass) { 
    			
    				if (isset($res['result']['hash']) && is_string($res['result']['hash'])) { $res['result']['enterPassword'] = onrDecrypt($res['result']['hash']); }
    				
    				$_SESSION[$sessionName] = array();
    				
    				$active = 0;
    				if (isset($res['result']['active'])) { $active = $res['result']['active']; }
    				if ($active == 0) {
    					$res['result'] = false;
    					$res['error'] = onrTranslate('The account is disabled'); 
    					$res['errorCode'] = 'disabled';
    					$res['status'] = 'warning';
    					onrLogOut($params);
    					return $res;
    				}
    				
    				$sessionData = $res['result'];
    				$sessionData = onrFinalData($sessionData);
    				unset($sessionData['password']);
    				unset($sessionData['hash']);
    				unset($sessionData['enterPassword']);
    				unset($sessionData['author']);
    				unset($sessionData['editor']);
    				
    				if (isset($client['ip']) && !empty($client['ip'])) { $sessionData['ip'] = $client['ip']; }
    				if (isset($client['user_agent']) && !empty($client['user_agent'])) { $sessionData['user_agent'] = $client['user_agent']; }
					
                    $sessionData['sid'] = onrUniqID(4);
                    if ($sid = onrCheckSession($params, $userID, $sessionType)) { $sessionData['sid'] = $sid; }
                    
                    $sessionData['lastmod'] = time();
                    $sessionData['start'] = time();
                    $_SESSION[$sessionName][$sessionKey] = $sessionData;
                    $_SESSION[$sessionName][$sessionKey]['start'] = $sessionData['start']; 
                    
                    //onrSession($params, $sessionData['sid'], $sessionData, $sessionLive, $sessionType, true);
                    $token = $userID . $cookieSep . $userPass;
                    $token = onrEncrypt($token);
                    //setcookie($sessionName, $token, time() + (1000 * 60 * 60 * 24 * 30));
					setcookie($sessionName, $token, time() + (1000 * 60 * 60 * 24 * 30), '/', $url['name'], 0);
    				$res['status'] = 'done';
    				return $res;
    			}
    		}
    	}
    }// setSession
	/*COOKIE*/
	
	if ($setSession) {
    	if (isset($_SESSION[$sessionName]) && isset($_SESSION[$sessionName][$sessionKey]) && isset($_SESSION[$sessionName][$sessionKey]['sid']) && is_string($_SESSION[$sessionName][$sessionKey]['sid'])) {
    		//ag_log(array('admin' => $_SESSION[$sessionName][$sessionKey]['admin'], 'sid' => $_SESSION[$sessionName][$sessionKey]['sid'], 'get' => $_GET));
    		$sessionData = array();
    		$sessionData = $_SESSION[$sessionName][$sessionKey];
    		$sessionData['lastmod'] = date('d.m.Y H:i:s');
    		if (isset($_SESSION[$sessionName][$sessionKey]['start'])) { $sessionData['start'] = $_SESSION[$sessionName][$sessionKey]['start']; }
    		if (isset($params['catalogs']) && isset($params['catalogs']['sessions']) && isset($params['queryNames'])) {
    			
    			/*hide contacts*/
    			if (isset($sessionData['hidecontact']) && !empty($sessionData['hidecontact'])) {
    				unset($sessionData['email']);
    				unset($sessionData['phone']);
    			}
    			
    			onrSession($params, $_SESSION[$sessionName][$sessionKey]['sid'], $sessionData, $sessionLive, $sessionType);
    		}
    		$res['result'] = $_SESSION[$sessionName][$sessionKey];
    		$res['status'] = 'done';
    		return $res;
    	}
	}
	
	/* from DB */
	
	if (isset($_POST[$postLoginName]) && onrIsString($_POST[$postLoginName])) { 
		if ($setSession) { $_SESSION[$sessionName][$postLoginName] = $_POST[$postLoginName]; }
		$login = $_POST[$postLoginName];
		$post = true;
	}

	if (isset($_POST[$postPasswordName]) && !empty($_POST[$postPasswordName]) && onrIsString($_POST[$postPasswordName])) { 
		$password = onrHash($_POST[$postPasswordName]);
		if ($setSession) { $_SESSION[$sessionName][$postPasswordName] = $password; }
	}

	if ($l !== false || $p !== false) { $post = true; }
	if ($setSession) {
	    if (!empty($l) && !is_array($l) && !is_object($l)) { $_SESSION[$sessionName][$postLoginName] = $l; }
	    if (!empty($p) && !is_array($p) && !is_object($p)) { $_SESSION[$sessionName][$postPasswordName] = onrHash($p); }
	} else {
	    if (!empty($l) && !is_array($l) && !is_object($l)) { $login = $l; }
	    if (!empty($p) && !is_array($p) && !is_object($p)) { $password = onrHash($p); }
	}
	
	if ($setSession) {
	    if (isset($_SESSION[$sessionName][$postLoginName]) && !onrEmpty($_SESSION[$sessionName][$postLoginName]) && !is_array($_SESSION[$sessionName][$postLoginName]) && !is_object($_SESSION[$sessionName][$postLoginName])) { $login = $_SESSION[$sessionName][$postLoginName]; }
	    if (isset($_SESSION[$sessionName][$postPasswordName]) && !onrEmpty($_SESSION[$sessionName][$postPasswordName]) && !is_array($_SESSION[$sessionName][$postPasswordName]) && !is_object($_SESSION[$sessionName][$postPasswordName])) { $password = $_SESSION[$sessionName][$postPasswordName]; }
	}
	
	if (empty($login) && $post === true) { 
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = onrTranslate('Enter your username'); 
		$res['status'] = 'warning';
		return $res; 
	}
	
	if (empty($login)) { 
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = array('unauthorized' => onrTranslate('Authorization failed')); 
		$res['status'] = 'warning';
		return $res; 
	}
		
	if (!isset($params['tables']) || isset($params['tables']) && empty($params['tables']) || isset($params['tables']) && !is_array($params['tables'])) {
		$_SESSION[$sessionName] = array();
		$res['error'] = onrTranslate('Error in the parameter', 'tables'); 
		$res['status'] = 'error';
		return $res;
	}
	
	if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) {
		if (!$db || $db && !is_array($db)) {
			$_SESSION[$sessionName] = array();
			onrLogOut($params);
			$res['error'] = onrTranslate('Error in connection data'); 
			$res['status'] = 'error';
			return $res; 
		}
		if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { 
			$_SESSION[$sessionName] = array();
			onrLogOut($params);
			$res['error'] = onrTranslate('Error in connection data'); 
			$res['status'] = 'error';
			return $res; 
		}
		$port = '';
		if (isset($db['port']) && (int)$db['port']) {
		   $port = ':' . (int)$db['port'];
		}
		$link = new mysqli($db['host'] . $port, $db['user'], $db['password'], $db['database']); //ag_log($db['port']);
	} else {
		$link = $params['link'];
	}
	
	if ($link->connect_error) {
		$_SESSION[$sessionName] = array();
		onrLogOut($params);
		$res['error'] = onrTranslate('No database connection'); 
		$res['status'] = 'error';
		return $res;
	}
	$res['error'] = mysqli_connect_error();
	if (!$link) { 
	    $_SESSION[$sessionName] = array(); 
	    onrLogOut($params);
	    $res['error'] = onrTranslate('No database connection'); 
	    return $res; 
	}
	$params['link'] = $link; 
	onrCharset($db, $params);
	
	$tables = array();
	foreach($params['tables'] as $name => $data) {
		if (isset($data['config']) && isset($data['config']['authorization']) && $data['config']['authorization'] == true) {
			$tables[] = $name;
		}
	}
	
	if (empty($tables)) { 
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = onrTranslate('Authorization tables are missing'); 
		$res['status'] = 'error';
		return $res; 
	}
	
	$query = '';
	foreach ($tables as $i => $table) {
		$query .= '`' . $table . '`,';
	}
	if (!empty($query)) { 
		$query = substr($query, 0, -1);  
		$query = "SELECT * FROM " . $query . " WHERE login='" . $login . "'";
	} else { 
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = onrTranslate('System failure'); 
		$res['status'] = 'error';
		return $res;  
	}
	
	$res['result'] = array();
	$data = false;
	$data = mysqli_query($link, $query); // PHP 5.4 not worked !!!!!!!!!!!!

	if (!$data) { 
		if ($setSession) { onrCreateAdmin($db, $params); }
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = onrTranslate('Error in the authorization table structure'); 
		$res['status'] = 'error';
		return $res; 
	}

	if (isset($data->num_rows) && $data->num_rows > 0) {
		while($row = $data->fetch_assoc()) { 
			$row = onrDataProcessing($row, $params);
			$res['result'][] = $row;
		}

		if ($data->num_rows == 1) {
			$params['user'] = array();
			$params['user']['id'] = 'system';
			if (isset($res['result'][0])) { $params['user'] = $res['result'][0]; }
			if ($setSession) { $createNewBD = onrCreateFirstTables($params, $db); }
		}
	} 

	mysqli_close($link);
	
	if (onrEmpty($res['result']) || !isset($res['result'][0])) { 
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = onrTranslate('Is not a valid username'); 
		$res['status'] = 'warning';
		return $res; 
	}
	if (empty($password) && $post === true) {
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['error'] = onrTranslate('Enter password'); 
		$res['status'] = 'warning';
		return $res; 
	}
	
	if (isset($res['result'][0]['password']) && !is_array($res['result'][0]['password']) && !is_object($res['result'][0]['password'])) {
		$res['result'] = $res['result'][0];
		$res['result']['enterPassword'] = $password;
		
		$active = 0;
		if (isset($res['result']['active'])) { $active = $res['result']['active']; }
		if ($active == 0) {
			$_SESSION[$sessionName] = array(); 
			onrLogOut($params);
			$res['result'] = false;
			$res['error'] = onrTranslate('The account is disabled'); 
			$res['errorCode'] = 'disabled';
			$res['status'] = 'warning';
			return $res;
		}
		
		if (!onrEmpty($res['result']['password']) && $password == $res['result']['password']) { 
		
			$sessionData = $res['result'];
			$sessionData = onrFinalData($sessionData);
			unset($sessionData['password']);
			unset($sessionData['hash']);
			unset($sessionData['enterPassword']);
			unset($sessionData['author']);
			unset($sessionData['editor']);
			
			if (isset($client['ip']) && !empty($client['ip'])) { $sessionData['ip'] = $client['ip']; }
			if (isset($client['user_agent']) && !empty($client['user_agent'])) { $sessionData['user_agent'] = $client['user_agent']; }
			
			if ($setSession) {
    			if (!isset($_SESSION[$sessionName][$sessionKey])) {
    				$sessionData['sid'] = onrUniqID(4);
    				if ($sid = onrCheckSession($params, $login, $sessionType)) { $sessionData['sid'] = $sid; }
    				$sessionData['lastmod'] = time();
    				$sessionData['start'] = time();
    				$_SESSION[$sessionName][$sessionKey] = $sessionData;
    				$_SESSION[$sessionName][$sessionKey]['start'] = $sessionData['start']; 
    				
    				/*hide contacts*/
    				if (isset($sessionData['hidecontact']) && !empty($sessionData['hidecontact'])) {
    					unset($sessionData['email']);
    					unset($sessionData['phone']);
    				}
    				
    				onrSession($params, $sessionData['sid'], $sessionData, $sessionLive, $sessionType);
    			} 
			}
				
			/* set cookie */
			if ($setSession) {
    			if (isset($_POST[$rememberme]) && isset($sessionData['id'])) { 
    				$token = $sessionData['id'] . $cookieSep . $password;
    				$token = onrEncrypt($token);
    				//setcookie($sessionName, $token, time() + (1000 * 60 * 60 * 24 * 30));
					setcookie($sessionName, $token, time() + (1000 * 60 * 60 * 24 * 30), '/', $url['name'], 0);
    			}
			}
			/* set cookie */
			$res['status'] = '';
			return $res; 
			
		} else { 
			$_SESSION[$sessionName][$postPasswordName] = false;
			onrLogOut($params);
			$res['result'] = false;
			$res['error'] = onrTranslate('The password is incorrect'); 
			$res['status'] = 'warning';
			return $res; 
		}
	} else {
		$res['result'] = false;
		$_SESSION[$sessionName] = array(); 
		onrLogOut($params);
		$res['status'] = 'error';
		$res['error'] = onrTranslate('Error in the authorization table structure'); 
		return $res;
	}
	if (!isset($res['status'])) { $res['status'] = ''; }
	return $res;
}// onrAuthorization



function onrCreateAdmin($db=array(), $params=array()) { 
	$res = false;
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database']) || !isset($db['firstData']) || !isset($params['tables'])) { return $res; }
	if (!is_array($db['firstData'])) { return $res; }
	$db['firstData'] = onrAddPrefix($db['firstData'], $db);
	$req = array();
	$table = '';
	foreach($params['tables'] as $name => $data) {
		if (!onrEmpty($data) && isset($data['config']) && isset($data['config']['authorization']) && $data['config']['authorization'] == true && isset($db['firstData'][$name])) { 
			$table = $name;
			$req = $data;
			break;
		}
	}
	
	if (empty($table)) { return $res; }
	
	if ($query = onrCreateTable($table, $params)) {
		
		onrCharset($db, $params);
		
		$params['link']->query($query);
		
		$params['table'] = $table;
		$params['user'] = array();
		
		$stop = false;
		if (isset($db['firstData'][$table])) {
			foreach ($db['firstData'][$table] as $i => $d) {
				if (isset($d['login']) && onrIsString($d['login']) && !onrEmpty($d['login'])) {
					if (onrCheckLogin($d['login'], false, $params)) {
						$stop = true;
						break;
					}
				}
			}
		}
		
		if ($stop) { return $res; }
		
		$params['action'] = 'add';
		$params['original'] = true;
		if (isset($db['firstData'][$table][0])) { $params['user'] = $db['firstData'][$table][0]; $params['user']['id'] = 'system'; }
		$res = onrAddFirstData($params, $db);
	}	
	if ($res) {
		$url = onrUrl();
		header("Location: " . $url['url']); 
		die; 
	}	
}// onrCreateAdmin



function onrSendLoginData($user=array(), $params=array()) {
	if (onrEmpty($user) || !empty($user) && !is_array($user)) { return false; }
	if (!isset($params['queryNames'])) { $params['queryNames'] = array(); }
	$email = false;
	$login = false;
	$hash = false;
	$passw = false;
	$emailKey = onrGetQueryName('email', $params['queryNames']);
	$loginKey = onrGetQueryName('login', $params['queryNames']);
	$passwKey = onrGetQueryName('password', $params['queryNames']);
	$hashKey = 'hash';
	$rememberKey = onrGetQueryName('remember', $params['queryNames']);
	if (isset($user[$emailKey])) { $email = $user[$emailKey]; }
	if (isset($user[$loginKey])) { $login = $user[$loginKey]; }
	if (isset($user[$hashKey])) { $hash = $user[$hashKey]; }
	if (isset($user[$passwKey])) { $passw = $user[$passwKey]; }
	if (onrEmpty($email) || onrEmpty($login) || onrEmpty($hash)) { return false; }
	if (!onrIsString($email) || !onrIsString($login) || !onrIsString($hash)) { return false; }
	$decrypt = onrDecrypt($hash);
	if (onrHash($decrypt) != $passw) { $decrypt = '<span style="color:#ff3300">' . onrTranslate('Error') . '</span>'; }
	if (!isset($_SESSION[$rememberKey])) { $_SESSION[$rememberKey] = array(); }
	$signature = md5($email . $login . $hash);
	
	if (!isset($_SESSION[$rememberKey][$signature])) {
		$_SESSION[$rememberKey][$signature] = 1;
		$client = onrClient();
		$settings = array();
		$attachment = '';
		$teme = onrTranslate('Your login details');
		$text = onrTranslate('Login') . ': <strong>' . $login . '</strong><br>' . onrTranslate('Password') . ': <strong>' . $decrypt . '</strong><hr><small style="color:#555">' . date('d.m.Y H:i:s') . ' &#8226; ' . $client['ip'] . ' &#8226; ' . $client['referer'] . '</small>';
		$text .= '<br><small style="color:#555;font-size:10px">' . $client['user_agent'] . '</small>' .
		$name = '';
		$from = '';
		$to = $email;
		
		if (isset($params['config']) && is_array($params['config'])) {
			if (isset($params['config']['title']) && is_string($params['config']['title'])) { $name = $params['config']['title']; }
		}
		
		include('mail.php');
		onrMailer($to, $from, $name, $teme, $text, $attachment, $settings, $params);
		//ag_log(array($to, $text));
	}
	
	return true;
}// onrSendLoginData



function onrRemeberLogin($db, $params=array()) {
	$res = array('result' => false, 'params' => $params); 
	if (!isset($params['queryNames'])) { $params['queryNames'] = array(); }
	$table = false;
	$email = false;
	$captcha = false;
	$captchaKey = onrGetQueryName('captcha', $params['queryNames']);
	$postKey = onrGetQueryName('email', $params['queryNames']);
	if (isset($_POST[$postKey]) && !onrEmpty($_POST[$postKey]) && onrIsString($_POST[$postKey])) {
		$email = $_POST[$postKey];
	}
	if (isset($_POST[$captchaKey]) && !onrEmpty($_POST[$captchaKey]) && onrIsString($_POST[$captchaKey])) {
		$captcha = $_POST[$captchaKey];
	}
	if (empty($captcha)) {
		$res['error'] = onrTranslate('Enter the code from the image'); 
		return $res;
	}
	
	$cval = mb_strtoupper($captcha, 'UTF-8');
	$cval = onrHash($cval);
	$cstr = 1;
	if (CAPTCHA_COOKIE && isset($_COOKIE[CAPTCHA_COOKIE])) { $cstr = $_COOKIE[CAPTCHA_COOKIE]; }
	if ($cval != $cstr) { //ag_log(array('value' => $cval, 'cookie' => $cstr));
		return array('error' => 'Incorrect code from the image');
	}
	
	$res[$postKey] = $email;
	$user = onrGetItem($email, $table, $postKey, $db, $params);
	if (empty($user)) { 
		$res['error'] = onrTranslate('The user with the specified email address does not exist'); 
	} else {
		if (isset($user['error'])) { $res['error'] = onrTranslate($user['error']); return $res; }
		$loginKey = onrGetQueryName('login', $params['queryNames']);
		$passwKey = onrGetQueryName('password', $params['queryNames']);
		if (isset($user[0])) {
			$sent = false;
			foreach ($user as $i => $u) {
				$sent = onrSendLoginData($u, $params);
			}
			if ($sent) { 
				$res['result'] = array('done' => onrTranslate('The information was sent to the specified address') . ': ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8')); 
			} else {
				$res['error'] = onrTranslate('No Data'); 
			}
		} else {
			$res['error'] = onrTranslate('No Data'); 
		}
		
	}
	return $res;
}// onrRemeberLogin



function onrUser($key='', $params=array()) {
	$user = false;
	if (isset($params['user'])) { $user = $params['user']; }
	if (onrEmpty($user)) { return false; }
	if (!empty($key)) {
		if (is_array($key)) {
			$data = array();
			foreach ($key as $i => $k) {
				if (isset($user[$k])) {
					$data[$k] = $user[$k];
				}
			}
			if (!empty($data)) { return $data; }
		} else if (is_string($key) && isset($user[$key])) {
			return $user[$key];
		}
		return false;
	}
	return $user;
}// onrUser / Author / Editor

?>