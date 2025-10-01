<?php // author: Шаклеин Максим (Shaklein Maksim) (c) dec 2022
if (!isset($onrIndex)) { die(); }
if (!isset($footerContent)) { $footerContent = ''; }
if (empty($footerContent)) {
	$footerTitle = onrTranslate('Untitled');
	$footerDescr = '';
	if (isset($title) && !empty($title)) {
		$footerTitle = $title;
	}
	if (isset($description) && !empty($description)) {
		$footerDescr = ' &bull; ' . $description;
	}
	$footerContent = '<p>&copy; ' . date('Y') . ' <a href="./">' . $footerTitle . '</a>' . $footerDescr . '</p>';
}
?>
<footer>
	<div class="line footer<?php if ($footerClass) {?> <?php echo $footerClass; ?><?php } ?>">
		<div class="inner">
			<?php echo $footerContent; ?>
		</div>
	</div>
</footer>