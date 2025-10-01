/* Module: Events Calendar | Shaklein Maksim | onriv.com | 07.07.2021 (c) */

var ecParams = {
	time: [],
	years: [90, 30], /* years range, plus and minus */
	onlyone: false /* only one date selected */
};



function onr_ev_close(e, event) {
	$("#onr_ecalendar_dialog").fadeOut(120, function(){ $(this).remove(); });
	$("#onr_ecalendar_back").fadeOut(120, function(){ $(this).remove(); });
	var addBtn = $("#onr_ecalendar").parents("form").eq(0).find(".onr-add-event");
	onrAnimateHide(addBtn.parent(), 180, "fade", function(){ /**/ });
	$("#onr_ecalendar").find('input[type="checkbox"]').prop('checked', false); 
	$("#onr_ecalendar").find("td").removeClass("selected");
	return false;
}



function onr_ev_show_alarms_to_clock() {
	
	if (!ecParams.time) { $("#onr_clock").find(".onr-alarms").remove(); return false; }
	
	var now = getTodayDate();
	var current = [];
	for (var i in ecParams.time) { 
		if (ecParams.time[i] && ecParams.time[i].time && typeof ecParams.time[i].time === "string") { 
			var a = ecParams.time[i].time.split(":");
			var h = 0;
			var m = 0;
			if (a[0]) { h = parseInt(a[0]); }
			if (a[1]) { m = parseInt(a[1]); }
			var time = new Date(now.getFullYear(), now.getMonth(), now.getDate(), h, m, 0);
			if (time > now) {
				current[i] = ecParams.time[i];
			}
		}
	}
	
	var html = "";

	for (var n in current) {
		if (current[n]) {
			var title = "";
			var content = "";
			var time = "";
			if (current[n].time) { time = current[n].time; }
			if (current[n].data && current[n].data.title) { title = current[n].data.title; }
			if (current[n].data && current[n].data.content) { content = current[n].data.content; }
			if (time && title && content) {
				html += '<li><h5><span>' + time + ' - ' + title + '</span></h5><p>' + content + '</p></li>';
			}
		}
	}
	
	if (html) { 
		html = "<ul>" + html + "</ul>";
	} else {
		$("#onr_clock").find(".onr-alarms").remove();
		return false;
	}
	
	if (!$("#onr_clock").find(".onr-alarms").length) {
		$("#onr_clock").append('<div class="onr-alarms"><button><i class="icon-bell-4"></i></button><div class="onr-alarm-list">' + html + '</div></div>');
	} else {
		$("#onr_clock").find(".onr-alarms").find(".onr-alarm-list").html(html);
	}
	
	return false;
}



function onr_ev_delete(e, event) {
	if (!e) { return false; }
	var id = $(e).attr("data-id");
	var dir = $(e).attr("data-dir");
	
	if (!id || !dir) { return false; }
	
	var title = "";
	if ($(e).attr("data-title")) { title = $(e).attr("data-title"); }
	
	var td = $(e).parents("td").eq(0);
	var row = $(e).parents(".onr-table").eq(0);
	if (confirm(onrLng("Delete") + " " + title + "?")) {
		td.find(".event-point").focus();
		var url = "?" + onrNameQuery("rest") + "&event=" + id + "&dir=" + dir + "&delete=1";
		var params = {};
		params.nowait = true;
		getData(url, {}, function(d, p) {
			td.find(".event-point").focus();
			if (d.error) { onrAlert(d.error); return false; }
			if (d.done) {
				row.stop().slideUp(180, function(){ $(this).remove(); });
				onr_ev_get_events();
			}
		}, params, onrError);
	}
	
	return false;
}



function onr_ev_edit(e, event) {
	
	if (!e) { return false; }
	
	$(e).attr("disabled", "disabled");
	
	var id = $(e).attr("data-id");
	var dir = $(e).attr("data-dir");
	
	if (!id || !dir) { return false; }

	var title = "";
	if ($(e).attr("data-title")) { title = $(e).attr("data-title"); }
	
	var url = "?" + onrNameQuery("rest") + "&event=" + id + "&dir=" + dir + "&edit=1";
	var params = {};
	params.nowait = false;
	getData(url, {}, function(d, p) { 
		
		$(e).removeAttr("disabled");
		
		if (d.error) { onrAlert(d.error); return false; }
		
		if (d.result) { onr_ev_event_form(e, event, d.result); } else { onrAlert("Error"); }
		
	}, params, onrError);
	
	return false;
}



