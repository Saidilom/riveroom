<?php 

if (!isset($onrDB) || isset($onrDB) && !is_array($onrDB)) { die(); }
if (!isset($onrThemeConfig) || isset($onrThemeConfig) && !is_array($onrThemeConfig)) { die(); }

//ag_log($onrThemeConfig['menu']);

$onrSitemapKey = 'sitemap';
if (isset($onrThemeConfig['sitemap_key']) && !empty($onrThemeConfig['sitemap_key']) && is_string($onrThemeConfig['sitemap_key'])) {
	$onrSitemapKey = $onrThemeConfig['sitemap_key'];
}



function onrModRobots($url=array(), $key='sitemap') {
	if (!is_array($url)) { return false; }
	if (!isset($url['home']) || isset($url['home']) && empty($url['home']) || isset($url['home']) && !is_string($url['home'])) { 
		return false; 
	}
	if (empty($key) || !is_string($key)) { $key = 'sitemap'; }
	$robots_file = 'robots.txt';
	$sitemap_url = $url['home'] . '?' . $key;

	$data_add_robots = 'User-Agent: *' . chr(13).chr(10);
	$data_add_robots .= 'Allow: /' . chr(13).chr(10);
	$data_add_robots .= 'Host: ' . $url['name']. ''.chr(13).chr(10);
	$data_add_robots .= 'Sitemap: ' . $sitemap_url;

	if (file_exists($robots_file)) {

		$robots = file_get_contents($robots_file);
		if (strpos($robots, 'Disallow') === false) {
			if (filesize($robots_file) == 0 || $robots != $data_add_robots) {
				$robots_file_create = fopen($robots_file, "w"); // change data file
				fwrite($robots_file_create, "$data_add_robots");
				fclose ($robots_file_create);	
			}// current host not found
		}

	} else {
		
		$robots_file_create = fopen($robots_file, "w"); // create new data file
		fwrite($robots_file_create, "$data_add_robots");
		fclose ($robots_file_create);	
		
	}
	
	return false;
}



function onrGetUrlSitemapItem($table='', $item=array(), $conf=array(), $siteapkey='') {
	$res = false;
	if (!onrIsString($table) || empty($table)) { return $res; }
	if (!is_array($item)) { return $res; }
	if (!isset($item['id'])) { return $res; }
	if (!onrIsString($item['id'])) { return $res; }
	
	if (!is_array($conf)) { $conf = array(); }
	$getPageKey = $table;
	//ag_log($conf['pages']);
	if (isset($conf['pages']) && is_array($conf['pages'])) {
		foreach($conf['pages'] as $k => $opts) {
			if (is_array($opts) && isset($opts['table']) && $opts['table'] == $table) {
				$getPageKey = $k;
				break;
			}
		}
	}
	$res = getItemUrl($item, $getPageKey, $conf, true);
	$res = onrDeleteGet($res, $siteapkey);
	return $res;
}



