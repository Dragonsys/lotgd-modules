<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Quest - The Ronin's Oath
Author: Eric Baugh
Version: 1.0.0
About: A Quest Hall quest: a dead swordsman by the forest road asks for a grave and for his stolen sword to be brought back.
Translation Ready
*/
require_once("modules/lib/questhall.php");

/** The id of the quest's entry on the Quest Hall's board. */
const RONINOATH_OFFER = 'swordsman';

/**
 * The mark Hargan Redscarf carries in the stored fight (its createdby), together with the creatureid 2147483647, so the portrait
 * hook can recognise him on every card, the last one of a win or a loss included, when the fight and the module's own marks are gone.
 */
const RONINOATH_FIGHT_MARK = 'roninoath';

function roninoath_getmoduleinfo(){
	$info = array(
		"name"=>"Quest - The Ronin's Oath",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Quest",
		"description"=>"A Quest Hall quest: a swordsman lies dead by the forest road, and the bandit leader who killed him has his sword. Bury him, find the bandit, win the blade back, and decide whether it rests on the grave or is sold.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/roninoath/roninoath.zip",
		"requires"=>array("questhall"=>"1.2.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall"),
		"settings"=>array(
			"The Ronin's Oath - Places and chances,title",
			"startchance"=>"Percent of the forest's events that become the dead swordsman while the quest can be offered (0 for never),int,0,100|25",
			"trailchance"=>"Percent chance that one search finds the bandit's trail,int,1,100|35",
			"pouchgold"=>"Gold per level in the swordsman's pouch (0 for none),int,0,1000|10",
			"strength"=>"Strength of the bandit leader in percent of an ordinary forest creature of the player's level,int,50,300|120",
			"The Ronin's Oath - Ronin's Resolve,title",
			"buffrounds"=>"Rounds of fighting the buff lasts (it ends with the day),int,1,1000|60",
			"buffattack"=>"Attack bonus of the buff in percent,int,1,50|10",
			"The Ronin's Oath - Requirements,title",
			"req_min_lev"=>"Minimum level,int,0,15|2",
			"req_max_lev"=>"Maximum level (0 for none),int,0,15|0",
			"req_min_dk"=>"Minimum dragon kills,int,0,1000|0",
			"req_max_dk"=>"Maximum dragon kills (0 for none),int,0,1000|0",
			"req_quest"=>"Quest that must be finished first (module name),text|",
			"req_superuser"=>"Superusers may skip the level and dragon kill limits and the quest limit (to test it),bool|1",
			"repeatable"=>"Can be done again after it is completed (off: never offered again once completed),bool|0",
			"repeat_days"=>"Days after completing before it is offered again (only when repeatable; 0 is no wait),int,0,3650|7",
			"The Ronin's Oath - Rewards for laying the blade on the grave,title",
			"reward_exp"=>"Experience,int,0,1000000|100",
			"reward_explevel"=>"More experience per level,int,0,100000|25",
			"reward_quest"=>"Quest points,int,0,1000|3",
			"The Ronin's Oath - Rewards for keeping the blade,title",
			"keep_gold"=>"Gold from selling it,int,0,1000000|100",
			"keep_goldlevel"=>"More gold per level,int,0,100000|50",
			"keep_quest"=>"Quest points,int,0,1000|1",
		),
		"prefs"=>array(
			"The Ronin's Oath,title",
			"queststep"=>"Step of the quest (kept by the Quest Hall),viewonly|0",
			"found"=>"Has found the dead swordsman and left him (the Quest Hall's board offers the quest then),viewonly|0",
			"pouch"=>"Has taken the swordsman's pouch,viewonly|0",
			"encounter"=>"Fight with the bandit leader in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function roninoath_install(){
	module_addhook("questhall-offers");
	module_addhook("questhall-accept");
	module_addhook("questhall-actions");
	module_addhook("questhall-act");
	module_addhook("questhall-steptext");
	module_addhook("questhall-abandon");
	module_addhook("questhall-reward");
	module_addhook("scene");
	// Resurrection takes only a plain number as an event chance, so the event is registered with 100. The collect-events
	// hook then gives it the share roninoath_chance() works out on every draw.
	module_addhook("collect-events");
	module_addeventhook("forest", "return 100;");
	// The fight with the bandit leader runs on the forest's own combat route; these hooks add the quest's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("newday");
	module_addhook("creatureportrait");
	return true;
}

function roninoath_uninstall(){
	return true;
}

/** True while the player is on this quest and at the given step. */
function roninoath_at_step(int $step): bool {
	return questhall_on_quest("roninoath") && questhall_step("roninoath") === $step;
}

/**
 * The share (0 to 100 percent) of the forest's events that goes to the swordsman for this player right now: 0 unless the
 * player may start the quest.
 */
function roninoath_chance(): int {
	if (!questhall_can_start("roninoath")) return 0;
	return max(0, min(100, (int)get_module_setting("startchance", "roninoath")));
}

/** Set while one of the quest's pages is shown, so the scene hook can name the banner. */
function roninoath_scene_shown(?bool $set = null): bool {
	static $shown = false;
	if ($set !== null) $shown = $set;
	return $shown;
}

/** The ending chosen at step 3 ("lay" or "keep"), for this request only: the questhall-reward hook reads it. */
function roninoath_ending(?string $set = null): string {
	static $ending = "";
	if ($set !== null) $ending = $set;
	return $ending;
}

/** Remembers, for this request only, that the bandit leader was beaten (the gem roll follows the victory hook). */
function roninoath_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function roninoath_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
	case "questhall-offers":
		// On the board once the player has found the swordsman and walked away from him.
		if ((int)get_module_pref("found", "roninoath") === 1 && questhall_can_start("roninoath")) {
			$args['offers'][] = array('module'=>"roninoath", 'id'=>RONINOATH_OFFER, 'title'=>translate_inline("The Ronin's Oath"),
				'text'=>translate_inline("A swordsman lies dead by the forest road, and his sword is gone."));
		}
		break;
	case "questhall-accept":
		if (($args['module'] ?? "") === "roninoath" && ($args['id'] ?? "") === RONINOATH_OFFER
			&& (int)get_module_pref("found", "roninoath") === 1 && questhall_can_start("roninoath") && roninoath_begin()) {
			output("`7You have gone back to that spot in your mind more than once: the lacquered armour, the empty scabbard, the sealed journal. This time you walk out to the road, find him as he was, and break the seal.`n`n");
			roninoath_say_journal();
			roninoath_say_started();
			roninoath_scene_shown(true);
			$args['accepted'] = true;
		}
		break;
	case "questhall-actions":
		if (($args['quest'] ?? "") === "roninoath") {
			if (roninoath_at_step(1)) $args['actions'][] = array('module'=>"roninoath", 'id'=>"grave", 'label'=>translate_inline("Give him a grave"));
			if (roninoath_at_step(2)) $args['actions'][] = array('module'=>"roninoath", 'id'=>"search", 'label'=>translate_inline("Search for the bandit leader"));
			if (roninoath_at_step(3)) {
				$args['actions'][] = array('module'=>"roninoath", 'id'=>"lay", 'label'=>translate_inline("Lay the blade on his grave"));
				$args['actions'][] = array('module'=>"roninoath", 'id'=>"keep", 'label'=>translate_inline("Keep the blade"));
			}
		}
		break;
	case "questhall-act":
		// The step is checked again: a page that is loaded twice, or a button of an old page, does nothing the second time.
		if (($args['module'] ?? "") !== "roninoath") break;
		$id = (string)($args['id'] ?? "");
		if ($id === "grave" && roninoath_at_step(1)) {
			if (roninoath_grave()) $args['done'] = true;
		} elseif ($id === "search" && roninoath_at_step(2)) {
			if (roninoath_search()) $args['done'] = true;
		} elseif (($id === "lay" || $id === "keep") && roninoath_at_step(3)) {
			if (roninoath_finish($id)) $args['done'] = true;
		}
		if (!empty($args['done'])) roninoath_scene_shown(true);
		break;
	case "questhall-steptext":
		if (($args['quest'] ?? "") === "roninoath") {
			$step = (int)($args['step'] ?? 0);
			if ($step === 1) $args['text'] = translate_inline("Give the swordsman a grave: in the Quest Hall, use \"Give him a grave\". It costs one forest fight.");
			elseif ($step === 2) $args['text'] = translate_inline("Find the bandit leader who took his sword: in the Quest Hall, use \"Search for the bandit leader\". Every search costs one forest fight.");
			elseif ($step === 3) $args['text'] = translate_inline("You have the blade. In the Quest Hall, choose between laying it on his grave and keeping it.");
		}
		break;
	case "questhall-abandon":
		// The hall drops the quest itself; this clears what the module keeps. The pouch stays marked as taken, so abandoning
		// and starting again never pays it twice.
		if (($args['quest'] ?? "") === "roninoath") {
			clear_module_pref("encounter", "roninoath");
			set_module_pref("found", 0, "roninoath");
		}
		break;
	case "questhall-reward":
		// The two endings pay differently: the settings named reward_* are for laying the blade on the grave, keep_* for the sale.
		if (($args['quest'] ?? "") === "roninoath" && roninoath_ending() === "keep") {
			$level = (int)$session['user']['level'];
			$args['exp'] = 0;
			$args['gems'] = 0;
			$args['gold'] = max(0, (int)get_module_setting("keep_gold", "roninoath")) + max(0, (int)get_module_setting("keep_goldlevel", "roninoath")) * $level;
			$args['points'] = max(0, (int)get_module_setting("keep_quest", "roninoath"));
		} elseif (($args['quest'] ?? "") === "roninoath") {
			$args['gold'] = 0;
			$args['gems'] = 0;
		}
		break;
	case "scene":
		$own = ($args['script'] ?? "") === "runmodule.php" && ($_GET['module'] ?? "") === "roninoath";
		// Its own pages, its event, and its scenes on the Quest Hall page (accept and step actions).
		if ($own || roninoath_scene_shown()) {
			$args['file'] = 'assets/roninoath/scene.webp';
			$args['alt'] = translate_inline("The Ronin's Oath");
		}
		break;
	case "collect-events":
		if (basename((string)($_SERVER['SCRIPT_NAME'] ?? '')) === "forest.php") $args = roninoath_share_events($args, roninoath_chance());
		break;
	case "battle-victory":
		if (!roninoath_isours($args)) break;
		clear_module_pref("encounter", "roninoath");
		roninoath_won(true);
		if (roninoath_at_step(2) && questhall_advance("roninoath", 3, translate_inline("Took back the blade")) === 3) {
			output("`2Hargan Redscarf goes down on one knee, then onto his side, and he does not get up again. The sword lies in the leaves where it fell. You wipe the blade on the grass, wrap it in your cloak and turn back toward the village.`n`n");
			output("`^You have the swordsman's blade. In the Quest Hall, choose what becomes of it.`0`n`n");
		}
		break;
	case "battle-defeat":
		if (!roninoath_isours($args)) break;
		// The forest deals with the death. The quest stays at step 2, so the player can look for him again.
		clear_module_pref("encounter", "roninoath");
		break;
	case "alter-gemchance":
		// The quest pays at its end, not with a gem from the forest's roll; 1 in 2147483647 is the nearest the roll allows.
		if (roninoath_won()) {
			roninoath_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// Every card for him, during the fight and on the final card of a win or a loss, answers from the creature alone.
		$creature = $args['creature'] ?? array();
		if (is_array($creature) && ($creature['createdby'] ?? '') === RONINOATH_FIGHT_MARK && (string)($creature['creatureid'] ?? '') === '2147483647') {
			$args['type'] = 'humanoid';
			// His own picture, for a game that lets a module name one. A game that does not will simply ignore the key.
			$args['src'] = 'assets/roninoath/hargan.webp';
		}
		break;
	case "newday":
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "roninoath");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "roninoath");
		}
		break;
	}
	return $args;
}

