var _loc_lang = "ru";

function onrlocSearch(params) {
	/*
    $("#" + params.locSearchInputId).on("input", function(e) {
        var val = $(this).val();
        if (val && val.length >= 3) { 
            params.locPlacemark = null;
            if (params.locMap) { params.locMap.destroy(); }
            ymaps.ready(locFieldInit(params));
        }
    });
	*/
    return false;
}



function onrlocSearchSubmit(e, event, params) {
	if (!e || e && typeof e !== "object") { return false; }
	var val = $(e).parents(".onr-label").eq(0).find("input").val(); 
	if (val && val.length >= 3) { 
		params.locPlacemark = null;
		if (params.locMap) { params.locMap.destroy(); }
		ymaps.ready(locFieldInit(params));
	}
	return false;
}



function onrResetLoc(e, event, params) {
	if (!e || e && typeof e !== "object") { e = null; }
	if (e && $(e).length) {
		$(e).parents(".onr-map-field").eq(0).find("input").val("");
	} else {
		$(".onr-map-field").eq(0).find("input").val("");
	}
	params.locPlacemark = null;
	if (params.locMap) { params.locMap.destroy(); }
	ymaps.ready(locFieldInit(params));
	return false;
}



function onrOnYaMapLoad(target, func, params) {
	var waitTime = 9000;
	if (!params) { params = {}; }
	if (params.waitTime && parseInt(params.waitTime)) { waitTime = parseInt(params.waitTime); }
	if (!func || func && typeof func != "function") { return false; }
	if (!target || !isData(target)) { return false; }
	var time = 0;
	var timer = setInterval(function() { 
		time = time + 10; 
		if (window[target] && typeof window[target] === "object" && window[target].Map && typeof window[target].Map === "function") {
			clearInterval(timer);
			func(params); 	
			return false;
		}
		if (time > waitTime) {
			clearInterval(timer); 
			var txt = target + ".Map"; 
			if (params.description && typeof params.description === "string") { txt = params.description; } 
			alert(onrLng("Failed to load") + ' "' + txt + '"'); 
		}
	}, 10);
	return false;	
}



function onrLocationField(params) {
	/*console.log(params);*/
	var name = false;
	var value = "";
	var type = "text";
	if (params.name) { name = params.name; }
	if (params.value) { value = params.value; }
	if (!value && params.default) { value = params.default; }
	if (params.type) { type = params.type; }
	if (!name) { return "Error. No field name"; }
	var f = "ymaps";
	onrWaitElement($("#" + params.locScriptId), function() {
        onrWaitElement($("#" + params.locId), function() {
            onrOnYaMapLoad(f, function() {
							ymaps.ready(locFieldInit(params)); 
							onrlocSearch(params);
							var field = $("#" + params.locId).parents(".onr-map-field").eq(0);
							field.find(".yamap-search-btn").eq(0).click(function(evt) {
								onrlocSearchSubmit(this, evt, params);
							});
							field.find(".onr-reset-coord").eq(0).click(function(evt) { /*console.log(params);*/
								onrResetLoc(this, evt, params);
							});
            });
        }, {noTimeOut:true});
    });
	
	var wait = '<i class="icon-spin2 animate-spin"></i>';
	var search = '<label class="onr-label onr-search-map-field"><input id="' + params.locSearchInputId + '" value="' + params.locDefaultSearchValue + '" autocomplete="off" placeholder="' + onrLng("search") + '" class="onr-input"><span class="yamap-search-btn" tabindex="-1" title="' + onrLng("Find") + '"><i class="icon-search"></i></span></label>';
	var loc = '<div class="field-map">' + wait + '<div class="onr-yamap" id="' + params.locId + '"></div></div>';
	return '<div class="onr-map-field">' + search + loc + '<label class="onr-test-field"><input id="' + params.locInputId + '" type="' + type + '" name="' + name + '" value="' + value + '" readonly="readonly"><span class="onr-reset-coord" tabindex="-1" title="' + onrLng("Reset") + '"><i class="icon-cancel"></i></span></label></div>';
}



function addLocationScriptFile(params) {
	var src = "https://api-maps.yandex.ru/2.1/?lang=" + _loc_lang + "&apikey=" + params.locApiKey;
	var scripts = $("script");
	var add = true;
	scripts.each(function(i) {
		if ($(this).attr("src") == src) {
			add = false;
			if ($(this).attr("id")) { params.locScriptId = $(this).attr("id"); }
		}
	});
	/*console.log(params);*/
	if (add) {
		onrLoadScript(src, false, {id:params.locScriptId});
	}
	return false;
}



