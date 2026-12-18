<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function dragonpoints_getmoduleinfo(){
	$info = array(
		"name"=>"Dragon points reset",
		"author"=>"ShadowRaven<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragonpoints/dragonpoints.zip",
		"description"=>"Players can spend Donation points to reset their Dragon points and redistribute them..",
		"settings"=>array(
			"Lodge Settings,title",
			"cost"=>"Donation points needed to reset Dragon points,int,0,1000000|1000",
			"limited"=>"Is this only for a limited time?,bool|1",
		),
		"prefs"=>array(
			"Dragon points reset User Preferences,title",
			"times"=>"How many times has this user reset points?,int,0,1000000|0",
		),
	);
	return $info;
}
function dragonpoints_install(){
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook("scene");
	return true;
}
function dragonpoints_uninstall(){
	return true;
}

/** The price in donation points, never negative. */
function dragonpoints_cost(): int {
	return max(0, (int)get_module_setting("cost", "dragonpoints"));
}

/** The donation points the player can still spend. */
function dragonpoints_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

/**
 * What a reset would take away, by kind: the four kinds the game itself sells (hp, at, de, ff), and how many points of
 * any other kind (added by other modules, whose own effects this module cannot undo) stay spent.
 * @return array{hp:int,at:int,de:int,ff:int,other:int}
 */
function dragonpoints_tally(): array {
	global $session;
	$tally = array("hp"=>0, "at"=>0, "de"=>0, "ff"=>0, "other"=>0);
	$points = $session['user']['dragonpoints'];
	if (!is_array($points)) return $tally;
	foreach ($points as $point) {
		if (is_string($point) && isset($tally[$point]) && $point !== "other") $tally[$point]++;
		else $tally["other"]++;
	}
	return $tally;
}

/** The text of what a reset takes away, for the offer and the confirmation. */
function dragonpoints_tallytext(array $tally): string {
	$parts = array();
	if ($tally['hp'] > 0) $parts[] = sprintf_translate("%s maximum hitpoints (%s points)", $tally['hp'] * 5, $tally['hp']);
	if ($tally['at'] > 0) $parts[] = sprintf_translate("%s attack", $tally['at']);
	if ($tally['de'] > 0) $parts[] = sprintf_translate("%s defense", $tally['de']);
	if ($tally['ff'] > 0) $parts[] = sprintf_translate("%s forest fights each day", $tally['ff']);
	return implode(", ", $parts);
}

function dragonpoints_dohook($hookname,$args){
	global $session;
	switch ($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'dragonpoints') {
			$args['file'] = 'assets/dragonpoints/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Dragon points reset");
		}
		break;
	case "lodge":
		if (dragonpoints_points() >= dragonpoints_cost()) {
			addnav("Reset Dragon points","runmodule.php?module=dragonpoints&op=reset");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		if ((int)get_module_setting("limited", "dragonpoints") == 1) {
			$str = translate("Reset your Dragon points to redistribute. `#%s points `^**Limited time only.**`0");
		} else {
			$str = translate("Reset your Dragon points to redistribute. `#%s points`0");
		}
		$str = sprintf($str, dragonpoints_cost());
		output($format, $str, true);
		break;
	}
	return $args;
}

/** What the confirming form is bound to: the player, the price and the stats and points the reset works on. */
function dragonpoints_context(): string {
	global $session;
	restore_buff_fields();
	$state = array((int)$session['user']['acctid'], dragonpoints_cost(), (int)$session['user']['level'], (int)$session['user']['dragonkills'],
		(int)$session['user']['maxhitpoints'], (int)$session['user']['attack'], (int)$session['user']['defense'], dragonpoints_tally());
	calculate_buff_fields();
	return hash('sha256', json_encode($state));
}

function dragonpoints_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/buffs.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$refusal = "Your Dragon points were not reset. Nothing was changed.";
	$way = array("Return to the Lodge", "lodge.php");
	$cost = dragonpoints_cost();
	$done = false;
	$taken = array();

	if ($post) {
		// Only the confirming form resets.
		if ($op !== "reset2") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "JCP's Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("dragonpoints-reset", dragonpoints_context());
		try {
			$taken = resurrection_player_mutation(function () {
				global $session;
				$cost = dragonpoints_cost();
				// What the offer was made on, checked again on the locked account.
				if ((int)$session['user']['level'] < 15) throw new DomainException('Below level 15.');
				if (dragonpoints_points() < $cost) throw new DomainException('Not enough points.');
				$tally = dragonpoints_tally();
				if ($tally['hp'] + $tally['at'] + $tally['de'] + $tally['ff'] < 1) throw new DomainException('Nothing to reset.');
				// Take back what the points gave (the game adds it when they are spent, and the next dragon kill only
				// recounts it): 5 hitpoints for hp, 1 attack, 1 defense. Forest fights are paid each new day from the
				// list, so removing the points is all that ff needs.
				$session['user']['maxhitpoints'] = max(1, (int)$session['user']['maxhitpoints'] - 5 * $tally['hp']);
				$session['user']['attack'] = max(0, (int)$session['user']['attack'] - $tally['at']);
				$session['user']['defense'] = max(0, (int)$session['user']['defense'] - $tally['de']);
				if ((int)$session['user']['hitpoints'] > (int)$session['user']['maxhitpoints']) {
					$session['user']['hitpoints'] = (int)$session['user']['maxhitpoints'];
				}
				// Points of other kinds stay spent.
				$kept = array();
				foreach ($session['user']['dragonpoints'] as $point) {
					if (!in_array($point, array("hp", "at", "de", "ff"), true)) $kept[] = $point;
				}
				$session['user']['dragonpoints'] = $kept;
				$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
				set_module_pref("times", (int)get_module_pref("times", "dragonpoints") + 1, "dragonpoints");
				debuglog("spent $cost donation points to reset dragon points (hp {$tally['hp']}, attack {$tally['at']}, defense {$tally['de']}, forest fights {$tally['ff']}, kept {$tally['other']})");
				return $tally;
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "JCP's Hunter's Lodge", $refusal, $way);
		}
		$done = true;
	}

	page_header("JCP's Hunter's Lodge");
	if ($done) {
		output("`&Your Points have been reset. The attack, defense and hitpoints they gave have been taken back as well, so the points are not counted twice.`n");
		output("Please click `@'Continue' `&to redistribute them.`n");
		addnav("`@Continue","village.php");
	} else {
		output("`&Clicking on `@'Reset Points'`& will reset your Dragon points to 0 and allow you to redistribute them.`n");
		$tally = dragonpoints_tally();
		if ((int)$session['user']['level'] < 15) {
			output("You must be at level 15 to use this funtion, please come back when you reach this level.");
		} elseif ($tally['hp'] + $tally['at'] + $tally['de'] + $tally['ff'] < 1) {
			output("You have no Dragon points to reset.");
		} elseif (dragonpoints_points() < $cost) {
			output("`7You need %s points available to reset your Dragon points.", $cost);
		} else {
			output("`nThis costs `^%s`& points and takes back `^%s`&. You can spend the points again right away.`n`n", $cost, dragonpoints_tallytext($tally));
			if ($tally['other'] > 0) {
				output("`7%s of your points were spent on something this reset cannot take back, and they stay spent.`n`n", $tally['other']);
			}
			rawoutput(resurrection_content_form("runmodule.php?module=dragonpoints&op=reset2", "dragonpoints-reset", dragonpoints_context())
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Reset Points"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
	}
	addnav("Return to the Lodge","lodge.php");
	page_footer();
}
