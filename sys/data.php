<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

if (!isset($onrIndex)) { die(); }

error_reporting(E_ERROR);

$_GET = onrClearQueryValues($_GET);
$_POST = onrClearQueryValues($_POST);

class onrConection {
	
	public $result;
	public $done;
	public $error;
	public $count;
	public $total;
	public $pages;
	public $page;
	public $order;
	public $table;
	public $status; 
	public $query;
	//public $columns;
	public $params;
	
	public function __construct($db=array(), $callback=false, $params=array()) {
		$data = false;
		$params['total'] = 0;
		$params['quantity'] = 0;
		$prefix = '';
		$queryNames = array();
		if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
		//ag_log(array('file' => 'data.php', 'db' => $db));

		if (!isset($db['host']) || !isset($db['user']) || !isset($db['password']) || !isset($db['database'])) { $this->error = onrTranslate('Error in connection data'); return false; }
		if (isset($db['prefix'])) { $prefix = $db['prefix']; /*$params['prefix'] = $prefix;*/ }
		$link = null;
		try {
			mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
			$link = new mysqli($db['host'], $db['user'], $db['password'], $db['database'], ONR_MYSQL_PORT);
			$link->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
		} catch (Exception $e) {
			$this->error = onrTranslate('No database connection');
			return false;
		}
		if (!$link) { $this->error = onrTranslate('No database connection'); return false; }
		if (mysqli_connect_errno()) {
			$this->error = onrTranslate('No database connection'); return false;
		}
		$this->error = mysqli_connect_error();
		$params['link'] = $link;

		onrCharset($db, $params);
		
		if (!isset($params['action']) || isset($params['action']) && $params['action'] === false) {
			$params['countItem'] = onrCountItem($params); 
			$params['countItem'][onrGetQueryName('trash', $queryNames)] = onrGetTrashCount($params);
		}
		$this->params = $params;
		
		if (isset($params['table']) && !empty($params['table']) && is_string($params['table'])) {
			//create or drop table
			$checkTable = $link->query("SHOW TABLES LIKE '" . $params['table'] . "'");
			
			if (!$checkTable || $checkTable && !$checkTable->num_rows) { 
				$query = onrCreateTable($params['table'], $params); 
				
				if ($query) { 
					$link->query($query);
					$params['action'] = onrGetQueryName('add', $queryNames);
					$params['original'] = true;
					$addFirstData = onrAddFirstData($params, $db);
					mysqli_close($link);
					
					if (!isset($_GET[onrGetQueryName('random', $queryNames)])) {
						$p = array('salt' => onrGetQueryName('random', $queryNames));
						onrRedirectLoginPass('set', $params);
						$url = onrUrl($p);
						header("Location: " . $url['url'], true, 302); 
						die;
					} else {
						$this->error = onrTranslate('Failed to create table', '<strong>&laquo;'. $params['table'] .'&raquo;</strong>');
					}
				} else { 
					$this->error = onrTranslate('Table is not exists', '<strong>&laquo;'. $params['table'] .'&raquo;</strong>'); 
				}
				return false;
			} else {
				if (!onrCreateTable($params['table'], $params)) {
					if (isset($params['deleteUnusedTables']) && $params['deleteUnusedTables'] === true) {
						$query = onrDeleteTable($params['table']);
						$link->query($query);					
						mysqli_close($link);
						if (!isset($_GET[onrGetQueryName('random', $queryNames)])) {
							$p = array('salt' => onrGetQueryName('random', $queryNames));
							onrRedirectLoginPass('set', $params);
							$url = onrUrl($p);
							header("Location: " . $url['url'], true, 302); 
							die;
						} else {
							$this->error = onrTranslate('Couldn`t delete table', '<strong>&laquo;'. $params['table'] .'&raquo;</strong>');
						}
						return false;
					}
					
				} else {
					
					if (isset($_GET[onrGetQueryName('random', $queryNames)])) { 
						$p = array('delete' => array(onrGetQueryName('random', $queryNames))); 
						onrRedirectLoginPass('set', $params);
						$url = onrUrl($p);
						header("Location: " . $url['url'], true, 302); 
						die;
					}
				}
			}
			//end create or drop table
			
			if (isset($params['action']) && $params['action'] !== false) {
				$all = mysqli_query($link, 'SELECT * FROM ' . $params['table']);
				if ($all) { $this->total = mysqli_num_rows($all); }
				if ($this->total > 0 && isset($params['page']) && isset($params['count'])) {
					$t = $this->total;
					$p = (int)$params['page'];
					$c = (int)$params['count'];
					$params['quantity'] = $c;
					if ($p <= 0) { $p = 1; }
					if ($c <= 0) { $c = 5; }
					$ap = ceil($t / $c); 
					
					//if ($p == $ap) {
						$ap = floor($t / $c); 
						$params['quantity'] = $t - ($ap * $c);
						if ($params['quantity'] == 0) { $params['quantity'] = $c; }
					//}
				} 
			} 
			
			$this->table = $params['table'];
		} else {
			//$this->error = onrTranslate('Error in the parameter', '<strong>&laquo;' . onrGetQueryName('table', $queryNames) . '&raquo;</strong>'); 
			return false;
		}
		//...............
		
		if (isset($this->total)) { 
			$params['total'] = $this->total; 
		}
		$this->pages = 0;
		
		$thisColumns = onrConection::Columns($db, $params);
		
		$params = $thisColumns['params'];
		$res = onrConection::Operation($params, $db);
		$mysqlError = mysqli_error($link);
		if ($mysqlError) { $this->error = $mysqlError; }
		
		$params['pages'] = 0;
		if (isset($params['count']) && (int)$params['count'] > 0) { 
			$this->pages = ceil($this->total / (int)$params['count']); 
			$params['pages'] = $this->pages;
			$this->page = 1;
			if (isset($params['page']) && (int)$params['page'] > 0) { $this->page = (int)$params['page'] + 1; }
			if ($this->pages <= 1 || $this->total < $params['count']) {
				$this->page = 1; 
				$params['page'] = 1; 
				$params['first'] = 0; 
				$params['pages'] = 1;
			}
		} else { $params['count'] = 1; }
		
		$params['include'] = array();
		
		$this->result = false; 
		$this->error = mysqli_error($link);
		if (isset($_GET[onrGetQueryName('error', $queryNames)])) { $this->error = $_GET[onrGetQueryName('error', $queryNames)]; }
		if (isset($_GET[onrGetQueryName('status', $queryNames)])) { $this->status = $_GET[onrGetQueryName('status', $queryNames)]; }
		
		if ($res) {
			$data = array();
			
			if (is_object($res) && isset($res->num_rows) && (int)$res->num_rows > 0) {
				
				//if ((int)$res->num_rows > 0)) {
				
				$i = 0;
				$t = $this->total;
				$p = $this->page;
				$c = $res->num_rows;
				$this->order = true;
				if (isset($params['order'])) { $this->order = $params['order']; }
				
				while($row = $res->fetch_assoc()) {
					$i++;
					if ($this->order === false) {
						$cp = 0;
						if ($p > 1) { $cp = ($params['count'] * $p) - $params['count']; }
						$j = $i + $cp;
						$num = ($t - $j) + 1;
					} else {
						$cp = 0;
						if ($p > 1) { $cp = ($params['count'] * $p) - $params['count']; }
						$num = $cp + $i;
					}
					if ($num && $num > 0) { $row['num'] = $num; } else { $row['num'] = $i; }
					if (isset($row['id'])) { $params['include'][$row['id']] = onrConection::includeRows($row, $params); } ///!!! 
					$data[] = onrShowData($row, $params, false);
				}
				
				$this->count = $res->num_rows;
				if ($this->total === null && $this->count > 0) { $this->total = $this->count; }
				$params['quantity'] = $this->count;
				
			} else {
				// if limit 1 add row
				if (isset($params['tables']) && isset($params['tables'][$params['table']]) && isset($params['tables'][$params['table']]['config']) && isset($params['tables'][$params['table']]['config']['limit']) && $params['tables'][$params['table']]['config']['limit'] == 1 && isset($params['tables'][$params['table']]['requisites']) && !empty($params['tables'][$params['table']]['requisites']) && is_array($params['tables'][$params['table']]['requisites'])) {
					$tableItemsCount = onrGetTableTotal($params['table'], $db);
					//ag_log(array($params['table'] => $tableItemsCount));
					if (!$tableItemsCount) { // ------------------------------------------- X3 Install?
						$pd = array();
						foreach($params['tables'][$params['table']]['requisites'] as $k => $d) {
							$v = null;
							if (isset($d['value'])) { $v = $d['value']; }
							$pd[$k] = $v;
						}
						$params['newData'] = $pd; 
						$params['id'] = false;
						$params['tables'][$params['table']]['config']['limit'] = false;
						$params['tables'][$params['table']]['config']['unique'] = false;
						$params['noCopy'] = true;
						$q = onrAddRow($params);
						if (!empty($q) && is_string($q)) {
							$data = null;
							$data = $params['link']->query($q);
							if ($data) {
								onrRedirectLoginPass('set', $params);
								$p = array();
								$url = onrUrl($p);
								header("Location: " . $url['url'], true, 302); 
								die;
							}
						}
					}
					
				}	
				
			}// count rows 0
			
			//ag_log(array('callback' => $callback, 'data' => $data));
			if (is_callable($callback) && !empty($data)) { // onrCallBackFunction 
				$data = call_user_func($callback, $data, $params, $db);
			}
			
			if (is_object($res)) { mysqli_free_result($res); }
			mysqli_close($link);

			if (is_array($res)) { 
				$this->error = onrTranslate('Error');
				if (isset($res['error'])) { $this->error = $res['error']; }
				if (isset($res['status'])) { $this->status = $res['status']; }
				if (isset($res['failed'])) { $params['failed'] = $res['failed']; }
				$params['error'] = $this->error;
			}
			
			$this->result = $data; 
			if (isset($params['action']) && $params['action'] == onrGetQueryName('add', $queryNames) && !isset($_GET[onrGetQueryName('copy', $queryNames)])) { 
				$postNameData = onrGetQueryName('data', $queryNames);
				if (isset($_POST[$postNameData]) && !empty($_POST[$postNameData]) && is_array($_POST[$postNameData]) && isset($_POST[$postNameData][0]) && !empty($_POST[$postNameData][0]) && is_array($_POST[$postNameData][0])) {
					//ag_log(array('get' => $_GET, 'q' => $this->query, 'post' => $_POST));
					$addedID = onrParseIdQueryAdd($this->query);
					if (!empty($addedID)) { $params['id'] = $addedID; }
				}
			}
			if (empty($this->error)) { $this->done = onrConection::Done($params); }
			$this->params = $params;
			
		}
		
		return $this->result;
	}// function __construct
	
