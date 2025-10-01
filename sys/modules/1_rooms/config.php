<?php
if (!isset($onrIndex) || !isset($onrParams) || !isset($onrDB)) { die(); }



function onrCorrectEndDate($date='', $conf=array()) {
	if (!onrCheckDate($date)) { return 0; }
	$eviction_time = '15:00:00';
	if (isset($conf['eviction_time']) && is_string($conf['eviction_time']) && !empty($conf['eviction_time'])) { 
		$eviction_time = $conf['eviction_time']; 
	}
	$now = strtotime($date);
	$a = explode(':', $eviction_time);
	$h = (int)$a[0];
	$m = 0;
	if (isset($a[1])) { $m = (int)$a[1]; }
	$t = strtotime("-$h hours", $now);
	if ($m) { $t = strtotime("-$m minutes", $t); }
	return $t;
}



function onrGetRoomsData($db=array(), $params=array(), $conf=array()) {
	$res = array();
	if (!is_array($conf)) { $conf = array(); }
	if (!is_array($params)) { $params = array(); }
	if (!is_array($db)) { $db = array(); }
	
	$prefix = '';
	if (isset($db['prefix']) && onrIsString($db['prefix']) && !empty($db['prefix'])) { $prefix = $db['prefix']; }
	
	$ordersTable = 'orders';
	$roomsTable = 'rooms';
	if (isset($conf['tables']) && is_array($conf['tables'])) {
		if (isset($conf['tables']['orders']) && !empty($conf['tables']['orders']) && is_string($conf['tables']['orders'])) { $ordersTable = $conf['tables']['orders']; }
		if (isset($conf['tables']['rooms']) && !empty($conf['tables']['rooms']) && is_string($conf['tables']['rooms'])) { $roomsTable = $conf['tables']['rooms']; }
	}
	
	$cell_active = 'active';
	$cell_sort = 'sort';
	$cell_rooms = 'rooms';
	$cell_check_in = 'check_in';
	$cell_check_out = 'check_out';
	$cell_booking_range_dates = 'booking_range_dates';
	$cell_spots = 'spots';
	$cell_extra = 'extra';
	$cell_quantity = 'quantity';
	$cell_title = 'title';
	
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
		if (isset($conf['cells']['check_in']) && !onrEmpty($conf['cells']['check_in']) && onrIsString($conf['cells']['check_in'])) {
			$cell_check_in = $conf['cells']['check_in'];
		}
		if (isset($conf['cells']['check_out']) && !onrEmpty($conf['cells']['check_out']) && onrIsString($conf['cells']['check_out'])) {
			$cell_check_out = $conf['cells']['check_out'];
		}
		if (isset($conf['cells']['dates']) && !onrEmpty($conf['cells']['dates']) && onrIsString($conf['cells']['dates'])) {
			$cell_booking_range_dates = $conf['cells']['dates'];
		}
		if (isset($conf['cells']['spots']) && !onrEmpty($conf['cells']['spots']) && onrIsString($conf['cells']['spots'])) {
			$cell_spots = $conf['cells']['spots'];
		}
		if (isset($conf['cells']['extra']) && !onrEmpty($conf['cells']['extra']) && onrIsString($conf['cells']['extra'])) {
			$cell_extra = $conf['cells']['extra'];
		}
		if (isset($conf['cells']['quantity']) && !onrEmpty($conf['cells']['quantity']) && onrIsString($conf['cells']['quantity'])) {
			$cell_quantity = $conf['cells']['quantity'];
		}
		if (isset($conf['cells']['title']) && !onrEmpty($conf['cells']['title']) && onrIsString($conf['cells']['title'])) {
			$cell_title = $conf['cells']['title'];
		}
	}
	
	$limit = 3000;
	$sortQ = '';
	$order = true;
	$sort_by = $cell_sort;
	$sort_by = onrClearQueryValues($sort_by);
	if ($order) { 
		$sortQ = ' ORDER BY ' . $sort_by . ' DESC'; 
	} else {
		$sortQ = ' ORDER BY ' . $sort_by;
	}
	
	/* get orders by date */
	$d = date('Y-m-d');
	$range = null;
	$start = 0;
	$end = 0;
	$strStart = '';
	$strEnd = '';
	$daysStr = '';
	if (isset($conf['date']) && !empty($conf['date']) && is_string($conf['date'])) {
		if (strpos($conf['date'], ' - ') !== false) {
			$range = explode(' - ', $conf['date']);
			if (isset($range[0]) && !onrEmpty($range[0]) && onrCheckDate($range[0])) {
				$strStart = $range[0];
				$start = strtotime($range[0]); 
			}
			if (isset($range[1]) && !onrEmpty($range[1]) && onrCheckDate($range[1])) {
				$strEnd = $range[1];
				$end = strtotime($range[1]); 
			}
		} else {
			if (onrCheckDate($conf['date'])) { $d = onrDate($conf['date']); }
		}
	}
	if ($start && $end) {
		$days = onrDatesPeriod($strStart . ' - ' . $strEnd, ' - ');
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
			$s = 'WHERE';
			foreach ($days as $i => $dt) {
				if (!onrEmpty($dt)) { 
					$daysStr .= $s . " " . $cell_booking_range_dates . " LIKE '%" . $dt . "%' AND " . $cell_active . "=1 ";
				}
				if ($s == 'WHERE' || $s == 'OR') { $s = 'OR'; }
			}
			if (!empty($daysStr)) { $daysStr = substr($daysStr, 0, -1); }
			//$end = strtotime("-1 days", $end); // no last day
			//$daysStr = 'WHERE ' . '`' . $cell_check_in . '` >= ' . $start . ' AND ' . '`' . $cell_check_out . '` <= ' . $end . ' AND ' . $cell_active . '=1';
		}
	}
	if (empty($daysStr)) {
		$daysStr = "WHERE " . $cell_booking_range_dates . " LIKE '%" . $d . "%' AND " . $cell_active . "=1";
	}
	$ordersQuery = "SELECT * FROM `" . $prefix . $ordersTable . "` " . $daysStr . $sortQ . " LIMIT " . $limit; 
	//if ($start && $end) { ag_log($ordersQuery); }
	$orders = onrNewQuery($db, $params, $ordersQuery, true);
	if (empty($orders) || !is_array($orders)) { $orders = array(); }
	if (isset($orders['error'])) { 
		$res['error'] = $orders['error'];
		$orders = array();
	}
	$res['orders'] = onrFinalData($orders);
	
	/* get all rooms */
	$roomsQuery = "SELECT * FROM `" . $prefix . $roomsTable . "`" . $sortQ . " LIMIT " . $limit;
	$rooms = onrNewQuery($db, $params, $roomsQuery, true);
	if (empty($rooms) || !is_array($rooms)) { $rooms = array(); }
	if (isset($rooms['error'])) { 
		$res['error'] = $rooms['error'];
		$rooms = array();
	}
	$res['rooms'] = onrFinalData($rooms);
	
	return $res;
}



if (isset($_GET['rooms_rest'])) {
	
	$roomsResult = array();  
	$roomsConfig = array();
	if (isset($ordersConfig) && is_array($ordersConfig)) {
		$roomsConfig = $ordersConfig;
	}
	$roomsConfig['date'] = date('d.m.Y');
	if (isset($_GET['date']) && is_string($_GET['date']) && !empty($_GET['date'])) { $roomsConfig['date'] = $_GET['date']; }
	if ($onrAuthModules) {
		$roomsResult = onrGetRoomsData($onrDB, $onrParams, $roomsConfig);
	} else {
		$roomsResult = false;
	}
	if ($roomsResult !== false) {
		$prefix = '';
		if (isset($onrDB['prefix']) && onrIsString($onrDB['prefix']) && !empty($onrDB['prefix'])) { $prefix = $onrDB['prefix']; }
		$roomsResult['config'] = $roomsConfig;
		$roomsResult['config']['prefix'] = $prefix;
	} else {
		$roomsResult = array('error' => onrTranslate('unauthorized'), 'unauthorized' => 'unauthorized');
	}
	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	die (json_encode($roomsResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
?>