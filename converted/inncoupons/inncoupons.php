<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
function inncoupons_getmoduleinfo(){
	$info = array(
		"name"=>"Inn Coupons",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/inncoupons/inncoupons.zip",
		"settings"=>array(
			"Inn Coupons Module Settings,title",
			"cost"=>"How many donator points needed for ten free stays?,int,0,1000000|30",
		),
		"prefs"=>array(
			"Inn Coupons User Preferences,title",
			"availablestays"=>"How many inn stays are available?,int,0,1000000|0",
		),
	);
	return $info;
}

function inncoupons_install(){
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook("innrooms");
	module_addhook("scene");
	return true;
}
function inncoupons_uninstall(){
	return true;
}

/** The price of ten stays in donation points, never negative. */
function inncoupons_cost(): int {
	return max(0, (int)get_module_setting("cost", "inncoupons"));
}

/** The donation points the player can still spend. */
function inncoupons_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

/** Stays an older version kept in the player's donation config ('innstays'), read without changing anything. */
function inncoupons_legacy(): int {
	global $session;
	require_once __DIR__ . '/../src/Security/ScalarState.php';
	$config = \Resurrection\Security\ScalarState::read($session['user']['donationconfig'] ?? '');
	return is_array($config) ? max(0, (int)($config['innstays'] ?? 0)) : 0;
}

/** The stays the player has: the preference plus any left in the old place. */
function inncoupons_stays(): int {
	return max(0, (int)get_module_pref("availablestays", "inncoupons")) + inncoupons_legacy();
}

/** Inside a player mutation: moves the old place's stays into the preference and returns the total. */
function inncoupons_fold(): int {
	global $session;
	require_once __DIR__ . '/../src/Security/ScalarState.php';
	$total = inncoupons_stays();
	$config = \Resurrection\Security\ScalarState::read($session['user']['donationconfig'] ?? '');
	if (is_array($config) && array_key_exists('innstays', $config)) {
		unset($config['innstays']);
		$session['user']['donationconfig'] = serialize($config);
	}
	set_module_pref("availablestays", $total, "inncoupons");
	return $total;
}

function inncoupons_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		// Not on its 'room' page: it happens in another place and keeps that place's scene.
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'inncoupons' && ($_GET['op'] ?? '') !== 'room') {
			$args['file'] = 'assets/inncoupons/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Inn Coupons");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("The cost for ten free stays at the inn is %s points");
		$str = sprintf($str, inncoupons_cost());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("Inn Coupons (%s points)", inncoupons_cost()),
				"runmodule.php?module=inncoupons&op=innstays");
		break;
	case "innrooms":
		// The game asks for this hook only while no room is paid for today.
		$stays = inncoupons_stays();
		if ($stays > 10) {
			addnav(array("Show him your coupons for %s inn stays", $stays),
					"runmodule.php?module=inncoupons&op=room");
		} elseif ($stays > 1) {
			addnav(array("Show him your coupon for %s inn stays", $stays),
					"runmodule.php?module=inncoupons&op=room");
		} elseif ($stays == 1) {
			addnav(array("Show him your coupon for %s inn stay", $stays),
					"runmodule.php?module=inncoupons&op=room");
		}
		break;
	}
	return $args;
}

/** What a form is bound to: the player, what it does, and the figures it showed. */
function inncoupons_context(string $what): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $what . ":" . inncoupons_cost() . ":" . inncoupons_stays() . ":" . (int)$session['user']['boughtroomtoday'];
}

