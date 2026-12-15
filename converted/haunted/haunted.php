<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// The Haunted Museum v1.0
// My first ever LoGD Module
// Written by Lurch
// www.taf.co.nz

require_once("lib/villagenav.php");

function haunted_getmoduleinfo(){
	$info = array(
		"name"=>"The Haunted Museum",
		"version"=>"2.0.2",
		"author"=>"Lurch<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/haunted/haunted.zip",
		"prefs"=>array(
			"The Haunted Museum - User Preferences,title",
			// The forest encounter id of the mummy fight this player was handed (empty when none).
			"encounter"=>"Fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}


function haunted_install() {
	if (!is_module_active('haunted')){
		output("`4Installing The Haunted Museum Module.`n");
	}else{
		output("`4Updating The Haunted Museum Module.`n");
	}
	module_addeventhook("forest", "return 100;");
	// The mummy fight runs on the forest's own combat route; these hooks add the museum's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	module_addhook("newday");
		return true;
}


function haunted_uninstall(){
	output("`4Uninstalling The Haunted Museum Module.`n");
	return true;
}

/** Hand the mummy fight to the forest. False (nothing stored) when the forest would not start one now. */
function haunted_startfight(): bool {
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
	$guardattack = (int)round($session['user']['attack'] * 1.5);
	// 1.1.2 read the misspelled, missing field 'defence' (x 1.3), so the mummy always had 0 defense. It now has the
	// defense of a forest creature of its own level (the player's level + 2), from the game's creature table.
	require_once("lib/creatures.php");
	$guardlevel = max(1, min(18, (int)$session['user']['level'] + 2));
	$guarddefence = (int)creature_defense($guardlevel);
	$guardhitpoints = max(1, (int)round($session['user']['maxhitpoints'] * 2.25));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid" => 2147483647,
		"creaturename" => translate_inline("Museum Mummie"),
		"creaturelevel" => $guardlevel,
		"creatureweapon" => translate_inline("Long Wrappings"),
		"creatureattack" => $guardattack,
		"creaturedefense" => $guarddefence,
		"creaturehealth" => $guardhitpoints,
		"creaturemaxhealth" => $guardhitpoints,
		// The original paid no gold and its own experience (12%, paid by the victory hook).
		"creaturegold" => 0,
		"creatureexp" => 0,
		"creaturewin" => translate_inline("`2You hear the Museum Mummie still whisper: \"`2Today is your day.`2\" The Museum Mummie takes you down! Your gold is forever lost in the museum!"),
		"playerstarthp" => (int)$session['user']['hitpoints'],
		"diddamage" => 0
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>translate_inline("Beating a museum mummy earns you no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "haunted");
	return true;
}

/** Whether the battle that just ended is the mummy fight this module handed to the forest. */
function haunted_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "haunted");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the mummy fight was won (the gem roll follows the victory hook). */
function haunted_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function haunted_dohook($hookname, $args) {
	global $session;
	switch ($hookname) {
		case "battle-victory":
			if (!haunted_isours($args)) break;
			clear_module_pref("encounter", "haunted");
			haunted_won(true);
			output("`n`7You defeat the Museum Mummie!`n");
			$XpBonus = (int)round($session['user']['experience'] * 0.12);
			$session['user']['experience'] += $XpBonus;
			output("After defeating the Museum Mummie you find that he was standing on the exit back to the forest.");
			output("`^You gain %s points of experience!`n", $XpBonus);
			break;
		case "battle-defeat":
			if (!haunted_isours($args)) break;
			clear_module_pref("encounter", "haunted");
			// The death, gold and experience loss and the news line are the forest's; the museum adds its cut of
			// graveyard fights, as in the original.
			$session['user']['gravefights'] = max(0, (int)round($session['user']['gravefights'] * 0.75));
			debuglog("News @ 7 The Museum Mummie strikes again....");
			break;
		case "alter-gemchance":
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows to "never".
			if (haunted_won()) {
				haunted_won(false);
				$args['chance'] = 2147483647;
			}
			break;
		case "creatureportrait":
			// The battle card: the mummy has no portrait of its own; show the undead fallback while its fight is this
			// player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref("encounter", "haunted");
			if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
				(string)($creature['creatureid'] ?? '') === '2147483647' &&
				$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
				$args['type'] = 'undead';
			}
			break;
		case "newday":
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref("encounter", "haunted");
			if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
				clear_module_pref("encounter", "haunted");
			}
			break;
	}
	return $args;
}

function haunted_runevent($type) {
	global $session;
	$op = (string)httpget('op');

	$session['user']['specialinc'] = "module:haunted";
	$from = "forest.php?";

	switch ($op) {
		case "":
		case "search":
			output("`2You suddenly trip and fall down, you expect any moment now to stop falling but you don't and keep on going. You stop screaming after awhile as you have been falling for quite sometime now`n`n");
			output("Finally after many hours you see something appearing at a great rate at the bottom of the hole, you brace yourself for the big impact that is to come and close your eyes...`n`n");
			output("`2But you feel nothing and come to a stop as though you were on a cushion of air. Finally you are standing on terra firma and as you look around you see two doors one to the right and the other on the left of you... ");
			addnav("Choose the left door", $from."op=left");
			addnav("Choose the right door", $from."op=right");
			addnav("Look for another way out", $from."op=out");
			addnews("%s has discovered the Haunted Museum.",$session['user']['name']);
			break;
		case "out":
			output("`2You decide to look for another way out, and spot a ladder to the left and head on up.`n`n");
			output("After sometime climbing you reach the top, however you smell really bad so you loose some charm.`n`n");
				// charm is an unsigned column.
				if ($session['user']['charm'] > 0) $session['user']['charm']--;
				$session['user']['specialinc'] = "";
				addnews("%s is a big ass chicken...and took the easy way out....",$session['user']['name']);
			break;

		case "left":
			output("`2You open the left door and step through to the other side....");
			switch(e_rand(1,3)) {
				case 1:
					output("On the other side you see a large room which looks like a Museum. You also hear loud moaning which seems to be getting louder and louder. To your dismay a mummie is slowly drawing nearing preparing to attack....`n`n");
					addnav("Fight", $from."op=fightmummie");
					break;
				case 2:
					output("On the other side your see a large room which looks like a Museum. You notice some gold trinkets laying on the floor and decide to take them. After snooping around for awhile you also find a door marked exit and decide to open it, on the other side you find yourself back in the forest again...`n`n");
					$gold = (int)$session['user']['level'] * 50;
					$session['user']['gold'] += $gold;
					output("`&You find `^%s`& Pieces of gold.`n`n", $gold);
					debuglog("found $gold gold at the Haunted Museum.");
					$session['user']['specialinc'] = "";
					break;
				case 3:
					output("On the other side you see a large room which looks like a Museum. You look around and see nothing much apart from a small box which is laying on the floor. You walk over to the box and open it and find some weapon cleaner.`n`n");
					output("`@You think to yourself, why not. Without haste you apply the cleaner to your weapon which is now gleaming more than ever. There now appears to be a Blue-Glow ™ around it...and the weapon appears alot stronger now! After doing this you suddenly notice a door marked exit and head on out to the forest with new vigor!");
					apply_buff("blueglow", array(
						"name" => "`@Blue-Glow ™ ",
						"rounds" => 15,
						"wearoff" => "`@The Blue-Glow ™ fades and finally goes out.",
						"badguydefmod" => 0.5,
						"roundmsg" => "`@You attack with all your might knowing the Blue-Glow ™ will be there to help!",
						"survivenewday" => 1,
						"newdaymessage" => "`@The Blue-Glow ™ from your weapon is still there, you breath a sigh of relief.")
					);
					$session['user']['specialinc'] = "";
					addnews("%s has discovered the sacred Blue-Glow ™",$session['user']['name']);
					break;
			}


			break;
		case "right":
			output("`2You open the right door and step through into a long hallway, you read afew of the name tags on the doors as you go past and come to the conclusion you are in a Museum of some type...`n`n");
			switch(e_rand(1,3)) {
				case 1:
					output("You decide to open one of the doors with caretaker writen on it. On the otherside you find and empty room with something glittering in the mop bucket. You take the mop out to find a gold watch. You also notice behind the bucket a door marked exit, you open the door to find that you are now back in the forest.`n`n");
					$gold = (int)$session['user']['level'] * 15;
					$session['user']['gold'] += $gold;
					output("`&The gold watch is worth `^%s`& pieces of gold.`n`n", $gold);
					debuglog("Recieved $gold gold after finding gold on mop at haunted museum.");
					break;
				case 2:
					output("You decide to open the door marked custumes. On the otherside you find a makeup table, you sit down and quickly look around to make sure no-one is looking and apply some lipstick! You look in the mirror and think to yourself, man I look good. `n`n");
					output("You also notice that the mirror moves, you move it aside and find an exit that takes you back into the forest. You also recieve some charm for wearing some might fine makeup...`n`n");
					addnews("%s is looking rather pretty in their bright red lipstick.",$session['user']['name']);
					$session['user']['charm']++;
					break;
				case 3:
					output("You decide to open the door marked exit!`n`n");
					output("You find yourself back in the forest.");
					break;
			}

			$session['user']['specialinc'] = "";
			break;
		case "fightmummie":
			// The fight is handed to the forest: this page ends the event and links to the forest's fight page.
			if (!haunted_startfight()) {
				// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
				output("`2The moaning fades away down the halls, and you slip out through a door marked exit, back into the forest.`n`n");
				addnav("Back to the forest", "forest.php");
			} else {
				output("`2The Museum Mummie lurches towards you, trailing its long wrappings.`n`n");
				addnav("Fight the Museum Mummie", "forest.php?op=fight");
			}
			break;
		default:
			// No other step: the event ends.
			$session['user']['specialinc'] = "";
			break;
	}
}
