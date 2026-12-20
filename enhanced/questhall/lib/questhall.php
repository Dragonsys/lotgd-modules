<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Quest Hall: the functions a quest module calls. Load them with
    require_once("modules/lib/questhall.php");
Every function starts with questhall_. The state is kept in the preferences of the module questhall and in the
preference queststep of the quest module. The notes in README.md describe each call.
*/

/** The largest number of experience, gold or gems one reward may add to a player (the columns are 32 bit). */
const QUESTHALL_MAX_AMOUNT = 2147483647;
/** The most quest points a single reward may give. */
const QUESTHALL_MAX_POINTS = 1000000;
/** The quest of a quest log line that records a change of quest points made by questhall_add() or questhall_spend(). */
const QUESTHALL_POINTS_EVENT = '*points';

/** True for a name a module can have: a letter, then letters, digits or underscores. */
function questhall_valid_name($name): bool {
	return is_string($name) && preg_match('/\A[A-Za-z][A-Za-z0-9_]{0,40}\z/', $name) === 1;
}

/** A setting of a quest module as a whole number, 0 when the quest does not have it. */
function questhall_quest_int(string $quest, string $setting): int {
	return (int)get_module_setting($setting, $quest);
}

/** A yes or no setting of a quest module. */
function questhall_quest_flag(string $quest, string $setting): bool {
	return in_array(strtolower(trim((string)get_module_setting($setting, $quest))), array('1', 'true', 'yes', 'on'), true);
}

/** A preference of the hall as a whole number. $acctid false means the player of this request. */
function questhall_pref_int(string $name, $acctid = false): int {
	return (int)get_module_pref($name, 'questhall', $acctid);
}

/** The quest points the player has earned in all. */
function questhall_earned($acctid = false): int {
	return max(0, questhall_pref_int('earned', $acctid));
}

/** The quest points the player has spent in all. */
function questhall_spent($acctid = false): int {
	return max(0, questhall_pref_int('spent', $acctid));
}

/** The quest points the player has available: earned minus spent, never below 0. */
function questhall_points($acctid = false): int {
	return max(0, questhall_earned($acctid) - questhall_spent($acctid));
}

/** The number of quests the player has completed. */
function questhall_completed($acctid = false): int {
	return max(0, questhall_pref_int('completed', $acctid));
}

/**
 * The module name of the quest the player is on, or "" when there is none. A quest whose module is switched off does
 * not count, so a quest that is taken away never keeps a player from starting another; the player picks it up again if
 * the module comes back.
 */
function questhall_in_progress($acctid = false): string {
	if (!is_module_active('questhall')) return '';
	$quest = (string)get_module_pref('quest', 'questhall', $acctid);
	if (!questhall_valid_name($quest) || !is_module_active($quest)) return '';
	return $quest;
}

/** The title the player's quest in progress was started with, or "". */
function questhall_title($acctid = false): string {
	if (questhall_in_progress($acctid) === '') return '';
	return (string)get_module_pref('title', 'questhall', $acctid);
}

/**
 * The player's step in a quest: 0 not started, 1 and up in progress, -1 finished, -2 failed.
 */
function questhall_step($quest, $acctid = false): int {
	if (!questhall_valid_name($quest)) return 0;
	return (int)get_module_pref('queststep', $quest, $acctid);
}

/**
 * Whether the player may start this quest now. The player is on no quest, has not finished this one, and meets the
 * quest module's own optional settings: req_min_lev, req_max_lev, req_min_dk, req_max_dk (0 or missing is no limit)
 * and req_quest, the name of a quest that must be finished first. A superuser may always start a quest that has
 * req_superuser switched on, to test it; being on another quest still stops even a superuser.
 */