function onr_ev_events_to_calendar(id, data) {
	if (!data || data && typeof data !== "object") { return false; }
	if (!data.result || data.result && typeof data.result !== "object") { return false; }
	if (!id || id && typeof id !== "string") { return false; }
	
	var table = $("#" + id).find("table");
	table.find("td").removeClass("event");
	table.find("td").find(".event-data").remove();
	table.find("td").find(".event-point").remove();
	var d = data.result; 
	var timeZone = false;
	if (mainConfig && mainConfig.config && mainConfig.config.timezone) { timeZone = mainConfig.config.timezone; }
	
	var today = getTodayDate();
	var todayDate = today.getFullYear() + "-" + withNull(today.getMonth() + 1) + "-" + withNull(today.getDate());
	
	var events = [];
	
	for (var date in d) {
		if (d[date] && typeof d[date] === "object") {
			
			if (typeof events[date] === "undefined") { events[date] = []; }
			if (typeof events[date]["html"] === "undefined") { events[date]["html"] = ""; }
			if (typeof events[date]["count"] === "undefined") { events[date]["count"] = 0; }
			
			for (var i in d[date]) {
				if (d[date][i]) { 
					
					var eid = false;
					var dir = d[date][i].date;
					var days = false;
					var data = false;
					var author = false;
					var create = false;
					var time = false;
					
					if (d[date][i].id && typeof d[date][i].id === "string") {
						eid = d[date][i].id;
					}
					if (d[date][i].data && typeof d[date][i].data === "object") {
						data = d[date][i].data;
					}
					if (d[date][i].create && typeof d[date][i].create === "number") {
						create = d[date][i].create;
					}
					if (data.time && typeof data.time === "string") {
						time = data.time;
						var addTime = {};
						addTime.time = time;
						addTime.data = data;
						if (date == todayDate) { ecParams.time[eid] = addTime; }
					}
					if (d[date][i].author && typeof d[date][i].author === "object") {
						author = d[date][i].author;
					}
					
					if (data && create && author) {
						var title = "---";
						var content = "---";
						var eventTime = dateFormat(date);
						if (time) { eventTime = eventTime + " " + "<strong>" + time + "&#160;&#160;" + '<i class="icon-bell-4"></i>' + "</strong>"; }
						var authorName = "---";
						if (data.title) { title = data.title; }
						if (data.content) { content = data.content; }
						if (author.name) { authorName = author.name; }
						
						var deleteBtn = '<span class="delete" tabindex="-1" data-id="' + eid + '" data-dir="' + dir + '" data-title="' + title + '" onclick="onr_ev_delete(this, event)" title="' + onrLng("Delete") + '">' + onrLng("Delete") + '</span>';
						
						var editBtn = '<span class="edit" tabindex="-1" data-id="' + eid + '" data-dir="' + dir + '" data-title="' + title + '" data-widget="' + id + '" onclick="onr_ev_edit(this, event)" title="' + onrLng("Edit") + '">' + onrLng("Edit") + '</span>';
						
						events[date]["html"] += '<div class="onr-table">';
						
						events[date]["html"] += '<div class="onr-row title"><div class="onr-cell name"><i class="icon-tag-1" title="' + onrLng("Title") + '"></i><span>' + onrLng("Title") + ':</span></div><div class="onr-cell value"><span>' + title + '</span></div></div>';
						events[date]["html"] += '<div class="onr-row"><div class="onr-cell name"><i class="icon-comment-1" title="' + onrLng("Content") + '"></i><span>' + onrLng("Content") + ':</span></div><div class="onr-cell value content"><span>' + content + '</span></div></div>';
						events[date]["html"] += '<div class="onr-row"><div class="onr-cell name"><i class="icon-megaphone" title="' + onrLng("Date / Time") + '"></i><span>' + onrLng("Date") + ' / ' + onrLng("Time") + ':</span></div><div class="onr-cell value time"><span>' + eventTime + '</span></div></div>';
						events[date]["html"] += '<div class="onr-row info"><div class="onr-cell name"><i class="icon-user-1" title="' + onrLng("Author") + '"></i><span>' + onrLng("Author") + ':</span></div><div class="onr-cell value"><span>' + authorName + '</span></div></div>';
						events[date]["html"] += '<div class="onr-row info"><div class="onr-cell name"><i class="icon-pencil" title="' + onrLng("Created") + '"></i><span>' + onrLng("Created") + ':</span></div><div class="onr-cell value"><span>' + onrUnixDate(create, true, timeZone) + '</span></div></div>';
						if (deleteBtn) {
						events[date]["html"] += '<div class="onr-row tools"><div class="onr-cell name"><i class="icon-cog-1"></i><span></span></div><div class="onr-cell value delete">' + deleteBtn + editBtn + '</div></div>';
						}
						
						events[date]["html"] += '</div>';
						events[date]["count"]++;
					}
				}
			}
		}
	}
	
	for (var dt in events) {
		var td = table.find('td[data-date="' + dt + '"]');
		var html = "";
		if (events[dt] && events[dt]["html"] && td.length) {
			var count = 0;
			if (events[dt]["count"]) { count = events[dt]["count"]; }
			html += '<button class="event-point" onclick="eventCancel(event)"><span class="count">' + count + '</span></button>';
			html += '<div class="event-data">';
			html += '<div class="inner">';
			html += events[dt]["html"];
			html += '</div>';
			html += '</div>';
			
			td.addClass("event");
			td.append(html);
		}
	}
	
	onr_ev_show_alarms_to_clock();
	
	return false;
}


