<?php 
if (!isset($thisRoom)) { $thisRoom = false; }
if (!isset($maxRooms)) { $maxRooms = 1; }
if (!isset($aggregatorQuery)) { $aggregatorQuery = null; }
$aggregatorSelectLoc = '';
if (!empty($aggregatorQuery) && is_array($aggregatorQuery)) {
	foreach($aggregatorQuery as $aselName => $aselOpts) {
		if (is_string($aselName) && is_array($aselOpts) && !empty($aselName) && !empty($aselOpts)) {
			$aggregatorSelectLoc .= '<div class="fltr-cell" style="width:' . (100 / count($aggregatorQuery)) . '%;" title="' . onrTranslate($aselName) . '">';
			$aggregatorSelectLoc .= '<div class="fltr-inner">';
			$aggregatorSelectLoc .= '<span>' . onrTranslate($aselName) . ':</span>';
			$aggregatorSelectLoc .= '<label area-label="' . $aselName . '">';
			$aggregatorSelectLoc .= '<select name="location[' . $aselName . ']">';
			$aggregatorSelectLoc .= '<option value="">' . onrTranslate('All') . '</option>';
			foreach($aselOpts as $aseloi => $aselVal) {
				$aselVal = onrTranslate($aselVal);
				$aggregatorSelectLoc .= '<option value="' . $aselVal . '">' . $aselVal . '</option>';
			}
			$aggregatorSelectLoc .= '</select>';
			$aggregatorSelectLoc .= '</label>';
			$aggregatorSelectLoc .= '</div>';
			$aggregatorSelectLoc .= '</div>';
		}
	}
}
?>
<div id="booking_area" class="booking-form<?php if (!$thisRoom) { ?> category-form<?php } ?>">

	<form id="booking_form" method="post" action="?query" class="form" <?php if ($thisRoom && onrIsString($thisRoom)) { ?> data-room="<?php echo $thisRoom; ?>"<?php } ?>>
	
		<?php if ($thisRoom) { ?><input type="hidden" name="room_id" value="<?php echo $thisRoom; ?>"><?php } ?>
		
		<?php if ($aggregatorSelectLoc) { ?>
		<div id="booking_filters" class="fltr-location">
			<div class="fltr-table">
				<?php echo $aggregatorSelectLoc; ?>
			</div>
		</div>
		<div class="clear"></div>
		<?php } ?>
		
		<div class="table form-table">
			<div class="row">
				<div class="cell left">
					<div id="booking_calendar" class="booking-calendar wait">
						<div class="noscript-fields">
							<div class="field date-start">
								<p class="field-title"><?php echo onrTranslate('Arrival date'); ?>:</p>
								<label>
									<input type="date" name="date[0]" min="<?php echo date('Y-m-d'); ?>" value="<?php echo $startDate; ?>" aria-label="start">
								</label>
							</div>
							<div class="field date-end">
								<p class="field-title"><?php echo onrTranslate('Departure date'); ?>:</p>
								<label>
									<input type="date" name="date[1]" min="<?php echo date('Y-m-d', strtotime("+1 days", time())); ?>" value="<?php echo $endDate; ?>" aria-label="end">
								</label>
							</div>
						</div>
					</div>
				</div>
				
				<div id="booking_form_fields" class="cell right">
					<div class="inner period-info">
						<div class="table booking-dates">
							<div class="row booking-date-start">
								<div class="cell icon"><i class="icon-right"></i></div>
								<div class="cell name"><span><?php echo onrTranslate('Arrival date'); ?>:</span></div>
								<div class="cell value"><strong class="empty" id="date_start"><?php echo onrTranslate('Not specified'); ?></strong></div>
								<div class="cell icon btn">
									<a href="javascript:void(0);" id="dates_reset" class="button reset" title="<?php echo onrTranslate('Reset'); ?>" data-disabled="1" rel="nofollow"><i class="icon-close"></i></a>
								</div>
							</div>
							<div class="row booking-date-end">
								<div class="cell icon"><i class="icon-left"></i></div>
								<div class="cell name"><span><?php echo onrTranslate('Departure date'); ?>:</span></div>
								<div class="cell value"><strong class="empty" id="date_end"><?php echo onrTranslate('Not specified'); ?></strong></div>
								<div class="cell icon"></div>
							</div>
							<div class="row booking-nights-count">
								<div class="cell icon"><i class="icon-moon-3"></i></div>
								<div class="cell name"><span><?php echo onrTranslate('Number of nights'); ?>:</span></div>
								<div class="cell value"><strong id="nights_count"></strong></div>
								<div class="cell icon"></div>
							</div>
						</div>
					</div>
					
					<div id="guests_numbers" class="fields numbers">
						<h3 class="fields-title"><?php echo onrTranslate('Number of guests'); ?>:</h3>
						
						<div id="rooms_list" class="rooms-list">
							
							<div class="table room">
							
								<div class="row room-title" style="display: none;" data-display="table-row">
									<div class="cell adults">
										<h4><?php echo onrTranslate('Room'); ?>: <span class="index">1</span></h4>
									</div>
									<div class="cell children tools">
										<a href="javascript:void(0);" class="button remove" title="<?php echo onrTranslate('Remove'); ?>" rel="nofollow"><i class="icon-close"></i></a>
									</div>
								</div>
								
								<div class="row room-fields">
								
									<div class="cell adults">
										<div class="name"><span><?php echo onrTranslate('Adults'); ?>:</span></div>
										<div class="room-field">
											<label><input type="number" name="adults[0]" min="1"<?php if ($maxAdults) { ?> max="<?php echo $maxAdults; ?>"<?php } ?> value="<?php echo $adults; ?>" aria-label="adults"></label>
										</div>
									</div>
									
									<div class="cell children">
										<div class="name"><span><?php echo onrTranslate('Children'); ?>:</span></div>
										<div class="room-field">
											<div class="age-select">
												<select name="children[0][]" aria-label="children">
													<?php echo $childrenAgeOptionsHtml; ?>
												</select>
												<a href="javascript:void(0);" class="add-children" title="<?php echo onrTranslate('Add children'); ?>" rel="nofollow"><i class="icon-down-open-1"></i><span><?php echo onrTranslate('Add children'); ?></span></a>
											</div>
										</div>
									</div>
									
								</div>
								
								<div class="row room-children">
									<div class="cell adults"></div>
									<div class="cell children"></div>
								</div>
								
							</div>
							
						</div>
						<?php if (!$thisRoom && (int)$maxRooms > 1) { ?>
						<div class="add-room">
							<a href="javascript:void(0);" id="add_room" class="add-button" title="<?php echo onrTranslate('Add room'); ?>" rel="nofollow"><i class="icon-up"></i><span><?php echo onrTranslate('Add room'); ?></span></a>
						</div>
						<?php } ?>
					</div>
					
					<?php if (!$thisRoom) { ?>
					<div class="buttons">
						<button class="button submit" title="<?php echo onrTranslate('Find room'); ?>"><i class="icon-search-4"></i><span><?php echo onrTranslate('Find room'); ?></span></button>
					</div>
					<?php } else { ?>
					<div class="buttons">
						<button class="button submit" title="<?php echo onrTranslate('Check the room'); ?>"><i class="icon-ccw-2"></i><span><?php echo onrTranslate('Check the room'); ?></span></button>
					</div>
					<?php } ?>
					
				</div>
			</div>	
		</div>
		
	</form>
	<div class="result-outer">
		<div class="result" id="search_room_result">
			<?php echo $noscriptResult; ?>
		</div>
	</div>
	
</div>