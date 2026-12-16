<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
function innchat_getmoduleinfo(){
	$info = array(
		"name"=>"Additional Inn Chat topics",
		"author"=>"JT Traub (as a demo for Anpera)<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Inn",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/innchat/innchat.zip",
	);
	return $info;
}

function innchat_install(){
	module_addhook("innchatter");
	module_addhook("namechange");
	module_addhook("dragonkill");
	return true;
}

function innchat_uninstall(){
	return true;
}

function innchat_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "innchatter":
		$id = (int)$session['user']['acctid'];
		if (e_rand(1,2)==1){
			$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE locked=0 AND acctid != ? ORDER BY RAND() LIMIT 1";
			$params = array($id);
		}else{
			$sql = "SELECT creaturename AS name FROM " . db_prefix("masters") . " ORDER BY RAND() LIMIT 1";
			$params = array();
		}
		// Only let this hit the database once every 10 minute if we're
		// using data caching.  Otherwise it could be expensive.  If they
		// hit it multiple times within ten minutes, it'll use the same
		// random name of player or master.  We'll invalidate the name when someone's name changes
		// for any reason.
		$res = db_query_cached($sql, "innchat-names", 900, $params);
		$row = db_fetch_assoc($res);
		// Give 2 out of X (currently 7 (5+these 2)) chances of hearing about
		// a player.
		$noplayers = translate_inline("loneliness in town");
		$name = is_array($row) ? (string)($row['name'] ?? '') : '';
		if ($name=="") $name=$noplayers;
		$args[] = $name;
		$args[] = $name;
		$args[] = translate_inline("Frequently Asked Questions");
		$args[] = translate_inline("dwarf tossing");
		$args[] = translate_inline("YOU");
		$args[] = getsetting("villagename", LOCATION_FIELDS);
		$args[] = translate_inline("today's weather");
		$args[] = translate_inline("the elementary discord of being"); // "Das elementare Zerwürfnis des Seins" no idea if that makes any sense in english. (Ok, it doesn't make sense in german too.) It's from a "Jägermeister" commercial spot :)
		break;
	case "namechange":
	case "dragonkill":
		// Someone just did a dragonkill or had their name changed.  Since it
		// it could have been this person, we'll just invalidate the cache
		invalidatedatacache("innchat-names");
		break;
	}

	return $args;
}

function innchat_runevent($type){
}

function innchat_run(){
}