	public function Columns($db=array(), $params=array()) {
		$res = array('columns' => array(), 'params' => $params);
		/*
		if (onrEmpty($db)) { return $res; }
		if (!isset($db['database']) || isset($db['database']) && onrEmpty($db['database'])) { return $res; }
		if (!isset($params['table']) || isset($params['table']) && onrEmpty($params['table'])) { return $res; }
		$columns = onrGetColumns($params);
		if (!empty($columns) && isset($params['link']) && $params['link'] !== false) {
			
			$addnew = array();
			$remove = array();
			$conf = array();
			$dataTypeArray = array();

			$query = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '"  .$db['database'] . "' AND TABLE_NAME = '" . $params['table'] . "'"; 
			$check = mysqli_query($params['link'], $query);
			if ($check) {
				if (isset($check->num_rows) && $check->num_rows > 0) {
					while($row = $check->fetch_assoc()) {
						if (isset($row['COLUMN_NAME'])) { $res['columns'][$row['COLUMN_NAME']] = false; }
					}
				}
			} 
			
			$check = false;
			foreach ($columns as $key => $val) {
				$query = "SELECT COLUMN_NAME, COUNT(*), DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '"  .$db['database'] . "' AND TABLE_NAME = '" . $params['table'] . "' AND COLUMN_NAME = '" . $key . "'";
				try {
					mysqli_query($params['link'], "SET @@sql_mode = sys.list_drop(@@sql_mode, 'ONLY_FULL_GROUP_BY')"); // fix error 
				} catch (Exception $err) {
					//ag_log($err);
					$check = false;
				}
				$check = mysqli_query($params['link'], $query);
				if ($check) {
					if (isset($check->num_rows) && $check->num_rows > 0) {
						while($row = $check->fetch_assoc()) { 
							if (isset($row['COUNT(*)'])) { 
								$res['columns'][$key] = $row['COUNT(*)']; 
								$conf[$key] = $val;
							}
							if (isset($row['DATA_TYPE']) && !empty($row['DATA_TYPE']) && is_string($row['DATA_TYPE'])) {
								$dataTypeArray[$key] = $row['DATA_TYPE'];
							}
						}
					}
				}
				
				// checkType
				if (!empty($dataTypeArray)) {
					$colType = '';
					$colParamsType = '';
					if (isset($val['column-params']) && !onrEmpty($val['column-params']) && is_string($val['column-params'])) {
						$colParamsType = $val['column-params'];
						$cta = explode(' ', $val['column-params']);
						if (isset($cta[0]) && !empty($cta[0])) {
							if (strpos($cta[0], '(') !== false) { 
								$ctaa = explode('(', $cta[0]); 
								if (isset($ctaa[0]) && !empty($ctaa[0])) { $colType = $ctaa[0]; }
							} else {
								$colType = $cta[0];
							}
						}
					}
					if (!empty($colType)) { 
						$colType = mb_strtolower($colType, 'UTF-8'); 
					} else {
						if (isset($val['type']) && !onrEmpty($val['type']) && is_string($val['type'])) {
							if ($val['type'] == 'date') {
								$colType = 'datetime';
							}
							if ($val['type'] == 'text' || $val['type'] == 'textarea') {
								$colType = 'text';
							}
						} else {
							$colType = 'text'; $colParamsType = 'TEXT NOT NULL';
							if (isset($val['value']) && is_array($val['value'])) { $colType = 'json'; $colParamsType = 'JSON NOT NULL'; }
						}
					}
					
					
					if (isset($dataTypeArray[$key])) { // [DATA_TYPE]
						if (!empty($dataTypeArray[$key]) && is_string($dataTypeArray[$key])) {
							$trow = mb_strtolower($dataTypeArray[$key], 'UTF-8');
							if ($trow == 'mediumtext') { $trow = 'text'; }
							if (!empty($colParamsType) && !empty($colType) && $trow != $colType) {
								$params['columns'][$key]['trueType'] = $trow;
								
								$qt = onrModifyColumn($params['table'], $key, $colParamsType);
							
								$changeType = mysqli_query($params['link'], $qt);
								
							}
						}
					}
				}
				// end checkType
			}
			$res['params'] = $params;
			foreach ($res['columns'] as $k => $v) {
				if ($v === false) { $remove[] = $k; }
				else if ($v == 0) { 
					$addnew[$k] = array();
					if (isset($conf[$k])) { 
						$addnew[$k] = $conf[$k];
					}
				}
			}

			if (!empty($remove)) { 
				$res['columns']['remove'] = $remove; 
				$params['delete-column'] = $remove;
				$query = onrDeleteColumn($params);
				$check = mysqli_query($params['link'], $query);
			}
			if (!empty($addnew)) { 
				$res['columns']['addnew'] = $addnew; 
				$params['add-column'] = $addnew;
				$query = onrAddColumn($params);
				$check = mysqli_query($params['link'], $query);
				foreach ($addnew as $k => $c) { 
					if (isset($c['value'])) {
						if (is_array($c['value']) || is_object($c['value'])) { $c['value'] = json_encode($c['value'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); }
						$q = "UPDATE `" . $params['table'] . "` SET `" . $k . "` = '" . $c['value'] . "'";
						$defaultValue = mysqli_query($params['link'], $q);
					}
				}
			}
		}
		*/
		return $res;
	}// Columns
	
