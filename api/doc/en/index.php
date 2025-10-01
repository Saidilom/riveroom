<?php
ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

header('Content-Type: text/html; charset=utf-8');
header('X-UA-Compatible: IE=edge');

$onrIndex = true;

define('ONR_SYS_DIR', '../../../sys');
define('ONR_DIRECTORY_SEPARATOR', '/');

include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'error.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'default-config.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'url.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'functions.php');
include(ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'db-config.php');

$myHomeUrl = myHomeUrl();
$myApiUrl = str_replace('doc/en/', '', $myHomeUrl);

function onrReqParamsNames($n) {
	global $onrQueryNames;
	if (isset($onrQueryNames[$n])) { return $onrQueryNames[$n]; }
	return $n;
}
$db_prefix = '';
if (isset($onrDB)) { 
	if (isset($onrDB['prefix'])) { $db_prefix = $onrDB['prefix']; }
}
$defaultTable = 'articles'; // default table for exampleAction
if (!isset($onrTables[$defaultTable])) {
	$c = 0;
	foreach ($onrTables as $name => $struct) {
		if ($name != $onrGroupsTableName && $name != 'users') {
			if ($c == 0) { $defaultTable = $name; break; }
			$c++;
		}
	}
}
$defaultTableRequisites = array();
if (isset($onrTables[$defaultTable]) && isset($onrTables[$defaultTable]['requisites']) && is_array($onrTables[$defaultTable]['requisites'])) {
 	$defaultTableRequisites = $onrTables[$defaultTable]['requisites']; 
}
$defaultTableRequisitesName = 'title';
$defaultTableRequisitesDescription = 'description';

if (!isset($defaultTableRequisites[$defaultTableRequisitesName])) {
	$c = 0;
	foreach($defaultTableRequisites as $n => $conf) {
		if ($n != onrReqParamsNames('id')) {
			if ($c == 0) { $defaultTableRequisitesName = $n; break; }
			$c++;
		}
	}
}
if (!isset($defaultTableRequisites[$defaultTableRequisitesDescription])) {
	$c = 0;
	foreach($defaultTableRequisites as $n => $conf) {
		if ($n != onrReqParamsNames('id')) {
			if ($c == 1) { $defaultTableRequisitesDescription = $n; break; }
			$c++;
		}
	}
}
$titleLang = false;
$descriptionLang = false;
if (isset($defaultTableRequisites[$defaultTableRequisitesName]['language']) && !empty($defaultTableRequisites[$defaultTableRequisitesName]['language'])) { $titleLang = true; }
if (isset($defaultTableRequisites[$defaultTableRequisitesDescription]['language']) && !empty($defaultTableRequisites[$defaultTableRequisitesDescription]['language'])) { $descriptionLang = true; }

