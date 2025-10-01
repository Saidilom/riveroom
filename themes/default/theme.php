<?php // author: Шаклеин Максим (Shaklein Maksim) (c) dec 2022
if (!isset($onrIndex) || !isset($onrConfig)) { die(); }

$noscript = false;
if (isset($_GET['noscript'])) {
	$_SESSION['noscript'] = true;
	$noscript = true;
	$url = onrUrl();
	header("Location: " . onrDeleteGet($url['url'], 'noscript'), true, 302);
	die();
}
if (isset($_SESSION['noscript'])) { $noscript = true; }

if (isset($_GET['language'])) {
	$url = onrUrl();
	header("Location: " . onrDeleteGet($url['url'], 'language'), true, 302);
	die();
}

if (!isset($onrCatalogs) || isset($onrCatalogs) && !is_array($onrCatalogs)) {
	$onrCatalogs = array(
		'storage' => 'storage',
		'thumbs' => 'thumbs',
		'middle' => 'middle',
		'files' => 'files'
	);
}

if (!isset($onrConfig['language']) || isset($onrConfig['language']) && onrEmpty($onrConfig['language']) || isset($onrConfig['language']) && !is_string($onrConfig['language'])) {
	$onrConfig['language'] = 'en';
}

$language_selection = 0;
$limit_page_items = 9;
$limit_search_items = 18;

$top_search_form = false;

$settings_menu_tree = array();
$settings_menu_home = false;
$settings_breadcrumbs_home = false;
$settings_menu_rooms = false;
$settings_menu_home_title = onrTranslate('Home page');
$settings_menu_home_description = onrTranslate('To book');
$settings_menu_home_icon = 'icon-home-1a';
$settings_menu_rooms_title = onrTranslate('Rooms');
$settings_menu_rooms_description = onrTranslate('Photos and description');
$settings_menu_rooms_icon = 'icon-list-1a';

$settings_menu_articles_title = onrTranslate('Articles');
$settings_menu_articles_description = onrTranslate('Posts');

$onrSortCell = 'sort';
$onrNewsSortOrder = true;

$onrData = array();

$onrSettingsID = false;

if (isset($onrConfig['settings']) && is_array($onrConfig['settings'])) {
	
	if (isset($onrConfig['settings']['id']) && onrIsString($onrConfig['settings']['id']) && !empty($onrConfig['settings']['id'])) { 
		$onrSettingsID = $onrConfig['settings']['id']; 
	}
	if (isset($onrConfig['settings']['top_search_form_menu'])) {
		$top_search_form = $onrConfig['settings']['top_search_form_menu'];
	}
	if (isset($onrConfig['settings']['language_selection']) && !empty($onrConfig['settings']['language_selection'])) {
		$language_selection = 1;
	}
	if (isset($onrConfig['settings']['limit_page_items']) && (int)$onrConfig['settings']['limit_page_items']) {
		$limit_page_items = (int)$onrConfig['settings']['limit_page_items']; /* no in settings */
	}
	if (isset($onrConfig['settings']['limit_search_items']) && (int)$onrConfig['settings']['limit_search_items']) {
		$limit_search_items = (int)$onrConfig['settings']['limit_search_items']; /* no in settings */
	}
	/* menu */
	if (isset($onrConfig['settings']['menu']) && is_array($onrConfig['settings']['menu']) && !empty($onrConfig['settings']['menu'])) {
		$settings_menu_tree = $onrConfig['settings']['menu'];
	}
	if (isset($onrConfig['settings']['menu_home'])) {
		$settings_menu_home = $onrConfig['settings']['menu_home'];
	}
	if (isset($onrConfig['settings']['breadcrumbs_home'])) {
		$settings_breadcrumbs_home = $onrConfig['settings']['breadcrumbs_home'];
	}
	if (isset($onrConfig['settings']['home_name']) && !onrEmpty($onrConfig['settings']['home_name'])) {
		$settings_menu_home_title = onrTranslateData($onrConfig['settings']['home_name'], $onrConfig['language']);
		if (empty($settings_menu_home_title)) { $settings_menu_home_title = onrTranslate('Home page'); }
	}
	if (isset($onrConfig['settings']['home_description']) && !onrEmpty($onrConfig['settings']['home_description'])) {
		$settings_menu_home_description = onrTranslateData($onrConfig['settings']['home_description'], $onrConfig['language']);
		if (empty($settings_menu_home_description)) { $settings_menu_home_description = onrTranslate('To book'); }
	}
	if (isset($onrConfig['settings']['home_icon']) && !onrEmpty($onrConfig['settings']['home_icon']) && is_string($onrConfig['settings']['home_icon'])) {
		$settings_menu_home_icon = $onrConfig['settings']['home_icon'];
	}
	
	if (isset($onrConfig['settings']['menu_rooms'])) {
		$settings_menu_rooms = $onrConfig['settings']['menu_rooms'];
	}
	if (isset($onrConfig['settings']['rooms_name']) && !onrEmpty($onrConfig['settings']['rooms_name'])) {
		$settings_menu_rooms_title = onrTranslateData($onrConfig['settings']['rooms_name'], $onrConfig['language']);
		if (empty($settings_menu_rooms_title)) { $settings_menu_rooms_title = onrTranslate('Rooms'); }
	}
	if (isset($onrConfig['settings']['rooms_description']) && !onrEmpty($onrConfig['settings']['rooms_description'])) {
		$settings_menu_rooms_description = onrTranslateData($onrConfig['settings']['rooms_description'], $onrConfig['language']);
		if (empty($settings_menu_rooms_description)) { $settings_menu_rooms_description = onrTranslate('Photos and description'); }
	}
	if (isset($onrConfig['settings']['rooms_icon']) && !onrEmpty($onrConfig['settings']['rooms_icon']) && is_string($onrConfig['settings']['rooms_icon'])) {
		$settings_menu_rooms_icon = $onrConfig['settings']['rooms_icon'];
	}
}



$onrRoomsTable = 'rooms';
if (isset($onrConfig) && isset($onrConfig['tables']) && is_array($onrConfig['tables']) && isset($onrConfig['tables']['rooms']) && !empty($onrConfig['tables']['rooms']) && onrIsString($onrConfig['tables']['rooms'])) {
	$onrRoomsTable = $onrConfig['tables']['rooms'];
}

$onrTranslate = array();
if (isset($onrConfig['language'])) { $onrTranslate = onrLanguage($onrConfig['language'], '', $onrParams); }



$onrThemeConfig = array(
	'path' => $onrThemePath,
	'js' => array(
		'main' => $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'functions.js'
	),
	'css' => array(
		$onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'style.css',
		$onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'layout.css',
		$onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'color.css',
		$onrThemePath . OR_DIRECTORY_SEPARATOR . 'icons' . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'icons.css',
		$onrThemePath . OR_DIRECTORY_SEPARATOR . 'icons' . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'animation.css'
	),
	'prefetch' => array(
		$onrThemePath . OR_DIRECTORY_SEPARATOR . 'icons' . OR_DIRECTORY_SEPARATOR . 'font' . OR_DIRECTORY_SEPARATOR . 'icons.woff'
	),
	'preload' => array(),
	
	'noindex' => false,
	'svg' => 'sys' . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'svg' . OR_DIRECTORY_SEPARATOR . 'gray' . OR_DIRECTORY_SEPARATOR . '', /* ??? */
	'onright' => 0,
	'noscript' => $noscript,
	'noimage' => $onrThemePath . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'noimage.svg',

	'storage' => $onrCatalogs['storage'],
	'thumbs' => $onrCatalogs['thumbs'],
	'middle' => $onrCatalogs['middle'],
	'files' => $onrCatalogs['files'],
	
	'mobile' => $mobile,
	
	'lang' => $onrConfig['language'],
	'translate' => $onrTranslate,
	'language_selection' => $language_selection,
	'used_languages' => $_usedLanguages,
	'languages' => $onrLanguageNames,
	'queryNames' => $onrParams['queryNames'],
	'replaces' => $onrReplaces,
	
	'pages' => array( // get => table
		'part' => array(),
		'status' => array('table' => 'orders', 'title' => onrTranslate('Order page'), 'description' => onrTranslate('Booking Information'), 'status' => true),
		'rooms' => array('list' => 'rooms', 'limit' => $limit_page_items, 'sort' => $onrSortCell, 'order' => true, 'title' => $settings_menu_rooms_title, 'description' => $settings_menu_rooms_description, 'key' => 'room', 'thumbs' => true),
		'room' => array('table' => 'rooms'),
		'article' => array('table' => 'articles'),
		'articles' => array('table' => 'articles', 'title' => $settings_menu_articles_title, 'description' => $settings_menu_articles_description, 'key' => 'article'),
		'category' => array('table' => 'category', 'list' => 'articles', 'limit' => $limit_page_items, 'key' => 'article', 'sort' => $onrSortCell, 'order' => $onrNewsSortOrder, 'category' => true),
		'search' => array('list' => array('rooms', 'articles', 'category'), 'limit' => $limit_search_items, 'sort' => $onrSortCell, 'order' => true, 'title' => onrTranslate('Search'), 'description' => onrTranslate('Search results'), 'search' => true)
	),
	
	'top_search_form' => $top_search_form, // top search form !!!!!!!!!!!!!!
	'additional_menu' => null,
	
	'menu_home' => $settings_menu_home,
	'breadcrumbs_home' => $settings_breadcrumbs_home,
	'menu_home_title' => $settings_menu_home_title,
	'menu_home_description' => $settings_menu_home_description,
	'menu_home_icon' => $settings_menu_home_icon,
	
	'menu_rooms' => $settings_menu_rooms,
	'menu_rooms_title' => $settings_menu_rooms_title,
	'menu_rooms_description' => $settings_menu_rooms_description,
	'menu_rooms_icon' => $settings_menu_rooms_icon,
	
	'sitemap_key' => 'sitemap',
	
	'params' => $onrParams
);



include_once($onrThemePath . OR_DIRECTORY_SEPARATOR . 'color.php');
include_once($onrThemePath . OR_DIRECTORY_SEPARATOR . 'config.php'); /* !!! data dev */
if (isset($onrSpecificity)) { include_once($onrSpecificity); } // --------------- booking rest api AND EXTRA CONFIG


/* EXTRA CONFIG */
$onrThemeConfig['params'] = $onrParams; /* + onrConfig after $onrSpecificity */
$onrThemeConfig['currency'] = getCurrencyFromSettings($onrDB, $onrThemeConfig, $onrParams);



function isHome() {
	if (onrEmpty($_GET, true)) { return true; }
	global $onrThemeConfig;
	if (is_array($onrThemeConfig) && isset($onrThemeConfig['pages']) && is_array($onrThemeConfig['pages'])) {
		foreach($onrThemeConfig['pages'] as $key => $prm) {
			if (isset($_GET[$key])) { return false; }
		}
	}
	return true;
}



function isPage() {
	if (isHome()) { return false; }
	global $onrThemeConfig;
	if (!isset($onrThemeConfig['pages']) || isset($onrThemeConfig['pages']) && !is_array($onrThemeConfig['pages'])) {
		return false;
	}
	foreach ($_GET as $k => $v) { 
		if (!isset($onrThemeConfig['pages'][$k])) { return 1; }
	}
	return true;
}



function isItem() {
	if (isHome()) { return false; }
	global $onrThemeConfig;
	if (!isset($onrThemeConfig['pages']) || isset($onrThemeConfig['pages']) && !is_array($onrThemeConfig['pages'])) {
		return false;
	}
	foreach($onrThemeConfig['pages'] as $key => $page) {
		if (is_array($page) && !empty($page)) {
			if (!isset($page['list']) || isset($page['list']) && empty($page['list'])) {
				if (isset($_GET[$key]) && !empty($_GET[$key]) && is_string($_GET[$key])) {
					return true;
				}
			}
		}
	}
	return false;
}



function pageData($config=array(), $db=array()) {
	$res = array();
	if (!is_array($db) || empty($db)) { return $res; }
	if (!isPage()) { return $res; }
	if (!is_array($config)) { $config = array(); }
	$params = array();
	if (isset($config['params']) && is_array($config['params'])) { $params = $config['params']; }
	$tables = array();
	if (isset($params['tables']) && !empty($params['tables']) && is_array($params['tables'])) { $tables = $params['tables']; }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['result']) || isset($params['config']['result']) && !is_array($params['config']['result'])) { $params['config']['result'] = array(); }
	$get = array();
	$page = array();
	$limit = false;
	$order = null;
	$sort = false;
	$table = false;
	$list = false;
	$id = false;
	$key = false;
	$get = clearQueryValues($_GET);
	$part = 0;
	$title = false;
	$description = false;
	$thumbs = false;
	$catPage = false;
	$search = false;
	$status = false;
	$partKey = 'part';
	if (isset($params['queryNames']) && is_array($params['queryNames'])) {
		$partKey = onrGetQueryName($partKey, $params['queryNames']);
	}
	if (isset($get[$partKey]) && (int)$get[$partKey]) { $part = (int)$get[$partKey]; }
	if (isset($config['pages']) && is_array($config['pages']) && !empty($config['pages'])) {
		if (isset($get['id']) && !empty($get['id']) && onrIsString($get['id'])) { 
			$id = $get['id'];
		}
		foreach ($get as $k => $v) {
			if (isset($config['pages'][$k]) && !empty($config['pages'][$k]) && is_array($config['pages'][$k])) {
				$page = $config['pages'][$k];
				if (!empty($v) && onrIsString($v)) { 
					$id = $v;
					$key = $k;
				}
				//break;
			}
		}
	}
	if ($id && strpos($id, ',') !== false) {
		$temp = onrToArray($id, ',');
		foreach ($temp as $i => $v) {
			if (!empty($v)) { $id = $v; }
		}
	}
	if (empty($page)) { return $res; }
	if (isset($page['table']) && onrIsString($page['table']) && !onrEmpty($page['table'])) { $table = $page['table']; }
	if ($key == $table && $id) {
		$catPage = true;
	}
	if (isset($page['list']) && !onrEmpty($page['list'])) {
		if (is_array($page['list']) || onrIsString($page['list'])) { $list = $page['list']; } 
		if (!is_array($list)) {
			$temp = array($list);
			$list = $temp;
		}
	}
	if (isset($page['limit']) && (int)$page['limit']) { $limit = (int)$page['limit']; }
	if (isset($page['order'])) { $order = $page['order']; }
	if (isset($page['sort']) && onrIsString($page['sort'])) { $sort = $page['sort']; }
	if (isset($page['title'])) { $title = $page['title']; }
	if (isset($page['description'])) { $description = $page['description']; }
	if (isset($page['key']) && onrIsString($page['key'])) { $key = $page['key']; }
	if (isset($page['thumbs']) && !empty($page['thumbs'])) { $thumbs = true; }
	if (isset($page['search'])) { $search = $page['search']; }
	if (isset($page['status']) && !empty($page['status'])) { $status = true; }
	if (!$table && !$list) { return $res; }
	$res['page'] = array('id' => $id, 'table' => $table, 'key' => $key, 'list' => $list, 'limit' => $limit, 'part' => $part, 'title' => $title, 'description' => $description, 'thumbs' => $thumbs, 'search' => $search, 'order' => $order);
	$res['data'] = array();
	$res['conf'] = array();
	$active = 'active';
	$nosearch = 'nosearch';
	$articles_order = null;
	$articles_order_cell = 'articles_order';
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active'];
	}
	if (isset($params['config']['cells']['nosearch']) && is_string($params['config']['cells']['nosearch']) && !empty($params['config']['cells']['nosearch'])) {
		$nosearch = $params['config']['cells']['nosearch'];
	}
	if (isset($params['config']['cells']['articles_order']) && is_string($params['config']['cells']['articles_order']) && !empty($params['config']['cells']['articles_order'])) {
		$articles_order_cell = $params['config']['cells']['articles_order'];
	}
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	/**/
	//ag_log(array('title' => $title, 'key' => $key, 'table' => $table, 'id' => $id));
	if ($id && $table && !$catPage) {
		$query = '';
		if ($list) {
			$table = false;
			if (in_array($key, $list)) { $table = $key; }
		}
		if (!$table) { return $res; }
		$qa = " AND " . $active . "=1";
		if ($status) { $qa = ''; }
		$query = "SELECT * FROM `" . $prefix . $table . "` WHERE id='" . $id . "'" . $qa;
		$res['conf'][$table] = array();
		$res['conf'][$table]['query'] = $query;
		$res['data'][$table] = onrGetQueryData($db, $params, $query);
		if ($status) { $res['status'] = true; }
		return $res;
	}
	if ($id && $table && $catPage) {
		$query = '';
		$query = "SELECT * FROM `" . $prefix . $table . "` WHERE id='" . $id . "' AND " . $active . "=1";
		$d = onrGetQueryData($db, $params, $query);
		if (is_array($d) && isset($d[0]) && is_array($d[0]) && !empty($d[0])) {
			$res['page']['data'] = $d[0];
			if (isset($d[0][$articles_order_cell])) { 
				$articles_order = false;
				if (!empty($d[0][$articles_order_cell])) { $articles_order = true; }
			}
		}
		if ($list) {
			foreach ($list as $i => $name) {
				$query = '';
				$qlimit = '';
				$offset = 0;
				if ($limit > 1) { $qlimit = ' LIMIT ' . $limit; }
				if ($limit > 1 && $part > 1) { $offset = ($part * $limit) - $limit; }
				$tableConf = array();
				$tableReq = array();
				if (isset($tables[$name]) && is_array($tables[$name])) {
					$res['conf'][$name] = array();
					if (isset($tables[$name]['config']) && is_array($tables[$name]['config'])) {
						$tableConf = $tables[$name]['config'];
					}
					if (isset($tables[$name]['requisites']) && is_array($tables[$name]['requisites'])) {
						$tableReq = $tables[$name]['requisites'];
					}
				}
				if ($order === null) {
					if (isset($tableConf['order'])) { $order == $tableConf['order']; } else { $order = true; }
				}
				if ($articles_order !== null) {  
					if ($articles_order) {
						$order = false;
					} else {
						$order = true;
					}
				}
				$qorder = '';
				if ($sort) {
					if ($order === true) { 
						$qorder = ' ORDER BY ' . $sort . ' DESC'; 
					} else {
						$qorder = ' ORDER BY ' . $sort;
					}
				}
				$qoffset = '';
				if ($offset > 1) {
					$qoffset = " OFFSET " . $offset;
				}
				$res['conf'][$name] = array();
				//$res['conf'][$name]['config'] = $tableConf;
				//$res['conf'][$name]['requisites'] = $tableReq;
				$tname = false;
				$fltrarr = false;
				foreach ($tableReq as $n => $cnf) {
					if (is_array($cnf) && isset($cnf['table']) && $cnf['table'] == $table) { 
						$tname = $n;
						if (isset($cnf['list']) && !empty($cnf['list'])) { $fltrarr = true; }
						if (isset($cnf['column-params']) && is_string($cnf['column-params']) && strpos($cnf['column-params'], 'JSON') !== false) { $fltrarr = true; }
						break;
					}
				}
				if (!empty($tname)) {
					if ($fltrarr) {
						$fltr = " AND json_contains(`" . $tname . "`, json_array('" . $id . "'))";
					} else {
						$fltr = " AND " . $tname . "='" . $id . "'";
					}
					$query = "SELECT * FROM `" . $prefix . $name . "` WHERE " . $active . "=1" . $fltr . $qorder . $qlimit . $qoffset;
					$res['conf'][$name]['query'] = $query;
					$res['conf'][$name]['total'] = onrGetTableTotal($name, $db, "SELECT * FROM `" . $prefix . $name . "` WHERE " . $active . "=1" . $fltr); /* !!! */
					$res['data'][$name] = onrGetQueryData($db, $params, $query);
					/* !!! */
					if (is_array($res['data'][$name]) && count($res['data'][$name]) < 2) {
						$res['page']['thumbs'] = false;
					}
				}
			}
		}
		return $res;
	}
	if (!$table && $key == 'search') {
		if ($list && $id) {
			$qorder = '';
			$offset = 0;
			if ($sort) {
				if ($order === true) { 
					$qorder = ' ORDER BY ' . $sort . ' DESC'; 
				} else {
					$qorder = ' ORDER BY ' . $sort;
				}
			}
			if ($limit > 1) { $qlimit = ' LIMIT ' . $limit; }
			if ($limit > 1 && $part > 1) { $offset = ($part * $limit) - $limit - 1; }
			$qoffset = '';
			if ($offset > 1) {
				$qoffset = " OFFSET " . $offset;
			}
			$search = searchQuery($id);
			if (empty($search)) {
				$res['error'] = onrTranslate('The query is empty');
				return $res;
			}
			$searchReq = array('title', 'description', 'content', 'announcement'); /* from config !!! */
			if ($params['config']['result']['search'] && !empty($params['config']['result']['search']) && is_array($params['config']['result']['search'])) {
				$searchReq = $params['config']['result']['search'];
			}
			foreach($list as $c => $tbl) {
				$res['conf'][$tbl] = array();
				$query = '';
				$q = '';
				$columns = array();
				$nosear = false;
				if (isset($tables[$tbl]) && is_array($tables[$tbl])) {
					if (isset($tables[$tbl]['requisites']) && is_array($tables[$tbl]['requisites'])) {
						$columns = $tables[$tbl]['requisites'];
					}
					if (isset($columns[$nosearch]) && is_array($columns[$nosearch]) && !empty($columns[$nosearch])) {
						$nosear = true;
					}
				}
				foreach($searchReq as $i => $key) {
					if (array_key_exists($key, $columns)) {
						foreach ($search as $j => $p) {
							if (!empty($p) && mb_strlen($p, 'UTF-8') > 2) { 
								$q = addWhere($q, "CONVERT(`" . $key . "` USING utf8) LIKE '%" . $p . "%'", false);
								if ($q) { $q .= " AND " . $active . "=1"; }
								if ($nosear && $q) { $q .= " AND " . $nosearch . "=0"; }
							}
						}
					}
				}
				if (!empty($q)) {
					$query = "SELECT * FROM `" . $prefix . $tbl . "` WHERE " . $q . $qorder . " LIMIT 1000"; // . $qlimit . $qoffset;
					$res['data'][$tbl] = onrGetQueryData($db, $params, $query);
					//ag_log(array('name' => $tbl, 'data' => $res['data'][$tbl]));
					$res['conf'][$tbl]['query'] = $query; 
					if (!empty($res['data'][$tbl]) && !isset($res['data'][$tbl]['error'])) {
						$res['conf'][$tbl]['total'] = count($res['data'][$tbl]);
						$res['data'][$tbl] = getDataPart($res['data'][$tbl], $part, $limit);
					}
				}
			}
		}
		return $res;
	} // search
	if (!$id && $list) {
		foreach ($list as $i => $name) {
			$query = '';
			$qlimit = '';
			$offset = 0;
			if ($limit > 1) { $qlimit = ' LIMIT ' . $limit; }
			if ($limit > 1 && $part > 1) { $offset = ($part * $limit) - $limit; }
			$tableConf = array();
			$tableReq = array();
			if (isset($tables[$name]) && is_array($tables[$name])) {
				$res['conf'][$name] = array();
				if (isset($tables[$name]['config']) && is_array($tables[$name]['config'])) {
					$tableConf = $tables[$name]['config'];
				}
				if (isset($tables[$name]['requisites']) && is_array($tables[$name]['requisites'])) {
					$tableReq = $tables[$name]['requisites'];
				}
			}
			if ($order === null) {
				if (isset($tableConf['order'])) { $order == $tableConf['order']; } else { $order = true; }
			}
			if ($articles_order !== null) { $order == $articles_order; }
			$qorder = '';
			if ($sort) {
				if ($order === true) { 
					$qorder = ' ORDER BY ' . $sort . ' DESC'; 
				} else {
					$qorder = ' ORDER BY ' . $sort;
				}
			}
			$qoffset = '';
			if ($offset > 1) {
				$qoffset = " OFFSET " . $offset;
			}
			$res['conf'][$name] = array();
			//$res['conf'][$name]['config'] = $tableConf;
			//$res['conf'][$name]['requisites'] = $tableReq;
			$query = "SELECT * FROM `" . $prefix . $name . "` WHERE " . $active . "=1" . $qorder . $qlimit . $qoffset;
			$res['conf'][$name]['query'] = $query;
			$res['conf'][$name]['total'] = onrGetTableTotal($name, $db, "SELECT * FROM `" . $prefix . $name . "` WHERE " . $active . "=1");
			$res['data'][$name] = onrGetQueryData($db, $params, $query);
		}
		return $res;
	}
	return $res;
}// pageData



function onrThemeFilesVersion($conf=array(), $char='?') {
	$filesKeys = array('js', 'css', 'prefetch', 'preload');
	if (!is_string($char) || is_string($char) && strpos($char, '?') !== 0) { $char = '?'; }
	foreach ($conf as $k => $v) {
		if (in_array($k, $filesKeys) && is_array($v) && !empty($v)) {
			foreach($v as $i => $p) {
				if (is_string($p) && file_exists($p)) {
					$conf[$k][$i] = $p . $char . filectime($p);
				} else {
					unset($conf[$k][$i]);
				}
			}
		}
	}
	return $conf;
}



