<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//2.0 Dog wants bones every once in a while.
//2.5 Dog runs away sometimes.
//2.51 fixed negative purchase cheat.
function poveas_getmoduleinfo(){
	$info = array(
	"name"=>"Poveas's Pheasant Hunt",
	"version"=>"4.1.0",
	"author"=>"Reznarth, `3Updates by Lonny Luberts`0<br>Converted by Eric Baugh",
	"category"=>"Forest",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/poveas/poveas.zip",
	"vertxtloc"=>"http://www.pqcomp.com/",
	"settings"=>array(
	"Poveas Settings,title",
	"huntingturns"=>"Hunting turns per day,int|5",
	"dogcost"=>"How much does dog cost?,int|250",
	"bowcost"=>"How much does bow cost?,int|50",
	"arrowcost"=>"How much does arrow cost?,int|5",
	"bonecost"=>"How much does bone cost?,int|2",
	),
	"prefs"=>array(
	"Poveas User Preferences,title",
	"usedhuntingturns"=>"How many times did they hunt today?,int|0",
	"hasdog"=>"Do they own a dog?,bool|0",
	"hasbow"=>"Do they have a bow?,bool|0",
	"arrows"=>"How many arrows do they have?,int|0",
	"feedbone"=>"Needs to feed the dog a bone?,bool|0",
	),
	);
	return $info;
}
function poveas_install(){
	module_addhook("forest");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("scene");
	return true;
}

function poveas_uninstall(){
	return true;
}

function poveas_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'poveas') {
				$args['file'] = 'assets/poveas/scene.webp';
				$args['alt'] = translate_inline("Forest: Poveas's Pheasant Hunt");
			}
			break;
		case "newday":
			if ($args['resurrection'] != 'true') {
				set_module_pref("usedhuntingturns",0);
			}
		break;
		case "dragonkill":
			set_module_pref("hasdog",0);
			set_module_pref("hasbow",0);
			set_module_pref("arrows",0);
			set_module_pref("feedbone",0);
		break;
		case "forest":
			addnav("Poveas's Pheasant Hunt","runmodule.php?module=poveas&op=enter");
		break;
	}
	return $args;
}

function poveas_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "poveas"){
			include("modules/lib/poveas.php");
		}
	}
}

/** Binds an action form to the player and the action it offers. */
function poveas_context($op){
	global $session;
	return (string)$session['user']['acctid'] . ':' . $op;
}

/** An action that changes the player: a POST form with a one-use action token (1.1.2 used a GET nav link). */
function poveas_action_button($op, $label, $fields = ''){
	$url = "runmodule.php?module=poveas&op=" . $op;
	return resurrection_content_form($url, "poveas-" . $op, poveas_context($op)) . $fields
		. "<button class='" . resurrection_button_class() . "'>"
		. htmlspecialchars(full_sanitize(translate_inline($label)), ENT_QUOTES, 'UTF-8') . "</button></form>";
}
