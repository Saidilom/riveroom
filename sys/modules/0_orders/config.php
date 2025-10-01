<?php
if (!isset($onrIndex) || !isset($onrParams) || !isset($onrDB)) { die(); }



$onrOrdersTableName = 'orders';
$onrOrdPrefix = '';
if (isset($onrDB['prefix']) && onrIsString($onrDB['prefix']) && !empty($onrDB['prefix'])) { $onrOrdPrefix = $onrDB['prefix']; }



if (isset($onrParams['tables']) && is_array($onrParams['tables'])) {
	if (isset($onrParams['tables'][$onrOrdPrefix . $onrOrdersTableName]) && is_array($onrParams['tables'][$onrOrdPrefix . $onrOrdersTableName])) {
		if (isset($onrParams['tables'][$onrOrdPrefix . $onrOrdersTableName]['config']) && is_array($onrParams['tables'][$onrOrdPrefix . $onrOrdersTableName]['config'])) {
			if (!$onrModulesIsAdm) {
				$onrParams['tables'][$onrOrdPrefix . $onrOrdersTableName]['config']['active'] = 0;
			}
			$onrParams['tables'][$onrOrdPrefix . $onrOrdersTableName]['config']['description'] = onrTranslate('Only for working with the list');
		}
	}
}



$ord_conf = array(
	'url' => onrUrl(),
	'name' => basename(__FILE__),
	'dir' => dirname(__FILE__),
	'type' => 'json',
	'lang' => 'en'
);



if (isset($onrParams['config']) && is_array($onrParams['config'])) {
	if (isset($onrParams['config']['language']) && is_string($onrParams['config']['language']) && !empty($onrParams['config']['language'])) {
		$ord_conf['lang'] = $onrParams['config']['language']; //ag_log($ord_conf['lang']);
	}
	if (isset($onrParams['config']['admin']) && is_string($onrParams['config']['admin']) && !empty($onrParams['config']['admin'])) {
		$ord_conf['admin'] = $onrParams['config']['admin'];
	}
}



function onrArrayById($array=array()) {
	if (!is_array($array)) { return array(); }
	$res = array();
	foreach($array as $i => $val) {
		if (is_array($val) && isset($val['id']) && !onrEmpty($val['id']) && onrIsString($val['id'])) {
			$res[$val['id']] = $val;
		}
	}
	return $res;
}



function onrFindItemsFromDB($id='', $table='', $db=array(), $params=array()) {
	$res = null;
	$res = onrGetItem($id, $table, 'id', $db, $params);
	if (is_array($res) && isset($res['error'])) { $res = null; }
	if (!is_array($res) || onrEmpty($res)) { $res = null; }
	if (isset($res[0]) && is_array($res[0]) && !empty($res[0])) {
		$res = onrFinalData($res);
	} else {
		$res = null;
	}
	return $res;
}



function onrOrdersWithIdItems($orders=array(), $items=array(), $key='', $db=array(), $params=array(), $table='') {
	if (!is_array($orders)) { return array(); }
	if (!is_array($items)) { return $orders; }
	if (!onrIsString($key) || onrEmpty($key)) { return $orders; }
	foreach($orders as $oid => $item) {
		if (isset($item[$key]) && !onrEmpty($item[$key])) {
			if (is_array($item[$key])) {
				foreach($item[$key] as $i => $id) {
					if (onrIsString($id) && !onrEmpty($id)) {
						if (isset($items[$id]) && is_array($items[$id]) && !empty($items[$id])) {
							$orders[$oid][$key][$i] = $items[$id];
						} else {
							$orders[$oid][$key][$i] = onrFindItemsFromDB($id, $table, $db, $params);
							if (empty($orders[$oid][$key][$i])) { unset($orders[$oid][$key][$i]); }
						}
					}
				}
			}
			if (onrIsString($item[$key])) {
				$orders[$oid][$key] = array();
				$id = $item[$key];
				if (isset($items[$id]) && is_array($items[$id]) && !empty($items[$id])) {
					$orders[$oid][$key][0] = $items[$id];
				} else {
					$orders[$oid][$key][0] = onrFindItemsFromDB($id, $table, $db, $params);
					if (empty($orders[$oid][$key][0])) { unset($orders[$oid][$key][0]); }
				}
			}
		}
	}
	return $orders;
}



function onrGetIdFromSearch($search='', $table='', $params=array(), $db=array()) {
	if (!is_string($search) || onrEmpty($search)) { return array(); }
	if (mb_strlen($search, 'UTF-8') < 3) { return array(); }
	if (!is_string($table) || onrEmpty($table)) { return array(); }
	$res = array();
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	$searchQ = '';
	$filterQ = '';
	$params['table'] = $prefix . $table;
	$searchQ = onrSearch($search, $params, $filterQ);
	$searchFilterQ = onrSearchAndFilter($searchQ, $filterQ);
	
	$query = "SELECT * FROM `" . $prefix . $table . "`";
	$query .= $searchFilterQ;
	
	$items = onrNewQuery($db, $params, $query, true); //ag_log($query);
	if (!empty($items) && is_array($items) && !isset($items['error'])) {
		foreach($items as $i => $item) {
			if (is_array($item) && isset($item['id']) && !onrEmpty($item['id']) && onrIsString($item['id'])) {
				$res[] = $item['id'];
			}
		}
	}
	return $res;
}



