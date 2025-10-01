<?php // author: Шаклеин Максим (Shaklein Maksim) (c) dec 2022
if (!isset($onrIndex) || !isset($pageHtml) || isset($pageHtml) && !is_array($pageHtml)) { die(); }
$colorCss = '';
$testColors1 = ''; /**/
$themeColor = "";
if (isset($mainColor) && !empty($mainColor)) {
	$themeColor = $mainColor;
	if (!isset($currentFontColor)) {
		$currentFontColor = '#fff';
		if (onrIsColorLight($mainColor)) { $currentFontColor = '#000'; }
	}
	$themeColorsLight = onrColorTones($mainColor, 9, 3, false, false, true);
	$themeColorsDark = onrColorTones($mainColor, 3, 3, true, true);
	$themeColorLight1 = $themeColorsLight[1];
	$themeColorLight2 = $themeColorsLight[2];
	$themeColorLight3 = $themeColorsLight[3];
	$themeColorLight4 = $themeColorsLight[4];
	$themeColorLight5 = $themeColorsLight[5];
	$themeColorLight6 = $themeColorsLight[6];
	$themeColorLight7 = $themeColorsLight[7];
	$themeColorLight8 = $themeColorsLight[8];
	$themeColorLight9 = $themeColorsLight[9];
	$themeColorDark1 = $themeColorsDark[1];
	$themeColorDark2 = $themeColorsDark[2];
	$themeColorDark3 = $themeColorsDark[3];
	/*common*/
	$colorCss .= '.custom a, .dialog a{color:' . $themeColorDark3 . '}';
	$colorCss .= '.custom a:hover, .dialog a:hover{color:' . $themeColorLight1 . '}';
	/*form*/
	$colorCss .= '.custom .form button, .custom .form a.button{background:' . $mainColor . ';color:' . $currentFontColor . '}';
	//$colorCss .= '.custom .result .rooms .room-buttons .btn {background:' . $mainColor . ';color:' . $currentFontColor . '}';
	$colorCss .= '.custom .form button:after, .custom .form a.button:after{background:' . $themeColorLight3 . '}';
	$colorCss .= '.custom .booking-form form .table.booking-dates .row .cell.icon.btn[tabindex] i{background:' . $themeColorLight1 . '}';
	$colorCss .= '@media screen and (min-width:800px){';
	//$colorCss .= '.custom .result .rooms .room-buttons .btn:hover{background:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .booking-form form .table.booking-dates .row .cell.icon.btn[tabindex]:hover i{background:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .booking-form .add-room > a:not(.disabled):hover {color:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .booking-form .add-room > a:not(.disabled):hover span {border-color:' . $themeColorDark3 . '}';
	$colorCss .= '}';
	//$colorCss .= '.custom .result .rooms .room-buttons .btn:active{background:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .booking-form form .table.booking-dates .row .cell.icon.btn[tabindex]:active i{background:' . $themeColorDark2 . '}';
	$colorCss .= '.custom .booking-form .add-room > a:not(.disabled):active {color:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .booking-form .add-room > a:not(.disabled):active span {border-color:' . $themeColorDark3 . '}';
	/*ui*/
	$colorCss .= '.custom .container-calendar .table-calendar tr td input[type="checkbox"]:checked + span.date-number{background:' . $mainColor . '}';
	$colorCss .= '.custom .container-calendar .table-calendar tr td input[type="checkbox"]:checked + span.date-number, .custom .container-calendar .table-calendar tr td.date-range span.date-number, .container-calendar .table-calendar tr td.hover-range span.date-number{color:' . $currentFontColor . '}';
	$colorCss .= '.custom .container-calendar .table-calendar tr td.date-range-start input[type="checkbox"]:checked + span.date-number, .custom .container-calendar .table-calendar tr td.date-range-end input[type="checkbox"]:checked + span.date-number{background-color:' . $mainColor . '}';
	$colorCss .= '.custom .container-calendar .table-calendar tr td.date-range span.date-number{background-color:' . $themeColorLight3 . '}';
	//$colorCss .= '.custom .container-calendar .table-calendar tr td.hover-range span.date-number{background-color:' . $themeColorLight9 . '}';
	$colorCss .= '.custom .range-calendar .table-calendar tr td.date-range:not(.date-range-end) span.date-number:after, .custom .range-calendar .table-calendar tr td.hover-range:not(.date-range-end, .date-range, .hover-range-end) span.date-number:after, .custom .range-calendar .table-calendar tr td.date-range-end.hover-range span.date-number:after{background-color:' . $themeColorLight3 . ';color:' . $currentFontColor . '}';
	$colorCss .= '.custom .container-calendar .table-calendar tr td.hover-range:not(.date-range-end, .date-range, .hover-range-end) span.date-number:after, .custom .container-calendar .table-calendar tr td.date-range-end.hover-range span.date-number:after{color:' . $themeColorDark1 . ';background-color:#E9ECF4}';
	$colorCss .= '@media screen and (min-width:800px){';
	$colorCss .= '.custom .range-calendar .table-calendar tr td.date-range:hover span.date-number{background-color:' . $themeColorLight1 . '}';
	$colorCss .= '}';
	$colorCss .= '.custom .container-select .select-options-list ul li.select-option.option-selected{background-color:' . $mainColor . ';color:' . $currentFontColor . '}';
	/*menu*/
	$colorCss .= '.custom .nav nav ul li .sub ul li.current > .link, .custom .nav nav ul li .sub ul li.current > div.link{color:' . $currentFontColor . '}';
	$colorCss .= '.custom .white .nav nav > ul > li.current > .link, .custom .white .nav nav > ul > li.current > div.link{color:' . $currentFontColor . '}';
	$colorCss .= '@media screen and (min-width:800px){';
	$colorCss .= '.custom .white .nav nav ul li.current > .link, .custom .white .nav nav ul li.current > .link:active, .custom .nav nav ul li .sub ul li.current > .link, .custom .white .nav nav > ul > li.current > .link{background-color:' . $mainColor . '}';
	$colorCss .= '}';
	$colorCss .= '@media screen and (max-width:800px){';
	$colorCss .= '.custom .nav nav > ul > li.current:not(.parent) > .link, .custom .nav nav ul li .sub ul li.current:not(.parent) > .link{background-color:' . $themeColorLight1 . '}';
	$colorCss .= '.custom .nav nav ul li.parent.current > .link, .custom .nav nav ul li.parent.current > div.link, .custom .nav nav ul li .sub ul li.parent.current > .link, .custom .nav nav ul li .sub ul li.parent.current > div.link{color:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .nav nav ul li .sub ul li.parent.current > .link svg, .custom .nav nav ul li .sub ul li.parent.current > .link svg g, .custom .nav nav ul li .sub ul li.parent.current > .link svg path, .custom .nav nav ul li .sub ul li.parent.current > .link svg rect, .custom .nav nav ul li .sub ul li.parent.current > .link svg circle, .custom .nav nav ul li .sub ul li.parent.current > .link svg polygon {fill:' . $themeColorDark3 . '}';
	$colorCss .= '.custom .nav nav ul li .sub ul li.parent.current > div.link svg, .custom .nav nav ul li .sub ul li.parent.current > div.link svg g, .custom .nav nav ul li .sub ul li.parent.current > div.link svg path, .custom .nav nav ul li .sub ul li.parent.current > div.link svg rect, .custom .nav nav ul li .sub ul li.parent.current > div.link svg circle, .custom .nav nav ul li .sub ul li.parent.current > div.link svg polygon {fill:' . $themeColorDark3 . '}';
	$colorCss .= '}';
	$colorCss .= '.custom .nav nav ul li .sub ul li.current > .link svg, .custom .nav nav ul li .sub ul li.current > .link svg g, .custom .nav nav ul li .sub ul li.current > .link svg path, .custom .nav nav ul li .sub ul li.current > .link svg rect, .custom .nav nav ul li .sub ul li.current > .link svg circle, .custom .nav nav ul li .sub ul li.current > .link svg polygon{fill:' . $currentFontColor . '}';
	$colorCss .= '.custom .white .nav nav > ul > li.current > .link svg, .custom .white .nav nav > ul > li.current > .link svg g, .custom .white .nav nav > ul > li.current > .link svg path, .custom .white .nav nav > ul > li.current > .link svg rect, .custom .white .nav nav > ul > li.current > .link svg circle, .custom .white .nav nav > ul > li.current > .link svg polygon{fill:' . $currentFontColor . '}';
	$colorCss .= '@media screen and (max-width:800px){';
	$colorCss .= '.custom .nav nav ul li.parent.current > .link svg, .custom .nav nav ul li.parent.current > .link svg g, .custom .nav nav ul li.parent.current > .link svg path, .custom .nav nav ul li.parent.current > .link svg rect, .custom .nav nav ul li.parent.current > .custom .link svg circle, .nav nav ul li.parent.current > .link svg polygon{fill:' . $themeColorDark3 . '}';
	/* only-parent-current */
	$colorCss .= '.custom .nav nav ul li.parent.current.only-parent-current > .link, .custom .nav nav ul li.parent.current.only-parent-current > div.link{color:' . $currentFontColor . '}';
	$colorCss .= '.custom .nav nav ul li.parent.current.only-parent-current > .link svg, .custom .nav nav ul li.parent.current.only-parent-current > .link svg g, .custom .nav nav ul li.parent.current.only-parent-current > .link svg path, .custom .nav nav ul li.parent.current.only-parent-current > .link svg rect, .custom .nav nav ul li.parent.current.only-parent-current > .link svg circle, .custom .nav nav ul li.parent.current.only-parent-current > .link svg polygon{fill:' . $currentFontColor . '}';
	$colorCss .= '.custom .nav nav ul li.parent.current.only-parent-current > div.link svg, .custom .nav nav ul li.parent.current.only-parent-current > div.link svg g, .custom .nav nav ul li.parent.current.only-parent-current > div.link svg path, .custom .nav nav ul li.parent.current.only-parent-current > div.link svg rect, .custom .nav nav ul li.parent.current.only-parent-current > div.link svg circle, .custom .nav nav ul li.parent.current.only-parent-current > div.link svg polygon{fill:' . $currentFontColor . '}';
	/* sub only-parent-current */
	$colorCss .= '.custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link{color:' . $currentFontColor . '}';
	$colorCss .= '.custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link svg, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link svg g, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link svg path, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link svg rect, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link svg circle, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link svg polygon{fill:' . $currentFontColor . '}';
	$colorCss .= '.custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link svg, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link svg g, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link svg path, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link svg rect, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link svg circle, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link svg polygon{fill:' . $currentFontColor . '}';
	/* background only-parent-current */
	$colorCss .= '.custom .nav nav ul li.parent.current.only-parent-current > .link, .custom .nav nav ul li.parent.current.only-parent-current > div.link{background-color:' . $mainColor . '}';
	$colorCss .= '.custom .nav nav ul li .sub ul li.parent.current.only-parent-current > .link, .custom .nav nav ul li .sub ul li.parent.current.only-parent-current > div.link{background-color:' . $mainColor . '}';
	$colorCss .= '}';
	$colorCss .= '.custom .back-link a, .custom .back-link a:hover, .custom .back-link a:visited {background:' . $mainColor . ';color:' . $currentFontColor . '}';
	$colorCss .= '@media screen and (min-width:800px) {.custom .back-link a:hover {color:' . $currentFontColor . ';background:' . $themeColorLight2 . '}}';
	$colorCss .= '.custom .back-link a:active {background:' . $themeColorLight2 . '}';
	/*top*/
	//$colorCss .= '.custom .home-top-info a {background:' . $themeColorLight9 . '}';
	
	/* testColors */
	foreach($themeColorsLight as $i => $c) {
		$testColors1 .= '<td style="border:none;padding:12px 9px;color:' . $currentFontColor . ';background:' . $c . ';">' . $c . '</td>';
	}
	if (!empty($testColors1)) { 
		$testColors1 = '<table style="border:none;border-collapse:collapse;border-spacing:0;width:100%;margin-top:21px"><tr>' . $testColors1 . '</tr></table>'; 
	}
	/* /testColors */
	
	$colorCss .= '.custom header .line .table .row .cell.tool .tool-menu ul li.current a, .custom header .line .table .row .cell.tool .tool-menu ul li.current a:hover, .custom header .line .table .row .cell.tool .tool-menu ul li.current a:active {color:' . $currentFontColor . ';background-color:' . $mainColor . '}';
	
	/* checked main color*/
	//$colorCss .= '.custom .line .result .rooms.multiple .column .room.selected:after{border-color:' . $themeColorLight1 . '}';
	//$colorCss .= '@media screen and (max-width:800px){.custom .line .result .rooms .column .room.selected:after{border-color:' . $themeColorLight1 . '}}';
	//$colorCss .= '.custom .line .result .rooms .column .room:before {background-image:url("' . $onrThemePath . '/img/checked.svg.php?color=' . str_replace('#', '', $themeColorLight1) . '&v=5")}';
	//$colorCss .= '.custom .result .rooms .room-buttons label .btn.selected, .custom .result .rooms .room-buttons label .btn.selected:hover, .custom .result .rooms .room-buttons label .btn.selected:active{background:' . $mainColor . '}';
	
	$colorCss .= '.custom .result .rooms .room.selected .room-buttons .btn.arrange{color:' . $currentFontColor . ';background:' . $mainColor . '}';
	$colorCss .= '@media screen and (min-width:800px) {.custom .result .rooms .room.selected .room-buttons .btn.arrange:hover{background:' . $themeColorLight2 . '}}';
	$colorCss .= '.custom .result .rooms .room.selected .room-buttons .btn.arrange:active {background:' . $themeColorLight2 . '}';
	
	$colorCss .= '.details .form button.green:after, .details .form a.button.green:after{background:' . $themeColorLight3 . '}';
	$colorCss .= '.details .form button.green, .details .form a.button.green{background:' . $mainColor . '}';
	
	$colorCss .= '@media screen and (min-width:800px){.custom .list-top .thumbs-switch button:hover{color:' . $themeColorDark1 . '}}';
	$colorCss .= '.custom .list-top .thumbs-switch button.current{background-color:' . $mainColor . ';color:' . $currentFontColor . '}';
	
	$colorCss .= '.custom .page-content .list .list-item .item-bottom .btn{background-color:' . $mainColor . ';color:' . $currentFontColor . '}';
	$colorCss .= '@media screen and (min-width:800px) {.custom .page-content .list .list-item .item-bottom .btn:hover {background-color:' . $themeColorLight3 . '}}';
	$colorCss .= '.custom .page-content .list .list-item .item-bottom .btn:active {background-color:' . $themeColorLight3 . '}';

	$colorCss .= '.custom .parts-nav li a, .custom .parts-nav li span{background-color:' . $mainColor . ';color:' . $currentFontColor . '}';
	$colorCss .= '@media screen and (min-width:800px) {.custom .parts-nav li a:hover{background-color:' . $themeColorLight3 . ';color:' . $currentFontColor . '}}';
	$colorCss .= '.custom .parts-nav li a:active{background-color:' . $themeColorLight3 . ';color:' . $currentFontColor . '}';
	/*swiper*/
	$colorCss .= '.custom .swiper-pagination-bullet-active, .details .swiper-pagination-bullet-active {background:' . $themeColorLight1 . '}';
	//$colorCss .= '.custom .swiper-button-next, .custom .swiper-button-prev, .details .swiper-button-next, .details .swiper-button-prev{color:' . $themeColorLight1 . '}';
}
if (isset($homeTopBackgroundColor) && !empty($homeTopBackgroundColor)) {
	$themeBackgroundColorsLight = onrColorTones($homeTopBackgroundColor, 3, 3, true, false);
	$themeBackgroundColorsDark = onrColorTones($homeTopBackgroundColor, 3, 3, true, true);
	$themeBackgroundColorLight1 = $themeBackgroundColorsLight[1];
	$themeBackgroundColorLight2 = $themeBackgroundColorsLight[2];
	$themeBackgroundColorLight3 = $themeBackgroundColorsLight[3];
	$themeBackgroundColorDark1 = $themeBackgroundColorsDark[1];
	$themeBackgroundColorDark2 = $themeBackgroundColorsDark[2];
	$themeBackgroundColorDark3 = $themeBackgroundColorsDark[3];
	if (!isset($homeTopFontInvColor)) { $homeTopFontInvColor = '#000'; }
	if (!isset($homeTopFontColor)) {
		$homeTopFontColor = '#fff';
		if (onrIsColorLight($homeTopBackgroundColor)) { 
			$homeTopFontColor = '#000';
			$homeTopFontInvColor = '#fff';
		}
	}
	$colorCss .= '@media screen and (min-width:800px){';
	$colorCss .= '.custom .nav nav > ul > li > .link{color:' . $homeTopFontColor . '}';
	$colorCss .= '.custom .nav nav > ul > li > .link svg, .custom .nav nav > ul > li > .link svg g, .custom .nav nav > ul > li > .link svg path, .custom .nav nav > ul > li > .link svg rect, .custom .nav nav > ul > li > .link svg circle, .custom .nav nav > ul > li > .link svg polygon{fill:' . $homeTopFontColor . '}';
	$colorCss .= '.custom .nav nav > ul > li.current > .link svg, .custom .nav nav > ul > li.current > .link svg g, .custom .nav nav > ul > li.current > .link svg path, .custom .nav nav > ul > li.current > .link svg rect, .custom .nav nav > ul > li.current > .link svg circle, .custom .nav nav > ul > li.current > .link svg polygon{fill:' . $homeTopFontColor . '}';
	$colorCss .= '.custom .underline .nav nav > ul > li > .link:after{background: linear-gradient(90deg, rgba(255,255,255,0), ' . $homeTopFontColor . ', rgba(255,255,255,0))}';
	$colorCss .= '}';
	$colorCss .= '.custom header .line.header, .custom header .line.header:nth-child(odd), .custom .nav .menu-button{color:' . $homeTopFontColor . '}';
	$colorCss .= '.custom .nav .menu-button svg, .custom  .nav .menu-button svg g, .custom  .nav .menu-button svg path, .custom  .nav .menu-button svg rect, .custom  .nav .menu-button svg circle, .custom  .nav .menu-button svg polygon{fill:' . $homeTopFontColor . '}';
	/*home top*/
	$colorCss .= '@media screen and (max-width:800px){';
	$colorCss .= '.custom header .line.header .inner > .table{background-color:' . $homeTopBackgroundColor . '}';
	$colorCss .= '}';
	//$colorCss .= '.custom .home-top-info a{background:' . $homeTopFontColor . ';color:' . $homeTopFontInvColor . '}';
	if ($homeTopFontColor == '#000') {
		$colorCss .= '.custom header .line.header:after {background-image: linear-gradient(0deg, rgba(255,255,255,0), rgba(255,255,255,0.45))}';
	}
	$colorCss .= '.custom header .line.home .table .row .cell.tool > button{color:' . $homeTopFontColor . '}';
	//$colorCss .= '.custom .result .rooms .column .column-title{background-color:' . $homeTopBackgroundColor . ';color:' . $homeTopFontColor . '}';
	//$colorCss .= '.custom .line .result .rooms .column .column-title:after{border-top-color:' . $homeTopBackgroundColor . '}';
	$colorCss .= '.custom .result .rooms .conveniences ul li .info{background-color:' . $homeTopBackgroundColor . ';color:' . $homeTopFontColor . '}';
	$colorCss .= '.custom .line .result .rooms .conveniences ul li .info:after { border-bottom-color:' . $homeTopBackgroundColor . '}';
	$colorCss .= '.custom .result .rooms .room-buttons label .btn, .custom .result .rooms .room-buttons label .btn:hover, .custom .result .rooms .room-buttons label .btn:active{background-color:' . $homeTopBackgroundColor . ';color:' . $homeTopFontColor . '}';
	$colorCss .= '@media screen and (min-width: 800px) {';
	$colorCss .= '.custom .nav nav > ul > li.current > .link, .custom .nav nav > ul > li.current > div.link {color:' . $homeTopFontColor . '}';
	$colorCss .= '}';
}
if (isset($footerColor) && !empty($footerColor)) {
	$footerFontColor = '#fff';
	$footerLinkColor = '#000';
	$footerLinkHoverColor = '#000';
	$footerCellsBorderColor = '';
	if (isset($mainColor) && !empty($mainColor)) { $footerLinkColor = $mainColor; }
	if (isset($themeColorLight3) && !empty($themeColorLight3)) { $footerLinkColor = $themeColorLight3; }
	if (isset($themeColorLight6) && !empty($themeColorLight6)) { $footerLinkHoverColor = $themeColorLight6; }
	if (onrIsColorLight($footerColor)) {
		$footerFontColor = '#000';
		if (isset($mainColor) && !empty($mainColor)) { $footerLinkColor = $mainColor; }
		if (isset($themeColorLight3) && !empty($themeColorLight3)) { $footerLinkHoverColor = $themeColorLight3; }
		$footerColorDark = onrColorTones($footerColor, 3, 3, true, true);
		if (isset($footerColorDark[2])) { $footerCellsBorderColor = $footerColorDark[2]; }
	}
	$colorCss .= '.custom footer .line.footer {color:' . $footerFontColor . ';background-color:' . $footerColor . '}';
	$colorCss .= '.custom footer .line.footer a {color:' . $footerLinkColor . '}';
	$colorCss .= '.custom footer .line.footer a:hover {color:' . $footerLinkHoverColor . '}';
	$colorCss .= '.custom footer .line.footer svg, .custom footer .line.footer svg g, .custom footer .line.footer svg path, .custom footer .line.footer svg rect, .custom footer .line.footer svg circle, .custom footer .line.footer svg polygon{fill:' . $footerColor . '}';
	$colorCss .= '.custom footer .line.footer a svg, .custom footer .line.footer a svg g, .custom footer .line.footer a svg path, .custom footer .line.footer a svg rect, .custom footer .line.footer a svg circle, .custom footer .line.footer a svg polygon{fill:' . $footerLinkColor . '}';
	$colorCss .= '.custom footer .line.footer a:hover svg, .custom footer .line.footer a:hover svg g, .custom footer .line.footer a:hover svg path, .custom footer .line.footer a:hover svg rect, .custom footer .line.footer a:hover svg circle, .custom footer .line.footer a:hover svg polygon{fill:' . $footerLinkHoverColor . '}';
	if (!empty($footerCellsBorderColor)) {
		$colorCss .= '.custom footer .line.footer table tr th, .custom footer .line.footer table tr td {border-color:' . $footerCellsBorderColor . '}';
	}
	$footerBendColor = str_replace('#', '', $footerColor);
	$colorCss .= '.custom footer .line.footer.bending:before{background-image:url("' . $onrThemePath . OR_DIRECTORY_SEPARATOR . 'css' . OR_DIRECTORY_SEPARATOR . 'bending.svg.php?color=' . $footerBendColor . '&_1")}';
} else {
	$footerLinkColor = '';
	$footerLinkHoverColor = '';
	if (isset($mainColor) && !empty($mainColor)) { $footerLinkColor = $mainColor; }
	if (isset($themeColorLight3) && !empty($themeColorLight3)) { $footerLinkColor = $themeColorLight3; }
	if (isset($themeColorLight6) && !empty($themeColorLight6)) { $footerLinkHoverColor = $themeColorLight6; }
	if ($footerLinkColor) {
		$colorCss .= '.custom footer .line.footer a {color:' . $footerLinkColor . '}';
		$colorCss .= '.custom footer .line.footer a svg, .custom footer .line.footer a svg g, .custom footer .line.footer a svg path, .custom footer .line.footer a svg rect, .custom footer .line.footer a svg circle, .custom footer .line.footer a svg polygon{fill:' . $footerLinkColor . '}';
	}
	if ($footerLinkHoverColor) {
		$colorCss .= '.custom footer .line.footer a:hover {color:' . $footerLinkHoverColor . '}';
		$colorCss .= '.custom footer .line.footer a:hover svg, .custom footer .line.footer a:hover svg g, .custom footer .line.footer a:hover svg path, .custom footer .line.footer a:hover svg rect, .custom footer .line.footer a:hover svg circle, .custom footer .line.footer a:hover svg polygon{fill:' . $footerLinkHoverColor . '}';
	}
}
if (!empty($colorCss)) { $colorCss = '<style id="custom_color">' . $colorCss . '</style>'; }

