<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gemverkauf_getmoduleinfo(){
	$info = array(
		"name"=>"Gem Trading (Buying and Selling)",
		"version"=>"2.0.1",
		"author"=>"Oliver Wellinghoff<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gemverkauf/gemverkauf.zip",
		"settings"=>array(
			"Gem Trading (Buying and Selling) - Settings,title",
			"menge"=>"How many gems are in stock?,int,0,100|10",
			"max"=>"Up to what stock level does the gypsy buy?,int,0,100|50",
			"maxuser"=>"How many times a day can a player sell at most?,int,0,100|3",
		),
		"prefs"=>array(
			"Gem Trading (Buying and Selling) - Settings,title",
			"menge"=>"Times sold today,int|0",
		)
	);
	return $info;
}

function gemverkauf_install(){
	module_addhook("gypsy");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function gemverkauf_uninstall(){
	return true;
}

/** The prices at a stock level: 1 to 3 gems to buy (1 to 3) and the price paid for one gem (4). Never below 0. */
function gemverkauf_costs($stock){
	$stock = (int)$stock;
	return array(
		1=>max(0, 3500 - 10 * $stock),
		2=>max(0, 7300 - 20 * $stock),
		3=>max(0, 11000 - 32 * $stock),
		4=>max(0, 1180 - 4 * $stock),
	);
}

function gemverkauf_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
	case "scene":
		// The gypsy's gem trade page has its own banner; no other page does.
		if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'gemverkauf') {
			$args['file'] = 'assets/gemverkauf/scene.webp';
			$args['alt'] = translate_inline("Gypsy tent: Gem Trading");
		}
	break;
	case "newday":
		// An early resurrection is not a new day.
		if (($args['resurrection'] ?? '') !== 'true') set_module_pref("menge", 0, "gemverkauf");
	break;
	case "gypsy":
		$maxuser = (int)get_module_setting("maxuser", "gemverkauf");
		$mengeuser = (int)get_module_pref("menge", "gemverkauf");
		$menge = (int)get_module_setting("menge", "gemverkauf");
		$max = (int)get_module_setting("max", "gemverkauf");
		output("`n`n`!'Or would you like to buy gems? One moment, let me have a look ...' `5She rummages in a chest and soon announces: ");
		if ($menge <= 0) output("`!'I'm afraid I have none left. ");
		else output("`!'Look, I still have `^%s`! here. ", $menge);
		if ($menge < $max && $mengeuser < $maxuser) output("But I'm happy to buy some, too!'");
		else if ($menge < $max) output("I won't buy any more from you, though - not today. Other people are coming that I promised to buy some from, and I don't want to disappoint them.'");
		else output("But I'm not buying any more - I have to get rid of these first ...'");

		$costs = gemverkauf_costs($menge);
		$canbuy = $menge > 0;
		$cansell = $menge < $max && $mengeuser < $maxuser && (int)$session['user']['gems'] > 0;
		if ($canbuy || $cansell) addnav("Gem Trading");
		if ($menge > 0) addnav(array("Buy `^1`0 gem (%s)", $costs[1]), "runmodule.php?module=gemverkauf&op=buy&n=1");
		if ($menge > 1) addnav(array("Buy `^2`0 gems (%s)", $costs[2]), "runmodule.php?module=gemverkauf&op=buy&n=2");
		if ($menge > 2) addnav(array("Buy `^3`0 gems (%s)", $costs[3]), "runmodule.php?module=gemverkauf&op=buy&n=3");
		if ($cansell) addnav(array("Sell a gem (%s)", $costs[4]), "runmodule.php?module=gemverkauf&op=sell");
	break;
	}
	return $args;
}

/** What the trade is for the page: the gems of the step, the gold, and the text of the offer. */
function gemverkauf_context($op, $n, $price){
	global $session;
	return (string)$session['user']['acctid'] . ':' . $op . ':' . (int)$n . ':' . (int)$price;
}

/** The stock, read on its locked row (inside the player's mutation). */
function gemverkauf_stock_locked(){
	$rows = db_query("SELECT value FROM " . db_prefix("module_settings") . " WHERE modulename=? AND setting=? FOR UPDATE", true, array("gemverkauf", "menge"));
	return $rows ? (int)$rows[0]['value'] : 0;
}

function gemverkauf_stock_add($delta){
	db_query("INSERT INTO " . db_prefix("module_settings") . " (modulename,setting,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=CAST(value AS SIGNED)+?", true,
		array("gemverkauf", "menge", (int)$delta, (int)$delta));
	invalidatedatacache("modulesettings-gemverkauf");
}

/** The times this player sold today, read on the database inside the player's lock. */
function gemverkauf_sold_locked(){
	global $session;
	$rows = db_query("SELECT value FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND setting=? AND userid=?", true,
		array("gemverkauf", "menge", (int)$session['user']['acctid']));
	return $rows ? (int)$rows[0]['value'] : 0;
}

