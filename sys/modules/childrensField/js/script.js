_childrenFieldParams = {};
_childrenFieldNoValue = "---";
_childrenFieldParamsOptions = [_childrenFieldNoValue,0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17];



function onrCFtoInt(v, d, r) {
	if (!isNumeric(d)) { d = 0; }
	if (r && isNaN(parseInt(v))) { return false; }
	v = parseInt(v);
	if (!v) { v = d; }
	return v;
}



function onrYearsSelectAge(n) {
	n = onrCFtoInt(n);
	n = Math.abs(n) % 100;
    var n1 = n % 10;
    if (n > 10 && n < 20) { return onrLng('age years'); }
    if (n1 > 1 && n1 < 5) { return onrLng('age years a'); }
    if (n1 == 1) return onrLng('age year');
    return onrLng('age years');
}



function onrChildrensFieldNamesRecount(fields) {
	if (!fields || typeof fields !== "object" || typeof fields === "object" && !fields.length) {
		return false;
	}
	/*console.log(fields);*/
	fields.each(function(i) {
		var num = $(this).find(".room-children-num span.num");
		if (num.length) { num.text(( i + 1 )); }
		var inputs = $(this).find(".onr-value");
		if (inputs.length) {
			inputs.each(function(j) {
				var inp = $(this);
				if (inp.attr("name")) {
					var nameArr = onrNameParse(inp.attr("name"));
					/*console.log(nameArr);*/
					nameArr[1] = i;
					nameArr[2] = j;
					var newName = onrNameParse(nameArr);
					inp.attr("name", newName);
				}
			});
		}
	});
	return false;
}



function onrChildrenAgeRemove(e, event) {
	var age = $(e).parents(".child").eq(0);
	var childrens = $(e).parents(".room-children-age").eq(0).find(".child");
	var field = $(e).parents(".room-children").eq(0);
	if (!field.length) { return false; }
	if (childrens.length <= 1) {
		if (age.length) { age.remove(); }
		var selectFirstOption = field.find(".onr-option").eq(0);
		onrAddChildrenSelectAge(selectFirstOption, event);
	} else {
		if (age.length) { age.remove(); }
	}
	var fields = field.parents(".room-childrens").eq(0);
	setTimeout(function() { 
		onrChildrensFieldNamesRecount(fields.find(".room-children"));
		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
	}, 60);
	return false;
}



function onrChildrenAgeElement(name, i, j, age) {
	i = onrCFtoInt(i);
	j = onrCFtoInt(j);
	age = onrCFtoInt(age, 0, true);
	if (!name) { return ""; }
	var displayAge = "";
	var noneClass = "";
	if (age || age === 0) {
		displayAge = age + '&#160;' + onrYearsSelectAge(age);
	} else {
		displayAge = onrLng("No");
		noneClass = " " + "none";
		age = _childrenFieldNoValue;
	}
	var html = "";
	html += '<div class="child' + noneClass + '">';
	html += '<span class="age">' + displayAge + '</span>';
	html += '<span class="remove" tabindex="-1" title="' + onrLng("Remove") + '" onclick="onrChildrenAgeRemove(this, event)">&#215;</span>';
	html += '<input type="hidden" name="' + name + '[' + i + '][' + j + ']" value="' + age + '" class="onr-value">';
	html += '</div>';
	return html;
}



function onrAddChildrenSelectAge(e, event) {
	var age = onrCFtoInt($(e).attr("data-value"), 0, true);
	var i = parseInt($(e).attr("data-room"));
	var name = $(e).attr("data-name");
	if (isNaN(i) || !name) { return false; }
	if (age === false) { age = _childrenFieldNoValue; }
	var j = 0;
	var field = $(e).parents(".room-children").eq(0);
	var fields = field.parents(".room-childrens").eq(0);
	var to = field.find(".room-children-age").eq(0);
	if (!to.length) { return false; }
	if (to.find(".none").length) {
		to.find(".none").remove();
	}
	j = to.find(".child").length;
	var html = onrChildrenAgeElement(name, i, j, age);
	if (html) {
		if (age != _childrenFieldNoValue) {
			to.append(html);
		} else {
			to.html(html);
		}
		setTimeout(function() { 
			onrChildrensFieldNamesRecount(fields.find(".room-children"));
			var autoSaveParams = {};
			if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
		}, 60);
	}
	return false;
}



function onrChildrenSelectAge(name, room) {
	if (!name || name && typeof name !== "string") { return ""; }
	room = onrCFtoInt(room);
	var lang = false;
	if (_childrenFieldParams.params && _childrenFieldParams.params.config && _childrenFieldParams.params.config.language) {
		lang = _childrenFieldParams.params.config.language;
	}
	if (!lang && $("html").attr("lang")) {
		lang = $("html").attr("lang");
	}
	var options = function() {
		var res = "";
		var years = " " + onrLng('age year');
		if (_childrenFieldParamsOptions && typeof _childrenFieldParamsOptions === "object") {
			for (var i in _childrenFieldParamsOptions) {
				if (_childrenFieldParamsOptions[i] == _childrenFieldNoValue) {
					res += '<span class="onr-option" tabindex="-1" data-name="' + name + '" data-room="' + room + '" data-value="' + _childrenFieldParamsOptions[i] + '" data-display="' + onrLng("No") + '" onclick="onrAddChildrenSelectAge(this,event)"><span>' + onrLng("No") + '</span></span>';
				} else {
					if (lang == "ru") { years = " " + onrYearsSelectAge(_childrenFieldParamsOptions[i]); }
					res += '<span class="onr-option" tabindex="-1" data-name="' + name + '" data-room="' + room + '" data-value="' + _childrenFieldParamsOptions[i] + '" data-display="' + _childrenFieldParamsOptions[i] + years + '" onclick="onrAddChildrenSelectAge(this,event)"><span>' + _childrenFieldParamsOptions[i] + years + '</span></span>';
				}
			}
		}
		return res;
	};
	var html = "";
	html += '<label class="onr-custom-select" tabindex="-1">';
	html += '<input type="hidden" value="">';
	html += '<button class="onr-display"><span>' + onrLng("Add") + '</span></button><i class="onr-select-icon icon-down-open-mini" tabindex="-1"></i>';
	html += '<span class="onr-options" style="display: none;">';
	html += '<span class="onr-options-list">';
	
	html += options();
	
	html += '</span>';
	html += '</span>';
	html += '</label>';
	return html;
}



