<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function goldbank_getmoduleinfo(){
	$info = array(
		"name"=>"Displays Gold in Bank Stat",
		"version"=>"2.0.1",
		"author"=>"Frederic Hutow<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goldbank/goldbank.zip"
	);
	return $info;
}

function goldbank_install(){
	module_addhook("charstats");
    return true;
}

function goldbank_uninstall(){
	return true;
}

function goldbank_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "charstats":
		if ($session['user']['alive']) {
			$old = getcharstat("Personal Info", "Gold");
			$new = $old;
			if ($session['user']['goldinbank'] > 0) $new .= " `7(" . $session['user']['goldinbank'] . ")";
			setcharstat("Personal Info", "Gold", $new);
	}
		break;
	}
	return $args;
}

function goldbank_run(){
}
