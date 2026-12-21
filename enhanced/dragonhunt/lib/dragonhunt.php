<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
The Dragon Hunts: the functions of the module dragonhunt. Load them with
    require_once("modules/lib/dragonhunt.php");
Every function starts with dragonhunt_. The module counts the new days a player spends at level 15 without having faced the
Green Dragon (the preference `days`), shows signs of the dragon on the village and forest pages while the count is in the
warning range, and once the signs are over it lets a forest or travel special event carry the player to the dragon's cave.
It never runs the fight: the event's one link goes to the game's own Green Dragon page. The notes in README.md describe the rules.
*/

/** The level from which the game offers the Green Dragon. */
const DRAGONHUNT_LEVEL = 15;
/** The number of steps in the signs, from the first (a shadow over the forest) to the last (the roar). */
const DRAGONHUNT_TIERS = 5;
/** The count never grows past this, so a number in a preference cannot overflow. */
const DRAGONHUNT_MAX_DAYS = 1000000;

/** A whole number setting kept between $min and $max. */
function dragonhunt_setting(string $name, int $default, int $min, int $max): int {
	$value = get_module_setting($name, "dragonhunt");
	if ($value === null || $value === "" || !is_numeric($value)) return $default;
	return max($min, min($max, (int)$value));
}

/** New days at level 15 before the first sign. */
function dragonhunt_grace(): int {
	return dragonhunt_setting("gracedays", 3, 0, 365);
}

/** New days the signs last. */
function dragonhunt_warn(): int {
	return dragonhunt_setting("warndays", 5, 0, 60);
}

/** Share in percent of the special events that is the swoop, once the signs are over. */
function dragonhunt_chance(): int {
	return dragonhunt_setting("swoopchance", 30, 0, 100);
}

/** True when the signs and the swoop go into the daily news. */
function dragonhunt_news_on(): bool {
	return (int)get_module_setting("news", "dragonhunt") === 1;
}

/** The player's count of new days at level 15 without facing the dragon (the session player, or the account given). */
function dragonhunt_days($acctid = false): int {
	$value = get_module_pref("days", "dragonhunt", $acctid);
	return max(0, min(DRAGONHUNT_MAX_DAYS, (int)$value));
}

function dragonhunt_set_days(int $days, $acctid = false): void {
	set_module_pref("days", max(0, min(DRAGONHUNT_MAX_DAYS, $days)), "dragonhunt", $acctid);
}

/** The count starts again: the player has faced the dragon (or is below the level). Writes only when there is something to reset. */
function dragonhunt_reset(): void {
	if (dragonhunt_days() !== 0) dragonhunt_set_days(0);
}

/**
 * Where a count of days stands: 'quiet' (the grace period), 'warning' (with the step 1 to 5 of the signs) or 'hunting'
 * (the signs are over). The first sign comes on the day after the grace days; the steps are spread over the warning days so
 * the last day shows the last step.
 *
 * @return array{stage: string, tier: int}
 */
function dragonhunt_stage(int $days): array {
	$grace = dragonhunt_grace();
	$warn = dragonhunt_warn();
	if ($days <= $grace) return array('stage' => 'quiet', 'tier' => 0);
	$into = $days - $grace;
	if ($warn < 1 || $into > $warn) return array('stage' => 'hunting', 'tier' => DRAGONHUNT_TIERS + 1);
	$tier = 1 + (int)floor(($into - 1) * DRAGONHUNT_TIERS / $warn);
	return array('stage' => 'warning', 'tier' => max(1, min(DRAGONHUNT_TIERS, $tier)));
}

/** True for a player the dragon's signs and swoop can reach: signed in, alive, at level 15 or more. */
function dragonhunt_player_in_range(): bool {
	global $session;
	return !empty($session['loggedin']) && !empty($session['user']['acctid']) && !empty($session['user']['alive'])
		&& (int)($session['user']['hitpoints'] ?? 0) > 0 && (int)($session['user']['level'] ?? 0) >= DRAGONHUNT_LEVEL;
}

