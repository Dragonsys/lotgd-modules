<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**************
Name: Duel of Honor
Author: Eth - ethstavern(at)gmail(dot)com
Version: 1.0
Release Date: 03-15-2005
Rerelease Date: 12-24-2005 (for 1.0.x)
About: Battle an offended nobleman to reclaim your honor!
Translation compatible.
*****************/
function duelofhonor_getmoduleinfo(){
	$info = array(
		"name"=>"Duel of Honor",
		"version"=>"2.0.2",
		"author"=>"Eth<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/duelofhonor/duelofhonor.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Eth/",
		"settings"=>array(
			"Duel of Honor - Main,title",
			"findchance"=>"Chance of encountering noble?,int|60",
			"Duel of Honor - Alignment,title",
			"the following requires the alignment module to be installed and active to work,note",
			"aligngood"=>"How many alignment points for sparing his life?,int|1",
			"alignbad"=>"How many alignment points lost for killing him?,int|1"
		),
		"prefs"=>array(
			"dueled"=>"Dueled the noble yet?,bool|0",
			// The forest encounter id of the duel this player was handed (empty when none).
			"encounter"=>"Duel in progress (forest encounter id),viewonly",
			// Set when the duel is won; Spare and Dispatch act only while it is set.
			"conceded"=>"The noble has conceded and waits for spare or dispatch,viewonly",
		),
	);
	return $info;
}
function duelofhonor_install(){
	module_addhook("newday");
	// The chance is set from findchance (0 once the player has dueled today) by the collect-events hook below;
	// Resurrection refuses a computed event chance.
	module_addeventhook("forest", "return 60;");
	module_addhook("collect-events");
	// The duel runs on the forest's own combat route; these hooks add the duel's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}
function duelofhonor_uninstall(){
	return true;
}
function duelofhonor_test(){
	global $session;
	$chance = (int)get_module_setting("findchance","duelofhonor");
	if (get_module_pref("dueled","duelofhonor") == 1) return 0;
	return $chance;
}

/**
 * Hands the duel to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function duelofhonor_startfight(): bool {
	global $session;
	require_once("lib/forest_combat.php");
	// The event ends here: the forest's combat route refuses to run while an event is pending.
	$session['user']['specialinc'] = "";
	try {
		// The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
		resurrection_forest_state(true);
	} catch (DomainException $e) {
		return false;
	}
	// The stat tables have 15 entries (levels 0-14); a level-15 player gets the last one.
	$index = min(14, max(0, (int)$session['user']['level']));
	$attack = array(1,3,5,7,9,11,13,15,17,19,21,23,25,27,29);
	$attack = $attack[$index];
	$defense = array(1,3,4,6,7,8,9,11,13,14,16,18,20,21,22);
	$defense = $defense[$index];
	$health = max(1, (int)$session['user']['maxhitpoints']);
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`6Insolent Noble"),
		"creatureweapon"=>translate_inline("`6a Rapier"),
		"creaturelevel"=>max(1, (int)$session['user']['level']),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		"creatureattack"=>(int)$attack,
		"creaturedefense"=>(int)$defense,
		// The original paid no gold and no experience for the fight itself (Spare and Dispatch pay).
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`3Having underestimated the young noble's dueling skill, you are knocked to the ground by a series of masterfully placed blows. `2With a sneer, he dispatches you with a quick and merciful blow."),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>translate_inline("A duel of honor earns you no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "duelofhonor");
	return true;
}

/** Whether the battle that just ended is the duel this module handed to the forest. */
function duelofhonor_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "duelofhonor");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the duel was won (the gem roll follows the victory hook). */
function duelofhonor_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function duelofhonor_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
		set_module_pref("dueled",0,"duelofhonor");
		// Drop a mark left by a duel that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "duelofhonor");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "duelofhonor");
		}
		break;
		case "collect-events":
		// 1.1.2 took this event's chance from duelofhonor_test(): findchance, or 0 once dueled today. Set it here and
		// normalise every event's share again exactly as module_collect_events() does.
		$found = false;
		foreach ($args as $index=>$event) {
			if (!is_array($event) || ($event['modulename'] ?? '') !== 'duelofhonor') continue;
			// An event the game has blocked (chance 0) stays blocked.
			if ((float)($event['rawchance'] ?? 0) > 0) $args[$index]['rawchance'] = max(0, min(100, duelofhonor_test()));
			$found = true;
		}
		if ($found) {
			$sum = 0;
			foreach ($args as $event) $sum += $event['rawchance'] ?? 0;
			foreach ($args as $index=>$event) {
				if (!is_array($event) || !isset($event['rawchance'])) continue;
				if ($sum == 0) {
					$args[$index]['normchance'] = 0;
				} else {
					$args[$index]['normchance'] = round($event['rawchance']/$sum*100,3);
					if ($args[$index]['normchance'] > $event['rawchance'])
						$args[$index]['normchance'] = $event['rawchance'];
				}
			}
		}
		break;
		case "battle-victory":
		if (!duelofhonor_isours($args)) break;
		clear_module_pref("encounter", "duelofhonor");
		duelofhonor_won(true);
		set_module_pref("conceded", 1, "duelofhonor");
		$title = translate_inline($session['user']['sex']?"Good Madam":"Good Sir");
		output("`n`3Just as you wind back to deliver the final blow, the young fop throws up his hands up.`n");
		output("`#\"I concede this fight, %s!\" he cries. \"Please, spare me!\"`n", $title);
		output("`3Will you spare his life or dispatch this insolent pug?`n`n");
		// The event goes on after the win: the forest adds no navigation while an event is pending, and the next
		// page runs duelofhonor_runevent() again.
		$session['user']['specialinc'] = "module:duelofhonor";
		addnav("Spare Him","forest.php?op=spare");
		addnav("Dispatch Him","forest.php?op=dispatch");
		break;
		case "battle-defeat":
		if (!duelofhonor_isours($args)) break;
		clear_module_pref("encounter", "duelofhonor");
		break;
		case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (duelofhonor_won()) {
			duelofhonor_won(false);
			$args['chance'] = 2147483647;
		}
		break;
		case "creatureportrait":
		// The battle screen's card: the noble has no portrait of his own; show the humanoid fallback while his duel
		// is this player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "duelofhonor");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'humanoid';
		}
		break;
	}
	return $args;
}
function duelofhonor_runevent($type){
	global $session;
	$op = httpget('op');
	$from = "forest.php?";
	//$session['user']['specialinc'] = "";
	$title = translate_inline($session['user']['sex']?"Good Madam":"Good Sir");
	$session['user']['specialinc'] = "module:duelofhonor";
	output("`n");
	switch($type){
		case "forest":
		if ($op=="" || $op=="search") {
			output("`2Stumbling into an open field, you are alarmed when suddenly a pheasant flies harriedly past you.");
			output(" `2A distance away you hear someone yell in disgust.");
			output("`2Turning to look, you see a young fop dressed in regal finery approaching you with a look of utter contempt on his face.`n`n");
			output("`3\"%s, you have ruined my hunt and disgraced me in front of my father!\" he snorts.", $title);
			output(" `3\"For this, I must duel you to reclaim my sullied honor!\"`n`n");
			output("`2He removes one of his gloves and proceeds slaps you across the face!");
			addnav("Duel Him!",$from."op=duel");
			addnav("Refuse and Leave",$from."op=refuse");
		}else if ($op=="refuse"){
			output("`2Shaking your head, you turn your back to the inscensed fop and walk away.`n`n");
			output("`3\"This is an outrage!\" he yells at you. \"You are a coward of the highest degree!\"`n`n");
			output("`2Stopping, you turn back around and draw your %s.", $session['user']['weapon']);
			output(" `2The young nobleman's face pales, and he dashes into the forest at a frantic pace.");
			output(" `2You chuckle to yourself and return to your journeys.`n`n");
			$session['user']['specialinc'] = "";
			addnav("Return to Forest","forest.php");
		}else if (($op=="spare" || $op=="dispatch") && (int)get_module_pref("conceded","duelofhonor") != 1){
			// Only after a won duel; nothing is paid twice.
			output("`2The young noble is nowhere to be seen.`n`n");
			$session['user']['specialinc'] = "";
			addnav("Return to Forest","forest.php");
		}else if ($op=="spare"){
			clear_module_pref("conceded","duelofhonor");
			set_module_pref("dueled",1,"duelofhonor");
			$expreward = (int)round($session['user']['level']*15);
			$align = (int)get_module_setting("aligngood");
			output("`2Stowing your %s`2, you offer a hand to the quivering young noble.", $session['user']['weapon']);
			output(" `2Assisting him to his feet, he brushes off his now tattered clothes and breathes a sigh of relief.`n`n");
			output("`3\"Though I have been defeated by a mere commoner,\" he says, \"I accept it so with dignity.\"`n`n");
			output("`2He reaches into a pouch by his side and hands you a small, glittering gemstone.`n`n");
			output("`3\"I would ask that you speak of this to no one, %s.\" he adds, and staggers away.`n`n", $title);
			output("`#You also gain `3%s experience `#from this battle as well.`n`n", $expreward);
			$session['user']['gems']++;
			$session['user']['experience']+=$expreward;
			//award alignment if activated
			if (is_module_active("alignment")) {
				require_once("modules/alignment/func.php");
				set_module_pref("alignment",get_align()+$align,"alignment");
			}
			addnews("`3%s `2dueled a young noble in the forest today and spared his life!", $session['user']['name']);
			$session['user']['specialinc'] = "";
			addnav("Return to Forest","forest.php");
		}else if ($op=="dispatch"){
			clear_module_pref("conceded","duelofhonor");
			$align = (int)get_module_setting("alignbad");
			$gold = (int)$session['user']['level']*35;
			set_module_pref("dueled",1,"duelofhonor");
			output("`2With no one around to bear witness to your actions, you coldly dispatch the quivering young fop.");
			output(" `2Bending down, you relieve his body of it's possessions.`n`n");
			if (e_rand(1,2)==1){
				output("`3You happen to find a glimmering gemstone among his things, in addition to a sum of `^%s gold`3!", $gold);
				$session['user']['gold']+=$gold;
				$session['user']['gems']++;
			}else{
				output("`3You happen to find a small coin pouch containing `^%s gold `3among his things.", $gold);
				$session['user']['gold']+=$gold;
			}
			output(" `3However, since you so coldly dispatched an unarmed foe, you gain no experience from this battle.`n`n");
			//penalize alignment if activated
			if (is_module_active("alignment")) {
				require_once("modules/alignment/func.php");
				set_module_pref("alignment",get_align()-$align,"alignment");
			}
			addnews("`3%s `2dueled a young noble in the forest today and coldly struck him down!", $session['user']['name']);
			$session['user']['specialinc'] = "";
			addnav("Return to Forest","forest.php");
		}else if ($op=="duel"){
			// The duel is handed to the forest: this page ends the event and links to the forest's fight page.
			if (!duelofhonor_startfight()) {
				// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
				output("`2Before you can draw, a horn sounds in the distance. The young noble curses, mutters that his father calls, and hurries off.`n`n");
				addnav("Return to Forest","forest.php");
			} else {
				output("`2You draw your %s`2 as the young noble takes his stance, rapier raised.`n`n", $session['user']['weapon']);
				addnav("Fight the Noble","forest.php?op=fight");
			}
		}else{
			// No other step: the event ends.
			$session['user']['specialinc'] = "";
		}
		break;
	}
}
function duelofhonor_run(){
}
