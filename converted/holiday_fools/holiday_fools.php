<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready

function holiday_fools_getmoduleinfo(){
	$info = array(
		"name"=>"Holiday - April Fool's day",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Holiday Texts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_fools/holiday_fools.zip",
		"settings"=>array(
			"April Fool's Holiday Settings,title",
			"activate"=>"Activation date (mm-dd)|4-1",
		),
		"prefs"=>array(
			"April Fool's Holiday User Preferences,title",
			"user_ignore"=>"Ignore April Fools holiday text,bool|0",
		),
	);
	return $info;
}

function holiday_fools_install(){
	module_addhook("holiday");
	return true;
}

function holiday_fools_uninstall(){
	return true;
}

function holiday_fools_munge($in) {
	$out = (string)$in;
	$out = str_replace(". ",". Bork bork. ",$out);
	$out = str_replace(", ",", bork, ",$out);
	$out = str_replace(" h"," hoor",$out);
	$out = str_replace(" v"," veer",$out);
	$out = str_replace("g ","gen ",$out);
	$out = str_replace(" p"," pere",$out);
	$out = str_replace(" qu"," quee",$out);
	$out = str_replace("n ","nen ",$out);
	$out = str_replace("e ","eer ",$out);
	$out = str_replace("s ","ses ",$out);
	return $out;
}

function holiday_fools_dohook($hookname,$args){
	switch($hookname){
	case "holiday":
		if (!isset($args['text']) || !is_string($args['text'])) break;
		if(get_module_pref("user_ignore","holiday_fools")) break;
		$mytime = (string)get_module_setting("activate","holiday_fools");
		$parts = explode("-", $mytime);
		$amonth = (int)($parts[0] ?? 0);
		$aday = (int)($parts[1] ?? 0);
		$month = (int)date("m");
		$day = (int)date("d");
		if ($month == $amonth && $day == $aday) {
			$args['text'] = holiday_fools_munge($args['text']);
		}
		break;
	}
	return $args;
}

function holiday_fools_run(){

}
