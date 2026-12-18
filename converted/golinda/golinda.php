<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
function golinda_getmoduleinfo(){
	$info = array(
		"name"=>"Golinda",
		"author"=>"JT Traub, slightly modified by Christian Rutsch<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/golinda/golinda.zip",
		"settings"=>array(
			"Golinda Module Settings,title",
			"points"=>"How many points are needed to see Golinda during a day?,int,0,1000000|50",
			"costpercent"=>"How much of the normal healing cost is Golinda?,range,0,100,5|50",
			"blockhealer"=>"Block the Healer's nav if Golinda is available?,bool|0",
		),
		"prefs"=>array(
			"Golinda Module User Preferences,title",
			"paidtoday"=>"Has user already paid donation points today?,bool|0",
		),
	);
	return $info;
}

function golinda_install(){
	module_addhook("lodge");
	module_addhook("newday");
	module_addhook("pointsdesc");
	module_addhook("forest");
	module_addhook("scene");
	return true;
}
function golinda_uninstall(){
	return true;
}

/** The daily fee in donation points, never negative. */
function golinda_cost(): int {
	return max(0, (int)get_module_setting("points", "golinda"));
}

/** The donation points the player can still spend. */
function golinda_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

/**
 * Refund the points spent on the old version of Golinda (donationconfig['healer']), as the original did on every visit
 * to the Lodge or to Golinda. The stored value is read without objects; nothing happens when there is no such entry.
 */
function golinda_refund(){
	global $session;
	$config = \Resurrection\Security\ScalarState::read($session['user']['donationconfig']);
	if (!is_array($config) || empty($config['healer'])) return;
	$healer = is_numeric($config['healer']) ? (int)$config['healer'] : 0;
	$points = 150*(int)round($healer/10, 0);
	$points += 20*(int)round($healer%10, 0);
	$points = max(0, min($points, (int)$session['user']['donationspent']));
	$session['user']['donationspent'] = (int)$session['user']['donationspent'] - $points;
	unset($config['healer']);
	$session['user']['donationconfig'] = serialize($config);
	if ($points) {
		output("`^Due to changes in the way in which Golinda is handled, you have been refunded %s donation points!`n`n", $points);
	}
}

function golinda_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'golinda') {
			$args['file'] = 'assets/golinda/scene.webp';
			$args['alt'] = translate_inline("Healer: Golinda");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("The ability to visit Golinda, the Lodge Healer costs %s points per day.  Golinda's rates are %s%% those of the normal healer.");
		$str = sprintf($str, golinda_cost(), (int)get_module_setting("costpercent", "golinda"));
		output($format, $str, true);
		break;
	case "newday":
		set_module_pref("paidtoday", 0, "golinda");
		break;
	case "forest":
		if ((int)get_module_pref("paidtoday", "golinda")) {
			if (get_module_setting("blockhealer", "golinda")) blocknav("healer.php", true);
			addnav("Heal");
			addnav("Visit Golinda (already paid)","runmodule.php?module=golinda&op=enter&from=forest");
		}
		break;
	case "lodge":
		// Reimburse people points spent for old version of Golinda
		golinda_refund();

		$cost = golinda_cost();
		if ((int)get_module_pref("paidtoday", "golinda")) {
			addnav("Visit Golinda (already paid)","runmodule.php?module=golinda&op=enter");
		} else {
			addnav(array("Visit Golinda (%s points)", $cost),"runmodule.php?module=golinda&op=enter");
		}
		break;
	}
	return $args;
}

/** Golinda's price for a complete heal: the healer's formula with the healmultiply hook, times her percentage. */
function golinda_healcost(bool $quiet = false): int {
	global $session;
	$percent = max(0, min(100, (int)get_module_setting("costpercent", "golinda")))/100;
	$loglev = log(max(1, (int)$session['user']['level']));
	$missing = max(0, (int)$session['user']['maxhitpoints']-(int)$session['user']['hitpoints']);
	$healcost = ($loglev * $missing)+($loglev*10);
	// A module that hooks the price may print a line; a quiet call keeps it off a page that is not drawn yet.
	if ($quiet) set_block_new_output(true);
	$result = modulehook("healmultiply",array("alterpct"=>1.0));
	if ($quiet) set_block_new_output(false);
	$alter = is_array($result) && isset($result['alterpct']) && is_numeric($result['alterpct']) ? max(0.0, (float)$result['alterpct']) : 1.0;
	$healcost *= $alter;
	return (int)round($healcost * $percent, 0);
}

/** The potion sizes Golinda lists: 100% and 90% down to 10%. */
function golinda_percents(): array {
	return array(100, 90, 80, 70, 60, 50, 40, 30, 20, 10);
}

