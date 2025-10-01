<?php
if (!isset($onrIndex) || !isset($onrConfig) || isset($onrConfig) && !is_array($onrConfig)) { die(); }
defined('MY_PHP_EOL') || define('MY_PHP_EOL', chr(13).chr(10));


/* default config */
//ag_log(ONR_MYSQL_PORT);

if (isset($_GET['lang']) && !empty($_GET['lang']) && is_string($_GET['lang']) && strlen($_GET['lang']) == 2) {
	$onrConfig['language'] = $_GET['lang'];
}


$onrConfig['tables'] = array(
	'settings' => 'settings',
	'rooms' => 'rooms',
	'orders' => 'orders',
	'conveniences' => 'conveniences',
	'currencies' => 'currencies',
	'rates' => 'rates',
	'webparts' => 'webparts',
	'category' => 'category',
	'additional' => 'additional',
	'articles' => 'articles',
	'users' => 'users'
);
$onrConfig['cells'] = array(
	'dates' => 'booking_range_dates',
	'quantity' => 'quantity',
	'rooms' => 'rooms',
	'spots' => 'spots',
	'extra' => 'extra',
	'title' => 'title',
	'meta-title' => 'meta-title',
	'price' => 'price',
	'rates' => 'rates',
	'currency' => 'currency',
	'extra_price' => 'extra_price',
	'use_extra' => 'use_extra', // add in result rooms
	'use_guests' => 'use_guests', // add in result rooms
	'total' => 'total', // add in result rooms
	'code' => 'code',
	'icon' => 'icon',
	'position' => 'position',
	'description' => 'description',
	'meta-description' => 'meta-description',
	'conveniences' => 'conveniences',
	'content' => 'content',
	'photo' => 'photo',
	'sort' => 'sort',
	'active' => 'active',
	'name' => 'name',
	'email' => 'email',
	'phone' => 'phone',
	'comment' => 'comment',
	'booking_range' => 'booking_range',
	'adults' => 'adults',
	'children' => 'children',
	'created' => 'created',
	'author' => 'author',
	'changed' => 'changed',
	'announcement' => 'announcement',
	'location' => 'location',
	'address' => 'address',
	'php' => 'php',
	'css' => 'css',
	'js' => 'js',
	'webparts_before' => 'webparts_before',
	'webparts_after' => 'webparts_after',
	'additional_menu' => 'additional_menu',
	'noindex' => 'noindex',
	'booking' => 'booking',
	'confirm' => 'confirm',
	'payment' => 'payment',
	'signature' => 'signature',
	'attachment' => 'attachment',
	'share' => 'share',
	'allow_cancelled' => 'allow_cancelled',
	'cancelled' => 'cancelled',
	'status' => 'status',
	'paid' => 'paid',
	'status_webparts_before' => 'status_webparts_before',
	'status_webparts_after' => 'status_webparts_after',
	'confirmation_code' => 'confirmation_code',
	'payment_date' => 'payment_date',
	'location_in_page' => 'location_in_page',
	'check_in' => 'check_in',
	'check_out' => 'check_out',
	'nosearch' => 'nosearch',
	'thumbnail' => 'thumbnail',
	'articles_order' => 'articles_order',
	'notifications' => 'notifications',

	'aggregator' => 'aggregator',
	'siteslist' => 'siteslist',
	'siteslistsort' => 'siteslistsort',
	'currencies' => 'currencies',
	'result' => 'result',
	'config' => 'config'
);
$onrConfig['result'] = array(
	'limit' => 100,
	'order' => true,
	'hidden' => array(
		'author',
		'editor',
		'changed',
		'created'
	),
	'search' => array('name', 'title', 'description', 'content', 'announcement')
);
$onrConfig['children'] = array(
	'maxage' => 3
);
$onrConfig['person'] = array(
	'form' => array(
		'name' => array('type' => 'text', 'title' => 'Name', 'value' => '', 'options' => null, 'icon' => 'icon-user-circle', 'tip' => 'Contact person', 'required' => true, 'attributes' => array('data-type' => 'text')),
		'phone' => array('type' => 'phone', 'title' => 'Phone', 'value' => '', 'options' => null, 'icon' => 'icon-smartphone', 'tip' => '', 'required' => true),
		'email' => array('type' => 'email', 'title' => 'Email', 'value' => '', 'options' => null, 'icon' => 'icon-mail', 'tip' => '', 'placeholder' => 'For notification', 'required' => false),
		'comment' => array('type' => 'textarea', 'title' => 'Comment', 'value' => '', 'options' => null, 'icon' => 'icon-chat-1', 'tip' => '', 'required' => false),
		/*test*/
		/*
		'select' => array('type' => 'select', 'title' => 'Select', 'value' => '', 'options' => array(''=>'One','1'=>'Two','2'=>'Three'), 'icon' => '', 'tip' => '', 'required' => true),
		'radio' => array('type' => 'radio', 'title' => 'Radio', 'value' => '', 'options' => array(0=>'One',1=>'Two',2=>'Three'), 'icon' => 'icon-chat-1', 'tip' => '', 'required' => true),
		'hidden' => array('type' => 'hidden', 'title' => 'hidden', 'value' => '42', 'options' => null, 'icon' => 'icon-user-circle', 'tip' => '', 'required' => true),
		*/
		/**/
		'policy' => array('type' => 'checkbox', 'title' => 'I accept the terms of the privacy policy', 'value' => '', 'options' => null, 'icon' => '', 'tip' => '', 'required' => true),
	)
);
	
$maxRooms = 1;
$maxChildren = 3;
$maxAdults = 3;
$childrenAge = '1 - 14';
$minCalendarDays = 0; // first day
$maxCalendarDays = 3650; // total days
$minBookingNights = 1;
$maxBookingNights = 1000;
$todayDate = date('Y-m-d');
$minBookingDate = '';
$maxBookingDate = '';
$maxCalendarYears = 2;

$aggregatorOn = false;
$aggregatorSites = array();
$aggregatorQuery = null;

$disabledDates = 'null';

/* settings */

if (isset($onrConfig) && is_array($onrConfig) && isset($onrConfig['settings']) && is_array($onrConfig['settings'])) {
	if (isset($onrConfig['settings']['max_rooms']) && (int)$onrConfig['settings']['max_rooms'] > 0) {
		$maxRooms = (int)$onrConfig['settings']['max_rooms'];
	}
	if (isset($onrConfig['settings']['max_children']) && (int)$onrConfig['settings']['max_children'] > 0) {
		$maxChildren = (int)$onrConfig['settings']['max_children'];
	}
	if (isset($onrConfig['settings']['max_age_children']) && (int)$onrConfig['settings']['max_age_children'] > 0) {
		$onrConfig['children']['maxage'] = (int)$onrConfig['settings']['max_age_children'];
	}
	if (isset($onrConfig['settings']['max_adults'])) {
		if ((int)$onrConfig['settings']['max_adults'] > 0) { $maxAdults = (int)$onrConfig['settings']['max_adults']; }
		if ((int)$onrConfig['settings']['max_adults'] === 0) { $maxAdults = 1000; }
	}
	if (isset($onrConfig['settings']['children_age']) && onrIsRange($onrConfig['settings']['children_age'])) {
		$childrenAge = $onrConfig['settings']['children_age'];
	}
	if (isset($onrConfig['settings']['min_calendar_days']) && (int)$onrConfig['settings']['min_calendar_days'] > 0) {
		$minCalendarDays = (int)$onrConfig['settings']['min_calendar_days'];
	}
	if (isset($onrConfig['settings']['max_calendar_days']) && (int)$onrConfig['settings']['max_calendar_days'] > 0) {
		$maxCalendarDays = (int)$onrConfig['settings']['max_calendar_days'];
	}
	if (isset($onrConfig['settings']['min_booking_nights']) && (int)$onrConfig['settings']['min_booking_nights'] > 1) {
		$minBookingNights = (int)$onrConfig['settings']['min_booking_nights'];
	}
	if (isset($onrConfig['settings']['max_booking_nights']) && (int)$onrConfig['settings']['max_booking_nights'] > 0) {
		$maxBookingNights = (int)$onrConfig['settings']['max_booking_nights'];
	}
	if (isset($onrConfig['settings']['timezone']) && !empty($onrConfig['settings']['timezone']) && is_string($onrConfig['settings']['timezone'])) {
		date_default_timezone_set($onrConfig['settings']['timezone']);
		$todayDate = date('Y-m-d');
	}
	/* aggregator */
	if (isset($onrConfig['settings']['aggregator']) && (int)$onrConfig['settings']['aggregator'] > 0) {
		$aggregatorOn = true;
	}
	if ($aggregatorOn && isset($onrConfig['settings']['siteslist']) && is_array($onrConfig['settings']['siteslist']) && !onrEmpty($onrConfig['settings']['siteslist'])) {
		$aggregatorSites = $onrConfig['settings']['siteslist'];
	}
	if (empty($aggregatorSites)) { $aggregatorOn = false; }
}
if (isset($_POST['aggregator']) || isset($_POST['room_id'])) { $aggregatorOn = false; } //! if self search request

if ((int)$minCalendarDays > 0) { $minBookingDate = date('Y-m-d', strtotime("+$minCalendarDays days", time())); }
if ((int)$maxCalendarDays > 0) { $maxBookingDate = date('Y-m-d', strtotime("+$maxCalendarDays days", time())); }
$childrenAgeRange = onrToArray($childrenAge, '-');
$childrenAgeOptions = array(1,2,3,4,5,6,7);
if (isset($childrenAgeRange[0]) && isset($childrenAgeRange[1])) {
	$childrenAgeRange[0] = (int)$childrenAgeRange[0];
	$childrenAgeRange[1] = (int)$childrenAgeRange[1];
	//if ($childrenAgeRange[1] > 0) { $onrConfig['children']['maxage'] = $childrenAgeRange[1]; }
	$childrenAgeOptions = array();
	for ($age = $childrenAgeRange[0]; $age <= $childrenAgeRange[1]; $age++) { 
		$childrenAgeOptions[$age] = $age;
	}
}
foreach ($childrenAgeOptions as $iopt => $aopt) {
	if ($onrConfig['language'] == 'ru') {
		$childrenAgeOptions[$iopt] = $iopt . ' ' . onrYearsAge($iopt);
	} else {
		$childrenAgeOptions[$iopt] = $iopt . ' ' . onrTranslate('age years');
	}
}



/* aggregator */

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
	$maxRooms = 1; // !!! only one room booking request aggregator
}
if (isset($_POST['aggregator'])) { $maxRooms = 1; } // !!! only one room booking request aggregator
$onrConfig['aggregator'] = array();
$onrConfig['aggregator']['query'] = $aggregatorQuery;

function onrAggregator($query=array(), $params=array()) {
	$result = array();
	if (!is_array($query) || empty($query) || !isset($query['query']) || isset($query['query']) && !is_array($query['query']) || empty($_POST)) {
		$result['error'] = onrTranslate('No Data');
		return $result;
	}
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['aggregator']) || isset($params['config']['aggregator']) && !is_array($params['config']['aggregator'])) { $params['config']['aggregator'] = array(); }
	if (!isset($params['config']['aggregator']['query']) || isset($params['config']['aggregator']['query']) && !is_array($params['config']['aggregator']['query'])) { $params['config']['aggregator']['query'] = array(); }
	
	$result_cell = 'result';
	$rates_cell = 'rates';
	$conveniences_cell = 'conveniences';
	$currencies_cell = 'currencies';
	$config_cell = 'config';
	
	$siteslist_cell = 'siteslist';
	$sort_cell = 'siteslistsort';
	$price_cell = 'price';
	$created_cell = 'created';
	$currency_cell = 'currency';
	$title_cell = 'title';
	$description_cell = 'description';
	$location_cell = 'location';
	
	if (isset($params['config']['cells']['result']) && is_string($params['config']['cells']['result']) && !empty($params['config']['cells']['result'])) { 
		$result_cell = $params['config']['cells']['result']; 
	}
	if (isset($params['config']['cells']['rates']) && is_string($params['config']['cells']['rates']) && !empty($params['config']['cells']['rates'])) { 
		$rates_cell = $params['config']['cells']['rates']; 
	}
	if (isset($params['config']['cells']['conveniences']) && is_string($params['config']['cells']['conveniences']) && !empty($params['config']['cells']['conveniences'])) { 
		$conveniences_cell = $params['config']['cells']['conveniences']; 
	}
	if (isset($params['config']['cells']['currencies']) && is_string($params['config']['cells']['currencies']) && !empty($params['config']['cells']['currencies'])) { 
		$currencies_cell = $params['config']['cells']['currencies']; 
	}
	if (isset($params['config']['cells']['config']) && is_string($params['config']['cells']['config']) && !empty($params['config']['cells']['config'])) { 
		$config_cell = $params['config']['cells']['config']; 
	}
	
	if (isset($params['config']['cells']['siteslist']) && is_string($params['config']['cells']['siteslist']) && !empty($params['config']['cells']['siteslist'])) { 
		$siteslist_cell = $params['config']['cells']['siteslist']; 
	}
	if (isset($params['config']['cells']['siteslistsort']) && is_string($params['config']['cells']['siteslistsort']) && !empty($params['config']['cells']['siteslistsort'])) { 
		$sort_cell = $params['config']['cells']['siteslistsort']; 
	}
	if (isset($params['config']['cells']['price']) && is_string($params['config']['cells']['price']) && !empty($params['config']['cells']['price'])) { 
		$price_cell = $params['config']['cells']['price']; 
	}
	if (isset($params['config']['cells']['created']) && is_string($params['config']['cells']['created']) && !empty($params['config']['cells']['created'])) { 
		$created_cell = $params['config']['cells']['created']; 
	}
	if (isset($params['config']['cells']['currency']) && is_string($params['config']['cells']['currency']) && !empty($params['config']['cells']['currency'])) { 
		$currency_cell = $params['config']['cells']['currency']; 
	}
	if (isset($params['config']['cells']['title']) && is_string($params['config']['cells']['title']) && !empty($params['config']['cells']['title'])) { 
		$title_cell = $params['config']['cells']['title']; 
	}
	if (isset($params['config']['cells']['description']) && is_string($params['config']['cells']['description']) && !empty($params['config']['cells']['description'])) { 
		$description_cell = $params['config']['cells']['description']; 
	}
	if (isset($params['config']['cells']['location']) && is_string($params['config']['cells']['location']) && !empty($params['config']['cells']['location'])) { 
		$location_cell = $params['config']['cells']['location']; 
	}
	
	$sitesList = array();
	$sort = 1;
	if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		if (isset($params['config']['settings'][$siteslist_cell]) && !empty($params['config']['settings'][$siteslist_cell]) && is_array($params['config']['settings'][$siteslist_cell])) {
			$sitesList = $params['config']['settings'][$siteslist_cell];
		}
		if (isset($params['config']['settings'][$sort_cell]) && (int)$params['config']['settings'][$sort_cell] > 0) {
			$sort = (int)$params['config']['settings'][$sort_cell];
		}
	}
	if (!is_array($sitesList) || onrEmpty($sitesList)) {
		$result['error'] = onrTranslate('Sites list is empty');
		return $result;
	}

	$rest = '?rest&search';
	$post = '?rest&reservation';
	$pers = '?rest&person';
	$stat = '?status=';
	
	$list = array();
	$queryFltr = array(); // $params['config']['aggregator']['query']
	if (isset($_POST['location']) && is_array($_POST['location']) && !onrEmpty($_POST['location'])) {
		$queryFltr = $_POST['location'];
	}
	foreach ($sitesList as $i => $item) {
		if (!onrEmpty($item) && is_array($item) && isset($item['url_address']) && !empty($item['url_address']) && is_string($item['url_address'])) {
			if (strpos($item['url_address'], 'http') === 0) {
				if (empty($queryFltr)) {
					$list[] = $item['url_address'];
				} else {
					$add = 0;
					foreach($queryFltr as $key => $val) {
						if (isset($item[$key]) && onrTranslate($item[$key]) == $val || isset($item[$key]) && onrEmpty($val)) {
							$add++;
						}
					}
					if (count($queryFltr) == $add) { $list[] = $item['url_address']; }
				}
			}
		}
	}
	if (empty($list)) {
		$result['failure'] = onrTranslate('Not found');
		return $result;
	}
	$list = array_unique($list);
	$list = array_values($list);
	if ($sort == 2) {
		$list = onrArrayShuffle($list);
	}
	$q = $_POST;
	$q['aggregator'] = 1;
	foreach ($list as $i => $url) {
		$url = mb_trim($url, 'UTF-8');
		if (mb_substr($url, -1) != '/') { $url = $url . '/'; }
		$prm = array('request' => $q, 'url' => $url . $rest, 'method' => 'POST');
		//ag_log($prm);
		$result[$url] = onrCurl($prm);
	}
	//ag_log($result);
	//$result['error'] = onrTranslate('Not found');
	//return $result;
	
	if (empty($result)) {
		$result['error'] = onrTranslate('Not found');
		return $result;
	}
	$rooms = array();
	$conveniences = array();
	$rates = array();
	$currencies = array();
	$roomslist = array();
	$currency_item = null;
	$title_site = "";
	$description_site = "";
	$location_site = "";
	if (is_array($result) && !empty($result)) {
		foreach($result as $u => $res) {
			$currency_item = null;
			$title_site = "";
			$description_site = "";
			$location_site = "";
			if (is_array($res) && isset($res['content']) && is_array($res['content'])) {
				if (isset($res['content'][$result_cell]) && is_array($res['content'][$result_cell]) && isset($res['content'][$result_cell][0]) && is_array($res['content'][$result_cell][0]) && !onrEmpty($res['content'][$result_cell][0])) {
					if (isset($res['content'][$result_cell][0][0]) && is_array($res['content'][$result_cell][0][0]) && !onrEmpty($res['content'][$result_cell][0][0])) {
						
						if (isset($res['content'][$rates_cell]) && is_array($res['content'][$rates_cell]) && !empty($res['content'][$rates_cell])) {
							foreach($res['content'][$rates_cell] as $rid => $rate) {
								if (is_array($rate) && !empty($rate)) {
									$rates[$rid] = $rate;
								}
							}
						}
						
						if (isset($res['content'][$conveniences_cell]) && is_array($res['content'][$conveniences_cell]) && !empty($res['content'][$conveniences_cell])) {
							foreach($res['content'][$conveniences_cell] as $cid => $convenience) {
								if (is_array($convenience) && !empty($convenience)) {
									$conveniences[$cid] = $convenience;
								}
							}
						}
						
						if (isset($res['content'][$currencies_cell]) && is_array($res['content'][$currencies_cell]) && !empty($res['content'][$currencies_cell])) {
							foreach($res['content'][$currencies_cell] as $crid => $currency) {
								if (is_array($currency) && !empty($currency)) {
									$currencies[$crid] = $currency;
								}
							}
						}
						if (isset($res['content'][$config_cell]) && is_array($res['content'][$currencies_cell]) && !empty($res['content'][$config_cell])) {
							if (isset($res['content'][$config_cell][$currency_cell]) && onrIsString($res['content'][$config_cell][$currency_cell]) && !empty($res['content'][$config_cell][$currency_cell])) {
								//ag_log($res['content'][$config_cell][$currency_cell]);
								if (isset($currencies[$res['content'][$config_cell][$currency_cell]]) && is_array($currencies[$res['content'][$config_cell][$currency_cell]])) {
									$currency_item = $currencies[$res['content'][$config_cell][$currency_cell]];
								}
							}
							if (isset($res['content'][$config_cell][$title_cell]) && !empty($res['content'][$config_cell][$title_cell])) {
								$title_site = $res['content'][$config_cell][$title_cell];
							}
							if (isset($res['content'][$config_cell][$description_cell]) && !empty($res['content'][$config_cell][$description_cell])) {
								$description_site = $res['content'][$config_cell][$description_cell];
							}
							if (isset($res['content'][$config_cell][$location_cell]) && !empty($res['content'][$config_cell][$location_cell])) {
								$location_site = $res['content'][$config_cell][$location_cell];
							}
						}
						foreach($res['content'][$result_cell] as $n => $list) {
							if (is_array($list) && !empty($list)) {
								foreach($list as $c => $room) {
									if (is_array($room) && !empty($room)) {
										$list[$c]['base_url'] = strtok($u, '?');
										$list[$c]['request_url'] = $u . $post;
										$list[$c]['search_url'] = $u . $rest;
										$list[$c]['person_url'] = $u . $pers;
										$list[$c]['status_url'] = $u . $stat;
										$list[$c]['currency_item'] = $currency_item;
										$list[$c]['title_site'] = $title_site;
										$list[$c]['description_site'] = $description_site;
										$list[$c]['location_site'] = $location_site;
									} else {
										unset($list[$c]);
									}
								}
								if (!empty($list)) {
									$list = array_values($list);
									if (!isset($rooms[$n])) {
										$rooms[$n] = $list;
									} else {
										$rooms[$n] = array_merge($rooms[$n], $list);
									}
								}
							}
						}
					}
				}
			}
		}
	}
	if (is_array($rooms) && isset($rooms[0]) && is_array($rooms[0]) && $sort > 1) {
		$sortRooms = array();
		if ($sort == 2) {
			foreach($rooms as $c => $column) {
				$sortRooms[$c] = onrArrayShuffle($column, true);
			}
		}
		if ($sort == 3) {
			foreach($rooms as $c => $column) {
				$sortRooms[$c] = onrMultisort($column, $price_cell, true);
			}
		}
		/*
		if ($sort == 4) {
			foreach($rooms as $c => $column) {
				$sortRooms[$c] = onrMultisort($column, $created_cell, false);
			}
		}
		*/
		$rooms = $sortRooms;
		$sortRooms = null;
	}
	$result = array();
	$result = $query;
	$result[$result_cell] = $rooms;
	$result[$rates_cell] = $rates;
	$result[$conveniences_cell] = $conveniences;
	$result[$currencies_cell] = $currencies;
	$result[$config_cell] = $params['config'];
	
	return $result;
}



/* booking functions */