function onrOrdersExtraData($orders=array(), $conf=array(), $params=array()) {
	if (!is_array($orders)) { return array(); }
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	$cell_created = 'created';
	$cell_booking_range = 'booking_range';
	$cell_check_out = 'check_out';
	if (isset($conf['cells']) && is_array($conf['cells'])) {
		if (isset($conf['cells']['created']) && !onrEmpty($conf['cells']['created']) && onrIsString($conf['cells']['created'])) {
			$cell_created = $conf['cells']['created'];
		}
		if (isset($conf['cells']['booking_range']) && !onrEmpty($conf['cells']['booking_range']) && onrIsString($conf['cells']['booking_range'])) {
			$cell_booking_range = $conf['cells']['booking_range'];
		}
		if (isset($conf['cells']['check_out']) && !onrEmpty($conf['cells']['check_out']) && onrIsString($conf['cells']['check_out'])) {
			$cell_check_out = $conf['cells']['check_out'];
		}
	}
	$now = time();
	$eviction_time = '15:00:00';
	if (isset($conf['eviction_time']) && is_string($conf['eviction_time']) && !onrEmpty($conf['eviction_time'])) {
		$eviction_time = $conf['eviction_time'];
	}
	foreach ($orders as $i => $item) {
		if (is_array($item)) {
			if (isset($item[$cell_created])) {
				$orders[$i]['added_date_time'] = date('d.m.Y H:i:s', (int)$item[$cell_created]);
			}
			if (isset($item[$cell_check_out]) && (int)$item[$cell_check_out] > 0) {
				$d = date('Y-m-d', (int)$item[$cell_check_out]) . ' ' . $eviction_time;
				$t = strtotime($d);
				if ($now > $t) { $orders[$i]['noactual'] = 1; }
			} else {
				if (isset($item[$cell_booking_range]) && is_string($item[$cell_booking_range])) {
					$a = explode(' - ', $item[$cell_booking_range]);
					if (isset($a[1])) {
						$t = strtotime($a[1] . ' ' . $eviction_time);
						if ($now > $t) {
							$orders[$i]['noactual'] = 1;
						}
					}
				}
			}
		}
	}
	return $orders;
}



function onrCreateOrdersTable($table='', $db=array(), $params=array()) {
	if (onrEmpty($table) || onrEmpty($db) || !onrIsString($table) || !is_array($db)) { return false; }
	$query = onrCreateTable($table, $params);
	onrNewQuery($db, $params, $query);
	return true;
}



