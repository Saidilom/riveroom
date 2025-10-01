<?php
// https://github.com/gumlet/php-image-resize
include('image-resize.php');
$filename = '../test.jpg';
if (isset($_GET['image']) && !empty($_GET['image']) && is_string($_GET['image'])) { $filename = $_GET['image']; }
if (!empty($filename)) {
	if (!file_exists($filename)) { die(); }
	$image = new \Gumlet\ImageResize($filename);
	$image->resizeToShortSide(300);
	$image->output();
}		
die();
?>