<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function bioequip_getmoduleinfo(){
	$info = array(
		"name"=>"Bio: Show Weapon/Armor",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bioequip/bioequip.zip",
//		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will display the equipment of the user that's bio you are looking at. The user can turn on/off a pref to disable this viewing.",
		"settings"=>array(
			"Bio: Show Weapon/Armor Settings,title",
			"override"=>"Does Admin override the User's decision,bool|0",
			),
		"prefs"=>array(
			"Bio: Show Weapon/Armor Prefs,title",
			"user_showequip"=>"Do you wish for others to be allowed to see what armor/weapon you have equipped from your bio,bool|1",
			)
		);
	return $info;
}
function bioequip_install(){
	module_addhook("biostat");
	return true;
}
function bioequip_uninstall(){
	return true;
}

/** An item name for the bio page: no lone backtick at the end (the game's text encoder stops on it). */
function bioequip_text($value){
	$value = (string)$value;
	if (preg_match('/`+$/', $value, $m) && strlen($m[0]) % 2 === 1) $value = substr($value, 0, -1);
	return $value;
}

function bioequip_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "biostat":
			$id = (int)($args['acctid'] ?? 0);
			if ($id <= 0) break;
			if (get_module_pref("user_showequip","bioequip",$id) == 1 || get_module_setting("override","bioequip") == 1){
				$res = db_query("SELECT weapon,armor FROM ".db_prefix("accounts")." WHERE acctid=?", true, [$id]);
				$row = db_fetch_assoc($res);
				if (!is_array($row)) break;
				output("`^Weapon: `&%s`0",bioequip_text($row['weapon']));
				output_notl("`n");
				output("`^Armor: `&%s`0",bioequip_text($row['armor']));
				output_notl("`n");
			}
			break;
		}
	return $args;
}
function bioequip_run(){
}