function onrGetOrdersList($post=array(), $conf=array(), $params=array(), $db=array(), $user=array()) {
	if (!is_array($post)) { $post = array(); }
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($db)) { $db = array(); }
	$res = array();
	$res['config'] = $conf;
	$res['result'] = null;
	if (empty($user) || !is_array($user)) {
		$res['error'] = onrTranslate('unauthorized');
		return $res;
	}
	$userID = false;
	if (isset($user['id']) && !onrEmpty($user['id']) && onrIsString($user['id'])) {
		$userID = $user['id'];
	}
	if (empty($userID)) {
		$res['error'] = onrTranslate('unauthorized');
		return $res; 
	}
	$res['user'] = $user;
	
	$res['result'] = array();
	$res['errors'] = array();
	$res['warnings'] = array();
	$res['messages'] = array();
	
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	
	$ordersTable = 'orders';
	$roomsTable = 'rooms';
	$ratesTable = 'rates';
	
	if (isset($conf['tables']) && is_array($conf['tables'])) {
		if (isset($conf['tables']['orders']) && !empty($conf['tables']['orders']) && is_string($conf['tables']['orders'])) { $ordersTable = $conf['tables']['orders']; }
		if (isset($conf['tables']['rooms']) && !empty($conf['tables']['rooms']) && is_string($conf['tables']['rooms'])) { $roomsTable = $conf['tables']['rooms']; }
		if (isset($conf['tables']['rates']) && !empty($conf['tables']['rates']) && is_string($conf['tables']['rates'])) { $ratesTable = $conf['tables']['rates']; }
	}
	
	/* get rooms all */
	$res['result']['rooms'] = null;
	$limitRooms = 300;
	$params['query_limit'] = $limitRooms;
	$rooms = onrGetList($prefix . $roomsTable, $db, $params);
	unset($params['query_limit']);
	if (!empty($rooms) && is_array($rooms)) {
		if (isset($rooms['error']) && !empty($rooms['error'])) {
			$res['errors']['rooms'] = $rooms['error'];
			$rooms = null;
		} else {
			$rooms = onrFinalData($rooms);
			$rooms = onrArrayById($rooms);
			$res['result']['rooms'] = $rooms;
		}
	} else {
		$res['errors']['rooms'] = '<strong>' . onrTranslate('Rooms') . ':</strong> ' . onrTranslate('No data') . '...';
		$rooms = null;
	}
	/* /get rooms all */
	
	/* get rates all */
	$res['result']['rates'] = null;
	$limitRates = 300;
	$params['query_limit'] = $limitRates;
	$rates = onrGetList($prefix . $ratesTable, $db, $params);
	unset($params['query_limit']);
	if (!empty($rates) && is_array($rooms)) {
		if (isset($rates['error']) && !empty($rates['error'])) {
			//$res['errors']['rates'] = $rates['error'];
			$rates = null;
		} else {
			$rates = onrFinalData($rates);
			$rates = onrArrayById($rates);
			$res['result']['rates'] = $rates;
		}
	} else {
		//$res['errors']['rates'] = '<strong>' . onrTranslate('Rooms') . ':</strong> ' . onrTranslate('No data') . '...';
		$rates = null;
	}
	/* /get rates all */
	
	$cell_active = 'active';
	$cell_sort = 'sort';
	$cell_rooms = 'rooms';
	$cell_rates = 'rates';
	$cell_check_in = 'check_in';
	$cell_check_out = 'check_out';
	$cell_paid = 'paid';
	$cell_status = 'status';
	$cell_booking_range_dates = 'booking_range_dates';
	
	if (isset($conf['cells']) && is_array($conf['cells'])) {
		if (isset($conf['cells']['active']) && !onrEmpty($conf['cells']['active']) && onrIsString($conf['cells']['active'])) {
			$cell_active = $conf['cells']['active'];
		}
		if (isset($conf['cells']['sort']) && !onrEmpty($conf['cells']['sort']) && onrIsString($conf['cells']['sort'])) {
			$cell_sort = $conf['cells']['sort'];
		}
		if (isset($conf['cells']['rooms']) && !onrEmpty($conf['cells']['rooms']) && onrIsString($conf['cells']['rooms'])) {
			$cell_rooms = $conf['cells']['rooms'];
		}
		if (isset($conf['cells']['rates']) && !onrEmpty($conf['cells']['rates']) && onrIsString($conf['cells']['rates'])) {
			$cell_rates = $conf['cells']['rates'];
		}
		if (isset($conf['cells']['paid']) && !onrEmpty($conf['cells']['paid']) && onrIsString($conf['cells']['paid'])) {
			$cell_paid = $conf['cells']['paid'];
		}
		if (isset($conf['cells']['status']) && !onrEmpty($conf['cells']['status']) && onrIsString($conf['cells']['status'])) {
			$cell_status = $conf['cells']['status'];
		}
		if (isset($conf['cells']['check_in']) && !onrEmpty($conf['cells']['check_in']) && onrIsString($conf['cells']['check_in'])) {
			$cell_check_in = $conf['cells']['check_in'];
		}
		if (isset($conf['cells']['check_out']) && !onrEmpty($conf['cells']['check_out']) && onrIsString($conf['cells']['check_out'])) {
			$cell_check_out = $conf['cells']['check_out'];
		}
		if (isset($conf['cells']['dates']) && !onrEmpty($conf['cells']['dates']) && onrIsString($conf['cells']['dates'])) {
			$cell_booking_range_dates = $conf['cells']['dates'];
		}
	}
	
	$order = true;
	$sort_by = $cell_sort;
	$sort_by = onrClearQueryValues($sort_by);
	if (isset($post['order']) && !empty($post['order'])) { $order = true; }
	
	$sortQ = '';
	$offsetQ = '';
	
	if ($order) { 
		$sortQ = ' ORDER BY ' . $sort_by . ' DESC'; 
	} else {
		$sortQ = ' ORDER BY ' . $sort_by;
	}
	
	$limit = 10;
	$part = 1;
	$offset = 0;
	if (isset($conf['count']) && (int)$conf['count'] > 1) { $limit = (int)$conf['count']; }
	if (isset($conf['part']) && (int)$conf['part'] > 1) { $part = (int)$conf['part']; }
	if ($limit > 1 && $part > 1) { $offset = ($part * $limit) - $limit; }
	
	$res['count'] = $limit;
	$res['part'] = $part;
	
	if ($offset > 1) {
		$offsetQ = " OFFSET " . $offset;
	}
	
	if (!isset($post['filter']) || isset($post['filter']) && !is_array($post['filter'])) { $post['filter'] = array(); }
	
	$onlyActive = false;
	if (isset($post['active']) && !empty($post['active'])) {
		$post['filter'][$cell_active] = 1;
	}
	if (isset($post['actual']) && !empty($post['actual'])) {
		$eviction_time = '15:00:00';
		if (isset($conf['eviction_time']) && is_string($conf['eviction_time']) && !empty($conf['eviction_time'])) { $eviction_time = $conf['eviction_time']; }
		$now = time();
		$a = explode(':', $eviction_time);
		$h = (int)$a[0];
		$m = 0;
		if (isset($a[1])) { $m = (int)$a[1]; }
		$t = strtotime("-$h hours", $now);
		if ($m) { $t = strtotime("-$m minutes", $t); }
		//$post['filter'][$cell_check_out] = date('Y-m-d');
		$post['filter'][$cell_check_out] = date('Y-m-d H:i:s', $t);
	}
	if (isset($post['status']) && $post['status'] != 'all') {
		$post['filter'][$cell_status] = (int)$post['status'];
	}
	
	$search = '';
	if (isset($post['search']) && !empty($post['search']) && onrIsString($post['search'])) {
		$ids = '';
		$search = (string)$post['search'];
		$searchRoomsId = onrGetIdFromSearch($search, $roomsTable, $params, $db);
		if (!empty($searchRoomsId)) {
			foreach ($searchRoomsId as $j => $sid) {
				$ids .= ' ' . $sid;
			}
		}
		$searchRatesId = onrGetIdFromSearch($search, $ratesTable, $params, $db);
		if (!empty($searchRatesId)) {
			foreach ($searchRatesId as $n => $rid) {
				$ids .= ' ' . $rid;
			}
		}
		$search = $search . $ids;
	}
	
	$searchQ = '';
	$filterQ = '';
	
	$params['table'] = $prefix . $ordersTable;
	
	//$post['rangeassearch'] = 1;// !!!!!
	
	if (isset($params['tables']) && is_array($params['tables'])) {
		if (isset($params['tables'][$prefix . $ordersTable]) && is_array($params['tables'][$prefix . $ordersTable]) && isset($params['tables'][$prefix . $ordersTable]['config']) && is_array($params['tables'][$prefix . $ordersTable]['config'])) {
			if (isset($params['tables'][$prefix . $ordersTable]['config']['searchColumns']) && is_array($params['tables'][$prefix . $ordersTable]['config']['searchColumns'])) {
				$params['tables'][$prefix . $ordersTable]['config']['searchColumns'][] = $roomsTable;
				$params['tables'][$prefix . $ordersTable]['config']['searchColumns'][] = $ratesTable;
				if (isset($post['range']) && !onrEmpty($post['range']) && is_string($post['range'])) {
					if (isset($post['rangeassearch']) && !empty($post['rangeassearch'])) {
						$tmpArr = array();
						foreach($params['tables'][$prefix . $ordersTable]['config']['searchColumns'] as $j => $vl) {
							if ($vl != $cell_booking_range_dates) {
								$tmpArr[] = $vl;
							}
						}
						$params['tables'][$prefix . $ordersTable]['config']['searchColumns'] = $tmpArr;
					}
				}
				//ag_log($params['tables'][$prefix . $ordersTable]['config']['searchColumns']);
			} else {
				$params['tables'][$prefix . $ordersTable]['config']['searchColumns'] = array('id', 'title', 'description', 'photo', $cell_booking_range_dates, 'booking_range', 'name', 'phone', 'email', 'comment', $roomsTable, $ratesTable, 'located');
				if (isset($post['range']) && !onrEmpty($post['range']) && is_string($post['range'])) {
					if (isset($post['rangeassearch']) && !empty($post['rangeassearch'])) {
						$tmpArr = array();
						foreach($params['tables'][$prefix . $ordersTable]['config']['searchColumns'] as $j => $vl) {
							if ($vl != $cell_booking_range_dates) {
								$tmpArr[] = $vl;
							}
						}
						$params['tables'][$prefix . $ordersTable]['config']['searchColumns'] = $tmpArr;
					}
				}
			}
		}
	}
	
	if (!empty($post['filter'])) {
		$res['filter'] = $post['filter'];
		$filterQ = onrFilter($post['filter'], $params);
	}
	if (!empty($search)) {
		$res['search'] = $search;
		$searchQ = onrSearch($search, $params, $filterQ);
	}
	
	if (isset($post['check_in']) && !onrEmpty($post['check_in']) && is_string($post['check_in'])) {
		$res['check_in'] = $post['check_in'];
		if (empty($filterQ)) {
			$filterQ = ' WHERE ' . '`' . $cell_check_in . '` = ' . strtotime($post['check_in']);
		} else {
			$filterQ = $filterQ . ' AND ' . '`' . $cell_check_in . '` = ' . strtotime($post['check_in']);
		}
	}
	if (isset($post['check_out']) && !onrEmpty($post['check_out']) && is_string($post['check_out'])) {
		$res['check_out'] = $post['check_out'];
		if (empty($filterQ)) {
			$filterQ = ' WHERE ' . '`' . $cell_check_out . '` = ' . strtotime($post['check_out']);
		} else {
			$filterQ = $filterQ . ' AND ' . '`' . $cell_check_out . '` = ' . strtotime($post['check_out']);
		}
	}
	$rangeAsSearch = false;
	//$rangeAsSearch = true;// !!!!!
	$days = array();
	if (isset($post['range']) && !onrEmpty($post['range']) && is_string($post['range'])) {
		if (isset($post['rangeassearch']) && !empty($post['rangeassearch'])) {
			$rangeAsSearch = true;
			$res['rangeassearch'] = 1;
		}
		if (!$rangeAsSearch) {
			$range = explode(' - ', $post['range']);
			$start = false;
			$end = false;
			if (isset($range[0]) && !onrEmpty($range[0]) && onrCheckDate($range[0])) { $start = strtotime($range[0]); }
			if (isset($range[1]) && !onrEmpty($range[1]) && onrCheckDate($range[1])) { $end = strtotime($range[1]); }
			if ($start && $end) {
				$res['range'] = $post['range'];
				if (empty($filterQ)) {
					$filterQ = ' WHERE ' . '`' . $cell_check_in . '` >= ' . $start . ' AND ' . '`' . $cell_check_out . '` <= ' . $end;
				} else {
					$filterQ = $filterQ . ' AND ' . '`' . $cell_check_in . '` >= ' . $start . ' AND ' . '`' . $cell_check_out . '` <= ' . $end;
				}
			}
		}
		if ($rangeAsSearch) {
			$range = null;
			$start = 0;
			$end = 0;
			$strStart = '';
			$strEnd = '';
			$daysStr = '';
			if (strpos($post['range'], ' - ') !== false) {
				$range = explode(' - ', $post['range']);
				if (isset($range[0]) && !onrEmpty($range[0]) && onrCheckDate($range[0])) {
					$strStart = $range[0];
					$start = strtotime($range[0]); 
				}
				if (isset($range[1]) && !onrEmpty($range[1]) && onrCheckDate($range[1])) {
					$strEnd = $range[1];
					$end = strtotime($range[1]); 
				}
			}
			if (!empty($strStart) && !empty($strEnd)) { $days = onrDatesPeriod($strStart . ' - ' . $strEnd, ' - '); }
			if (!empty($days)) {
				$days = array_diff($days, array(''));
				if (count($days) > 2) { 
					array_pop($days);
				} else {
					if (isset($days[0])) {
						$ds = $days[0];
						$days = array($ds);
					}
				}
			}
		}
	}
	
	
	$searchByDaysFilterQ = '';
	if ($rangeAsSearch && !empty($days)) {
		$daysStr = '';
		if (empty($filterQ)) {
			foreach ($days as $q => $dt) {
				if (!onrEmpty($dt)) {
					if (empty($daysStr)) {
						$daysStr .= $cell_booking_range_dates . " LIKE '%" . $dt . "%'";
					} else {
						$daysStr .= " OR " . $cell_booking_range_dates . " LIKE '%" . $dt . "%'";
					}
				}
			}
		} else {
			$queryA = '';
			$filterQ = str_replace(' WHERE ', '', $filterQ);
			foreach ($days as $q => $dt) {
				if (!onrEmpty($dt)) {
					if (empty($searchByDaysFilterQ)) {
						$searchByDaysFilterQ .= $filterQ . " AND " . $cell_booking_range_dates . " LIKE '%" . $dt . "%'";
					} else {
						$searchByDaysFilterQ .= " OR " . $filterQ . " AND " . $cell_booking_range_dates . " LIKE '%" . $dt . "%'";
					}
				}
			}
		}
	}

	$searchFilterQ = false;
	
	if (!empty($daysStr)) {
		$filterQ = ' WHERE ' . $daysStr;
	}
	if (!empty($searchByDaysFilterQ)) {
		$filterQ = ' WHERE ' . $searchByDaysFilterQ;
	}
	if (!empty($daysStr) && !empty($searchQ) || !empty($searchByDaysFilterQ) && !empty($searchQ)) {
		$searQtmp = str_replace(' OR ', PHP_EOL . ' OR ', $searchQ);
		$searAtmp = explode(PHP_EOL, $searQtmp);
		$filtQtmp = $filterQ;
		$filtQtmp = str_replace(' WHERE ', '', $filterQ);
		$filtQtmp = str_replace(' OR ', PHP_EOL . ' OR ', $filtQtmp);
		$filtAtmp = explode(PHP_EOL, $filtQtmp);
		$searchFilterQ = '';
		foreach($filtAtmp as $c => $fltr) {
			if (!onrEmpty($fltr)) {
				$num = 0;
				foreach($searAtmp as $k => $sear) {
					if (!onrEmpty($sear)) {
						if ($num) {
							$searchFilterQ .= ' OR ' . $fltr . ' AND ' . $sear; 
						} else {
							$searchFilterQ .= $fltr . ' AND ' . $sear; 
						}
						$num++;
					}
				}
			}
		}
		$searchFilterQ = str_replace("  ", " ", $searchFilterQ);
		$searchFilterQ = str_replace('AND OR', 'AND', $searchFilterQ);
		$searchFilterQ = str_replace('OR OR', 'OR', $searchFilterQ);
		$searchFilterQ = ' WHERE ' . $searchFilterQ;
		//ag_log($searAtmp);
	}
	
	if (empty($searchFilterQ)) { $searchFilterQ = onrSearchAndFilter($searchQ, $filterQ); }
	
	//ag_log(str_replace('OR `active`', PHP_EOL . 'OR `active`', $searchFilterQ));
	
	$query = "SELECT * FROM `" . $prefix . $ordersTable . "`";
	$query .= $searchFilterQ;
	$query .= $sortQ . " LIMIT " . $limit . $offsetQ;

	$qsize = "SELECT * FROM `" . $prefix . $ordersTable . "`";
	$qsize .= $searchFilterQ;
	
	//$res['query'] = $query; // for debug !!!
	//ag_log($query);
	
	$orders = onrNewQuery($db, $params, $query, true); //ag_log($query);
	$res['total'] = onrGetTableTotal($prefix . $ordersTable, $db);
	$res['find'] = onrGetTableTotal($prefix . $ordersTable, $db, $qsize);

	if (onrEmpty($orders)) {
		onrCreateOrdersTable($prefix . $ordersTable, $db, $params);
		if (!empty($searchFilterQ)) {
			$res['warnings']['orders'] = '<strong>' . onrTranslate('Orders') . ':</strong> ' . onrTranslate('Not found') . '';
			return $res;
		}
		$res['errors']['orders'] = '<strong>' . onrTranslate('Orders') . ':</strong> ' . onrTranslate('No data') . '...';
		return $res;
	}
	if (is_array($orders) && isset($orders['error'])) {
		$res['errors']['orders'] = $orders['error'];
		return $res;
	}
	if (!empty($orders)) {
		$orders = onrArrayById($orders);
		$orders = onrOrdersWithIdItems($orders, $rooms, $cell_rooms, $db, $params, $prefix . $roomsTable);
		$orders = onrOrdersWithIdItems($orders, $rates, $cell_rates, $db, $params, $prefix . $ratesTable);
		$orders = onrOrdersExtraData($orders, $conf, $params);
		$res['result']['orders'] = $orders;
	} else {
		$res['errors']['orders'] = '<strong>' . onrTranslate('Orders') . ':</strong> ' . onrTranslate('Empty') . '...';
		return $res;
	}
	
	return $res;
}



