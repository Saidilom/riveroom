_aggregatorFieldParams = {};



function onrAFtoInt(v, d, r) {
	if (!isNumeric(d)) { d = 0; }
	if (r && isNaN(parseInt(v))) { return false; }
	v = parseInt(v);
	if (!v) { v = d; }
	return v;
}



function onrAggregatorFieldNamesRecount(fields) {
	if (!fields || typeof fields !== "object" || typeof fields === "object" && !fields.length) {
		return false;
	}
	/*console.log(fields);*/
	fields.each(function(i) {
		var num = $(this).find("span.num");
		if (num.length) { num.text(( i + 1 )); }
		var inputs = $(this).find(".onr-value");
		if (inputs.length) {
			inputs.each(function(j) {
				var inp = $(this);
				if (inp.attr("name")) {
					var nameArr = onrNameParse(inp.attr("name"));
					/*console.log(nameArr);*/
					nameArr[1] = i;
					var newName = onrNameParse(nameArr);
					inp.attr("name", newName);
				}
			});
		}
	});
	return false;
}



function onrAggregatorFieldHtml(name, value, i, add) {
	var html = "";
	if (!name || typeof name !== "string") { return html; }
	var struct = null;
	if (_aggregatorFieldParams.value && typeof _aggregatorFieldParams.value === "object" && _aggregatorFieldParams.value[0] && typeof _aggregatorFieldParams.value[0] === "object") {
		struct = _aggregatorFieldParams.value[0];
	}
	if (!struct) { return html; }
	if (!value || typeof value !== "object" || onrEmpty(value)) {
		value = struct;
	}
	var opacity = "";
	var className = "";
	if (add) { 
		opacity = " " + 'style="opacity: 0;"';
		className = " " + "new-field";
	}
	var sortHandle = "";
	var removeBtn = "";
	var tip = "";
	if (_aggregatorFieldParams.sortable) {
		sortHandle = '<div class="tool-btn onr-handle" title="' + onrLng("Move") + '"><i class="icon-sort"></i></div>';
	}
	if (_aggregatorFieldParams.add) {
		removeBtn = '<div class="tool-btn remove-btn" tabindex="-1" title="' + onrLng("Remove") + '" onclick="onrRemoveAggregatorField(this, event)"><i class="icon-block"></i></div>';
	}
	if (_aggregatorFieldParams.tip && typeof _aggregatorFieldParams.tip === "string") {
		tip = '<div class="tool-btn info-btn" tabindex="-1"><i class="icon-help-2"></i><span class="tip">' + onrLng(_aggregatorFieldParams.tip) + '</span></div>';
	}
	var urln = "";
	var urlv = "";
	var qcol = 0;
	var w = 100;
	var sortStruct = [];
	for (var n in struct) {
		if (n && typeof n === "string" && n.indexOf("url") >= 0) {
			urln = n;
		} else {
			sortStruct[qcol] = n;
			qcol++;
		}
	}
	w = 100 / qcol;
	w = w.toFixed(2);
	
	if (urln && value[urln] && typeof value[urln] === "string") { urlv = value[urln]; }
	
	html += '<div class="list-site' + className + '"' + opacity + '>';
	
	var pp = "http://";
	if (_aggregatorFieldParams.params && _aggregatorFieldParams.params.url && _aggregatorFieldParams.params.url.protocol) {
		pp = _aggregatorFieldParams.params.url.protocol;
	}
	
	if (urln) {
		html += '<div class="onr-table">';
		html += '<div class="onr-row">'; 
		
		html += '<div class="onr-cell url" style="width:100%;">';
		html += '<span class="num">' + (onrAFtoInt(i) + 1) + '</span><span class="inp-title">' + onrLng(urln) + ':</span>';
		html += '<label>';
		html += '<input type="text" name="' + name + '[' + i + '][' + urln + ']" value="' + urlv + '" placeholder="' + pp + '" class="onr-input onr-value">';
		html += '</label>';
		html += '</div>';
		
		html += '</div>';
		html += '</div>';
	}
	if (sortStruct.length) {
		sortStruct.reverse();
		html += '<div class="onr-table">';
		html += '<div class="onr-row">';
		var val = "";
		for (var j in sortStruct) {
			if (sortStruct[j] && typeof sortStruct[j] === "string") {
				if (value[sortStruct[j]]) { val = value[sortStruct[j]]; }
				if (typeof val === "object") { val = JSON.stringify(val); }
				if (typeof val !== "string") { val = ""; }
				html += '<div class="onr-cell ' + sortStruct[j] + '" style="width:' + w + '%;">';
				html += '<span class="inp-title">' + onrLng(sortStruct[j]) + ':</span>';
				html += '<label>';
				html += '<input type="text" name="' + name + '[' + i + '][' + sortStruct[j] + ']" value="' + val + '" class="onr-input onr-value">';
				html += '</label>';
				html += '</div>';
			}
			val = "";
		}
		html += '</div>';
		html += '</div>';
	}
	
	html += '<div class="tools">';
	html += tip;
	html += removeBtn;
	html += sortHandle;
	html += '</div>';
	
	html += '</div>';
	return html;
}