function onrlangStr($data=array(), $conf=array(), $only=false) {
	if (onrIsString($data)) { return $data; }
	if (is_object($data)) { $data = onrObjToArray($data); }
	if (!is_array($data)) { return 'No value'; }
	if (!is_array($conf)) { $conf = array(); }
	$lang = 'ru';
	if (isset($conf['lang']) && !onrEmpty($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$br = '[~BR~]';
	if (is_array($conf) && isset($conf['replaces']) && is_array($conf['replaces'])) {
		if (isset($conf['replaces']['br']) && is_string($conf['replaces']['br'])) {
			$br = $conf['replaces']['br'];
		}
	}
	if (isset($data[$lang]) && !empty($data[$lang]) && onrIsString($data[$lang])) {
		$data[$lang] = str_replace(' ' . $br, $br, $data[$lang]);
		$data[$lang] = str_replace($br . ' ', $br, $data[$lang]);
		$data[$lang] = str_replace($br, ' ', $data[$lang]);
		return $data[$lang];
	}
	if ($only) { return ''; }
	foreach($data as $key => $val) {
		if (!empty($val) && onrIsString($val)) {
			$val = str_replace(' ' . $br, $br, $val);
			$val = str_replace($br . ' ', $br, $val);
			$val = str_replace($br, ' ', $val);
			return $val;
		}
	}
	return '';
}



function onrAttrToArray($attr) {
	$res = array();
	if (empty($attr) || !is_string($attr)) { return $res; }
	$a = onrToArray($attr, '" ');
	foreach($a as $i => $v) {
		$b = onrToArray($v, '=');
		$key = '';
		$val = '';
		if (isset($b[0]) && !empty($b[0])) { $key = $b[0]; }
		if (isset($b[1]) && !empty($b[1])) { $val = $b[1]; }
		if (!empty($key)) {
			$res[$key] = str_replace('"', '', $val);
		}
	}
	return $res;
}



function onrMenuCurrent($url='', $conf=array()) {
	if (empty($_GET) && empty($url) || empty($_GET) && $url == 'home') { return true; }
	if (empty($_GET)) { return false; }
	$a = onrRequestGet($url);
	$b = array();
	$c = 0;
	$i = 0;
	//ag_log(array('get' => $_GET, 'url' => $a));
	foreach($_GET as $k => $v) {
		if (!empty($k)) {
			if (isset($a[$k])) {
				if (!onrEmpty($a[$k], true)) {
					if ($a[$k] == $v) {
						$c++; 
					} else {
						if (strpos($v, ',') !== false) {
							$temp = onrToArray($v, ',');
							if (in_array($a[$k], $temp)) {
								$c++; 
							} else {
								
								if (strpos($a[$k], ',') !== false) {
									$b = onrToArray($a[$k], ',');
									foreach($b as $i => $d) {
										if (in_array($d, $temp)) {
											$i++;
										}
									}
								}
								
							}
						}
					}
				}
			}
		}
	}
	if (!empty($b) && count($b) == $i) { return true; }
	if (!empty($c) && count($a) == $c) { return true; }
	return false;
}



function onrMenuParentCurrentClass($cls='', $url='', $conf=array()) {
	$a = onrRequestGet($url); //ag_log($a);
	if (!is_string($cls)) { $cls = ''; }
	if (empty($a) || empty($_GET)) { return $cls; }
	$b = array();
	$c = array();
	$sp = '';
	if (!onrEmpty($cls)) { $sp = ' '; }
	foreach ($a as $k => $v) {
		$b = array();
		$c = array();
		if (isset($_GET[$k]) && is_string($_GET[$k])) {
			$b = onrToArray($_GET[$k], ','); 
			if (is_string($v)) { $c = onrToArray($v, ','); }
			//ag_log(array('b' => $b, 'c' => $c));
			break;
		}
	}
	if (count($c) > 0 && count($c) == count($b)) { 
		$cls = $cls . $sp . 'only-parent-current';
	}
	return $cls;
}



function onrMenuChildren($id='', $children=array(), $conf=array()) {
	$res = '';
	if (!isset($children[0])) { 
		$cld = $children; 
		$children = array(); 
		$children[0] = $cld; 
	}
	$c = 0;
	foreach($children as $i => $childs) {
		$c++;
		$list = '';
		foreach($childs as $cldID => $item) {
			$item['id'] = $cldID;
			$list .= onrMenuItem($item, $conf);
		}
		if (!empty($list)) { 
			$attr = ' itemscope itemtype="http://www.schema.org/SiteNavigationElement" data-id="' . $id . '"';
			$res .= '<ul' . $attr . '>' . $list . '</ul>'; 
		}
	}
	if (!empty($res)) {
		$res = '<div class="sub">' . $res . '</div>';
	}
	return $res;
}



function onrMenuItem($item=array(), $conf=array()) {
	if (onrEmpty($item) || !is_array($item)) { return ''; }
	$id = '';
	$url = '';
	$name = '';
	$description = '';
	$title = '';
	$icon = '';
	$attr = '';
	$children = '';
	$eq = 0;
	$onright = 1;
	if (!is_array($conf)) { $conf = array(); }
	/*
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	*/
	if (isset($conf['onright']) && is_int($conf['onright'])) { $onright = $conf['onright']; }
	if (isset($item['eq'])) { $eq = (int)$item['eq']; }
	if (!isset($item['attr'])) { 
		$item['attr'] = array(); 
	} else {
		if (!is_array($item['attr'])) {
			$item['attr'] = onrAttrToArray($item['attr']);
		}
	}
	
	if (isset($item['id']) && onrIsString($item['id'])) { $id = $item['id']; }
	if (isset($item['children']) && !empty($item['children']) && is_array($item['children'])) {
		$children = onrMenuChildren($id, $item['children'], $conf);
		if (!empty($children)) {
			if (isset($item['attr']['class']) && !empty($item['attr']['class'])) {
				$item['attr']['class'] .= ' parent';
			} else {
				$item['attr']['class'] = 'parent';
			}
			if ($eq > $onright) {
				$item['attr']['class'] .= ' onright';
			}
		}
	}
	if (isset($item['url']) && onrMenuCurrent($item['url'], $conf)) { 
		if (isset($item['attr']['class']) && !empty($item['attr']['class'])) {
		    $item['attr']['class'] .= ' current';
		} else {
				$item['attr']['class'] = 'current';
		}
		$item['attr']['class'] = onrMenuParentCurrentClass($item['attr']['class'], $item['url'], $conf);
	}
	if (isset($item['url']) && $item['url'] == 'home') {
	    $url = onrUrl();
	    $item['url'] = $url['home'];
	}
	if (isset($item['attr']) && !onrEmpty($item['attr'])) {
		if (is_array($item['attr'])) {
			foreach($item['attr'] as $k => $v) {
				if (is_array($v)) { $v = onrToString($v); }
				$attr .= ' ' . $k . '="' . $v . '"';
			}
		} else {
			if (is_string($item['attr'])) { $attr .= ' ' . $item['attr']; }
		}
	}
	if (isset($item['url']) && !onrEmpty($item['url']) && onrIsString($item['url'])) {
		$url = $item['url'];
	}
	if (isset($item['name'])) {
		$name = onrlangStr($item['name'], $conf);
	}
	if (isset($item['description'])) {
		$description = onrlangStr($item['description'], $conf);
		//$description = onrTranslateData($item['description'], $lang);
		if (onrEmpty($description)) { $description = ''; }
	}
	if (isset($item['icon']) && onrIsString($item['icon'])) {
		$i = onrAbsoluteUrl($item['icon'], $conf);
		if (onrExt($i) == 'svg') {
			$icon = onrSvgIcon($i, $conf);
			if (empty($icon)) { $icon = '<span class="icon"><i class="icon-warning"></i></span>'; }
		} else {
			if (!onrEmpty($i)) { $icon = '<span class="icon"><i class="' . $i . '"></i></span>'; }
		}
	}
	if (isset($item['title'])) {
	    $title = onrlangStr($item['title'], $conf);
	    if (!empty($title)) { $title = ' title="' . $title . '"'; }
	}
	if (!empty($description) && empty($name)) {
		$name = $description;
		$description = '';
	}
	$res = '';
	if (!empty($name) || !empty($icon)) {
		$res .= '<li itemprop="name" id="menu_' . $id . '"' . $attr . '>';
		if (empty($url)) { $res .= '<div class="link"' . $title . '>'; } else { $res .= '<a href="' . $url . '" class="link" itemprop="url"' . $title . '>'; }
		$res .= $icon;
		if (!empty($name)) {
			$res .= '<span class="text">';
			$res .= '<span class="name">' . $name . '</span>';
			if (!empty($description)) { $res .= '<span class="description">' . $description . '</span>'; }
			$res .= '</span>';
		}
		if (empty($url)) { $res .= '</div>'; } else { $res .= '</a>'; }
		$res .= $children;
		$res .= '</li>';
	}
	return $res;
}



function onrMenu($data=array(), $conf=array(), $attr=array(), $icon='', $title='') {
	$res = '';
	if (!empty($data) && is_array($data) && isset($data['menu'])) {
		if (!is_array($conf)) { $conf = array(); }
		$conf['menu'] = $data['menu']; 
	}
	if (is_array($conf) && isset($conf['menu']) && is_array($conf['menu']) && !empty($conf['menu'])) {
		$c = 0;
		foreach ($conf['menu'] as $id => $item) {
			$c++;
			$item['id'] = $id;
			$item['eq'] = $c;
			if (!isset($item['attr'])) { 
				$item['attr'] = array(); 
			} else {
				if (!is_array($item['attr'])) { $item['attr'] = onrAttrToArray($item['attr']); }
			}
			if (isset($item['attr']['class']) && !empty($item['attr']['class'])) {
				$item['attr']['class'] .= ' top-level';
			} else {
				$item['attr']['class'] = 'top-level';
			}
			$res .= onrMenuItem($item, $conf);
		}
	}
	if (!empty($res)) {
		$menuBtnTitle = onrTranslate('Menu');
		if (!onrEmpty($title) && is_string($title)) { $menuBtnTitle = onrTranslate($title); }
		$attrUL = ' itemscope itemtype="http://www.schema.org/SiteNavigationElement"';
		$attrNAV = '';
		if (!onrEmpty($attr)) {
			if (is_array($attr)) {
				foreach($attr as $k => $v) {
					if (is_array($v)) { $v = onrToString($v); }
					$attrNAV .= ' ' . $k . '="' . $v . '"';
				}
			} else {
				if (is_string($attr)) { $attrNAV = ' ' . $attr; }
			}
		}
		$btnIcon = 'icon-menu-light';
		if (!onrEmpty($icon) && is_string($icon)) { $btnIcon = $icon; }
		$btn = '<button class="menu-button" id="menu_btn" title="' . $menuBtnTitle . '">';
		//$btn .= onrSvgIcon('list-menu-.svg', $conf);
		$btn .= '<span class="icon ' . $btnIcon . '"></span>';
		$btn .= '<span class="title">' . $menuBtnTitle . '</span>';
		$btn .= '</button>';
		$res = '<nav' . $attrNAV . '>' . $btn . '<ul' . $attrUL . '>' . $res . '</ul><div class="menu-back-layer"></div></nav>';
	}
	return $res;
}



function onrMenuArray($conf=array(), $array=array()) {
    $res = array();
    if (empty($array) && is_array($conf) && isset($conf['menu']) && is_array($conf['menu']) && !empty($conf['menu'])) {
        $array = $conf['menu'];
        $conf['menu'] = null;
    }
    if (!empty($array) && is_array($array)) {
        $c = array();
        foreach ($array as $id => $item) {
            if (is_array($item)) {
            	if (isset($item['children']) && !empty($item['children']) && is_array($item['children'])) {
            	    if (!isset($item['children'][0])) {
            	        $cld = $item['children']; 
		                $item['children'] = array(); 
		                $item['children'][0] = $cld; 
            	    }
            	    foreach ($item['children'] as $i => $child) {
                       $c[] = onrMenuArray($conf, $child);
                    }
            	    $item['children'] = null;
            	}
            	$res[$id] = $item;
            }
            if (!empty($c)) {
                foreach ($c as $j => $a) {
                    foreach ($a as $cid => $cit) { $res[$cid] = $cit; }
                }
            }
        }
    }
	return $res;
}



function onrGetMenuChildById($id='', $tree=array()) {
	if (!is_array($tree) || onrEmpty($tree)) { return null; }
	if (!onrIsString($id) || onrEmpty($id)) { return null; }
	$child = null;
	$res = null;
	foreach($tree as $i => $item) {
		$child = null;
		if (isset($item['children']) && is_array($item['children']) && !onrEmpty($item['children'])) { $child = $item['children']; }
		if (isset($item['id']) && $item['id'] == $id) {
			return $child;
		}
		if ($child) { $res = onrGetMenuChildById($id, $child); }
		if ($res) { return $res; }
	}
	return $res;
}



function onrMenuIncludeTreeHtml($data=array(), $conf=array()) {
	if (!is_array($data) || onrEmpty($data)) { return ''; }
	$res = '';
	foreach($data as $n => $item) {
		$name = '';
		$icon = '';
		$url = '';
		$description = '';
		if (isset($item['url']) && is_string($item['url'])) {
			$url = $item['url'];
		}
		if (isset($item['name'])) {
			$name = onrlangStr($item['name'], $conf);
		}
		if (isset($item['description'])) {
			$description = onrlangStr($item['description'], $conf);
		}
		if (!empty($description) && empty($name)) {
			$name = $description;
			$description = '';
		}
		if (isset($item['icon']) && onrIsString($item['icon'])) {
			$i = onrAbsoluteUrl($item['icon'], $conf);
			if (onrExt($i) == 'svg') {
				$icon = onrSvgIcon($i, $conf);
			} else {
				if (!onrEmpty($i)) { $icon = '<span class="icon"><i class="' . $i . '"></i></span>'; }
			}
		}
		if (!empty($name) && !empty($url)) {
			$classDesc = '';
			$chld = '';
			if (isset($item['children']) && is_array($item['children']) && !onrEmpty($item['children'])) { 
				$chld = onrMenuIncludeTreeHtml($item['children'], $conf);
			}
			if (!empty($description)) { 
				$description = '<span class="description">' . $description . '</span>';
				$classDesc = ' class="and-description"';
			}
			$res .= '<li' . $classDesc . '><a href="' . $url . '">' . $icon . '<span class="text"><span class="title">' . $name . '</span>' . $description . '</span></a>' . $chld . '</li>';
		}
	}
	if (!empty($res)) { $res = '<ul>' . $res . '</ul>'; }
	return $res;
}



function onrMenuInclude($data=array(), $conf=array()) {
	if (empty($_GET)) { return ''; }
	if (!is_array($conf) || onrEmpty($conf)) { return ''; }
	$menu = null;
	if (!empty($data) && is_array($data) && isset($data['menu'])) {
		$menu = $data['menu'];
	}
	if (empty($menu)) { return ''; }
	//ag_log($menu);
	$exclude = array();
	if (isset($conf['pages']) && is_array($conf['pages'])) {
		foreach($conf['pages'] as $n => $page) {
			if (empty($page)) {
				$exclude[] = $n;
			}
		}
	}
	$key = '';
	$id = '';
	foreach($_GET as $k => $v) {
		if (!in_array($k, $exclude)) {
			$key = $k;
			$id = $v;
		}
	}
	if (empty($id) || !onrIsString($id)) { return ''; }
	if (strpos($id, ',') !== false) {
		$a = onrToArray($id);
		$id = array_pop($a);
	}
	//ag_log($key .' = '. $id);
	$a = onrGetMenuChildById($id, $menu);
	if (empty($a)) { return ''; }
	//ag_log($a); 
	$res = onrMenuIncludeTreeHtml($a, $conf);
	if (!empty($res)) { $res = '<div class="children-menu">' . $res . '</div>'; }
	return $res;
}



function onrBreadCrumbs($data=array(), $conf=array()) {
    $res = '';
	//if (isItem()) { return $res; }
	if (empty($_GET)) { return $res; }
	if (!is_array($conf) || onrEmpty($conf)) { return $res; }
	if (!empty($data) && is_array($data) && isset($data['menu'])) {
		if (!is_array($conf)) { $conf = array(); }
		$conf['menu'] = $data['menu'];
	}
	$arr = onrMenuArray($conf);
	$key = '';
	$val = '';
	$exclude = array();
	$home = false;
	if (isset($conf['breadcrumbs_home']) && !empty($conf['breadcrumbs_home'])) {
		$home = true;
	}
	if (isset($conf['pages']) && is_array($conf['pages'])) {
		foreach($conf['pages'] as $n => $page) {
			if (empty($page)) {
				$exclude[] = $n;
			}
		}
	}
	foreach($_GET as $k => $v) {
		if (!in_array($k, $exclude)) {
			$key = $k;
			$val = $v;
		}
	}
	$c = 0;
	$homeLink = '';
	if ($home) {
		$h_name = onrTranslate('To the main page');
		$h_desc = onrTranslate('Home page');
		$h_icon = 'icon-home-1a';
		if (isset($conf['menu_home_title']) && !empty($conf['menu_home_title']) && is_string($conf['menu_home_title'])) { $h_name = $conf['menu_home_title']; }
		if (isset($conf['menu_home_description']) && !empty($conf['menu_home_description']) && is_string($conf['menu_home_description'])) { $h_desc = $conf['menu_home_description']; }
		if (isset($conf['menu_home_icon']) && !empty($conf['menu_home_icon']) && is_string($conf['menu_home_icon'])) { $h_icon = $conf['menu_home_icon']; }
		$homeLink .= '<li>';
		$homeLink .= '<a href="./" class="link">';
		$homeLink .= '<span class="icon"><i class="' . $h_icon . '"></i></span>';
		$homeLink .= '<span class="text">';
		$homeLink .= '<span class="name">' . $h_name . '</span>';
		$homeLink .= '<span class="description">' . $h_desc . '</span>';
		$homeLink .= '</span>';
		$homeLink .= '</a>'; 
		$homeLink .= '</li>';
		$c++;
	}
	foreach ($arr as $id => $item) {
	    if (isset($item['url']) && onrMenuCurrent($item['url'], $conf)) {
	        $name = '';
	        $icon = '';
	        $url = $item['url'];
			$description = '';
	        if (isset($item['name'])) {
        		$name = onrlangStr($item['name'], $conf);
        	}
        	if (isset($item['description'])) {
        		$description = onrlangStr($item['description'], $conf);
        	}
        	if (!empty($description) && empty($name)) {
        		$name = $description;
        		$description = '';
        	}
        	if (isset($item['icon']) && onrIsString($item['icon'])) {
        		$i = onrAbsoluteUrl($item['icon'], $conf);
        		if (onrExt($i) == 'svg') {
        			$icon = onrSvgIcon($i, $conf);
        		} else {
        			if (!onrEmpty($i)) { $icon = '<span class="icon"><i class="' . $i . '"></i></span>'; }
        		}
        	}
        	$last = false;
        	$a = onrRequestGet($url);
			$arr = array();
        	if (isset($a[$key])) {
				if ($a[$key] == $val) { $last = true; }
				if (empty($a[$key])) { $last = true; }
			}
        	if (!empty($name)) {
        	    $res .= '<li>';
        	    if (empty($last)) {
					$res .= '<a href="'. $url .'" class="link">'; 
					$c++; 
				} else {
					$res .= '<div class="link">'; 
				}
        	    $res .=  $icon;
        	    $res .= '<span class="text">';
        	    $res .= '<span class="name">' .$name. '</span>';
        	    if (!empty($description)) { $res .= '<span class="description">' .$description. '</span>'; }
        	    $res .= '</span>';
        	    if (empty($last)) { 
					$res .= '</a>'; 
				} else {  
					$res .= '</div>'; 
				}
        	    $res .= '</li>';
        	}
	    }
	}
	if ($c < 1) { $res = ''; }
	if ($home && $c == 0) { $res = ''; }
	if (!empty($res)) { $res = '<div class="breadcrumbs"><ul>' . $homeLink . $res . '</ul><div class="clear"></div></div>'; }
	return $res;
}



function onrTopButtons($array=array(), $conf=array()) {
	$res = '';
	if (onrEmpty($array) || !is_array($array)) { return $res; }
	if (onrEmpty($conf) || !is_array($conf)) { $conf = array(); }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	foreach ($array as $i => $btn) {
		$href = '';
		$text = '';
		$icon = '';
		$attr = '';
		$desc = '';
		$targ = '';
		if (isset($btn['url']) && !empty($btn['url']) && is_string($btn['url'])) { $href = $btn['url']; }
		if (!$href && isset($btn['href']) && !empty($btn['href']) && is_string($btn['href'])) { $href = $btn['href']; }
		if (isset($btn['title'])) { $text = onrTranslateData($btn['title'], $lang); }
		if (!$text && isset($btn['name'])) { $text = onrTranslateData($btn['name'], $lang); }
		if (!$text && isset($btn['text'])) { $text = onrTranslateData($btn['text'], $lang); }
		if (isset($btn['description'])) { $desc = onrTranslateData($btn['description'], $lang); }
		if (isset($btn['target']) && !empty($btn['target'])) { $targ = ' target="_blank" rel="noopener"'; }
		if (isset($btn['icon']) && !empty($btn['icon']) && is_string($btn['icon'])) { $icon = onrAbsoluteUrl($btn['icon'], $conf); }
		if (isset($btn['attr']) && !empty($btn['attr'])) {
			if (is_string($btn['attr'])) { $attr = ' ' . html_entity_decode($btn['attr'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
			if (is_array($btn['attr'])) {
				foreach($btn['attr'] as $k => $v) {
					if (onrIsString($v)) { $attr .= ' ' . $k . '="' . $v . '"'; }
				}
			}
		}
		if (!empty($icon)) {
			if (onrExt($icon) == 'svg') {
				$icon = onrSvgIcon($icon, $conf);
			} else {
				$icon = '<span class="icon ' . $icon . '"></span>';
			}
		}
		if (!empty($href) && !empty($text)) {
			if (strpos($href, '#') === 0) {
				$a = onrAttrToArray($attr);
				if (isset($a['class']) && !empty($a['class'])) {
					$b = onrToArray($a['class'], ' ');
					if (!in_array('anchor', $b)) { $a['class'] = $a['class'] . ' anchor'; }
				} else {
					$a['class'] = 'anchor';
				}
				$attr = '';
				foreach($a as $k => $v) {
					if ($k) {
						$attr .= ' ' . $k . '="' . $v . '"';
					}
				}
			}
			if ($desc) { $desc = ' title="' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '"'; }
			$res .= '<a href="' . $href . '"' . $attr . $desc . $targ . '>' . $icon . '<span class="text">' . $text . '</span></a>';
		}
	}
	if (!empty($res)) { $res = '<div class="top-buttons">' . $res . '</div>'; }
	return $res;
}



function languageSelection($conf=array()) {
	if (!is_array($conf)) { return ''; }
	if (!isset($conf['language_selection']) || isset($conf['language_selection']) && empty($conf['language_selection'])) {
		return '';
	}
	$used_languages = null;
	if (isset($conf['used_languages']) && is_array($conf['used_languages']) && !empty($conf['used_languages']) && count($conf['used_languages']) > 1) {
		$used_languages = $conf['used_languages'];
	}
	if (empty($used_languages)) { return ''; }
	$languages = array();
	if (isset($conf['languages']) && is_array($conf['languages'])) { $languages = $conf['languages']; }
	if (!isset($conf['queryNames']) || isset($conf['queryNames']) && !is_array($conf['queryNames'])) { $conf['queryNames'] = array(); } 
	$res = '';
	$options = '';
	$lang = 'en';
	if (isset($conf['lang'])) { $lang = $conf['lang']; }
	$flagsPath = OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'img' . OR_DIRECTORY_SEPARATOR . 'flags' . OR_DIRECTORY_SEPARATOR;
	$defailtFlag = $flagsPath . 'un.svg';
	$url = onrUrl();
	$addr = $url['url'];
	$getName = 'language';
	$getName = onrGetQueryName($getName, $conf['queryNames']);
	$addr = onrDeleteGet($addr, $getName, true);
	$addr = $addr . onrGetChar($addr, true) . $getName . '=';
	foreach($used_languages as $key => $name) {
		if (isset($languages[$key]) && is_string($languages[$key])) { $name = $languages[$key]; }
		$flag = $defailtFlag;
		$current = '';
		if ($lang == $key) { $current = ' class="current"'; }
		if (file_exists($flagsPath . $key . '.svg')) { $flag = $flagsPath . $key . '.svg'; }
		$options .= '<li' . $current . '><a href="' . $addr . $key . '" rel="nofollow"><span class="flag" style="background-image:url(' . $flag . ')"></span><span>' . $name . '</span></a></li>';
	}
	if (!empty($options)) {
		$res = '<div id="top_lang_menu" class="cell tool lang">';
		$res .= '<button class="tool-button" title="' . onrTranslate('Language selection') . '"><i class="icon-world"></i></button>';
		$res .= '<div class="tool-menu">';
		$res .= '<ul>';
		$res .= $options;
		$res .= '</ul>';
		$res .= '</div>';
		$res .= '</div>';
	}
	return $res;
}



function getAdditionalMenu($list=array(), $item=array(), $conf=array(), $db=array()) {
	if (onrEmpty($item) && onrEmpty($list)) { return array(); }
	if (!is_array($item) && !is_array($list)) { return array(); }
	if (!is_array($conf)) { $conf = array(); }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { 
		$params['config']['tables'] = array(); 
	}
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { 
		$params['config']['cells'] = array(); 
	}
	$table = 'additional';
	$cell = 'additional_menu';
	$active = 'active';
	if (isset($params['config']['tables']['additional']) && !onrEmpty($params['config']['tables']['additional']) && onrIsString($params['config']['tables']['additional'])) {
		$table = $params['config']['tables']['additional'];
	}
	if (isset($params['config']['cells']['additional_menu']) && !onrEmpty($params['config']['cells']['additional_menu']) && onrIsString($params['config']['cells']['additional_menu'])) {
		$cell = $params['config']['cells']['additional_menu'];
	}
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active'];
	}
	//ag_log(gettype($item[$cell]));
	if (!empty($list) && is_array($list)) {
		$item = array();
		$item[$cell] = $list;
	}
	if (!isset($item[$cell]) || isset($item[$cell]) && onrEmpty($item[$cell]) || isset($item[$cell]) && !is_array($item[$cell])) {
		return null;
	}
	$prefix = '';
	$limit = 1000;
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$query = "SELECT * FROM `" . $prefix . $table . "` WHERE " . $active . "=1 LIMIT " . $limit;
	$params['asId'] = true;
	$data = onrGetQueryData($db, $params, $query);
	//ag_log($data);
	if (onrEmpty($data) || !is_array($data)) { return null; }
	$res = array();
	$urlCell = 'url';
	foreach($item[$cell] as $i => $id) {
		if (isset($data[$id]) && is_array($data[$id]) && isset($data[$id][$urlCell]) && !onrEmpty($data[$id][$urlCell]) && onrIsString($data[$id][$urlCell])) {
			$data[$id][$urlCell] = onrAbsoluteUrl($data[$id][$urlCell], $params);
			$res[] = $data[$id];
		}
	}
	return $res;
}



function additionalMenu($data=array(), $conf=array()) {
	if (!is_array($data) || onrEmpty($data) || !is_array($conf)) { return ''; }
	$res = '';
	$options = '';
	$lang = 'en';
	$btnIcon = 'icon-info';
	$btnTitle = 'Additional menu';
	$show = false;
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	if (isset($conf['additional_menu']) && is_array($conf['additional_menu'])) {
		if (isset($conf['additional_menu']['show']) && !empty($conf['additional_menu']['show'])) { $show = true; }
		if (isset($conf['additional_menu']['title'])) { $btnTitle = onrTranslateData($conf['additional_menu']['title'], $lang); }
		if (isset($conf['additional_menu']['icon']) && !empty($conf['additional_menu']['icon']) && is_string($conf['additional_menu']['icon'])) { $btnIcon = $conf['additional_menu']['icon']; }
	}
	if (!$show) { return ''; }
	if (onrExt($btnIcon) == 'svg') {
		$sic = onrSvgIcon($btnIcon, $conf);
		if (!empty($sic)) { $btnIcon = '<span class="icon">' . $sic . '</span>'; }
	} else {
		$btnIcon = '<i class="' . $btnIcon . '"></i>';
	}
	if (empty($btnIcon)) { $btnIcon = '<i class="icon-info"></i>'; } /*!*/
	$params = array();
	$url = array();
	$currentUrl = '';
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['url']) && is_array($params['url']) && !empty($params['url'])) {
		$url = $params['url'];
	} else {
		$url = onrUrl();
	}
	if (isset($url['url']) && is_string($url['url'])) { $currentUrl = $url['url']; }
	foreach ($data as $i => $opt) {
		$title = '';
		$description = '';
		$addr = '';
		$icon = '';
		$current = '';
		$target = '';
		$attr = '';
		if (isset($opt['title'])) { $title = onrTranslateData($opt['title'], $lang); }
		if (!$title && isset($opt['name'])) { $title = onrTranslateData($opt['name'], $lang); }
		if (isset($opt['description'])) { $description = onrTranslateData($opt['description'], $lang); }
		if (isset($opt['url']) && is_string($opt['url'])) { $addr = $opt['url']; }
		if (isset($opt['icon']) && is_string($opt['icon'])) { $icon = onrAbsoluteUrl($opt['icon'], $params); }
		if (isset($opt['target']) && !empty($opt['target'])) { $target = ' target="_blank" rel="noopener"'; }
		if (isset($opt['attr']) && !empty($opt['attr']) && is_string($opt['attr'])) { $attr = html_entity_decode($opt['attr'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
		if (!$title && $description) {
			$title = $description;
			$description = '';
		}
		if ($title && $addr) {
			if (isset($opt['current']) && !empty($opt['current'])) {
				$current = ' class="current"'; 
			} else {
				//ag_log($currentUrl.' == '. $addr);
				if ($currentUrl == $addr) { $current = ' class="current"';  }
			}
			if (!empty($icon)) {
				if (onrExt($icon) == 'svg') {
					$ic =  onrSvgIcon($icon, $conf);
					if (!empty($ic)) { $icon = $ic; }
				} else {
					$icon = '<i class="' . $icon . '"></i>';
				}
			}
			if ($description) { $description = ' title="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '"'; }
			if ($attr) { $attr = ' ' . $attr; }
			if (empty($icon)) { $icon = '<i class="icon-warning"></i>'; }
			$options .= '<li' . $current . '><a href="' . $addr . '"' . $target . $description . $attr . '>' . $icon . '<span>' . $title . '</span></a></li>';
		}
	}
	if (!empty($options)) {
		$res = '<div id="top_additional_menu" class="cell tool">';
		$res .= '<button class="tool-button" title="' . $btnTitle . '">' . $btnIcon . '</button>';
		$res .= '<div class="tool-menu">';
		$res .= '<ul>';
		$res .= $options;
		$res .= '</ul>';
		$res .= '</div>';
		$res .= '</div>';
	}
	return $res;
}


function topSearchForm($conf=array()) {
	if (!is_array($conf)) { return ''; }
	if (!isset($conf['top_search_form']) || isset($conf['top_search_form']) && empty($conf['top_search_form'])) { return ''; }
	if (!isset($conf['queryNames']) || isset($conf['queryNames']) && !is_array($conf['queryNames'])) { $conf['queryNames'] = array(); } 
	$getName = 'search';
	$getName = onrGetQueryName($getName, $conf['queryNames']);
	$value = '';
	if (isset($_GET[$getName]) && onrIsString($_GET[$getName]) && !onrEmpty($_GET[$getName])) {
		$value = htmlspecialchars($_GET[$getName], ENT_QUOTES, 'UTF-8');
	}
	$res = '<div id="top_search" class="cell tool">';
	$res .= '<button class="tool-button" title="' . onrTranslate('Search') . '"><i class="icon-search"></i></button>';
	$res .= '<div class="tool-menu form">';
	$res .= '<form method="get" id="top_search_form">';
	$res .= '<div class="field">';
	$res .= '<label aria-label="' . $getName  . '">';
	$res .= '<input type="text" name="' . $getName  . '" value="' . $value . '" placeholder="' . onrTranslate('Find') . '" autocomplete="off">';
	$res .= '<span class="input-tools">';
	$res .= '<span class="input-tool-btn" tabindex="-1" onclick="clearInput(this, event, closeTopSearch)" title="' . onrTranslate('Clear') . '"><i class="icon-cancel"></i></span>';
	$res .= '</span>';
	$res .= '</label>';
	$res .= '</div>';
	$res .= '<div class="buttons">';
	$res .= '<button title="' . onrTranslate('Search') . '"><i class="icon-search"></i><span>' . onrTranslate('Search') . '</span></button>';
	$res .= '</div>';
	$res .= '</form>';
	$res .= '</div>';
	$res .= '</div>';
	return $res;
}


function onrThemeJS($conf=array(), $type='html', $count=false, $func=false, $exclude=false) {
	$res = '';
	if (isset($conf['js']) && is_array($conf['js'])) {
		if ($func !== false && is_string($func)) {
			if (isset($conf['js'][$func]) && is_string($conf['js'][$func])) {
				if ($type == 'html') { return '<script src="' . $conf['js'][$func] . '"></script>'; }
				return '{' . $func . ':"' . $conf['js'][$func] . '"}';
			}
			return $res;
		}
		if (!empty($exclude)) {
			if (is_int($exclude) || is_string($exclude)) { $e = $exclude; $exclude = array($e); }
			if (is_array($exclude)) {
				foreach($exclude as $j => $n) {
					if (isset($conf['js'][$n])) { unset($conf['js'][$n]); }
				}
			}
			//$conf['js'] = array_values($conf['js']);
		}
		$c = 0;
		foreach($conf['js'] as $fnc => $p) {
			if ($count !== false && is_int($count) && $c < $count) {
				if ($type == 'html') { $res .= '<script src="' . $p . '"></script>'; } else { $res .= $fnc . ':"' . $p . '",'; }
				break;
			} else {
				if ($type == 'html') { 
						$res .= '<script src="' . $p . '"></script>'; 
					} else {
						$res .= $fnc . ':"' . $p . '",';
				}
			}
			$c++;
		}
	}
	if (!empty($res)) {
		if ($res[mb_strlen($res, 'UTF-8') - 1] == ',') { $res = '{' . mb_substr($res , 0, -1, 'UTF-8') . '}'; }
	} else {
		if ($type != 'html') { $res = '{}'; }
	}
	return $res;
}



function onrThemeCSS($conf=array(), $type='html', $count=false, $eq=false, $exclude=false) {
	$res = '';
	if (isset($conf['css']) && is_array($conf['css'])) {
		if ($eq !== false && is_int($eq)) {
			if (isset($conf['css'][$eq]) && is_string($conf['css'][$eq])) {
				if ($type == 'html') { return '<link rel="stylesheet" href="' . $conf['css'][$eq] . '">'; }
				return $conf['css'][$eq];
			}
			return $res;
		}
		if (!empty($exclude)) {
			if (is_int($exclude) || is_string($exclude)) { $e = $exclude; $exclude = array($e); }
			if (is_array($exclude)) {
				foreach($exclude as $j => $n) {
					if (isset($conf['css'][$n])) { unset($conf['css'][$n]); }
				}
			}
			//$conf['css'] = array_values($conf['css']);
		}
		$c = 0;
		foreach($conf['css'] as $i => $p) {
			if ($count !== false && is_int($count) && $c < $count) {
				if ($type == 'html') { $res .= '<link rel="stylesheet" href="' . $p . '">'; } else { $res .= $p . ','; }
				break;
			} else {
				if ($type == 'html') { 
					$res .= '<link rel="stylesheet" href="' . $p . '">'; 
				} else { 
					$res .= $p . ',';
				}
			}
			$c++;
		}
	}
	if (!empty($res)) {
		if ($res[mb_strlen($res, 'UTF-8') - 1] == ',') { $res = mb_substr($res , 0, -1, 'UTF-8'); }
	}
	return $res;
}



function onrThemePreload($conf=array(), $type='html', $as='image', $count=false, $eq=false, $exclude=false) {
	$res = '';
	if (isset($conf['preload']) && is_array($conf['preload'])) {
		if ($eq !== false && is_int($eq)) {
			if (isset($conf['preload'][$eq]) && is_string($conf['preload'][$eq])) {
				if ($type == 'html') { return '<link rel="preload" as="' . $as . '" href="' . $conf['preload'][$eq] . '">'; }
				return $conf['preload'][$eq];
			}
			return $res;
		}
		if (!empty($exclude)) {
			if (is_int($exclude)) { $e = $exclude; $exclude = array($e); }
			if (is_array($exclude) || is_string($exclude)) {
				foreach($exclude as $j => $n) {
					if (isset($conf['preload'][$n])) { unset($conf['preload'][$n]); }
				}
			}
			//$conf['preload'] = array_values($conf['preload']);
		}
		$c = 0;
		foreach($conf['preload'] as $i => $p) {
			if ($count !== false && is_int($count) && $c < $count) {
				if ($type == 'html') { $res .= '<link rel="preload" as="' . $as . '" href="' . $p . '">'; } else { $res .= $p . ','; }
				break;
			} else {
				if ($type == 'html') { $res .= '<link rel="preload" as="' . $as . '" href="' . $p . '">'; } else { $res .= $p . ','; }
			}
			$c++;
		}
	}
	if (!empty($res)) {
		if ($res[mb_strlen($res, 'UTF-8') - 1] == ',') { $res = mb_substr($res , 0, -1, 'UTF-8'); }
	}
	return $res;
}



function onrThemePrefetch($conf=array(), $type='html', $as='font', $count=false, $eq=false, $exclude=false) {
	$res = '';
	if (isset($conf['prefetch']) && is_array($conf['prefetch'])) {
		if ($eq !== false && is_int($eq)) {
			if (isset($conf['prefetch'][$eq]) && is_string($conf['prefetch'][$eq])) {
				if ($type == 'html') { return '<link rel="preload" href="' . $conf['prefetch'][$eq] . '" as="' . $as . '" type="' . onrMimeType($conf['prefetch'][$eq]) . '" crossorigin="anonymous">'; }
				return $conf['prefetch'][$eq];
			}
			return $res;
		}
		if (!empty($exclude)) {
			if (is_int($exclude) || is_string($exclude)) { $e = $exclude; $exclude = array($e); }
			if (is_array($exclude)) {
				foreach($exclude as $j => $n) {
					if (isset($conf['prefetch'][$n])) { unset($conf['prefetch'][$n]); }
				}
			}
			//$conf['prefetch'] = array_values($conf['prefetch']);
		}
		$c = 0;
		foreach($conf['prefetch'] as $i => $p) {
			if ($count !== false && is_int($count) && $c < $count) {
				if ($type == 'html') { $res .= '<link rel="preload" href="' . $p . '" as="' . $as . '" type="' . onrMimeType($p) . '" crossorigin="anonymous">'; } else { $res .= $p . ','; }
				break;
			} else {
				if ($type == 'html') { $res .= '<link rel="preload" href="' . $p . '" as="' . $as . '" type="' . onrMimeType($p) . '" crossorigin="anonymous">'; } else { $res .= $p . ','; }
			}
			$c++;
		}
	}
	if (!empty($res)) {
		if ($res[mb_strlen($res, 'UTF-8') - 1] == ',') { $res = mb_substr($res , 0, -1, 'UTF-8'); }
	}
	return $res;
}



function onrGetMyImage($path='', $conf=array(), $size=false, $vers=true) {
	$noimage = '';
	$version = '';
	$p = '';
	if (!is_array($conf)) { $conf = array(); }
	if (isset($conf['noimage']) && !empty($conf['noimage']) && is_string($conf['noimage'])) { 
		$noimage = $conf['noimage']; 
	}
	if (onrEmpty($path) || !is_string($path)) { return $noimage; }
	$path = html_entity_decode($path, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	if (isset($conf['version']) && !empty($conf['version']) && is_string($conf['version'])) {
		$version = 'v=' . $conf['version']; 
	}
	$replace_url = '';
	if (isset($conf['replaces']) && is_array($conf['replaces']) && isset($conf['replaces']['url']) && !empty($conf['replaces']['url']) && is_string($conf['replaces']['url'])) {
		$replace_url = $conf['replaces']['url'];
	}
	if (!empty($replace_url)) { $path = str_replace($replace_url, '', $path); }
	$get = '';
	if (!empty($path) && strpos($path, '?') !== false) {
		$a = explode('?', $path);
		if (isset($a[1]) && !onrEmpty($a[1])) { $get = '?' . $a[1]; }
		$path = str_replace($get, '', $path);
	}
	if ($size && is_string($size)) {
		if (isset($conf['thumbs']) && !empty($conf['thumbs']) && is_string($conf['thumbs']) && isset($conf['middle']) && !empty($conf['middle']) && is_string($conf['middle']) && isset($conf['files']) && !empty($conf['files']) && is_string($conf['files'])) {
			if ($size == $conf['thumbs']) {
				$p = str_replace(array($conf['middle'] . OR_DIRECTORY_SEPARATOR, $conf['files'] . OR_DIRECTORY_SEPARATOR), $conf['thumbs'] . OR_DIRECTORY_SEPARATOR, $path);
			} else if ($size == $conf['middle']) {
				$p = str_replace(array($conf['thumbs'] . OR_DIRECTORY_SEPARATOR, $conf['files'] . OR_DIRECTORY_SEPARATOR), $conf['middle'] . OR_DIRECTORY_SEPARATOR, $path);
			} else if ($size == $conf['files']) {
				if (strpos($path, $conf['files'] . OR_DIRECTORY_SEPARATOR) === false) {
					$p = str_replace(array($conf['thumbs'] . OR_DIRECTORY_SEPARATOR, $conf['middle'] . OR_DIRECTORY_SEPARATOR), $conf['files'] . OR_DIRECTORY_SEPARATOR, $path);
				}
			}
		}
	}
	if (strpos($path, 'http') === 0 || strpos($path, '//') === 0) {
		if (!empty($p)) { $path = $p; }
		if (!empty($version)) {
			return $path . $get . onrGetChar($path . $get) . $version; 
		} else {
			return $path . $get;
		}
	}
	if (!empty($p) && file_exists($p)) { $path = $p; }
	$ext = onrExt($path);
	if (onrMimeBrowserSupport('webp')) {
		if ($ext != 'webp') {
			$webpImage = str_replace('.' . $ext, '.webp', $path);
			if (file_exists($webpImage)) { $path = $webpImage; }
		}
	} else {
		if ($ext == 'webp') {
			$p = '';
			$a = array('jpg', 'jpeg', 'png', 'gif', 'bmp');
			foreach($a as $i => $e) {
				$p = str_replace('.webp', '.' . $e, $path);
				if (file_exists($p)) {
					$path = $p;
					break;
				}
			}
		}
	}
	if (file_exists($path)) {
		$v = filectime($path);
		$path = $path . $get;
		if (empty($version)) {
			if ($vers) {
				$ch = '?';
				if (!empty($get)) { $ch = '&'; }
				$path = $path . $ch . 'v=' . $v;
			}
		} else {
			$path = $path . onrGetChar($path) . $version; 
		}
	} else {
		$path = $noimage;
	}
	return $path;
}



function onrGetMyVideo($src='', $conf=array()) {
	if (!$src || !is_string($src)) { return ''; }
	$replace_url = '';
	if (isset($conf['replaces']) && is_array($conf['replaces']) && isset($conf['replaces']['url']) && !empty($conf['replaces']['url']) && is_string($conf['replaces']['url'])) {
		$replace_url = $conf['replaces']['url'];
	}
	if (!empty($replace_url)) { $path = str_replace($replace_url, '', $src); }
	$formats = array('mp4', 'mpg', 'mpeg', 'webm', 'ogv');
	$ext = onrExt($path);
	if (!in_array($ext, $formats)) { return ''; }
	if (empty($ext)) { return ''; }
	$paths = array();
	foreach($formats as $i => $e) {
		if ($ext != $e) {
			$p = str_replace('.' . $ext, '.' . $e, $path);
			if (file_exists($p)) {
				$paths[] = $p;
			}
		}
	}
	if (!empty($paths)) {
		if (file_exists($path)) {
			array_unshift($paths, $path);
		}
		return $paths;
	}
	return $path;
}



function listContent($cont='') {
	if (!is_string($cont)) { return ''; }
	$res = onrTextCut($cont, 240, '...', true);
	return $res;
}



function findIdInTree($item=array(), $id='') {
	if (!is_array($item) || onrEmpty($item) || !onrIsString($id) || onrEmpty($id)) { return false; }
	if (isset($item['item']) && $id == $item['item']) { return true; }
	$res = false;
	if (isset($item['childrens']) && is_array($item['childrens'])) {
		foreach($item['childrens'] as $i => $itm) {
			if (findIdInTree($itm, $id)) {
				return true;
			}
		}
	}
	return $res;
}



function getTreeCategoryLink($tree=array(), $id='', $list='') {
	$res = '';
	if (!is_array($tree) || onrEmpty($tree) || !onrIsString($id) || onrEmpty($id)) { return $res; }
	foreach($tree as $i => $item) {
		if (findIdInTree($item, $id) && isset($item['item'])) {
			if ($id == $item['item']) {
				if (!empty($list)) {
				$res = $list . ',' . $id;
				} else {
					$res = $id;
				}
				return $res;
			}
			if (!empty($list)) {
				$list .= ',' . $item['item']; 
			} else {
				$list = $item['item']; 
			}
			if (isset($item['childrens'])) {
				$res = getTreeCategoryLink($item['childrens'], $id, $list);
			}
		}
	}
	return $res;
}



function getLinkCategories($id='', $conf=array()) {
	$res = $id;
	$tree = null;
	$params = array();
	if (is_array($conf) && isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings']) && isset($params['config']['settings']['menu']) && is_array($params['config']['settings']['menu'])) {
		$tree = $params['config']['settings']['menu'];
		//ag_log($tree);
	}
	if (empty($tree) || !is_array($tree)) { return $res; }
	$c = getTreeCategoryLink($tree, $id);
	if (!empty($c)) { return $c; }
	return $res;
}



function getItemUrl($item=array(), $key='', $conf=array(), $tree=false) {
	if (!is_array($item) || onrEmpty($item)) { return ''; }
	if (!is_array($conf)) { $conf = array(); }
	$name = $key;
	$id = false;
	if (isset($item['id']) && onrIsString($item['id']) && !onrEmpty($item['id'])) {
		$id = $item['id'];
	}
	if (!$id || onrEmpty($name) || !onrIsString($name)) { return ''; }
	$url = false;
	if (isset($conf['params']) && is_array($conf['params']) && isset($conf['params']['url']) && is_array($conf['params']['url']) && isset($conf['params']['url']['url']) && is_string($conf['params']['url']['url']) && !onrEmpty($conf['params']['url']['url'])) {
		$url = $conf['params']['url']['url'];
	}
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	$category = '';
	$categoryCell = 'category';
	if (isset($params['config']['tables']['category']) && onrIsString($params['config']['tables']['category']) && !onrEmpty($params['config']['tables']['category'])) {
		$categoryCell = $params['config']['tables']['category'];
	}
	if (isset($item[$categoryCell]) && !onrEmpty($item[$categoryCell])) {
		if (onrIsString($item[$categoryCell])) { $category = $item[$categoryCell]; }
		if (is_array($item[$categoryCell])) {
			foreach($item[$categoryCell] as $i => $cid) {
				if (!onrEmpty($cid) && onrIsString($cid)) {
					$category = $cid;
					break;
				}
			}
		}
	}
	if (!$url) {
		$u = onrUrl();
		$url = $u['url'];
	}
	if (!$url) { return ''; }
	$searchKey = '';
	if (isset($conf['page']) && is_array($conf['page'])) {
		if (isset($conf['page']['search']) && !empty($conf['page']['search'])) {
			if (isset($conf['page']['name']) && onrIsString($conf['page']['name']) && !onrEmpty($conf['page']['name'])) { $searchKey = $conf['page']['name']; }
		}
	}
	$url = onrDeleteGet($url, $name, true);
	
	if (!empty($searchKey) && !empty($category) && isset($_GET[$searchKey]) || !empty($category) && !empty($tree) || $name == $categoryCell) {
		if ($name == $categoryCell) {
			$category = getLinkCategories($id, $conf);
			$res = $url . onrGetChar($url, true) . $categoryCell . '=' . $category;
		} else {
			$category = getLinkCategories($category, $conf);
			$res = $url . onrGetChar($url, true) . $categoryCell . '=' . $category . '&amp;' . $name . '=' . $id;
		}
	} else {
		$getPageKey = '';
		//ag_log($conf['pages']);
		if (isset($conf['pages']) && is_array($conf['pages'])) {
			foreach($conf['pages'] as $k => $opts) {
				if (is_array($opts) && isset($opts['key']) && $opts['key'] == $name) { 
					$getPageKey = $k;
					break;
				}
			}
		}
		if (!empty($getPageKey)) {
			$url = onrDeleteGet($url, $getPageKey, true);
			$res = $url . onrGetChar($url, true) . $getPageKey . '=0' . '&amp;' . $name . '=' . $id;
		} else {
			if ($name == $categoryCell && !empty($tree)) {
				$category = getLinkCategories($id, $conf);
				$res = $url . onrGetChar($url, true) . $categoryCell . '=' . $category;
			} else {
				$res = $url . onrGetChar($url, true) . $name . '=' . $id;
			}
		}
	}
	return $res;
}



function getItemPhotos($item=array(), $conf=array(), $params=array(), $cell='') {
	if (!is_array($item) || onrEmpty($item)) { return array(); }
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	if (empty($params) && isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['catalogs']) || isset($params['catalogs']) && !is_array($params['catalogs'])) { $params['catalogs'] = array(); }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$cellPhotos = 'photo';
	$middle = 'middle';
	$thumbs = 'thumbs';
	if (isset($params['catalogs']['middle']) && onrIsString($params['catalogs']['middle'])) {
		$middle = $params['catalogs']['middle'];
	}
	if (isset($params['catalogs']['thumbs']) && onrIsString($params['catalogs']['thumbs'])) {
		$thumbs = $params['catalogs']['thumbs'];
	}
	if (isset($params['config']['cells']['photo']) && is_string($params['config']['cells']['photo']) && !empty($params['config']['cells']['photo'])) { 
		$cellPhotos = $params['config']['cells']['photo']; 
	}
	if (!onrEmpty($cell) && is_string($cell)) { $cellPhotos = $cell; }
	if (isset($item[$cellPhotos])) {
		if (is_string($item[$cellPhotos])) {
			$photo = $item[$cellPhotos];
			//$photo = onrAbsoluteUrl($item[$cellPhotos], $params);
			$item[$cellPhotos] = array(
				0 => array('src' => onrAbsoluteUrl($photo, $params), 'middle' => onrGetMyImage($photo, $conf, $middle, false), 'version' => fileVersion($photo))
			);
			return $item[$cellPhotos];
		}
		if (is_array($item[$cellPhotos]) && !isset($item[$cellPhotos][0])) {
			$temp = $item[$cellPhotos];
			$item[$cellPhotos] = array();
			$item[$cellPhotos][0] = $temp;
		}
		if (is_array($item[$cellPhotos])) {
			foreach ($item[$cellPhotos] as $i => $photo) {
				if (isset($photo['src']) && is_string($photo['src']) && !onrEmpty($photo['src'])) {
					//$item[$cellPhotos][$i]['src'] = $photo['src'];
					$item[$cellPhotos][$i]['src'] = onrAbsoluteUrl($photo['src'], $params);
					//$item[$cellPhotos][$i]['middle'] = getOtherSizeImage($item[$cellPhotos][$i]['src'], $middle);
					$item[$cellPhotos][$i]['middle'] = onrGetMyImage($photo['src'], $conf, $middle, false);
					$item[$cellPhotos][$i]['thumbs'] = onrGetMyImage($photo['src'], $conf, $thumbs, false);
					$item[$cellPhotos][$i]['version'] = fileVersion($item[$cellPhotos][$i]['src']);
					$item[$cellPhotos][$i]['alt'] = '';
					if (isset($photo['alt'])) {
						$item[$cellPhotos][$i]['alt'] = onrTranslateData($photo['alt'], $lang);
					}
				} else {
					unset($item[$cellPhotos][$i]);
				}
			}
		}
		return $item[$cellPhotos];
	}
	return array();
}



function listPhotoHtml($photos=array(), $noscript=false, $no=false) {
	$nophoto = '';
	if ($no) {
		$src = 'sys/img/noimage.svg';
		if (is_string($no)) { $src = $no; }
		$attr = ' data-src="' . $src . '"';
		if ($noscript) {
			$attr = ' style="background-image: url(\'' . $src . '\');"';
		}
		$nophoto = '<div class="background-image loading-image noimage"' . $attr. '></div>';
	}
	if (!is_array($photos) || onrEmpty($photos)) { return $nophoto; }
	$first = array();
	foreach($photos as $i => $photo) {
		if (isset($photo['middle']) && is_string($photo['middle']) && !empty($photo['middle'])) { 
			if (file_exists($photo['middle'])) { 
				$first = $photo;
				break;
			}
		}
		//if (onrEmpty($src) && isset($photo['src']) && is_string($photo['src']) && !empty($photo['src'])) { }
	}
	if (onrEmpty($first)) { return $nophoto; }
	$res = '';
	$alt = '';
	$ver = date('Ymd');
	$src = $first['middle'];
	if (isset($first['alt']) && is_string($first['alt']) && !onrEmpty($first['alt'])) { $alt = $first['alt']; }
	if (isset($first['version']) && onrIsString($first['version']) && !onrEmpty($first['version'])) { $ver = $first['version']; }
	$url = '';
	if ($noscript) {
		$url = ' style="background-image: url(\'' . $src . '?' . $ver . '\');"';
	}
	$res = '<div class="background-image loading-image" data-src="' . $src . '?' . $ver . '"' . $url . '></div>';
	if (!empty($alt)) { $res .= '<div class="photo-title"><span>' . $alt . '</span></div>'; }
	return $res;
}



function roomBottomHtml($item=array(), $key='', $conf=array()) {
	$url = getItemUrl($item, $key, $conf);
	$res = '<a href="' . $url . '#booking_content" class="btn tobook"><i class="icon-calendar-dates"></i><span>' . onrTranslate('To Book') . '</span></a>';
	return $res;
}



function itemBottomHtml($item=array(), $key='', $conf=array()) {
	if (!is_array($item) || onrEmpty($item)) { return ''; }
	if (!is_array($conf) || onrEmpty($conf)) { return ''; }
	if (!onrIsString($key) || onrEmpty($key)) { $key = ''; }
	$res = '';
	switch ($key) {
		case 'room':
			$res = roomBottomHtml($item, $key, $conf);
		break;
		case 'article':
			$res = '';
		break;
		default:
			$res = '';
		break;
	}
	if (!empty($res)) {
		$res = '<div class="item-bottom">' . $res . '</div>';
	}
	return $res;
}



function itemWebParts($item=array(), $conf=array(), $db=array(), $phponly=false) {
	$res = array(
		'before' => array('js' => array(), 'css' => array(), 'php' => array(), 'html' => array()),
		'after' => array('js' => array(), 'css' => array(), 'php' => array(), 'html' => array()),
		'content' => array(
			'before' => array('js' => '', 'css' => ''),
			'after' => array('js' => '', 'css' => ''),
		)
	);
	if (!is_array($item) || onrEmpty($item)) { return $res; }
	if (!is_array($conf) || onrEmpty($conf)) { return $res; }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['catalogs']) || isset($params['catalogs']) && !is_array($params['catalogs'])) { $params['catalogs'] = array(); }
	$cellBefore = 'webparts_before';
	$cellAfter = 'webparts_after';
	$cellActive = 'active';
	$tableWP = 'webparts'; /* !!! */
	if (isset($params['config']['tables']['webparts']) && onrIsString($params['config']['tables']['webparts']) && !onrEmpty($params['config']['tables']['webparts'])) {
		$tableWP = $params['config']['tables']['webparts'];
	}
	if (isset($params['config']['cells']['webparts_before']) && is_string($params['config']['cells']['webparts_before']) && !empty($params['config']['cells']['webparts_before'])) { 
		$cellBefore = $params['config']['cells']['webparts_before']; 
	}
	if (isset($params['config']['cells']['webparts_after']) && is_string($params['config']['cells']['webparts_after']) && !empty($params['config']['cells']['webparts_after'])) { 
		$cellAfter = $params['config']['cells']['webparts_after']; 
	}
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$cellActive = $params['config']['cells']['active'];
	}
	$before = array();
	$after = array();
	if (isset($item[$cellBefore]) && is_array($item[$cellBefore])) { $before = $item[$cellBefore]; }
	if (isset($item[$cellAfter]) && is_array($item[$cellAfter])) { $after = $item[$cellAfter]; }
	if (onrEmpty($before) && onrEmpty($after)) {
		return $res;
	}
	$catalog = 'storage' . OR_DIRECTORY_SEPARATOR . 'src' . OR_DIRECTORY_SEPARATOR;
	if (isset($params['catalogs']['storage']) && onrIsString($params['catalogs']['storage']) && !onrEmpty($params['catalogs']['storage']) && isset($params['catalogs']['src']) && onrIsString($params['catalogs']['src']) && !onrEmpty($params['catalogs']['src'])) {
		$catalog = $params['catalogs']['storage'] . OR_DIRECTORY_SEPARATOR . $params['catalogs']['src'] . OR_DIRECTORY_SEPARATOR;
	}
	if (!onrEmpty($before)) {
		foreach($before as $i => $bid) {
			if (onrIsString($bid) && !onrEmpty($bid)) {
				$bdt = onrGetItem($bid, $tableWP, 'id', $db, $params);
				if (is_array($bdt) && isset($bdt[0]) && isset($bdt[0][$cellActive]) && !empty($bdt[0][$cellActive])) {
					if (file_exists($catalog . $bid . '.php')) {
						$res['before']['php'][] = $catalog . $bid . '.php';
					}
					if (!$phponly) {
						if (file_exists($catalog . $bid . '.html')) {
							$res['before']['html'][] = $catalog . $bid . '.html';
						}
						if (file_exists($catalog . $bid . '.css')) {
							$res['before']['css'][] = $catalog . $bid . '.css';
							$res['content']['before']['css'] .= file_get_contents($catalog . $bid . '.css');
						}
						if (file_exists($catalog . $bid . '.js')) {
							$res['before']['js'][] = $catalog . $bid . '.js';
							$res['content']['before']['js'] .= file_get_contents($catalog . $bid . '.js');
						}
					}
				}
				$bdt = null;
			}
		}
	}
	if (!onrEmpty($after)) {
		foreach($after as $j => $aid) {
			if (onrIsString($aid) && !onrEmpty($aid)) {
				$adt = onrGetItem($aid, $tableWP, 'id', $db, $params);
				if (is_array($adt) && isset($adt[0]) && isset($adt[0][$cellActive]) && !empty($adt[0][$cellActive])) {
					if (file_exists($catalog . $aid . '.php')) {
						$res['after']['php'][] = $catalog . $aid . '.php';
					}
					if (!$phponly) {
						if (file_exists($catalog . $aid . '.html')) {
							$res['after']['html'][] = $catalog . $aid . '.html';
						}
						if (file_exists($catalog . $aid . '.css')) {
							$res['after']['css'][] = $catalog . $aid . '.css';
							$res['content']['after']['css'] .= file_get_contents($catalog . $aid . '.css');
						}
						if (file_exists($catalog . $aid . '.js')) {
							$res['after']['js'][] = $catalog . $aid . '.js';
							$res['content']['after']['js'] .= file_get_contents($catalog . $aid . '.js');
						}
					}
				}
				$adt = null;
			}
		}
	}
	return $res;
}



function blocksListHtml($list=array(), $id='', $key='', $name='', $lang='', $params=array(), $conf=array(), $thumbs=false) {
	if (!is_array($list) || onrEmpty($list)) { return ''; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['result']) || isset($params['config']['result']) && !is_array($params['config']['result'])) { $params['config']['result'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['catalogs']) || isset($params['catalogs']) && !is_array($params['catalogs'])) { $params['catalogs'] = array(); }
	$res = '';
	$titleBlock = '';
	if (empty($id)) { $id = onrUniqID(); }
	if (!onrEmpty($name) && is_string($name)) {
		$titleBlock = '<div class="title-block"><h3><span>' . $name . ':</span></h3></div>';
	} else {
		$name = '';
	}
	$currentLine = ' current';
	$currentThumbs = '';
	if (count($list) < 2) { $thumbs = false; }
	if ($thumbs) {
		$currentLine = '';
		$currentThumbs = ' current';
	}
	$thumbsSwitch = '<div class="thumbs-switch" data-id="list_' . $id . '"><button class="thumbs-switch-btn lines' . $currentLine . '" title="' . onrTranslate('List') . '"><i class="icon-th-list"></i></button><button class="thumbs-switch-btn thumbs' . $currentThumbs . '" title="' . onrTranslate('Columns') . '"><i class="icon-th"></i></button></div>';
	$cellTitle = 'title';
	$cellDescription = 'description';
	$cellContent = 'content';
	$cellAnnouncement = 'announcement';
	$cellThumbnail = 'thumbnail';
	if (isset($params['config']['cells']['title']) && is_string($params['config']['cells']['title']) && !empty($params['config']['cells']['title'])) { 
		$cellTitle = $params['config']['cells']['title']; 
	}
	if (isset($params['config']['cells']['description']) && is_string($params['config']['cells']['description']) && !empty($params['config']['cells']['description'])) { 
		$cellDescription = $params['config']['cells']['description']; 
	}
	if (isset($params['config']['cells']['announcement']) && is_string($params['config']['cells']['announcement']) && !empty($params['config']['cells']['announcement'])) { 
		$cellAnnouncement = $params['config']['cells']['announcement']; 
	}
	if (isset($params['config']['cells']['content']) && is_string($params['config']['cells']['content']) && !empty($params['config']['cells']['content'])) { 
		$cellContent = $params['config']['cells']['content']; 
	}
	if (isset($params['config']['cells']['thumbnail']) && is_string($params['config']['cells']['thumbnail']) && !empty($params['config']['cells']['thumbnail'])) { 
		$cellThumbnail = $params['config']['cells']['thumbnail'];
	}
	$noscript = false;
	if (isset($conf['noscript']) && !empty($conf['noscript'])) { $noscript = true; }
	$noimage = true;
	if (isset($conf['noimage']) && !empty($conf['noimage']) && is_string($conf['noimage'])) { $noimage = $conf['noimage']; }
	foreach($list as $i => $item) {
		if (is_array($item)) {
			$item = onrItemStrings($item, $params);
			$idi = $i;
			$title = '';
			$description = '';
			$announcement = '';
			$content = '';
			$photo = '';
			$url = getItemUrl($item, $key, $conf);
			if (isset($item['id']) && onrIsString($item['id']) && !onrEmpty($item['id'])) { $idi = $item['id']; }
			if (isset($item[$cellTitle])) { $title = onrTranslateData($item[$cellTitle], $lang); }
			if (isset($item[$cellDescription])) { $description = onrTranslateData($item[$cellDescription], $lang); }
			if (isset($item[$cellAnnouncement])) { $content = onrTranslateData($item[$cellAnnouncement], $lang); }
			if (onrEmpty($content) && isset($item[$cellContent])) { $content = onrTranslateData($item[$cellContent], $lang); }
			$photos = getItemPhotos($item, $conf, $params, $cellThumbnail);
			if (empty($photos)) {
				$photos = getItemPhotos($item, $conf);
			}
			$photo = listPhotoHtml($photos, $noscript, $noimage);
			if (onrEmpty($title) && !onrEmpty($description)) {
				$title = $description;
				$description = '';
			}
			if (!empty($title)) {
				$title = onrTextCut($title, 120, '...', true);
				$res .= '<div id="item_' . $idi . '" class="list-item">';
				if (!empty($photo)) {
					$attr = '';
					if ($noscript) { $attr = ' data-noscript="1"'; }
					$res .= '<div class="photo"' . $attr . '><div class="photo-inner">' . $photo . '</div><a href="' . $url . '" class="photo-link" title="' . str_replace(array('"', '&quot;', '&#34;'), '', $title) . '">&#160;</a></div>';
				}
				$res .= '<div class="item-inner">';
				if (!empty($titleBlock)) {
					$res .= '<div class="title"><h4><a href="' . $url . '">' . $title . '</a></h4></div>';
				} else {
					$res .= '<div class="title"><h3><a href="' . $url . '">' . $title . '</a></h3></div>';
				}
				if (!empty($description)) {
					$description = onrTextCut($description, 150, '...', true);
					if (!empty($titleBlock)) {
						$res .= '<div class="description"><h5>' . $description . '</h5></div>';
					} else {
						$res .= '<div class="description"><h4>' . $description . '</h4></div>';
					}
				}
				if (empty($content)) { 
					$content = onrTranslate('No content') . '...'; 
				} else {
					$content = listContent($content);
				}
				$res .= '<div class="text"><p>' . $content . '</p></div>';
				$res .= '<div class="bottom-corner"></div>';
				$res .= '</div>';
				/* ? item-bottom */
				$res .= itemBottomHtml($item, $key, $conf);
				$res .= '</div>';
			}
		}
	}
	if (!empty($res)) {
		$thumbsClass = ''; /* thumbs */
		if ($thumbs) {
			$thumbsClass = ' thumbs';
		}
		$listTop = '';
		if ($titleBlock || $thumbsSwitch) {
			$listTopClass = '';
			if (empty($titleBlock)) { 
				$listTopClass = ' notitle';
				$titleBlock = '<div class="title-block"></div>';
			}
			$listTop = '<div class="list-top' . $listTopClass . '">' . $titleBlock . $thumbsSwitch . '</div>';
		}
		$res = '<div class="list-inner">' . $res . '</div>';
		$res = '<div id="list_' . $id . '" class="list ' . $id . $thumbsClass . '">' . $listTop . $res . '</div>';
	}
	return $res;
}



function partsNavHtml($conf=array()) {
	if (!is_array($conf) || onrEmpty($conf)) { return ''; }
	if (!isset($conf['page']) || isset($conf['page']) && !is_array($conf['page'])) { return ''; }
	$get = 'part';
	$total = 0;
	$part = 0;
	$limit = 0;
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['queryNames']) && is_array($params['queryNames'])) {
		$get = onrGetQueryName($get, $params['queryNames']);
	}
	if (isset($conf['page']['total'])) { $total = (int)$conf['page']['total']; }
	if (isset($conf['page']['part'])) { $part = (int)$conf['page']['part']; }
	if (isset($conf['page']['limit'])) { $limit = (int)$conf['page']['limit']; }
	if (empty($limit) || empty($total)) { return ''; }
	if ($total <= $limit) { return ''; }
	if (empty($part)) { $part = 1; }
	$parts = ceil($total / $limit); /* test */ //$parts = 15;
	if ($parts < 2) { return ''; }
	$url = false;
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['url']) && is_array($params['url']) && isset($params['url']['url']) && is_string($params['url']['url']) && !empty($params['url']['url'])) {
		$url = $params['url']['url'];
	}
	if (empty($url)) {
		$u = onrUrl();
		$url = $u['url'];
	}
	$url = onrDeleteGet($url, $get, true);
	$url = $url . onrGetChar($url, true) . $get . '=';
	$res = '';
	for ($i = 0; $i < $parts; $i++) {
		$num = $i + 1;
		$current = '';
		$inner = '<a href="' . $url . $num . '">' . $num . '</a>';
		if ($part == $num) { 
			$current = ' current';
			$inner = '<span>' . $num . '</span>';
		}
		if ($parts > 10) {
			if ($part <= $num + 3 && $part >= $num - 3) {
				$res .= '<li class="part' . $current . '">' . $inner . '</li>';
			}
		} else {
			$res .= '<li class="part' . $current . '">' . $inner . '</li>';
		}
	}
	if (!empty($res)) {
		$nextPart = $part + 1;
		$prevPart = $part - 1;
		$next = '';
		$prev = '';
		$toFirst = '';
		$toLast = '';
		if ($parts > 3) {
			if ($nextPart > $parts) {
				$next = '<li class="part next current"><span class="icon-angle-right"></span></li>';
				//$next = '';
			} else {
				$next = '<li class="part next"><a href="' . $url . $nextPart . '" class="icon-angle-right" title="' . onrTranslate('Next page') . '"></a></li>';
			}
			if ($prevPart < 1) {
				$prev = '<li class="part prev current"><span class="icon-angle-left"></span></li>';
				//$prev = '';
			} else {
				$prev = '<li class="part prev"><a href="' . $url . $prevPart . '" class="icon-angle-left" title="' . onrTranslate('Previous page') . '"></a></li>';
			}
		}
		if ($parts > 10) {
			//$next = '';
			//$prev = '';
			if ($part >= $parts) {
				//$toLast = '<li class="part last current"><span class="icon-angle-double-right"></span></li>';
				$toLast = '';
			} else {
				$toLast = '<li class="part last"><a href="' . $url . $parts . '">...' . $parts . '</a></span></li>';
			}
			if ($part <= 3) {
				//$toFirst = '<li class="part first current"><span class="icon-angle-double-left"></span></li>';
				$toFirst = '';
			} else {
				$toFirst = '<li class="part first"><a href="' . $url . 1 . '">1...</a></span></li>';
			}
		}
		$res = '<div class="parts-nav"><ul>' . $prev . $toFirst . $res . $toLast . $next . '</ul></div>';
	}
	return $res;
}



