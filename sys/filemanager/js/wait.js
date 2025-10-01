function onrWait(time, log) {
	var onrStartTime = new Date().getTime();
	var onrLoadingTimer = null;
	if (!parseFloat(time)) { time = 0.6; }
	var widthSvg = 90;
	var heightSvg = 90;
	var marginTopSvg = heightSvg / 2;
	var marginLeftSvg = widthSvg / 2;

	var htmlWait = "";
	htmlWait += '<div id="onrWaitBack" style="position:fixed;top:0;left:0;width:100%;height:100%;background:#fff;opacity:0.6;z-index:1"></div>';
	htmlWait += '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin: auto; background: transparent; display: block; shape-rendering: auto;position:relative;z-index:9" width="' + widthSvg + 'px" height="' + heightSvg + 'px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"><circle cx="50" cy="50" r="32" stroke-width="8" stroke="#77809c" stroke-dasharray="50.26548245743669 50.26548245743669" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;360 50 50"></animateTransform></circle><circle cx="50" cy="50" r="23" stroke-width="8" stroke="#949cb3" stroke-dasharray="36.12831551628262 36.12831551628262" stroke-dashoffset="36.12831551628262" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;-360 50 50"></animateTransform></circle></svg>';


	var loadTime = 0;
	var loading = false;
	var body = false;

	var div = document.createElement("div");
	div.style.display = "block";
	div.style.opacity = "0";
	div.style.visibility = "visible";
	div.style.position = "static";
	div.setAttribute("id", "onrWaitLoading");
	div.setAttribute("style", "position:fixed;width:" + widthSvg + "px;height:" + heightSvg + "px;top:50%;left:50%;margin:0;margin-top:-" + marginTopSvg + "px;margin-left:-" + marginLeftSvg + "px;z-index:99999;opacity:0;transition:opacity 0.18s ease-in-out;");
	div.innerHTML = htmlWait;
	
	onrLoadingTimer = setInterval(function(){ 
	
		loadTime = (new Date().getTime() - onrStartTime) / 1000; 
		
		if (!body) { body = document.getElementsByTagName("body")[0]; }
		
		if (loadTime > time) { 
			if (body) {
				if (!loading) { 
					body.appendChild(div); 
					loading = document.getElementById("onrWaitLoading");
					if (!loading.style.opacity || loading.style.opacity && parseInt(loading.style.opacity) != 1) { 
						loading.style.opacity = 1; 
					}
				}				
			}
		}
		if (loadTime > 30) { 
			clearInterval(onrLoadingTimer); 
			if (loading) { loading.parentNode.removeChild(loading); }
			return false; 
		}
		
	}, 30);
	
	
	var loadComplete = function() {
		var onrLoadTime = new Date().getTime() - onrStartTime;
		onrLoadTime = onrLoadTime / 1000;
		var onrWaitLoading = document.getElementById("onrWaitLoading");
		clearInterval(onrLoadingTimer);
		if (onrWaitLoading) {
			setTimeout(function() {
				onrWaitLoading.style.opacity = 0;	
				setTimeout(function() { onrWaitLoading.parentNode.removeChild(onrWaitLoading); }, 180);
			}, 300);
		}
		if (log) { console.log("loading time: " + onrLoadTime + " sec."); }
	};
	
	window.addEventListener("load", loadComplete, false);
	/*
	if (window.addEventListener) {
		window.addEventListener("load", loadComplete, false);
	} else {	
		window.attachEvent("load", loadComplete);
	}
	*/
	return false;
}

onrWait(0.9, true);