function questhall_can_start($quest): bool {
	global $session;
	if (!questhall_valid_name($quest) || !is_module_active('questhall')) return false;
	if (questhall_in_progress() !== '') return false;
	if ((int)$session['user']['superuser'] > 0 && questhall_quest_flag($quest, 'req_superuser')) return true;
	if (questhall_step($quest) === -1) return false;
	$level = (int)$session['user']['level'];
	$kills = (int)$session['user']['dragonkills'];
	$min = questhall_quest_int($quest, 'req_min_lev');
	$max = questhall_quest_int($quest, 'req_max_lev');
	if ($min > 0 && $level < $min) return false;
	if ($max > 0 && $level > $max) return false;
	$min = questhall_quest_int($quest, 'req_min_dk');
	$max = questhall_quest_int($quest, 'req_max_dk');
	if ($min > 0 && $kills < $min) return false;
	if ($max > 0 && $kills > $max) return false;
	$before = trim((string)get_module_setting('req_quest', $quest));
	if ($before !== '' && (!questhall_valid_name($before) || questhall_step($before) !== -1)) return false;
	return true;
}

/**
 * Writes one line of a quest log and keeps only the newest 50. The player is the one of this request, or the account
 * $acctid. A line of the quest QUESTHALL_POINTS_EVENT records quest points: the step is the change, the title the reason.
 */
function questhall_log_event(string $quest, int $step, string $title, ?int $acctid = null): void {
	global $session;
	if ($acctid === null) $acctid = (int)$session['user']['acctid'];
	$table = db_prefix('questhall_log');
	db_query('INSERT INTO ' . $table . ' (acctid,quest,title,step,happened) VALUES (?,?,?,?,?)', true,
		array($acctid, $quest, mb_substr($title, 0, 100), $step, date('Y-m-d H:i:s')));
	$old = db_query('SELECT id FROM ' . $table . ' WHERE acctid=? ORDER BY id DESC LIMIT 1 OFFSET 50', true, array($acctid));
	if (is_array($old) && count($old) > 0) {
		db_query('DELETE FROM ' . $table . ' WHERE acctid=? AND id<=?', true, array($acctid, (int)$old[0]['id']));
	}
}

/**
 * Starts a quest at step 1 and stores its title. Returns false, and changes nothing, when the player may not start it
 * (questhall_can_start() is checked here too).
 */
function questhall_start($quest, $title): bool {
	if (!questhall_can_start($quest)) return false;
	$title = trim((string)$title);
	if ($title === '') $title = (string)$quest;
	$title = mb_substr($title, 0, 100);
	set_module_pref('quest', $quest, 'questhall');
	set_module_pref('title', $title, 'questhall');
	set_module_pref('queststep', 1, $quest);
	questhall_log_event($quest, 1, $title);
	return true;
}

/**
 * Moves the quest on to the next step, or to the given step (1 to 999). Returns the new step, or false when the player
 * is not on this quest.
 */
function questhall_advance($quest, $step = null) {
	if (!questhall_valid_name($quest) || questhall_in_progress() !== $quest) return false;
	$new = $step === null ? questhall_step($quest) + 1 : (int)$step;
	if ($new < 1 || $new > 999) return false;
	set_module_pref('queststep', $new, $quest);
	questhall_log_event($quest, $new, questhall_title());
	return $new;
}

/** Clears the quest in progress. */
function questhall_clear_progress(): void {
	set_module_pref('quest', '', 'questhall');
	set_module_pref('title', '', 'questhall');
}

/**
 * Finishes the quest: step -1, one more quest completed, the quest in progress cleared, the rewards given when asked
 * and, with the hall's shownews setting on, a news line. Returns false when the player is not on this quest, so a
 * reloaded page never pays twice.
 */
function questhall_complete($quest, $reward = true): bool {
	global $session;
	if (!questhall_valid_name($quest) || questhall_in_progress() !== $quest) return false;
	$title = questhall_title();
	set_module_pref('queststep', -1, $quest);
	questhall_clear_progress();
	set_module_pref('completed', questhall_completed() + 1, 'questhall');
	questhall_log_event($quest, -1, $title);
	if ($reward) questhall_reward($quest);
	if (questhall_quest_flag('questhall', 'shownews')) {
		addnews("`@%s`0 has completed the quest `^%s`0!", $session['user']['name'], $title);
	}
	return true;
}

