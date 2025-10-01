var onrTreeConfig = {
	names: {
		id: "item",
		table: "table",
		childrens: "childrens"
	}
};



function onrShowTree(prm) {
	var lang = false;
	if (!prm ||  typeof prm !== "object") { prm = {}; }
	var tables = {};
	var prefix = "";
	var iname = "";
	var value = null;
	var items = null;
	if (prm.params && typeof prm.params === "object") { 
		if (prm.params.config && typeof prm.params.config === "object") {
			if (prm.params.config.language && typeof prm.params.config.language === "string") { lang = prm.params.config.language; }
		}
		if (prm.params.prefix && typeof prm.params.prefix === "string") {
			prefix = prm.params.prefix;
		}
		if (prm.params.tables && typeof prm.params.tables === "object") {
			tables = prm.params.tables;
		}
	}
	if (prm.value && typeof prm.value === "object") { value = prm.value; }
	if (prm.name && typeof prm.name === "string") { iname = prm.name; }
	if (prm.html && typeof prm.html === "object" && prm.html.items && typeof prm.html.items === "object") { items = prm.html.items; }
	if (!value || typeof value !== "object") { return ""; }
	if (!iname) { return ""; }
	if (!items || typeof items !== "object") { return ""; }
	var noactive = [];
	var listHtml = function(a, n, r) {
		if (!a || typeof a !== "object") { return ""; }
		if (!a.length) { return ""; }
		var html = "";
		var table = false;
		var id = false;
		var title = false;
		var name = "";
		var c = 0;
		if (!n || typeof n !== "string") { 
			n = ""; 
		}
		for (var i in a) {
			if (a[i] && typeof a[i] === "object") {
				if (a[i][onrTreeConfig.names.table] && typeof a[i][onrTreeConfig.names.table] === "string") { table = a[i][onrTreeConfig.names.table]; }
				if (a[i][onrTreeConfig.names.id] && typeof a[i][onrTreeConfig.names.id] === "string") { id = a[i][onrTreeConfig.names.id]; }
				if (items[table] && typeof items[table] === "object" && items[table][id] && typeof items[table][id] === "object") {
					if (items[table][id].name) { title = items[table][id].name; }
					if (!title && items[table][id].title) { title = items[table][id].title; }
					if (!title && items[table][id].description) { title = items[table][id].description; }
					if (title) {
						if (typeof title === "string" && JSON.parse(title)) { title = JSON.parse(title); }
						title = strTranslate(title, lang); 
					}
				} else {
					if (id) { noactive.push(a[i]); }
				}
				if (table && id && title) {
					var t = table;
					if (tables[prefix + table] && typeof tables[prefix + table] === "object" && tables[prefix + table].config && typeof tables[prefix + table].config === "object") {
						if (tables[prefix + table].config.name && typeof tables[prefix + table].config.name === "string") {
							t = tables[prefix + table].config.name;
						}
					}
					var b = '<div class="onr-view onr-tool-btn" tabindex="-1" data-table="' + prefix + table + '" data-id="' + id + '" data-name="' + encodeHTML(title) + '" onclick="onrGetItem(this,event,false)" title="' + onrLng("Open") + '"><i class="icon-popup"></i></div>';
					c++;
					html += '<li data-table="' + table + '" data-id="' + id + '" data-name="' + n + '[' + i + ']">';
					html += '<span>' + title + '</span>';
					html += '<span>' + onrLng(t) + '</span>';
					html += '<input type="hidden" name="' + iname + n + '[' + i + '][' + onrTreeConfig.names.id + ']" value="' + id + '" class="onr-tree-id-inp">';
					html += '<input type="hidden" name="' + iname + n + '[' + i + '][' + onrTreeConfig.names.table + ']" value="' + table + '" class="onr-tree-table-inp">';
					if (a[i][onrTreeConfig.names.childrens]) {
						name = n + "[" + i + "][" + onrTreeConfig.names.childrens + "]";
						var chld = listHtml(a[i][onrTreeConfig.names.childrens], name, 1);
						if (!chld) { chld = '<ul class="childrens"></ul>'; }
						html += chld;
					} else {
						html += '<ul class="childrens"></ul>';
					}
					html += b;
					html += '</li>';
				}
			}
			table = false;
			id = false;
			title = false;
		}
		var ulAttrClass = "";
		if (r) { ulAttrClass = " " + 'class="childrens"'; }
		if (html) { html = "<ul" + ulAttrClass + ">" + html + "</ul>"; }
		return html;
	};
	var allNoActive = {};
	var setAllNoActive = function(b) {
		if (b && typeof b === "object") {
			for (var j in b) {
				if (b[j] && typeof b[j] === "object") {
					if (b[j][onrTreeConfig.names.id] && typeof b[j][onrTreeConfig.names.id] === "string") { 
						allNoActive[b[j][onrTreeConfig.names.id]] = true; 
					}
					if (b[j][onrTreeConfig.names.childrens]) {
						setAllNoActive(b[j][onrTreeConfig.names.childrens]);
					}
				}
			}
		}
	};
	var res = {};
	res.html = listHtml(value);
	setAllNoActive(noactive);
	res.noactive = allNoActive;
	delete(noactive);
	return res;
}