function onrClearAggregatorField(field) {
	var input = $(field).find("input");
	if (input.length) { input.val(""); }
	var child = $(field).find(".child");
	if (child.length) { child.remove(); }
	return false;
}



function onrRemoveAggregatorField(e, event) {
	var field = $(e).parents(".list-site").eq(0);
	if (!field.length) { return false; }
	var fields = field.parents(".aggregator-sites").eq(0);
	if (fields.find(".list-site").length <= 1) {
		onrClearAggregatorField(field);
		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
		return false;
	}
	field.stop().animate({opacity:0}, 240, function(){ 
		$(this).remove();
		onrAggregatorFieldNamesRecount(fields.find(".list-site"));
		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
	});
	return false;
}



function onrAddAggregatorField(e, event) {
	var field = $(e).parents(".onr-field").eq(0);
	if (!field.length) { return false; }
	var list = field.find(".aggregator-sites").eq(0);
	if (!list.length) { return false; }
	var name = $(e).attr("data-name");
	if (!name) { return false; }
	var i = 1;
	var fields = list.find(".list-site");
	i = fields.length;
	var html = onrAggregatorFieldHtml(name, null, i, true);
	list.append(html);
	setTimeout(function() {
		onrAggregatorFieldNamesRecount(fields);
		if (list.find(".new-field").eq(0).length) { 
			list.find(".new-field").eq(0).stop().animate({opacity:1}, 240, function(){ 
				$(this).removeClass("new-field");
				onrInitCustomControls(this);
				var autoSaveParams = {};
				if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
			}); 
		}
	}, 60);
	return false;
}



function onrAggregatorField(a) { /*console.log(a);*/
	if (!a || typeof a !== "object") { return ''; }
	_aggregatorFieldParams = a;
	var table = "";
	var value = null;
	var name = "";
	if (a.value) { value = a.value; }
	if (a.name && typeof a.name === "string") { name = a.name; }
	if (a.table && typeof a.table === "string") { table = a.table; }
	if (!name) { return ''; }
	if (!value || typeof value !== "object" || onrEmpty(value)) {
		value = [];
		if (_aggregatorFieldParams.value && typeof _aggregatorFieldParams.value === "object" && _aggregatorFieldParams.value[0] && typeof _aggregatorFieldParams.value[0] === "object") {
			value = _aggregatorFieldParams.value;
		}
	}
	var fields = "";
	for (var i in value) {
		if (typeof value[i] === "object") { 
			fields += onrAggregatorFieldHtml(name, value[i], i);
		}
	}
	var id = setID();
	var sortHandle = "";
	var attrs = {};
	attrs.sortable = "";
	attrs.type = "";
	if (a.sortable) { 
		attrs.sortable = " " + 'data-sortable="1"';
	}
	if (a.type && typeof a.type === "string") { attrs.type = " " + 'data-type="' + a.type + '"'; }
	var html = "";
	html += '<div id="' + id + '" class="aggregator-sites">';
	html += fields;
	html += '</div>';
	if (a.add) {
		html += '<div class="onr-button onr-blue onr-add" tabindex="-1" data-table="' + table + '" data-name="' + name + '"' + attrs.sortable + attrs.type + ' onclick="onrAddAggregatorField(this, event)" style="position: relative; overflow: hidden;"><i class="icon-plus-1" style="position: relative; z-index: 1;"></i><span style="position: relative; z-index: 1;">' + onrLng("Add site") + '</span></div><div class="onr-clear"></div>';
	}
	setTimeout(function() {
		var block = $("#" + id);
		var win = block.parents(".onr-window").eq(0);
		if (a.sortable && block.length) {
			/*var elements = block.find(".list-site");*/
			var grid = false;
			var axis = "y";
			var containment = false;
			block.sortable({
				revert: 90,
				handle: ".onr-handle",
				axis: axis,
				containment: containment,
				distance: 0.3,
				cursor: "grabbing",
				start: function(event, ui) { 
					ui.item.addClass("onr-moved");
					ui.item.css({left:"auto"});
				},
				change: function(event, ui) { 
					
				},
				stop: function(event, ui) {
					onrAggregatorFieldNamesRecount(ui.item.parent().find(".list-site"));
					ui.item.css({left:"auto"});
					ui.item.removeClass("onr-moved");
					var autoSaveParams = {};
					if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
				}
			});
		}
	}, 120);
	return html;
}