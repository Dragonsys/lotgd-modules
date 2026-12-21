<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
The Mount Swap: the functions of the module mountswap. Load them with
    require_once("modules/lib/mountswap.php");
Every function starts with mountswap_. The module is a special event for the forest and the roads: a stranger offers to swap a
mount hidden under a blanket for the player's own. Which mounts he may have under the blanket is set on each mount, in the
Mount Editor (the preference swappable). The notes in README.md describe the rules.
*/

/** The module's name, as the game keeps its settings and the mounts' preferences under it. */
const MOUNTSWAP_MODULE = 'mountswap';
/**
 * The chances the module registers for its two events. The game's event list shows them, and the collect-events hook knows by
 * them which of the two it is looking at; the chance that counts is the setting forestchance or travelchance.
 */
const MOUNTSWAP_FOREST_MARK = 10;
const MOUNTSWAP_TRAVEL_MARK = 20;
/** What one gem counts for, in gold, when two mounts are compared to tell better from worse. */
const MOUNTSWAP_GEM_WORTH = 100;

/** Text safe for a page of HTML. */
function mountswap_h(string $text): string {
	return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** True while the event page is being drawn in this request, so the scene hook can show the module's banner. */
function mountswap_scene(?bool $set = null): bool {
	static $on = false;
	if ($set !== null) $on = $set;
	return $on;
}

/** A whole number setting kept between $min and $max. */
function mountswap_int_setting(string $name, int $min, int $max): int {
	return max($min, min($max, (int)get_module_setting($name, MOUNTSWAP_MODULE)));
}

/** True when a swap gives only mounts the player's dragon kills would let them buy at the stables. */
function mountswap_respect_dk(): bool {
	return (int)get_module_setting('respectdk', MOUNTSWAP_MODULE) === 1;
}

/** True when the stranger shows what was under the blanket after the player says no. */
function mountswap_reveal(): bool {
	return (int)get_module_setting('reveal', MOUNTSWAP_MODULE) === 1;
}

/** What a mount is worth for the comparison of two: its gold price plus MOUNTSWAP_GEM_WORTH gold for each gem. */
function mountswap_worth(array $mount): int {
	return (int)($mount['mountcostgold'] ?? 0) + MOUNTSWAP_GEM_WORTH * (int)($mount['mountcostgems'] ?? 0);
}

/** Whether the mount is flagged swappable in the Mount Editor. */
function mountswap_flagged(int $mountid): bool {
	$rows = db_query("SELECT value FROM " . db_prefix("module_objprefs") . " WHERE modulename=? AND objtype=? AND setting=? AND objid=?", true,
		array(MOUNTSWAP_MODULE, 'mounts', 'swappable', $mountid));
	return count($rows) === 1 && (string)$rows[0]['value'] === '1';
}

/**
 * The mounts a swap could give: flagged swappable, switched on, not $exclude (the mount the player has) and, when
 * $dragonkills is not null, not dearer in dragon kills than that. Keyed by mount ID, lowest first. Each entry is the mount's row.
 * @return array<int, array<string, mixed>>
 */
function mountswap_candidates(int $exclude, ?int $dragonkills): array {
	$sql = "SELECT m.* FROM " . db_prefix("mounts") . " m INNER JOIN " . db_prefix("module_objprefs") . " o ON o.objid=m.mountid AND o.modulename=? AND o.objtype=? AND o.setting=?"
		. " WHERE o.value=? AND m.mountactive=1 AND m.mountid<>?";
	$params = array(MOUNTSWAP_MODULE, 'mounts', 'swappable', '1', $exclude);
	if ($dragonkills !== null) {
		$sql .= " AND m.mountdkcost<=?";
		$params[] = $dragonkills;
	}
	$sql .= " ORDER BY m.mountid";
	$list = array();
	foreach (db_query($sql, true, $params) as $row) $list[(int)$row['mountid']] = $row;
	return $list;
}

/** The ID of the mount the player of this request has, 0 when there is none (or the game no longer has the mount). */
function mountswap_current(): int {
	global $session;
	$id = (int)($session['user']['hashorse'] ?? 0);
	if ($id < 1) return 0;
	return count(getmount($id)) > 0 ? $id : 0;
}

/**
 * The mounts a swap could give the player of this request: none unless the player has a mount; the rules of mountswap_candidates() with
 * the player's mount left out and the dragon kills counted when the setting respectdk is on.
 * @return array<int, array<string, mixed>>
 */
function mountswap_options(): array {
	global $session;
	$mine = mountswap_current();
	if ($mine < 1) return array();
	return mountswap_candidates($mine, mountswap_respect_dk() ? (int)($session['user']['dragonkills'] ?? 0) : null);
}

/**
 * The hook collect-events: gives the module's event the chance of its setting (forestchance or travelchance) on every draw, and 0
 * when no swap is possible for this player (no mount, or no other swappable mount), then shares the draw out among the events
 * again as the game's module_collect_events() does. The game takes only a plain number as an event's chance, so the setting
 * cannot be the registered chance. An event a staff setting has blocked (chance 0) stays at 0.
 * @param array<int, mixed> $events
 * @return array<int, mixed>
 */
function mountswap_collect_events(array $events): array {
	global $session;
	if (empty($session['user']['acctid'])) return $events;
	$changed = false;
	$possible = null;
	foreach ($events as $index => $event) {
		if (!is_array($event) || ($event['modulename'] ?? '') !== MOUNTSWAP_MODULE || (float)($event['rawchance'] ?? 0) <= 0) continue;
		$mark = (int)round((float)$event['rawchance']);
		if ($mark === MOUNTSWAP_FOREST_MARK) $setting = 'forestchance';
		elseif ($mark === MOUNTSWAP_TRAVEL_MARK) $setting = 'travelchance';
		else continue;
		if ($possible === null) $possible = count(mountswap_options()) > 0;
		$events[$index]['rawchance'] = $possible ? mountswap_int_setting($setting, 0, 100) : 0;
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
 * The mount under the blanket: the one the stranger holds for this player, kept in the player's specialmisc as "mountswap:<ID>"
 * while the event is open, so a page reloaded or a choice made on it is about the same mount. A held mount that is not an option
 * any more is replaced by a new draw. Returns the mount's ID.
 * @param array<int, array<string, mixed>> $options
 */
function mountswap_hidden(array $options): int {
	global $session;
	if (preg_match('/\Amountswap:([0-9]{1,10})\z/', (string)($session['user']['specialmisc'] ?? ''), $found) === 1 && isset($options[(int)$found[1]])) {
		return (int)$found[1];
	}
	$ids = array_keys($options);
	$pick = (int)$ids[e_rand(0, count($ids) - 1)];
	$session['user']['specialmisc'] = 'mountswap:' . $pick;
	return $pick;
}

/** The name of the one-use action token of a choice ("swap" or "decline"). */
function mountswap_scope(string $op): string {
	return "mountswap-" . $op;
}

/** What that token is bound to: the player, the choice, the place the event runs under, the player's mount and the mount held for the swap. */
function mountswap_context(string $op, string $baseLink, int $hidden): string {
	global $session;
	return hash('sha256', json_encode(array((int)($session['user']['acctid'] ?? 0), $op, $baseLink, (int)($session['user']['hashorse'] ?? 0), $hidden), JSON_THROW_ON_ERROR));
}

/** The form with the button of one choice: a POST with the game's form token and the one-use action token. */
function mountswap_form(string $op, string $baseLink, int $hidden, string $label): string {
	$url = $baseLink . "op=" . $op;
	addnav("", $url);
	return '<form method="POST" action="' . mountswap_h($url) . '"' . resurrection_presentation('inline-form') . '>'
		. resurrection_action_fields(mountswap_scope($op), mountswap_context($op, $baseLink, $hidden))
		. resurrection_nav_marker($url) . '<button class="' . resurrection_button_class($op === 'swap') . '">' . mountswap_h($label) . '</button></form>';
}

/** The event: $type is "forest" or "travel", $baseLink the address the game runs it under (the module's _runevent() passes both). */
function mountswap_event(string $type, string $baseLink): void {
	global $session;
	require_once("lib/http.php");
	require_once("lib/mountname.php");
	require_once("lib/player_mutation.php");
	mountswap_scene(true);
	list(, $lcname) = getmountname();
	if (mountswap_current() < 1) {
		$session['user']['specialinc'] = '';
		$session['user']['specialmisc'] = '';
		output("`7A weary stranger comes down the track leading a mount hidden under a patched blanket. He looks you over, sees that you have no mount to trade, shakes his head and trudges on.`n");
		return;
	}
	$options = mountswap_options();
	if (count($options) === 0) {
		$session['user']['specialinc'] = '';
		$session['user']['specialmisc'] = '';
		output("`7A weary stranger comes down the track leading a mount hidden under a patched blanket. He eyes %s`7, thinks better of it, mutters about the wrong sort of traveller and trudges on.`n", $lcname);
		return;
	}
	$hidden = mountswap_hidden($options);
	$op = (string)httpget('op');
	if (($op === 'swap' || $op === 'decline') && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		mountswap_choose($op, $baseLink, $hidden);
		return;
	}
	// The offer. The event stays open until a choice is made, so a reload shows it again.
	$session['user']['specialinc'] = 'module:' . MOUNTSWAP_MODULE;
	output("`7A weary stranger comes down the track leading a mount hidden under a patched blanket. Whatever is under it shuffles and snorts, and all you can see of it is a pair of hooves.`n`n");
	output("`7He stops when he sees %s`7 and looks it over. \"`&Fine animal. I am tired of leading this one, so I will swap you straight: yours for mine, with no gold and no gems on either side. I will not tell you what is under the blanket, and you cannot look first.`7\"`n`n", $lcname);
	output("`7Will you take the gamble?`0`n`n");
	rawoutput(mountswap_form('swap', $baseLink, $hidden, translate_inline("Swap mounts")) . ' ' . mountswap_form('decline', $baseLink, $hidden, translate_inline("Decline")));
	addnav("The stranger's offer");
	addnav("S?Swap mounts", $baseLink . "op=swap");
	addnav("D?Decline", $baseLink . "op=decline");
}

/**
 * A choice made on the offer. The form's tokens are checked first (a POST with the player's form token, and the one-use action token
 * the offer's form carried: a link, a stale form or a repeated one is refused and changes nothing). The change is then made in
 * one player mutation, which locks the account and the mount row and checks everything again.
 */
function mountswap_choose(string $op, string $baseLink, int $hidden): void {
	global $session;
	resurrection_consume_action(mountswap_scope($op), mountswap_context($op, $baseLink, $hidden));
	try {
		$done = resurrection_player_mutation(function () use ($op, $hidden) {
			return $op === 'swap' ? mountswap_do_swap($hidden) : mountswap_do_decline();
		});
	} catch (DomainException $error) {
		resurrection_event_refuse(409, "The stranger has gone and nothing was changed.", $baseLink);
	} catch (Throwable $error) {
		if (class_exists('\\Resurrection\\Http\\FailureLog')) \Resurrection\Http\FailureLog::record($error);
		resurrection_event_refuse(500, "The swap could not be completed. Nothing was changed.", $baseLink);
	}
	if ($op === 'decline') {
		output("`7You shake your head. The stranger shrugs, as if he expected it, and leads his mount on down the track.`n");
		$row = mountswap_reveal() ? getmount($hidden) : array();
		if (count($row) > 0) output("`7As he passes, he lifts a corner of the blanket for a moment, and you see it was a `&%s`7.`n", $row['mountname']);
		return;
	}
	$old = $done['old'];
	$new = $done['new'];
	output("`7You nod. The stranger takes the reins of your `&%s`7, hands you a rope and walks off the way he came without a look back. You pull the blanket away.`n`n", $old['mountname']);
	output("`7Under it stands a `&%s`7.`n", $new['mountname']);
	if ((string)($new['mountdesc'] ?? '') !== '') output_notl("`7%s`0`n", $new['mountdesc']);
	output_notl("`n");
	$before = mountswap_worth($old);
	$after = mountswap_worth($new);
	if ($after > $before) output("`@It is a better mount than the one you had. Your luck has held!`0`n");
	elseif ($after < $before) output("`\$It is a poorer mount than the one you had, and the stranger is long gone.`0`n");
	else output("`7It is much the same as the mount you had. You can only wonder what he saw in the deal.`0`n");
}

/**
 * The swap, inside the player mutation: the new mount is read under lock and everything about it is checked again (it is switched
 * on, flagged swappable, not the player's own and, with respectdk on, within the player's dragon kills). Then it is made the
 * player's mount the way the stables do: the mount buff is replaced by the new mount's (the old buff and name go with the old
 * mount), $playermount is read again and the hooks stable-mount and boughtmount run. No gold or gems change hands, and a
 * debuglog line records it. Returns the old and the new mount's rows. Throws a DomainException when nothing may be swapped.
 * @return array{old: array<string, mixed>, new: array<string, mixed>}
 */
function mountswap_do_swap(int $hidden): array {
	global $session, $playermount;
	require_once("lib/stables_authority.php");
	$current = (int)$session['user']['hashorse'];
	$old = $current > 0 ? getmount($current) : array();
	if (count($old) === 0) throw new DomainException('No mount.');
	$new = resurrection_stables_mount($hidden, true);
	if ($new === null || (int)$new['mountactive'] !== 1 || (int)$new['mountid'] === $current || !mountswap_flagged($hidden)) throw new DomainException('Mount gone.');
	if (mountswap_respect_dk() && (int)$new['mountdkcost'] > (int)$session['user']['dragonkills']) throw new DomainException('Mount gone.');
	$buff = resurrection_stables_buff($new);
	if (!isset($buff['schema']) || $buff['schema'] == "") $buff['schema'] = "mounts";
	$session['user']['hashorse'] = (int)$new['mountid'];
	$session['user']['specialinc'] = '';
	$session['user']['specialmisc'] = '';
	debuglog(sprintf('swapped their mount, a %s, for a %s with a stranger (Mount Swap)', $old['mountname'], $new['mountname']));
	apply_buff('mount', $buff);
	$playermount = getmount((int)$new['mountid']);
	modulehook("stable-mount", array());
	modulehook("boughtmount");
	return array('old' => $old, 'new' => $new);
}

/** The refusal of the swap, inside the player mutation: the event is over and nothing else changes. */
function mountswap_do_decline(): array {
	global $session;
	if ((int)$session['user']['hashorse'] < 1) throw new DomainException('No mount.');
	$session['user']['specialinc'] = '';
	$session['user']['specialmisc'] = '';
	return array();
}

// ---------------------------------------------------------------------------------------------------------------------------
// The F.A.Q.

/**
 * The questions the Mount Swap adds to the F.A.Q. (hook faq-entries): plain data in English (the game translates them in the
 * schema of the module), the rules read from the settings now. Nothing about a player is read: the hook is asked for visitors too.
 */
function mountswap_faq_entries(): array {
	$entries = array();
	$entries[] = array('title' => "Who is the stranger with a mount under a blanket?", 'section' => 'Game play', 'order' => 0,
		'text' => "Now and then, in the forest or on the roads between villages, a weary stranger leads a mount that is hidden under a blanket and offers to swap it for yours, sight unseen. He only stops for travellers who have a mount, and only while the game's staff have allowed some other mount for the swap.");
	$text = "If you say yes, you get one mount that the staff have allowed for swaps, picked at random and never the one you have, and the stranger leads yours away. No gold or gems change hands, and there is no taking it back: it may be a better mount or a worse one. Your old mount's bonuses go with it and the new mount's come with the new mount.";
	if (mountswap_respect_dk()) $text .= " You are never given a mount that you would need more dragon kills to buy at the stables.";
	$entries[] = array('title' => "What happens if I swap?", 'section' => 'Game play', 'order' => 10, 'text' => $text);
	$text = "He shrugs and goes on his way, and you keep your mount.";
	if (mountswap_reveal()) $text .= " He then lifts the blanket for a moment, so you see which mount you turned down.";
	$entries[] = array('title' => "What if I say no?", 'section' => 'Game play', 'order' => 20, 'text' => $text);
	return $entries;
}
