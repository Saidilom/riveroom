<?php
if (!isset($config)){
  $config = include 'config/config.php';
}

include 'include/utils.php';

if ($_SESSION['RF']["verify"] != "RESPONSIVEfilemanager")
{
	$err = trans('forbiden').AddErrorLocation();
	response($err, 403)->send();
	exit;
}

include 'include/mime_type_lib.php';


$ftp=ftp_con($config);
if($ftp){
	$source_base = $config['ftp_base_folder'].$config['upload_dir'];
	$thumb_base = $config['ftp_base_folder'].$config['ftp_thumbs_dir'];
}else{
	$source_base = $config['current_path'];
	$thumb_base = $config['thumbs_base_path'];
}
if(isset($_POST["fldr"])){
	$_POST['fldr'] = str_replace('undefined','',$_POST['fldr']);
	$storeFolder = $source_base.$_POST["fldr"];
	$storeFolderThumb = $thumb_base.$_POST["fldr"];
}else{
	die();
}

$fldr = strip_tags($_POST['fldr']);
$fldr = trim($fldr, ONR_DIRECTORY_SEPARATOR);	 
$fldr = rawurldecode($fldr . ONR_DIRECTORY_SEPARATOR);

if (strpos($fldr,'..' . ONR_DIRECTORY_SEPARATOR) !== FALSE
	|| strpos($fldr,'.' . ONR_DIRECTORY_SEPARATOR) !== FALSE
	|| strpos($fldr,'..\\') !== FALSE
	|| strpos($fldr,'.\\') !== FALSE )
{
	$err = trans('wrong path'.AddErrorLocation());
	response($err)->send();
	exit;
}

$path = $storeFolder;
$cycle = TRUE;
$max_cycles = 50;
$i = 0;
//GET config
while ($cycle && $i < $max_cycles)
{
	$i++;
	if ($path == $config['current_path']) $cycle = FALSE;
	if (file_exists($path."config.php"))
	{
		$configTemp = include $path.'config.php';
		$config = array_merge($config, $configTemp);
		//TODO switch to array
		$cycle = FALSE;
	}
	$path = fix_dirname($path).ONR_DIRECTORY_SEPARATOR;
}


$messages = null;
if(trans("Upload_error_messages")!=="Upload_error_messages"){
	$messages = trans("Upload_error_messages");
}

if(isset($_POST['url'])){
	$temp = tempnam('/tmp','RF');
	$ch = curl_init($_POST['url']);
	$fp = fopen($temp, 'wb');
	curl_setopt($ch, CURLOPT_FILE, $fp);
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_exec($ch);
	curl_close($ch);
	fclose($fp);

	$_FILES['files'] = array(
		'name' => array(basename($_POST['url'])),
		'tmp_name' => array($temp),
		'size' => array(filesize($temp)),
		'type' => null
	);
}
// onriv
$orTypeArr = explode('.', $_FILES['files']['name'][0]);
$orType = strtolower(array_pop($orTypeArr));
//---
$info = false;
$mime_type = false;
if (!empty($_FILES) && isset($_FILES['files']) && is_array($_FILES['files'])) {
	if (isset($_FILES['files']['name']) && is_array($_FILES['files']['name']) && isset($_FILES['files']['name'][0])) { $info = pathinfo($_FILES['files']['name'][0]); }
	if (isset($_FILES['files']['type']) && is_array($_FILES['files']['type']) && isset($_FILES['files']['type'][0])) { $mime_type = $_FILES['files']['type'][0]; }
}
if (!$info) { die(); }
if (function_exists('mime_content_type')){
	$mime_type = mime_content_type($_FILES['files']['tmp_name'][0]);
}elseif(function_exists('finfo_open')){
	$finfo = finfo_open(FILEINFO_MIME_TYPE);
	$mime_type = finfo_file($finfo, $_FILES['files']['tmp_name'][0]);
}else{
	include 'include/mime_type_lib.php';
	$mime_type = get_file_mime_type($_FILES['files']['tmp_name'][0]);
}
$extension = get_extension_from_mime($mime_type);
if ($orType == 'svg') {$extension = 'svg';}// onriv 

if($extension=='so' || $extension=='' || $mime_type == "text/troff"){
	$extension = $info['extension'];
}

//$_FILES = or_files_name($_FILES, $config);

$_FILES['files']['name'][0] = fix_filename($info['filename'].".".$extension, $config);
// LowerCase
if ($config['lower_case'])
{
	$_FILES['files']['name'][0] = fix_strtolower($_FILES['files']['name'][0]);
}

require('UploadHandler.php');

if (!checkresultingsize($_FILES['files']['size'][0])) {
	$upload_handler->response['files'][0]->error = sprintf(trans('max_size_reached'),$MaxSizeTotal).AddErrorLocation();
	echo json_encode($upload_handler->response);
	exit();
}

$uploadConfig = array(
	'config' => $config,
	'storeFolder' => $storeFolder,
	'storeFolderThumb' => $storeFolderThumb,
	'ftp' => $ftp,
	'upload_dir'=> dirname($_SERVER['SCRIPT_FILENAME']).ONR_DIRECTORY_SEPARATOR.$storeFolder,
	'upload_url' => $config['base_url'].$config['upload_dir'].$_POST['fldr'],
    'mkdir_mode' => $config['folderPermission'],
    'accept_file_types' => '/\.('.implode('|',$config['ext']).')$/i',
    'max_file_size' => $config['MaxSizeUpload']*1024*1024,
    'correct_image_extensions' => true,
    'print_response' => false,
	'jpeg_quality' => $config['jpeg_quality']
);

if($ftp){
	if (!is_dir($config['ftp_temp_folder'])) {
		mkdir($config['ftp_temp_folder'], $config['folderPermission'], true);
	}
	if (!is_dir($config['ftp_temp_folder']."thumbs")) {
		mkdir($config['ftp_temp_folder']."thumbs", $config['folderPermission'], true);
	}
	$uploadConfig['upload_dir'] = $config['ftp_temp_folder'];
}

$upload_handler = new UploadHandler($uploadConfig, true, $messages);