function onrRightItems(prm, noactive, all) {
	if (!prm || typeof prm !== "object") { return ""; }
	if (!noactive || typeof noactive !== "object") { noactive = {}; }
	var items = null;
	if (prm.html && typeof prm.html === "object" && prm.html.items && typeof prm.html.items === "object") { items = prm.html.items; }
	if (!items) { return ""; }
	var lang = false;
	if (!prm ||  typeof prm !== "object") { prm = {}; }
	var tables = {};
	var prefix = "";
	if (prm.params && typeof prm.params === "object") {
		if (prm.params.config && typeof prm.params.config === "object") {
			if (prm.params.config.language && typeof prm.params.config.language === "string") { lang = prm.params.config.language; }
		}
		if (prm.params.prefix && typeof prm.params.prefix === "string") {
			prefix = prm.params.prefix;
		}
		if (prm.params.tables && typeof prm.params.tables === "object") {
			tables = prm.params.tables;
		}
	}
	var value = null;
	if (prm.value && typeof prm.value === "object") { value = prm.value; }
	var onelistvalue = {};
	var setonelistvalue = function(a) {
		if (a && typeof a === "object") {
			for (var i in a) {
				if (a[i] && typeof a[i] === "object") {
					if (a[i][onrTreeConfig.names.id] && typeof a[i][onrTreeConfig.names.id] === "string") {
						onelistvalue[a[i][onrTreeConfig.names.id]] = a[i];
						if (a[i][onrTreeConfig.names.childrens] && typeof a[i][onrTreeConfig.names.childrens] === "object") {
							setonelistvalue(a[i][onrTreeConfig.names.childrens]);
						}
					}
				}
			}
		}
	};
	setonelistvalue(value);
	var findID = function(id) {
		if (all) { return false; }
		if (onelistvalue[id] && !noactive[id]) { return true; }
		return false;
	};
	var list = "";
	for (var t in items) {
		var table = t;
		if (tables[prefix + t] && typeof tables[prefix + t] === "object" && tables[prefix + t].config && typeof tables[prefix + t].config === "object") {
			if (tables[prefix + t].config.name && typeof tables[prefix + t].config.name === "string") {
				table = tables[prefix + t].config.name;
			}
		}
		if (items[t] && typeof items[t] === "object") {
			for (var id in items[t]) {
				if (items[t][id] && typeof items[t][id] === "object") {
					var title = "";
					if (items[t][id].name) { title = items[t][id].name; }
					if (!title && items[t][id].title) { title = items[t][id].title; }
					if (!title && items[t][id].description) { title = items[t][id].description; }
					if (title) {
						if (typeof title === "string" && JSON.parse(title)) { title = JSON.parse(title); }
						title = strTranslate(title, lang); 
					}
					if (title && !findID(id)) {
						var b = '<div class="onr-view onr-tool-btn" tabindex="-1" data-table="' + prefix + t + '" data-id="' + id + '" data-name="' + encodeHTML(title) + '" onclick="onrGetItem(this,event,false)" title="' + onrLng("Open") + '"><i class="icon-popup"></i></div>';
						list += '<li data-table="' + t + '" data-id="' + id + '">';
						list += '<span>' + title + '</span>';
						list += '<span>' + onrLng(table) + '</span>';
						list += '<input type="hidden" value="' + id + '" class="onr-tree-id-inp">';
						list += '<input type="hidden" value="' + t + '" class="onr-tree-table-inp">';
						list += '<ul class="' + onrTreeConfig.names.childrens + '"></ul>';
						list += b;
						list += '</li>';
					}
				}
			}
		}
	}
	delete(onelistvalue);
	if (list) { list = '<ul>' + list + '</ul>'; }
	return list;
}



