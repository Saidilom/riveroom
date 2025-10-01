'use strict';



var _od_conf = {};
_od_conf.form = {};
_od_conf.update = 180000;
_od_conf.updateTimeout = null;



function onrOrdersIsDate(dateStr) {
	if (isInteger(dateStr)) { return dateStr; }
	if (!dateStr || typeof dateStr !== "string") { return false; }
	var time = false;
	var t = dateStr.split(" ");
	if (t[1] && t[1].indexOf(":") > 0) { 
		dateStr = strReplace(" " + t[1], "", dateStr);
		time = t[1]; 
	}
	if (dateStr.indexOf(".") > 0) {
		var a = dateStr.split(".");
		var b = null;
		if (a[0] && a[1] && a[2]) {
			b = [a[1],a[0],a[2]];
		}
		if (b) { dateStr = b.join("/"); }
	}
	if (dateStr.indexOf("/") > 0 || dateStr.indexOf("-") > 0) {
		if (time) { dateStr = dateStr + " " + time; }
		if (!isNaN(new Date(dateStr).getDate())) { return Date.parse(dateStr); }
	}
	return false;
}

function onrOrdersDisplayDate(date, format) {
	var time = false;
	if (date && typeof date === "string") {
		var t = date.split(" ");
		if (t[1] && t[1].indexOf(":") > 0) { time = true; }
	}
	if (typeof date === "object") { time = true; }
	if (isNumeric(date)) { date = parseInt(date) || false; time = true; }
	if (isString(date)) { date = onrOrdersIsDate(date) || false; }
	if (!date) { return ""; }
	var d = new Date(date);
	if (!format || typeof format !== "string") { format = "d.m.y"; }
	format = format.toLowerCase();
	var str = "";
	var day = withNull(d.getDate());
	var month = withNull(d.getMonth() + 1);
	var year = d.getFullYear();
	var h = withNull(d.getHours());
	if (!time) { h = withNull(d.getUTCHours()); }
	var i = withNull(d.getMinutes());
	var s = withNull(d.getSeconds());
	var a = format.split("");
	for (var n in a) {
		if (a[n] == "d") { a[n] = day; }
		if (a[n] == "m") { a[n] = month; }
		if (a[n] == "y") { a[n] = year; }
		if (a[n] == "h") { a[n] = h; }
		if (a[n] == "i") { a[n] = i; }
		if (a[n] == "s") { a[n] = s; }
		str += "" + a[n];
	}
	return str;
}



function onrOrdersGetPeriod(start, end, step, format) {
	if (isString(start)) { 
		start = onrOrdersIsDate(start);
	} else {
		if (!isInteger(start) || isInteger(start) && start <= 0) {
			if (typeof start !== "object") { return []; }
			if (typeof start.getDate !== "function" || typeof start.getTime !== "function") { return []; }
		}
	}
	if (isString(end)) { 
		end = onrOrdersIsDate(end);
	} else {
		if (!isInteger(end) || isInteger(end) && end <= 0) {
			if (typeof end !== "object") { return []; }
			if (typeof end.getDate !== "function" || typeof end.getTime !== "function") { return []; }
		}
	}
	var day = 86400000;
	var week = day * 7;
	var hour = day / 24;
	var minute = hour / 60;
	var second = minute / 60;
	if (!step) {
		step = day;
	} else {
		if (isString(step)) {
			var c = parseInt(step) || 1;
			if (step.indexOf("day") >= 0) {
				step = day * c;
			} else if (step.indexOf("week") >= 0) {
				step = week * c;
			} else if (step.indexOf("hour") >= 0) {
				step = hour * c;
			} else if (step.indexOf("minute") >= 0) {
				step = minute * c;
			} else if (step.indexOf("second") >= 0) {
				step = second * c;
			} else {
				step = day;
			}
		} else {
			step = toInt(step, day);
		}
	}
	if (!start || !end) { return []; }
	if (new Date(start).getTime() > new Date(end).getTime()) {
		var a = end;
		var b = start;
		start = a;
		end = b;
	}
	for (var arr = [], dt = new Date(start); dt <= new Date(end); dt.setTime(dt.getTime() + step)) {
		if (format && typeof format === "string") {
			arr.push(onrOrdersDisplayDate(new Date(dt), format));
		} else {
			arr.push(new Date(dt));
		}
	}
	return arr;
}