$noCache = '?' . time();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="robots" content="noindex, nofollow" />
		
		<style>
			body {
				background: #F6F8FB;
				margin: 0;
				padding: 0;
				font-size: 16px;
				font-family: Helvetica, Arial, Tahoma;
				color: #000;
			}
		</style>
		
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/reset.css" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/fontello.css" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/animation.css" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/jquery-ui.css" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/style.css<?php echo $noCache; ?>" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/form.css<?php echo $noCache; ?>" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/ui-custom.css<?php echo $noCache; ?>" />
		<link rel="stylesheet" href="<?php echo ONR_SYS_DIR; ?>/css/api.css<?php echo $noCache; ?>" />
		
		<link rel="shortcut icon" href="<?php echo ONR_SYS_DIR; ?>/../favicon.ico" type="image/x-icon" />
		<link rel="icon" href="<?php echo ONR_SYS_DIR; ?>/../favicon.ico" type="image/x-icon" />
		
		<link rel="image_src" href="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" />
		<link rel="icon" href="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" type="image/png" />
		<link rel="apple-touch-icon" href="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" type="image/png" />
		<meta name="msapplication-TileImage" content="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" />
		<meta name="msapplication-square300x300logo" content="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" />
		<meta property="og:image" content="<?php echo ONR_SYS_DIR; ?>/img/logo/png/logo300.png" />
		
		<meta name="theme-color" content="#3c9dd0" />
		
		<title>API documentation - ONRIV Platform</title>
		
	</head>
	
	<body>
		
		<div id="main" class="main">
			
			<script>document.getElementById("main").style.opacity = 0;</script>
			
			<div class="line header">
				<div class="inner">
				
					<div class="top-search">
						<label><input type="text" oninput="onrFindText(this, event, '.content', 'floatMenu')" /></label>
						<button class="find-text-btn" onclick="onrFindText(this, event, '.content', 'floatMenu')"><i class="icon-search"></i></button>
					</div>
					
					<div class="top-lang">
						<button><img src="<?php echo ONR_SYS_DIR; ?>/img/flags/en.svg" alt="en" /></button>
						<ul>
							<li><a href="../ru/"><img src="<?php echo ONR_SYS_DIR; ?>/img/flags/ru.svg" alt="ru" /><span>Russian</span></a></li>
							<li><a href="../en/"><img src="<?php echo ONR_SYS_DIR; ?>/img/flags/en.svg" alt="en" /><span>English</span></a></li>
						</ul>
					</div>
					
					<div class="clear"></div>
					
				</div>
			</div><!-- header -->
			
			<div class="content">
			
				<div id="line_top" class="line top">
					<div class="inner title">
						<div class="table">
							<div class="row">
								<div class="cell logo"><img src="<?php echo ONR_SYS_DIR; ?>/img/logo/svg/logo-cut.svg" alt="ONRIV" class="logo" /></div>
								<div class="cell">
									<h1><span>ON</span>RIV Platform</h1>
									<br />
									<h2 class="subtitle">Technical documentation for using the API</h2>
								</div>
							</div>
						</div>
					</div>
				</div>	
				
				<div class="line articles">
					<div class="inner">
						
						<div class="right side">
						
							<div class="part" id="float_menu">
								<div class="title"><h4><i class="icon-list-1"></i><span>Content</span></h4></div>
								<div class="text">
									<ul id="right_menu" class="right-menu">
										
									</ul>
								</div>
							</div>
							
						</div>
						
						<div class="left">
							
							<div class="article text">
								<h3>Interaction with the ONRIV Platform</h3>
								<p>The API is a mechanism that allows real-time data exchange between the ONRIV Platform and third-party services.</p>
								<p>The API is accessed using GET and POST requests. The response is generated in JSON format.</p>
								<p>Address API: <strong class="blue-color"><?php echo $myApiUrl; ?></strong></p>
							</div>
							
							<div class="article text">
								<h3>Authorization</h3>
								
								<p>To log in, enter your username and password using the POST method.</p> 
								<p>If authorization fails, the response will contain the <strong class="red-color"><?php echo onrReqParamsNames('error'); ?> > <?php echo onrReqParamsNames('unauthorized'); ?></strong> parameter with the error text.</p> 
								<p>Authorization determines the level of access to database partitions. If there is no access or other invalid actions, the response will contain the error parameter with the <strong class="red-color"><?php echo onrReqParamsNames('error'); ?></strong> text.</p>
								<p>The authorization request is sent along with requests for writing and reading data.</p>
								<p>&#160;</p>
								<h5>Example of forming a <strong>POST</strong> request:</h5>
			
								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('login'); ?>":</span> "login",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('password'); ?>":</span> "password"<br />
								}
								</div>
							</div>
							
							<h2 class="category-title"><i class="icon-doc-1"></i><span>Reading</span></h2>
							
							<div class="article text">
								<h3>Getting data</h3>
								
								<p>A request for a list of records from a database table should be sent using the GET method with the <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> parameter, which should contain the name of the existing table as a string.</p>
								<p>To get only a specific record (table row), add the <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> parameter with the record ID as a string. To get a list of several records, the <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> parameter can be passed a one-dimensional array with IDs or a string where you can list them separated by commas. In the received response, the list of requested records will be contained in the <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> parameter as an array, numbering starting from <em class="orange-color">0</em>.</p>
								
								<p>&#160;</p>
								
								<h5>Example of forming a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "record id"<br />
								}
								</div>
								
								<button class="button" onclick="exampleGetData()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
								
								<h4>Number of entries in the result and division of the list into parts</h4>
								
								<p>The number of entries in the list is determined by the <strong class="blue-color"><?php echo onrReqParamsNames('count'); ?></strong> parameter, which defaults to <em class="orange-color">10</em> and only accepts integers. According to the value in this parameter and the total number of records in the table, the number of parts contained in the response parameter <strong class="blue-color"><?php echo onrReqParamsNames('pages'); ?></strong> as an integer is calculated. The number of the current part (page), is in the <strong class="blue-color"><?php echo onrReqParamsNames('page'); ?></strong>  parameter, the total number of entries in the <strong class="blue-color"><?php echo onrReqParamsNames('total'); ?></strong> parameter. If the <strong class="blue-color"><?php echo onrReqParamsNames('count'); ?></strong> parameter is equal to: <em class="orange-color">0</em>, then all table records in one list (array) are returned.</p>
								<p>To request a list from the corresponding part, you need to pass its number as an integer in the <strong class="blue-color"><?php echo onrReqParamsNames('page'); ?></strong> GET parameter. For example, if there are <em class="orange-color">50</em> entries in the table and request <em class="orange-color">10</em>, then the system will report that in this case, there are only <em class="orange-color">5</em> parts (pages). By requesting the part with number <em class="orange-color">2</em>, the list will be obtained from the <em class="orange-color">11</em>th to the <em class="orange-color">20</em>th entry, and so on.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('count'); ?>":</span> <span class="orange-color">5</span>,&#160;&#160;<span class="green-color">//number of records</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('page'); ?>":</span> <span class="orange-color">1</span>&#160;&#160;<span class="green-color">//part (page) number</span><br />
								}
								</div>
								
								<button class="button" onclick="exampleGetDataCount()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
								
								<h4>Sorting</h4>
								
								<p>By default, entries in the list are arranged in the order they were added, sorted by the attribute (column) <em class="gray-color">sort</em>, from first to last or vice versa, depending on <a href="#table_config" class="anchor">the table configuration</a>. The sort order can be changed using the <strong class="blue-color"><?php echo onrReqParamsNames('order'); ?></strong> parameter. Accepted values: <em class="orange-color">1</em> - from the first to the last; <em class="orange-color">0</em> - in reverse order.</p>
								<p>The name of the attribute to be sorted by is specified in the <strong class="blue-color"><?php echo onrReqParamsNames('sort'); ?></strong> parameter as a string.</p>
								<p>For example, to get a list in which the recently edited (modified) records should be located first, in the <strong class="blue-color"><?php echo onrReqParamsNames('sort'); ?></strong> parameter, you should specify the name of the variable <em class="gray-color">changed</em> this is the change time (unix timestamp - an integer), and the <strong class="blue-color"><?php echo onrReqParamsNames('order'); ?></strong> parameter should be equal to: <em class="orange-color">0</em> - last ones first. If the attribute contains text values, sorting is performed in alphabetical order, for example, by the attribute that contains the full name. etc.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('count'); ?>":</span> <span class="orange-color">5</span>,&#160;&#160;<span class="green-color">//number of records</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('page'); ?>":</span> <span class="orange-color">1</span>,&#160;&#160;<span class="green-color">//part (page) number</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('order'); ?>":</span> <span class="orange-color">1</span>,&#160;&#160;<span class="green-color">//sort order (1,2,3. .. - ...3,2,1)</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('sort'); ?>":</span> "sort"&#160;&#160;<span class="green-color">//sorting by attribute <?php echo onrReqParamsNames('sort'); ?></span><br />
								}
								</div>
								
								<button class="button" onclick="exampleGetDataSort()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3 id="search_list">Search</h3>
								<p>The search is conducted only by those details that are specified in <a href="#table_config" class="anchor">the table configuration</a>, usually these are - <em class="gray-color">name</em>, <em class="gray-color">title</em>, <em class="gray-color">description</em>, <em class="gray-color">content</em>, <em class="gray-color">email</em>, <em class="gray-color">phone</em> and other columns containing textual information. The search request is sent by the GET method as a string, in the <strong class="blue-color"><?php echo onrReqParamsNames('search'); ?></strong> parameter, indicating the table whose rows are to be searched.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('search'); ?>":</span> "search value"<br />
								}
								</div>
								
								<button class="button" onclick="exampleSearch()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
							</div>
							
							<div class="article text">
								<h3>Filter</h3>
								<p>You can filter the list of entries by any details. Filter values ​​are passed by the GET method in the <strong class="blue-color"><?php echo onrReqParamsNames('filter'); ?></strong> parameter as an associative array, where the key is the name of the attribute, and the value is the searched content for an exact match. The filter works on the "AND" principle. It is allowed to pass filter values ​​not as an array, but as a JSON string. If an exact match is not required, the value must begin with an <strong class="gray-color">*</strong>. For example, to get records in which the phone number contains: <em class="gray-color">+7900</em> and the E-mail contains <em class="gray-color">@<?php echo $_SERVER['SERVER_NAME']; ?></em>, this part of the GET request will look like this: <span class="wrap code-inline"><span class="blue-color"><?php echo onrReqParamsNames('filter'); ?>[phone]</span>=*<em class="gray-color">+7900</em>&amp;<span class="blue-color"><?php echo onrReqParamsNames('filter'); ?>[email]</span>=*<em class="gray-color">@<?php echo $_SERVER['SERVER_NAME']; ?></em></span></p> 
								<p>For the attributes: <em class="gray-color">changed</em>, <em class="gray-color">created</em> and similar, which contain the unix timestamp as an integer, the filter values ​​must be a string with a date, while the date format does not matter (<em class="gray-color">yyyy-mm-dd</em> or <em class="gray-color">dd.mm.yyyy</em> etc.). To specify a period between two dates, the value must be: <em class="gray-color">date1 - date2</em>. If the filter consists of several parameters and some of them are empty, then these parameters will be ignored (<em class="orange-color">0</em> as the filter value is considered a non-empty value).</p>
								<p>The filter can be combined with a <a href="#search_list" class="anchor">search query</a>.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('filter'); ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"active":</span> <span class="orange-color">1</span>, <span class="green-color">//only active records</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"author":</span> "user id", <span class="green-color">//created by</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"created":</span> "date" <span class="green-color">//date or adding period</span><br />
									&#160;&#160;&#160;}<br />
								}
								</div>
								
								<button class="button" onclick="exampleFilter()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
							</div>
							
							<h2 class="category-title"><i class="icon-pencil"></i><span>Recording</span></h2>
							
							<div class="article text">
								<h3 id="edit_row">Editing</h3>
								<p>A request to change a record (cell values ​​in a database row) is formed from GET and POST parameters. POST must contain the parameters: <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> and <strong class="blue-color"><?php echo onrReqParamsNames('data'); ?></strong>, where <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> is the identifier of the required entry as a string, and <strong class="blue-color"><?php echo onrReqParamsNames('data'); ?></strong> is an array with the names of the attributes (columns) existing in the table with the values ​​that must be overwritten. In the GET parameter of <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong>, you must specify the name of the table as a string.</p>
								<p>In case of a successful action, the response should contain the <strong class="blue-color"><?php echo onrReqParamsNames('done'); ?></strong> parameter with the ID of the edited record, as well as the <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> parameter with a list of records from the current part of the specified table.</p>
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> and <strong>POST</strong> request:</h5>
								
								<h5><strong>GET</strong>:</h5>
								
								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name"<br />
								}
								</div>
								
								<p>&#160;</p>
								
								<h5><strong>POST</strong>:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "Post ID",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('data'); ?>":</span> {<br />
									
									<?php if ($titleLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"en":</span> <span>"Value..."</span> <span class="green-color">//new value of the <?php echo $defaultTableRequisitesName; ?>[en]</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> <span>"Value..."</span>, <span class="green-color">//new value of the <?php echo $defaultTableRequisitesName; ?></span><br />
									<?php } ?>
									
									<?php if ($descriptionLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"en":</span> <span>"Value..."</span> <span class="green-color">//new value of the <?php echo $defaultTableRequisitesDescription; ?>[en]</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> <span>"Value..."</span> <span class="green-color">//new value of the <?php echo $defaultTableRequisitesDescription; ?></span><br />	
									<?php } ?>
									
									&#160;&#160;&#160;}<br />
								}
								</div>
								
								<button class="button" onclick="exampleEdit()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								<p>&#160;</p>
							</div>
							
							<div class="article text">
								<h3 id="add_empty_row">Create a new entry</h3>
								<p>Adding a record is done using a GET request with parameters: <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> and <strong class="blue-color"><?php echo onrReqParamsNames('add'); ?></strong>. In the GET parameter <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> you must specify the name of the table to which the new entry will be added. The <strong class="blue-color"><?php echo onrReqParamsNames('add'); ?></strong> parameter is passed empty.</p>
								<p>In case of a successful action, the response should contain the <strong class="blue-color"><?php echo onrReqParamsNames('done'); ?></strong> parameter with the ID of the new record, as well as the <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> parameter with a list of records from the current table. The details of the new record are filled with default values ​​from <a href="#table_config" class="anchor">the table configuration</a>. Once created, the entry is ready for <a href="#edit_row" class="anchor">editing</a>.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('add'); ?>":</span> ""<br />
								}
								</div>
								
								<button class="button" onclick="exampleAdd()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Bulk add</h3>
								<p>To add several records at once, you need to send a POST with the <strong class="blue-color"><?php echo onrReqParamsNames('data'); ?></strong> parameter along with the GET request to <a href="#add_empty_row" class="anchor">create</a>, which should contain an array with new records. Each entry must be presented as an array with the values ​​of the attributes existing in the specified table.</p>
								<p>This method is suitable for transferring data to "ONRIV Platform" from other sources.</p>
								<p>In case of a successful action, the response should contain the <strong class="blue-color"><?php echo onrReqParamsNames('done'); ?></strong> parameter with the identifiers of new records in the form of an array, as well as the <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> parameter with a list of records from the current part of the specified table.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>POST</strong> request:</h5>
								
								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('data'); ?>":</span> <span class="blue-color">[</span><br />
									
									<!-- 1 -->
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="green-color">//record 1</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;{<br />
									
									<?php if ($titleLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"en":</span> <span>"Value..."</span> <span class="green-color">//value of the <?php echo $defaultTableRequisitesName; ?>[en] attribute of record 1</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> <span>"Value..."</span>, <span class="green-color">//value of the <?php echo $defaultTableRequisitesName; ?> attribute of record 1</span><br />
									<?php } ?>
									
									<?php if ($descriptionLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"en":</span> <span>"Value..."</span> <span class="green-color">//value of the <?php echo $defaultTableRequisitesDescription; ?>[en] attribute of record 1</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> <span>"Value..."</span> <span class="green-color">//value of the <?php echo $defaultTableRequisitesDescription; ?> attribute of record 1</span><br />	
									<?php } ?>
									
									&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									
									<!-- 2 -->
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="green-color">//record 2</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;{<br />
									
									<?php if ($titleLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"en":</span> <span>"Value..."</span> <span class="green-color">//value of the <?php echo $defaultTableRequisitesName; ?>[en] attribute of record 2</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> <span>"Value..."</span>, <span class="green-color">//value of the <?php echo $defaultTableRequisitesName; ?> attribute of record 2</span><br />
									<?php } ?>
									
									<?php if ($descriptionLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"en":</span> <span>"Value..."</span> <span class="green-color">//value of the <?php echo $defaultTableRequisitesDescription; ?>[en] attribute of record 2</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> <span>"Value..."</span> <span class="green-color">//value of the <?php echo $defaultTableRequisitesDescription; ?> attribute of record 2</span><br />	
									<?php } ?>
									
									&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									
									&#160;&#160;&#160;<span class="blue-color">]</span><br />
								}
								</div>
								
								<button class="button" onclick="exampleAddSeveral()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Making a copy</h3>
								<p>You can make a copy of a record by means of a GET request with <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong>, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> and <strong class="blue-color"><?php echo onrReqParamsNames('copy'); ?></strong> parameters, where <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> is the name of the table as a string, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> is the identifier of the record to be copied, and <strong class="blue-color"><?php echo onrReqParamsNames('copy'); ?></strong> is the copy command. The <strong class="blue-color"><?php echo onrReqParamsNames('copy'); ?></strong> parameter is passed empty. It is possible to copy several records at once, for this, in the <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> parameter, list their identifiers in a string separated by commas or in a one-dimensional array. Copies of records are created disabled (the value of the <em class="gray-color"><?php echo onrReqParamsNames('active'); ?></em> attribute is: <em class="orange-color">0</em>) and appear in the list, next to the original ones.</p>
								<p>In case of success, the response should contain the <strong class="blue-color">done</strong> parameter with the identifiers of new records as an array or as a string if only one record was copied, as well as the <strong class="blue-color">result</strong> parameter with a list of records from the current part of the specified table.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "record or several id separated by commas",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('copy'); ?>":</span> ""<br />
								}
								</div>
								
								<button class="button" onclick="exampleCopy()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Moving entries in a list</h3>
								<p>The <em class="gray-color"><?php echo onrReqParamsNames('sort'); ?></em> attribute is responsible for the order of the entry in the list. It contains the unix timestamp of the creation of the record with microseconds as a fractional number. When changing the location of an entry in the list, two entries are swapped, namely: the value of the <em class="gray-color"><?php echo onrReqParamsNames('sort'); ?></em> attribute of one entry is written to the other and vice versa.</p>
								<p>To move a record, you need to send a GET request with <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong>, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> and <strong class="blue-color"><?php echo onrReqParamsNames('move'); ?></strong> parameters, where <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> is the table name as a string, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> is a comma-separated string with identifiers of two records or a one-dimensional array, and <strong class="blue-color"><?php echo onrReqParamsNames('move'); ?></strong> is a move command.</p>
								<p>In case of a successful action, the response should contain the <strong class="blue-color">done</strong> parameter with the identifiers of the two specified records in the form of an array, as well as the <strong class="blue-color">result</strong> parameter with a list of records from the current part of the specified table.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "id of two records separated by commas",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('move'); ?>":</span> ""<br />
								}
								</div>
								
								<button class="button" onclick="exampleMove()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Deleting entries</h3>
								<p>Deleting records is done using a GET request with <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> and <strong class="blue-color"><?php echo onrReqParamsNames('delete'); ?></strong> parameters, where <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> is the name of the table as a string, and the <strong class="blue-color"><?php echo onrReqParamsNames('delete'); ?></strong> parameter must contain a string with the record identifier, several comma-separated records to be deleted, or a one-dimensional array.</p>
								<p>In case of a successful action, the response should contain the <strong class="blue-color">done</strong> parameter with the identifiers of the deleted records as an array or as a string if only one record was deleted, as well as the <strong class="blue-color">result</strong> parameter with a list of records from the current part of the specified table.</p>
								
								<p>&#160;</p>
								
								<h5>An example of generating a <strong>GET</strong> request:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "table name",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('delete'); ?>":</span> "record id or several separated by commas"<br />
								}
								</div>
								
								<button class="button" onclick="exampleDelete()"><i class="icon-lightbulb"></i><span>Practical example</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div id="table_config" class="article text">
								<h3>Table configuration</h3>
								<p>For any request with successful authorization, together with the results, the <strong class="blue-color">params</strong> array is returned, it contains the <strong class="blue-color">tables</strong> element, which contains the database structure, as a configuration of all its tables (sections) in the form of an array. Each element contains nested <strong class="blue-color">requisites</strong> and <strong class="blue-color">config</strong> elements, and the table name is the element's key.</p>
								<p>The <strong class="blue-color">requisites</strong> element lists the columns (requisites) of the table with their types, default values, and other parameters. The <strong class="blue-color">config</strong> element contains the main parameters:<br />
									<em class="gray-color">name</em> - section name<br />
									<em class="gray-color">description</em> - description<br />
									<em class="gray-color">order</em> - default sort order of entries<br />
									<em class="gray-color">searchColumns</em> - allowed columns (details) for searching<br />
									<em class="gray-color">limit</em> - maximum number of entries (lines) in the section
								</p> 
							</div>
							
							
						</div>
						
						
						<div class="clear"></div>
						
					</div>
				</div>	
				
				<div class="footer">
					<div class="inner center">
						<div class="copy">&copy; <a href="https://onriv.com" target="_blank">ONRIV.COM</a> <?php echo date('Y'); ?></div>
					</div>
				</div><!-- footer -->
				
			</div><!-- content -->
			
		</div><!-- main -->
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery-ui.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.serializejson.min.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/functions.js<?php echo $noCache; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/data.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/findtext.js<?php echo $noCache; ?>"></script>
		
		<script src="<?php echo ONR_SYS_DIR; ?>/js/dates.js<?php echo $noCache; ?>"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datepicker/en.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.datepicker.extension.range.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datepicker.js<?php echo $noCache; ?>"></script>
		
		<script>
			var jsConf = {};
			jsConf.lang = "en";
			jsConf.tables = <?php echo json_encode($onrTables, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
			jsConf.table = "<?php echo $defaultTable; ?>";
			jsConf.prefix = "<?php echo $db_prefix; ?>";
			
			function waitFontsLoad(files, func, params) {
				if (!files) { 
					if (func && typeof func == "function") { func(params); }	
					return false; 
				}
				
				if (typeof files === "string") { files = []; var f = files.split(","); files = f; }
				
				if (typeof files !== "object") {
					if (func && typeof func == "function") { func(params); }	
					return false; 
				}
				
				var c = 1;
				for (var i in files) {
					if (files[i]) {
						var type = false;
						var a = files[i].split(".");
						if (a.length && a[a.length - 1]) {
							type = a[a.length - 1]; 
							type = type.toLowerCase();
						}
						var element = document.createElement("link"); 
						element.rel = "preload"; 
						element.href = files[i]; 
						element.setAttribute("as", "font");
						element.setAttribute("crossorigin", "crossorigin");
						/*if (type) { element.setAttribute("type", "font/" + type); }*/
						
						document.getElementsByTagName("head")[0].appendChild(element);
						element.addEventListener("load", function(e) {
							c++;
							this.parentNode.removeChild(this);
						});
					}
				}
				
				var wait = document.createElement("div");
				wait.setAttribute("id", "fontWait");
				wait.setAttribute("style", "position:fixed;width:90px;height:90px;top:50%;left:50%;margin:0;margin-top:-45px;margin-left:-45px;z-index:99999;opacity:0;transition:opacity 0.15s ease-in-out;");
				wait.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="waitSvg" style="margin: auto; background: transparent; display: block; shape-rendering: auto;position:relative;z-index:9" width="90px" height="90px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"><circle cx="50" cy="50" r="32" stroke-width="8" stroke="#77809c" stroke-dasharray="50.26548245743669 50.26548245743669" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;360 50 50"></animateTransform></circle><circle cx="50" cy="50" r="23" stroke-width="8" stroke="#949cb3" stroke-dasharray="36.12831551628262 36.12831551628262" stroke-dashoffset="36.12831551628262" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;-360 50 50"></animateTransform></circle></svg>';
				
				var waitElem = document.getElementById("fontWait");
				var waitSvg = document.getElementById("waitSvg");
				
				var timer = null;
				var interval = 10;
				var timeOut = 15;
				var endTime = 0;
				var startTime = new Date().getTime();
				
				timer = setInterval(function(){ 
					endTime = (new Date().getTime() - startTime) / 1000; 
					waitSvg = document.getElementById("waitSvg");
					if (!waitSvg && endTime >= 0.6) { document.getElementsByTagName("body")[0].appendChild(wait); }
					if (wait.style.opacity == "0") { wait.style.opacity = 1; }
					if (files.length == c || endTime >= timeOut) { 
						clearInterval(timer);
						if (func && typeof func == "function") { func(params); }
						waitElem = document.getElementById("fontWait");
						if (waitElem) { 
							waitElem.style.opacity = 0;
							setTimeout(function() { waitElem.parentNode.removeChild(waitElem); }, 180); 
						}
						return false; 
					}
				}, interval);
				
				return false;
			}
			
			
			function datepickerInit(e) {
				if (!e) { e = "body"; }
				$(e).find(".datepicker").each(function(i) {
					onrDatePicker($(this), false, true, false, function(p, ev, inst, range) { 
						if (range && typeof range === "object" && range[1]) { 
							$(".ui-datepicker").stop().delay(210).fadeOut(270);
						}
					});
				});
				return false;
			}
			
			function exampleAction(e, event) {
				var formData = $(e).parents(".popup").eq(0).find('form[data-method="post"]').serializeJSON();
				var opt = {};
				opt.method = "POST";
				opt.post = formData;
				opt.contentType = "application/x-www-form-urlencoded; charset=UTF-8";
				var url = "../../";
				var get = "";
				var getParams = {};
				if ($(e).parents(".popup").eq(0).find('form[data-method="get"]').length) {
					var getParams = $(e).parents(".popup").eq(0).find('form[data-method="get"]').serializeJSON();
					if (getParams) {
						var c = 0;
						for (var k in getParams) {
							
							var ch = "&";
							if (c == 0) {ch = "?" }
							
							if (isArray(getParams[k])) {
								for (var n in getParams[k]) {
									if (!isArray(getParams[k][n])) {
										get += ch + k + "[" + n + "]=" + getParams[k][n];
										if (isNumeric(getParams[k][n])) { getParams[k][n] = parseFloat(getParams[k][n]); }
										if (getParams[k][n] == "false") { getParams[k][n] = false; }
										if (getParams[k][n] == "true") { getParams[k][n] = true; }
										if (getParams[k][n] == "null") { getParams[k][n] = null; }
									} else {
										get += ch + k + "[" + n + "]=" + JSON.strigify(getParams[k][n]);
									}
								}
							} else {
								get += ch + k + "=" + getParams[k];
								if (isNumeric(getParams[k])) { getParams[k] = parseFloat(getParams[k]); }
								if (getParams[k] == "false") { getParams[k] = false; }
								if (getParams[k] == "true") { getParams[k] = true; }
								if (getParams[k] == "null") { getParams[k] = null; }
							}
							
							c++;
						}
					}
				}
				getData(url + get, opt, function(d, p) {
					var viewPost = formData;
					if (viewPost.<?php echo onrReqParamsNames('password'); ?>) { viewPost.<?php echo onrReqParamsNames('password'); ?> = "******"; }
					vObj({POST:viewPost,GET:getParams}, {title:"Request:",add:true});
					vObj(d, {title:"Response:",add:true});
				}, {}, false);
				return false;
			}
		
			function closeDialog() {
				$(".popup").stop().fadeOut(180, function(){ $(this).remove(); });
				return false;
			}
			
			function exampleDialog(params) {
				if (!params || params && typeof params !== "object") { params = {}; }
				
				var html = "";
				var title = "Example";
				var content = "";
				var footer = "";
				
				if (params.title) { title = params.title; }
				if (params.content) { content = params.content; }
				if (params.footer) { footer = params.footer; }
				
				html += '<div class="popup popup-min" style="display:none">';
				html += '<div class="popup-header"><h2><span>' + title + '</span></h2><span class="top-button" tabindex="-1" onclick="closeDialog()"><i style="font-size:30px">&#215;</i></span></div>';
				html += '<div class="popup-content">' + content + '</div>';
				html += '<div class="popup-footer">' + footer + '<div class="clear"></div></div>';
				html += '</div>';
				
				if ($(".popup").length) {
					$(".popup").stop().fadeIn(180);
					$(".popup").find(".popup-header").find("h2 span").html(title);
					$(".popup").find(".popup-content").html(content);
					$(".popup").find(".popup-footer").html(footer);
					setTimeout(function(){ 
						datepickerInit($(".popup"));
					});
					return false;
				}
				
				$("body").append(html);
				
				setTimeout(function(){ 
					$(".popup").stop().fadeIn(180, function(){
						datepickerInit(this);
					});
				});
				
				return false;
			}
			
			function fieldHTML(title, name, value, type, options) {
				if (!type) { type = "text"; }
				if (!value) { value = ""; }
				var html = '<div class="field">';
				var lineTitle = "";
				
				if (type != "checkbox") {
					html += '<span class="field-title">' + title + ':</span>'; 
				} else { 
					lineTitle = '<span>' + title + '</span>'; 
					if (!value) { value = 1; } 
				}
				
				
				if (type == "textarea") {
					html += '<label><textarea name="' + name + '" class="textarea">' + value + '</textarea></label>';
				}
				
				else if (type == "select") {
					
					html += '<label><select name="' + name + '" class="select">';
						for (var k in options) {
							var selected = "";
							if (value && value == k) { selected = " " + 'selected="selected"'; }
							html += '<option value="' + k + '"' + selected + '>' + options[k] + '</option>';
						}
					html += '</select></label>';
				
				} else if (type == "period") {
					
					html += '<label><input type="text" name="' + name + '" value="' + value + '" class="input datepicker" data-range="period" data-fixed="#filter_calendar" readonly="readonly" />' + lineTitle + '</label><div id="filter_calendar"></div>';
				
				} else if (type == "empty") {
					
					html += '<label><input type="text" name="' + name + '" value="" class="input" readonly="readonly" placeholder="It is not required to fill in" />' + lineTitle + '</label>';
				
				} else {
					
					html += '<label><input type="' + type + '" name="' + name + '" value="' + value + '" class="input" />' + lineTitle + '</label>';
				}
				
				html += '</div>';
				
				return html;
			}
			
			
			function exampleFilter() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a filter request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Filter by props active (<?php echo onrReqParamsNames('filter'); ?>[active])", "<?php echo onrReqParamsNames('filter'); ?>[active]", "1", "select", {"1":"Enabled", "0":"Disabled"});
				params.content += fieldHTML("Filter by props author (<?php echo onrReqParamsNames('filter'); ?>[author])", "<?php echo onrReqParamsNames('filter'); ?>[author]", "");
				params.content += fieldHTML("Filter by props created, to specify the period, select two dates (<?php echo onrReqParamsNames('filter'); ?>[created])", "<?php echo onrReqParamsNames('filter'); ?>[created]", "", "period");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleSearch() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a search request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("To find (<?php echo onrReqParamsNames('search'); ?>)", "<?php echo onrReqParamsNames('search'); ?>", "");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleAdd() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a request to create a record";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("The command to add (<?php echo onrReqParamsNames('add'); ?>)", "<?php echo onrReqParamsNames('add'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleCopy() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a copy request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Record ID (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += fieldHTML("Copy command (<?php echo onrReqParamsNames('copy'); ?>)", "<?php echo onrReqParamsNames('copy'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleMove() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a request to move through the list";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("ID of two entries separated by commas (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += fieldHTML("Move command (<?php echo onrReqParamsNames('move'); ?>)", "<?php echo onrReqParamsNames('move'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleDelete() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a deletion request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Comma-separated record IDs (<?php echo onrReqParamsNames('delete'); ?>)", "<?php echo onrReqParamsNames('delete'); ?>", "");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleAddSeveral() {
				closeDialog();
				var prefix = jsConf.prefix;
				var langTitle = "";
				var langDescription = "";
				var table = jsConf.table;
				if (jsConf.tables[table]) {
					if (jsConf.tables[table].requisites) {
						if (jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesName; ?>"] && jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesName; ?>"].language) {
							langTitle = "[" + jsConf.lang + "]";
						}
						if (jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesDescription; ?>"] && jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesDescription; ?>"].language) {
							langDescription = "[" + jsConf.lang + "]";
						}
					}
				}
				if (prefix) {
					table = prefix + table;
				}
				var params = {};
				
				params.title = "Example of submitting an add request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("The command to add (<?php echo onrReqParamsNames('add'); ?>)", "<?php echo onrReqParamsNames('add'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="post">';
				
				params.content += '<div class="block-title"><span>POST Parameters (Array of records to be added "data"):</span></div>';
				
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Record 1:</span></div>';
				params.content += fieldHTML("Name (data[0][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + ")", "data[0][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + "", "");
				params.content += fieldHTML("Description (data[0][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + ")", "data[0][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + "", "", "textarea");
				params.content += '</div>';
				
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Record 2:</span></div>';
				params.content += fieldHTML("Name (data[1][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + ")", "data[1][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + "", "");
				params.content += fieldHTML("Description (data[1][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + ")", "data[1][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + "", "", "textarea");
				params.content += '</div>';
				
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleGetData() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a request for a list";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Record ID (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleGetDataSort() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a sorting request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Quantity (<?php echo onrReqParamsNames('count'); ?>)", "<?php echo onrReqParamsNames('count'); ?>", "5", "number");
				params.content += fieldHTML("Page (<?php echo onrReqParamsNames('page'); ?>)", "<?php echo onrReqParamsNames('page'); ?>", "1", "number");
				params.content += fieldHTML("Sorting (<?php echo onrReqParamsNames('order'); ?>)", "<?php echo onrReqParamsNames('order'); ?>", "1", "select", {"1":"Direct","0":"Reverse"});
				params.content += fieldHTML("Sort by props (<?php echo onrReqParamsNames('sort'); ?>)", "<?php echo onrReqParamsNames('sort'); ?>", "sort");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleGetDataCount() {
				closeDialog();
				var params = {};
				
				params.title = "Example of submitting a request to receive a part of the list";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Quantity (<?php echo onrReqParamsNames('count'); ?>)", "<?php echo onrReqParamsNames('count'); ?>", "5", "number");
				params.content += fieldHTML("Page (<?php echo onrReqParamsNames('page'); ?>)", "<?php echo onrReqParamsNames('page'); ?>", "1", "number");
				
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleEdit() {
				closeDialog();
				var prefix = jsConf.prefix;
				var langTitle = "";
				var langDescription = "";
				var table = jsConf.table;
				if (jsConf.tables[table]) {
					if (jsConf.tables[table].requisites) {
						if (jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesName; ?>"] && jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesName; ?>"].language) {
							langTitle = "[" + jsConf.lang + "]";
						}
						if (jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesDescription; ?>"] && jsConf.tables[table].requisites["<?php echo $defaultTableRequisitesDescription; ?>"].language) {
							langDescription = "[" + jsConf.lang + "]";
						}
					}
				}
				if (prefix) {
					table = prefix + table;
				}
				var params = {};
				
				params.title = "Example of submitting an edit request";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Authorization:</span></div>';
				params.content += fieldHTML("Login (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Password (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Parameters:</span></div>';
				params.content += fieldHTML("Section (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", table);
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="post">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>POST Parameters:</span></div>';
				params.content += fieldHTML("Record ID (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += '</div>';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>The values of the requisites (data):</span></div>';
				params.content += fieldHTML("Name (data[<?php echo $defaultTableRequisitesName; ?>]" + langTitle + ")", "data[<?php echo $defaultTableRequisitesName; ?>]" + langTitle + "", "");
				params.content += fieldHTML("Description (data[<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + ")", "data[<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + "", "", "textarea");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Get response</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			$(".content").scroll(function() {
				if ($(".content").scrollTop() > 1) {
					$(".header").addClass("scrolled");
				} else {
					$(".header").removeClass("scrolled");
				}
			});
			
			function anchorScroll() {
				$(".content").on({
					click: function(event) {
						eventCancel(event);
						var that = $(this); 
						var id = that.attr("href");
						if (!id) { return false; }
						onrScrollTo($(id), $(".content").eq(0), 3, "top", 600, "easeInOutCubic", 0, function(p) {
							var backBtn = '<div class="scroll-top" style="display:none;" tabindex="-1" title="Back"><i class="icon-left-1"></i></div>';
							if (!$(".scroll-top").length) {
								$("body").append(backBtn);
							} else {
								$(".scroll-top").stop().fadeIn(180);
							}
							onrWaitElement($(".scroll-top"), function(){
								$(".scroll-top").stop().fadeIn(180);
								$(".scroll-top").one("click", function(){
									onrScrollTo(that, $(".content").eq(0), 3, "top", 600, "easeInOutCubic", 0, function(p) { 
										$(".scroll-top").stop().fadeOut(240, function(){ $(this).remove(); });
									},{});
									return false;
								});
							});
						}, {});
					}
				}, ".anchor");
				return false;
			}
			
			function toTitle(e, event) {
				var i = $(e).attr("data-to");
				var to = $(".content").eq(0).find('[data-section="' + i + '"]').eq(0);
				if (i && to.length) {
					onrScrollTo(to, $(".content").eq(0), 3, "top", 600, "easeInOutCubic", 0, function(p) { 
						/**/
					},{});
				}
				return false;
			}
			
			function rightMenuList() {
				var html = "";
				$(".content .left .article").each(function(i) {
					if (i) {
						var that = $(this);
						that.attr("data-section", i);
						var title = that.find("h3").eq(0).text();
						var subTitles = "";
						if (that.find("h4").length) {
							that.find("h4").each(function(j) {
								$(this).attr("data-section", i + "-" + j);
								var subtitle = $(this).text();
								if (subtitle) { subTitles += '<li><span data-to="' + i + '-' + j + '" tabindex="-1" onclick="toTitle(this,event)">' + subtitle + '</span></li>'; }
							});
						}
						if (title) {
							if (subTitles) { subTitles = '<ul>' + subTitles + '</ul>'; }
							html += '<li><span data-to="' + i + '" tabindex="-1" onclick="toTitle(this,event)">' + title + '</span>' + subTitles + '</li>';
						}
					}
				});
				$("#right_menu").html(html);
				return false;
			}
			
			
			var waitFonts = ["<?php echo ONR_SYS_DIR; ?>/fonts/fontello/fontello.svg", "<?php echo ONR_SYS_DIR; ?>/fonts/fontello/fontello.ttf", "<?php echo ONR_SYS_DIR; ?>/fonts/YandexSansText-Regular/YandexSansText-Regular.ttf", "<?php echo ONR_SYS_DIR; ?>/fonts/YandexSansText-Regular/YandexSansText-Regular.woff"];
			waitFontsLoad(waitFonts, function(){
				document.getElementById("main").style.transition = "opacity 0.3s ease-in-out";
				document.getElementById("main").style.opacity = 1;
			}, {});
			
			function floatMenu() {
				return false;
				var cont = $(".content").eq(0);
				var block = $("#float_menu");
				if (getWinSize().w <= getWinSize().m) { block.css({position:"", top:"auto"}); return false; }
				var position = onrElementPosition(block[0]);
				var top = position.t;
				var scroll = cont.scrollTop();
				var lineTopHeight = $("#line_top").outerHeight();
				var padding = 45;
				cont.scroll(function() { 
					if (getWinSize().w <= getWinSize().m) { block.css({position:"", top:"auto"}); return false; }
					scroll = cont.scrollTop();
					if (scroll > top - (padding * 2)) {
						block.css({position:"absolute", top:((scroll + padding) - lineTopHeight) + "px"});
						block.addClass("float");
					} else {
						block.css({position:"", top:"auto"});
						block.removeClass("float");
					}
				});
				return false;
			}
			
			
			$(document).ready(function(){ 
				anchorScroll();
				rightMenuList();
				floatMenu();
			});
			
		</script>
	</body>
</html>