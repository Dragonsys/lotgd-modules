<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
The Rune Stones: the functions of the module runestones. Load them with
    require_once("modules/lib/runestones.php");
Every function starts with runestones_. The module has twenty unique rune stones, two of them cursed. A stone is found at a
spring (a forest and a travel special event). Each stone belongs to one player at a time and gives that player a small bonus
(the cursed ones a penalty) every new day. Who holds which stone is kept in the module's object preferences: the object type
is "stones", there is one row per stone, and the setting "owner" holds the holder's account ID (0 while the stone lies in the
spring). README.md describes the rules.
*/

/** The module's name, which the game files its settings and preferences under. */
const RUNESTONES_MODULE = 'runestones';
/** The number of stones. They are numbered 1 to RUNESTONES_COUNT. */
const RUNESTONES_COUNT = 20;
/** The object type under which the module keeps who holds each stone. */
const RUNESTONES_OBJTYPE = 'stones';
/**
 * The chances the module registers for its two events. The collect-events hook tells the forest event from the travel event
 * by them. The chance that counts is the forestchance or travelchance setting.
 */
const RUNESTONES_FOREST_MARK = 10;
const RUNESTONES_TRAVEL_MARK = 20;
/** The name of the buff a stone gives for the day. */
const RUNESTONES_BUFF = 'runestone';