	public function Operation($params=array(), $db=array()) {
		// current data for update
		$queryNames = array();
		if (isset($params['queryNames']) && is_array($params['queryNames'])) { $queryNames = $params['queryNames']; }
		if (isset($params['action']) && $params['action'] == onrGetQueryName('update', $queryNames)) {
			$query = onrGetData($params);
			if (is_array($query)) { 
				$query = '';	
			}
			$currentData = false;
			$params['currentData'] = array();
			if (isset($params['link']) && $params['link'] !== false && !empty($query)) {
				if ($currentData = mysqli_query($params['link'], $query)) {
					if (isset($currentData->num_rows) && $currentData->num_rows > 0) {
						while($crow = $currentData->fetch_assoc()) { 
							$params['currentData'][] = $crow;
						}
					}
				}
			}
		}// current data for update
		
		$data = false;
		
		$query = onrQuery($params, $db);
		$this->query = $query;
		$error = false;
		
		if (is_array($query)) { 
			if (isset($_GET[onrGetQueryName('copy', $queryNames)]) || isset($_GET[onrGetQueryName('move', $queryNames)])) {
				$params['id'] = false;
				$query = onrGetData($params);
				if (isset($query['error'])) { $this->error = $query['error']; }
				if (isset($query['status'])) { $this->status = $query['status']; }
			} else { 
				return $query;
			}
		}
		
		if (isset($params['query']) && !onrEmpty($params['query'])) { $query = $params['query']; } // remove

		if (!is_string($query)) { return false; } 
		
		if (!onrCheckFilter($query, onrGetColumns($params))) { return false; }
		if (onrEmpty($query) || !is_string($query)) { return false; }
		$qp = explode('LIMIT', $query);
		
		if (isset($_GET[onrGetQueryName('copy', $queryNames)]) || isset($_GET[onrGetQueryName('move', $queryNames)])) { 
			$qp = explode('ORDER', $query); 
			if (isset($qp[0]) && !empty($qp[0])) { $query = onrTrim($qp[0]); }
		}
		
		$data = false;
		if (isset($params['link']) && $params['link'] !== false && !empty($query)) {
			
			if ($data = mysqli_query($params['link'], $query)) { // API ?????
				
			} else {
				if ($params['action'] == onrGetQueryName('delete', $queryNames) && empty($this->error)) { 
					$data = onrNewQuery($db, $params, $query);
					if (is_array($data) && isset($data['error'])) { $this->error = $data['error']; }
				}
			}
			if (isset($qp[0]) && isset($qp[1])) { $all = mysqli_query($params['link'], $qp[0]); if ($all) { $this->total = mysqli_num_rows($all); } }
		}
		
		return $data;
	}// Operation
	
