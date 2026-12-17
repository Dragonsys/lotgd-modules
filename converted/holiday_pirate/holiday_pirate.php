<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready

function holiday_pirate_getmoduleinfo(){
	$info = array(
		"name"=>"Holiday - Talk like a Pirate day",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Holiday Texts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_pirate/holiday_pirate.zip",
		"settings"=>array(
			"Talk Like A Pirate Day Settings,title",
			"activate"=>"Activation date (mm-dd)|9-19",
		),
		"prefs"=>array(
			"Talk Like A Pirate Day User Preferences,title",
			"user_ignore"=>"Ignore Talk Like A Pirate text,bool|0",
		),
	);
	return $info;
}

function holiday_pirate_install(){
	module_addhook("holiday");
	return true;
}

function holiday_pirate_uninstall(){
	return true;
}

/**
 * preg_replace() that keeps the text as it was when the pattern fails (a regex error returns null, which PHP 8
 * refuses to pass on to the next string function).
 */
function holiday_pirate_re($pattern,$replacement,$subject) {
	$result = preg_replace($pattern,$replacement,$subject);
	return $result === null ? $subject : $result;
}

function holiday_pirate_munge($in) {
	$out = (string)$in;
	$out = str_replace("you","ye",$out);
	$out = str_replace("You","Ye",$out);
	$out = str_replace("the ", "th' ", $out);
	$out = str_replace("The ", "Th' ", $out);
	$out = str_replace("your","yer",$out);
	$out = str_replace("Your","Yer",$out);
	$out = str_replace("It's", "It be",$out);
	$out = str_replace("it's", "it be",$out);
	if (e_rand(0,4) == 1) $out = str_replace("[^`]!",", har!",$out);
	$out = str_replace("ers ","erz ",$out);
	$out = str_replace("for", "fer", $out);
	$out = str_replace("my ", "me ", $out);
	$out = str_replace(" of ", " o' ", $out);
	$out = str_replace(" is ", " be ", $out);
	$out = holiday_pirate_re("'[^[:alpha:]]you[^[:alpha:]]'i"," yer scurvey self ",$out);
	$out = holiday_pirate_re("'([^ .,!?]+)ing '","\\1in' ",$out);
	$out = holiday_pirate_re("/ [s]{0,1}he /i"," that scalliwag ",$out);
	$out = str_replace(" and "," an' ",$out);
	$out = str_replace(" am ", " be ", $out);
	$out = str_replace(" says "," sez ",$out);
	$out = holiday_pirate_re("' to ([^ .,!?]+) the '", " t' be \\1in' the ", $out);
	$out = str_replace(" to ", " t' ", $out);
	if (e_rand(0,4) == 1)
		$out = str_replace(". ",", arr. ",$out);
	if (e_rand(0,4) == 1)
		$out = str_replace(", ",", matey, ",$out);
	if (e_rand(0,4) == 1)
		$out = str_replace(". ", ". Avast, ", $out);
	$out = str_replace("hello ", "ahoy ", $out);
	$out = str_replace("Hello ", "Ahoy ", $out);
	$out = holiday_pirate_re("'( |`.)(money|gold)( |`.)'", "\\1pieces o' eight\\3", $out);
	$out = holiday_pirate_re("'(Money|Gold) '", "Pieces o' eight ", $out);
	return $out;
}

function holiday_pirate_dohook($hookname,$args){
	switch($hookname){
	case "holiday":
		if (!isset($args['text']) || !is_string($args['text'])) break;
		if(get_module_pref("user_ignore","holiday_pirate")) break;
		$mytime = (string)get_module_setting("activate","holiday_pirate");
		$parts = explode("-", $mytime);
		$amonth = (int)($parts[0] ?? 0);
		$aday = (int)($parts[1] ?? 0);
		$month = (int)date("m");
		$day = (int)date("d");
		if ($month == $amonth && $day == $aday) {
			$args['text'] = holiday_pirate_munge($args['text']);
		}
		break;
	}
	return $args;
}

function holiday_pirate_run(){

}
