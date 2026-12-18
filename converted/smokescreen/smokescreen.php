<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function smokescreen_getmoduleinfo(){
	$info = array(
		"name"=>"Smoke Screen",
		"version"=>"2.1.0",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/smokescreen/smokescreen.zip",
		"settings"=>array(
			"Smokescreen Settings,title",
			"cost"=>"Smokescreen cost in Donation points,int,0,1000000|100",
			"chancefail"=>"Chance that the Smokescreen will not work,range,0,100,1|20",
		),
		"prefs"=>array(
			"Smokescreen Preferences,title",
			"hassmoke"=>"How many Smokescreens does this player have,int,0,1000000|0",
		)
	);
	return $info;
}

function smokescreen_install(){
	module_addhook("pointsdesc");
	module_addhook("lodge");
	module_addhook("forest");
	module_addhook("footer-forest");
	module_addhook("scene");
	return true;
}

function smokescreen_uninstall(){
	return true;
}

/** The price of one ampule in donation points, never negative. */
function smokescreen_cost(): int {
	return max(0, (int)get_module_setting("cost", "smokescreen"));
}

/** The chance in percent that an ampule is a dud, 0 to 100. */
function smokescreen_fail(): int {
	return max(0, min(100, (int)get_module_setting("chancefail", "smokescreen")));
}

/** The ampules the player holds. */
function smokescreen_have(): int {
	return max(0, (int)get_module_pref("hassmoke", "smokescreen"));
}

/** The donation points the player can still spend. */
function smokescreen_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

/**
 * Whether the player is in Lonestrider's thieves encounter and an ampule could help there: the thieves module is on,
 * the encounter is the event in progress, and the player is not an elf the thieves leave alone. Without the
 * thieves module this is always false.
 */
function smokescreen_thieves(): bool {
	global $session;
	if (!is_module_active("thieves")) return false;
	if ((string)$session['user']['specialinc'] !== 'module:thieves') return false;
	if ($session['user']['race'] == 'Elf' && get_module_setting("elffriend", "thieves")) return false;
	return true;
}

function smokescreen_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "scene":
		// Not on its 'use' and 'throw' pages: they happen in another place and keep that place's scene.
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'smokescreen' && !in_array(($_GET['op'] ?? ''), array('use', 'throw'), true)) {
			$args['file'] = 'assets/smokescreen/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Smoke Screen");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("A Smokescreen (%s points) that allows you to create a diversion.");
		$str = sprintf($str, smokescreen_cost());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("Buy a Smokescreen (%s points)", smokescreen_cost()),
				"runmodule.php?module=smokescreen&op=start");
		break;
	case "forest":
		// Resurrection's fight screen offers only the bundled specialties' abilities, so an ampule is thrown before
		// the fight, from the forest, and the smoke is there when the next fight starts.
		$hassmoke = smokescreen_have();
		if ($hassmoke <= 0) break;
		if (has_buff("smoke")) break;
		addnav("Diversion");
		addnav(array("Create smokescreen (%s ampules left)", $hassmoke),
				"runmodule.php?module=smokescreen&op=use");
		break;
	case "footer-forest":
		$hassmoke = smokescreen_have();
		if ($hassmoke <= 0) break;
		// Without the thieves module, or outside its encounter, there is nothing to escape from.
		if (!smokescreen_thieves()) break;
		$op = (string)httpget('op');
		// If we are just encountering the bandits, give the option!
		if ($op=="" || $op=="search") {
			output("`n`nYou recall purchasing a Smoke ampule earlier. ");
			output("Maybe it'll help!`0");
			addnav("Diversion");
			addnav(array("Create smokescreen (%s ampules left)", $hassmoke),
					"runmodule.php?module=smokescreen&op=throw");
		}
		break;
	}
	return $args;
}

/** What a form is bound to: the player, what it does, and the figures it showed. */
function smokescreen_context(string $what): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $what . ":" . smokescreen_cost() . ":" . smokescreen_have() . ":" . (int)has_buff("smoke")
		. ":" . (string)$session['user']['specialinc'] . ":" . (int)((string)$session['user']['badguy'] !== '');
}