	public function includeRows($data=array(), $params=array()) {
	$res = array();
		if (!isset($params['link']) || isset($params['link']) && empty($params['link'])) { return $res; }
		$columns = onrGetColumns($params);

		if (!empty($columns)) {
			foreach($data as $name => $value) {
				if (isset($columns[$name]) && isset($columns[$name]['table']) && !onrEmpty($columns[$name]['table']) && is_string($columns[$name]['table'])) {
					if ($value == '[]' || $value == '{}') { $value = ''; }
					if (is_string($value) && $j = json_decode($value, true)) { $value = $j; }
					if (!onrEmpty($value)) { 
						if (!is_array($value)) { $value = array($value); }
						
						$ids = '';
						if (onrArrayDepth($value) > 0) {
							$value = onrToSimpleArray($value);
						}
						foreach ($value as $i => $id) { 
							if (is_array($id)) {
								$findID = onrFindKey('id', $id, true);
								if ($findID) { $ids .= "'" . $findID . "',";  }
							} else {
								$ids .= "'" . $id . "',"; 
							}
						}
						
						if (!empty($ids)) { 
							$ids = substr($ids, 0, -1); 
							if (strpos($ids, ',') !== false) {
								$query = "SELECT * FROM `" . $columns[$name]['table'] . "` WHERE id IN (" . $ids . ")";
							} else {
								$ids = str_replace("'", '', $ids);
								$query = "SELECT * FROM `" . $columns[$name]['table'] . "` WHERE id='" . $ids . "'";
							}
							$d = null;
							try {
								$d = mysqli_query($params['link'], $query);
							} catch (Exception $e) {
								//ag_log($e->getMessage());
								//mysqli_close($params['link']);
								return $res;
							}
							if ($d) {
								if (isset($d->num_rows) && $d->num_rows > 0) {
									while($row = $d->fetch_assoc()) { 
										$row['table'] = $columns[$name]['table'];
										$res[$name][] = onrShowData($row, $params, $columns[$name]['table']);
									}
								}
							}
						}
					}
				}
			}
		}
		
		return $res;
	}// includeRows
	
	public static function Done($params=array()) {
		$res = false;
		$queryNames = array();
		if (isset($params['queryNames'])) { $queryNames = $params['queryNames']; }
		
		$actionDone = '';
		$getDoneName = onrGetQueryName('done', $queryNames);
		$getErrorName = onrGetQueryName('error', $queryNames);
		if (isset($params['id'])) { $actionDone = $params['id']; }
		if (is_array($actionDone) && count($actionDone) == 1 && isset($actionDone[0]) && !empty($actionDone[0])) {
			$actionDone = $actionDone[0];
		}
		$error = false;
		if (isset($params['error']) && !empty($params['error'])) { $error = $params['error']; }
		
		if (isset($params['action']) && $params['action'] !== false) {
			
			$p = array('delete' => array(onrGetQueryName('add', $queryNames), onrGetQueryName('delete', $queryNames), onrGetQueryName('error', $queryNames)), 'get' => array($getDoneName => $actionDone));
			
			if (isset($params['pages']) && (int)$params['pages'] > 1 && isset($params['order']) && $params['order'] === false) {
				if ($params['action'] == 'add') {
					$p = array('delete' => array(onrGetQueryName('page', $queryNames), onrGetQueryName('add', $queryNames), onrGetQueryName('delete', $queryNames), onrGetQueryName('error', $queryNames)), 'get' => array($getDoneName => $actionDone, onrGetQueryName('page', $queryNames) => 1));
				}
				if ($params['action'] == onrGetQueryName('delete', $queryNames)) {
					$currentPage = 1;
					if (isset($params['page'])) { $currentPage = (int)$params['page'] + 1; }
					if (isset($params['id']) && is_array($params['id']) && isset($params['quantity']) && (int)$params['quantity'] > 0 && (int)$params['quantity'] == count($params['id']) && isset($params['page']) && ((int)$params['page'] + 1) == (int)$params['pages']) { $currentPage = $currentPage - 1; }
					$p = array('delete' => array(onrGetQueryName('page', $queryNames), onrGetQueryName('add', $queryNames), onrGetQueryName('delete', $queryNames), onrGetQueryName('error', $queryNames)), 'get' => array($getDoneName => $actionDone, onrGetQueryName('page', $queryNames) => $currentPage));
				}
			}
			
			if (isset($params['pages']) && (int)$params['pages'] >= 1 && isset($params['order']) && $params['order'] === true) {
				if ($params['action'] == onrGetQueryName('add', $queryNames)) {
					$currentPage = (int)$params['pages'];
					if (isset($params['quantity']) && isset($params['count']) && (int)$params['count'] > 0 && (int)$params['count'] == (int)$params['quantity']) { $currentPage = $currentPage + 1; }
					$p = array('delete' => array(onrGetQueryName('page', $queryNames), onrGetQueryName('add', $queryNames), onrGetQueryName('delete', $queryNames), onrGetQueryName('error', $queryNames)), 'get' => array($getDoneName => $actionDone, onrGetQueryName('page', $queryNames) => $currentPage));
				}
				if ($params['action'] == onrGetQueryName('delete', $queryNames)) {
					$currentPage = 1;
					if (isset($params['page'])) { $currentPage = (int)$params['page']; }
					if (isset($params['id']) && is_array($params['id']) && isset($params['quantity']) && (int)$params['quantity'] > 0 && (int)$params['quantity'] == count($params['id']) && isset($params['page']) && ((int)$params['page'] + 1) == (int)$params['pages']) { 
						$currentPage = (int)$params['pages'] - 1; 
					}
					$p = array('delete' => array(onrGetQueryName('page', $queryNames), onrGetQueryName('add', $queryNames), onrGetQueryName('delete', $queryNames), onrGetQueryName('error', $queryNames)), 'get' => array($getDoneName => $actionDone, onrGetQueryName('page', $queryNames) => $currentPage));
				}
			}
			if ($error) { $p['get'][$getErrorName] = $error; }
			onrRedirectLoginPass('set', $params);
			$url = onrUrl($p);
			//if ($params['action'] == onrGetQueryName('delete', $queryNames)) { ag_log($p); }
			//header("Location: " . $url['url'], true, 302); 
			onrRedirect($url['url']);
			die;
		}
		if (isset($_GET[$getDoneName])) { $res = $_GET[$getDoneName]; }
		
		return $res;
	}// Done
}// onrConection

//-------------------------------------------Authorization
$onrApiLogin = false;
$onrApiPassw = false;

//------------------API no session & no cookie
if (isset($onrAPI)) {
	if (!isset($onrParams['queryNames'])) { $onrParams['queryNames'] = array(); }
	$onrApiLogin = '';
	$onrApiPassw = '';
	$onrApiLoginName = onrGetQueryName('login', $onrParams['queryNames']);
	$onrApiPasswName = onrGetQueryName('password', $onrParams['queryNames']);
	if (isset($_POST[$onrApiLoginName])) { 
		$onrApiLogin = $_POST[$onrApiLoginName]; 
		unset($_POST[$onrApiLoginName]);
	}
	if (isset($_POST[$onrApiPasswName])) { 
		$onrApiPassw = $_POST[$onrApiPasswName]; 
		unset($_POST[$onrApiPasswName]);
	}
	
    $onrParams[$onrApiLoginName] = $onrApiLogin;
    $onrParams[$onrApiPasswName] = $onrApiPassw;
}

$onrAuthorization = array('error' => onrTranslate('Authorization is invalid'));
$onrAuthorization = onrAuthorization($onrDB, $onrParams);

