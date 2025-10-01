function onrPDtoInt(v, d) {
	if (!isNumeric(d)) { d = 0; }
	v = parseInt(v);
	if (!v) { v = d; }
	return v;
}



function onrPDdisplayDate(date, format) {
	var time = false;
	if (date && typeof date === "string") {
		var t = date.split(" ");
		if (t[1] && t[1].indexOf(":") > 0) { time = true; }
	}
	if (typeof date === "object") { time = true; }
	if (isNumeric(date)) { date = parseInt(date) || false; time = true; }
	if (isString(date)) { date = onrPDisDate(date) || false; }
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



function onrPDisDate(dateStr) {
	if (isInteger(dateStr)) { return dateStr; }
	if (!dateStr || typeof dateStr !== "string") { return 0; }
	var time = false;
	var t = dateStr.split(" ");
	if (t[1] && t[1].indexOf(":") > 0) { 
		dateStr = onrStrReplace(" " + t[1], "", dateStr);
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
	return 0;
}



function onrPDgetPeriod(start, end, step, format) {
	if (isString(start)) { 
		start = onrPDisDate(start);
	} else {
		if (!isInteger(start) || isInteger(start) && start <= 0) {
			if (typeof start !== "object") { return []; }
			if (typeof start.getDate !== "function" || typeof start.getTime !== "function") { return []; }
		}
	}
	if (isString(end)) { 
		end = onrPDisDate(end);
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
			step = onrPDtoInt(step, day);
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
			arr.push(onrPDdisplayDate(new Date(dt), format));
		} else {
			arr.push(new Date(dt));
		}
	}
	return arr;
}



function onrPeriodDatesInputValue(e, r) {
	if (!e || typeof e !== "object" || !r || typeof r !== "object") { return false; }
	var rVal = "";
	var eVal = "";
	if ($(r).val()) { rVal = $(r).val(); }
	if (!rVal) {
		$(e).val("");
		var w = $(e).parents(".onr-window").eq(0);
		var checkInInput = w.find('input[name="check_in"]').eq(0);
		var checkOutInput = w.find('input[name="check_out"]').eq(0);
		checkInInput.val(0);
		checkOutInput.val(0);
		return false;
	}
	var a = rVal.split(" - ");
	/*console.log(a);*/
	if (a[0] && !a[1]) { 
		eVal = onrPDdisplayDate(a[0], "y-m-d");
	}
	if (a[0] && a[1]) {
		var p = onrPDgetPeriod(a[0], a[1], "day", "y-m-d");
		if (p && typeof p === "object") {
			if (p.length) {
				p.pop();
				/*console.log(p);*/
				eVal = p.join(",");
			}
		}
	}
	if (!eVal) { 
		error.log("Error in dates list! Input name: " + $(e).attr("name")); 
	}
	$(e).val(eVal);
	var w = $(e).parents(".onr-window").eq(0);
	var checkInInput = w.find('input[name="check_in"]').eq(0);
	var checkOutInput = w.find('input[name="check_out"]').eq(0);
	if (checkInInput.length && a[0]) {
		var checkIn = onrPDisDate(a[0]) / 1000;
		checkInInput.val(checkIn);
	}
	if (checkOutInput.length && a[1]) {
		var checkOut = onrPDisDate(a[1]) / 1000;
		checkOutInput.val(checkOut);
	}
	return false;
}



function onrPeriodDatesInput(a) {
	if (!a || typeof a !== "object") { return ''; }
	var value = "";
	var name = "";
	var id = setID();
	if (a.value && typeof a.value === "string") { value = a.value; }
	if (a.name && typeof a.name === "string") { name = a.name; }
	if (!name) {  return ''; }
	setTimeout(function() {
		var rangeInput = $('input[name="booking_range"]').eq(0);
		var datesInput = $("#" + id);
		if (rangeInput.length && datesInput.length) { 
			rangeInput.on("change", function(evt) {
				onrPeriodDatesInputValue(datesInput, this);
			});
		}
	}, 120);
	return '<input id="' + id + '" type="hidden" name="' + name + '" value="' + value + '" class="onr-value">';
}