function smokescreen_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/buffs.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if (!in_array($op, array("start", "yes", "no", "use", "throw"), true)) $op = "start";
	$cost = smokescreen_cost();
	$lodgeway = array("Return to the Lodge", "lodge.php");
	$forestway = array("Return to the forest", "forest.php");
	$result = "";

	if ($post) {
		if ($op === "start" || $op === "no") {
			// The first page of the purchase only asks; only its confirming form buys.
			resurrection_require_post();
			$refusal = "You did not buy a Smokescreen. Nothing was changed.";
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $lodgeway);
		} elseif ($op === "yes") {
			$refusal = "You did not buy a Smokescreen. Nothing was changed.";
			resurrection_consume_action("smokescreen-buy", smokescreen_context("buy"));
			try {
				resurrection_player_mutation(function () {
					global $session;
					$cost = smokescreen_cost();
					// What the offer was made on, checked again on the locked account.
					if (smokescreen_points() < $cost) throw new DomainException('Not enough points.');
					set_module_pref("hassmoke", smokescreen_have() + 1, "smokescreen");
					$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
					debuglog("spent $cost donation points on a Smokescreen");
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $lodgeway);
			}
			$result = "bought";
		} else {
			$refusal = "You did not throw an ampule. Nothing was changed.";
			resurrection_consume_action("smokescreen-" . $op, smokescreen_context($op));
			try {
				$result = resurrection_player_mutation(function () use ($op) {
					global $session;
					// What the offer was made on, checked again on the locked account.
					if (empty($session['user']['alive']) || (int)$session['user']['hitpoints'] < 1) throw new DomainException('Not alive.');
					if (smokescreen_have() < 1) throw new DomainException('No ampule left.');
					if ($op === "use") {
						if ((string)$session['user']['specialinc'] !== '' || (string)$session['user']['badguy'] !== '') throw new DomainException('Busy.');
						if (has_buff("smoke")) throw new DomainException('Smoke already hangs about you.');
					} elseif (!smokescreen_thieves()) {
						throw new DomainException('No thieves here.');
					}
					set_module_pref("hassmoke", smokescreen_have() - 1, "smokescreen");
					$dud = e_rand(1,100) <= smokescreen_fail();
					if ($op === "use") {
						debuglog("threw a Smokescreen before a fight" . ($dud ? " (a dud)" : ""));
						if ($dud) return "dud";
						apply_buff("smoke", array(
							"startmsg"=>"`)You toss the ampule that J. C. Petersen gave you and a cloud of smoke billows outward.`0",
							"name"=>"Smokescreen",
							"rounds"=>-1,
							"expireafterfight"=>1,
							"badguyatkmod"=>.9,
							"badguydefmod"=>.9,
							"badguydmgmod"=>.95,
							"schema"=>"module-smokescreen"
						));
						return "smoke";
					}
					debuglog("threw a Smokescreen to try and escape Lonestrider's Thieves" . ($dud ? " (a dud)" : ""));
					if ($dud) return "caught";
					$session['user']['specialinc'] = "";
					return "escaped";
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Smokescreen", $refusal, $forestway);
			}
		}
	}

	if ($op === "use") {
		page_header("Smokescreen");
		if ($post) {
			if ($result === "dud") {
				output("`)You toss the ampule that J. C. Petersen gave you, but nothing happens!  It must have been a dud!`0`n`n");
			} else {
				output("`)You toss the ampule that J. C. Petersen gave you and a cloud of smoke billows outward. It will still hang about you when your next fight begins, and thin out when that fight is over.`0`n`n");
			}
			output("You have %s ampules left.", smokescreen_have());
		} elseif ((string)$session['user']['specialinc'] !== '' || (string)$session['user']['badguy'] !== '') {
			output("`7This is no time to rummage for an ampule.");
		} elseif (has_buff("smoke")) {
			output("`7A cloud of smoke already hangs about you; another ampule would only be wasted.");
		} elseif (smokescreen_have() < 1 || empty($session['user']['alive'])) {
			output("`7You have no smoke ampule to throw.");
		} else {
			output("`7You take a grey smoke ampule from your pocket. Thrown now, it will make the smoke that confuses the next creature you meet: its attack and defense fall to nine tenths and its blows to 95%%, for that whole fight. You have %s ampules.`n`n", smokescreen_have());
			rawoutput(resurrection_content_form("runmodule.php?module=smokescreen&op=use", "smokescreen-use", smokescreen_context("use"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Throw the ampule"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
		addnav("F?Return to the Forest", "forest.php");
		page_footer();
	}

	if ($op === "throw") {
		page_header("Smokescreen");
		if ($post) {
			output("`6Quickly reaching into a pocket, you pull out a `)smoke`6 ampule and throw it at the feet of the thieves!`n`n");
			if ($result === "escaped") {
				output("`6A thick `)smokescreen`6 quickly encompases the area, and you hear the coughs of `\$Lonestrider`6 and his men as they try to make their way through to get you.`n`n");
				output("`^Not willing to stay here a second longer, you quickly make your escape!`0");
				addnav("Back to the Forest", "forest.php");
			} else {
				output("`6Nothing happens, and the thieves laugh at your feeble effort!");
				output("They swiftly surround you from all sides, and you have no choice but to fight!`0");
				addnav("Stand and Fight!","forest.php?op=stand");
			}
		} elseif (smokescreen_thieves() && smokescreen_have() > 0 && (string)$session['user']['badguy'] === '' && !empty($session['user']['alive'])) {
			output("`6You recall the smoke ampule in your pocket. Thrown at the feet of the thieves, it may give you the diversion you need to get away.`n`n");
			rawoutput(resurrection_content_form("runmodule.php?module=smokescreen&op=throw", "smokescreen-throw", smokescreen_context("throw"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Throw the ampule at the thieves"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			addnav("Back to the thieves", "forest.php");
		} else {
			output("`7There is nobody here to throw an ampule at.");
			addnav("F?Return to the Forest", "forest.php");
		}
		page_footer();
	}

	page_header("Hunter's Lodge");
	addnav("Return");
	addnav("L?Return to the Lodge","lodge.php");
	if ($result === "bought") {
		output("`7J. C. Petersen grins, and places the `)smoke`7 ampule into your hand.`n`n");
		output("He says, `\$\"Come back when you need more!\"`0");
	} elseif ($op === "no") {
		output("`7J. C. Petersen places the `)smoke`7 ampule back atop the shelf.`n`n");
		output("`\$\"As you wish, but let me know if you change your mind.\"`0");
	} elseif (smokescreen_points() >= $cost) {
		output("`7J. C. Petersen motions you over to a small shelf along a log wall. ");
		output("Atop the shelf are many small, grey ampules. ");
		output("He reaches up and takes one down for you to see.`n`n");
		output("`\$\"This is a `)smoke`\$ ampule.  I have a fairly large supply of these.  When thrown, they have a high liklihood of creating a large screen of smoke which can confuse your enemies or create a diversion when you need one! Do you wish to purchase one?\"");
		$hassmoke = smokescreen_have();
		if ($hassmoke == 1) {
			output("`n`nYou currently have 1 ampule in your possession.`n`n");
		} else {
			output("`n`nYou currently have %s ampules in your possession.`n`n", $hassmoke);
		}
		rawoutput(resurrection_content_form("runmodule.php?module=smokescreen&op=yes", "smokescreen-buy", smokescreen_context("buy"))
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Yes, buy a smoke ampule"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Purchase Smoke Ampule");
		addnav("No","runmodule.php?module=smokescreen&op=no");
	} else {
		output("`7J. C. Petersen shakes his head sadly and tells you to come back when you have more credit built up before attempting to buy this item.`0");
	}
	page_footer();
}
