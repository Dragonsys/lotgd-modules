<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
The Wishing Fountain: the functions of the module fountain. Load them with
    require_once("modules/lib/fountain.php");
Every function starts with fountain_. The module is a special event for the forest and the roads: the player finds a wishing fountain
and may make one wish a day (power, speed, experience or wealth), with up to three gems thrown in first to improve the odds. The
notes in README.md describe the rules.
*/

/** The module's name, as the game keeps its settings and the players' preferences under it. */
const FOUNTAIN_MODULE = 'fountain';
/**
 * The chances the module registers for its two events. The game's event list shows them, and the collect-events hook knows by
 * them which of the two it is looking at; the chance that counts is the setting forestchance or travelchance.
 */
const FOUNTAIN_FOREST_MARK = 10;
const FOUNTAIN_TRAVEL_MARK = 20;
/** The four wishes, in the order the page lists them: key => the words of the button and of the sentences. */
const FOUNTAIN_WISHES = array('power' => 'power', 'speed' => 'speed', 'exp' => 'experience', 'wealth' => 'wealth');
/** The most gems a wish takes. */
const FOUNTAIN_MAX_GEMS = 3;
/** The chances of the four results with no gem, in percent: great, good, neutral, bad. They add up to 100. */
const FOUNTAIN_BASE_ODDS = array('great' => 3, 'good' => 27, 'neutral' => 35, 'bad' => 35);
/** The chance of a bad result never falls below this, however many gems are thrown in (a result is never certain). */
const FOUNTAIN_MIN_BAD = 3;
/** The share of the neutral results that never go away, in percent of the draw. */
const FOUNTAIN_MIN_NEUTRAL = 10;

