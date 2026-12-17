<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//http://www.derekarnold.net/capslockday/
function holiday_allcaps_getmoduleinfo(){
	$info = array(
		"name"=>"Holiday - ALL CAPS day",
		"version"=>"2.0.1",
		"author"=>"sixf00t4<br>Converted by Eric Baugh",
		"category"=>"Holiday Texts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_allcaps/holiday_allcaps.zip",
		"settings"=>array(
			"ALL CAPS Day Settings,title",
			"activate"=>"Activation date (mm-dd)|10-22",
		),
		"prefs"=>array(
			"ALL CAPS Day User Preferences,title",
			"user_ignore"=>"Ignore ALL CAPS DAY text,bool|0",
		),
	);
	return $info;
}

function holiday_allcaps_install(){
	module_addhook("holiday");
	return true;
}

function holiday_allcaps_uninstall(){
	return true;
}

function holiday_allcaps_munge($in) {
	$out = (string)$in;
	$out = strtoupper($out);
	$out = str_replace("`N","`n",$out);
	$out = str_replace("`B","`b",$out);
	$out = str_replace("`C","`c",$out);
	$out = str_replace("`I","`i",$out);
	$out = str_replace("`Q","`q",$out);	
	$out = str_replace("/ME","/me",$out);	
	return $out;
}

function holiday_allcaps_dohook($hookname,$args){
	switch($hookname){
	case "holiday":
		if (!isset($args['text']) || !is_string($args['text'])) break;
		if(get_module_pref("user_ignore","holiday_allcaps")) break;
		$mytime = (string)get_module_setting("activate","holiday_allcaps");
		$parts = explode("-", $mytime);
		$amonth = (int)($parts[0] ?? 0);
		$aday = (int)($parts[1] ?? 0);
		$month = (int)date("m");
		$day = (int)date("d");
		if ($month == $amonth && $day == $aday) {
			$args['text'] = holiday_allcaps_munge($args['text']);
		}
		break;
	}
	return $args;
}

function holiday_allcaps_run(){

}