/** Text safe for a page of HTML. */
function runestones_h(string $text): string {
	return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** True while this request is showing the module's page or event, so the scene hook knows to add the module's banner. */
function runestones_scene(?bool $set = null): bool {
	static $on = false;
	if ($set !== null) $on = $set;
	return $on;
}

/** A whole number setting kept between $min and $max. */
function runestones_int_setting(string $name, int $min, int $max): int {
	return max($min, min($max, (int)get_module_setting($name, RUNESTONES_MODULE)));
}

/** True when a yes/no setting is on. */
function runestones_flag(string $name): bool {
	return (int)get_module_setting($name, RUNESTONES_MODULE) === 1;
}

// ---------------------------------------------------------------------------------------------------------------------------
// The stones.

/**
 * What every stone looks like at the spring, whatever it is. A player sees only this before taking a stone: the name, the look
 * and the effect of a stone are for the player who has taken it.
 */
const RUNESTONES_SPRING_LOOK = "a smooth grey stone with a rune cut into it";

/**
 * The twenty stones. Each has a name, a look (both shown only once the stone is taken) and an effect, which is a kind plus its
 * numbers. runestones_plan() turns the effect into what a new day gives, and runestones_describe() into the text the holder reads.
 * All text is English and goes through the game's translation. Stones 19 and 20 are the cursed ones.
 *
 * The kinds are: fights (a number of forest fights), fightchance (the same, one new day in "in"), pvp (player fights), gold (a
 * base plus an amount per level), goldchance (an amount per level, one new day in "in"), gem (a gem, one new day in "in"),
 * charm (a point of charm, one new day in "in"), exp (experience: a base plus an amount per level), hp (extra hitpoints for the
 * day: a share of the maximum plus an amount per level) and buff (a buff for the day's fights, with "say" holding the sentence
 * that describes it). The two curses are cursefight (loses forest fights) and cursehp (loses a share of the hitpoints). The
 * settings giftstrength and cursestrength scale the amounts but never the chances.
 *
 * @return array<int, array{name: string, look: string, cursed: bool, effect: array<string, mixed>}>
 */
function runestones_catalog(): array {
	static $catalog = null;
	if ($catalog !== null) return $catalog;
	$buff = fn (string $name, string $say, array $fields) => array('kind' => 'buff', 'say' => $say, 'buff' => array_merge(array('name' => $name, 'rounds' => 200, 'wearoff' => "`&The rune's strength fades.`0", 'schema' => 'module-runestones'), $fields));
	$catalog = array(
		1 => array('name' => "Rune of the Oak", 'look' => "a brown stone with a ring of bark cut into it", 'cursed' => false,
			'effect' => array('kind' => 'fights', 'n' => 1)),
		2 => array('name' => "Rune of the Hawk", 'look' => "a pale grey stone with a feather scratched across it", 'cursed' => false,
			'effect' => array('kind' => 'pvp', 'n' => 1)),
		3 => array('name' => "Rune of the Coin", 'look' => "a flat yellow stone that rings like metal when you flick it", 'cursed' => false,
			'effect' => array('kind' => 'gold', 'base' => 20, 'per' => 5)),
		4 => array('name' => "Rune of the Glint", 'look' => "a clear stone with a speck of green deep inside", 'cursed' => false,
			'effect' => array('kind' => 'gem', 'in' => 8)),
		5 => array('name' => "Rune of the Rose", 'look' => "a pink stone, warm in the hand and faintly sweet-smelling", 'cursed' => false,
			'effect' => array('kind' => 'charm', 'in' => 4)),
		6 => array('name' => "Rune of the Scholar", 'look' => "a smooth black stone covered in tiny, careful letters", 'cursed' => false,
			'effect' => array('kind' => 'exp', 'base' => 5, 'per' => 5)),
		7 => array('name' => "Rune of the Boar", 'look' => "a rough red stone with two tusks scratched into it", 'cursed' => false,
			'effect' => $buff("`^Rune of the Boar`0", "Your attacks hit %s%% harder in today's fights.", array('atkmod' => 1.05, 'roundmsg' => "`^The Rune of the Boar`0 pushes your blows home.`0"))),
		8 => array('name' => "Rune of the Tortoise", 'look' => "a domed green stone with a pattern like a shell", 'cursed' => false,
			'effect' => $buff("`^Rune of the Tortoise`0", "Your defense is %s%% better in today's fights.", array('defmod' => 1.05, 'roundmsg' => "`^The Rune of the Tortoise`0 turns a blow aside.`0"))),
		9 => array('name' => "Rune of the Wolf", 'look' => "a grey stone with a paw print worn into one side", 'cursed' => false,
			'effect' => $buff("`^Rune of the Wolf`0", "Your attack and your defense are both %s%% better in today's fights.", array('atkmod' => 1.03, 'defmod' => 1.03, 'roundmsg' => "`^The Rune of the Wolf`0 sharpens your senses.`0"))),
		10 => array('name' => "Rune of the Moss", 'look' => "a soft stone, damp to the touch and furred with moss", 'cursed' => false,
			'effect' => $buff("`^Rune of the Moss`0", "You heal %s hitpoints in every round of today's fights.", array('regen' => 2, 'effectmsg' => "`^The Rune of the Moss`0 knits your wounds for {damage} hitpoints.`0", 'effectnodmgmsg' => "`^The Rune of the Moss`0 has nothing to mend.`0"))),
		11 => array('name' => "Rune of the Bear", 'look' => "a heavy brown stone, as broad as a paw", 'cursed' => false,
			'effect' => array('kind' => 'hp', 'pct' => 10, 'per' => 0)),
		12 => array('name' => "Rune of the Raven", 'look' => "a black stone that gives back no light", 'cursed' => false,
			'effect' => $buff("`^Rune of the Raven`0", "Your enemies' blows are %s%% weaker in today's fights.", array('badguydmgmod' => 0.95, 'roundmsg' => "`^The Rune of the Raven`0 dulls the blow.`0"))),
		13 => array('name' => "Rune of the Ember", 'look' => "an orange stone with a glow at its heart", 'cursed' => false,
			'effect' => $buff("`^Rune of the Ember`0", "Your enemies take back %s%% of the damage they do to you in today's fights.", array('damageshield' => 0.1, 'effectmsg' => "`^The Rune of the Ember`0 scorches your enemy for {damage} damage.`0", 'effectnodmgmsg' => "`^The Rune of the Ember`0 flickers.`0"))),
		14 => array('name' => "Rune of the Dawn", 'look' => "a stone the colour of a morning sky, cool and bright", 'cursed' => false,
			'effect' => array('kind' => 'hp', 'pct' => 0, 'per' => 2)),
		15 => array('name' => "Rune of the Tide", 'look' => "a wet-looking blue stone that is never quite dry", 'cursed' => false,
			'effect' => array('kind' => 'goldchance', 'in' => 2, 'per' => 10)),
		16 => array('name' => "Rune of the Lantern", 'look' => "a pale stone that seems to hold a small light", 'cursed' => false,
			'effect' => array('kind' => 'fightchance', 'in' => 2, 'n' => 1)),
		17 => array('name' => "Rune of the Hearth", 'look' => "a squat stone, always as warm as a hand", 'cursed' => false,
			'effect' => $buff("`^Rune of the Hearth`0", "You heal %s hitpoints in each of the first 10 rounds of today's fights.", array('regen' => 3, 'rounds' => 10, 'effectmsg' => "`^The Rune of the Hearth`0 warms you for {damage} hitpoints.`0", 'effectnodmgmsg' => "`^The Rune of the Hearth`0 has nothing to mend.`0"))),
		18 => array('name' => "Rune of the Gale", 'look' => "a thin white stone that whistles faintly in the wind", 'cursed' => false,
			'effect' => array('kind' => 'fightchance', 'in' => 3, 'n' => 2)),
		19 => array('name' => "Rune of the Willow", 'look' => "a long grey stone with a pale green vein running through it", 'cursed' => true,
			'effect' => array('kind' => 'cursefight', 'n' => 1)),
		20 => array('name' => "Rune of the Thistle", 'look' => "a speckled grey-violet stone with a rough, uneven surface", 'cursed' => true,
			'effect' => array('kind' => 'cursehp', 'pct' => 10)),
	);
	return $catalog;
}

/** The stone's entry, or null when there is no such stone. */
function runestones_stone(int $id): ?array {
	return runestones_catalog()[$id] ?? null;
}

/** True when the stone is one of the two cursed stones. */
function runestones_cursed(int $id): bool {
	return (bool)(runestones_stone($id)['cursed'] ?? false);
}

/** The stone's name with its colour code, ready for output (translated). */
function runestones_name(int $id): string {
	$stone = runestones_stone($id);
	return $stone === null ? '' : translate_inline($stone['name']);
}

// ---------------------------------------------------------------------------------------------------------------------------
// Who holds which stone.

/** Makes sure the twenty rows exist (a stone with no holder has the owner 0). It is safe to run again and never changes a holder. */
function runestones_ensure_rows(): void {
	for ($id = 1; $id <= RUNESTONES_COUNT; $id++) {
		db_query("INSERT IGNORE INTO " . db_prefix("module_objprefs") . " (modulename,objtype,setting,objid,value) VALUES (?,?,?,?,?)", true,
			array(RUNESTONES_MODULE, RUNESTONES_OBJTYPE, 'owner', $id, '0'));
	}
}

/**
 * The holder of each stone, read fresh from the database every time (never from a cache, so a second player in the same request
 * is seen): stone number => account ID, 0 while the stone lies in the spring.
 * @return array<int, int>
 */
function runestones_owners(): array {
	$owners = array();
	for ($id = 1; $id <= RUNESTONES_COUNT; $id++) $owners[$id] = 0;
	foreach (db_query("SELECT objid,value FROM " . db_prefix("module_objprefs") . " WHERE modulename=? AND objtype=? AND setting=?", true,
			array(RUNESTONES_MODULE, RUNESTONES_OBJTYPE, 'owner')) as $row) {
		$id = (int)$row['objid'];
		if ($id >= 1 && $id <= RUNESTONES_COUNT) $owners[$id] = max(0, (int)$row['value']);
	}
	return $owners;
}

/** The stone this player holds, 0 for none. A player holds at most one; if the rows ever showed two, the lowest number counts. */
function runestones_stone_of(int $acctid): int {
	if ($acctid < 1) return 0;
	foreach (runestones_owners() as $id => $owner) {
		if ($owner === $acctid) return $id;
	}
	return 0;
}

/**
 * Gives a stone to a player if it lies in the spring. One statement changes the row only while its holder is still 0, so two
 * players who reach for the same stone at the same moment cannot both get it. Returns whether this player got it.
 */
function runestones_claim(int $id, int $acctid): bool {
	if ($id < 1 || $id > RUNESTONES_COUNT || $acctid < 1) return false;
	runestones_ensure_rows();
	db_query("UPDATE " . db_prefix("module_objprefs") . " SET value=? WHERE modulename=? AND objtype=? AND setting=? AND objid=? AND value=?", true,
		array((string)$acctid, RUNESTONES_MODULE, RUNESTONES_OBJTYPE, 'owner', $id, '0'));
	return db_affected_rows() === 1;
}

/** Puts a stone back in the spring if this player holds it. Returns whether it was theirs. */
function runestones_release(int $id, int $acctid): bool {
	if ($id < 1 || $id > RUNESTONES_COUNT || $acctid < 1) return false;
	db_query("UPDATE " . db_prefix("module_objprefs") . " SET value=? WHERE modulename=? AND objtype=? AND setting=? AND objid=? AND value=?", true,
		array('0', RUNESTONES_MODULE, RUNESTONES_OBJTYPE, 'owner', $id, (string)$acctid));
	return db_affected_rows() === 1;
}

/** Puts every stone this player holds back in the spring; returns the stones' numbers. */
function runestones_release_player(int $acctid): array {
	$released = array();
	if ($acctid < 1) return $released;
	foreach (runestones_owners() as $id => $owner) {
		if ($owner === $acctid && runestones_release($id, $acctid)) $released[] = $id;
	}
	return $released;
}

/** Puts all the stones back in the spring (a game reset). */
function runestones_release_all(): void {
	db_query("UPDATE " . db_prefix("module_objprefs") . " SET value=? WHERE modulename=? AND objtype=? AND setting=?", true,
		array('0', RUNESTONES_MODULE, RUNESTONES_OBJTYPE, 'owner'));
	db_query("DELETE FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND setting=?", true, array(RUNESTONES_MODULE, 'days'));
}

/**
 * Puts back in the spring the stones whose holder is gone (the account no longer exists) or has not played for as many days as the
 * setting idledays says (0 turns that off). It runs whenever the stones are looked at and on every new day, so no stone stays with
 * somebody who is not there. Returns the stones' numbers.
 * @return list<int>
 */
function runestones_sweep(): array {
	$idle = runestones_int_setting('idledays', 0, 3650);
	$cutoff = $idle > 0 ? time() - $idle * 86400 : 0;
	$returned = array();
	$rows = db_query("SELECT o.objid, o.value, a.acctid, a.laston FROM " . db_prefix("module_objprefs") . " o LEFT JOIN " . db_prefix("accounts")
		. " a ON a.acctid=CAST(o.value AS UNSIGNED) WHERE o.modulename=? AND o.objtype=? AND o.setting=? AND o.value<>?", true,
		array(RUNESTONES_MODULE, RUNESTONES_OBJTYPE, 'owner', '0'));
	foreach ($rows as $row) {
		$id = (int)$row['objid'];
		$holder = (int)$row['value'];
		$gone = $row['acctid'] === null;
		$last = $gone ? false : strtotime((string)$row['laston']);
		if (!$gone && !($cutoff > 0 && $last !== false && $last > 0 && $last < $cutoff)) continue;
		if (runestones_release($id, $holder)) {
			$returned[] = $id;
			if (!$gone) set_module_pref('days', 0, RUNESTONES_MODULE, $holder);
		}
	}
	return $returned;
}

/** The name of the player with this account, as the game shows it ("" when there is no such player). */
function runestones_player_name(int $acctid): string {
	$rows = db_query("SELECT name FROM " . db_prefix("accounts") . " WHERE acctid=?", true, array($acctid));
	return count($rows) === 1 ? (string)$rows[0]['name'] : '';
}

// ---------------------------------------------------------------------------------------------------------------------------
// The rules in the settings.

/** The new days a cursed stone stays with its holder before it slips back into the spring (0 for no end). */
function runestones_curse_days(): int {
	return runestones_int_setting('cursedays', 0, 365);
}

/** The gold per level of the player that buys a cursed stone off at the spring (0 means it cannot be bought off). */
function runestones_curse_price_per_level(): int {
	return runestones_int_setting('curseprice', 0, 10000);
}

/** The gold it costs this player to get rid of a cursed stone at the spring. */
function runestones_curse_price(int $level): int {
	return runestones_curse_price_per_level() * max(1, $level);
}

/** How many times a player may find the spring in a new day (0 means no limit). */
function runestones_per_day(): int {
	return runestones_int_setting('perday', 0, 20);
}

// ---------------------------------------------------------------------------------------------------------------------------
// What a new day gives.

/** How strong a stone's gift or curse is, in percent: the setting giftstrength for a good stone, cursestrength for a cursed one. */
function runestones_strength(int $id): int {
	return runestones_int_setting(runestones_cursed($id) ? 'cursestrength' : 'giftstrength', 0, 300);
}

/** An amount scaled by a strength in percent and rounded to a whole number (a half rounds up). */
function runestones_scale(float $value, int $strength): int {
	return (int)round($value * $strength / 100);
}

/** A small number as a word ("one", "two", up to ten), else as digits. */
function runestones_num(int $n): string {
	$words = array(1 => 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten');
	return $words[$n] ?? (string)$n;
}

/**
 * A buff with its amounts scaled by a strength in percent. The attack, defense and enemy damage multipliers move away from 1 in
 * proportion, while the damage shield and the regeneration are scaled directly. Returns null when the strength leaves nothing of the buff.
 * @param array<string, mixed> $buff
 * @return ?array<string, mixed>
 */
function runestones_scaled_buff(array $buff, int $strength): ?array {
	foreach (array('atkmod', 'defmod', 'badguydmgmod') as $field) {
		if (isset($buff[$field])) $buff[$field] = round(1 + ((float)$buff[$field] - 1) * $strength / 100, 4);
	}
	if (isset($buff['damageshield'])) $buff['damageshield'] = round((float)$buff['damageshield'] * $strength / 100, 4);
	if (isset($buff['regen'])) $buff['regen'] = (int)round((float)$buff['regen'] * $strength / 100);
	return runestones_buff_shown($buff) > 0 ? $buff : null;
}

/** The number a buff's sentence shows: the percent (or the hitpoints of the regeneration) of its main effect. */
function runestones_buff_shown(array $buff): int {
	foreach (array('atkmod', 'defmod', 'badguydmgmod') as $field) {
		if (isset($buff[$field])) return (int)round(abs((float)$buff[$field] - 1) * 100);
	}
	if (isset($buff['damageshield'])) return (int)round((float)$buff['damageshield'] * 100);
	return (int)($buff['regen'] ?? 0);
}

/**
 * What a stone gives on a new day, worked out without changing anything. The result holds the fights, player fights, gold, gems,
 * charm, experience and hitpoints to add (or take away, as a negative number), the buff to apply (or null) and the line the
 * player reads. $roll is called with N and answers true one time in N; the new day hook passes a draw of the game's random
 * numbers. The amounts are scaled by $strength in percent (by default the setting giftstrength, or cursestrength for a cursed
 * stone) and rounded, and an amount that rounds to nothing gives nothing. The chance of a gift is never scaled.
 *
 * @param callable(int): bool $roll
 * @return array{fights: int, pvp: int, gold: int, gems: int, charm: int, exp: int, hp: int, buff: ?array<string, mixed>, line: string}
 */
function runestones_plan(int $id, int $level, int $maxhp, callable $roll, ?int $strength = null): array {
	$plan = array('fights' => 0, 'pvp' => 0, 'gold' => 0, 'gems' => 0, 'charm' => 0, 'exp' => 0, 'hp' => 0, 'buff' => null, 'line' => '');
	$stone = runestones_stone($id);
	if ($stone === null) return $plan;
	$e = $stone['effect'];
	$level = max(1, $level);
	$s = max(0, $strength ?? runestones_strength($id));
	$quiet = "`7Nothing happens today.`0";
	$dormant = "`7It stays dormant today.`0";
	switch ($e['kind']) {
	case 'fights':
	case 'fightchance':
		if ($e['kind'] === 'fightchance' && !$roll((int)$e['in'])) { $plan['line'] = $quiet; break; }
		$plan['fights'] = runestones_scale((float)$e['n'], $s);
		$plan['line'] = $plan['fights'] > 0 ? "`@It gives you `^" . $plan['fights'] . "`@ more forest " . ($plan['fights'] === 1 ? "fight" : "fights") . " for today!`0" : $dormant;
		break;
	case 'pvp':
		$plan['pvp'] = runestones_scale((float)$e['n'], $s);
		$plan['line'] = $plan['pvp'] > 0 ? "`@It gives you `^" . $plan['pvp'] . "`@ more player " . ($plan['pvp'] === 1 ? "fight" : "fights") . " for today!`0" : $dormant;
		break;
	case 'gold':
	case 'goldchance':
		if ($e['kind'] === 'goldchance' && !$roll((int)$e['in'])) { $plan['line'] = $quiet; break; }
		$plan['gold'] = runestones_scale((float)($e['base'] ?? 0) + (float)$e['per'] * $level, $s);
		$plan['line'] = $plan['gold'] > 0 ? "`@It leaves `^" . $plan['gold'] . "`@ gold in your hand!`0" : $dormant;
		break;
	case 'gem':
		if (!$roll((int)$e['in'])) { $plan['line'] = $quiet; break; }
		$plan['gems'] = runestones_scale(1, $s);
		$plan['line'] = $plan['gems'] > 0 ? "`@It leaves " . ($plan['gems'] === 1 ? "a `%gem" : "`^" . $plan['gems'] . " `%gems") . "`@ in your hand!`0" : $dormant;
		break;
	case 'charm':
		if (!$roll((int)$e['in'])) { $plan['line'] = $quiet; break; }
		$plan['charm'] = runestones_scale(1, $s);
		$plan['line'] = $plan['charm'] > 0 ? "`@You feel `%more charming`@ today!`0" : $dormant;
		break;
	case 'exp':
		$plan['exp'] = runestones_scale((float)$e['base'] + (float)$e['per'] * $level, $s);
		$plan['line'] = $plan['exp'] > 0 ? "`@You feel wiser: `^" . $plan['exp'] . "`@ experience!`0" : $dormant;
		break;
	case 'hp':
		$plan['hp'] = runestones_scale($maxhp * (float)$e['pct'] / 100 + (float)$e['per'] * $level, $s);
		$plan['line'] = $plan['hp'] > 0 ? "`@You feel sturdier: `^" . $plan['hp'] . "`@ more hitpoints for today!`0" : $dormant;
		break;
	case 'buff':
		$plan['buff'] = runestones_scaled_buff($e['buff'], $s);
		$plan['line'] = $plan['buff'] !== null ? "`@" . sprintf($e['say'], runestones_buff_shown($plan['buff'])) . "`0" : $dormant;
		break;
	case 'cursefight':
		$plan['fights'] = -runestones_scale((float)$e['n'], $s);
		$plan['line'] = $plan['fights'] < 0 ? "`\$Its curse costs you `^" . (-$plan['fights']) . "`\$ forest " . ($plan['fights'] === -1 ? "fight" : "fights") . " today.`0" : $dormant;
		break;
	case 'cursehp':
		$plan['hp'] = -runestones_scale($maxhp * (float)$e['pct'] / 100, $s);
		$plan['line'] = $plan['hp'] < 0 ? "`\$Its curse drains `^" . (-$plan['hp']) . "`\$ of your hitpoints today.`0" : $dormant;
		break;
	}
	return $plan;
}

/**
 * What a stone does, as a sentence for its holder. It uses the amounts for this player's level and hitpoints and the strength set
 * in the settings, and it names the chances. It is shown once the stone is taken, never before.
 */
function runestones_describe(int $id, int $level, int $maxhp, ?int $strength = null): string {
	$stone = runestones_stone($id);
	if ($stone === null) return '';
	$e = $stone['effect'];
	$plan = runestones_plan($id, $level, $maxhp, fn (int $in): bool => true, $strength);
	$amount = abs($plan['fights']) + $plan['pvp'] + $plan['gold'] + $plan['gems'] + $plan['charm'] + $plan['exp'] + abs($plan['hp']) + ($plan['buff'] !== null ? 1 : 0);
	if ($amount === 0) return $stone['cursed'] ? "Cursed, but the game's settings leave its curse with no strength." : "With the game's current settings, this stone has no power.";
	$fights = fn (int $n) => runestones_num($n) . " more forest " . ($n === 1 ? "fight" : "fights");
	switch ($e['kind']) {
	case 'fights': return ucfirst($fights($plan['fights'])) . " each new day.";
	case 'fightchance': return "One new day in " . $e['in'] . ", " . $fights($plan['fights']) . ".";
	case 'pvp': return ucfirst(runestones_num($plan['pvp'])) . " more player " . ($plan['pvp'] === 1 ? "fight" : "fights") . " each new day.";
	case 'gold': return $plan['gold'] . " gold each new day at your level, and more as you level up.";
	case 'goldchance': return "One new day in " . $e['in'] . ", " . $plan['gold'] . " gold at your level.";
	case 'gem': return "One new day in " . $e['in'] . ", " . ($plan['gems'] === 1 ? "a gem" : runestones_num($plan['gems']) . " gems") . ".";
	case 'charm': return "One new day in " . $e['in'] . ", " . ($plan['charm'] === 1 ? "a point of charm" : runestones_num($plan['charm']) . " points of charm") . ".";
	case 'exp': return $plan['exp'] . " experience each new day at your level.";
	case 'hp': return "You start each new day with " . $plan['hp'] . " more hitpoints.";
	case 'buff': return sprintf($e['say'], runestones_buff_shown($plan['buff']));
	case 'cursefight': return "Cursed: " . runestones_num(-$plan['fights']) . " forest " . ($plan['fights'] === -1 ? "fight" : "fights") . " fewer each new day.";
	case 'cursehp': return "Cursed: you start each new day with " . (-$plan['hp']) . " fewer hitpoints.";
	}
	return '';
}

/** The note of what a stone did to the day's forest fights, for the game's record of the day's turns. */
function runestones_turns_note(array $plan): string {
	if ($plan['fights'] === 0) return '';
	return ", Rune: " . ($plan['fights'] > 0 ? '+' : '') . $plan['fights'];
}

/**
 * The newday hook. It gives the holder the stone's bonus (or the cursed stone's penalty), counts the day, and lets a cursed stone go
 * when its time is up. Ramius's early resurrection (the argument resurrection is 'true') is not a new day. The day's finds start again.
 * @param array<string, mixed> $args
 * @return array<string, mixed>
 */
function runestones_newday(array $args): array {
	global $session;
	if (($args['resurrection'] ?? '') === 'true' || empty($session['user']['acctid'])) return $args;
	$me = (int)$session['user']['acctid'];
	if ((int)get_module_pref('finds', RUNESTONES_MODULE) !== 0) set_module_pref('finds', 0, RUNESTONES_MODULE);
	runestones_sweep();
	$id = runestones_stone_of($me);
	if ($id < 1) return $args;
	$stone = runestones_stone($id);
	$plan = runestones_plan($id, (int)$session['user']['level'], (int)$session['user']['maxhitpoints'], fn (int $in): bool => $in <= 1 || e_rand(1, $in) === 1);
	output("`n`7The `&%s`7 in your pack stirs as the day begins. ", runestones_name($id));
	output_notl("%s`n", translate_inline($plan['line']));
	if ($plan['fights'] !== 0) {
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] + $plan['fights']);
		$args['turnstoday'] = (string)($args['turnstoday'] ?? '') . runestones_turns_note($plan);
	}
	if ($plan['pvp'] !== 0) $session['user']['playerfights'] = max(0, (int)$session['user']['playerfights'] + $plan['pvp']);
	if ($plan['gold'] !== 0) {
		$session['user']['gold'] = max(0, (int)$session['user']['gold'] + $plan['gold']);
		debuglog("received " . $plan['gold'] . " gold from the " . $stone['name'], false, false, 'runestone', $plan['gold']);
	}
	if ($plan['gems'] !== 0) {
		$session['user']['gems'] = max(0, (int)$session['user']['gems'] + $plan['gems']);
		debuglog("received " . $plan['gems'] . " gem from the " . $stone['name'], false, false, 'runestone', $plan['gems']);
	}
	if ($plan['charm'] !== 0) $session['user']['charm'] = max(0, (int)$session['user']['charm'] + $plan['charm']);
	if ($plan['exp'] !== 0) $session['user']['experience'] = max(0, (int)$session['user']['experience'] + $plan['exp']);
	if ($plan['hp'] !== 0) $session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] + $plan['hp']);
	if ($plan['buff'] !== null) apply_buff(RUNESTONES_BUFF, $plan['buff']);
	$days = max(0, (int)get_module_pref('days', RUNESTONES_MODULE)) + 1;
	set_module_pref('days', $days, RUNESTONES_MODULE);
	$limit = runestones_curse_days();
	if ($stone['cursed'] && $limit > 0 && $days >= $limit) {
		runestones_release($id, $me);
		set_module_pref('days', 0, RUNESTONES_MODULE);
		output("`7The curse has run its course. The stone goes cold and slips out of your pack, and it rolls away toward the spring.`0`n");
	} elseif ($stone['cursed'] && $limit > 0) {
		output("`7The curse will hold for `^%s`7 more new %s.`0`n", $limit - $days, translate_inline($limit - $days === 1 ? "day" : "days"));
	}
	return $args;
}

