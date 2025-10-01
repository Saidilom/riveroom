<?php // author: Шаклеин Максим (Shaklein Maksim) (c) dec 2022
if (!isset($onrIndex) || !isset($pageHtml)) { die('Error html'); }

$thisRoom = false; // home booking form
$startDate = date('Y-m-d');
$endDate = date('Y-m-d', strtotime("+3 days", time()));
$adults = 1;
$children = 0;

if (isset($_SESSION['post']) && is_array($_SESSION['post'])) {
	if (isset($_SESSION['post']['date']) && is_array($_SESSION['post']['date'])) {
		if (isset($_SESSION['post']['date'][0]) && onrCheckDate($_SESSION['post']['date'][0])) { $startDate = $_SESSION['post']['date'][0]; }
		if (isset($_SESSION['post']['date'][1]) && onrCheckDate($_SESSION['post']['date'][1])) { $endDate = $_SESSION['post']['date'][1]; }
	}
	if (isset($_SESSION['post']['adults']) && is_array($_SESSION['post']['adults']) && isset($_SESSION['post']['adults'][0]) && (int)$_SESSION['post']['adults'][0] > 0) { $adults = (int)$_SESSION['post']['adults'][0]; }
	if (isset($_SESSION['post']['children']) && is_array($_SESSION['post']['children']) && isset($_SESSION['post']['children'][0]) && is_array($_SESSION['post']['children'][0]) && isset($_SESSION['post']['children'][0][0]) && (int)$_SESSION['post']['children'][0][0] > 0) { $children = (int)$_SESSION['post']['children'][0][0]; }
}

$breadcrumbs = onrBreadCrumbs($onrData, $onrThemeConfig);
$includemenu = onrMenuInclude($onrData, $onrThemeConfig);

$childrenAgeOptionsHtml = '';
foreach ($childrenAgeOptions as $optKey => $optVal) {
	$chidrenSelected = '';
	if (!empty($children) && $optKey == $children) { $chidrenSelected = ' selected="selected"'; }
	$childrenAgeOptionsHtml .= '<option value="' . $optKey . '"' . $chidrenSelected . '>' . $optVal . '</option>';
}
$childrenAgeOptionsHtml = '<option value="">' . onrTranslate('No') . '</option>' . $childrenAgeOptionsHtml;
$noscriptResult = '';
if (isset($_GET['query']) && !empty($result) && is_array($result)) {
	if (isset($result['error'])) {
		$noscriptResult = '<div class="msg error"><div class="inner form"><p>' . onrArrayToString($result['error']) . '</p><div class="buttons"><a href="' . $url['home'] . '" class="button light"><i class="icon-left"></i><span>' . onrTranslate('Back') . '</span></a></div></div></div>';
	} else if (isset($result['failure'])) {
		$noscriptResult = '<div class="msg warning"><div class="inner form"><p>' . onrArrayToString($result['failure']) . '</p><div class="buttons"><a href="' . $url['home'] . '" class="button light"><i class="icon-left"></i><span>' . onrTranslate('Back') . '</span></a></div></div></div>';
	} else {
		$noscriptResult = '<div class="pre">' . onrArrayToString($result) . '</div>'; /* !!! test */
	}
}
$homeHtmlTop = '';
$homeHtmlBottom = '';
if (isset($homeHtml) && is_array($homeHtml) && isset($homeHtml['html']) && is_string($homeHtml['html'])) {
	$homeHtmlBottom = $homeHtml['html'];
	if (isset($mainSettings) && is_array($mainSettings)) {
		if (isset($mainSettings['content_before_form']) && !empty($mainSettings['content_before_form'])) {
			$homeHtmlTop = $homeHtmlBottom;
			$homeHtmlBottom = '';
		}
	}
}
if (!isset($noBookingForm)) { $noBookingForm = false; }
?>
<div class="content">
	<div class="line inv clear"></div>
	<div <?php if (isHome()) { ?>id="booking_content" <?php } ?>class="line">
		<div class="inner">
			<?php if (isHome()) { ?>
			
			<?php if (!empty($homeHtmlTop)) { ?>
			<?php foreach($customBeforeHTML as $cbHtml) { if ($cbHtml) { include_once($cbHtml); } }	?>
			<?php echo $homeHtmlTop; ?>
			<?php foreach($customAfterHTML as $caHtml) { if ($caHtml) { include_once($caHtml); } }	?>
			<?php } ?>
			
			<?php if (!$noBookingForm) { include_once('booking.php'); } ?>
			
			<?php if (!empty($homeHtmlBottom)) { ?>
			<?php foreach($customBeforeHTML as $cbHtml) { if ($cbHtml) { include_once($cbHtml); } }	?>
			<?php echo $homeHtmlBottom; ?>
			<?php foreach($customAfterHTML as $caHtml) { if ($caHtml) { include_once($caHtml); } }	?>
			<?php } ?>
			
			<?php if (empty($homeHtmlTop) && empty($homeHtmlBottom)) { ?>
			<?php foreach($customBeforeHTML as $cbHtml) { if ($cbHtml) { include_once($cbHtml); } }	?>
			<?php foreach($customAfterHTML as $caHtml) { if ($caHtml) { include_once($caHtml); } }	?>
			<?php } ?>
			
			<?php } else if (isPage()) { // pages content ?>
			
				<div class="page-content">
					<div class="page-title">
						<?php if ($pageTitle) { ?><h1><?php echo $pageTitle; ?></h1><?php } ?>
						<?php if ($pageDescription) { ?><h2><?php echo $pageDescription; ?></h2><?php } ?>
						<?php echo searchFormResult($pageHtml, $onrThemeConfig); ?>
					</div>
					<?php echo $breadcrumbs; ?>
					<?php echo backToSearchResult($pageHtml, $onrThemeConfig); ?>
					<?php foreach($customBeforeHTML as $cbHtml) { if ($cbHtml) { include_once($cbHtml); } }	?>
					<?php echo $pageHtml['html']; ?>
					<?php foreach($customAfterHTML as $caHtml) { if ($caHtml) { include_once($caHtml); } }	?>
					<?php echo $includemenu; ?>
				</div>
				
			<?php } else { // not found ?> 
			
				<div class="page-content not-found">
					<div class="page-title">
						<h1><?php echo $pageTitle; ?></h1>
						<h2><?php echo $pageDescription; ?></h2>
						<?php echo searchFormResult($pageHtml, $onrThemeConfig); ?>
					</div>
					<?php echo backToSearchResult($pageHtml, $onrThemeConfig); ?>
					<?php echo $pageHtml['html']; ?>
				</div>
				
			<?php } ?>
			<?php //echo $testColors1; ?>
		</div>
	</div>
</div>