function onr_ev_get_events() {
	var year = false;
	var month = false;
	var today = getTodayDate();
	
	var selectYear = document.getElementById("onr_ecalendar_year");
	var selectMonth = document.getElementById("onr_ecalendar_month"); 
	
	if (selectYear) { year = parseInt(selectYear.value); }
	if (selectMonth) { month = parseInt(selectMonth.value) + 1; }
	var id = $("#onr_ecalendar_id").val();
	
	if (!year || month === false || !id) { return false; }
	
	if (month == (today.getMonth() + 1) && year == today.getFullYear()) { ecParams.time = []; }
	
	var url = "?" + onrNameQuery("rest") + "&events=" + id + "&date=" + year + "-" + withNull(month);
	var params = {};
	params.nowait = true;
	getData(url, {}, function(d, p) {
		onr_ev_events_to_calendar(id, d);
		onr_ev_close();
	}, params, onrError);
	
	return false;
}



function onr_ev_event_form(e, event, data) {
	eventCancel(event);
	
	var formData = false;
	var date = false;
	if (!e || e && typeof e !== "object") { return false; }
	
	if ($(e).attr("disabled")) { return false; }
	
	if (!data) {
		var form = $(e).parents("form").eq(0);
		formData = form.serializeJSON(); 
		$(e).attr("disabled", "disabled");
	}
	
	var titleValue = "";
	var timeValue = "";
	var contentValue = "";
	var forAllValue = 0;
	var evtId = false;
	
	var formTitle = onrLng("Add event");
	var btnText = onrLng("Add");
	
	if (data && typeof data === "object" && data.data && $(e).attr("data-widget") && $(e).attr("data-id")) {
		if (data.days && data.date) {
			formData = {};
			formData.day = data.days;
			formData.id = $(e).attr("data-widget");
			date = data.date;
		}
		btnText = onrLng("Save");
		formTitle = onrLng("Edit");
		evtId = $(e).attr("data-id");
		
		if (data.data.title) { titleValue = data.data.title; }
		if (data.data.time) { timeValue = data.data.time; }
		if (data.data.content) { contentValue = data.data.content; }
		if (data.data.forall) { forAllValue = data.data.forall; }
		
	}
	
	if (!formData || formData && typeof formData !== "object") { return false; }
	
	/*vObj(formData);*/
	var calendarId = setID();
	var fields = "";
	var checkedForAll = "";
	if (forAllValue) {
		checkedForAll = " " + 'checked="checked"';
	}
	
	var datesInfo = "";
	var c = 0;
	if (formData.day) {
		for (var i in formData.day) {
			if (formData.day[i]) {
				c++;
				var sep = ",";
				if (c == arraySize(formData.day)) { sep = ""; }
				datesInfo += '<span>' + onrDate(formData.day[i], "d.m.Y") + sep + '</span>';
			}
		}
	}
	if (datesInfo) { datesInfo = '<div class="onr-dates">' + datesInfo + '</div>'; }
	
	fields += datesInfo;
	
	fields += '<div class="onr-field"><div class="onr-field-title"><span>' + onrLng("Title") + ':</span></div><label class="onr-label"><input type="text" name="title" value="' + titleValue + '" class="onr-input"></label></div>';
	
	fields += '<div class="onr-field"><div class="onr-field-title"><span>' + onrLng("Time") + ':</span></div><label class="onr-label"><input type="text" name="time" value="' + timeValue + '" class="onr-input onr-datepicker" data-format="H:i" autocomplete="off" readonly="readonly" data-fixed="#' + calendarId + '"></label></div>';
	
	fields += '<div class="onr-field"><div class="onr-field-title"><span>' + onrLng("Content") + ':</span></div><label class="onr-label"><textarea name="content" class="onr-textarea">' + contentValue + '</textarea></label></div>';
	
	fields += '<div class="onr-field"><label class="onr-label"><span class="onr-check-title">' + onrLng("For all users") + ':</span><input type="checkbox" name="forall" value="1"' + checkedForAll + '><span class="onr-check"></span></label></div>';
	
	var html = "";
	
	html += '<div id="onr_ecalendar_back" class="onr-back-layer" style="display:none"></div>';
	
	html += '<div id="onr_ecalendar_dialog" class="onr-fields-dialog onr-add-event-dialog" style="display:none">';

	html += '<div class="onr-title">';
	html += '<h4><span>' + formTitle + '</span></h4>';
	html += '<div class="onr-close-dialog" tabindex="-1" onclick="onr_ev_close(this, event)"><i class="icon-cancel"></i></div>';
	html += '</div>';

	html += '<div class="onr-inner">';
	html += '<div class="onr-form">';
	
	html += '<div class="onr-fields">';
	html += '<form id="onr_ecalendar_event_data">' + fields + '</form>';
	html += '</div>';
	
	html += '<div class="onr-add-button">';
	html += '<button id="onr_ecalendar_new_event" class="onr-button onr-apply onr-green"><i class="icon-ok"></i><span>' + btnText + '</span></button>';
	html += '<div class="onr-clear"></div>';
	html += '</div>';
	
	html += '</div>';
	html += '</div>';
	
	html += '<div id="' + calendarId + '" data-name="time" class="onr-fixed-calendar onr-added-calendar"></div>';
	
	html += '</div>';
	
	if (!$("#onr_ecalendar_dialog").length) { 
		$("body").append(html); 
		onrWaitElement($("#onr_ecalendar_dialog"), function() { 
		
			$("#onr_ecalendar_back").stop().fadeIn(150);
			$("#onr_ecalendar_dialog").stop().fadeIn(180);
			onrHoverLight($("#onr_ecalendar_new_event"));
			var time = onrTime();
			if (mainConfig && mainConfig.config && mainConfig.config.time && typeof mainConfig.config.time === "object") { time = mainConfig.config.time; } 
			onrDatePicker($("#onr_ecalendar_dialog").find(".onr-datepicker"), time);
			
			if (getWinSize().w > getWinSize().m) {
				$("#onr_ecalendar_dialog").draggable({
					handle: false,
					distance: 3,
					create: function(event, ui) { $(this).css({cursor:"grab"}); },
					drag: function(event, ui) {},
					start: function(event, ui) {  $(this).css({cursor:"grabbing"}); if (getWinSize().w <= getWinSize().m) { return false; } },
					stop: function(event, ui) { $(this).css({cursor:"grab"}); }
				});
			}
			
		});
	}
	
	$("#onr_ecalendar_new_event").on("click", function() {
		var that = $(this);
		if (that.attr("disabled")) { return false; }
		that.attr("disabled", "disabled");
		var data = $("#onr_ecalendar_event_data").serializeJSON();
		
		var selectYear = document.getElementById("onr_ecalendar_year");
		var selectMonth = document.getElementById("onr_ecalendar_month");
		
		if (!date && selectYear && selectYear.value && selectMonth && selectMonth.value) {
			date = selectYear.value + "-" + withNull(parseInt(selectMonth.value) + 1);
		}
		
		let opt = {};
		opt.method = "POST";
		opt.post = {};
		opt.post["data"] = data;
		opt.post["days"] = formData.day;
		opt.post["date"] = date;
		if (evtId) { opt.post["eventid"] = evtId; }
		opt.post[formData.id] = 1;
		opt.contentType = "application/x-www-form-urlencoded; charset=UTF-8";
		
		var url = "?" + onrNameQuery("rest");
		var params = {};
		params.nowait = false;
		getData(url, opt, function(d, p) {
			setTimeout(function() { that.removeAttr("disabled"); }, 300);
			if (d.error) { onrAlert(d.error, {layer:true}); return false; }
			setTimeout(function() { onr_ev_get_events(); }, 300);
		}, params, onrError);
		
	});
	
	return false;
}


