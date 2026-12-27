<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Stat Panel
Author: Eric Baugh
Version: 1.0.0
About: One panel of optional extra lines for the character stats: age, gold in the bank, charm, dragon kills, drunkenness and more. The admin picks which lines exist and each player picks which ones to see.
Translation Ready
*/

/**
 * The lines this module can add. Each has a short key, the wording of its admin setting ("allow<key>") and of the
 * player's preference ("user_show<key>"), and whether a new player sees it at first.
 * The compliment is not a line of its own: it is a word beside the charm number, with its own switch.
 */
function statpanel_lines(): array {
	return array(
		'age'       => array("Age in years", "Show my age", 0),
		'bank'      => array("Gold in the bank (on its own line or beside gold on hand)", "Show my gold in the bank", 0),
		'charm'     => array("Charm", "Show my charm", 0),
		'dk'        => array("Dragon kills", "Show my dragon kills", 1),
		'daysdk'    => array("Days since the last dragon kill", "Show the days since my last dragon kill", 1),
		'master'    => array("Whether the master has been seen today", "Show whether I have seen my master today", 0),
		'favor'     => array("Favor with the overlord of the dead (for the living)", "Show my favor while I am alive", 0),
		'donation'  => array("Donation points", "Show my donation points", 0),
		'pvp'       => array("Player fights left today", "Show the player fights I have left today", 0),
		'weapon'    => array("Weapon damage", "Show my weapon damage", 0),
		'armor'     => array("Armor strength", "Show my armor strength", 0),
		'drunk'     => array("Drunkenness (needs the drinks module)", "Show how drunk I am", 0),
	);
}

function statpanel_getmoduleinfo(){
	$settings = array("Stat Panel - Lines players may choose to show,title");
	$prefs = array("Stat Panel - Lines I show,title");
	foreach (statpanel_lines() as $key => $line) {
		$settings["allow" . $key] = $line[0] . ",bool|1";
		$prefs["user_show" . $key] = $line[1] . ",bool|" . $line[2];
	}
	$settings["allowcompliment"] = "A word about looks beside the charm number,bool|1";
	$prefs["user_showcompliment"] = "Add a word about my looks to the charm line,bool|0";
	$prefs["user_bankstyle"] = "Show my bank balance,enum,0,on its own line,1,beside my gold on hand|0";
	$prefs["user_drunkstyle"] = "Show how drunk I am as,enum,0,a word,1,a bar|0";
	$prefs["user_weaponstyle"] = "Show my weapon damage as,enum,0,on its own line,1,beside my weapon|0";
	$prefs["user_armorstyle"] = "Show my armor strength as,enum,0,on its own line,1,beside my armor|0";
	return array(
		"name"=>"Stat Panel",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Stat Display",
		"description"=>"One panel of optional extra lines for the character stats. The admin picks which lines exist and each player picks which ones to see.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/statpanel/statpanel.zip",
		"settings"=>$settings,
		"prefs"=>$prefs,
	);
}

function statpanel_install(){
	module_addhook("charstats");
	return true;
}

function statpanel_uninstall(){
	return true;
}

function statpanel_dohook($hookname, $args){
	if ($hookname === "charstats") statpanel_addlines();
	return $args;
}

/** A word for how good-looking a charm number is, in five steps. */
function statpanel_compliment(int $charm): string {
	if ($charm >= 70) return "Breathtaking";
	if ($charm >= 50) return "Dazzling";
	if ($charm >= 30) return "Striking";
	if ($charm >= 10) return "Pleasant";
	return "Unremarkable";
}

/** A word for how drunk a player is (0 to 100), and the colour the bar shows it in. */
function statpanel_drunk_word(int $drunk): string {
	if ($drunk >= 80) return "Under the Table";
	if ($drunk >= 60) return "Staggering";
	if ($drunk >= 40) return "Sloshed";
	if ($drunk >= 20) return "Tipsy";
	if ($drunk >= 5) return "Merry";
	return "Sober";
}

/** The five-cell bar for a drunkenness of 0 to 100, each cell worth 20: green while it is light, yellow, then red. */
function statpanel_drunk_bar(int $drunk): string {
	$drunk = max(0, min(100, $drunk));
	$filled = (int)round($drunk / 20);
	$colour = $drunk >= 70 ? "`\$" : ($drunk >= 40 ? "`^" : "`@");
	return $colour . str_repeat("▰", $filled) . "`7" . str_repeat("▱", 5 - $filled) . "`0";
}

/**
 * Adds the lines this player has switched on, among those the admin allows, to the character panel. Everything it
 * shows is already in the player's session; the only thing read from elsewhere is the drunkenness from the drinks
 * module, and the game keeps each module's settings and a player's preferences after one read. A line whose data is
 * not there (no drinks module, no donation points, no favor) is left out rather than shown empty.
 */
