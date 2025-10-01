<?php
$fill = '#F0F2F8';
if (isset($_GET['color']) && is_string($_GET['color']) && !empty($_GET['color'])) {
	$c = strip_tags($_GET['color']);
	$c = trim($c);
	$c = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
	$c = strtolower($c);
	if (strlen($c) == 6) { $fill = '#' . $c; }
}
header('Access-Control-Allow-Origin: *');
header ('Content-type: image/svg+xml; charset=UTF-8', true);
?><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="-594.9 189.7 1832.9 63.3" enable-background="new -594.9 189.7 1832.9 63.3" xml:space="preserve"><g><rect x="-1" y="-1" fill="none" width="811" height="255"/></g><g><path fill="<?php echo $fill; ?>" d="M1238,410.3c-611-105.6-1221.9,105.6-1832.9,0v-190c611,105.6,1221.9-105.6,1832.9,0 C1238,220.2,1238,410.3,1238,410.3z"/></g></svg>