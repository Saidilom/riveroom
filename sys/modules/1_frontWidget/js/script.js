'use strict';



var _wf_config = {};
_wf_config.url = false;
_wf_config.time = 0;
_wf_config.run = 0;


function onrFrontWidget(e, prm, data) {
	if (_wf_config.run > 0) { _wf_config.run = 1; return false; }
	_wf_config.run = _wf_config.run + 1;
	if (!e || e && typeof e !== "object") { return false; }
	if (!prm || prm && typeof prm !== "object") { prm = {}; }
	var params = {};
	if (prm.params && typeof prm.params === "object") { params = prm.params; }
	/*console.log({prm:params, data:data, e:e});*/
	var screen = false;
	var name = false;
	if (data && typeof data === "object") {
		if (data.catalog && typeof data.catalog === "object") {
			if (data.catalog.name &&  typeof data.catalog.name === "string") {
				name = data.catalog.name;
			}
		}
	}
	if (params.time && typeof params.time === "object" && params.time.unix) {
		_wf_config.time = parseInt(params.time.unix);
		if (isNaN(_wf_config.time)) { _wf_config.time = 0; }
	}
	var modules = "modules";
	if (params.catalogs && typeof params.catalogs === "object" && params.catalogs.modules && typeof params.catalogs.modules === "string") {
		 modules = params.catalogs.modules;
	}
	if (name && params[modules] && typeof params[modules] === "object" && params[modules][name] && typeof params[modules][name] === "object") {
		if (params[modules][name].screen && typeof params[modules][name].screen === "string") {
			screen = params[modules][name].screen;
		}
	}
	var url = '';
	var home = '';
	var path = '';
	if (params.url && typeof params.url === "object") {
		if (params.url.home && typeof params.url.home === "string") {
			home = params.url.home;
		}
		if (params.url.path && typeof params.url.path === "string") {
			path = params.url.path;
		}
		if (params.config && typeof params.config === "object" && params.config.admin && typeof params.config.admin === "string") {
			path = "/" + params.config.admin;
		}
	}
	if (home && path) {
		url = onrStrReplace(path, "", home);
	}
	_wf_config.url = url;
	wf_inner($(e).find(".widget-content").eq(0), screen, url);
	return false;
}



function wf_inner(e, screen, url) {
	if (!e || !$(e).length) { return false; }
	if (typeof screen !== "string") { screen = false; }
	if (typeof url !== "string") { url = false; }
	var updBtn = "";
	var noscreen = false;
	if (screen) {
		var className = "";
		var divClassName = "";
		if (screen.indexOf("noscreen.svg") > 0) {
			className = " " + 'class="noscreen"';
			divClassName = " " + "noscreen";
			noscreen = true;
		}
		var update = false;
		if (noscreen) { update = true; }
		if (!noscreen && _wf_config.time && screen) {
			var a = screen.split("?");
			var time = 0;
			if (a[1]) {
				time = parseInt(a[1]);
				if (isNaN(time)) { time = 0; }
			}
			if (time) {
				time = time + 86400; /* 1 day update */
				if (_wf_config.time > time) { update = true; }
				/* console.log({now:new Date(_wf_config.time * 1000), upd:new Date(time * 1000)}); */
			}
		}
		/*update = true; /*!!!*/
		if (update) {
			updBtn = '<button class="onr-btn" onclick="wf_update_screen(this, event)" title="' + onrLng("Refresh") + '"><i class="icon-spin3"></i><span>' + onrLng("Refresh") + '</span></button>';
		}
		var img = '<div class="fw-screen' + divClassName + '"><img src="' + screen + '" alt="screen"' + className + '>' + updBtn + '</div>';
		if (url) {
			img = '<div class="fw-screen' + divClassName + '"><a href="' + url + '" target="_blank" rel="noopener" title="' + onrLng("Home page") + '"><img src="' + screen + '" alt="screen"' + className + '></a>' + updBtn + '</div>';
		}
		$(e).html(img);
		
	} else {
		if (url) {
			if (update) {
				updBtn = '<button class="onr-button onr-gray" onclick="wf_update_screen(this, event)"><i class="icon-spin3"></i><span>' + onrLng("Refresh") + '</span></button>';
			}
			var lnk = '<div class="fw-link">' + updBtn + '<a href="' + url + '" target="_blank" rel="noopener" title="' + onrLng("Home page") + '" class="onr-button onr-blue"><i class="icon-eye-6"></i><span>' + onrLng("Home page") + '</span></a><div class="onr-clear"></div></div>';
			$(e).find(".widget-content").eq(0).html(lnk);
			if (window["onrHoverLight"] && typeof window["onrHoverLight"] === "function") {
				 onrHoverLight(".onr-button", ".fw-link");
			}
		}
	}
	return false;
}



function wf_update_screen(e, event) {
	if ($(e).attr("disabled")) { return false; }
	$(e).attr("disabled", "disabled");
	getData("?fw_update=1", {}, function(d, p) { 
		if (d && typeof d === "object") {
			if (d.screen) {
				/*console.log(d.screen);*/
				var cont = $(e).parents(".widget-content").eq(0);
				wf_inner(cont, d.screen, _wf_config.url);
			}
		}
		setTimeout(function() { $(e).removeAttr("disabled"); }, 300);
	}, {});
	setTimeout(function() { $(e).removeAttr("disabled"); }, 15000);
	return false;
}