function itemPhotosHtml($data=array(), $conf=array()) {
	if (!is_array($data) || onrEmpty($data)) { return ''; }
	if (!is_array($conf)) { $conf = array(); }
	$noscript = false;
	if (isset($conf['noscript']) && !empty($conf['noscript'])) { $noscript = true; }
	$res = array('html' => '', 'image' => '');
	$c = 0;
	foreach ($data as $i => $ph) {
		$alt = '';
		$src = '';
		$mid = '';
		$thm = '';
		$ver = '';
		$sty = '';
		if (isset($ph['src']) && onrIsString($ph['src']) && !onrEmpty($ph['src'])) {
			$src = $ph['src'];
		}
		if (isset($ph['alt']) && onrIsString($ph['alt']) && !onrEmpty($ph['alt'])) {
			$alt = $ph['alt'];
		}
		if (isset($ph['middle']) && onrIsString($ph['middle']) && !onrEmpty($ph['middle'])) {
			$mid = $ph['middle'];
		}
		if (isset($ph['thumbs']) && onrIsString($ph['thumbs']) && !onrEmpty($ph['thumbs'])) {
			$thm = $ph['thumbs'];
		}
		if (isset($ph['version']) && onrIsString($ph['version']) && !onrEmpty($ph['version'])) {
			$ver = '?' . $ph['version'];
		}
		if (!empty($src)) {
			if (empty($mid)) { $mid = $src; }
			if ($noscript) { $sty = ' style="background-image:url(\'' . $mid . $ver . '\');"'; }
			$res['html'] .= '<li class="swiper-slide">';
			$res['html'] .= '<div class="background-image loading-image" data-src="' . $mid . $ver . '"' . $sty . '></div>';
			if (!empty($alt)) { $res .= '<div class="photo-title"><span>' . $alt . '</span></div>'; }
			$res['html'] .= '</li>';
			if (!$c) { $res['image'] = $mid; }
			$c++;
		}
	}
	if (!empty($res['html'])) {
		$pnav = '';
		if ($c > 0) { 
			$pnav = '<div class="swiper-pagination"></div><div class="swiper-button-prev"></div><div class="swiper-button-next"></div>'; 
		}
		$res['html'] = '<ul class="swiper-wrapper">' . $res['html'] . '</ul>';
		$res['html'] = '<div class="photos"><div class="swiper">' . $res['html'] . $pnav . '</div></div>';
	}
	return $res;
}



