<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function timeturner_getmoduleinfo() {
	$info = array(
		"name"=>"Time Turner",
		"version"=>"2.1.0",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/timeturner/timeturner.zip",
		"settings"=>array(
			"Time Turner Settings,title",
			"cost"=>"Cost in Donation points,int,0,1000000|500",
			"maxdays"=>"After how many days of feebleness do effects show?,range,3,20,1|5",
			"daysperuse"=>"How many days of feebleness are gained by use?,range,3,20,1|3",
		),
		"prefs"=>array(
			"Time Turner Preferences,title",
			"count"=>"How many Time Turners does this player have,int,0,1000000|0",
			"feeble"=>"How many days of feebleness have accumulated,int,0,10000|0",
			"affected"=>"Is the feeble buff in effect?,bool|0",
		)
	);
	return $info;
}

function timeturner_install() {
	module_addhook("village");
	module_addhook("newday");
	module_addhook("pointsdesc");
	module_addhook("lodge");
	module_addhook("scene");
	return true;
}

function timeturner_uninstall() {
	return true;
}

/** The price in donation points, never negative. */
function timeturner_cost(): int {
	return max(0, (int)get_module_setting("cost", "timeturner"));
}

/** The days of feebleness after which the effects show, 3 to 20. */
function timeturner_maxdays(): int {
	return max(3, min(20, (int)get_module_setting("maxdays", "timeturner")));
}

/** The days of feebleness one use adds, 3 to 20. */
function timeturner_perUse(): int {
	return max(3, min(20, (int)get_module_setting("daysperuse", "timeturner")));
}

/** The Time Turners the player holds. */
function timeturner_count(): int {
	return max(0, (int)get_module_pref("count", "timeturner"));
}

/** The days of feebleness the player has built up. */
function timeturner_feeble(): int {
	return max(0, (int)get_module_pref("feeble", "timeturner"));
}

/** The donation points the player can still spend. */
function timeturner_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

function timeturner_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		// Not on its 'use' page: it happens in another place and keeps that place's scene.
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'timeturner' && ($_GET['op'] ?? '') !== 'use') {
			$args['file'] = 'assets/timeturner/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Time Turner");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("A Time Turner (%s points). This item grants a new day, but there might be a cost!");
		$str = sprintf($str, timeturner_cost());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("Buy a Time Turner (%s points)",timeturner_cost()),
					"runmodule.php?module=timeturner&op=start");
		break;
	case "village":
		$count = timeturner_count();
		if ($count >= 1) {
			tlschema($args['schemas']['othernav']);
			addnav($args['othernav']);
			tlschema();
			addnav(array("U?Use a Time Turner (`#%s`0 left)", $count),
					"runmodule.php?module=timeturner&op=use");
		}
		break;
	case "newday":
		$feeb = timeturner_feeble();
		if ($feeb > 0) {
			$feeb--;
			set_module_pref("feeble", $feeb, "timeturner");
			$maxdays = timeturner_maxdays();
			if ($feeb >= $maxdays ||
					($feeb >= 0 && (int)get_module_pref("affected", "timeturner"))) {
				output("`n`\$Your muscles and bones feel weak, as if you are far older than your real age!`0`n");
				apply_buff("feeble", array(
					"name"=>"Feeble",
					"atkmod"=>.25,
					"defmod"=>.25,
					"dmgmod"=>.25,
					"rounds"=>-1,
					"schema"=>"module-timeturner",
				));
				set_module_pref("affected", 1, "timeturner");
			} elseif ($feeb > ($maxdays - timeturner_perUse())) {
				output("`n`\$The aches in your muscles make you think that old age is catching up to you too soon.`0`n");
			}
			if ($feeb <= 0) {
				set_module_pref("feeble", 0, "timeturner");
				set_module_pref("affected", 0, "timeturner");
			}
		} elseif ((int)get_module_pref("feeble", "timeturner") !== 0 || (int)get_module_pref("affected", "timeturner") !== 0) {
			// No feebleness left (or a stored value below 0): the effect is over, whatever was left behind.
			set_module_pref("feeble", 0, "timeturner");
			set_module_pref("affected", 0, "timeturner");
		}
		break;
	}

	return $args;
}

/** What a form is bound to: the player, what it does, and the figures it showed. */
function timeturner_context(string $what): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $what . ":" . timeturner_cost() . ":" . timeturner_count() . ":" . timeturner_feeble() . ":" . (int)$session['user']['age'] . ":" . (string)$session['user']['lastnewday'];
}