function onrCheckAndSaveOrder(e, event, close, auto) {
	eventCancel(event);
	if (!e || e && typeof e !== "object") { return false; }
	$(e).attr("disabled", "disabled");
	/*
	for (var i = 0; i < tinymce.editors.length; i++) {
       tinymce.editors[i].save(); 
    }
	*/
	if (!auto) { auto = false; onrStopAutoSave(false); onrCloseAllSelect(); }
	var table, id;
	if ($(e).attr("data-table")) { table = $(e).attr("data-table"); }
	if ($(e).attr("data-id")) { id = $(e).attr("data-id"); }
	if (!id || !table) { return false; }
	var params = {};
	params.id = id; 
	params.table = table; 
	var form = $(e).parents("form").eq(0);
	var win = $(e).parents(".onr-window").eq(0);
	let formData = form.serializeJSON();
	if (!formData) { return false; }
	
	let opt = {};
	opt.method = "POST";
	opt.post = {}; 
	opt.post.order_id = id;
	opt.post.order_data = formData; 
	opt.contentType = "application/x-www-form-urlencoded; charset=UTF-8";
	if (close && params.id) { params.id = false; }
	
	var url = "?orders_rest=1";
	var part = 0;
	if ($("#orders_list_part").length) {
		part = parseInt($("#orders_list_part").val());
	}
	var part_key = onrNameQuery("part");
	if (part) {
		url = url + "&" + part_key + "=" + part;
	}
	
	var newParams = {};
	newParams.update = true;
	newParams.window = win;
	newParams.id = id;
	newParams.updateFields = ["editor","changed"];
	
	var nameId = onrNameQuery("id");
	var nameData = onrNameQuery("data");
	
	if (auto) {
		
		opt.post = {}; 
		opt.post[nameId] = id;
		opt.post[nameData] = formData; 
		
		newParams.nowait = true;
		newParams.noCurrent = true;
		newParams.noerror = true;
		
		url = onrGetUrl(params);
		url = url + "&" + onrNameQuery("autosave") + "=1";
		
	}
	
	getData(url, opt, function(d, p) {
		/*if ($("#test").is(":checked")) { vObj({post:opt.post,data:d}); }*/
		/*console.log(p);*/
		
		if (!p.id || p.id && !isData(p.id)) { error.log("No ID in params"); return false; }
		
		/*console.log(item);*/
		
		onrCheckConection(d); 
		$(e).removeAttr("disabled");
		if (!d) { return false; }
		if (!p) { p = {}; }
		
		if (d.params) { 
			updateConfig(d.params);
			p.noUpdateConfig = true;			
		}

		if (d.error) {
			if (onrAlertBlocked(d, p)) { return false; }
			p.errorTitle = false;
			if (d.status && typeof d.status === "string") { p.errorStatus = d.status; }
			if (d.title && typeof d.title === "string") { p.errorTitle = onrLng(d.title); }
			if (d.error.login || d.error.name || d.error.title) { 
				p.errorTitle = onrLng("Attention");
				p.errorStatus = "warning";
				p.errorIcon = "icon-attention-1";
			}
			if (!auto) { 
				onrError(d.error, false, false, p); 
				onrErrorFields(form, d.error);
			}
			if (d.error.unauthorized) {
				var homeUrl = "";
				if (mainConfig && mainConfig.url && mainConfig.url.home) { homeUrl = mainConfig.url.home; }
				setTimeout(function() { window.location.href = homeUrl + "?" + onrNameQuery("logout"); }, 2100); 
			}
			return false; 
		}
		
		var win = null;
		if (p.window) { win = p.window; }
		
		if (close) { 
			
			onrDataList(d, p); 
			onrSelectList(d, p);
			onrCloseWindow(e, event); 
			setTimeout(function() { onrWindowSwitch(params.window, event); }, 360);
			
		} else { 
			
			if (auto) { p.auto = true; }
			
			if (!auto) {
				
				win.find(".onr-input").removeClass("onr-error");
				win.find(".onr-autosave-message").stop().css({transition:"none"}).fadeOut(300, function(){ $(this).remove(); });
				
				/* update history */
				onrUpdateForm(win, d, event, p); /*console.log(d.result);*/
				var title = onrLng("No value");
				if (win.attr("data-title")) { title = win.attr("data-title"); }
				win.find(".onr-title span").text(title);
				$('.onr-item[data-id="' + p.id + '"]').find(".onr-open").text(title);
				$('.onr-item[data-id="' + p.id + '"]').find(".onr-open").attr("data-title", title);
				$('.onr-item[data-select="' + p.id + '"]').find("h4 span").text(title);
				$('.onr-item[data-select="' + p.id + '"]').find("h4").attr("data-title", title);
				$('.onr-open-select-list[data-id="' + p.id + '"]').attr("data-title", title);
				
				var dialog = {};
				dialog.id = "done";
				dialog.status = "done";
				dialog.title = onrLng("Done");
				dialog.icon = "icon-ok";
				dialog.back = true;
				dialog.message = onrLng("Item is saved", "&laquo;[strong]" + title + "[/strong]&raquo;");
				onrDialog(dialog);
				
				onrMainMenu(d, p);
				onrWindowMenu(d, p);
				
			} else {
				onrAutoSaveMarker(d, event)
			}
		}
		
		if (!auto) { onrStopAutoSave(win); }
		
	}, newParams, onrError);
	
	form.find(".onr-input, .onr-textarea, .onr-select").focus(function() { 
		$(this).removeClass("onr-error");
		$(this).removeClass("onr-warning");	
		$(this).removeClass("onr-update");			
	});
	
	return false;
}



function getOrdersParams(elem, conf, prms) {
	var res = {};
	var form = $(elem).find("form.tools-form").eq(0);
	if (form.length) { res = form.serializeJSON(); } 
	/*console.log(res);*/
	_od_conf.form = res;
	return res;
}



function backScrollOrdersTop(elem) {
	var scrollw = $(elem).find(".onr-orders-result-list").eq(0);
	if (scrollw.scrollTop() > 0) {
		scrollw.scrollTop(0);
	}
	return false;
}



