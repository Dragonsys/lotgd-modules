<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

require_once("lib/http.php");
require_once("lib/villagenav.php");

function playergifts_getmoduleinfo(){
	$info = array(
		"name"=>"Player Gifting Module",
		"version"=>"2.0.1",
		"author"=>"`4Talisman`n`@based on Shannon Brown's addgems`0<br>Converted by Eric Baugh",
		"category"=>"Donator Rewards",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/playergifts/playergifts.zip",
		"settings"=>array(
			"gems"=>"How many gems to give?,int|2",
			"gold"=>"How much gold to give?,int|0",
			"message"=>"Reason to be given:,text|`^In recognition of players' donations to our server, we are happy to give each player a special gift!",
		),
		"prefs"=>array(
			"Add Gems User Preferences,title",
			"gotgift"=>"Has the player received their gift yet?,bool|0",
		)
	);
	return $info;
}

function playergifts_install(){
	module_addhook("newday");
	return true;
}

function playergifts_uninstall(){
	return true;
}

function playergifts_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		$gotgift=get_module_pref("gotgift");
		if ($gotgift==0) {
			global $session;
			$gems=(int)get_module_setting("gems");
			$gold=(int)get_module_setting("gold");
			$message=get_module_setting("message");
			
			$session['user']['gems']+=2;
			output("`^`n`n`n`c* * * * * * * * * * * * * * * * * * * * * * * * *`n");
			output("* * * * * * * * * * * * * * * * * * * * * * * * *`n");
			output("`n`%$message`n`nYou have received ");
			if ($gems > 0) {
				output("%s gems",$gems);
				$session['user']['gems'] += $gems;
			}
			if (($gems > 0) && ($gold > 0)){
				output(" and ");
			}
			if ($gold > 0){
				output("%s gold",$gold);
				$session['user']['gold'] += $gold;
			}
			output(".`n`n* * * * * * * * * * * * * * * * * * * * * * * * *`n");
			output("* * * * * * * * * * * * * * * * * * * * * * * * *`c`n`n`n");
			set_module_pref("gotgift",1);
		}
		break;
	}
	return $args;
}