function onrTreeAfterSort(ui, prm, event) {
	if (!ui || typeof ui !== "object") { return false; }
	if (!ui.item || typeof ui.item !== "object") { return false; }
	if (!ui.item.length) { return false; }
	var iname = "";
	if (prm.name && typeof prm.name === "string") { iname = prm.name; }
	if (!iname) { return false; }
	var result = [];
	var list = ui.item.parents(".onr-tree-list").eq(0);
	var remove = false;
	if (!list.length) {
		remove = true;
		list = ui.item.parents(".onr-list-row").eq(0).find(".onr-tree-list").eq(0);
	}
	if (list.length) {
		list.find("input").removeClass("onr-value");
		list.find("input").attr("name", "");
		result = list.parents(".onr-list-row").eq(0).find(".onr-tree-result").eq(0);
	}
	var result = ui.item.parents(".onr-tree-result").eq(0);
	if (!result.length) {
		result = ui.item.parents(".onr-list-row").eq(0).find(".onr-tree-result").eq(0);
	}
	if (!result.length) { return false; }
	result.find("input").addClass("onr-value");
	result.find(".onr-empty-tree").remove();
	var recountNames = function(r, n, c) {
		if (!r || typeof r !== "object") { return; }
		if (!r.length) { return; }
		if (!r.children("li").length) { return; }
		var ch = "";
		if (c) { 
			ch = onrTreeConfig.names.childrens;
			if (!r.hasClass(ch)) { r.addClass(ch); }
		} else {
			if (r.hasClass(ch)) { r.removeClass(ch); }
		}
		if (!n || typeof n !== "string") { 
			n = ""; 
		}
		var name = "";
		r.children("li").each(function(i) {
			var inpID = $(this).children("input.onr-tree-id-inp");
			var inpTB = $(this).children("input.onr-tree-table-inp");
			var ni = iname + n + '[' + i + '][' + onrTreeConfig.names.id + ']';
			var nt = iname + n + '[' + i + '][' + onrTreeConfig.names.table + ']';
			inpID.attr("name", ni);
			inpTB.attr("name", nt);
			if ($(this).children("ul").length) {
				name = n + "[" + i + "][" + onrTreeConfig.names.childrens + "]";
				recountNames($(this).children("ul"), name, 1);
			}
		});
	};
	if (!result.find("li").length) {
		var empty = '<input type="hidden" name="' + iname + '[0]" value="" class="onr-value onr-empty-tree">';
		if (!result.find(".onr-empty-tree").length) { result.append(empty); }
	} else {
		recountNames(result.find("ul").eq(0));
	}
	var autoSaveParams = {};
	if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, event); }
	return false;
}



function onrResetTree(e, evt, prm) {
	if (!e || typeof e !== "object") { return false; }
	if (!prm || typeof prm !== "object") { return false; }
	var id = $(e).attr("data-id");
	var iname = $(e).attr("data-name");
	if (!iname) { iname = ""; } else { iname = iname + "[0]"; }
	var field = $(e).parents(".onr-field").eq(0);
	if (!field.length) { return false; }
	var result = field.find(".onr-tree-result").eq(0);
	var list = field.find(".onr-tree-list").eq(0);
	var empty = '<ul></ul><input type="hidden" name="' + iname + '" value="" class="onr-value onr-empty-tree">';
	if (result.length) {
		result.html(empty);
	}
	if (list.length) {
		var items = null;
		if (prm.html && typeof prm.html === "object" && prm.html.items && typeof prm.html.items === "object") { items = prm.html.items; }
		if (!items) { return false; }
		list.html(onrRightItems(prm, null, true));
	}
	if (!id) { return false; }
	setTimeout(function() {
		$('#right_' + id + ' ul').sortable({	
			connectWith: '#left_' + id + ' ul, #right_' + id + ' ul',
			stop: function(event, ui) { onrTreeAfterSort(ui, prm, event); }
		});
		$('#left_' + id + ' ul').sortable({	
			connectWith: '#right_' + id + ' ul, #left_' + id + ' ul',
			stop: function(event, ui) { onrTreeAfterSort(ui, prm, event); }
		});
		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams, evt); }
	}, 120);
	return false;
}