function listHtml($cont=array(), $data=array(), $conf=array(), $db=array()) {
	if (!is_array($cont)) { $cont = array(); }
	if (!is_array($data)) { $data = array(); }
	if (!is_array($conf)) { $conf = array(); }
	if (empty($cont) && empty($data)) { return null; }
	$params = array();
	$tables = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['tables']) && is_array($params['tables'])) { $tables = $params['tables']; }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$res = array();
	$conutBlocks = count($data);
	/*
	$res['title'] = '';
	$res['description'] = '';
	$res['meta-title'] = $res['title'];
	$res['meta-description'] = $res['description'];
	*/
	$res['html'] = '';
	$res['css'] = '';
	$res['js'] = '';
	$res['style'] = '';
	$res['script'] = '';
	$res['webparts'] = array();
	$res['noindex'] = false;
	$name = '';
	$key = '';
	$list = array();
	$html = '';
	$pageHtml = '';
	$titleBlock = '';
	$thumbs = false;
	$id = '';
	$map = '';
	if (!empty($cont)) {
		if (isset($cont['id'])) { $id = $cont['id']; }
		$cellTitle = 'title';
		$cellDescription = 'description';
		$cellMetaTitle = 'meta-title';
		$cellMetaDescription = 'meta-description';
		$cellPhotos = 'photo';
		$cellContent = 'content';
		$cellIcon = 'icon';
		$cellThumbs = 'thumbs';
		$cellNoindex = 'noindex';
		$cellBooking = 'booking';
		$cellLocationPage = 'location_in_page';
		$cellLocation = 'location';
		$cellName = 'name';
		if (isset($params['config']) && is_array($params['config'])) {
			if (isset($params['config']['cells']) && is_array($params['config']['cells'])) {
				if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !onrEmpty($params['config']['cells']['title'])) {
					$cellTitle = $params['config']['cells']['title'];
				}
				if (isset($params['config']['cells']['meta-title']) && onrIsString($params['config']['cells']['meta-title']) && !onrEmpty($params['config']['cells']['meta-title'])) {
					$cellMetaTitle = $params['config']['cells']['meta-title'];
				}
				if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !onrEmpty($params['config']['cells']['description'])) {
					$cellDescription = $params['config']['cells']['description'];
				}
				if (isset($params['config']['cells']['meta-description']) && onrIsString($params['config']['cells']['meta-description']) && !onrEmpty($params['config']['cells']['meta-description'])) {
					$cellMetaDescription = $params['config']['cells']['meta-description'];
				}
				if (isset($params['config']['cells']['photo']) && onrIsString($params['config']['cells']['photo']) && !onrEmpty($params['config']['cells']['photo'])) {
					$cellPhotos = $params['config']['cells']['photo'];
				}
				if (isset($params['config']['cells']['content']) && onrIsString($params['config']['cells']['content']) && !onrEmpty($params['config']['cells']['content'])) {
					$cellContent = $params['config']['cells']['content'];
				}
				if (isset($params['config']['cells']['icon']) && onrIsString($params['config']['cells']['icon']) && !onrEmpty($params['config']['cells']['icon'])) {
					$cellIcon = $params['config']['cells']['icon'];
				}
				if (isset($params['config']['cells']['thumbs']) && onrIsString($params['config']['cells']['thumbs']) && !onrEmpty($params['config']['cells']['thumbs'])) {
					$cellThumbs = $params['config']['cells']['thumbs']; /* !!! */
				}
				if (isset($params['config']['cells']['noindex']) && onrIsString($params['config']['cells']['noindex']) && !onrEmpty($params['config']['cells']['noindex'])) {
					$cellNoindex = $params['config']['cells']['noindex'];
				}
				if (isset($params['config']['cells']['booking']) && onrIsString($params['config']['cells']['booking']) && !onrEmpty($params['config']['cells']['booking'])) {
					$cellBooking = $params['config']['cells']['booking'];
				}
				
				if (isset($params['config']['cells']['location_in_page']) && onrIsString($params['config']['cells']['location_in_page']) && !onrEmpty($params['config']['cells']['location_in_page'])) {
					$cellLocationPage = $params['config']['cells']['location_in_page'];
				}
				if (isset($params['config']['cells']['location']) && onrIsString($params['config']['cells']['location']) && !onrEmpty($params['config']['cells']['location'])) {
					$cellLocation = $params['config']['cells']['location'];
				}
				if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !onrEmpty($params['config']['cells']['name'])) {
					$cellName = $params['config']['cells']['name'];
				}
			}
		}
		$title = '';
		$description = '';
		$photos = array();
		$photoHtml = '';
		$content = '';
		$icon = '';
		$text = '';
		if (!empty($id)) {
			//ag_log($conf['params']['config']['settings']);
			if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings']) && isset($params['config']['settings'][$cellLocationPage]) && isset($params['config']['settings'][$cellLocation]) && !empty($params['config']['settings'][$cellLocation]) && is_string($params['config']['settings'][$cellLocation])) {
				if ($id == $params['config']['settings'][$cellLocationPage] || is_array($params['config']['settings'][$cellLocationPage]) && in_array($id, $params['config']['settings'][$cellLocationPage])) {
					$siteTitle = '';
					$siteDesk = '';
					if (isset($params['config']['settings'][$cellName])) { $siteTitle = onrTranslateData($params['config']['settings'][$cellName], $lang); }
					if (isset($params['config']['settings'][$cellDescription])) { $siteDesk = onrTranslateData($params['config']['settings'][$cellDescription], $lang); }
					$map = yaMapHtml($id, $params['config']['settings'][$cellLocation], false, $siteTitle, $siteDesk, 'full-content', $params);
				}
			}
		}
		$res['webparts'] = itemWebParts($cont, $conf, $db);
		if (isset($cont[$cellTitle])) { $title = onrTranslateData($cont[$cellTitle], $lang); }
		if (isset($cont[$cellDescription])) { $description = onrTranslateData($cont[$cellDescription], $lang); }
		if (isset($cont[$cellNoindex]) && !empty($cont[$cellNoindex])) { $res['noindex'] = true; }
		$photos = getItemPhotos($cont, $conf, $params, $cellPhotos);
		if (isset($cont[$cellContent]) && !onrEmpty($cont[$cellContent])) {
			$content = onrTranslateData($cont[$cellContent], $lang);
			$content = onrDisplayContent($content, $params);
		}
		if (!empty($photos)) {
			$photoHtml = itemPhotosHtml($photos, $conf);
			$photoHtml = $photoHtml['html'];
		}
		if (!empty($content) || !empty($photoHtml)) {
			$noTextClass = '';
			$noPhotosClass = '';
			if (empty($photoHtml)) { $noPhotosClass = ' nophotos'; }
			if (!empty($content)) {
				$textLength = strip_tags($content);
				$textLength = mb_strlen($textLength, "UTF-8");
				if (strpos($content, '<img src="') !== false || $textLength > 750) { $noTextClass = ' image-text'; }
				$text = '<div class="text">' . $content . '</div>'; 
			} else {
				$noTextClass = ' notext';
			}
			$pageHtml = '<div class="full-content' . $noPhotosClass . $noTextClass . '"><div class="full-content-inner">' . $photoHtml . ''. $text .'<div class="clear"></div></div></div>' . $map;
		} else {
			$pageHtml = $map;
		}
		if (isset($cont[$cellBooking]) && !empty($cont[$cellBooking])) { 
			$res['booking'] = true;
			$cont['caregory_page'] = true;
			$pageHtml .= getRoomBookingForm($cont, $conf);
			unset($cont['caregory_page']);
		}
	}
	foreach($data as $i => $a) {
		$name = '';
		$key = '';
		$list = array();
		$titleBlock = '';
		$thumbs = false;
		if (isset($a['name']) && is_string($a['name'])) { $name = $a['name']; }
		if (isset($a['key']) && is_string($a['key']) && !empty($a['key'])) { $key = $a['key']; }
		if (isset($a['thumbs']) && !empty($a['thumbs'])) { $thumbs = true; }
		if (isset($a['list']) && is_array($a['list'])) { $list = $a['list']; }
		//ag_log($conf['pages'][$key]);
		if ($conutBlocks > 1) {
			if (isset($a['title']) && onrIsString($a['title'])) { $titleBlock = $a['title']; }
			if (!empty($name)) {
				if (empty($titleBlock)) {
					$titleBlock = $name;
					if (isset($tables[$name]) && is_array($tables[$name])) {
						if (isset($tables[$name]['config']) && is_array($tables[$name]['config'])) {
							if (isset($tables[$name]['config']['name'])) {
								$titleBlock = onrTranslate($tables[$name]['config']['name']);
							}
						}
					}
				}
			}
		}
		$html .= blocksListHtml($list, $name, $key, $titleBlock, $lang, $params, $conf, $thumbs);
	}
	if (!empty($pageHtml)) { $html = $pageHtml . $html; }
	if (!empty($html)) {
		$partsNav = partsNavHtml($conf);
		$html = '<div class="lists">' . $html . '</div>' . $partsNav;
	}
	$res['html'] = $html;
	$res['item'] = $cont;
	//$res['html'] .= onrPrint($res['webparts']); /* test */
	//$res['html'] .= onrPrint($cont); /* test */
	//$res['html'] .= onrPrint($data); /* test */
	//$res['html'] .= onrPrint($conf); /* test */
	return $res;
}



function backToSearchResult($data=array(), $conf=array()) {
	if (!is_array($data) || onrEmpty($data) || !is_array($conf) || onrEmpty($conf)) { return ''; }
	$id = false;
	if (isset($data['item']) && is_array($data['item'])) {
		if (isset($data['item']['id']) && onrIsString($data['item']['id']) && !empty($data['item']['id'])) { $id = '#item_' . $data['item']['id']; }
	}
	if (!$id) { return ''; }
	$pages = array();
	$search = false;
	$key = false;
	if (isset($conf['pages']) && is_array($conf['pages'])) {
		foreach($conf['pages'] as $n => $d) {
			if (isset($_GET[$n]) && onrIsString($_GET[$n])) {
				if (isset($d['search']) && !empty($d['search'])) {
					$search = urlencode($_GET[$n]);
					$search = htmlspecialchars($_GET[$n], ENT_QUOTES, 'UTF-8');
					$key = $n;
					break;
				}
			}
		}
	}
	if (empty($search) && empty($key)) { return ''; }
	$part = 0;
	$partKey = 'part';
	$getPart = '';
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['queryNames']) && is_array($params['queryNames'])) {
		$partKey = onrGetQueryName($partKey, $params['queryNames']);
	}
	if (isset($_GET[$partKey]) && onrIsString($_GET[$partKey]) && !empty($_GET[$partKey])) {
		$part = (int)$_GET[$partKey];
		if (!empty($part)) {
			$getPart = '&' . $partKey . '=' . $part;
		}
	}
	$res = '<div class="back-link"><a href="?' .$key. '=' . $search . $getPart . $id . '"><i class="icon-left"></i><span>' . onrTranslate('To search results') . '</span></a></div>';
	//ag_log($id);
	return $res;
}