/** The stage of the signed-in player now: 'none' when the dragon has no interest in him (below level 15, dead, signed out). */
function dragonhunt_current(): array {
	if (!dragonhunt_player_in_range()) return array('stage' => 'none', 'tier' => 0);
	return dragonhunt_stage(dragonhunt_days());
}

/**
 * True when the swoop may be drawn for the signed-in player: the signs are over, he is alive at level 15 or more, in no
 * fight, and the setting leaves the swoop a share. Checked when the events are drawn and again when the event runs.
 */
function dragonhunt_swoop_ready(): bool {
	global $session;
	if (!dragonhunt_player_in_range()) return false;
	if ((string)($session['user']['badguy'] ?? '') !== '') return false;
	if (dragonhunt_chance() < 1) return false;
	return dragonhunt_current()['stage'] === 'hunting';
}

/** The kind of special event the running page draws, from its script: 'forest', 'travel' (the Villages module's road) or ''. */
function dragonhunt_event_type(): string {
	$script = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
	if ($script === "forest.php") return "forest";
	if ($script === "runmodule.php" && (string)($_GET['module'] ?? '') === "villages") return "travel";
	return "";
}

/**
 * Gives the swoop the share (0 to 100 percent) of the page's special events that the setting says, and the other events the
 * rest, in proportion to the chances they have now (so a share another module worked out before is kept in proportion). A share
 * of 0 takes the swoop out, and the others are shared out as the game does without it. The chances are cut to three decimals
 * downwards, so they never add up to more than 100, and no event gets more than it asked for.
 */
function dragonhunt_share_events(array $events, int $percent): array {
	$percent = max(0, min(100, $percent));
	$own = null;
	foreach ($events as $index => $event) {
		if (!is_array($event) || ($event['modulename'] ?? "") !== "dragonhunt") continue;
		if ($own === null) {
			$own = $index;
		} else {
			// Only one swoop is shared out, should the list ever hold more.
			$events[$index]['rawchance'] = 0;
			$events[$index]['normchance'] = 0;
		}
	}
	if ($own === null) return $events;
	$events[$own]['rawchance'] = $percent;
	$events[$own]['normchance'] = $percent;
	$sum = 0;
	foreach ($events as $index => $event) {
		if (is_array($event) && $index !== $own) $sum += max(0, $event['normchance'] ?? 0);
	}
	foreach ($events as $index => $event) {
		if (!is_array($event) || $index === $own) continue;
		$raw = max(0, $event['rawchance'] ?? 0);
		$now = max(0, $event['normchance'] ?? 0);
		$share = $sum > 0 ? floor($now / $sum * (100 - $percent) * 1000 + 0.0000001) / 1000 : 0;
		$events[$index]['normchance'] = min($raw, $share);
	}
	return $events;
}

/**
 * The signs, five steps from the first rumour of a shadow to the roar, and the text for the hunt that follows. Each step has
 * a paragraph for the village, one for the forest and a line for the news (the news line takes the player's name).
 *
 * @return array<int, array{village: string, forest: string, news: string}>
 */