function onr_ev_select_day(e, event) {
	var td = $(e).parents("td").eq(0);
	var table = td.parents("table").eq(0);
	var allCheck = table.find('input[type="checkbox"]');
	var allTd = table.find("td");
	var checked = table.find('input[type="checkbox"]:checked');
	var day = parseInt(td.attr("data-date"));
	var month = parseInt(td.attr("data-month")) - 1;
	var year = parseInt(td.attr("data-year"));
	
	
	if (ecParams.onlyone) { 
		var that = $(e);
		allCheck.not(that).prop("checked", false); 
		allTd.not(td).removeClass("selected"); 
	}
	
	if ($(e).is(":checked")) { td.addClass("selected"); } else { td.removeClass("selected"); }
	
	var date = new Date(year, month, day);
	
	var addBtn = table.parents("form").eq(0).find(".onr-add-event");
	
	if (checked.length) {
		/*addBtn.stop().slideDown(120);*/
		if (addBtn.parent().is(":hidden")) {
			addBtn.removeAttr("disabled");
			onrAnimateAdd(addBtn.parent(), 180, "fade", function(){ addBtn.removeAttr("disabled"); });
		}
	} else {
		/*addBtn.stop().slideUp(120);*/
		onrAnimateHide(addBtn.parent(), 180, "fade", function(){ addBtn.attr("disabled", "disabled"); });
	}

	return false;
}


