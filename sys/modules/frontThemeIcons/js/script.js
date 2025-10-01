var _globIconsParams = null;
function onrIconsInput(params) { /*console.log(params);*/
	if (!params || params && typeof params !== "object") { params = {}; }
	if (!_globIconsParams && params.params) { _globIconsParams = params.params; }
	var name = "i";
	var value = "";
	var attrs = "";
	var iurl = "";
	var id = setID();
	if (params.name && isData(params.name)) { name = params.name; }
	if (params.value && isData(params.value)) { value = params.value; }
	if (params.html && isArray(params.html) && params.html.attributes && isArray(params.html.attributes)) {
		for (var n in params.html.attributes) {
			attrs += n + '="' + params.html.attributes[n] + '"';
			if (n == "data-url" && params.html.attributes[n]) { iurl = params.html.attributes[n]; }
		}
		if (attrs) { attrs = " " + attrs; }
	}
	var show = "";
	if (value && iurl) { show = '<div class="onr-field-tools"><div class="onr-remove onr-tool-btn" tabindex="-1" onclick="onrRemoveField(this,event,false,\'resetIcon\')" title="' + onrLng("Reset") + '"><i class="icon-block"></i></div><div class="onr-tool-btn icon-show" tabindex="-1" onclick="choiseNewIcon(this,event)"><iframe width="28" height="18" src="' + iurl + '/iframe.html#current=' + value + '"></iframe></div></div>'; }
	var html = "";
	html = '<label class="onr-label">';
	html += '<input id="' + id + '" type="text" name="' + name + '" data-type="text" data-name="' + name + '" value="' + value + '" data-readonly="readonly" class="onr-input onr-value onr-icons-input"' + attrs + ' onclick="onrOpenIcons(this, event)" oninput="changeIcon(this,event)">';
	html += '</label>';
	html += show;
	return html;
}


function onrOpenIcons(e, event) {
	e = $(e);
	if (!e.length) { return false; }
	var id = e.attr("id");
	if (!id) { 
		id = setID();
		e.attr("id", id);
	}
	/*console.log(_globIconsParams);*/
	var url = "";
	var sys = "";
	var mod = "";
	var val = e.val();
	var lng = "";
	if (_globIconsParams && _globIconsParams.config && typeof _globIconsParams.config === "object" && _globIconsParams.config.language && typeof _globIconsParams.config.language === "string") {
		lng = _globIconsParams.config.language;
	}
	if (!lng && $("html").attr("lang")) {
		lng = $("html").attr("lang");
	}
	if (_globIconsParams.sys && isData(_globIconsParams.sys)) { sys = _globIconsParams.sys; }
	if (_globIconsParams.config && isArray(_globIconsParams.config) && _globIconsParams.config.catalogs && isArray(_globIconsParams.config.catalogs) && _globIconsParams.config.catalogs.modules && isData(_globIconsParams.config.catalogs.modules)) {
		mod = _globIconsParams.config.catalogs.modules;
	}
	if (e.attr("data-url")) { url = e.attr("data-url"); }
	if (url) {
		var current = "";
		if (val) { current = "&current=" + val; }
		/*console.log(url);*/
		var w = browserWindowOpen(url + "#input=" + id + current + "&language=" + lng);
	}
	return false;
}


function choiseNewIcon(e, event) {
	if (!e || e && typeof e !== "object") { return false; }
	var field = $(e).parents(".onr-field").eq(0);
	var input = field.find(".onr-input");
	input.focus();
	onrOpenIcons(input, event);
	return false;
}


function changeIcon(e, event) {
	if (!e || e && typeof e !== "object") { return false; }
	e = $(e);
	if (!e.length) { return false; }
	var id = e.attr("id");
	if (!id) { 
		id = setID();
		e.attr("id", id);
	}
	insertIcon($(e).val(), "#" + id);
	return false;
}


function resetIcon(e, event) {
	if (!e || e && typeof e !== "object") { return false; }
	var field = $(e).parents(".onr-field").eq(0);
	var input = field.find(".onr-input");
	var tools = field.find(".onr-field-tools");
	tools.fadeOut(240, function(){ $(this).remove(); });
	return false;
}


