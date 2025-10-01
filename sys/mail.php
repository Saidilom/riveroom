<?php // Shaklein Maksim | onriv.com | 01.06.2020 (c)

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once 'mail/Exception.php';
require_once 'mail/PHPMailer.php';
require_once 'mail/SMTP.php';

function onrAttachmentExt($file='') {
	$file = (string)$file;
	if (!empty($file) && !is_array($file)) { $file = preg_replace('/\s/', '', $file); }
	$file = mb_strtolower($file, 'UTF-8');
	$ta = explode('.', $file);
	$type = array_pop($ta);
	return $type;
}// onrExt

function smtpMailer($to='', $subject='', $message='', $attachment='', $settings=array(), $params=array()) {
	if (empty($settings) || !is_array($settings)) { return false; }
	$res = false;
	$reply = false;
    if (isset($params['reply']) && !empty($params['reply']) && is_string($params['reply'])) { $reply = $params['reply']; }
	$smtp_from = $_SERVER['HTTP_HOST'];
	$smtp_from = str_replace('www.', '', $smtp_from);	
	if (isset($settings['smtp_from']) && !empty($settings['smtp_from'])) { $smtp_from = $settings['smtp_from']; }

	if (isset($settings['smtp_host']) && isset($settings['smtp_port']) && isset($settings['smtp_username']) && isset($settings['smtp_password'])
		&& !empty($settings['smtp_host']) && !empty($settings['smtp_port']) && !empty($settings['smtp_username']) && !empty($settings['smtp_password'])) {
		
		$mail = new PHPMailer;
		$mail->CharSet = 'UTF-8';

		// Настройки SMTP
		$mail->isSMTP();
		$mail->SMTPAuth = true;
		$mail->SMTPDebug = 0;

		$mail->Host = "ssl://".$settings['smtp_host'];
		$mail->Port = $settings['smtp_port'];
		$mail->Username = $settings['smtp_username'];
		$mail->Password = $settings['smtp_password'];

		// От кого
		$mail->setFrom($settings['smtp_username'], $smtp_from);        

		// Кому
		$mail->addAddress($to, '');
		// Кому ответить
        if (!empty($reply)) { $mail->addReplyTo($reply, ''); }
		// Тема письма
		$mail->Subject = $subject;

		// Тело письма
		$body = $message;
		$mail->msgHTML($body);

		// Вложение
		if (!empty($attachment)) {
			if (!is_array($attachment)) { $attachment = array($attachment); }

			foreach ($attachment as $i => $file) {
				if (file_exists($file)) {
					$file_name_a = explode('/', $file);
					$file_name = array_pop($file_name_a);
					$file_ext = onrAttachmentExt($file);
					
					if (isset($params['attachment_name']) && !empty($params['attachment_name'])) {
						if (is_string($params['attachment_name'])) {
							$file_name = $params['attachment_name'];
							if (count($attachment) > 0) { $file_name = $i . '-' . $file_name; }
						}
						if (is_array($params['attachment_name']) && isset($params['attachment_name'][$i]) && !empty($params['attachment_name'][$i]) && is_string($params['attachment_name'][$i])) {
							$file_name = $params['attachment_name'][$i];
						}
						if ($file_ext) { $file_name = $file_name . '.' . $file_ext; }
					}
					$mail->addAttachment($file, $file_name);
				}
			}
		}
		
		$mail->send();
		//ag_log($mail);
		$res = true;
	}
	return $res;
}//smtpMailer