function locFieldInit(params) {
	/*console.log(params);*/
	var newmap = ymaps;
	var inp = $("#" + params.locInputId);
	var val = inp.val();
	var coordinates = val;

	var win = inp.parents(".onr-window").eq(0);

	var center = [55.753994, 37.622093];
	var search = false;

	if (coordinates && typeof coordinates === "string") {
		let a = coordinates.split(",");
		if (a[0] && a[1]) {
			a[0] = a[0].trim();
			a[1] = a[1].trim();
			a[0] = parseFloat(a[0]);
			a[1] = parseFloat(a[1]);
			if (a[0] && a[1]) {
				center = [a[0], a[1]];
			}
		}
	} else {
		coordinates = false;
	}

	search = $("#" + params.locSearchInputId).val();
	if (coordinates && search == params.locDefaultSearchValue) { search = false; } 

	// Создание метки.
	var createPlacemark = function(coords) {
		return new newmap.Placemark(coords, {
			iconCaption: onrLng("search") + '...'
		}, {
			preset: 'islands#violetDotIconWithCaption',
			draggable: true
		});
	}

	// Определяем адрес по координатам (обратное геокодирование).
	var getAddress = function(coords) {
		if (!coords) { return false; }
		if (typeof coords !== "object") { return false; }
		if (coords[0]) { coords[0] = parseFloat(coords[0]); } else { coords[0] = 0; }
		if (coords[1]) { coords[1] = parseFloat(coords[1]); } else { coords[1] = 0; }
		if (!params.locPlacemark) { return false; }

		params.locPlacemark.properties.set('iconCaption', onrLng("search") + '...');
		newmap.geocode(coords).then(function (res) {
			var firstGeoObject = res.geoObjects.get(0);

			params.locPlacemark.properties
				.set({
				// Формируем строку с данными об объекте.
				iconCaption: [
					// Название населенного пункта или вышестоящее административно-территориальное образование.
					firstGeoObject.getLocalities().length ? firstGeoObject.getLocalities() : firstGeoObject.getAdministrativeAreas(),
					// Получаем путь до топонима, если метод вернул null, запрашиваем наименование здания.
					firstGeoObject.getThoroughfare() || firstGeoObject.getPremise()
				].filter(Boolean).join(', '),
				// В качестве контента балуна задаем строку с адресом объекта.
				balloonContent: firstGeoObject.getAddressLine()
			});
		});
	}

	// Поиск координат.
	if (search) {

		params.locMap = new newmap.Map(params.locId, {
			center: center,
			zoom: params.locZoom
		});

		newmap.geocode(search, {
			/**
             * Опции запроса
             * @see https://api.yandex.ru/maps/doc/jsapi/2.1/ref/reference/geocode.xml
             */
			// Сортировка результатов от центра окна карты.
			// boundedBy: params.locMap.getBounds(),
			// strictBounds: true,
			// Вместе с опцией boundedBy будет искать строго внутри области, указанной в boundedBy.
			// Если нужен только один результат, экономим трафик пользователей.
			results: 1
		}).then(function (res) {
			// Выбираем первый результат геокодирования.
			var firstGeoObject = res.geoObjects.get(0),
					// Координаты геообъекта.
					coords = firstGeoObject.geometry.getCoordinates(),
					// Область видимости геообъекта.
					bounds = firstGeoObject.properties.get('boundedBy');

			firstGeoObject.options.set('preset', 'islands#darkBlueDotIconWithCaption');
			// Получаем строку с адресом и выводим в иконке геообъекта.
			firstGeoObject.properties.set('iconCaption', firstGeoObject.getAddressLine());

			// Добавляем первый найденный геообъект на карту.
			params.locMap.geoObjects.add(firstGeoObject);
			// Масштабируем карту на область видимости геообъекта.
			params.locMap.setBounds(bounds, {
				// Проверяем наличие тайлов на данном масштабе.
				checkZoomRange: true
			});

			/**
                 * Все данные в виде javascript-объекта.
                 */
			//console.log('Все данные геообъекта: ', firstGeoObject.properties.getAll());

			/*
                var data = firstGeoObject.properties.getAll();
                var coordStr = "";
                if (data.boundedBy && typeof data.boundedBy === "object") {
                    var a = null;
                    if (data.boundedBy[0] && typeof data.boundedBy[0] === "object") { a = data.boundedBy[0]; }
                    if (!a && data.boundedBy[1] && typeof data.boundedBy[1] === "object") { a = data.boundedBy[1]; }
                    if (a && a[0] && a[1]) {
                        getAddress(a);
                        coordStr = a[0] + ", " + a[1];
                        coordStr = 'Координаты: <strong>' + coordStr + '</strong>';
                    }
                }
                */

			getAddress(coords);
			if (coords && coords[0] && coords[1]) { inp.val(coords[0] + ", " + coords[1]); }

			var autoSaveParams = {};
			if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams); }

			/**
                 * Метаданные запроса и ответа геокодера.
                 * @see https://api.yandex.ru/maps/doc/geocoder/desc/reference/GeocoderResponseMetaData.xml
                 */
			//console.log('Метаданные ответа геокодера: ', res.metaData);
			/**
                 * Метаданные геокодера, возвращаемые для найденного объекта.
                 * @see https://api.yandex.ru/maps/doc/geocoder/desc/reference/GeocoderMetaData.xml
                 */
			//console.log('Метаданные геокодера: ', firstGeoObject.properties.get('metaDataProperty.GeocoderMetaData'));
			/**
                 * Точность ответа (precision) возвращается только для домов.
                 * @see https://api.yandex.ru/maps/doc/geocoder/desc/reference/precision.xml
                 */
			//console.log('precision', firstGeoObject.properties.get('metaDataProperty.GeocoderMetaData.precision'));
			/**
                 * Тип найденного объекта (kind).
                 * @see https://api.yandex.ru/maps/doc/geocoder/desc/reference/kind.xml
                 */
			//console.log('Тип геообъекта: %s', firstGeoObject.properties.get('metaDataProperty.GeocoderMetaData.kind'));
			//console.log('Название объекта: %s', firstGeoObject.properties.get('name'));
			//console.log('Описание объекта: %s', firstGeoObject.properties.get('description'));
			//console.log('Полное описание объекта: %s', firstGeoObject.properties.get('text'));
			/**
                * Прямые методы для работы с результатами геокодирования.
                * @see https://tech.yandex.ru/maps/doc/jsapi/2.1/ref/reference/GeocodeResult-docpage/#getAddressLine
                */
			//console.log('\nГосударство: %s', firstGeoObject.getCountry());
			//console.log('Населенный пункт: %s', firstGeoObject.getLocalities().join(', '));
			//console.log('Адрес объекта: %s', firstGeoObject.getAddressLine());
			//console.log('Наименование здания: %s', firstGeoObject.getPremise() || '-');
			//console.log('Номер здания: %s', firstGeoObject.getPremiseNumber() || '-');

			/**
                 * Если нужно добавить по найденным геокодером координатам метку со своими стилями и контентом балуна, создаем новую метку по координатам найденной и добавляем ее на карту вместо найденной.
                 */
			/*
                params.locPlacemark = new newmap.Placemark(coords, {
                    iconContent: '' + search,
                    balloonContent: coordStr
                }, {
                    preset: 'islands#violetStretchyIcon'
                });
                params.locMap.geoObjects.add(params.locPlacemark);
                */

		});

	} else {

		params.locMap = new newmap.Map(params.locId, {
			center: center,
			zoom: params.locZoom
		}, {
			searchControlProvider: 'yandex#search'
		});

		params.locPlacemark = createPlacemark(center);
		params.locMap.geoObjects.add(params.locPlacemark);
		getAddress(center);

	}

	if (!params.locMap) { return false; }

	// Слушаем клик на карте.
	params.locMap.events.add('click', function (e) {
		var coords = e.get('coords');

		// Если метка уже создана – просто передвигаем ее.
		if (params.locPlacemark) {
			params.locPlacemark.geometry.setCoordinates(coords);
		}
		// Если нет – создаем.
		else {
			params.locPlacemark = createPlacemark(coords);
			params.locMap.geoObjects.add(params.locPlacemark);
			// Слушаем событие окончания перетаскивания на метке.
			params.locPlacemark.events.add('dragend', function () {
				getAddress(params.locPlacemark.geometry.getCoordinates());
			});
		}
		getAddress(coords);
		if (coords && coords[0] && coords[1]) { inp.val(coords[0] + ", " + coords[1]); }

		var autoSaveParams = {};
		if (onrAutoSaveStop) { onrAutoSaveStart(autoSaveParams); }
	});

	if (getWinSize().w <= getWinSize().m) { params.locMap.behaviors.disable(['drag', 'rightMouseButtonMagnifier']); }
	/*params.locMap.options.set('scrollZoomSpeed', 0.5);*/
	params.locMap.behaviors.disable('scrollZoom');

	win.on("resize", function() {
		params.locMap.container.fitToViewport();
	});

	win.find(".onr-full-screen").on("click", function(){
		$("#" + params.locId).css({transition:"none", opacity:0});
		setTimeout(function(){ params.locMap.container.fitToViewport(); }, 600);
		setTimeout(function(){ $("#" + params.locId).css({transition:"opacity 0.33s ease-in-out", opacity:1}); }, 630);
	});

	return false;
}



function onrLocationFieldStart(params) {
	if (!params || typeof params !== "object") { params = {}; }
	params.locApiKey = "75635109-508e-44da-94a5-e97eb4889981";
	params.locId = setID() + "locField";
	params.locScriptId = setID() + "locScript";
	params.locInputId = setID() + "ymapInput";
	params.locSearchInputId = setID() + "locSearchInput";
	params.locZoom = 16;
	params.locDefaultSearchValue = "";
	params.locMap = null;
	params.locPlacemark = null;
	/*console.log(params);*/
	if (params.params && typeof params.params === "object" && params.params.config && typeof params.params.config === "object" && params.params.config.language && typeof params.params.config.language === "string") {
		_loc_lang = params.params.config.language;
	}
	addLocationScriptFile(params);
	return onrLocationField(params);
}