function onrGetSitemapList($db=array(), $conf=array()) {
	$res = '';
	$params = false;
	if (!is_array($conf)) { $conf = array(); }
	if (isset($conf['params'])) { $params = $conf['params']; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	
	$sitemapKey = 'sitemap';
	if (isset($conf['sitemap_key']) && !empty($conf['sitemap_key']) && is_string($conf['sitemap_key'])) {
		$sitemapKey = $conf['sitemap_key'];
	}
	
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	
	$tableRooms = 'rooms';
	$tableCategory = 'category';
	$tableArticles = 'articles';
	
	if (isset($params['config']['tables']['category']) && onrIsString($params['config']['tables']['category']) && !empty($params['config']['tables']['category'])) {
		$tableCategory = $params['config']['tables']['category'];
	}
	if (isset($params['config']['tables']['articles']) && onrIsString($params['config']['tables']['articles']) && !empty($params['config']['tables']['articles'])) {
		$tableArticles = $params['config']['tables']['articles'];
	}
	if (isset($params['config']['tables']['rooms']) && onrIsString($params['config']['tables']['rooms']) && !empty($params['config']['tables']['rooms'])) {
		$tableRooms = $params['config']['tables']['rooms'];
	}
	
	$active_cell = 'active';
	$sort_cell = 'sort';
	$noindex_cell = 'noindex';
	$created_cell = 'created';
	$changed_cell = 'changed';
	$category_cell = $tableCategory;
	
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active_cell = $params['config']['cells']['active']; 
	}
	if (isset($params['config']['cells']['sort']) && is_string($params['config']['cells']['sort']) && !empty($params['config']['cells']['sort'])) { 
		$sort_cell = $params['config']['cells']['sort']; 
	}
	if (isset($params['config']['cells']['noindex']) && is_string($params['config']['cells']['noindex']) && !empty($params['config']['cells']['noindex'])) { 
		$noindex_cell = $params['config']['cells']['noindex']; 
	}
	if (isset($params['config']['cells']['created']) && is_string($params['config']['cells']['created']) && !empty($params['config']['cells']['created'])) { 
		$created_cell = $params['config']['cells']['created']; 
	}
	if (isset($params['config']['cells']['changed']) && is_string($params['config']['cells']['changed']) && !empty($params['config']['cells']['changed'])) { 
		$changed_cell = $params['config']['cells']['changed']; 
	}
	

	$roomsOrder = false;
	$categoryOrder = false;
	$articlesOrder = false;
	$limit = 100;
	if (isset($params['tables']) && is_array($params['tables'])) {
		if (isset($params['tables'][$tableCategory]) && is_array($params['tables'][$tableCategory]) && isset($params['tables'][$tableCategory]['config']) && is_array($params['tables'][$tableCategory]['config'])) {
			if (isset($params['tables'][$tableCategory]['config']['order'])) { $categoryOrder = $params['tables'][$tableCategory]['config']['order']; }
		}
		if (isset($params['tables'][$tableArticles]) && is_array($params['tables'][$tableArticles]) && isset($params['tables'][$tableArticles]['config']) && is_array($params['tables'][$tableArticles]['config'])) {
			if (isset($params['tables'][$tableArticles]['config']['order'])) { $articlesOrder = $params['tables'][$tableArticles]['config']['order']; }
		} 
		if (isset($params['tables'][$tableRooms]) && is_array($params['tables'][$tableRooms]) && isset($params['tables'][$tableRooms]['config']) && is_array($params['tables'][$tableRooms]['config'])) {
			if (isset($params['tables'][$tableRooms]['config']['order'])) { $roomsOrder = $params['tables'][$tableRooms]['config']['order']; }
		} 
	}
	
	$timezone = date('O');
	$timezone = $timezone[0] . $timezone[1] . $timezone[2] . ':' . $timezone[3] . $timezone[4];
	
	$roomsList = array();
	$categoryList = array();
	$articlesList = array();
	
	$query = '';
	$sortQ = '';
	if (!$roomsOrder) { 
		$sortQ = ' ORDER BY ' . $sort_cell . ' DESC '; 
	} else {
		$sortQ = ' ORDER BY ' . $sort_cell . ' ';
	}
	
	$query = '';
	$query = "SELECT * FROM `" . $prefix . $tableRooms . "`";
	$query .= " WHERE " . $noindex_cell . "=0 AND " . $active_cell . "=1";
	$query .= $sortQ . " LIMIT " . $limit;
	
	$roomsList = onrGetQueryData($db, $params, $query);
	if (is_array($roomsList) && !isset($roomsList['error'])) {
		$item = null;
		foreach($roomsList as $i => $item) {
			$url = onrGetUrlSitemapItem($tableRooms, $item, $conf, $sitemapKey);
			if ($url) {
				$lastmod = '';
				if (isset($item[$changed_cell]) && (int)$item[$changed_cell]) {
					$lastmod = date('Y-m-d', (int)$item[$changed_cell]) . 'T' . date('H:i:s', (int)$item[$changed_cell]) . $timezone;
				}
				if (empty($lastmod) && isset($item[$created_cell]) && (int)$item[$created_cell]) {
					$lastmod = date('Y-m-d', (int)$item[$created_cell]) . 'T' . date('H:i:s', (int)$item[$created_cell]) . $timezone;
				}
				if (empty($lastmod)) { $lastmod = date('Y-m-d') . 'T00:00:00' . $timezone; }
				$res .= '<url>';
				$res .= '<loc><![CDATA[' . $url . ']]></loc>';
				$res .= '<lastmod>' . $lastmod . '</lastmod>';
				$res .= '<changefreq>daily</changefreq>';
				$res .= '<priority>1.0</priority>';
				$res .= '</url>';
			}
		}
	}
	//ag_log($roomsList);
	$categorys = array();
	$query = '';
	$sortQ = '';
	if (!$categoryOrder) { 
		$sortQ = ' ORDER BY ' . $sort_cell . ' DESC '; 
	} else {
		$sortQ = ' ORDER BY ' . $sort_cell . ' ';
	}
	
	$query = "SELECT * FROM `" . $prefix . $tableCategory . "`";
	$query .= " WHERE " . $noindex_cell . "=0 AND " . $active_cell . "=1";
	$query .= $sortQ . " LIMIT " . $limit;
	
	$categoryList = onrGetQueryData($db, $params, $query);
	if (is_array($categoryList) && !isset($categoryList['error'])) {
		$item = null;
		foreach($categoryList as $i => $item) {
			$url = onrGetUrlSitemapItem($tableCategory, $item, $conf, $sitemapKey);
			if ($url) {
				$lastmod = '';
				if (isset($item[$changed_cell]) && (int)$item[$changed_cell]) {
					$lastmod = date('Y-m-d', (int)$item[$changed_cell]) . 'T' . date('H:i:s', (int)$item[$changed_cell]) . $timezone;
				}
				if (empty($lastmod) && isset($item[$created_cell]) && (int)$item[$created_cell]) {
					$lastmod = date('Y-m-d', (int)$item[$created_cell]) . 'T' . date('H:i:s', (int)$item[$created_cell]) . $timezone;
				}
				if (empty($lastmod)) { $lastmod = date('Y-m-d') . 'T00:00:00' . $timezone; }
				$res .= '<url>';
				$res .= '<loc><![CDATA[' . $url . ']]></loc>';
				$res .= '<lastmod>' . $lastmod . '</lastmod>';
				$res .= '<changefreq>daily</changefreq>';
				$res .= '<priority>1.0</priority>';
				$res .= '</url>';
				if (isset($item['id']) && onrIsString($item['id']) && !empty($item['id'])) { 
					$categorys[] = $item['id'];
				}
			}
		}
	}
	//ag_log($categoryList);
	if (!empty($categorys)) {
		$sortQ = '';
		if (!$articlesOrder) { 
			$sortQ = ' ORDER BY ' . $sort_cell . ' DESC '; 
		} else {
			$sortQ = ' ORDER BY ' . $sort_cell . ' ';
		}

		$query = '';
		$query = "SELECT * FROM `" . $prefix . $tableArticles . "`";
		//$query .= " WHERE " . $noindex_cell . "=0 AND " . $active_cell . "=1";
		$q = " WHERE ";
		foreach($categorys as $k => $id) {
			if ($k > 0) { $q = " OR "; }
			$query .= $q . $noindex_cell . "=0 AND " . $active_cell . "=1 AND json_contains(`" . $category_cell . "`, json_array('" . $id . "'))";
		}
		$query .= $sortQ . " LIMIT " . $limit;

		$articlesList = onrGetQueryData($db, $params, $query);
		if (is_array($articlesList) && !isset($articlesList['error'])) {
			$item = null;
			foreach($articlesList as $i => $item) {
				$url = onrGetUrlSitemapItem($tableArticles, $item, $conf, $sitemapKey);
				if ($url) {
					$lastmod = '';
					if (isset($item[$changed_cell]) && (int)$item[$changed_cell]) {
						$lastmod = date('Y-m-d', (int)$item[$changed_cell]) . 'T' . date('H:i:s', (int)$item[$changed_cell]) . $timezone;
					}
					if (empty($lastmod) && isset($item[$created_cell]) && (int)$item[$created_cell]) {
						$lastmod = date('Y-m-d', (int)$item[$created_cell]) . 'T' . date('H:i:s', (int)$item[$created_cell]) . $timezone;
					}
					if (empty($lastmod)) { $lastmod = date('Y-m-d') . 'T00:00:00' . $timezone; }
					$res .= '<url>';
					$res .= '<loc><![CDATA[' . $url . ']]></loc>';
					$res .= '<lastmod>' . $lastmod . '</lastmod>';
					$res .= '<changefreq>daily</changefreq>';
					$res .= '<priority>1.0</priority>';
					$res .= '</url>';
				}
			}
		}
	}
	//ag_log($articlesList);
	
	return $res;
}