function searchFormResult($data=array(), $conf=array()) {
	if (!is_array($data) || onrEmpty($data) || !is_array($conf) || onrEmpty($conf)) { return ''; }
	$search = false;
	$key = false;
	if (isset($conf['pages']) && is_array($conf['pages'])) {
		foreach($conf['pages'] as $n => $d) {
			if (isset($_GET[$n]) && onrIsString($_GET[$n])) {
				if (isset($d['search']) && !empty($d['search'])) {
					$search = urlencode($_GET[$n]);
					$search = htmlspecialchars($_GET[$n], ENT_QUOTES, 'UTF-8');
					$key = $n;
					break;
				}
			}
		}
	}
	if (empty($search) && empty($key)) { return ''; }
	return onrPageSearchForm($conf);
}


function getRoomBookingForm($item=array(), $conf=array(), $room=false) {
	if (!is_array($item) || onrEmpty($item)) { return ''; }
	if (!is_array($conf)) { $conf = array(); }
	$id = '';
	if (isset($item['id']) && !empty($item['id']) && onrIsString($item['id'])) {
		$id = $item['id'];
	}
	if (empty($id)) { return ''; }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$thisRoom = false; // for one room
	$maxRooms = 1; // for only one room
	if (!empty($room)) { $thisRoom = $id; }
	$maxAdults = 3;
	$childrenAgeOptions = array();
	$childrenAgeOptionsHtml = '';
	$childrenAge = '1 - 14';
	$noscriptResult = '';
	$form = '';
	$file = '';
	//ag_log($conf['params']['config']['settings']);
	$startDate = date('Y-m-d');
	$endDate = date('Y-m-d', strtotime("+3 days", time()));
	$adults = 1;
	$children = 0;
	$aggregatorOn = false;
	$aggregatorSites = null;
	$aggregatorQuery = null;
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		if (!$thisRoom && isset($params['config']['settings']['max_rooms'])) {
			if ((int)$params['config']['settings']['max_rooms'] > 0) { $maxRooms = (int)$params['config']['settings']['max_rooms']; }
		}
		if (isset($params['config']['settings']['aggregator']) && (int)$params['config']['settings']['aggregator'] > 0) {
			$aggregatorOn = true;
		}
		if ($aggregatorOn && isset($params['config']['settings']['siteslist']) && is_array($params['config']['settings']['siteslist']) && !onrEmpty($params['config']['settings']['siteslist'])) {
			$aggregatorSites = $params['config']['settings']['siteslist'];
		}
		if (empty($aggregatorSites)) { $aggregatorOn = false; }
		if ($aggregatorOn) {
			$maxRooms = 1;
		}
		if (!empty($aggregatorSites)) {
			$aggregatorQuery = array();
			foreach ($aggregatorSites as $asi => $asitem) {
				if (is_array($asitem)) {
					foreach($asitem as $askey => $asval) {
						if (is_string($asval) && !empty($asval)) {
							if ($askey != 'url_address') {
								if (!isset($aggregatorQuery[$askey])) {
									$aggregatorQuery[$askey] = array($asval);
								} else {
									if (!in_array($asval, $aggregatorQuery[$askey])) {
										$aggregatorQuery[$askey][] = $asval;
									}
								}
							}
						}
					}
				}
			}
		}
		if (isset($params['config']['settings']['children_age']) && onrIsRange($params['config']['settings']['children_age'])) {
			$childrenAge = $params['config']['settings']['children_age'];
		}
		if (isset($params['config']['settings']['max_adults'])) {
			if ((int)$params['config']['settings']['max_adults'] > 0) { $maxAdults = (int)$params['config']['settings']['max_adults']; }
			if ((int)$params['config']['settings']['max_adults'] === 0) { $maxAdults = 1000; }
		}
	}
	if (isset($_SESSION['post']) && is_array($_SESSION['post'])) {
		if (isset($_SESSION['post']['date']) && is_array($_SESSION['post']['date'])) {
			if (isset($_SESSION['post']['date'][0]) && onrCheckDate($_SESSION['post']['date'][0])) { $startDate = $_SESSION['post']['date'][0]; }
			if (isset($_SESSION['post']['date'][1]) && onrCheckDate($_SESSION['post']['date'][1])) { $endDate = $_SESSION['post']['date'][1]; }
		}
		if (isset($_SESSION['post']['adults']) && is_array($_SESSION['post']['adults']) && isset($_SESSION['post']['adults'][0]) && (int)$_SESSION['post']['adults'][0] > 0) { $adults = (int)$_SESSION['post']['adults'][0]; }
		if (isset($_SESSION['post']['children']) && is_array($_SESSION['post']['children']) && isset($_SESSION['post']['children'][0]) && is_array($_SESSION['post']['children'][0]) && isset($_SESSION['post']['children'][0][0]) && (int)$_SESSION['post']['children'][0][0] > 0) { $children = (int)$_SESSION['post']['children'][0][0]; }
	}
	/* children */
	$childrenAgeRange = onrToArray($childrenAge, '-');
	$childrenAgeOptions = array(1,2,3,4,5,6,7);
	if (isset($childrenAgeRange[0]) && isset($childrenAgeRange[1])) {
		$childrenAgeRange[0] = (int)$childrenAgeRange[0];
		$childrenAgeRange[1] = (int)$childrenAgeRange[1];
		$childrenAgeOptions = array();
		for ($age = $childrenAgeRange[0]; $age <= $childrenAgeRange[1]; $age++) { 
			$childrenAgeOptions[$age] = $age;
		}
	}
	foreach ($childrenAgeOptions as $iopt => $aopt) {
		if ($lang == 'ru') {
			$childrenAgeOptions[$iopt] = $iopt . ' ' . onrYearsAge($iopt);
		} else {
			$childrenAgeOptions[$iopt] = $iopt . ' ' . onrTranslate('age years');
		}
	}
	if (!empty($childrenAgeOptions)) {
		foreach ($childrenAgeOptions as $optKey => $optVal) {
		$chidrenSelected = '';
			if (!empty($children) && $optKey == $children) { $chidrenSelected = ' selected="selected"'; }
			$childrenAgeOptionsHtml .= '<option value="' . $optKey . '"' . $chidrenSelected . '>' . $optVal . '</option>';
		}
		$childrenAgeOptionsHtml = '<option value="">' . onrTranslate('No') . '</option>' . $childrenAgeOptionsHtml;
	}
	/* /children */
	if (isset($conf['path']) && onrIsString($conf['path']) && !onrEmpty($conf['path'], true)) {
		$file = $conf['path'] . OR_DIRECTORY_SEPARATOR . 'templates' . OR_DIRECTORY_SEPARATOR . 'booking.php'; 
	}
	if (!empty($file) && file_exists($file)) {
		ob_start();
		include($file);
		$form = ob_get_contents();
		ob_end_clean();
	}
	$res = '';
	$res .= '<div id="booking_content" class="page-booking-form">';
	if ($thisRoom) { $res .= '<h4 class="sub-title-form"><span>' . onrTranslate('Book this room') . '</span></h4>'; }
	$res .= $form;
	$res .= '</div>';
	return $res;
}


function yaMapHtml($id='', $location='', $address='', $title='', $descr='', $class='', $params=array()) {
	$res = '';
	$map = '';
	if (!onrIsString($id) || onrEmpty($id)) {
		$id = 'id_' . rand(1000, 9999); 
	}
	$id = md5($id);
	$id = preg_replace('/[0-9]+/', '', $id);
	if (!is_string($location) || onrEmpty($location) || strpos($location, ',') === false) { $location = ''; }
	if (!is_string($address) || onrEmpty($location)) { $address = ''; }
	if (!is_string($title) || onrEmpty($title)) { $title = ''; }
	if (!is_string($descr) || onrEmpty($descr)) { $descr = ''; }
	if (!is_array($params)) { $params = array(); }
	if (!empty($location)) {
		$map = '<div class="map"><i class="icon-spin2 animate-spin wait"></i><div id="map_' . $id . '" class="yamap"></div></div>'; 
	}
	$addr = '';
	if (!empty($address)) {
		$address = onrDisplayStr($address, $params);
		$address = onrHtmlData($address);
		if (empty($map)) {
			$addr = '<div class="address nomap"><span>' . $address . '</span></div>';
		} else {
			$addr = '<div class="address"><span>' . $address . '</span></div>';
		}
	}
	if (empty($addr) && empty($map)) { return $res; }
	if (!empty($class) && onrIsString($class)) {
		$class = ' ' . $class;
	} else {
		$class = '';
	}
	$script = '';
	if (!empty($map)) {
		if (!empty($title)) {
			$title = onrDisplayStr($title, $params);
			$title = onrHtmlData($title);
		}
		if (!empty($descr)) {
			$descr = onrDisplayStr($descr, $params);
			$descr = onrHtmlData($descr);
		}
		//$script .= '<script src="https://api-maps.yandex.ru/2.1/?lang=' . $lang . '&amp;apikey=75635109-508e-44da-94a5-e97eb4889981" id="script_page_room_map"></script>';
		$script .= '<script>';
		$script .= 'var ' . $id . '_map_load_error=function(){';
		$script .= 'var map=document.getElementById("map_' . $id . '");';
		$script .= 'if(!map){return;}';
		$script .= 'map.innerHTML=\'<div style="background:#ff8157;color:#fff;padding:0;margin:0;position:absolute;width:100%;height:100%;top:0;left:0;text-align:center;z-index:3;"><p style="padding:0;margin:0;font-size:18px;height:30px;lie-height:30px;position:absolute;top:50%;left:0;width:100%;padding-top:-15px;"><i class="icon-location-4"></i> ' . onrTranslate("Error") . '</p></div>\';';
		$script .= 'return;';
		$script .= '};';
		$script .= 'var ' . $id . '_map=function(f){';
		$script .= 'if(typeof onObjLoad!=="function"){' . $id . '_map_load_error();return;}';
		$script .= 'onObjLoad("_siteConf","yamap",function(o){';
		$script .= 'addScriptFile(_siteConf.yamap);';
		$script .= 'onObjLoad("ymaps","Map",function(o){';
		$script .= 'var p={};';
		$script .= 'p.coord="' . onrRemoveBr($location) . '";';
		$script .= 'p.id="map_' . $id . '";';
		if (!empty($title)) { $script .= 'p.title="' . onrRemoveBr($title, ' ') . '";'; }
		if (!empty($address)) { $script .= 'p.address="' . onrRemoveBr($address, ' ') . '";'; }
		if (!empty($descr)) { $script .= 'p.description="' . onrRemoveBr($descr, ' ') . '";'; }
		$script .= 'f(p);';
		$script .= '});';
		$script .= '},{type:"string"});';
		$script .= 'return;';
		$script .= '};';
		$script .= 'var ' . $id . '_map_load=function(){';
		$script .= 'var ' . $id . '_func="setYandexMap";';
		$script .= 'var ' . $id . '_wait=0;';
		$script .= 'var ' . $id . '_timer=setInterval(function(){';
		$script .= 'if (typeof window[' . $id . '_func]==="function"){clearInterval(' . $id . '_timer);' . $id . '_map(window[' . $id . '_func]);' . $id . '_timer=null;return true;}';
		$script .= '' . $id . '_wait=' . $id . '_wait + 15;';
		$script .= 'if (' . $id . '_wait>12000){clearInterval(' . $id . '_timer);' . $id . '_timer=null;' . $id . '_map_load_error();return false;}';
		$script .= '},15);';
		$script .= '};';
		$script .= 'setTimeout(function(){' . $id . '_map_load();},600);';
		$script .= '</script>';		
	}
	$res = '<div class="location' . $class . '">' . $addr . $map . $script . '</div>';
	return $res;
}// yaMapHtml



function showRoomDetails($item=array(), $conf=array(), $db=array(), $params=array()) {
	if (!is_array($item) || onrEmpty($item)) { return ''; }
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($db)) { $db = array(); }
	if (!$params && isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$id = 'room';
	if (isset($item['id']) && !onrEmpty($item['id']) && onrIsString($item['id'])) { $id = $item['id']; }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$cellConveniences = 'conveniences';
	$cellLocation = 'location';
	$cellAddress = 'address';
	$cellSpots = 'spots';
	$cellExtra = 'extra';
	$cellPrice = 'price';
	$cellExtra_price = 'extra_price';
	$cellRooms = 'rooms';
	$cellCurrency = 'currency';
	$cellTitle = 'title';
	$cellDescription = 'description';
	$cellIcon = 'icon';
	$cellPosition = 'position';
	$cellShare = 'share';
	$shareAllow = false;
	if (isset($params['config']) && is_array($params['config'])) {
		if (isset($params['config']['cells']) && is_array($params['config']['cells'])) {
			if (isset($params['config']['cells']['conveniences']) && onrIsString($params['config']['cells']['conveniences']) && !onrEmpty($params['config']['cells']['conveniences'])) {
				$cellConveniences = $params['config']['cells']['conveniences'];
			}
			if (isset($params['config']['cells']['location']) && onrIsString($params['config']['cells']['location']) && !onrEmpty($params['config']['cells']['location'])) {
				$cellLocation = $params['config']['cells']['location'];
			}
			if (isset($params['config']['cells']['address']) && onrIsString($params['config']['cells']['address']) && !onrEmpty($params['config']['cells']['address'])) {
				$cellAddress = $params['config']['cells']['address'];
			}
			if (isset($params['config']['cells']['spots']) && onrIsString($params['config']['cells']['spots']) && !onrEmpty($params['config']['cells']['spots'])) {
				$cellSpots = $params['config']['cells']['spots'];
			}
			if (isset($params['config']['cells']['extra']) && onrIsString($params['config']['cells']['extra']) && !onrEmpty($params['config']['cells']['extra'])) {
				$cellExtra = $params['config']['cells']['extra'];
			}
			if (isset($params['config']['cells']['price']) && onrIsString($params['config']['cells']['price']) && !onrEmpty($params['config']['cells']['price'])) {
				$cellPrice = $params['config']['cells']['price'];
			}
			if (isset($params['config']['cells']['extra_price']) && onrIsString($params['config']['cells']['extra_price']) && !onrEmpty($params['config']['cells']['extra_price'])) {
				$cellExtra_price = $params['config']['cells']['extra_price'];
			}
			if (isset($params['config']['cells']['currency']) && onrIsString($params['config']['cells']['currency']) && !onrEmpty($params['config']['cells']['currency'])) {
				$cellCurrency = $params['config']['cells']['currency'];
			}
			if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !onrEmpty($params['config']['cells']['title'])) {
				$cellTitle = $params['config']['cells']['title'];
			}
			if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !onrEmpty($params['config']['cells']['description'])) {
				$cellDescription = $params['config']['cells']['description'];
			}
			if (isset($params['config']['cells']['icon']) && onrIsString($params['config']['cells']['icon']) && !onrEmpty($params['config']['cells']['icon'])) {
				$cellIcon = $params['config']['cells']['icon'];
			}
			if (isset($params['config']['cells']['position']) && onrIsString($params['config']['cells']['position']) && !onrEmpty($params['config']['cells']['position'])) {
				$cellPosition = $params['config']['cells']['position'];
			}
			if (isset($params['config']['cells']['rooms']) && onrIsString($params['config']['cells']['rooms']) && !onrEmpty($params['config']['cells']['rooms'])) {
				$cellRooms = $params['config']['cells']['rooms'];
			}
			if (isset($params['config']['cells']['share']) && onrIsString($params['config']['cells']['share']) && !onrEmpty($params['config']['cells']['share'])) {
				$cellShare = $params['config']['cells']['share'];
			}
		}
	}
	$conveniencesHtml = '';
	$conveniences = array();
	$conveniencesAll = getRoomsConveniences($db, $params);
	if (isset($item[$cellConveniences]) && is_array($item[$cellConveniences])) {
		foreach($item[$cellConveniences] as $i => $conId) {
			if (isset($conveniencesAll[$conId]) && is_array($conveniencesAll[$conId]) && !empty($conveniencesAll[$conId])) {
				$conveniences[] = $conveniencesAll[$conId];
			}
		}
	}
	$conveniencesAll = null; //ag_log($conveniences);
	foreach ($conveniences as $j => $c) {
		$convTitle = '';
		$convDesc = '';
		$convIcon = '<span class="icon"><i class="icon-warning"></i></span>';
		if (isset($c[$cellTitle])) { $convTitle = onrTranslateData($c[$cellTitle], $lang); }
		if (isset($c[$cellDescription])) { $convDesc = onrTranslateData($c[$cellDescription], $lang); }
		if (isset($c[$cellIcon]) && !onrEmpty($c[$cellIcon]) && is_string($c[$cellIcon])) { 
			$c[$cellIcon] = onrAbsoluteUrl($c[$cellIcon], $conf);
			if (onrExt($c[$cellIcon]) == 'svg') {
				$convIcon = onrSvgIcon($c[$cellIcon], $conf);
				if (empty($convIcon)) { $convIcon = '<span class="icon"><i class="icon-warning"></i></span>'; }
			} else {
				if (!onrEmpty($c[$cellIcon])) { $convIcon = '<span class="icon"><i class="' . $c[$cellIcon] . '"></i></span>'; }
			}
		}
		if (empty($convTitle) && !empty($convDesc)) {
			$convTitle = $convDesc;
			$convDesc = '';
		}
		if (!empty($convTitle)) {
			$conveniencesHtml .= '<li>';
			$conveniencesHtml .= $convIcon;
			$conveniencesHtml .= '<span class="text">';
			$conveniencesHtml .= '<span class="title">' . onrDisplayStr($convTitle, $params) . '</span>';
			if (!empty($convDesc)) { $conveniencesHtml .= '<span class="description">' .  onrDisplayStr($convDesc, $params) . '</span>'; }
			$conveniencesHtml .= '</span>';
			$conveniencesHtml .= '</li>';
		}
	}
	if (!empty($conveniencesHtml)) { $conveniencesHtml = '<div class="conveniences"><ul>' . $conveniencesHtml . '</ul></div>'; }
	$res = '';
	/* details table */
	$detailsHtml = '';
	$location = '';
	$address = '';
	$spots = 0;
	$extra = 0;
	$price = 0;
	$extra_price = 0;
	$rooms = 0;
	$currencyID = '';
	$currencyL = '';
	$currencyR = '';
	$details = '';

	if (isset($item[$cellLocation]) && !onrEmpty($item[$cellLocation]) && is_string($item[$cellLocation])) { $location = $item[$cellLocation]; }
	if (isset($item[$cellAddress]) && !onrEmpty($item[$cellAddress])) { $address = onrTranslateData($item[$cellAddress], $lang); }
	
	if (isset($item[$cellSpots]) && (int)$item[$cellSpots] > 0) { $spots = (int)$item[$cellSpots]; }
	if (isset($item[$cellExtra]) && (int)$item[$cellExtra] > 0) { $extra = (int)$item[$cellExtra]; }
	if (isset($item[$cellPrice]) && (float)$item[$cellPrice] > 0) { $price = (float)$item[$cellPrice]; }
	if (isset($item[$cellExtra_price]) && (float)$item[$cellExtra_price] > 0) { $extra_price = (float)$item[$cellExtra_price]; }
	if (isset($item[$cellRooms]) && (int)$item[$cellRooms] > 0) { $rooms = (int)$item[$cellRooms]; }
	//ag_log($params['config']);
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		if (isset($params['config']['settings'][$cellCurrency]) && !onrEmpty($params['config']['settings'][$cellCurrency]) && onrIsString($params['config']['settings'][$cellCurrency])) { 
			$currencyID = $params['config']['settings'][$cellCurrency]; 
		}
		if (isset($params['config']['settings'][$cellShare]) && !onrEmpty($params['config']['settings'][$cellShare])) { 
			$shareAllow = true; 
		}
	}
	//ag_log($currencyID);
	/* currency from conf */
	if (isset($conf['currency']) && is_array($conf['currency'])) { // currency keys manually from getCurrencyFromSettings()
		$curr = ''; //ag_log($conf['currency']);
		if (empty($curr) && isset($conf['currency']['sign']) && is_string($conf['currency']['sign']) && !empty($conf['currency']['sign'])) {
			$curr = '<em>' . $conf['currency']['sign'] . '</em>'; 
		}
		if (empty($curr) && isset($conf['currency']['icon']) && is_string($conf['currency']['icon'])) {
			$curr = $conf['currency']['icon']; 
		}
		if (empty($curr) && isset($conf['currency']['svg']) && is_string($conf['currency']['svg'])) {
			$curr = $conf['currency']['svg']; 
		}
		if (empty($curr) && isset($conf['currency']['img']) && is_string($conf['currency']['img'])) {
			$curr = $conf['currency']['img']; 
		}
		if (empty($curr) && isset($conf['currency']['title']) && is_string($conf['currency']['title'])) {
			$curr = $conf['currency']['title']; 
		}
		if (!empty($curr)) { $curr = '<span class="currency">' . $curr . '</span>'; }
		if (isset($conf['currency']['left']) && !empty($conf['currency']['left'])) {
			$currencyL = $curr;
		}
		if (isset($conf['currency']['right']) && !empty($conf['currency']['right'])) {
			$currencyR = $curr;
		}
	}
	/* currency from bd */
	if (!empty($currencyID) && empty($currencyL) && empty($currencyR)) {
		$currenciesTable = 'currencies';
		$prefix = '';
		if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
		if (isset($params['config']['tables']['currencies']) && onrIsString($params['config']['tables']['currencies']) && !empty($params['config']['tables']['currencies'])) {
			$currenciesTable = $params['config']['tables']['currencies'];
		}
		$active = 'active';
		if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
			$active = $params['config']['cells']['active']; 
		}
		$query = "SELECT * FROM `" . $prefix . $currenciesTable . "` WHERE id='" . $currencyID . "' AND " . $active . "=1";
		$curr = onrGetQueryData($db, $params, $query);
		if (is_array($curr) && !isset($curr['error']) && isset($curr[0]) && is_array($curr[0])) {
			$currTitle = '';
			$currIcon = '';
			$currPos = 0;
			if (isset($curr[0][$cellPosition])) { $currPos = (int)$curr[0][$cellPosition]; }
			if (isset($curr[0][$cellTitle])) { $currTitle = onrTranslateData($curr[0][$cellTitle], $lang); }
			if (isset($curr[0][$cellIcon]) && !onrEmpty($curr[0][$cellIcon]) && is_string($curr[0][$cellIcon])) { 
				$curr[0][$cellIcon] = onrAbsoluteUrl($curr[0][$cellIcon], $conf);
				//ag_log($curr[0][$cellIcon]);
				$imgExt = onrExt($curr[0][$cellIcon]);
				if ($imgExt == 'svg') {
					$currIcon = onrSvgIcon($curr[0][$cellIcon], $conf, false, 'span', 'currency', 16, 16);
				} else {
					$imgs = array('png', 'jpg', 'jpeg', 'bmp', 'webp');
					if (in_array($imgExt, $imgs)) { 
						$imgIcon = '<span class="currency"><img src="' . $curr[0][$cellIcon] . '" alt="' . $currTitle . '" width="16" height="16"></span>'; 
					} else {
						if (strpos($curr[0][$cellIcon], 'icon-') === 0) {
							$currIcon = '<span class="currency"><i class="' . $curr[0][$cellIcon] . '"></i></span>'; 
						} else {
							$currIcon = '<span class="currency"><em>' . $curr[0][$cellIcon] . '</em></span>';
						}
					}
				}
			}
			if (empty($currIcon) && !empty($currTitle)) { $currIcon = '<span class="currency">' . $currTitle . '</span>'; }
			if ($currPos) {
				$currencyL = $currIcon;
			} else {
				$currencyR = $currIcon;
			}
		}
	}
	if ($spots || $extra || $rooms || $price) {
		$details .= '<div class="move-table">';
		$details .= '<table>';

		$details .= '<tr class="nrooms">';
		$details .= '<td class="name"><span>' . onrTranslate("Number of rooms in the room") . ':</span></td><td class="value"><span>' . $rooms . '</span></td>';
		$details .= '</tr>';

		$details .= '<tr class="beds">';
		$details .= '<td class="name"><span>' . onrTranslate("Number of beds") . ':</span></td><td class="value"><span>' . $spots . '</span></td>';
		$details .= '</tr>';

		if ($extra) { // extra ! 
			$details .= '<tr class="extra">';
			$details .= '<td class="name"><span>' . onrTranslate("Extra beds") . ':</span></td><td class="value"><span>' . $extra . '</span></td>';
			$details .= '</tr>';
		}
		if ($extra_price) {
			$details .= '<tr class="price">';
			$details .= '<td class="name"><span>' . onrTranslate("The cost of each additional seat") . ':</span></td><td class="value">' . $currencyL . '<span class="number">' . $extra_price . '</span>' . $currencyR . '</td>';
			$details .= '</tr>';
		}
		
		if ($price) {
			$details .= '<tr class="price">';
			$details .= '<td class="name"><span>' . onrTranslate("Price per night") . ':</span></td><td class="value">' . $currencyL . '<span class="number">' . $price . '</span>' . $currencyR . '</td>';
			$details .= '</tr>';
		}
		
		$details .= '</table>';
		$details .= '</div>';
	}
	
	if (!empty($details)) { $details = '<div class="details text">' . $details . '</div>'; }
	
	$res .= $conveniencesHtml;
	$res .= $details;
	
	if (!empty($res)) {
		$res = '<div class="room-details">' . $res . '</div>';
	}
	
	if (!empty($location) || !empty($address)) {
		$roomTitle = '';
		$roomDesk = '';
		if (isset($item[$cellTitle])) { $roomTitle = onrTranslateData($item[$cellTitle], $lang); }
		if (isset($item[$cellDescription])) { $roomDesk = onrTranslateData($item[$cellDescription], $lang); }
		$res .= yaMapHtml($id, $location, $address, $roomTitle, $roomDesk, false, $params);
	}
	
	if ($shareAllow) { $res .= '<div id="page_share" class="page-share room-share"></div>'; }
	return $res;
}