function onrMailer($to='', $from='', $name_from='', $teme='', $text='', $attachment='', $settings=array(), $params=array()) {
	$lang = 'ru';
	//$br = PHP_EOL;
	$br = chr(13).chr(10);
	//$br = "\r\n";
	if (function_exists('onrLanguageCode')) { $lang = onrLanguageCode($params); }
	$message = '';
	$addr = $_SERVER['HTTP_HOST'];
	$addr = str_replace('www.', '', $addr);
	$reply = false;
    if (isset($params['reply']) && !empty($params['reply']) && is_string($params['reply'])) { $reply = $params['reply']; }
	$defaultAddr = 'noreply';
	if (isset($params['noreply']) && !empty($params['noreply']) && is_string($params['noreply'])) { $defaultAddr = $params['noreply']; }
	
	if (empty($from)) { $from = $defaultAddr . '@' . $addr; }
	if (empty($teme)) { $teme = $addr; } else { $teme = html_entity_decode($teme, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
	if (isset($settings['smtp_from']) && !empty($settings['smtp_from'])) { $name_from = $settings['smtp_from']; }
	if (empty($name_from)) { $name_from = $addr; }

	$signature = '';
	if (isset($settings['signature']) && !empty($settings['signature'])) { $signature = $settings['signature']; }
	if (is_array($signature)) { 
		if (isset($settings['signature'][$lang])) { $signature = $settings['signature'][$lang]; } else { $signature = ''; }
	}
	if (!empty($signature) && !is_array($signature)) { 
		$signature = html_entity_decode($signature, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$signature = '<div style="clear:both;padding:0;margin:0;">'.$signature.'</div>'; 
	}


	if (!empty($to) && !empty($text)) {

		$text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$text = $text.$signature;	
			
		$headers = "MIME-Version: 1.0" . $br;
		$headers .= "From: ".$name_from." <".$from.">" . $br; // from	
        if (!empty($reply)) { $headers .= 'Reply-To: ' . $reply . $br; } // reply
        
		if (!empty($attachment)) {

			if (!is_array($attachment)) { $attachment = array($attachment); }

			$boundary = md5(uniqid(time()));
			$headers .= "Content-Type: multipart/mixed; boundary=\"".$boundary."\"".$br;

			$t = base64_encode($text);
			$body = "--".$boundary."".$br; 
			$body .= "Content-type: text/html; charset=utf-8".$br;	
			$body .= "Content-Transfer-Encoding: base64".$br;   	
			$body .= $br;
			$body .= chunk_split($t).$br;  //ag_log($body); 
			
			$allowedSize = 52428800; // 10485760 - 10Mb || 52428800 - 50 Mb // 104857600 - 100 Mb
			if (isset($settings['attachment_size']) && (int)$settings['attachment_size'] > 0) { $allowedSize = (int)$settings['attachment_size']; }

			foreach ($attachment as $i => $file) {
				if (file_exists($file) && filesize($file) < $allowedSize) {
					//ag_log($file);
					$content = file_get_contents($file);
					$content = base64_encode($content);
					$content = chunk_split($content);
					$file_name_a = explode('/', $file);
					$file_name = array_pop($file_name_a);
					$file_ext = onrAttachmentExt($file);
					if (isset($params['attachment_name']) && !empty($params['attachment_name'])) {
						if (is_string($params['attachment_name'])) {
							$file_name = $params['attachment_name'];
							if (count($attachment) > 1) { $file_name = $i . '-' . $file_name; }
						} 
						if (is_array($params['attachment_name']) && isset($params['attachment_name'][$i]) && !empty($params['attachment_name'][$i]) && is_string($params['attachment_name'][$i])) {
							$file_name = $params['attachment_name'][$i];
						}
						if ($file_ext) { $file_name = $file_name . '.' . $file_ext; }
					}
					if (isset($content) && !empty($content)) {
						$body .= "--".$boundary."".$br;
						$body .= "Content-Type: application/octet-stream; name=\"".$file_name."\"".$br;
						$body .= "Content-Transfer-Encoding: base64".$br;
						$body .= "Content-Disposition: attachment; filename=\"".$file_name."\"".$br;
						$body .= $br;
						$body .= $content."".$br;
					}
				}
			}
			$body .= "--".$boundary."--".$br;
			$message = $body;

		} else {
			
			$headers .= "Content-Transfer-Encoding: 8bit".$br; 
			$headers .= "Content-type: text/html; charset=utf-8".$br;	
			$message = $text;	

		}

		$headers .= "X-Mailer: PHP/".phpversion()."".$br;

		if (is_array($to)) {
			$res = array();
			foreach ($to as $emails) {
				if (!empty($emails)) { 

					if (
					isset($settings['smtp_username'])
					&& isset($settings['smtp_on']) && $settings['smtp_on'] == 1 
					&& isset($settings['smtp_host']) 
					&& isset($settings['smtp_password']) 
					&& !empty($settings['smtp_username']) 
					&& !empty($settings['smtp_host']) 
					&& !empty($settings['smtp_password'])
					) {
						$res[] = smtpMailer($emails, $teme, $text, $attachment, $settings, $params); // first to - name to
					} else {	
						$res[] = mail($emails, $teme, $message, $headers); // send	
					}

					usleep(300); 
				} // send
			}
			foreach($res as $n => $r) {
				if (empty($r)) { return false; }
			}
			return true;
		} else { // one message

			if (
			isset($settings['smtp_username']) 
			&& isset($settings['smtp_on']) && $settings['smtp_on'] == 1
			&& isset($settings['smtp_host']) 
			&& isset($settings['smtp_password']) 
			&& !empty($settings['smtp_username']) 
			&& !empty($settings['smtp_host']) 
			&& !empty($settings['smtp_password'])
			) {
				return smtpMailer($to, $teme, $text, $attachment, $settings, $params); // first to - name to
			} else {	
				return mail($to, $teme, $message, $headers); // send	
			}

		}	
	}// to & text
	return false;
}// onrMailer
?>