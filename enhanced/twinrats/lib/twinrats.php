<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
The Twin Rats: the functions of the module twinrats. Load them with
    require_once("modules/lib/twinrats.php");
Every function starts with twinrats_. The module is one forest special event with two faces: the small white rat (Pearl), who sits
by the path and is petted, fed, kicked or left alone, and her twin, the great black rat (Soot), who comes by later and answers to
how she was treated. What the player did is kept in the player's preference treat until the next dragon kill. README.md
describes the rules.
*/

/** The module's name, which the game files its settings and the players' preferences under. */
const TWINRATS_MODULE = 'twinrats';
/** The chance the module registers for its event. The collect-events hook works out the chance that counts. */
const TWINRATS_MARK = 10;
/** What the player did to the white rat, as kept in the preference treat. */
const TWINRATS_TREATS = array('petted', 'fed', 'walked', 'kicked', 'settled');
/**
 * The mark Soot's fight carries in the stored fight (its createdby), so the fight's hooks can recognise it, and the creatureid
 * his fight uses. That number belongs to no creature in the game, so the fight page does not show a stock creature's portrait for him.
 */
const TWINRATS_FIGHT_MARK = 'twinrats';
const TWINRATS_FIGHT_ID = 2000000000;

/**
 * How Soot is toughened when the setting sootstrength is 100 percent. The first number is how far he moves up toward the creature of
 * the next level (attack, defense and hitpoints), and the second is the share of extra hitpoints on top. Both grow and shrink with
 * the setting. They were tuned with lotgd-modules-tools/testgame/simTR.php, which plays the fight with the game's own damage
 * rolls: a player with a weapon and armor fit for their level wins about four fights in five at every level.
 */
const TWINRATS_SOOT_LIFT = 0.4;
const TWINRATS_SOOT_HEALTH = 0.15;

