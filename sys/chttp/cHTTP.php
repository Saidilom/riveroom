<?
/************************************************************	
	GET and POSTS REQUESTS TO HTTP SERVER
	CREATED BY: Tiago Serafim
	DATE      : 04/05/2003
	EMAIL     : TIAGO at HEX dot COM dot BR
************************************************************/
/*
	Date		Update


*/
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
mb_http_input('UTF-8');
mb_language('uni');
mb_regex_encoding('UTF-8');

	class cHTTP {
		
		var $referer;
		var $postStr;
		
		var $retStr;
		var $theData;

		var $theCookies;



		function clsHTTP(){
		

		
		}
		

		function setReferer($sRef){
			$this->referer = $sRef;
		}

		
		
	

		function addField($sName, $sValue){
			if (!empty($sValue)) {
			$this->postStr .= $sName . "=" . $this->HTMLEncode($sValue) . "&";
			} else {
			$this->postStr .= $sName. "&";	
			}
			
		}
		function clearFields(){
			$this->postStr = "";
		}
		


		function checkCookies(){
			$cookies = explode("Set-Cookie:", $this->theData );
			$i = 0;
			if ( count($cookies)-1 > 0 ) {
				//while(list($foo, $theCookie) = each($cookies)) {
				foreach ($cookies as $theCookie) {
					if (! ($i == 0) ) {
						@list($theCookie, $foo) = explode(";", $theCookie);
						list($cookieName, $cookieValue) = explode("=", $theCookie);
						@list($cookieValue, $foo) = explode("\r\n", $cookieValue); 
						$this->setCookies(trim($cookieName), trim($cookieValue));
					}
					$i++;
				}
			}

		}

		function setCookies($sName, $sValue){

			$total = count(explode($sName, $this->theCookies));

			if ( $total > 1 ) {
				list($foo, $cValue)  = explode($sName, $this->theCookies);
				list($cValue, $foo)  = explode(";", $cValue);
				
				$this->theCookies = str_replace($sName . $cValue . ";", "", $this->theCookies);
			}
			$this->theCookies .= $sName . "=" . $this->HTMLEncode($sValue) . ";"; 
		}

		function getCookies($sName){
			list($foo, $cValue)  = explode($sName, $this->theCookies);
			list($cValue, $foo)  = explode(";", $cValue);
				return substr($cValue, 1);
		}
		
		function clearCookies(){
			$this->theCookies = "";
		}


		function getContent(){
			list($header, $foo)  = explode("\r\n\r\n", $this->theData);
			list($foo, $content) = explode($header, $this->theData);
				return substr($content, 4);
		}

		function getHeaders(){
			list($header, $foo)  = explode("\r\n\r\n", $this->theData);
			list($foo, $content) = explode($header, $this->theData);
				return $header;
		}

		function getHeader($sName){
			list($foo, $part1) = explode($sName . ":", $this->theData);
			list($sVal, $foo)  = explode("\r\n", $part1);
				return trim($sVal);
		}


		function postPage($sURL){
			
			$sInfo = $this->parseRequest($sURL);
				$request = $sInfo['request'];
				$host    = $sInfo['host'];
				$port    = $sInfo['port'];

			//$this->postStr = substr($this->postStr, 0, -1); //retira a ultima &
			//if (!empty($this->postStr) && $this->postStr {strlen($this->postStr) - 1} == '&') { $this->postStr = substr($this->postStr , 0, -1); }
			if (is_string($this->postStr)) {
				if (!empty($this->postStr) && $this->postStr[mb_strlen($this->postStr, 'UTF-8') - 1] == '&') { $this->postStr = mb_substr($this->postStr, 0, -1, 'UTF-8'); }
			}
			
			
			$contentlength = mb_strlen($this->postStr, 'UTF-8'); // !NOt

			/*ONRIV*/
			ob_start('ob_gzhandler');
			ob_implicit_flush(0); 
			echo $this->postStr;
			$contentlength = ob_get_length(); 
			ob_end_clean();
			/*ONRIV*/
			
			$httpHeader  = "POST $request HTTP/1.0\r\n";
			$httpHeader .= "Host: $host\r\n";
			$httpHeader .= "Connection: Close\r\n";
			$httpHeader .= "User-Agent: ".$_SERVER['HTTP_USER_AGENT']."\r\n";
			//$httpHeader .= "Content-type: application/x-www-form-urlencoded\r\n";
			$httpHeader .= "Content-Type: application/x-www-form-urlencoded; charset=utf-8\r\n";
			//$httpHeader .= "Content-length: " . strlen($this->postStr) . "\r\n";
			$httpHeader .= "Content-length: " . $contentlength . "\r\n";
			$httpHeader .= "Referer: " . $this->referer . "\r\n";

				$httpHeader .= "Cookie: " . $this->theCookies . "\r\n";

			$httpHeader .= "\r\n";
			$httpHeader .= $this->postStr;
			$httpHeader .= "\r\n\r\n";
				
			$this->theData = $this->downloadData($host, $port, $httpHeader); // envia os dados para o servidor
			
			$this->checkCookies();

		}

		function getPage($sURL, $params=array()){
			
			$userAgent = 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.130 Safari/537.36 OPR/66.0.3515.72 (Edition Yx)';
			if (isset($_SERVER['HTTP_USER_AGENT'])) { $userAgent = $_SERVER['HTTP_USER_AGENT']; }
			if (isset($params['User-Agent']) && !empty($params['User-Agent']) && !is_array($params['User-Agent'])) { $userAgent = $params['User-Agent']; }
			
			$sInfo = $this->parseRequest($sURL);
				$request = $sInfo['request'];
				$host    = $sInfo['host'];
				$port    = $sInfo['port'];

			$httpHeader  = "GET $request HTTP/1.0\r\n";
			$httpHeader .= "Host: $host\r\n";
			$httpHeader .= "Connection: Close\r\n";
			$httpHeader .= "User-Agent: ".$userAgent."\r\n";
			$httpHeader .= "Referer: " . $this->referer . "\r\n";
			
				//$httpHeader .= "Cookie: " . substr($this->theCookies, 0, -1) . "\r\n";
				$httpHeader .= "Cookie: " . mb_substr($this->theCookies, 0, -1, 'UTF-8') . "\r\n";

			$httpHeader .= "\r\n\r\n";
			
			$this->theData = $this->downloadData($host, $port, $httpHeader); // envia os dados para o servidor

		}
		

		
		function parseRequest($sURL){

			list($protocol, $sURL) = explode('://', $sURL); // separa o resto
			list($host, $foo)      = explode('/',   $sURL); // pega o host
			list($foo, $request)   = explode($host, $sURL); // pega o request
			@list($host, $port)     = explode(':',   $host); // pega a porta
				
				//if ( strlen($request) == 0 ) $request = "/";
				//if ( strlen($port) == 0 )    $port = "80";
				
				if ( mb_strlen($request, 'UTF-8') == 0 ) $request = "/";
				if ( mb_strlen($port, 'UTF-8') == 0 )    $port = "80";
			
			$sInfo = Array();
			$sInfo["host"]     = $host;
			$sInfo["port"]     = $port;
			$sInfo["protocol"] = $protocol;
			$sInfo["request"]  = $request;

				return $sInfo;

		}

                /* changed 06/30/2003 */
		function HTMLEncode($sHTML){
			$sHTML = urlencode($sHTML);
			//$sHTML = rawurlencode($sHTML);
				return $sHTML;
		}

		function downloadData($host, $port, $httpHeader){
			$fp = fsockopen($host, $port);
			$retStr = "";
			if ( $fp ) {
				fwrite($fp, $httpHeader);
					while(! feof($fp)) {
						$retStr .= fread($fp, 1024);
				    }
				fclose($fp);
			}
			return $retStr;
		}




	} // class