function onrCheckOverlaysOrder($id='', $ordersTable='', $roomsTable='', $data=array(), $conf=array(), $params=array(), $db=array()) {
	if (onrEmpty($id) || !onrIsString($id) || onrEmpty($ordersTable) || !onrIsString($ordersTable) || onrEmpty($roomsTable) || !onrIsString($roomsTable)) {
		return array('error' => onrTranslate('An unexpected error has occurred'));
	}
	if (!is_array($data) || empty($data)) {
		return array('error' => onrTranslate('An unexpected error has occurred'));
	}
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($db)) { $db = array(); }
	if (!isset($conf['cells']) || isset($conf['cells']) && !is_array($conf['cells'])) { $conf['cells'] = array(); }
	//return array('error' => '', 'status' => 'message', 'title' => '');
	$orders = array();
	$days = array();
	$daysStr = '';
	$dates = '';
	
	$cell = 'booking_range_dates';
	$active = 'active';
	$cell_quantity = 'quantity';
	$cell_rooms = 'rooms';
	$cell_title = 'title';
	$cell_dates = 'booking_range';
	$cell_adults = 'adults';
	$cell_children = 'children';
	$cell_spots = 'spots';
	$cell_extra = 'extra';
	
	if (isset($conf['cells']['dates']) && is_string($conf['cells']['dates']) && !empty($conf['cells']['dates'])) { 
		$cell = $conf['cells']['dates'];
	}
	if (isset($conf['cells']['active']) && is_string($conf['cells']['active']) && !empty($conf['cells']['active'])) { 
		$active = $conf['cells']['active']; 
	}
	if (isset($conf['cells']['quantity']) && is_string($conf['cells']['quantity']) && !empty($conf['cells']['quantity'])) { 
		$cell_quantity = $conf['cells']['quantity']; 
	}
	if (isset($conf['cells']['rooms']) && is_string($conf['cells']['rooms']) && !empty($conf['cells']['rooms'])) { 
		$cell_rooms = $conf['cells']['rooms']; 
	}
	if (isset($conf['cells']['title']) && is_string($conf['cells']['title']) && !empty($conf['cells']['title'])) { 
		$cell_title = $conf['cells']['title']; 
	}
	if (isset($conf['cells']['booking_range']) && is_string($conf['cells']['booking_range']) && !empty($conf['cells']['booking_range'])) { 
		$cell_dates = $conf['cells']['booking_range']; 
	}
	
	if (isset($conf['cells']['adults']) && is_string($conf['cells']['adults']) && !empty($conf['cells']['adults'])) { 
		$cell_adults = $conf['cells']['adults']; 
	}
	if (isset($conf['cells']['children']) && is_string($conf['cells']['children']) && !empty($conf['cells']['children'])) { 
		$cell_children = $conf['cells']['children']; 
	}
	if (isset($conf['cells']['spots']) && is_string($conf['cells']['spots']) && !empty($conf['cells']['spots'])) { 
		$cell_spots = $conf['cells']['spots']; 
	}
	if (isset($conf['cells']['extra']) && is_string($conf['cells']['extra']) && !empty($conf['cells']['extra'])) { 
		$cell_extra = $conf['cells']['extra']; 
	}
	
	if (isset($data[$cell]) && is_string($data[$cell]) && !onrEmpty($data[$cell])) {
		$days = onrToArray($data[$cell]);
	}
	
	if (isset($data[$cell_dates]) && is_string($data[$cell_dates]) && !onrEmpty($data[$cell_dates])) {
		$dates = $data[$cell_dates];
	}
	
	//'The number of adults is more than can be accommodated in the room'
	//'The number of children is more than can be accommodated in the room'
	
	if (empty($days)) { return false; }
	$s = 'WHERE';
	foreach ($days as $i => $d) {
		if (!onrEmpty($d)) { 
			$daysStr .= $s . " " . $cell . " LIKE '%" . $d . "%' AND " . $active . "=1 ";
		}
		if ($s == 'WHERE' || $s == 'OR') { $s = 'OR'; }
	}
	if (!empty($daysStr)) { $daysStr = substr($daysStr, 0, -1); }
	if (empty($daysStr)) { return false; }
	
	$ordersQuery = "SELECT * FROM `" . $ordersTable . "` " . $daysStr;
	
	$orders = onrNewQuery($db, $params, $ordersQuery, true);
	
	if (empty($orders) || !is_array($orders)) {
		return false;
	}
	if (isset($orders['error'])) {
		return array('error' => $orders['error']);
	}
	
	//ag_log($orders);
	
	$thisRoomsId = array();
	if (isset($data[$cell_rooms]) && is_array($data[$cell_rooms]) && !empty($data[$cell_rooms])) {
		$thisRoomsId = $data[$cell_rooms];
	}
	
	$rids = array();
	foreach($orders as $i => $ord) {
		if (isset($ord['id']) && $ord['id'] != $id) { // no this order
			if (is_array($ord) && isset($ord[$cell_rooms]) && is_array($ord[$cell_rooms]) && !onrEmpty($ord[$cell_rooms])) {
				foreach($ord[$cell_rooms] as $j => $rid) {
					if (!empty($rid) && onrIsString($rid)) { $rids[] = $rid; } // all rooms by dates from $days
				}
			}
		}
	}
	if (empty($rids) || empty($thisRoomsId)) { return false; }
	
	//ag_log(array('all' => $rids, 'this' => $thisRoomsId));
	
	$roomsId = array();
	$queryIds = array();
	foreach($thisRoomsId as $n => $trid) {
		foreach($rids as $c => $allId) {
			if ($trid == $allId) {
				if (!isset($roomsId[$trid])) { 
					$roomsId[$trid] = 1; 
				} else {
					$roomsId[$trid]++;
				}
				$queryIds[] = $trid;
			}
		}
	}
	
	//ag_log($roomsId);
	
	if (empty($queryIds)) { return false; }
	
	$rooms = onrGetItem($queryIds, $roomsTable, false, $db, $params);
	
	if (empty($rooms) || !is_array($rooms)) { return false; }
	if (isset($rooms['error'])) { return array('error' => $rooms['error']); }
	
	//ag_log($rooms);
	
	$stopIds = array();
	$thisRooms = array();
	foreach($rooms as $r => $item) {
		if (is_array($item) && isset($item['id']) && !empty($item['id']) && onrIsString($item['id'])) {
			if (in_array($item['id'], $thisRoomsId)) {
				$thisRooms[$item['id']] = onrFinalData($item);
			}
			$quantity = 0;
			$ordersEq = 0;
			if (isset($roomsId[$item['id']])) { $ordersEq = $roomsId[$item['id']]; }
			if (isset($item[$cell_quantity])) { $quantity = (int)$item[$cell_quantity]; }
			if ($ordersEq >= $quantity) {
				$item = onrFinalData($item);
				$title = onrTranslate('Untitled');
				if (isset($item[$cell_title])) { $title = onrTranslateData($item[$cell_title]); }
				$stopIds[$item['id']] = $title . ' - ' . onrTranslate('Booked') . ': ' . $ordersEq . ''; // . ' ' . onrTranslate('out of') . ' ' . $quantity;
			}
		}
	}
	if (!empty($stopIds)) { 
		$stopIds[0] = onrTranslate('An overlay has been detected') . '!';
		$stopIds[1] = onrTranslate('The allowed number of rooms has been exceeded') . ' ' . onrTranslate('on_ period') . ': ' . $dates . '.';
		$stopIds['status'] = onrTranslate('Failed to save');
		return array('error' => $stopIds, 'status' => 'warning', 'title' => onrTranslate('Attention'));
	}
	
	//ag_log($thisRooms);
	/*
	$cell_adults = 'adults';
	$cell_children = 'children';
	$cell_spots = 'spots';
	$cell_extra = 'extra';
	*/
	$adults = array();
	$childrens = array();
	
	if (isset($data[$cell_adults]) && !empty($data[$cell_adults]) && is_array($data[$cell_adults])) {
		$adults = $data[$cell_adults];
	}
	
	$spotsError = array();
	$count = 0;
	foreach($thisRoomsId as $k => $tid) {
		$checkRoom = array();
		if (isset($thisRooms[$tid])) { $checkRoom = $thisRooms[$tid]; }
		if (empty($checkRoom)) { 
			$checkRoom = onrGetItem($tid, $roomsTable, false, $db, $params);
			if (is_array($checkRoom) && !empty($checkRoom) && !isset($checkRoom['error']) && isset($checkRoom[0]) && is_array($checkRoom[0])) {
				$checkRoom = onrFinalData($checkRoom[0]);
			} else {
				$checkRoom = array();
			}
		}
		if (!empty($checkRoom) && isset($adults[$count])) {
			$spots = 1;
			$extra = 0;
			if (isset($checkRoom[$cell_spots]) && (int)$checkRoom[$cell_spots]) {
				$spots = (int)$checkRoom[$cell_spots];
			}
			if (isset($checkRoom[$cell_extra]) && (int)$checkRoom[$cell_extra]) {
				$extra = (int)$checkRoom[$cell_extra];
			}
			if ((int)$adults[$count] > $spots + $extra) {
				$title = onrTranslate('Untitled');
				if (isset($checkRoom[$cell_title])) { $title = onrTranslateData($checkRoom[$cell_title]); }
				$spotsError[$tid] = $title . ': ' . onrTranslate('The number of adults is more than can be accommodated in the room') . ' (' . $spots . ')';
			}
		}
		$count++;
	}
	
	if (!empty($spotsError)) {
		$spotsError['status'] = onrTranslate('Failed to save');
		return array('error' => $spotsError, 'status' => 'warning', 'title' => onrTranslate('Attention'));
	}

	return false;
}