function onrDisabledDates($db=array(), $params=array(), $themeConf=array()) {
	$res = 'null';
	$roomPageKey = 'room';
	if (!is_array($themeConf)) { $themeConf = array(); }
	if (isset($themeConf['pages']) && is_array($themeConf['pages'])) {
		if (isset($themeConf['pages']['rooms']) && is_array($themeConf['pages']['rooms']) && isset($themeConf['pages']['rooms']['key']) && onrIsString($themeConf['pages']['rooms']['key']) && !empty($themeConf['pages']['rooms']['key'])) {
			$roomPageKey = $themeConf['pages']['rooms']['key'];
		}
	}
	$roomID = false;
	if (isset($_GET[$roomPageKey]) && onrIsString($_GET[$roomPageKey]) && !onrEmpty($_GET[$roomPageKey])) {
		$roomID = $_GET[$roomPageKey];
	}
	if (!$roomID) { return $res; }
	if (!is_array($db)) { return $res; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	
	$cellActive = 'active';
	$cellRooms = 'rooms';
	$cellBookingDates = 'booking_range_dates';
	$cellCheckIn = 'check_in';
	$cellCheckOut = 'check_out';
	
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$cellActive = $params['config']['cells']['active']; 
	}
	if (isset($params['config']['cells']['rooms']) && is_string($params['config']['cells']['rooms']) && !empty($params['config']['cells']['rooms'])) { 
		$cellRooms = $params['config']['cells']['rooms']; 
	}
	if (isset($params['config']['cells']['booking_range_dates']) && is_string($params['config']['cells']['booking_range_dates']) && !empty($params['config']['cells']['booking_range_dates'])) { 
		$cellBookingDates = $params['config']['cells']['booking_range_dates']; 
	}
	if (isset($params['config']['cells']['check_in']) && is_string($params['config']['cells']['check_in']) && !empty($params['config']['cells']['check_in'])) { 
		$cellCheckIn = $params['config']['cells']['check_in']; 
	}
	if (isset($params['config']['cells']['check_out']) && is_string($params['config']['cells']['check_out']) && !empty($params['config']['cells']['check_out'])) { 
		$cellCheckOut = $params['config']['cells']['check_out']; 
	}
	
	$tableOrders = false;
	$tableRooms = 'rooms';

	if (isset($params['config']['tables']['orders']) && onrIsString($params['config']['tables']['orders']) && !empty($params['config']['tables']['orders'])) {
		$tableOrders = $prefix . $params['config']['tables']['orders'];
	}
	if (isset($params['config']['tables']['rooms']) && onrIsString($params['config']['tables']['rooms']) && !empty($params['config']['tables']['rooms'])) {
		$tableRooms = $prefix . $params['config']['tables']['rooms'];
	}
	
	if (!$tableOrders) { return $res; }
	
	$room = onrGetQueryData($db, $params, "SELECT * FROM `" . $tableRooms . "` WHERE id='" . $roomID . "'");
	//if (!is_array($room)) { return $res; }
	//if (isset($room['error']) && !empty($room['error']) || !isset($room[0]) || isset($room[0]) && !is_array($room[0])) { return $res; }
	//if (empty($room[0]))  { return $res; }
	$quantityCell = "quantity";
	if (isset($params['config']['cells']['quantity']) && is_string($params['config']['cells']['quantity']) && !empty($params['config']['cells']['quantity'])) { 
		$quantityCell = $params['config']['cells']['quantity']; 
	}
	$quantity = 1;
	if (is_array($room) && isset($room[0]) && is_array($room[0]) && isset($room[0][$quantityCell])) { $quantity = (int)$room[0][$quantityCell]; }
	
	$days = 730;
	$today = date('Y-m-d') . ' 00:00:00';
	$today = strtotime($today);
	$until = strtotime("+$days days", $today); //ag_log(date('d.m.Y H:i:s', $today) . ' - ' . date('d.m.Y H:i:s', $until));

	if (!$quantity) {
		$start = date('d.m.Y', $today);
		$end = date('d.m.Y', $until);
		$per = onrDatesPeriod($start . ' - ' . $end, ' - ');
		$res = json_encode($per, JSON_UNESCAPED_SLASHES); 
		return $res;
	}
	
	$froom = "json_contains(`" . $cellRooms . "`, json_array('" . $roomID . "'))";
	
	$ordersQuery = "SELECT * FROM `" . $tableOrders . "` WHERE " . $froom . ' AND `' . $cellCheckIn . '` >= ' . $today . ' AND ' . '`' . $cellCheckOut . '` <= ' . $until . ' AND ' . $cellActive . '=1';
	
	$orders = onrGetQueryData($db, $params, $ordersQuery); //ag_log($orders);
	
	if (!is_array($orders)) { return $res; }
	if (isset($orders['error'])) { return $res; }
	
	$dates = '';
	$c = 0;
	foreach($orders as $i => $item) {
		if (is_array($item) && isset($item[$cellBookingDates]) && is_string($item[$cellBookingDates]) && !empty($item[$cellBookingDates])) {
			
			/* remove first date */
			$a = explode(',', $item[$cellBookingDates]);
			array_shift($a);
			$item[$cellBookingDates] = implode(',', $a);
			
			if (!$c) { 
				$dates .= $item[$cellBookingDates];
			} else {
				$dates .= ',' . $item[$cellBookingDates];
			}
			$c++;
		}
	}
	if (empty($dates)) { return $res; }
	
	$a = array();
	
	if ($quantity == 1) {
		$a = onrToArray($dates, ',');
	} else {
		$b = explode(',', $dates);  //ag_log($b);
		$rep = array_filter(array_count_values($b), function($val){ return $val > 1; }); //ag_log($rep);
		foreach($rep as $dt => $q) {
			if ($q >= $quantity) {
				$a[] = $dt;
			}
		}
	}
	/* one intermediate date disabled */
	sort($a);
	foreach ($a as $n => $d) {
		if ($i + 1 < count($a)) {
			$t = strtotime($d);
			$t = strtotime("+2 days", $t);
			$b = strtotime($a[$n + 1]);
			if ($t == $b) {
				$p = strtotime("-1 days", $b);
				$p = date('Y-m-d', $p);
				array_push($a, $p);
			}
		}
	}
	$res = json_encode($a, JSON_UNESCAPED_SLASHES); 
	return $res;
}// onrDisabledDates



function onrCheckDates($result=array(), $min='', $max='', $minDays=0, $maxDays=0) {
	if (!$result || !is_array($result)) {
		return array('error' => onrTranslate('No Data'));
	}
	if ($min && !onrCheckDate($min)) { $min = false; }
	if ($max && !onrCheckDate($max)) { $max = false; }
	if ((int)$minDays <= 0) { $minDays = false; } else { $minDays = (int)$minDays; }
	if ((int)$maxDays <= 0) { $maxDays = false; } else { $maxDays = (int)$maxDays; }
	if (!isset($result['query']['date']) || isset($result['query']['date']) && onrEmpty($result['query']['date']) || isset($result['query']['date']) && !is_array($result['query']['date'])) {
		$result['failure'] = onrTranslate('Dates are not specified');
	} else if (sizeof($result['query']['date']) != 2) {
		$result['failure'] = onrTranslate('Two dates must be specified');
	} else {
		$a = array();
		$c = 0;
		foreach ($result['query']['date'] as $di => $dv) {
			if (onrEmpty($dv)) {
				if ($c > 0) {
					$result['failure'] = onrTranslate('Dates are not specified');
				} else {
					$result['failure'] = onrTranslate('Two dates must be specified');
				}
			} else {
				if (!onrCheckDate($dv)) {
					$result['error'] = onrTranslate('The value is not a date');
					break;
				}
				if (strtotime($dv . ' 23:59:59') < time()) {
					$result['failure'] = onrTranslate('The dates should not be earlier than today');
					break;
				}
				if ($min && strtotime($dv . ' 23:59:59') < strtotime($min)) {
					$result['failure'] = onrTranslate('Not a valid date') . ' ' . $dv;
					break;
				}
				if ($max && strtotime($dv) > strtotime($max)) {
					$result['failure'] = onrTranslate('Not a valid date') . ' ' . $dv;
					break;
				}
				$a[$c] = strtotime($dv);
			}
			$c++;
		}
		if (!isset($result['error']) && !isset($result['failure']) && isset($a[0]) && isset($a[1])) {
			$result['query']['date'] = array();
			$s = $a[0];
			$e = $a[1];
			if ($s == $e) {
				$result['failure'] = onrTranslate('The dates don`t have to be the same');
			}
			if ($s > $e) {
				$result['query']['date'][0] = date('Y-m-d', $e);
				$result['query']['date'][1] = date('Y-m-d', $s);
			} else {
				$result['query']['date'][0] = date('Y-m-d', $s);
				$result['query']['date'][1] = date('Y-m-d', $e);
			}
			$days = onrDatesPeriod($result['query']['date'][0] . ' - ' . $result['query']['date'][1], ' - ');
			
			$result['days'] = $days;
			$result['nights'] = sizeof($days) - 1;
			
			if ($minDays && $result['nights'] < $minDays) {
				$result['failure'] = onrTranslate('The number of nights must be at least') . ' ' . $minDays;
			}
			if ($maxDays && $result['nights'] > $maxDays) {
				$result['failure'] = onrTranslate('Exceeded the maximum number of nights') . ' ' . $maxDays;
			}
		}
	}
	return $result;
}



function onrGetPostData($maxRooms=0, $maxAdults=0, $maxChildren=0, $childrenAgeRange=array(), $minBookingDate=false, $maxBookingDate=false, $minBookingNights=0, $maxBookingNights=0) {
	$result = array();
	if (!empty($_POST)) { 
		$result['query'] = clearQueryValues($_POST, true);
	}
	/* check query */
	if (!isset($result['query']) || isset($result['query']) && onrEmpty($result['query']) || isset($result['query']) && !is_array($result['query'])) {
		$result['error'] = onrTranslate('No Data');
	}
	/* date */
	$result = onrCheckDates($result, $minBookingDate, $maxBookingDate, $minBookingNights, $maxBookingNights);
	/*guests*/
	if (!isset($result['query']['adults']) || isset($result['query']['adults']) && onrEmpty($result['query']['adults']) || isset($result['query']['adults']) && !is_array($result['query']['adults']) || isset($result['query']['adults']) && is_array($result['query']['adults']) && !isset($result['query']['adults'][0])) {
		$result['error'] = onrTranslate('The number of guests is not specified');
	} else {
		foreach($result['query']['adults'] as $n => $v) {
			if ((int)$v <= 0) {
				$result['failure'] = onrTranslate('The number of guests is not specified');
			}
			if ($maxAdults && (int)$v > $maxAdults) {
				$result['failure'] = onrTranslate('The number of adults is more than can be accommodated in the room');
			}
			if ($maxChildren && isset($result['query']['children']) && is_array($result['query']['children']) && isset($result['query']['children'][$n])) {
				if (is_array($result['query']['children'][$n]) && sizeof($result['query']['children'][$n]) > $maxChildren) {
					$result['failure'] = onrTranslate('The number of children is more than can be accommodated in the room');
				}
				if (is_array($result['query']['children'][$n]) && !onrEmpty($result['query']['children'][$n]) && isset($childrenAgeRange[0]) && isset($childrenAgeRange[1])) {
					foreach ($result['query']['children'][$n] as $chld => $age) {
						if ((int)$age < (int)$childrenAgeRange[0] || (int)$age > (int)$childrenAgeRange[1]) {
							$result['failure'] = onrTranslate('The child`s age does not fall within the range') . ' ' . $childrenAgeRange[0] . ' - ' . $childrenAgeRange[1];
						}
					}
				}
				if (!is_array($result['query']['children'][$n]) && (int)$result['query']['children'][$n] > $maxChildren) { /*!*/
					$result['failure'] = onrTranslate('The number of children is more than can be accommodated in the room');
				}
			}
		}
		$result['rooms'] = sizeof($result['query']['adults']);
		if ($maxRooms && $result['rooms'] > $maxRooms) {
			$result['failure'] = onrTranslate('The allowed number of rooms has been exceeded');
		}
	}
	if (isset($result['error']) || isset($result['failure'])) { /**/ }
	return $result;
}



function findWebp($img='') {
	if (onrEmpty($img) || !is_string($img)) { return ''; }
	$img = relativePath($img);
	$ext = onrExt($img);
	if ($ext != 'webp') {
		$webpImage = str_replace('.' . $ext, '.webp', $img);
		if (file_exists($webpImage)) { $img = $webpImage; }
	}
	return $img;
}



function getOtherSizeImage($orig='', $path='', $webp=false) {
	if (onrEmpty($orig) || !is_string($orig)) { return ''; }
	if (onrEmpty($path) || !onrIsString($path)) { return $orig; }
	$orig = relativePath($orig);
	if ($webp) {
		$orig = findWebp($orig);
	}
	$a = explode(OR_DIRECTORY_SEPARATOR, $orig);
	$i = array_pop($a);
	if (onrEmpty($i)) { return $orig; }
	$path = correctDirPath($path);
	if (file_exists($path . $i)) { return $path . $i; }
	$u = '';
	foreach($a as $n => $p) {
		$u = str_replace($p . OR_DIRECTORY_SEPARATOR, $path, $orig);
		if (file_exists($u)) { return $u; }
	}
	return $orig;
}// getOtherSizeImage



function onrItemStrings($item=array(), $params=array()) {
	$res = array();
	$rbr = '[~BR~]';
	if (isset($params['replaces']) && isset($params['replaces']['br']) && !empty($params['replaces']['br']) && is_string($params['replaces']['br'])) {
		$rbr = $params['replaces']['br'];
	}
	foreach($item as $key => $val) {
		if (is_array($val)) {
			$res[$key] = onrItemStrings($val, $params=array());
		} else {
			$val = onrLineBreak($val, true, $rbr);
			$res[$key] = $val;
		}
	}
	return $res;
}// onrItemStrings



function onrShowItemContent($item=array(), $params=array()) {
	if (!is_array($item) || onrEmpty($item)) { return null; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['result']) || isset($params['config']['result']) && !is_array($params['config']['result'])) { $params['config']['result'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['catalogs']) || isset($params['catalogs']) && !is_array($params['catalogs'])) { $params['catalogs'] = array(); }
	$webp = false;
	if (isset($_SESSION['bk_webp'])) { $webp = $_SESSION['bk_webp']; }
	$res = onrItemStrings($item, $params);
	$cell = 'photo';
	$cellThumbnail = 'thumbnail';
	$cellContent = 'content';
	$middle = 'middle';
	$replaceUrl = '';
	if (isset($params['replaces']) && is_array($params['replaces']) && isset($params['replaces']['url']) && onrIsString($params['replaces']['url'])) {
		$replaceUrl = $params['replaces']['url'];
	}
	if (isset($params['catalogs']['middle']) && onrIsString($params['catalogs']['middle'])) {
		$middle = $params['catalogs']['middle'];
	}
	if (isset($params['config']['cells']['photo']) && is_string($params['config']['cells']['photo']) && !empty($params['config']['cells']['photo'])) { 
		$cell = $params['config']['cells']['photo']; 
	}
	if (isset($params['config']['cells']['thumbnail']) && is_string($params['config']['cells']['thumbnail']) && !empty($params['config']['cells']['thumbnail'])) { 
		$cellThumbnail = $params['config']['cells']['thumbnail']; 
	}
	if (isset($params['config']['cells']['content']) && is_string($params['config']['cells']['content']) && !empty($params['config']['cells']['content'])) { 
		$cellContent = $params['config']['cells']['content']; 
	}
	if (isset($res[$cellContent]) && !onrEmpty($res[$cellContent])) {
		if (is_array($res[$cellContent])) {
			foreach($res[$cellContent] as $l => $content) {
				if (is_string($content)) { 
					$res[$cellContent][$l] = onrAbsoluteUrl($content, $params);
				}
			}
		} else {
			$res[$cellContent] = onrAbsoluteUrl($res[$cellContent], $params);
		}
	}
	$resThumbnail = null;
	if (isset($res[$cellThumbnail]) && !empty($res[$cellThumbnail]) && is_array($res[$cellThumbnail]) && isset($res[$cellThumbnail]['src']) && is_string($res[$cellThumbnail]['src']) && !empty($res[$cellThumbnail]['src'])) {
		$resThumbnail = array();
		$resThumbnail[0] = $res[$cellThumbnail];
		$temp = $res[$cellThumbnail];
		$temp['src'] = onrAbsoluteUrl($temp['src'], $params);
		if ($webp) { $temp['src'] = findWebp($temp['src']); }
		$temp['middle'] = getOtherSizeImage($temp['src'], $middle, $webp);
		if (!empty($temp['middle'])) { $temp['middle'] = onrAbsoluteUrl($replaceUrl . $temp['middle'], $params); }
		$temp['version'] = fileVersion($temp['src']);
		$res[$cellThumbnail] = array();
		$res[$cellThumbnail][0] = $temp;
	}
	if (!isset($res[$cell]) || isset($res[$cell]) && onrEmpty($res[$cell])) { 
		if (!empty($resThumbnail)) {
			$res[$cell] = $resThumbnail;
		}
	}
	if (!isset($res[$cell]) || isset($res[$cell]) && onrEmpty($res[$cell])) { 
		return $res; 
	}
	if (is_string($res[$cell])) {
		$photo = onrAbsoluteUrl($res[$cell], $params);
		if ($webp) { $photo = findWebp($photo); }
		$midurl = getOtherSizeImage($photo, $middle, $webp);
		if (!empty($midurl)) { $midurl = onrAbsoluteUrl($replaceUrl . $midurl, $params); }
		$res[$cell] = array(
			0 => array('src' => $photo, 'middle' => $midurl, 'version' => fileVersion($photo))
		);
		return $res;
	}
	if (is_array($res[$cell])) {
		foreach ($res[$cell] as $i => $photo) {
			if (isset($photo['src']) && is_string($photo['src'])) {
				$res[$cell][$i]['src'] = onrAbsoluteUrl($photo['src'], $params);
				if ($webp) { $res[$cell][$i]['src'] = findWebp($res[$cell][$i]['src']); }
				$res[$cell][$i]['middle'] = getOtherSizeImage($res[$cell][$i]['src'], $middle, $webp);
				if (!empty($res[$cell][$i]['middle'])) { 
					$res[$cell][$i]['middle'] = onrAbsoluteUrl($replaceUrl . $res[$cell][$i]['middle'], $params); 
				}
				$res[$cell][$i]['version'] = fileVersion($res[$cell][$i]['src']);
			} else {
				unset($res[$cell][$i]);
			}
		}
	}
	//onrAbsoluteUrl
	return $res;
}// onrShowItemContent



function onrResultItems($result=array(), $params=array()) {
	if (!is_array($result)) { return null; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['result']) || isset($params['config']['result']) && !is_array($params['config']['result'])) { $params['config']['result'] = array(); }
	$res = $result;
	$hidden = array();
	if (isset($params['config']['result']['hidden']) && is_array($params['config']['result']['hidden']) && !empty($params['config']['result']['hidden'])) {
		$hidden = $params['config']['result']['hidden'];
	}
	foreach($res as $i => $item) {
		if (!empty($hidden)) {
			foreach($hidden as $j => $req) {
				if (isset($item[$req])) { unset($item[$req]); }
			}
		}
		$res[$i] = onrShowItemContent($item, $params);
	}
	return $res;
}// onrResultItems



