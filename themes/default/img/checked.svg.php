<?php
$settings_color = '#3c9dd0';
if (isset($_GET['color']) && !empty($_GET['color']) && is_string($_GET['color'])) {
	$c = strip_tags($_GET['color']);
	$c = trim($c);
	$c = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
	$c = strtolower($c);
	if (strlen($c) == 6) { $settings_color = '#' . $c; }
}
header('Access-Control-Allow-Origin: *');
header ('Content-type: image/svg+xml; charset=UTF-8', true);
?><svg width="800" height="800" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm0-2A6 6 0 1 0 8 2a6 6 0 0 0 0 12zM5.707 7.293 7 8.586l3.293-3.293a1 1 0 1 1 1.414 1.414l-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 1 1 1.414-1.414z" fill="<?php echo $settings_color; ?>"/></svg>