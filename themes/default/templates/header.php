<?php // author: Шаклеин Максим (Shaklein Maksim) (c) dec 2022
if (!isset($onrIndex)) { die(); }

$menu = onrMenu($onrData, $onrThemeConfig, null, 'icon-menu-4lines');
$topButtons = onrTopButtons($homeTopButtons, $onrThemeConfig);
if (!empty($homeTopBendingClass)) { $homeTopBendingClass = ' ' . $homeTopBendingClass; }
$homeTopDefaultImageClass = '';
$coverContentCenterClass = '';
if ($homeTopBackgroundImage == $homeTopBackgroundImageDefault) { $homeTopDefaultImageClass = ' default-cover'; }
if (isset($coverContentCenter) && !empty($coverContentCenter)) { $coverContentCenterClass = ' cover-center'; }
?>
<?php if ($logo || $title || $description || $menu) { ?>
<header>
	<?php if (isHome() && empty($homePageNoHeader)) { ?>
	
	<?php if ($homeTopBackgroundImage || $homeTopBackgroundVideo || $homeTopTitle || $homeTopDescription || $homeTopButtons) { ?>
	<?php if ($homePageMenu) { ?>
	<?php if ($logoDark) { $logo = $logoDark; } ?>
	<div id="false_panel" class="false-panel show"></div>
	<div id="fixed_menu" class="line top<?php if (!$menu) { ?> nomenu<?php } ?>">
		<div class="inner">
			<div id="top_panel" class="table">
				<div class="row">
					<?php if ($logo || $title || $description) { ?>
					<div id="logo_title" class="cell logo-title">
						<div class="table">
							<div class="row">
								<?php if ($logo) { ?>
								<div class="cell logo" style="width: <?php echo $logoWidth; ?>px;">
									<a href="<?php echo $url['home']; ?>" title="<?php echo $title ?>"><img src="<?php echo $logo; ?>" alt="<?php echo $title; ?>" width="<?php echo $logoWidth; ?>" height="<?php echo $logoHeight; ?>"></a>
								</div>
								<?php } ?>
								<?php if ($title || $description) { ?>
								<div class="cell title">
									<?php if ($title) { ?><strong><?php echo $title; ?></strong><?php } ?>
									<?php if ($description) { ?><em><?php echo $description; ?></em><?php } ?>
								</div>
						<?php } ?>
							</div>
						</div>
					</div>
					<?php } ?>
					<?php if ($menu) { ?>
					<div id="top_menu" class="cell menu white">
						<div id="main_menu" class="nav">
							<?php echo $menu; ?>
						</div>
					</div>
					<?php } ?>
					
					<?php echo topSearchForm($onrThemeConfig); ?>
					<?php echo additionalMenu($additionalMenu, $onrThemeConfig); ?>
					<?php echo languageSelection($onrThemeConfig); ?>
					
				</div>
			</div>
			
		</div>
	</div>
	
	
	<div id="_header" class="line header home<?php echo $homeTopBendingClass . $homeTopDefaultImageClass . $coverContentCenterClass; ?> home-top<?php if (!$menu) { ?> nomenu<?php } ?>"<?php if ($homeTopBackgroundColor) { ?> style="background-color: <?php echo $homeTopBackgroundColor; ?>;<?php if (isset($topBackgroundGradientsDark[1])) { ?>background-image: linear-gradient(18deg,<?php echo $homeTopBackgroundColor; ?>,<?php echo $topBackgroundGradientsDark[2] ?>);<?php } ?>"<?php } ?>>
		<?php if ($homeTopBackgroundImage || $homeTopBackgroundVideo) { ?>
		<div class="background-image loading-image<?php if ($homeTopBackgroundVideo) { ?> no-image<?php } ?>"<?php if ($homeTopBackgroundImage) { ?> data-src="<?php echo $homeTopBackgroundImage; ?>" data-opacity="<?php echo $backgroundOpacity; ?>" style="<?php if ($noscript) { ?>background-image:url('<?php echo $homeTopBackgroundImage; ?>'); <?php } ?>opacity: <?php echo $backgroundOpacity; ?>"<?php } ?>>
			<?php if ($homeTopBackgroundVideo) { ?>
			<video autoplay="" loop="" muted=""<?php if ($homeTopBackgroundVideoOpacity) { ?> style="opacity: <?php echo $homeTopBackgroundVideoOpacity; ?>;"<?php } ?>>
				<?php if (is_array($homeTopBackgroundVideo)) { ?>
				<?php foreach($homeTopBackgroundVideo as $i => $v) { ?>
				<source src="<?php echo $v; ?>" type="<?php echo onrGetMimeType($v); ?>">
				<?php } ?>
				<?php } else { ?>
				<source src="<?php echo $homeTopBackgroundVideo; ?>" type="<?php echo onrGetMimeType($homeTopBackgroundVideo); ?>">
				<?php } ?>
			</video>
			<?php } ?>
		</div>
		<?php } else { ?>
		<div class="background-image loading-image"></div>
		<?php } ?>
		<div class="inner">
		<?php if ($homeTopTitle || $homeTopDescription || $homeTopButtons) { ?>
			<div class="home-top-info<?php if ($homeTopRightImage) { ?> with-on-right-image<?php } ?>">
				<div class="home-top-cell">
					<?php if ($homeTopTitle) { ?><h1><?php echo $homeTopTitle; ?></h1><?php } ?>
					<?php if ($homeTopDescription) { ?><h2><?php echo $homeTopDescription; ?></h2><?php } ?>
					<?php echo $topButtons; ?>
				</div>
				<?php if ($homeTopRightImage) { ?>
				<div class="home-top-cell on-right-image">
					<img <?php if ($noscript) { ?>src="<?php echo $homeTopRightImage; ?>"<?php } else { ?>src="<?php echo $emptyImg; ?>" data-src="<?php echo $homeTopRightImage; ?>"<?php } ?> alt="<?php echo $homeTopTitle || $homeTopDescription; ?>" width="<?php echo $homeTopRightImageWidth; ?>" height="<?php echo $homeTopRightImageHeight; ?>" class="loading-image"<?php if ($homeTopRightImageOpacity) { ?> style="opacity: <?php echo $homeTopRightImageOpacity; ?>;"<?php } ?>>
				</div>
				<?php } ?>
			</div>
		<?php } ?>
		
			<button id="toForm" class="to-content back-top box-shadow-small" title="<?php echo onrTranslate('down'); ?>"><i class="icon-down-open-1"></i></button>
		
		</div>
	</div>
	
	<?php } else { ?>
	
	<?php if ($homeTopBackgroundColor && onrIsColorLight($homeTopBackgroundColor) && $logoDark) { $logo = $logoDark; } ?>
	<div id="_header" class="line header home<?php echo $homeTopBendingClass . $homeTopDefaultImageClass . $coverContentCenterClass; ?><?php if (!$menu) { ?> nomenu<?php } ?>"<?php if ($homeTopBackgroundColor) { ?> style="background-color: <?php echo $homeTopBackgroundColor; ?>;<?php if (isset($topBackgroundGradientsDark[1])) { ?>background-image: linear-gradient(18deg,<?php echo $homeTopBackgroundColor; ?>,<?php echo $topBackgroundGradientsDark[2] ?>);<?php } ?>"<?php } ?>>
		<?php if ($homeTopBackgroundImage || $homeTopBackgroundVideo) { ?>
		<div class="background-image loading-image<?php if ($homeTopBackgroundVideo) { ?> no-image<?php } ?>"<?php if ($homeTopBackgroundImage) { ?> data-src="<?php echo $homeTopBackgroundImage; ?>" data-opacity="<?php echo $backgroundOpacity; ?>" style="<?php if ($noscript) { ?>background-image:url('<?php echo $homeTopBackgroundImage; ?>'); <?php } ?>opacity: <?php echo $backgroundOpacity; ?>"<?php } ?>>
			<?php if ($homeTopBackgroundVideo) { ?>
			<video autoplay="" loop="" muted=""<?php if ($homeTopBackgroundVideoOpacity) { ?> style="opacity: <?php echo $homeTopBackgroundVideoOpacity; ?>;"<?php } ?>>
				<?php if (is_array($homeTopBackgroundVideo)) { ?>
				<?php foreach($homeTopBackgroundVideo as $i => $v) { ?>
				<source src="<?php echo $v; ?>" type="<?php echo onrGetMimeType($v); ?>">
				<?php } ?>
				<?php } else { ?>
				<source src="<?php echo $homeTopBackgroundVideo; ?>" type="<?php echo onrGetMimeType($homeTopBackgroundVideo); ?>">
				<?php } ?>
			</video>
			<?php } ?>
		</div>
		<?php } else { ?>
			<div class="background-image loading-image"></div>
		<?php } ?>
		<div class="inner">
			<?php if ($logo || $title || $description || $menu) { ?>
			<div id="false_panel" class="false-panel"></div>
			<div id="top_panel" class="table">
				<div class="row">
					<?php if ($logo || $title || $description) { ?>
					<div id="logo_title" class="cell logo-title">
						<div class="table">
							<div class="row">
								<?php if ($logo) { ?>
								<div class="cell logo" style="width: <?php echo $logoWidth; ?>px;">
									<a href="<?php echo $url['home']; ?>" title="<?php echo $title; ?>"><img src="<?php echo $logo; ?>" alt="<?php echo $title; ?>" width="<?php echo $logoWidth; ?>" height="<?php echo $logoHeight; ?>"></a>
								</div>
								<?php } ?>
								<?php if ($title || $description) { ?>
								<div class="cell title">
									<?php if ($title) { ?><strong><?php echo $title; ?></strong><?php } ?>
									<?php if ($description) { ?><em><?php echo $description; ?></em><?php } ?>
								</div>
						<?php } ?>
							</div>
						</div>
					</div>
					<?php } ?>
					<?php if ($menu) { ?>
					<div id="top_menu" class="cell menu underline">
						<div id="main_menu" class="nav">
							<?php echo $menu; ?>
						</div>
					</div>
					<?php } ?>
					
					<?php echo topSearchForm($onrThemeConfig); ?>
					<?php echo additionalMenu($additionalMenu, $onrThemeConfig); ?>
					<?php echo languageSelection($onrThemeConfig); ?>
					
				</div>
			</div>
			<?php if ($homeTopTitle || $homeTopDescription || $homeTopButtons) { ?>
				<div class="home-top-info<?php if ($homeTopRightImage) { ?> with-on-right-image<?php } ?>">
					<div class="home-top-cell">
					<?php if ($homeTopTitle) { ?><h1><?php echo $homeTopTitle; ?></h1><?php } ?>
					<?php if ($homeTopDescription) { ?><h2><?php echo $homeTopDescription; ?></h2><?php } ?>
					<?php echo $topButtons; ?>
					</div>
					<?php if ($homeTopRightImage) { ?>
					<div class="home-top-cell on-right-image">
						<img <?php if ($noscript) { ?>src="<?php echo $homeTopRightImage; ?>"<?php } else { ?>src="<?php echo $emptyImg; ?>" data-src="<?php echo $homeTopRightImage; ?>"<?php } ?> alt="<?php echo $homeTopTitle || $homeTopDescription; ?>" width="<?php echo $homeTopRightImageWidth; ?>" height="<?php echo $homeTopRightImageHeight; ?>" class="loading-image"<?php if ($homeTopRightImageOpacity) { ?> style="opacity: <?php echo $homeTopRightImageOpacity; ?>;"<?php } ?>>
					</div>
					<?php } ?>
				</div>
			<?php } ?>
			<?php } ?>
			
				<button id="toForm" class="to-content back-top box-shadow-small" title="<?php echo onrTranslate('down'); ?>"><i class="icon-down-open-1"></i></button>
			
		</div>
	</div>
	<?php } ?>
	<?php } ?>
	
	<?php } else { // home? ?>
	<div id="false_panel" class="false-panel show"></div>
	<div id="fixed_menu" class="line top<?php if (!$menu) { ?> nomenu<?php } ?>">
		<div class="inner">
			<div id="top_panel" class="table">
				<div class="row">
					<?php if ($logo || $title || $description) { ?>
					<div id="logo_title" class="cell logo-title">
						<div class="table">
							<div class="row">
								<?php if ($logo) { ?>
								<div class="cell logo" style="width: <?php echo $logoWidth; ?>px;">
									<a href="<?php echo $url['home']; ?>" title="<?php echo $title ?>"><img src="<?php echo $logo; ?>" alt="<?php echo $title; ?>" width="<?php echo $logoWidth; ?>" height="<?php echo $logoHeight; ?>"></a>
								</div>
								<?php } ?>
								<?php if ($title || $description) { ?>
								<div class="cell title">
									<?php if ($title) { ?><strong><?php echo $title; ?></strong><?php } ?>
									<?php if ($description) { ?><em><?php echo $description; ?></em><?php } ?>
								</div>
						<?php } ?>
							</div>
						</div>
					</div>
					<?php } ?>
					<?php if ($menu) { ?>
					<div id="top_menu" class="cell menu white">
						<div id="main_menu" class="nav">
							<?php echo $menu; ?>
						</div>
					</div>
					<?php } ?>
					
					<?php echo topSearchForm($onrThemeConfig); ?>
					<?php echo additionalMenu($additionalMenu, $onrThemeConfig); ?>
					<?php echo languageSelection($onrThemeConfig); ?>
					
				</div>
			</div>
		</div>
	</div>
	<?php } ?>
</header>
<?php } ?>