function onrOrderCheckSave($id='', $data=array(), $conf=array(), $params=array(), $db=array(), $user=array()) {
	if (onrEmpty($id) || !onrIsString($id)) {
		return array('error' => onrTranslate('An unexpected error has occurred'));
	}
	if (onrEmpty($data) || !is_array($data)) {
		return array('error' => onrTranslate('No data'));
	}
	if (onrEmpty($user) || !is_array($user) || is_array($user) && isset($user['error'])) {
		if (is_array($user) && isset($user['error'])) { return array('error' => $user['error']); }
		return array('error' => onrTranslate('unauthorized'));
	}
	if (!isset($user['id']) || isset($user['id']) && onrEmpty($user['id']) || isset($user['id']) && !onrIsString($user['id'])) {
		return array('error' => onrTranslate('unauthorized'));
	}
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($db)) { $db = array(); }
	
	$queryNames = array();
	if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
	$password_cell = onrGetQueryName('hash', $queryNames);
	$login_cell = onrGetQueryName('login', $queryNames);
	$passw = false;
	$login = false;
	$usersTable = false;
	if (isset($params['tables']) && is_array($params['tables'])) {
		foreach($params['tables'] as $n => $tbl) { // authorization
			if (isset($tbl['config']) && is_array($tbl['config'])) {
				if (isset($tbl['config']['authorization']) && !empty($tbl['config']['authorization'])) {
					$usersTable = $n;
					break;
				}
			}
		}
	}
	$u = onrGetItem($user['id'], $usersTable, false, $db, $params);
	if (is_array($u) && isset($u[0]) && is_array($u[0])) { $user = $u[0]; }
	if (isset($user[$password_cell]) && onrIsString($user[$password_cell]) && !empty($user[$password_cell])) {
		$passw = onrDecrypt($user[$password_cell]);
	}
	if (isset($user[$login_cell]) && onrIsString($user[$login_cell]) && !empty($user[$login_cell])) {
		$login = $user[$login_cell];
	}
	if (!$passw && $login) {
		return array('error' => onrTranslate('Be sure to change this username and password, we recommend that you do it immediately'));
	}
	if (!$passw || !$login) {
		return array('error' => onrTranslate('unauthorized'));
	}
	
	$res = array('error' => onrTranslate('System failure'));
	
	$password_cell = onrGetQueryName('password', $queryNames);
	$data_key = onrGetQueryName('data', $queryNames);
	$id_key = onrGetQueryName('id', $queryNames);
	$rest_key = onrGetQueryName('rest', $queryNames);
	$table_key = onrGetQueryName('table', $queryNames);
	
	$ordersTable = 'orders';
	$roomsTable = 'rooms';
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	if (isset($conf['tables']) && is_array($conf['tables'])) {
		if (isset($conf['tables']['orders']) && onrIsString($conf['tables']['orders']) && !onrEmpty($conf['tables']['orders'])) {
			$ordersTable = $conf['tables']['orders'];
		}
		if (isset($conf['tables']['rooms']) && onrIsString($conf['tables']['rooms']) && !onrEmpty($conf['tables']['rooms'])) {
			$roomsTable = $conf['tables']['rooms'];
		}
	}
	
	/* check overlays ! */
	$stop = onrCheckOverlaysOrder($id, $prefix . $ordersTable, $prefix . $roomsTable, $data, $conf, $params, $db);
	if ($stop) {
		if (is_array($stop) && isset($stop['error']) && !empty($stop['error'])) {
			$status = 'error';
			$title = 'Attention';
			if (isset($stop['status']) && is_string($stop['status']) && !empty($stop['status'])) { $status = $stop['status']; }
			if (isset($stop['title']) && is_string($stop['title']) && !empty($stop['title'])) { $title = $stop['title']; }
			return array('error' => $stop['error'], 'status' => $status, 'title' => $title);
		}
	}
	
	$url = onrUrl();
	$apiURL = '';
	if (isset($url['rootUrl']) && is_string($url['rootUrl']) && !empty($url['rootUrl'])) { $apiURL = $url['rootUrl'] . 'api/?' . $table_key . '=' . $prefix . $ordersTable; }
	
	if (!empty($apiURL) && isset($conf['part']) && (int)$conf['part'] > 0) {
		$apiURL = $apiURL . '&' . onrGetQueryName('page', $queryNames) . '=' . (int)$conf['part'];
	}
	if (!empty($apiURL) && isset($conf['count']) && (int)$conf['count'] > 1) {
		$apiURL = $apiURL . '&' . onrGetQueryName('count', $queryNames) . '=' . (int)$conf['count'];
	}
	if (!empty($apiURL)) {
		$apiURL = $apiURL . '&' . onrGetQueryName('sort', $queryNames) . '=' . onrGetQueryName('sort', $queryNames);
	}
	if (!empty($apiURL)) {
		$apiURL = $apiURL . '&' . onrGetQueryName('order', $queryNames) . '=0';
	}
	
	$curl_params = array(
		'request' => array(
			$login_cell => $login,
			$password_cell => $passw,
			$id_key => $id,
			$data_key => $data
		),
		'url' => $apiURL
	);
	
	$response = onrCurl($curl_params);
	
	if (!is_array($response)) {
		return $res;
	}
	if (isset($response['error'])) {
		return array('error' => $response['error']);
	}
	if (isset($response['content'])) {
		$res = $response['content'];
		if (is_array($res) && isset($res['result'])) {
			$res['result'] = array();
			$data['changed'] = date('d.m.Y H:i:s');
			$data['editor'] = array();
			$userName = '';
			if (isset($user['name'])) { $userName = onrTranslateData($user['name']); }
			if (onrEmpty($userName)) { $userName = onrTranslate('No value'); }
			$data['editor']['id'] = $userName;
			$res['result'][0] = $data;
		}
	}
	//ag_log($res);
	return $res;
}