function showOrdersResultList(d, elem, conf, prms, refresh) {
	var html = "";
	if (!d || typeof d !== "object" || !d.result || typeof d.result !== "object") {
		html = '<div class="onr-msg error"><p>' + onrLng("No data") + '...</p></div>';
		$(elem).find(".onr-orders-result-list").eq(0).html(html);
		return false;
	}
	var errors = '';
	var warnings = '';
	var messages = '';
	var errorClass = "error";
	if (d.errors && typeof d.errors === "object") {
		for (var er in d.errors) {
			if (d.errors[er]) {
				if (typeof d.errors[er] === "string") {
					if (d.errors[er].indexOf("doesn't exist")) {
						errorClass = "warning";
						d.errors[er] = "<strong>" + onrLng(er) + ":</strong>" + " " + onrLng("Not found");
					}
					errors += '<div class="onr-msg ' + errorClass + '"><p>' + d.errors[er] + '</p></div>';
					errorClass = "error";
				} else {
					console.error({er:d.errors[er]});
				}
			}
		}
	}
	html += errors;
	if (d.warnings && typeof d.warnings === "object") {
		for (var er in d.warnings) {
			if (d.warnings[er]) {
				if (typeof d.warnings[er] == "string") {
					warnings += '<div class="onr-msg warning"><p>' + d.warnings[er] + '</p></div>';
				} else {
					console.log({er:d.warnings[er]});
				}
			}
		}
	}
	html += warnings;
	if (d.messages && typeof d.messages === "object") {
		for (var er in d.messages) {
			if (d.messages[er]) {
				if (typeof d.messages[er] == "string") {
					messages += '<div class="onr-msg message"><p>' + d.messages[er] + '</p></div>';
				} else {
					console.log({er:d.messages[er]});
				}
			}
		}
	}
	html += messages;
	
	var ordersTable = "orders";
	
	if ($(".onr-orders-parts-nav").length) {
		$(".onr-orders-parts-nav").remove();
	}
	
	/* show orders */
	
	var parts_nav_html = "";
	
	if (d.result.orders && typeof d.result.orders === "object") {
		
		var curr = null;
		var currIcon = "";
		if (d.settings && typeof d.settings === "object" && d.settings.config && typeof d.settings.config === "object" && d.settings.config.currency && typeof d.settings.config.currency === "object") {
			curr = d.settings.config.currency;
			if (curr.icon && typeof curr.icon === "string") {
				if (curr.icon.indexOf("icon") < 0 && curr.icon.indexOf("svg") < 0) { currIcon = " " + curr.icon; }
			}
			if (!currIcon && curr.code && typeof curr.code === "string") {
				currIcon = " " + curr.code;
			}
		}
		
		var count = 0;
		var find = 0;
		var part = 1;
		var parts = 0;
		if (d.count && parseInt(d.count)) { count = parseInt(d.count); }
		if (d.find && parseInt(d.find)) { find = parseInt(d.find); }
		if (d.part && parseInt(d.part)) { part = parseInt(d.part); }
		if (find > count) {
			parts = Math.ceil(find / count);
		}
		if (parts > 100) { parts = 100; }
		
		var name_cell = "name";
		var phone_cell = "phone";
		var email_cell = "email";
		var comment_cell = "comment";
		var booking_range_cell = "booking_range";
		var booking_range_dates_cell = "booking_range_dates";
		var adults_cell = "adults";
		var children_cell = "children";
		var extra_cell = "extra";
		var status_cell = "status";
		var total_cell = "total";
		var paid_cell = "paid";
		var payment_date_cell = "payment_date";
		var created_cell = "created";
		var rates_cell = "rates";
		var rooms_cell = "rooms";
		var active_cell = "active";
		var located_cell = "located";
		
		var added_date_time_cell = "added_date_time";
		var noactual_cell = "noactual";
		
		if (d.config && typeof d.config === "object") {
			/*console.log(d.config);*/
			if (d.config.tables && typeof d.config.tables === "object") {
				if (d.config.tables.orders && typeof d.config.tables.orders === "string") { ordersTable = d.config.tables.orders; }
				if (d.config.tables._prefix && isData(d.config.tables._prefix)) { ordersTable = d.config.tables._prefix + ordersTable; }
			}
			if (d.config.cells && typeof d.config.cells === "object") {
				if (d.config.cells.name && typeof d.config.cells.name === "string") { name_cell = d.config.cells.name; }
				if (d.config.cells.phone && typeof d.config.cells.phone === "string") { phone_cell = d.config.cells.phone; }
				if (d.config.cells.email && typeof d.config.cells.email === "string") { email_cell = d.config.cells.email; }
				if (d.config.cells.comment && typeof d.config.cells.comment === "string") { comment_cell = d.config.cells.comment; }
				if (d.config.cells.booking_range && typeof d.config.cells.booking_range === "string") { booking_range_cell = d.config.cells.booking_range; }
				if (d.config.cells.dates && typeof d.config.cells.dates === "string") { booking_range_dates_cell = d.config.cells.dates; }
				if (d.config.cells.adults && typeof d.config.cells.adults === "string") { adults_cell = d.config.cells.adults; }
				if (d.config.cells.children && typeof d.config.cells.children === "string") { children_cell = d.config.cells.children; }
				if (d.config.cells.extra && typeof d.config.cells.extra === "string") { extra_cell = d.config.cells.extra; }
				if (d.config.cells.status && typeof d.config.cells.status === "string") { status_cell = d.config.cells.status; }
				if (d.config.cells.total && typeof d.config.cells.total === "string") { total_cell = d.config.cells.total; }
				if (d.config.cells.paid && typeof d.config.cells.paid === "string") { paid_cell = d.config.cells.paid; }
				if (d.config.cells.payment_date && typeof d.config.cells.payment_date === "string") { payment_date_cell = d.config.cells.payment_date; }
				if (d.config.cells.created && typeof d.config.cells.created === "string") { created_cell = d.config.cells.created; }
				if (d.config.cells.rates && typeof d.config.cells.rates === "string") { rates_cell = d.config.cells.rates; }
				if (d.config.cells.rooms && typeof d.config.cells.rooms === "string") { rooms_cell = d.config.cells.rooms; }
				if (d.config.cells.active && typeof d.config.cells.active === "string") { active_cell = d.config.cells.active; }
				if (d.config.cells.located && typeof d.config.cells.located === "string") { located_cell = d.config.cells.located; }
			}
			if (part) {
				if ($("#orders_list_part").length) { $("#orders_list_part").val(part); }
			}
			if (count) {
				if ($("#orders_list_count").length) { $("#orders_list_count").val(count); }
			}
		}
		
		var id = "";
		var dates = "";
		var name = "";
		var phone = "";
		var email = "";
		var comment = "";
		var active = 0;
		var status = 0;
		var roomsStr = "";
		var ratesStr = "";
		var locatedStr = "";
		var total = 0;
		var added_date_time = "";
		
		var orderClassName = "";
		var statusText = onrLng("Added");
		var noactual = 0;
		var guests = 0;
		var rooms = 0;
		var nights = 0;
		var commentAttr = "";
		
		var c = 0;
		
		for (var i in d.result.orders) {
			id = "";
			dates = "";
			name = "";
			phone = "";
			email = "";
			comment = "";
			active = 0;
			status = 0;
			roomsStr = "";
			ratesStr = "";
			locatedStr = "";
			total = 0;
			added_date_time = "";
			
			orderClassName = "";
			statusText = onrLng("Added");
			noactual = 0;
			guests = 0;
			rooms = 0;
			nights = 0;
			commentAttr = "";
			
			if (d.result.orders[i] && typeof d.result.orders[i] === "object") {
				if (d.result.orders[i].id && typeof d.result.orders[i].id === "string") {
					id = d.result.orders[i].id;
				}
				if (d.result.orders[i][booking_range_cell] && typeof d.result.orders[i][booking_range_cell] === "string") {
					dates = d.result.orders[i][booking_range_cell];
				}
				if (d.result.orders[i][booking_range_dates_cell] && typeof d.result.orders[i][booking_range_dates_cell] === "string") {
					var da = onrToArray(d.result.orders[i][booking_range_dates_cell]);
					nights = da.length;
				}
				if (d.result.orders[i][name_cell] && typeof d.result.orders[i][name_cell] === "string") {
					name = d.result.orders[i][name_cell];
					/*
					name = decodeHTML(name);
					name = stripTags(name);
					name = encodeHTML(name);
					*/
				}
				if (d.result.orders[i][phone_cell] && isData(d.result.orders[i][phone_cell])) {
					phone = d.result.orders[i][phone_cell];
				}
				if (d.result.orders[i][email_cell] && typeof d.result.orders[i][email_cell] === "string") {
					email = d.result.orders[i][email_cell];
				}
				if (d.result.orders[i][comment_cell] && typeof d.result.orders[i][comment_cell] === "string") {
					comment = d.result.orders[i][comment_cell];
				}
				if (d.result.orders[i][active_cell] && parseInt(d.result.orders[i][active_cell])) {
					active = 1;
				}
				if (d.result.orders[i][status_cell] && parseInt(d.result.orders[i][status_cell])) {
					status = parseInt(d.result.orders[i][status_cell]);
				}
				if (d.result.orders[i][rooms_cell] && typeof d.result.orders[i][rooms_cell] === "object") {
					for (var n in d.result.orders[i][rooms_cell]) {
						if (d.result.orders[i][rooms_cell][n] && typeof d.result.orders[i][rooms_cell][n] === "object") {
							if (d.result.orders[i][rooms_cell][n].title) {
								var t = strTranslate(d.result.orders[i][rooms_cell][n].title);
								if (t) { 
									if (roomsStr) {
										roomsStr += "," + " " + t;
									} else {
										roomsStr = t;
									}
								}
							}
							rooms++;
						}
					}
				}
				
				if (d.result.orders[i][rates_cell] && typeof d.result.orders[i][rates_cell] === "object") {
					for (var r in d.result.orders[i][rates_cell]) {
						if (d.result.orders[i][rates_cell][r] && typeof d.result.orders[i][rates_cell][r] === "object") {
							if (d.result.orders[i][rates_cell][r].title) {
								var rt = strTranslate(d.result.orders[i][rates_cell][r].title);
								if (rt) { 
									if (ratesStr) {
										ratesStr += "," + " " + rt;
									} else {
										ratesStr = rt;
									}
								}
							}
						}
					}
				}
				if (!ratesStr) { ratesStr = onrLng("No"); }
				
				if (d.result.orders[i][located_cell] && typeof d.result.orders[i][located_cell] === "object") {
					for (var l in d.result.orders[i][located_cell]) {
						if (d.result.orders[i][located_cell][l] && isData(d.result.orders[i][located_cell][l])) {
							if (locatedStr) {
								locatedStr += "," + " " + d.result.orders[i][located_cell][l];
							} else {
								locatedStr = d.result.orders[i][located_cell][l];
							}
						}
					}
				}
				if (!locatedStr) { locatedStr = onrLng("No"); }
				
				if (d.result.orders[i][adults_cell] && typeof d.result.orders[i][adults_cell] === "object") {
					for (var j in d.result.orders[i][adults_cell]) {
						if (d.result.orders[i][adults_cell][j]) { guests += parseInt(d.result.orders[i][adults_cell][j]); }
					}
				}
				if (d.result.orders[i][children_cell] && typeof d.result.orders[i][children_cell] === "object") {
					for (var q in d.result.orders[i][children_cell]) {
						if (d.result.orders[i][children_cell][q] && typeof d.result.orders[i][children_cell][q] === "object") {
							for (var ch in d.result.orders[i][children_cell][q]) {
								if (!isNaN(parseInt(d.result.orders[i][children_cell][q][ch]))) {
									guests++;
								}
							}
						}
					}
				}
				
				if (d.result.orders[i][total_cell] && isData(d.result.orders[i][total_cell])) {
					total = d.result.orders[i][total_cell];
				}
				
				if (d.result.orders[i][added_date_time_cell] && typeof d.result.orders[i][added_date_time_cell] === "string") {
					added_date_time = d.result.orders[i][added_date_time_cell];
				}
				if (d.result.orders[i][noactual_cell]) {
					noactual = 1;
				}
				
				
				if (id && dates) {
					
					if (status == 1) { 
						orderClassName = " " + "confirmed";
						statusText = onrLng("Confirmed");
					}
					if (status > 1) { 
						orderClassName = " " + "payed";
						if (status == 2) {
							statusText = onrLng("Prepayment has been made");
							orderClassName = " " + "payed prepayment";
						}
						if (status > 2) {
							statusText = onrLng("Paid");
						}
					}
					if (!active) { 
						orderClassName = " " + "noactive";
						statusText = onrLng("Cancelled");
					}
					if (noactual) {
						orderClassName = " " + "noactual";
						statusText = statusText + " " + "(" + onrLng("Not actual") + ")";
					}
					if (comment) {
						commentAttr = " " + 'title="' + onrLng("Comment") + ': ' + comment + '"';
					}
					html += '<div id="order_' + id + '" class="onr-item onr-get order' + orderClassName + '" data-id="' + id + '" data-table="' + ordersTable + '" data-title="' + name + '" tabindex="-1" onclick="onrGetItem(this, event, false, false, false, false, \'onrCheckAndSaveOrder\')"' + commentAttr + '>';
					html += '<div class="order-inner">';
					
					html += '<div class="dates"><span>' + dates + '</span></div>';
					html += '<div class="name marquee"><span><strong>' + name + '</strong></span></div>';
					html += '<div class="status"><span>' + onrLng("Order status") + ":&#160;<strong>" + statusText + '</strong></span></div>';
					html += '<div class="rooms marquee"><span>' + roomsStr + '</span></div>';
					html += '<div class="rates marquee"><span>' + onrLng("Additional rates to choose from") + ':&#160;' + ratesStr + '</span></div>';
					html += '<div class="guests"><span>' + onrLng("Number of rooms") + ':&#160;<strong>' + rooms + '</strong></span></div>';
					html += '<div class="guests"><span>' + onrLng("Number of guests") + ':&#160;<strong>' + guests + '</strong></span></div>';
					html += '<div class="guests"><span>' + onrLng("Number of nights") + ':&#160;<strong>' + nights + '</strong></span></div>';
					html += '<div class="total"><span>' + onrLng("Cost") + ':&#160;<strong>' + total + '</strong>' + currIcon + '</span></div>';
					html += '<div class="located marquee"><span>' + onrLng("Guests are settled in the room(s)") + ':&#160;' + locatedStr + '</span></div>';
					html += '<div class="added"><span>' + added_date_time + '</span></div>';
					html += '</div>';
					html += '</div>';
					
					c++;
				}
				
			}
		}
		
		if (c && parts > 1) {
			var currentPart = "";
			if (parts < 9) {
				for (var n = 0; n < parts; n++) {
					if (n + 1 == part || !part && !n) { currentPart = " " + "current"; }
					parts_nav_html += '<button class="num' + currentPart + '" data-part="' + (n + 1) + '"><span>' + (n + 1) + '</span></button>';
					currentPart = "";
				}
			} else {
				var np_parts = 3;
				if (getWinSize().w <= getWinSize().m) { 
					np_parts = 2;
				}
				for (var n = 0; n < parts; n++) {
					if (n + 1 == part || !part && !n) { currentPart = " " + "current"; }
					if (part <= (n + 1) + np_parts && part >= (n + 1) - np_parts) {
						parts_nav_html += '<button class="num' + currentPart + '" data-part="' + (n + 1) + '"><span>' + (n + 1) + '</span></button>';
					}
					currentPart = "";
				}
				var firstCurrent = "";
				var lastCurrent = "";
				if (!part || part == 1) { firstCurrent = " " + "current"; }
				if (part == parts) { lastCurrent = " " + "current"; }
				parts_nav_html = '<button class="num first' + firstCurrent + '" data-part="1"><span>1</span></button><span class="sep"><i class="icon-left-open-big"></i><span>...</span></span>' + parts_nav_html + '<span class="sep"><span>...</span><i class="icon-right-open-big"></i></span><button class="num last' + lastCurrent + '" data-part="' + parts + '"><span>' + parts + '</span></button>';
			}
		}
		if (parts_nav_html) {
			parts_nav_html = '<div class="onr-orders-parts-nav">' + parts_nav_html + '</div>';
		}
	}

	if (html) {
		$(elem).find(".onr-orders-result-list").eq(0).html(html + parts_nav_html);
		var w = 0;
		setTimeout(function() {
			$(elem).find(".onr-orders-result-list .marquee").hover(function(evt) {
				w = $(this).find("span").eq(0).outerWidth(true) - $(this).outerWidth(true);
				if (w > 0) {
					if (w > 54) {
						if (w > 90) {
							$(this).find("span").eq(0).attr("style", "transition: transform 3.9s linear; transform: translateX(-" + w + "px);");
						} else {
							$(this).find("span").eq(0).attr("style", "transform: translateX(-" + w + "px);"); 
						}
					} else {
						$(this).find("span").eq(0).attr("style", "transition: transform 0.3s linear; transform: translateX(-" + w + "px);"); 
					}
				}
				w = 0;
			}, function(evt) {
				$(this).find("span").eq(0).removeAttr("style");
			});
			backScrollOrdersTop(elem);
		}, 60);
	} else {
		html = '<div class="onr-msg error"><p>' + onrLng("No data") + '...</p></div>';
		$(elem).find(".onr-orders-result-list").eq(0).html(html);
	}
	
	return false;
}