function onr_init_ecalendar(data, currentYear, currentMonth, today) {
	
	if (!today) { today = new Date(); }
	if (typeof currentMonth !== "number") { currentMonth = today.getMonth(); }
	if (!currentYear) { currentYear = today.getFullYear(); }

	onr_show_ecalendar(currentMonth, currentYear, today);

	return false;
}


function generate_year_range(start, end) {
	var years = "";
	for (var year = start; year <= end; year++) {
	  years += "<option value='" + year + "'>" + year + "</option>";
	}
	return years;
}


function onr_show_ecalendar(month, year, today) {
	
	if (!today) { today = new Date(); }
	
	var selectYear = document.getElementById("onr_ecalendar_year");
	var selectMonth = document.getElementById("onr_ecalendar_month");

	var createYear = generate_year_range((today.getFullYear() - ecParams.years[0]), (today.getFullYear() + ecParams.years[1]));
	
	if (document.getElementById("onr_ecalendar_year")) { document.getElementById("onr_ecalendar_year").innerHTML = createYear; } 

	var calendar = document.getElementById("onr_ecalendar");
	var lang = calendar.getAttribute("data-lang"); 
	if (!lang) { lang = "en"; } /*lang = "en";*/
	var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
	var days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
	
	var firstDayMondayLang = ["ru","by","am","kz","az","md","uz","tj","kg","tm","ge","ua"];
	/* first day Monday */
	var firstWeekDay = 0;
	if (inArray(lang, firstDayMondayLang)) { firstWeekDay = 1; }
	
	var daysNames = [];
	for (var d = 0; d < 7; d++) {
		var dt = new Date()
		dt.setDate(dt.getDate() + d);
		var nameD = new Intl.DateTimeFormat(lang, {weekday: "short"}).format(dt);
		nameD = nameD[0].toUpperCase() + nameD.slice(1);
		var nd = dt.getUTCDay();
		if (firstWeekDay == 1 && nd == 0) { nd = 7; } /* first day Mon */
		daysNames[nd] = nameD;
	}
	if (daysNames[1]) { days = daysNames; }

	var monthsNames = [];
	for (var m = 0; m < 12; m++) {
		var mt = new Date();
		mt.setDate(1);
		mt.setMonth(m);
		var nameM = new Intl.DateTimeFormat(lang, {month: "long"}).format(mt);
		nameM = nameM[0].toUpperCase() + nameM.slice(1);
		var n = mt.getUTCMonth();
		monthsNames[n] = nameM;
	}
	if (monthsNames[0]) { months = monthsNames; }
	
	var dayHeader = "<tr>";
	for (day in days) {
		weekEndClassName = "";
		if (day == 0 || day == 6 || day == 7) { weekEndClassName = " " + 'class="weekend"'; }
		var dayNum = day;
		if (firstWeekDay == 1 && day == 7) { dayNum = 0; }
		dayHeader += '<th data-days="' + dayNum + '"' + weekEndClassName + '><span>' + days[day] + '</span></th>';
	}
	dayHeader += "</tr>";

	document.getElementById("onr_ecalendar_thead").innerHTML = dayHeader;
	
	var monthAndYear = document.getElementById("onr_ecalendar_month_year");
	
	var firstDay = new Date(year, month).getUTCDay();
	if (firstWeekDay === 0) { firstDay = firstDay + 1; }
	
	var tbl = document.getElementById("onr_ecalendar_body");

	tbl.innerHTML = "";

	if (monthAndYear) { monthAndYear.innerHTML = "<span>" + months[month] + " " + year + "</span>"; }
	selectYear.value = year;
	selectMonth.value = month;

	// creating all cells
	var date = 1;
	
	for (var i = 0; i < 6; i++) {
		var row = document.createElement("tr");

		for (var j = 0; j < 7; j++) {
			
			if (i == 0 && j < firstDay) {
				
				cell = document.createElement("td");
				cellText = document.createTextNode("");
				cell.appendChild(cellText);
				row.appendChild(cell);
				
			} else if (date > daysInMonth(month, year)) {
				
				break;
				
			} else {
				var d = date;
				var m = month + 1;
				var y = year;
				var tdDate = new Date(y, (m - 1), d, 23, 59, 59);
				var disabled = "";
				cell = document.createElement("td");
				cell.setAttribute("data-day", d);
				cell.setAttribute("data-month", m);
				cell.setAttribute("data-year", y);
				cell.setAttribute("data-date", y + '-' + withNull(m) + '-' + withNull(d));
				cell.setAttribute("data-month_name", months[month]);
				cell.className = "date-event";
				
				if (tdDate < today) {
					cell.className = "date-event past";
					disabled = " " + 'disabled="disabled"';
				}
				
				if (date === today.getDate() && year === today.getFullYear() && month === today.getMonth()) {
					cell.className = "date-event today";
				}
				
				cell.innerHTML = '<label tabindex="-1"><input type="checkbox" name="day[' + y + '-' + withNull(m) + '-' + withNull(d) + ']" value="' + y + '-' + withNull(m) + '-' + withNull(d) + '" onclick="onr_ev_select_day(this,event)"' + disabled + '><span>' + withNull(d) + '</span></label>';

				row.appendChild(cell);
				date++;
			}
		}

		if (row.innerHTML) { tbl.appendChild(row); }
	}
	
	var addBtn = $(calendar).parents("form").eq(0).find(".onr-add-event");
	onrAnimateHide(addBtn.parent(), 180, "fade", function(){ /**/ });
	addBtn.attr("disabled", "disabled");
	
	return false;
}

