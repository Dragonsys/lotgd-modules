<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Cartographer: the functions of the module mapmaker. Load them with
    require_once("modules/lib/mapmaker.php");
Every function starts with mapmaker_. The module works on top of the bundled Villages module (villages): it keeps what each
player has found of the villages and roads in three tables, draws the player's map as an inline SVG, and runs the shop
where maps of places are bought and sold. The notes in README.md describe the rules.
*/

/** The size of the map's drawing, in the units of its viewBox. */
const MAPMAKER_W = 800;
const MAPMAKER_H = 500;
/** Raise it when the layout code changes, so every stored layout is worked out again. */
const MAPMAKER_LAYOUT_VERSION = 2;
/** The key (legend) drawn in the top left corner of the map: its box and the room kept clear for it, in the units of the viewBox. Up to five rows of KEY_ROW each. */
const MAPMAKER_KEY_X = 8;
const MAPMAKER_KEY_Y = 8;
const MAPMAKER_KEY_W = 190;
const MAPMAKER_KEY_ROW = 22;
const MAPMAKER_KEY_ROWS = 5;
/** The corner no place, name or road may take: from the corner of the drawing to this point (the biggest key and a margin). */
const MAPMAKER_KEY_ZONE_X = MAPMAKER_KEY_X + MAPMAKER_KEY_W + 12;
const MAPMAKER_KEY_ZONE_Y = MAPMAKER_KEY_Y + 16 + MAPMAKER_KEY_ROWS * MAPMAKER_KEY_ROW + 14;
/** The most gold the account columns hold (32 bit). */
const MAPMAKER_MAX_GOLD = 2147483647;
/** How a player came to know a village: by going there, or by buying its map. */
const MAPMAKER_VISIT = 'visit';
const MAPMAKER_BOUGHT = 'bought';

/** True when the Villages module is on and its helpers are loaded. Without it the Cartographer adds nothing. */
function mapmaker_ready(): bool {
	if (!is_module_active('villages')) return false;
	require_once("modules/villages/functions.php");
	return true;
}

