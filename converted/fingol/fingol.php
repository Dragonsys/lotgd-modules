<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function fingol_getmoduleinfo(){
	$info = array(
		"name"=>"Amulet of Fingol",
		"version"=>"2.1.0",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/fingol/fingol.zip",
		"settings"=>array(
			"Amulet of Fingol Settings,title",
			"days"=>"Average number of game days the amulet will last,range,1,10,1|3",
			"cost"=>"Amulet cost in Donation points,int,0,1000000|150",
			"trainapply"=>"Will the amulet help in master fights,bool|1",
			"pvpapply"=>"Will the amulet help in PvP,bool|1",
		),
		"prefs"=>array(
			"Amulet of Fingol Preferences,title",
			"hasamulet"=>"Does this player have an amulet,bool|0",
			"amuletdays"=>"Number of days this player has had the amulet,int|0",
			"curdays"=>"Number of days this current amulet will last,int|0",
		)
	);
	return $info;
}

function fingol_install(){
	module_addhook("newday");
	module_addhook("pointsdesc");
	module_addhook("lodge");
	module_addhook("scene");
	return true;
}

function fingol_uninstall(){
	return true;
}

/** The amulet's price in donation points, never negative. */
function fingol_cost(): int {
	return max(0, (int)get_module_setting("cost", "fingol"));
}

/** The donation points the player can still spend. */
function fingol_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

function fingol_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'fingol') {
			$args['file'] = 'assets/fingol/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Amulet of Fingol");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("An Amulet of Fingol (%s points).  This amulet lasts a random amount of time (average %s days) and has slightly random positive effects.");
		$str = sprintf($str, fingol_cost(), (int)get_module_setting("days", "fingol"));
		output($format, $str, true);
		break;
	case "lodge":
		if (!(int)get_module_pref("hasamulet", "fingol")) {
			addnav(array("Buy an Amulet of Fingol (%s points)", fingol_cost()),
					"runmodule.php?module=fingol&op=start");
		}
		break;
	case "newday":
		$hasamulet = (int)get_module_pref("hasamulet", "fingol");
		$amuletdays = (int)get_module_pref("amuletdays", "fingol");
		$atkbuff = e_rand(5,10);
		$defbuff = (15 - $atkbuff);
		$ffmod = e_rand(1,3);
		$days = (int)get_module_pref("curdays", "fingol");
		if ($hasamulet) {
			$amuletdays++;
			set_module_pref("amuletdays", $amuletdays, "fingol");
		}

		if ($hasamulet && ($amuletdays > $days)) {
			set_module_pref("hasamulet", 0, "fingol");
			set_module_pref("amuletdays", 0, "fingol");
			output("`n`n`2Your Amulet of Fingol has vanished as if by magic!`n`0");
		}elseif ($hasamulet && ($amuletdays <= $days)) {
			output("`n`n`2The amulet of Fingol around your neck shivers against your skin.`n`0");
			$session['user']['turns'] = (int)$session['user']['turns'] + $ffmod;

			if ($ffmod==1) {
				output("`2You gain the power to slay `^another`2 creature in the `@forest`2 today!`n`0");
			}else{
				output("`2You gain the power to slay `^%s`2 more creatures in the `@forest`2 today!`n`0", $ffmod);
			}

			apply_buff("amuletbuff",
				array("name"=>"`2Amulet of Fingol`0",
					"atkmod"=>(1+($atkbuff  / 100)),
					"defmod"=>(1+($defbuff  / 100)),
					"rounds"=>-1,
					"allowinpvp"=>(int)get_module_setting("pvpapply", "fingol"),
					"allowintrain"=>(int)get_module_setting("trainapply", "fingol"),
					"schema"=>"module-fingol",
				)
			);
		}
		break;
	}

	return $args;
}

/** What the purchase form is bound to: the player, the price and the amulet state. */
function fingol_context(): string {
	global $session;
	return (int)$session['user']['acctid'] . ":buy:" . fingol_cost() . ":" . (int)get_module_pref("hasamulet", "fingol");
}

function fingol_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=fingol&op=yes";
	$refusal = "You did not buy an Amulet of Fingol. Nothing was changed.";
	$way = array("Return to the Lodge", "lodge.php");
	$cost = fingol_cost();
	$bought = false;

	if ($post) {
		// Only the confirming form buys.
		if ($op !== "yes") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("fingol-buy", fingol_context());
		try {
			resurrection_player_mutation(function () {
				global $session;
				$cost = fingol_cost();
				// What the offer was made on, checked again on the locked account.
				if ((int)get_module_pref("hasamulet", "fingol") !== 0) throw new DomainException('Already has an amulet.');
				if (fingol_points() < $cost) throw new DomainException('Not enough points.');
				$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
				$days = (int)get_module_setting("days", "fingol");
				$min = $days-2;
				$max = $days+2;
				if ($min < 1) $min = 1;
				if ($max > 12) $max = 12;
				if ($max < $min) $max = $min;
				$days = e_rand($min, $max);
				set_module_pref("curdays", $days, "fingol");
				set_module_pref("amuletdays", 0, "fingol");
				set_module_pref("hasamulet", 1, "fingol");
				debuglog("spent $cost donation points on an Amulet of Fingol that lasts $days days");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		$bought = true;
	}

	page_header("Hunter's Lodge");
	if ($bought) {
		output("`2J. C. Petersen reaches into the box, and pulls out a silver amulet on a leather thong.`n`n");
		output("`\$\"This should serve you well in your travels.\"`n`n");
		output("`2You place the amulet around your neck, vaguely disconcerted as the face appears to watch you.`n`n");
		output("J. C. Petersen tells you, `\$\"The power of the amulet will only show itself each morning as you awaken.  Thank you for your purchase!\"");
	} elseif ($op == "no") {
		output("`2J. C. Petersen glances up at you from the box.`n`n");
		output("`\$\"This is no ordinary amulet. You'll be quite sorry if you do not purchase one at some point.\"`2");
	} elseif ((int)get_module_pref("hasamulet", "fingol")) {
		output("`2J. C. Petersen glances at the amulet already around your neck and shakes his head.`n`n");
		output("`\$\"One at a time. Come back when it has run its course.\"`2");
	} elseif (fingol_points() >= $cost) {
		output("`2J. C. Petersen opens a small, pewter box.  Inside are a few small gleaming silver amulets with a strange face depicted upon them.`n`n");
		output("`\$\"These amulets are very rare, mysterious and quite unpredictable.  Each one is an `2Amulet of Fingol`\$, and are known to strengthen the wearer.  You will wake up one day and find it gone though, but they seem to stay around for a few days at least. Anyway, do you wish to purchase one?\"`2`n`n");
		rawoutput(resurrection_content_form($url, "fingol-buy", fingol_context())
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Yes, buy an Amulet of Fingol"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Purchase one");
		addnav("No","runmodule.php?module=fingol&op=no");
	} else {
		output("`2J. C. Petersen raises one eyebrow at you and stares at you until you realize that you don't have enough points to purchase this item.");
	}
	addnav("Return");
	addnav("L?Return to the Lodge","lodge.php");
	page_footer();
}