function onrGetBookResult($db=array(), $params=array(), $post=array()) {
	$res = array();
	if (!is_array($params)) { $params = array(); }
	if (!is_array($post)) { $post = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['result']) || isset($params['config']['result']) && !is_array($params['config']['result'])) { $params['config']['result'] = array(); }
	if (!isset($params['catalogs']) || isset($params['catalogs']) && !is_array($params['catalogs'])) { $params['catalogs'] = array(); }
	$res = $post;
	if (isset($_SESSION['bk_result']) && is_array($_SESSION['bk_result']) && isset($_SESSION['bk_result']['person']) && is_array($_SESSION['bk_result']['person'])) { $res['person'] = $_SESSION['bk_result']['person']; }
	if (empty($post)) { 
		$res['error'] = onrTranslate('No query data');
		return $res;
	}
	if (isset($post['error']) || isset($post['failure'])) { return $res; }
	$queryRoomsSpots = array();
	if (!isset($res['query']) || isset($res['query']) && !is_array($res['query'])) {
		$res['error'] = onrTranslate('There is no data on the number of guests');
		return $res;
	}
	if (isset($res['query']['adults']) && is_array($res['query']['adults'])) {
		foreach($res['query']['adults'] as $n => $a) {
			if ((int)$a) {
				$queryRoomsSpots[] = (int)$a;
			}
		}
	}
	if (empty($queryRoomsSpots)) {
		$res['error'] = onrTranslate('There is no data on the number of guests');
		return $res;
	}
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	$tableRooms = '';
	$tableOrders = '';
	if (isset($params['config']['tables']['rooms']) && onrIsString($params['config']['tables']['rooms']) && !empty($params['config']['tables']['rooms'])) {
		$tableRooms = $prefix . $params['config']['tables']['rooms'];
	}
	if (isset($params['config']['tables']['orders']) && onrIsString($params['config']['tables']['orders']) && !empty($params['config']['tables']['orders'])) {
		$tableOrders = $prefix . $params['config']['tables']['orders'];
	}
	if (!$tableRooms || !$tableOrders) {
		$res['error'] = onrTranslate('Error');
		return $res;
	}
	$orders = array();
	$days = array();
	$daysStr = '';
	$cell = 'booking_range_dates';
	$active = 'active';
	$currency = 'currency';
	if (isset($params['config']['cells']['dates']) && is_string($params['config']['cells']['dates']) && !empty($params['config']['cells']['dates'])) { 
		$cell = $params['config']['cells']['dates']; 
	}
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active']; 
	}
	if (isset($params['config']['cells']['currency']) && is_string($params['config']['cells']['currency']) && !empty($params['config']['cells']['currency'])) { 
		$currency = $params['config']['cells']['currency']; 
	}
	if (isset($post['days']) && is_array($post['days']) && !empty($post['days'])) {
		$days = $post['days'];
		$days = array_diff($days, array(''));
		$res['query']['days'] = $days;
		array_pop($res['query']['days']); // to db no last date
		
		/* first and last day for query */
		
		if (count($days) > 2) { 
			//$days = array_slice($days, 1, -1); // no first 
			array_pop($days);
		} else {
			if (isset($days[0])) { // 1?
				$ds = $days[0];
				$days = array($ds);
			}
		}
		
		/* last day is left */
		
		$s = 'WHERE';
		foreach ($days as $i => $d) {
			if (!onrEmpty($d)) { 
				$daysStr .= $s . " " . $cell . " LIKE '%" . $d . "%' AND " . $active . "=1 ";
			}
			if ($s == 'WHERE' || $s == 'OR') { $s = 'OR'; }
		}
		if (!empty($daysStr)) { $daysStr = substr($daysStr, 0, -1); }
	}
	if (empty($daysStr)) {
		$res['failure'] = onrTranslate('Dates error');
		return $res;
	}
	$ordersQuery = "SELECT * FROM `" . $tableOrders . "` " . $daysStr;
	$orders = onrGetQueryData($db, $params, $ordersQuery);
	//$res['query']['mysql'] = $ordersQuery;
	//$res['orders'] = $orders;
	$rooms = array();
	$roomsCell = 'rooms';
	if (isset($params['config']['cells']['rooms']) && onrIsString($params['config']['cells']['rooms']) && !empty($params['config']['cells']['rooms'])) {
		$roomsCell = $params['config']['cells']['rooms'];
	}
	if (is_array($orders) && !empty($orders) && !isset($orders['error'])) {
		foreach ($orders as $j => $o) {
			if (isset($o[$roomsCell]) && is_array($o[$roomsCell]) && !empty($o[$roomsCell])) {
				foreach ($o[$roomsCell] as $n => $rid) {
					if (!isset($rooms[$rid])) { $rooms[$rid] = 0; }
					$rooms[$rid]++;
				}
			}
		}
	}
	$roomsData = array();
	$roomsNotID = '';
	foreach ($rooms as $id => $q) {
		$roomsNotID .= "'" . $id . "',"; 
	}
	if (!empty($roomsNotID)) { 
		$roomsNotID = substr($roomsNotID, 0, -1); 
		if (strpos($roomsNotID, ',') !== false) {
			$roomsQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id IN (" . $roomsNotID . ")";
		} else {
			$roomsNotID = str_replace("'", '', $roomsNotID);
			$roomsQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id='" . $roomsNotID . "'";
		}
		$roomsData = onrGetQueryData($db, $params, $roomsQuery);
	}
	//$res['quantity'] = $rooms;
	//$res['rooms'] = $roomsData;
	$exclude = array();
	$q = 1;
	$quantityCell = 'quantity';
	if (isset($params['config']['cells']['quantity']) && onrIsString($params['config']['cells']['quantity']) && !empty($params['config']['cells']['quantity'])) {
		$quantityCell = $params['config']['cells']['quantity'];
	}
	if (!isset($roomsData['error'])) {
		foreach ($roomsData as $k => $r) {
			if (isset($r[$quantityCell]) && (int)$r[$quantityCell]) { $q = (int)$r[$quantityCell]; }
			if (isset($r['id']) && onrIsString($r['id']) && isset($rooms[$r['id']])) {
				if ((int)$rooms[$r['id']] >= $q) { $exclude[$r['id']] = 1; }
			}
		}
	}
	//$res['exclude'] = $exclude;
	$roomsNotID = '';
	if (!empty($exclude)) {
		foreach ($exclude as $id => $q) {
			$roomsNotID .= "'" . $id . "',"; 
		}
	}
	if (!empty($roomsNotID)) { $roomsNotID = substr($roomsNotID, 0, -1); }
	$resultQuery = '';
	$resultRooms = array();
	$spotsCell = 'spots';
	$extraCell = 'extra';
	$use_extra = 'use_extra';
	$use_guests = 'use_guests';
	$sortQ = '';
	$order = false;
	if (isset($params['config']['result']['order'])) {
		$order = $params['config']['result']['order'];
	}
	//order by sort
	if (isset($params['config']['cells']['sort']) && onrIsString($params['config']['cells']['sort']) && !empty($params['config']['cells']['sort'])) {
		if ($order) { 
			$sortQ = ' ORDER BY ' . $params['config']['cells']['sort'] . ' DESC '; 
		} else {
			$sortQ = ' ORDER BY ' . $params['config']['cells']['sort'] . ' ';
		}
	}
	//order by price
	if (isset($params['config']['cells']['price']) && onrIsString($params['config']['cells']['price']) && !empty($params['config']['cells']['price'])) {
		if ($order) { 
			$sortQ = ' ORDER BY ' . $params['config']['cells']['price'] . ' ';
		} else {
			$sortQ = ' ORDER BY ' . $params['config']['cells']['price'] . ' DESC '; 
		}
	}
	if (isset($params['config']['cells']['spots']) && onrIsString($params['config']['cells']['spots']) && !empty($params['config']['cells']['spots'])) {
		$spotsCell = $params['config']['cells']['spots'];
	}
	if (isset($params['config']['cells']['extra']) && onrIsString($params['config']['cells']['extra']) && !empty($params['config']['cells']['extra'])) {
		$extraCell = $params['config']['cells']['extra'];
	}
	if (isset($params['config']['cells']['use_extra']) && is_string($params['config']['cells']['use_extra']) && !empty($params['config']['cells']['use_extra'])) { 
		$use_extra = $params['config']['cells']['use_extra']; 
	}
	if (isset($params['config']['cells']['use_guests']) && is_string($params['config']['cells']['use_guests']) && !empty($params['config']['cells']['use_guests'])) { 
		$use_guests = $params['config']['cells']['use_guests']; 
	}
	$limit = 10;
	$maxage = 3;
	if (isset($params['config']['result']['limit']) && (int)$params['config']['result']['limit'] > 1) {
		$limit = (int)$params['config']['result']['limit'];
	}
	if (isset($params['config']['children']['maxage']) && (int)$params['config']['children']['maxage'] > 1) {
		$maxage = (int)$params['config']['children']['maxage'];
	}
	$roomsCount = count($queryRoomsSpots);
	$excludeRoomsColumn = '';
	$findRooms = array();
	$findRoomsCount = array();
	
	if (!isset($res['query']) || !is_array($res['query'])) { $res['query'] = array(); }
	if (!isset($res['query']['adults']) || !is_array($res['query']['adults'])) { $res['query']['adults'] = array(); }
	
	$oneRoom = false;
	if (isset($_GET['room_id']) && !onrEmpty($_GET['room_id']) && onrIsString($_GET['room_id'])) {
		$oneRoom = $_GET['room_id'];
	}
	if (!function_exists(base64_decode('b25yRmlsaW4='))) { return $res; }
	
	foreach ($queryRoomsSpots as $x => $guests) {
		//if ($x > 0) { } 
		$children = 0;
		$extra = 0;
		if (isset($res['query']['children']) && is_array($res['query']['children']) && isset($res['query']['children'][$x]) && is_array($res['query']['children'][$x])) {
			foreach($res['query']['children'][$x] as $c => $age) {
				if ((int)$age > $maxage) {
					$extra++;
				} else {
					$children++;
				}
			}
		}
		$resultRooms[$x] = null;
		$resultData = null;
		$resultQuery = '';
		if (!empty($oneRoom)) {
			$stop = false;
			/* one room */
			$newGuests = $guests + $extra;
			if (!empty($roomsNotID)) { 
				$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
				$resultQuery .= " AND " . $spotsCell . " >= " . $newGuests . " AND " . $active . "=1";
				$resultQuery .= $sortQ . " LIMIT " . $limit;
			} else {
				$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
				$resultQuery .= " WHERE " . $spotsCell . " >= " . $newGuests . " AND " . $active . "=1";
				$resultQuery .= $sortQ . " LIMIT " . $limit;
			}
			$extraRoom = null;
			$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => 0, $use_guests => $newGuests));
			if (is_array($resultData)) {
				foreach ($resultData as $num => $r) {
					if (is_array($r) && isset($r['id']) && $r['id'] == $_GET['room_id']) {
						$stop = true;
						break;
					}
				}
			}
			//ag_log($resultData); // $_GET['room_id']
			// extra beds 
			if (empty($stop)) {
				$resultQuery = '';
				$newExtra = 1;
				$newGuests = $guests - 1;
				if ($extra > 0) { 
					$newExtra = $extra;
					$newGuests = $guests;
				}
				if (!empty($roomsNotID)) {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " >= " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " >= " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$extraRoom = null;
				if (!isset($res['query']) || !is_array($res['query'])) { $res['query'] = array(); }
				if (!isset($res['query']['adults']) || !is_array($res['query']['adults'])) { $res['query']['adults'] = array(); }
				$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $newExtra, $use_guests => $newGuests));
			}
		}
		
		/* normal */
		
		if (empty($resultData) || !empty($resultData) && isset($resultData['error'])) {
			/* 1 round */
			$resultQuery = '';
			if (!empty($roomsNotID)) {
				$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
				$resultQuery .= " AND " . $spotsCell . " = " . $guests . " AND " . $extraCell . " >= " . $extra . " AND " . $active . "=1";
				$resultQuery .= $sortQ . " LIMIT " . $limit;
			} else {
				$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
				$resultQuery .= " WHERE " . $spotsCell . " = " . $guests . " AND " . $extraCell . " >= " . $extra . " AND " . $active . "=1";
				$resultQuery .= $sortQ . " LIMIT " . $limit;
			}
			$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $extra, $use_guests => $guests));
			if (isset($resultData['error'])) { $resultData = null; }
			
			/* add rooms of minus 1 guest and plus 1 extra */
			if ($extra == 0 && $guests > 1 && $roomsCount < 2) { // && $roomsCount < 2 ???
				$resultQuery = '';
				$newExtra = 1;
				$newGuests = $guests - 1;
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1"; 
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $newExtra, $use_guests => $newGuests));
				if (isset($resData['error'])) { $resData = null; }
				if (!empty($resData) && empty($resultData)) { $resultData = $resData; }
				if (!empty($resData) && !empty($resultData) && $resData != $resultData) { 
					$resultData = array_merge($resultData, $resData); 
				}
			}
			
			/* add rooms of plus extra to guest */
			if ($extra > 0 && $roomsCount < 2) {
				$resultQuery = '';
				$newGuests = $guests + $extra;
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " = " . $newGuests . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => 0, $use_guests => $newGuests));
				if (isset($resData['error'])) { $resData = null; }
				if (!empty($resData) && empty($resultData)) { $resultData = $resData; }
				if (!empty($resData) && !empty($resultData) && $resData != $resultData) { 
					$resultData = array_merge($resultData, $resData); 
				}	
			}
			
			/* add rooms of plus extra to guest */
			/*
			if ($guests > 1 && $extra == 0 && $roomsCount > 1) {
				$resultQuery = '';
				$newExtra = 1;
				$newGuests = $guests - 1;
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1"; 
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $newExtra, $use_guests => $newGuests));
				if (isset($resData['error'])) { $resData = null; }
				if (!empty($resData) && empty($resultData)) { $resultData = $resData; }
				if (!empty($resData) && !empty($resultData) && $resData != $resultData) { 
					$resultData = array_merge($resultData, $resData); 
				}
			}
			*/
			
			/* add rooms of minus 1 guest and plus 1 extra */
			if (empty($resultData) || !empty($resultData) && isset($resultData['error'])) {
				if ($extra == 0 && $guests > 1 && $roomsCount < 3) { // && $roomsCount < 3 ???
					$resultQuery = '';
					$newExtra = 1;
					$newGuests = $guests - 1;
					if (!empty($roomsNotID)) { 
						$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
						$resultQuery .= " AND " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1"; 
						$resultQuery .= $sortQ . " LIMIT " . $limit;
					} else {
						$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
						$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
						$resultQuery .= $sortQ . " LIMIT " . $limit;
					}
					$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $newExtra, $use_guests => $newGuests));
				}
			}
			
			/* 2 round */
			if (empty($resultData) || !empty($resultData) && isset($resultData['error']) && $guests != $extra) {
				$resultQuery = '';
				$newGuests = $guests - 1;
				$newExtra = 1;
				if ($extra > 0) { // Inverse
					$newGuests = $extra;
					$newExtra = $guests;
				}
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1"; 
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $newExtra, $use_guests => $newGuests));
			}
			
			/* 3 round */
			if (empty($resultData) || !empty($resultData) && isset($resultData['error']) && $extra > 1) {
				$resultQuery = '';
				$newGuests = $guests + 1;
				$newExtra = $extra - 1;
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1"; 
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $extraCell . " >= " . $newExtra . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_extra => $newExtra, $use_guests => $newGuests));
			}
			
			/* 4 round */
			if (empty($resultData) || !empty($resultData) && isset($resultData['error'])) {
				$resultQuery = '';
				$plusExtra = 1;
				if ($extra) { 
					$plusExtra = $extra;
				}
				$newGuests = $guests + $plusExtra;
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " = " . $newGuests  . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " = " . $newGuests . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_guests => $newGuests));
			}
			
			/* 5 round */
			if (empty($resultData) || !empty($resultData) && isset($resultData['error'])) {
				$resultQuery = '';
				$newGuests = $guests + $extra;
				if (!empty($roomsNotID)) { 
					$resultQuery = "SELECT * FROM `" . $tableRooms . "` WHERE id NOT IN (" . $roomsNotID . ")";
					$resultQuery .= " AND " . $spotsCell . " >= " . $newGuests . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				} else {
					$resultQuery = "SELECT * FROM `" . $tableRooms . "`";
					$resultQuery .= " WHERE " . $spotsCell . " >= " . $newGuests . " AND " . $active . "=1";
					$resultQuery .= $sortQ . " LIMIT " . $limit;
				}
				$resultData = onrGetQueryData($db, $params, $resultQuery, array($use_guests => $newGuests));
			}
		} // empty resultData (booking from room page room_id)
		$resultQuery = '';
		if (!empty($resultData) && !isset($resultData['error'])) {
			/* rooms column exclude */
			$similar = array();
			if ($roomsCount > 1) {
				foreach ($resultData as $e => $e_item) {
					if (isset($e_item['id']) && onrIsString($e_item['id'])) {
						if (isset($exclude[$e_item['id']])) { 
							$exclude[$e_item['id']]++;
						} else {
							$exclude[$e_item['id']] = 1;
						}
					}
				}
				foreach ($resultData as $n => $item) {
					if (isset($item['id']) && onrIsString($item['id'])) {
						
						if (!isset($findRooms[$item['id']])) {
							$findRooms[$item['id']] = $item;
						}
						if (!isset($exclude[$item['id']])) { 
							$exclude[$item['id']] = 1;
						} else {
							//$exclude[$item['id']]++; // ???
						}
						if (!isset($findRoomsCount[$item['id']])) {
							$findRoomsCount[$item['id']] = $exclude[$item['id']]; // $exclude[$item['id']]
						} else {
							$findRoomsCount[$item['id']]++;
						}
						$quantityR = 0;
						if (isset($findRooms[$item['id']][$quantityCell])) { 
							$quantityR = (int)$findRooms[$item['id']][$quantityCell]; 
						} 
						//ag_log($item['id'] . ' - ' . $findRoomsCount[$item['id']] . ' >= ' . $quantityR);
						if ($findRoomsCount[$item['id']] >= $quantityR) {
							if (!empty($roomsNotID)) { 
								$roomsNotID .= ",'" . $item['id'] . "'"; 
							} else {
								$roomsNotID = "'" . $item['id'] . "'";
							}
						}
					}
				}
			}
			$resultRooms[$x] = onrResultItems($resultData, $params);
		}
	}
	//ag_log($findRoomsCount);
	if (!empty($resultRooms)) {
		$res['result'] = $resultRooms;
		/* booking from room page */
		if (isset($_GET['room_id']) && !onrEmpty($_GET['room_id']) && onrIsString($_GET['room_id'])) {
			$res['room_id'] = onrHtmlData($_GET['room_id']);
			$resultRoom = null;
			foreach($resultRooms as $nr => $items) {
				if (is_array($items) && !empty($items)) {
					foreach ($items as $eq => $itm) {
						if (isset($itm['id']) && $itm['id'] == $_GET['room_id']) {
							$resultRoom = $itm;
							break;
						}
					}
				}
			}
			if (!empty($resultRoom)) {
				$res['result'] = array();
				$res['result'][0] = array();
				$res['result'][0][0] = $resultRoom;
			} else {
				$res['result'] = null;
				$res['failure'] = onrTranslate('The room is unavailable on the specified dates or does not correspond to the number of guests');
				return $res;
			}
		}
	}
	$res['config'] = array(
		'cells' => $params['config']['cells']
	);
	if (isset($_POST['aggregator'])) {
		$title_cell = 'title';
		$name_cell = 'name';
		$description_cell = 'description';
		$location_cell = 'location';
		$title_site = '';
		$description_site = '';
		$location_site = '';
		if (isset($params['config']['cells']['title']) && is_string($params['config']['cells']['title'])) { $title_cell = $params['config']['cells']['title']; }
		if (isset($params['config']['cells']['name']) && is_string($params['config']['cells']['name'])) { $name_cell = $params['config']['cells']['name']; }
		if (isset($params['config']['cells']['description']) && is_string($params['config']['cells']['description'])) { $description_cell = $params['config']['cells']['description']; }
		if (isset($params['config']['cells']['location']) && is_string($params['config']['cells']['location'])) { $location_cell = $params['config']['cells']['location']; }
		if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
			if (isset($params['config']['settings'][$name_cell])) {
				$title_site = $params['config']['settings'][$name_cell];
			}
			if (isset($params['config']['settings'][$description_cell])) {
				$description_site = $params['config']['settings'][$description_cell];
			}
			if (isset($params['config']['settings'][$location_cell])) {
				$location_site = $params['config']['settings'][$location_cell];
			}
		}
		$res['config'][$title_cell] = $title_site;
		$res['config'][$description_cell] = $description_site;
		$res['config'][$location_cell] = $location_site;
	}
	if (isset($params['config']['settings']) && is_array($params['config']['settings']) && isset($params['config']['settings'][$currency])) {
		$res['config'][$currency] = $params['config']['settings'][$currency];
	}
	return $res;
}// onrGetBookResult



function getRoomsConveniences($db=array(), $params=array()) {
	$res = null;
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$conveniencesTable = 'conveniences';
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	if (isset($params['config']['tables']['conveniences']) && onrIsString($params['config']['tables']['conveniences']) && !empty($params['config']['tables']['conveniences'])) {
		$conveniencesTable = $params['config']['tables']['conveniences'];
	}
	$active = 'active';
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active']; 
	}
	$limit = 1000;
	$query = "SELECT * FROM `" . $prefix . $conveniencesTable . "` WHERE " . $active . "=1" . " LIMIT " . $limit;
	$list = onrGetQueryData($db, $params, $query);
	if (!$list || is_array($list) && isset($list['error'])) { return null; }
	$list = onrResultItems($list, $params);
	$res = array();
	foreach($list as $i => $item) {
		if (isset($item['id']) && onrIsString($item['id'])) {
			if (isset($item['icon']) && is_string($item['icon'])) { $item['icon'] = onrAbsoluteUrl($item['icon'], $params); } 
			$res[$item['id']] = $item;
		}
	}
	return $res;
}// getRoomsConveniences



function getCurrencies($db=array(), $params=array()) {
	$res = null;
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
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
	$limit = 1000;
	$query = "SELECT * FROM `" . $prefix . $currenciesTable . "` WHERE " . $active . "=1" . " LIMIT " . $limit;
	$list = onrGetQueryData($db, $params, $query);
	if (!$list || is_array($list) && isset($list['error'])) { return null; }
	$list = onrResultItems($list, $params);
	$res = array();
	foreach($list as $i => $item) {
		if (isset($item['id']) && onrIsString($item['id'])) {
			if (isset($item['icon']) && is_string($item['icon'])) { $item['icon'] = onrAbsoluteUrl($item['icon'], $params); } 
			$res[$item['id']] = $item;
		}
	}
	return $res;
}// getCurrencies



function getAdditionalRates($db=array(), $params=array()) {
	$res = null;
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$ratesTable = 'rates';
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	if (isset($params['config']['tables']['rates']) && onrIsString($params['config']['tables']['rates']) && !empty($params['config']['tables']['rates'])) {
		$ratesTable = $params['config']['tables']['rates'];
	}
	$active = 'active';
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active']; 
	}
	$limit = 1000;
	$query = "SELECT * FROM `" . $prefix . $ratesTable . "` WHERE " . $active . "=1" . " LIMIT " . $limit;
	$list = onrGetQueryData($db, $params, $query);
	if (!$list || is_array($list) && isset($list['error'])) { return null; }
	$list = onrResultItems($list, $params);
	$res = array();
	foreach($list as $i => $item) {
		if (isset($item['id']) && onrIsString($item['id'])) {
			if (isset($item['icon']) && is_string($item['icon'])) { $item['icon'] = onrAbsoluteUrl($item['icon'], $params); } 
			$res[$item['id']] = $item;
		}
	}
	return $res;
}// getAdditionalRates



function resultAdditionalTables($result=array(), $db=array(), $params=array()) {
	if (!is_array($result)) { return null; }
	if (!isset($result['result']) || isset($result['result']) && onrEmpty($result['result']) || isset($result['result']) && !is_array($result['result'])) { return $result; }
	if (isset($result['result']['error']) || isset($result['error'])) { return $result; }
	$result['conveniences'] = getRoomsConveniences($db, $params);
	$result['currencies'] = getCurrencies($db, $params);
	$result['rates'] = getAdditionalRates($db, $params);
	return $result;
}// resultAdditionalTables



function priceShowCalculation($result=array(), $db=array(), $params=array(), $query=array()) {
	if (!is_array($result) || onrEmpty($result)) { return null; }
	if (!isset($result['result']) || isset($result['result']) && onrEmpty($result['result']) || isset($result['result']) && !is_array($result['result'])) { return $result; }
	if (isset($result['result']['error'])) { return $result; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$use_extra = 'use_extra';
	$use_guests = 'use_guests';
	$extra_price = 'extra_price';
	$price = 'price';
	$total = 'total';
	$nights = 1;
	if (isset($result['nights']) && (int)$result['nights']) { $nights = (int)$result['nights']; }
	if (isset($params['config']['cells']['use_extra']) && is_string($params['config']['cells']['use_extra']) && !empty($params['config']['cells']['use_extra'])) { 
		$use_extra = $params['config']['cells']['use_extra']; 
	}
	if (isset($params['config']['cells']['use_guests']) && is_string($params['config']['cells']['use_guests']) && !empty($params['config']['cells']['use_guests'])) { 
		$use_guests = $params['config']['cells']['use_guests']; 
	}
	if (isset($params['config']['cells']['extra_price']) && onrIsString($params['config']['cells']['extra_price']) && !empty($params['config']['cells']['extra_price'])) {
		$extra_price = $params['config']['cells']['extra_price'];
	}
	if (isset($params['config']['cells']['price']) && onrIsString($params['config']['cells']['price']) && !empty($params['config']['cells']['price'])) {
		$price = $params['config']['cells']['price'];
	}
	if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !empty($params['config']['cells']['total'])) {
		$total = $params['config']['cells']['total'];
	}
	foreach($result['result'] as $c => $column) {
		if (is_array($column) && !empty($column)) {
			foreach($column as $i => $item) {
				if (isset($item[$price])) {
					$g = 0;
					if (isset($item[$use_guests]) && (int)$item[$use_guests] > 0) { $g = (int)$item[$use_guests]; }
					$item[$price] = (float)$item[$price];
					if (isset($item[$use_extra]) && isset($item[$extra_price])) {
						//ag_log($item[$use_extra] . ' * ' . $item[$extra_price] . ' + ' . $item[$price]);
						$item[$price] = (int)$item[$use_extra] * (float)$item[$extra_price] + (float)$item[$price];
						$result['result'][$c][$i][$price] = $item[$price];
					}
					$result['result'][$c][$i][$total] = $item[$price] * $nights;
				}
			}
		}
	}
	return $result;
}// priceShowCalculation



