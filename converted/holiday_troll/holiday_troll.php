<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This contains 'speak like a Troll day'
History Log:
 * Version 1.0:
   o Seems stable
*/

function holiday_troll_getmoduleinfo(){
	$info = array(
		"name"=>"Holiday - Talk like a Troll day",
		"version"=>"2.0.1",
		"author"=>"`@CortalUX`0<br>Converted by Eric Baugh",
		"category"=>"Holiday Texts",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_troll/holiday_troll.zip",
		"settings"=>array(
			"Talk Like A Troll Day Settings,title",
			"activate"=>"Activation date (mm-dd)|9-19",
		),
		"prefs"=>array(
			"Talk Like A Troll Day User Preferences,title",
			"user_ignore"=>"Ignore Talk Like A Troll text,bool|0",
		),
	);
	return $info;
}

function holiday_troll_install(){
	module_addhook("holiday");
	return true;
}

function holiday_troll_uninstall(){
	return true;
}

/**
 * preg_replace() that keeps the text as it was when the pattern fails (a regex error returns null, which PHP 8
 * refuses to pass on to the next string function).
 */
function holiday_troll_re($pattern,$replacement,$subject) {
	$result = preg_replace($pattern,$replacement,$subject);
	return $result === null ? $subject : $result;
}

function holiday_troll_munge($in) {
	$out = (string)$in;
	$out = str_replace("you","'oo",$out);
	$out = str_replace("You","'oo",$out);
	$out = str_replace("the ", "t' ", $out);
	$out = str_replace("The ", "t' ", $out);
	$out = str_replace("your","oor",$out);
	$out = str_replace("Your","oor",$out);
	$out = str_replace("It's", "Ih a",$out);
	$out = str_replace("it's", "ih a",$out);
	if (e_rand(0,4) == 1) $out = str_replace("[^`]!",", unh!",$out);
	$out = str_replace("for", "f'r", $out);
	$out = str_replace("my ", "meh ", $out);
	$out = holiday_troll_re("'(lot|lots|lotsa) '", "lorra ", $out);
	$out = str_replace(" of ", " uh ", $out);
	$out = str_replace(" one ", " eeny ", $out);
	$out = str_replace(" two ", " eeny eeny ", $out);
	$out = str_replace(" three ", " eeny eeny eeny ", $out);
	$out = str_replace(" four ", " miney ", $out);
	$out = str_replace(" five ", " miney eeny ", $out);
	$out = str_replace(" six ", " miney eeny eeny ", $out);
	$out = str_replace(" seven ", " miney eeny eeny ", $out);
	$out = str_replace(" eight ", " miney miney ", $out);
	$out = str_replace(" nine ", " miney miney eeny ", $out);
	$out = str_replace(" ten ", " miney miney miney ", $out);
	$out = str_replace(" is ", " ah ", $out);
	$out = holiday_troll_re("'[^[:alpha:]]you[^[:alpha:]]'i"," oo' ",$out);
	$out = holiday_troll_re("'([^ .,!?]+)ing '","\\1'ng ",$out);
	$out = holiday_troll_re("/ [s]{0,1}he /i"," e' ",$out);
	$out = str_replace(" and "," ahn ",$out);
	$out = str_replace(" am ", " b' ", $out);
	$out = str_replace(" says "," sa's ",$out);
	$out = str_replace(" to ", " t' ", $out);
	if (e_rand(0,4) == 1)
		$out = str_replace(". ",",ug. ",$out);
	if (e_rand(0,4) == 1)
		$out = str_replace(", ",", ig, ",$out);
	if (e_rand(0,4) == 1)
		$out = str_replace(". ", ". Ag, ", $out);
	$out = str_replace("hello ", "eyo ", $out);
	$out = str_replace("speaks", "sez", $out);
	$out = str_replace("admin", "fodder", $out);
	$out = str_replace("Forest", "Grash", $out);
	$out = holiday_troll_re("'new day'i", "Nu dah", $out);
	$out = holiday_troll_re("'(gems|Gems) '", "Shi'nies ", $out);
	$out = str_replace("Hello ", "eyo ", $out);
	$out = holiday_troll_re("'( |`.)(money|gold)( |`.)'", "\\1spahkewes\\3", $out);
	$out = holiday_troll_re("'(Money|Gold) '", "Spahkewes ", $out);
	$out = str_replace("moon ah","moon i'",$out);
	return $out;
}

function holiday_troll_dohook($hookname,$args){
	switch($hookname){
		case "holiday":
			if (!isset($args['text']) || !is_string($args['text'])) break;
			if(get_module_pref("user_ignore","holiday_troll")) break;
			$mytime = (string)get_module_setting("activate","holiday_troll");
			$parts = explode("-", $mytime);
			$amonth = (int)($parts[0] ?? 0);
			$aday = (int)($parts[1] ?? 0);
			$month = (int)date("m");
			$day = (int)date("d");
			if ($month == $amonth && $day == $aday) {
				$args['text'] = holiday_troll_munge($args['text']);
			}
		break;
	}
	return $args;
}

function holiday_troll_run(){

}