function statusHtml($data=array(), $conf=array(), $db=array(), $params=array()) {
	$res = array();
	if (!is_array($data) || onrEmpty($data)) { 
		header($_SERVER['SERVER_PROTOCOL']." 404 Not Found");
		$res['message'] = array('text' => onrTranslate('Error'), 'status' => 'error', 'button' => 'home');
		return $res;
	}
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($db)) { $db = array(); }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	$item = null;
	foreach($data as $i => $v) {
		if (is_array($v) && isset($v['list']) && is_array($v['list']) && isset($v['list'][0]) && is_array($v['list'][0]) && !onrEmpty($v['list'][0])) {
			$item = $v['list'][0];
			break;
		}
	}
	if (empty($item)) { 
		if (!isset($data['include_payent_webpart_php'])) { return null; }
	}
	$dateFormat = 'd.m.Y H:i:s';
	$id = '';
	$key = '';
	$name = '';
	$ccode = '';
	if (isset($data[0]) && is_array($data[0]) && isset($data[0]['key'])) { $key = $data[0]['key']; }
	if (isset($data[0]) && is_array($data[0]) && isset($data[0]['name'])) { $name = $data[0]['name']; }
	if (isset($item['id']) && !onrEmpty($item['id']) && onrIsString($item['id'])) { $id = $item['id']; }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	
	$cellName = 'name';
	$cellPhone = 'phone';
	$cellEmail = 'email';
	
	$cellBookingRange = 'booking_range';
	$cellRooms = 'rooms';
	$cellAdults = 'adults';
	$cellChildren = 'children';
	$cellExtra = 'extra';
	$cellRates = 'rates';
	$cellTotal = 'total';
	
	$cellConveniences = 'conveniences';
	$cellLocation = 'location';
	$cellAddress = 'address';
	$cellSpots = 'spots';
	$cellPrice = 'price';
	$cellExtra_price = 'extra_price';
	
	$cellTitle = 'title';
	$cellDescription = 'description';
	
	$roomsTable = 'rooms';
	$ratesTable = 'rates';
	
	$cellActive = 'active';
	$cellCreated = 'created';
	$cellChanged = 'changed';
	
	$cellAllowCanceled = 'allow_cancelled';
	
	$cellStatus = 'status';
	$cellPaid = 'paid';
	
	$cellStatusWebPartsBefore = 'status_webparts_before';
	$cellStatusWebPartsAfter = 'status_webparts_after';
	
	$cellWebPartsBefore = 'webparts_before';
	$cellWebPartsAfter = 'webparts_after';
	
	$cellConfirmCode = 'confirmation_code';
	$cellPaymentDate = 'payment_date';
	//$prefix = '';
	//if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	$settings = array();
	
	if (isset($params['config']) && is_array($params['config'])) {
		if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
			$settings = $params['config']['settings'];
		}
		if (isset($params['config']['tables']) && is_array($params['config']['tables'])) {
			if (isset($params['config']['tables']['rooms']) && onrIsString($params['config']['tables']['rooms']) && !empty($params['config']['tables']['rooms'])) {
				$roomsTable = $params['config']['tables']['rooms'];
			}
			if (isset($params['config']['tables']['rates']) && onrIsString($params['config']['tables']['rates']) && !empty($params['config']['tables']['rates'])) {
				$ratesTable = $params['config']['tables']['rates'];
			}
		}
		if (isset($params['config']['cells']) && is_array($params['config']['cells'])) {
			
			if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !onrEmpty($params['config']['cells']['name'])) {
				$cellName = $params['config']['cells']['name'];
			}
			if (isset($params['config']['cells']['phone']) && onrIsString($params['config']['cells']['phone']) && !onrEmpty($params['config']['cells']['phone'])) {
				$cellPhone = $params['config']['cells']['phone'];
			}
			if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !onrEmpty($params['config']['cells']['email'])) {
				$cellEmail = $params['config']['cells']['email'];
			}
			
			if (isset($params['config']['cells']['booking_range']) && onrIsString($params['config']['cells']['booking_range']) && !onrEmpty($params['config']['cells']['booking_range'])) {
				$cellBookingRange = $params['config']['cells']['booking_range'];
			}
			if (isset($params['config']['cells']['rooms']) && onrIsString($params['config']['cells']['rooms']) && !onrEmpty($params['config']['cells']['rooms'])) {
				$cellRooms = $params['config']['cells']['rooms'];
			}
			if (isset($params['config']['cells']['adults']) && onrIsString($params['config']['cells']['adults']) && !onrEmpty($params['config']['cells']['adults'])) {
				$cellAdults = $params['config']['cells']['adults'];
			}
			if (isset($params['config']['cells']['children']) && onrIsString($params['config']['cells']['children']) && !onrEmpty($params['config']['cells']['children'])) {
				$cellChildren = $params['config']['cells']['children'];
			}
			if (isset($params['config']['cells']['extra']) && onrIsString($params['config']['cells']['extra']) && !onrEmpty($params['config']['cells']['extra'])) {
				$cellExtra = $params['config']['cells']['extra'];
			}
			if (isset($params['config']['cells']['rates']) && onrIsString($params['config']['cells']['rates']) && !onrEmpty($params['config']['cells']['rates'])) {
				$cellRates = $params['config']['cells']['rates'];
			}
			if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !onrEmpty($params['config']['cells']['total'])) {
				$cellTotal = $params['config']['cells']['total'];
			}
			
			if (isset($params['config']['cells']['conveniences']) && onrIsString($params['config']['cells']['conveniences']) && !onrEmpty($params['config']['cells']['conveniences'])) {
				$cellConveniences = $params['config']['cells']['conveniences'];
			}
			if (isset($params['config']['cells']['location']) && onrIsString($params['config']['cells']['location']) && !onrEmpty($params['config']['cells']['location'])) {
				$cellLocation = $params['config']['cells']['location'];
			}
			if (isset($params['config']['cells']['address']) && onrIsString($params['config']['cells']['address']) && !onrEmpty($params['config']['cells']['address'])) {
				$cellAddress = $params['config']['cells']['address'];
			}
			if (isset($params['config']['cells']['spots']) && onrIsString($params['config']['cells']['spots']) && !onrEmpty($params['config']['cells']['spots'])) {
				$cellSpots = $params['config']['cells']['spots'];
			}
			if (isset($params['config']['cells']['price']) && onrIsString($params['config']['cells']['price']) && !onrEmpty($params['config']['cells']['price'])) {
				$cellPrice = $params['config']['cells']['price'];
			}
			if (isset($params['config']['cells']['extra_price']) && onrIsString($params['config']['cells']['extra_price']) && !onrEmpty($params['config']['cells']['extra_price'])) {
				$cellExtra_price = $params['config']['cells']['extra_price'];
			}
		
			if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !onrEmpty($params['config']['cells']['title'])) {
				$cellTitle = $params['config']['cells']['title'];
			}
			if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !onrEmpty($params['config']['cells']['description'])) {
				$cellDescription = $params['config']['cells']['description'];
			}
			
			if (isset($params['config']['cells']['active']) && onrIsString($params['config']['cells']['active']) && !onrEmpty($params['config']['cells']['active'])) {
				$cellActive = $params['config']['cells']['active'];
			}
			if (isset($params['config']['cells']['created']) && onrIsString($params['config']['cells']['created']) && !onrEmpty($params['config']['cells']['created'])) {
				$cellCreated = $params['config']['cells']['created'];
			}
			if (isset($params['config']['cells']['changed']) && onrIsString($params['config']['cells']['changed']) && !onrEmpty($params['config']['cells']['changed'])) {
				$cellChanged = $params['config']['cells']['changed'];
			}
			
			if (isset($params['config']['cells']['allow_cancelled']) && onrIsString($params['config']['cells']['allow_cancelled']) && !onrEmpty($params['config']['cells']['allow_cancelled'])) {
				$cellAllowCanceled = $params['config']['cells']['allow_cancelled'];
			}
			
			if (isset($params['config']['cells']['status']) && onrIsString($params['config']['cells']['status']) && !onrEmpty($params['config']['cells']['status'])) {
				$cellStatus = $params['config']['cells']['status'];
			}
			if (isset($params['config']['cells']['paid']) && onrIsString($params['config']['cells']['paid']) && !onrEmpty($params['config']['cells']['paid'])) {
				$cellPaid = $params['config']['cells']['paid'];
			}
			
			if (isset($params['config']['cells']['webparts_before']) && onrIsString($params['config']['cells']['webparts_before']) && !onrEmpty($params['config']['cells']['webparts_before'])) {
				$cellWebPartsBefore = $params['config']['cells']['webparts_before'];
			}
			if (isset($params['config']['cells']['webparts_after']) && onrIsString($params['config']['cells']['webparts_after']) && !onrEmpty($params['config']['cells']['webparts_after'])) {
				$cellWebPartsAfter = $params['config']['cells']['webparts_after'];
			}
			
			if (isset($params['config']['cells']['status_webparts_before']) && onrIsString($params['config']['cells']['status_webparts_before']) && !onrEmpty($params['config']['cells']['status_webparts_before'])) {
				$cellStatusWebPartsBefore = $params['config']['cells']['status_webparts_before'];
			}
			if (isset($params['config']['cells']['status_webparts_after']) && onrIsString($params['config']['cells']['status_webparts_after']) && !onrEmpty($params['config']['cells']['status_webparts_after'])) {
				$cellStatusWebPartsAfter = $params['config']['cells']['status_webparts_after'];
			}
			
			if (isset($params['config']['cells']['confirmation_code']) && onrIsString($params['config']['cells']['confirmation_code']) && !onrEmpty($params['config']['cells']['confirmation_code'])) {
				$cellConfirmCode = $params['config']['cells']['confirmation_code'];
			}

			if (isset($params['config']['cells']['payment_date']) && onrIsString($params['config']['cells']['payment_date']) && !onrEmpty($params['config']['cells']['payment_date'])) {
				$cellPaymentDate = $params['config']['cells']['payment_date'];
			}
		}
	}
	
	$webparts = array();
	if (isset($settings[$cellStatusWebPartsBefore]) && !empty($settings[$cellStatusWebPartsBefore])) {
		$webparts[$cellWebPartsBefore] = $settings[$cellStatusWebPartsBefore];
	}
	if (isset($settings[$cellStatusWebPartsAfter]) && !empty($settings[$cellStatusWebPartsAfter])) {
		$webparts[$cellWebPartsAfter] = $settings[$cellStatusWebPartsAfter];
	}
	
	if (isset($data['include_payent_webpart_php']) && !empty($webparts)) {
		$res['webparts'] = itemWebParts($webparts, $conf, $db, true);
		return $res;
	}
	
	$currencyL = '';
	$currencyR = '';
	$currencyCode = '';
	if (isset($conf['currency']) && is_array($conf['currency'])) { // currency keys manually from getCurrencyFromSettings()
		$curr = ''; //ag_log($conf['currency']);
		if (empty($curr) && isset($conf['currency']['sign']) && is_string($conf['currency']['sign']) && !empty($conf['currency']['sign'])) {
			$curr = '<em>' . $conf['currency']['sign'] . '</em>'; 
		}
		if (empty($curr) && isset($conf['currency']['icon']) && is_string($conf['currency']['icon'])) {
			$curr = $conf['currency']['icon']; 
		}
		if (empty($curr) && isset($conf['currency']['svg']) && is_string($conf['currency']['svg'])) {
			$curr = $conf['currency']['svg']; 
		}
		if (empty($curr) && isset($conf['currency']['img']) && is_string($conf['currency']['img'])) {
			$curr = $conf['currency']['img']; 
		}
		if (empty($curr) && isset($conf['currency']['title']) && is_string($conf['currency']['title'])) {
			$curr = $conf['currency']['title']; 
		}
		if (!empty($curr)) { $curr = '<span class="currency">' . $curr . '</span>'; }
		if (isset($conf['currency']['left']) && !empty($conf['currency']['left'])) {
			$currencyL = $curr;
		}
		if (isset($conf['currency']['right']) && !empty($conf['currency']['right'])) {
			$currencyR = $curr;
		}
		if (isset($conf['currency']['code']) && !empty($conf['currency']['code']) && is_string($conf['currency']['code'])) {
			$currencyCode = $conf['currency']['code'];
		}
	}
	$res = array();
	$res['item'] = $item;
	$res['noindex'] = true;
	$res['html'] = '';
	//confirm or payment
	// if book now
	if (isset($_SESSION['bk_result']) && !onrEmpty($_SESSION['bk_result']) && is_array($_SESSION['bk_result'])) {
		$res['title'] = onrTranslate('Your reservation has been successfully added');
		$res['description'] = onrTranslate('Registration is completed');
		//$res['meta-title'] = $res['title'];
		//$res['meta-description'] = $res['description'];
	}
	/* order data */
	$clientName = '';
	$clientPhone = '';
	$clientEmail = '';
	
	$booking_range = '';
	$rooms = null;
	$adults = array();
	$children = array();
	$extra = array();
	$rates = array();
	$total = 0;
	
	$active = 0;
	$created = 0;
	$allow_cancelled = false;
	
	$amount = 0;
	$changed = 0;
	
	if (isset($settings[$cellAllowCanceled]) && !empty($settings[$cellAllowCanceled])) {
		$allow_cancelled = true;
	}
	
	$id = '';
	$status = 0;
	$prepayment = 0;
	$purpose = '';
	$payment_date = 0;
	if (isset($item['id']) && !onrEmpty($item['id']) && onrIsString($item['id'])) { $id = $item['id']; }
	if (isset($item[$cellName]) && !onrEmpty($item[$cellName]) && onrIsString($item[$cellName])) { $clientName = $item[$cellName]; }
	if (isset($item[$cellPhone]) && !onrEmpty($item[$cellPhone]) && onrIsString($item[$cellPhone])) { $clientPhone = $item[$cellPhone]; }
	if (isset($item[$cellEmail]) && !onrEmpty($item[$cellEmail]) && onrIsString($item[$cellEmail])) { $clientEmail = $item[$cellEmail]; }
	
	if (isset($item[$cellBookingRange]) && !onrEmpty($item[$cellBookingRange]) && onrIsString($item[$cellBookingRange])) { $booking_range = $item[$cellBookingRange]; }
	if (isset($item[$cellRooms]) && !onrEmpty($item[$cellRooms]) && is_array($item[$cellRooms])) { $rooms = $item[$cellRooms]; }
	if (isset($item[$cellAdults]) && !onrEmpty($item[$cellAdults]) && is_array($item[$cellAdults])) { $adults = $item[$cellAdults]; }
	if (isset($item[$cellChildren]) && is_array($item[$cellChildren])) { $children = $item[$cellChildren]; }
	if (isset($item[$cellExtra]) && is_array($item[$cellExtra])) { $extra = $item[$cellExtra]; }
	if (isset($item[$cellRates]) && is_array($item[$cellRates])) { $rates = $item[$cellRates]; }
	if (isset($item[$cellTotal]) && (float)$item[$cellTotal]) { $total = (float)$item[$cellTotal]; }
	
	if (isset($item[$cellActive]) && (int)$item[$cellActive]) { $active = (int)$item[$cellActive]; }
	if (isset($item[$cellCreated]) && (int)$item[$cellCreated]) { $created = (int)$item[$cellCreated]; }
	if (isset($item[$cellChanged]) && (int)$item[$cellChanged]) { $changed = (int)$item[$cellChanged]; }
	
	if (isset($item[$cellConfirmCode]) && !onrEmpty($item[$cellConfirmCode]) && onrIsString($item[$cellConfirmCode])) { $ccode = $item[$cellConfirmCode]; }

	if (isset($item[$cellPaymentDate]) && (int)$item[$cellPaymentDate]) { $payment_date = (int)$item[$cellPaymentDate]; }
	
	$bdRates = array();
	$bdRooms = onrGetItem($rooms, $roomsTable, 'id', $db, $params);
	if (!onrEmpty($rates)) { $bdRates = onrGetItem($rates, $ratesTable, 'id', $db, $params); }
	if (!is_array($bdRates)) { $bdRates = array(); }
	
	if (empty($rooms) || empty($bdRooms) || !is_array($bdRooms)) {
		header($_SERVER['SERVER_PROTOCOL']." 404 Not Found");
		$res['title'] = onrTranslate('Failure');
		$res['description'] = onrTranslate('An unexpected error has occurred');
		$res['message'] = array('text' => onrTranslate('No data') . '...', 'status' => 'error', 'button' => 'home');
		return $res;
	}
	if (isset($bdRooms['error'])) {
		header($_SERVER['SERVER_PROTOCOL']." 404 Not Found");
		$res['title'] = onrTranslate('Error');
		$res['description'] = onrTranslate('An unexpected error has occurred');
		$res['message'] = array('text' => $bdRooms['error'], 'status' => 'error', 'button' => 'home');
		return $res;
	}
	//ag_log($bdRooms);
	$findRooms = array();
	foreach ($bdRooms as $n => $itm) {
		if (isset($itm['id']) && onrIsString($itm['id'])) {
			$findRooms[$itm['id']] = $itm;
		}
	}
	$findRates = array();
	if (!empty($bdRates)) {
		foreach ($bdRates as $j => $rate) {
			if (isset($rate['id']) && onrIsString($rate['id'])) {
				$findRates[$rate['id']] = $rate;
			}
		}
	}
	$thisURL = onrUrl();
	$orderURL = $thisURL['url'];
	$roomsPageKey = '';
	$roomPageKey = $roomsTable;
	if (isset($conf['pages']) && is_array($conf['pages'])) {
		foreach($conf['pages'] as $pk => $pcf) {
			if (isset($pcf['list']) && !empty($pcf['list']) && $pcf['list'] == $roomsTable) {
				$roomsPageKey = $pk;
			}
			if (isset($pcf['table']) && !empty($pcf['table']) && $pcf['table'] == $roomsTable) {
				$roomPageKey = $pk;
			}
		}
	}
	//ag_log($roomPageKey);
	if (!empty($roomsPageKey)) {
		$roomsPageKey = '?' . $roomsPageKey . '=0&' . $roomPageKey . '=';
	} else {
		$roomsPageKey = '?' . $roomPageKey . '=';
	}
	$roomsList = '';
	$c = 0;
	foreach($rooms as $i => $rid) {
		if (isset($findRooms[$rid]) && is_array($findRooms[$rid]) && !onrEmpty($findRooms[$rid])) {
			$c++;
			$roomTitle = '';
			$roomDescription = '';
			$roomUrl = $roomsPageKey . $rid;
			if (isset($findRooms[$rid][$cellTitle])) { $roomTitle = onrTranslateData($findRooms[$rid][$cellTitle], $lang); }
			if (isset($findRooms[$rid][$cellDescription])) { $roomDescription = onrTranslateData($findRooms[$rid][$cellDescription], $lang); }
			if (!onrEmpty($roomDescription)) { $roomDescription = onrDisplayStr($roomDescription, $params); }
			if (onrEmpty($roomTitle) && !onrEmpty($roomDescription)) {
				$roomTitle = $roomDescription;
				$roomDescription = '';
			}
			if (!onrEmpty($roomTitle)) {
				if (empty($purpose)) {
					$purpose .= $roomTitle;
				} else {
					$purpose .= '; ' . $roomTitle;
				}
				$ratesList = '';
				if (!empty($rates) && isset($rates[$i]) && onrIsString($rates[$i]) && !empty($rates[$i])) {
					if (isset($findRates[$rates[$i]]) && is_array($findRates[$rates[$i]])) {
						$rateTitle = '';
						$rateDescr = '';
						$ratePrice = 0;/* !!! */
						if (isset($findRates[$rates[$i]][$cellTitle])) { $rateTitle = onrTranslateData($findRates[$rates[$i]][$cellTitle], $lang); }
						if (isset($findRates[$rates[$i]][$cellDescription])) { $rateDescr = onrTranslateData($findRates[$rates[$i]][$cellDescription], $lang); }
						if (!onrEmpty($rateDescr)) { $rateDescr = onrDisplayStr($rateDescr, $params); }
						if (onrEmpty($rateTitle) && !onrEmpty($rateDescr)) {
							$rateTitle = $rateDescr;
							$rateDescr = '';
						}
						if (!empty($rateTitle)) {
							$ratesList = '<div class="rates">';
							$ratesList .= '<p class="title">' . $rateTitle . '</p>';
							if (!empty($rateDescr)) { $ratesList .= '<p class="description">' . $rateDescr . '</p>'; }
							$ratesList .= '</div>';
						}
					}
				}
				$roomsList .= '<div class="row">';
				$roomsList .= '<div class="cell num">' . $c . '.</div>';
				$roomsList .= '<div class="cell room"><a href="' . $roomUrl . '" target="_blank" rel="noopener">' . $roomTitle . '</a>' . $ratesList . '</div>';
				$childrenList = '';
				$extraList = '';
				if (!isset($adults[$i])) { $adults[$i] = '---'; }
				if (!isset($extra[$i])) { $extra[$i] = '---'; }
				if (!isset($children[$i]) || isset($children[$i]) && !is_array($children[$i])) { $children[$i] = array(); }
				if (!empty($children[$i])) {
					foreach($children[$i] as $j => $age) {
						if ($age != '---') {
							if ($lang == 'ru') { 
								$ageTxt = onrYearsAge($age);
							} else {
								$ageTxt = onrTranslate('age years');
							}
							$childrenList .= '<p class="count"><span class="num">' . ($j + 1) . '.&#160;</span><span class="age"><span class="bold">' . (int)$age . '</span>&#160;' . $ageTxt . '</span></p>';
						}
					}
				}
				if ((int)$extra[$i] > 0) {
					$extraList = '<span class="bold">' . (int)$extra[$i] . '</span>';
				}
				if (empty($childrenList)) { $childrenList = '<span class="empty">---</span>'; }
				if (empty($extraList)) { $extraList = '<span class="empty">---</span>'; }
				$roomsList .= '<div class="cell adults"><span class="bold">' . (int)$adults[$i] . '</span></div>';
				$roomsList .= '<div class="cell children">' . $childrenList . '</div>';
				$roomsList .= '<div class="cell extra">' . $extraList . '</div>';
				
				$roomsList .= '</div>';
			}
		}
	}
	$actual = false;
	if (!empty($roomsList) && !empty($booking_range)) {
		$today = date('Y-m-d') . ' 00:00:00';
		$booking_range_arr = onrToArray($booking_range, ' - '); 
		if (isset($booking_range_arr[0]) && !empty($booking_range_arr[0])) {
			if (strtotime($booking_range_arr[0] . ' 23:59:59') >= strtotime($today)) {
				$actual = true;
			}
		}
		
		/* Status */
		$paid = false;
		$display_status = '<div class="cell value"><span id="order_status_display" class="gray">' . onrTranslate('Added') . '</span></div>';
		if (isset($item[$cellStatus]) && !empty($item[$cellStatus])) {
			$status = (int)$item[$cellStatus];
			if ($status == 1) {
				$display_status = '<div class="cell value"><span id="order_status_display" class="green">' . onrTranslate('Confirmed') . '</span></div>';
			}
			if ($status == 2) {
				if (isset($item[$cellPaid])) {
					$prepayment = (float)$item[$cellPaid];
				}
				$display_prepayment = '';
				if (!empty($prepayment)) {
					$p_percent = 100 / ($total / $prepayment);
					$p_percent = round($p_percent, 1);
					$display_prepayment = '&#160;<span class="prepayment amount">' . $currencyL . '<span class="number">' . $prepayment . '</span>' . $currencyR . '</span>' . '&#160;<span class="percent">(' . $p_percent . '%)</span>';
				}
				$display_status = '<div class="cell value"><span id="order_status_display" class="blue">' . onrTranslate('Prepayment has been made') . $display_prepayment . '</span></div>';
			}
			if ($status == 3) {
				$paid = true;
				$display_status = '<div class="cell value"><span id="order_status_display" class="green">' . onrTranslate('Paid') . '</span></div>';
			}
		}
		if (empty($active)) {
			$display_status = '<div class="cell value"><span id="order_status_display" class="red">' . onrTranslate('Cancelled') . '</span></div>';
			$status = false;
		}
		
			$pageTop = '<div class="row status"><div class="cell name"><span>' . onrTranslate('Order status') . ':</span>';
		if ($active) {
			$pageTop .= '<a href="' . $orderURL . '" class="refresh-btn"><i class="icon-spin3"></i><span>' . onrTranslate('Refresh') . '</span></a>';
		}
		$pageTop .= '</div>' . $display_status . '</div>';
		
		$pageTop .= '<div class="row dates"><div class="cell name">' . onrTranslate('Dates') . ':</div><div class="cell value">' . $booking_range . '</div></div>';
		
		//' . onrTranslate('Number of guests') . ':
		$roomsDisplayTable = '<div class="row">';
		$roomsDisplayTable .= '<div class="cell th num">№</div>';
		$roomsDisplayTable .= '<div class="cell th room">' . onrTranslate('Room') . ':</div>';
		$roomsDisplayTable .= '<div class="cell th adults">' . onrTranslate('Adults') . ':</div>';
		$roomsDisplayTable .= '<div class="cell th children">' . onrTranslate('Children') . ':</div>';
		$roomsDisplayTable .= '<div class="cell th extra">' . onrTranslate('Extra beds') . ':</div>';
		$roomsDisplayTable .= '</div>';
		
		$pageTop .= '<div class="row rooms"><div class="cell name">' . onrTranslate('Rooms') . ' - ' . onrTranslate('Number of guests') . ':</div><div class="cell value"><div class="rooms-list">' . $roomsDisplayTable . $roomsList . '</div></div></div>';
		
		if (!empty($created)) {
			$pageTop .= '<div class="row created"><div class="cell name">' . onrTranslate('Created') . ':</div><div class="cell value">' . date($dateFormat, $created) . '</div></div>'; 
		}
		if (!empty($payment_date) && $status > 1) {
			$pageTop .= '<div class="row payment-date"><div class="cell name">' . onrTranslate('Date and time of payment') . ':</div><div class="cell value">' . date($dateFormat, $payment_date) . '</div></div>';
		}
		if (!empty($clientName)) {
			$pageTop .= '<div class="row client"><div class="cell name">' . onrTranslate('Contact person') . ':</div><div class="cell value">' . $clientName . '</div></div>'; 
		}
		
		if (!empty($total) && empty($paid)) {
			$amount = $total - $prepayment;
			$pageTop .= '<div class="row total"><div class="cell name">' . onrTranslate('To be paid') . ':</div><div class="cell value"><span class="total amount">' . $currencyL . '<span class="number">' . $amount . '</span>' . $currencyR . '</span></div></div>'; 
		}
		
		$roomsList = '<div class="order-table-outer"><div class="move-table"><div id="order_table" class="table order-status">' . $pageTop . '</div></div></div>';
		
		if (!empty($active) && !empty($allow_cancelled) && !empty($actual) && empty($prepayment) && empty($paid)) {
			$roomsList .= '<div class="order-action-form">';
			$roomsList .= '<div class="order-action-form-inner">';
			
			$roomsList .= '<form id="cancel_reservation" method="post" class="form cancel-order" data-id="' . $id . '">';
			$roomsList .= '<input type="hidden" name="cancel" value="' . $id . '">';
			$roomsList .= '<button class="button submit red small" title="' . onrTranslate('Cancel reservation') . '"><i class="icon-error"></i><span>' . onrTranslate('Cancel reservation') . '</span></button>';
			$roomsList .= '</form>';
			
			if (!empty($clientEmail) && empty($status)) {
				$roomsList .= '<form id="confirm_reservation" method="post" class="form confirm-order" data-id="' . $id . '">';
				$roomsList .= '<input type="hidden" name="confirm" value="' . $id . '">';
				$roomsList .= '<label aria-label="code"><input type="text" name="code" value="" autocomplete="off" placeholder="' . onrTranslate('Confirmation code') . '"></label>';
				$roomsList .= '<button class="button submit blue small" title="' . onrTranslate('Confirm the order') . '"><i class="icon-success"></i><span>' . onrTranslate('Confirm the order') . '</span></button>';
				$roomsList .= '</form>';
			}
			
			$roomsList .= '</div>';
			$roomsList .= '<div class="clear"></div>';
			$roomsList .= '</div>';
		}
		$roomsList = '<div class="lists order text">' . $roomsList . '</div>';
	} else {
		header($_SERVER['SERVER_PROTOCOL']." 404 Not Found");
		$res['title'] = onrTranslate('Failure');
		$res['description'] = onrTranslate('An unexpected error has occurred');
		$res['message'] = array('text' => onrTranslate('No data') . '...', 'status' => 'warning', 'button' => 'home');
		return $res;
	}
	/*$pageHtml*/
	$res['status'] = true;
	$res['order'] = array();
	$res['order']['total'] = $total;
	$res['order']['prepayment'] = $prepayment;
	$res['order']['amount'] = $amount;
	$res['order']['email'] = $clientEmail;
	$res['order']['phone'] = $clientPhone;
	$res['order']['name'] = $clientName;
	$res['order']['id'] = $id;
	$res['order']['paid'] = $paid;
	$res['order']['status'] = $status;
	$res['order']['active'] = $active;
	$res['order']['purpose'] = $purpose;
	$res['order']['dates'] = $booking_range;
	$res['order']['actual'] = $actual;
	$res['order'][$cellConfirmCode] = $ccode;
	$res['order']['currency'] = $currencyCode;
	$res['order']['currency_left'] = $currencyL;
	$res['order']['currency_right'] = $currencyR;
	$res['order']['changed'] = $changed;
	$res['order']['url'] = $orderURL;
	$res['html'] = $roomsList;
	$res['webparts'] = itemWebParts($webparts, $conf, $db);
	//$res['html'] .= onrPrint($item); /* test */
	//$res['html'] .= onrPrint($_SESSION);
	//$res['html'] .= onrPrint($data); /* test */
	//$res['html'] .= onrPrint($conf); /* test */
	return $res;
}



