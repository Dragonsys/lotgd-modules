<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function healerdiscount_getmoduleinfo(){
	$info = array(
			"name"=>"Healer Discount",
			"version"=>"2.1.0",
			"author"=>"Billie Kennedy<br>Converted by Eric Baugh",
			"category"=>"Lodge",
			"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/healerdiscount/healerdiscount.zip",
			"vertxtloc"=>"http://dragonprime.net/users/Dannic/",
			"settings"=>array(
				"Healer Discount Settings,title",
				"discount"=>"What percentage of a discount should the player get for the donations?,int,0,100|5",
				"days"=>"How many days of discounts?,int,1,365|5",
				"cost"=>"How much does this cost in points?,int,0,1000000|50",
			),
			"prefs"=>array(
			"Healer Discount User Preferences,title",
			"daysleft"=>"How many days are left?,int|0",
			),
		);
	return $info;
}

function healerdiscount_install(){
	module_addhook("healmultiply");
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook("newday");
	// Resurrection never fires the backpack hook; the registration is kept as the original had it.
	module_addhook("backpack");
	module_addhook("scene");
	return true;
}

function healerdiscount_uninstall(){
	return true;
}

/** The price of one token in donation points, never negative. */
function healerdiscount_cost(): int {
	return max(0, (int)get_module_setting("cost", "healerdiscount"));
}

/** The days of discount one token gives. */
function healerdiscount_days(): int {
	return max(1, (int)get_module_setting("days", "healerdiscount"));
}

/** The discount in percent, kept between 0 and 100 so the healer's price can never turn negative. */
function healerdiscount_percent(): int {
	return max(0, min(100, (int)get_module_setting("discount", "healerdiscount")));
}

/** The donation points the player can still spend. */
function healerdiscount_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

function healerdiscount_dohook($hookname,$args){
	global $session, $block_new_output;
	static $noticed = false;

	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'healerdiscount') {
				$args['file'] = 'assets/healerdiscount/scene.webp';
				$args['alt'] = translate_inline("Hunter's Lodge: Healer Discount");
			}
			break;
		case "backpack":
			if((int)get_module_pref("daysleft", "healerdiscount") > 0){
				output("A small wooden nickle`n");
			}
		break;
		case "healmultiply":
			$daysleft = (int)get_module_pref("daysleft", "healerdiscount");
			if($daysleft > 0){
				// The game asks for the healer's price several times on one page; the healer notices the token once.
				if (!$noticed && empty($block_new_output)) {
					$noticed = true;
					output("The old one notices the special tolken you have.`n");
					output("\"You carry my special mark.  For that I will give you a discount.\", they remark.`n");
				}
				$args['alterpct'] = (float)($args['alterpct'] ?? 1.0) * (1 - (healerdiscount_percent()/100));
			}
		break;
		case "lodge":
			addnav(array("Healing Discount(%s points)", healerdiscount_cost()),"runmodule.php?module=healerdiscount&op=discount");
		break;
		case "newday":
			$daysleft = (int)get_module_pref("daysleft", "healerdiscount");
			if($daysleft > 0){
				if($daysleft==1){
					output("You can no longer see the image of the healer on the nickle and decide that you will throw it away today.`n");
				}else{
					output("The image seems to have rubbed off the wooden nickle.`n");
				}
				set_module_pref("daysleft", $daysleft - 1, "healerdiscount");
			}
		break;
		case "pointsdesc":
			$args['count']++;
			$format = $args['format'];
			$str = translate("Get a discount for healing of %s percent for %s days.");
			$str = sprintf($str, healerdiscount_percent(), healerdiscount_days());
			output($format, $str, true);
		break;
	}

	return $args;
}

/** What the purchase form is bound to: the player, the price and the days it gives. */
function healerdiscount_context(): string {
	global $session;
	return (int)$session['user']['acctid'] . ":buy:" . healerdiscount_cost() . ":" . healerdiscount_days() . ":" . (int)get_module_pref("daysleft", "healerdiscount");
}

function healerdiscount_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=healerdiscount&op=discountconfirm";
	$refusal = "You did not buy a healing discount. Nothing was changed.";
	$way = array("Return to the Lodge", "lodge.php");
	$cost = healerdiscount_cost();
	$days = healerdiscount_days();
	$bought = false;

	if ($post) {
		// Only the confirming form buys.
		if ($op !== "discountconfirm") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("healerdiscount-buy", healerdiscount_context());
		try {
			resurrection_player_mutation(function () {
				global $session;
				$cost = healerdiscount_cost();
				// What the offer was made on, checked again on the locked account.
				if (healerdiscount_points() < $cost) throw new DomainException('Not enough points.');
				$num = (int)get_module_pref("daysleft", "healerdiscount") + healerdiscount_days();
				set_module_pref("daysleft", $num, "healerdiscount");
				$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
				debuglog("spent $cost donation points on a healing discount token");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		$bought = true;
	}

	page_header("Hunter's Lodge");
	addnav("L?Return to the Lodge","lodge.php");
	if ($bought) {
		output("`7The old crusty character rummages around its folds of clothing and comes up with a wooden nickle.`n`n");
		output("\"`&Just keep this on you when you come visit me for healing.`7\", they remark.`n`n");
		output("`7Not really sure about the nickle, you place it in your pocket.  As you are doing so you notice it has an image of the healer on it.");
	} elseif (healerdiscount_points() < $cost) {
		output("The old crusty character completely ignores you.  Maybe you don't have enough donations points availalbe.");
	} else {
		output("`7You approach someone who slightly resembles an old, dirty rock.`n`n");
		output("\"`&If you wish, I can give you a discount on healing for %s days with only %s points.\"`7, they say.`n`n", $days,$cost);
		rawoutput(resurrection_content_form($url, "healerdiscount-buy", healerdiscount_context())
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Yes, buy the healing discount"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Confirm Healing Discount");
		addnav("No", "lodge.php");
	}
	page_footer();
}
