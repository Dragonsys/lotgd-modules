<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// Activity Core
// Modeled after the Alignment Core by Chris Vorndran

function activity_getmoduleinfo(){
	$info = array(
		"name"=>"Activity Core",
		"author"=>"Daniel Kalchev<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/activity/activity.zip",
		"vertxtloc"=>"",
		"description"=>"This module will record the player's available activity turns.",
		"settings"=>array(
			"daily"=>"How many activity turns per day?,int|20",
			"systemnewday"=>"Give activity turns on system new day only?,bool|1",
		),
		"prefs-mounts"=>array(
			"Mount Activity Settings,title",
			"Please note that this change happens at newday.,note",
			"ac"=>"How much does having this mount affect a person's activity?,int|0",
			"0 This value to disable. You may also set negative numbers.,note",
		),
		"prefs"=>array(
		    "Activity user preferences,title",
			"activity"=>"Current activity number,int|0",
		),
	);
	return $info;
}

function activity_install(){
	module_addhook("newday");
	module_addhook("newday-runonce");
	return true;
}

function activity_uninstall(){
	return true;
}

function activity_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "newday":
			if (!get_module_setting("systemnewday"))
				set_module_pref("activity",get_module_setting("daily"));
			$id = $session['user']['hashorse'];
			if ($id){
				$ac = get_module_objpref("mounts",$id,"ac");
				if ($ac != ""){
					increment_module_pref("activity",$ac);
				}
			}
			break;
		case "newday-runonce":
			// This hook runs once a game day for the whole server (on Resurrection from the daily
			// maintenance, with no player signed in), so refill every character, not one session's.
			if (get_module_setting("systemnewday")) {
				$daily = (string)(int)get_module_setting("daily");
				db_query("INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT ?,?,acctid,? FROM " . db_prefix("accounts") . " ON DUPLICATE KEY UPDATE value=?", true, ["activity", "activity", $daily, $daily]);
				global $module_prefs;
				foreach ($module_prefs ?? [] as $uid => $mods) {
					if (isset($module_prefs[$uid]['activity'])) $module_prefs[$uid]['activity']['activity'] = $daily;
				}
			}
			break;
	}
	return $args;
}
