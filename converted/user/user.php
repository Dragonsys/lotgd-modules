<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/*
Umsetzung und Idee von Sir Arvex
Erstmalig auf Anagromataf.de erschienen
Anregungen, Bugs und Fehler an arvex@anagromataf.de

	V0.03 - Nutzung auf eigene Gefahr ->>Betastadium<<-
*/

require_once("lib/http.php");

function user_getmoduleinfo() {
	$info = array(
		"name"=>"User",
		"author"=>"`)Arvex`0<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/user/user.zip",
		"settings"=>array(
			"Various user settings,title",
				"ort"=>"Village that gets a Refresh link (village name),text|".getsetting("villagename", LOCATION_FIELDS)
				),
		"prefs"=>array(
			"Punishments,title",
			"on"=>"Turn punishments on,bool|0",
			"txt"=>"Text to show in large type,text|",
			"Days,title",
			"wrp"=>"Reduce the player's turns by X%,int|0",
			"wrt"=>"Reduce the player's turns for X game days,int|5",
			"wrc"=>"This lasts X more game days,viewonly|",
			"Land of the Shades,title",
			"sr"=>"Banish the player to the shades,bool|0",
			"srg"=>"Set favor to 0,bool|0",
			"srr"=>"Set torments (grave fights) to 0,bool|0",
			"srs"=>"Set soul points to 0,bool|0",
			"Donation points,title",
			"dp"=>"Take X donation points from the player,int|0",
			"dpall"=>"Take ALL donation points from the player,bool|0",
			),
		);
	return $info;
}
function user_install() {
	// Formerly modules/arvex/user/user_install.php.
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("shades");
	module_addhook("newday");
	return true;
}

function user_uninstall() {
	return true;
}

/** The executioner's name, as the original wrote it every time. */
function user_judge(): string {
	return "`&Exe`7cuti`)oner `)My`7then`&metz";
}

function user_dohook($hookname,$args) {
	global $session;
	switch ($hookname){
	case "changesetting":
		// Formerly modules/arvex/user/user_changesetting.php: follow a rename of the village.
		if (($args['module'] ?? '') === 'core' && ($args['setting'] ?? '') == "villagename") {
			if ((string)($args['old'] ?? '') == get_module_setting("ort", "user")) {
				set_module_setting("ort", (string)($args['new'] ?? ''), "user");
			}
		}
		break;

	case "newday":
		// Formerly modules/arvex/user/user_newday.php.
		if ((int)get_module_pref('on', 'user')==1) {
			$txt = (string)get_module_pref("txt", "user");
			rawoutput(resurrection_presentation('larger'));
			output("`c`7`b%s`b`c`n`0",$txt);
			rawoutput(resurrection_presentation('larger-end'));
			$wrppercent = (int)get_module_pref("wrp", "user");
			$wrt = (int)get_module_pref("wrt", "user");
			if ($wrppercent > 0 && $wrt > 0) {
				$wrp = (int)round((int)$session['user']['turns']*($wrppercent/100));
				// Turns are unsigned: never below 0 (a percentage over 100 took more than the player had).
				$session['user']['turns'] = max(0, (int)$session['user']['turns'] - $wrp);
				set_module_pref("wrc", $wrt-1, "user");
				set_module_pref("wrt", $wrt-1, "user");
				output("`7You lose %s turns every new day!`n",$wrp);
				debuglog("loses $wrp turns a day through punishments");
				output("`7This goes on for the next `\$%s`7 game days, laughs %s`7.", $wrt, user_judge());
				if ((int)get_module_pref("wrc", "user") == 0) {
					output("`7Your punishment has ended ... !");
					set_module_pref("on", 0, "user");
				}
			}
			if ((int)get_module_pref("sr", "user") == 1) {
				blocknav("village");
				$session['user']['alive']=false;
				output("%s `7has banished you to his realm. Welcome to the realm of torment and pain!", user_judge());
				debuglog("was banished to the shades through punishments");
				$session['user']['turns']=0;
				$session['user']['hitpoints']=0;
				addnews("`7%s was banished to the shades by %s`7.",$session['user']['name'], user_judge());
				addnav("Options");
				addnav("Daily News","news.php");
			}
		}
		$dp = (int)get_module_pref("dp", "user");
		if ($dp != 0) {
			// donation is unsigned: never below 0.
			$session['user']['donation'] = max(0, (int)$session['user']['donation'] - $dp);
			output("`7%s `7has taken back `)%s `7of your donation points!`n", user_judge(), $dp);
			debuglog("lost $dp donation points through punishments");
			set_module_pref("dp", 0, "user");
		}
		if ((int)get_module_pref("dpall", "user") == 1) {
			$dpall = (int)$session['user']['donation'];
			$session['user']['donation']=0;
			output("`7%s `7has taken back `)ALL (%s) `7of your donation points!`n", user_judge(), $dpall);
			debuglog("lost ALL ($dpall) donation points through punishments");
			set_module_pref("dpall", 0, "user");
		}
		break;

	case "shades":
		// Formerly modules/arvex/user/user_shades.php.
		if ((int)get_module_pref("sr", "user") == 1) {
			if ((int)get_module_pref("srr", "user") == 1) {
				$session['user']['gravefights']=0;
				output("`n%s `7has taken all your torments.", user_judge());
				debuglog("lost all grave fights through punishments");
			}
			if ((int)get_module_pref("srg", "user") == 1) {
				$session['user']['deathpower']=0;
				output("`n%s `7has taken all your favor.", user_judge());
				debuglog("lost all favor through punishments");
			}
			if ((int)get_module_pref("srs", "user") == 1) {
				$session['user']['soulpoints']=0;
				output("`n%s `7has taken all your soul points.`n", user_judge());
				debuglog("lost all soul points through punishments");
			}
		}
		break;

	case "village":
		// Formerly modules/arvex/user/user_village.php.
		if ($session['user']['location'] == get_module_setting("ort", "user")){
			tlschema($args['schemas']['infonav'] ?? false);
			addnav($args["infonav"] ?? "Info");
			tlschema();
			addnav("Q?Refresh", "village.php?refresh=1");
		}
		break;
	}
	return $args;
}

/** The module has no page of its own: punishments are set in the player's preferences on the Accounts page. */
function user_run(){
	resurrection_refuse_page(404, 'Not found.', 'User', 'This module has no page of its own. Nothing was changed.');
}