function onrGetOrdersData(elem, conf, prms, post, func, refresh) {
	/* post start */
	if (!$(elem).find(".wait").length) {
		var wait = '<div id="orders_wait" class="wait"><i class="icon-spin3 animate-spin"></i></div>';
		$(elem).append(wait); 
	}
	if (!post || typeof post !== "object") { post = getOrdersParams(elem, conf, prms); }
	var opt = {};
	opt.method = "POST";
	opt.post = post;
	opt.contentType = "application/x-www-form-urlencoded; charset=UTF-8";
	prms.nowait = true;
	
	var url = "?orders_rest=1";
	
	var part = 0;
	if ($("#orders_list_part").length) { part = parseInt($("#orders_list_part").val()); }
	if (conf.part) {
		part = parseInt(conf.part);
		if (part && $("#orders_list_part").length) { $("#orders_list_part").val(part); }
	}
	var part_key = "part";
	if (part) {
		url = url + "&" + part_key + "=" + part;
	}
	
	var count = 0;
	if ($("#orders_list_count").length) { count = parseInt($("#orders_list_count").val()); }
	if (conf.count) {
		count = parseInt(conf.count);
		if ($("#orders_list_count").length) { $("#orders_list_count").val(count); }
	}
	if (count) {
		var count_key = "count";
		url = url + "&" + count_key + "=" + count;
	}
	
	getData(url, opt, function(d, p) {
		
		$("#orders_list_quantity").html("");
		if (func && typeof func === "function") { func(d); }
		
		$("#orders_wait").stop().fadeOut(180, function() { 
			$(this).remove();
		});
		setTimeout(function() {
			if ($("#orders_wait").length) { $("#orders_wait").remove(); }
		}, 240);
		
		if (d && typeof d === "object") {
			
			/*console.log(d); /* !!! */
			
			if (d.request && typeof d.request === "object") {
				if (d.request.search && typeof d.request.search === "string") {
					$(elem).find("label.tool-item.search").eq(0).addClass("filled");
				} else {
					$(elem).find("label.tool-item.search").eq(0).removeClass("filled");
				}
				if (d.request.range && typeof d.request.range === "string") {
					$(elem).find("label.tool-item.range").eq(0).addClass("filled");
				} else {
					$(elem).find("label.tool-item.range").eq(0).removeClass("filled");
				}
				if (d.request.check_in && typeof d.request.check_in === "string") {
					$(elem).find("label.tool-item.check-in").eq(0).addClass("filled");
				} else {
					$(elem).find("label.tool-item.check-in").eq(0).removeClass("filled");
				}
				if (d.request.check_out && typeof d.request.check_out === "string") {
					$(elem).find("label.tool-item.check-out").eq(0).addClass("filled");
				} else {
					$(elem).find("label.tool-item.check-out").eq(0).removeClass("filled");
				}
				if (typeof d.request.status !== "undefined" && d.request.status != "all") {
					$(elem).find("label.tool-item.status").eq(0).addClass("filled");
				} else {
					$(elem).find("label.tool-item.status").eq(0).removeClass("filled");
				}
			} else {
				$(elem).find("label.tool-item").removeClass("filled");
			}
			
			var dialog = {};
			if (d.error) {
				dialog.id = "onr_orders_error";
				dialog.icon = "icon-cancel";
				dialog.status = "error";
				if (d.status && typeof d.status === "string") { dialog.status = d.status; }
				dialog.title = onrLng("Error") + "!";
				if (dialog.status && dialog.status == "warning") { dialog.title = onrLng("Attention") + "!"; }
				dialog.message = d.error;
				dialog.back = true;
				dialog.html = true;
				onrDialog(dialog);
				return false;
			}
			if (d.warning) {
				dialog.id = "onr_orders_warning";
				dialog.icon = "icon-attention";
				dialog.status = "warning";
				if (d.status && typeof d.status === "string") { dialog.status = d.status; }
				dialog.title = onrLng("Attention") + "!";
				dialog.message = d.warning;
				dialog.back = true;
				dialog.html = true;
				onrDialog(dialog);
				return false;
			}
			if (d.message) {
				dialog.id = "onr_orders_message";
				dialog.icon = "icon-chat-6";
				dialog.status = "message";
				if (d.status && typeof d.status === "string") { dialog.status = d.status; }
				dialog.title = onrLng("Message");
				dialog.message = d.message;
				dialog.back = true;
				dialog.html = true;
				onrDialog(dialog);
			}
			if (d.done) {
				dialog.id = "onr_orders_done";
				dialog.icon = "icon-ok";
				dialog.status = "done";
				if (d.status && typeof d.status === "string") { dialog.status = d.status; }
				dialog.title = onrLng("Done") + "!";
				dialog.message = d.done;
				dialog.back = true;
				dialog.html = true;
				onrDialog(dialog);
			}
			if (d.find && parseInt(d.find)) {
				$("#orders_list_quantity").html(': <strong>' + parseInt(d.find) + '</strong>');
			}
			showOrdersResultList(d, elem, conf, prms, refresh);
		} else {
			var html = '<div class="onr-msg error"><p>' + onrLng("Error") + '...</p></div>';
			$(elem).find(".onr-orders-result-list").eq(0).html(html);
		}
	}, prms, func);
	return false;
}



