<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function ramiusdarling_getmoduleinfo(){
	$info = array(
		"name"=>"Ramius' Darling",
		"version"=>"2.0.1",
		"author"=>"Twilight<br>Converted by Eric Baugh",
		"category"=>"Graveyard",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramiusdarling/ramiusdarling.zip",
		"settings"=>array(
			),
		"prefs"=>array(
			)
	);
	return $info;
}

function ramiusdarling_install(){
	module_addhook("rock");
	module_addhook("shades");
	return true;
}

function ramiusdarling_uninstall(){
	return true;
}

function ramiusdarling_dohook($hookname,$args){
	switch($hookname){
	case "rock":
	case "shades":
		// The most resurrected player who is not locked and not staff that the leaderboards hide. A tie goes to the older account.
		$rows = db_query(
			"SELECT resurrections, name FROM " . db_prefix("accounts") .
			" WHERE locked=0 AND (superuser & ?) = 0 ORDER BY resurrections DESC, acctid ASC LIMIT 1",
			true, array((int)SU_HIDE_FROM_LEADERBOARD));
		$row = $rows[0] ?? null;
		// Nobody has been resurrected yet: there is no title to give.
		if ($row === null || (int)$row['resurrections'] < 1) break;
		$lord = sanitize((string)getsetting("deathoverlord", "`\$Ramius"));
		$title = $lord . (substr($lord, -1) === "s" ? "'" : "'s") . " Darling";
		output("`4Engraved on a gravestone you read:`n");
		output("`\$As the most suicidal warrior, `^%s`\$ has earned the title `)\"%s\"`\$ with `^%s`\$ resurrections.`n`n", (string)$row['name'], $title, (int)$row['resurrections']);
	break;
	}
	return $args;
}

function ramiusdarling_run(){
}