/** The dragonkill hook. With the setting dkreturn on, the killer's stone goes back to the spring. */
function runestones_dragonkill(): void {
	global $session;
	if (!runestones_flag('dkreturn') || empty($session['user']['acctid'])) return;
	$me = (int)$session['user']['acctid'];
	$id = runestones_stone_of($me);
	if ($id < 1 || !runestones_release($id, $me)) return;
	set_module_pref('days', 0, RUNESTONES_MODULE);
	strip_buff(RUNESTONES_BUFF);
	output("`n`7With the Green Dragon dead, the `&%s`7 in your pack goes dull and slips out of your hand. It rolls away, and it will turn up in the spring again.`0`n", runestones_name($id));
}

// ---------------------------------------------------------------------------------------------------------------------------
// The chance of the event (hook collect-events).

/**
 * True when this player may find the spring now: signed in, alive and under the day's limit of finds (the setting perday).
 */
function runestones_find_possible(): bool {
	global $session;
	if (empty($session['user']['acctid']) || empty($session['user']['alive'])) return false;
	$limit = runestones_per_day();
	return $limit < 1 || (int)get_module_pref('finds', RUNESTONES_MODULE) < $limit;
}

/**
 * The collect-events hook. On every draw it gives the module's event the chance from its setting (forestchance or travelchance),
 * or 0 when the player has already found the spring as often as the setting perday allows today. It then recalculates each
 * event's share of the draw, as the game's module_collect_events() does. The game takes only a plain number as an event's chance,
 * so the setting cannot be the registered chance.
 * @param array<int, mixed> $events
 * @return array<int, mixed>
 */
