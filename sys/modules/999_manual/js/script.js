'use strict';

var wm_conf = {};
wm_conf.params = {};
wm_conf.data = {};
	
var onrFindInItemManualIndexManual = 0;
var onrSearchIndexListManual = [];
var onrManualSearchQuery = false;
var onrManualSearchCount = 0;
var onrManualRunCount = 0;



function onrManualContent() {
	/*console.log(wm_conf);*/
	var res = "";
	var name = false;
	var data = null;
	if (wm_conf.data && typeof wm_conf.data === "object") {
		if (wm_conf.data.catalog && typeof wm_conf.data.catalog === "object") {
			if (wm_conf.data.catalog.name &&  typeof wm_conf.data.catalog.name === "string") {
				name = wm_conf.data.catalog.name;
			}
		}
	}
	/*console.log(name);*/
	var modules = "modules";
	var params = {};
	if (wm_conf.params && typeof wm_conf.params === "object") {
		params = wm_conf.params;
		if (wm_conf.params.params && typeof wm_conf.params.params === "object") {
			params = wm_conf.params.params;
		}
	}
	if (params.catalogs && typeof params.catalogs === "object" && params.catalogs.modules && typeof params.catalogs.modules === "string") {
		 modules = params.catalogs.modules;
	}
	/*console.log(modules);*/
	if (name && params[modules] && typeof params[modules] === "object" && params[modules][name] && typeof params[modules][name] === "object") {
		if (params[modules][name].data && typeof params[modules][name].data === "object") {
			if (params[modules][name].data.data && typeof params[modules][name].data.data === "object") {
				data = params[modules][name].data.data;
			}
		}
	}
	/*console.log(data);*/
	if (!data) { return res; }
	for (var i in data) {
		if (data[i].title && typeof data[i].title === "string") {
			res += '<div class="onr-item title-block"><p class="onr-title-item"><span>' + data[i].title + '</span></p></div>';
			if (data[i].sections && typeof data[i].sections === "object") {
				for (var j in data[i].sections) {
					if (data[i].sections[j].title && typeof data[i].sections[j].title === "string") {
						res += '<div class="onr-item title-section"><p class="onr-title-item"><span>' + data[i].sections[j].title + '</span></p></div>';
						if (data[i].sections[j].paragraphs && typeof data[i].sections[j].paragraphs === "object") {
							for (var n in data[i].sections[j].paragraphs) {
								if (data[i].sections[j].paragraphs[n] && typeof data[i].sections[j].paragraphs[n] === "string") {
									if (data[i].sections[j].paragraphs[n].indexOf("<textarea") === 0) {
										res += '<div class="onr-item paragraph">' + decodeHTML(data[i].sections[j].paragraphs[n]) + '</div>';
									} else {
										res += '<div class="onr-item paragraph"><p class="onr-title-item"><span>' + decodeHTML(data[i].sections[j].paragraphs[n]) + '</span></p></div>';
									}
								}
							}
						}
					}
				}
			}
		}
	}
	return res;
}



function onrManualContentCodeBlocks(e) {
	if (!e) { return false; }
	$(e).find("textarea.onr-code").each(function(i) {
		var b = $(this).parents(".paragraph").eq(0);
		var t = b.prev();
		if (t.hasClass("paragraph")) {
			b.hide();
			/*console.log(t);*/
			t.attr("tabindex", "-1");
			t.attr("title", onrLng("Open"));
			t.click(function(evt) {
				var n = $(this).next();
				var a = $(this);
				if (n.is(":hidden")) {
					$(this).addClass("show");
					n.stop().slideDown(240, function(){ });
				} else {
					n.stop().slideUp(240, function(){ a.removeClass("show"); });
				}
			});
		}
	});
	return false;
}



