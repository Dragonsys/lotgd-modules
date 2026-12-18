<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
function extraturns_getmoduleinfo(){
	$info = array(
		"name"=>"Extra Turns",
		"author"=>"Turock<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/extraturns/extraturns.zip",
		"settings"=>array(
			"Extra Turn Module Settings,title",
			"cost"=>"How much does 10 extra turns cost?,int,0,1000000|25"
		),
		"prefs"=>array(
			"Extra Turns User Preferences,title",
			"totalexturns"=>"How many extra turns does the player have?,int|0",
		),
	);
	return $info;
}

function extraturns_install(){
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook("forest");
	module_addhook("scene");
	return true;
}
function extraturns_uninstall(){
	return true;
}

/** The price of one vial of 10 turns in donation points, never negative. */
function extraturns_cost(): int {
	return max(0, (int)get_module_setting("cost", "extraturns"));
}

/** The donation points the player can still spend. */
function extraturns_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

/** The turns the player has stored. */
function extraturns_stored(): int {
	return max(0, (int)get_module_pref("totalexturns", "extraturns"));
}

function extraturns_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		// Not on its 'use' page: it happens in another place and keeps that place's scene.
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'extraturns' && ($_GET['op'] ?? '') !== 'use') {
			$args['file'] = 'assets/extraturns/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Extra Turns");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("10 Extra turns costs %s points.");
		$str = sprintf($str, extraturns_cost());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("10 Extra Turns (%s points)", extraturns_cost()),"runmodule.php?module=extraturns&op=buy");
		break;
	case "forest":
		if(extraturns_stored() > 0) {
			addnav("U?Use 10 Extra Turns","runmodule.php?module=extraturns&op=use");
		}
		break;
	}
	return $args;
}

/** What a form is bound to: the player, what it does, and the figures it showed. */
function extraturns_context(string $what): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $what . ":" . extraturns_cost() . ":" . extraturns_stored();
}

function extraturns_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op !== "use" && $op !== "buy" && $op !== "buyconfirm") $op = "buy";
	$cost = extraturns_cost();
	$usewayout = array("Return to the Forest", "forest.php");
	$buyway = array("Return to the Lodge", "lodge.php");
	$result = null;

	if ($post) {
		if ($op === "buy") {
			// The first page of the purchase only asks; only its confirming form buys.
			resurrection_require_post();
			$refusal = "You did not buy a Vial of Extra Turns. Nothing was changed.";
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $buyway);
		} elseif ($op === "use") {
			$refusal = "You did not use a vial. Nothing was changed.";
			// Today's fights come back with the new day, so a vial used after the rollover would be wasted.
			if (resurrection_day_rolled_over()) {
				resurrection_require_post();
				resurrection_refuse_page(409, $refusal, "Use Extra Turns", $refusal, $usewayout);
			}
			resurrection_consume_action("extraturns-use", extraturns_context("use"));
			try {
				$result = resurrection_player_mutation(function () {
					global $session;
					// What the offer was made on, checked again on the locked account.
					if (empty($session['user']['alive'])) throw new DomainException('Not alive.');
					$stored = extraturns_stored();
					if ($stored <= 0) throw new DomainException('No vial left.');
					$gain = min(10, $stored);
					$left = $stored - $gain;
					set_module_pref("totalexturns", $left, "extraturns");
					debuglog("used $gain extra turns");
					$session['user']['turns'] = (int)$session['user']['turns'] + $gain;
					return $left;
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Use Extra Turns", $refusal, $usewayout);
			}
		} else {
			$refusal = "You did not buy a Vial of Extra Turns. Nothing was changed.";
			resurrection_consume_action("extraturns-buy", extraturns_context("buy"));
			try {
				$result = resurrection_player_mutation(function () {
					global $session;
					$cost = extraturns_cost();
					// What the offer was made on, checked again on the locked account.
					if (extraturns_points() < $cost) throw new DomainException('Not enough points.');
					$stored = extraturns_stored() + 10;
					set_module_pref("totalexturns", $stored, "extraturns");
					$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
					debuglog("spent $cost donation points on a vial of 10 extra turns");
					return $stored;
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $buyway);
			}
		}
	}

	if ($op == "use") {
		page_header("Use Extra Turns");
		if ($post) {
			output("`%You cautiously unstopper a tiny vial of foul smelling liquid and, holding your breath, tip the contents into your mouth.");
			output("What an aweful taste!`n`n`^");
			output("You now have %s extra turns left.", $result);
			addnav("Continue","forest.php");
		} elseif (extraturns_stored() > 0 && !empty($session['user']['alive'])) {
			resurrection_checkday_on_rollover();
			output("`%You have `^%s`% extra turns stored in vials.`n`n", extraturns_stored());
			rawoutput(resurrection_content_form("runmodule.php?module=extraturns&op=use", "extraturns-use", extraturns_context("use"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Use 10 Extra Turns"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			addnav("Continue","forest.php");
		} else {
			output("`%You have no vial of extra turns to use.");
			addnav("Continue","forest.php");
		}
	} elseif ($op == "buyconfirm" && $post) {
		page_header("Hunter's Lodge");
		addnav("L?Return to the Lodge","lodge.php");
		output("`7J. C. Petersen reaches into his pocket and hands you a tiny vial. \"`&Use it in the forest when needed`7\", he says.`7`n`n");
		output("`nYou currently have %s extra turns.`n", $result);
	} else {
		// The offer (a bare visit to the confirming address shows it too and changes nothing).
		page_header("Hunter's Lodge");
		addnav("L?Return to the Lodge","lodge.php");
		output("`nYou currently have %s extra turns.`n", extraturns_stored());
		if (extraturns_points() >= $cost) {
			output("`7J. C. Petersen turns to you. \"`&A Vial of Extra Turns costs %s points.`7\", he says.  \"`&Will this suit you?`7\"`n`n", $cost);
			rawoutput(resurrection_content_form("runmodule.php?module=extraturns&op=buyconfirm", "extraturns-buy", extraturns_context("buy"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Yes, buy a vial"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			addnav("Confirm Extra Turn Purchase");
			addnav("No", "lodge.php");
		} else {
			output("`7J. C. Petersen looks down his nose at you. \"`&I'm sorry, but you do not have the %s points required to procure a Vial of Extra Turns.  Please return when you do and I'll be happy to sell you some.`7\"", $cost);
		}
	}
	page_footer();
}