function onrTreeField(prm) {
	if (!prm || typeof prm !== "object") { return ""; }
	var html = "";
	var table = "";
	var value = [];
	var name = "";
	var items = null;
	if (prm.value && typeof prm.value === "object") { value = prm.value; }
	if (prm.name && typeof prm.name === "string") { name = prm.name; }
	if (prm.table && typeof prm.table === "string") { table = prm.table; }
	if (prm.html && typeof prm.html === "object" && prm.html.items && typeof prm.html.items === "object") { items = prm.html.items; }
	if (!name || !items) { return ""; }
	var valuesTree = onrShowTree(prm);
	var noactive = null;
	var list = "";
	if (valuesTree && typeof valuesTree === "object") {
		if (valuesTree.html) { list = valuesTree.html; }
		if (valuesTree.noactive) { noactive = valuesTree.noactive; }
	}
	if (!list) { list = '<ul><input type="hidden" name="' + name + '[0]" value="" class="onr-value onr-empty-tree"></ul>'; }
	var id = setID();
	/*
	var addText = 'Add item';
	if (prm.conf && typeof prm.conf === "object" && prm.conf.add && typeof prm.conf.add === "string") { addText = prm.conf.add; }
	*/
	/*var addBtn = '<div class="onr-button onr-blue onr-add onr-add-tree-item" tabindex="-1"><i class="icon-plus-1"></i><span>' + onrLng(addText) + '</span></div>';*/
	var rightList = onrRightItems(prm, noactive);
	if (!rightList) { rightList = "<ul></ul>"; }
	var titleLeft = "Result";
	var titleRight = "List";
	var resetBtn = '<div id="reset_' + id + '" class="onr-button onr-red onr-add onr-reset-tree" tabindex="-1" data-id="' + id + '" data-name="' + name + '"><i class="icon-block"></i><span>' + onrLng("Reset") + '</span></div>';
	var cellsTop = '<div class="onr-list-row"><div class="onr-list-cell onr-list-left onr-list-title"><p><span>' + onrLng(titleLeft) + '</span><i class="icon-right-1"></i></p></div><div class="onr-list-cell onr-list-right onr-list-title"><p><i class="icon-left-1"></i><span>' + onrLng(titleRight) + '</span></p></div></div>';
	var bottom = '<div class="onr-tree-tip"><span>' + onrLng("Drag elements from one part to another") + '</span></div>';
	html = '<div id="' + id + '" class="onr-tree">' + cellsTop + '<div class="onr-list-row"><div id="left_' + id + '" class="onr-list-cell onr-list-left onr-list-sortable onr-tree-result">' + list + '</div><div id="right_' + id + '" class="onr-list-cell onr-list-right onr-list-sortable onr-tree-list">' + rightList + '</div></div></div>' + bottom + resetBtn + '<div class="onr-clear"></div>';
	setTimeout(function() {
		var elm = $("#" + id);
		var win = elm.parents(".onr-window").eq(0);
		var left = elm.find(".onr-list-left").eq(0);
		var right = elm.find(".onr-list-right").eq(0);
		/*$('.onr-list-sortable ul, .onr-list-sortable li > ul').sortable({	connectWith: '.onr-list-sortable'});*/
		$('#right_' + id + ' ul').sortable({	
			connectWith: '#left_' + id + ' ul, #right_' + id + ' ul',
			stop: function(event, ui) { onrTreeAfterSort(ui, prm, event); }
		});
		$('#left_' + id + ' ul').sortable({	
			connectWith: '#right_' + id + ' ul, #left_' + id + ' ul',
			stop: function(event, ui) { onrTreeAfterSort(ui, prm, event); }
		});
		$('#reset_' + id).click(function(evt) {
			onrResetTree(this, evt, prm);
		});
	}, 120);
	return html;
}