function onrOrdersWindow(e, evt) {
	var w = $(e).parents(".onr-content-block").eq(0);
	if (w.hasClass("full")) {
		w.removeClass("full");
		$(e).attr("title", onrLng("Full screen"));
		$(e).attr("data-tip", onrLng("Full screen"));
		return false;
	}
	w.addClass("full");
	$(e).attr("title", onrLng("Minimize"));
	$(e).attr("data-tip", onrLng("Minimize"));
	return false;
}



function onrOrdersTools(elem, conf, prms) {
	if ($(elem).find("form.tools-form").length) { return false; }
	var titleLine = $(elem).find(".onr-title").eq(0);
	if (!titleLine.find(".onr-title-count").length) {
		titleLine.append('<span id="orders_list_quantity" class="onr-title-count"></span>');
	}
	var titleTools = '<button class="title-btn refresh-btn" title="' + onrLng("Refresh") + '"><i class="icon-spin3"></i></button>';
	titleTools += '<button class="title-btn full-btn" onclick="onrOrdersWindow(this, event)" title="' + onrLng("Full screen") + '"><i class="icon-resize-full-1"></i></button>';
	if (!titleLine.find(".onr-title-tools").length) {
		titleLine.append('<div class="onr-title-tools">' + titleTools + '</div>');
	}
	var ordersTools = "";
	var query = "";
	var range = "";
	var checked = "";
	if (_od_conf.form.search && typeof _od_conf.form.search === "string") { query = _od_conf.form.search; }
	
	var check_in = "";
	var check_out = "";
	if (_od_conf.form.check_in && typeof _od_conf.form.check_in === "string") { check_in = _od_conf.form.check_in; }
	if (_od_conf.form.check_out && typeof _od_conf.form.check_out === "string") { check_out = _od_conf.form.check_out; }
	
	var filled = "";
	
	/* tools form */
	
	var homeURL = "";
	if (prms.url && typeof prms.url === "object" && prms.url.rootUrl && typeof prms.url.rootUrl === "string") {
		homeURL = prms.url.rootUrl;
	}
	
	ordersTools += '<form id="orders_tools_form" class="tools-form">';
	
	if (homeURL) { ordersTools += '<a href="' + homeURL + '#booking_content" target="_blank" rel="noopener" class="tool-item"><i class="icon-plus-circle"></i><span>' + onrLng("Add a reservation") + '</span></a>'; }
	
	if (query) { filled = " " + "filled"; }
	ordersTools += '<label class="tool-item search" aria-label="search"><input id="orders_search" name="search" type="text" value="' + query + '" placeholder="' + onrLng("Search") + '"><span class="input-clear" tabindex="-1" title="' + onrLng("Reset") + '"><small>&#215;</small></span><button title="' + onrLng("Find") + '"><i class="icon-search"></i></button></label>';
	filled = "";
	
	if (range) { filled = " " + "filled"; }
	ordersTools += '<label class="tool-item range onr-field with-checkbox" aria-label="range"><input id="orders_range" name="range" type="text" value="' + range + '" readonly="readonly" placeholder="' + onrLng("Period") + '" class="range"><span class="input-clear" tabindex="-1" title="' + onrLng("Reset") + '"><small>&#215;</small></span></label>';
	filled = "";
	
	if (_od_conf.form.rangeassearch) { checked = " " + 'checked="checked"'; }
	ordersTools += '<label class="tool-item checkbox checked-color checked-blue" aria-label="rangeassearch" title="' + onrLng("The dates of the period are present in the dates of stay") + '"><input type="checkbox" name="rangeassearch" value="1"' + checked + '><span class="check"></span><span><span>' + onrLng("Search mode") + '</span></span></label>';
	checked = "";
	
	if (check_in) { filled = " " + "filled"; }
	ordersTools += '<label class="tool-item check-in date' + filled + '" aria-label="check_in"><input id="orders_check_in" name="check_in" type="text" value="' + check_in + '" placeholder="' + onrLng("Arrival date") + '" class="date" readonly="readonly"><span class="input-clear" tabindex="-1" title="' + onrLng("Reset") + '"><small>&#215;</small></span></label>';
	filled = "";
	
	if (check_out) { filled = " " + "filled"; }
	ordersTools += '<label class="tool-item check-out date' + filled + '" aria-label="check_out"><input id="orders_check_out" name="check_out" type="text" value="' + check_out + '" placeholder="' + onrLng("Departure date") + '" class="date" readonly="readonly"><span class="input-clear" tabindex="-1" title="' + onrLng("Reset") + '"><small>&#215;</small></span></label>';
	filled = "";
	
	if (_od_conf.form.active) { checked = " " + 'checked="checked"'; }
	ordersTools += '<label class="tool-item checkbox checked-color checked-yellow" aria-label="active"><input type="checkbox" name="active" value="1"' + checked + '><span class="check"></span><span><span>' + onrLng("Active") + '</span></span></label>';
	checked = "";
	
	if (_od_conf.form.actual) { checked = " " + 'checked="checked"'; }
	ordersTools += '<label class="tool-item checkbox checked-color checked-purple" aria-label="actual"><input type="checkbox" name="actual" value="1"' + checked + '><span class="check"></span><span><span>' + onrLng("Current orders") + '</span></span></label>';
	checked = "";
	
	var selected = ["","","","",""];
	if (_od_conf.form.status && !isNaN(parseInt(_od_conf.form.status))) {
		selected[parseInt(_od_conf.form.status)] = " " + 'selected="selected"';
	}
	ordersTools += '<label class="tool-item select status" aria-label="status" title="' + onrLng("Order status") + '">';
	ordersTools += '<select name="status" class="status">';
	ordersTools += '<option value="all"' + selected[4] + '>' + onrLng("All") + '</option>';
	ordersTools += '<option value="0"' + selected[0] + '>' + onrLng("Added") + '</option>';
	ordersTools += '<option value="1"' + selected[1] + '>' + onrLng("Confirmed") + '</option>';
	ordersTools += '<option value="2"' + selected[2] + '>' + onrLng("Prepayment has been made") + '</option>';
	ordersTools += '<option value="3"' + selected[3] + '>' + onrLng("Paid") + '</option>';
	ordersTools += '</select>';
	ordersTools += '<span></span>';
	ordersTools += '</label>';
	
	var count = 0;
	if (_od_conf.form.count && parseInt(_od_conf.form.count)) {
		count = _od_conf.form.count;
	}
	
	var part = 0;
	ordersTools += '<input type="hidden" name="part" id="orders_list_part" value="' + part + '">';
	ordersTools += '<input type="hidden" name="count" id="orders_list_count" value="' + count + '">';
	
	ordersTools += '</form>';
	
	var tools = '<div class="onr-orders-tools"><div class="onr-orders-tools-inner">' + ordersTools + '</div><div class="clear"></div></div>';
	var res = '<div class="onr-orders-result-list"></div>';
	var html = '<div class="onr-orders-inner" id="orders_inner">' + tools + res + '</div>';
	$(elem).find(".onr-module-content").eq(0).html(html);
	return true;
}



