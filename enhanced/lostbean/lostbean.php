<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Quest - The Lost Bean
Author: Eric Baugh
Version: 1.0.0
About: A short beginner quest on the Quest Hall: a bean farmer has lost the last bean of his seed. A clean-room rewrite of
the quest pack's quest_beanquest: its idea only, no code or text is taken from it.
Translation Ready
*/
require_once("modules/lib/questhall.php");

function lostbean_getmoduleinfo(){
	$info = array(
		"name"=>"Quest - The Lost Bean",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Quest",
		"description"=>"A beginner quest on the Quest Hall. A clean-room rewrite of the quest pack's quest_beanquest: only its idea, finding a man's lost bean, is used; no code or text from it is.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/lostbean/lostbean.zip",
		"requires"=>array("questhall"=>"1.1.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall"),
		"settings"=>array(
			"The Lost Bean - Places and chances,title",
			"village"=>"Village where the farmer and the pedlar are (empty for any village),text|",
			"startchance"=>"Percent weight of the village event that offers the quest,int,0,100|25",
			"findchance"=>"Percent weight of the forest event that finds the bean,int,0,100|40",
			"bitechance"=>"Percent chance that the squirrel bites when the bean is taken,int,0,100|20",
			"The Lost Bean - Requirements,title",
			"req_min_lev"=>"Minimum level,int,0,15|1",
			"req_max_lev"=>"Maximum level (0 for none),int,0,15|3",
			"req_min_dk"=>"Minimum dragon kills,int,0,1000|0",
			"req_max_dk"=>"Maximum dragon kills (0 for none),int,0,1000|0",
			"req_quest"=>"Quest that must be finished first (module name),text|",
			"req_superuser"=>"Superusers may always start it (to test it),bool|1",
			"The Lost Bean - Rewards,title",
			"reward_exp"=>"Experience,int,0,1000000|100",
			"reward_explevel"=>"More experience for each level,int,0,100000|25",
			"reward_gold"=>"Gold,int,0,1000000|100",
			"reward_goldlevel"=>"More gold for each level,int,0,100000|50",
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
	module_addhook("village");
	module_addhook("questhall-steptext");
	module_addhook("scene");
	// Resurrection accepts only a plain number as an event chance, so the two events are registered with 100 and the
	// collect-events hook gives them the chance lostbean_chance() works out on every draw.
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
	return questhall_in_progress() === "lostbean" && questhall_step("lostbean") === $step;
}

/**
 * The chance (0 to 100) of the quest's event of this type for this player now. 0 unless the quest's conditions hold:
 * the village event needs a player who may start the quest, in the quest's village; the forest event a player at step 2.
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
	case "village":
		if (lostbean_in_village()) {
			if (lostbean_at_step(1)) {
				addnav("Quests");
				addnav("Look for the pedlar", "runmodule.php?module=lostbean&op=pedlar");
			} elseif (lostbean_at_step(3)) {
				addnav("Quests");
				addnav("Return the bean to the farmer", "runmodule.php?module=lostbean&op=return");
			}
		}
		break;
	case "questhall-steptext":
		if (($args['quest'] ?? "") === "lostbean") {
			$step = (int)($args['step'] ?? 0);
			if ($step === 1) $args['text'] = translate_inline("Find the pedlar in the village and ask him about the lost bean.");
			elseif ($step === 2) $args['text'] = translate_inline("Search the forest for the squirrel's hoard.");
			elseif ($step === 3) $args['text'] = translate_inline("Bring the bean back to the farmer in the village.");
		}
		break;
	case "scene":
		$own = ($args['script'] ?? "") === "runmodule.php" && ($_GET['module'] ?? "") === "lostbean";
		if ($own || lostbean_event_shown()) {
			$args['file'] = 'assets/lostbean/scene.webp';
			$args['alt'] = translate_inline("The Lost Bean");
		}
		break;
	case "collect-events":
		$type = lostbean_event_type();
		if ($type === "") break;
		// Give the event the chance lostbean_chance() works out, then share the draw out again as the game does.
		$changed = false;
		foreach ($args as $index => $event) {
			if (is_array($event) && ($event['modulename'] ?? "") === "lostbean") {
				$args[$index]['rawchance'] = lostbean_chance($type);
				$changed = true;
			}
		}
		if ($changed) {
			$sum = 0;
			foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
			foreach ($args as $index => $event) {
				if (!is_array($event)) continue;
				$raw = $event['rawchance'] ?? 0;
				if ($sum == 0) {
					$args[$index]['normchance'] = 0;
				} else {
					$args[$index]['normchance'] = round($raw / $sum * 100, 3);
					if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
				}
			}
		}
		break;
	}
	return $args;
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
		output("\"`&Pardon me, friend! I grow beans, and I have lost the last of my seed: a big speckled one that I meant to plant for next year's crop. A pedlar's cart passed my stall this morning. Would you help me look for it?`7\"`n");
		addnav("Offer to help", $link . "op=offer");
		addnav("Walk on", $link . "op=walkon");
		return;
	}
	$session['user']['specialinc'] = "";
	if ($op === "offer" && questhall_can_start("lostbean") && lostbean_in_village() && questhall_start("lostbean", "The Lost Bean")) {
		output("`7\"`&Bless you!`7\" says the farmer. \"`&Ask the pedlar in the village whether he saw it. I will wait at my stall.`7\"`n`n");
		output("`^Your quest has begun: you must find the lost bean.`n");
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
	if ($op === "take" && lostbean_at_step(2) && questhall_advance("lostbean", 3) === 3) {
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
		output("`^Now take the bean back to the farmer in the village.`n");
	} elseif ($op === "leave") {
		output("`7You leave the hoard as it is. It may be there when you come back.`n");
	} else {
		output("`7Nothing comes of it.`n");
	}
	lostbean_to_forest();
}

function lostbean_run(){
	$op = (string)httpget('op');
	page_header("The Lost Bean");
	if ($op === "pedlar" && lostbean_in_village() && lostbean_at_step(1) && questhall_advance("lostbean", 2) === 2) {
		output("`7The pedlar is wiping down his cart when you ask about the bean, and he holds up both hands. \"`&Me? I never took anything! But I will tell you what I saw: a squirrel was raiding the sacks by my cart, and it ran off toward the forest with something speckled in its mouth.`7\"`n`n");
		output("`^Perhaps you will find the bean in the forest, in the squirrel's hoard.`n");
	} elseif ($op === "return" && lostbean_in_village() && lostbean_at_step(3) && questhall_complete("lostbean")) {
		output("`7The farmer turns the speckled bean over and over in his palm, and his face lights up. \"`&My seed! You found it! It will be planted with the first warm rain, and there will be a field of them one day.`7\"`n`n");
		output("`^The farmer thanks you warmly, and you have completed the quest!`n");
	} else {
		output("`7Nothing happens.`n");
	}
	lostbean_to_village();
	page_footer();
}