function onrManualWindow(e, event, find) {
	
	onrFindInItemManualIndexManual = 0;
	onrSearchIndexListManual = [];
	onrManualSearchQuery = false;
	onrManualSearchCount = 0;
	
	var query = "";
	var lang = "en";
	var win = false;
	
	if (mainConfig && mainConfig.config && mainConfig.config.language && isString(mainConfig.config.language)) { 
		lang = mainConfig.config.language; 
	}
	
	var params = {};
	params.title = onrLng("Manual");
	params.icon = "icon-help-2";
	params.className = "onr-window-manual";
	params.width = "72%";
	params.height = "87%";
	
	var tools = '<div class="onr-tools-line onr-manual-tools">';
	tools += '<div class="onr-tools-line-inner">';
	tools += '<label class="onr-tools-element onr-search-input"><input type="text" value="" class="onr-search-in-list" onkeyup="onrManualSearch(this,event)" placeholder="' + onrLng("Help Search") + '"><span class="onr-search-btn" tabindex="-1" onclick="onrManualSearch(this,event)" title="' + onrLng("Find") + '"><i class="icon-search"></i></span></label>';
	tools += '</div>';
	tools += '<div class="onr-clear"></div>';
	tools += '</div>';
	/*
	tools += '<div class="onr-edge onr-left-edge"></div>';
	tools += '<div class="onr-edge onr-right-edge"></div>';
	*/
	params.tools = tools;
	
	if ($(".onr-window-manual").length) {
		win = $(".onr-window-manual").eq(0);
		setTimeout(function() { onrWindowSwitch(win, event); }, 60);
		return false;
	}
	
	win = onrWindowEmpty(e, event, params);
	
	if (find) {
		query = $("#find_from_manual").val();
	}
	
	var html = "";
	
	html = onrManualContent();

	html = '<div class="onr-manual-list">' + html + '</div>';
	
	win.find(".onr-content-area").html(html);
	
	onrWaitElement(win.find(".onr-manual-list"), function(p, status) {
		if (status) {
			if (query) {
				var findInp = win.find(".onr-search-in-list").eq(0);
				var findBtn = win.find(".onr-search-btn").eq(0);
				findInp.val(query);
				setTimeout(function() { findInp.focus();  }, 60);
				onrManualSearch(findInp, event, true);
			}
			setTimeout(function() {
				onrCodeEditor(win.find(".onr-manual-list"), {}, event);
				onrManualContentCodeBlocks(win.find(".onr-manual-list").eq(0));
			}, 150);
		}
	});
	
	return false;
}



function onrResetFindItemManual(e) {
	if (!e || e && typeof e !== "object") { return false; } 
	var find = $(e).find(".onr-find");
	if (!find.length) { return false; }
	find.each(function() {
		var t = $(this).text(); 
		$(this).text("");
		$(this).after(t);
	});
	find.remove();
	var win = $(e).parents(".onr-window-manual").eq(0);
	win.find(".onr-search-input").find(".onr-search-btn").html('<i class="icon-search"></i>');
	return false;
}



function onrReplaceFindManual(e, q) {
	if (!e || e && typeof e !== "object") { return false; } 
	if (!q || q && !isData(q)) { return false; } 
	if (q.length < 3) { return false; } 
	$(e).find("span").each(function(i) {
		if (!$(this).parent().hasClass("onr-button")) {
			
			var txt = $(this).html();
			if (txt) {
				var t = txt.toString().trim();
				var s = t.toLowerCase().indexOf(q);
				if (s >= 0) {
					var l = q.length;
					var res = t.substr(s, l); 
					if (res && res.toLowerCase() == q) {
						txt = txt.replace(new RegExp('(' + res + ')','gim'), '=[~' + res + '~]=');
						$(this).html(txt);
					}
				}
			}
			
		}
	});
	return false;
}



function onrManualFindInfo(win, count, current) {
	if (!win || win && typeof win !== "object") { return false; } 
	var inp = win.find(".onr-search-in-list");
	var label = inp.parents("label").eq(0);
	if (!count) { label.find(".onr-find-info").stop().fadeOut(150, function(){ $(this).remove(); }); return false; }
	if (!current) { current = 0; }
	current = current + 1;
	var infoContent = '<span class="onr-info-content"><strong>' + current + '</strong> / ' + count + '</span>';
	if (!label.find(".onr-find-info").length) {
		label.append('<span class="onr-find-info" tabindex="-1" onclick="onrManualSearch(this,event)">' + infoContent + '</span>');
	} else {
		label.find(".onr-find-info").html(infoContent);
	}
	return false;
}