/** Ends the quest as failed: step -2 and the quest in progress cleared. Returns false when the player is not on it. */
function questhall_fail($quest): bool {
	if (!questhall_valid_name($quest) || questhall_in_progress() !== $quest) return false;
	$title = questhall_title();
	set_module_pref('queststep', -2, $quest);
	questhall_clear_progress();
	questhall_log_event($quest, -2, $title);
	return true;
}

/** A reward amount as a whole number between 0 and $cap. */
function questhall_amount($value, int $cap): int {
	return max(0, min($cap, (int)$value));
}

/**
 * Gives the quest module's rewards: reward_exp plus reward_explevel times the level, reward_gold plus
 * reward_goldlevel times the level, reward_gems and reward_quest (quest points). Settings the quest does not have
 * count as 0. Other modules may change the amounts in the hook questhall-reward. Prints a line for each reward above
 * 0 and writes one debuglog line. Returns the amounts given, as array('exp'=>, 'gold'=>, 'gems'=>, 'points'=>).
 */
function questhall_reward($quest): array {
	global $session;
	$none = array('exp' => 0, 'gold' => 0, 'gems' => 0, 'points' => 0);
	if (!questhall_valid_name($quest) || !is_module_active('questhall')) return $none;
	$level = (int)$session['user']['level'];
	$amounts = array(
		'quest' => $quest,
		'exp' => max(0, questhall_quest_int($quest, 'reward_exp')) + max(0, questhall_quest_int($quest, 'reward_explevel')) * $level,
		'gold' => max(0, questhall_quest_int($quest, 'reward_gold')) + max(0, questhall_quest_int($quest, 'reward_goldlevel')) * $level,
		'gems' => max(0, questhall_quest_int($quest, 'reward_gems')),
		'points' => max(0, questhall_quest_int($quest, 'reward_quest')),
	);
	$changed = modulehook('questhall-reward', $amounts);
	if (!is_array($changed)) $changed = $amounts;
	$given = array(
		'exp' => questhall_amount($changed['exp'] ?? 0, max(0, QUESTHALL_MAX_AMOUNT - (int)$session['user']['experience'])),
		'gold' => questhall_amount($changed['gold'] ?? 0, max(0, QUESTHALL_MAX_AMOUNT - (int)$session['user']['gold'])),
		'gems' => questhall_amount($changed['gems'] ?? 0, max(0, QUESTHALL_MAX_AMOUNT - (int)$session['user']['gems'])),
		'points' => questhall_amount($changed['points'] ?? 0, QUESTHALL_MAX_POINTS),
	);
	if ($given['exp'] > 0) {
		$session['user']['experience'] += $given['exp'];
		output("`#You receive `^%s`# experience.`n", number_format($given['exp']));
	}
	if ($given['gold'] > 0) {
		$session['user']['gold'] += $given['gold'];
		output("`#You receive `^%s`# gold.`n", number_format($given['gold']));
	}
	if ($given['gems'] > 0) {
		$session['user']['gems'] += $given['gems'];
		output("`#You receive `^%s`# %s.`n", number_format($given['gems']), translate_inline($given['gems'] == 1 ? 'gem' : 'gems'));
	}
	if ($given['points'] > 0) {
		set_module_pref('earned', questhall_earned() + $given['points'], 'questhall');
		output("`#You receive `^%s`# quest %s.`n", number_format($given['points']), translate_inline($given['points'] == 1 ? 'point' : 'points'));
	}
	debuglog(sprintf('received the rewards of the quest %s: %d experience, %d gold, %d gems, %d quest points',
		$quest, $given['exp'], $given['gold'], $given['gems'], $given['points']));
	return $given;
}

/**
 * Changes a player's quest points by $sign times $amount, all or nothing, and returns the points available afterwards,
 * or false when nothing was changed. The player's points are read again from the database, under a lock on the
 * account, so a stale copy from earlier in the request (or a second request) can never be spent twice. Called by
 * questhall_add() and questhall_spend(); call those instead.
 */
