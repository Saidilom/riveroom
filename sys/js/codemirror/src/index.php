<?php // author: Шаклеин Максим (Shaklein Maksim) (c)
header("HTTP/1.0 404 Not Found");
header('Expires: '.gmdate('D, d M Y H:i:s GMT', time() + 3600));
header('Content-type: text/html; charset=UTF-8');
header('Last-Modified: '.gmdate("D, d M Y H:i:s").' GMT');
header('X-UA-Compatible: IE=Edge');	

$protocol = 'http://';
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') { $protocol = 'https://'; }

$_lang = array(
	'ru' => array(
		'The page was not found' => 'Страница не найдена',
		'To the main page' => 'На главную страницу'
	)
);

$_l = 'ru';
if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) && !empty($_SERVER['HTTP_ACCEPT_LANGUAGE']) && is_string($_SERVER['HTTP_ACCEPT_LANGUAGE'])) { 
	$_l = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
}

function trans($s='') {
	if (!$s || !is_string($s)) { return ''; }
	global $_lang;
	global $_l;
	if (isset($_lang[$_l]) && is_array($_lang[$_l])) {
		if (isset($_lang[$_l][$s]) && is_string($_lang[$_l][$s])) {
			return $_lang[$_l][$s];
		}
	}
	return $s;
}
?><!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $_l; ?>" lang="<?php echo $_l; ?>">
	<head>
		<title>404</title>
		<meta charset="utf-8">
		<meta name="robots" content="noindex, nofollow">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=6">
		<meta name="msapplication-tap-highlight" content="no">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<style>
			html, body {
				background:#F0F2F8;
				position:relative;
				font-size:16px;
				color:#000;
				height:100%
			}
			body, body * {
				margin:0;
				padding:0;
				line-height:normal;
				font-style:normal;
				font-weight:normal;
				font-family:Tahoma, system-ui, sans-serif, Arial, Verdana, Helvetica;
				border:none;
				outline:none;
			}
			h1 * {
				font-family:Helvetica, system-ui, sans-serif, Arial, Verdana, Helvetica, Tahoma;
				font-size:90px;
			}
			h2 * {
				font-size:24px;
			}
			.content {
				padding:0;
				padding-top:60px;
				width:600px;
				margin:0 auto;
				position:relative;
			}
			.content p a {
				display:block;
				width:60%;
				margin:0 auto;
				color:#fff;
				background:#000;
				text-align:center;
				padding:0 24px;
				height:48px;
				line-height:48px;
				border-radius:48px;
				cursor:pointer;
				text-decoration:none
			}
			.content p a * {
				display:inline-block;
				line-height:inherit;
				overflow:hidden;
				white-space:nowrap;
				text-overflow:ellipsis;
				max-width:100%;
				position:relative;
			}
			@media screen and (min-width:600px) {
				.content p a:hover {
					background:#21304a;
				}
			}
			.content p a:active {
				background:#21304a;
			}
			.content p a:active * {
				top:1px
			}
			.screen {
				padding:0;
				line-height:0;
				margin:0;
				position:relative;
				border-radius:15px;
				box-shadow: 0 0 1px 1px rgba(255,255,255,0.06), 0 18px 60px 0 rgba(255,255,255,0.24);
			}
			canvas {
				width:100%;
				background:#222;
				border-radius:15px;
			}
			.screen .title {
				display:table;
				table-layout:auto;
				position:absolute;
				top:0;
				left:0;
				padding:0;
				margin:0;
				box-sizing:border-box;
				width:100%;
				height:100%;
				color:#fff;
			}
			.screen .title h1, .screen .title h2 {
				display:table-cell;
				vertical-align:top;
				margin:0;
				padding:0;
				width:auto;
				font-size:0;
				letter-spacing:0;
				word-spacing:0;
				line-height:0;
				padding:45px 45px;
				box-sizing:border-box;
			}
			.screen .title h1 {
				padding-right:3px;
			}
			.screen .title h1 + h2 {
				padding-left:0;
			}
			.screen .title h2 {
				width:100%;
			}
			.screen .title h1 *, .screen .title h2 * {
				display:inline-block;
				line-height:normal;
				margin:0;
				padding:0;
				letter-spacing:normal;
				word-spacing:normal;
				overflow:hidden;
				white-space:nowrap;
				text-overflow:ellipsis;
				max-width:100%;
			}
			.screen .title h2 * {
				margin-top:10px;
			}
			.content + .content {
				margin-top:-84px;
			}
			.background {
				position:fixed;
				width:100%;
				height:100%;
				top:-30%;
				left:0;
				line-height:0;
			}
			.background svg {
				width:100%;
				height:auto;
			}
			@media screen and (max-width:900px) {
				.background {
					top:0;
				}
			}
			@media screen and (max-width:660px) {
				h1 * {
					font-size:48px;
				}
				h2 * {
					font-size:18px;
				}
				.content {
					padding:18px;
					width:auto;
				}
				.content + .content {
					padding-top:0;
					margin-top:-42px;
				}
				.screen .title {
					padding:0;
				}
				.screen .title h1, .screen .title h2 {
					padding:18px;
				}
			}
			@media screen and (max-width:450px) {
				.screen .title, .screen .title h1, .screen .title h2, .screen .title h1 *, .screen .title h2 * {
					display:block;
					padding:0;
					margin:0;
				}
				.screen .title {
					padding:18px;
				}
				.content p a {
					width:auto;
				}
				.content + .content {
					padding-top:0;
					margin:0;
				}
			}
		</style>
	</head>

	<body>
		<div class="background">
			<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:rgba(255, 255, 255, 0);display:block;z-index:1;position:relative" width="1364" height="644" preserveAspectRatio="xMidYMid" viewBox="0 0 1364 644"><g transform="translate(682,322) scale(1,1) translate(-682,-322)"><linearGradient id="lg-0.9335885621912172" x1="0" x2="1" y1="0" y2="0"><stop stop-color="#ff00ff" offset="0"></stop><stop stop-color="#00ffff" offset="1"></stop></linearGradient><path d="" fill="url(#lg-0.9335885621912172)" opacity="0.4"><animate attributeName="d" dur="10s" repeatCount="indefinite" keyTimes="0;0.333;0.667;1" calcMode="spline" keySplines="0.5 0 0.5 1;0.5 0 0.5 1;0.5 0 0.5 1" begin="0s" values="M0 0L 0 602.4850627618057Q 136.4 555.8441234490198  272.8 524.324779484277T 545.6 431.9358800772801T 818.4 394.6528084952896T 1091.2 293.24461095313046T 1364 307.923827761263L 1364 0 Z;M0 0L 0 591.4397827546892Q 136.4 496.98997607493044  272.8 468.31173056751754T 545.6 512.406545433445T 818.4 449.305080474525T 1091.2 302.8513795353377T 1364 242.52969478062886L 1364 0 Z;M0 0L 0 592.3482825852918Q 136.4 598.2788389665767  272.8 574.1636471731024T 545.6 497.5253449311292T 818.4 430.73293156999364T 1091.2 318.5005997231944T 1364 301.00394786945185L 1364 0 Z;M0 0L 0 602.4850627618057Q 136.4 555.8441234490198  272.8 524.324779484277T 545.6 431.9358800772801T 818.4 394.6528084952896T 1091.2 293.24461095313046T 1364 307.923827761263L 1364 0 Z"></animate></path><path d="" fill="url(#lg-0.9335885621912172)" opacity="0.4"><animate attributeName="d" dur="10s" repeatCount="indefinite" keyTimes="0;0.333;0.667;1" calcMode="spline" keySplines="0.5 0 0.5 1;0.5 0 0.5 1;0.5 0 0.5 1" begin="-2s" values="M0 0L 0 590.0515966508732Q 136.4 524.887253153303  272.8 493.2034271965582T 545.6 480.8057477978946T 818.4 450.9553311967146T 1091.2 417.339774824696T 1364 264.51963367384377L 1364 0 Z;M0 0L 0 557.2064615701264Q 136.4 600.5912020601666  272.8 560.6838633951475T 545.6 485.05747556481845T 818.4 340.3425417050117T 1091.2 368.87204449359086T 1364 267.09588908818006L 1364 0 Z;M0 0L 0 629.1035043182268Q 136.4 552.0600049278205  272.8 531.047691500584T 545.6 426.5605479989608T 818.4 411.09615022596387T 1091.2 265.92560042986736T 1364 273.98807376867313L 1364 0 Z;M0 0L 0 590.0515966508732Q 136.4 524.887253153303  272.8 493.2034271965582T 545.6 480.8057477978946T 818.4 450.9553311967146T 1091.2 417.339774824696T 1364 264.51963367384377L 1364 0 Z"></animate></path><path d="" fill="url(#lg-0.9335885621912172)" opacity="0.4"><animate attributeName="d" dur="10s" repeatCount="indefinite" keyTimes="0;0.333;0.667;1" calcMode="spline" keySplines="0.5 0 0.5 1;0.5 0 0.5 1;0.5 0 0.5 1" begin="-4s" values="M0 0L 0 598.8080681609522Q 136.4 536.879828911354  272.8 520.0463060521975T 545.6 466.6189184226218T 818.4 421.7967978607942T 1091.2 365.3691017903159T 1364 275.69240323090384L 1364 0 Z;M0 0L 0 572.2123952198863Q 136.4 570.385252700058  272.8 543.7318977416171T 545.6 463.0884970771528T 818.4 339.3071417141823T 1091.2 306.6739835652089T 1364 294.22171810609524L 1364 0 Z;M0 0L 0 533.3849828207017Q 136.4 613.6842623645846  272.8 574.3230059746218T 545.6 509.32609476680824T 818.4 454.3055518707448T 1091.2 313.5020280625057T 1364 298.01407947664126L 1364 0 Z;M0 0L 0 598.8080681609522Q 136.4 536.879828911354  272.8 520.0463060521975T 545.6 466.6189184226218T 818.4 421.7967978607942T 1091.2 365.3691017903159T 1364 275.69240323090384L 1364 0 Z"></animate></path><path d="" fill="url(#lg-0.9335885621912172)" opacity="0.4"><animate attributeName="d" dur="10s" repeatCount="indefinite" keyTimes="0;0.333;0.667;1" calcMode="spline" keySplines="0.5 0 0.5 1;0.5 0 0.5 1;0.5 0 0.5 1" begin="-6s" values="M0 0L 0 575.0322961407078Q 136.4 541.5681425580342  272.8 504.54559735093403T 545.6 424.31139866872144T 818.4 373.366475270114T 1091.2 356.0638449395781T 1364 265.7153632651889L 1364 0 Z;M0 0L 0 604.553971377882Q 136.4 593.7776727260023  272.8 559.9489575541654T 545.6 393.4998560370824T 818.4 440.9494969707782T 1091.2 313.4081574180416T 1364 206.81961254095165L 1364 0 Z;M0 0L 0 556.0799939589224Q 136.4 496.0188702298038  272.8 481.2874706836695T 545.6 526.9938055108453T 818.4 444.3911429549596T 1091.2 312.3695385725325T 1364 344.1479934412567L 1364 0 Z;M0 0L 0 575.0322961407078Q 136.4 541.5681425580342  272.8 504.54559735093403T 545.6 424.31139866872144T 818.4 373.366475270114T 1091.2 356.0638449395781T 1364 265.7153632651889L 1364 0 Z"></animate></path><path d="" fill="url(#lg-0.9335885621912172)" opacity="0.4"><animate attributeName="d" dur="10s" repeatCount="indefinite" keyTimes="0;0.333;0.667;1" calcMode="spline" keySplines="0.5 0 0.5 1;0.5 0 0.5 1;0.5 0 0.5 1" begin="-8s" values="M0 0L 0 545.2779390923952Q 136.4 498.8978698298614  272.8 466.0748177298277T 545.6 392.515739669372T 818.4 373.42954541230506T 1091.2 333.71423670337595T 1364 289.1275413924268L 1364 0 Z;M0 0L 0 519.079815640186Q 136.4 554.8837786314007  272.8 533.3762746729441T 545.6 474.3211530935574T 818.4 432.40709178624934T 1091.2 351.4456682297551T 1364 233.78481387175873L 1364 0 Z;M0 0L 0 577.5945593382096Q 136.4 554.9746014552204  272.8 532.4333172453679T 545.6 515.10451749439T 818.4 373.3999544249063T 1091.2 405.270872562916T 1364 310.3441687504445L 1364 0 Z;M0 0L 0 545.2779390923952Q 136.4 498.8978698298614  272.8 466.0748177298277T 545.6 392.515739669372T 818.4 373.42954541230506T 1091.2 333.71423670337595T 1364 289.1275413924268L 1364 0 Z"></animate></path></g></svg>
		</div>
		<div class="content image">
			<div class="screen">
				<div class="title">
					<h1><strong>404</strong></h1>
					<h2><span><?php echo trans('The page was not found'); ?></span></h2>
				</div>
				<canvas id="noisy_canvas"></canvas>
			</div>
			<div class="bott"></div>
		</div>
		
		<div class="content">
			<p><a href="<?php echo $protocol.$_SERVER['HTTP_HOST']; ?>" class="button"><span><?php echo trans('To the main page'); ?></a></span></p>
		</div>
		
		<script>
			function clear_noise(canvas, ctx) {
				if (!ctx || !canvas) { return false; }
				ctx.clearRect(0, 0, canvas.width, canvas.height);
				return false;
			}
			function main_noise(canvas, ctx) {
				if (!ctx || !canvas) { return false; }
				window.addEventListener('resize', function(){ updateCanvasSize(canvas, ctx); }, false);
				updateCanvasSize(canvas, ctx);
				render_noise(canvas, ctx);
			}
			function getRandom() {
				return Math.random() * 255;
			}
			function render_noise(canvas, ctx) {
				if (!ctx || !canvas) { return false; }
				let imageData = ctx.createImageData(ctx.canvas.width, ctx.canvas.height);
				for (let i = 0; i < imageData.data.length; i += 4) {
					const color = getRandom();
					imageData.data[i]     = color;
					imageData.data[i + 1] = color;
					imageData.data[i + 2] = color;
					imageData.data[i + 3] = 255;
				}
				ctx.putImageData(imageData, 0, 0);
				requestAnimationFrame(function() { render_noise(canvas, ctx); });
			}
			function updateCanvasSize(canvas, ctx) {
				if (!ctx || !canvas) { return false; }
				if (canvas.offsetWidth && canvas.offsetHeight) {
					ctx.canvas.height = canvas.offsetHeight;
					ctx.canvas.width  = canvas.offsetWidth;
				}
			}
			function tvNoise(id, clear) {
				if (!id || typeof id !== "string") { return false; }
				let canvas = document.getElementById(id);
				let ctx = false;
				if (canvas) { ctx = canvas.getContext('2d'); }
				if (clear) { clear_noise(canvas, ctx); return false; }
				main_noise(canvas, ctx);
				return false;
			}
			tvNoise("noisy_canvas");
		</script>
	</body>
</html>