function inncoupons_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/sanitize.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op !== "room" && $op !== "innstays" && $op !== "innconfirm") $op = "innstays";
	$iname = getsetting("innname", LOCATION_INN);
	$cost = inncoupons_cost();
	$lodgeway = array("Return to the Lodge", "lodge.php");
	$innway = array("Return to the inn", "inn.php");
	$bought = false;

	if ($post) {
		if ($op === "innstays") {
			// The first page of the purchase only asks; only its confirming form buys.
			resurrection_require_post();
			$refusal = "You did not buy any inn coupons. Nothing was changed.";
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $lodgeway);
		} elseif ($op === "room") {
			$refusal = "You did not use a coupon. Nothing was changed.";
			// A day that rolled over has reset the room: a form from before it is not honoured after it.
			if (resurrection_day_rolled_over()) {
				resurrection_require_post();
				resurrection_refuse_page(409, $refusal, sanitize($iname), $refusal, $innway);
			}
			resurrection_consume_action("inncoupons-room", inncoupons_context("room"));
			try {
				resurrection_player_mutation(function () use ($iname) {
					global $session;
					// What the offer was made on, checked again on the locked account.
					if (empty($session['user']['alive'])) throw new DomainException('Not alive.');
					if ((int)$session['user']['boughtroomtoday'] !== 0) throw new DomainException('A room is already paid for.');
					$stays = inncoupons_fold();
					if ($stays < 1) throw new DomainException('No stay left.');
					set_module_pref("availablestays", $stays - 1, "inncoupons");
					debuglog("used an inn coupon for a room (" . ($stays - 1) . " stays left)");
					// The same as the inn's own room: the stay is paid, the player is signed out into the room.
					$session['user']['boughtroomtoday'] = 1;
					$session['user']['location'] = mb_substr((string)$iname, 0, 25);
					$session['user']['loggedin'] = 0;
					$session['user']['restorepage'] = "inn.php?op=strolldown";
					$session['user']['authversion'] = (int)$session['user']['authversion'] + 1;
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, sanitize($iname), $refusal, $innway);
			}
			resurrection_end_session();
			header('Location: index.php', true, 303);
			exit();
		} else {
			$refusal = "You did not buy any inn coupons. Nothing was changed.";
			resurrection_consume_action("inncoupons-buy", inncoupons_context("buy"));
			try {
				resurrection_player_mutation(function () {
					global $session;
					$cost = inncoupons_cost();
					// What the offer was made on, checked again on the locked account.
					if (inncoupons_points() < $cost) throw new DomainException('Not enough points.');
					$stays = inncoupons_fold() + 10;
					set_module_pref("availablestays", $stays, "inncoupons");
					$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
					debuglog("spent $cost donation points on ten inn stays ($stays stays now)");
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $lodgeway);
			}
			$bought = true;
		}
	}

	if ($op === "room") {
		// The offer (a bare visit shows it too and changes nothing).
		page_header(array("%s", sanitize($iname)));
		addnav("Return to the inn", "inn.php");
		$stays = inncoupons_stays();
		if (empty($session['user']['alive'])) {
			output("`7You are in no state to ask for a room.");
		} elseif ((int)$session['user']['boughtroomtoday'] !== 0) {
			output("`7You already paid for a room for the day.`n");
			addnav("Go to room", "inn.php?op=room&pay=1");
		} elseif ($stays < 1) {
			output("`7You have no inn coupon left.");
		} else {
			output("`7You show the bartender %s of your coupons for a free night at %s`7.`n`n", $stays == 1 ? translate_inline("the last") : translate_inline("one"), $iname);
			rawoutput(resurrection_content_form("runmodule.php?module=inncoupons&op=room", "inncoupons-room", inncoupons_context("room"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Use a coupon and go to your room"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
	} elseif ($bought) {
		page_header("Hunter's Lodge");
		addnav("L?Return to the Lodge","lodge.php");
		output("`7J. C. Petersen gives you a card that reads \"Coupon: Good for ten free stays at %s`7\"", $iname);
		output("`n`nYou now have %s free stays.", inncoupons_stays());
	} else {
		page_header("Hunter's Lodge");
		addnav("L?Return to the Lodge","lodge.php");
		if (inncoupons_points() >= $cost) {
			output("`7J. C. Petersen turns to you. \"`&Ten free nights in %s`& will cost %s points,`7\" he says.", $iname, $cost);
			output("\"`&Will this suit you?`7\"`n`n");
			rawoutput(resurrection_content_form("runmodule.php?module=inncoupons&op=innconfirm", "inncoupons-buy", inncoupons_context("buy"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Yes, buy ten inn stays"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			addnav("Confirm Inn Stays");
			addnav("No", "lodge.php");
		} else {
			output("`7J. C. Petersen looks down his nose at you.");
			output("\"`&I'm sorry, but you do not have the %s points required to purchase the coupons. Please return when you do and I'll be happy to sell them to you.`7\"", $cost);
		}
	}
	page_footer();
}