$ord_modules = 'modules';
$orders_list_count = 12;
if (isset($_GET['orders_rest']) && isset($_GET['count']) && (int)$_GET['count'] > 1) { $orders_list_count = (int)$_GET['count']; }
if (isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['modules']) && onrIsString($onrCatalogs['modules'])) {
	$ord_modules = $onrCatalogs['modules'];
}
if (isset($onrParams[$ord_modules]) && is_array($onrParams[$ord_modules])) {
	if (strpos($ord_conf['dir'], '\\')) { /* Windows ! */
		$ord_conf['dir'] = str_replace('\\', '/', $ord_conf['dir']);
	}
	$ord_a = explode('/', $ord_conf['dir']);
	$ord_dir = array_pop($ord_a);
	if (!isset($onrParams[$ord_modules][$ord_dir])) {
		$onrParams[$ord_modules][$ord_dir] = array();
	}
	if (isset($onrParams[$ord_modules][$ord_dir]['path']) && is_string($onrParams[$ord_modules][$ord_dir]['path']) && !empty($onrParams[$ord_modules][$ord_dir]['path'])) {
		$ord_conf['dir'] = $onrParams[$ord_modules][$ord_dir]['path'];
	}
	/* default tools values */
	$onrParams[$ord_modules][$ord_dir]['form'] = array();
	$onrParams[$ord_modules][$ord_dir]['form']['search'] = '';
	$onrParams[$ord_modules][$ord_dir]['form']['active'] = 1;
	$onrParams[$ord_modules][$ord_dir]['form']['actual'] = 1;
	$onrParams[$ord_modules][$ord_dir]['form']['status'] = 'all';
	$onrParams[$ord_modules][$ord_dir]['form']['count'] = $orders_list_count;
}



