'use strict';



var _roomswconf = {};
_roomswconf.update = 180000;
_roomswconf.updateTimeout = null;
_roomswconf.wait = false;
_roomswconf.init = false;
_roomswconf.last = 0;



function onrRoomsIsDate(dateStr) {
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

function onrRoomsDisplayDate(date, format) {
	var time = false;
	if (date && typeof date === "string") {
		var t = date.split(" ");
		if (t[1] && t[1].indexOf(":") > 0) { time = true; }
	}
	if (typeof date === "object") { time = true; }
	if (isNumeric(date)) { date = parseInt(date) || false; time = true; }
	if (isString(date)) { date = onrRoomsIsDate(date) || false; }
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



function onrRoomsGetPeriod(start, end, step, format) {
	if (isString(start)) { 
		start = onrRoomsIsDate(start);
	} else {
		if (!isInteger(start) || isInteger(start) && start <= 0) {
			if (typeof start !== "object") { return []; }
			if (typeof start.getDate !== "function" || typeof start.getTime !== "function") { return []; }
		}
	}
	if (isString(end)) { 
		end = onrRoomsIsDate(end);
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
			arr.push(onrRoomsDisplayDate(new Date(dt), format));
		} else {
			arr.push(new Date(dt));
		}
	}
	return arr;
}



function onrGetRoomsParams(e) {
	var res = {};
	var form = $(e).find("form").eq(0);
	if (form.length) { res = form.serializeJSON(); } 
	return res;
}



function onrRoomsData(e, data, config, func) {
	var prm = onrGetRoomsParams(e); /*console.log(prm);*/
	var date = "";
	if (prm.date) { date = "&date=" + prm.date; }
	var url = "?rooms_rest=1" + date;
	var opt = {};
	opt.method = "GET";
	var params = {};
	params.nowait = true;
	getData(url, opt, function(d, p) {
		if (func && typeof func === "function") { func(d); }
	}, params, func);
	return false;
}



function onrDataOrdersRooms(orders, rooms, config) {
	var res = [];
	var orderRooms = {};
	
	var rooms_cell = "rooms";
	var quantity_cell = "quantity";
	var title_cell = "title";
	var range_cell = "booking_range";
	
	if (config && typeof config === "object") {
		if (config.cells && typeof config.cells === "object") {
			if (config.cells.rooms && isData(config.cells.rooms)) { rooms_cell = config.cells.rooms; }
			if (config.cells.quantity && isData(config.cells.quantity)) { quantity_cell = config.cells.quantity; }
			if (config.cells.title && isData(config.cells.title)) { title_cell = config.cells.title; }
			if (config.cells.booking_range && isData(config.cells.booking_range)) { range_cell = config.cells.booking_range; }
		}
	}

	if (orders && typeof orders === "object") {
		var rms = null;
		var range = "";
		for (var o in orders) {
			if (orders[o] && typeof orders[o] === "object") {
				if (orders[o][rooms_cell] && typeof orders[o][rooms_cell] === "object") { rms = orders[o][rooms_cell]; }
				if (orders[o][range_cell] && typeof orders[o][range_cell] === "string") { range = orders[o][range_cell]; }
				if (rms) {
					for (var i in rms) {
						if (rms[i] && isData(rms[i])) {
							if (typeof orderRooms[rms[i]] === "undefined") {
								orderRooms[rms[i]] = {count:1, range:[range]};
							} else {
								orderRooms[rms[i]].count++;
								orderRooms[rms[i]].range.push(range);
							}
						}
					}
				}
			}
			rms = null;
			range = "";
		}
	}
	
	/*console.log(orderRooms);*/
	
	if (rooms && typeof rooms === "object") {
		var quantity = 0;
		var left = 0;
		var book = 0;
		var roomId = false;
		var roomTitle = "";
		var dates = null;
		for (var r in rooms) {
			if (rooms[r] && typeof rooms[r] === "object") {
				if (rooms[r].id && isData(rooms[r].id)) { roomId = rooms[r].id; }
				if (rooms[r][quantity_cell] && !isNaN(parseInt(rooms[r][quantity_cell]))) { quantity = parseInt(rooms[r][quantity_cell]); }
				if (roomId && orderRooms[roomId]) {
					if (orderRooms[roomId].count) { book = orderRooms[roomId].count; }
					if (orderRooms[roomId].range) { dates = orderRooms[roomId].range; }
					left = quantity - book;
					
					if (left < 0) { left = 0; }
					if (book > quantity) { book = quantity; }
					/* !!! */
				} else {
					left = quantity;
				}
				if (rooms[r][title_cell]) { roomTitle = strTranslate(rooms[r][title_cell]); }
				if (!roomTitle) { roomTitle = onrLng("No value"); }
				res.push({id:roomId, title:roomTitle, left:left, book:book, quantity:quantity/*, dates:dates*/});
			}
			quantity = 0;
			left = 0;
			book = 0;
			roomId = false;
			roomTitle = "";
			dates = "";
		}
	}
	
	return res;
}



function onrRoomsListHtml(e, stat, data, config) {
	if (!e || e && !$(e).length) { return false; }
	/*console.log(config);*/
	/*console.log(stat);*/
	var cellName = function(n) {
		if (n == "left") { return onrLng("Rooms left"); }
		if (n == "book") { return onrLng("Rooms booked"); }
		if (n == "quantity") { return onrLng("Rooms total"); }
		return onrLng(n);
	};
	var prefix = "";
	if (config.prefix && isData(config.prefix)) { prefix = config.prefix; }
	var table = "";
	if (config.tables && typeof config.tables === "object" && config.tables.rooms && isData(config.tables.rooms)) { table = prefix + config.tables.rooms; }
	
	var attr = "";
	var tcls = "";
	var html = "";
	var top = "";
	var row = "";
	var cls = "";
	var id = "";
	var dts = "";
	for (var i in stat) {
		if (stat[i] && typeof stat[i] === "object") {
			if (stat[i].id && isData(stat[i].id)) { id = stat[i].id; }
			if (i == 0) {
				for (var name in stat[i]) {
					if (name != "id") { top += '<th class="' + name + '"><span>' + cellName(name) + ':</span></th>'; }
				}
			}
			for (var n in stat[i]) {
				if (n == "title" && id && table) { 
					attr = " " + 'data-id="' + id + '" data-table="' + table + '" data-title="' + stat[i][n] + '" tabindex="-1" onclick="onrGetItem(this, event, false, false, false, false)"';
					/*tcls = " onr-item onr-get";*/
				}
				if (n == "left" && stat[i][n] == 1) { cls = " " + "notice"; }
				if (n == "left" && stat[i][n] == 0) { cls = " " + "empty"; }
				if (n == "left" && stat[i][n] < 0) { cls = " " + "error"; }
				if (n != "id") {
					if (n == "dates") {
						if (stat[i][n] && typeof stat[i][n] === "object") {
							for (var j in stat[i][n]) {
								if (stat[i][n][j] && typeof stat[i][n][j] === "string") {
									dts += '<p>' + stat[i][n][j] + '</p>'; 
								}
							}
						}
						if (!dts) { dts = "-"; }
						row += '<td class="' + n + tcls + '"' + attr + '><span>' + dts + '</span></td>'; 
					} else {
						row += '<td class="' + n + tcls + '"' + attr + '><span>' + stat[i][n] + '</span></td>'; 
					}
				}
				attr = "";
				tcls = "";
				dts = "";
			}
		}
		if (row) { html += '<tr class="row' + cls + '">' + row + '</tr>'; }
		row = "";
		cls = "";
		id = "";
		attr = "";
		tcls = "";
		dts = "";
	}
	if (top) { top = '<tr class="row">' + top + '</tr>'; }
	if (html) { 
		html = '<table class="rooms-table">' + top + html + '</table>'; 
	} else {
		html = '<div class="onr-msg warning"><p>' + onrLng("No data") + '...</p></div>';
	}
	$(e).find(".onr-rooms-list").eq(0).html(html);
	return false;
}



function onrRoomsShowUpdate(e, data, config) {
	_roomswconf.wait = false;
	clearTimeout(_roomswconf.updateTimeout);
	if (_roomswconf.last && Date.now() < _roomswconf.last + _roomswconf.update - 1) {
			if (_roomswconf.update && parseInt(_roomswconf.update) > 9999) {
			_roomswconf.updateTimeout = setTimeout(function() {
				onrRoomsShowUpdate(e, data, config);
			}, _roomswconf.update);
		}
		return false;
	}
	if (_roomswconf.update && parseInt(_roomswconf.update) > 9999) {
		_roomswconf.updateTimeout = setTimeout(function() {
			onrRoomsShow(e, data, config, true);
		}, _roomswconf.update);
	}
	return false;
}



function onrRoomsDatePicker(e, data, config) {
	var inp = $("#stat_rooms_date");
	var d = new Date();
	var rdp = inp.datepicker({
		changeYear: true,
		changeMonth: true,
		dateFormat: "dd.mm.yy",
		defaultDate: d,
		range: "period",
		numberOfMonths: 1,
		beforeShow: function(input, dp) {
			dp.dpDiv.addClass("orders-datepicker");
			if (!$(input).val()) {
				rdp.datepicker("setDate", "");
			} else {
				var r = $(input).val().split(" - ");
				if (r[0] && !r[1]) { 
					/*rdp.datepicker("setDate", [r[0], ""]);*/
					$(input).val(r[0]);
					setTimeout(function() {
						var dt = r[0].split(".");
						var day = 0;
						var mon = 0;
						var yea = 0;
						if (dt[0]) { day = parseInt(dt[0]) || 0; }
						if (dt[1]) { mon = parseInt(dt[1]) || 0; }
						if (dt[2]) { yea = parseInt(dt[2]) || 0; }
						dp.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
						dp.dpDiv.find('td[data-month="' + (mon - 1) + '"][data-year="' + yea + '"]:contains("' + day + '")').eq(0).addClass("selected");
					});
				}
				if (r[0] && r[1]) { 
					rdp.datepicker("setDate", [r[0], r[1]]);
					$(input).val(r[0] + " - " + r[1]);
					var period = onrRoomsGetPeriod(r[0], r[1], "day", "d.m.y");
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
						dp.dpDiv.find("td").removeClass("selected selected-start selected-end ui-datepicker-current-day");
						dp.dpDiv.find('td[data-month="' + (mon1 - 1) + '"][data-year="' + yea1 + '"]:contains("' + day1 + '")').eq(0).addClass("selected-start");
						dp.dpDiv.find('td[data-month="' + (mon2 - 1) + '"][data-year="' + yea2 + '"]:contains("' + day2 + '")').eq(0).addClass("selected-end");
						if (period) {
							for(var n in period) {
								var dt = period[n].split(".");
								var day = 0;
								var mon = 0;
								var yea = 0;
								if (dt[0]) { day = parseInt(dt[0]) || 0; }
								if (dt[1]) { mon = parseInt(dt[1]) || 0; }
								if (dt[2]) { yea = parseInt(dt[2]) || 0; }
								dp.dpDiv.find('td[data-month="' + (mon - 1) + '"][data-year="' + yea + '"]:contains("' + day + '")').eq(0).addClass("selected"); 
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
					var period = onrRoomsGetPeriod(r[0], r[1], "day", "d.m.y");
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
		onSelect: function(dateText, dp, range) {
			/*console.log(dp.input);*/
			if ($(dp.input).attr("data-disabled") || !$(dp.input).val()) { return; }
			if (!range) { range = {}; } /*console.log(range.startDateText + " == " + range.endDateText);*/
			var r = $(dp.input).val().split(" - ");
			if (range.endDateText && range.startDateText && range.startDateText != range.endDateText) {
				$(dp.input).val(range.startDateText + " - " + range.endDateText);
				$(dp.input).attr("data-disabled", "1");
				if (dp.dpDiv.is(":visible")) {
					dp.dpDiv.stop().fadeOut(180);
				}
				onrRoomsShow(e, data, config, true);
			}
		},
		onClose: function(dateText, dp) {
			if ($(dp.input).attr("data-disabled") || !$(dp.input).val()) { return; }
			var r = $(dp.input).val().split(" - ");
			if (r[0] && !r[1]) {
				$(dp.input).val(r[0]);
				$(dp.input).attr("data-disabled", "1");
				rdp.datepicker("setDate", r[0]);
				onrRoomsShow(e, data, config, true);
				return;
			}
		}
	});
	return false;
}



function onrRoomsShow(e, data, config, refresh) {
	if (_roomswconf.wait) { return false; }
	
	var d = new Date();
	var date = withNull(d.getDate()) + "." + withNull(d.getMonth() + 1) + "." + d.getFullYear();
	
	if (!$(e).find(".onr-rooms-tools").length) {
		
		var tools = '<div id="stat_rooms_tools" class="onr-rooms-tools">';
		tools += '<form id="stat_rooms_form">';
		
		tools += '<span class="label-title"><i class="icon-calendar"></i><span>' + onrLng("Date") + '/' + onrLng("Period") + ':</span></span>';
		tools += '<label class="tool-item date" aria-label="date"><input id="stat_rooms_date" name="date" type="text" value="' + date + '" placeholder="' + onrLng("Date") + '/' + onrLng("Period") + '" class="date-range" readonly="readonly"><span class="date-reset reset" tabindex="-1" title="' + onrLng("Today") + '"><small>&#215;</small></span></label>';
		
		tools += '</form>';
		tools += '</div>';
		
		var list = '<div id="stat_rooms_list" class="onr-rooms-list"></div>';
		
		$(e).find(".onr-module-content").eq(0).html(tools + list);
		
		onrWaitElement("#stat_rooms_tools", function(prm, stat) {
			if (stat) {
				onrRoomsDatePicker(e, data, config);
				$(e).find(".onr-rooms-tools").eq(0).find(".reset").click(function(evt) {
					if ($(this).attr("disabled")) { return; }
					$(this).attr("disabled", "disabled");
					$(this).parents("label").eq(0).find("input").val("");
					if ($(this).parents("label").eq(0).find("input").eq(0).attr("name") == "date") {
						$(this).parents("label").eq(0).find("input").eq(0).datepicker("setDate", "");
						$(this).parents("label").eq(0).find("input").eq(0).val(date);
						$(this).parents("label").eq(0).find("input").eq(0).trigger("change");
					}
					$(this).parents("label").eq(0).find("input").attr("disabled", "disabled");
					/*console.log(onrGetRoomsParams(e));*/
					setTimeout(function() { onrRoomsShow(e, data, config, true); });
				});
				
			}
		});
	}
	
	if (!$(e).find(".wait").length) {
		var wait = '<div id="rooms_wait" class="wait"><i class="icon-spin3 animate-spin"></i></div>';
		$(e).append(wait); 
	}
	
	_roomswconf.wait = true;
	clearTimeout(_roomswconf.updateTimeout);
	
	onrRoomsData(e, data, config, function(d, errorTextStatus, errorThrown, p) {
		/*console.log(d);*/
		mainConfig.displayUpdate = false;
		
		var value = "";
		if (d && typeof d === "object") {
			if (d.config && typeof d.config === "object") {
				if (d.config.date && typeof d.config.date === "string") { value = d.config.date; } /*console.log(value);*/
			}
		}
		
		$(e).find(".onr-rooms-tools").eq(0).find("input").removeAttr("disabled");
		$(e).find(".onr-rooms-tools").eq(0).find('input[name="date"]').eq(0).val(value);
		$(e).find(".onr-rooms-tools").eq(0).find(".reset").removeAttr("disabled");
		
		onrRoomsShowUpdate(e, data, config);
		_roomswconf.last = Date.now();
		
		$("#rooms_wait").stop().fadeOut(120, function(){ $(this).remove(); });
		
		$(e).find(".onr-rooms-tools").eq(0).find("input.date-range").removeAttr("data-disabled");
		
		if (errorTextStatus) {
			console.error(errorTextStatus);
			console.log(d);
			if (typeof errorTextStatus === "string") {
				/* show error */
				var html = '<div class="onr-msg error"><p>' + errorTextStatus + '...</p></div>';
				$(e).find(".onr-rooms-list").eq(0).html(html);
			}
			return false;
		}
		if (!d || typeof d !== "object") {
			/* show error */
			var html = '<div class="onr-msg error"><p>' + onrLng("Error") + '...</p></div>';
			$(e).find(".onr-rooms-list").eq(0).html(html);
			return false;
		}
		var orders = null;
		var rooms = null;
		var config = {};
		if (d.orders && typeof d.orders === "object") { orders = d.orders; }
		if (d.rooms && typeof d.rooms === "object") { rooms = d.rooms; }
		if (d.config && typeof d.config === "object") { config = d.config; }
		var stat = onrDataOrdersRooms(orders, rooms, config);
		/*console.log(stat);*/
		onrRoomsListHtml(e, stat, data, config);
	});
	return false;
}



function onrRoomsInit(e, data, config, update) {
	_roomswconf.init = true;
	if (_roomswconf.wait) { return false; }
	if (_roomswconf.updateTimeout) { clearTimeout(_roomswconf.updateTimeout); }
	onrRoomsShow(e, data, config);
	return false;
}



function onrRoomsDashboard(e, data, config, update) {
	/*console.log({e:e,d:data,c:config});*/
	if (_roomswconf.init && mainConfig.displayUpdate) { return false; }
	_roomswconf.init = update;
	onrRoomsInit(e, data, config, update);
	return false;
}