function itemHtml($data=array(), $conf=array(), $db=array(), $params=array()) {
	if (!is_array($data) || onrEmpty($data)) { return null; }
	if (!is_array($conf)) { $conf = array(); }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	$item = null;
	foreach($data as $i => $v) {
		if (is_array($v) && isset($v['list']) && is_array($v['list']) && isset($v['list'][0]) && is_array($v['list'][0]) && !onrEmpty($v['list'][0])) {
			$item = $v['list'][0];
			break;
		}
	}
	if (empty($item)) { return null; }
	$key = '';
	$name = '';
	if (isset($data[0]) && is_array($data[0]) && isset($data[0]['key'])) { $key = $data[0]['key']; }
	if (isset($data[0]) && is_array($data[0]) && isset($data[0]['name'])) { $name = $data[0]['name']; }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$res = array();
	$res['title'] = '';
	$res['description'] = '';
	$res['meta-title'] = '';
	$res['meta-description'] = '';
	$res['css'] = '';
	$res['js'] = '';
	$res['style'] = '';
	$res['script'] = '';
	$res['html'] = '';
	$res['webparts'] = '';
	$res['noindex'] = false;
	$title = '';
	$description = '';
	$metaTitle = '';
	$metaDescription = '';
	$photos = '';
	$content = '';
	$cellTitle = 'title';
	$cellDescription = 'description';
	$cellMetaTitle = 'meta-title';
	$cellMetaDescription = 'meta-description';
	$cellPhotos = 'photo';
	$cellContent = 'content';
	$cellIcon = 'icon';
	$cellNoindex = 'noindex';
	if (isset($params['config']) && is_array($params['config'])) {
		if (isset($params['config']['cells']) && is_array($params['config']['cells'])) {
			if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !onrEmpty($params['config']['cells']['title'])) {
				$cellTitle = $params['config']['cells']['title'];
			}
			if (isset($params['config']['cells']['meta-title']) && onrIsString($params['config']['cells']['meta-title']) && !onrEmpty($params['config']['cells']['meta-title'])) {
				$cellMetaTitle = $params['config']['cells']['meta-title'];
			}
			if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !onrEmpty($params['config']['cells']['description'])) {
				$cellDescription = $params['config']['cells']['description'];
			}
			if (isset($params['config']['cells']['meta-description']) && onrIsString($params['config']['cells']['meta-description']) && !onrEmpty($params['config']['cells']['meta-description'])) {
				$cellMetaDescription = $params['config']['cells']['meta-description'];
			}
			if (isset($params['config']['cells']['photo']) && onrIsString($params['config']['cells']['photo']) && !onrEmpty($params['config']['cells']['photo'])) {
				$cellPhotos = $params['config']['cells']['photo'];
			}
			if (isset($params['config']['cells']['content']) && onrIsString($params['config']['cells']['content']) && !onrEmpty($params['config']['cells']['content'])) {
				$cellContent = $params['config']['cells']['content'];
			}
			if (isset($params['config']['cells']['icon']) && onrIsString($params['config']['cells']['icon']) && !onrEmpty($params['config']['cells']['icon'])) {
				$cellIcon = $params['config']['cells']['icon'];
			}
			if (isset($params['config']['cells']['noindex']) && onrIsString($params['config']['cells']['noindex']) && !onrEmpty($params['config']['cells']['noindex'])) {
				$cellNoindex = $params['config']['cells']['noindex'];
			}
		}
	}
	if (isset($item[$cellTitle])) { $title = onrTranslateData($item[$cellTitle], $lang); }
	if (isset($item[$cellDescription])) { $description = onrTranslateData($item[$cellDescription], $lang); }
	if (empty($title) && !empty($description)) { $title = $description; $description = ''; }
	if (isset($item[$cellMetaTitle])) { $metaTitle = onrTranslateData($item[$cellMetaTitle], $lang); }
	if (isset($item[$cellMetaDescription])) { $metaDescription = onrTranslateData($item[$cellMetaDescription], $lang); }
	if (empty($metaTitle)) { $metaTitle = $title; }
	if (empty($metaDescription)) { $metaDescription = $description; }
	$res['title'] = onrDisplayStr($title, $params);
	$res['description'] = onrDisplayStr($description, $params);
	$res['meta-title'] = onrDisplayStr($metaTitle, $params);
	$res['meta-description'] = onrDisplayStr($metaDescription, $params);
	$photos = getItemPhotos($item, $conf, $params, $cellPhotos);
	if (isset($item[$cellNoindex]) && !empty($item[$cellNoindex])) { $res['noindex'] = true; }
	/* room */
	$roomBookingForm = '';
	$roomDetails = '';
	if ($key == 'room') {
		$roomBookingForm = getRoomBookingForm($item, $conf, true);
		$roomDetails = showRoomDetails($item, $conf, $db, $params);
		$res['booking'] = true;
	}
	/* html */
	$res['webparts'] = itemWebParts($item, $conf, $db);
	$res['image'] = '';
	$photoHtml = '';
	$pageHtml = '';
	$content = '';
	$text = '';
	if (isset($item[$cellContent]) && !onrEmpty($item[$cellContent])) {
		$content = onrTranslateData($item[$cellContent], $lang);
		$content = onrDisplayContent($content, $params);
	}
	if (!empty($photos)) {
		$photoHtml = itemPhotosHtml($photos, $conf);
		$res['image'] = $photoHtml['image'];
		$photoHtml = $photoHtml['html'];
	}
	if (!empty($content) || !empty($photoHtml)) {
		$noTextClass = '';
		$noPhotosClass = '';
		if (empty($photoHtml)) { $noPhotosClass = ' nophotos'; }
		if (!empty($content)) {
			$textLength = strip_tags($content);
			$textLength = mb_strlen($textLength, "UTF-8");
			if (strpos($content, '<img src="') !== false || $textLength > 750) { $noTextClass = ' image-text'; }
			$text = '<div class="text">' . $content . '</div>'; 
		} else {
			$noTextClass = ' notext';
		}
		$pageHtml = '<div class="full-content' . $noPhotosClass . $noTextClass . '"><div class="full-content-inner">' . $photoHtml . ''. $text .'<div class="clear"></div></div></div>';
	}
	$pageHtml = $pageHtml . $roomDetails . $roomBookingForm; // room page
	$res['html'] = $pageHtml;
	$res['item'] = $item;
	//$res['html'] .= onrPrint($res['webparts']);
	//$res['html'] .= onrPrint($item); /* test */
	//$res['html'] .= onrPrint($data); /* test */
	//$res['html'] .= onrPrint($conf); /* test */
	return $res;
}



function pageHtml($data=array(), $conf=array(), $db=array()) {
	$res = array();
	if (!is_array($conf)) { $conf = array(); }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	$cellTitle = 'title';
	$cellDescription = 'description';
	$cellMetaTitle = 'meta-title';
	$cellMetaDescription = 'meta-description';
	$cellThumbs = 'thumbs';
	if (isset($params['config']) && is_array($params['config'])) {
		if (isset($params['config']['cells']) && is_array($params['config']['cells'])) {
			if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !onrEmpty($params['config']['cells']['title'])) {
				$cellTitle = $params['config']['cells']['title'];
			}
			if (isset($params['config']['cells']['meta-title']) && onrIsString($params['config']['cells']['meta-title']) && !onrEmpty($params['config']['cells']['meta-title'])) {
				$cellMetaTitle = $params['config']['cells']['meta-title'];
			}
			if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !onrEmpty($params['config']['cells']['description'])) {
				$cellDescription = $params['config']['cells']['description'];
			}
			if (isset($params['config']['cells']['meta-description']) && onrIsString($params['config']['cells']['meta-description']) && !onrEmpty($params['config']['cells']['meta-description'])) {
				$cellMetaDescription = $params['config']['cells']['meta-description'];
			}
			if (isset($params['config']['cells']['thumbs']) && onrIsString($params['config']['cells']['thumbs']) && !onrEmpty($params['config']['cells']['thumbs'])) {
				$cellThumbs = $params['config']['cells']['thumbs'];
			}
		}
	}
	$res['title'] = '';
	$res['description'] = '';
	$res['meta-title'] = '';
	$res['meta-description'] = '';
	$res['css'] = '';
	$res['js'] = '';
	$res['style'] = '';
	$res['script'] = '';
	$res['html'] = '';
	$res['data'] = array();
	$res['item'] = array();
	$res['noindex'] = false;
	$res['image'] = '';
	
	$status = false;
	if (is_array($data) && isset($data['status']) && !empty($data['status'])) { $status = true; }
	
	/* payment wait in all pages */
	if (!$status) {
		$thisOrder = new onrOrder();
		$_order = $thisOrder->connect($db, $params, $conf);
		$payment_wait = statusHtml(array('include_payent_webpart_php' => 1), $conf, $db, $params);
		if (isset($payment_wait['webparts']) && is_array($payment_wait['webparts'])) {
			if (isset($payment_wait['webparts']['before']) && is_array($payment_wait['webparts']['before']) && isset($payment_wait['webparts']['before']['php']) && !empty($payment_wait['webparts']['before']['php']) && is_array($payment_wait['webparts']['before']['php'])) {
				foreach($payment_wait['webparts']['before']['php'] as $wpbi => $phpbp) {
					if (!empty($phpbp)) { include_once($phpbp); }
				}
			}
			if (isset($payment_wait['webparts']['after']) && is_array($payment_wait['webparts']['after']) && isset($payment_wait['webparts']['after']['php']) && !empty($payment_wait['webparts']['after']['php']) && is_array($payment_wait['webparts']['after']['php'])) {
				foreach($payment_wait['webparts']['after']['php'] as $wpai => $phpap) {
					if (!empty($phpap)) { include_once($phpap); }
				}
			}
		}
	}
	
	if (!is_array($data) || onrEmpty($data)) {
		//ag_log(1);
		$res['404'] = true;
		return $res; 
	}
	$res['data'] = $data;
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$pageData = array();
	$pageConf = array();
	$pageOpts = array();
	$pageCont = array();
	if (isset($data['data']) && is_array($data['data']) && !onrEmpty($data['data'])) { $pageData = $data['data']; }
	if (isset($data['conf']) && is_array($data['conf']) && !onrEmpty($data['conf'])) { $pageConf = $data['conf']; }
	if (isset($data['page']) && is_array($data['page']) && !onrEmpty($data['page'])) { $pageOpts = $data['page']; }
	if (isset($pageOpts['data']) && is_array($pageOpts['data']) && !onrEmpty($pageOpts['data'])) { $pageCont = $pageOpts['data']; }
	
	$part = 0;
	$limit = 0;
	$key = false;
	$list = array();
	$total = 0;
	$title = onrTranslate('Error 404');
	$description = onrTranslate('Page not found or moved');
	$metaTitle = '';
	$metaDescription = '';
	$sear = false;
	if (isset($pageOpts['key']) && onrIsString($pageOpts['key']) && !onrEmpty($pageOpts['key'])) { $key = $pageOpts['key']; }
	if (isset($pageOpts['part']) && (int)$pageOpts['part']) { $part = (int)$pageOpts['part']; }
	if (isset($pageOpts['limit']) && (int)$pageOpts['limit']) { $limit = (int)$pageOpts['limit']; }
	if (isset($pageOpts['title']) && !onrEmpty($pageOpts['title'])) { $title = onrTranslateData($pageOpts['title'], $lang); }
	if (isset($pageOpts['description']) && !onrEmpty($pageOpts['description'])) { $description = onrTranslateData($pageOpts['description'], $lang); }
	if (isset($pageOpts['meta-title']) && !onrEmpty($pageOpts['meta-title'])) { $metaTitle = onrTranslateData($pageOpts['meta-title'], $lang); }
	if (isset($pageOpts['meta-description']) && !onrEmpty($pageOpts['meta-description'])) { $metaDescription = onrTranslateData($pageOpts['meta-description'], $lang); }
	if (isset($pageOpts['search'])) { $sear = $pageOpts['search']; }
	if (isset($pageCont[$cellTitle]) && !onrEmpty($pageCont[$cellTitle])) {
		$title = onrTranslateData($pageCont[$cellTitle], $lang);
	}
	if (isset($pageCont[$cellMetaTitle]) && !onrEmpty($pageCont[$cellMetaTitle])) {
		$metaTitle = onrTranslateData($pageCont[$cellMetaTitle], $lang);
		if (!empty($metaTitle)) {
			if ($title == onrTranslate('Error 404') || empty($title)) { $title = $metaTitle; }
		}
	}
	if (isset($pageCont[$cellDescription]) && !onrEmpty($pageCont[$cellDescription])) {
		$description = onrTranslateData($pageCont[$cellDescription], $lang);
	}
	if ($title != onrTranslate('Error 404') && $description == onrTranslate('Page not found or moved')) { $description = ''; }
	if (isset($pageCont[$cellMetaDescription]) && !onrEmpty($pageCont[$cellMetaDescription])) {
		$metaDescription = onrTranslateData($pageCont[$cellMetaDescription], $lang);
		if (!empty($metaDescription)) {
			if (empty($description)) { $description = $metaDescription; }
		}
	}
	if (!empty($description) && $description != onrTranslate('Page not found or moved') && $title == onrTranslate('Error 404')) { $title = $description; $description = ''; }
	if ($key == 'search') {
		$searchQuery = '';
		if (isset($_GET[$key]) && onrIsString($_GET[$key]) && !onrEmpty($_GET[$key])) {
			$searchQuery = (string)$_GET[$key];
			$searchQuery = onrHtmlData($searchQuery); /* !!!! */
		}
		$title = onrTranslate('Search results');
		$description = onrTranslate('On request'). ': ' . $searchQuery . '';
		
	}
	$res['title'] = onrDisplayStr($title, $params);
	$res['description'] = onrDisplayStr($description, $params);
	$res['meta-title'] = $res['title'];
	$res['meta-description'] = $res['description'];
	if (!onrEmpty($metaTitle)) { $res['meta-title'] = onrDisplayStr($metaTitle, $params); }
	if (!onrEmpty($metaDescription)) { $res['meta-description'] = onrDisplayStr($metaDescription, $params); }
	if (isset($pageOpts['css']) && !empty($pageOpts['css']) && is_string($pageOpts['css'])) { $res['css'] .= $pageOpts['css']; }
	if (isset($pageOpts['js']) && !empty($pageOpts['js']) && is_string($pageOpts['js'])) { $res['js'] .= $pageOpts['js']; }
	if (isset($pageOpts['style']) && !empty($pageOpts['style']) && is_string($pageOpts['style'])) { $res['style'] .= $pageOpts['style']; }
	if (isset($pageOpts['script']) && !empty($pageOpts['script']) && is_string($pageOpts['script'])) { $res['script'] .= $pageOpts['script']; }
	$c = 0;
	$blocks = array();
	$opts = array();
	$totals = array();
	$error = array();
	$listKey = '';
	$listTitle = '';
	$listThumbs = false;
	if (isset($pageCont[$cellThumbs]) && !empty($pageCont[$cellThumbs])) { $listThumbs = true; }
	foreach($data['data'] as $k => $list) {
		$listKey = $k;
		$listTitle = '';
		$listThumbs = false;
		if ($c > 0) { $listThumbs = false; }
		if (isset($pageConf[$k]) && is_array($pageConf[$k])) { $opts = $pageConf[$k]; }
		if (isset($opts['total']) && (int)$opts['total']) { $totals[] = (int)$opts['total']; }
		if (!onrEmpty($list) && is_array($list)) {
			if (isset($list['error']) && !empty($list['error'])) {
				$error[$k] = $list['error'];
			} else {
				if (isset($conf['pages']) && is_array($conf['pages']) && isset($conf['pages'][$k]) && is_array($conf['pages'][$k])) {
					if (isset($conf['pages'][$k]['key']) && is_string($conf['pages'][$k]['key']) && !empty($conf['pages'][$k]['key'])) {
						if (!isset($conf['pages'][$k]['category'])) { // for url only to category
							$listKey = $conf['pages'][$k]['key']; 
						}
					}
					if (isset($conf['pages'][$k]['thumbs']) && !empty($conf['pages'][$k]['thumbs'])) { $listThumbs = true; }
					if (isset($conf['pages'][$k]['title']) && !empty($conf['pages'][$k]['title'])) { $listTitle = $conf['pages'][$k]['title']; }
				}
				if (isset($_SESSION['bk_thumbs']) && is_array($_SESSION['bk_thumbs']) && isset($_SESSION['bk_thumbs']['list_' . $k])) { $listThumbs = (int)$_SESSION['bk_thumbs']['list_' . $k]; }
				$blocks[$c] = array();
				$blocks[$c]['name'] = $k;
				$blocks[$c]['key'] = $listKey;
				$blocks[$c]['thumbs'] = $listThumbs;
				$blocks[$c]['list'] = $list;
				$blocks[$c]['title'] = $listTitle;
				$c++;
			}
		}
		$opts = array();
	}
	if (!empty($totals)) { $total = max($totals); }
	$conf['page'] = array();
	$conf['page']['name'] = $key;
	$conf['page']['total'] = $total;
	$conf['page']['part'] = $part;
	$conf['page']['limit'] = $limit;
	$conf['page']['search'] = $sear;
	$html = array();
	if (isset($pageOpts['list']) && !empty($pageOpts['list'])) {
		$html = listHtml($pageCont, $blocks, $conf, $db);
	} else {
		if ($status) {
			$html = statusHtml($blocks, $conf, $db, $params);
		} else {
			$html = itemHtml($blocks, $conf, $db, $params);
		}
	}
	if (!is_array($html)) {
		//ag_log(2);
		$res['404'] = true;
		if ($key == 'search') { $res['notfound'] = true; }
		return $res; 
	}
	if (isset($html['title']) && !empty($html['title'])) {
		$res['title'] = $html['title'];
		$title = $html['title'];
	}
	if (isset($html['description']) && !empty($html['description'])) { $res['description'] = $html['description']; }
	if (isset($html['meta-title']) && !empty($html['meta-title'])) { $res['meta-title'] = $html['meta-title']; }
	if (isset($html['meta-description']) && !empty($html['meta-description'])) { $res['meta-description'] = $html['meta-description']; }
	if (isset($html['css']) && !empty($html['css']) && is_string($html['css'])) { $res['css'] .= $html['css']; }
	if (isset($html['js']) && !empty($html['js']) && is_string($html['js'])) { $res['js'] .= $html['js']; }
	if (isset($html['style']) && !empty($html['style']) && is_string($html['style'])) { $res['style'] .= $html['style']; }
	if (isset($html['script']) && !empty($html['script']) && is_string($html['script'])) { $res['script'] .= $html['script']; }
	if (isset($html['item']) && !empty($html['item']) && is_array($html['item'])) { $res['item'] = $html['item']; }
	if (isset($html['noindex']) && !empty($html['noindex'])) { $res['noindex'] = true; }
	if (isset($html['booking']) && !empty($html['booking'])) { $res['booking'] = true; }
	if (isset($html['message']) && !empty($html['message']) && is_array($html['message'])) { $res['message'] = $html['message']; }
	if (isset($html['status'])) { $res['status'] = $html['status']; }
	if (isset($html['order'])) { $res['order'] = $html['order']; }
	if (isset($html['html']) && is_string($html['html'])) {
		$res['html'] = $html['html'];
		if ($res['title'] != onrTranslate('Error 404') && $res['description'] == onrTranslate('Page not found or moved')) { $res['description'] = ''; }
		if (onrEmpty($html['html'])) {
			if ($key == 'search') {
				$res['404'] = true;
				$res['notfound'] = true;
			}
			if ($title == onrTranslate('Error 404')) {
				$res['404'] = true;
			} else {
				//$res['message'] = array('text' => onrTranslate('No content'), 'status' => 'warning');
				$res['html'] = '<div class="page-content"></div>';
			}
		}
		if (isset($html['image']) && is_string($html['image']) && !empty($html['image'])) {
			$res['image'] = $html['image'];
		}
	} else {
		$res['404'] = true;
		if ($key == 'search') { $res['notfound'] = true; }
	}
	if (isset($html['webparts'])) { $res['webparts'] = $html['webparts']; }
	//$res['message'] = array('text' => 'Test show messagess', 'status' => 'done', 'button' => '<a href="' . myHomeUrl() . '" class="button"><i class="icon-spin2 animate-spin"></i><span>' . onrTranslate('To the main page') . '</span></a>');
	//$res['html'] = onrPrint($data);
	return $res;
}



function homePageHtml($data=array(), $conf=array(), $db=array()) {
	$res = array();
	$res['css'] = '';
	$res['js'] = '';
	$res['style'] = '';
	$res['script'] = '';
	$res['html'] = '';
	$res['data'] = array();
	$res['item'] = array();
	$res['noindex'] = false;
	if (!is_array($data) || onrEmpty($data)) { return $res; }
	if (!is_array($conf)) { $conf = array(); }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	$params = array();
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	$cellContent = 'content';
	$cellMetaTitle = 'meta-title';
	$cellMetaDescription = 'meta-description';
	if (isset($params['config']) && is_array($params['config'])) {
		if (isset($params['config']['cells']) && is_array($params['config']['cells'])) {
			if (isset($params['config']['cells']['content']) && onrIsString($params['config']['cells']['content']) && !onrEmpty($params['config']['cells']['content'])) {
				$cellContent = $params['config']['cells']['content'];
			}
			if (isset($params['config']['cells']['meta-title']) && onrIsString($params['config']['cells']['meta-title']) && !onrEmpty($params['config']['cells']['meta-title'])) {
				$cellMetaTitle = $params['config']['cells']['meta-title'];
			}
			if (isset($params['config']['cells']['meta-description']) && onrIsString($params['config']['cells']['meta-description']) && !onrEmpty($params['config']['cells']['meta-description'])) {
				$cellMetaDescription = $params['config']['cells']['meta-description'];
			}
		}
	}
	$metaTitle = '';
	$metaDescription = '';
	if (isset($data[$cellMetaTitle]) && !onrEmpty($data[$cellMetaTitle])) {
		$metaTitle = onrlangStr($data[$cellMetaTitle], $params, true);
	}
	if (isset($data[$cellMetaDescription]) && !onrEmpty($data[$cellMetaDescription])) {
		$metaDescription = onrlangStr($data[$cellMetaDescription], $params, true);
	}
	if (!empty($metaTitle)) { $res['meta-title'] = $metaTitle; }
	if (!empty($metaDescription)) { $res['meta-description'] = $metaDescription; }
	if (isset($data[$cellContent]) && !onrEmpty($data[$cellContent])) {
		$content = onrTranslateData($data[$cellContent], $lang);
		$content = onrDisplayContent($content, $params);
		if (!onrEmpty($content)) {
			$content = '<div class="home-content text">' . $content . '<div class="clear"></div></div>';
		}
		$res['html'] = $content;
	}
	$res['webparts'] = itemWebParts($data, $conf, $db);
	return $res;
}



function onrDataMenuTree($tree=array(), $items=array(), $getName='', $urlDeep='') {
	if (!is_array($items) || onrEmpty($items)) { return array(); }
	if (!is_array($tree) || onrEmpty($tree)) { return $items; }
	$res = array();
	if (onrEmpty($urlDeep) || !is_string($urlDeep)) { $urlDeep = ''; }
	foreach ($tree as $i => $item) {
		if (is_array($item) && isset($item['item']) && onrIsString($item['item']) && !onrEmpty($item['item']) && isset($items[$item['item']]) && is_array($items[$item['item']]) && !onrEmpty($items[$item['item']])) {
			$res[$item['item']] = $items[$item['item']];
			if (!empty($urlDeep)) {
				$res[$item['item']]['url'] = '?' . $getName . '=' . $urlDeep . ',' . $item['item'];
			} else {
				$res[$item['item']]['url'] = '?' . $getName . '=' . $item['item'];
			}
			if (isset($item['childrens']) && is_array($item['childrens']) && !onrEmpty($item['childrens'])) {
				if (!empty($urlDeep)) { 
					$ud = $urlDeep . ',' . $item['item']; 
				} else { 
					$ud = $item['item']; 
				}
				$res[$item['item']]['children'] = onrDataMenuTree($item['childrens'], $items, $getName, $ud);
			}
		}
	}
	return $res;
}