$ordersConfig = array();
$ordersConfig['tables'] = array(
	'settings' => 'settings',
	'rooms' => 'rooms',
	'orders' => $onrOrdersTableName,
	'conveniences' => 'conveniences',
	'currencies' => 'currencies',
	'rates' => 'rates',
	'webparts' => 'webparts',
	'category' => 'category',
	'additional' => 'additional',
	'_prefix' => $onrOrdPrefix
);
$ordersConfig['cells'] = array(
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
	'located' => 'located'
);
$ordersConfig['eviction_time'] = '15:00:00'; // Room release time
$ordersConfig['part'] = 0;
$ordersConfig['count'] = $orders_list_count;



if (isset($_GET['orders_rest'])) {
	$ordersResult = array(); 
	if (!isset($onrMainSettings)) { $onrMainSettings = array(); }
	
	if (empty($onrAuthModules)) {
		$ordersResult['error'] = onrTranslate('unauthorized');
	} else {
		if (isset($_GET['part']) && (int)$_GET['part'] > 0) { $ordersConfig['part'] = (int)$_GET['part']; }
		$_POST = onrClearQueryValues($_POST);
		if (isset($_POST['order_id']) && isset($_POST['order_data']) && onrIsString($_POST['order_id']) && is_array($_POST['order_data']) && !onrEmpty($_POST['order_id']) && !onrEmpty($_POST['order_id'])) {
			//ag_log($_POST['order_data']);
			$ordersResult = onrOrderCheckSave($_POST['order_id'], $_POST['order_data'], $ordersConfig, $onrParams, $onrDB, $onrModulesUser);
		} else {
			$ordersResult = onrGetOrdersList($_POST, $ordersConfig, $onrParams, $onrDB, $onrModulesUser);
		}
		if (!is_array($ordersResult)) {
			$ordersErr = false;
			if (is_string($ordersResult)) {
				$ordersErr = $ordersResult;
			}
			$ordersResult = array(); 
			if ($ordersErr) {
				$ordersResult['error'] = $ordersErr;
			}
		}
		$ordersResult['request'] = $_POST;
		$ordersResult['settings'] = $onrMainSettings;
	}

	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	die (json_encode($ordersResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
?>