/** Text safe for a page of HTML. */
function mapmaker_h(string $text): string {
	return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** A whole number setting kept between $min and $max. */
function mapmaker_int_setting(string $name, int $min, int $max): int {
	return max($min, min($max, (int)get_module_setting($name, 'mapmaker')));
}

/** The gold a map of one place costs. */
function mapmaker_buy_price(): int {
	return mapmaker_int_setting('buyprice', 0, 1000000);
}

/** The gold the first map of a place pays; never more than a map costs, so selling and buying again cannot make gold. */
function mapmaker_sell_price(): int {
	return min(mapmaker_int_setting('sellprice', 0, 1000000), mapmaker_buy_price());
}

/** True when the shop starts with a map of every place. */
function mapmaker_start_all(): bool {
	return (int)get_module_setting('startall', 'mapmaker') === 1;
}

/** True when the Villages travel page shows the link to the map. */
function mapmaker_travel_link(): bool {
	return (int)get_module_setting('travellink', 'mapmaker') === 1;
}

/** The account of this request. */
function mapmaker_acct(): int {
	global $session;
	return (int)($session['user']['acctid'] ?? 0);
}

/**
 * The places the map is about: the main village, and every stored village that is switched on (a race village only while its
 * race module is on). Keyed by village ID, the main village first. Each entry has id, name, capital and travel (0 means no
 * road leads there). Empty when the Villages module is off. A village is always meant by its ID, never its name: a name can
 * be changed.
 * @return array<int, array{id: int, name: string, capital: bool, travel: int}>
 */
function mapmaker_places(): array {
	if (!mapmaker_ready()) return array();
	$places = array();
	foreach (villages_rows() as $id => $row) {
		$capital = (int)$row['capital'] === 1;
		if (!$capital) {
			if ((int)$row['active'] !== 1) continue;
			if (villages_is_race($row) && !villages_race_on($row)) continue;
		}
		$places[(int)$id] = array('id' => (int)$id, 'name' => (string)$row['name'], 'capital' => $capital, 'travel' => (int)$row['travel']);
	}
	return $places;
}

/** The ID of the place with this name, 0 when it is not one of the places. */
function mapmaker_place_id(array $places, string $name): int {
	foreach ($places as $id => $place) {
		if ($place['name'] === $name) return (int)$id;
	}
	return 0;
}

/** The place the player is in now (the village of the player's location): its ID, or 0 when the location is not one of the places. */
function mapmaker_here(array $places): int {
	global $session;
	return mapmaker_place_id($places, (string)($session['user']['location'] ?? ''));
}

/**
 * The place the player calls home: the Villages module's villages_home() (the player's homecity preference while that is a place
 * the game still has, else the main village), as the ID of one of the places. 0 when that village is not one of the places (a
 * race village whose race module is off, say).
 */
function mapmaker_home(array $places): int {
	if (!mapmaker_ready()) return 0;
	return mapmaker_place_id($places, villages_home());
}

/** The place everything is laid out around: the main village, else the lowest ID. */
function mapmaker_hub(array $places): int {
	foreach ($places as $id => $place) {
		if ($place['capital']) return (int)$id;
	}
	$ids = array_keys($places);
	sort($ids, SORT_NUMERIC);
	return (int)($ids[0] ?? 0);
}

/**
 * Whether a journey from one place to another is possible: both are places, a road leads to the destination (travel is not 0)
 * and the Villages module's routes let the first one reach the second (a village with no routes reaches every place).
 */
function mapmaker_road_open(array $places, int $from, int $to): bool {
	if ($from === $to || !isset($places[$from]) || !isset($places[$to])) return false;
	if (!$places[$to]['capital'] && (int)$places[$to]['travel'] === 0) return false;
	return villages_route_allowed($from, $to);
}

/** Whether a road between two places is dangerous: the Villages module says so for either direction that is open. */
function mapmaker_road_danger(array $places, int $a, int $b): bool {
	foreach (array($a => $b, $b => $a) as $from => $to) {
		if (mapmaker_road_open($places, $from, $to) && villages_danger($places[$from]['name'], $places[$to]['name']) === 1) return true;
	}
	return false;
}

/** A road is stored once, as the pair of village IDs with the lower one first. */
function mapmaker_pair(int $a, int $b): array {
	return $a < $b ? array($a, $b) : array($b, $a);
}

/** The villages a player knows: village ID => how ('visit' or 'bought'). */
function mapmaker_known($acctid = null): array {
	$acctid = $acctid === null ? mapmaker_acct() : (int)$acctid;
	$known = array();
	foreach (db_query("SELECT villageid,how FROM " . db_prefix("mapmaker_known") . " WHERE acctid=?", true, array($acctid)) as $row) {
		$known[(int)$row['villageid']] = (string)$row['how'];
	}
	return $known;
}

/** The roads a player knows, each array(a, b) with a below b. */
function mapmaker_known_roads($acctid = null): array {
	$acctid = $acctid === null ? mapmaker_acct() : (int)$acctid;
	$roads = array();
	foreach (db_query("SELECT a,b FROM " . db_prefix("mapmaker_roads") . " WHERE acctid=? ORDER BY a,b", true, array($acctid)) as $row) {
		$roads[] = array((int)$row['a'], (int)$row['b']);
	}
	return $roads;
}

/** Adds the road between two villages to a player's map; false when it was there already. */
function mapmaker_add_road(int $acctid, int $a, int $b): bool {
	if ($a === $b) return false;
	[$low, $high] = mapmaker_pair($a, $b);
	db_query("INSERT IGNORE INTO " . db_prefix("mapmaker_roads") . " (acctid,a,b) VALUES (?,?,?)", true, array($acctid, $low, $high));
	return db_affected_rows() === 1;
}

/**
 * The player of this request is in a village (hook village): the village goes on the map, and when the last village
 * differs from this one and a road leads from it to this one, that road goes on the map too. The last village is kept in the
 * preference lastvillage. Meant to run again and again on the same page: nothing is added twice. A place that is not one
 * of the places (a village that is switched off, or one the Villages module does not store) is ignored.
 */
function mapmaker_discover(): void {
	global $session;
	$acctid = mapmaker_acct();
	if ($acctid < 1) return;
	$places = mapmaker_places();
	$id = mapmaker_place_id($places, (string)($session['user']['location'] ?? ''));
	if ($id < 1) return;
	db_query("INSERT IGNORE INTO " . db_prefix("mapmaker_known") . " (acctid,villageid,how,found) VALUES (?,?,?,NOW())", true, array($acctid, $id, MAPMAKER_VISIT));
	$last = (int)get_module_pref('lastvillage', 'mapmaker');
	if ($last === $id) return;
	if ($last > 0 && mapmaker_road_open($places, $last, $id)) mapmaker_add_road($acctid, $last, $id);
	set_module_pref('lastvillage', $id, 'mapmaker');
}

/** Puts the main village in the shop's stock when it is not there (the stock starts with it, and a reset empties the table). */
function mapmaker_atlas_ensure(array $places): void {
	foreach ($places as $id => $place) {
		if ($place['capital']) {
			db_query("INSERT IGNORE INTO " . db_prefix("mapmaker_atlas") . " (villageid,soldby,added) VALUES (?,NULL,NOW())", true, array((int)$id));
		}
	}
}

/**
 * The shop's stock: village ID => the account that sold the map (null for the main village and what the shop had). Only
 * places count. With the setting startall on the shop has every place.
 */
function mapmaker_atlas(array $places): array {
	$stock = array();
	if (mapmaker_start_all()) {
		foreach ($places as $id => $place) $stock[(int)$id] = null;
		return $stock;
	}
	foreach (db_query("SELECT villageid,soldby FROM " . db_prefix("mapmaker_atlas") . " ORDER BY villageid", true) as $row) {
		$id = (int)$row['villageid'];
		if (isset($places[$id])) $stock[$id] = $row['soldby'] === null ? null : (int)$row['soldby'];
	}
	return $stock;
}

/** Whether a road leads to a place from some other place: a place nobody can ever walk to has no map for sale. */
function mapmaker_reachable(array $places, int $id): bool {
	if (!isset($places[$id])) return false;
	if ($places[$id]['capital']) return true;
	foreach ($places as $from => $place) {
		if (mapmaker_road_open($places, (int)$from, $id)) return true;
	}
	return false;
}

/** The places whose map the player can buy: in stock, not yet known and reachable. Village IDs. */
function mapmaker_for_sale(array $places, array $known): array {
	$list = array();
	foreach (mapmaker_atlas($places) as $id => $soldby) {
		if (!isset($known[$id]) && mapmaker_reachable($places, $id)) $list[] = $id;
	}
	return $list;
}

/** The places the player can sell: found by going there, not in stock yet and not the place the player is in now. Village IDs. */
function mapmaker_to_sell(array $places, array $known): array {
	if (mapmaker_start_all()) return array();
	$stock = mapmaker_atlas($places);
	$here = mapmaker_here($places);
	$list = array();
	foreach ($places as $id => $place) {
		if ((int)$id === $here) continue;
		if (($known[$id] ?? '') === MAPMAKER_VISIT && !array_key_exists($id, $stock)) $list[] = (int)$id;
	}
	return $list;
}

/**
 * Buys the map of a place, all or nothing, in one player mutation: the gold, the village and its roads to the villages the
 * player knows already (a road that is open in either direction). Returns the text to show. Throws a DomainException when
 * nothing was bought: 'gold', 'gone' (not a place, not in stock or not reachable) or 'known'.
 */
function mapmaker_buy(int $villageid): string {
	$text = resurrection_player_mutation(function () use ($villageid) {
		global $session;
		$acctid = mapmaker_acct();
		$places = mapmaker_places();
		if (!isset($places[$villageid]) || !array_key_exists($villageid, mapmaker_atlas($places)) || !mapmaker_reachable($places, $villageid)) {
			throw new DomainException('gone');
		}
		$price = mapmaker_buy_price();
		if ((int)$session['user']['gold'] < $price) throw new DomainException('gold');
		$known = mapmaker_known($acctid);
		if (isset($known[$villageid])) throw new DomainException('known');
		db_query("INSERT IGNORE INTO " . db_prefix("mapmaker_known") . " (acctid,villageid,how,found) VALUES (?,?,?,NOW())", true, array($acctid, $villageid, MAPMAKER_BOUGHT));
		if (db_affected_rows() !== 1) throw new DomainException('known');
		foreach ($known as $other => $how) {
			if (mapmaker_road_open($places, (int)$other, $villageid) || mapmaker_road_open($places, $villageid, (int)$other)) {
				mapmaker_add_road($acctid, (int)$other, $villageid);
			}
		}
		$session['user']['gold'] -= $price;
		debuglog(sprintf('spent %d gold at the Cartographer on the map of village %d', $price, $villageid));
		return sprintf_translate("`#The cartographer unrolls a fresh sheet, copies out the map of `^%s`# for you and takes `^%s`# gold.`n", $places[$villageid]['name'], number_format($price));
	});
	return (string)$text;
}

/**
 * Sells the map of a place the player found by going there, in one player mutation. The first seller of a place is paid and
 * the place goes into the shop's stock; a place that is in stock already pays nothing and is refused. Returns the text to
 * show. Throws a DomainException when nothing was sold: 'gone' (not a place), 'here' (the place the player is in now),
 * 'notmine' (not found by going there) or 'stock' (the shop has it already).
 */
function mapmaker_sell(int $villageid): string {
	$text = resurrection_player_mutation(function () use ($villageid) {
		global $session;
		$acctid = mapmaker_acct();
		$places = mapmaker_places();
		if (!isset($places[$villageid])) throw new DomainException('gone');
		if ($villageid === mapmaker_here($places)) throw new DomainException('here');
		if (mapmaker_start_all()) throw new DomainException('stock');
		$known = mapmaker_known($acctid);
		if (($known[$villageid] ?? '') !== MAPMAKER_VISIT) throw new DomainException('notmine');
		db_query("INSERT IGNORE INTO " . db_prefix("mapmaker_atlas") . " (villageid,soldby,added) VALUES (?,?,NOW())", true, array($villageid, $acctid));
		if (db_affected_rows() !== 1) throw new DomainException('stock');
		$price = mapmaker_sell_price();
		$paid = max(0, min($price, MAPMAKER_MAX_GOLD - (int)$session['user']['gold']));
		$session['user']['gold'] += $paid;
		debuglog(sprintf('gained %d gold at the Cartographer for the map of village %d', $paid, $villageid));
		return sprintf_translate("`#The cartographer studies your notes on `^%s`#, copies them into his atlas and pays you `^%s`# gold.`n", $places[$villageid]['name'], number_format($paid));
	});
	return (string)$text;
}

/** Everything about a player's stored map goes (the character is deleted). The shop's stock keeps what the player sold. */
function mapmaker_forget_player(int $acctid): void {
	db_query("DELETE FROM " . db_prefix("mapmaker_known") . " WHERE acctid=?", true, array($acctid));
	db_query("DELETE FROM " . db_prefix("mapmaker_roads") . " WHERE acctid=?", true, array($acctid));
	db_query("UPDATE " . db_prefix("mapmaker_atlas") . " SET soldby=NULL WHERE soldby=?", true, array($acctid));
}

/** A village was deleted (hook villages-deleted): it leaves every map and the shop's stock. */
function mapmaker_forget_village(int $villageid): void {
	if ($villageid < 1) return;
	db_query("DELETE FROM " . db_prefix("mapmaker_known") . " WHERE villageid=?", true, array($villageid));
	db_query("DELETE FROM " . db_prefix("mapmaker_roads") . " WHERE a=? OR b=?", true, array($villageid, $villageid));
	db_query("DELETE FROM " . db_prefix("mapmaker_atlas") . " WHERE villageid=?", true, array($villageid));
}

/** The game was reset (hook game-reset): every map is gone and the stock starts again. Rows are deleted, not truncated: the reset is one transaction. */
function mapmaker_reset_all(): void {
	db_query("DELETE FROM " . db_prefix("mapmaker_known"));
	db_query("DELETE FROM " . db_prefix("mapmaker_roads"));
	db_query("DELETE FROM " . db_prefix("mapmaker_atlas"));
	mapmaker_atlas_ensure(mapmaker_places());
}

// ---------------------------------------------------------------------------------------------------------------------------
// The layout: where each place is on the map. It is worked out from the whole graph of the active places, never from what
// one player knows, so a place stays where it is however much the player has found.

/**
 * The pairs of places the layout holds together, each array(a, b) with a below b. A village with routes is joined to the
 * places its routes name. A village with no routes reaches every place, which would join everything to everything, so for
 * the layout it is joined to the main village only. A place or a group of places not joined to the rest is joined to the main
 * village too, so the picture is one piece. These pairs only place the dots; the roads a player's map draws are the roads
 * the player has found.
 */
function mapmaker_layout_edges(array $places): array {
	$ids = array_keys($places);
	sort($ids, SORT_NUMERIC);
	if (count($ids) < 2) return array();
	$hub = mapmaker_hub($places);
	$routes = array();
	foreach (db_query("SELECT fromid,toid FROM " . db_prefix("villages_route") . " ORDER BY fromid,toid", true) as $row) {
		$routes[(int)$row['fromid']][] = (int)$row['toid'];
	}
	$edges = array();
	$add = static function (int $a, int $b) use (&$edges, $places): void {
		if ($a === $b || !isset($places[$a]) || !isset($places[$b])) return;
		[$low, $high] = mapmaker_pair($a, $b);
		$edges[$low . '-' . $high] = array($low, $high);
	};
	foreach ($ids as $id) {
		if (!isset($routes[$id])) {
			if ($id !== $hub) $add($id, $hub);
			continue;
		}
		foreach ($routes[$id] as $to) {
			if (isset($places[$to]) && ($places[$to]['capital'] || (int)$places[$to]['travel'] > 0)) $add($id, $to);
		}
	}
	// One piece: walk out from the main village, and join what the walk does not reach.
	$next = array();
	foreach ($edges as [$a, $b]) { $next[$a][] = $b; $next[$b][] = $a; }
	$seen = array();
	$walk = static function (int $start) use (&$seen, &$next): void {
		$queue = array($start);
		$seen[$start] = true;
		while ($queue) {
			$at = array_shift($queue);
			foreach ($next[$at] ?? array() as $to) {
				if (!isset($seen[$to])) { $seen[$to] = true; $queue[] = $to; }
			}
		}
	};
	$walk($hub);
	foreach ($ids as $id) {
		if (isset($seen[$id])) continue;
		$add($id, $hub);
		$next[$id][] = $hub; $next[$hub][] = $id;
		$walk($id);
	}
	ksort($edges);
	return array_values($edges);
}

/** A number from 0 up to but not 1 taken from a text: the same text always gives the same number. */
function mapmaker_unit(string $seed): float {
	return (crc32($seed) % 10000) / 10000;
}

/** Half the width a place's label needs, in map units, by the length of its name. */
function mapmaker_half_label(string $name): float {
	return min(100.0, 4.3 * mb_strlen($name) + 8.0);
}

/**
 * Where each place is: array(village ID => array(x, y)) in the units of the map's viewBox (MAPMAKER_W by MAPMAKER_H), as
 * whole numbers. A force layout: the main village stays in the middle, places that are joined pull each other together,
 * every place pushes the others away. The start, the number of rounds and the order of the work are fixed, so the same
 * graph always gives the same picture. Afterwards the picture is stretched to fill the drawing and the places are pushed
 * apart until no two names meet. The top left corner is kept clear for the key: no place or name is put there (the same for
 * every player, so a place never moves).
 */
function mapmaker_positions(array $places, array $edges): array {
	$W = MAPMAKER_W;
	$H = MAPMAKER_H;
	$ids = array_keys($places);
	sort($ids, SORT_NUMERIC);
	$n = count($ids);
	if ($n === 0) return array();
	if ($n === 1) return array($ids[0] => array(intdiv($W, 2), intdiv($H, 2)));
	$hub = mapmaker_hub($places);
	$others = array_values(array_diff($ids, array($hub)));
	$count = count($others);
	$x = array($hub => 0.0);
	$y = array($hub => 0.0);
	foreach ($others as $i => $id) {
		$angle = 2 * M_PI * $i / $count + (mapmaker_unit('a' . $id) - 0.5) * (M_PI / $count);
		$radius = 0.28 * min($W, $H) * (0.8 + mapmaker_unit('r' . $id) * 0.5);
		$x[$id] = $radius * cos($angle) * 1.4;
		$y[$id] = $radius * sin($angle) * 0.9;
	}
	$k = sqrt($W * $H / $n) * 0.55;
	$rounds = 300;
	for ($round = 0; $round < $rounds; $round++) {
		$temperature = ($W / 10) * (1 - $round / $rounds) + 0.5;
		$dx = array_fill_keys($ids, 0.0);
		$dy = array_fill_keys($ids, 0.0);
		for ($i = 0; $i < $n; $i++) {
			for ($j = $i + 1; $j < $n; $j++) {
				$a = $ids[$i];
				$b = $ids[$j];
				$vx = $x[$a] - $x[$b];
				$vy = $y[$a] - $y[$b];
				$d = sqrt($vx * $vx + $vy * $vy);
				if ($d < 0.01) { $vx = (($i + $j) % 2 === 0) ? 0.01 : -0.01; $vy = 0.01; $d = sqrt($vx * $vx + $vy * $vy); }
				$force = $k * $k / $d;
				$dx[$a] += $vx / $d * $force; $dy[$a] += $vy / $d * $force;
				$dx[$b] -= $vx / $d * $force; $dy[$b] -= $vy / $d * $force;
			}
		}
		foreach ($edges as [$a, $b]) {
			$vx = $x[$a] - $x[$b];
			$vy = $y[$a] - $y[$b];
			$d = max(0.01, sqrt($vx * $vx + $vy * $vy));
			$force = $d * $d / $k;
			$dx[$a] -= $vx / $d * $force; $dy[$a] -= $vy / $d * $force;
			$dx[$b] += $vx / $d * $force; $dy[$b] += $vy / $d * $force;
		}
		foreach ($ids as $id) {
			if ($id === $hub) continue;
			$length = sqrt($dx[$id] * $dx[$id] + $dy[$id] * $dy[$id]);
			if ($length > 0) {
				$step = min($length, $temperature) / $length;
				$x[$id] = max(-$W, min($W, $x[$id] + $dx[$id] * $step));
				$y[$id] = max(-$H, min($H, $y[$id] + $dy[$id] * $step));
			}
		}
	}
	// Stretch to the drawing, the main village in the middle. Each side of the middle is stretched on its own, so the picture
	// fills the drawing on every side and the order of the places is kept.
	$reach = array('xp' => 0.0, 'xn' => 0.0, 'yp' => 0.0, 'yn' => 0.0);
	foreach ($others as $id) {
		if ($x[$id] > 0) $reach['xp'] = max($reach['xp'], $x[$id]); else $reach['xn'] = max($reach['xn'], -$x[$id]);
		if ($y[$id] > 0) $reach['yp'] = max($reach['yp'], $y[$id]); else $reach['yn'] = max($reach['yn'], -$y[$id]);
	}
	$room = array('x' => $W / 2 - 110, 'y' => $H / 2 - 55);
	$stretch = static fn (float $value, float $reachp, float $reachn, float $space): float =>
		$value >= 0 ? ($reachp > 0.5 ? $value * $space / $reachp : $value) : ($reachn > 0.5 ? $value * $space / $reachn : $value);
	$px = array();
	$py = array();
	foreach ($ids as $id) {
		$px[$id] = $W / 2 + $stretch($x[$id], $reach['xp'], $reach['xn'], $room['x']);
		$py[$id] = $H / 2 + $stretch($y[$id], $reach['yp'], $reach['yn'], $room['y']);
	}
	// No two names on top of each other: push apart along the shorter way out.
	$half = array();
	foreach ($ids as $id) $half[$id] = mapmaker_half_label($places[$id]['name']);
	$clamp = static function (int $id) use (&$px, &$py, $half, $W, $H): void {
		$px[$id] = max($half[$id] + 14, min($W - $half[$id] - 14, $px[$id]));
		$py[$id] = max(28.0, min($H - 36.0, $py[$id]));
	};
	for ($pass = 0; $pass < 300; $pass++) {
		$moved = false;
		for ($i = 0; $i < $n; $i++) {
			for ($j = $i + 1; $j < $n; $j++) {
				$a = $ids[$i];
				$b = $ids[$j];
				$needx = $half[$a] + $half[$b] + 16;
				$needy = 46.0;
				$vx = $px[$b] - $px[$a];
				$vy = $py[$b] - $py[$a];
				$overx = $needx - abs($vx);
				$overy = $needy - abs($vy);
				if ($overx <= 0 || $overy <= 0) continue;
				$moved = true;
				$alongx = ($overx / $needx) < ($overy / $needy);
				$over = ($alongx ? $overx : $overy) / 2 + 0.5;
				$sign = $alongx ? ($vx >= 0 ? 1 : -1) : ($vy >= 0 ? 1 : -1);
				$shareA = $a === $hub ? 0.0 : ($b === $hub ? 2.0 : 1.0);
				$shareB = $b === $hub ? 0.0 : ($a === $hub ? 2.0 : 1.0);
				if ($alongx) { $px[$a] -= $sign * $over * $shareA; $px[$b] += $sign * $over * $shareB; }
				else { $py[$a] -= $sign * $over * $shareA; $py[$b] += $sign * $over * $shareB; }
			}
		}
		// Nothing in the corner of the key: a place and its name (from 16 above the dot to 36 below it) that reaches into it moves out by the shorter way.
		foreach ($ids as $id) {
			if ($id === $hub) continue;
			$left = $px[$id] - $half[$id];
			$top = $py[$id] - 16.0;
			if ($left >= MAPMAKER_KEY_ZONE_X || $top >= MAPMAKER_KEY_ZONE_Y) continue;
			$moved = true;
			if (MAPMAKER_KEY_ZONE_X - $left <= MAPMAKER_KEY_ZONE_Y - $top) $px[$id] = MAPMAKER_KEY_ZONE_X + $half[$id] + 1;
			else $py[$id] = MAPMAKER_KEY_ZONE_Y + 17.0;
		}
		foreach ($ids as $id) { if ($id !== $hub) $clamp($id); }
		if (!$moved) break;
	}
	$out = array();
	foreach ($ids as $id) $out[$id] = array((int)round($px[$id]), (int)round($py[$id]));
	return $out;
}

/**
 * The positions of the places, from the module setting layout while the places and the pairs the layout holds together are
 * what they were when it was stored (a hash of them says so), else worked out and stored. Needs the Villages module.
 */
function mapmaker_layout(array $places): array {
	$edges = mapmaker_layout_edges($places);
	$ids = array_keys($places);
	sort($ids, SORT_NUMERIC);
	$signature = array(MAPMAKER_LAYOUT_VERSION, array());
	foreach ($ids as $id) $signature[1][] = array($id, $places[$id]['capital'] ? 1 : 0, mb_strlen($places[$id]['name']));
	$signature[] = $edges;
	$hash = hash('sha256', (string)json_encode($signature));
	$stored = json_decode((string)get_module_setting('layout', 'mapmaker'), true);
	if (is_array($stored) && ($stored['hash'] ?? '') === $hash && is_array($stored['pos'] ?? null)) {
		$pos = array();
		foreach ($ids as $id) {
			$at = $stored['pos'][(string)$id] ?? null;
			if (!is_array($at) || count($at) !== 2 || !is_int($at[0]) || !is_int($at[1])) { $pos = array(); break; }
			$pos[$id] = array($at[0], $at[1]);
		}
		if (count($pos) === count($ids)) return $pos;
	}
	$pos = mapmaker_positions($places, $edges);
	$keep = array();
	foreach ($pos as $id => $at) $keep[(string)$id] = $at;
	set_module_setting('layout', json_encode(array('hash' => $hash, 'pos' => $keep)), 'mapmaker');
	return $pos;
}

// ---------------------------------------------------------------------------------------------------------------------------
// The map as the player sees it.

/**
 * What the player's map shows: the known places (in the order of $places), the known roads that still exist, and the
 * places not on it. Returns array('known' => list of IDs, 'roads' => list of array(a, b, dangerous bool), 'unmapped' => int).
 */
function mapmaker_view(array $places, array $known, array $roads): array {
	$ids = array();
	foreach ($places as $id => $place) {
		if (isset($known[$id])) $ids[] = (int)$id;
	}
	$drawn = array();
	foreach ($roads as [$a, $b]) {
		if (!isset($known[$a]) || !isset($known[$b]) || !isset($places[$a]) || !isset($places[$b])) continue;
		if (!mapmaker_road_open($places, $a, $b) && !mapmaker_road_open($places, $b, $a)) continue;
		$drawn[] = array($a, $b, mapmaker_road_danger($places, $a, $b));
	}
	return array('known' => $ids, 'roads' => $drawn, 'unmapped' => count($places) - count($ids));
}

/**
 * The map drawn as an SVG (a string of markup, text escaped). Roads are lines (a dashed red one for a dangerous road), places
 * are dots with their names, the main village a square, the player's home a small house (the house wins where home is the
 * main village), the player's place has a ring. A key in the top left corner (a box in the picture) shows the shapes that are on
 * the map, each with its meaning in words, and the roads are cut away under it. It carries a title and a description
 * for screen readers, and takes the width of the page with the proportions of its viewBox. Colours that carry no meaning of
 * their own are the page's text colour, so it reads in a light and a dark theme.
 */
function mapmaker_svg(array $places, array $view, array $pos, int $here, int $home = 0): string {
	$parts = array();
	$title = translate_inline("Your map");
	$desc = sprintf_translate("%s places and %s roads are on your map.", count($view['known']), count($view['roads']))
		. ' ' . translate_inline("A key in the top left corner explains the shapes. The list under the map gives the same facts in words.");
	$parts[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . MAPMAKER_W . ' ' . MAPMAKER_H . '" width="100%" role="img" aria-labelledby="mapmaker-title mapmaker-desc">';
	$parts[] = '<title id="mapmaker-title">' . mapmaker_h($title) . '</title><desc id="mapmaker-desc">' . mapmaker_h($desc) . '</desc>';
	$parts[] = '<rect x="1" y="1" width="' . (MAPMAKER_W - 2) . '" height="' . (MAPMAKER_H - 2) . '" fill="none" stroke="currentColor" stroke-opacity="0.35" rx="6"/>';
	$key = mapmaker_key_svg($places, $view, $here, $home);
	if ($key !== '') {
		// The roads are clipped to the drawing without the key's box, so none runs under the key.
		$parts[] = '<clipPath id="mapmaker-keyclip"><path clip-rule="evenodd" d="M0 0H' . MAPMAKER_W . 'V' . MAPMAKER_H . 'H0Z'
			. 'M' . MAPMAKER_KEY_X . ' ' . MAPMAKER_KEY_Y . 'H' . (MAPMAKER_KEY_X + MAPMAKER_KEY_W) . 'V'
			. (MAPMAKER_KEY_Y + mapmaker_key_height(count(mapmaker_key_rows($places, $view, $here, $home)))) . 'H' . MAPMAKER_KEY_X . 'Z"/></clipPath>';
	}
	$parts[] = '<g' . ($key !== '' ? ' clip-path="url(#mapmaker-keyclip)"' : '') . '>';
	foreach ($view['roads'] as [$a, $b, $dangerous]) {
		if (!isset($pos[$a]) || !isset($pos[$b])) continue;
		$parts[] = '<line x1="' . $pos[$a][0] . '" y1="' . $pos[$a][1] . '" x2="' . $pos[$b][0] . '" y2="' . $pos[$b][1] . '" stroke-width="3" '
			. ($dangerous ? 'stroke="#c0392b" stroke-dasharray="9 6"' : 'stroke="currentColor" stroke-opacity="0.7"') . ' stroke-linecap="round"/>';
	}
	$parts[] = '</g>';
	foreach ($view['known'] as $id) {
		if (!isset($pos[$id])) continue;
		[$x, $y] = $pos[$id];
		if ($id === $here) $parts[] = '<circle cx="' . $x . '" cy="' . $y . '" r="15" fill="none" stroke="#e0a800" stroke-width="3"/>';
		if ($id === $home) {
			$parts[] = '<polygon points="' . $x . ',' . ($y - 11) . ' ' . ($x + 10) . ',' . ($y - 1) . ' ' . ($x + 10) . ',' . ($y + 9) . ' '
				. ($x - 10) . ',' . ($y + 9) . ' ' . ($x - 10) . ',' . ($y - 1) . '" fill="currentColor"/>';
		} elseif ($places[$id]['capital']) {
			$parts[] = '<rect x="' . ($x - 9) . '" y="' . ($y - 9) . '" width="18" height="18" fill="currentColor"/>';
		} else {
			$parts[] = '<circle cx="' . $x . '" cy="' . $y . '" r="8" fill="currentColor"/>';
		}
		$parts[] = '<text x="' . $x . '" y="' . ($y + 29) . '" text-anchor="middle" font-size="15" fill="currentColor"'
			. ($id === $here ? ' font-weight="bold"' : '') . '>' . mapmaker_h($places[$id]['name']) . '</text>';
	}
	$parts[] = $key;
	$parts[] = '</svg>';
	return implode('', $parts);
}

/** The text version of the map, as a list in HTML: each known place with the known roads that leave it. Also the fallback where the picture does not show. */
function mapmaker_text_list(array $places, array $view, int $here, int $home = 0): string {
	$safe = translate_inline("safe road");
	$danger = translate_inline("dangerous road");
	$items = array();
	foreach ($view['known'] as $id) {
		$line = mapmaker_h($places[$id]['name']);
		if ($places[$id]['capital']) $line .= ' ' . mapmaker_h(translate_inline("(the capital)"));
		if ($id === $home) $line .= ' ' . mapmaker_h(translate_inline("(your home)"));
		if ($id === $here) $line .= ' ' . mapmaker_h(translate_inline("(you are here)"));
		$roads = array();
		foreach ($view['roads'] as [$a, $b, $dangerous]) {
			if ($a !== $id && $b !== $id) continue;
			$roads[] = mapmaker_h($places[$a === $id ? $b : $a]['name']) . ' (' . mapmaker_h($dangerous ? $danger : $safe) . ')';
		}
		$line .= ': ' . (count($roads) > 0 ? implode(', ', $roads) : mapmaker_h(translate_inline("no road known")));
		$items[] = '<li>' . $line . '</li>';
	}
	return '<ul>' . implode('', $items) . '</ul>';
}

/** The rows of the key for this map: array of array(shape, label), the shapes that are on the map, in a fixed order. */
function mapmaker_key_rows(array $places, array $view, int $here, int $home): array {
	$rows = array();
	$capital = false;
	$capitalhome = false;
	foreach ($view['known'] as $id) {
		if (!$places[$id]['capital']) continue;
		if ($id === $home) $capitalhome = true; else $capital = true;
	}
	if ($capital) $rows[] = array('capital', translate_inline("capital"));
	if (in_array($home, $view['known'], true)) $rows[] = array('home', translate_inline($capitalhome ? "your home (capital)" : "your home"));
	if (in_array($here, $view['known'], true)) $rows[] = array('here', translate_inline("where you are"));
	$safe = false;
	$danger = false;
	foreach ($view['roads'] as [$a, $b, $dangerous]) {
		if ($dangerous) $danger = true; else $safe = true;
	}
	if ($safe) $rows[] = array('safe', translate_inline("safe road"));
	if ($danger) $rows[] = array('danger', translate_inline("dangerous road"));
	return $rows;
}

/** The height of a key of this many rows. */
function mapmaker_key_height(int $rows): int {
	return 12 + $rows * MAPMAKER_KEY_ROW;
}

/**
 * The key in the top left corner of the picture, as SVG markup (an empty string when it would have no rows): a box with a row
 * for each shape on the map, drawn in the same shapes and colours as the picture, each with its meaning in words. The group
 * has the id mapmaker-key.
 */
function mapmaker_key_svg(array $places, array $view, int $here, int $home): string {
	$rows = mapmaker_key_rows($places, $view, $here, $home);
	if (count($rows) === 0) return '';
	$x = MAPMAKER_KEY_X;
	$y = MAPMAKER_KEY_Y;
	$parts = array('<g id="mapmaker-key">');
	$parts[] = '<rect x="' . $x . '" y="' . $y . '" width="' . MAPMAKER_KEY_W . '" height="' . mapmaker_key_height(count($rows))
		. '" fill="none" stroke="currentColor" stroke-opacity="0.5" rx="4"/>';
	foreach ($rows as $i => [$shape, $label]) {
		$cy = $y + 6 + MAPMAKER_KEY_ROW / 2 + $i * MAPMAKER_KEY_ROW;
		$cx = $x + 20;
		switch ($shape) {
			case 'capital':
				$parts[] = '<rect x="' . ($cx - 7) . '" y="' . ($cy - 7) . '" width="14" height="14" fill="currentColor"/>';
				break;
			case 'home':
				$parts[] = '<polygon points="' . $cx . ',' . ($cy - 9) . ' ' . ($cx + 8) . ',' . ($cy - 1) . ' ' . ($cx + 8) . ',' . ($cy + 7) . ' '
					. ($cx - 8) . ',' . ($cy + 7) . ' ' . ($cx - 8) . ',' . ($cy - 1) . '" fill="currentColor"/>';
				break;
			case 'here':
				$parts[] = '<circle cx="' . $cx . '" cy="' . $cy . '" r="8" fill="none" stroke="#e0a800" stroke-width="3"/>';
				break;
			case 'safe':
				$parts[] = '<line x1="' . ($cx - 12) . '" y1="' . $cy . '" x2="' . ($cx + 12) . '" y2="' . $cy . '" stroke-width="3" stroke="currentColor" stroke-opacity="0.7" stroke-linecap="round"/>';
				break;
			default:
				$parts[] = '<line x1="' . ($cx - 12) . '" y1="' . $cy . '" x2="' . ($cx + 12) . '" y2="' . $cy . '" stroke-width="3" stroke="#c0392b" stroke-dasharray="7 4" stroke-linecap="round"/>';
		}
		$parts[] = '<text x="' . ($cx + 20) . '" y="' . ($cy + 5) . '" font-size="13" fill="currentColor">' . mapmaker_h($label) . '</text>';
	}
	$parts[] = '</g>';
	return implode('', $parts);
}

/** The player's map: the picture, how to read it, the list and how many places are still unmapped. */
function mapmaker_show_map(array $places): void {
	global $session;
	$known = array_intersect_key(mapmaker_known(), $places);
	$view = mapmaker_view($places, $known, mapmaker_known_roads());
	$here = mapmaker_here($places);
	$home = mapmaker_home($places);
	output("`^Your map`n");
	if (count($view['known']) === 0) {
		output("`7Your map is blank. Visit a village to put it on the map.`n`n");
		return;
	}
	rawoutput(mapmaker_svg($places, $view, mapmaker_layout($places), $here, $home));
	rawoutput(mapmaker_text_list($places, $view, $here, $home));
	if ($view['unmapped'] > 0) {
		output_notl("`7%s`0`n`n", sprintf_translate("%s places are still unmapped.", $view['unmapped']));
	} else {
		output("`7Every place is on your map.`n`n");
	}
}

// ---------------------------------------------------------------------------------------------------------------------------
// The pages.

/** The name of one purchase's or sale's action token: one for each place, as the game keeps one token for each name. */
function mapmaker_scope(string $op, int $villageid): string {
	return "mapmaker-" . $op . "-" . $villageid;
}

/** What that token is bound to: the player, the action, the place and the price. */
function mapmaker_context(string $op, int $villageid, int $price): string {
	return mapmaker_acct() . ":" . $op . ":" . $villageid . ":" . $price;
}

/** The form with one button for a purchase ($op "buy") or a sale ($op "sell"): a POST with a one-use token. */
function mapmaker_form(string $op, int $villageid, int $price): string {
	$label = $op === 'buy' ? translate_inline("Buy") : translate_inline("Sell");
	$url = "runmodule.php?module=mapmaker&op=" . $op . "&village=" . $villageid;
	return resurrection_content_form($url, mapmaker_scope($op, $villageid), mapmaker_context($op, $villageid, $price), resurrection_presentation('inline-form'))
		. '<button class="' . resurrection_button_class(true) . '">' . mapmaker_h($label) . '</button></form>';
}

/** A table of places with a price and a button: the maps for sale ($op "buy") or the places the player can sell ($op "sell"). */
function mapmaker_table(string $op, array $places, array $ids, int $price, int $gold): void {
	rawoutput('<table border="0" cellpadding="2" cellspacing="1" align="center"' . resurrection_presentation('grid-fit') . '>');
	rawoutput('<tr class="trhead"><td>' . mapmaker_h(translate_inline("Place")) . '</td><td>' . mapmaker_h(translate_inline("Gold")) . '</td><td></td></tr>');
	$i = 0;
	foreach ($ids as $id) {
		rawoutput('<tr class="' . ($i % 2 ? 'trdark' : 'trlight') . '"><td>');
		output_notl("`7%s`0", $places[$id]['name']);
		rawoutput('</td><td align="right">');
		output_notl("`^%s`0", number_format($price));
		rawoutput('</td><td>');
		if ($op === 'buy' && $gold < $price) output("`7Not enough gold.`0");
		else rawoutput(mapmaker_form($op, $id, $price));
		rawoutput('</td></tr>');
		$i++;
	}
	rawoutput('</table>');
}

/** The shop: the flavour text, the player's map, the maps for sale and the places to sell. $report is the text of what has just happened. */
function mapmaker_page_shop(array $places, string $report): void {
	global $session;
	if ($report !== '') output_notl("%s`n", $report);
	output("`7A narrow shop that smells of ink and old vellum. Maps hang from the rafters, and in the window light a stooped cartographer bends over a sheet and mutters about the lie of the land.`n`n");
	$known = array_intersect_key(mapmaker_known(), $places);
	output("`^You have `@%s`^ gold.`n`n", number_format((int)$session['user']['gold']));
	mapmaker_show_map($places);

	$buyprice = mapmaker_buy_price();
	$sale = mapmaker_for_sale($places, $known);
	output("`^Maps for sale`n");
	if (count($sale) === 0) {
		output("`7The cartographer has no map you do not already have.`n`n");
	} else {
		output("`7Each map shows the place and the roads from it to the places on your map.`n");
		mapmaker_table('buy', $places, $sale, $buyprice, (int)$session['user']['gold']);
		output_notl("`n");
	}

	$sellprice = mapmaker_sell_price();
	$sell = mapmaker_to_sell($places, $known);
	output("`^Places you can sell`n");
	if (mapmaker_start_all()) {
		output("`7The cartographer already has a map of every place.`n`n");
	} elseif (count($sell) === 0) {
		output("`7You have found no place that the cartographer lacks.`n`n");
	} else {
		output("`7The cartographer pays for the first notes on a place he has no map of.`n");
		mapmaker_table('sell', $places, $sell, $sellprice, (int)$session['user']['gold']);
		output_notl("`n");
	}
}

/** The page of the shop and of the map: op "shop", "buy", "sell" or "map". */
function mapmaker_page(): void {
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	if (!in_array($op, array('shop', 'buy', 'sell', 'map'), true)) $op = 'shop';
	$shop = "runmodule.php?module=mapmaker&op=shop";
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$places = mapmaker_places();
	if (count($places) > 0) mapmaker_atlas_ensure($places);
	$report = '';

	if (($op === 'buy' || $op === 'sell') && $post && count($places) > 0) {
		$id = (int)httpget('village');
		$known = array_intersect_key(mapmaker_known(), $places);
		$listed = $op === 'buy' ? in_array($id, mapmaker_for_sale($places, $known), true) : in_array($id, mapmaker_to_sell($places, $known), true);
		$refusal = $op === 'buy' ? "You did not buy a map. Nothing was changed." : "You did not sell a map. Nothing was changed.";
		$hereText = "The cartographer will not buy notes on the very village he sits in. Bring him notes from elsewhere. Nothing was changed.";
		if (!$listed) {
			$text = ($op === 'sell' && $id > 0 && $id === mapmaker_here($places)) ? $hereText : $refusal;
			resurrection_refuse_page(409, $text, "The Cartographer", $text, array("Return to the Cartographer", $shop));
		}
		$price = $op === 'buy' ? mapmaker_buy_price() : mapmaker_sell_price();
		resurrection_consume_action(mapmaker_scope($op, $id), mapmaker_context($op, $id, $price));
		try {
			$report = $op === 'buy' ? mapmaker_buy($id) : mapmaker_sell($id);
		} catch (DomainException $error) {
			$why = array(
				'here' => $hereText,
				'gold' => "You do not have enough gold. Nothing was changed.",
				'stock' => "The cartographer already has a map of that place. Nothing was changed.",
				'known' => "You already have a map of that place. Nothing was changed.",
			);
			$text = $why[$error->getMessage()] ?? $refusal;
			resurrection_refuse_page(409, $text, "The Cartographer", $text, array("Return to the Cartographer", $shop));
		}
	}

	page_header("The Cartographer");
	if (count($places) === 0) {
		output("`7The cartographer's shop is shut. The roads of this land are not charted yet, so there is nothing to map.`n");
	} elseif ($op === 'map') {
		mapmaker_show_map($places);
		addnav("Maps");
		addnav("Back to the roads", "runmodule.php?module=villages&op=travel");
	} else {
		mapmaker_page_shop($places, $report);
		addnav("The Cartographer");
		addnav("Back to the shop", $shop);
	}
	villagenav();
	page_footer();
}

// ---------------------------------------------------------------------------------------------------------------------------
// The F.A.Q.

/**
 * The questions the Cartographer adds to the F.A.Q. (hook faq-entries): plain data in English (the game translates them in
 * the schema of the module), with the prices read from the settings now. Nothing about a player is read: the hook is asked
 * for visitors too. None when the Villages module is off.
 */
function mapmaker_faq_entries(): array {
	if (!is_module_active('villages')) return array();
	$buy = mapmaker_buy_price();
	$sell = mapmaker_sell_price();
	$entries = array();
	$entries[] = array('title' => "What is the Cartographer?", 'section' => 'Places', 'order' => 0,
		'text' => "The Cartographer is a shop in every village; its link is in the village menu. It shows your map: the villages and roads you have found. It also sells maps of places you have not seen, and buys your notes on places it has no map of.");
	$entries[] = array('title' => "How do places get on my map?", 'section' => 'Game play', 'order' => 0,
		'text' => "A village goes on your map the first time you stand in it. When you travel from one village to another, the road you took goes on your map too. Places you have not found are not drawn, and the map says how many are still missing. The map keeps its shape as you find more: a place never moves.");
	$entries[] = array('title' => "What do the lines on my map mean?", 'section' => 'Game play', 'order' => 10,
		'text' => "A solid line is a safe road and a red dashed line is a dangerous one, where travellers are more likely to be ambushed. A square is the capital, a small house is your home village (a house on the capital means home is the capital) and a gold ring is the place you are in. A key in the top left corner of the picture shows the shapes, and a list under the picture gives the same facts in words. The Travel page has a link to your map too, when the game's staff allow it.");
	$entries[] = array('title' => "How do I buy a map?", 'section' => 'Money and items', 'order' => 0,
		'text' => "Open the Cartographer and look under Maps for sale. Each place the cartographer has a map of and you do not yet know costs " . number_format($buy) . " gold. A bought map puts the place on your map, with its roads to the places you already know. It costs the same whether you have visited or not, and only places a road leads to are offered.");
	if (mapmaker_start_all()) {
		$text = "Not here: the cartographer already has a map of every place, so he has nothing to buy from you.";
	} else {
		$text = "Yes. If you have been to a place the cartographer has no map of, he pays " . number_format($sell) . " gold for your notes, and the place goes into his stock for everyone to buy. Only the first notes on a place are paid, so if another traveller got there first you get nothing. A map you bought cannot be sold, and he will not buy notes on the village you are standing in: bring him notes from elsewhere.";
	}
	$entries[] = array('title' => "Can I sell a place I found?", 'section' => 'Money and items', 'order' => 10, 'text' => $text);
	return $entries;
}
