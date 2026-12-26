<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Quest - The Lost Bean
Author: Eric Baugh
Version: 1.0.2
About: A short beginner quest on the Quest Hall: a bean farmer has lost the last bean of his seed.
Translation Ready
*/
require_once("modules/lib/questhall.php");

/** The id of the quest's entry on the Quest Hall's board. */
const LOSTBEAN_OFFER = 'farmer';

function lostbean_getmoduleinfo(){
	$info = array(
		"name"=>"Quest - The Lost Bean",
		"version"=>"1.0.2",
		"author"=>"Eric Baugh",
		"category"=>"Quest",
		"description"=>"A short beginner quest on the Quest Hall: a bean farmer has lost the last bean of his seed. Find out who took it, search the forest for it and bring it back.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/lostbean/lostbean.zip",
		"requires"=>array("questhall"=>"1.2.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall"),
		"settings"=>array(
			"The Lost Bean - Places and chances,title",
			"village"=>"Village where the farmer and the peddler are (empty for any village),text|",
			"startchance"=>"Percent of the village's events that become the farmer while the quest can be offered (0 for never),int,0,100|25",
			"findchance"=>"Percent of the forest's events that become the squirrel's hoard while a player looks for the bean (0 for never),int,0,100|50",
			"bitechance"=>"Percent chance that the squirrel bites when the bean is taken,int,0,100|20",
			"The Lost Bean - Requirements,title",
			"req_min_lev"=>"Minimum level,int,0,15|1",
			"req_max_lev"=>"Maximum level (0 for none),int,0,15|3",
			"req_min_dk"=>"Minimum dragon kills,int,0,1000|0",
			"req_max_dk"=>"Maximum dragon kills (0 for none),int,0,1000|0",
			"req_quest"=>"Quest that must be finished first (module name),text|",
			"req_superuser"=>"Superusers may skip the level and dragon kill limits and the quest limit (to test it),bool|1",
			"repeatable"=>"Can be done again after it is completed (off: never offered again once completed),bool|0",
			"repeat_days"=>"Days after completing before it is offered again (only when repeatable; 0 is no wait),int,0,3650|7",
			"The Lost Bean - Rewards,title",
			"reward_exp"=>"Experience,int,0,1000000|100",
			"reward_explevel"=>"More experience per level,int,0,100000|25",
			"reward_gold"=>"Gold,int,0,1000000|100",
			"reward_goldlevel"=>"More gold per level,int,0,100000|50",
			"reward_gems"=>"Gems,int,0,1000|1",
			"reward_quest"=>"Quest points,int,0,1000|3",
		),
		"prefs"=>array(
			"The Lost Bean,title",
			"queststep"=>"Step of the quest (kept by the Quest Hall),viewonly|0",
		),
	);
	return $info;
}

function lostbean_install(){
	// The quest is taken and played in the Quest Hall (the board and the step buttons); it adds no link to the village.
	// A hook of that kind left by an earlier version is dropped.
	module_drophook("village");
	module_addhook("questhall-offers");
	module_addhook("questhall-accept");
	module_addhook("questhall-actions");
	module_addhook("questhall-act");
	module_addhook("questhall-steptext");
	module_addhook("scene");
	// Resurrection takes only a plain number as an event chance, so both events are registered with 100. The
	// collect-events hook then gives them the share lostbean_chance() works out on every draw.
	module_addhook("collect-events");
	module_addeventhook("village", "return 100;");
	module_addeventhook("forest", "return 100;");
	return true;
}

function lostbean_uninstall(){
	return true;
}

/** True when the player is in the village of the quest (any village when the village setting is empty). */
function lostbean_in_village(): bool {
	global $session;
	$village = trim((string)get_module_setting("village", "lostbean"));
	return $village === "" || $village === (string)$session['user']['location'];
}

/** True while the player is on this quest and at the given step. */
function lostbean_at_step(int $step): bool {
	return questhall_on_quest("lostbean") && questhall_step("lostbean") === $step;
}

/**
 * The share (0 to 100 percent) of the page's events that goes to the quest's event of this type for this player right now.
 * It is 0 unless the quest's conditions hold: the village event needs a player who may start the quest, in the quest's
 * village, and the forest event needs a player at step 2.
 */
function lostbean_chance($type): int {
	if ($type === "village") {
		if (!questhall_can_start("lostbean") || !lostbean_in_village()) return 0;
		return max(0, min(100, (int)get_module_setting("startchance", "lostbean")));
	}
	if ($type === "forest") {
		if (!lostbean_at_step(2)) return 0;
		return max(0, min(100, (int)get_module_setting("findchance", "lostbean")));
	}
	return 0;
}