function questhall_change_points(int $sign, $amount, $reason, $acctid) {
	global $session, $dbinfo, $mostrecentmodule, $module_prefs;
	// The module that is running now. Read it before any other call can change it.
	$caller = questhall_valid_name($mostrecentmodule) ? (string)$mostrecentmodule : 'unknown';
	if (!is_int($amount) || $amount < 1 || $amount > QUESTHALL_MAX_POINTS) return false;
	if (!is_string($reason)) return false;
	$reason = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $reason);
	if (!is_string($reason)) return false;
	$reason = trim(mb_substr(trim($reason), 0, 100));
	if ($reason === '') return false;
	$mine = (int)($session['user']['acctid'] ?? 0);
	if ($acctid === null || $acctid === false) $target = $mine;
	elseif (is_int($acctid) && $acctid >= 1) $target = $acctid;
	else return false;
	if ($target < 1 || !is_module_active('questhall')) return false;
	$self = ($target === $mine);
	if ($self && empty($session['user']['loggedin'])) return false;

	$connection = $dbinfo['connection'];
	$own = !$connection->inTransaction();
	if ($own) $connection->beginTransaction();
	try {
		$available = false;
		$found = db_query('SELECT acctid FROM ' . db_prefix('accounts') . ' WHERE acctid=? FOR UPDATE', true, array($target));
		if (is_array($found) && count($found) === 1) {
			$rows = db_query('SELECT setting,value FROM ' . db_prefix('module_userprefs') . ' WHERE modulename=? AND userid=? AND setting IN (?,?) FOR UPDATE',
				true, array('questhall', $target, 'earned', 'spent'));
			$now = array('earned' => 0, 'spent' => 0);
			foreach ($rows as $row) $now[$row['setting']] = max(0, (int)$row['value']);
			$available = max(0, $now['earned'] - $now['spent']);
			if ($sign < 0 && $amount > $available) {
				$available = false;
			} elseif ($sign > 0 && $now['earned'] + $amount > QUESTHALL_MAX_AMOUNT) {
				$available = false;
			} else {
				if ($sign < 0) {
					$now['spent'] += $amount;
					set_module_pref('spent', $now['spent'], 'questhall', $self ? false : $target);
				} else {
					$now['earned'] += $amount;
					set_module_pref('earned', $now['earned'], 'questhall', $self ? false : $target);
				}
				$available = max(0, $now['earned'] - $now['spent']);
				questhall_log_event(QUESTHALL_POINTS_EVENT, $sign * $amount, $reason, $target);
				debuglog(sprintf('%s %d quest points through the module %s: %s', $sign < 0 ? 'spent' : 'received', $amount, $caller, $reason), false, $target);
				// Drop the copy kept for this request: it may hold older numbers than the ones just written.
				unset($module_prefs[$target]['questhall']);
			}
		}
		if ($own) $connection->commit();
	} catch (Throwable $error) {
		if ($own && $connection->inTransaction()) $connection->rollBack();
		throw $error;
	}
	if ($available === false) return false;
	modulehook('questhall-points', array('acctid' => $target, 'change' => $sign * $amount, 'reason' => $reason, 'available' => $available, 'module' => $caller));
	return $available;
}

/**
 * Takes quest points from the player of this request, or from the account $acctid. $amount must be a whole number of
 * 1 to QUESTHALL_MAX_POINTS (an int: a float, a string, 0, a negative or a bool is refused). $reason is a short text
 * for the debuglog and the quest log (trimmed, 100 characters at most, not empty). The points are taken only when the
 * player has that many available (earned minus spent), so they never go below 0. Returns true when they were taken,
 * false when nothing was changed. The debuglog line names the calling module. The hook questhall-points follows.
 */
function questhall_spend($amount, $reason, $acctid = null): bool {
	return questhall_change_points(-1, $amount, $reason, $acctid) !== false;
}

/**
 * Gives quest points that count as earned, to the player of this request or to the account $acctid. The same rules for
 * $amount and $reason as questhall_spend(). Returns true when they were given, false when nothing was changed.
 */
function questhall_add($amount, $reason, $acctid = null): bool {
	return questhall_change_points(1, $amount, $reason, $acctid) !== false;
}
