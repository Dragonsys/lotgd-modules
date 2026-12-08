<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");

function starting_hp_getmoduleinfo(){
	$info = array(
		"name"=>"Starting HP",
		"version"=>"2.0.1",
		"author"=>"Gary Hartzell, Special Thanks to Dave S and Shadow Raven<br>Converted by Eric Baugh",
		"category"=>"Administrative",
"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/starting_hp/starting_hp.zip",
"settings"=>array(
	"perdk"=>"What is the max amount of HP a player can start with (per dk)?,int|-1",
	"set to -1 for no limit,note",
	"overall"=>"What is the max amount of HP a player can start with regardless of dk?,int|-1",
	"set to -1 for no limit,note"
	),
);
return $info;
}

function starting_hp_install() {
	module_addhook("dragonkill");
	return true;
}

function starting_hp_uninstall() {
	return true;
}

function starting_hp_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
	case "dragonkill":
		$perdk = (int)get_module_setting("perdk");
		$overall = (int)get_module_setting("overall");
		$cap = $perdk * (int)$session['user']['dragonkills'];
		if ($perdk > 0 && $session['user']['maxhitpoints'] > $cap) {
			$session['user']['maxhitpoints'] = $cap;
			$session['user']['hitpoints'] = $cap;
		}
		if ($overall > 0 && $session['user']['maxhitpoints'] > $overall) {
			$session['user']['maxhitpoints'] = $overall;
			$session['user']['hitpoints'] = $overall;
		}
		// Never set in the original (read as null, so 0); PHP 8 warns on an undefined variable.
		$dkpoints = 0;
		$hpgain = array(
			'total' => $session['user']['maxhitpoints'],
			'dkpoints' => $dkpoints,
			'extra' => $session['user']['maxhitpoints'] - $dkpoints -($session['user']['level']*10),
			'base' => $dkpoints + ($session['user']['level'] * 10),
		);
		$hpgain = modulehook("hprecalc", $hpgain);
		$session['user']['maxhitpoints'] = max(0, (int)round(10 + $hpgain['dkpoints'] +$hpgain['extra']));
		$session['user']['hitpoints']=$session['user']['maxhitpoints'];
		break;
	}
	return $args;
}

function starting_hp_run() {
}
