<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

require_once("lib/http.php");

function statue_getmoduleinfo(){
	$info = array(
		"name"=>"Village Statue",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/statue/statue.zip",
		"settings"=>array(
			"Village Statue Settings,title",
			"hero"=>"Who is the statue of? (account id)|",
			"showonindex"=>"Should the last dragonkill be shown on the home page?,bool|1",
		),
	);
	return $info;
}

function statue_install(){
	module_addhook("village-desc");
	module_addhook("dragonkill");
	module_addhook("namechange");
	module_addhook("index");
	return true;
}

function statue_uninstall(){
	debug("Uninstalling module.");
	return true;
}

/** The hero's name as stored, or "" when the account is gone. */
function statue_heroname(int $hero): string {
	$result = db_query_cached("SELECT name FROM " . db_prefix("accounts") . " WHERE acctid=?", "lasthero", 900, array($hero));
	$row = db_fetch_assoc($result);
	return (string)($row['name'] ?? '');
}

function statue_dohook($hookname, $args) {
	global $session;
	$capital = getsetting("villagename", LOCATION_FIELDS);
	// The setting is "" until the first dragon is slain; "" is not 0 on PHP 8, so read it as a whole number.
	$hero = (int)get_module_setting("hero", "statue");

	switch($hookname){
	case "village-desc":
		if ($session['user']['location']!=$capital) break;
		if ($hero == 0) {
			output("`n`@The people wandering past periodically stop to admire a statue of the ancient hero, `&MightyE`@.`0`n");
		} else {
			output("`n`@The inhabitants of %s are busy erecting a statue for their newest hero, `&%s`@ on the only statue pedestal around.  The remains of the statue that had stood there before lie in such ruins around the pedestal that it is no longer recognizable.`0`n",$session['user']['location'],statue_heroname($hero));
		}
		break;
	case "index":
		if (!get_module_setting("showonindex", "statue")) break;
		$heroname = "MightyE";
		if ($hero != 0) {
			$heroname = statue_heroname($hero);
		}
		output("`@The most recent hero of the realm is: `&%s`0`n`n",$heroname);
		break;
	case "dragonkill":
		set_module_setting("hero", $session['user']['acctid'], "statue");
		invalidatedatacache("lasthero");
		break;
	case "namechange":
		if ($hero == (int)$session['user']['acctid']) {
			invalidatedatacache("lasthero");
		}
		break;
	}
	return $args;
}