function timeturner_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op !== "start" && $op !== "yes" && $op !== "no" && $op !== "use") $op = "start";
	$cost = timeturner_cost();
	$lodgeway = array("Return to the Lodge", "lodge.php");
	$villageway = array("Return to the village", "village.php");
	$bought = false;
	$used = false;
	$feeble = 0;

	if ($post) {
		if ($op === "start" || $op === "no") {
			// The first page of the purchase only asks; only its confirming form buys.
			resurrection_require_post();
			$refusal = "You did not buy a Time Turner. Nothing was changed.";
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $lodgeway);
		} elseif ($op === "use") {
			$refusal = "You did not use a Time Turner. Nothing was changed.";
			// A new day is already due: it comes first, and a Time Turner used now would be wasted on it.
			if (resurrection_day_rolled_over()) {
				resurrection_require_post();
				resurrection_refuse_page(409, $refusal, "Time Turner", $refusal, array("Begin the new day", "newday.php"));
			}
			resurrection_consume_action("timeturner-use", timeturner_context("use"));
			try {
				$feeble = resurrection_player_mutation(function () {
					global $session;
					// What the offer was made on, checked again on the locked account.
					if (empty($session['user']['alive'])) throw new DomainException('Not alive.');
					if ((string)$session['user']['specialinc'] !== '' || (string)$session['user']['badguy'] !== '') throw new DomainException('Busy.');
					if (resurrection_day_rolled_over()) throw new DomainException('A new day is due.');
					$count = timeturner_count();
					if ($count < 1) throw new DomainException('No Time Turner left.');
					set_module_pref("count", $count - 1, "timeturner");
					$feeble = min(10000, timeturner_feeble() + timeturner_perUse());
					set_module_pref("feeble", $feeble, "timeturner");
					debuglog("Used a Time Turner.");
					$session['user']['age'] = max(0, (int)$session['user']['age'] - 1);
					// The extra new day: yesterday's mark makes the game's own new day due again, and it runs through
					// newday.php as every new day does (the mark is set to today when the day is begun).
					$session['user']['lastnewday'] = gmdate('Y-m-d', gametime() - 86400);
					return $feeble;
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Time Turner", $refusal, $villageway);
			}
			$used = true;
		} else {
			$refusal = "You did not buy a Time Turner. Nothing was changed.";
			resurrection_consume_action("timeturner-buy", timeturner_context("buy"));
			try {
				resurrection_player_mutation(function () {
					global $session;
					$cost = timeturner_cost();
					// What the offer was made on, checked again on the locked account.
					if (timeturner_points() < $cost) throw new DomainException('Not enough points.');
					set_module_pref("count", timeturner_count() + 1, "timeturner");
					$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
					debuglog("spent $cost donation points on a Time Turner");
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $lodgeway);
			}
			$bought = true;
		}
	}

	if ($op === "use") {
		page_header("Time Turner");
		if ($used) {
			output("`^Taking one of the silver hourglass charms from your pocket, you hold it up to the light.`n`n");
			output("The hourglass begins to spin faster and faster and you get dizzy watching it.`n`n");
			output("After a few minutes, you are so dizzy that you need to sit down.`n`n");
			output("As you collapse to the ground, the charm gives off a burst of light. ");
			output("When your eyes clear, you look up and see the familiar sights of %s, but you could swear you've seen all of this before!", $session['user']['location']);
			if ($feeble > (timeturner_maxdays() - timeturner_perUse() - 1)) {
				output("`n`n`\$Your muscles ache and you get the feeling that you might be using this magic too often!`0`n");
			}
			addnav("C?Continue","newday.php");
		} else {
			resurrection_checkday_on_rollover();
			if (timeturner_count() > 0 && !empty($session['user']['alive'])) {
				output("`^You hold one of the silver hourglass charms up to the light. You have `#%s`^ of them. Breaking one brings a new day at once, and it leaves you feebler: %s more days of aching.`n`n", timeturner_count(), timeturner_perUse());
				rawoutput(resurrection_content_form("runmodule.php?module=timeturner&op=use", "timeturner-use", timeturner_context("use"))
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(translate_inline("Break a Time Turner"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			} else {
				output("`^You have no Time Turner to use.");
			}
			addnav("Return to the village", "village.php");
		}
		page_footer();
	}

	page_header("Hunter's Lodge");
	if ($bought) {
		output("`^J. C. Petersen smiles, and drops one of the charms into your hand.`n`n");
		output("`^You carefully place the charm into your pocket, and remind yourself to remember that it is there.`n`n");
		addnav("Return");
		addnav("L?Return to the Lodge","lodge.php");
	} elseif ($op === "no") {
		output("`^J. C. Petersen glances up at you from the box.`n`n");
		output("`\$\"Well, I will have some in stock for a while if you ever change your mind.\"");
		addnav("Return");
		addnav("L?Return to the Lodge","lodge.php");
	} elseif (timeturner_points() >= $cost) {
		$count = timeturner_count();
		output("`^J. C. Petersen reaches up and blows the thick layer of dust off a small, copper box.  Within the box are tiny silver charms shaped like hourglasses.`n`n");
		output("`\$\"These are `^Time Turners`\$.  When broken, they release a potent magic which will rewind time to the beginning of the day.  Be `^warned`\$ though, play with time too much and you might become old and frail far before your time!  Do you wish to purchase one?\"`^");
		if ($count == 1) {
			output("`n`nYou currently have 1 Time Turner.`n");
		} else {
			output("`n`nYou currently have %d Time Turners.`n", $count);
		}
		rawoutput(resurrection_content_form("runmodule.php?module=timeturner&op=yes", "timeturner-buy", timeturner_context("buy"))
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Yes, buy a Time Turner"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Return");
		addnav("L?Return to the Lodge","lodge.php");
		addnav("Purchase one?");
		addnav("No","runmodule.php?module=timeturner&op=no");
	} else {
		output("`^J. C. Petersen stares at you for a moment then looks away as you realize that you don't have enough points to purchase this item.");
		addnav("Return");
		addnav("L?Return to the Lodge","lodge.php");
	}
	page_footer();
}