function daysInMonth(iMonth, iYear) {
	return 32 - new Date(iYear, iMonth, 32).getDate();
}

function onr_ecalendar_check_year(currentYear, today) {
	if (!currentYear) { return false; }
	if (!today) { today = getTodayDate(); }
	if (currentYear < today.getFullYear() - ecParams.years[0]) { 
		document.getElementById("onr_ecalendar_year").value = today.getFullYear() - ecParams.years[0];
		return false; 
	}
	if (currentYear > today.getFullYear() + ecParams.years[1]) { 
		document.getElementById("onr_ecalendar_year").value = today.getFullYear() + ecParams.years[1];
		return false; 
	}
	return true;
}

function onr_ecalendar_next(event) {
	var currentYear = parseInt(document.getElementById("onr_ecalendar_year").value);
	var currentMonth = parseInt(document.getElementById("onr_ecalendar_month").value);
	currentYear = (currentMonth === 11) ? currentYear + 1 : currentYear;
	currentMonth = (currentMonth + 1) % 12;
	var today = getTodayDate();
	if (!onr_ecalendar_check_year(currentYear, today)) { return false; }
	onr_show_ecalendar(currentMonth, currentYear, today);
	onr_ev_get_events();
	return false;
}

function onr_ecalendar_previous(event) {
	var currentYear = parseInt(document.getElementById("onr_ecalendar_year").value);
	var currentMonth = parseInt(document.getElementById("onr_ecalendar_month").value);
	currentYear = (currentMonth === 0) ? currentYear - 1 : currentYear;
	currentMonth = (currentMonth === 0) ? 11 : currentMonth - 1;
	var today = getTodayDate();
	if (!onr_ecalendar_check_year(currentYear, today)) { return false; }
	onr_show_ecalendar(currentMonth, currentYear, today);
	onr_ev_get_events();
	return false;
}

