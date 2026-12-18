<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function lodgedkpointreset_getmoduleinfo(){
	$info = array(
		"name"=>"Lodge DK Point Reset",
		"version"=>"2.1.0",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lodgedkpointreset/lodgedkpointreset.zip",
		"settings"=>array(
			"Lodge Reset Settings,title",
			"pointscost"=>"Costs how many DP for one rest,range,0,1000,50|500"
		),
		"prefs"=>array(
			"Lodge Reset Prefs,title",
			"resets"=>"How often has the user used it?,int,0,1000000|0",
		),
	);
	return $info;
}

function lodgedkpointreset_install(){
	module_addhook("lodge");
	// The original left its pointsdesc hook out (commented out); so does this version.
	module_addhook("scene");
	return true;
}

function lodgedkpointreset_uninstall(){
	return true;
}

/** The price of the next reset: the setting times the number of resets already made plus one. */
function lodgedkpointreset_cost(): int {
	return max(0, (int)get_module_setting('pointscost', 'lodgedkpointreset')) * (max(0, (int)get_module_pref('resets', 'lodgedkpointreset')) + 1);
}

/** The donation points the player can still spend. */
function lodgedkpointreset_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

/**
 * What a reset would take away, by kind: the four kinds the game itself sells (hp, at, de, ff), and how many points of
 * any other kind (added by other modules, whose own effects this module cannot undo) stay spent.
 * @return array{hp:int,at:int,de:int,ff:int,other:int}
 */
function lodgedkpointreset_tally(): array {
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

function lodgedkpointreset_dohook($hookname,$args){
	global $session;
	$cost = lodgedkpointreset_cost();
	switch ($hookname) {
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'lodgedkpointreset') {
				$args['file'] = 'assets/lodgedkpointreset/scene.webp';
				$args['alt'] = translate_inline("Hunter's Lodge: Lodge DK Point Reset");
			}
			break;
		case "pointsdesc":
			$args['count']++;
			$format = $args['format'];
			$str = translate("If you want to reset your dragonkill points for %s points");
			$str = sprintf($str, $cost);
			output($format, $str, true);
			break;
		case "lodge":
			// 1.1.2 greyed the entry out for a player short of points (a link of ""); the game draws no such entry, so
			// the link is always there and the page says what is missing.
			addnav("Resets");
			addnav(array("DK point reset (%s points)", $cost),"runmodule.php?module=lodgedkpointreset&op=enter");
			break;
	}
	return $args;
}

/** What the confirming form is bound to: the player, the price and the stats and points the reset works on. */
function lodgedkpointreset_context(): string {
	global $session;
	restore_buff_fields();
	$state = array((int)$session['user']['acctid'], lodgedkpointreset_cost(), (int)$session['user']['dragonkills'],
		(int)$session['user']['maxhitpoints'], (int)$session['user']['attack'], (int)$session['user']['defense'], lodgedkpointreset_tally());
	calculate_buff_fields();
	return hash('sha256', json_encode($state));
}

function lodgedkpointreset_run() {
	global $session;
	require_once("lib/sanitize.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/buffs.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op !== "confirm") $op = "enter";
	$refusal = "Your dragonkill points were not reset. Nothing was changed.";
	$way = array("Back to the Lodge", "lodge.php");
	$cost = lodgedkpointreset_cost();
	$done = false;

	if ($post) {
		// Only the confirming form resets.
		if ($op !== "confirm") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("lodgedkpointreset-reset", lodgedkpointreset_context());
		try {
			resurrection_player_mutation(function () {
				global $session;
				$cost = lodgedkpointreset_cost();
				// What the offer was made on, checked again on the locked account.
				if (lodgedkpointreset_points() < $cost) throw new DomainException('Not enough points.');
				$tally = lodgedkpointreset_tally();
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
				set_module_pref("resets", (int)get_module_pref("resets", "lodgedkpointreset") + 1, "lodgedkpointreset");
				debuglog(sprintf("Reset of dk points for %s donation points done (hp %s, attack %s, defense %s, forest fights %s, kept %s)!",
					$cost, $tally['hp'], $tally['at'], $tally['de'], $tally['ff'], $tally['other']));
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		$done = true;
	}

	page_header("Hunter's Lodge");
	addnav("Navigation");
	if ($done) {
		addnav("L?Return to the Lodge","lodge.php");
		output("`7\"`&Alright, you're all done ... have a lot of fun!`7\" says J.C. Peterson.");
		output("`n`n`7`bNote: The changes on your stats will show on the next page you hit. The attack, defense and hitpoints your points gave have been taken back too, so respend them now on your next page.`b");
		addnav("Continue to spend them", "village.php");
	} else {
		output("`7J. C. Petersen turns to you. \"`&You can reset all your spent dragonkill points for only %s points,`7\" he says.", $cost);
		$tally = lodgedkpointreset_tally();
		if ($tally['hp'] + $tally['at'] + $tally['de'] + $tally['ff'] + $tally['other'] < 1) {
			output("\"`&You think this is funny? Wanting to reset something but having nothing to reset! `\$Get out!`7\"`n");
			addnav("Back to the Lodge","lodge.php");
		} else {
			output("`n`nCurrently you have the following distribution:`n`n");
			$rec = array("at"=>"Attack","de"=>"Defense","ff"=>"Forest Fights","hp"=>"Hitpoints +5","other"=>"Other (kept)");
			rawoutput("<table" . resurrection_presentation('grid') . ">");
			foreach ($rec as $key=>$label) {
				if ($tally[$key] < 1) continue;
				rawoutput("<tr><td>");
				output_notl("`\$%s", translate_inline($label));
				rawoutput("</td><td>");
				output_notl("`v%s", (int)$tally[$key]);
				rawoutput("</td></tr>");
			}
			rawoutput("</table><br/>");
			if ($tally['hp'] + $tally['at'] + $tally['de'] + $tally['ff'] < 1) {
				output("`7\"`&Those points cannot be taken back, I am afraid.`7\"`n");
				addnav("Back to the Lodge","lodge.php");
			} elseif (lodgedkpointreset_points() < $cost) {
				output("`7\"`&You do not have the %s points this costs.`7\"`n", $cost);
				addnav("Back to the Lodge","lodge.php");
			} else {
				output("\"`\$Do you really want to reset?`nThis cannot be undone after you click \"`#`bYes`b`\$\"!`7\"`n`n");
				output("`7`bNote: You will be able to respend your points on the next page you open, so only reset when you have nothing more to do this day - else you will be pretty weak possibly. The attack, defense and hitpoints your points gave are taken back now.`b`n`n");
				if ($tally['other'] > 0) {
					output("`7%s of your points were spent on something this reset cannot take back, and they stay spent.`n`n", $tally['other']);
				}
				rawoutput(resurrection_content_form("runmodule.php?module=lodgedkpointreset&op=confirm", "lodgedkpointreset-reset", lodgedkpointreset_context())
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(translate_inline("Yes, reset my points"), ENT_QUOTES, 'UTF-8') . "</button></form>");
				addnav("Confirm");
				addnav("No", "lodge.php");
			}
		}
	}
	page_footer();
}