$onrSysDir = onrSysDir();
if (!isset($onrParams['catalogs']['cache'])) { $onrParams['catalogs']['cache'] = 'cache'; }

if (isset($onrAuthorization['result']) && isset($onrAuthorization['result']['id'])) {
	onrUpdateSessionFromCache($onrAuthorization['result']['id'], false, $onrParams);
}


//-------------------------------------------TimeZone
$onrParams['time'] = array();
$onrParams['time']['year'] = (int)date('Y');
$onrParams['time']['month'] = (int)date('m');
$onrParams['time']['day'] = (int)date('d');
$onrParams['time']['hours'] = (int)date('H');
$onrParams['time']['minutes'] = (int)date('i');
$onrParams['time']['seconds'] = (int)date('s');
$onrParams['time']['week'] = (int)date('W');
$onrParams['time']['weekday'] = (int)date('w');
$onrParams['time']['total'] = (int)date('t');
$onrParams['time']['unix'] = time();
$onrParams['time']['microtime'] = microtime();
if (function_exists('date_default_timezone_get')) { $onrParams['time']['timeZone'] = date_default_timezone_get(); }
if (isset($onrConfig) && is_array($onrConfig) && isset($onrConfig['timezone']) && is_string($onrConfig['timezone'])) { $onrParams['time']['timeZone'] = $onrConfig['timezone']; }



//-------------------------------------------USER DATA
$onrThisUser = array();
if (isset($onrAuthorization['result']) && is_array($onrAuthorization['result'])) { $onrThisUser = $onrAuthorization['result']; }
$onrParams['user'] = array();
if (isset($onrThisUser['id'])) { $onrParams['user']['id'] = $onrThisUser['id']; }
if (isset($onrThisUser['name'])) { $onrParams['user']['name'] = $onrThisUser['name']; }
if (isset($onrThisUser['admin'])) { $onrParams['user']['admin'] = $onrThisUser['admin']; }
$onrParams['user'][$onrGroupsTableName] = array();
if (isset($onrThisUser[$onrGroupsTableName])) { 
	if (is_string($onrThisUser[$onrGroupsTableName])) {
		$onrCheckJsonToArrayGroups = onrJsonToArray($onrThisUser[$onrGroupsTableName]);
		if (!empty($onrCheckJsonToArrayGroups) && is_array($onrCheckJsonToArrayGroups)) { $onrThisUser[$onrGroupsTableName] = $onrCheckJsonToArrayGroups; }
	}
	$onrUserGroups = onrGetItem($onrThisUser[$onrGroupsTableName], onrAddPrefix($onrGroupsTableName, $onrDB), false, $onrDB, $onrParams);
	if ($onrUserGroups && isset($onrUserGroups['error'])) { $onrUserGroups = false; }
	if ($onrUserGroups) {
		$onrUserGroups = onrFinalData($onrUserGroups);
		foreach($onrUserGroups as $ugi => $userGroupData) {
			if (isset($userGroupData['active']) && !empty($userGroupData['active'])) {
				$onrParams['user'][$onrGroupsTableName][] = $userGroupData;
			}
		}
	}
}

if (isset($onrThisUser['photo']) && isset($onrThisUser['photo']['src'])) { 
	$onrParams['user']['photo'] = $onrThisUser['photo']['src']; 
	if (isset($onrParams['url']) && isset($onrParams['url']['rootUrl'])) {
		$onrParams['user']['photo'] = str_replace($onrParams['url']['rootUrl'], '../', $onrParams['user']['photo']);
	}
	if (isset($onrParams['catalogs']) && isset($onrParams['catalogs']['files']) && isset($onrParams['catalogs']['middle'])) {
		$onrParams['user']['photo'] = str_replace($onrParams['catalogs']['files'], $onrParams['catalogs']['middle'], $onrParams['user']['photo']);
	}
	if (strpos($onrParams['user']['photo'], 'http') === false) {
		if (!file_exists($onrParams['user']['photo'])) { $onrParams['user']['photo'] = false; }
	}
}
//-------------------------------------------/USER DATA


$onrParams['tables'] = onrRequisites($onrParams['tables'], $onrParams, $onrDB);


//-------------------------------------------SET BLOCKED
if (isset($onrParams['catalogs']) && isset($onrParams['catalogs']['cache']) && isset($onrParams['catalogs']['blocked']) && isset($onrParams['queryNames'])) {
	
	$onrUserAccessTableBlocked = onrAccessRightsAction(2, $onrParams);
	
	$onrBlockedIdKey = onrGetQueryName('blocked', $onrParams['queryNames']);
	$onrUnblockedIdKey = onrGetQueryName('unblocked', $onrParams['queryNames']);
	$onrBlockedFilesCatalog = $onrSysDir . $onrParams['catalogs']['cache'] . ONR_DIRECTORY_SEPARATOR . $onrParams['catalogs']['blocked'];
	$onrBlockedFileType = 'json';
	if (isset($onrParams['config']['filesType']) && !empty($onrParams['config']['filesType']) && is_string($onrParams['config']['filesType'])) {
		$onrBlockedFileType = $onrParams['config']['filesType'];
	}
	
	if (isset($_GET[$onrBlockedIdKey]) && !empty($_GET[$onrBlockedIdKey]) && is_string($_GET[$onrBlockedIdKey])) {
		
		//ag_log($onrUserAccessTableBlocked . ' - ' . $onrParams['user']['name'] . ' - ' . $onrParams['table']);
		
		if (!is_dir($onrSysDir . $onrParams['catalogs']['cache'])) { onrCreateDir($onrSysDir . $onrParams['catalogs']['cache'], true); }
		if (!isset($onrAuthorization) || isset($onrAuthorization) && isset($onrAuthorization['error']) || isset($onrAuthorization) && !isset($onrAuthorization['result'])) {
			die();
		}
		if (!is_dir($onrBlockedFilesCatalog)) { onrCreateDir($onrBlockedFilesCatalog, true); }
		$onrBlockedFileName = $_GET[$onrBlockedIdKey] . '.' . $onrBlockedFileType;
		$onrBlockedFileData = array();
		if (!empty($_POST)) { $onrBlockedFileData = $_POST; }
		$onrBlockedFileData['id'] = $_GET[$onrBlockedIdKey];
		$onrBlockedFileData['date'] = time();
		$onrBlockedFileData['user'] = $onrAuthorization['result'];
		
		/*hide contacts*/
		if ($onrBlockedFileData['user'] && isset($onrBlockedFileData['user']['hidecontact']) && !empty($onrBlockedFileData['user']['hidecontact'])) {
			unset($onrBlockedFileData['user']['email']);
			unset($onrBlockedFileData['user']['phone']);
		}
		if ($onrUserAccessTableBlocked) { onrCreateFile($onrBlockedFilesCatalog . ONR_DIRECTORY_SEPARATOR . $onrBlockedFileName, $onrBlockedFileData); }
		die();
	}
	
	if (isset($_GET[$onrUnblockedIdKey]) && !empty($_GET[$onrUnblockedIdKey]) && is_string($_GET[$onrUnblockedIdKey])) {
		if (!isset($onrAuthorization) || isset($onrAuthorization) && isset($onrAuthorization['error']) || isset($onrAuthorization) && !isset($onrAuthorization['result'])) {
			die();
		}
		$onrBlockedFileName = $_GET[$onrUnblockedIdKey] . '.' . $onrBlockedFileType;
		if ($onrUserAccessTableBlocked && file_exists($onrBlockedFilesCatalog . ONR_DIRECTORY_SEPARATOR . $onrBlockedFileName)) { 
			unlink($onrBlockedFilesCatalog . ONR_DIRECTORY_SEPARATOR . $onrBlockedFileName); 
		}
		die();
	}
	
}
//-------------------------------------------/SET BLOCKED



