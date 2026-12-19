<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function morgue_getmoduleinfo(){
	$info = array(
		"name"=>"Morgue",
		"version"=>"2.0.1",
		"author"=>"Lonny Luberts, translated and enriched by LandFloh<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/morgue/morgue.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"Morgue Module User Prefs,title",
			"died"=>"How the user died (message),text|",
			"killdate"=>"Date killed,text|",
		),
		"settings"=>array(
			"Morgue Module Settings,title",
			"mourgeloc"=>"Where the morgue stands,string,25|".getsetting("villagename", LOCATION_FIELDS),
		),
	);
	return $info;
}

function morgue_install(){
	module_addhook("newday");
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("battle-defeat");
	module_addhook("battle-victory");
	module_addhook("news-intercept");
	module_addhook("shades");
	module_addhook("scene");
	return true;
}

function morgue_uninstall(){
	return true;
}

/** The date a death is recorded with: sortable text (the original's "h:m:s" was the 12-hour clock and the month). */
function morgue_now(){
	return date("Y-m-d H:i:s");
}

/**
 * Bury the bodies the morgue has no room for (all but the newest 50), each with a line in the news. The original did this
 * whenever someone looked at the morgue; a page that only shows must not change anything, so it is done when a new body
 * arrives (a dead player reaches the Land of the Shades).
 */
function morgue_bury(){
	$rows = db_query(
		"SELECT a.name AS name, a.acctid AS acctid FROM " . db_prefix("accounts") . " a INNER JOIN " . db_prefix("module_userprefs") . " p ON p.userid=a.acctid" .
		" WHERE a.alive=0 AND p.modulename=? AND p.setting=? AND p.value<>'' ORDER BY p.value DESC, a.acctid DESC LIMIT 18446744073709551615 OFFSET 50",
		true, array("morgue", "killdate"));
	foreach ($rows as $row) {
		db_query("DELETE FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND userid=? AND setting IN (?, ?)", true,
			array("morgue", (int)$row['acctid'], "killdate", "died"));
		if (db_affected_rows() < 1) continue;
		$name = (string)$row['name'];
		$remarks = array(
			1=>translate_inline("`^The worms have another feast!"),
			2=>translate_inline("`^Another meal for the worms!"),
			3=>translate_inline("`^Another one has bitten the dust."),
			4=>translate_inline("`^It is high season for the maggots!"),
			5=>translate_inline("`^Dead, but not forgotten.  Yet!"),
			6=>translate_inline("`^The grass around the grave has withered. ") . $name . translate_inline("`^ should have bathed more."),
			7=>$name . translate_inline("`^ once said `3\"Dying doesn't bother me, the only thing is the stiff neck the next day, that gets on my nerves.\""),
			8=>$name . translate_inline("`^ has a great deal of experience when it comes to death."),
			9=>translate_inline("`^R.I.P."),
		);
		$m = e_rand(1, 9);
		addnews("`^The undertaker buried the body of %s `^today! %s", $name, $remarks[$m]);
	}
}

function morgue_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "scene":
		// The morgue's own page has its own banner; no other page does.
		if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'morgue') {
			$args['file'] = 'assets/morgue/scene.webp';
			$args['alt'] = translate_inline("Village: Morgue");
		}
	break;
	case "changesetting":
		// The morgue follows the village when it is renamed (the original lost it at a rename).
		if (($args['setting'] ?? '') == 'villagename' && ($args['old'] ?? '') == get_module_setting("mourgeloc", "morgue")) {
			set_module_setting("mourgeloc", $args['new'], "morgue");
		}
	break;
	case "village":
		if ($session['user']['location'] == get_module_setting("mourgeloc")){
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("Morgue","runmodule.php?module=morgue");
		}
	break;
	case "battle-defeat":
		// A lost lesson with the master or a fight among the dead is not a death.
		$type = (string)($args['type'] ?? '');
		if ($type === 'train' || $type === 'graveyard' || !$session['user']['alive']) break;
		$diedhow = translate_inline("`# - Cause of death: ");
		$diedhow .= (string)($args['creaturename'] ?? '');
		$diedhow .= translate_inline("`# in ");
		$diedhow .= (string)$session['user']['location'];
		$diedhow .= "`#.";
		set_module_pref("died",$diedhow,"morgue");
		set_module_pref("killdate",morgue_now(),"morgue");
	break;
	case "battle-victory":
		if (($args['type'] ?? '') === 'pvp' && (int)($args['acctid'] ?? 0) > 0){
			$diedhow = translate_inline("`# - Killed by ");
			$diedhow .= (string)$session['user']['name'];
			$diedhow .= translate_inline("`# in ");
			$diedhow .= (string)$session['user']['location'];
			$diedhow .= "`#.";
			set_module_pref("died",$diedhow,"morgue",(int)$args['acctid']);
			set_module_pref("killdate",morgue_now(),"morgue",(int)$args['acctid']);
		}
	break;
	case "newday":
		clear_module_pref("died","morgue");
		clear_module_pref("killdate","morgue");
	break;
	case "shades":
	case "news-intercept":
		// A body gets its date when the dead player is seen (the original also dated the living, who never show in the list).
		if (empty($session['user']['loggedin']) || $session['user']['alive']) break;
		if (!get_module_pref("killdate","morgue")){
			set_module_pref("killdate",morgue_now(),"morgue");
			morgue_bury();
		}
	break;
	}
	return $args;
}

function morgue_run(){
	global $session;
	page_header("Morgue");
	output("`#You enter the morgue. A musty smell rises to your nose!`n");
	output("`n`#A great number of cots stand in this dimly lit hall. The dead lie everywhere, with little tags tied to their left big toes.`n");
	output("`#You read the tags, because you are curious who is rotting away here.`n`n");
	output("`c`b`2`n`n....:::THE FALLEN:::....`n`n`b`c");
	// Names and how they died only: no account numbers, addresses or other private data.
	$rows = db_query(
		"SELECT a.name AS name, a.location AS location, d.value AS died FROM " . db_prefix("accounts") . " a" .
		" INNER JOIN " . db_prefix("module_userprefs") . " k ON k.userid=a.acctid AND k.modulename=? AND k.setting=?" .
		" LEFT JOIN " . db_prefix("module_userprefs") . " d ON d.userid=a.acctid AND d.modulename=? AND d.setting=?" .
		" WHERE a.alive=0 AND k.value<>'' ORDER BY k.value DESC, a.acctid DESC LIMIT 50",
		true, array("morgue", "killdate", "morgue", "died"));
	if (count($rows) > 49) output("`2There is only room for 50 corpses here; the others were burned for lack of space.`n");
	$i = 0;
	foreach ($rows as $row) {
		$i++;
		$diedhow = (string)($row['died'] ?? '');
		if ($diedhow == ""){
			$diedhow = translate_inline(" - Origin ");
			$diedhow .= (string)$row['location'];
			$diedhow .= translate_inline(" Cause of death unknown.");
		}
		output_notl("%s", ($i%2?"`3":"`#").$i.") ".$row['name'].($i%2?"`3":"`#").$diedhow."`n`0");
	}
	require_once("lib/villagenav.php");
	villagenav();
	page_footer();
}