function getRoomsById($value='', $db=array(), $params=array()) {
	$res = null;
	if (onrEmpty($value) || !is_array($db) || onrEmpty($db)) { return $res; }
	if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { return $res; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$roomsTable = $prefix . 'rooms';
	if (isset($params['config']['tables']['rooms']) && onrIsString($params['config']['tables']['rooms']) && !empty($params['config']['tables']['rooms'])) {
		$roomsTable = $prefix . $params['config']['tables']['rooms'];
	}
	$active = 'active';
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active']; 
	}
	$rows = null;
	$list = $value;
	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
	$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
	if (mysqli_connect_errno()) {
		$res = array();
		$res['error'] = onrTranslate('No database connection');
		return $res;
	}
	$error = mysqli_connect_error();
	if (!empty($error)) {
		$res = array();
		$res['error'] = $error;
	}
	if ($link->connect_error) { $res['error'] = onrTranslate('No database connection'); return $res; }
	if (!$link) { $res['error'] = onrTranslate('No database connection'); return $res; }
	$params['link'] = $link; 
	onrCharset($db, $params);
	if (is_array($value)) {
		$ids = '';
		foreach ($value as $i => $id) { 
			if (is_array($id)) {
				$findID = onrFindKey('id', $id, true); 
				if ($findID) { $ids .= "'" . $findID . "',";  }
			} else {
				$ids .= "'" . $id . "',"; 
			}
		}
		if (!empty($ids)) { $ids = substr($ids, 0, -1); $value = $ids; }
	} else {
		$value = "'" . $value . "'";
	}
	$key = 'id';
	if (strpos($value, ',') !== false) {
		$query = "SELECT * FROM " . $roomsTable . " WHERE " . $key . " IN (" . $value . ")"; 
	} else {
		$query = "SELECT * FROM " . $roomsTable . " WHERE " . $key . "=" . $value;
	}
	$data = mysqli_query($link, $query);
	if ($data && isset($data->num_rows) && $data->num_rows > 0) {
		$rows = array();
		while($row = $data->fetch_assoc()) {
			if (isset($row[$active]) && !empty($row[$active]) && isset($row['id']) && !empty($row['id']) && onrIsString($row['id'])) {
				$rows[$row['id']] = $row;
			}
		}
	}
	mysqli_close($link);
	if (empty($rows)) {
		return null;
	}
	if (is_array($list)) {
		foreach($list as $cell => $rid) {
			if (isset($rows[$rid])) { $res[$cell] = $rows[$rid]; }
		}
	} else {
		foreach($rows as $rid => $r) {
			$res[] = $r;
		}
	}
	if (empty($res)) {
		return null;
	}
	return onrFinalData($res);
}// getRoomsById



function checkVacantRoomsNow($rooms=array(), $result=array(), $db=array(), $params=array()) {
	if (!is_array($db) || !isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) {
		$result['error'] = onrTranslate('Failure');
		return $result; 
	}
	if (!is_array($result) || !is_array($rooms) || onrEmpty($rooms)) {
		$result = array();
		$result['error'] = onrTranslate('Failure');
		return $result; 
	}
	if (!isset($result['query']) || isset($result['query']) && !is_array($result['query']) || !isset($result['order']) || isset($result['order']) && !is_array($result['order'])) {
		$result['error'] = onrTranslate('Failure');
		return $result; 
	}
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	$tableOrders = $prefix . 'orders';
	if (isset($params['config']['tables']['orders']) && onrIsString($params['config']['tables']['orders']) && !empty($params['config']['tables']['orders'])) {
		$tableOrders = $prefix . $params['config']['tables']['orders'];
	}
	$orders = array();
	$days = array();
	$daysStr = '';
	$cell = 'booking_range_dates';
	$active = 'active';
	$currency = 'currency';
	$quantity = 'quantity';
	$cell_rooms = 'rooms';
	if (isset($params['config']['cells']['dates']) && is_string($params['config']['cells']['dates']) && !empty($params['config']['cells']['dates'])) { 
		$cell = $params['config']['cells']['dates']; 
	}
	if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
		$active = $params['config']['cells']['active']; 
	}
	if (isset($params['config']['cells']['currency']) && is_string($params['config']['cells']['currency']) && !empty($params['config']['cells']['currency'])) { 
		$currency = $params['config']['cells']['currency']; 
	}
	if (isset($params['config']['cells']['quantity']) && is_string($params['config']['cells']['quantity']) && !empty($params['config']['cells']['quantity'])) { 
		$quantity = $params['config']['cells']['quantity']; 
	}
	if (isset($params['config']['cells']['rooms']) && is_string($params['config']['cells']['rooms']) && !empty($params['config']['cells']['rooms'])) { 
		$cell_rooms = $params['config']['cells']['rooms']; 
	}
	if (isset($result['query']['days']) && is_array($result['query']['days']) && !empty($result['query']['days'])) {
		$days = $result['query']['days'];
	}
	if (!empty($days)) {
		$s = 'WHERE';
		foreach ($days as $i => $d) {
			if (!onrEmpty($d)) { 
				$daysStr .= $s . " " . $cell . " LIKE '%" . $d . "%' AND " . $active . "=1 ";
			}
			if ($s == 'WHERE' || $s == 'OR') { $s = 'OR'; }
		}
		if (!empty($daysStr)) { $daysStr = substr($daysStr, 0, -1); }
	}
	if (empty($daysStr)) {
		$res['failure'] = onrTranslate('Dates error');
		return $res;
	}
	$roomsCount = array();
	foreach ($result['order'] as $cell => $order) {
		if (isset($order['room']) && onrIsString($order['room']) && !onrEmpty($order['room'])) {
			if (!isset($roomsCount[$order['room']])) { $roomsCount[$order['room']] = 0; }
			$roomsCount[$order['room']]++;
		}
	}
	$roomsList = array();
	foreach($rooms as $i => $item) {
		if (isset($item['id']) && !onrEmpty($item['id']) && onrIsString($item['id'])) {
			$roomsList[$item['id']] = $item;
		}
	}
	if (empty($roomsCount) || empty($roomsList)) {
		$result['error'] = onrTranslate('Failure');
		return $result; 
	}
	$result['rooms_count'] = $roomsCount; //?
	$lang = 'en';
	if (isset($params['config']['language']) && !empty($params['config']['language']) && is_string($params['config']['language'])) { 
		$lang = $params['config']['language']; 
	}
	/*
	if (isset($params['config']['settings']['language']) && !empty($params['config']['settings']['language']) && is_string($params['config']['settings']['language'])) { 
		$lang = $params['config']['settings']['language']; 
	}
	*/
	//ag_log($roomsCount);
	foreach($roomsCount as $rid => $c) {
		if (isset($roomsList[$rid]) && is_array($roomsList[$rid]) && isset($roomsList[$rid][$quantity])) {
			if ($c > (int)$roomsList[$rid][$quantity]) {
				$title = '';
				$cell_title = 'title';
				if (isset($params['config']['cells']['title']) && is_string($params['config']['cells']['title']) && !empty($params['config']['cells']['title'])) { 
					$cell_title = $params['config']['cells']['title']; 
				}
				if (isset($roomsList[$rid][$cell_title])) {
					$title = onrTranslateData($roomsList[$rid][$cell_title], $lang);
				}
				if (!empty($title)) { $title = '' . $title . ': '; }
				$result['error'] = onrTranslate('Rooms are not available in the specified quantity') . ' (' . $title . $c . ')';
				return $result; 
			}
		}
	}
	$ordersQuery = "SELECT * FROM `" . $tableOrders . "` " . $daysStr;
	$orders = onrGetQueryData($db, $params, $ordersQuery);
	if (empty($orders) || !is_array($orders) || is_array($orders) && isset($orders['error'])) {
		$orders = null;
	}
	//$result['orders'] = $orders; // !!!
	$countBookingRooms = array();
	if (!empty($orders)) {
		foreach($orders as $n => $o) {
			if (isset($o[$cell_rooms])) {
				if (is_array($o[$cell_rooms])) {
					foreach($o[$cell_rooms] as $j => $orid) {
						if (onrIsString($orid) && !onrEmpty($orid)) {
							if (!isset($countBookingRooms[$orid])) { $countBookingRooms[$orid] = 0; }
							$countBookingRooms[$orid]++;
						}
					}
				} else {
					if (onrIsString($o[$cell_rooms]) && !onrEmpty($o[$cell_rooms])) {
						if (!isset($countBookingRooms[$o[$cell_rooms]])) { $countBookingRooms[$o[$cell_rooms]] = 0; }
						$countBookingRooms[$o[$cell_rooms]]++;
					}
				}
			}
		}
	}
	$result['booking_rooms_count'] = $countBookingRooms; // !!!
	if (empty($countBookingRooms)) {
		return $result;
	}
	foreach ($roomsCount as $rid => $c) {
		if (isset($roomsList[$rid]) && is_array($roomsList[$rid]) && isset($roomsList[$rid][$quantity])) {
			//ag_log($rid . ' - ' . $c . ' > ' . $roomsList[$rid][$quantity]);
			if ($c > (int)$roomsList[$rid][$quantity]) {
				$result['failure'] = onrTranslate('Currently, the selected room is no longer available for the specified date range') . '. ' . onrTranslate('Please choose a different room or change the date range') . '.';
				return $result;
			}
		}
	}
	foreach($countBookingRooms as $rid => $c) {
		if (isset($roomsList[$rid]) && is_array($roomsList[$rid]) && isset($roomsList[$rid][$quantity])) {
			//ag_log($rid . ' - ' . $c . ' >= ' . $roomsList[$rid][$quantity]);
			if ($c >= (int)$roomsList[$rid][$quantity]) {
				$result['failure'] = onrTranslate('Currently, the selected room is no longer available for the specified date range') . '. ' . onrTranslate('Please choose a different room or change the date range') . '.';
				return $result;
			}
		}
	}
	//$result['failure'] = 'DEBUG!!!';//----------!!!
	return $result;
}// checkVacantRoomsNow



function getDataByOrder($result=array(), $params=array()) {
	$res = array();
	if (onrEmpty($result) || !is_array($result)) { return array(); }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$cell_range = 'booking_range';
	$cell_dates = 'booking_range_dates';
	$cell_rooms = 'rooms';
	$cell_adults = 'adults';
	$cell_children = 'children';
	$cell_extra = 'extra';
	$cell_rates = 'rates';
	$cell_total = 'total';
	$cell_name = 'name';
	$cell_email = 'email';
	$cell_phone = 'phone';
	$cell_comment = 'comment';
	$cell_created = 'created';
	$cell_author = 'author';
	$cell_sort = 'sort';
	$cell_active = 'active';
	if (isset($params['config']['cells']['booking_range']) && is_string($params['config']['cells']['booking_range']) && !empty($params['config']['cells']['booking_range'])) { 
		$cell_range = $params['config']['cells']['booking_range']; 
	}
	if (isset($params['config']['cells']['dates']) && onrIsString($params['config']['cells']['dates']) && !empty($params['config']['cells']['dates'])) {
		$cell_dates = $params['config']['cells']['dates'];
	}
	if (isset($params['config']['cells']['rooms']) && onrIsString($params['config']['cells']['rooms']) && !empty($params['config']['cells']['rooms'])) {
		$cell_rooms = $params['config']['cells']['rooms'];
	}
	if (isset($params['config']['cells']['adults']) && onrIsString($params['config']['cells']['adults']) && !empty($params['config']['cells']['adults'])) {
		$cell_adults = $params['config']['cells']['adults'];
	}
	if (isset($params['config']['cells']['children']) && onrIsString($params['config']['cells']['children']) && !empty($params['config']['cells']['children'])) {
		$cell_children = $params['config']['cells']['children'];
	}
	if (isset($params['config']['cells']['extra']) && onrIsString($params['config']['cells']['extra']) && !empty($params['config']['cells']['extra'])) {
		$cell_extra = $params['config']['cells']['extra'];
	}
	if (isset($params['config']['cells']['rates']) && onrIsString($params['config']['cells']['rates']) && !empty($params['config']['cells']['rates'])) {
		$cell_rates = $params['config']['cells']['rates'];
	}
	if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !empty($params['config']['cells']['total'])) {
		$cell_total = $params['config']['cells']['total'];
	}
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !empty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['phone']) && onrIsString($params['config']['cells']['phone']) && !empty($params['config']['cells']['phone'])) {
		$cell_phone = $params['config']['cells']['phone'];
	}
	if (isset($params['config']['cells']['comment']) && onrIsString($params['config']['cells']['comment']) && !empty($params['config']['cells']['comment'])) {
		$cell_comment = $params['config']['cells']['comment'];
	}
	if (isset($params['config']['cells']['created']) && onrIsString($params['config']['cells']['created']) && !empty($params['config']['cells']['created'])) {
		$cell_created = $params['config']['cells']['created'];
	}
	if (isset($params['config']['cells']['author']) && onrIsString($params['config']['cells']['author']) && !empty($params['config']['cells']['author'])) {
		$cell_author = $params['config']['cells']['author'];
	}
	if (isset($params['config']['cells']['sort']) && onrIsString($params['config']['cells']['sort']) && !empty($params['config']['cells']['sort'])) {
		$cell_sort = $params['config']['cells']['sort'];
	}
	if (isset($params['config']['cells']['active']) && onrIsString($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) {
		$cell_active = $params['config']['cells']['active'];
	}
	$error = false;
	$id = '';
	$name = '';
	$phone = '';
	$email = '';
	$booking_range = '';
	$booking_range_dates = '';
	$rooms = array();
	$adults = array();
	$children = array();
	$extra = array();
	$rates = array();
	$total = 0;
	$created = time();
	$author = 'System';
	$sort = 0;
	$active = 1;
	/*
	person - policy(int)
	order(arr 0, 1, 2) - room(id) rate(id) guests(int) extra(int) nights(int)
	query - dates(str) date(arr)(date-1) adults(arr) children(arr 0, 1, 2)(arr 0, 1, 2 => age) days(arr)
	total(float)
	*/
	$queryCildren = array();
	if (isset($result['query']) && is_array($result['query'])) {
		if (isset($result['query']['dates']) && is_string($result['query']['dates']) && !empty($result['query']['dates'])) {
			$booking_range = $result['query']['dates'];
		}
		if (isset($result['query']['days']) && is_array($result['query']['days']) && !empty($result['query']['days'])) {
			$booking_range_dates = onrImplode(',', $result['query']['days']);
			//ag_log(array('days' => $result['query']['days'], 'str' => $booking_range_dates));
		}
		if (isset($result['query']['adults']) && is_array($result['query']['adults']) && !empty($result['query']['adults'])) {
			$adults = $result['query']['adults'];
		}
		if (isset($result['query']['children']) && is_array($result['query']['children']) && !empty($result['query']['children'])) {
			$queryCildren = $result['query']['children'];
		}
	}
	if (isset($result['order']) && is_array($result['order'])) {
		foreach($result['order'] as $c => $o) {
			if (isset($queryCildren[$c]) && is_array($queryCildren[$c])) {
				$children[$c] = $queryCildren[$c];
			} else {
				$children[$c] = array('---');
			}
			if (isset($o['room']) && !empty($o['room']) && is_string($o['room'])) { 
				$rooms[$c] = $o['room']; 
			}
			if (isset($o['rate']) && !empty($o['rate']) && is_string($o['rate'])) { 
				$rates[$c] = $o['rate']; 
			} else {
				$rates[$c] = '---';
			}
			if (isset($o['extra']) && (int)$o['extra']) { 
				$extra[$c] = (int)$o['extra']; 
			} else {
				$extra[$c] = 0;
			}
		}
	}
	$person = false;
	if (isset($result['person']) && is_array($result['person'])) {
		if (isset($params['config']['person']) && is_array($params['config']['person']) && isset($params['config']['person']['form']) && is_array($params['config']['person']['form'])) { 
			foreach($params['config']['person']['form'] as $n => $p) {
				if (isset($result['person'][$n]) && onrIsString($result['person'][$n]) && !onrEmpty($result['person'][$n])) {
					$res[$n] = $result['person'][$n];
					$person = true;
				}
			}
		}
	}
	if (isset($result['total']) && onrIsString($result['total'])) {
		$total = $result['total'];
	}
	if (empty($booking_range) || empty($booking_range_dates) || empty($adults) || empty($rooms) || empty($person)) {
		//ag_log(array($booking_range, $booking_range_dates, $adults, $rooms, $person));
		return array();
	}
	$res[$cell_range] = $booking_range;
	$res[$cell_dates] = $booking_range_dates;
	$res[$cell_rooms] = $rooms;
	$res[$cell_adults] = $adults;
	$res[$cell_children] = $children;
	$res[$cell_extra] = $extra;
	$res[$cell_rates] = $rates;
	$res[$cell_total] = $total;
	//ag_log($result);
	return $res;
}



function emailMessageHtml($message='', $params=array(), $theme=array()) {
	$html = '';
	$br = MY_PHP_EOL; // or none
	if (onrEmpty($message) || !onrIsString($message)) { return ''; }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($theme)) { $theme = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$lang = 'en';
	if (isset($params['config']['language']) && !empty($params['config']['language']) && is_string($params['config']['language'])) { 
		$lang = $params['config']['language']; 
	}
	$settings = array();
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	$mainColor = ''; // #2695c1
	$homeTopBackgroundColor = ''; // #21304a or #0E2D45
	$themeColor = '#2695c1';
	$fontColor = '#fff';
	if (isset($settings['color']) && !onrEmpty($settings['color']) && is_string($settings['color'])) { $mainColor = $settings['color']; }
	if (isset($settings['header_color']) && !onrEmpty($settings['header_color']) && is_string($settings['header_color'])) { $homeTopBackgroundColor = $settings['header_color']; }
	if (!empty($mainColor)) {
		$themeColor = $mainColor;
		if (isset($theme['font_color']) && !onrEmpty($theme['font_color']) && is_string($theme['font_color'])) { $fontColor = $theme['font_color']; }
	} else {
		if (!empty($homeTopBackgroundColor)) {
			$themeColor = $homeTopBackgroundColor;
			if (isset($theme['header_font_color']) && !onrEmpty($theme['header_font_color']) && is_string($theme['header_font_color'])) { $fontColor = $theme['header_font_color']; }
		}
	}
	$cell_descr = 'description';
	$cell_name = 'name';
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !empty($params['config']['cells']['description'])) {
		$cell_descr = $params['config']['cells']['description'];
	}
	$name_from = '';
	$name_site = '';
	$desc_site = '';
	if (isset($_SERVER['SERVER_NAME'])) { $name_site = $_SERVER['SERVER_NAME']; }
	if (isset($settings[$cell_name])) { $name_from = onrTranslateData($settings[$cell_name], $lang); }
	if (isset($settings[$cell_descr])) { $desc_site = onrTranslateData($settings[$cell_descr], $lang); }

	$siteName = '';
	if (!empty($name_from)) { $siteName = $name_from; }
	if (empty($siteName)) {
		if (!empty($desc_site)) {
			$siteName = $desc_site;
			$desc_site = $name_site;
		} else {
			$siteName = $name_site; 
		}
	} else {
		if (empty($desc_site)) { $desc_site = $name_site; }
	}
	
	$brad = ' border-radius: 0 0 15.9px 15.9px;';
	if (empty($siteName)) { $brad = ' border-radius:15.9px;'; }
	if (!empty($siteName)) {
		$siteName = onrDisplayStr($siteName, $params);
		$html .= '<div style="color: ' . $fontColor . '; background: ' . $themeColor . '; line-height: normal; margin: 0 auto; width: auto; max-width: 600px; padding: 20px 18px; border-radius: 15.9px 15.9px 0 0;">' . $br;
		$html .= '<h1 style="font-size: 24px; font-weight: 600; font-family: \'Helvetica\', \'Tahoma\', \'Arial\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: 1.2;"><span>' . $siteName . '</span></h1>' . $br;
		if (!empty($desc_site)) {
			$desc_site = onrDisplayStr($desc_site, $params);
			$html .= '<h2 style="font-size: 21px; font-weight: 200; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0; margin-top: 3px; padding: 0; line-height: normal;"><span>' . $desc_site . '</span></h2>' . $br;
		}
		$html .= '</div>'. $br;
	}
	$html .= '<div style="font-size: 16px; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; color: #000; background: #F0F2F8; line-height: normal; margin: 0 auto; width: auto; max-width: 600px; padding: 18px;' . $brad . '">' . $br;
	$html .= $message . $br;
	$html .= '<div style="font-size: 0; line-height: 0; height: 0; padding: 0; margin: 0; border: none; clear: both;"></div>' . $br;
	$html .= '</div>';
	
	$html = '<!DOCTYPE html>' . $br . '<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="' . $lang . '" lang="' . $lang . '">' . $br . '<head>' . $br . '<title>' . $siteName . '</title>' . $br . '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">' . $br . '<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=6">' . $br . '<meta name="description" content="' . $desc_site . '">' . $br . '</head>' . $br . '<body>' . $br . $html . $br . '</body>' . $br . '</html>';
	
	$res = array();
	$res['html'] = $html;
	$res['name'] = $name_site;
	$res['title'] = $siteName;
	$res['from'] = $name_from;
	$res['description'] = $desc_site;
	return $res;
}



