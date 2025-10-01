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
$myApiUrl = str_replace('doc/ru/', '', $myHomeUrl);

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
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru">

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
		
		<title>API Документация - ONRIV Platform</title>
		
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
						<button><img src="<?php echo ONR_SYS_DIR; ?>/img/flags/ru.svg" alt="ru" /></button>
						<ul>
							<li><a href="../ru/"><img src="<?php echo ONR_SYS_DIR; ?>/img/flags/ru.svg" alt="ru" /><span>Русский</span></a></li>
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
									<h2 class="subtitle">Техническая документация по использованию API</h2>
								</div>
							</div>
						</div>
					</div>
				</div>	
				
				<div class="line articles">
					<div class="inner">
						
						<div class="right side">
						
							<div class="part" id="float_menu">
								<div class="title"><h4><i class="icon-list-1"></i><span>Содержание</span></h4></div>
								<div class="text">
									<ul id="right_menu" class="right-menu">
										
									</ul>
								</div>
							</div>
							
						</div>
						
						<div class="left">
							
							<div class="article text">
								<h3>Взаимодействие с ONRIV Platform</h3>
								<p>API представляет собой механизм, позволяющий в реальном времени обмениваться данными между "ONRIV Platform" и сторонними сервисами.</p>
								<p>Обращение к API осуществляется по средствам GET и POST запросов. Ответ формируется в JSON.</p>
								<p>Адрес API: <strong class="blue-color"><?php echo $myApiUrl; ?></strong></p>
							</div>
							
							<div class="article text">
								<h3>Авторизация</h3>
								
								<p>Для выполнения входа, сообщите имя пользователя и пароль методом POST.</p> 
								<p>В случае неудачной авторизации, в ответе будет содержаться параметр <strong class="red-color"><?php echo onrReqParamsNames('error'); ?> > <?php echo onrReqParamsNames('unauthorized'); ?></strong>, с текстом ошибки.</p> 
								<p>Авторизация определяет уровень доступа к разделам базы данных. При отсутствии доступа или иных недопустимых действиях, в ответе будет содержаться параметр <strong class="red-color"><?php echo onrReqParamsNames('error'); ?></strong>, с текстом ошибки.</p>
								<p>Запрос авторизации отправляется вместе с запросами на запись и чтение данных.</p>
								<p>&#160;</p>
								<h5>Пример формирования <strong>POST</strong> запроса:</h5>
			
								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('login'); ?>":</span> "логин",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('password'); ?>":</span> "пароль"<br />
								}
								</div>
							</div>
							
							<h2 class="category-title"><i class="icon-doc-1"></i><span>Чтение</span></h2>
							
							<div class="article text">
								<h3>Получение данных</h3>
								
								<p>Запрос списка записей из таблицы БД, следует отправлять методом GET с параметром <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong>, который должен содержать имя существующей таблицы в виде строки.</p>
								<p>Что бы получить только определённую запись (строку таблицы), надлежит добавить параметр <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> с идентификатором записи в виде строки. Для получения списка из нескольких записей, в параметре <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> можно передать одномерный массив с идентификаторами или строку, где перечислить их через запятую. В полученном ответе, список запрашиваемых записей, будет содержаться в параметре <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> в виде массива, нумерация которого начинается с <em class="orange-color">0</em>.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "id записи"<br />
								}
								</div>
								
								<button class="button" onclick="exampleGetData()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
								
								<h4>Количество записей в результате и деление списка на части</h4>
								
								<p>Количество записей в списке, определяется параметром <strong class="blue-color"><?php echo onrReqParamsNames('count'); ?></strong>, по умолчанию он равен: <em class="orange-color">10</em> и принимает только целые числа. Согласно значению в этом параметре и общему числу записей в таблице, рассчитывается количество частей, которое содержится в ответном параметре <strong class="blue-color"><?php echo onrReqParamsNames('pages'); ?></strong> в виде целого числа. Номер текущей части (страницы), находится в параметре <strong class="blue-color"><?php echo onrReqParamsNames('page'); ?></strong>, общее количество записей в параметре <strong class="blue-color"><?php echo onrReqParamsNames('total'); ?></strong>. Если параметр <strong class="blue-color"><?php echo onrReqParamsNames('count'); ?></strong> будет равен: <em class="orange-color">0</em>, то возвращаются все записи таблицы в одном списке (массиве).</p>
								<p>Что бы запросить список из соответствующей части, необходимо передать её номер в виде целого числа, в GET параметре <strong class="blue-color"><?php echo onrReqParamsNames('page'); ?></strong>. Например, если в таблице <em class="orange-color">50</em> записей и запросить <em class="orange-color">10</em>, то система сообщит, что в этом случае, имеется всего <em class="orange-color">5</em> частей (страниц). Запросив часть с номером <em class="orange-color">2</em>, будет получен список с <em class="orange-color">11</em>й по <em class="orange-color">20</em>ю запись и так далее.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('count'); ?>":</span> <span class="orange-color">5</span>,&#160;&#160;<span class="green-color">//количество записей</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('page'); ?>":</span> <span class="orange-color">1</span>&#160;&#160;<span class="green-color">//номер части (страницы)</span><br />
								}
								</div>
								
								<button class="button" onclick="exampleGetDataCount()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
								
								<h4>Сортировка</h4>
								
								<p>По умолчанию, записи в списке, располагаются в порядке их добавления, сортируются по реквизиту (колонке) <em class="gray-color">sort</em>, с первой по последнюю или наоборот, в зависимости от <a href="#table_config" class="anchor">конфигурации таблицы</a>. Порядок сортировки, можно изменять с помощью параметра <strong class="blue-color"><?php echo onrReqParamsNames('order'); ?></strong>. Принимаемые значения: <em class="orange-color">1</em> - с первой по последнюю; <em class="orange-color">0</em> - в обратном порядке.</p>
								<p>Имя реквизита, по которому требуется произвести сортировку, указывается в параметре <strong class="blue-color"><?php echo onrReqParamsNames('sort'); ?></strong> в виде строки.</p>
								<p>Например, что бы получить список, в котором сначала должны быть расположены недавно отредактированные (изменённые) записи, в параметре <strong class="blue-color"><?php echo onrReqParamsNames('sort'); ?></strong>, следует указать имя реквизита <em class="gray-color">changed</em> - это время изменения (unix timestamp - целое число), а параметр <strong class="blue-color"><?php echo onrReqParamsNames('order'); ?></strong> должен быть равен: <em class="orange-color">0</em> - сначала последние. Если в реквизите фигурируют текстовые значения, сортировка производится в алфавитном порядке, например по реквизиту, в котором содержится Ф.И.О. и т.п.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('count'); ?>":</span> <span class="orange-color">5</span>,&#160;&#160;<span class="green-color">//количество записей</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('page'); ?>":</span> <span class="orange-color">1</span>,&#160;&#160;<span class="green-color">//номер части (страницы)</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('order'); ?>":</span> <span class="orange-color">1</span>,&#160;&#160;<span class="green-color">//порядок сортировки (1,2,3... - ...3,2,1)</span><br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('sort'); ?>":</span> "sort"&#160;&#160;<span class="green-color">//сортировка по реквизиту <?php echo onrReqParamsNames('sort'); ?></span><br />
								}
								</div>
								
								<button class="button" onclick="exampleGetDataSort()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3 id="search_list">Поиск</h3>
								<p>Поиск ведётся только по тем реквизитам, которые указанны в <a href="#table_config" class="anchor">конфигурации таблицы</a>, обычно это - <em class="gray-color">name</em>, <em class="gray-color">title</em>, <em class="gray-color">description</em>, <em class="gray-color">content</em>, <em class="gray-color">email</em>, <em class="gray-color">phone</em> и прочие колонки, содержащие текстовую информацию. Поисковый запрос отправляется методом GET в виде строки, в параметре <strong class="blue-color"><?php echo onrReqParamsNames('search'); ?></strong>, с указанием таблицы, по строкам которой, требуется произвести поиск.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('search'); ?>":</span> "искомое значение"<br />
								}
								</div>
								
								<button class="button" onclick="exampleSearch()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
							</div>
							
							<div class="article text">
								<h3>Фильтр</h3>
								<p>Фильтровать список записей можно по любым реквизитам. Значения фильтра, передаются методом GET в параметре <strong class="blue-color"><?php echo onrReqParamsNames('filter'); ?></strong> в виде ассоциативного массива, где ключ - это имя реквизита, а значение - искомое содержимое для точного совпадения. Фильтр работает по принципу "И". Допускается передавать значения фильтра не массивом, а в виде строки JSON. Если точное совпадение не требуется, значение должно начинаться со знака <strong class="gray-color">*</strong>. Например, для получения записей, в которых номер телефона содержит: <em class="gray-color">+7900</em> и в E-mail присутствует <em class="gray-color">@<?php echo $_SERVER['SERVER_NAME']; ?></em>, данная часть GET запроса, будет выглядеть так: <span class="wrap code-inline"><span class="blue-color"><?php echo onrReqParamsNames('filter'); ?>[phone]</span>=*<em class="gray-color">+7900</em>&amp;<span class="blue-color"><?php echo onrReqParamsNames('filter'); ?>[email]</span>=*<em class="gray-color">@<?php echo $_SERVER['SERVER_NAME']; ?></em></span></p> 
								<p>Для реквизитов: <em class="gray-color">changed</em>, <em class="gray-color">created</em> и аналогичных, которые содержат метку времени unix в виде целого числа, значения фильтра должны представлять собой строку с датой, при этом, формат даты не имеет значения (<em class="gray-color">yyyy-mm-dd</em> или <em class="gray-color">dd.mm.yyyy</em> и т.п.). Для указания периода между двумя датами, значение должно иметь вид: <em class="gray-color">дата1 - дата2</em>. Если фильтр состоит из нескольких параметров и некоторые из них пусты, то эти параметры будут проигнорированы (<em class="orange-color">0</em> в качестве значения фильтра, считается не пустым значением).</p>
								<p>Фильтр можно комбинировать с <a href="#search_list" class="anchor">поисковым запросом</a>.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('filter'); ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"active":</span> <span class="orange-color">1</span>, <span class="green-color">//только действующие записи</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"author":</span> "id пользователя", <span class="green-color">//кем создано</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"created":</span> "дата" <span class="green-color">//дата или период добавления</span><br />
									&#160;&#160;&#160;}<br />
								}
								</div>
								
								<button class="button" onclick="exampleFilter()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
								<p>&#160;</p>
							</div>
							
							<h2 class="category-title"><i class="icon-pencil"></i><span>Запись</span></h2>
							
							<div class="article text">
								<h3 id="edit_row">Редактирование</h3>
								<p>Запрос на изменение записи (значений ячеек в строке БД), формируется из GET и POST параметров. POST должен содержать параметры: <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> и <strong class="blue-color"><?php echo onrReqParamsNames('data'); ?></strong>, где <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> - это идентификатор требуемой записи в виде строки, а <strong class="blue-color"><?php echo onrReqParamsNames('data'); ?></strong> - массив с именами существующих в таблице реквизитов (колонок) со значениями, которые должны быть перезаписаны. В GET параметре <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> необходимо указать имя таблицы в виде строки.</p>
								<p>В случае успешного действия, ответ должен содержать параметр <strong class="blue-color"><?php echo onrReqParamsNames('done'); ?></strong> c ИД отредактированной записи, а так же параметр <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> со списком записей из текущей части указанной таблицы.</p>
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> и <strong>POST</strong> запроса:</h5>
								
								<h5><strong>GET</strong>:</h5>
								
								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы"<br />
								}
								</div>
								
								<p>&#160;</p>
								
								<h5><strong>POST</strong>:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "ИД записи",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('data'); ?>":</span> {<br />
									
									<?php if ($titleLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"ru":</span> <span>"Значение..."</span> <span class="green-color">//новое значение реквизита <?php echo $defaultTableRequisitesName; ?>[ru]</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> <span>"Значение..."</span>, <span class="green-color">//новое значение реквизита <?php echo $defaultTableRequisitesName; ?></span><br />
									<?php } ?>
									
									<?php if ($descriptionLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"ru":</span> <span>"Значение..."</span> <span class="green-color">//новое значение реквизита <?php echo $defaultTableRequisitesDescription; ?>[ru]</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> <span>"Значение..."</span> <span class="green-color">//новое значение реквизита <?php echo $defaultTableRequisitesDescription; ?></span><br />	
									<?php } ?>
									
									&#160;&#160;&#160;}<br />
								}
								</div>
								
								<button class="button" onclick="exampleEdit()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								<p>&#160;</p>
							</div>
							
							<div class="article text">
								<h3 id="add_empty_row">Создание новой записи</h3>
								<p>Добавление записи осуществляется с помощью GET запроса с параметрми: <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> и <strong class="blue-color"><?php echo onrReqParamsNames('add'); ?></strong>. В GET параметре <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> необходимо указать имя таблицы, в которую будет добавлена новая запись. Параметр <strong class="blue-color"><?php echo onrReqParamsNames('add'); ?></strong> передаётся пустым.</p>
								<p>В случае успешного действия, ответ должен содержать параметр <strong class="blue-color"><?php echo onrReqParamsNames('done'); ?></strong> c ИД новой записи, а так же параметр <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> со списком записей из текущей таблицы. Реквизиты новой записи, заполняются значениями по умолчанию из <a href="#table_config" class="anchor">конфигурации таблицы</a>. После создания, запись готова к <a href="#edit_row" class="anchor">редактированию</a>.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('add'); ?>":</span> ""<br />
								}
								</div>
								
								<button class="button" onclick="exampleAdd()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Массовое добавление</h3>
								<p>Что бы добавить сразу несколько записей, необходимо вместе с GET запросом на <a href="#add_empty_row" class="anchor">создание</a>, отправить POST с параметром <strong class="blue-color"><?php echo onrReqParamsNames('data'); ?></strong>, который должен содержать массив с новыми записями. Каждая запись, должна быть представлена в виде массива со значениями существующих в указанной таблице реквизитов.</p>
								<p>Данный способ подходит для переноса данных в "ONRIV Platform" из других источников.</p>
								<p>В случае успешного действия, ответ должен содержать параметр <strong class="blue-color"><?php echo onrReqParamsNames('done'); ?></strong> c идентификаторами новых записей в виде массива, а так же параметр <strong class="blue-color"><?php echo onrReqParamsNames('result'); ?></strong> со списком записей из текущей части указанной таблицы.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>POST</strong> запроса:</h5>
								
								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('data'); ?>":</span> <span class="blue-color">[</span><br />
									
									<!-- 1 -->
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="green-color">//запись 1</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;{<br />
									
									<?php if ($titleLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"ru":</span> <span>"Значение..."</span> <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesName; ?>[ru] записи 1</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> <span>"Значение..."</span>, <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesName; ?> записи 1</span><br />
									<?php } ?>
									
									<?php if ($descriptionLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"ru":</span> <span>"Значение..."</span> <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesDescription; ?>[ru] записи 1</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> <span>"Значение..."</span> <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesDescription; ?> записи 1</span><br />	
									<?php } ?>
									
									&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									
									<!-- 2 -->
									&#160;&#160;&#160;&#160;&#160;&#160;<span class="green-color">//запись 2</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;{<br />
									
									<?php if ($titleLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"ru":</span> <span>"Значение..."</span> <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesName; ?>[ru] записи 2</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;},<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesName; ?>":</span> <span>"Значение..."</span>, <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesName; ?> записи 2</span><br />
									<?php } ?>
									
									<?php if ($descriptionLang) { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> {<br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"ru":</span> <span>"Значение..."</span> <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesDescription; ?>[ru] записи 2</span><br />
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									<?php } else { ?>
									&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="gray-color">"<?php echo $defaultTableRequisitesDescription; ?>":</span> <span>"Значение..."</span> <span class="green-color">//значение реквизита <?php echo $defaultTableRequisitesDescription; ?> записи 2</span><br />	
									<?php } ?>
									
									&#160;&#160;&#160;&#160;&#160;&#160;}<br />
									
									&#160;&#160;&#160;<span class="blue-color">]</span><br />
								}
								</div>
								
								<button class="button" onclick="exampleAddSeveral()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Создание копии</h3>
								<p>Сделать копию записи, можно по средствам GET запроса с параметрами <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong>, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> и <strong class="blue-color"><?php echo onrReqParamsNames('copy'); ?></strong>, где <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> - это имя таблицы в виде строки, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> - идентификатор копируемой записи, а <strong class="blue-color"><?php echo onrReqParamsNames('copy'); ?></strong> - команда на копирование. Параметр <strong class="blue-color"><?php echo onrReqParamsNames('copy'); ?></strong> передаётся пустым. Предусмотрена возможность копирования сразу нескольких записей, для этого, в параметре <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> следует перечислить их идентификаторы в строке через запятую или в одномерном массиве. Копии записей создаются отключенными (значение реквизита <em class="gray-color"><?php echo onrReqParamsNames('active'); ?></em> равно: <em class="orange-color">0</em>) и появляются в списке, рядом с оригинальными.</p>
								<p>В случае успешного действия, ответ должен содержать параметр <strong class="blue-color">done</strong> c идентификаторами новых записей в виде массива или в виде строки, если копировалась только одна запись, а так же параметр <strong class="blue-color">result</strong> со списком записей из текущей части указанной таблицы.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "ид записи или нескольких через запятую",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('copy'); ?>":</span> ""<br />
								}
								</div>
								
								<button class="button" onclick="exampleCopy()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Перемещение записей в списке</h3>
								<p>За порядок расположения записи в списке, отвечает реквизит <em class="gray-color"><?php echo onrReqParamsNames('sort'); ?></em>. В нём содержится unix метка времени создания записи с микросекундами в виде дробного числа. При изменении расположения записи в списке, меняются местами две записи, а именно: значение реквизита <em class="gray-color"><?php echo onrReqParamsNames('sort'); ?></em> одной записи записывается в другую и наоборот.</p>
								<p>Что бы переместить запись, необходимо отправить GET запрос с параметрами <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong>, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> и <strong class="blue-color"><?php echo onrReqParamsNames('move'); ?></strong>, где <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> - это имя таблицы в виде строки, <strong class="blue-color"><?php echo onrReqParamsNames('id'); ?></strong> - строка с идентификаторами двух записей через запятую или одномерный массив, а <strong class="blue-color"><?php echo onrReqParamsNames('move'); ?></strong> - команда на перемещение.</p>
								<p>В случае успешного действия, ответ должен содержать параметр <strong class="blue-color">done</strong> c идентификаторами двух указанных записей в виде массива, а так же параметр <strong class="blue-color">result</strong> со списком записей из текущей части указанной таблицы.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('id'); ?>":</span> "ид двух записей через запятую",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('move'); ?>":</span> ""<br />
								}
								</div>
								
								<button class="button" onclick="exampleMove()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div class="article text">
								<h3>Удаление записей</h3>
								<p>Удаление записей производится с помощью GET запроса с параметрами <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> и <strong class="blue-color"><?php echo onrReqParamsNames('delete'); ?></strong>, где <strong class="blue-color"><?php echo onrReqParamsNames('table'); ?></strong> - это имя таблицы в виде строки, а параметр <strong class="blue-color"><?php echo onrReqParamsNames('delete'); ?></strong> должен содержать строку с идентификатором записи, нескольких записей через запятую, подлежащих удалению или одномерный массив.</p>
								<p>В случае успешного действия, ответ должен содержать параметр <strong class="blue-color">done</strong> c идентификаторами удалённых записей в виде массива или в виде строки, если удалялась только одна запись, а так же параметр <strong class="blue-color">result</strong> со списком записей из текущей части указанной таблицы.</p>
								
								<p>&#160;</p>
								
								<h5>Пример формирования <strong>GET</strong> запроса:</h5>

								<div class="code">
								{<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('table'); ?>":</span> "имя таблицы",<br />
									&#160;&#160;&#160;<span class="gray-color">"<?php echo onrReqParamsNames('delete'); ?>":</span> "ид записи или нескольких через запятую"<br />
								}
								</div>
								
								<button class="button" onclick="exampleDelete()"><i class="icon-lightbulb"></i><span>Практический пример</span></button>
								<div class="clear"></div>
								
							</div>
							
							<div id="table_config" class="article text">
								<h3>Конфигурация таблиц</h3>
								<p>На любой запрос с успешной авторизацией, вместе с результатами, возвращается массив <strong class="blue-color">params</strong>, в нём находится элемент <strong class="blue-color">tables</strong>, который содержит структуру базы данных, как конфигурацию всех её таблиц (разделов) в виде массива. Каждый элемент содержит вложенные элементы <strong class="blue-color">requisites</strong> и <strong class="blue-color">config</strong>, а имя таблицы - это ключ элемента.</p> 
								<p>В элементе <strong class="blue-color">requisites</strong>, перечислены колонки (реквизиты) таблицы с их типами, значениями по умолчанию и другими параметрами. Элемент <strong class="blue-color">config</strong>, содержит основные параметры:<br />
									<em class="gray-color">name</em> - название раздела<br />
									<em class="gray-color">description</em> - описание<br />
									<em class="gray-color">order</em> - порядок сортировки записей по умолчанию<br />
									<em class="gray-color">searchColumns</em> - разрешенные колонки (реквизиты) для поиска<br />
									<em class="gray-color">limit</em> - максимальное количество записей (строк) в разделе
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
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datepicker/ru.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/jquery.datepicker.extension.range.js"></script>
		<script src="<?php echo ONR_SYS_DIR; ?>/js/datepicker.js<?php echo $noCache; ?>"></script>
		
		<script>
			var jsConf = {};
			jsConf.lang = "ru";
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
					vObj({POST:viewPost,GET:getParams}, {title:"Запрос:",add:true});
					vObj(d, {title:"Ответ:",add:true});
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
				var title = "Пример";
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
					
					html += '<label><input type="text" name="' + name + '" value="" class="input" readonly="readonly" placeholder="Заполнять не требуется" />' + lineTitle + '</label>';
				
				} else {
					
					html += '<label><input type="' + type + '" name="' + name + '" value="' + value + '" class="input" />' + lineTitle + '</label>';
				}
				
				html += '</div>';
				
				return html;
			}
			
			
			function exampleFilter() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса фильтр";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Фильтр по реквизиту active (<?php echo onrReqParamsNames('filter'); ?>[active])", "<?php echo onrReqParamsNames('filter'); ?>[active]", "1", "select", {"1":"Действует", "0":"Отключено"});
				params.content += fieldHTML("Фильтр по реквизиту author (<?php echo onrReqParamsNames('filter'); ?>[author])", "<?php echo onrReqParamsNames('filter'); ?>[author]", "");
				params.content += fieldHTML("Фильтр по реквизиту created, что бы указать период, выберете две даты (<?php echo onrReqParamsNames('filter'); ?>[created])", "<?php echo onrReqParamsNames('filter'); ?>[created]", "", "period");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleSearch() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса поиска";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Найти (<?php echo onrReqParamsNames('search'); ?>)", "<?php echo onrReqParamsNames('search'); ?>", "");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleAdd() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса на создание записи";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Команда на добавление (<?php echo onrReqParamsNames('add'); ?>)", "<?php echo onrReqParamsNames('add'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleCopy() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса на копирование";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("ИД записи (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += fieldHTML("Команда на копирование (<?php echo onrReqParamsNames('copy'); ?>)", "<?php echo onrReqParamsNames('copy'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleMove() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса на перемещение по списку";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("ИД двух записей через запятую (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += fieldHTML("Команда на перемещение (<?php echo onrReqParamsNames('move'); ?>)", "<?php echo onrReqParamsNames('move'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleDelete() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса на удаление";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("ИД записей через запятую (<?php echo onrReqParamsNames('delete'); ?>)", "<?php echo onrReqParamsNames('delete'); ?>", "");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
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
				
				params.title = "Пример подачи запроса на добавление";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Команда на добавление (<?php echo onrReqParamsNames('add'); ?>)", "<?php echo onrReqParamsNames('add'); ?>", "","empty");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="post">';
				
				params.content += '<div class="block-title"><span>POST Параметры (Массив добавляемых записей "data"):</span></div>';
				
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Запись 1:</span></div>';
				params.content += fieldHTML("Название (data[0][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + ")", "data[0][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + "", "");
				params.content += fieldHTML("Описание (data[0][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + ")", "data[0][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + "", "", "textarea");
				params.content += '</div>';
				
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Запись 2:</span></div>';
				params.content += fieldHTML("Название (data[1][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + ")", "data[1][<?php echo $defaultTableRequisitesName; ?>]" + langTitle + "", "");
				params.content += fieldHTML("Описание (data[1][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + ")", "data[1][<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + "", "", "textarea");
				params.content += '</div>';
				
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleGetData() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса на получение списка";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("ID Записи (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleGetDataSort() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса сортировки";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Количество (<?php echo onrReqParamsNames('count'); ?>)", "<?php echo onrReqParamsNames('count'); ?>", "5", "number");
				params.content += fieldHTML("Страница (<?php echo onrReqParamsNames('page'); ?>)", "<?php echo onrReqParamsNames('page'); ?>", "1", "number");
				params.content += fieldHTML("Сортировка (<?php echo onrReqParamsNames('order'); ?>)", "<?php echo onrReqParamsNames('order'); ?>", "1", "select", {"1":"Прямая","0":"Обратная"});
				params.content += fieldHTML("Сортировать по реквизиту (<?php echo onrReqParamsNames('sort'); ?>)", "<?php echo onrReqParamsNames('sort'); ?>", "sort");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function exampleGetDataCount() {
				closeDialog();
				var params = {};
				
				params.title = "Пример подачи запроса на получение части списка";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", jsConf.prefix + jsConf.table);
				params.content += fieldHTML("Количество (<?php echo onrReqParamsNames('count'); ?>)", "<?php echo onrReqParamsNames('count'); ?>", "5", "number");
				params.content += fieldHTML("Страница (<?php echo onrReqParamsNames('page'); ?>)", "<?php echo onrReqParamsNames('page'); ?>", "1", "number");
				
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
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
				
				params.title = "Пример подачи запроса на редактирование";
				
				params.content = '<div class="form">';
				
				params.content += '<form data-method="post">'; 
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Авторизация:</span></div>';
				params.content += fieldHTML("Логин (<?php echo onrReqParamsNames('login'); ?>)", "<?php echo onrReqParamsNames('login'); ?>");
				params.content += fieldHTML("Пароль (<?php echo onrReqParamsNames('password'); ?>)", "<?php echo onrReqParamsNames('password'); ?>", "", "password");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="get">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>GET Параметры:</span></div>';
				params.content += fieldHTML("Раздел (<?php echo onrReqParamsNames('table'); ?>)", "<?php echo onrReqParamsNames('table'); ?>", table);
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '<form data-method="post">';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>POST Параметры:</span></div>';
				params.content += fieldHTML("ID Записи (<?php echo onrReqParamsNames('id'); ?>)", "<?php echo onrReqParamsNames('id'); ?>", "");
				params.content += '</div>';
				params.content += '<div class="label">';
				params.content += '<div class="label-title"><span>Значения реквизитов (data):</span></div>';
				params.content += fieldHTML("Название (data[<?php echo $defaultTableRequisitesName; ?>]" + langTitle + ")", "data[<?php echo $defaultTableRequisitesName; ?>]" + langTitle + "", "");
				params.content += fieldHTML("Описание (data[<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + ")", "data[<?php echo $defaultTableRequisitesDescription; ?>]" + langDescription + "", "", "textarea");
				params.content += '</div>';
				params.content += '</form>';
				
				params.content += '</div>';
				
				params.footer = '<button class="button" onclick="exampleAction(this,event)"><i class="icon-eye"></i><span>Получить ответ</span></button>';
				
				exampleDialog(params);
				
				return false;
			}
			
			function anchorScroll() {
				$(".content").on({
					click: function(event) {
						eventCancel(event);
						var that = $(this); 
						var id = that.attr("href");
						if (!id) { return false; }
						onrScrollTo($(id), $(".content").eq(0), 3, "top", 600, "easeInOutCubic", 0, function(p) {
							var backBtn = '<div class="scroll-top" style="display:none;" tabindex="-1" title="Назад"><i class="icon-left-1"></i></div>';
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
			
			$(".content").scroll(function() {
				if ($(".content").scrollTop() > 1) {
					$(".header").addClass("scrolled");
				} else {
					$(".header").removeClass("scrolled");
				}
			});
			
		</script>
	</body>
</html>