/**
 * Gives the quest's event the share of the page's events that the setting asks for, and splits the rest among the other
 * events in proportion to the chances they have now. A share of 0 removes the event, and the others are shared out as the
 * game would without it. The chances are cut to three decimals downwards, so they never add up to more than 100.
 * Another quest module may have pinned its own event to a share already (its raw and its normal chance are the same and
 * above 0, which the game's own draw never gives while this event's raw chance of 100 is in the list). Such a share is
 * left as it is, and only the events that are not pinned share what remains.
 */
function roninoath_share_events(array $events, int $percent): array {
	$percent = max(0, min(100, $percent));
	$own = array();
	foreach ($events as $index => $event) {
		if (is_array($event) && ($event['modulename'] ?? "") === "roninoath") $own[] = $index;
	}
	if ($own === array()) return $events;
	$cut = fn ($value) => floor($value * 1000 + 0.0000001) / 1000;
	// Only one of the quest's events is shared out, should the list ever hold more.
	$first = array_shift($own);
	foreach ($own as $index) {
		$events[$index]['rawchance'] = 0;
		$events[$index]['normchance'] = 0;
	}
	$pinned = 0;
	$free = 0;
	$isfree = array();
	foreach ($events as $index => $event) {
		if (!is_array($event) || $index === $first) continue;
		$raw = max(0, $event['rawchance'] ?? 0);
		$now = max(0, $event['normchance'] ?? 0);
		if ($raw > 0 && $raw === $now) {
			$pinned += $now;
		} else {
			$free += $now;
			$isfree[$index] = true;
		}
	}
	$events[$first]['rawchance'] = $percent;
	$events[$first]['normchance'] = $percent;
	$budget = max(0, 100 - $pinned - $percent);
	foreach ($isfree as $index => $unused) {
		$now = max(0, $events[$index]['normchance'] ?? 0);
		$raw = max(0, $events[$index]['rawchance'] ?? 0);
		$events[$index]['normchance'] = $free > 0 ? min($raw, $cut($now * $budget / $free)) : 0;
	}
	return $events;
}