function onrOrdersToolBtnClick(elem, conf, prms) {
	var form = $(elem).find("form.tools-form").eq(0);
	if (!form.length) { return false; }
	form.find("button").click(function(evt) {
		eventCancel(evt);
	});
	return false;
}



function onrOrdersDashboard(e, data, config, refresh) {
	/*console.log({e:e,d:data,c:config}); /* !!! */
	clearTimeout(_od_conf.updateTimeout);
	if (!$(e).length) { return false; }
	
	if (typeof data !== "object") { data = {}; }
	if (typeof config !== "object") { config = {}; }
	
	var id = false;
	var params = {};
	var formData = {};
	
	if (data.params && typeof data.params === "object") { params = data.params; }
	/*if (config.id && typeof config.id === "string") { id = config.id; }*/
	
	if (config.form && typeof config.form === "object") { formData = config.form; }
	
	var name = false;
	if (config.catalog && typeof config.catalog === "object") {
		if (config.catalog.name &&  typeof config.catalog.name === "string") {
			name = config.catalog.name;
		}
	}
	
	var modules = "modules";
	if (params.catalogs && typeof params.catalogs === "object" && params.catalogs.modules && typeof params.catalogs.modules === "string") {
		 modules = params.catalogs.modules;
	}
	
	if (name && params[modules] && typeof params[modules] === "object" && params[modules][name] && typeof params[modules][name] === "object") {
		if (params[modules][name].form && typeof params[modules][name].form === "object") {
			formData = params[modules][name].form;
		}
	}
	_od_conf.form = formData;
	if (refresh) { formData = getOrdersParams(e, config, params); }
	var init = onrOrdersTools(e, config, params);
	
	onrWaitElement("#orders_inner", function(prm, stat) {
		
		if (stat) { 
			
			$(e).find(".onr-orders-tools").eq(0).find('label input[type="checkbox"]').removeAttr("disabled");
			$(e).find(".onr-orders-tools").eq(0).find("select").removeAttr("disabled");
			$(e).find(".onr-orders-tools").eq(0).find("input").removeAttr("disabled");
			
			onrOrdersToolBtnClick(e, config, params);
			
			onrGetOrdersData(e, config, params, null, function(d, errorTextStatus, errorThrown, p) {
				
				if (errorTextStatus) { 
					console.error(errorTextStatus);
					console.log(d);
					$("#orders_list_quantity").html("");
					if (typeof errorTextStatus === "string") {
						var html = '<div class="onr-msg error"><p>' + onrLng(errorTextStatus) + '...</p></div>';
						$(e).find(".onr-orders-result-list").eq(0).html(html);
					}
					return;
				}
				
				$(e).find(".onr-title").eq(0).find(".refresh-btn").eq(0).removeAttr("disabled");
				$(e).find(".onr-orders-tools").eq(0).find("label button").removeAttr("disabled");
				$(e).find(".onr-orders-tools").eq(0).find(".input-clear").removeAttr("disabled");
				
				onrWaitElement(".onr-orders-parts-nav", function(prm, stat) {
					if (prm.element) {
						prm.element.eq(0).find("button").click(function(evt) {
							if ($(this).attr("disabled")) { return; }
							$(this).attr("disabled", "disabled");
							config.part = 0;
							if ($(this).attr("data-part")) {
								config.part = parseInt($(this).attr("data-part"));
								onrOrdersDashboard(e, data, config, true);
							}
						});
					}
				}, {timeOut:1.2});
				
			}, refresh);
			
			if (_od_conf.update && parseInt(_od_conf.update) > 9999) {
				_od_conf.updateTimeout = setTimeout(function() {
					onrOrdersDashboard(e, data, config, true);
				}, _od_conf.update);
			}
			
			if (!init) { return; }
			
			$(e).find(".onr-title").eq(0).find(".refresh-btn").eq(0).click(function(evt) {
				if ($(this).attr("disabled")) { return; }
				$(this).attr("disabled", "disabled");
				/*console.log(this);*/
				onrOrdersDashboard(e, data, config, true);
			});
			
			$(e).find(".onr-orders-tools").eq(0).find("label button").click(function(evt) {
				if ($(this).attr("disabled")) { return; }
				$(this).attr("disabled", "disabled");
				if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
				config.part = 1;
				onrOrdersDashboard(e, data, config, true);
			});
			
			$(e).find(".onr-orders-tools").eq(0).find('label input[type="checkbox"]').click(function(evt) {
				if ($(this).attr("disabled")) { return; }
				if ($(this).attr("name") == "rangeassearch") {
					if (!$(this).parents("form").eq(0).find('input[name="range"]').val()) { return; }
				}
				$(this).attr("disabled", "disabled");
				setTimeout(function() {
					if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
					config.part = 1;
					onrOrdersDashboard(e, data, config, true);
				});
			});
			
			$(e).find(".onr-orders-tools").eq(0).find(".input-clear").click(function(evt) {
				if (!$(this).parents("label").eq(0).find("input").val()) { return; }
				if ($(this).attr("disabled")) { return; }
				$(this).attr("disabled", "disabled");
				$(this).parents("label").eq(0).removeClass("filled");
				$(this).parents("label").eq(0).find("input").val("");
				$(this).parents("label").eq(0).find("input").attr("disabled", "disabled");
				if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
				if ($(this).parents("label").eq(0).find("input").eq(0).hasClass("range")) {
					$(this).parents("label").eq(0).find("input").eq(0).datepicker("setDate", "");
					$(this).parents("label").eq(0).find("input").eq(0).trigger("change");
				}
				config.part = 1;
				onrOrdersDashboard(e, data, config, true);
			});
			
			$(e).find(".onr-orders-tools").eq(0).find("select.status").change(function(evt) {
				if ($(this).attr("disabled")) { return; }
				$(this).attr("disabled", "disabled");
				if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
				config.part = 1;
				onrOrdersDashboard(e, data, config, true);
			});
			
			$(e).find(".onr-orders-tools").eq(0).find("input.date").datepicker({
				changeYear: true,
				changeMonth: true,
				dateFormat: "dd.mm.yy",
				defaultDate: new Date(),
				beforeShow: function(input, inst) {
					inst.dpDiv.addClass("orders-datepicker");
				},
				onSelect: function(dateText, inst) { 
					/*console.log([dateText, inst]);*/
					if ($(inst.input).attr("disabled")) { return; }
					$(inst.input).attr("disabled", "disabled");
					if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
					config.part = 1;
					onrOrdersDashboard(e, data, config, true);
				}
			}); 
			
			var odp = $("#orders_range").datepicker({
				changeYear: true,
				changeMonth: true,
				dateFormat: "dd.mm.yy",
				defaultDate: new Date(),
				inline:true,
				range: "period",
				numberOfMonths: 1,
				beforeShow: function(input, inst) {
					inst.dpDiv.addClass("orders-datepicker");
					if (!$(input).val()) { 
						odp.datepicker("setDate", ""); 
					} else {
						var r = $(input).val().split(" - ");
						if (r[0] && !r[1]) { 
							/*odp.datepicker("setDate", [r[0], ""]);*/
							$(input).val(r[0]);
							setTimeout(function() {
								var dt = r[0].split(".");
								var day = 0;
								var mon = 0;
								var yea = 0;
								if (dt[0]) { day = parseInt(dt[0]) || 0; }
								if (dt[1]) { mon = parseInt(dt[1]) || 0; }
								if (dt[2]) { yea = parseInt(dt[2]) || 0; }
								inst.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
								inst.dpDiv.find('td[data-month="' + (mon - 1) + '"][data-year="' + yea + '"]:contains("' + day + '")').eq(0).addClass("selected");
							});
						}
						if (r[0] && r[1]) {
							odp.datepicker("setDate", [r[0], r[1]]); 
							$(input).val(r[0] + " - " + r[1]);
							var period = onrOrdersGetPeriod(r[0], r[1], "day", "d.m.y");
							setTimeout(function() {
								var dt1 = r[0].split(".");
								var day1 = 0;
								var mon1 = 0;
								var yea1 = 0;
								if (dt1[0]) { day1 = parseInt(dt1[0]) || 0; }
								if (dt1[1]) { mon1 = parseInt(dt1[1]) || 0; }
								if (dt1[2]) { yea1 = parseInt(dt1[2]) || 0; }
								var dt2 = r[1].split(".");
								var day2 = 0;
								var mon2 = 0;
								var yea2 = 0;
								if (dt2[0]) { day2 = parseInt(dt2[0]) || 0; }
								if (dt2[1]) { mon2 = parseInt(dt2[1]) || 0; }
								if (dt2[2]) { yea2 = parseInt(dt2[2]) || 0; }
								inst.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
								inst.dpDiv.find('td[data-month="' + (mon1 - 1) + '"][data-year="' + yea1 + '"]:contains("' + day1 + '")').eq(0).addClass("selected-start");
								inst.dpDiv.find('td[data-month="' + (mon2 - 1) + '"][data-year="' + yea2 + '"]:contains("' + day2 + '")').eq(0).addClass("selected-end");
								if (period) {
									for(var n in period) {
										var dt = period[n].split(".");
										var day = 0;
										var mon = 0;
										var yea = 0;
										if (dt[0]) { day = parseInt(dt[0]) || 0; }
										if (dt[1]) { mon = parseInt(dt[1]) || 0; }
										if (dt[2]) { yea = parseInt(dt[2]) || 0; }
										inst.dpDiv.find('td[data-month="' + (mon - 1) + '"][data-year="' + yea + '"]:contains("' + day + '")').eq(0).addClass("selected"); 
									}
								}
							}, 60);
						}
					}
				},
				onChangeMonthYear: function(year, month, inst) {
					if (!$(inst.input).val()) { 
						inst.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
					} else {
						var r = $(inst.input).val().split(" - ");
						if (r[0] && !r[1]) { 
							$(inst.input).val(r[0]);
							setTimeout(function() {
								var dt = r[0].split(".");
								var day = 0;
								var mon = 0;
								var yea = 0;
								if (dt[0]) { day = parseInt(dt[0]) || 0; }
								if (dt[1]) { mon = parseInt(dt[1]) || 0; }
								if (dt[2]) { yea = parseInt(dt[2]) || 0; }
								inst.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
								inst.dpDiv.find('td[data-month="' + (mon - 1) + '"][data-year="' + yea + '"]:contains("' + day + '")').eq(0).addClass("selected");
							});
						}
						if (r[0] && r[1]) {
							$(inst.input).val(r[0] + " - " + r[1]);
							var period = onrOrdersGetPeriod(r[0], r[1], "day", "d.m.y");
							setTimeout(function() {
								var dt1 = r[0].split(".");
								var day1 = 0;
								var mon1 = 0;
								var yea1 = 0;
								if (dt1[0]) { day1 = parseInt(dt1[0]) || 0; }
								if (dt1[1]) { mon1 = parseInt(dt1[1]) || 0; }
								if (dt1[2]) { yea1 = parseInt(dt1[2]) || 0; }
								var dt2 = r[1].split(".");
								var day2 = 0;
								var mon2 = 0;
								var yea2 = 0;
								if (dt2[0]) { day2 = parseInt(dt2[0]) || 0; }
								if (dt2[1]) { mon2 = parseInt(dt2[1]) || 0; }
								if (dt2[2]) { yea2 = parseInt(dt2[2]) || 0; }
								inst.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
								inst.dpDiv.find('td[data-month="' + (mon1 - 1) + '"][data-year="' + yea1 + '"]:contains("' + day1 + '")').eq(0).addClass("selected-start");
								inst.dpDiv.find('td[data-month="' + (mon2 - 1) + '"][data-year="' + yea2 + '"]:contains("' + day2 + '")').eq(0).addClass("selected-end");
								if (period) {
									for(var n in period) {
										var dt = period[n].split(".");
										var day = 0;
										var mon = 0;
										var yea = 0;
										if (dt[0]) { day = parseInt(dt[0]) || 0; }
										if (dt[1]) { mon = parseInt(dt[1]) || 0; }
										if (dt[2]) { yea = parseInt(dt[2]) || 0; }
										inst.dpDiv.find('td[data-month="' + (mon - 1) + '"][data-year="' + yea + '"]:contains("' + day + '")').eq(0).addClass("selected"); 
									}
								}
							}, 60);
						}
					}
				},
				onSelect: function(dateText, inst, extensionRange) {
			
					if ($(inst.input).attr("disabled")) { return; }
					if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
					config.part = 1;
					if (!extensionRange) { extensionRange = {}; }
					if (extensionRange.startDateText) {
						$(inst.input).val(extensionRange.startDateText);
					}
					if (extensionRange.endDateText && extensionRange.startDateText && extensionRange.startDateText != extensionRange.endDateText) {
						$(inst.input).val(extensionRange.startDateText + " - " + extensionRange.endDateText);
						$(inst.input).attr("disabled", "disabled");
						$(inst.input).blur();
						if (inst.dpDiv.is(":visible")) {
							inst.dpDiv.stop().fadeOut(180);
							/*inst.dpDiv.remove();*/
						}
						onrOrdersDashboard(e, data, config, true);						
					} 
					$(inst.input).trigger("change");
				}
			});
			
			if ($(e).find(".onr-orders-tools").eq(0).find("select.count").eq(0).length) {
				$(e).find(".onr-orders-tools").eq(0).find("select.count").change(function(evt) {
					if ($(this).attr("disabled")) { return; }
					$(this).attr("disabled", "disabled");
					config.count = 0;
					if ($(this).val()) { config.count = parseInt($(this).val()); }
					if ($("#orders_list_part").length) { $("#orders_list_part").val(1); }
					config.part = 1;
					onrOrdersDashboard(e, data, config, true);
				});
			}
		}
		
	});
	
	return false;
}