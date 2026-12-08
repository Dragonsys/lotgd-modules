<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function keepgold_getmoduleinfo(){
	$info = array(
		"name"=>"Keep Money",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/keepgold/keepgold.zip",
		"author"=>"Christian Rutsch<br>Converted by Eric Baugh",
		"category"=>"Dragonkill",
		"settings"=>array(
			"howmuch"=>"How much percent of gold should be kept after dk?,int|50",
			"gold"=>"Keep gold on hand?,bool|0",
			"bank"=>"Keep gold in bank?,bool|0",
		),
		"prefs"=>array(
			"gold"=>"Saved gold,hidden|0",
			"bank"=>"Saved goldinbank,hidden|0",
			"You will not see any values here because they are wiped instantly after the dragonkill,note",
		),
	);
	return $info;
}

function keepgold_install(){
	module_addhook("dk-preserve");
	module_addhook("dragonkill");
	return true;
}

function keepgold_uninstall(){
	return true;
}

function keepgold_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "dk-preserve":
			$modifier = (int)get_module_setting("howmuch") /100;
			if (get_module_setting("gold")) set_module_pref("gold", (int)round( (int)$session['user']['gold'] * $modifier, 0));
			if (get_module_setting("bank")) set_module_pref("bank",  (int)round( (int)$session['user']['goldinbank'] * $modifier, 0));
			break;
		case "dragonkill":
			// gold is unsigned: a negative percentage setting must not store negative gold.
			$session['user']['gold'] = max(0, (int)get_module_pref("gold"));
			$session['user']['goldinbank'] = (int)get_module_pref("bank");
			set_module_pref("gold", 0);
			set_module_pref("bank", 0);
			break;
	}
	return $args;
}