function dragonhunt_signs(): array {
	return array(
		1 => array(
			'village' => "`n`7A vast shadow slid over the rooftops at noon, and the market fell silent. When people looked up the sky was empty, and nobody can say what passed over.`n",
			'forest' => "`n`7A vast shadow slides over the treetops, and every bird in the wood goes quiet. When you look up there is only sky.`n",
			'news' => "A vast shadow was seen sliding over the forest, and the birds have gone silent. Some blame the clouds. Others look at `^%s`7 and say nothing.",
		),
		2 => array(
			'village' => "`n`7Farmers came in from the fields with soot on their faces. A whole stretch of barley lies scorched black, and the grass at its edge is blackened in the shape of a great claw.`n",
			'forest' => "`n`7Patches of the undergrowth are scorched black, and the air smells of smoke and sulfur.`n",
			'news' => "Scorched fields were found at the edge of the forest. The farmers blame lightning, but lightning does not leave claw marks. They have started to ask what `^%s`7 is waiting for.",
		),
		3 => array(
			'village' => "`n`7Whispers run through the market. Peddlers swear the Green Dragon circles the hills at night, and the old men at the inn say it knows that a warrior who could end it is staying away.`n",
			'forest' => "`n`7You hear the same rumour twice over in the forest: the dragon grows restless, and it knows which warriors are strong enough and keep away from it.`n",
			'news' => "Rumours say the Green Dragon circles the hills at night, and that it is losing patience with the warriors who will not face it, `^%s`7 among them.",
		),
		4 => array(
			'village' => "`n`7A farm to the north burned down last night. The farmer will only say that the sky itself was on fire, and that something big and winged blotted out the stars. Families are packing their carts.`n",
			'forest' => "`n`7You pass the black ruin of a woodcutter's hut, still smoking, with the trees around it burned to stumps. Great claw marks are cut into the ground.`n",
			'news' => "A farm burned to the ground in the night, and the farmer saw a great winged shape against the stars. The villagers whisper that it is `^%s`7 the dragon is waiting for.",
		),
		5 => array(
			'village' => "`n`\$A roar rolls over the village and rattles the shutters, and every dog in the street begins to howl. Everyone looks at the hills, and then at you.`n",
			'forest' => "`n`\$The ground trembles with a distant roar, and the trees lean away from the hills. Something very large is looking for you.`n",
			'news' => "A roar shook the whole valley last night. Whatever the Green Dragon wants, the villagers are sure it is `^%s`7.",
		),
		DRAGONHUNT_TIERS + 1 => array(
			'village' => "`n`\$The shutters are closed and the streets are empty. Everyone knows the dragon has run out of patience, and people keep their distance from you.`n",
			'forest' => "`n`\$Nothing moves in the forest. The wind carries a dry hiss from the sky above the trees, and you have the feeling that you are being hunted.`n",
			'news' => "The Green Dragon has run out of patience. It is hunting `^%s`7 now.",
		),
	);
}

/** Prints the sign for the signed-in player on the village or forest page, when the dragon has one for him. */
function dragonhunt_show_signs(string $place): void {
	$now = dragonhunt_current();
	if ($now['tier'] < 1) return;
	$signs = dragonhunt_signs();
	$text = $signs[$now['tier']][$place === "village" ? "village" : "forest"] ?? "";
	if ($text !== "") output($text);
}

/**
 * The new day hook: a player at level 15 or more is one day further on, a player below it starts again. Ramius's early
 * resurrection (the argument `resurrection` is 'true') is not a new day. In the warning range the day's sign goes into the news.
 */
function dragonhunt_newday(array $args): array {
	global $session;
	if (($args['resurrection'] ?? '') === 'true' || empty($session['user']['acctid'])) return $args;
	if ((int)($session['user']['level'] ?? 0) < DRAGONHUNT_LEVEL) {
		dragonhunt_reset();
		return $args;
	}
	$days = dragonhunt_days() + 1;
	dragonhunt_set_days($days);
	$now = dragonhunt_stage($days);
	// A line for each day of the signs, and one on the day the signs are over; the hunt itself is not in the news every day.
	$first = $now['stage'] === 'hunting' && $days === dragonhunt_grace() + dragonhunt_warn() + 1;
	if (dragonhunt_news_on() && ($now['stage'] === 'warning' || $first)) {
		$signs = dragonhunt_signs();
		addnews($signs[$now['tier']]['news'], $session['user']['name']);
	}
	return $args;
}

/**
 * The swoop: counts it, puts it into the news and tells the player what happens. The player is then offered one link, to the
 * game's own Green Dragon page (added by the event), with no way to run away from it.
 */
