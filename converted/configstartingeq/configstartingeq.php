<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Configure Starting Equipment by Torne
// This module released under the Creative Commons
// Attribution-NonCommercial-ShareAlike 2.5 licence, available here:
// http://creativecommons.org/licenses/by-nc-sa/2.5/
// This converted version is released under the Creative Commons
// Attribution-NonCommercial-ShareAlike 4.0 International licence:
// https://creativecommons.org/licenses/by-nc-sa/4.0/

// Version 1.0: First and hopefully only release
//              Functionality of the module should be trivial enough to prevent
//              the need for future changes ;)

function configstartingeq_getmoduleinfo(){
	$info = array(
		"name"=>"Configure Starting Equipment",
		"version"=>"2.0.1",
		"author"=>"Torne<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/configstartingeq/configstartingeq.zip",
		"description"=>"Allow the starting equipment to be changed from the usual Fists and T-Shirt",
		"settings"=>array(
			"Starting Equipment Settings,title",
			"startingweapon"=>"Weapon to start a new character with,string,50|Fists",
			"startingarmor"=>"Armor to start a new character with,string,50|T-Shirt",
		),
	);
	return $info;
}

function configstartingeq_install(){
	module_addhook("process-create");
	module_addhook("dragonkill");
	return true;
}

function configstartingeq_uninstall(){
	return true;
}

function configstartingeq_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "process-create":
		// Bound values (the names were pasted into the SQL), each cut to the column's 50 characters.
		$sql = "UPDATE " . db_prefix("accounts") . " SET weapon=?, armor=? WHERE acctid=?";
		db_query($sql, true, [
			mb_substr((string)get_module_setting("startingweapon"), 0, 50),
			mb_substr((string)get_module_setting("startingarmor"), 0, 50),
			(int)($args['acctid'] ?? 0)]);
		break;
	case "dragonkill":
		$session['user']['weapon'] = mb_substr((string)get_module_setting("startingweapon"), 0, 50);
		$session['user']['armor'] = mb_substr((string)get_module_setting("startingarmor"), 0, 50);
		break;
	}
	return $args;
}
