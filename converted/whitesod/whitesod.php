<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Module Name:  White Screen of Death
Category:  Forest Specials
Worktitle:  whitesod
Date:  November 17, 2005
Author:  DaveS

Description:
We've been running into an evil beast on the server I play... occassionally you'll get a white screen and lose a forest
fight.

Now it's here in Monster form!!!

*/

function whitesod_getmoduleinfo(){
	$info = array(
		"name"=>"White Screen of Death",
		"version"=>"4.0.2",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/whitesod/whitesod.zip",
		"vertxtloc"=>"",
		"settings"=>array(
			"forestf"=>"one in x chance to lose a turn during the attack:,int|8",
			"levellimit"=>"What level must player be before encountering the WSoD?,int|5",
		),
		"prefs"=>array(
			"White Screen of Death - Preferences,title",
			"whitescreen"=>"Seen the White Screen today?,bool|0",
			// The forest encounter id of the fight this player was handed (empty when none).
			"encounter"=>"Fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}
function whitesod_chance() {
	global $session;
	// The setting asks what level the player must be: a player at levellimit meets it (1.1.2's check, level <=
	// levellimit, kept players at that level out).
	if ((int)get_module_pref('whitescreen','whitesod')==1 || (int)$session['user']['level']<(int)get_module_setting('levellimit','whitesod')) return 0;
	return 100;
}
function whitesod_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called whitesod_chance(); the collect-events hook below
	// now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("forest","return 100;");
	module_addhook("collect-events");
	module_addhook("newday");
	// The fight runs on the forest's own combat route; these hooks add the White Screen's own extras.
	module_addhook("battle");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}
function whitesod_uninstall(){
	return true;
}

/**
 * Hands the White Screen to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function whitesod_startfight(): bool {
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
	$rand=e_rand(95,104)/100;
	$level = (int)$session['user']['level']-1;
	if ($level<=0) $level=1;
	$health = max(1, (int)round($session['user']['maxhitpoints']*$rand));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`&`bWhite Screen of Death`b`0"),
		"creaturelevel"=>$level,
		"creatureweapon"=>translate_inline("a `&blank stare`0"),
		"creatureattack"=>(int)$session['user']['attack'],
		"creaturedefense"=>(int)round($session['user']['defense']*0.9),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		// The win pays a fixed reward from the battle-victory hook, as the original did.
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`&You have been erased from life.  All your gold goes with you.`0"),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original's win gave its own extra turn, never the forest's flawless one.
			"denyflawless"=>translate_inline("Erasing the White Screen earns you no extra turn for a flawless fight."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "whitesod");
	return true;
}

/** Whether the battle running now is the fight this module handed to the forest. */
function whitesod_isours(string $type): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "whitesod");
	return $type === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the White Screen was beaten (the gem roll follows the victory hook). */
function whitesod_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

/** The turn theft the original rolled on every fight page: 1 in forestf, only while the player has more than 5 turns. */
function whitesod_steal(): void {
	global $session;
	$forestf=(int)get_module_setting("forestf","whitesod");
	$randnumb=(int)e_rand(1,$forestf);
	if ((int)$session['user']['turns']>5 && $randnumb==$forestf){
		output("`n`c`&Oh no!! You are stuck and the `bWSoD`b takes a `@turn`& from you!`c`n");
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
	}else{
		output("`n`c`&The `bWSoD`b tries to steal a turn from you but fails!`c`n");
	}
}

function whitesod_dohook($hookname,$args){
	global $session, $options;
	switch ($hookname) {
		case "newday":
			set_module_pref("whitescreen",0,"whitesod");
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref("encounter", "whitesod");
			if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
				clear_module_pref("encounter", "whitesod");
			}
		break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'whitesod' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = max(0, min(100, whitesod_chance()));
					$changed = true;
				}
			}
			if ($changed) {
				$sum = 0;
				foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
				foreach ($args as $index=>$event) {
					if (!is_array($event)) continue;
					$raw = $event['rawchance'] ?? 0;
					if ($sum == 0) {
						$args[$index]['normchance'] = 0;
					} else {
						$args[$index]['normchance'] = round($raw/$sum*100,3);
						if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
					}
				}
			}
		break;
		case "battle":
			// 1.1.2 rolled the turn theft on every fight page of this battle; now on every round the forest runs.
			if (!whitesod_isours((string)(is_array($options) ? ($options['type'] ?? '') : ''))) break;
			whitesod_steal();
		break;
		case "battle-victory":
			if (!whitesod_isours((string)($args['type'] ?? ''))) break;
			clear_module_pref("encounter", "whitesod");
			whitesod_won(true);
			$expbonus=(int)$session['user']['dragonkills']*4;
			$expgain =((int)$session['user']['level']*44+$expbonus);
			$session['user']['experience']+=$expgain;
			output("`n`&You have finished off the `bWhite Screen of Death`b!  All Rejoice!`n`n You turn to walk away when you see a bit of white creep off.  I have a feeling it will be back.`n`n");
			output("`&You gain `#%s `&experience.`n",$expgain);
			$session['user']['gold']+=250;
			$session['user']['turns']++;
			output("`&You gain `^250 `&gold and an extra `@turn`&.`n`n");
			addnews("%s`& erased the `bWhite Screen of Death`b!",$session['user']['name']);
		break;
		case "battle-defeat":
			// The forest's defeat kills the player (all gold, its forestexploss experience, news); nothing to add.
			if (!whitesod_isours((string)($args['type'] ?? ''))) break;
			clear_module_pref("encounter", "whitesod");
		break;
		case "alter-gemchance":
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
			if (whitesod_won()) {
				whitesod_won(false);
				$args['chance'] = 2147483647;
			}
		break;
		case "creatureportrait":
			// The battle screen's card: the White Screen has no portrait of its own; show the monster fallback while
			// its fight is this player's (cosmetic only). The fight page's GET has no battle options, so its type is ''.
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref("encounter", "whitesod");
			if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
				(string)($creature['creatureid'] ?? '') === '2147483647' &&
				$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
				$args['type'] = 'monster';
			}
		break;
	}
	return $args;
}
function whitesod_runevent($type) {
	global $session;
	$session['user']['specialinc']="module:whitesod";
	$op = (string)httpget('op');
	if ($op==""){
		output("`n`n`c`&Oh No! You've encountered the `bDreaded White Beast of LogD`b!`c");
		set_module_pref("whitescreen",1,"whitesod");
		addnav("`\$Fight the `&WSoD`\$!","forest.php?op=attack");
	}
	if ($op=="attack") {
		// The fight is handed to the forest: this page ends the event and links to the forest's fight page.
		if (!whitesod_startfight()) {
			// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
			output("`n`c`&The `bWhite Screen of Death`b flickers... and is gone.  You blink and carry on.`c`0");
			addnav("Return to the forest","forest.php");
			return;
		}
		// 1.1.2's first fight page (this one) rolled the turn theft too.
		whitesod_steal();
		output("`n`c`&The `bWhite Screen of Death`b stares at you blankly.  It's a fight!`c`0");
		addnav("Fight the WSoD","forest.php?op=fight");
	}
}
