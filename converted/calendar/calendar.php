<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// translator ready
// mail ready

function calendar_getmoduleinfo(){
	$info = array(
		"name"=>"Calendar",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/calendar/calendar.zip",
		"settings"=>array(
			"Calendar Settings,title",
			"monthsperyear"=>"How many months per year,range,1,15,1|13",
			"dayspermonth"=>"How many days per month,range,20,50,1|30",
			"daysperweek"=>"How many days in a week?,range,1,10,1|8",
			"curMonth"=>"What month are we in?,range,1,15,1|1",
			"curMonthName"=>"What is the name of current month?,viewonly",
			"curDay"=>"What is the current day of the month?,range,1,50,1|1",
			"curWkday"=>"What day of the week is it?|",
			"curWkdayName"=>"What is the name of current weekday?,viewonly",
			"curYear"=>"What is the current year?,int|1",
		)
	);
	return $info;
}

function calendar_month($month)
{
	switch($month) {
	case 1: return "Estoran";
	case 2: return "Kodeturselv";
	case 3: return "Saliern";
	case 4: return "Berylin";
	case 5: return "Umbrolo";
	case 6: return "Melloch";
	case 7: return "Morbidan";
	case 8: return "Verdaege";
	case 9: return "Amontille";
	case 10: return "Gwyndri";
	case 11: return "Sithil";
	case 12: return "Pentiori";
	case 13: return "Ornessi";
	case 14: return "Cresnet";
	case 15: return "Fueshner";
	}
}

function calendar_weekday($weekday)
{
	switch($weekday) {
	case 1: return "Erstedaei";
	case 2: return "Kendaei";
	case 3: return "Deimsdaei";
	case 4: return "Jacepdaei";
	case 5: return "Verdaei";
	case 6: return "Komodaei";
	case 7: return "Samodaei";
	case 8: return "Hennudaei";
	case 9: return "Boiisdaei";
	case 10: return "Ghulsdaei";
	}
}

function calendar_install(){
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("village-desc");
	module_addhook("changesetting");

	// Only when no date is stored yet. Resurrection stores the settings' defaults before this runs, so curMonth is already
	// "1"; the month name has no default and is empty until a date is set.
	global $module_settings;
	load_module_settings("calendar");
	if (empty($module_settings["calendar"]["curMonthName"])) {
		$month = e_rand(1, 13);
		set_module_setting("curMonth", $month, "calendar");
		set_module_setting("curMonthName", calendar_month($month),"calendar");
		set_module_setting("curDay", e_rand(1, 30), "calendar");
		set_module_setting("curYear", e_rand(1, 3000), "calendar");
		$wkday = e_rand(1, 8);
		set_module_setting("curWkday", $wkday, "calendar");
		set_module_setting("curWkdayName",calendar_weekday($wkday),"calendar");
	}

	return true;
}

function calendar_uninstall(){
	return true;
}

function calendar_dohook($hookname,$args){

	switch($hookname){
	case "changesetting":
		if ($args['module'] != 'calendar') break;
		if ($args['setting'] == 'curWkday') {
			set_module_setting("curWkdayName", calendar_weekday($args['new']));
		} elseif ($args['setting'] == 'curMonth') {
			set_module_setting("curMonthName", calendar_month($args['new']));
		}
		break;
	case "newday-runonce":
		$day = (int)get_module_setting("curDay");
		$month = (int)get_module_setting("curMonth");
		$year = (int)get_module_setting("curYear");
		$day++;
		if ($day > (int)get_module_setting("dayspermonth")) {
			$day = 1;
			$month++;
			if ($month > (int)get_module_setting("monthsperyear")) {
				$month = 1;
				$year++;
			}
		}
		set_module_setting("curDay", $day);
		set_module_setting("curMonth", $month);
		set_module_setting("curMonthName", calendar_month($month));
		set_module_setting("curYear", $year);
		$wkday = (int)get_module_setting("curWkday");
		$wkday++;
		if ($wkday > (int)get_module_setting("daysperweek")) $wkday = 1;
		set_module_setting("curWkday", $wkday);
		set_module_setting("curWkdayName", calendar_weekday($wkday));
		break;
	case "newday":
		output("`n`^Today is `#%s`^, `#%s %s`^ in the year `#%s`^.`n",
			get_module_setting("curWkdayName"), get_module_setting("curDay"),
			get_module_setting("curMonthName"), get_module_setting("curYear"));
		break;
	case "village-desc":
		if (array_key_exists('calendar', $args) && $args['calendar']) {
			tlschema($args["schemas"]["calendar"] ?? false);
			$msg = translate_inline($args['calendar']);
			tlschema();
		} else {
			$msg = translate_inline("`n`&A passerby remarks that today is `^%s`&, `^%s %s`& in the year `^%s`&.`n");
		}
		output_notl($msg, get_module_setting("curWkdayName"),
			get_module_setting("curDay"), get_module_setting("curMonthName"),
			get_module_setting("curYear"));
		break;
	}

	return $args;
}

function calendar_runevent($type){
}

function calendar_run(){
}