//-------------------------------------------GET RESULT
if (isset($_GET[onrGetQueryName('rest', $onrQueryNames)]) || isset($onrAPI)) { 
	
	header('Access-Control-Allow-Origin: *');
	header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
	header('X-XSS-Protection: 1');
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header("Content-Type: application/json;charset=utf-8");
	
	$onrResult = array();
	
	// check MySQL version
	$onrRequiredVersionMySQL = '5.7.8'; // JSON SUPPORT
	if (isset($onrDB)) {
		$onrMySQLver = onrMySQLVersion($onrDB);
		if (!empty($onrMySQLver) && version_compare($onrMySQLver, $onrRequiredVersionMySQL) < 0) {
			$onrResult = array('result' => false, 'error' => onrTranslate('This version of MySQL is lower than the required One') . ' (' . $onrMySQLver . ' < ' . $onrRequiredVersionMySQL . ')', 'params' => array()); 
			die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
		}
	}// check MySQL version
	
	
	if (!isset($onrDB) || isset($onrDB) && onrEmpty($onrDB) || isset($onrDB) && !is_array($onrDB)) {
		$onrResult = array('result' => false, 'error' => onrTranslate('No details for connecting to the database'), 'params' => array()); 
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	} 
	
	/* trash */
	if (isset($_GET[onrGetQueryName('trash', $onrQueryNames)])) {
		//AutoClear Trash in onrGetTrashCount function !!!
		/*
		$onrAutoClearTrash = false;
		if (isset($onrParams['config']) && isset($onrParams['config']['autoClearTrash'])) { $onrAutoClearTrash = $onrParams['config']['autoClearTrash']; }
		if (!empty($onrAutoClearTrash)) {
			$onrTrashLive = array('months' => 3);
			$onrTrashType = 'json';
			$onrTrashCatalog = false;
			if (isset($onrCatalogs['cache']) && !empty($onrCatalogs['cache']) && is_string($onrCatalogs['cache']) && isset($onrCatalogs['trash']) && !empty($onrCatalogs['trash']) && is_string($onrCatalogs['trash'])) {
				$onrTrashCatalog = $onrSysDir . $onrCatalogs['cache'] . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['trash'];
			}
			if (isset($onrParams['config']) && isset($onrParams['config']['trashLive']) && !empty($onrParams['config']['trashLive']) && is_array($onrParams['config']['trashLive'])) {
				$onrTrashLive = $onrParams['config']['trashLive'];
			}
			if ($onrParams['config'] && isset($onrParams['config']['filesType']) && !empty($onrParams['config']['filesType']) && is_string($onrParams['config']['filesType'])) {
				$onrTrashType = $onrParams['config']['filesType'];
			}
			if ($onrTrashCatalog) { onrAutoClear($onrTrashCatalog, $onrTrashLive, $onrTrashType); }
		}
		*/
		if (isset($_GET[onrGetQueryName('clear', $onrQueryNames)])) {
			$onrResult = array('result' => array('clear' => true), 'params' => $onrParams);
			onrClearTrash($onrParams);
			die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
		}
		$onrResult = onrGetTrash($onrParams);
		if (isset($_GET[onrGetQueryName('delete', $onrQueryNames)])) { $onrResult = onrDeleteFromTrash($_GET[onrGetQueryName('delete', $onrQueryNames)], $onrParams); }
		if (!$onrResult) { die ('{"error":"error"}'); }
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	/* trash */
	
	/* recover */
	if (isset($_GET[onrGetQueryName('recover', $onrQueryNames)])) {
		$onrResult = onrRecoverFromTrash($_GET[onrGetQueryName('recover', $onrQueryNames)], $onrParams, $onrDB);
		if (!$onrResult) { die ('{"error":"error"}'); }
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	/* recover */
	
	/* remember */
	if (isset($_GET[onrGetQueryName('remember', $onrQueryNames)])) {
		$onrResult = onrRemeberLogin($onrDB, $onrParams);
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	/* remember */
	
	if (isset($onrAuthorization['error'])) {
		$onrResult = array('result' => false, 'error' => array('unauthorized' => $onrAuthorization['error']), 'status' => $onrAuthorization['status'], 'params' => array()); 
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	if (!isset($onrAuthorization['result'])) { 
		$onrResult = array('result' => false, 'error' => array('unauthorized' => onrTranslate('System failure')), 'params' => array()); 
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	if (onrEmpty($onrAuthorization['result'])) { 
		$onrResult = array('result' => false, 'error' => array('unauthorized' => 'unauthorized'), 'params' => array()); 
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	if (isset($_GET[onrGetQueryName('auth', $onrQueryNames)])) {
		$onrResult = $onrAuthorization; 
		die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}
	
	//-------------------------------------------AUTOSAVE
	// create autosave
	if (isset($onrParams['autosave']) && $onrParams['autosave'] == 1 && isset($onrParams['table']) && !empty($onrParams['table']) && !is_array($onrParams['table'])) { 
	
		if (isset($_POST[onrGetQueryName('data', $onrQueryNames)]) && isset($_POST[onrGetQueryName('id', $onrQueryNames)])) {
			
			$onrUserAccessTable = onrAccessRightsAction(2, $onrParams);
			if (!$onrUserAccessTable) { 
				$onrResult = array();
				die(json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
			}
			
			$onrAutosaveType = 'json';
			if (isset($onrParams['config']['filesType']) && !empty($onrParams['config']['filesType']) && is_string($onrParams['config']['filesType'])) {
				$onrAutosaveType = $onrParams['config']['filesType'];
			}
			$onrAutosaveData = array();
			$onrAutosaveId = $_POST[onrGetQueryName('id', $onrQueryNames)];
	
			if (is_array($onrAutosaveId)) { $onrAutosaveId = false; }
			$onrAutosaveData['data'] = $_POST[onrGetQueryName('data', $onrQueryNames)];
			$onrAutosaveData['data'] = onrHtmlData($onrAutosaveData['data']);
			$onrAutosaveData['table'] = $onrParams['table'];
			if (!empty($onrAutosaveId) && !is_array($onrAutosaveId) && isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['cache']) && isset($onrCatalogs['autosave'])) {
				$onrAutosaveCatalog = $onrSysDir . $onrCatalogs['cache'] . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['autosave'] . ONR_DIRECTORY_SEPARATOR . $onrParams['table'];
				if (!is_dir($onrSysDir . $onrCatalogs['cache'])) { onrCreateDir($onrSysDir . $onrCatalogs['cache'], true); }
				if (!is_dir($onrAutosaveCatalog)) { onrCreateDir($onrAutosaveCatalog, true); }
				$onrAutosaveData['id'] = $onrAutosaveId;
				$onrAutosaveData['date'] = time();
				$onrAutosaveData['user'] = $onrAuthorization['result'];
				$onrAutosaveFileName = $onrAutosaveId . '.' . $onrAutosaveType;
				onrCreateFile($onrAutosaveCatalog . ONR_DIRECTORY_SEPARATOR . $onrAutosaveFileName, $onrAutosaveData);
				
				$onrResult['result'] = array();
				$onrResult['result'][0] = array();
				$onrResult['result'][0] = $onrAutosaveData['data'];
				$onrResult['result'][0]['id'] = $onrAutosaveId;
				
				$onrResult['done'] = $onrAutosaveId;
				$onrResult['error'] = false;
				$onrResult['table'] = $onrParams['table'];
				if (isset($onrAutosaveData['user']['name'])) { $onrResult['editor'] = $onrAutosaveData['user']['name']; }
				$onrResult['lastmod'] = $onrAutosaveData['date'];
				$onrResult['params'] = onrDisplayParams($onrParams, $onrNoDisplayParams);
		
				
				die(json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
			}
		}	
	}
	// clear autosave
	if (isset($onrParams['autosave']) && $onrParams['autosave'] == 0 && isset($onrParams['table']) && !empty($onrParams['table']) && !is_array($onrParams['table']) && isset($onrCatalogs['cache']) && isset($onrCatalogs['autosave'])) {
		
		if (isset($_POST[onrGetQueryName('id', $onrQueryNames)])) { 
			$onrAutosaveId = $_POST[onrGetQueryName('id', $onrQueryNames)];
			if (is_array($onrAutosaveId)) { $onrAutosaveId = false; }
			if (!empty($onrAutosaveId)) {
				$onrAutosaveType = 'json';
				if (isset($onrParams['config']['filesType']) && !empty($onrParams['config']['filesType']) && is_string($onrParams['config']['filesType'])) {
					$onrAutosaveType = $onrParams['config']['filesType'];
				}
				$onrAutosaveCatalog = $onrSysDir . $onrCatalogs['cache'] . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['autosave'] . ONR_DIRECTORY_SEPARATOR . $onrParams['table'];
				if (file_exists($onrAutosaveCatalog . ONR_DIRECTORY_SEPARATOR . $onrAutosaveId . '.' . $onrAutosaveType)) {
					unlink($onrAutosaveCatalog . ONR_DIRECTORY_SEPARATOR . $onrAutosaveId . '.' . $onrAutosaveType);
				}
			}
		}
	}
	// return autosave
	if (isset($onrParams['action']) && !$onrParams['action'] && isset($onrParams['table']) && !empty($onrParams['table']) && !is_array($onrParams['table']) && isset($onrCatalogs['cache']) && isset($onrCatalogs['autosave'])) {
		
		if (!isset($_GET[onrGetQueryName('copy', $onrQueryNames)])) {
			$onrAutosaveError = onrCheckByBlocked($onrParams);
		}
		
		if (!empty($onrAutosaveError)) { 
			$onrParams['error'] = $onrAutosaveError; 
			$onrResult = array('error' => $onrAutosaveError, 'params' => $onrParams, 'result' => false); 
			die(json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
		}
		$onrAutosaveType = 'json';
		if (isset($onrParams['config']['filesType']) && !empty($onrParams['config']['filesType']) && is_string($onrParams['config']['filesType'])) {
			$onrAutosaveType = $onrParams['config']['filesType'];
		}
		$onrAutosaveCatalog = $onrSysDir . $onrCatalogs['cache'] . ONR_DIRECTORY_SEPARATOR . $onrCatalogs['autosave'] . ONR_DIRECTORY_SEPARATOR . $onrParams['table'];
		
		$onrAutosaveLive = array('months' => 3);
		if (isset($onrConfig) && is_array($onrConfig) && isset($onrConfig['autosaveLive']) && is_array($onrConfig['autosaveLive'])) { $onrAutosaveLive = $onrConfig['autosaveLive']; }
		
		$onrAutosaveFiles = onrFilesList($onrAutosaveCatalog, $onrAutosaveType);
		foreach ($onrAutosaveFiles as $n => $af) {
			if (isset($af['path']) && !empty($af['path'])) {
				$onrAutosaveFiles[$n]['content'] = json_decode(file_get_contents($af['path']), true);
				
				if (isset($onrAutosaveFiles[$n]['content']['user'])) { // show autosave author
					$onrAutosaveFilesUser = array();
					if (isset($onrAutosaveFiles[$n]['content']['user']['id']) && is_string($onrAutosaveFiles[$n]['content']['user']['id'])) { 
						$onrAutosaveFilesUser['id'] = $onrAutosaveFiles[$n]['content']['user']['id']; 
					}
					if (isset($onrAutosaveFiles[$n]['content']['user']['name'])) { 
						$onrAutosaveFilesUser['name'] = $onrAutosaveFiles[$n]['content']['user']['name']; 
					}
					
					// show contacts ?
					$onrAutosaveFilesUserShowContacts = false;
					if (isset($onrAutosaveFiles[$n]['content']['user']['hidecontact']) && (int)$onrAutosaveFiles[$n]['content']['user']['hidecontact'] == 0) {
						$onrAutosaveFilesUserShowContacts = true;
					}
					if (isset($onrAPI)) { $onrAutosaveFilesUserShowContacts = false; }
					if ($onrAutosaveFilesUserShowContacts) {
						if (isset($onrAutosaveFiles[$n]['content']['user']['email'])) { 
							$onrAutosaveFilesUser['email'] = $onrAutosaveFiles[$n]['content']['user']['email']; 
						}
						if (isset($onrAutosaveFiles[$n]['content']['user']['phone'])) { 
							$onrAutosaveFilesUser['phone'] = $onrAutosaveFiles[$n]['content']['user']['phone']; 
						}
					}
					
					$onrAutosaveFiles[$n]['content']['user'] = $onrAutosaveFilesUser;
				}// show autosave author
				
				$onrAutosaveFiles[$n]['content']['data'] = onrShowData($onrAutosaveFiles[$n]['content']['data'], $onrParams, $onrAutosaveFiles[$n]['content']['table']);
			}
		}
		$onrParams['autosaveFiles'] = $onrAutosaveFiles;
		
		if (isset($_GET[onrGetQueryName('id', $onrQueryNames)]) && isset($onrParams['autosaveFiles'][0]) && !isset($onrParams['autosaveFiles'][0]['error']) && isset($onrParams['autosave']) && $onrParams['autosave'] == onrGetQueryName('return', $onrQueryNames)) {
			
			$onrUserAccessTable = onrAccessRightsAction(0, $onrParams);
			if (!$onrUserAccessTable) { 
				$onrParams['error'] = 'No access rights to view';
				$onrResult = array('result' => false, 'error' => $onrParams['error'], 'status' => 'warning', 'params' => $onrParams);  
				die(json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
			}
			
			$onrAutosavedId = $_GET[onrGetQueryName('id', $onrQueryNames)];
			if (!empty($onrAutosavedId) && !is_array($onrAutosavedId) && isset($onrCatalogs) && is_array($onrCatalogs) && isset($onrCatalogs['autosave'])) {
				onrAutoClear($onrAutosaveCatalog, $onrAutosaveLive, $onrAutosaveType);
				$onrAutosaveData = array();
				foreach ($onrParams['autosaveFiles'] as $i => $file) {
					if (isset($file['path']) && isset($file['id']) && $file['id'] == $onrAutosavedId) {
						$onrAutosaveData = json_decode(file_get_contents($file['path']), true);
						break;
					}
				}
				if (!empty($onrAutosaveData) && is_array($onrAutosaveData) && isset($onrAutosaveData['data']) && !empty($onrAutosaveData['data'])) {
					$onrResult['result'] = array();
					$onrResult['result'][0] = $onrAutosaveData['data'];
					$onrResult['result'][0]['id'] = $onrAutosavedId;
					$onrResult['error'] = false;
					$onrResult['table'] = $onrParams['table'];
					$onrResult['params'] = $onrParams;
					$onrResult['params']['include'] = array();
					$onrResult['params'] = onrDisplayParams($onrResult['params'], $onrNoDisplayParams);
					
					if (!empty($onrAutosavedId)) {
						$onrResult['params']['include'][$onrAutosavedId] = array(); 
						if (isset($onrParams['tables']) && isset($onrParams['tables'][$onrParams['table']]) && isset($onrParams['tables'][$onrParams['table']]['requisites'])) {
							foreach ($onrParams['tables'][$onrParams['table']]['requisites'] as $n => $cfg) {
								if (isset($cfg['table']) && !empty($cfg['table']) && !is_array($cfg['table'])) {
									if (isset($onrAutosaveData['data'][$n]) && !empty($onrAutosaveData['data'][$n])) {
										if (isset($onrAutosaveData['data'][$n]['id']) && !empty($onrAutosaveData['data'][$n]['id'])) {
											 $onrGetIncludeItem = onrGetItem($onrAutosaveData['data'][$n]['id'], $cfg['table'], 'id', $onrDB, $onrParams);
											 if (!onrEmpty($onrGetIncludeItem) && !isset($onrGetIncludeItem['error'])) { 
												$onrResult['params']['include'][$onrAutosavedId][$n] = onrFinalData($onrGetIncludeItem); 
											 }
										} else {
											$onrIdsInclude = $onrAutosaveData['data'][$n];
											if (onrArrayDepth($onrIdsInclude) > 0) { $onrIdsInclude = onrToSimpleArray($onrAutosaveData['data'][$n]); }
											$onrGetIncludeItem = onrGetItem($onrIdsInclude, $cfg['table'], 'id', $onrDB, $onrParams);
											if (!onrEmpty($onrGetIncludeItem) && !isset($onrGetIncludeItem['error'])) { 
												$onrResult['params']['include'][$onrAutosavedId][$n] = onrFinalData($onrGetIncludeItem); 
											}
										}
									}
								}
							}
						}
					}
					
					die(json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
				}
			}
		}
	}
	
	//-------------------------------------------/AUTOSAVE
	
	if (isset($onrParams['callBack']) && !empty($onrParams['callBack']) && is_string($onrParams['callBack'])) { $onrCallBackFunction = $onrParams['callBack']; }
	$onrResult = new onrConection($onrDB, $onrCallBackFunction, $onrParams);
	//onrPR($onrResult);
	//$onrResult = onrObjToArray($onrResult);
	$onrResult = onrFinalData($onrResult);
	
	if (isset($onrResult['query'])) { unset($onrResult['query']); }
	
	if (!isset($onrResult['result']) || isset($onrResult['result']) && empty($onrResult['result'])) { 
		$onrResError = false;
		$onrResStatus = '';
		if (isset($onrResult['error']) && !onrEmpty($onrResult['error'])) { $onrResError = $onrResult['error'];  } 
		if (isset($onrResult['status']) && !onrEmpty($onrResult['status'])) { $onrResStatus = $onrResult['status'];  } 
		if (isset($onrResult['params']) && !onrEmpty($onrResult['params'])) { $onrParams = array_merge($onrResult['params'], $onrParams); } 
		
		$onrResult = array('result' => false, 'params' => $onrParams);
		if ($onrResError) { $onrResult['error'] = $onrResError; }
		if ($onrResStatus) { $onrResult['status'] = $onrResStatus; }
	}
	if (!isset($onrNoDisplayParams) || isset($onrNoDisplayParams) && !is_array($onrNoDisplayParams) || isset($onrNoDisplayParams) && empty($onrNoDisplayParams)) { $onrNoDisplayParams = array('link'); }
	
	$onrResult['params'] = onrDisplayParams($onrResult['params'], $onrNoDisplayParams);
	//onrPR($onrResult['params']['catalogs']);
	die (json_encode($onrResult, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); // | JSON_HEX_QUOT | JSON_PRETTY_PRINT
}
?>