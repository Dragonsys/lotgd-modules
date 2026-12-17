<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");

function extrastats_getmoduleinfo(){
	$info = array(
		"name"=>"Extra Stats",
		"author"=>"UnderDark<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"User Interface",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/extrastats/extrastats.zip"
	);
	return $info;
}

function extrastats_install(){
	debug("Installing this module.`n");
	module_addhook("charstats");
	return true;
}

function extrastats_uninstall(){
	output("Uninstalling this module.`n");
	return true;
}

function extrastats_dohook($hookname, $args){
	global $session;
	if ($hookname != "charstats") return $args;
	setcharstat("Equipment Info","Weapon Damage", (int)($session['user']['weapondmg'] ?? 0));
	setcharstat("Equipment Info","Armor Strength", (int)($session['user']['armordef'] ?? 0));
	// 1.1.2 read a drunkenness field of the account, which does not exist; the drinks module keeps it as a preference.
	setcharstat("Vital Info","Drunkenness", (int)get_module_pref("drunkeness","drinks"));
	return $args;
}
