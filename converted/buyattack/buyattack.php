<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// Buy Attack module for the lodge
// By Shannon Brown 21st April 2006
// SaucyWench -at- gmail -dot- com
//
// I personally believe this is unbalancing and don't recommend you
// install it!
// However, you downloaded this because you wanted it, so if you're
// determined to install something unbalancing it might as well be
// written by someone who can code cleanly ;)
//
// set_module_setting("ego",0);


function buyattack_getmoduleinfo(){
	$info = array(
		"name"=>"Buy Attack",
		"author"=>"Shannon Brown<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Lodge",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/buyattack/buyattack.zip",
		"settings"=>array(
			"Buy Attack Module Settings,title",
			"attcost"=>"Attack point cost in points?,int,0,1000000|500",
			"attmax"=>"Most attack points one player can buy per dragon kill,int,1,100|5",
		),
		"prefs"=>array(
			"Buy Attack User Preferences,title",
			"attcount"=>"Number bought since the last dragon kill,int|0"
		),
	);
	return $info;
}

function buyattack_install(){
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook("dragonkill");
	module_addhook("scene");
	return true;
}
function buyattack_uninstall(){
	return true;
}

/** The price of one attack point in donation points, never negative. */
function buyattack_cost(): int {
	return max(0, (int)get_module_setting("attcost", "buyattack"));
}

/** The most attack points a player may buy between dragon kills (the original's five unless the setting says otherwise). */
function buyattack_max(): int {
	return max(1, (int)get_module_setting("attmax", "buyattack"));
}

/** The donation points the player can still spend. */
function buyattack_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

function buyattack_dohook($hookname,$args){
	global $session;
	$attcost = buyattack_cost();
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'buyattack') {
			$args['file'] = 'assets/buyattack/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Buy Attack");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("For the low cost of %s, JCP will sell you the booster potion that Bluspring herself recommends to build muscle. It will last until you kill the dragon and grant you one extra attack point. You may purchase a maximum of %s per dragon kill.");
		$str = sprintf($str, $attcost, buyattack_max());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("Attack Booster Potion (%s points)", $attcost),"runmodule.php?module=buyattack");
		break;
	case "dragonkill":
		// The dragon kill sets attack back to the starting value, so the count of potions bought starts again too.
		set_module_pref("attcount", 0, "buyattack");
		break;
	}
	return $args;
}

/** What the purchase form is bound to: the player, the price and how many potions the player has bought. */
function buyattack_context(): string {
	global $session;
	return (int)$session['user']['acctid'] . ":buy:" . buyattack_cost() . ":" . (int)get_module_pref("attcount", "buyattack") . ":" . buyattack_max();
}

function buyattack_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=buyattack&op=confirm";
	$refusal = "You did not buy an Attack Booster Potion. Nothing was changed.";
	$way = array("Return to the Lodge", "lodge.php");
	$attcost = buyattack_cost();
	$bought = false;

	if ($post) {
		// Only the confirming form buys.
		if ($op !== "confirm") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("buyattack-buy", buyattack_context());
		try {
			resurrection_player_mutation(function () {
				global $session;
				$attcost = buyattack_cost();
				// What the offer was made on, checked again on the locked account.
				$attcount = (int)get_module_pref("attcount", "buyattack");
				if ($attcount >= buyattack_max()) throw new DomainException('At the limit.');
				if (buyattack_points() < $attcost) throw new DomainException('Not enough points.');
				set_module_pref("attcount", $attcount + 1, "buyattack");
				$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $attcost;
				$session['user']['attack'] = (int)$session['user']['attack'] + 1;
				debuglog("spent $attcost donation points on an attack booster potion (" . ($attcount + 1) . " since the last dragon kill)");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		$bought = true;
	}

	page_header("Hunter's Lodge");
	if ($bought) {
		output("`7J. C. Petersen hands you a yellow vial of booster potion and you drink it with excitement.");
	} elseif ((int)get_module_pref("attcount", "buyattack") >= buyattack_max()) {
		output("`7The hunter regards you with a shake of his head. \"`&Sorry, you have already bought the maximum number for this dragon kill.`7\"`n`n");
	} elseif (buyattack_points() < $attcost) {
		output("`7J. C. Petersen looks down his nose at you. \"`&You need enough points to buy this stuff. It's too valuable to give away.`7\"");
	} else {
		output("`7JCP regards you with a smile. \"`&Each vial of Booster Potion costs %s points,`7\" he says.  \"`&Is this what you want to buy?`7\"`n`n", $attcost);
		if (is_module_active("heidi")) output("`7One should also remember that burning an orange candle will send your boost to the wind...`7\"`n`n`QYou realise that the boost will disappear if you burn an orange candle.`n`n");
		rawoutput(resurrection_content_form($url, "buyattack-buy", buyattack_context())
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Purchase"), ENT_QUOTES, 'UTF-8') . "</button></form>");
	}
	addnav("L?Return to the Lodge","lodge.php");
	page_footer();
}