function runestones_collect_events(array $events): array {
	global $session;
	if (empty($session['user']['acctid'])) return $events;
	$changed = false;
	$possible = null;
	foreach ($events as $index => $event) {
		if (!is_array($event) || ($event['modulename'] ?? '') !== RUNESTONES_MODULE || (float)($event['rawchance'] ?? 0) <= 0) continue;
		$mark = (int)round((float)$event['rawchance']);
		if ($mark === RUNESTONES_FOREST_MARK) $setting = 'forestchance';
		elseif ($mark === RUNESTONES_TRAVEL_MARK) $setting = 'travelchance';
		else continue;
		if ($possible === null) $possible = runestones_find_possible();
		$events[$index]['rawchance'] = $possible ? runestones_int_setting($setting, 0, 100) : 0;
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
// The event: the spring.

/**
 * The stone the spring shows this player. It is kept in the player's specialmisc as "runestones:<number>" while the event is open,
 * so a reloaded page or a choice made on it is about the same stone. If the kept number is not a stone, or is the player's own
 * stone (or, for a player with a cursed stone, is not that stone), a new one is drawn. A new draw counts as a find of the day.
 * A player who holds a cursed stone is shown that stone, because the spring is where it can be got rid of.
 */
function runestones_shown(int $mine): int {
	global $session;
	$wanted = $mine > 0 && runestones_cursed($mine) ? $mine : 0;
	if (preg_match('/\Arunestones:([0-9]{1,3})\z/', (string)($session['user']['specialmisc'] ?? ''), $found) === 1) {
		$id = (int)$found[1];
		if ($id >= 1 && $id <= RUNESTONES_COUNT && ($wanted > 0 ? $id === $wanted : $id !== $mine)) return $id;
	}
	if ($wanted > 0) {
		$id = $wanted;
	} else {
		$ids = array();
		for ($n = 1; $n <= RUNESTONES_COUNT; $n++) {
			if ($n !== $mine) $ids[] = $n;
		}
		$id = (int)$ids[e_rand(0, count($ids) - 1)];
	}
	$session['user']['specialmisc'] = 'runestones:' . $id;
	set_module_pref('finds', max(0, (int)get_module_pref('finds', RUNESTONES_MODULE)) + 1, RUNESTONES_MODULE);
	return $id;
}

/** The name of the one-use action token for a choice ("take", "cast" or "leave"). */
function runestones_token_scope(string $op): string {
	return "runestones-" . $op;
}

/** What that token is tied to: the player, the choice, where the event runs, the stone the player holds and the stone shown. */
function runestones_token_context(string $op, string $baseLink, int $stone, int $mine): string {
	global $session;
	return hash('sha256', json_encode(array((int)($session['user']['acctid'] ?? 0), $op, $baseLink, $stone, $mine), JSON_THROW_ON_ERROR));
}

/** The form with the button for one choice. It is a POST carrying the game's form token and the one-use action token. */
function runestones_form(string $op, string $baseLink, int $stone, int $mine, string $label, bool $primary): string {
	$url = $baseLink . "op=" . $op;
	addnav("", $url);
	return '<form method="POST" action="' . runestones_h($url) . '"' . resurrection_presentation('inline-form') . '>'
		. resurrection_action_fields(runestones_token_scope($op), runestones_token_context($op, $baseLink, $stone, $mine))
		. resurrection_nav_marker($url) . '<button class="' . resurrection_button_class($primary) . '">' . runestones_h($label) . '</button></form>';
}

/** Ends the event: nothing is open any more. */
function runestones_close(): void {
	global $session;
	$session['user']['specialinc'] = '';
	$session['user']['specialmisc'] = '';
}

/** The event. $type is "forest" or "travel" and $baseLink is the address the game runs it under; the module's _runevent() passes both. */
function runestones_event(string $type, string $baseLink): void {
	global $session;
	require_once("lib/http.php");
	require_once("lib/player_mutation.php");
	runestones_scene(true);
	runestones_sweep();
	$me = (int)($session['user']['acctid'] ?? 0);
	$mine = runestones_stone_of($me);
	$stone = runestones_shown($mine);
	$owners = runestones_owners();
	$op = (string)httpget('op');
	if (in_array($op, array('take', 'cast', 'leave'), true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		runestones_choose($op, $baseLink, $stone, $mine);
		return;
	}
	output("`7You come across a spring bubbling up between mossy rocks. The water is so clear you can count every pebble on the bottom. Odd marks are carved into the stones around its rim, and something glints beneath the surface.`n`n");
	if ($mine > 0 && runestones_cursed($mine)) {
		// A cursed stone cannot be put down. At the spring it can be cast back for a price, or kept until the curse ends.
		output("`7The `&%s`7 in your pack has gone heavy and cold. You can't put it down, and you know why: it's cursed, and this spring is the one place that can take it back.`n`n", runestones_name($mine));
		$price = runestones_curse_price((int)$session['user']['level']);
		$limit = runestones_curse_days();
		if (runestones_curse_price_per_level() > 0 && (int)$session['user']['gold'] >= $price) {
			output("`7A voice in the water says: \"`&Throw it in and leave `^%s`& gold for my trouble, and it's gone.`7\"`0`n`n", $price);
			rawoutput(runestones_form('cast', $baseLink, $stone, $mine, translate_inline("Cast it into the spring"), true) . ' ' . runestones_form('leave', $baseLink, $stone, $mine, translate_inline("Keep it"), false));
			$session['user']['specialinc'] = 'module:' . RUNESTONES_MODULE;
			addnav("The spring");
			addnav("C?Cast it into the spring", $baseLink . "op=cast");
			addnav("K?Keep it", $baseLink . "op=leave");
			return;
		}
		if (runestones_curse_price_per_level() > 0) {
			output("`7A voice in the water says: \"`&It costs `^%s`& gold to be rid of it, and you don't have that much. Come back when you do.`7\"`0`n", $price);
		} elseif ($limit > 0) {
			output("`7The water says nothing, but you sense that the curse will wear itself out in time.`0`n");
		}
		runestones_close();
		return;
	}
	$look = translate_inline(RUNESTONES_SPRING_LOOK);
	$holder = $owners[$stone];
	if ($holder > 0) {
		$name = runestones_player_name($holder);
		output("`7You reach into the water and lift out %s. A mark on its back shows that it already belongs to someone: `^%s`7. You put it back where you found it.`0`n", $look, $name !== '' ? $name : translate_inline("another warrior"));
		runestones_close();
		return;
	}
	output("`7You reach into the water and lift out %s. Nobody has claimed it yet.`n", $look);
	if (runestones_cursed($stone) && runestones_flag('warncursed')) output("`\$The water around it has turned dark. This stone is cursed.`n");
	output("`7You won't know which stone it is until it's in your hand, and you can't hand it back once you've taken it.`0`n`n");
	if ($mine > 0) output("`7You're already carrying the `&%s`7, and you can only carry one stone. If you take this one, the other goes back to the spring, and you'll be swapping blind.`0`n`n", runestones_name($mine));
	$session['user']['specialinc'] = 'module:' . RUNESTONES_MODULE;
	$take = $mine > 0 ? translate_inline("Take it and put the other back") : translate_inline("Take the stone");
	rawoutput(runestones_form('take', $baseLink, $stone, $mine, $take, true) . ' ' . runestones_form('leave', $baseLink, $stone, $mine, translate_inline("Put it back"), false));
	addnav("The spring");
	addnav("T?Take the stone", $baseLink . "op=take");
	addnav("P?Put it back", $baseLink . "op=leave");
}

/**
 * Handles the player's choice at the spring. The form's tokens are checked first: it must be a POST with the player's form token and
 * the one-use action token from the page's form. A link, a stale form or a repeated one is refused and changes nothing. The
 * change itself then runs in one player mutation, which locks the account and checks everything again.
 */
function runestones_choose(string $op, string $baseLink, int $stone, int $mine): void {
	global $session;
	resurrection_consume_action(runestones_token_scope($op), runestones_token_context($op, $baseLink, $stone, $mine));
	try {
		$done = resurrection_player_mutation(function () use ($op, $stone, $mine) {
			if ($op === 'take') return runestones_do_take($stone, $mine);
			if ($op === 'cast') return runestones_do_cast($stone, $mine);
			return runestones_do_leave();
		});
	} catch (DomainException $error) {
		resurrection_event_refuse(409, "The spring has changed since the stone was shown, and nothing was changed.", $baseLink);
	} catch (Throwable $error) {
		if (class_exists('\\Resurrection\\Http\\FailureLog')) \Resurrection\Http\FailureLog::record($error);
		resurrection_event_refuse(500, "The stone could not be taken. Nothing was changed.", $baseLink);
	}
	if ($op === 'leave') {
		output("`7You leave the spring as it was.`n");
		return;
	}
	if ($op === 'cast') {
		output("`7You hold the `&%s`7 over the water and let go. It sinks without a ripple, and the chill leaves your hand. You pay `^%s`7 gold and feel lighter than you have in days.`0`n", runestones_name($stone), $done['price']);
		if (runestones_flag('news')) addnews("`^%s`& cast the cursed `^%s`& back into the spring.", $session['user']['name'], translate_inline(runestones_stone($stone)['name']));
		return;
	}
	output("`7You close your hand around the stone. It's yours, and now you can see what it is: the `&%s`7, %s.`n", runestones_name($stone), translate_inline(runestones_stone($stone)['look']));
	if ($done['old'] > 0) output("`7The `&%s`7 you were carrying goes back in the spring.`n", runestones_name($done['old']));
	output_notl("`@%s`0`n", translate_inline(runestones_describe($stone, (int)$session['user']['level'], (int)$session['user']['maxhitpoints'])));
	if (runestones_cursed($stone)) {
		$limit = runestones_curse_days();
		output("`\$A chill runs up your arm. The stone is cursed, and it won't let go.`n");
		if ($limit > 0) output("`7The curse will run its course in `^%s`7 new %s.`n", $limit, translate_inline($limit === 1 ? "day" : "days"));
		if (runestones_curse_price_per_level() > 0) output("`7Or you can find the spring again and cast it back for `^%s`7 gold.`0`n", runestones_curse_price((int)$session['user']['level']));
	}
	if (runestones_flag('news')) addnews("`^%s`& took the `^%s`& from the spring.", $session['user']['name'], translate_inline(runestones_stone($stone)['name']));
}

/**
 * Taking the stone, run inside the player mutation (the account is locked, so a second request from the same player waits). The
 * stone is claimed in one statement that works only while it lies in the spring, and the stone the player had goes back to the
 * spring. A player who holds a cursed stone cannot take another. Throws a DomainException when nothing may be changed.
 * @return array{old: int}
 */
function runestones_do_take(int $stone, int $mine): array {
	global $session;
	$me = (int)$session['user']['acctid'];
	$now = runestones_stone_of($me);
	if ($now !== $mine || $stone < 1 || $stone > RUNESTONES_COUNT || $stone === $now) throw new DomainException('Stone changed.');
	if ($now > 0 && runestones_cursed($now)) throw new DomainException('Cursed.');
	if (!runestones_claim($stone, $me)) throw new DomainException('Taken.');
	if ($now > 0 && !runestones_release($now, $me)) throw new DomainException('Not held.');
	if ($now > 0) strip_buff(RUNESTONES_BUFF);
	set_module_pref('days', 0, RUNESTONES_MODULE);
	runestones_close();
	debuglog("took the " . runestones_stone($stone)['name'] . " from the spring" . ($now > 0 ? " and put back the " . runestones_stone($now)['name'] : ""));
	return array('old' => $now);
}

/**
 * Casting a cursed stone back, run inside the player mutation. The player must hold it, it must be cursed and the player must have
 * the gold (the setting curseprice, per level). Throws a DomainException when nothing may be changed.
 * @return array{price: int}
 */
function runestones_do_cast(int $stone, int $mine): array {
	global $session;
	$me = (int)$session['user']['acctid'];
	if (runestones_stone_of($me) !== $mine || $mine !== $stone || !runestones_cursed($stone)) throw new DomainException('Not held.');
	if (runestones_curse_price_per_level() < 1) throw new DomainException('No price.');
	$price = runestones_curse_price((int)$session['user']['level']);
	if ((int)$session['user']['gold'] < $price) throw new DomainException('Gold.');
	if (!runestones_release($stone, $me)) throw new DomainException('Not held.');
	$session['user']['gold'] = (int)$session['user']['gold'] - $price;
	strip_buff(RUNESTONES_BUFF);
	set_module_pref('days', 0, RUNESTONES_MODULE);
	runestones_close();
	debuglog("paid " . $price . " gold to cast the cursed " . runestones_stone($stone)['name'] . " back into the spring", false, false, 'runestone', -$price);
	return array('price' => $price);
}

/** Putting the stone back, run inside the player mutation. The event ends and nothing else changes. */
function runestones_do_leave(): array {
	runestones_close();
	return array();
}

// ---------------------------------------------------------------------------------------------------------------------------
// The Hall of Fame page, the character stats and the bio.

/** The page of the module: the twenty stones and who holds them (linked from the Hall of Fame). */
function runestones_page(): void {
	global $session;
	require_once("lib/villagenav.php");
	runestones_scene(true);
	runestones_sweep();
	page_header("Hall of Fame: The Rune Stones");
	$owners = runestones_owners();
	$me = (int)($session['user']['acctid'] ?? 0);
	$names = array();
	foreach ($owners as $holder) {
		if ($holder > 0 && !isset($names[$holder])) $names[$holder] = runestones_player_name($holder);
	}
	output("`n`b`c`@The Rune Stones`c`b`n");
	output("`7Twenty rune stones lie in the spring, and only one warrior can hold each of them at a time. Two of them are cursed.`0`n`n");
	$stoneHead = htmlspecialchars(translate_inline("Stone"), ENT_QUOTES, 'UTF-8');
	$holderHead = htmlspecialchars(translate_inline("Held by"), ENT_QUOTES, 'UTF-8');
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'" . resurrection_presentation("grid-fit") . ">");
	rawoutput("<tr class='trhead'><td>$stoneHead</td><td>$holderHead</td></tr>");
	foreach (runestones_catalog() as $id => $stone) {
		$holder = $owners[$id];
		$class = $holder > 0 && $holder === $me ? 'trhilight' : ($id % 2 ? 'trdark' : 'trlight');
		rawoutput("<tr class='$class'><td>");
		output_notl("`&%s`0", translate_inline($stone['name']));
		rawoutput("</td><td>");
		if ($holder < 1) output("`7In the spring`0");
		else output_notl("`&%s`0", $names[$holder] !== '' ? $names[$holder] : translate_inline("someone"));
		rawoutput("</td></tr>");
	}
	rawoutput("</table>");
	addnav("Other");
	addnav("Back to HoF", "hof.php");
	villagenav();
	page_footer();
}

/** The name of the stone this player holds, for the character panel and the bio ("" for none). */
function runestones_held_label(int $acctid): string {
	$id = runestones_stone_of($acctid);
	return $id > 0 ? runestones_name($id) : '';
}

// ---------------------------------------------------------------------------------------------------------------------------
// The F.A.Q.

/**
 * The questions the Rune Stones add to the F.A.Q. (hook faq-entries). They are plain English data, which the game translates in
 * the module's schema, and the rules are read from the current settings. Nothing about a player is read, because visitors
 * are asked too.
 */
function runestones_faq_entries(): array {
	$entries = array();
	$limit = runestones_per_day();
	$idle = runestones_int_setting('idledays', 0, 3650);
	$entries[] = array('title' => "What are the rune stones?", 'section' => 'Game play', 'order' => 0,
		'text' => "There are twenty rune stones, and each one is unique. Every so often, in the forest or on the roads between villages, you may come across the spring where they lie"
			. ($limit > 0 ? " (at most " . $limit . ($limit === 1 ? " time" : " times") . " in a new day)" : "") . ". The spring shows you one stone at random, and every stone looks the same there, so you won't know its name or what it does until you've taken it. If nobody holds it, you can take it. If somebody does, you'll see who, but you can't take it from them.");
	$entries[] = array('title' => "How many stones can I hold, and what do they do?", 'section' => 'Game play', 'order' => 10,
		'text' => "You can hold one stone at a time. If you take another, the first goes back to the spring for somebody else to find. Each stone gives its holder a small gift every new day: an extra fight, some gold, now and then a gem, a little experience or extra hitpoints, or a better chance in the day's fights. The Hall of Fame lists all twenty stones and who holds them, but not what they do. You find that out when you take one.");
	$text = "Two of the twenty stones are cursed. A cursed stone costs you something every new day, and the spring won't tell you which ones they are" . (runestones_flag('warncursed') ? ", except that it warns you when you lift one out of the water" : "") . ". You can't put a cursed stone down or swap it for another.";
	$entries[] = array('title' => "What is a cursed stone, and how do I get rid of it?", 'section' => 'Game play', 'order' => 20, 'text' => $text
		. (runestones_curse_days() > 0 ? " The curse wears off after " . runestones_curse_days() . (runestones_curse_days() === 1 ? " new day" : " new days") . ", and the stone goes back to the spring by itself." : "")
		. (runestones_curse_price_per_level() > 0 ? " You can also find the spring again and cast the stone back for " . runestones_curse_price_per_level() . " gold per level you have." : ""));
	$text = "A stone goes back to the spring when its holder is deleted";
	if ($idle > 0) $text .= ", when its holder hasn't played for " . $idle . " days";
	if (runestones_flag('dkreturn')) $text .= " and when its holder slays the Green Dragon";
	$entries[] = array('title' => "When does a stone go back to the spring?", 'section' => 'Game play', 'order' => 30, 'text' => $text . ". After that, anybody can find it.");
	return $entries;
}
