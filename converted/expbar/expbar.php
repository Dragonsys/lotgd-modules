<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

function expbar_getmoduleinfo(){
	$info = array(
		"name"=>"Experience Bar",
		"version"=>"2.0.1",
		"author"=>"JT Traub, based on idea by Dan Van Dyke<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/expbar/expbar.zip",
		"settings"=>array(
			"Experience Bar Module Settings,title",
			"showexpnumber"=>"Show current experience number,bool|1",
			"shownextgoal"=>"Show the exp needed for next level (only if current exp is shown),bool|0",
			"showbar"=>"Show the experience toward next level as a bar,bool|1",
		)
	);
	return $info;
}

function expbar_install(){
	module_addhook("charstats");
	return true;
}

function expbar_uninstall(){
	return true;
}

function expbar_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "charstats":
		require_once("lib/experience.php");
		// The experience bar itself is drawn by the game's character panel (it fills from the player's experience
		// against what the next level needs), so this module only sets the number beside it.
		$level = (int)($session['user']['level'] ?? 1);
		$dks = (int)($session['user']['dragonkills'] ?? 0);
		$req = exp_for_next_level($level, $dks);
		$old = (string)getcharstat_value("Personal Info", "Experience");
		$new = "";
		$shownum = get_module_setting("showexpnumber", "expbar");
		$shownext = get_module_setting("shownextgoal", "expbar");
		$showbar = get_module_setting("showbar", "expbar");
		if (!$shownum && !$showbar) $new="`b`\$hidden`b";
		// Without the goal the number is followed by a colour reset: the game then counts the row as changed (an unchanged
		// value would be drawn as "number / goal" by the panel).
		if ($shownum) $new .= $old . (($shownext) ? "" : "`0");
		if ($shownum && $shownext) $new .= "`0/`@$req`0";
		setcharstat("Personal Info", "Experience", $new);
		break;
	}
	return $args;
}

function expbar_run(){

}