function sendNotifyEmailAdmin($result=array(), $data=array(), $params=array(), $db=array()) {
	if (!file_exists(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php')) { return false; }
	if (onrEmpty($result) || !is_array($result)) { return false; }
	if (!isset($result['result']) || isset($result['result']) && !is_array($result['result'])) { return false; }
	if (empty($data) || !is_array($data)) { return false; }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$lang = 'en';
	if (isset($params['config']['language']) && !empty($params['config']['language']) && is_string($params['config']['language'])) { 
		$lang = $params['config']['language']; 
	}
	//ag_log($params['config']);
	$br = MY_PHP_EOL; // or none
	//notifications
	$notifications_cell = 'notifications';
	$email_cell = 'email';
	if (isset($params['config']['cells']['notifications']) && onrIsString($params['config']['cells']['notifications']) && !empty($params['config']['cells']['notifications'])) {
		$notifications_cell = $params['config']['cells']['notifications'];
	}
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !empty($params['config']['cells']['email'])) {
		$email_cell = $params['config']['cells']['email'];
	}
	$cell_dates = 'booking_range';
	$cell_title = 'title';
	$cell_descr = 'description';
	$cell_addre = 'address';
	$cell_email = 'email';
	$cell_phone = 'phone';
	$cell_total = 'total';
	$cell_name = 'name';
	$cell_signature = 'signature';
	$cell_attachment = 'attachment';
	$cell_confirmation_code = 'confirmation_code';
	if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !empty($params['config']['cells']['title'])) {
		$cell_title = $params['config']['cells']['title'];
	}
	if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !empty($params['config']['cells']['description'])) {
		$cell_descr = $params['config']['cells']['description'];
	}
	if (isset($params['config']['cells']['address']) && onrIsString($params['config']['cells']['address']) && !empty($params['config']['cells']['address'])) {
		$cell_addre = $params['config']['cells']['address'];
	}
	if (isset($params['config']['cells']['booking_range']) && onrIsString($params['config']['cells']['booking_range']) && !empty($params['config']['cells']['booking_range'])) {
		$cell_dates = $params['config']['cells']['booking_range'];
	}
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !empty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['phone']) && onrIsString($params['config']['cells']['phone']) && !empty($params['config']['cells']['phone'])) {
		$cell_phone = $params['config']['cells']['phone'];
	}
	if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !empty($params['config']['cells']['total'])) {
		$cell_total = $params['config']['cells']['total'];
	}
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	$to = array();
	if (isset($params['config']['settings']) && is_array($params['config']['settings']) && !empty($params['config']['settings'])) {
		if (isset($params['config']['settings'][$notifications_cell]) && is_array($params['config']['settings'][$notifications_cell]) && !empty($params['config']['settings'][$notifications_cell])) {
			$usersTable = 'users';
			$prefix = '';
			if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
			if (isset($params['config']['tables']['users']) && onrIsString($params['config']['tables']['users']) && !empty($params['config']['tables']['users'])) {
				$usersTable = $params['config']['tables']['users'];
			}
			$active = 'active';
			if (isset($params['config']['cells']['active']) && is_string($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) { 
				$active = $params['config']['cells']['active']; 
			}
			$users = array();
			$query = '';
			if (count($params['config']['settings'][$notifications_cell]) == 1 && isset($params['config']['settings'][$notifications_cell][0]) && onrIsString($params['config']['settings'][$notifications_cell][0]) && !onrEmpty($params['config']['settings'][$notifications_cell][0])) {
				$query = "SELECT * FROM `" . $prefix . $usersTable . "` WHERE id='" . $params['config']['settings'][$notifications_cell][0] . "' AND " . $active . "=1";
			}
			if (empty($query) && count($params['config']['settings'][$notifications_cell]) > 1) {
				$ids = '';
				foreach ($params['config']['settings'][$notifications_cell] as $j => $id) {
					if (!onrEmpty($id) && onrIsString($id)) {
						$ids .= "'" . $id . "',";
					}
				}
				if (!empty($ids)) { 
					$ids = substr($ids, 0, -1);
					$key = 'id';
					$query = "SELECT * FROM `" . $prefix . $usersTable . "` WHERE " . $key . " IN (" . $ids . ")"; 
				}
			}
			if (empty($query)) { return false; }
			$users = onrGetQueryData($db, $params, $query);
			if (empty($users) || !is_array($users) || is_array($users) && isset($users['error'])) { return false; }
			foreach ($users as $i => $u) {
				if (is_array($u) && isset($u[$email_cell]) && is_string($u[$email_cell]) && !onrEmpty($u[$email_cell])) {
					if (isset($u[$active]) && !empty($u[$active])) {
						$to[] = $u[$email_cell];
					}
				}
			}
		}
	}
	//ag_log(array('to' => $to, 'result' => $result['result'], 'data' => $data));
	if (empty($to)) { return false; }
	$cname = '';
	$dates = '';
	$email = '';
	$phone = '';
	$total = 0;
	$guests = 0;
	$adults = 0;
	$childrens = 0;
	if (isset($data[$cell_name]) && !onrEmpty($data[$cell_name]) && is_string($data[$cell_name])) { $cname = $data[$cell_name]; }
	if (isset($data[$cell_dates]) && !onrEmpty($data[$cell_dates]) && is_string($data[$cell_dates])) { $dates = $data[$cell_dates]; }
	if (isset($data[$cell_email]) && !onrEmpty($data[$cell_email]) && is_string($data[$cell_email])) { $email = $data[$cell_email]; }
	if (isset($data[$cell_phone]) && !onrEmpty($data[$cell_phone]) && onrIsString($data[$cell_phone])) { $phone = $data[$cell_phone]; }
	if (isset($data[$cell_total]) && (float)$data[$cell_total] > 0) { $total = (float)$data[$cell_total]; }
	if (isset($data['adults']) && is_array($data['adults'])) {
		foreach($data['adults'] as $n => $adt) {
			$adults += (int)$adt;
		}
	}
	if (isset($data['children']) && is_array($data['children'])) {
		foreach($data['children'] as $c => $cld) {
			if (is_array($cld)) {
				foreach($cld as $x => $age) {
					if ($age != '---') {
						$childrens++;
					}
				}
			}
		}
	}
	$guests = $adults + $childrens;
	$str_order = '';
	$str_order .= '<table style="border-collapse: collapse; border-spacing: 0; padding: 0; background: #F6F8FB; width: 100%; min-width: 100%; border-radius: 15.9px;"><tbody>' . $br;
	$str_order .= '<tr><td style="border: none; padding: 12px; vertical-align: top; width: 33%;">' . onrTranslate('Dates') . ':</td><td style="border: none; padding: 12px; vertical-align: top;"><strong>' . $dates . '</strong></td></tr>' . $br;
	$str_order .= '<tr><td style="border: none; padding: 12px; vertical-align: top; width: 33%;">' . onrTranslate('Contact person') . ':</td><td style="border: none; padding: 12px; vertical-align: top;">' . $cname . '</td></tr>' . $br;
	if ($phone) {
		$str_order .= '<tr><td style="border: none; padding: 12px; vertical-align: top; width: 33%;">' . onrTranslate('Phone') . ':</td><td style="border: none; padding: 12px; vertical-align: top;"><a href="tel:' . $phone . '">' . $phone . '</a></td></tr>' . $br;
	}
	if ($email) {
		$str_order .= '<tr><td style="border: none; padding: 12px; vertical-align: top; width: 33%;">' . onrTranslate('Email') . ':</td><td style="border: none; padding: 12px; vertical-align: top;"><a href="mailto:' . $email . '">' . $email . '</a></td></tr>' . $br;
	}
	if ($guests) {
		$str_order .= '<tr><td style="border: none; padding: 12px; vertical-align: top;">' . onrTranslate('Number of guests') . ':</td><td style="border: none; padding: 12px; vertical-align: top;">' . $guests . '</td></tr>' . $br;
	}
	$str_order .= '<tr><td style="border: none; padding: 12px; vertical-align: top; width: 33%;">' . onrTranslate('Total') . ':</td><td style="border: none; padding: 12px; vertical-align: top;"><strong>' . $total . '</strong></td></tr>' . $br;
	$str_order .= '</tbody></table>'. $br;
	
	$str_rooms = '';
	$c = 0;
	foreach($result['result'] as $i => $cell) {
		if (isset($cell['room']) && is_array($cell['room'])) {
			$title = '';
			$descr = '';
			$addre = '';
			$adts = 0;
			$clds = 0;
			if (isset($cell['room'][$cell_title])) { $title = onrTranslateData($cell['room'][$cell_title], $lang); }
			if (isset($cell['room'][$cell_descr])) { $descr = onrTranslateData($cell['room'][$cell_descr], $lang); }
			if (isset($cell['room'][$cell_addre])) { $addre = onrTranslateData($cell['room'][$cell_addre], $lang); }
			if (isset($data['adults']) && is_array($data['adults']) && isset($data['adults'][$i])) {
				$adts = (int)$data['adults'][$i];
			}
			if (isset($data['children']) && is_array($data['children']) && isset($data['children'][$i]) && is_array($data['children'][$i])) {
				foreach($data['children'][$i] as $ch => $ag) {
					if ($ag != '---') {
						$clds++;
					}
				}
			}
			if (empty($title) && !empty($descr)) {
				$title = $descr;
				$descr = '';
			}
			if (!empty($title)) {
				$c++;
				$rate = '';
				$rateTitle = '';
				$rateDescr = '';
				if (isset($cell['rate']) && is_array($cell['rate'])) {
					if (isset($cell['rate'][$cell_title])) { $rateTitle = onrTranslateData($cell['rate'][$cell_title], $lang); }
					if (isset($cell['rate'][$cell_descr])) { $rateDescr = onrTranslateData($cell['rate'][$cell_descr], $lang); }
				}
				if ($descr) { $descr = '<small style="display: block; font-size: 12px;">' . onrDisplayStr($descr, $params) . '</small>'; }
				if ($rateDescr) { $rateDescr = '<small style="display: block; font-size: 12px;">' . onrDisplayStr($rateDescr, $params) . '</small>'; }
				$str_rooms .= '<tr>' . $br;
				$str_rooms .= '<td style="border: none; padding: 12px; width: 24px; vertical-align: top;">' . $c . '</td>' . $br;
				$str_rooms .= '<td style="border: none; padding: 12px; vertical-align: top;">' . onrDisplayStr($title, $params) . $descr . '</td>' . $br;
				$str_rooms .= '<td style="border: none; padding: 12px; vertical-align: top;">' . onrDisplayStr($addre, $params) . '</td>' . $br;
				$str_rooms .= '<td style="border: none; padding: 12px; vertical-align: top;">' . onrDisplayStr($rateTitle, $params) . $rateDescr . '</td>' . $br;
				$str_rooms .= '<td style="border: none; padding: 12px; vertical-align: top;">' . $adts . '</td>' . $br;
				$str_rooms .= '<td style="border: none; padding: 12px; vertical-align: top;">' . $clds . '</td>' . $br;
				$str_rooms .= '</tr>' . $br;
			}
		}
	}
	if (!empty($str_rooms)) {
		$str_rooms_top = '<tr style="color: #505971;">' . $br;
		$str_rooms_top .= '<th style="text-align: left; border: none; border-bottom: #c8cedf 1px solid; padding:12px; width: 24px; vertical-align: top; font-weight: normal;">#</th>' . $br;
		$str_rooms_top .= '<th style="text-align: left; border: none; border-bottom: #c8cedf 1px solid; padding:12px; vertical-align: top; font-weight: normal;">' . onrTranslate('Title') . ':</th>' . $br;
		$str_rooms_top .= '<th style="text-align: left; border: none; border-bottom: #c8cedf 1px solid; padding:12px; vertical-align: top; font-weight: normal;">' . onrTranslate('Full Address') . ':</th>' . $br;
		$str_rooms_top .= '<th style="text-align: left; border: none; border-bottom: #c8cedf 1px solid; padding:12px; vertical-align: top; font-weight: normal;">' . onrTranslate('Additional rates to choose from') . ':</th>' . $br;
		$str_rooms_top .= '<th style="text-align: left; border: none; border-bottom: #c8cedf 1px solid; padding:12px; vertical-align: top; font-weight: normal;">' . onrTranslate('Adults') . ':</th>' . $br;
		$str_rooms_top .= '<th style="text-align: left; border: none; border-bottom: #c8cedf 1px solid; padding:12px; vertical-align: top; font-weight: normal;">' . onrTranslate('Children') . ':</th>' . $br;
		$str_rooms_top .= '</tr>' . $br;
		$str_rooms = '<table style="border-collapse: collapse; border-spacing: 0; padding: 0; background: #F6F8FB; width: 100%; min-width: 100%; border-radius: 15.9px;"><tbody>' . $str_rooms_top . $str_rooms . '</tbody></table>' . $br;
	}
	$myUrl = myHomeUrl();
	if (isset($params['config']['admin']) && !empty($params['config']['admin']) && onrIsString($params['config']['admin'])) {
		$myUrl = $myUrl . $params['config']['admin'];
	}
	$settings = array();
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	
	$message = '<div style="font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0 auto; padding: 0; line-height: normal; color: #000000; background: #ffffff;">';
	$message .= '<h3 style="font-size: 24px; font-weight: normal; font-family: \'Helvetica\', \'Arial\', \'Tahoma\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: normal;">' . onrTranslate('Booking Notification') . '</h3>';
	$message .= '<br>';
	$message .= $str_order;
	$message .= '<br>';
	$message .= $str_rooms;
	$message .= '<br>';
	$message .= '<a href="' . $myUrl . '" target="_blank" rel="noopener">' . onrTranslate('ONRIV Control panel') . '</a>';
	$message .= '</div>';
	$from = '';
	$teme = onrTranslate('Booking Notification');
	$attachment = '';
	$name_from = '';
	if (isset($_SERVER['SERVER_NAME'])) { $teme = $teme . ' ' . $_SERVER['SERVER_NAME']; }
	if (isset($settings[$cell_name])) { $teme = $teme . ' ' . onrTranslateData($settings[$cell_name], $lang); }
	include_once(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php');
	if (function_exists('onrMailer')) {
		return onrMailer($to, $from, $name_from, $teme, $message, $attachment, $settings, $params);
	}
	return false;
}



function sendBookingEmailMessage($result=array(), $data=array(), $params=array(), $conf=array(), $db=array(), $theme=array()) {
	if (!file_exists(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php')) { return false; }
	if (onrEmpty($result) || !is_array($result)) { return false; }
	if (!isset($result['result']) || isset($result['result']) && !is_array($result['result'])) { return false; }
	if (empty($data) || !is_array($data)) { return false; }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($theme)) { $theme = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$lang = 'en';
	if (isset($params['config']['language']) && !empty($params['config']['language']) && is_string($params['config']['language'])) { 
		$lang = $params['config']['language']; 
	}
	$br = MY_PHP_EOL; // or none
	$cell_dates = 'booking_range';
	$cell_title = 'title';
	$cell_descr = 'description';
	$cell_photo = 'photo';
	$cell_addre = 'address';
	$cell_email = 'email';
	$cell_total = 'total';
	$cell_name = 'name';
	$cell_signature = 'signature';
	$cell_attachment = 'attachment';
	$cell_confirmation_code = 'confirmation_code';
	if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !empty($params['config']['cells']['title'])) {
		$cell_title = $params['config']['cells']['title'];
	}
	if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !empty($params['config']['cells']['description'])) {
		$cell_descr = $params['config']['cells']['description'];
	}
	if (isset($params['config']['cells']['photo']) && onrIsString($params['config']['cells']['photo']) && !empty($params['config']['cells']['photo'])) {
		$cell_photo = $params['config']['cells']['photo'];
	}
	if (isset($params['config']['cells']['address']) && onrIsString($params['config']['cells']['address']) && !empty($params['config']['cells']['address'])) {
		$cell_addre = $params['config']['cells']['address'];
	}
	if (isset($params['config']['cells']['booking_range']) && onrIsString($params['config']['cells']['booking_range']) && !empty($params['config']['cells']['booking_range'])) {
		$cell_dates = $params['config']['cells']['booking_range'];
	}
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !empty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !empty($params['config']['cells']['total'])) {
		$cell_total = $params['config']['cells']['total'];
	}
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	if (isset($params['config']['cells']['signature']) && onrIsString($params['config']['cells']['signature']) && !empty($params['config']['cells']['signature'])) {
		$cell_signature = $params['config']['cells']['signature'];
	}
	if (isset($params['config']['cells']['attachment']) && onrIsString($params['config']['cells']['attachment']) && !empty($params['config']['cells']['attachment'])) {
		$cell_attachment = $params['config']['cells']['attachment'];
	}
	if (isset($params['config']['cells']['confirmation_code']) && onrIsString($params['config']['cells']['confirmation_code']) && !empty($params['config']['cells']['confirmation_code'])) {
		$cell_confirmation_code = $params['config']['cells']['confirmation_code'];
	}
	$dates = '';
	$email = '';
	$total = 0;
	$ccode = '';
	if (isset($data[$cell_dates]) && !onrEmpty($data[$cell_dates]) && is_string($data[$cell_dates])) { $dates = $data[$cell_dates]; }
	if (isset($data[$cell_email]) && !onrEmpty($data[$cell_email]) && is_string($data[$cell_email])) { $email = $data[$cell_email]; }
	if (isset($data[$cell_total]) && (float)$data[$cell_total] > 0) { $total = (float)$data[$cell_total]; }
	if (isset($data[$cell_confirmation_code]) && !onrEmpty($data[$cell_confirmation_code]) && onrIsString($data[$cell_confirmation_code])) { $ccode = $data[$cell_confirmation_code]; }
	if (empty($email) || !onrEmailValidate($email, $params)) { return false; }
	//ag_log($data);
	$roomsList = '';
	$c = 0;
	$id = '';
	$orderUrl = '';
	$myUrl = myHomeUrl();
	if (isset($result['id']) && onrIsString($result['id'])) { $id = $result['id']; }
	//ag_log($theme['pages']);
	$statusGet = 'status';
	if (isset($theme['pages']) && is_array($theme['pages'])) {
		foreach($theme['pages'] as $pk => $pcf) {
			if (isset($pcf['status']) && !empty($pcf['status'])) {
				$statusGet = $pk;
				break;
			}
		}
	}
	if (!empty($id)) {
		$orderUrl = $myUrl . '?' . $statusGet . '=' . $id;
	}
	foreach($result['result'] as $i => $cell) {
		if (isset($cell['room']) && is_array($cell['room'])) {
			$title = '';
			$descr = '';
			$addre = '';
			$photo = null;
			if (isset($cell['room'][$cell_title])) { $title = onrTranslateData($cell['room'][$cell_title], $lang); }
			if (isset($cell['room'][$cell_descr])) { $descr = onrTranslateData($cell['room'][$cell_descr], $lang); }
			if (isset($cell['room'][$cell_addre])) { $addre = onrTranslateData($cell['room'][$cell_addre], $lang); }
			if (isset($cell['room'][$cell_photo]) && is_array($cell['room'][$cell_photo]) && !onrEmpty($cell['room'][$cell_photo])) { $photo = $cell['room'][$cell_photo]; }
			if (empty($title) && !empty($descr)) {
				$title = $descr;
				$descr = '';
			}
			if (!empty($title)) {
				$rate = '';
				$rateTitle = '';
				$rateDescr = '';
				if (isset($cell['rate']) && is_array($cell['rate'])) {
					if (isset($cell['rate'][$cell_title])) { $rateTitle = onrTranslateData($cell['rate'][$cell_title], $lang); }
					if (isset($cell['rate'][$cell_descr])) { $rateDescr = onrTranslateData($cell['rate'][$cell_descr], $lang); }
				}
				$roomPhoto = '';
				$roomPhotoW = 600;
				$roomPhotoH = 'auto';
				if (!empty($photo) && strpos($myUrl, 'http://') === false) {
					foreach($photo as $j => $ph) {
						if (is_array($ph) && isset($ph['middle']) && !onrEmpty($ph['middle']) && is_string($ph['middle'])) {
							$ph['middle'] = relativePath($ph['middle']);
							if (file_exists($ph['middle'])) {
								$imSize = onrGetImageSize($ph['middle'], $roomPhotoW);
								if ($imSize['height']) {
									$roomPhotoH = $imSize['height'];
								}
								$px = '';
								if ($roomPhotoH != 'auto') { $px = 'px'; }
								$roomPhoto = '<img src="' . $myUrl . $ph['middle'] . '" width="' . $roomPhotoW . '" height="' . $roomPhotoH . '" alt="' . str_replace(array('"', '&quot;'), '', $title) . '" style="display: block; line-height: 0; width: ' . $roomPhotoW . 'px; min-width: 100%; max-width: 100%; height: auto; border-radius: 8.7px;">';
								break;
							}
						}
					}
				}
				$title = '<h4 style="font-size: 21px; font-weight: 600; font-family: \'Helvetica\', \'Tahoma\', \'Arial\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: normal;">' . onrDisplayStr($title, $params) . '</h4>' . $br;
				
				if (!empty($descr)) {
					$descr = '<h5 style="font-size: 18px; font-weight: normal; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: normal;">' . onrDisplayStr($descr, $params) . '</h5>' . $br; 
				}
				
				if (!empty($rateTitle)) {
					$rate = '<p style="color: #415876; margin: 12px 0 0 0; padding: 0; line-height: normal; font-size: 18px;">' . onrTranslate('Additional rates to choose from') . ':</p>'  . $br;
					$rate .= '<p style="position: relative; margin: 12px 0 0 0; padding: 0; line-height: normal; font-size: 18px;"><span style="display: inline-block; width: 18px;">+</span><span style="font-weight: 600; font-family: \'Helvetica\', \'Tahoma\', \'Arial\', \'sans-serif\', \'system-ui\';">' . $rateTitle . '</span></p>' . $br;
					if (!empty($rateDescr)) { $rate .= '<p style="margin: 0 0 0 0; padding: 0; line-height: normal; padding-left: 18px;"><span style="font-size: 16px;">' . $rateDescr . '</span></p>' . $br; }
				}
				
				if (!empty($roomPhoto)) {
					$roomsList .= '<div style="width: 100%; margin: 18px auto 0 auto; padding: 0;">' . $br;
					$roomsList .= $roomPhoto . $br;
					$roomsList .= '</div>' . $br;
				}
				if (!empty($addre)) {
					$addre = onrDisplayStr($addre, $params);
					$addre = '<p style="margin: 12px 0 0 0; padding: 0; line-height: normal; font-size: 16px;">' . $addre . '</p>';
				} 
				$roomsList .= '<div style="width: 100%; margin: 18px auto 0 auto; padding: 0;">' . $br;
				$roomsList .= $title . $descr . $rate . $addre . $br;
				$roomsList .= '</div>' . $br;
				$roomsList .= '<div style="width: 100%; margin: 24px auto 24px auto; border: none; background: none; padding: 0; height: 0; font-size: 0; border-bottom: #505971 1px dashed; clear: both;"></div>' . $br;
				
				$c++;
			}
		}
	}
	$settings = array();
	if (isset($params['config']) && is_array($params['config']) && isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	
	$message = '';
	$info = '';
	if (!empty($roomsList)) {
		
		$message .= '<h3 style="font-size: 21px; font-weight: normal; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: normal;"><span>' . onrTranslate('Booking Notification') . '</span></h3>' . $br;
		if (!empty($dates)) { $message .= '<h4 style="font-size: 21px; font-weight: normal; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0; margin-top: 4.5px; padding: 0; line-height: normal;"><span>' . onrTranslate('Dates') . ':</span> <span style="font-weight: 600;">' . $dates . '</span></h4>' . $br; }
		$message .= $roomsList;
		if ($total) {
			$cellCurrency = 'currency';
			$cellTitle = 'title';
			$cellDescription = 'description';
			$cellIcon = 'icon';
			$cellPosition = 'position';
			$currencyID = '';
			if (isset($settings[$cellCurrency]) && !onrEmpty($settings[$cellCurrency]) && onrIsString($settings[$cellCurrency])) {
				$currencyID = $settings[$cellCurrency]; 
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
			$client = onrClient();
			$info .= $br . '<span>' . onrTranslate('Date') . ': ' . date('d.m.Y H:i:s') . '</span>' . $br;
			if (is_array($client)) {
				if (isset($client['ip']) && !empty($client['ip']) && is_string($client['ip'])) {
					$info .= ' &bull; <span>IP: ' . $client['ip'] . '</span>' . $br;
				}
				if (isset($client['user_agent']) && !empty($client['user_agent']) && is_string($client['user_agent'])) {
					$info .= ' &bull; <span>Device: ' . $client['user_agent'] . '</span>' . $br;
				}
				if (isset($client['referer']) && !empty($client['referer']) && is_string($client['referer'])) {
					$info .= ' &bull; <span>Referer: ' . $client['referer'] . '</span>' . $br;
				}
			}
			$currL = '';
			$currR = '';
			if (isset($theme['currency']) && is_array($theme['currency'])) { // currency keys manually from getCurrencyFromSettings()
				if (isset($theme['currency']['left']) && !empty($theme['currency']['left'])) {
					if (isset($theme['currency']['title']) && is_string($theme['currency']['title'])) { 
						$currL = $theme['currency']['title'] . ' '; 
					}
				}
				if (isset($theme['currency']['right']) && !empty($theme['currency']['right'])) {
					if (isset($theme['currency']['title']) && is_string($theme['currency']['title'])) { 
						$currR = ' ' . $theme['currency']['title']; 
					}
				}
			}
			/* --- */
			if (!empty($currencyID) && empty($currL) && empty($currR)) {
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
					$currPos = 1;
					if (isset($curr[0][$cellPosition])) { $currPos = (int)$curr[0][$cellPosition]; }
					if (isset($curr[0][$cellTitle])) { $currTitle = onrTranslateData($curr[0][$cellTitle], $lang); }
					if (isset($curr[0][$cellIcon]) && !onrEmpty($curr[0][$cellIcon]) && is_string($curr[0][$cellIcon])) { 
						$curr[0][$cellIcon] = onrAbsoluteUrl($curr[0][$cellIcon], $params);
						$imgExt = onrExt($curr[0][$cellIcon]);
						if ($imgExt == 'svg') { $curr[0][$cellIcon] = ''; } // 'svg', !!!
						$imgs = array('png', 'jpg', 'jpeg', 'bmp', 'ico', 'webp'); // 'svg', !!!
						if (in_array($imgExt, $imgs) && strpos($curr[0][$cellIcon], 'http://') === false) {
							//ag_log($curr[0][$cellIcon]);
							/*
							if ($imgExt == 'svg') {
								$currIcon = onrSvgIcon($curr[0][$cellIcon], $conf, '#000', 'span', '', 'style="display: inline-block; vertical-align: middle; width: 16px; height: auto;"', 14, 14);
							}
							*/
							if (empty($currTitle)) { $currTitle = onrTranslate('Currency'); }
							$currIcon = '<img src="' . $curr[0][$cellIcon] . '" alt="' . $currTitle . '" title="' . $currTitle . '" style="display: inline-block; font-size: 0; line-height: 0; vertical-align: middle; width: auto; height: 16px; max-height: 16px;">';
						} else {
							if (!onrEmpty($curr[0][$cellIcon])) {
								if (strpos($curr[0][$cellIcon], 'icon-') === 0) {
									$currIcon = '<span>' . $currTitle . '</span>'; 
								} else {
									$currIcon = '<span>' . $curr[0][$cellIcon] . '</span>';
								}
							}
						}
					}
					if (empty($currIcon) && !empty($currTitle)) { $currIcon = '<span>' . $currTitle . '</span>'; }
					if ($currPos == 2) {
						$currL = $currIcon . ' ';
					} else {
						$currR = ' ' . $currIcon;
					}
				}
			}
			$message .= '<div style="position: relative; margin: 0; margin-top: -6px; text-align: right; line-height: normal; font-size: 18px;"><span>' . onrTranslate('Total') . ': </span>' . $currL . '<span style="font-size: 24px; font-weight: 600;">' . $total . '</span>' . $currR . '</div>' . $br;
		}
		
		if (!empty($ccode)) {
			$message .= '<div style="margin: 30px 0 0 0; line-height: normal; font-size: 16px; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; text-align: center;">' . $br;
			$message .= '<p style="margin: 0; margin-bottom: 12px; line-height: normal;">' . onrTranslate('Confirmation code') . ':</p>';
			$message .= '<span style="display: inline-block; margin: 0 auto; padding: 10.5px 15px; line-height: normal; font-size: 21px; color: #000; background: #fff; border: #dde2ee 1px solid; border-radius: 8.7px; box-sizing: border-box; width: 240px; max-width: 100%;">' . $ccode . '</span>';
			$message .= '</div>' . $br;
		}
		
		if (!empty($orderUrl)) {
			$margin = 30;
			if (!empty($ccode)) { $margin = 18; }
			$message .= '<div style="margin: ' . $margin . 'px 0 0 0; line-height: normal; font-size: 16px; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; text-align: center;">' . $br;
			$message .= '<a href="' . $orderUrl . '" target="_blank" rel="noopener" title="' . onrTranslate('Details') . '..." style="text-align: center; display: inline-block; line-height: 1; padding: 15px; background: #009961; color: #fff; text-decoration: none; border-radius: 8.7px; box-sizing: border-box; width: 240px; max-width: 100%;"><span>' . onrTranslate('Order page') . '&#160;&#160;&#10095;</span></a>' . $br;
			$message .= '</div>' . $br;
		}
		if (isset($settings[$cell_signature])) {
			$signature = onrTranslateData($settings[$cell_signature], $lang);
			if (!empty($signature) && is_string($signature)) {
				$signature = onrDisplayStr($signature, $params);
				$signature = str_replace(' />', '>', $signature);
				$settings[$cell_signature] = '';
				$message .= '<div style="margin: 30px 0 0 0; line-height: normal; font-size: 16px; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; color: #000;">' . $signature . '<div style="font-size: 0; line-height: 0; height: 0; padding: 0; margin: 0; border: none; clear: both;"></div></div>';
			}
		}
		$message .= '<div style="margin: 36px 0 0 0; line-height: normal; font-size: 12px; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; color: #415876;">' . $br . '<p style="margin: 0; line-height: normal;">' . $info . '</p>' . $br . '<p style="margin: 21px 0 0 0; padding: 15px 0 0 0; border-top: #dde2ee 1px solid; line-height: normal;">' . onrTranslate('The email was sent automatically, there is no need to reply to it.') . '</p>' . $br . '</div>';
		
		$m = emailMessageHtml($message, $params, $theme);
		$message = $m['html'];
		$name_from = $m['from'];
		$name_site = $m['name'];
		
		//ag_log($message, 'log.html', array('time' => false, 'add' => false));
		//ag_log($settings);
		
		include_once(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php');
		if (function_exists('onrMailer')) {
			$from = '';
			if (!empty($name_site)) { $name_site = ' (' . $name_site . ')'; }
			$teme = onrTranslate('Booking Notification');
			if (!empty($name_from)) { $teme .= ' - ' . $name_from; }
			$teme .= $name_site;
			$attachment = false;
			if (isset($settings[$cell_attachment])) {
				$attachment = onrTranslateData($settings[$cell_attachment], $lang);
				if (!empty($attachment) && is_string($attachment)) {
					$attachment = onrAbsoluteUrl($attachment, $params, false, true);
				}
			}
			//ag_log($attachment);
			return onrMailer($email, $from, $name_from, $teme, $message, $attachment, $settings, $params);
		}
	}
	return false;
}



function addBooking($result=array(), $db=array(), $params=array(), $conf=array(), $theme=array()) {
	if (!is_array($result)) { return array('error' => onrTranslate('Failure')); }
	if (!isset($result['order'])) {
		$result['error'] = onrTranslate('No data');
		return $result;
	}
	if (!is_array($result['order']) || is_array($result['order']) && onrEmpty($result['order'])) { 
		$result['error'] = onrTranslate('Failure');
		return $result;
	}
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$data = array();
	$rooms = array();
	$c = 0;
	foreach($result['order'] as $i => $order) {
		if (is_array($order) && !empty($order) && isset($order['room']) && isset($order['rate']) && isset($order['nights']) && isset($order['guests']) && isset($order['extra'])) {
			if (!onrEmpty($order['room']) && onrIsString($order['room'])) {
				$rooms[$c] = $order['room'];
				$data[$c] = $order;
				$c++;
			}
		}
	}
	if (onrEmpty($rooms)) {
		$result['error'] = onrTranslate('Failure');
		return $result;
	}
	$rooms = getRoomsById($rooms, $db, $params);
	if (onrEmpty($rooms) || !is_array($rooms)) {
		$result['failure'] = onrTranslate('Currently, the selected room is no longer available for the specified date range') . '. ' . onrTranslate('Please choose a different room or change the date range') . '.';
		return $result;
	}
	if (isset($rooms['error']) || isset($result['failure'])) {
		return $rooms;
	}
	$result = checkVacantRoomsNow($rooms, $result, $db, $params);
	if (isset($result['error']) || isset($result['failure'])) { return $result; }
	$rooms = onrResultItems($rooms, $params);
	if (count($rooms) != count($data)) {
		$result['failure'] = onrTranslate('Currently, the selected room is no longer available for the specified date range') . '. ' . onrTranslate('Please choose a different room or change the date range') . '.';
		return $result;
	}
	$currencies = getCurrencies($db, $params);
	$rates = getAdditionalRates($db, $params);
	if (!empty($rates)) { $rates = onrResultItems($rates, $params); }
	if (!empty($currencies)) { $currencies = onrResultItems($currencies, $params); }
	$cell_extra_price = 'extra_price';
	$cell_price = 'price';
	$cell_use_guests = 'use_guests';
	$cell_confirmation_code = 'confirmation_code';
	$cell_check_in = 'check_in';
	$cell_check_out = 'check_out';
	if (isset($params['config']['cells']['extra_price']) && onrIsString($params['config']['cells']['extra_price']) && !empty($params['config']['cells']['extra_price'])) {
		$cell_extra_price = $params['config']['cells']['extra_price'];
	}
	if (isset($params['config']['cells']['price']) && onrIsString($params['config']['cells']['price']) && !empty($params['config']['cells']['price'])) {
		$cell_price = $params['config']['cells']['price'];
	}
	if (isset($params['config']['cells']['use_guests']) && onrIsString($params['config']['cells']['use_guests']) && !empty($params['config']['cells']['use_guests'])) {
		$cell_use_guests = $params['config']['cells']['use_guests'];
	}
	if (isset($params['config']['cells']['confirmation_code']) && onrIsString($params['config']['cells']['confirmation_code']) && !empty($params['config']['cells']['confirmation_code'])) {
		$cell_confirmation_code = $params['config']['cells']['confirmation_code'];
	}
	
	if (isset($params['config']['cells']['check_in']) && onrIsString($params['config']['cells']['check_in']) && !empty($params['config']['cells']['check_in'])) {
		$cell_check_in = $params['config']['cells']['check_in'];
	}
	if (isset($params['config']['cells']['check_out']) && onrIsString($params['config']['cells']['check_out']) && !empty($params['config']['cells']['check_out'])) {
		$cell_check_out = $params['config']['cells']['check_out'];
	}
	
	$result['result'] = array();
	$total = 0;
	$confirmation_code = rand(0, 9) . rand(1, 9) . rand(0, 9) . rand(1, 9);
	foreach ($rooms as $cell => $item) {
		if (isset($data[$cell])) {
			$nights = 1;
			$rate = null;
			$guests = 1;
			$extra = 0;
			$price = 0;
			$extra_price = 0;
			$rate_price = 0;
			$use_guests = 0;
			if (isset($item[$cell_price])) { $price = (float)$item[$cell_price]; }
			if (isset($item[$cell_extra_price])) { $extra_price = (float)$item[$cell_extra_price]; }
			if (isset($data[$cell]['nights'])) { $nights = (int)$data[$cell]['nights']; }
			if (isset($data[$cell]['guests'])) { $guests = (int)$data[$cell]['guests']; }
			$use_guests = $guests;
			if (isset($data[$cell][$cell_use_guests])) { $use_guests = (int)$data[$cell][$cell_use_guests]; }
			if (isset($data[$cell]['extra'])) { $extra = (int)$data[$cell]['extra']; }
			if (!empty($data[$cell]['rate']) && onrIsString($data[$cell]['rate']) && isset($rates[$data[$cell]['rate']]) && is_array($rates[$data[$cell]['rate']])) {
				$rate = $rates[$data[$cell]['rate']];
				if (isset($rate[$cell_price])) { $rate_price = (float)$rate[$cell_price]; }
			}
			$result['result'][$cell] = array();
			$result['result'][$cell]['room'] = $item;
			$result['result'][$cell]['rate'] = $rate;
			$result['result'][$cell]['nights'] = $nights;
			$result['result'][$cell]['nights'] = $nights;
			$result['result'][$cell]['guests'] = $use_guests;
			$result['result'][$cell]['extra'] = $extra;
			$result['result'][$cell]['price'] = $price;
			$result['result'][$cell]['extra_price'] = $extra_price;
			$result['result'][$cell]['rate_price'] = $rate_price;
			$result['result'][$cell]['total'] = $nights * $price;
			$result['result'][$cell]['total'] += $nights * ($extra * $extra_price);
			$result['result'][$cell]['total'] += $nights * (($use_guests + $extra) * $rate_price);
			$total += $result['result'][$cell]['total'];
		} else {
			$result['failure'] = onrTranslate('Currently, the selected room is no longer available for the specified date range');
			$result['result'] = null;
			return $result;
		}
	}
	$result['total'] = $total;
	$result[$cell_confirmation_code] = $confirmation_code;
	$table = 'orders';
	$data = array();
	if (isset($params['config']['tables']['orders']) && onrIsString($params['config']['tables']['orders']) && !empty($params['config']['tables']['orders'])) {
		$table = $params['config']['tables']['orders'];
	}
	$data = getDataByOrder($result, $params);
	if (empty($data)) {
		$result['error'] = onrTranslate('No data');
		return $result;
	}
	$data[$cell_confirmation_code] = $confirmation_code;
	$data[$cell_check_in] = 0;
	$data[$cell_check_out] = 0;
	if (isset($result['query']) && is_array($result['query'])) {
		if (isset($result['query']['date']) && is_array($result['query']['date'])) {
			if (isset($result['query']['date'][0]) && is_string($result['query']['date'][0]) && !empty($result['query']['date'][0])) {
				$data[$cell_check_in] = strtotime($result['query']['date'][0]);
			}
			if (isset($result['query']['date'][1]) && is_string($result['query']['date'][1]) && !empty($result['query']['date'][1])) {
				$data[$cell_check_out] = strtotime($result['query']['date'][1]);
			}
		}
	}
	//ag_log(array('table' => $table, 'db' => $db, 'result' => $result, 'data' => $data)); //return false;
	if (isset($_POST['aggregator']) && !onrEmpty($_POST['aggregator']) && is_string($_POST['aggregator'])) { $data['aggregator'] = $_POST['aggregator']; }
	$add = addDataToBD($table, $data, $db, $params);
	if (empty($add)) {
		$result['error'] = onrTranslate('Couldn`t add reservation'); // 1
		return $result;
	}
	if (is_array($add) && isset($add['error']) && !empty($add['error'])) {
		$result['error'] = $add['error'];
		return $result;
	}
	$result['id'] = $add;
	sendBookingEmailMessage($result, $data, $params, $conf, $db, $theme);
	sendNotifyEmailAdmin($result, $data, $params, $db);
	return $result;
}// addBooking



function personData($params=array()) {
	$post = null;
	if (!empty($_POST)) { $post = onrHtmlData($_POST); }
	if (empty($post)) { return array(); }
	if (!is_array($params)) { $params = array(); }
	$cell_name = 'name';
	$cell_email = 'email';
	$cell_phone = 'phone';
	$cell_comment = 'comment';
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !empty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['phone']) && onrIsString($params['config']['cells']['phone']) && !empty($params['config']['cells']['phone'])) {
		$cell_phone = $params['config']['cells']['phone'];
	}
	if (isset($params['config']['cells']['comment']) && onrIsString($params['config']['cells']['comment']) && !empty($params['config']['cells']['comment'])) {
		$cell_comment = $params['config']['cells']['comment'];
	}
	$res = array();
	if (isset($post[$cell_name]) && isset($post[$cell_phone]) && is_string($post[$cell_name]) && onrIsString($post[$cell_phone])) {
		if (isset($params['config']['person']) && is_array($params['config']['person']) && isset($params['config']['person']['form']) && is_array($params['config']['person']['form'])) {
			foreach($params['config']['person']['form'] as $n => $f) {
				$value = '';
				if (isset($post[$n]) && onrIsString($post[$n])) { $value = $post[$n]; }
				$type = 'text';
				if (isset($f['type'])) { $type = $f['type']; }
				if ($type == 'phone') { $value = onrPhoneValidate($value, $params); }
				if ($type == 'email') { $value = onrEmailValidate($value, $params); }
				if ($type == 'textarea') { 
					$value = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
					$value = strip_tags($value);
				}
				$res[$n] = $value;
			}
		}
	}
	return $res;
}// personData