function onrGetMenuTree($tree=array(), $conf=array(), $db=array()) {
	$res = array();
	if (!is_array($conf)) { $conf = array(); }
	$params = array();
	$limit = 100;
	$categoryTable = 'category';/***/
	$sortOrder = '';
	$order = true;
	$sort = 'sort';
	$active = 'active';
	
	$home = null;
	$rooms = null;
	
	if (isset($conf['menu_home']) && !empty($conf['menu_home'])) {
		$h_name = false;
		$h_desc = '';
		$h_icon = false;
		if (isset($conf['menu_home_title']) && !empty($conf['menu_home_title']) && is_string($conf['menu_home_title'])) { $h_name = $conf['menu_home_title']; }
		if (isset($conf['menu_home_description']) && !empty($conf['menu_home_description']) && is_string($conf['menu_home_description'])) { $h_desc = $conf['menu_home_description']; }
		if (isset($conf['menu_home_icon']) && !empty($conf['menu_home_icon']) && is_string($conf['menu_home_icon'])) { $h_icon = $conf['menu_home_icon']; }
		if (!$h_icon) { $h_icon = 'icon-home-1a'; }
		if ($h_name) {
			$home = array('url' => 'home', 'name' => $h_name, 'description' => $h_desc, 'icon' => $h_icon, 'title' => $h_name . ' - ' . $h_desc, 'attr' => array('data-text' => 'hide', 'class' => 'home-item'), 'children' => null);
		}
	}
	if (isset($conf['menu_rooms']) && !empty($conf['menu_rooms'])) {
		$r_name = false;
		$r_desc = '';
		$r_icon = false;
		$r_addr = 'rooms1';
		if (isset($conf['pages']) && is_array($conf['pages']) && isset($conf['pages']['rooms']) && is_array($conf['pages']['rooms']) && isset($conf['pages']['rooms']['list']) && !empty($conf['pages']['rooms']['list']) && is_string($conf['pages']['rooms']['list'])) { $r_addr = $conf['pages']['rooms']['list']; }
		if (isset($conf['menu_rooms_title']) && !empty($conf['menu_rooms_title']) && is_string($conf['menu_rooms_title'])) { $r_name = $conf['menu_rooms_title']; }
		if (isset($conf['menu_rooms_description']) && !empty($conf['menu_rooms_description']) && is_string($conf['menu_rooms_description'])) { $r_desc = $conf['menu_rooms_description']; }
		if (isset($conf['menu_rooms_icon']) && !empty($conf['menu_rooms_icon']) && is_string($conf['menu_rooms_icon'])) { $r_icon = $conf['menu_rooms_icon']; }
		if (!$r_icon) { $h_icon = 'icon-list-1a'; }
		if ($r_name) {
			$rooms = array('url' => '?' . $r_addr . '=0', 'name' => $r_name, 'description' => $r_desc, 'icon' => $r_icon, 'title' => $r_name, 'children' => null);
		}
	}
	if (isset($conf['params']) && is_array($conf['params'])) { $params = $conf['params']; }
	if (isset($params['config']) && is_array($params['config'])) {
		if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
		if (isset($params['config']['tables']) && is_array($params['config']['tables'])) {
			if (isset($params['config']['tables']['category']) && onrIsString($params['config']['tables']['category']) && !onrEmpty($params['config']['tables']['category'])) {
				$categoryTable = $params['config']['tables']['category'];
			}
		}
		if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
			$active = $params['config']['cells']['active']; 
		}
	}
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$params['table'] = $categoryTable;
	$tableConfig = onrGetTableConfig($params);
	$columns = onrGetColumns($params); //ag_log(array('c' => $tableConfig, 'coll' => $columns));
	if (isset($tableConfig['order'])) { $order = $tableConfig['order']; }
	if (isset($tableConfig['sort']) && !empty($tableConfig['sort']) && is_string($tableConfig['sort'])) { $sort = $tableConfig['sort']; }
	if (!empty($columns) && array_key_exists($sort, $columns)) { 
		if ($order === false) { 
			$sortOrder = ' ORDER BY ' . $sort . ' DESC'; 
		} else {
			$sortOrder = ' ORDER BY ' . $sort;
		}
	}
	$allCategories = array();
	$q = '';
	$q = "SELECT * FROM `" . $prefix . $categoryTable . "` WHERE " . $active . "=1" . $sortOrder . " LIMIT " . $limit;
	$allCategories = onrGetQueryData($db, $params, $q);
	$cats = array();
	if (!empty($allCategories)) {
		foreach($allCategories as $i => $item) {
			if (is_array($item) && isset($item['id']) && onrIsString($item['id']) && !empty($item['id'])) {
				if (!isset($item['name']) && isset($item['title'])) { $item['name'] = $item['title']; }
				if (!isset($item['icon']) || isset($item['icon']) && onrEmpty($item['icon']) || isset($item['icon']) && !is_string($item['icon'])) { $item['icon'] = 'icon-warning'; }
				$item['url'] = '?' . $categoryTable . '=' . $item['id'];
				$cats[$item['id']] = $item;
			}
		}
	}
	if (!is_array($tree) || onrEmpty($tree)) {
		$res = $cats;
		if ($rooms) { array_unshift($res, $rooms); }
		if ($home) { array_unshift($res, $home); }
		return $res;
	}
	$tree = onrDataMenuTree($tree, $cats, $categoryTable);
	$res = $tree;
	if ($rooms) { array_unshift($res, $rooms); }
	if ($home) { array_unshift($res, $home); }
	return $res;
}



function showContentMessages($text='', $status='', $button='', $conf=array()) {
	if (onrEmpty($text) || !is_string($text)) { return ''; }
	if (!$status || !is_string($status)) { $status = 'message'; }
	if (!$button || !is_string($button)) { $button = ''; }
	if ($button == 'home') { $button = '<a href="' . myHomeUrl() . '" class="button big"><i class="icon-home-1a"></i><span>' . onrTranslate('To the main page') . '</span></a>'; }
	$res = '<div class="page-msg">';
	$res .= '<div class="msg ' . $status . '">';
	$res .= '<div class="inner">';
	$res .= '<p>' . $text . '</p>';
	$res .= '</div>';
	$res .= '</div>';
	if (!empty($button)) {
		$res .= '<div class="form">';
		$res .= '<div class="buttons">';
		$res .= $button;
		$res .= '</div>';
		$res .= '</div>';
	}
	$res .= '</div>';
	return $res;
}



function onrPageSearchForm($conf=array()) {
	$name = 'search';
	if (!is_array($conf)) { $conf = array(); }
	if (!isset($conf['queryNames']) || isset($conf['queryNames']) && !is_array($conf['queryNames'])) { $conf['queryNames'] = array(); } 
	$name = onrGetQueryName($name, $conf['queryNames']);
	$value = '';
	if (isset($_GET[$name]) && onrIsString($_GET[$name]) && !onrEmpty($_GET[$name])) {
		$value = htmlspecialchars($_GET[$name], ENT_QUOTES, 'UTF-8');
	}
	$res = '<div class="page-search-form form">';
	$res .= '<form method="get"><label aria-label="' . $name  . '"><input type="text" value="' . $value . '" name="' . $name . '"></label><button><i class="icon-search"></i><span>' . onrTranslate('Find') . '</span></button></form>';
	$res .= '</div>';
	return $res;
}



function onrNotFoundPage($conf=array(), $pageHtml=array()) {
	$res = showContentMessages(onrTranslate('Not Found'), 'warning', 'home', $conf);
	return $res;
}



function getCurrencyFromSettings($db=array(), $conf=array(), $params=array()) {
	$cellCurrency = 'currency';
	$cellTitle = 'title';
	$cellDescription = 'description';
	$cellIcon = 'icon';
	$cellPosition = 'position';
	$cellCode = 'code';
	$currencyID = '';
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	$lang = 'en';
	if (isset($conf['lang']) && is_string($conf['lang'])) { $lang = $conf['lang']; }
	if (isset($params['config']['cells']['currency']) && onrIsString($params['config']['cells']['currency']) && !onrEmpty($params['config']['cells']['currency'])) {
		$cellCurrency = $params['config']['cells']['currency'];
	}
	if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !onrEmpty($params['config']['cells']['title'])) {
		$cellTitle = $params['config']['cells']['title'];
	}
	if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !onrEmpty($params['config']['cells']['description'])) {
		$cellDescription = $params['config']['cells']['description'];
	}
	if (isset($params['config']['cells']['icon']) && onrIsString($params['config']['cells']['icon']) && !onrEmpty($params['config']['cells']['icon'])) {
		$cellIcon = $params['config']['cells']['icon'];
	}
	if (isset($params['config']['cells']['position']) && onrIsString($params['config']['cells']['position']) && !onrEmpty($params['config']['cells']['position'])) {
		$cellPosition = $params['config']['cells']['position'];
	}
	if (isset($params['config']['cells']['code']) && onrIsString($params['config']['cells']['code']) && !onrEmpty($params['config']['cells']['code'])) {
		$cellCode = $params['config']['cells']['code'];
	}
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		if (isset($params['config']['settings'][$cellCurrency]) && !onrEmpty($params['config']['settings'][$cellCurrency]) && onrIsString($params['config']['settings'][$cellCurrency])) {
			$currencyID = $params['config']['settings'][$cellCurrency]; 
		}
	}
	$res = array();
	$res['left'] = false;
	$res['right'] = false;
	$currIcon = '';
	$currSign = '';
	$imgIcon = '';
	$currTitle = '';
	$currSvg = '';
	$currPos = 0;
	$currCode = '';
	if (!empty($currencyID)) {
		$currenciesTable = 'currencies';
		$prefix = '';
		if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
		if (isset($params['config']['tables']['currencies']) && onrIsString($params['config']['tables']['currencies']) && !empty($params['config']['tables']['currencies'])) {
			$currenciesTable = $params['config']['tables']['currencies'];
		}
		$active = 'active';
		if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
			$active = $params['config']['cells']['active']; 
		}
		$query = "SELECT * FROM `" . $prefix . $currenciesTable . "` WHERE id='" . $currencyID . "' AND " . $active . "=1";
		$curr = onrGetQueryData($db, $params, $query);
		if (is_array($curr) && !isset($curr['error']) && isset($curr[0]) && is_array($curr[0])) {
			if (isset($curr[0][$cellPosition])) { $currPos = (int)$curr[0][$cellPosition]; }
			if (isset($curr[0][$cellTitle])) { $currTitle = onrTranslateData($curr[0][$cellTitle], $lang); }
			if (isset($curr[0][$cellCode]) && onrIsString($curr[0][$cellCode])) { $currCode = $curr[0][$cellCode]; }
			if (isset($curr[0][$cellIcon]) && !onrEmpty($curr[0][$cellIcon]) && is_string($curr[0][$cellIcon])) { 
				$curr[0][$cellIcon] = onrAbsoluteUrl($curr[0][$cellIcon], $params);
				$imgExt = onrExt($curr[0][$cellIcon]);
				$imgs = array('png', 'jpg', 'jpeg', 'bmp', 'ico', 'webp');
				if (in_array($imgExt, $imgs)) { $imgIcon = $curr[0][$cellIcon]; }
				if ($imgExt == 'svg') {
					$svgSize = 16;
					$svgTag = false;
					$svgFill = '#000';
					$svgClass = false;
					$svgAttr = false;
					if (isset($conf['svg']) && is_array($conf['svg'])) {
						if (isset($conf['svg']['size'])) { $svgSize = $conf['svg']['size']; }
						if (isset($conf['svg']['tag'])) { $svgTag = $conf['svg']['tag']; }
						if (isset($conf['svg']['fill'])) { $svgFill = $conf['svg']['fill']; }
						if (isset($conf['svg']['class'])) { $svgClass = $conf['svg']['class']; }
						if (isset($conf['svg']['attr'])) { $svgAttr = $conf['svg']['attr']; }
					}
					$currSvg = onrSvgIcon($curr[0][$cellIcon], $conf, $svgFill, $svgTag, $svgClass, $svgAttr, $svgSize, $svgSize);
				} else {
					if (!onrEmpty($curr[0][$cellIcon])) {
						if (strpos($curr[0][$cellIcon], 'icon-') === 0) {
							$currIcon = '<i class="' . $curr[0][$cellIcon] . '"></i>'; 
						} else {
							$currSign =  $curr[0][$cellIcon];
						}
					}
				}
			}
			if ($currPos == 2) {
				$res['left'] = true;
			} else {
				$res['right'] = true;
			}
		}
	}
	$res['title'] = $currTitle;
	$res['icon'] = $currIcon;
	$res['sign'] = $currSign;
	$res['svg'] = $currSvg;
	$res['img'] = $imgIcon;
	$res['position'] = $currPos;
	$res['code'] = $currCode;
	return $res;
}



/* sitemap XML */
$onrSitemapKey = 'sitemap';
if (isset($onrThemeConfig['sitemap_key']) && !empty($onrThemeConfig['sitemap_key']) && is_string($onrThemeConfig['sitemap_key'])) {
	$onrSitemapKey = $onrThemeConfig['sitemap_key'];
}
if (isset($_GET[$onrSitemapKey]) && file_exists($onrThemePath . OR_DIRECTORY_SEPARATOR . 'sitemap.php')) {
	include_once($onrThemePath . OR_DIRECTORY_SEPARATOR . 'sitemap.php');
	die();
}



$pageData = pageData($onrThemeConfig, $onrDB);
$pageHtml = pageHtml($pageData, $onrThemeConfig, $onrDB);

/* home */
$homeHtml = array();
if (isHome() && isset($mainSettings) && isset($onrDB)) { 
	$homeHtml = homePageHtml($mainSettings, $onrThemeConfig, $onrDB);
	if (isset($homeHtml['meta-title']) && !empty($homeHtml['meta-title']) && onrIsString($homeHtml['meta-title'])) {
		$metaTitle = $homeHtml['meta-title'];
	}
	if (isset($homeHtml['meta-description']) && !empty($homeHtml['meta-description']) && onrIsString($homeHtml['meta-description'])) {
		$metaDescription = $homeHtml['meta-description'];
	}
}

if (is_array($pageHtml) && !empty($pageHtml)) {
	if (isset($pageHtml['title']) && !empty($pageHtml['title']) && onrIsString($pageHtml['title'])) {
		$pageTitle = $pageHtml['title'];
	}
	if (isset($pageHtml['description']) && !empty($pageHtml['description']) && onrIsString($pageHtml['description'])) {
		$pageDescription = $pageHtml['description'];
	}
	if (isset($pageHtml['meta-title']) && !empty($pageHtml['meta-title']) && onrIsString($pageHtml['meta-title'])) {
		$metaTitle = $pageHtml['meta-title'];
	}
	if (isset($pageHtml['meta-description']) && !empty($pageHtml['meta-description']) && onrIsString($pageHtml['meta-description'])) {
		$metaDescription = $pageHtml['meta-description'];
	}
	if (isset($pageHtml['message']) && is_array($pageHtml['message'])) {
		$pageHtmlMessageText = '';
		$pageHtmlMessageStatus = '';
		$pageHtmlMessageButton = '';
		if (isset($pageHtml['message']['text'])) { $pageHtmlMessageText = $pageHtml['message']['text']; }
		if (isset($pageHtml['message']['status'])) { $pageHtmlMessageStatus = $pageHtml['message']['status']; }
		if (isset($pageHtml['message']['button'])) { $pageHtmlMessageButton = $pageHtml['message']['button']; }
		$pageHtml['html'] = showContentMessages($pageHtmlMessageText, $pageHtmlMessageStatus, $pageHtmlMessageButton, $onrThemeConfig) . $pageHtml['html'];
	}
	if (isset($pageHtml['404']) && !empty($pageHtml['404']) && isPage()) { //ag_log('404');
		header($_SERVER['SERVER_PROTOCOL']." 404 Not Found");
		$pageHtml['html'] = onrNotFoundPage($onrThemeConfig, $pageHtml);
	}
	if (isset($pageHtml['noindex']) && !empty($pageHtml['noindex'])) { $onrThemeConfig['noindex'] = true; }
} else {
	if (isPage()) {
		header($_SERVER['SERVER_PROTOCOL']." 404 Not Found");
		$pageHtml = array();
		$pageHtml['html'] = onrNotFoundPage($onrThemeConfig, $pageHtml);
		$pageTitle = onrTranslate('Error 404');
		$pageDescription = onrTranslate('Page not found or moved');
	}
}
if ($metaTitle == $title) {
	$tabTitle = $metaTitle;
} else {
	$tabTitle = $metaTitle . ' - ' . $title;
}

$noBookingForm = false;
if (isset($mainSettings) && is_array($mainSettings)) {
	if (isset($mainSettings['no_booking_form']) && !empty($mainSettings['no_booking_form'])) {
		$noBookingForm = true;
	}
}

$headerStyles = array(0,1);
if (isHome()) {
	if ($noBookingForm) {
		//$onrThemeConfig['js']['mySwiper'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'swiper.js';
		//$onrThemeConfig['css'][] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'swiper.css';
		//$headerStyles = array(0,1);
	} else {
		$onrThemeConfig['js']['onDrag'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'ui.js';
		$onrThemeConfig['js']['bookingForm'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'booking.js';
		$onrThemeConfig['js']['mySwiper'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'swiper.js';
		$onrThemeConfig['css'][] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'swiper.css';
		$onrThemeConfig['css'] = onrInsertToArray($onrThemeConfig['css'], $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'ui.css', 1);
		$onrThemeConfig['css'] = onrInsertToArray($onrThemeConfig['css'], $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'booking.css', 1);
		$headerStyles = array(0,1,2,3);
	}
}
if (isPage()) {
	if (isset($pageHtml['booking'])) { /* room booking form */
		$onrThemeConfig['js']['onDrag'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'ui.js';
		$onrThemeConfig['js']['bookingForm'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'booking.js';
		$onrThemeConfig['js']['mySwiper'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'swiper.js';
		$onrThemeConfig['css'][] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'swiper.css';
		$onrThemeConfig['css'] = onrInsertToArray($onrThemeConfig['css'], $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'ui.css', 1);
		$onrThemeConfig['css'] = onrInsertToArray($onrThemeConfig['css'], $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'booking.css', 1);
		$onrThemeConfig['css'] = onrInsertToArray($onrThemeConfig['css'], $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'list.css', 1);
		$headerStyles = array(0,1,2,3,4);
	} else {
		$onrThemeConfig['js']['mySwiper'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'swiper.js';
		$onrThemeConfig['css'][] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'swiper.css';
		$onrThemeConfig['css'] = onrInsertToArray($onrThemeConfig['css'], $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'list.css', 1);
		$headerStyles = array(0,1,2);
	}
	if (isset($pageHtml['status']) && !empty($pageHtml['status'])) {
		$onrThemeConfig['css'][] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'order.css';
		$onrThemeConfig['js']['onDrag'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'ui.js';
		$onrThemeConfig['js']['orderPage'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'order.js';
	}
}
if (!isset($allowShare)) { $allowShare = 0; }
$onrThemeConfig['js']['script'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'script.js';
if (!empty($allowShare)) { $onrThemeConfig['js']['shareLoad'] = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'js' . OR_DIRECTORY_SEPARATOR . 'share.js'; }

$onrThemeConfig = onrThemeFilesVersion($onrThemeConfig, '?v=');

$onrThemeTemplatesDir = $onrThemePath . OR_DIRECTORY_SEPARATOR . 'templates';

$pageWebParts = array();
$pageIncludes = array();
$customBeforeHTML = array();
$customAfterHTML = array();
$customCSS = '';
$customJS = '';
$additionalMenu = array();
$homeTopButtons = array(
	0 => array('href' => '#booking_content', 'icon' => 'icon-calendar-dates', 'text' => onrTranslate('To Book'), 'attr' => 'tabindex="-1"')
);

if (isset($pageHtml['webparts']) && is_array($pageHtml['webparts']) && !onrEmpty($pageHtml['webparts'])) {
	$pageWebParts = $pageHtml['webparts'];
}
if (!empty($homeHtml) && isset($homeHtml['webparts']) && is_array($homeHtml['webparts']) && !onrEmpty($homeHtml['webparts'])) {
	$pageWebParts = $homeHtml['webparts'];
}
if (isset($pageWebParts['before']) && is_array($pageWebParts['before'])) {
	if (isset($pageWebParts['before']['php']) && is_array($pageWebParts['before']['php']) && !onrEmpty($pageWebParts['before']['php'])) {
		$pageIncludes = $pageWebParts['before']['php'];
	}
	if (isset($pageWebParts['before']['html']) && is_array($pageWebParts['before']['html']) && !onrEmpty($pageWebParts['before']['html'])) {
		$customBeforeHTML = $pageWebParts['before']['html'];
	}
}
if (isset($pageWebParts['after']) && is_array($pageWebParts['after'])) {
	if (isset($pageWebParts['after']['php']) && is_array($pageWebParts['after']['php']) && !onrEmpty($pageWebParts['after']['php'])) {
		if (!empty($pageIncludes)) {
			$pageIncludes = array_merge($pageIncludes, $pageWebParts['after']['php']);
		} else {
			$pageIncludes = $pageWebParts['after']['php'];
		}
	}
	if (isset($pageWebParts['after']['html']) && is_array($pageWebParts['after']['html']) && !onrEmpty($pageWebParts['after']['html'])) {
		$customAfterHTML = $pageWebParts['after']['html'];
	}
}
if (isset($pageWebParts['content']) && is_array($pageWebParts['content'])) {
	if (isset($pageWebParts['content']['before']) && is_array($pageWebParts['content']['before'])) {
		if (isset($pageWebParts['content']['before']['css']) && is_string($pageWebParts['content']['before']['css']) && !onrEmpty($pageWebParts['content']['before']['css'])) {
			$customCSS .= $pageWebParts['content']['before']['css'];
		}
	}
	if (isset($pageWebParts['content']['after']) && is_array($pageWebParts['content']['after'])) {
		if (isset($pageWebParts['content']['after']['css']) && is_string($pageWebParts['content']['after']['css']) && !onrEmpty($pageWebParts['content']['after']['css'])) {
			$customCSS .= $pageWebParts['content']['after']['css'];
		}
	}
	if (isset($pageWebParts['content']['before']) && is_array($pageWebParts['content']['before'])) {
		if (isset($pageWebParts['content']['before']['js']) && is_string($pageWebParts['content']['before']['js']) && !onrEmpty($pageWebParts['content']['before']['js'])) {
			$customJS .= $pageWebParts['content']['before']['js'];
		}
	}
	if (isset($pageWebParts['content']['after']) && is_array($pageWebParts['content']['after'])) {
		if (isset($pageWebParts['content']['after']['js']) && is_string($pageWebParts['content']['after']['js']) && !onrEmpty($pageWebParts['content']['after']['js'])) {
			$customJS .= $pageWebParts['content']['after']['js'];
		}
	}
}



if (isHome()) { // additional menu from settings
	if (isset($mainSettings)) { $additionalMenu = getAdditionalMenu(null, $mainSettings, $onrThemeConfig, $onrDB); }
} else {
	if (isset($pageHtml['item'])) { // additional menu from data item
		$additionalMenu = getAdditionalMenu(null, $pageHtml['item'], $onrThemeConfig, $onrDB);
	}
	if (empty($additionalMenu)) {
		if (isset($mainSettings)) { $additionalMenu = getAdditionalMenu(null, $mainSettings, $onrThemeConfig, $onrDB); }
	}
}
if (!empty($additionalMenu)) {
	$additionalMenuIcon = 'icon-menu-circle'; // 'Additional Menu'
	$onrThemeConfig['additional_menu'] = array('show' => true, 'title' => onrTranslate('Additional Menu'), 'icon' => $additionalMenuIcon);
}

if (isset($mainSettings['top_buttons']) && !onrEmpty($mainSettings['top_buttons']) && is_array($mainSettings['top_buttons'])) {
	$homeTopButtons = getAdditionalMenu($mainSettings['top_buttons'], null, $onrThemeConfig, $onrDB);
}



if (!empty($onrSettingsID)) { // custom JS and CSS in settings
	$onrSRCcatalog = 'storage' . OR_DIRECTORY_SEPARATOR . 'src' . OR_DIRECTORY_SEPARATOR;
	if (isset($onrParams['catalogs']['storage']) && onrIsString($onrParams['catalogs']['storage']) && !onrEmpty($onrParams['catalogs']['storage']) && isset($onrParams['catalogs']['src']) && onrIsString($onrParams['catalogs']['src']) && !onrEmpty($onrParams['catalogs']['src'])) {
		$onrSRCcatalog = $onrParams['catalogs']['storage'] . OR_DIRECTORY_SEPARATOR . $onrParams['catalogs']['src'] . OR_DIRECTORY_SEPARATOR;
	}
	$onrSettingsCustomCSS = '';
	$onrSettingsCustomJS = '';
	if (file_exists($onrSRCcatalog . $onrSettingsID . '.css')) {
		$onrSettingsCustomCSS = file_get_contents($onrSRCcatalog . $onrSettingsID . '.css');
	}
	if (file_exists($onrSRCcatalog . $onrSettingsID . '.js')) {
		$onrSettingsCustomJS = file_get_contents($onrSRCcatalog . $onrSettingsID . '.js');
	}
	if (!empty($onrSettingsCustomCSS) && is_string($onrSettingsCustomCSS)) { $customCSS .= $onrSettingsCustomCSS; } // last CSS
	if (!empty($onrSettingsCustomJS) && is_string($onrSettingsCustomJS)) { $customJS .= $onrSettingsCustomJS; } // last JS
}



/* open order */
$orderData = array();
$thisOrder = new onrOrder();
$_order = $thisOrder->connect($onrDB, $onrParams, $onrThemeConfig);
if (isset($pageHtml['order']) && is_array($pageHtml['order'])) { 
	$orderData = $pageHtml['order'];
} // for payment methods from web parts

if (!empty($pageIncludes)) {
	foreach($pageIncludes as $pi => $phpPath) {
		include_once($phpPath); /* php custom */
	}
}



$onrData['menu'] = onrGetMenuTree($settings_menu_tree, $onrThemeConfig, $onrDB); // main menu
if (!empty($onrData['menu']) && is_array($onrData['menu'])) {
	$countMenuFirstLevel = 0;
	foreach ($onrData['menu'] as $imn => $vmn) {
		$countMenuFirstLevel++;
	}
	if ($countMenuFirstLevel > 2) { $onrThemeConfig['onright'] = 1; }
}




if (file_exists($onrThemeTemplatesDir . OR_DIRECTORY_SEPARATOR . 'main.php')) { 
	include_once($onrThemeTemplatesDir . OR_DIRECTORY_SEPARATOR . 'main.php'); 
} else {
	echo '<h1>' . onrTranslate('Error') . '</h1><h2>' . onrTranslate('Theme not found') . '</h2>';
}
exit();
?>