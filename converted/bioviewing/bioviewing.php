<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Date: October 8, 2005

Credits:
Inspired by bioinformation.php by Keith - Converted by:Kevin Hatfield - Arune
Also, module allows bioequip.php by Chris Vorndran to take priority if it is also installed

Description:
Allows for settings so that EVERYONE can view any of:
gold, goldinbank, gems, experience, charm, weapon, armor, attack, defense, hitpoints, 
maxhitpoints, turns, pvps, favor, and laston.
Also allows for any of the above to be viewed as a preference (would be shown in red in Bio)

May be useful for your Staff to have a quick way to see what players are doing.

PLEASE NOTE:  Default setting leaves the "Last Time On" as ON otherwise EVERYTHING else is off. 
*/
function bioviewing_getmoduleinfo(){
	$info = array(
		"name"=>"Bio Viewing",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"version"=>"4.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bioviewing/bioviewing.zip",
		"settings"=>array(
			"Bio Viewing,title",
			"masterssee"=>"Allow Everyone to see ALL details?,bool|0",
			"Otherwise In Bios Can Everyone See...,note",
			"sseegold"=>"Gold?,bool|0",
			"sseegoldbank"=>"Gold in bank?,bool|0",
			"sseegems"=>"Gems?,bool|0",
			"sseeexp"=>"Experience?,bool|0",
			"sseecharm"=>"Charm?,bool|0",
			"sseeweapon"=>"Weapon?,bool|0",
			"Weapon viewing disabled from here if bioequip.php installed,note",
			"sseearmor"=>"Armor?,bool|0",
			"Armor viewing disabled from here if bioequip.php installed,note",
			"sseeattack"=>"Attack?,bool|0",
			"sseedefense"=>"Defense?,bool|0",
			"sseehitpoints"=>"Current Hitpoints?,bool|0",
			"sseemaxhitpoints"=>"Max Hitpoints?,bool|0",
			"sseeturns"=>"Turns?,bool|0",
			"sseepvps"=>"Number of PVPs?,bool|0",
			"sseefavor"=>"Favor?,bool|0",
			"sseelaston"=>"Last Time On?,bool|1",
		),
		"prefs"=>array(
			"Bio Information Preferences,title",
			"These will appear in red indicating that it is not a setting,note",
			"mastersee"=>"Allow User to see ALL details in other users Bios?,bool|0",
			"Otherwise in Bios can turn each on individually to see...,note",
			"seegold"=>"Gold?,bool|0",
			"seegoldbank"=>"Gold in Bank?,bool|0",
			"seegems"=>"Gems?,bool|0",
			"seeexp"=>"Experience?,bool|0",
			"seecharm"=>"Charm?,bool|0",
			"seeweapon"=>"Weapon?,bool|0",
			"Weapon viewing disabled from here if bioequip.php installed,note",
			"seearmor"=>"Armor?,bool|0",
			"Armor viewing disabled from here if bioequip.php installed,note",
			"seeattack"=>"Attack?,bool|0",
			"seedefense"=>"Defense?,bool|0",
			"seehitpoints"=>"Current Hitpoints?,bool|0",
			"seemaxhitpoints"=>"Max Hitpoints?,bool|0",
			"seeturns"=>"Turns?,bool|0",
			"seepvps"=>"Number of PVPs?,bool|0",
			"seefavor"=>"Favor?,bool|0",
			"seelaston"=>"Last Time On?,bool|0",
		),
	);
	return $info;
}
function bioviewing_install(){
	module_addhook("biostat");
	module_addhook("bioequip");
	return true;
}
function bioviewing_uninstall(){
	return true;
}

/** A value for the bio page as text: no lone backtick at the end (the game's text encoder stops on it). */
function bioviewing_text($value){
	$value = (string)$value;
	if (preg_match('/`+$/', $value, $m) && strlen($m[0]) % 2 === 1) $value = substr($value, 0, -1);
	return $value;
}

function bioviewing_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "biostat":
			$id = (int)($args['acctid'] ?? 0);
			if ($id <= 0) break;
			$res = db_query("SELECT gold,goldinbank,gems,experience,charm,attack,defense,weapon,armor,hitpoints,maxhitpoints,turns,playerfights,deathpower,laston FROM ".db_prefix("accounts")." WHERE acctid=?", true, [$id]);
			$row2 = db_fetch_assoc($res);
			if (!is_array($row2)) break;
			$mastersee = get_module_pref("mastersee", "bioviewing");
			$masterssee = get_module_setting("masterssee", "bioviewing");
			// Setting key, label, account column. The weapon and the armor are left to bioequip when it is active.
			$lines = array(
				array("gold", "Gold", "gold"),
				array("goldbank", "Gold in Bank", "goldinbank"),
				array("gems", "Gems", "gems"),
				array("exp", "Experience", "experience"),
				array("charm", "Charm", "charm"),
			);
			if (!is_module_active("bioequip")){
				$lines[] = array("weapon", "Weapon", "weapon");
				$lines[] = array("armor", "Armor", "armor");
			}
			$lines[] = array("attack", "Attack", "attack");
			$lines[] = array("defense", "Defense", "defense");
			$lines[] = array("hitpoints", "Hitpoints", "hitpoints");
			$lines[] = array("maxhitpoints", "Maxhitpoints", "maxhitpoints");
			$lines[] = array("turns", "Turns", "turns");
			$lines[] = array("pvps", "Player Fights", "playerfights");
			$lines[] = array("favor", "Favor", "deathpower");
			$lines[] = array("laston", "Last On", "laston");
			foreach ($lines as $line){
				list($key, $label, $column) = $line;
				$label = translate_inline($label);
				$value = bioviewing_text($row2[$column] ?? "");
				if (get_module_setting("ssee".$key, "bioviewing")==1 || $masterssee==1) output("`^%s: `@%s`n", $label, $value);
				elseif (get_module_pref("see".$key, "bioviewing")==1 || $mastersee==1) output("`\$%s: `@%s`n", $label, $value);
			}
		break;
	}
	return $args;
}
function bioviewing_run(){
}