function statpanel_addlines(): void {
	global $session;
	$u = $session['user'] ?? null;
	if (!is_array($u)) return;
	$alive = !empty($u['alive']);
	$on = array();
	foreach (statpanel_lines() as $key => $line) {
		if (get_module_setting("allow" . $key, "statpanel") && get_module_pref("user_show" . $key, "statpanel")) $on[$key] = true;
	}
	if (!$on) return;

	if (isset($on['age'])) {
		$years = 16 + max(0, (int)$u['age']);
		setcharstat("Personal Info", translate_inline("Age", "statpanel"), sprintf(translate_inline("%s years", "statpanel"), $years));
	}
	if (isset($on['bank'])) {
		$bank = (int)$u['goldinbank'];
		$shown = $bank < 0 ? "`\$" . $bank . "`^" : (string)$bank;
		if ($alive && get_module_pref("user_bankstyle", "statpanel") == 1) {
			// Beside the gold on hand, only while there is something in the bank or owed.
			if ($bank != 0) {
				$note = function_exists('check_temp_stat') ? check_temp_stat("gold", 1) : "";
				setcharstat("Personal Info", "Gold", (int)$u['gold'] . $note . " (" . $shown . ")");
			}
		} else {
			setcharstat("Personal Info", translate_inline("Gold in Bank", "statpanel"), $shown);
		}
	}
	if (isset($on['charm'])) {
		$charm = (int)$u['charm'];
		$text = (string)$charm;
		if (get_module_setting("allowcompliment", "statpanel") && get_module_pref("user_showcompliment", "statpanel")) {
			$text .= " (" . translate_inline(statpanel_compliment($charm), "statpanel") . ")";
		}
		setcharstat("Personal Info", translate_inline("Charm", "statpanel"), $text);
	}
	if ($alive && isset($on['favor']) && (int)$u['deathpower'] > 0) {
		setcharstat("Personal Info", translate_inline("Favor", "statpanel"), (int)$u['deathpower']);
	}
	if (isset($on['donation']) && (int)$u['donation'] > 0) {
		$left = max(0, (int)$u['donation'] - (int)$u['donationspent']);
		setcharstat("Personal Info", translate_inline("Donation Points", "statpanel"),
			sprintf(translate_inline("%s of %s", "statpanel"), $left, (int)$u['donation']));
	}
	if ($alive && isset($on['master'])) {
		setcharstat("Personal Info", translate_inline("Master", "statpanel"),
			translate_inline(!empty($u['seenmaster']) ? "Seen today" : "Not seen today", "statpanel"));
	}
	if ($alive && isset($on['drunk']) && is_module_active("drinks")) {
		$drunk = get_module_pref("drunkeness", "drinks");
		if (is_numeric($drunk)) {
			$drunk = (int)$drunk;
			$value = get_module_pref("user_drunkstyle", "statpanel") == 1 ? statpanel_drunk_bar($drunk)
				: translate_inline(statpanel_drunk_word($drunk), "statpanel");
			setcharstat("Vital Info", translate_inline("Drunkenness", "statpanel"), $value);
		}
	}
	if (isset($on['dk'])) {
		setcharstat("Extra Info", translate_inline("Dragon Kills", "statpanel"), (int)$u['dragonkills']);
	}
	if (isset($on['daysdk'])) {
		setcharstat("Extra Info", translate_inline("Days Since Dragon Kill", "statpanel"), max(0, (int)$u['age']));
	}
	if ($alive && isset($on['pvp'])) {
		setcharstat("Extra Info", translate_inline("PvP Fights", "statpanel"), (int)$u['playerfights']);
	}
	if (isset($on['weapon'])) {
		if (get_module_pref("user_weaponstyle", "statpanel") == 1) {
			// Beside the weapon's name on the Weapon row, which keeps any colour codes in the name.
			setcharstat("Equipment Info", "Weapon", $u['weapon'] . "`0 (" . (int)$u['weapondmg'] . ")");
		} else {
			setcharstat("Equipment Info", translate_inline("Weapon Damage", "statpanel"), (int)$u['weapondmg']);
		}
	}
	if (isset($on['armor'])) {
		if (get_module_pref("user_armorstyle", "statpanel") == 1) {
			setcharstat("Equipment Info", "Armor", $u['armor'] . "`0 (" . (int)$u['armordef'] . ")");
		} else {
			setcharstat("Equipment Info", translate_inline("Armor Strength", "statpanel"), (int)$u['armordef']);
		}
	}
}