/** Text safe for a page of HTML. */
function twinrats_h(string $text): string {
	return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** True while this request is showing the event page, so the scene hook knows to add the module's banner. */
function twinrats_scene(?bool $set = null): bool {
	static $on = false;
	if ($set !== null) $on = $set;
	return $on;
}

/** A whole number setting kept between $min and $max. */
function twinrats_int_setting(string $name, int $min, int $max): int {
	return max($min, min($max, (int)get_module_setting($name, TWINRATS_MODULE)));
}

/** True when the daily news gets a line for the module's happenings. */
function twinrats_news(): bool {
	return (int)get_module_setting('news', TWINRATS_MODULE) === 1;
}

// ---------------------------------------------------------------------------------------------------------------------------
// What the rats remember (the player's preferences).

/**
 * How the player of this request treated the white rat since the last dragon kill: one of TWINRATS_TREATS, or "" for never met.
 * "settled" means the player kicked her and then beat Soot in the fight, so the grudge is over until the next dragon kill.
 */
function twinrats_treat(): string {
	$value = (string)get_module_pref('treat', TWINRATS_MODULE);
	return in_array($value, TWINRATS_TREATS, true) ? $value : '';
}

/** What the black rat answers to: the treatment, or "none" while the player has not met the white rat. */
function twinrats_key(): string {
	$treat = twinrats_treat();
	return $treat === '' ? 'none' : $treat;
}

/** The answer the black rat last gave this player ("none" or a treatment), "" when he has not met them since the last dragon kill. */
function twinrats_seen(): string {
	$value = (string)get_module_pref('soot', TWINRATS_MODULE);
	return in_array($value, array_merge(array('none'), TWINRATS_TREATS), true) ? $value : '';
}

/** True when the black rat already hunted this player today. */
function twinrats_hunted(): bool {
	return (int)get_module_pref('hunted', TWINRATS_MODULE) === 1;
}

/** The newday hook. The black rat may hunt a player again. */
function twinrats_newday(): void {
	if ((int)get_module_pref('hunted', TWINRATS_MODULE) !== 0) set_module_pref('hunted', 0, TWINRATS_MODULE);
}

/** The dragonkill hook. What the rats remember is wiped, and the grudge with it. */
function twinrats_forget(): void {
	set_module_pref('treat', '', TWINRATS_MODULE);
	set_module_pref('soot', '', TWINRATS_MODULE);
	set_module_pref('hunted', 0, TWINRATS_MODULE);
}

/** The white rat is there for this player: the player has not met her since the last dragon kill. */
function twinrats_white_ready(): bool {
	return twinrats_treat() === '';
}

/**
 * The black rat has something to do with this player. A player who has been unkind is hunted once a day until the dragon kill.
 * Any other player gets his one answer to what they did (or to not having met her), until what they did changes. A player who
 * has beaten him (settled) is left alone until the dragon kill.
 */
function twinrats_black_ready(): bool {
	$key = twinrats_key();
	if ($key === 'settled') return false;
	if ($key === 'kicked') return !twinrats_hunted();
	return twinrats_seen() !== $key;
}

/**
 * What each rat weighs among the forest's events for the player of this request: the setting's value for a rat that has something
 * to do, and 0 for one that has not.
 * @return array{white: int, black: int}
 */
function twinrats_weights(): array {
	return array(
		'white' => twinrats_white_ready() ? twinrats_int_setting('whitechance', 0, 100) : 0,
		'black' => twinrats_black_ready() ? twinrats_int_setting('blackchance', 0, 100) : 0,
	);
}

/**
 * The collect-events hook. On every draw it gives the module's event the chance its settings say (the two rats' chances added
 * together, up to 100), or 0 when neither rat has anything to do with this player. It then recalculates each event's share of the
 * draw, as the game's module_collect_events() does. The game takes only a plain number as an event's chance, so the settings
 * cannot be the registered chance. An event that is already blocked (chance 0) stays at 0.
 * @param array<int, mixed> $events
 * @return array<int, mixed>
 */
function twinrats_collect_events(array $events): array {
	global $session;
	if (empty($session['user']['acctid'])) return $events;
	$changed = false;
	$weight = null;
	foreach ($events as $index => $event) {
		if (!is_array($event) || ($event['modulename'] ?? '') !== TWINRATS_MODULE || (float)($event['rawchance'] ?? 0) <= 0) continue;
		if ((int)round((float)$event['rawchance']) !== TWINRATS_MARK) continue;
		if ($weight === null) $weight = min(100, array_sum(twinrats_weights()));
		$events[$index]['rawchance'] = $weight;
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

/**
 * Which rat the event is about, "white" or "black". It is kept in the player's specialmisc as "twinrats:<rat>" while the event is
 * open, so a reloaded page or a choice made on it is about the same rat. A new draw picks by the rats' weights. The result is ""
 * when neither rat has anything to do with the player any more (the settings changed between the draw and the page).
 */
function twinrats_pick(): string {
	global $session;
	$misc = (string)($session['user']['specialmisc'] ?? '');
	if ($misc === 'twinrats:white' || $misc === 'twinrats:black') return substr($misc, 9);
	$weights = twinrats_weights();
	$total = $weights['white'] + $weights['black'];
	if ($total < 1) return '';
	return e_rand(1, $total) <= $weights['white'] ? 'white' : 'black';
}

/** Ends the event, so nothing stays open. */
function twinrats_close(): void {
	global $session;
	$session['user']['specialinc'] = '';
	$session['user']['specialmisc'] = '';
}

/** The name of the one-use action token for a choice. */
function twinrats_token_scope(string $op): string {
	return "twinrats-" . $op;
}

/** What that token is tied to: the player, the choice, where the event runs, the rat and what the rats remember now. */
function twinrats_context(string $op, string $baseLink, string $rat): string {
	global $session;
	return hash('sha256', json_encode(array((int)($session['user']['acctid'] ?? 0), $op, $baseLink, $rat, twinrats_treat(), twinrats_seen(), twinrats_hunted()), JSON_THROW_ON_ERROR));
}

/** The form with the button for one choice. It is a POST carrying the game's form token and the one-use action token. */
function twinrats_form(string $op, string $baseLink, string $rat, string $label, bool $primary = false): string {
	$url = $baseLink . "op=" . $op;
	addnav("", $url);
	return '<form method="POST" action="' . twinrats_h($url) . '"' . resurrection_presentation('inline-form') . '>'
		. resurrection_action_fields(twinrats_token_scope($op), twinrats_context($op, $baseLink, $rat))
		. resurrection_nav_marker($url) . '<button class="' . resurrection_button_class($primary) . '">' . twinrats_h($label) . '</button></form>';
}

/** True when this request is the POST of one of the choices in $ops. */
function twinrats_is_choice(array $ops): bool {
	require_once("lib/http.php");
	return in_array((string)httpget('op'), $ops, true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** The event. $type is "forest" and $baseLink is the address the game runs it under; the module's _runevent() passes both. */
function twinrats_event(string $type, string $baseLink): void {
	twinrats_scene(true);
	$rat = twinrats_pick();
	if ($rat === '') {
		twinrats_close();
		output("`7Something small rustles in the leaves beside the path, thinks better of you and is gone.`n");
		return;
	}
	if ($rat === 'white') {
		twinrats_white($baseLink);
		return;
	}
	if (twinrats_key() === 'kicked') twinrats_hunt($baseLink);
	else twinrats_visit($baseLink);
}

/** The white rat, Pearl. This shows the offer, or handles the choice made on it. */
function twinrats_white(string $baseLink): void {
	global $session;
	require_once("lib/http.php");
	if (!twinrats_white_ready()) {
		twinrats_close();
		output("`7You come to the mossy root where a white rat once sat. The hollow is empty, and only a few old crumbs lie in it.`n");
		return;
	}
	if (twinrats_is_choice(array('pet', 'feed', 'ration', 'kick', 'leave'))) {
		twinrats_choose_white((string)httpget('op'), $baseLink);
		return;
	}
	// The offer. The event stays open until the player chooses, so reloading the page shows it again.
	$session['user']['specialinc'] = 'module:' . TWINRATS_MODULE;
	$session['user']['specialmisc'] = 'twinrats:white';
	output("`7Where the path bends round an old oak, a small white rat sits on a mossy root, washing her whiskers with both paws. She is no bigger than your fist, with eyes like two pink beads. She sees you and does not run. Her nose twitches, and she looks at your hands.`n`n");
	output("`7What will you do?`0`n`n");
	$feedgold = twinrats_int_setting('feedgold', 0, 10000);
	$feedturns = twinrats_int_setting('feedturns', 0, 5);
	$canGold = $feedgold > 0 && (int)$session['user']['gold'] >= $feedgold;
	$canTurns = $feedturns > 0 && (int)$session['user']['turns'] >= $feedturns;
	$forms = array(twinrats_form('pet', $baseLink, 'white', translate_inline("Pet her"), true));
	if ($canGold) $forms[] = twinrats_form('feed', $baseLink, 'white', sprintf(translate_inline("Buy her a meal (%s gold)"), $feedgold));
	if ($canTurns) $forms[] = twinrats_form('ration', $baseLink, 'white', sprintf(translate_inline($feedturns === 1 ? "Share your ration (%s forest fight)" : "Share your ration (%s forest fights)"), $feedturns));
	$forms[] = twinrats_form('kick', $baseLink, 'white', translate_inline("Kick her"));
	$forms[] = twinrats_form('leave', $baseLink, 'white', translate_inline("Walk away"));
	rawoutput(implode(' ', $forms));
	addnav("The white rat");
	addnav("P?Pet her", $baseLink . "op=pet");
	if ($canGold) addnav("B?Buy her a meal", $baseLink . "op=feed");
	if ($canTurns) addnav("S?Share your ration", $baseLink . "op=ration");
	addnav("K?Kick her", $baseLink . "op=kick");
	addnav("W?Walk away", $baseLink . "op=leave");
}

/**
 * Handles the player's choice on the white rat. The form's tokens are checked first: it must be a POST with the player's form token
 * and the one-use action token from the offer's form. A link, a stale form or a repeated one is refused and changes nothing. The
 * change itself then runs in one player mutation, which locks the account and checks everything again.
 */
function twinrats_choose_white(string $op, string $baseLink): void {
	global $session;
	require_once("lib/player_mutation.php");
	resurrection_consume_action(twinrats_token_scope($op), twinrats_context($op, $baseLink, 'white'));
	try {
		$done = resurrection_player_mutation(function () use ($op) {
			return twinrats_do_white($op);
		});
	} catch (DomainException $error) {
		resurrection_event_refuse(409, "The white rat has gone and nothing was changed.", $baseLink);
	} catch (Throwable $error) {
		if (class_exists('\\Resurrection\\Http\\FailureLog')) \Resurrection\Http\FailureLog::record($error);
		resurrection_event_refuse(500, "The white rat could not be dealt with. Nothing was changed.", $baseLink);
	}
	switch ($op) {
	case 'pet':
		output("`7You crouch and hold out a knuckle. She sniffs it, then climbs into your palm and lets you stroke her back with one finger until she hums like a kettle. When she has had enough she hops down, squeaks twice, as if giving you a name, and slips into the leaves.`n");
		break;
	case 'feed':
		output("`7You pay for a heel of bread (`^%s gold`7) and crumble it onto the root. She eats every crumb, sits up, folds her paws and bows to you before she goes.`n", $done['gold']);
		break;
	case 'ration':
		output("`7You sit down on the moss and share your own ration with her, bite for bite. It costs you part of the day (`^%s forest %s`7), and she falls asleep against your boot before she has finished. When she wakes she squeaks her thanks and is gone.`n", $done['turns'], $done['turns'] === 1 ? translate_inline("fight") : translate_inline("fights"));
		break;
	case 'kick':
		output("`7You swing your boot. The little rat is thrown against the oak and drops in the moss, stunned. She staggers up, looks back at you once, and runs. A moment later, from deep in the wood, comes a long, low squeal of rage that is not hers.`n");
		if (twinrats_news()) addnews("`&%s`7 was seen kicking a small white rat in the forest.", $session['user']['name']);
		break;
	default:
		output("`7You keep your hands to yourself and walk on. Behind you the white rat goes back to washing her whiskers, and watches you out of sight.`n");
		break;
	}
}

/**
 * The change a choice on the white rat makes, run inside the player mutation. Under the account's lock it first checks again that
 * the player has not met her since the last dragon kill and has the gold or forest fights a meal costs. It then takes the payment,
 * remembers the choice in the preference treat and ends the event. Returns what was paid. Throws a DomainException when nothing
 * may be done.
 * @return array{gold: int, turns: int}
 */
function twinrats_do_white(string $op): array {
	global $session;
	if (!twinrats_white_ready()) throw new DomainException('Met already.');
	$paid = array('gold' => 0, 'turns' => 0);
	switch ($op) {
	case 'pet':
		$treat = 'petted';
		break;
	case 'feed':
		$cost = twinrats_int_setting('feedgold', 0, 10000);
		if ($cost < 1 || (int)$session['user']['gold'] < $cost) throw new DomainException('No gold.');
		$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
		$paid['gold'] = $cost;
		debuglog(sprintf('paid %d gold to feed a small white rat (The Twin Rats)', $cost));
		$treat = 'fed';
		break;
	case 'ration':
		$cost = twinrats_int_setting('feedturns', 0, 5);
		if ($cost < 1 || (int)$session['user']['turns'] < $cost) throw new DomainException('No forest fights.');
		$session['user']['turns'] = (int)$session['user']['turns'] - $cost;
		$paid['turns'] = $cost;
		$treat = 'fed';
		break;
	case 'kick':
		$treat = 'kicked';
		break;
	case 'leave':
		$treat = 'walked';
		break;
	default:
		throw new DomainException('Unknown choice.');
	}
	set_module_pref('treat', $treat, TWINRATS_MODULE);
	twinrats_close();
	return $paid;
}

/**
 * The black rat, Soot, visiting a player who has not kicked her twin. He answers once to what the player did (or did not do), in
 * one player mutation, and the event ends at once, so a reload has nothing to repeat.
 */
function twinrats_visit(string $baseLink): void {
	global $session;
	require_once("lib/player_mutation.php");
	$key = twinrats_key();
	try {
		$done = resurrection_player_mutation(function () use ($key) {
			return twinrats_do_visit($key);
		});
	} catch (DomainException $error) {
		resurrection_event_refuse(409, "The black rat has gone and nothing was changed.", $baseLink);
	} catch (Throwable $error) {
		if (class_exists('\\Resurrection\\Http\\FailureLog')) \Resurrection\Http\FailureLog::record($error);
		resurrection_event_refuse(500, "The black rat could not be dealt with. Nothing was changed.", $baseLink);
	}
	if ($key === 'none') {
		output("`7A rat as big as a hound sits in the middle of the track, black as a burnt log, with whiskers like knitting needles. He looks you up and down for a long, long time, as if weighing you against something. Then he lumbers into the bracken, and you are left with the odd feeling that you were asked a question and did not hear it.`n");
		return;
	}
	if ($key === 'walked') {
		output("`7A rat as big as a hound sits in the middle of the track, black as a burnt log. He looks at you, and you think of a small white rat that watched you walk past her. His whiskers twitch. He neither thanks you nor blames you; he stands aside to let you by, and watches you the whole way down the track.`n");
		return;
	}
	output("`7A rat as big as a hound sits in the middle of the track, black as a burnt log, with whiskers like knitting needles. You reach for your weapon, but he only bows his great head. Soot is the name the little white rat squeaked to you, and he has come to thank you.`n`n");
	if ($done['gold'] > 0) output("`7He noses a leather pouch out of the bracken at your feet: `^%s gold`7.`n", $done['gold']);
	if ($done['gems'] > 0) output("`7He drops something that glints in your hand: `5%s %s`7.`n", $done['gems'], $done['gems'] === 1 ? translate_inline("gem") : translate_inline("gems"));
	if ($done['blessing']) output("`7Then he breathes on you, a warm breath that smells of rain on hot stone, and you feel stronger. `&Soot's blessing is on you.`n");
	if (twinrats_news()) addnews($done['blessing'] ? "`&%s`7 was blessed by a great black rat in the forest." : "`&%s`7 was given a gift by a great black rat in the forest.", $session['user']['name']);
}

/**
 * Soot's answer to a player who has not been unkind, run inside the player mutation. The answer is recorded, because he gives each
 * answer only once until what the player did changes. Petting earns one reward, picked at random from the gold, a gem and the
 * blessing. Feeding earns the blessing plus either the gold or the gem. A reward the settings switch off is not picked. Returns
 * what was given. Throws a DomainException when this answer was already given or when the player is hunted instead.
 * @return array{gold: int, gems: int, blessing: bool}
 */
function twinrats_do_visit(string $key): array {
	global $session;
	if ($key !== twinrats_key() || $key === 'kicked' || twinrats_seen() === $key) throw new DomainException('Answered already.');
	$given = array('gold' => 0, 'gems' => 0, 'blessing' => false);
	if ($key === 'petted' || $key === 'fed') {
		$gifts = array('gem');
		if (twinrats_int_setting('rewardgold', 0, 500) > 0) $gifts[] = 'gold';
		$blessing = twinrats_bless_buff() !== null;
		if ($key === 'fed') {
			$picked = $blessing ? array('blessing') : array();
			$picked[] = $gifts[e_rand(0, count($gifts) - 1)];
		} else {
			$pool = $blessing ? array_merge($gifts, array('blessing')) : $gifts;
			$picked = array($pool[e_rand(0, count($pool) - 1)]);
		}
		foreach ($picked as $kind) {
			if ($kind === 'gold') {
				$given['gold'] = max(1, (int)$session['user']['level']) * twinrats_int_setting('rewardgold', 0, 500);
				$session['user']['gold'] = (int)$session['user']['gold'] + $given['gold'];
				debuglog(sprintf('was given %d gold by a great black rat (The Twin Rats)', $given['gold']));
			} elseif ($kind === 'gem') {
				$given['gems'] = 1;
				$session['user']['gems'] = (int)$session['user']['gems'] + 1;
				debuglog('was given 1 gem by a great black rat (The Twin Rats)');
			} else {
				apply_buff('twinrats-blessing', twinrats_bless_buff());
				$given['blessing'] = true;
			}
		}
	}
	set_module_pref('soot', $key, TWINRATS_MODULE);
	twinrats_close();
	return $given;
}

/** The blessing as a buff, or null when the settings give no rounds or no bonus. */
function twinrats_bless_buff(): ?array {
	$rounds = twinrats_int_setting('blessrounds', 0, 500);
	$bonus = twinrats_int_setting('blessbonus', 0, 100);
	if ($rounds < 1 || $bonus < 1) return null;
	return array('name' => "`&Soot's Blessing", 'rounds' => $rounds, 'wearoff' => "`&The warmth of Soot's blessing fades.",
		'atkmod' => 1 + $bonus / 100, 'defmod' => 1 + $bonus / 100, 'roundmsg' => "`&Soot's blessing steadies your hand.",
		'activate' => 'offense,defense', 'schema' => 'module-twinrats');
}

/** The curse as a buff, or null when the settings give no rounds or no penalty. */
function twinrats_curse_buff(): ?array {
	$rounds = twinrats_int_setting('curserounds', 0, 500);
	$penalty = twinrats_int_setting('cursepenalty', 0, 90);
	if ($rounds < 1 || $penalty < 1) return null;
	return array('name' => "`\$Soot's Curse", 'rounds' => $rounds, 'wearoff' => "`\$Soot's curse lifts from you at last.",
		'atkmod' => 1 - $penalty / 100, 'defmod' => 1 - $penalty / 100, 'roundmsg' => "`\$Soot's curse drags at your arms.",
		'activate' => 'offense,defense', 'schema' => 'module-twinrats');
}

/** Soot hunting a player who kicked his twin. This shows the offer of a fight or a run, or handles the choice made on it. */
function twinrats_hunt(string $baseLink): void {
	global $session;
	require_once("lib/http.php");
	if (twinrats_is_choice(array('face', 'flee'))) {
		twinrats_choose_black((string)httpget('op'), $baseLink);
		return;
	}
	// The offer. The event stays open until the player chooses, so reloading the page shows it again.
	$session['user']['specialinc'] = 'module:' . TWINRATS_MODULE;
	$session['user']['specialmisc'] = 'twinrats:black';
	output("`7The track ahead is blocked. A rat as big as a hound sits in it, black as a burnt log, with whiskers like knitting needles and yellow teeth as long as your fingers. Behind him, half hidden in the bracken, you see a small white rat with pink eyes, and you know where you have seen her before.`n`n");
	output("`7\"`\$You kicked my sister,`7\" says Soot, and his voice is a rasp like roots dragging over stone. \"`\$Now we shall see how you like it.`7\"`0`n`n");
	rawoutput(twinrats_form('face', $baseLink, 'black', translate_inline("Stand and fight"), true) . ' ' . twinrats_form('flee', $baseLink, 'black', translate_inline("Run for it")));
	addnav("Soot, the black rat");
	addnav("S?Stand and fight", $baseLink . "op=face");
	addnav("R?Run for it", $baseLink . "op=flee");
}

/** Handles a choice on the hunt: the tokens are checked first, then the change runs in one player mutation. */
function twinrats_choose_black(string $op, string $baseLink): void {
	global $session;
	require_once("lib/player_mutation.php");
	resurrection_consume_action(twinrats_token_scope($op), twinrats_context($op, $baseLink, 'black'));
	try {
		$done = resurrection_player_mutation(function () use ($op) {
			return twinrats_do_black($op);
		});
	} catch (DomainException $error) {
		resurrection_event_refuse(409, "The black rat has gone and nothing was changed.", $baseLink);
	} catch (Throwable $error) {
		if (class_exists('\\Resurrection\\Http\\FailureLog')) \Resurrection\Http\FailureLog::record($error);
		resurrection_event_refuse(500, "The black rat could not be dealt with. Nothing was changed.", $baseLink);
	}
	switch ($done) {
	case 'fight':
		output("`7You set your feet. Soot rises on his hind legs, which brings his head level with your chest, and bares his teeth. \"`\$Then it will be quick,`7\" he says, and comes for you.`0`n");
		addnav("Soot, the black rat");
		addnav("F?Fight Soot", "forest.php?op=fight");
		if (twinrats_news()) addnews("`&%s`7 stood and fought a great black rat in the forest.", $session['user']['name']);
		return;
	case 'escaped':
		output("`7You turn and run, and the roots seem to be on your side today. You hear him behind you for a long way, then not at all. He will find you again as long as the grudge lasts, but not before tomorrow.`n");
		return;
	case 'cursed':
		output("`7You turn and run, but a rat as big as a hound is faster than you thought. Something sharp catches your heel and you go down in the leaves. When you look up, Soot is sitting on your pack, and he is speaking low in an old and ugly tongue. A cold goes through you, and your arms feel heavy. `\$Soot's curse is on you.`0`n");
		if (twinrats_news()) addnews("`&%s`7 was cursed by a great black rat in the forest.", $session['user']['name']);
		return;
	default:
		output("`7You turn and run, but a rat as big as a hound is faster than you thought. He knocks you flat, puts one paw on your chest, looks at you for a long moment, and lets you up. He has had his say, it seems, but only for today.`n");
		return;
	}
}

/**
 * The change a choice on the hunt makes, run inside the player mutation. Soot hunts the player at most once a day. Standing to
 * fight stores a forest fight with him, which the game's own fight page runs. Running away succeeds with the chance set in
 * escapechance, and otherwise the curse is laid on the player. Returns "fight", "escaped", "cursed" or "mauled" (running away
 * failed and the settings give no curse). Throws a DomainException when the hunt is not on any more.
 */
function twinrats_do_black(string $op): string {
	if (twinrats_key() !== 'kicked' || ($op !== 'face' && $op !== 'flee')) throw new DomainException('Not hunted.');
	set_module_pref('hunted', 1, TWINRATS_MODULE);
	twinrats_close();
	if ($op === 'face') {
		if (twinrats_start_fight()) {
			debuglog('was caught by a great black rat and fought him (The Twin Rats)');
			return 'fight';
		}
		// The game has no creature to take his strength from, so he curses instead.
	} elseif (e_rand(1, 100) <= twinrats_int_setting('escapechance', 0, 100)) {
		return 'escaped';
	}
	$buff = twinrats_curse_buff();
	if ($buff === null) return 'mauled';
	apply_buff('twinrats-curse', $buff);
	debuglog('was cursed by a great black rat (The Twin Rats)');
	return 'cursed';
}

/**
 * Stores a forest fight with Soot in the player's account, the way the forest does for its own fights (type "forest"). He gets the
 * strength of a game creature of the player's level, toughened as the setting sootstrength says, with his own name and words and
 * no gold. The game's fight page (forest.php?op=fight) runs it, with the same rewards and losses as any forest fight. Returns false
 * when the game has no forest creature to take the strength from.
 */
function twinrats_start_fight(): bool {
	global $session;
	require_once("lib/forestoutcomes.php");
	$level = max(1, (int)$session['user']['level']);
	$table = db_prefix('creatures');
	// The base is a forest creature of the player's level (or the nearest one below it), with the game's own boost for dragon kills.
	$rows = db_query("SELECT * FROM $table WHERE forest=1 AND creatureattack>0 AND creaturelevel<=? ORDER BY creaturelevel DESC, RAND() LIMIT 1", true, array($level));
	if (count($rows) === 0) $rows = db_query("SELECT * FROM $table WHERE forest=1 AND creatureattack>0 ORDER BY creaturelevel, RAND() LIMIT 1");
	if (count($rows) === 0) return false;
	$base = $rows[0];
	$badguy = buffbadguy($base + array('playerstarthp' => $session['user']['hitpoints'], 'diddamage' => 0));
	// Then the setting sootstrength toughens him. At 100 percent, which is tuned so that a player with gear fit for their level wins
	// about four fights in five, he moves part of the way up to the creature of the next level (not above the game's highest) and
	// gets more hitpoints.
	$strength = twinrats_int_setting('sootstrength', 50, 200) / 100;
	$next = db_query("SELECT creaturehealth, creatureattack, creaturedefense FROM $table WHERE forest=1 AND creatureattack>0 AND creaturelevel=? ORDER BY creatureid LIMIT 1", true, array((int)$base['creaturelevel'] + 1));
	$lift = count($next) > 0 ? min(1, TWINRATS_SOOT_LIFT * $strength) : 0;
	if ($lift > 0) {
		$badguy['creatureattack'] = round($badguy['creatureattack'] + $lift * ($next[0]['creatureattack'] - $base['creatureattack']), 1);
		$badguy['creaturedefense'] = round($badguy['creaturedefense'] + $lift * ($next[0]['creaturedefense'] - $base['creaturedefense']), 1);
		$badguy['creaturehealth'] += $lift * ($next[0]['creaturehealth'] - $base['creaturehealth']);
	}
	$badguy['creaturehealth'] = max(1, (int)round($badguy['creaturehealth'] * (1 + TWINRATS_SOOT_HEALTH * $strength)));
	$badguy['creaturename'] = "Soot, the Black Rat";
	$badguy['creatureweapon'] = "yellow teeth";
	$badguy['creaturelose'] = "Soot sits down in the leaves and licks a paw. \"Well fought,\" he says. \"We are quits.\"";
	$badguy['creaturewin'] = "Soot sits on your chest, counts your ribs, and leaves you there to think it over.";
	$badguy['creaturegold'] = 0;
	// He is marked as Soot's so the fight's hooks recognise him, and given an ID no game creature has, so the fight page does not show
	// the stock creature's picture (the creatureportrait hook then gives him his own).
	$badguy['createdby'] = TWINRATS_FIGHT_MARK;
	$badguy['creatureid'] = TWINRATS_FIGHT_ID;
	$badguy['playerstarthp'] = $session['user']['hitpoints'];
	$badguy['diddamage'] = 0;
	$badguy['creaturemaxhealth'] = $badguy['creaturehealth'];
	$session['user']['badguy'] = createstring(array('enemies' => array($badguy), 'options' => array('type' => 'forest', 'encounter' => bin2hex(random_bytes(16)), 'search' => '')));
	return true;
}

/**
 * The battle-victory hook, called for every foe the player beats. When the foe is Soot (marked in his fight), the grudge is settled
 * and the player is left alone until the next dragon kill. Only a hunted player can have this fight.
 * @param array<string, mixed> $badguy
 * @return array<string, mixed>
 */
function twinrats_battle_victory(array $badguy): array {
	if (($badguy['createdby'] ?? '') !== TWINRATS_FIGHT_MARK || ($badguy['type'] ?? '') !== 'forest' || twinrats_treat() !== 'kicked') return $badguy;
	set_module_pref('treat', 'settled', TWINRATS_MODULE);
	output("`n`7Soot has had his fight. As far as he is concerned the matter of his sister is closed, and he will not trouble you again.`n");
	return $badguy;
}

/**
 * The creatureportrait hook. The fight page asks what kind of picture a foe with none of its own should get, and Soot is a beast.
 * @param array<string, mixed> $args
 * @return array<string, mixed>
 */
function twinrats_creature_portrait(array $args): array {
	if (is_array($args['creature'] ?? null) && ($args['creature']['createdby'] ?? '') === TWINRATS_FIGHT_MARK) {
		$args['type'] = 'beast';
		// His own picture, for a game that lets a module name one. A game that does not will simply ignore the key.
		$args['src'] = 'assets/twinrats/soot.webp';
	}
	return $args;
}

// ---------------------------------------------------------------------------------------------------------------------------
// The F.A.Q.

/**
 * The questions the Twin Rats add to the F.A.Q. (hook faq-entries). They are plain English data, which the game translates in the
 * module's schema, and the rules are read from the current settings. Nothing about a player is read, because visitors are asked too.
 */
function twinrats_faq_entries(): array {
	$entries = array();
	$entries[] = array('title' => "Who are the white rat and the black rat?", 'section' => 'Game play', 'order' => 0,
		'text' => "They are twins. Now and then, in the forest, a small white rat sits by the path, and later a great black rat, her twin, comes by. You may pet her, feed her, kick her or walk away, and he answers to what you did.");
	$entries[] = array('title' => "What does the black rat do?", 'section' => 'Game play', 'order' => 10,
		'text' => "Kindness is rewarded: if you petted her, he leaves a gift of gold or a gem or lays a blessing on you, and if you fed her, he gives you a blessing and one gift besides. If you walked away or never met her, he only looks you over and goes. If you kicked her, he hunts you: you may stand and fight him, or run, and if you do not get away, he curses you.");
	$gold = twinrats_int_setting('feedgold', 0, 10000);
	$turns = twinrats_int_setting('feedturns', 0, 5);
	$text = "A meal costs $gold gold, and sharing your own ration costs $turns forest " . ($turns === 1 ? "fight" : "fights") . ". A choice set to 0 is not offered.";
	$entries[] = array('title' => "What does it cost to feed the white rat?", 'section' => 'Money and items', 'order' => 20, 'text' => $text);
	$entries[] = array('title' => "How long do the rats remember?", 'section' => 'Game play', 'order' => 30,
		'text' => "Until you next slay the Green Dragon. Then both forget you, and the white rat may be met again. Until then the black rat hunts a player who kicked her once a day at most, and gives any other player his answer once. If you beat Soot in a fight, the grudge is settled and he leaves you alone until the dragon is dead.");
	return $entries;
}