/** What a potion form is bound to: the player, the size, the figures it showed and the day's payment. */
function golinda_context(int $pct, int $healcost): string {
	global $session;
	return (int)$session['user']['acctid'] . ":buy:" . $pct . ":" . $healcost . ":" . golinda_cost() . ":" . (int)get_module_pref("paidtoday", "golinda")
		. ":" . (int)$session['user']['hitpoints'] . ":" . (int)$session['user']['maxhitpoints'];
}

/** The potion forms: one POST button per size. */
function golinda_potionnav($healcost, $from){
	$suffix = $from == 'forest' ? "&from=forest" : "";
	rawoutput("<div>");
	foreach (golinda_percents() as $i) {
		$label = $i == 100 ? translate_inline("Complete Healing") : sprintf(translate_inline("%s%% - %s gold"), $i, round($healcost*$i/100,0));
		rawoutput(resurrection_content_form("runmodule.php?module=golinda&op=buy&pct=$i$suffix", "golinda-buy-$i", golinda_context($i, $healcost))
			. "<button class='" . resurrection_button_class($i == 100) . "'>"
			. htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</button></form>");
	}
	rawoutput("</div>");
}

function golinda_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$from = (string)httpget('from') === 'forest' ? 'forest' : '';
	$pctget = (string)httpget('pct');
	$pct = in_array($pctget, array_map('strval', golinda_percents()), true) ? (int)$pctget : 100;
	$refusal = "You did not buy a potion from Golinda. Nothing was changed.";
	$way = $from == 'forest' ? array("Return to the Forest", "forest.php") : array("Return to the Lodge", "lodge.php");
	if ($op !== "enter" && $op !== "healer" && $op !== "buy") $op = "enter";
	if ($op === "buy" && $pctget !== "" && !in_array($pctget, array_map('strval', golinda_percents()), true)) {
		if ($post) resurrection_require_post();
		resurrection_refuse_page(400, $refusal, "Golinda's Infirmary", $refusal, $way);
	}
	$cost = golinda_cost();
	$done = null;

	if ($post) {
		if ($op !== "buy") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Golinda's Infirmary", $refusal, $way);
		}
		// The day's payment starts again with the new day, so a form from before the rollover would pay twice.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Golinda's Infirmary", $refusal, $way);
		}
		resurrection_consume_action("golinda-buy-$pct", golinda_context($pct, golinda_healcost(true)));
		try {
			$done = resurrection_player_mutation(function () use ($pct) {
				global $session;
				$cost = golinda_cost();
				// What the offer was made on, checked again on the locked account.
				if (empty($session['user']['alive'])) throw new DomainException('Not alive.');
				if ((int)$session['user']['hitpoints'] >= (int)$session['user']['maxhitpoints']) throw new DomainException('Nothing to heal.');
				$paid = (int)get_module_pref("paidtoday", "golinda");
				if (!$paid && golinda_points() < $cost) throw new DomainException('Not enough points.');
				$newcost = (int)round($pct*golinda_healcost(true)/100, 0);
				// Not enough gold: nothing changes, and the player is offered the potions again.
				if ((int)$session['user']['gold'] < $newcost) return array('short'=>$newcost);
				$session['user']['gold'] = (int)$session['user']['gold'] - $newcost;
				debuglog("spent $newcost gold on healing");
				$diff = (int)round(((int)$session['user']['maxhitpoints']-(int)$session['user']['hitpoints'])*$pct/100, 0);
				$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] + $diff;
				$charged = false;
				if (!$paid) {
					$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
					set_module_pref("paidtoday", 1, "golinda");
					debuglog("spent $cost donation points on the day's visit to Golinda");
					$charged = true;
				}
				return array('cost'=>$newcost, 'diff'=>$diff, 'charged'=>$charged);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Golinda's Infirmary", $refusal, $way);
		}
	}

	page_header("Golinda's Infirmary");
	if (!$post) {
		// Reimburse people points spent for old version of Golinda
		golinda_refund();
		resurrection_checkday_on_rollover();
	}
	$paidtoday = (int)get_module_pref("paidtoday", "golinda");
	$pointsavailable = golinda_points();
	$fromq = $from == 'forest' ? "&from=forest" : "";
	if (is_array($done) && isset($done['diff'])) {
		output("`3Expecting a foul concoction you begin to up-end the potion.  As it slides down your throat however, you taste cinnamon, honey, and a fruit flavor.  You feel warmth spread throughout your body as your muscles knit themselves back together.  Clear-headed and feeling much better, you hand Golinda the gold you owe and head back out to the Lodge main room.");
		output("`n`n`#You have been healed for %s points!", $done['diff']);
		if ($done['charged']) {
			output("`n`n`^Since this is your first visit to Golinda today, you have been charged `#%s`^ Lodge points.", $cost);
		}
	} elseif ($op == "enter") {
		output("`3You step through the door at the back of the Lodge leading to Golinda's infirmary.`n`n");
		output("As you enter, a young and very beautiful elven female looks up from the desk.  \"`^Good day %s`^! Golinda will be free to see you in a moment.  If you will just let me see your membership card so that we can make sure you are all paid up on your Lodge dues, we'll get you in to see her in a moment or three.`3\"`n`n", $session['user']['name']);
		output("`3With a small chuckle you hand over your J. C. Petersen Lodge membership card and she checks it quickly.`n`n");
		if ($pointsavailable < $cost && !$paidtoday) {
			output("She smiles at you again. \"`^I'm sorry, but you don't seem to be fully paid up on your Lodge dues.  Perhaps you could come back later?`3\"  The elven female turns back to what she was doing, clearly dismissing you.`n`n");
		} else {
			output("\"`^Ah good, you are all current on your membership dues.  Miss Golinda will see you as soon as you are ready.  Remember that you will be charged a fee of %s Lodge points per day%s in addition to her cheaper healing rates.`3\"  The young elf giggles, \"`^I'm sure you'll be feeling MUCH better soon!`3\"", $cost, $paidtoday?translate_inline(", which you've already paid for today,"):"");
			addnav("See Golinda", "runmodule.php?module=golinda&op=healer$fromq");
		}
	} elseif ($pointsavailable < $cost && !$paidtoday) {
		// The receptionist's check again: no way past her without the day's fee.
		output("She smiles at you again. \"`^I'm sorry, but you don't seem to be fully paid up on your Lodge dues.  Perhaps you could come back later?`3\"  The elven female turns back to what she was doing, clearly dismissing you.`n`n");
	} else {
		// The healer's room: a GET of the potion page (healer or buy) only shows it.
		$healcost = golinda_healcost();
		if (!is_array($done)) {
			output("`3A very petite and beautiful brunette looks up as you enter.  \"`6Ahh.. You must be %s.`6  My assistant told me you were here.  Come in.. come in!`3\" she exclaims.`n`n", $session['user']['name']);
		}
		if ((int)$session['user']['hitpoints'] < (int)$session['user']['maxhitpoints']){
			if (is_array($done)) {
				output("`3\"`6Tsk, tsk!`3\" Golinda murmers.  \"`6Maybe you should go visit the Bank and return when you have `\$%s`6 gold?`3\" she asks.`n`nYou stand there feeling sheepish for having wasted her time.`n`n\"`6Or maybe a cheaper potion would suit you better?`3\" she suggests kindly.", $done['short']);
			} else {
				output("`3\"`6Now.. Let's see here.  Hmmm. Hmmm. You're a bit banged up it seems.`3\"`n`n\"`5Uh, yeah.  I guess.  What will this cost me?`3\" you ask, looking sheepish. \"`5I don't normally get this hurt you know.`3\"`n`n\"`6I know.  I know.  None of you `^ever`6 does.  Anyhow, I can set you right as rain for `\$`b%s`b`6 gold pieces.  I can also give you partial doses at a lower price if you cannot afford a full potion,`3\" says Golinda, smiling.", $healcost);
				output("`n`n`3\"`6Regardless of which potion you choose of course, there will be the fee of %s Lodge points.`3\"`n`n", $cost);
			}
			addnav("Potions");
			golinda_potionnav($healcost, $from);
		} elseif ((int)$session['user']['hitpoints'] == (int)$session['user']['maxhitpoints']) {
			 output("`3Golinda looks you over carefully.  \"`6Well, you do have that hangnail there, but other than that, you seem in perfect health! `^I`6 think you just came in here because you were lonely,`3\" she chuckles.`n`nRealizing that she is right, and that you are keeping her from other patients, you wander back out to the Lodge main room.");
		} else {
			output("`3Golinda looks you over carefully.  \"`6My, my! You don't even have a hangnail for me to fix!  You are a perfect speciman of %s!  Do come back if you get hurt, please,`3\" she says, turning back to her potion mixing.`n`n\"`6I will,`3\"you stammer, unaccountably embarrased as you head back out to the Lodge main room.", ($session['user']['sex'] ? translate_inline("womanhood") : translate_inline("manhood")));
		}
	}
	addnav("Return");
	if ($from == 'forest')
		addnav("F?Return to the Forest", "forest.php");
	else
		addnav("L?Return to the Lodge","lodge.php");
	page_footer();
}