function onr_ecalendar_jump(event) {
	var currentYear = parseInt(document.getElementById("onr_ecalendar_year").value);
	var currentMonth = parseInt(document.getElementById("onr_ecalendar_month").value);
	var today = getTodayDate();
	if (!onr_ecalendar_check_year(currentYear, today)) { return false; }
	onr_show_ecalendar(currentMonth, currentYear, today);
	onr_ev_get_events();
	return false;
}


function onr_ecalendar_render(e, data) {
	var lang = "en";
	if (mainConfig && mainConfig.config && mainConfig.config.language && typeof mainConfig.config.language === "string") {
		lang = mainConfig.config.language;
	}
	var id = $(e).attr("id");
	var html = "";
	
	var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
	var monthsNames = [];
	var mt = new Date();
	for (var m = 0; m < 12; m++) {
		mt.setDate(1);
		mt.setMonth(m);
		var nameM = new Intl.DateTimeFormat(lang, {month: "long"}).format(mt);
		nameM = nameM[0].toUpperCase() + nameM.slice(1);
		var n = mt.getMonth();
		monthsNames[n] = nameM;
	}
	if (monthsNames[0]) { months = monthsNames; }
	var monthsOptions = "";
	for (var i in months) {
		monthsOptions += '<option value="' + i + '">' + months[i] + '</option>';
	}
	
	
	html +=   '<div class="container-calendar">';
	
    html +=       '<div class="button-container-calendar">';
    html +=           '<button id="onr_ecalendar_previous" onclick="onr_ecalendar_previous(event)"><span class="icon-left-open-big"></span></button>';
	
	/*html +=       	  '<h3 id="onr_ecalendar_month_year"></h3>';*/
	
	/* selects top */
	html += 		  '<div class="change-year-month"><p>';
	html +=           '<label class="change-month"><select id="onr_ecalendar_month" name="month" onchange="onr_ecalendar_jump(event)">' + monthsOptions + '</select></label>';
	html +=           '<label class="change-year"><select id="onr_ecalendar_year" name="year" onchange="onr_ecalendar_jump(event)"></select></label>'; 
	html += 			'</p></div>';
	/* selects top */
	
    html +=           '<button id="onr_ecalendar_next" onclick="onr_ecalendar_next(event)"><span class="icon-right-open-big"></span></button>';
    html +=       '</div>';
   
	html +=   '<form id="onr_ecalendar_form">';
	
	html +=       '<div class="table-calendar-outer">';
    html +=       	'<table class="table-calendar" id="onr_ecalendar" data-lang="' + lang + '">';
    html +=           	'<thead id="onr_ecalendar_thead"></thead>';
    html +=           	'<tbody id="onr_ecalendar_body"></tbody>';
    html +=      	'</table>';
	html +=       '</div>';
	
    /* selects bottom
    html +=       '<div class="footer-container-calendar">';
    html +=           '<label class="change-year"><select id="onr_ecalendar_year" name="year" onchange="onr_ecalendar_jump(event)"></select></label>'; 
	html +=           '<label class="change-month"><select id="onr_ecalendar_month" name="month" onchange="onr_ecalendar_jump(event)">' + monthsOptions + '</select></label>';
	html +=       	  '<div class="onr-clear"></div>';	
    html +=       '</div>';
	*/ 
	
	html +=   '<input id="onr_ecalendar_id" type="hidden" name="id" value="' + id + '">';
	
	html +=       '<div class="onr-calendar-button-area" style="display:none"><button class="onr-add-event onr-button onr-blue" tabindex="-1" onclick="onr_ev_event_form(this,event)"><i class="icon-bell-4"></i><span>' + onrLng("Add event") + '</span></button><div class="onr-clear"></div><div>';
	
	html +=   '</form>';
	
    html +=   '</div>';
	
	if (!$(e).find("#onr_ecalendar").length) { $(e).find(".widget-content").html(html); }
	
	return false;
}



