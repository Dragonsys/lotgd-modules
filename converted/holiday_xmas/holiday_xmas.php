<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready

function holiday_xmas_getmoduleinfo(){
	$info = array(
		"name"=>"Holiday - Christmas",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Holiday Texts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_xmas/holiday_xmas.zip",
		"settings"=>array(
			"Christmas Holiday Settings,title",
			"start"=>"Activation start date (mm-dd)|12-15",
			"end"=>"Activation end date (mm-dd)|12-25",
		),
		"prefs"=>array(
			"Christmas Holiday User Preferences,title",
			"user_ignore"=>"Ignore Christmas Holiday text,bool|0",
		),
	);
	return $info;
}

function holiday_xmas_install(){
	module_addhook("holiday");
	return true;
}

function holiday_xmas_uninstall(){
	return true;
}

/**
 * preg_replace() that keeps the text as it was when the pattern fails (a regex error returns null, which PHP 8
 * refuses to pass on to the next string function).
 */
function holiday_xmas_re($pattern,$replacement,$subject) {
	$result = preg_replace($pattern,$replacement,$subject);
	return $result === null ? $subject : $result;
}

function holiday_xmas_munge($in) {
	$out = (string)$in;
	$out = holiday_xmas_re("'([^[:alpha:]])ale([^[:alpha:]])'i","\\1egg nog\\2",$out);
	$out = holiday_xmas_re("'([^[:alpha:]])hi([^[:alpha:]])'i","\\1Ho Ho Ho\\2",$out);
	$out = holiday_xmas_re("'([^[:alpha:]])hello([^[:alpha:]])'i","\\1Ho Ho Ho\\2",$out);
	$out = holiday_xmas_re("'Forest'i","Winter Wonderland",$out);
	$out = holiday_xmas_re("'Green Dragon'i","Abominable Snowman",$out);
	$out = holiday_xmas_re("'Dragon'i","Abominable Snowman",$out);
	$out = str_replace("Hall o' Fame","Santa's List",$out);
	$out = str_replace("MightyE","FrostE",$out);
	$out = str_replace("Bluspring", "Rudolph", $out);
	$out = holiday_xmas_re("'Bank'i","Scrooge's House",$out);
	$out = holiday_xmas_re("'([^[:alpha:]])inn([^[:alpha:]])'i","\\1Igloo\\2",$out);
	$out = holiday_xmas_re("'garden'i","Ice Rink",$out);
	$out = str_replace("Merick","Santa",$out);
	$out = str_replace("bounty","Naughty Points",$out);
	$out = str_replace("the dead", "the coal recipients", $out);
	$out = holiday_xmas_re("'([^[:alpha:]])dead([^[:alpha:]])'i",
			"\\1a coal recipient\\2",$out);
	$out = holiday_xmas_re("'Village'i","North Pole",$out);
	$vname = (string)getsetting("villagename", LOCATION_FIELDS);
	if ($vname !== '') {
		$out = holiday_xmas_re("'".preg_quote($vname,"'")."'i","North Pole",$out);
	}
	$out = holiday_xmas_re("'Farmboy'i","Snowman",$out);
	$out = holiday_xmas_re("'Farmgirl'i","Snowgirl",$out);
	$out = holiday_xmas_re("'Pony'i", "Baby Reindeer", $out);
	$out = holiday_xmas_re("'Stallion'i", "Magic Reindeer", $out);
	$out = holiday_xmas_re("'Gelding'i", "Reindeer", $out);
	$out = holiday_xmas_re("'thick mold'i", "heavy snowfall", $out);
	return $out;
}

/**
 * An "mm-dd" setting as a number that sorts by calendar position (month * 100 + day), or 0 when it is not a date.
 */
function holiday_xmas_daynumber($setting) {
	$parts = explode("-", (string)$setting);
	$month = (int)($parts[0] ?? 0);
	$day = (int)($parts[1] ?? 0);
	if ($month < 1 || $month > 12 || $day < 1 || $day > 31) return 0;
	return $month * 100 + $day;
}

/**
 * Is $today (month * 100 + day) in the window from $start to $end, both included? A window whose end falls before
 * its start (12-20 to 01-06) runs over the turn of the year.
 */
function holiday_xmas_inwindow($today, $start, $end) {
	if ($start == 0 || $end == 0) return false;
	if ($start <= $end) return $today >= $start && $today <= $end;
	return $today >= $start || $today <= $end;
}

function holiday_xmas_dohook($hookname,$args){
	switch($hookname){
	case "holiday":
		if (!isset($args['text']) || !is_string($args['text'])) break;
		if(get_module_pref("user_ignore","holiday_xmas")) break;
		$start = holiday_xmas_daynumber(get_module_setting("start","holiday_xmas"));
		$end = holiday_xmas_daynumber(get_module_setting("end","holiday_xmas"));
		$today = (int)date("m") * 100 + (int)date("d");
		if (holiday_xmas_inwindow($today, $start, $end)) {
			$args['text'] = holiday_xmas_munge($args['text']);
		}
		break;
	}
	return $args;
}

function holiday_xmas_run(){

}