function checkRequiredFields($data=array(), $names=array(), $params=array()) {
	if (!is_array($data)) { $data = array(); }
	if (!is_array($names)) { $names = array(); }
	if (!is_array($params)) { $params = array(); }
	$titles = array();
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (isset($params['config']['person']) && is_array($params['config']['person']) && isset($params['config']['person']['form']) && is_array($params['config']['person']['form'])) {
		foreach($params['config']['person']['form'] as $n => $conf) {
			if (isset($conf['title']) && !empty($conf['title'])) {
				$titles[$n] = $conf['title'];
			}
		}
	}
	$error = array();
	foreach($data as $name => $value) {
		if (onrEmpty($value, true) || !onrIsString($value)) {
			if (in_array($name, $names)) {
				$tname = '';
				if (isset($titles[$name])) {
					if (is_array($titles[$name])) { $tname = onrTranslateData($titles[$name], $params['config']['language']); }
					if (is_string($titles[$name])) { $tname = onrTranslate($titles[$name]); }
				}
				if (empty($tname)) { $tname = onrTranslate($name); }
				$error[$name] = onrTranslate('Error in field') . ': <strong>' . $tname . '</strong>';
			}
		}
	}
	if (empty($error)) { $error = null; }
	return $error;
}// checkRequiredFields



