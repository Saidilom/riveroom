<?php
//$or_captcha_cookie_name = md5($_SERVER['SERVER_NAME'].date('Ymd').'c_');
//define('CAPTCHA_COOKIE', $or_captcha_cookie_name);
define('PATH_TTF', ONR_SYS_DIR . ONR_DIRECTORY_SEPARATOR . 'imgcFonts' . ONR_DIRECTORY_SEPARATOR);
define('CODE_CHAR_COLORS', '#880000,#008800,#000088,#888800,#880088,#008888,#000000');
define('CODE_LINE_COLORS', '#880000,#008800,#000088,#888800,#880088,#008888,#000000'); 

$or_capt_url = onrUrl();

$or_scc = 'scc'.date('YmdH');
if (!isset($_SESSION['count_captcha'])) { $_SESSION['count_captcha'] = array(); }
if (isset($_SESSION['count_captcha'][$or_scc])) { 
	$_SESSION['count_captcha'][$or_scc] = (int)$_SESSION['count_captcha'][$or_scc] + 1; 
} else { 
	$_SESSION['count_captcha'][$or_scc] = 0; 
}

function or_rand_char($chars='', $count=1) {
	$res = '';
	if (empty($chars)) { $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; }
	$arr = str_split($chars);
	$k = array_rand($arr, $count);
	if (isset($arr[$k])) { $res = $arr[$k]; } else { $res = 'M'; }
return $res;
}


function or_gd_color($html_color) {
  return preg_match('/^#?([\dA-F]{6})$/i', $html_color, $rgb)
    ? hexdec($rgb[1]) : false;
}  
 
function or_captcha_img($par=array(), $fonts=array())  {
global $or_scc;
//mt_srand(time()); 

if (empty($fonts)) { $fonts = array('Downcome.otf', 'CCRickVeitch.otf', 'SnakeOilSalesmanBBG.ttf'); }
 
if (empty($par)) {
$par = array(
	'WIDTH' => 150,
	'HEIGHT' => 45,
	'FONT_SIZE' => 18,
 
	'CHARS_COUNT' => 5,
	'ALLOWED_CHARS' => 'ABCDEFGHJKLMNPQRSTUVWXYZ23458',
 
	'BG_COLOR' => '#F0F2F8',
	'LINES_COUNT' => 4,
	'LINES_THICKNESS' => 2,

	'MAX' => 90
);
}
$par['CHARS_COUNT'] = rand(3, 5);

$stop = false;
$view = false;
if (isset($_SESSION['count_captcha'][$or_scc])) { 
	$view = true;
	if ($_SESSION['count_captcha'][$or_scc] > $par['MAX']) { $stop = true; $par['CHARS_COUNT'] = 4; } 
} 

$line_colors = preg_split('/,\s*?/', CODE_LINE_COLORS);
$char_colors = preg_split('/,\s*?/', CODE_CHAR_COLORS);
 
$img = imagecreatetruecolor($par['WIDTH'], $par['HEIGHT']);
imagefilledrectangle($img, 0, 0, $par['WIDTH'] - 1, $par['HEIGHT'] - 1, or_gd_color($par['BG_COLOR']));
imagesetthickness($img, $par['LINES_THICKNESS']);
 

for ($i = 0; $i < $par['LINES_COUNT']; $i++) { 
    imageline($img,
        rand(0, $par['WIDTH'] - 1),
        rand(0, $par['HEIGHT'] - 1),
        rand(0, $par['WIDTH'] - 1),
        rand(0, $par['HEIGHT'] - 1),
        or_gd_color($line_colors[rand(0, count($line_colors) - 1)])
    );
}

$code = '';
 
$y = ($par['HEIGHT'] / 2) + ($par['FONT_SIZE'] / 2);
 

 
$imgParam = array();
for ($i = 0; $i < $par['CHARS_COUNT']; $i++) {

    $color = or_gd_color($char_colors[rand(0, count($char_colors) - 1)]);

    $angle = rand(-45, 45);

    if ($i % 2 == 0) { $char = mb_substr($par['ALLOWED_CHARS'], rand(0, mb_strlen($par['ALLOWED_CHARS'], 'UTF-8') - 1), 1, 'UTF-8'); }
	else { $char = or_rand_char($par['ALLOWED_CHARS'], 1); }

    $font = PATH_TTF . $fonts[rand(0, count($fonts) - 1)];

    $x = (intval(($par['WIDTH'] / $par['CHARS_COUNT']) * $i) + ($par['FONT_SIZE'] / 2));
 
	$imgParam[] = array('color' => $color, 'font' => $font, 'angle' => $angle, 'char' => $char, 'x' => $x, 'y' => $y);
}



foreach ($imgParam as $i => $p) {
	$code .= $p['char'];
	if ($stop) {
		if ($_SESSION['count_captcha'][$or_scc] % 2 == 0) {
			if ($i == 0) { $p['char'] = 'S'; }
			if ($i == 1) { $p['char'] = 'P'; }
			if ($i == 2) { $p['char'] = 'A'; }
			if ($i == 3) { $p['char'] = 'M'; }
		} else {
			if ($i == 0) { $p['char'] = 'S'; }
			if ($i == 1) { $p['char'] = 'T'; }
			if ($i == 2) { $p['char'] = 'O'; }
			if ($i == 3) { $p['char'] = 'P'; }
		}
	}
    if ($view) { imagettftext($img, (int)$par['FONT_SIZE'], (int)$p['angle'], (int)$p['x'], (int)$p['y'], $p['color'], $p['font'], $p['char']); } 	
}


$res = array('img' => $img, 'str' => $code);
return $res; 
}

$get_imgc = 'img';
if (isset($onrQueryNames) && is_array($onrQueryNames) && isset($onrQueryNames['img']) && is_string($onrQueryNames['img'])) { $get_imgc = $onrQueryNames['img']; }

if (isset($_GET[$get_imgc])) {

	$or_catpcha_img = or_captcha_img();
	$or_catpcha_img['str'] = onrHash($or_catpcha_img['str']);
	setcookie(CAPTCHA_COOKIE, $or_catpcha_img['str']);

	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Pragma: no-cache"); // HTTP/1.0
	header('Access-Control-Allow-Origin: '.$or_capt_url['protocol'].$or_capt_url['name']);
	header("Content-Type: image/png");
	
	$or_cref = false;
	$or_cref = getenv("HTTP_REFERER"); 
	if (empty($or_cref)) { $or_cref = $or_capt_url['referer']; }
	if (!empty($or_cref)) {
		$or_cref = parse_url($or_cref, PHP_URL_HOST);
	}
	//if (strpos($or_cref, $or_capt_url['name']) === false) { die; }
	if ($or_cref != $or_capt_url['name']) { die; }
	
	//ag_log($or_cref . ' / ' . $or_capt_url['name']);
	
	imagepng($or_catpcha_img['img']);
	imagedestroy($or_catpcha_img['img']);
	die;
	
}
?>