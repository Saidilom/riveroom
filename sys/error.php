<?php

define('ERR_PHP_EOL', chr(13).chr(10));

function ag_error_log($data=array(), $file='') {
	if (empty($file) || !empty($file) && !is_string($file)) { $file = 'error_log.txt'; }
	if (is_array($data) || is_object($data)) { 
		$data = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); 
	} else {
		if (empty($data)) { $data = 'EMPTY';}
	}
	$content = '';
	if (file_exists($file)) {
		$content = ERR_PHP_EOL . '---------------------------------------------' . ERR_PHP_EOL . $data . ERR_PHP_EOL . ' - ' . date('d.m.Y H:i:s');
		$create = fopen($file, "a+");
		if (is_resource($create)) {
			flock ($create, LOCK_EX);
			fputs($create, $content);
			flock ($create,LOCK_UN);
			fclose ($create);
		}
	} else {
		$content = $data . ERR_PHP_EOL . ' - ' . date('d.m.Y H:i:s');
		$create = fopen($file, "w");
		if (is_resource($create)) {
			fwrite($create, $content);
			fclose ($create);
		}
	}
	if (file_exists($file)) { chmod($file, 0644); return true; }
	return false;
}

function onrErrorHandler($error_level, $error_message, $error_file, $error_line) {
$error = "lvl: " . $error_level . " | msg:" . $error_message . " | file:" . $error_file . " | ln:" . $error_line;
switch ($error_level) {
    case E_ERROR:
    case E_CORE_ERROR:
    case E_COMPILE_ERROR:
    case E_PARSE:
        onrErrorLog($error, "fatal");
        break;
    case E_USER_ERROR:
    case E_RECOVERABLE_ERROR:
        onrErrorLog($error, "error");
        break;
    case E_WARNING:
    case E_CORE_WARNING:
    case E_COMPILE_WARNING:
    case E_USER_WARNING:
        onrErrorLog($error, "warning");
        break;
    case E_NOTICE:
    case E_USER_NOTICE:
        onrErrorLog($error, "info");
        break;
    case E_STRICT:
        onrErrorLog($error, "debug");
        break;
    default:
        onrErrorLog($error, "warning");
}
}

function onrShutdownHandler() //will be called when php script ends.
{
$lasterror = error_get_last();
switch ($lasterror['type'])
{
    case E_ERROR:
    case E_CORE_ERROR:
    case E_COMPILE_ERROR:
    case E_USER_ERROR:
    case E_RECOVERABLE_ERROR:
    case E_CORE_WARNING:
    case E_COMPILE_WARNING:
    case E_PARSE:
        $error = "[SHUTDOWN] lvl:" . $lasterror['type'] . " | msg:" . $lasterror['message'] . " | file:" . $lasterror['file'] . " | ln:" . $lasterror['line'];
        onrErrorLog($error, "fatal");
}
}

function onrErrorLog($error, $errlvl) {
	ag_error_log($error);
	return false;
}

set_error_handler("onrErrorHandler");
register_shutdown_function("onrShutdownHandler");

set_exception_handler(function($exception) {
	 $errors = array(
        E_ERROR => 'Error',
        E_WARNING => 'Warning',
        E_NOTICE => 'Notice'
    );

	if (isset($errors[$exception->getCode()]) && $errors[$exception->getCode()]) { echo '<strong>' . $errors[$exception->getCode()] . ':</strong> '; } else {
		echo '<strong>Error:</strong> ';
	}
    echo ''.$exception->getMessage(), ' ' . PHP_EOL;
    echo $exception->getFile(), ': <strong>', $exception->getLine(), '</strong>' . PHP_EOL;
    //echo $exception->getTraceAsString(), "<br/>\n";
});
?>