/** Starts the quest and clears the mark of having left the swordsman. False when the player may not start it. */
function roninoath_begin(): bool {
	if (!questhall_start("roninoath", "The Ronin's Oath")) return false;
	set_module_pref("found", 0, "roninoath");
	return true;
}

/** What the swordsman's journal says: the same in the forest event and on the Quest Hall's board. */
function roninoath_say_journal(): void {
	output("`7The wax breaks easily. The pages are stiff with damp, but the hand is neat and the words are plain.`n`n");
	output("`&\"I have served no lord for many years, so I write to whoever finds me. The master who trained me gave me his sword on his deathbed and made me swear that no thief would ever carry it, and that it would never rust in a stranger's hall. I brought it across the sea to keep that oath.`n`n");
	output("On my third night in this country, robbers fell on me by the road. Their leader, a broad man with a red scarf, cut me down and took the blade out of my hand. I crawled as far as these ferns.`n`n");
	output("I ask two things of you, though I have no right to. Bury me. And if you can, bring the sword back, so that it rests with me. I can pay you only in thanks.\"`7`n`n");
}

/** What follows when the player takes the quest: the same in the forest event and on the Quest Hall's board. */
function roninoath_say_started(): void {
	output("`^Your quest has begun. First he needs a grave: in the Quest Hall, use \"Give him a grave\".`n");
}