function onr_ev_alarm_off(e, event) {
	$("#onr_alarm").remove();
	if (e) { 
		onrCloseDialog(e, event); 
		if ($(e).attr("data-event")) {
			ecParams.time[$(e).attr("data-event")] = false;
			onr_ev_show_alarms_to_clock();
		}
	}
	return false;
}



function onr_ev_alarm(data, id) {
	if (!data) { return false; }
	var sound = '';
	if (ecParams && ecParams.catalog) {
		sound = '<audio id="onr_alarm" src="' + ecParams.catalog + '/sound/message.mp3" autoplay="autoplay" loop="loop" style="display:none"></audio>';
	}
	
	var title = data.title + " - " + data.time;
	var message = data.content;
	
	
	if (title && message) {
		
		onrCloseDialog(false, false, {noremoveback:true});
		
		var attrBtnNoRemoveBack = "";
		if ($("#onr_ecalendar_dialog").length) { attrBtnNoRemoveBack = " " + 'data-layer="1"'; }
		
		var dialog = {};
		dialog.id = "alarm_message";
		dialog.status = "message";
		dialog.title = title;
		dialog.subTitle = message;
		dialog.icon = "icon-bell-4";
		dialog.button = '<button class="onr-button onr-close onr-cancel" data-event="' + id + '"' + attrBtnNoRemoveBack + ' onclick="onr_ev_alarm_off(this,event)"><i class="icon-cancel"></i><span>' + onrLng("Off") + '</span></button>';
		dialog.message = "";
		dialog.nolng = true;
		dialog.back = true;
		onrDialog(dialog, false);
		
		if (!$("#onr_alarm").length) { $("body").append(sound); }
	
	}
	
	setTimeout(function(){ onr_ev_alarm_off($("#alarm_message").find(".onr-close").eq(0)); }, 45000);
	
	return false;
}



var onr_ev_alarm_timer = null;

function onr_ev_check_time() { 
	clearInterval(onr_ev_alarm_timer); 
	if (!ecParams.time) { return false; } 
	var c = 0;
	onr_ev_alarm_timer = setInterval(function(){ 
		
		var time = {};
		time.hours = new Date().getHours();
		time.minutes = new Date().getMinutes();
		time.seconds = new Date().getSeconds();
		if (mainConfig && mainConfig.config && mainConfig.config.time && typeof mainConfig.config.time === "object") { time = mainConfig.config.time; } 
		var sTime = withNull(time.hours) + ":" + withNull(time.minutes);
		
		for (var i in ecParams.time) {
			if (ecParams.time[i] && ecParams.time[i].time && ecParams.time[i].time == sTime && time.seconds < 3) { 
				c++;
				if (c == 1) { onr_ev_alarm(ecParams.time[i].data, i); }
				break; 
			}
		}
	
	}, 1000);
	
	return false;
}



function onrEventCalendar(e, params, data) {
	if (!e || e && typeof e !== "object") { return false; }
	
	if (data && data.catalog && data.catalog.path) { ecParams.catalog = data.catalog.path; }
	
	var year = false;
	var month = false;
	var today = getTodayDate(); /*console.log(today);*/
	
	var selectYear = document.getElementById("onr_ecalendar_year");
	var selectMonth = document.getElementById("onr_ecalendar_month"); 
	
	if (selectYear) { year = parseInt(selectYear.value); }
	if (selectMonth) { month = parseInt(selectMonth.value); }
	
	onr_ecalendar_render(e, params);
	
	onrWaitElement($(e).find("#onr_ecalendar"), function(p, status) {
		
		if (status) { 
			onr_init_ecalendar(params, year, month, today); 
			onr_ev_get_events();
			onrHoverLight($(e).find(".onr-button"));
		}
	
	}, {});
	
	onr_ev_check_time();
	
	return false;
}