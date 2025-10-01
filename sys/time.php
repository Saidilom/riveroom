<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)
header('Access-Control-Allow-Origin: *');
header("Set-Cookie: cross-site-cookie=whatever; SameSite=None; Secure");
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Pragma: no-cache"); // HTTP/1.0
header("Content-Type: application/json;charset=utf-8");

$timeZone = false;
if (isset($_GET['zone']) && !empty($_GET['zone']) && is_string($_GET['zone'])) {
	$timeZone = htmlspecialchars($_GET['zone'], ENT_QUOTES, 'UTF-8');
} 
if ($timeZone) { 
	date_default_timezone_set($timeZone); 
} else {
	$timeZone = '';
	if (function_exists('date_default_timezone_get')) { $timeZone = date_default_timezone_get(); }
}

$onr_return_time = '{';
$onr_return_time .= '"year":' . (int)date('Y') . ',';
$onr_return_time .= '"month":' . (int)date('m') . ',';
$onr_return_time .= '"day":' . (int)date('d') . ',';
$onr_return_time .= '"hours":' . (int)date('H') . ',';
$onr_return_time .= '"minutes":' . (int)date('i') . ',';
$onr_return_time .= '"seconds":' . (int)date('s') . ',';
$onr_return_time .= '"week":' . (int)date('W') . ',';
$onr_return_time .= '"weekday":' . (int)date('w') . ',';
$onr_return_time .= '"total":' . (int)date('t') . ',';
$onr_return_time .= '"unix":' . time() . ',';
$onr_return_time .= '"microtime":"' . microtime() . '",';
$onr_return_time .= '"timeZone":"' . $timeZone . '"';
$onr_return_time .= '}';
echo $onr_return_time;
?>