/** Hands the bandit leader to the forest as an ordinary stored forest fight. False, storing nothing, when the forest would not accept one now. */
function roninoath_startfight(): bool {
	global $session;
	require_once("lib/forest_combat.php");
	$session['user']['specialinc'] = "";
	try {
		// The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
		resurrection_forest_state(true);
	} catch (DomainException $e) {
		return false;
	}
	$level = max(1, (int)$session['user']['level']);
	$percent = max(50, min(300, (int)get_module_setting("strength", "roninoath")));
	// The forest's own creatures grow by about 10.5 health, 2 attack and 1.4 defense a level; the leader is that, times the setting.
	$health = max(1, (int)round($level * 10.5 * $percent / 100));
	$enemy = array(
		// No row in the creatures table: the highest id the forest accepts.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`4Hargan Redscarf`0"),
		"creatureweapon"=>translate_inline("a stolen sword"),
		"creaturelevel"=>$level,
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		"creatureattack"=>max(1, (int)round(($level * 2 - 1) * $percent / 100)),
		"creaturedefense"=>max(1, (int)round($level * 1.4 * $percent / 100)),
		"createdby"=>RONINOATH_FIGHT_MARK,
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`2Hargan Redscarf kicks you aside, laughs, and strolls off with his stolen sword over his shoulder. The ferns close over you."),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$encounter = bin2hex(random_bytes(16));
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($enemy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			"denyflawless"=>translate_inline("This was a matter of honour, not a hunt, so a clean win earns no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "roninoath");
	return true;
}

/** Whether the battle that just ended is the fight this module handed to the forest. */
function roninoath_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "roninoath");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' && is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Takes one forest fight from the player. False, changing nothing, when there is none to spare. */
function roninoath_spend_turn(): bool {
	global $session;
	if ((int)$session['user']['turns'] < 1) return false;
	$session['user']['turns'] = (int)$session['user']['turns'] - 1;
	return true;
}

/** Step 1: the grave. */
function roninoath_grave(): bool {
	global $session;
	if ((int)$session['user']['turns'] < 1) {
		output("`7You walk out to the road and look at the dead man, and your arms are too tired to lift a spade. Come back when you have a forest fight to spare.`n");
		return true;
	}
	if (questhall_advance("roninoath", 2, translate_inline("Buried the swordsman")) !== 2) return false;
	roninoath_spend_turn();
	output("`7You carry him out of the ferns to a dry rise under a pine, away from the road, and dig until your hands blister. You lay him in the ground with his armour on, close his journal in his hands, and heap the earth over him. A fresh mound is a poor gravestone, so you set a flat rock at its head.`n`n");
	output("`^You spend a forest fight. Now find the man with the red scarf: in the Quest Hall, use \"Search for the bandit leader\".`n");
	return true;
}

/** Step 2: one search. It may find the trail and, with it, the fight. */
function roninoath_search(): bool {
	global $session;
	if ((int)$session['user']['turns'] < 1) {
		output("`7You are too worn out to go looking for anyone today. Come back when you have a forest fight to spare.`n");
		return true;
	}
	$chance = max(0, min(100, (int)get_module_setting("trailchance", "roninoath")));
	if (e_rand(1, 100) > $chance) {
		roninoath_spend_turn();
		$lines = array(
			"`7You spend hours following a deer track that ends at a stream. Whoever walked here before you, it was not a robber.`n",
			"`7You find a fire pit, but the ashes are cold and old, and the boot prints around it belong to a woodcutter.`n",
			"`7A peddler on the road swears he has seen no one with a red scarf, and wants to sell you a hat.`n",
			"`7You climb a ridge for a look over the forest. There is smoke far away, but it turns out to be a charcoal burner.`n",
			"`7The trail you were so sure of splits, and splits again, and ends in a bramble thicket.`n",
		);
		output($lines[e_rand(0, count($lines) - 1)]);
		output("`^You spend a forest fight and find nothing.`n");
		return true;
	}
	if (!roninoath_startfight()) {
		// The forest would not take a new fight now (for example, one is already waiting): nothing is spent.
		output("`7You have the feeling that you have something unfinished in the forest. Deal with that first.`n");
		return true;
	}
	roninoath_spend_turn();
	output("`7In the mud of a ditch you find the print of a boot with a cut in its heel, and then another. The trail leads you to a hollow where a broad man in a red scarf sits on a log, turning a curved sword over in his hands. It is a fine sword, and it is plainly not his. He looks up, grins, and stands.`n`n");
	output("`^You spend a forest fight. There is no talking your way out of this.`n");
	addnav("Fight Hargan Redscarf", "forest.php?op=fight");
	return true;
}

/** Step 3: the ending, "lay" (the blade on the grave) or "keep" (sell it). */
function roninoath_finish(string $ending): bool {
	global $session;
	$event = $ending === "lay" ? translate_inline("Laid the blade to rest") : translate_inline("Kept the blade");
	if (questhall_advance("roninoath", 4, $event) !== 4) return false;
	roninoath_ending($ending);
	if ($ending === "lay") {
		output("`7You carry the sword back to the pine and the fresh mound, and lay it across the grave with the hilt toward the road. The wind drops. For a moment the whole forest seems to hold still, as though somebody were bowing.`n`n");
		output("`^You feel his oath settle on you, and you have completed the quest!`n");
		$rounds = max(1, (int)get_module_setting("buffrounds", "roninoath"));
		$bonus = max(1, min(50, (int)get_module_setting("buffattack", "roninoath")));
		apply_buff("roninoath", array(
			"name"=>translate_inline("`&Ronin's Resolve"),
			"rounds"=>$rounds,
			"wearoff"=>translate_inline("`&The calm of the swordsman's grave leaves you."),
			"atkmod"=>1 + $bonus / 100,
			"roundmsg"=>translate_inline("`&You fight with a steady hand."),
			"schema"=>"module-roninoath",
		));
		output("`^Ronin's Resolve: your attack is %s%% higher for %s rounds, until the day ends.`n`n", $bonus, $rounds);
	} else {
		output("`7A sword like this does not stay secret for long. A dealer in the village looks it over for a long time, runs a thumb along the edge, and names a price without haggling. You take it, and try not to think about the ferns and the pine.`n`n");
		output("`^The sword is sold, and you have completed the quest.`n`n");
	}
	questhall_complete("roninoath");
	return true;
}

function roninoath_runevent($type, $link = "forest.php?"){
	global $session;
	roninoath_scene_shown(true);
	$session['user']['specialinc'] = "module:roninoath";
	if ($type !== "forest") {
		$session['user']['specialinc'] = "";
		return;
	}
	$op = (string)httpget('op');
	if ($op === "") {
		if (!questhall_can_start("roninoath")) {
			// The quest is not on offer to this player now (the page was reached by a link that is out of date).
			$session['user']['specialinc'] = "";
			output("`7You find nothing but fallen leaves and the sound of the wind in the branches.`n");
			addnav("Return to the forest", "forest.php");
			return;
		}
		output("`7Not far from the road, where the grass has been flattened, a man lies on his back among the ferns. His armour is nothing you have seen before: small plates of dark lacquer laced together with red cord, and a helm like a crescent moon. He has been dead a day, perhaps two. At his belt hangs an empty scabbard.`n`n");
		if ((int)get_module_pref("pouch", "roninoath") !== 1) {
			set_module_pref("pouch", 1, "roninoath");
			$gold = max(0, (int)get_module_setting("pouchgold", "roninoath")) * max(1, (int)$session['user']['level']);
			if ($gold > 0) {
				$session['user']['gold'] += $gold;
				output("`7A small pouch hangs beside the scabbard. Whoever killed him did not bother with it. You take it and find `^%s gold`7 inside.`n`n", $gold);
			}
		}
		output("`7Inside his coat is a journal, sealed with wax and tied with a red cord.`n");
		addnav("Read the journal", $link . "op=read");
		addnav("Leave him be", $link . "op=leave");
		return;
	}
	$session['user']['specialinc'] = "";
	if ($op === "read" && questhall_can_start("roninoath") && roninoath_begin()) {
		roninoath_say_journal();
		roninoath_say_started();
	} elseif ($op === "leave") {
		set_module_pref("found", 1, "roninoath");
		output("`7You put the journal back inside his coat and tell yourself it is none of your business. Still, you will remember the place, and if you change your mind, the Quest Hall is where such a promise would be taken up.`n");
	} else {
		output("`7Nothing comes of it.`n");
	}
	addnav("Return to the forest", "forest.php");
}

/**
 * The quest has no page of its own: it is taken and played in the Quest Hall and in the forest. A link to this page
 * changes nothing.
 */
function roninoath_run(){
	require_once("lib/villagenav.php");
	page_header("The Ronin's Oath");
	output("`7Nothing happens.`n");
	addnav("The Quest Hall", "runmodule.php?module=questhall");
	villagenav();
	page_footer();
}