function insertIcon(v, inp) {
	if (!v || !isData(v)) { return false; }
	if (!inp || !isData(inp)) { return false; }
	var i = $(inp);
	if (!i) { return false; }
	i.val(v);
	var field = i.parents(".onr-field").eq(0);
	var iframe = field.find("iframe").eq(0);
	var iurl = i.attr("data-url");
	if (!iurl || !field.length) { return false; } 
	if (!iframe.length) {
		if (field.find(".onr-field-tools").length) {
			field.find(".onr-field-tools").append('<div class="onr-tool-btn icon-show"><iframe width="18" height="18" src="' + iurl + '/iframe.html#current=' + v + '"></iframe></div>');
		} else {
			var show = "";
			show += '<div class="onr-field-tools">';
			show += '<div class="onr-remove onr-tool-btn" tabindex="-1" onclick="onrRemoveField(this,event,false,\'resetIcon\')" title="' + onrLng("Reset") + '"><i class="icon-block"></i></div>';
			show += '<div class="onr-tool-btn icon-show" tabindex="-1" onclick="choiseNewIcon(this,event)"><iframe width="18" height="18" src="' + iurl + '/iframe.html#current=' + v + '"></iframe></div>';
			show += '</div>';
			field.append(show);
		}
	} else {
		iframe.attr("src", iurl + '/iframe.html#current=' + v);
	}
	return false;
}

function browserWindowOpen(url, params) {
	if (!url || url && typeof url !== "string") { return false; }
	if (!params || params && typeof params !== "object") { params = {}; }
	var main_window_width = screen.width;
	var main_window_height = screen.height;
	var window_title = url;
	if (document.getElementsByTagName("title")[0] && document.getElementsByTagName("title")[0].textContent) {
		window_title = document.getElementsByTagName("title")[0].textContent;
	}
	if (params.title && typeof params.title === "string") { window_title = params.title; }
	var new_window_width = 540; 
	var new_window_height = 450;
	new_window_width = getWinSize().w * 60 / 100;
	new_window_height = getWinSize().h * 80 / 100;
	if (params.relative) {
		new_window_width = main_window_width / 2; 
		new_window_height = main_window_height / 1.5; 
	}
	if (params.width && parseInt(params.width) > 100) { new_window_width = parseInt(params.width); }
	if (params.height && parseInt(params.height) > 100) { new_window_height = parseInt(params.height); }
	var new_window_left = (main_window_width - new_window_width) / 2; 
	var new_window_top = (main_window_height - new_window_height) / 2; 
	var toolbar = 0;
	var location = 0;
	var directories = 0;
	var status = 0;
	var menubar = 0;
	var scrollbars = 1; 
	var resizable = 1;
	if (params.toolbar) { toolbar = params.toolbar; if (toolbar === true) { toolbar = "yes"; } }
	if (params.location) { location = params.location; if (location === true) { location = "yes"; } }
	if (params.directories) { directories = params.directories; if (directories === true) { directories = "yes"; } }
	if (params.status) { status = params.status; if (status === true) { status = "yes"; } }
	if (params.menubar) { menubar = params.menubar; if (menubar === true) { menubar = "yes"; } }
	if (params.scrollbars) { scrollbars = params.scrollbars; if (scrollbars === true) { scrollbars = "yes"; } }
	if (params.resizable) { resizable = params.resizable; if (resizable === true) { resizable = "yes"; } }
	return window.open(url, window_title, 'toolbar=' + toolbar + ',location=' + location + ',directories=' + directories + ',status=' + status + ',menubar=' + menubar + ',scrollbars=' + scrollbars + ',resizable=' + resizable + ',width=' +new_window_width + ',height=' + new_window_height + ',left=' + new_window_left + ',top=' + new_window_top);
}
function browserWindowClose(win) {
	if (!win || win && typeof win !== "object") { return false; }
	win.close();
	return false;
}