function makeReservation($db=array(), $params=array(), $conf=array(), $theme=array()) {
	$result = array();
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($_SESSION['bk_result']) || isset($_SESSION['bk_result']) && onrEmpty($_SESSION['bk_result']) || isset($_SESSION['bk_result']) && !is_array($_SESSION['bk_result'])) {
		$_SESSION['bk_result'] = array();
		if (!isset($_POST['query']) && !isset($_POST['result'])) {
			$result['error'] = onrTranslate('The session is terminated due to downtime') . '. ' . onrTranslate('Please try again') . '.';
		}
	}
	if (isset($_SESSION['bk_result']) && is_array($_SESSION['bk_result']) && isset($_SESSION['bk_result']['person']) && is_array($_SESSION['bk_result']['person'])) { $result['person'] = $_SESSION['bk_result']['person']; }
	$rooms = null;
	$query = null; 
	//ag_log($_SESSION['bk_result']);
	$_result = null;
	if (isset($_SESSION['bk_result']['result']) && is_array($_SESSION['bk_result']['result'])) {
		$_result = $_SESSION['bk_result']['result'];
	}
	if (empty($_result) && isset($_POST['result']) && is_array($_POST['result']) && !onrEmpty($_POST['result'])) {
		$_result = $_POST['result'];
	}
	if (!empty($_result)) {
		$rooms = array();
		foreach ($_result as $cell => $list) {
			$rooms[$cell] = array();
			if (is_array($list)) {
				foreach($list as $i => $item) {
					if (is_array($item) && isset($item['id']) && onrIsString($item['id'])) {
						$rooms[$cell][$item['id']] = $item;
					}
				}
			}
		}
	}
	if (isset($_SESSION['bk_result']['query']) && is_array($_SESSION['bk_result']['query'])) {
		$query = $_SESSION['bk_result']['query'];
	}
	if (empty($query) && isset($_POST['query']) && is_array($_POST['query']) && !onrEmpty($_POST['query'])) {
		$query = $_POST['query'];
	}
	if (empty($query)) { $result['error'] = onrTranslate('No data'); }
	
	if (isset($query['days']) && is_array($query['days']) && !empty($query['days'])) {
		$days = $query['days'];
	}
	if (empty($days)) {
		$result['query'] = $query;
		global $minBookingDate;
		global $maxBookingDate;
		global $minBookingNights;
		global $maxBookingNights;
		$r = onrCheckDates($result, $minBookingDate, $maxBookingDate, $minBookingNights, $maxBookingNights);
		if (isset($r['error']) || isset($r['failure'])) {
			return $r;
		}
		if (isset($r['days']) && is_array($r['days']) && !empty($r['days'])) {
			$days = $r['days'];
			$query['days'] = $days;
			$result['query']['days'] = $days;
		}
		if (isset($r['nights']) && (int)$r['nights']) {
			$query['nights'] = (int)$r['nights'];
		}
	}
	
	if (onrEmpty($rooms)) {
		$result['error'] = onrTranslate('Failure'); 
	}
	$post = null;
	if (!empty($_POST)) { 
		$post = onrHtmlData($_POST); 
	}
	if (!is_array($post)) { $result['error'] = onrTranslate('No data'); }
	if (!isset($post['room']) || isset($post['room']) && !is_array($post['room']) || isset($post['room']) && onrEmpty($post['room'])) {
		$result['error'] = onrTranslate('Room not selected');
	}
	if (isset($result['error']) && !empty($result['error'])) { return $result; } // stop!
	$rates = array();
	if (isset($post['rate']) && is_array($post['rate'])) { $rates = $post['rate']; }
	$result['order'] = array();
	$result['query'] = $query;
	$error = null;
	$use_extra = 'use_extra';
	$use_guests = 'use_guests';
	$extra_price = 'extra_price';
	$price = 'price';
	$total = 'total';
	$nights = 0;
	$cell_name = 'name';
	$cell_email = 'email';
	$cell_phone = 'phone';
	$cell_comment = 'comment';
	$cell_spots = 'spots';
	$cell_extra = 'extra';
	if (isset($_SESSION['bk_result']['nights']) && (int)$_SESSION['bk_result']['nights'] > 0) { 
		$nights = (int)$_SESSION['bk_result']['nights']; 
	} else {
		if (isset($query['nights'])) { $nights = (int)$query['nights']; }
	}
	if (empty($nights)) {
		return array('error' => onrTranslate('Couldn`t add reservation'));
	}
	if (isset($params['config']['cells']['use_extra']) && is_string($params['config']['cells']['use_extra']) && !empty($params['config']['cells']['use_extra'])) { 
		$use_extra = $params['config']['cells']['use_extra']; 
	}
	if (isset($params['config']['cells']['use_guests']) && is_string($params['config']['cells']['use_guests']) && !empty($params['config']['cells']['use_guests'])) { 
		$use_guests = $params['config']['cells']['use_guests']; 
	}
	if (isset($params['config']['cells']['extra_price']) && onrIsString($params['config']['cells']['extra_price']) && !empty($params['config']['cells']['extra_price'])) {
		$extra_price = $params['config']['cells']['extra_price'];
	}
	if (isset($params['config']['cells']['price']) && onrIsString($params['config']['cells']['price']) && !empty($params['config']['cells']['price'])) {
		$price = $params['config']['cells']['price'];
	}
	if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !empty($params['config']['cells']['total'])) {
		$total = $params['config']['cells']['total'];
	}
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !empty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['phone']) && onrIsString($params['config']['cells']['phone']) && !empty($params['config']['cells']['phone'])) {
		$cell_phone = $params['config']['cells']['phone'];
	}
	if (isset($params['config']['cells']['comment']) && onrIsString($params['config']['cells']['comment']) && !empty($params['config']['cells']['comment'])) {
		$cell_comment = $params['config']['cells']['comment'];
	}
	$person = personData($params);
	if (!empty($person)) { 
		$_SESSION['bk_result']['person'] = $person;
		$result['person'] = $person;
	}
	$required = array($cell_name, $cell_phone);
	if (isset($params['config']['person']) && is_array($params['config']['person']) && isset($params['config']['person']['form']) && is_array($params['config']['person']['form'])) {
		$required = array();
		foreach($params['config']['person']['form'] as $n => $f) {
			if (isset($f['required']) && !empty($f['required'])) {
				$required[] = $n;
			}
		}
	}
	$error = checkRequiredFields($person, $required, $params);
	if (!empty($error)) {
		$result['failure'] = $error;
		return $result;
	}
	//ag_log($_SESSION['bk_result']);
	foreach ($post['room'] as $n => $roomID) {
		if (onrIsString($roomID) && !onrEmpty($roomID)) {
			$rate = false;
			$guests = 1;
			$extra = 0;
			$useguests = 0;
			$roomSpots = 1;
			$roomExtra = 0;
			if (isset($rates[$n]) && onrIsString($rates[$n]) && !onrEmpty($rates[$n])) { $rate = $rates[$n]; }
			if (isset($rooms[$n]) && is_array($rooms[$n]) && isset($rooms[$n][$roomID]) && is_array($rooms[$n][$roomID])) {
				if (isset($rooms[$n][$roomID][$use_extra])) { $extra = (int)$rooms[$n][$roomID][$use_extra]; }
				if (isset($rooms[$n][$roomID][$use_guests])) { $useguests = (int)$rooms[$n][$roomID][$use_guests]; }
				if (isset($query['adults'][$n])) { $guests = (int)$query['adults'][$n]; }
				/* check spots & extra guests count */
				if (isset($rooms[$n][$roomID][$cell_spots])) { $roomSpots = (int)$rooms[$n][$roomID][$cell_spots]; }
				if (isset($rooms[$n][$roomID][$cell_extra])) { $roomExtra = (int)$rooms[$n][$roomID][$cell_extra]; }
				if ($useguests + $extra > $roomSpots + $roomExtra) {
					$result['error'] = onrTranslate('Couldn`t add reservation');
					break;
				}
				/* --- */
				$result['order'][$n] = array('room' => $roomID, 'rate' => $rate, 'guests' => $guests, $use_guests => $useguests, 'extra' => $extra, 'nights' => $nights);
			} else {
				$error = onrTranslate('An unexpected error has occurred');
				break;
			}
		}
	}
	if (!empty($error)) {
		$result['error'] = $error;
		$result['order'] = null;
		return $result; 
	} // stop!
	$result = addBooking($result, $db, $params, $conf, $theme);
	return $result;
}// makeReservation