$jsRoomPageName = 'room';
if (isset($onrThemeConfig['pages']['rooms']['key']) && is_string($onrThemeConfig['pages']['rooms']['key'])) { $jsRoomPageName = $onrThemeConfig['pages']['rooms']['key']; }
$jsRoomsPageName = 'rooms';
if (isset($onrRoomsTable)) { $jsRoomsPageName = $onrRoomsTable; }

if (!isset($noBookingForm)) { $noBookingForm = false; }

$jsStatusPageName = 'status';
foreach($onrThemeConfig['pages'] as $pk => $pcf) {
	if (isset($pcf['status']) && !empty($pcf['status'])) {
		$jsStatusPageName = $pk;
		break;
	}
}

if (!isset($allowShare)) { $allowShare = 0; }

if (isset($pageHtml['image']) && !empty($pageHtml['image'])) {
	$ogimage = $pageHtml['image'];
	$ogimageSize = onrGetImageSize($ogimage);
	if ($ogimageSize['width'] && $ogimageSize['height']) {
		$ogimageWidth = $ogimageSize['width'];
		$ogimageHeight = $ogimageSize['height'];
	}
	$ogimage = myHomeUrl() . $ogimage;
}


header('Content-Type: text/html; charset=utf-8');
header('X-UA-Compatible: IE=edge');