/** The kind of event the running page draws, from its script, or "". */
function lostbean_event_type(): string {
	$script = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
	if ($script === "village.php") return "village";
	if ($script === "forest.php") return "forest";
	return "";
}

/** Set while one of the quest's events is shown, so the scene hook can name the banner. */
function lostbean_event_shown(?bool $set = null): bool {
	static $shown = false;
	if ($set !== null) $shown = $set;
	return $shown;
}

function lostbean_dohook($hookname, $args){
	switch ($hookname) {
	case "questhall-offers":
		// On the board while the player may start the quest and is in the quest's village.
		if (questhall_can_start("lostbean") && lostbean_in_village()) {
			$args['offers'][] = array('module'=>"lostbean", 'id'=>LOSTBEAN_OFFER, 'title'=>translate_inline("The Lost Bean"),
				'text'=>translate_inline("A bean farmer has lost the last bean of his seed."));
		}
		break;
	case "questhall-accept":
		if (($args['module'] ?? "") === "lostbean" && ($args['id'] ?? "") === LOSTBEAN_OFFER
			&& questhall_can_start("lostbean") && lostbean_in_village() && questhall_start("lostbean", "The Lost Bean")) {
			output("`7A farmer in a patched coat is waiting by the lectern, wringing his cap in both hands.`n`n");
			lostbean_say_request();
			lostbean_say_started();
			lostbean_event_shown(true);
			$args['accepted'] = true;
		}
		break;
	case "questhall-actions":
		if (($args['quest'] ?? "") === "lostbean" && lostbean_in_village()) {
			if (lostbean_at_step(1)) $args['actions'][] = array('module'=>"lostbean", 'id'=>"peddler", 'label'=>translate_inline("Look for the peddler"));
			if (lostbean_at_step(3)) $args['actions'][] = array('module'=>"lostbean", 'id'=>"return", 'label'=>translate_inline("Return the bean to the farmer"));
		}
		break;
	case "questhall-act":
		// The step is checked again: a page that is loaded twice, or a button of an old page, does nothing the second time.
		if (($args['module'] ?? "") !== "lostbean" || !lostbean_in_village()) break;
		if (($args['id'] ?? "") === "peddler" && lostbean_at_step(1)
			&& questhall_advance("lostbean", 2, translate_inline("Learned that a squirrel took the bean")) === 2) {
			output("`7The peddler is wiping down his cart when you ask about the bean, and he holds up both hands. \"`&Me? I never took anything! But I will tell you what I saw: a squirrel was raiding the sacks by my cart, and it ran off toward the forest with something speckled in its mouth.`7\"`n`n");
			output("`^Perhaps you will find the bean in the forest, in the squirrel's hoard.`n");
			lostbean_event_shown(true);
			$args['done'] = true;
		} elseif (($args['id'] ?? "") === "return" && lostbean_at_step(3) && questhall_complete("lostbean")) {
			output("`7The farmer turns the speckled bean over and over in his palm, and his face lights up. \"`&My seed! You found it! It will be planted with the first warm rain, and there will be a field of them one day.`7\"`n`n");
			output("`^The farmer thanks you warmly, and you have completed the quest!`n");
			lostbean_event_shown(true);
			$args['done'] = true;
		}
		break;
	case "questhall-steptext":
		if (($args['quest'] ?? "") === "lostbean") {
			$step = (int)($args['step'] ?? 0);
			if ($step === 1) $args['text'] = translate_inline("Ask the peddler about the lost bean: in the Quest Hall, use \"Look for the peddler\".");
			elseif ($step === 2) $args['text'] = translate_inline("Search the forest for the squirrel's hoard.");
			elseif ($step === 3) $args['text'] = translate_inline("Bring the bean back to the farmer: in the Quest Hall, use \"Return the bean to the farmer\".");
		}
		break;
	case "scene":
		$own = ($args['script'] ?? "") === "runmodule.php" && ($_GET['module'] ?? "") === "lostbean";
		// Its own pages, its events, and its scenes on the Quest Hall page (accept and step actions).
		if ($own || lostbean_event_shown()) {
			$args['file'] = 'assets/lostbean/scene.webp';
			$args['alt'] = translate_inline("The Lost Bean");
		}
		break;
	case "collect-events":
		$type = lostbean_event_type();
		if ($type !== "") $args = lostbean_share_events($args, lostbean_chance($type));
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
function lostbean_share_events(array $events, int $percent): array {
	$percent = max(0, min(100, $percent));
	$own = array();
	foreach ($events as $index => $event) {
		if (is_array($event) && ($event['modulename'] ?? "") === "lostbean") $own[] = $index;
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

/** The page after a village page of the quest: back to the village. */
function lostbean_to_village(): void {
	require_once("lib/villagenav.php");
	villagenav();
}

/** The page after the forest event: back to the forest. */
function lostbean_to_forest(): void {
	addnav("Return to the forest", "forest.php");
}

function lostbean_runevent($type, $link = "village.php?"){
	global $session;
	lostbean_event_shown(true);
	$session['user']['specialinc'] = "module:lostbean";
	$op = (string)httpget('op');
	if ($type === "village") {
		lostbean_village_event($link, $op);
	} elseif ($type === "forest") {
		lostbean_forest_event($link, $op);
	} else {
		$session['user']['specialinc'] = "";
	}
}

/** What the farmer says when he asks for help: the same in the village event and on the Quest Hall's board. */
function lostbean_say_request(): void {
	output("\"`&Pardon me, friend! I grow beans, and I have lost the last of my seed: a big speckled one that I meant to plant for next year's crop. Would you help me look for it? A peddler's cart passed my stall this morning, and he might have seen something.`7\"`n");
}

/** What the farmer says when the player takes the quest: the same in the village event and on the Quest Hall's board. */
function lostbean_say_started(): void {
	output("`7\"`&Bless you!`7\" says the farmer. \"`&Ask the peddler for me. You will find him through the Quest Hall. I will wait at my stall.`7\"`n`n");
	output("`^Your quest has begun: you must find the lost bean.`n");
}

function lostbean_village_event($link, $op){
	global $session;
	if ($op === "") {
		if (!questhall_can_start("lostbean") || !lostbean_in_village()) {
			// The quest is not on offer to this player now (the page was reached by a link that is out of date).
			$session['user']['specialinc'] = "";
			output("`7A farmer hurries past with a sack on his back, and is gone before you can say a word.`n");
			lostbean_to_village();
			return;
		}
		output("`7A farmer in a patched coat steps into your path, wringing his cap in both hands.`n`n");
		lostbean_say_request();
		addnav("Offer to help", $link . "op=offer");
		addnav("Walk on", $link . "op=walkon");
		return;
	}
	$session['user']['specialinc'] = "";
	if ($op === "offer" && questhall_can_start("lostbean") && lostbean_in_village() && questhall_start("lostbean", "The Lost Bean")) {
		lostbean_say_started();
	} elseif ($op === "walkon") {
		output("`7You murmur an excuse and walk on. The farmer's sigh follows you down the street.`n");
	} else {
		output("`7Nothing comes of it.`n");
	}
	lostbean_to_village();
}

function lostbean_forest_event($link, $op){
	global $session;
	if ($op === "") {
		if (!lostbean_at_step(2)) {
			$session['user']['specialinc'] = "";
			output("`7You find nothing but fallen leaves and the sound of the wind in the branches.`n");
			lostbean_to_forest();
			return;
		}
		output("`7Between two roots you notice a hollow log, and in it a squirrel's hoard: acorns, nuts, and, among them, one big speckled bean.`n");
		addnav("Take the bean", $link . "op=take");
		addnav("Leave it", $link . "op=leave");
		return;
	}
	$session['user']['specialinc'] = "";
	if ($op === "take" && lostbean_at_step(2) && questhall_advance("lostbean", 3, translate_inline("Found the bean")) === 3) {
		output("`7You reach into the log and close your hand around the speckled bean.`n");
		$chance = max(0, min(100, (int)get_module_setting("bitechance", "lostbean")));
		if ($chance > 0 && e_rand(1, 100) <= $chance) {
			// The squirrel was only defending its store: it never takes the last hit point.
			$max = max(1, (int)floor((int)$session['user']['maxhitpoints'] * 5 / 100));
			$loss = min(e_rand(1, $max), max(0, (int)$session['user']['hitpoints'] - 1));
			$session['user']['hitpoints'] -= $loss;
			if ($loss > 0) {
				output("`7A squirrel darts out of the leaves and bites your hand! `4You lose %s hit points.`7 It scolds you from a branch, but you have the bean.`n", $loss);
			} else {
				output("`7A squirrel darts out of the leaves and snaps at your hand, but you are too quick, and you have the bean.`n");
			}
		} else {
			output("`7Somewhere above you a squirrel chatters in protest, but you are away before it can do anything.`n");
		}
		output("`^Now take the bean back to the farmer: in the village, open the Quest Hall.`n");
	} elseif ($op === "leave") {
		output("`7You leave the hoard as it is. It may be there when you come back.`n");
	} else {
		output("`7Nothing comes of it.`n");
	}
	lostbean_to_forest();
}

/**
 * The quest has no page of its own any more: it is taken and played in the Quest Hall. An old link to this page changes
 * nothing.
 */
function lostbean_run(){
	page_header("The Lost Bean");
	output("`7Nothing happens.`n");
	addnav("The Quest Hall", "runmodule.php?module=questhall");
	lostbean_to_village();
	page_footer();
}