function dragonhunt_swoop(string $where): void {
	global $session;
	set_module_pref("swoops", max(0, (int)get_module_pref("swoops", "dragonhunt")) + 1, "dragonhunt");
	if ($where === "travel") {
		output("`\$You are on the road when the light goes out of the day. A shadow wider than the road slides over the fields, the trees bend as if before a storm, and a roar shakes the dust from the ground.`n`n");
	} else {
		output("`\$You are deep in the forest when the light goes out of the day. A shadow wider than the clearing slides over the treetops, the branches bend as if before a storm, and a roar shakes the leaves from the trees.`n`n");
	}
	output("`@The Green Dragon`\$ has waited long enough. Talons as thick as tree trunks close around you, the ground drops away, and the hills rush by under your boots. The wind is full of smoke and sulfur.`n`n");
	output("A moment later you are set down hard on a ledge of black rock, in front of the blackened mouth of a cave. Somewhere in the dark something very large turns over on a pile of gold. The tail of the dragon lies across the ledge behind you, and there is no way down.`0`n");
	debuglog("was carried off to the Green Dragon's cave");
	if (dragonhunt_news_on()) {
		addnews("`@The Green Dragon`& swooped down out of the sky and carried `^%s`& off to its cave!", $session['user']['name']);
	}
}

/**
 * The questions the F.A.Q. shows for the module: nothing per player, only the settings. The module has its own page there.
 *
 * @return list<array{title: string, text: string, section: string, order: int}>
 */
function dragonhunt_faq_entries(): array {
	$grace = dragonhunt_grace();
	$warn = dragonhunt_warn();
	$chance = dragonhunt_chance();
	$days = fn (int $n) => number_format($n) . ($n === 1 ? " day" : " days");
	$entries = array();
	$entries[] = array('title' => "What happens if I stay at level 15 and never face the Green Dragon?", 'section' => 'Game play', 'order' => 0,
		'text' => "The dragon notices. The game counts the new days you spend at level 15 or more without having entered the dragon's cave. After " . $days($grace)
			. " it begins to show signs of itself. " . ($warn > 0 ? "The signs last " . $days($warn) . ". " : "")
			. ($chance > 0 ? "After that it hunts you, and it will come for you sooner or later." : "After that it keeps hunting you, but the game does not send it for you.")
			. " The count starts again when you face the dragon, and when you are below level 15.");
	$entries[] = array('title' => "What are the signs of the dragon?", 'section' => 'Game play', 'order' => 10,
		'text' => ($warn > 0 ? "They get worse from one day to the next: a vast shadow over the forest, scorched fields, rumours in the market, a burned farm and then a roar that shakes the village. " : "With the signs switched off there is nothing to see before the hunt begins. ")
			. "You read them under the description of the village and of the forest, and they may go into the daily news too. When they stop, the dragon has run out of patience, and a last line says that you are hunted.");
	$entries[] = array('title' => "What happens when the dragon swoops down?", 'section' => 'Game play', 'order' => 20,
		'text' => ($chance > 0 ? "Once you are hunted, a forest search or a journey can end in a special event in which the dragon swoops down, takes you in its talons and drops you at the mouth of its cave. About " . $chance . " in 100 of the special events you meet are then the swoop, so it can take a while, but it will come. " : "The game is set so that the dragon does not swoop down. ")
			. "The only link on the page leads into the cave, and the normal Green Dragon fight begins there. You cannot run away from it, as you cannot once you have entered the cave yourself.");
	$entries[] = array('title' => "What if the dragon beats me after a swoop?", 'section' => 'Game play', 'order' => 30,
		'text' => "It is the same fight as when you seek out the dragon yourself, so you lose your gold on hand and may try again tomorrow. The dragon starts counting your days again from the beginning, so it does not come for you again until the grace days and the signs have passed once more.");
	$entries[] = array('title' => "How do I stop the dragon from hunting me?", 'section' => 'Game play', 'order' => 40,
		'text' => "Go and face it. Choose Seek Out the Green Dragon in the forest, enter the cave and fight. Once you have begun the fight, the count starts again, and a dragon you have slain sends you back to level 1.");
	return $entries;
}
