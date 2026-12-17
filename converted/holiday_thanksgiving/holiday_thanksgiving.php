<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function holiday_thanksgiving_getmoduleinfo(){
	$info = array(
		"name"=>"Holiday - Thanksgiving",
		"version"=>"2.0.1",
		"author"=>"Sixf00t4<br>Converted by Eric Baugh",
		"category"=>"Holiday Texts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_thanksgiving/holiday_thanksgiving.zip",
		"settings"=>array(
			"Thanksgiving Holiday Settings,title",
			"activate"=>"Activation date (mm-dd)|11-24",
		),
		"prefs"=>array(
			"Thanksgiving Holiday User Preferences,title",
			"user_ignore"=>"Ignore Thanksgiving Holiday text,bool|0",
		),
	);
	return $info;
}

function holiday_thanksgiving_install(){
	module_addhook("holiday");
	return true;
}

function holiday_thanksgiving_uninstall(){
	return true;
}

/**
 * preg_replace() that keeps the text as it was when the pattern fails (a regex error returns null, which PHP 8
 * refuses to pass on to the next string function).
 */
function holiday_thanksgiving_re($pattern,$replacement,$subject) {
	$result = preg_replace($pattern,$replacement,$subject);
	return $result === null ? $subject : $result;
}

function holiday_thanksgiving_munge($in) {
	$out = (string)$in;
	$out = holiday_thanksgiving_re("'([^[:alpha:]])ale([^[:alpha:]])'i","\\1cranberry juice\\2",$out);
	$out = holiday_thanksgiving_re("'([^[:alpha:]])hi([^[:alpha:]])'i","\\1gobble gooble\\2",$out);
	$out = holiday_thanksgiving_re("'([^[:alpha:]])hello([^[:alpha:]])'i","\\1gobble gobble\\2",$out);
	$out = holiday_thanksgiving_re("'Forest'i","Place of Thanks",$out);
	$out = holiday_thanksgiving_re("'Green Dragon'i","Fat Turkey",$out);
	$out = holiday_thanksgiving_re("'Dragon'i","Turkey",$out);
	$out = holiday_thanksgiving_re("'dragon'i","turkey",$out);
	$out = str_replace("Fists","Turkey baster",$out);
	$out = str_replace("MightyE","William Bradford",$out);
	$out = str_replace("Bluspring", "Samoset", $out);
	$out = holiday_thanksgiving_re("'Bank'i"," Squanto's TeePee",$out);
	$out = holiday_thanksgiving_re("'([^[:alpha:]])inn([^[:alpha:]])'i","\\1cornucopia\\2",$out);
	$out = holiday_thanksgiving_re("'garden'i","dining table",$out);
	$out = str_replace("Merick","Massasoit",$out);
	$out = str_replace("kill","harvest",$out);
	$out = str_replace("Slay","Harvest",$out);
	$out = str_replace("the dead", "the harvested", $out);
	$out = holiday_thanksgiving_re("'Village'i","Plymouth Rock",$out);
	$vname = (string)getsetting("villagename", LOCATION_FIELDS);
	if ($vname !== '') {
		$out = holiday_thanksgiving_re("'".preg_quote($vname,"'")."'i","Plymouth Rock",$out);
	}
	$out = holiday_thanksgiving_re("'farmboy'i","Pilgrim",$out);
	$out = holiday_thanksgiving_re("'farmie'i","Pilgrim",$out);
	$out = holiday_thanksgiving_re("'farmgirl'i","Pilgrim",$out);
	$out = str_replace(". ",". Gobble. ",$out);
	$out = str_replace(", ",", gobble gobble, ",$out);
	return $out;
}

function holiday_thanksgiving_dohook($hookname,$args){
	switch($hookname){
	case "holiday":
		if (!isset($args['text']) || !is_string($args['text'])) break;
		if(get_module_pref("user_ignore","holiday_thanksgiving")) break;
		$mytime = (string)get_module_setting("activate","holiday_thanksgiving");
		$parts = explode("-", $mytime);
		$amonth = (int)($parts[0] ?? 0);
		$aday = (int)($parts[1] ?? 0);
		$month = (int)date("m");
		$day = (int)date("d");
		if ($month == $amonth && $day == $aday) {
			$args['text'] = holiday_thanksgiving_munge($args['text']);
		}
		break;
	}
	return $args;
}

function holiday_thanksgiving_run(){

}
