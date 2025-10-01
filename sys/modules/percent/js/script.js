
function onrCountValuePercent(e, event) {
	var name = $(e).attr("data-percent");
	var id = $(e).attr("id");
	if (!name || !id) { return false; }
	var show = $("#percent_" + id);
	var left = $("#left_" + id);
	if (!show.length) { return false; }
	if (!left.length) { return false; }
	var win = $(e).parents(".onr-window").eq(0);
	var inp = win.find('[name="' + name + '"]').eq(0);
	var val1 = parseFloat($(e).val());
	var val2 = parseFloat(inp.val());
	if (!val1 || isNaN(val1)) { val1 = 0; }
	if (!val2 || isNaN(val2)) { val2 = 0; }
	var now = val2 - val1;
	if (!now) {
		left.text("0");
	} else {
		left.text(parseFloat(now.toFixed(2)));
	}
	if (!val1 || !val2) {
		show.text("0%");
		return false; 
	}
	var res = 100 / (val2 / val1);
	show.text(parseFloat(res.toFixed(2)) + "%");
	return false;
}

function onrShowValuePercent(a) {
	if (!a || typeof a !== "object") { return ""; }
	var value = 0;
	var name = "";
	var type = "";
	if (a.value && typeof a.value === "number") { value = a.value; }
	if (a.name && typeof a.name === "string") { name = a.name; }
	if (a.type && typeof a.type === "string") { type = a.type; }
	if (!name) { return ''; }
	var percentInputName = "";
	if (a.percent && typeof a.percent === "string") { percentInputName = a.percent; }
	var id = setID();
	setTimeout(function() {
		onrCountValuePercent($("#" + id), null);
	}, 120);
	var show = '<div class="onr-field-tools">';
	show += '<div class="onr-percent onr-tool-btn"><span id="percent_' + id + '" class="show-percent">0%</span></div>';
	show += '<div class="onr-percent onr-left-value onr-tool-btn"><span class="now-much-text">' + onrLng("Arrears") + ':</span>&#160;<span id="left_' + id + '" class="show-now-much">0</span></div>';
	show += '</div>';
	return '<label class="onr-label"><input type="number" id="' + id + '" name="' + name + '" data-type="' + type + '" data-name="' + name + '" data-percent="' + percentInputName + '" value="' + value + '" class="onr-input onr-value" oninput="onrCountValuePercent(this, event)"></label>' + show;
}