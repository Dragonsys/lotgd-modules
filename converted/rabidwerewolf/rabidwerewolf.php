<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function rabidwerewolf_getmoduleinfo(){
	$info = array(
		"name"=>"Rabid Werewolf",
		"author"=>"Enhas, based on tatmonster by Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.2",
		"category"=>"Forest Specials",
            "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rabidwerewolf/rabidwerewolf.zip",
		"prefs"=>array(
			"Rabid Werewolf - User Preferences,title",
			// The forest encounter id of the werewolf fight this player was handed (empty when none).
			"encounter"=>"Werewolf fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function rabidwerewolf_install(){
	module_addeventhook("forest", "return 75;");
	// The fight runs on the forest's own combat route; these hooks add the werewolf's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("newday");
	module_addhook("creatureportrait");
	return true;
}

function rabidwerewolf_uninstall(){
	return true;
}

/**
 * Hands the werewolf to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function rabidwerewolf_startfight(): bool {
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
	$health = max(1, (int)round($session['user']['maxhitpoints']*0.9, 0));
	// 1.1.2's module paid 5% of current experience (at least 50) on a win; the forest pays creatureexp.
	$expgained = max(50, (int)round($session['user']['experience'] * 0.05, 0));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have,
		// so modules that look creatures up by id find nothing.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`\$Rabid Werewolf`0"),
		"creatureweapon"=>translate_inline("`\$Bloody Fangs`0"),
		"creaturelevel"=>max(1, (int)$session['user']['level']),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		"creatureattack"=>(int)round($session['user']['attack']*1.1, 0),
		"creaturedefense"=>(int)round($session['user']['defense']*0.85, 0),
		"creaturegold"=>0,
		"creatureexp"=>$expgained,
		"creaturewin"=>translate_inline("`2With one last bite, the `\$Rabid Werewolf`2 tears your throat out and feasts on your insides!`0"),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>"This was not a fight you went looking for, so it earns no extra turn.",
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "rabidwerewolf");
	return true;
}

/** Whether the battle that just ended is the werewolf fight this module handed to the forest. */
function rabidwerewolf_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "rabidwerewolf");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the werewolf was beaten (the gem roll follows the victory hook). */
function rabidwerewolf_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function rabidwerewolf_dohook($hookname,$args){
	global $session;
	switch ($hookname){
	case "battle-victory":
		if (!rabidwerewolf_isours($args)) break;
		clear_module_pref("encounter", "rabidwerewolf");
		rabidwerewolf_won(true);
		output("`n`2You have gravely injured the `\$Rabid Werewolf`2, and not wanting to risk its life against you any longer, it limps away.`n`n");
		$bitechance = e_rand(1,2);
		$cancan = 1;
		if (is_module_active("racewerewolf")) {
			$cancan = (int)get_module_pref("cantransform","racewerewolf");
		}
		if ((is_module_active("racewerewolf")) && $bitechance==1 && $cancan==0) {
			output("`2You notice a small bite mark on your left arm.  It is hardly noticeable though, and nothing to worry about..`0`n`n");
			set_module_pref("cantransform",1,"racewerewolf");
		}
		output("`2Feeling a bit vigorous for having defeated the beast, you continue your trek..`0`n`n");
		break;
	case "battle-defeat":
		if (!rabidwerewolf_isours($args)) break;
		clear_module_pref("encounter", "rabidwerewolf");
		break;
	case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (rabidwerewolf_won()) {
			rabidwerewolf_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// The battle screen's card: the werewolf has no portrait of its own; show the beast fallback while its fight
		// is this player's (cosmetic only).
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "rabidwerewolf");
		// The fight page's GET has no battle options, so its type is '' there.
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'beast';
		}
		break;
	case "newday":
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "rabidwerewolf");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "rabidwerewolf");
		}
		break;
	}
	return $args;
}

function rabidwerewolf_runevent($type,$link){
	global $session;


	$op = httpget('op');
	$session['user']['specialinc'] = "module:rabidwerewolf";
      output("`n");

	switch ($op){
	case "":
	case "search":
		output("`2Making your way through a narrow forest path, you hear strange growling ahead.  ");
		output("Drawing your weapon and moving closer, you see a large beast feasting on the remains of a small animal.  ");
		output("The beast suddenly starts sniffing the air!  It has caught your scent, and is slowly moving towards you!`n`n");
            if ($session['user']['race'] == "Werewolf") {
            output("You notice that the beast is one of your kin, a `\$Werewolf`2!  It smells you for a moment, before leaving with the animal carcass in its mouth.`n`n");
            output("You are ready to go on your way as well when you notice something shining in the pool of blood where the animal was previously.  You find a `%gem`2!`0");
            $session['user']['gems']++;
            break;
            }
		output("You now notice that the beast is a large, `\$Rabid Werewolf`2!  Knowing that it would outrun you if you'd try to escape, you have no choice but to fight.`n`n");
		if (!rabidwerewolf_startfight()) {
			// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
			output("`2Before it reaches you, the beast is startled by a noise and bounds away into the trees.`0");
			addnav("Return to the forest","forest.php");
			break;
		}
		output("The `\$Rabid Werewolf`2's bloody mouth growls at you, and its equally `\$bloody fangs`2 lengthen!  It jumps at you, ready to strike!`0");
		addnav("Fight the Werewolf","forest.php?op=fight");
		break;
	}
}