/** One trade, run on the locked account. Returns "nofunds" or "done"; throws DomainException when it cannot be made. */
function gemverkauf_trade($op, $n, $shown){
	global $session;
	$stock = gemverkauf_stock_locked();
	$costs = gemverkauf_costs($stock);
	if (!$session['user']['alive']) throw new DomainException("Dead.");
	if ($op === "buy") {
		if ($stock < $n || $costs[$n] !== (int)$shown) throw new DomainException("The offer changed.");
		if ((int)$session['user']['gold'] < $costs[$n]) return "nofunds";
		output("`5In exchange for `^%s`5 gold pieces she gives you %s.`n", $costs[$n], ($n == 1 ? translate_inline("one gem") : sprintf_translate("%s gems", $n)));
		$session['user']['gems'] = (int)$session['user']['gems'] + $n;
		$session['user']['gold'] = (int)$session['user']['gold'] - $costs[$n];
		gemverkauf_stock_add(-$n);
		debuglog("bought $n gem(s) from the gypsy for {$costs[$n]} gold", false, false, "gemverkauf", $costs[$n]);
		return "done";
	}
	$max = (int)get_module_setting("max", "gemverkauf");
	$maxuser = (int)get_module_setting("maxuser", "gemverkauf");
	$sold = gemverkauf_sold_locked();
	if ((int)$session['user']['gems'] < 1 || $stock >= $max || $sold >= $maxuser || $costs[4] !== (int)$shown) throw new DomainException("No sale.");
	output("`5She takes your gem and gives you `^%s`5 gold pieces for it.`n", $costs[4]);
	$session['user']['gems'] = (int)$session['user']['gems'] - 1;
	$session['user']['gold'] = (int)$session['user']['gold'] + $costs[4];
	set_module_pref("menge", $sold + 1, "gemverkauf");
	gemverkauf_stock_add(1);
	debuglog("sold a gem to the gypsy for {$costs[4]} gold", false, false, "gemverkauf", $costs[4]);
	return "done";
}

function gemverkauf_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$title = "The Money Rolls";
	page_header("%s", $title);
	$back = array("Back to the Gypsy's Tent", "gypsy.php");
	$plain = "You did not trade any gems. Nothing was changed.";
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op', array('buy', 'sell'), '');
		if ($op === '') throw new InvalidArgumentException();
		$n = $op === 'buy' ? (int)\Resurrection\Http\Input::choice($_GET, 'n', array('1', '2', '3'), '') : 1;
		if ($n < 1) throw new InvalidArgumentException();
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, "Invalid trade.", $title, $plain, $session['user']['alive'] ? $back : null);
	}
	if (!$session['user']['alive']) resurrection_refuse_page(409, $plain, $title, $plain, null);
	$url = "runmodule.php?module=gemverkauf&op=" . $op . ($op === 'buy' ? "&n=" . $n : "");
	$stock = (int)get_module_setting("menge", "gemverkauf");
	$max = (int)get_module_setting("max", "gemverkauf");
	$maxuser = (int)get_module_setting("maxuser", "gemverkauf");
	$costs = gemverkauf_costs($stock);
	$price = $op === 'buy' ? $costs[$n] : $costs[4];

	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// The page only shows the offer (1.1.2 traded on a link); the trade itself is a form.
		if ($op === 'buy') {
			if ($stock < $n) {
				output("`5The gypsy shakes her head: `!'I don't have that many left.'");
			} elseif ((int)$session['user']['gold'] < $price) {
				output("`5She gives you an indignant look: `!'You haven't brought nearly enough gold with you! Not like this!'");
			} else {
				output("`5The gypsy offers you %s for `^%s`5 gold pieces.`n`n", ($n == 1 ? translate_inline("one gem") : sprintf_translate("%s gems", $n)), $price);
				$label = $n == 1 ? sprintf_translate("Buy one gem for %s gold", $price) : sprintf_translate("Buy %s gems for %s gold", $n, $price);
			}
		} else {
			if ((int)$session['user']['gems'] < 1) {
				output("`5The gypsy looks at your empty hands: `!'You have no gem to sell me.'");
			} elseif ($stock >= $max || (int)get_module_pref("menge", "gemverkauf") >= $maxuser) {
				output("`5The gypsy shakes her head: `!'I won't buy a gem from you now.'");
			} else {
				output("`5The gypsy offers you `^%s`5 gold pieces for one of your gems.`n`n", $price);
				$label = sprintf_translate("Sell a gem for %s gold", $price);
			}
		}
		if (isset($label)) {
			rawoutput(resurrection_content_form($url, "gemverkauf", gemverkauf_context($op, $n, $price))
				. "<button class='" . resurrection_button_class(true) . "'>" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
		addnav("Back to the Gypsy's Tent", "gypsy.php");
		page_footer();
	}

	resurrection_consume_action("gemverkauf", gemverkauf_context($op, $n, $price));
	try {
		$done = resurrection_player_mutation(function () use ($op, $n, $price) {
			return gemverkauf_trade($op, $n, $price);
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, $title, $plain, $back);
	}
	if ($done === "nofunds") {
		output("`5She gives you an indignant look: `!'You haven't brought nearly enough gold with you! Not like this!'");
	}
	addnav("Back to the Gypsy's Tent", "gypsy.php");
	page_footer();
}