function onrChildrenFieldHtml(name, value, i, add) {
	var html = "";
	if (!name || typeof name !== "string") { return html; }
	if (!value || typeof value !== "object") { value = [0]; }
	var opacity = "";
	var className = "";
	if (add) { 
		opacity = " " + 'style="opacity: 0;"';
		className = " " + "new-field";
	}
	var sortHandle = "";
	var removeBtn = "";
	if (_childrenFieldParams.sortable) {
		sortHandle = '<div class="tool-btn onr-handle" title="' + onrLng("Move") + '"><i class="icon-sort"></i></div>';
	}
	if (_childrenFieldParams.add) {
		removeBtn = '<div class="tool-btn remove-btn" tabindex="-1" title="' + onrLng("Remove") + '" onclick="onrRemoveChildrenField(this, event)"><i class="icon-block"></i></div>';
	}
	html += '<div class="onr-table room-children' + className + '"' + opacity + '>';
		
	html += '<div class="onr-row">';
	html += '<div class="onr-cell room-children-num"><span>' + onrLng("Room") + ':</span><span class="num">' + (onrCFtoInt(i) + 1) + '</span></div>';
	html += '<div class="onr-cell room-children-select">' + onrChildrenSelectAge(name, onrCFtoInt(i)) + '<div class="tools">' + sortHandle + removeBtn + '</div></div>';
	html += '</div>';

	html += '<div class="onr-row">';
	html += '<div class="onr-cell room-children-num room-children-num-age"><span class="icon-child-1"></span><span class="child-age">' + onrLng("Age") + ':</span></div>';
	html += '<div class="onr-cell room-children-age">';
	for (var j in value) {
		html += onrChildrenAgeElement(name, i, j, value[j]);
	}
	html += '</div>';
	html += '</div>';
	
	html += '</div>';
	return html;
}



function onrClearChildrenField(field) {
	var input = $(field).find("input");
	if (input.length) { input.val(""); }
	var child = $(field).find(".child");
	if (child.length) { child.remove(); }
	return false;
}



function onrRemoveChildrenField(e, event) {
	var field = $(e).parents(".room-children").eq(0);
	if (!field.length) { return false; }
	var fields = field.parents(".room-childrens").eq(0);
	if (fields.find(".room-children").length <= 1) {
		onrClearChildrenField(field);
		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
		return false;
	}
	field.stop().animate({opacity:0}, 240, function(){ 
		$(this).remove();
		onrChildrensFieldNamesRecount(fields.find(".room-children"));
		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
	});
	return false;
}



function onrAddChildrenField(e, event) {
	var field = $(e).parents(".onr-field").eq(0);
	if (!field.length) { return false; }
	var list = field.find(".room-childrens").eq(0);
	if (!list.length) { return false; }
	var name = $(e).attr("data-name");
	if (!name) { return false; }
	var i = 1;
	var fields = list.find(".room-children");
	i = fields.length;
	var html = onrChildrenFieldHtml(name, null, i, true);
	list.append(html);
	setTimeout(function() {
		onrChildrensFieldNamesRecount(fields);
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



function onrChildrensField(a) { /*console.log(a);*/
	if (!a || typeof a !== "object") { return ''; }
	_childrenFieldParams = a;
	var table = "";
	var value = "";
	var name = "";
	if (a.value) { value = a.value; }
	if (a.name && typeof a.name === "string") { name = a.name; }
	if (a.table && typeof a.table === "string") { table = a.table; }
	if (!name) { return ''; }
	if (!value || typeof value !== "object" || onrEmpty(value)) {
		value = [];
		value[0] = [0];
	}
	var fields = "";
	for (var i in value) {
		if (typeof value[i] !== "object") { value[i] = [0]; }
		fields += onrChildrenFieldHtml(name, value[i], i);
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
	html += '<div id="' + id + '" class="room-childrens">';
	html += fields;
	html += '</div>';
	if (a.add) {
		html += '<div class="onr-button onr-blue onr-add" tabindex="-1" data-table="' + table + '" data-name="' + name + '"' + attrs.sortable + attrs.type + ' onclick="onrAddChildrenField(this, event)" style="position: relative; overflow: hidden;"><i class="icon-plus-1" style="position: relative; z-index: 1;"></i><span style="position: relative; z-index: 1;">' + onrLng("Add field") + '</span></div><div class="onr-clear"></div>';
	}
	setTimeout(function() {
		var block = $("#" + id);
		var win = block.parents(".onr-window").eq(0);
		if (a.sortable && block.length) {
			/*var elements = block.find(".room-children");*/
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
					onrChildrensFieldNamesRecount(ui.item.parent().find(".room-children"));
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