/** Text safe for a page of HTML. */
function fountain_h(string $text): string {
	return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** True while the event page is being drawn in this request, so the scene hook can show the module's banner. */
function fountain_scene(?bool $set = null): bool {
	static $on = false;
	if ($set !== null) $on = $set;
	return $on;
}

/** A whole number setting kept between $min and $max. */
function fountain_int_setting(string $name, int $min, int $max): int {
	return max($min, min($max, (int)get_module_setting($name, FOUNTAIN_MODULE)));
}

/** True when a wish granted in full goes into the daily news. */
function fountain_news_on(): bool {
	return (int)get_module_setting('news', FOUNTAIN_MODULE) === 1;
}

/** The player's level for the rewards, kept between 1 and 15. */
function fountain_level(int $level): int {
	return max(1, min(15, $level));
}

// ---------------------------------------------------------------------------------------------------------------------------
// The odds and the effects (pure functions, no page and no player).

/**
 * The chances of the four results in percent for a wish with $gems gems thrown in (0 to 3), when each gem moves $shift points: the
 * chance of a bad result falls by the points (not below FOUNTAIN_MIN_BAD), the chance of a neutral one by half of them (not below
 * FOUNTAIN_MIN_NEUTRAL), and a quarter of what was taken goes to a great result, the rest to a good one. Always adds up to 100.
 * @return array{great: int, good: int, neutral: int, bad: int}
 */
function fountain_odds(int $gems, int $shift): array {
	$gems = max(0, min(FOUNTAIN_MAX_GEMS, $gems));
	$points = $gems * max(0, $shift);
	$bad = max(FOUNTAIN_MIN_BAD, FOUNTAIN_BASE_ODDS['bad'] - $points);
	$neutral = max(FOUNTAIN_MIN_NEUTRAL, FOUNTAIN_BASE_ODDS['neutral'] - intdiv($points, 2));
	$moved = (FOUNTAIN_BASE_ODDS['bad'] - $bad) + (FOUNTAIN_BASE_ODDS['neutral'] - $neutral);
	$great = FOUNTAIN_BASE_ODDS['great'] + intdiv($moved, 4);
	return array('great' => $great, 'good' => 100 - $great - $neutral - $bad, 'neutral' => $neutral, 'bad' => $bad);
}

/** The result of one wish: "great", "good", "neutral" or "bad", drawn with the game's random numbers. */
function fountain_roll(int $gems, int $shift): string {
	$odds = fountain_odds($gems, $shift);
	$draw = (int)e_rand(1, 100);
	foreach ($odds as $tier => $percent) {
		if ($draw <= $percent) return $tier;
		$draw -= $percent;
	}
	return 'neutral';
}

/** What a wish of experience or gold is counted in: the unit grows with the player's level (level 1 to 15). */
function fountain_unit(string $kind, int $level): int {
	$level = fountain_level($level);
	return $kind === 'wealth' ? 25 + 20 * $level : 15 + 10 * $level;
}

/**
 * The fighting buff of a wish for power: great, good or bad (neutral has none). Its length in fight rounds grows with the level.
 * Returns an empty array for a neutral result.
 * @return array<string, mixed>
 */
function fountain_buff(string $tier, int $level): array {
	$level = fountain_level($level);
	switch ($tier) {
	case 'great':
		return array('name' => "`^Fountain's Might`0", 'rounds' => 30 + 3 * $level, 'atkmod' => 1.25, 'defmod' => 1.15,
			'roundmsg' => "`^The fountain's strength is with you!`0", 'wearoff' => "`7The fountain's strength leaves you.`0", 'activate' => 'offense,defense', 'schema' => 'module-fountain');
	case 'good':
		return array('name' => "`@Fountain's Favor`0", 'rounds' => 20 + 2 * $level, 'atkmod' => 1.12, 'defmod' => 1.05,
			'roundmsg' => "`@The fountain's favor steadies your arm.`0", 'wearoff' => "`7The fountain's favor fades.`0", 'activate' => 'offense,defense', 'schema' => 'module-fountain');
	case 'bad':
		return array('name' => "`\$Fountain's Chill`0", 'rounds' => 15 + $level, 'atkmod' => 0.9, 'defmod' => 0.9,
			'roundmsg' => "`\$The cold of the fountain still slows you.`0", 'wearoff' => "`7The cold of the fountain leaves your bones.`0", 'activate' => 'offense,defense', 'schema' => 'module-fountain');
	}
	return array();
}

/**
 * What a result changes for a player of this level carrying this much gold and experience with this many forest fights left, as
 * changes (not totals): gold, gems (a lucky coin only), experience and forest fights, and the buff of a wish for power. A loss
 * never takes more than the player has. $coin tells whether a great wish for wealth also finds the lucky coin.
 * @return array{gold: int, gems: int, exp: int, turns: int, buff: array<string, mixed>, coin: bool}
 */
function fountain_plan(string $kind, string $tier, int $level, int $gold, int $exp, int $turns, bool $coin = false): array {
	$plan = array('gold' => 0, 'gems' => 0, 'exp' => 0, 'turns' => 0, 'buff' => array(), 'coin' => false);
	$unit = fountain_unit($kind, $level);
	switch ($kind) {
	case 'power':
		$plan['buff'] = fountain_buff($tier, $level);
		break;
	case 'speed':
		$plan['turns'] = array('great' => 2, 'good' => 1, 'neutral' => 0, 'bad' => -1)[$tier] ?? 0;
		if ($plan['turns'] < 0) $plan['turns'] = -min(-$plan['turns'], max(0, $turns));
		break;
	case 'exp':
		$plan['exp'] = array('great' => 3 * $unit, 'good' => $unit, 'neutral' => 0, 'bad' => -$unit)[$tier] ?? 0;
		if ($plan['exp'] < 0) $plan['exp'] = -min(-$plan['exp'], max(0, $exp));
		break;
	case 'wealth':
		$plan['gold'] = array('great' => 4 * $unit, 'good' => $unit, 'neutral' => 0, 'bad' => -$unit)[$tier] ?? 0;
		if ($plan['gold'] < 0) $plan['gold'] = -min(-$plan['gold'], max(0, $gold));
		if ($tier === 'great' && $coin) {
			$plan['gems'] = 1;
			$plan['coin'] = true;
		}
		break;
	}
	return $plan;
}

// ---------------------------------------------------------------------------------------------------------------------------
// The player's day.

/** The game days between wishes, from the setting waitdays (1 to 30). */
function fountain_wait_days(): int {
	return fountain_int_setting('waitdays', 1, 30);
}

/**
 * The new game days this player must still wait before the next wish (0: the player may wish), read from the database itself (also
 * inside a locked player mutation). A wish sets it to the setting waitdays and every new day counts it down by one.
 */
function fountain_waiting(int $acctid): int {
	$rows = db_query("SELECT value FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND setting=? AND userid=?", true,
		array(FOUNTAIN_MODULE, 'wait', $acctid));
	return count($rows) === 1 ? max(0, min(30, (int)$rows[0]['value'])) : 0;
}

/** The hook newday: one day less to wait. A resurrection by Ramius is no new day. */
function fountain_newday(array $args): array {
	global $session;
	if (($args['resurrection'] ?? '') === 'true' || empty($session['user']['acctid'])) return $args;
	$left = fountain_waiting((int)$session['user']['acctid']);
	if ($left > 0) set_module_pref('wait', $left - 1, FOUNTAIN_MODULE);
	return $args;
}

// ---------------------------------------------------------------------------------------------------------------------------
// The chance (hook collect-events).

/**
 * The hook collect-events: gives the module's event the chance of its setting (forestchance or travelchance) on every draw, and 0
 * for a player who still has to wait for the next wish (the fountain is not drawn for them again until the days are over), then
 * shares the draw out among the events again as the game's module_collect_events() does. The game takes only a plain number as an
 * event's chance, so the setting cannot be the registered chance. An event a staff setting has blocked (chance 0) stays at 0.
 * @param array<int, mixed> $events
 * @return array<int, mixed>
 */
function fountain_collect_events(array $events): array {
	global $session;
	if (empty($session['user']['acctid'])) return $events;
	$changed = false;
	$waiting = null;
	foreach ($events as $index => $event) {
		if (!is_array($event) || ($event['modulename'] ?? '') !== FOUNTAIN_MODULE || (float)($event['rawchance'] ?? 0) <= 0) continue;
		$mark = (int)round((float)$event['rawchance']);
		if ($mark === FOUNTAIN_FOREST_MARK) $setting = 'forestchance';
		elseif ($mark === FOUNTAIN_TRAVEL_MARK) $setting = 'travelchance';
		else continue;
		if ($waiting === null) $waiting = fountain_waiting((int)$session['user']['acctid']) > 0;
		$events[$index]['rawchance'] = $waiting ? 0 : fountain_int_setting($setting, 0, 100);
		$changed = true;
	}
	if (!$changed) return $events;
	$sum = 0;
	foreach ($events as $event) {
		if (is_array($event)) $sum += $event['rawchance'] ?? 0;
	}
	foreach ($events as $index => $event) {
		if (!is_array($event)) continue;
		$raw = $event['rawchance'] ?? 0;
		if ($sum == 0) {
			$events[$index]['normchance'] = 0;
		} else {
			$events[$index]['normchance'] = round($raw / $sum * 100, 3);
			if ($events[$index]['normchance'] > $raw) $events[$index]['normchance'] = $raw;
		}
	}
	return $events;
}

// ---------------------------------------------------------------------------------------------------------------------------
// The event.

/** The name of the one-use action token of one choice (each button on the page has its own, the game keeps one token for each name). */
function fountain_scope(string $op): string {
	return "fountain-" . $op;
}

/** What that token is bound to: the player, the choice, the place the event runs under and the gems the player carries. */
function fountain_context(string $op, string $baseLink): string {
	global $session;
	return hash('sha256', json_encode(array((int)($session['user']['acctid'] ?? 0), $op, $baseLink, (int)($session['user']['gems'] ?? 0)), JSON_THROW_ON_ERROR));
}

/** The form with the button of one way to wish: a POST with the game's form token and the one-use action token. */
function fountain_form(string $op, string $baseLink, string $label, bool $primary): string {
	$url = $baseLink . "op=" . $op;
	addnav("", $url);
	return '<form method="POST" action="' . fountain_h($url) . '"' . resurrection_presentation('inline-form') . '>'
		. resurrection_action_fields(fountain_scope($op), fountain_context($op, $baseLink))
		. resurrection_nav_marker($url) . '<button class="' . resurrection_button_class($primary) . '">' . fountain_h($label) . '</button></form>';
}

/**
 * The page a player sees who has to wait for the next wish ($days new game days still to go): no choice, and the event ends. The
 * hook collect-events keeps the fountain out of the draw for such a player, so this is only a fallback (an event drawn before the
 * wish, a reload).
 */
function fountain_quiet(int $days): void {
	global $session;
	$session['user']['specialinc'] = '';
	$session['user']['specialmisc'] = '';
	output("`7You come upon the old fountain again. Its water lies flat and grey, and the coins in the basin do not so much as glint. Whatever listens here has had its fill of you for now.`n");
	if ($days <= 1) output("`7Come back after your next new day.`n");
	else output("`7Come back in %s game days.`n", $days);
}

/** The first page: the fountain, and one link for each wish and one to walk on. The page changes nothing. */
function fountain_offer(string $baseLink): void {
	global $session;
	$session['user']['specialinc'] = 'module:' . FOUNTAIN_MODULE;
	output("`7Where the trail bends, you come upon a round stone basin half hidden in the ferns. Water trickles into it from a carved spout, and the bottom glitters with coins nobody came back for. A rusted ladle hangs from a chain, and a weathered stone beside it is cut with the words \"`&Wish once and wish well. The water listens, but it promises nothing.`7\"`n`n");
	output("`7What will you wish for?`0`n");
	addnav("Make a wish");
	addnav("P?Power", $baseLink . "op=pick-power");
	addnav("S?Speed", $baseLink . "op=pick-speed");
	addnav("E?Experience", $baseLink . "op=pick-exp");
	addnav("W?Wealth", $baseLink . "op=pick-wealth");
	addnav("Or not");
	addnav("L?Walk on", $baseLink . "op=leave");
}

/** The second page: one button for each number of gems the player can throw in, 0 to 3. The page changes nothing. */
function fountain_gems_page(string $kind, string $baseLink): void {
	global $session;
	$session['user']['specialinc'] = 'module:' . FOUNTAIN_MODULE;
	$gems = (int)($session['user']['gems'] ?? 0);
	output("`7You kneel at the basin and settle on your wish: `&%s`7. A gem thrown in first is a gift the water remembers. The more you give, the better your chances, but the water promises nothing, and the gems are gone either way.`n`n", FOUNTAIN_WISHES[$kind]);
	if ($gems === 0) output("`7You have no gems with you, so you can only wish as you are.`0`n`n");
	elseif ($gems === 1) output("`7You are carrying `^1`7 gem.`0`n`n");
	else output("`7You are carrying `^%s`7 gems.`0`n`n", $gems);
	$max = min(FOUNTAIN_MAX_GEMS, max(0, $gems));
	addnav("Make the wish");
	for ($count = 0; $count <= $max; $count++) {
		$op = "cast-" . $kind . "-" . $count;
		if ($count === 0) $label = translate_inline("Wish without a gem");
		elseif ($count === 1) $label = translate_inline("Throw in 1 gem and wish");
		else $label = sprintf(translate_inline("Throw in %s gems and wish"), $count);
		rawoutput(fountain_form($op, $baseLink, $label, $count === 0 ? false : true) . ' ');
		// The hotkey is the number of gems (0 to 3), so it is the same on every visit.
		addnav($count . "?" . $label, $baseLink . "op=" . $op);
	}
	addnav("Other choices");
	addnav("B?Step back", $baseLink . "op=");
}

/** The event: $baseLink is the address the game runs it under, in the forest or on a road (the module's _runevent() passes it). */
function fountain_event(string $baseLink): void {
	global $session;
	require_once("lib/http.php");
	require_once("lib/player_mutation.php");
	fountain_scene(true);
	$acctid = (int)($session['user']['acctid'] ?? 0);
	if ($acctid < 1) return;
	$days = fountain_waiting($acctid);
	if ($days > 0) {
		fountain_quiet($days);
		return;
	}
	$op = (string)httpget('op');
	if ($op === 'leave') {
		$session['user']['specialinc'] = '';
		$session['user']['specialmisc'] = '';
		output("`7You leave the fountain to itself and take the trail again. Your wish is still yours to make.`n");
		return;
	}
	if (preg_match('/\Apick-(power|speed|exp|wealth)\z/', $op, $found) === 1) {
		fountain_gems_page($found[1], $baseLink);
		return;
	}
	if (preg_match('/\Acast-(power|speed|exp|wealth)-([0-3])\z/', $op, $found) === 1) {
		// Only a POST makes the wish; a link to the address shows the page of gems again.
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') fountain_choose($op, $found[1], (int)$found[2], $baseLink);
		else fountain_gems_page($found[1], $baseLink);
		return;
	}
	fountain_offer($baseLink);
}

/**
 * A wish made on the second page. The form's tokens are checked first (a POST with the player's form token, and the one-use action
 * token the page's form carried: a link, a stale form or a repeated one is refused and changes nothing). The wish is then made in
 * one player mutation, which locks the account and checks everything again.
 */
function fountain_choose(string $op, string $kind, int $gems, string $baseLink): void {
	global $session;
	resurrection_consume_action(fountain_scope($op), fountain_context($op, $baseLink));
	try {
		$done = resurrection_player_mutation(function () use ($kind, $gems) {
			return fountain_do_wish($kind, $gems);
		});
	} catch (DomainException $error) {
		resurrection_event_refuse(409, "The fountain is quiet and nothing was changed.", $baseLink);
	} catch (Throwable $error) {
		if (class_exists('\\Resurrection\\Http\\FailureLog')) \Resurrection\Http\FailureLog::record($error);
		resurrection_event_refuse(500, "The wish could not be completed. Nothing was changed.", $baseLink);
	}
	fountain_report($kind, $gems, $done['tier'], $done['plan']);
	if ($done['tier'] === 'great' && fountain_news_on()) {
		addnews("`^%s`& made a wish at a wishing fountain and it was granted in full!", $session['user']['name']);
	}
}

/**
 * The wish, inside the player mutation: refused when the player still has to wait (read from the database under the
 * account's lock) or cannot pay the gems. The gems go first, the result is drawn, its changes are made, today's wish is marked as
 * made and the event is closed. A debuglog line records it. Returns the result and what it changed.
 * @return array{tier: string, plan: array<string, mixed>}
 */
function fountain_do_wish(string $kind, int $gems): array {
	global $session;
	if (!isset(FOUNTAIN_WISHES[$kind]) || $gems < 0 || $gems > FOUNTAIN_MAX_GEMS) throw new DomainException('Invalid wish.');
	$acctid = (int)$session['user']['acctid'];
	if (fountain_waiting($acctid) > 0) throw new DomainException('Already wished.');
	if ((int)$session['user']['gems'] < $gems) throw new DomainException('Not enough gems.');
	$session['user']['gems'] = (int)$session['user']['gems'] - $gems;
	$tier = fountain_roll($gems, fountain_int_setting('gemshift', 0, 15));
	$plan = fountain_plan($kind, $tier, (int)$session['user']['level'], (int)$session['user']['gold'], (int)$session['user']['experience'],
		(int)$session['user']['turns'], $kind === 'wealth' && $tier === 'great' && (int)e_rand(1, 5) === 1);
	$session['user']['gold'] = (int)$session['user']['gold'] + $plan['gold'];
	$session['user']['gems'] = (int)$session['user']['gems'] + $plan['gems'];
	$session['user']['experience'] = (int)$session['user']['experience'] + $plan['exp'];
	$session['user']['turns'] = (int)$session['user']['turns'] + $plan['turns'];
	if (count($plan['buff']) > 0) apply_buff('fountain', $plan['buff']);
	set_module_pref('wait', fountain_wait_days(), FOUNTAIN_MODULE);
	$session['user']['specialinc'] = '';
	$session['user']['specialmisc'] = '';
	debuglog(sprintf('wished for %s at the Wishing Fountain with %d gem(s): %s (gold %+d, gems %+d, experience %+d, forest fights %+d%s)', $kind, $gems, $tier,
		$plan['gold'], $plan['gems'], $plan['exp'], $plan['turns'], count($plan['buff']) > 0 ? ', buff' : ''));
	return array('tier' => $tier, 'plan' => $plan);
}

/**
 * What the player reads after a wish.
 * @param array<string, mixed> $plan
 */
function fountain_report(string $kind, int $gems, string $tier, array $plan): void {
	if ($gems === 0) output("`7You close your eyes, speak your wish and dip the ladle into the water.`n");
	elseif ($gems === 1) output("`7You drop a gem into the basin. It sinks without a sound. You speak your wish and dip the ladle into the water.`n");
	else output("`7You let %s gems slip into the basin, one after the other. They sink without a sound. You speak your wish and dip the ladle into the water.`n", $gems);
	output_notl("`n");
	switch ($kind . ':' . $tier) {
	case 'power:great':
		output("`^The water flares silver and a fierce warmth floods your arms and shoulders. Your weapon feels weightless, and your guard feels like a wall. You are mighty for the next %s rounds of fighting!`0`n", $plan['buff']['rounds']);
		break;
	case 'power:good':
		output("`@A tingle runs down your arms and the world sharpens a little. For the next %s rounds of fighting you strike harder and guard better.`0`n", $plan['buff']['rounds']);
		break;
	case 'power:neutral':
		output("`7The water ripples, gives back a pale reflection of your face and settles. Whatever it made of your wish, it keeps to itself.`0`n");
		break;
	case 'power:bad':
		output("`\$The water turns cold as a grave and clings to your hands. Your arms ache and your guard goes slack. For the next %s rounds of fighting you are slower and weaker.`0`n", $plan['buff']['rounds']);
		break;
	case 'speed:great':
		output("`^A wind rises out of nowhere and the trail ahead seems to roll itself up under your feet. You have %s more forest fights today!`0`n", $plan['turns']);
		break;
	case 'speed:good':
		output("`@Your tiredness lifts as if it had never been, and you take the trail again with a lighter step. You have one more forest fight today.`0`n");
		break;
	case 'speed:neutral':
		output("`7The water ripples, gives back a pale reflection of your face and settles. Your legs feel as they did before.`0`n");
		break;
	case 'speed:bad':
		if ($plan['turns'] < 0) output("`\$A heavy drowsiness takes you, and when you wake the light has moved on. You have lost a forest fight.`0`n");
		else output("`\$A heavy drowsiness takes you and the light moves on, but you had no forest fights left to lose.`0`n");
		break;
	case 'exp:great':
		output("`^Pictures of battles you have not yet fought pour through your mind, with their turns and their mistakes. You gain `&%s`^ experience!`0`n", $plan['exp']);
		break;
	case 'exp:good':
		output("`@A whisper of old lessons comes up from the water, and you take them in. You gain `&%s`@ experience.`0`n", $plan['exp']);
		break;
	case 'exp:neutral':
		output("`7The water ripples, gives back a pale reflection of your face and settles. You feel exactly as wise as before.`0`n");
		break;
	case 'exp:bad':
		if ($plan['exp'] < 0) output("`\$A fog of forgetting rolls off the basin and a few hard-won lessons go with it. You lose `&%s`\$ experience.`0`n", -$plan['exp']);
		else output("`\$A fog of forgetting rolls off the basin, but you have no lessons for it to take.`0`n");
		break;
	case 'wealth:great':
		output("`^The fountain coughs up a leather purse that must have lain at the bottom for a hundred years. You find `&%s`^ gold in it!`0`n", $plan['gold']);
		if ($plan['coin']) output("`^Last of all, a small bright coin of some strange metal rolls out. A dealer would trade a gem for it any day, so you pocket a gem.`0`n");
		break;
	case 'wealth:good':
		output("`@A few coins wash up against the rim, still warm, as if they had been waiting. You gather `&%s`@ gold.`0`n", $plan['gold']);
		break;
	case 'wealth:neutral':
		output("`7The water ripples, gives back a pale reflection of your face and settles. Your purse is as heavy as before.`0`n");
		break;
	case 'wealth:bad':
		if ($plan['gold'] < 0) output("`\$The water pulls at your belt and slips a hand into your purse. `&%s`\$ gold is gone before you can close it.`0`n", -$plan['gold']);
		else output("`\$The water gropes at your purse, finds it empty and gives up with a sigh.`0`n");
		break;
	}
}

// ---------------------------------------------------------------------------------------------------------------------------
// The F.A.Q.

/**
 * The questions the Wishing Fountain adds to the F.A.Q. (hook faq-entries): plain data in English (the game translates them in the
 * schema of the module), the rules read from the settings now. Nothing about a player is read: the hook is asked for visitors too.
 */
function fountain_faq_entries(): array {
	$entries = array();
	$text = "Now and then, in the forest or on the roads between villages, you come upon an old stone fountain. You may make one wish at it: for power, for speed, for experience or for wealth. A wish can go well or badly, and what it gives or takes grows with your level.";
	$days = fountain_wait_days();
	if ($days <= 1) $text .= " Once you have wished, the fountain is quiet until the next new day.";
	else $text .= sprintf(" Once you have wished, the fountain is quiet until %s new game days have passed.", $days);
	$entries[] = array('title' => "What is the wishing fountain?", 'section' => 'Game play', 'order' => 0, 'text' => $text);
	$entries[] = array('title' => "What can I wish for?", 'section' => 'Game play', 'order' => 10,
		'text' => "Power gives you a fighting bonus for a number of fight rounds, or a penalty. Speed gives you extra forest fights, or takes one. Experience gives you experience points, or takes some. Wealth gives you gold, now and then with a gem as well, or takes some of the gold you carry. A bad result never takes more than you have, and nothing is ever taken from your bank.");
	$text = "You may throw one, two or three gems into the fountain before you wish. The more you throw, the likelier a good result and the rarer a bad one, but the fountain never promises, and the gems are gone either way. A wish with no gem has the worst chances.";
	if (fountain_int_setting('gemshift', 0, 15) === 0) $text = "You may throw gems into the fountain before you wish, but on this realm they make no difference to the result, and they are gone either way.";
	$entries[] = array('title' => "Do gems help?", 'section' => 'Money and items', 'order' => 20, 'text' => $text);
	return $entries;
}