header('Access-Control-Allow-Origin: *');
header('X-XSS-Protection: 1');
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Pragma: no-cache"); // HTTP/1.0
header('Content-Type: text/xml; charset=UTF-8');

$url = onrUrl();
$site_url = $url['home'];

onrModRobots($url, $onrSitemapKey);

$xml_sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
$xml_sitemap .= '<?xml-stylesheet type="text/xsl" href="' . $site_url . '?sitemap"; ?>';
$xml_sitemap .= '<!--  generated-on="' . date('d') . '.' . date('m') . '.'.date('Y') . ' 00:00"  -->';
$xml_sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

$timezone = date('O');
$timezone = $timezone[0] . $timezone[1] . $timezone[2] . ':' . $timezone[3] . $timezone[4];
$lastmod = date('Y-m-d') . 'T00:00:00' . $timezone;

$xml_sitemap .= '<url>';
$xml_sitemap .= '<loc><![CDATA[' . $site_url . ']]></loc>';
$xml_sitemap .= '<lastmod>' . $lastmod . '</lastmod>';
$xml_sitemap .= '<changefreq>daily</changefreq>';
$xml_sitemap .= '<priority>1.0</priority>';
$xml_sitemap .= '</url>';

/* pages */
$xml_sitemap .= onrGetSitemapList($onrDB, $onrThemeConfig);

$xml_sitemap .= '</urlset>';

die($xml_sitemap);
?>