function onrFindInItemManual(win, query, index, click, newSearch) {
	if (!win || win && typeof win !== "object") { return false; } 
	if (!isData(query)) { query = false; }
	if (!index || index && typeof index !== "number") { index = 0; }
	if (index == 0) { click = true; onrFindInItemManualIndexManual = 0; }
	if (!query) { 
		onrFindInItemManualIndexManual = 0; 
		onrSearchIndexListManual = []; 
		newSearch = true; 
		if (!win.find(".onr-item").find(".onr-find").length) { return false; }
	}
	
	var scrollTo = false;
	
	if (newSearch) {
		query = onrStrReplace("ё", "е", query);
		onrSearchIndexListManual = [];
		var c = 0;
		win.find(".onr-item").each(function(i) {
			var that = $(this);
			onrResetFindItemManual(that);
			
			if (query) { 
			
				var text = that.find(".onr-title-item, .onr-item-info").text(); 
				if (text) { text = text.toLowerCase(); text = onrStrReplace("ё", "е", text); } 
				
				if (text.indexOf(query) >= 0) {
					onrSearchIndexListManual[c] = i;
					if (index === 0) { onrReplaceFindManual(that, query); }
					var html = that.html();
					html = onrStrReplace("=[~", '<span class="onr-find">', html);
					html = onrStrReplace("~]=", "</span>", html);
					that.html(html);
					c++;
				}
			}
		});
		if (c > 1) { win.find(".onr-search-input").find(".onr-search-btn").html('<i class="icon-right-open-1"></i>'); }
	}
	
	if (!click || !query) { return false; }
	
	win.find(".onr-item").removeClass("onr-scroll-current");
	var eq = 0;
	if (onrSearchIndexListManual[onrFindInItemManualIndexManual]) { eq = onrSearchIndexListManual[onrFindInItemManualIndexManual]; } else { if (onrSearchIndexListManual[0]) { eq = onrSearchIndexListManual[0]; } onrFindInItemManualIndexManual = 0; }
	var scrolTo = null;
	if (win.find(".onr-item").eq(eq).length) { scrolTo = win.find(".onr-item").eq(eq); }
	if (eq == 0) { scrolTo = "top"; }
	
	var countFind = arraySize(onrSearchIndexListManual);
	var current = onrFindInItemManualIndexManual;
	
	onrManualFindInfo(win, countFind, current);
	
	if (scrolTo && countFind) {
		
		if (scrolTo == "top") { win.find(".onr-item").eq(0).addClass("onr-scroll-current"); } else { scrolTo.addClass("onr-scroll-current"); }
		onrScrollTo(scrolTo, win.find(".onr-content"), 0, "top", 450, "easeInOutCubic", 0, function(p) {
			/*afterScroll*/
		}, {});
	}
	
	onrFindInItemManualIndexManual++;
	return false;
}



function onrManualSearch(e, event, newsear) {
	if (!e || e && typeof e !== "object") { return false; } 
	var label = $(e).parent();
	var win = $(e).parents(".onr-window-manual").eq(0);
	var tag = onrTagName(e);
	var click = false;
	var newSearch = false; 

	if (tag != "input") { e = $(e).parent().find("input"); click = true; }
	if (event.keyCode == 13) { eventCancel(event); click = true; }
	var query = $(e).val();

	if (!query || query && query.length < 3) { 
		onrFindInItemManual(win, false, 0, false, true); 
		onrManualFindInfo(win, false);
		onrManualSearchQuery = false; 
		return false; 
	}
	
	if (query != onrManualSearchQuery) {
		newSearch = true; 
		query = onrStrReplace(["[","]","-","+","%","&","#","'","`","~","<",">",":",";","$","*","/","\\","{","}","=",'"'], " ", query);
		onrManualSearchQuery = query.trim();
		onrManualSearchQuery = query.toLowerCase();
	}
	if (newsear) { newSearch = true; }
	if (newSearch) {
		onrManualSearchCount = 0;
	}
	
	if (click) { 
		onrManualSearchCount++;
		label.find(".onr-search-btn").addClass("onr-active");
		setTimeout(function(){ label.find(".onr-search-btn").removeClass("onr-active"); }, 120);
	}
	
	onrFindInItemManual(win, onrManualSearchQuery, onrManualSearchCount, click, newSearch);
	
	onrManualSearchQuery = query;
	
	return false;
}



function onrManualWgtSearch(n, event) {
	if (event && typeof event === "object" && event.keyCode == 13) {
		eventCancel(event);
		var e = {};
		var btn = $(n).parents(".onr-find-from-manual").eq(0).find("button").eq(0);
		onrManualWindow(btn, e, true);
	}
	return false;
}



function onrManualWidget(e, prm, data) {
	onrManualRunCount = onrManualRunCount + 1;
	if (onrManualRunCount > 1) {
		onrManualRunCount = 2;
		return false; 
	}
	/*console.log({prm:prm,data:data});*/
	wm_conf.params = prm;
	wm_conf.data = data;
	onrFindInItemManualIndexManual = 0;
	onrSearchIndexListManual = [];
	onrManualSearchQuery = false;
	onrManualSearchCount = 0;
	var html = "";
	html += '<div class="onr-find-from-manual">';
	html += '<button class="onr-button onr-green onr-help-open" onclick="onrManualWindow(this,event)"><i class="icon-info-3"></i><span>' + onrLng("Open the help") + '</span></button>';
	html += '<label><input type="text" id="find_from_manual" value="" placeholder="' + onrLng("Help Search") + '" onkeyup="onrManualWgtSearch(this,event)"></label>';
	html += '<button class="onr-button onr-blue" onclick="onrManualWindow(this,event,true)"><i class="icon-search"></i><span>' + onrLng("Find") + '</span></button>';
	html += '</div>';
	$(e).find(".widget-content").eq(0).html(html);
	onrWaitElement($(e).find(".onr-find-from-manual"), function(p, status) {
		if (status) {
			onrHoverLight($(e).find(".onr-button"));
		}
	});
	return false;
}