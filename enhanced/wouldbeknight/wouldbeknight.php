<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Quest - The Would-Be Knight
Author: Eric Baugh
Version: 1.0.0
About: A Quest Hall quest: a gangly young man in mismatched armour calls himself Sir Pellam of the Low Road, ambushes the player in the forest, and can be tracked down and set straight.
Translation Ready
*/
require_once("modules/lib/questhall.php");

/** The id of the quest's entry on the Quest Hall's board. */
const WOULDBEKNIGHT_OFFER = 'knight';

/**
 * The mark Pell carries in the stored fight (its createdby), together with the creatureid 2147483647, so the portrait hook
 * can recognise him on every card, the last one of a win or a loss included, when the fight and the module's own marks are gone.
 */
const WOULDBEKNIGHT_FIGHT_MARK = 'wouldbeknight';

function wouldbeknight_getmoduleinfo(){
	$info = array(
		"name"=>"Quest - The Would-Be Knight",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Quest",
		"description"=>"A Quest Hall quest: a young man in mismatched armour charges out of the forest as Sir Pellam of the Low Road and is knocked down. Track him to his camp, beat him in a duel, and then teach him properly or take his savings.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/wouldbeknight/wouldbeknight.zip",
		"requires"=>array("questhall"=>"1.2.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall"),
		"settings"=>array(
			"The Would-Be Knight - Places and chances,title",
			"startchance"=>"Percent of the forest's events that become the young knight while the quest can be offered (0 for never),int,0,100|25",
			"meetexp"=>"Percent of the player's experience gained for knocking him down (at least 1 point; 0 for none),int,0,50|2",
			"trailchance"=>"Percent chance that one search finds his camp,int,0,100|35",
			"ambushchance"=>"Percent chance that a search that finds nothing ends with him dropping out of a tree,int,0,100|25",
			"ambushhurt"=>"Percent of the player's maximum hit points that the ambush costs (never the last hit point),int,1,90|15",
			"strength"=>"Strength of the young knight in percent of an ordinary forest creature of the player's level,int,50,300|100",
			"The Would-Be Knight - Pell's Salute,title",
			"buffrounds"=>"Rounds of fighting the buff lasts (it ends with the day),int,1,1000|60",
			"buffdefense"=>"Defense bonus of the buff in percent,int,1,50|10",
			"The Would-Be Knight - Requirements,title",
			"req_min_lev"=>"Minimum level,int,0,15|2",
			"req_max_lev"=>"Maximum level (0 for none),int,0,15|0",
			"req_min_dk"=>"Minimum dragon kills,int,0,1000|0",
			"req_max_dk"=>"Maximum dragon kills (0 for none),int,0,1000|0",
			"req_quest"=>"Quest that must be finished first (module name),text|",
			"req_superuser"=>"Superusers may skip the level and dragon kill limits and the quest limit (to test it),bool|1",
			"repeatable"=>"Can be done again after it is completed (off: never offered again once completed),bool|0",
			"repeat_days"=>"Days after completing before it is offered again (only when repeatable; 0 is no wait),int,0,3650|7",
			"The Would-Be Knight - Rewards for teaching him properly,title",
			"reward_exp"=>"Experience,int,0,1000000|100",
			"reward_explevel"=>"More experience per level,int,0,100000|25",
			"reward_quest"=>"Quest points,int,0,1000|3",
			"The Would-Be Knight - Rewards for taking his purse,title",
			"purse_gold"=>"Gold from his purse,int,0,1000000|100",
			"purse_goldlevel"=>"More gold per level,int,0,100000|40",
			"purse_quest"=>"Quest points,int,0,1000|1",
		),
		"prefs"=>array(
			"The Would-Be Knight,title",
			"queststep"=>"Step of the quest (kept by the Quest Hall),viewonly|0",
			"found"=>"Has let the young knight go or dropped the quest (the Quest Hall board then offers it),viewonly|0",
			"met"=>"Has knocked the young knight down and had the experience for it,viewonly|0",
			"encounter"=>"Duel with the young knight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function wouldbeknight_install(){
	module_addhook("questhall-offers");
	module_addhook("questhall-accept");
	module_addhook("questhall-actions");
	module_addhook("questhall-act");
	module_addhook("questhall-steptext");
	module_addhook("questhall-abandon");
	module_addhook("questhall-reward");
	module_addhook("scene");
	// Resurrection takes only a plain number as an event chance, so the event is registered with 100. The collect-events
	// hook then gives it the share wouldbeknight_chance() works out on every draw.
	module_addhook("collect-events");
	module_addeventhook("forest", "return 100;");
	// The duel runs on the forest's own combat route; these hooks add the quest's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("newday");
	module_addhook("creatureportrait");
	return true;
}

function wouldbeknight_uninstall(){
	return true;
}

/** True while the player is on this quest and at the given step. */
function wouldbeknight_at_step(int $step): bool {
	return questhall_on_quest("wouldbeknight") && questhall_step("wouldbeknight") === $step;
}

/**
 * The share (0 to 100 percent) of the forest's events that goes to the young knight for this player right now: 0 unless
 * the player may start the quest and has not already let him go.
 */
function wouldbeknight_chance(): int {
	if ((int)get_module_pref("found", "wouldbeknight") === 1 || !questhall_can_start("wouldbeknight")) return 0;
	return max(0, min(100, (int)get_module_setting("startchance", "wouldbeknight")));
}

/** True when the picture of the module is in its folder (the module works without its pictures). */
function wouldbeknight_has_picture(string $name): bool {
	return is_file(__DIR__ . '/../assets/wouldbeknight/' . $name);
}

/** Set while one of the quest's pages is shown, so the scene hook can name the banner. */
function wouldbeknight_scene_shown(?bool $set = null): bool {
	static $shown = false;
	if ($set !== null) $shown = $set;
	return $shown;
}

/** The ending chosen at step 3 ("teach" or "purse"), for this request only: the questhall-reward hook reads it. */
function wouldbeknight_ending(?string $set = null): string {
	static $ending = "";
	if ($set !== null) $ending = $set;
	return $ending;
}

/** Remembers, for this request only, that the young knight was beaten (the gem roll follows the victory hook). */
function wouldbeknight_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function wouldbeknight_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
	case "questhall-offers":
		// On the board once the player has let the young knight go (or given the quest up).
		if ((int)get_module_pref("found", "wouldbeknight") === 1 && questhall_can_start("wouldbeknight")) {
			$args['offers'][] = array('module'=>"wouldbeknight", 'id'=>WOULDBEKNIGHT_OFFER, 'title'=>translate_inline("The Would-Be Knight"),
				'text'=>translate_inline("A lanky young man in mismatched armour is loose in the forest, calling himself a knight."));
		}
		break;
	case "questhall-accept":
		if (($args['module'] ?? "") === "wouldbeknight" && ($args['id'] ?? "") === WOULDBEKNIGHT_OFFER
			&& (int)get_module_pref("found", "wouldbeknight") === 1 && questhall_can_start("wouldbeknight") && wouldbeknight_begin()) {
			output("`7The painted shield crest is still in your pack, with \"Pell\" scratched into the back of it. You turn it over a few times, sigh, and decide that somebody ought to find that boy before something in the forest does.`n`n");
			wouldbeknight_say_started();
			wouldbeknight_scene_shown(true);
			$args['accepted'] = true;
		}
		break;
	case "questhall-actions":
		if (($args['quest'] ?? "") === "wouldbeknight") {
			if (wouldbeknight_at_step(1)) $args['actions'][] = array('module'=>"wouldbeknight", 'id'=>"track", 'label'=>translate_inline("Track Sir Pellam"));
			if (wouldbeknight_at_step(2)) $args['actions'][] = array('module'=>"wouldbeknight", 'id'=>"duel", 'label'=>translate_inline("Challenge him to a duel"));
			if (wouldbeknight_at_step(3)) {
				$args['actions'][] = array('module'=>"wouldbeknight", 'id'=>"teach", 'label'=>translate_inline("Teach him properly"));
				$args['actions'][] = array('module'=>"wouldbeknight", 'id'=>"purse", 'label'=>translate_inline("Take his purse"));
			}
		}
		break;
	case "questhall-act":
		// The step is checked again: a page that is loaded twice, or a button of an old page, does nothing the second time.
		if (($args['module'] ?? "") !== "wouldbeknight") break;
		$id = (string)($args['id'] ?? "");
		if ($id === "track" && wouldbeknight_at_step(1)) {
			if (wouldbeknight_track()) $args['done'] = true;
		} elseif ($id === "duel" && wouldbeknight_at_step(2)) {
			if (wouldbeknight_duel()) $args['done'] = true;
		} elseif (($id === "teach" || $id === "purse") && wouldbeknight_at_step(3)) {
			if (wouldbeknight_finish($id)) $args['done'] = true;
		}
		if (!empty($args['done'])) wouldbeknight_scene_shown(true);
		break;
	case "questhall-steptext":
		if (($args['quest'] ?? "") === "wouldbeknight") {
			$step = (int)($args['step'] ?? 0);
			if ($step === 1) $args['text'] = translate_inline("Find Sir Pellam's camp: in the Quest Hall, use \"Track Sir Pellam\". Every search costs one forest fight, and he may drop out of a tree on you.");
			elseif ($step === 2) $args['text'] = translate_inline("You have found his camp. In the Quest Hall, use \"Challenge him to a duel\".");
			elseif ($step === 3) $args['text'] = translate_inline("He has yielded. In the Quest Hall, decide whether to teach him properly or take his purse.");
		}
		break;
	case "questhall-abandon":
		// The hall drops the quest itself; this clears what the module keeps. The event comes only once, so the board keeps
		// offering the quest to a player who gives it up.
		if (($args['quest'] ?? "") === "wouldbeknight") {
			clear_module_pref("encounter", "wouldbeknight");
			set_module_pref("found", 1, "wouldbeknight");
		}
		break;
	case "questhall-reward":
		// The two endings pay differently: the settings named reward_* are for teaching him, purse_* for his savings.
		if (($args['quest'] ?? "") === "wouldbeknight" && wouldbeknight_ending() === "purse") {
			$level = (int)$session['user']['level'];
			$args['exp'] = 0;
			$args['gems'] = 0;
			$args['gold'] = max(0, (int)get_module_setting("purse_gold", "wouldbeknight")) + max(0, (int)get_module_setting("purse_goldlevel", "wouldbeknight")) * $level;
			$args['points'] = max(0, (int)get_module_setting("purse_quest", "wouldbeknight"));
		} elseif (($args['quest'] ?? "") === "wouldbeknight") {
			$args['gold'] = 0;
			$args['gems'] = 0;
		}
		break;
	case "scene":
		$own = ($args['script'] ?? "") === "runmodule.php" && ($_GET['module'] ?? "") === "wouldbeknight";
		// Its own pages, its event, and its scenes on the Quest Hall page (accept and step actions).
		if (($own || wouldbeknight_scene_shown()) && wouldbeknight_has_picture('scene.webp')) {
			$args['file'] = 'assets/wouldbeknight/scene.webp';
			$args['alt'] = translate_inline("The Would-Be Knight");
		}
		break;
	case "collect-events":
		if (basename((string)($_SERVER['SCRIPT_NAME'] ?? '')) === "forest.php") $args = wouldbeknight_share_events($args, wouldbeknight_chance());
		break;
	case "battle-victory":
		if (!wouldbeknight_isours($args)) break;
		clear_module_pref("encounter", "wouldbeknight");
		wouldbeknight_won(true);
		if (wouldbeknight_at_step(2) && questhall_advance("wouldbeknight", 3, translate_inline("Won the duel")) === 3) {
			output("`2The axe flies out of Pell's hands and sticks in a tree, where it quivers. He sits down hard, looks at it, and then at you. `&\"I yield,\"`2 he says. `&\"Honourably. I am yielding honourably, so you are not allowed to hit me again.\"`2 His helmet has slid down over one eye. He does not seem to be hurt, only very, very tired.`n`n");
			output("`^He has had enough. In the Quest Hall, decide what to do with him.`0`n`n");
		}
		break;
	case "battle-defeat":
		if (!wouldbeknight_isours($args)) break;
		// The forest deals with the death. The quest stays at step 2, so the player can challenge him again.
		clear_module_pref("encounter", "wouldbeknight");
		break;
	case "alter-gemchance":
		// The quest pays at its end, not with a gem from the forest's roll; 1 in 2147483647 is the nearest the roll allows.
		if (wouldbeknight_won()) {
			wouldbeknight_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// Every card for him, during the duel and on the final card of a win or a loss, answers from the creature alone.
		$creature = $args['creature'] ?? array();
		if (is_array($creature) && ($creature['createdby'] ?? '') === WOULDBEKNIGHT_FIGHT_MARK && (string)($creature['creatureid'] ?? '') === '2147483647') {
			$args['type'] = 'humanoid';
			// His own picture, for a game that lets a module name one and has the file. A game that does not will simply ignore the key.
			if (wouldbeknight_has_picture('pell.webp')) $args['src'] = 'assets/wouldbeknight/pell.webp';
		}
		break;
	case "newday":
		// Drop a mark left by a duel that ended another way (fled), unless that duel is still stored.
		$encounter = (string)get_module_pref("encounter", "wouldbeknight");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "wouldbeknight");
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
function wouldbeknight_share_events(array $events, int $percent): array {
	$percent = max(0, min(100, $percent));
	$own = array();
	foreach ($events as $index => $event) {
		if (is_array($event) && ($event['modulename'] ?? "") === "wouldbeknight") $own[] = $index;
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

/** Starts the quest and clears the mark of having let him go. False when the player may not start it. */
function wouldbeknight_begin(): bool {
	if (!questhall_start("wouldbeknight", "The Would-Be Knight")) return false;
	set_module_pref("found", 0, "wouldbeknight");
	return true;
}

/** What follows when the player takes the quest: the same in the forest event and on the Quest Hall's board. */
function wouldbeknight_say_started(): void {
	output("`^Your quest has begun. He is easy to hear and hard to find: in the Quest Hall, use \"Track Sir Pellam\".`n");
}

/** Hands the young knight to the forest as an ordinary stored forest fight. False, storing nothing, when the forest would not accept one now. */
function wouldbeknight_startfight(): bool {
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
	$percent = max(50, min(300, (int)get_module_setting("strength", "wouldbeknight")));
	// The forest's own creatures grow by about 10.5 health, 2 attack and 1.4 defense a level; he is that, times the setting.
	$health = max(1, (int)round($level * 10.5 * $percent / 100));
	$enemy = array(
		// No row in the creatures table: the highest id the forest accepts.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`QSir Pellam of the Low Road`0"),
		"creatureweapon"=>translate_inline("a woodcutter's axe"),
		"creaturelevel"=>$level,
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		"creatureattack"=>max(1, (int)round(($level * 2 - 1) * $percent / 100)),
		"creaturedefense"=>max(1, (int)round($level * 1.4 * $percent / 100)),
		"createdby"=>WOULDBEKNIGHT_FIGHT_MARK,
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`2Sir Pellam of the Low Road looks at his axe, and then at you lying in the ferns, and goes quite pale. `&\"I won?\"`2 he says. `&\"I don't think I was supposed to win. Are you all right? Please be all right.\"`2 He is still apologising when the forest goes dark."),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$encounter = bin2hex(random_bytes(16));
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($enemy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			"denyflawless"=>translate_inline("This was a matter of manners, not a hunt, so a clean win earns no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "wouldbeknight");
	return true;
}

/** Whether the battle that just ended is the duel this module handed to the forest. */
function wouldbeknight_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "wouldbeknight");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' && is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Takes one forest fight from the player. */
function wouldbeknight_spend_turn(): void {
	global $session;
	$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
}

/** Step 1: one search for his camp. It may find it, find nothing, or end with him dropping out of a tree. */
function wouldbeknight_track(): bool {
	global $session;
	if ((int)$session['user']['turns'] < 1) {
		output("`7You are too worn out to go crashing through the undergrowth after anyone today. Come back when you have a forest fight to spare.`n");
		return true;
	}
	$chance = max(0, min(100, (int)get_module_setting("trailchance", "wouldbeknight")));
	if (e_rand(1, 100) <= $chance) {
		if (questhall_advance("wouldbeknight", 2, translate_inline("Found his camp")) !== 2) return false;
		wouldbeknight_spend_turn();
		output("`7You follow a trail of snapped twigs, dropped buckles and, for the last quarter of a mile, a very bad song about glory. It ends at a clearing with a lean-to of branches, a patched blanket and a straw dummy in a bucket helmet. Someone has chalked `&KNIGT`7 across its chest, then rubbed it out and tried again underneath. A kettle hangs over a fire that has been banked with great care. He is not at home, but he is plainly coming back.`n`n");
		output("`^You spend a forest fight, and you have found his camp. When you are ready, use \"Challenge him to a duel\" in the Quest Hall.`n");
		return true;
	}
	wouldbeknight_spend_turn();
	$ambush = max(0, min(100, (int)get_module_setting("ambushchance", "wouldbeknight")));
	if ($ambush > 0 && e_rand(1, 100) <= $ambush) {
		$max = max(1, (int)floor((int)$session['user']['maxhitpoints'] * max(1, min(90, (int)get_module_setting("ambushhurt", "wouldbeknight"))) / 100));
		$loss = min($max, max(0, (int)$session['user']['hitpoints'] - 1));
		$session['user']['hitpoints'] -= $loss;
		output("`7You decide that the trail has gone cold, and that is when something large drops out of the tree above you. It is Pell. He lands across your shoulders, whacks you with the flat of the axe, and rolls off into a gorse bush, crying `&\"Ha!\"`7 and then, a moment later, `&\"Ow.\"`7 By the time you have wiped the leaves out of your eyes he has gone, and you can hear him in the distance saying that it was meant to go differently. ");
		if ($loss > 0) output("`4You lose %s hit points.`7`n", $loss);
		else output("It did you no harm at all.`n");
	} else {
		$lines = array(
			"`7You spend hours following a deer track that ends at a stream. Whoever walked here before you, it was not a would-be knight.`n",
			"`7You find a fire pit, but the ashes are cold and old, and the boot prints around it belong to a charcoal burner.`n",
			"`7A peddler on the road swears that no young man in odd armour has gone by, and asks if you would like to buy a hat. It is the third hat he has offered you today.`n",
			"`7You climb a ridge for a look over the trees. There is a flash of metal far off, but it is a milkmaid's pail.`n",
			"`7The trail splits, and splits again, and ends in a bramble thicket with a single dented boot in it. You hold the boot for a while and put it back.`n",
		);
		output($lines[e_rand(0, count($lines) - 1)]);
	}
	output("`^You spend a forest fight and do not find his camp.`n");
	return true;
}

/** Step 2: the duel. Hands him to the forest's fight page. */
function wouldbeknight_duel(): bool {
	if (!wouldbeknight_startfight()) {
		// The forest would not take a new fight now (for example, one is already waiting): nothing is changed.
		output("`7You have the feeling that you have something unfinished in the forest. Deal with that first.`n");
		return true;
	}
	output("`7You wait at the edge of his camp until he comes back, whistling, with a rabbit in one hand and the axe over his shoulder. When you say his name, his real one, he stops as if he had walked into a door. For a moment he looks about eleven years old. Then he puts the rabbit down very carefully, pulls his helmet straight, and lifts the axe.`n`n");
	output("`&\"Sir Pellam of the Low Road,\"`7 he says, with only a little shake in his voice, `&\"does not run from a duel.\"`7 He does look at the trees behind him once, though.`n");
	addnav("Fight Sir Pellam", "forest.php?op=fight");
	return true;
}

/** Step 3: the ending, "teach" (show him properly) or "purse" (take his savings). */
function wouldbeknight_finish(string $ending): bool {
	global $session;
	$event = $ending === "teach" ? translate_inline("Taught him properly") : translate_inline("Took his purse");
	if (questhall_advance("wouldbeknight", 4, $event) !== 4) return false;
	wouldbeknight_ending($ending);
	if ($ending === "teach") {
		output("`7You spend the evening at his camp. First you show him how to hold the shield so that it protects something besides his elbow, and then how to plant his feet so that the axe stops dragging him round. He is a very bad student for about an hour and a rather good one after that. By the time the fire is down to embers he can take a blow without sitting down, and he is grinning like a lantern.`n`n");
		output("`&\"Thank you,\"`7 he says at last, and then, more quietly, `&\"Nobody ever bothered.\"`7 He salutes you with the wrong hand. You do not correct him.`n`n");
		output("`^You have completed the quest!`n");
		$rounds = max(1, (int)get_module_setting("buffrounds", "wouldbeknight"));
		$bonus = max(1, min(50, (int)get_module_setting("buffdefense", "wouldbeknight")));
		apply_buff("wouldbeknight", array(
			"name"=>translate_inline("`&Pell's Salute"),
			"rounds"=>$rounds,
			"wearoff"=>translate_inline("`&The memory of Pell's salute fades."),
			"defmod"=>1 + $bonus / 100,
			"roundmsg"=>translate_inline("`&You hold your shield the way you showed him."),
			"schema"=>"module-wouldbeknight",
		));
		output("`^Pell's Salute: your defense is %s%% higher for %s rounds, until the day ends.`n`n", $bonus, $rounds);
	} else {
		output("`7Pell digs around under his breastplate and brings out a leather purse, which he holds out in both hands without looking at you. `&\"It is everything,\"`7 he says. `&\"It took two winters. I can earn more. Knights do, I think.\"`7 You weigh the purse in your palm, and it is a good deal lighter than he thinks it is. You take it anyway. He nods a bit too hard and finds something interesting to look at in the fire.`n`n");
		output("`&\"Sir Pellam of the Low Road does not cry,\"`7 he tells the flames, and so you give him a moment to himself and go.`n`n");
		output("`^You have completed the quest.`n`n");
	}
	questhall_complete("wouldbeknight");
	// The event comes only once, so a repeatable quest is offered again from the board.
	set_module_pref("found", 1, "wouldbeknight");
	return true;
}

function wouldbeknight_runevent($type, $link = "forest.php?"){
	global $session;
	wouldbeknight_scene_shown(true);
	$session['user']['specialinc'] = "module:wouldbeknight";
	if ($type !== "forest") {
		$session['user']['specialinc'] = "";
		return;
	}
	$op = (string)httpget('op');
	if ($op === "") {
		if (!questhall_can_start("wouldbeknight") || (int)get_module_pref("found", "wouldbeknight") === 1) {
			// The quest is not on offer to this player now (the page was reached by a link that is out of date).
			$session['user']['specialinc'] = "";
			output("`7You find nothing but fallen leaves and the sound of the wind in the branches.`n");
			addnav("Return to the forest", "forest.php");
			return;
		}
		output("`7A bush shakes, and a very tall, very thin young man bursts out of it in a coat of armour that has plainly been put together from at least three different suits. One gauntlet is leather. His helmet has a dent shaped like a frying pan. He is swinging a woodcutter's axe in both hands.`n`n");
		output("`&\"Halt, traveller! I am Sir Pellam of the Low Road, and this road is mine by right of, er, being mine! Stand and deli-\"`7 The axe is a good deal heavier than he thought, and it takes him halfway round before you step in, catch the handle and give him a polite shove. He sits down in the ferns. The helmet rolls away. Under it is a freckled boy of perhaps seventeen, and he looks at you with enormous, offended dignity.`n`n");
		if ((int)get_module_pref("met", "wouldbeknight") !== 1) {
			set_module_pref("met", 1, "wouldbeknight");
			$percent = max(0, min(50, (int)get_module_setting("meetexp", "wouldbeknight")));
			$exp = $percent > 0 ? max(1, (int)round((int)$session['user']['experience'] * $percent / 100)) : 0;
			if ($exp > 0) {
				$session['user']['experience'] += $exp;
				output("`7You feel a little wiser for the scuffle: `^you gain %s experience`7.`n`n", $exp);
			}
		}
		output("`&\"This is not over!\"`7 he shouts, already running with the helmet under one arm. `&\"I shall return! With a better axe!\"`7 He crashes off through the brush, still talking. Something has fallen out of his pack: a wooden shield crest, painted red by a patient hand, with a lion on it that looks rather like a dog. On the back, scratched in careful capitals, is the word `&PELL`7.`n");
		addnav("Chase after him", $link . "op=chase");
		addnav("Let him go", $link . "op=leave");
		return;
	}
	$session['user']['specialinc'] = "";
	if ($op === "chase" && questhall_can_start("wouldbeknight") && wouldbeknight_begin()) {
		output("`7You tuck the crest under your arm and go after him. He is easy to follow by sound, as nobody has ever crossed a forest so loudly, but the trees close up behind him and the noise runs off in three directions at once. You stop to listen, and you hear it all fade out.`n`n");
		wouldbeknight_say_started();
	} elseif ($op === "leave") {
		set_module_pref("found", 1, "wouldbeknight");
		output("`7You let him go. A boy with an axe and a dented helmet is not much of a threat, and he is quite right that it is not over. You keep the crest, though, and you find that you keep thinking about it. If you change your mind, the Quest Hall will hear of a lanky young man who calls himself a knight.`n");
	} else {
		output("`7Nothing comes of it.`n");
	}
	addnav("Return to the forest", "forest.php");
}

/**
 * The quest has no page of its own: it is taken in the forest or on the Quest Hall's board and played in the Quest Hall. A
 * link to this page changes nothing.
 */
function wouldbeknight_run(){
	require_once("lib/villagenav.php");
	page_header("The Would-Be Knight");
	output("`7Nothing happens.`n");
	addnav("The Quest Hall", "runmodule.php?module=questhall");
	villagenav();
	page_footer();
}