?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $lang; ?>" lang="<?php echo $lang; ?>">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=6">
		<meta name="msapplication-tap-highlight" content="no">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		
		<?php if ($favicon) { ?>
		<link rel="shortcut icon" href="<?php echo $favicon; ?>" type="image/x-icon">
		<link rel="icon" href="<?php echo $favicon; ?>" type="image/x-icon">
		<?php } ?>
		
		<title><?php echo $tabTitle; ?></title>
		<meta name="title" content="<?php echo onrHtmlData($tabTitle); ?>">
		<meta name="description" content="<?php echo onrHtmlData($metaDescription); ?>">
		
		<meta property="og:title" content="<?php echo onrHtmlData($metaTitle); ?>">
		<meta property="og:description" content="<?php echo onrHtmlData($metaDescription); ?>">
		<meta property="og:url" content="<?php echo $myurl; ?>">
		<meta property="og:type" content="website">
		<meta name="copyright" content="© <?php echo onrHtmlData($title); ?>">
		
		<?php if ($ogimage) { ?>
		<link rel="image_src" href="<?php echo $ogimage; ?>">
		<link rel="apple-touch-icon" href="<?php echo $ogimage; ?>" type="<?php echo onrGetMimeType($ogimage); ?>">
		<meta name="msapplication-TileImage" content="<?php echo $ogimage; ?>">
		<meta name="msapplication-square<?php echo $ogimageWidth; ?>x<?php echo $ogimageHeight; ?>logo" content="<?php echo $ogimage; ?>">
		<meta property="og:image" content="<?php echo $ogimage; ?>">
		<meta property="og:image:secure_url" content="<?php echo $ogimage; ?>">
		<meta property="og:image:type" content="<?php echo onrGetMimeType($ogimage); ?>">
		<meta property="og:image:width" content="<?php echo $ogimageWidth; ?>">
		<meta property="og:image:height" content="<?php echo $ogimageHeight; ?>">
		<?php } ?>
		
		<style>
			body {
				color:#000;
				margin:0;
				padding:0;
				font-size:18px;	
				font-family:system-ui, sans-serif, Tahoma, Arial, Helvetica;
				position:relative;
			}
			.main { opacity:0.01; }
			@media screen and (max-width:800px) {.nav .menu-button + ul { transform: translateX(100%); }}
			[class^="icon-"]:before, [class*=" icon-"]:before { content:"\2742"; font-style:normal;font-weight:normal; font-family:Tahoma,Arial,Verdana,Helvetica; text-align:center; display:inline-block; line-height:1; width:auto; min-width:1em; margin:0 auto; }
		</style>
		<?php foreach($headerStyles as $i => $s) { echo onrThemeCSS($onrThemeConfig, 'html', false, $i); } ?>
		<?php echo onrThemePrefetch($onrThemeConfig); ?>
		<?php echo onrThemePreload($onrThemeConfig); ?>
		
		<noscript>
			<?php if (!$noscript) { ?>
			<meta http-equiv="refresh" content="0; url=<?php echo $myurl; ?><?php echo onrGetChar($myurl); ?>noscript">
			<?php } ?>
			<style>
				.main { opacity:1; }
			</style>
			<?php echo onrThemeCSS($onrThemeConfig); ?>
			<link rel="stylesheet" href="<?php echo $onrThemePath; ?>/css/noscript.css?v=<?php echo $version; ?>">
		</noscript>
		
		<?php if (isset($onrThemeConfig['noindex']) && !empty($onrThemeConfig['noindex'])) { ?>
		<meta name="robots" content="noindex, nofollow">
		<?php } ?>
		<?php echo $colorCss; ?>
		<?php if (!empty($customCSS)) { ?>
		<style id="custom_css"><?php echo $customCSS; ?></style>
		<?php } ?>
		<?php if (isset($homeTabColor) && !empty($homeTabColor)) { ?>
		<meta name="theme-color" content="<?php echo $homeTabColor; ?>">
		<?php } ?>
		<?php if (isset($orderData) && !empty($orderData)) { ?>
		<meta http-equiv="refresh" content="180">
		<?php } ?>
	</head>

	<body class="body">
		<div id="main" class="main wrapper<?php if (isset($colorCss) && !empty($colorCss)) { ?> custom<?php } ?>">
	<?php
		include_once($onrThemeTemplatesDir . OR_DIRECTORY_SEPARATOR . 'header.php');
		include_once($onrThemeTemplatesDir . OR_DIRECTORY_SEPARATOR . 'content.php');
		include_once($onrThemeTemplatesDir . OR_DIRECTORY_SEPARATOR . 'footer.php');
	?>
			<button id="backToTop" class="back-top box-shadow-small" title="<?php echo onrTranslate('up'); ?>"><i class="icon-up-open-1"></i></button>
			
		</div>
		
		<?php echo onrThemeJS($onrThemeConfig, 'html', false, 'main'); ?>
		<script>
			var _home = "<?php echo myHomeUrl(); ?>";
			var _version = "<?php echo $version; ?>";
			var _lang = "<?php echo $lang; ?>";
			var _maxCalendarDays = <?php echo $maxCalendarDays; ?>;
			var _minCalendarDays = <?php echo $minCalendarDays; ?>;
			var _minBookingDate = "<?php echo $minBookingDate; ?>";
			var _maxBookingDate = "<?php echo $maxBookingDate; ?>";
			var _todayDate = "<?php echo $todayDate; ?>";
			var _defaultDates = null; /* default dates selected ("2023-08-17 - 2023-08-24") */
			var _rangeDates = 0; /* default dates range days by today */
			var _calendarYears = [0,<?php echo $maxCalendarYears; ?>];
			var _disabledDates = <?php echo $disabledDates; ?>;
			var _themePath = "<?php echo $onrThemePath; ?>";
			var _themeColor = "<?php echo $themeColor; ?>";
			var _siteConf = {names:{room:"<?php echo $jsRoomPageName; ?>",rooms:"<?php echo $jsRoomsPageName; ?>",status:"<?php echo $jsStatusPageName; ?>"}};
			var _maxRooms = <?php echo $maxRooms; ?>;
			var _maxChildren = <?php echo $maxChildren; ?>;
			var _maxAdults = <?php echo $maxAdults; ?>;
			var _styles = "<?php echo onrThemeCSS($onrThemeConfig, false, false, false, $headerStyles); ?>";
			var _scripts = <?php echo onrThemeJS($onrThemeConfig, false, false, false, 'main'); ?>;
			var _translate = <?php echo json_encode($onrThemeConfig['translate'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
			var _share = <?php echo $allowShare; ?>;
			function lng(s, r) {
				if (!s || typeof s !== "string") { return ""; }
				if (!isVar(_translate)) { return s; }
				if (_translate[s] && isData(_translate[s])) {
					var str = _translate[s].toString();
					if (!isData(r)) { r = ""; } else { r = r.toString(); }
					var sub = "%s";
					if (!r) { sub = " %s"; }
					str = strReplace(sub, r, str);
					return str; 
				}
				return s;
			}
			getElement("main").style.opacity = 0;
			documentLoad(_styles, _scripts, function(prm) {
				getElement("main").style.opacity = 1;
				loadingImages(getElement("header"), function(prm) { /*console.log(prm);*/ }, {anyway:true,tempClassName:"loading-image"});
				<?php if (isHome() && !$noBookingForm) { ?>
				bookingForm({translate:_translate,defaultDates:_defaultDates,rangeDates:_rangeDates,years:_calendarYears,opacity:0.6});
				<?php } ?>
				<?php if (isPage()) { ?>
				<?php if (isset($pageHtml['booking'])) { ?>
				bookingForm({translate:_translate,defaultDates:_defaultDates,rangeDates:_rangeDates,years:_calendarYears,opacity:0.6});
				<?php } ?>
				sliderInPage();
				<?php } ?>
			});
		</script>
		<?php if (!empty($customJS)) { ?>
		<script id="custom_js"><?php echo $customJS; ?></script>
		<?php } ?>
	</body>
</html>