function sendMessageCancelled($item=array(), $params=array(), $conf=array(), $theme=array()) {
	if (!file_exists(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php')) { return false; }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	$settings = array();
	if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	$result = false;
	$cell_email = 'email';
	$cell_dates = 'booking_range';
	$cell_title = 'title';
	$cell_descr = 'description';
	$cell_name = 'name';
	$cell_signature = 'signature';
	$cell_attachment = 'attachment';
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !onrEmpty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['booking_range']) && onrIsString($params['config']['cells']['booking_range']) && !empty($params['config']['cells']['booking_range'])) {
		$cell_dates = $params['config']['cells']['booking_range'];
	}
	if (isset($params['config']['cells']['title']) && onrIsString($params['config']['cells']['title']) && !empty($params['config']['cells']['title'])) {
		$cell_title = $params['config']['cells']['title'];
	}
	if (isset($params['config']['cells']['description']) && onrIsString($params['config']['cells']['description']) && !empty($params['config']['cells']['description'])) {
		$cell_descr = $params['config']['cells']['description'];
	}
	if (isset($params['config']['cells']['name']) && onrIsString($params['config']['cells']['name']) && !empty($params['config']['cells']['name'])) {
		$cell_name = $params['config']['cells']['name'];
	}
	if (isset($params['config']['cells']['signature']) && onrIsString($params['config']['cells']['signature']) && !empty($params['config']['cells']['signature'])) {
		$cell_signature = $params['config']['cells']['signature'];
	}
	if (isset($params['config']['cells']['attachment']) && onrIsString($params['config']['cells']['attachment']) && !empty($params['config']['cells']['attachment'])) {
		$cell_attachment = $params['config']['cells']['attachment'];
	}
	
	$email = false;
	if (isset($item[$cell_email])) {
		$email = onrEmailValidate($item[$cell_email]);
	}
	if (empty($email)) { return $result; }
	$dates = '';
	if (isset($item[$cell_dates]) && !empty($item[$cell_dates]) && is_string($item[$cell_dates])) {
		$dates = $item[$cell_dates];
	}
	$lang = 'en';
	if (isset($params['config']['language']) && !empty($params['config']['language']) && is_string($params['config']['language'])) { 
		$lang = $params['config']['language']; 
	}
	$br = MY_PHP_EOL; // or none
	$teme = '';
	$from = '';
	$message = '';
	$attachment = '';
	
	$myUrl = myHomeUrl();
	
	$message .= '<h3 style="font-size: 21px; font-weight: normal; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: normal;"><span style="color: #c42124;">' . onrTranslate('Reservation cancelled') . '</span></h3>' . $br;
	if (!empty($dates)) { $message .= '<h4 style="font-size: 18px; font-weight: normal; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; margin: 0; margin-top: 6px; padding: 0; line-height: normal;"><span>' . onrTranslate('Dates') . ':</span> <span style="font-weight: 600;">' . $dates . '</span></h4>' . $br; }
	if (!empty($myUrl)) {
		$message .= '<a href="' . $myUrl . '" style="display: inline-block; margin: 0; margin-top: 18px;" target="_blank" rel="noopener">' . $myUrl . '</a>' . $br;
	}
	
	if (isset($settings[$cell_signature])) {
		$signature = onrTranslateData($settings[$cell_signature], $lang);
		if (!empty($signature) && is_string($signature)) {
			$signature = onrDisplayStr($signature, $params);
			$signature = str_replace(' />', '>', $signature);
			$settings[$cell_signature] = '';
			$message .= '<div style="margin: 18px 0 0 0; line-height: normal; font-size: 16px; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; color: #000;">' . $signature . '<div style="font-size: 0; line-height: 0; height: 0; padding: 0; margin: 0; border: none; clear: both;"></div></div>';
		}
	}
	
	$info = '';
	$client = onrClient();
	$info .= $br . '<span>' . onrTranslate('Date') . ': ' . date('d.m.Y H:i:s') . '</span>' . $br;
	if (is_array($client)) {
		if (isset($client['ip']) && !empty($client['ip']) && is_string($client['ip'])) {
			$info .= ' &bull; <span>IP: ' . $client['ip'] . '</span>' . $br;
		}
		if (isset($client['user_agent']) && !empty($client['user_agent']) && is_string($client['user_agent'])) {
			$info .= ' &bull; <span>Device: ' . $client['user_agent'] . '</span>' . $br;
		}
		if (isset($client['referer']) && !empty($client['referer']) && is_string($client['referer'])) {
			$info .= ' &bull; <span>Referer: ' . $client['referer'] . '</span>' . $br;
		}
	}
	$message .= '<div style="margin: 36px 0 0 0; line-height: normal; font-size: 12px; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; color: #415876;">' . $br . '<p style="margin: 0; line-height: normal;">' . $info . '</p>' . $br . '<p style="margin: 21px 0 0 0; padding: 15px 0 0 0; border-top: #dde2ee 1px solid; line-height: normal;">' . onrTranslate('The email was sent automatically, there is no need to reply to it.') . '</p>' . $br . '</div>';
	
	$m = emailMessageHtml($message, $params, $theme);
	$message = $m['html'];
	$name_from = $m['from'];
	$name_site = $m['name'];
	
	include_once(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php');
	if (function_exists('onrMailer')) {
		$from = '';
		if (!empty($name_site)) { $name_site = ' (' . $name_site . ')'; }
		$teme = onrTranslate('Reservation cancelled');
		if (!empty($name_from)) { $teme .= ' - ' . $name_from; }
		$teme .= $name_site;
		$attachment = false;
		if (isset($settings[$cell_attachment])) {
			$attachment = onrTranslateData($settings[$cell_attachment], $lang);
			if (!empty($attachment) && is_string($attachment)) {
				$attachment = onrAbsoluteUrl($attachment, $params, false, true);
			}
		}
		//ag_log($attachment);
		//ag_log($message, 'log.html', array('time' => false, 'add' => false));
		return onrMailer($email, $from, $name_from, $teme, $message, $attachment, $settings, $params);
	}
	
	return false;
}// sendMessageCancelled



function sendMessagePayed($data=array(), $params=array(), $theme=array()) {
	if (!is_array($data) || empty($data)) { return false; }
	if (!file_exists(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php')) { return false; }
	$url = false;
	$order = null;
	$email = false;
	$dates = false;
	if (isset($data['order']) && !empty($data['order']) && is_array($data['order'])) {
		$order = $data['order'];
	}
	if (!$order) { return false; }
	if (isset($data['url']) && !empty($data['url']) && is_string($data['url'])) {
		$url = $data['url'];
	}
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	$settings = array();
	if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	$cell_email = 'email';
	$cell_status = 'status';
	$cell_dates = 'booking_range';
	$cell_signature = 'signature';
	$cell_attachment = 'attachment';
	if (isset($params['config']['cells']['email']) && onrIsString($params['config']['cells']['email']) && !onrEmpty($params['config']['cells']['email'])) {
		$cell_email = $params['config']['cells']['email'];
	}
	if (isset($params['config']['cells']['status']) && onrIsString($params['config']['cells']['status']) && !onrEmpty($params['config']['cells']['status'])) {
		$cell_status = $params['config']['cells']['status'];
	}
	if (isset($params['config']['cells']['booking_range']) && onrIsString($params['config']['cells']['booking_range']) && !empty($params['config']['cells']['booking_range'])) {
		$cell_dates = $params['config']['cells']['booking_range'];
	}
	if (isset($params['config']['cells']['signature']) && onrIsString($params['config']['cells']['signature']) && !empty($params['config']['cells']['signature'])) {
		$cell_signature = $params['config']['cells']['signature'];
	}
	if (isset($params['config']['cells']['attachment']) && onrIsString($params['config']['cells']['attachment']) && !empty($params['config']['cells']['attachment'])) {
		$cell_attachment = $params['config']['cells']['attachment'];
	}
	if (isset($order[$cell_email]) && onrEmailValidate($order[$cell_email], $params)) {
		$email = $order[$cell_email];
	}
	if (!$email) { return false; }
	$status = 0;
	if (isset($data[$cell_status])) { $status = (int)$data[$cell_status]; }
	if ($status < 2) { return false; }
	if (isset($order[$cell_dates]) && !empty($order[$cell_dates]) && is_string($order[$cell_dates])) {
		$dates = $order[$cell_dates];
	}
	
	$display_status = onrTranslate('Prepayment has been made');
	if ($status > 2) { $display_status = onrTranslate('Order paid'); }
	
	$lang = 'en';
	if (isset($params['config']['language']) && !empty($params['config']['language']) && is_string($params['config']['language'])) { 
		$lang = $params['config']['language']; 
	}
	
	$br = MY_PHP_EOL; // or none
	$teme = '';
	$from = '';
	$attachment = '';
	
	$message = '';
	$message .= '<h3 style="font-size: 21px; font-weight: normal; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; margin: 0; padding: 0; line-height: normal;"><span style="color: #000;">' . onrTranslate('Payment notification') . '</span></h3>' . $br;
	if (!empty($dates)) { 
		$message .= '<h4 style="font-size: 18px; font-weight: normal; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; margin: 0; margin-top: 12px; padding: 0; line-height: normal;"><span>' . onrTranslate('Dates') . ':</span> <span style="font-weight: 600;">' . $dates . '</span></h4>' . $br; 
	}
	$message .= '<h4 style="font-size: 18px; font-weight: normal; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; margin: 0; margin-top: 0; padding: 0; line-height: normal;"><span>' . onrTranslate('Order status') . ':</span> <span style="font-weight: 600;">' . $display_status . '</span></h4>' . $br;
	
	if (!empty($url)) {
		$message .= '<div style="margin: 30px 0 0 0; line-height: normal; font-size: 16px; font-family: \'Tahoma\', \'Arial\', \'Helvetica\', \'sans-serif\', \'system-ui\'; text-align: center;">' . $br;
		$message .= '<a href="' . $url . '" target="_blank" rel="noopener" title="' . onrTranslate('Details') . '..." style="text-align: center; display: inline-block; line-height: 1; padding: 15px; background: #009961; color: #fff; text-decoration: none; border-radius: 8.7px; box-sizing: border-box; width: 240px; max-width: 100%;"><span>' . onrTranslate('Order page') . '&#160;&#160;&#10095;</span></a>' . $br;
		$message .= '</div>' . $br;
	}
	if (isset($settings[$cell_signature])) {
		$signature = onrTranslateData($settings[$cell_signature], $lang);
		if (!empty($signature) && is_string($signature)) {
			$signature = onrDisplayStr($signature, $params);
			$signature = str_replace(' />', '>', $signature);
			$settings[$cell_signature] = '';
			$message .= '<div style="margin: 30px 0 0 0; line-height: normal; font-size: 16px; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; color: #000;">' . $signature . '<div style="font-size: 0; line-height: 0; height: 0; padding: 0; margin: 0; border: none; clear: both;"></div></div>' . $br;
		}
	}
	$info = '';
	$client = onrClient();
	$info .= $br . '<span>' . onrTranslate('Date') . ': ' . date('d.m.Y H:i:s') . '</span>' . $br;
	if (is_array($client)) {
		if (isset($client['ip']) && !empty($client['ip']) && is_string($client['ip'])) {
			$info .= ' &bull; <span>IP: ' . $client['ip'] . '</span>' . $br;
		}
		if (isset($client['user_agent']) && !empty($client['user_agent']) && is_string($client['user_agent'])) {
			$info .= ' &bull; <span>Device: ' . $client['user_agent'] . '</span>' . $br;
		}
		if (isset($client['referer']) && !empty($client['referer']) && is_string($client['referer'])) {
			$info .= ' &bull; <span>Referer: ' . $client['referer'] . '</span>' . $br;
		}
	}
	
	$message .= '<div style="margin: 36px 0 0 0; line-height: normal; font-size: 12px; font-family: \'system-ui\', \'sans-serif\', \'Tahoma\', \'Arial\', \'Helvetica\'; color: #415876;">' . $br . '<p style="margin: 0; line-height: normal;">' . $info . '</p>' . $br . '<p style="margin: 21px 0 0 0; padding: 15px 0 0 0; border-top: #dde2ee 1px solid; line-height: normal;">' . onrTranslate('The email was sent automatically, there is no need to reply to it.') . '</p>' . $br . '</div>';
	
	$m = emailMessageHtml($message, $params, $theme);
	$message = $m['html'];
	$name_from = $m['from'];
	$name_site = $m['name'];
	include_once(OR_SYS_DIR . OR_DIRECTORY_SEPARATOR . 'mail.php');
	if (function_exists('onrMailer')) {
		$from = '';
		if (!empty($name_site)) { $name_site = ' (' . $name_site . ')'; }
		$teme = onrTranslate('Prepayment has been made');
		if ($status > 2) { $teme = onrTranslate('Order paid'); }
		if (!empty($name_from)) { $teme .= ' - ' . $name_from; }
		$teme .= $name_site;
		$attachment = false;
		if (isset($settings[$cell_attachment])) {
			$attachment = onrTranslateData($settings[$cell_attachment], $lang);
			if (!empty($attachment) && is_string($attachment)) {
				$attachment = onrAbsoluteUrl($attachment, $params, false, true);
			}
		}
		//ag_log($attachment);
		//ag_log($message, 'log.html', array('time' => false, 'add' => false));
		return onrMailer($email, $from, $name_from, $teme, $message, $attachment, $settings, $params);
	}
	return false;
}// sendMessagePayed



function onrOrderConfirm($db=array(), $params=array(), $conf=array(), $theme=array()) {
	$result = array();
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	$settings = array();
	if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	$cell_active = 'active';
	$cell_changed = 'changed';
	$cell_editor = 'editor';
	$cell_status = 'status';
	$cell_cancelled = 'cancelled';
	$cell_confirmation_code = 'confirmation_code';
	
	$cell_allow_cancelled = 'allow_cancelled';
	
	if (isset($params['config']['cells']['allow_cancelled']) && onrIsString($params['config']['cells']['allow_cancelled']) && !onrEmpty($params['config']['cells']['allow_cancelled'])) {
		$cell_allow_cancelled = $params['config']['cells']['allow_cancelled'];
	}
	if (!isset($settings[$cell_allow_cancelled]) || isset($settings[$cell_allow_cancelled]) && empty($settings[$cell_allow_cancelled])) {
		$result['error'] = onrTranslate('Access denied');
		return $result;
	}
	
	$id = false;
	$code = false;
	if (isset($_POST['confirm']) && !onrEmpty($_POST['confirm']) && onrIsString($_POST['confirm'])) {
		$id = clearQueryValues($_POST['confirm']);
	}
	if (isset($_POST['code']) && !onrEmpty($_POST['code']) && onrIsString($_POST['code'])) {
		$code = $_POST['code'];
	}
	if (onrEmpty($id)) {
		$result['error'] = onrTranslate('No Data');
		return $result;
	}
	if (onrEmpty($code)) {
		$result['warning'] = onrTranslate('Enter the confirmation code');
		return $result;
	}
	if (isset($params['config']['cells']['active']) && onrIsString($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) {
		$cell_active = $params['config']['cells']['active'];
	}
	if (isset($params['config']['cells']['changed']) && onrIsString($params['config']['cells']['changed']) && !empty($params['config']['cells']['changed'])) {
		$cell_changed = $params['config']['cells']['changed'];
	}
	if (isset($params['config']['cells']['editor']) && onrIsString($params['config']['cells']['editor']) && !empty($params['config']['cells']['editor'])) {
		$cell_editor = $params['config']['cells']['editor'];
	}
	if (isset($params['config']['cells']['status']) && onrIsString($params['config']['cells']['status']) && !empty($params['config']['cells']['status'])) {
		$cell_status = $params['config']['cells']['status'];
	}
	if (isset($params['config']['cells']['cancelled']) && onrIsString($params['config']['cells']['cancelled']) && !empty($params['config']['cells']['cancelled'])) {
		$cell_cancelled = $params['config']['cells']['cancelled'];
	}
	if (isset($params['config']['cells']['confirmation_code']) && onrIsString($params['config']['cells']['confirmation_code']) && !empty($params['config']['cells']['confirmation_code'])) {
		$cell_confirmation_code = $params['config']['cells']['confirmation_code'];
	}
	$ccode = 0;
	$table = 'orders';
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	if (isset($params['config']['tables']['orders']) && onrIsString($params['config']['tables']['orders']) && !empty($params['config']['tables']['orders'])) {
		$table = $params['config']['tables']['orders'];
	}
	/*
	$result['error'] = onrTranslate('Access denied');
	return $result;
	*/
	$item = onrGetItem($id, $table, 'id', $db, $params);
	if (is_array($item) && isset($item[0]) && is_array($item[0])) {
		$item = $item[0];
	} else {
		$item = null;
	}
	
	if (empty($item)) {
		$result['error'] = onrTranslate('The entry does not exist');
		return $result;
	}
	
	if (isset($item[$cell_confirmation_code])) {
		$ccode = $item[$cell_confirmation_code];
	}
	if (empty($ccode)) {
		$result['warning'] = onrTranslate('Confirmation failed');
		return $result;
	}
	if ($code != $ccode) {
		$result['warning'] = onrTranslate('Invalid confirmation code');
		return $result;
	}
	$active = 1;
	if (isset($item[$cell_active])) {
		$active = (int)$item[$cell_active];
	}
	if (empty($active)) {
		$result['warning'] = onrTranslate('Reservation cancelled');
		return $result;
	}
	/*
	if (isset($item[$cell_cancelled]) && !empty($item[$cell_cancelled])) {
		$result['warning'] = onrTranslate('Reservation cancelled');
		return $result;
	}
	*/
	$status = 0;
	if (isset($item[$cell_status]) && !empty($item[$cell_status])) {
		$status = (int)$item[$cell_status];
	}
	if ($status > 0) {
		$result['warning'] = onrTranslate('The order is confirmed');
		return $result;
	}
	
	$editor = array('id' => 'Client', 'client' => onrBookClient());
	$editor_value = json_encode($editor, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	
	$update = '';

	$update .= ' `' . $cell_status . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN 1 ";
	$update .= 'ELSE `' . $cell_status . '` END,';
	
	$update .= ' `' . $cell_editor . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN '" . $editor_value . "' ";
	$update .= 'ELSE `' . $cell_editor . '` END,';
	
	$update .= ' `' . $cell_changed . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN " . time() . " ";
	$update .= 'ELSE `' . $cell_changed . '` END';
	
	$query = "UPDATE `" . $prefix . $table . "` SET " . $update;
	//$result['query'] = $query;
	//$params['return_data'] = true;
	$result['success'] = onrSetQueryData($db, $params, $query);
	
	if (!empty($result['success'])) {
		//sendMessage
	}
	//ag_log($result['success']);
	return $result;
}



function onrOrderCancel($db=array(), $params=array(), $conf=array(), $theme=array()) {
	$result = array();
	if (!is_array($params)) { $params = array(); }
	if (!isset($params['config']) || isset($params['config']) && !is_array($params['config'])) { $params['config'] = array(); }
	if (!isset($params['config']['cells']) || isset($params['config']['cells']) && !is_array($params['config']['cells'])) { $params['config']['cells'] = array(); }
	if (!isset($params['config']['tables']) || isset($params['config']['tables']) && !is_array($params['config']['tables'])) { $params['config']['tables'] = array(); }
	$settings = array();
	if (isset($params['config']['settings']) && is_array($params['config']['settings'])) {
		$settings = $params['config']['settings'];
	}
	$cell_active = 'active';
	$cell_changed = 'changed';
	$cell_editor = 'editor';
	$cell_cancelled = 'cancelled';
	
	$cell_allow_cancelled = 'allow_cancelled';
	
	if (isset($params['config']['cells']['allow_cancelled']) && onrIsString($params['config']['cells']['allow_cancelled']) && !onrEmpty($params['config']['cells']['allow_cancelled'])) {
		$cell_allow_cancelled = $params['config']['cells']['allow_cancelled'];
	}
	if (!isset($settings[$cell_allow_cancelled]) || isset($settings[$cell_allow_cancelled]) && empty($settings[$cell_allow_cancelled])) {
		$result['error'] = onrTranslate('Access denied');
		return $result;
	}
	
	$id = false;
	if (isset($_POST['cancel']) && !onrEmpty($_POST['cancel']) && onrIsString($_POST['cancel'])) {
		$id = clearQueryValues($_POST['cancel']);
	}
	if (onrEmpty($id)) {
		$result['error'] = onrTranslate('No Data');
		return $result;
	}
	if (isset($params['config']['cells']['active']) && onrIsString($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) {
		$cell_active = $params['config']['cells']['active'];
	}
	if (isset($params['config']['cells']['changed']) && onrIsString($params['config']['cells']['changed']) && !empty($params['config']['cells']['changed'])) {
		$cell_changed = $params['config']['cells']['changed'];
	}
	if (isset($params['config']['cells']['editor']) && onrIsString($params['config']['cells']['editor']) && !empty($params['config']['cells']['editor'])) {
		$cell_editor = $params['config']['cells']['editor'];
	}
	if (isset($params['config']['cells']['cancelled']) && onrIsString($params['config']['cells']['cancelled']) && !empty($params['config']['cells']['cancelled'])) {
		$cell_cancelled = $params['config']['cells']['cancelled'];
	}
	$table = 'orders';
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { $prefix = $db['prefix']; }
	if (isset($params['config']['tables']['orders']) && onrIsString($params['config']['tables']['orders']) && !empty($params['config']['tables']['orders'])) {
		$table = $params['config']['tables']['orders'];
	}
	/*
	$result['error'] = onrTranslate('Access denied');
	return $result;
	*/
	$item = onrGetItem($id, $table, 'id', $db, $params);
	if (is_array($item) && isset($item[0]) && is_array($item[0])) {
		$item = $item[0];
	} else {
		$item = null;
	}
	
	if (empty($item)) {
		$result['error'] = onrTranslate('The entry does not exist');
		return $result;
	}
	$active = 1;
	if (isset($item[$cell_active])) {
		$active = (int)$item[$cell_active];
	}
	if (empty($active)) {
		$result['warning'] = onrTranslate('Reservation cancelled');
		return $result;
	}
	$cancelled = 0;
	if (isset($item[$cell_cancelled])) {
		$cancelled = (int)$item[$cell_cancelled];
	}
	
	$editor = array('id' => 'Client', 'client' => onrBookClient());
	$editor_value = json_encode($editor, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	
	$update = '';
	
	$update .= ' `' . $cell_active . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN 0 ";
	$update .= 'ELSE `' . $cell_active . '` END,';
	
	$update .= ' `' . $cell_cancelled . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN 1 ";
	$update .= 'ELSE `' . $cell_cancelled . '` END,';
	
	$update .= ' `' . $cell_editor . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN '" . $editor_value . "' ";
	$update .= 'ELSE `' . $cell_editor . '` END,';
	
	$update .= ' `' . $cell_changed . '` = CASE ';
	$update .= "WHEN `id` = '" . $id . "' THEN " . time() . " ";
	$update .= 'ELSE `' . $cell_changed . '` END';
	
	$query = "UPDATE `" . $prefix . $table . "` SET " . $update;
	//$result['query'] = $query;
	//$params['return_data'] = true;
	$result['success'] = onrSetQueryData($db, $params, $query);
	
	if (!empty($result['success']) && empty($cancelled)) {
		sendMessageCancelled($item, $params, $conf, $theme);
	}
	//ag_log($result['success']);
	return $result;
}



class onrOrder {
	
	protected $db = array();
	protected $params = array();
	protected $link = null;
	public $theme = array();
	public $prefix = '';
	public $table = '';
	public $error = false;
	public $result = null;
	
	public function connect($db=array(), $params=array(), $theme=array()) {
		if (!is_array($db)) { $db = array(); }
		if (!is_array($params)) { $params = array(); }
		if (!is_array($theme)) { $theme = array(); }
		if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) {
			$this->error = onrTranslate('Error in connection data'); 
			return $this; 
		}
		$this->db = $db;
		$this->params = $params;
		$this->theme = $theme;
		$this->table = 'orders';
		if (!isset($this->params['config']) || isset($this->params['config']) && !is_array($this->params['config'])) { $this->params['config'] = array(); }
		if (!isset($this->params['config']['tables']) || isset($this->params['config']['tables']) && !is_array($this->params['config']['tables'])) { 
			$this->params['config']['tables'] = array(); 
		}
		if (!isset($this->params['config']['cells']) || isset($this->params['config']['cells']) && !is_array($this->params['config']['cells'])) { 
			$this->params['config']['cells'] = array(); 
		}
		$prefix = '';
		if (isset($db['prefix']) && onrIsString($db['prefix']) && !onrEmpty($db['prefix'])) { 
			$prefix = $db['prefix'];
			$this->prefix = $prefix;
		}
		if (isset($this->params['config']['tables']['orders']) && !onrEmpty($this->params['config']['tables']['orders']) && onrIsString($this->params['config']['tables']['orders'])) {
			$this->table = $this->params['config']['tables']['orders'];
		}
		
		return $this;
	}
	public function get($id='') {
		if ($this->error) {
			return array('error' => $this->error);
		}
		$table = $this->table;
		if (empty($table) || onrEmpty($id) || !onrIsString($id)) {
			return array('error' => onrTranslate('No value'));
		}
		try {
			mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
			$this->link = new mysqli($this->db['host'], $this->db['user'], $this->db['password'], $this->db['database'], ONR_MYSQL_PORT);
			$this->link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
			$err = mysqli_error($this->link);
			if ($err) { $this->error = $err; }
		} catch (Exception $e) {
			$this->error = $e->getMessage();
		}
		
		if (!$this->link) {
			return array('error' => onrTranslate('No database connection'));
		}
		if ($this->error) {
			return array('error' => $this->error);
		}
		
		$this->params['link'] = $this->link;
		onrCharset($this->db, $this->params);
		
		$query = "SELECT * FROM `" . $this->prefix . $table . "` WHERE id='" . $id . "'";
		$d = $this->link->query($query);
		$item = array();
		if (isset($d->num_rows) && $d->num_rows > 0) {
			while($row = $d->fetch_assoc()) {
				$item[] = $row;
			}
		}
		if (!isset($item[0]) || isset($item[0]) && empty($item[0]) || isset($item[0]) && !is_array($item[0])) {
			return array('error' => onrTranslate('Not found'));
		}
		return onrFinalData($item[0]);
	}
	public function set($data=array()) {
		
		if ($this->error) {
			return array('error' => $this->error);
		}
		
		if (!is_array($data)) { $data = array(); }
		if (empty($data)) {
			return array('error' => onrTranslate('No data'));
		}
		
		$id = false;
		$table = $this->table;
		
		if (isset($data['id']) && !onrEmpty($data['id']) && onrIsString($data['id'])) {
			$id = $data['id'];
		}
		$get = 'status';
		if (empty($id) && isset($this->theme['pages']) && is_array($this->theme['pages'])) {
			foreach($this->theme['pages'] as $key => $prm) {
				if (isset($prm['status']) && !empty($prm['status'])) {
					$get = $key;
					break;
				}
			}
			if (isset($_GET[$get]) && !onrEmpty($_GET[$get]) && onrIsString($_GET[$get])) {
				$id = clearQueryValues($_GET[$get]);
			}
		}
		
		if (empty($id) || empty($table)) {
			return array('error' => onrTranslate('No value'));
		}
		
		try {
			mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
			$this->link = new mysqli($this->db['host'], $this->db['user'], $this->db['password'], $this->db['database'], ONR_MYSQL_PORT);
			$this->link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
			$err = mysqli_error($this->link);
			if ($err) { $this->error = $err; }
		} catch (Exception $e) {
			$this->error = $e->getMessage();
		}
		
		if (!$this->link) {
			return array('error' => onrTranslate('No database connection'));
		}
		if ($this->error) {
			return array('error' => $this->error);
		}
		
		$this->params['link'] = $this->link;
		onrCharset($this->db, $this->params);
		
		$query = "SELECT * FROM `" . $this->prefix . $table . "` WHERE id='" . $id . "'";
		$d = $this->link->query($query);
		$item = array();
		if (isset($d->num_rows) && $d->num_rows > 0) {
			while($row = $d->fetch_assoc()) {
				$item[] = $row;
			}
		}
		if (!isset($item[0]) || isset($item[0]) && empty($item[0]) || isset($item[0]) && !is_array($item[0])) {
			return array('error' => onrTranslate('Not found'));
		}
		
		$data = clearQueryValues($data);
		
		$params = $this->params;
		
		$cell_active = 'active';
		$cell_changed = 'changed';
		$cell_editor = 'editor';
		$cell_cancelled = 'cancelled';
		$cell_payment_date = 'payment_date';
		$cell_status = 'status';
		$cell_paid = 'paid';
		$cell_total = 'total';
		
		if (isset($params['config']['cells']['active']) && onrIsString($params['config']['cells']['active']) && !empty($params['config']['cells']['active'])) {
			$cell_active = $params['config']['cells']['active'];
		}
		if (isset($params['config']['cells']['changed']) && onrIsString($params['config']['cells']['changed']) && !empty($params['config']['cells']['changed'])) {
			$cell_changed = $params['config']['cells']['changed'];
		}
		if (isset($params['config']['cells']['editor']) && onrIsString($params['config']['cells']['editor']) && !empty($params['config']['cells']['editor'])) {
			$cell_editor = $params['config']['cells']['editor'];
		}
		if (isset($params['config']['cells']['cancelled']) && onrIsString($params['config']['cells']['cancelled']) && !empty($params['config']['cells']['cancelled'])) {
			$cell_cancelled = $params['config']['cells']['cancelled'];
		}
		if (isset($params['config']['cells']['payment_date']) && onrIsString($params['config']['cells']['payment_date']) && !empty($params['config']['cells']['payment_date'])) {
			$cell_payment_date = $params['config']['cells']['payment_date'];
		}
		
		if (isset($params['config']['cells']['status']) && onrIsString($params['config']['cells']['status']) && !empty($params['config']['cells']['status'])) {
			$cell_status = $params['config']['cells']['status'];
		}
		if (isset($params['config']['cells']['paid']) && onrIsString($params['config']['cells']['paid']) && !empty($params['config']['cells']['paid'])) {
			$cell_paid = $params['config']['cells']['paid'];
		}
		if (isset($params['config']['cells']['total']) && onrIsString($params['config']['cells']['total']) && !empty($params['config']['cells']['total'])) {
			$cell_total = $params['config']['cells']['total'];
		}
		
		$total = 0;
		$paid = 0;
		$status = 0;
		$auto = true;
		
		$cells = array($cell_status, $cell_paid); // allow cells for order change row in db
		
		foreach($cells as $n => $k) {
			if (isset($data[$k])) {
				$auto = false;
				break;
			}
		}
		
		if (isset($item[0][$cell_total]) && !onrEmpty($item[0][$cell_total]) && (float)$item[0][$cell_total] > 0) { $total = (float)$item[0][$cell_total]; }
		if (isset($item[0][$cell_paid]) && !onrEmpty($item[0][$cell_paid]) && (float)$item[0][$cell_paid] > 0) { $paid = (float)$item[0][$cell_paid]; }
		if (isset($data['amount']) && !onrEmpty($data['amount']) && (float)$data['amount'] > 0) { $paid = $paid + (float)$data['amount']; }
		if (!empty($paid)) {
			if ($paid < $total) { 
				$status = 2; 
			}
			if ($paid >= $total) { 
				$status = 3; 
			}
		}
		
		$editor = array('id' => 'Client', 'client' => onrBookClient());
		$editor_value = json_encode($editor, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		
		$query = '';
		$update = '';
		
		$autoFillCells = array($cell_payment_date, $cell_editor, $cell_changed);
		foreach($autoFillCells as $j => $v) {
			if (isset($data[$v])) { unset($data[$v]); }
		}
		
		if ($auto && $paid && $status) {
			
			$update .= ' `' . $cell_status . '` = CASE ';
			$update .= "WHEN `id` = '" . $id . "' THEN '" . $status . "' ";
			$update .= 'ELSE `' . $cell_status . '` END,';
			
			$update .= ' `' . $cell_paid . '` = CASE ';
			$update .= "WHEN `id` = '" . $id . "' THEN '" . $paid . "' ";
			$update .= 'ELSE `' . $cell_paid . '` END,';
			
		} else {
			
			$params['table'] = $table;
			$columns = onrGetColumns($params);
			foreach($cells as $i => $name) {
				if (isset($data[$name])) {
					$type = '';
					if (!empty($columns) && isset($columns[$name]) && is_array($columns[$name]) && isset($columns[$name]['type'])) {
						$type = $columns[$name]['type'];
					}
					$update .= ' `' . $name . '` = CASE ';
					if ($type == 'date' || $type == 'int' || $type == 'number' || $type == 'float') {
						if (onrEmpty($data[$name])) { $data[$name] = 0; }
						if ($type == 'float' || $type == 'date') { $data[$name] = (float)$data[$name]; }
						if ($type == 'int' || $type == 'number') { $data[$name] = (int)$data[$name]; }
						$update .= "WHEN `id` = '" . $id . "' THEN " . $data[$name] . " ";
					} else {
						$update .= "WHEN `id` = '" . $id . "' THEN '" . $data[$name] . "' ";
					}
					$update .= 'ELSE `' . $name . '` END,';
				}
			}
			
		}
		
		if (empty($update)) {
			return array('error' => onrTranslate('No value'));
		}
		
		$time = time();
		
		$update .= ' `' . $cell_payment_date . '` = CASE ';
		$update .= "WHEN `id` = '" . $id . "' THEN " . $time . " ";
		$update .= 'ELSE `' . $cell_changed . '` END,';
		
		$update .= ' `' . $cell_editor . '` = CASE ';
		$update .= "WHEN `id` = '" . $id . "' THEN '" . $editor_value . "' ";
		$update .= 'ELSE `' . $cell_editor . '` END,';

		$update .= ' `' . $cell_changed . '` = CASE ';
		$update .= "WHEN `id` = '" . $id . "' THEN " . $time . " ";
		$update .= 'ELSE `' . $cell_changed . '` END';

		$query = "UPDATE `" . $this->prefix . $table . "` SET " . $update;
		
		$res = null;
		
		try {
			$res = $this->link->query($query);
		} catch (Exception $e) {
			$this->error = $e->getMessage();
		}
		
		$err = mysqli_error($this->link);
		if ($err) { $this->error = $err; }
		mysqli_close($this->link);
		if ($this->error) {
			return array('error' => $this->error);
		}
		if ($res) {
			$data['id'] = $id;
			$data['order'] = $item[0];
			$url = onrUrl();
			$orderUrl = onrDeleteGet($url['url'], $get);
			$data['url'] = $orderUrl . onrGetChar($orderUrl) . $get . '=' . $id;
			if (!isset($data[$cell_status])) {
				$data[$cell_status] = $status;
			}
			if (isset($data['notification']) && !empty($data['notification'])) {
				/* send email notification */
				sendMessagePayed($data, $this->params, $this->theme);
			}
			if (isset($data['error'])) { unset($data['error']); }
			return $data;
		}
		return array('error' => onrTranslate('An unexpected error has occurred'));
	}
}// onrOrder



/* rest || query */



$result = array();
if (!isset($_SESSION['bk_result'])) { $_SESSION['bk_result'] = array(); }
if (!isset($_SESSION['bk_webp'])) { $_SESSION['bk_webp'] = onrMimeBrowserSupport('webp'); }

$onrParams['config'] = $onrConfig; /* update conf for tables name */ //ag_log($onrConfig);

if (!isset($onrThemeConfig)) { $onrThemeConfig = array(); }

$disabledDates = onrDisabledDates($onrDB, $onrParams, $onrThemeConfig);

if (isset($_GET['rest'])) {
	if (isset($_SERVER['HTTP_ORIGIN'])) {
		header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
	} else {
		header('Access-Control-Allow-Origin: *');
	}
	header('Access-Control-Allow-Credentials: true');
	header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
	header('Access-Control-Max-Age: 1000');
	header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
	
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	$sessionStart = false;
	if (!session_id()) { 
		if (session_start()) { $sessionStart = true; }
	} else {
		$sessionStart = true;
	}
	
	if (isset($_POST['thumbs']) && is_array($_POST['thumbs']) && !empty($_POST['thumbs'])) {
		if (!isset($_SESSION['bk_thumbs'])) { $_SESSION['bk_thumbs'] = array(); }
		foreach($_POST['thumbs'] as $k => $v) {
			$_SESSION['bk_thumbs'][$k] = $v;
		}
	}
	if (isset($_GET['search'])) {
		$bookQuery = onrGetPostData($maxRooms, $maxAdults, $maxChildren, $childrenAgeRange, $minBookingDate, $maxBookingDate, $minBookingNights, $maxBookingNights);
		if ($aggregatorOn) {
			$result = onrAggregator($bookQuery, $onrParams);
		} else {
			$result = onrGetBookResult($onrDB, $onrParams, $bookQuery);
			$result = resultAdditionalTables($result, $onrDB, $onrParams);
			$result = priceShowCalculation($result, $onrDB, $onrParams, $bookQuery);
		}
		if (!isset($_SESSION['bk_result'])) { $_SESSION['bk_result'] = array(); }
		$_SESSION['bk_result'] = $result;
	}
	if (isset($_GET['reservation'])) {
		//ag_log($_SESSION['bk_result']);
		$result = makeReservation($onrDB, $onrParams, $onrConfig, $onrThemeConfig);
	}
	if (isset($_GET['person'])) {
		$person = personData($onrParams);
		if (!empty($person)) {
			if (!isset($_SESSION['bk_result'])) { $_SESSION['bk_result'] = array(); }
			$_SESSION['bk_result']['person'] = $person; 
		}
	}
	if (isset($_SESSION['bk_result']) && is_array($_SESSION['bk_result']) && isset($_SESSION['bk_result']['person']) && is_array($_SESSION['bk_result']['person'])) { 
		$result['person'] = $_SESSION['bk_result']['person']; 
	}
	if (isset($onrConfig['person']) && is_array($onrConfig['person']) && isset($result['config']) && is_array($result['config'])) {
		if (isset($onrConfig['person']['form']) && is_array($onrConfig['person']['form'])) {
			$result['config']['form'] = $onrConfig['person']['form'];
		}
	}
	if (isset($_GET['get_time'])) {
		$result = array();
		$result['date_time'] = date('Y-m-d H:i:s');
		$result['year'] = (int)date('Y');
		$result['month'] = (int)date('m');
		$result['day'] = (int)date('d');
		$result['hours'] = (int)date('H');
		$result['minutes'] = (int)date('i');
		$result['seconds'] = (int)date('s');
		$result['week'] = (int)date('W');
		$result['weekday'] = (int)date('w');
		$result['days'] = (int)date('t');
		$result['time'] = time();
		$result['microtime'] = microtime();
		$onrCurrentTimeZone = '';
		if (function_exists('date_default_timezone_get')) { $onrCurrentTimeZone = date_default_timezone_get(); }
		$result['timezone'] = $onrCurrentTimeZone;
	}
	if (isset($_GET['cancel'])) {
		$result = array();
		$result = onrOrderCancel($onrDB, $onrParams, $onrConfig, $onrThemeConfig);
	}
	if (isset($_GET['confirm'])) {
		$result = array();
		$result = onrOrderConfirm($onrDB, $onrParams, $onrConfig, $onrThemeConfig);
	}
	
	$result['session_start'] = $sessionStart;
	
	/* return result */
	die (json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); // | JSON_PRETTY_PRINT
	
} else {
	
	if (isset($_GET['query'])) { /* noscript */
		$bookQuery = onrGetPostData($maxRooms, $maxAdults, $maxChildren, $childrenAgeRange, $minBookingDate, $maxBookingDate, $minBookingNights, $maxBookingNights);
	}
	
}
?>