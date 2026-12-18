<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function trading_getmoduleinfo(){
	$info = array(
		"name"=>"Trading",
		"version"=>"3.1.0",
		"author"=>"Lonny Luberts<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/trading/trading.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"Trading Module User Preferences,title",
			"fox"=>"Fox Pelts,int|0",
			"fish"=>"Fish Eyes,int|0",
			"worms"=>"Worms,int|0",
			"bat"=>"Bat Wings,int|0",
			"newt"=>"Eye of Newt,int|0",
			"dog"=>"Puppy Dog Tails,int|0",
			"frog"=>"Frog Legs,int|0",
			"wort"=>"Wort,int|0",
			"heads"=>"Shrunken Heads,int|0",
			"wool"=>"Wool,int|0",
			"cloth"=>"Cloth,int|0",
			"leather"=>"Leather,int|0",
			"dailytrades"=>"Daily Trades,int|20",
			"encounter"=>"Robber fight in progress (forest encounter id),viewonly",
		),
		"settings"=>array(
			"Trading Module Settings,title",
			"trades"=>"Daily Trades,int|20",
			"robberhp"=>"Robber Hitpoints,enum,1.5,Medium,.75,Low,1,Medium-Low,2,Medium-High,3,High,4,Very High|1.5",
			"sellpercent"=>"Percent of the posted price the post pays for goods sold for gold,int,10,100|80",
			"singletown"=>"Is this a single town installation (not used: prices are fixed per town),bool|0",
		),
	);
	return $info;
}

function trading_install(){
	if (!is_module_active('trading')){
		output("`4Installing Trading Module.`n");
	}else{
		output("`4Updating Trading Module.`n");
	}
	module_addhook("charstats");
	module_addhook("dragonkill");
	module_addhook("newday");
	module_addhook("village");
	module_addeventhook("forest", "return 100;");
	// The robbers' fight runs on the forest's own combat route; these hooks add the robbery.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("scene");
	return true;
}

function trading_uninstall(){
	output("`4Un-Installing Trading Module.`n");
	return true;
}

/**
 * The twelve goods: pref key => name, currency, lowest and highest price, and how often the post has it (a roll of
 * 1 to "rolls" must beat "need"), as 1.1.2's price and availability rolls were. Wort and Shrunken Heads are listed in
 * the order the original sold them, and the robbers' two orders of theft follow it.
 */
function trading_goods(): array {
	return array(
		"fox"=>array("name"=>"Fox Pelts", "gem"=>false, "min"=>1, "max"=>5, "rolls"=>20, "need"=>1, "colour"=>"`1"),
		"fish"=>array("name"=>"Fish Eyes", "gem"=>false, "min"=>5, "max"=>10, "rolls"=>20, "need"=>3, "colour"=>"`!"),
		"worms"=>array("name"=>"Worms", "gem"=>false, "min"=>3, "max"=>8, "rolls"=>20, "need"=>5, "colour"=>"`1"),
		"bat"=>array("name"=>"Bat Wings", "gem"=>false, "min"=>8, "max"=>13, "rolls"=>20, "need"=>8, "colour"=>"`!"),
		"newt"=>array("name"=>"Eye of Newt", "gem"=>false, "min"=>10, "max"=>15, "rolls"=>20, "need"=>10, "colour"=>"`1"),
		"dog"=>array("name"=>"Puppy Dog Tails", "gem"=>false, "min"=>15, "max"=>20, "rolls"=>20, "need"=>12, "colour"=>"`!"),
		"frog"=>array("name"=>"Frog Legs", "gem"=>false, "min"=>13, "max"=>18, "rolls"=>20, "need"=>14, "colour"=>"`1"),
		"wort"=>array("name"=>"Wort", "gem"=>false, "min"=>20, "max"=>60, "rolls"=>20, "need"=>15, "colour"=>"`!"),
		"heads"=>array("name"=>"Shrunken Heads", "gem"=>false, "min"=>100, "max"=>200, "rolls"=>20, "need"=>16, "colour"=>"`1"),
		"wool"=>array("name"=>"Wool", "gem"=>true, "min"=>3, "max"=>4, "rolls"=>24, "need"=>17, "colour"=>"`!"),
		"cloth"=>array("name"=>"Cloth", "gem"=>true, "min"=>3, "max"=>4, "rolls"=>24, "need"=>19, "colour"=>"`1"),
		"leather"=>array("name"=>"Leather", "gem"=>true, "min"=>4, "max"=>6, "rolls"=>24, "need"=>21, "colour"=>"`!"),
	);
}

/** A number from 0 up that depends only on the text. Prices and stock are drawn from it, so they are the same for everyone. */
function trading_hash(string $text): int {
	return (int)hexdec(substr(hash('sha256', $text), 0, 7));
}

/**
 * What a town's post asks for a good. 1.1.2 rolled the prices again for each player at each visit to a town other than
 * the last one visited (and, in a single-town game, every new day), so a player could buy low in one roll and sell
 * high in the next. The price is now fixed by the town's name alone: the same for every player and every visit.
 */
function trading_price(string $town, string $good): int {
	$g = trading_goods()[$good];
	return $g['min'] + trading_hash("price|".$town."|".$good) % ($g['max'] - $g['min'] + 1);
}

/** What the post pays for a unit. Gems: the lowest price the good is ever posted at, so a gem can never be made by trading. */
function trading_sellprice(string $town, string $good): int {
	$g = trading_goods()[$good];
	if ($g['gem']) return $g['min'];
	$percent = max(10, min(100, (int)get_module_setting("sellpercent", "trading")));
	return max(1, (int)floor(trading_price($town, $good) * $percent / 100));
}

/** Whether the town's post has the good today (the roll is fixed by the town, the good and the game day). */
function trading_stocked(string $town, string $good): bool {
	$g = trading_goods()[$good];
	$day = gmdate('Y-m-d', gametime());
	return 1 + trading_hash("stock|".$town."|".$good."|".$day) % $g['rolls'] > $g['need'];
}

function trading_have(string $good): int {
	return max(0, (int)get_module_pref($good, "trading"));
}

function trading_inventory(): int {
	$total = 0;
	foreach (array_keys(trading_goods()) as $good) $total += trading_have($good);
	return $total;
}

function trading_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'trading') {
				$args['file'] = 'assets/trading/scene.webp';
				$args['alt'] = translate_inline("Village: Trading");
			}
			break;
		case "charstats":
			if ($session['user']['alive'] == 1){
				if (is_module_active('backpack')){
					modulehook("tradebackpack",$args);
				}else{
					$any = false;
					foreach (array_keys(trading_goods()) as $good) if (trading_have($good) > 0) $any = true;
					if ($any) addcharstat("Inventory");
					foreach (trading_goods() as $good => $g) {
						if (trading_have($good) > 0) addcharstat($g['name'], trading_have($good));
					}
				}
			}
		break;
		case "dragonkill":
			foreach (array_keys(trading_goods()) as $good) set_module_pref($good, 0, "trading");
		break;
		case "newday":
			set_module_pref('dailytrades', (int)get_module_setting('trades', "trading"), "trading");
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref("encounter", "trading");
			if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
				clear_module_pref("encounter", "trading");
			}
		break;
		case "village":
			//add a diffent trading post to each village
			$town = $session['user']['location'];
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav(array("%s Trading Post",$town),"runmodule.php?module=trading");
		break;
		case "battle-victory":
			if (!trading_isours($args)) break;
			clear_module_pref("encounter", "trading");
			trading_won(true);
			output("`n`2You have beaten the `^Band of Robbers`2.`n`n");
		break;
		case "battle-defeat":
			if (!trading_isours($args)) break;
			clear_module_pref("encounter", "trading");
			// The forest takes the gold of a player it defeats; the robbers take goods, or gems.
			trading_rob(false);
		break;
		case "alter-gemchance":
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
			if (trading_won()) {
				trading_won(false);
				$args['chance'] = 2147483647;
			}
		break;
	}
	return $args;
}

/** The inventory lines of the shop and of the robbery. */
function trading_show_pack(): void {
	foreach (trading_goods() as $good => $g) output_notl("%s%s - %s`n", $g['colour'], translate_inline($g['name']), trading_have($good));
}

/**
 * What the Trading Post's pages share: the pack, and the trades left.
 * @return int the number of items carried
 */
function trading_pack_page(): int {
	output("`2You have in your pack.`n");
	trading_show_pack();
	$inventory = trading_inventory();
	output("`7You have %s transactions left.`n", (int)get_module_pref('dailytrades', "trading"));
	$space = 50 - $inventory;
	$items = ($space == 1) ? translate_inline("item") : translate_inline("items");
	if ($inventory < 50) output("`2You have space left for %s more %s.`n`n", $space, $items);
	if ($inventory > 49) output("`4You notice that your Pack is full.`n`n");
	return $inventory;
}

function trading_context(string $what, string $good, string $town, int $price): string {
	global $session;
	return (string)$session['user']['acctid'].":".$what.":".$good.":".$town.":".$price;
}

/** A button (and the quantity box) for a buy or sell, a POST with a one-use token. */
function trading_form(string $what, string $good, string $town, string $prompt, string $button): void {
	$price = ($what == "buy") ? trading_price($town, $good) : trading_sellprice($town, $good);
	resurrection_label_open("trading-qty");
	output_notl("%s", $prompt);
	resurrection_label_close();
	rawoutput(resurrection_content_form("runmodule.php?module=trading&op=".$what."&good=".$good, "trading-".$what, trading_context($what, $good, $town, $price))
		. "<input name='qty' size='6' maxlength='6'".resurrection_control_id("trading-qty")."> <button class='".resurrection_button_class(true)."'>"
		. htmlspecialchars(translate_inline($button), ENT_QUOTES, 'UTF-8') . "</button></form>");
}

function trading_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");

	$op = (string)httpget("op");
	$good = (string)httpget("good");
	$goods = trading_goods();
	$town = (string)$session['user']['location'];
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=trading";
	if (!isset($goods[$good])) {
		$good = "";
		if (!in_array($op, array("", "trade"), true)) $op = "";
	}
	// 1.1.2 did the trade on the GET of op=<good>buy2 / <good>sell2. A trade is now a POST with a one-use token.
	if (($op == "buy" || $op == "sell") && !$post) $op = $op."form";

	$message = null;
	if ($op == "buy" || $op == "sell") {
		$refusal = "You did not trade. Nothing was changed.";
		// The daily trades restart at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, $town." Trading Post", $refusal, array("Return to the Trading Post", $home));
		}
		$price = ($op == "buy") ? trading_price($town, $good) : trading_sellprice($town, $good);
		resurrection_consume_action("trading-".$op, trading_context($op, $good, $town, $price));
		$qty = trim((string)($_POST['qty'] ?? ''));
		if (preg_match('/\A[0-9]{1,6}\z/', $qty) !== 1) {
			$message = ($op == "buy") ? "`!You must say how many you want, as a whole number.`n" : "`!You must say how many you want to sell, as a whole number.`n";
		} else {
			$qty = (int)$qty;
			try {
				$message = resurrection_player_mutation(function () use ($op, $good, $town, $qty, $goods) {
					global $session;
					$uid = (int)$session['user']['acctid'];
					db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "trading"));
					unset($GLOBALS['module_prefs'][$uid]['trading']);
					// The checks the pages made, made again now.
					if ((int)get_module_pref('dailytrades', "trading") < 1) throw new DomainException('No trades left.');
					if (!trading_stocked($town, $good)) throw new DomainException('Not stocked.');
					$g = $goods[$good];
					$currency = $g['gem'] ? 'gems' : 'gold';
					$name = translate_inline($g['name']);
					if ($op == "buy") {
						$price = trading_price($town, $good);
						$qty = min($qty, 50 - trading_inventory());
						if ($qty < 1) return "`!You cannot carry any more in your pack.  You need to sell something first.`n";
						$cost = $qty * $price;
						if ((int)$session['user'][$currency] < $cost) return "`!You can't afford that!`n";
						$session['user'][$currency] = (int)$session['user'][$currency] - $cost;
						set_module_pref($good, trading_have($good) + $qty, "trading");
						set_module_pref('dailytrades', (int)get_module_pref('dailytrades', "trading") - 1, "trading");
						debuglog("bought $qty $name at the trading post for $cost $currency");
						return sprintf(translate_inline("`!The man takes your money and hands you %s %s."), $qty, $name)."`n";
					}
					$price = trading_sellprice($town, $good);
					if ($qty < 1 || trading_have($good) < $qty) return "`%You don't have that many!`n";
					$income = $qty * $price;
					$session['user'][$currency] = (int)$session['user'][$currency] + $income;
					set_module_pref($good, trading_have($good) - $qty, "trading");
					set_module_pref('dailytrades', (int)get_module_pref('dailytrades', "trading") - 1, "trading");
					debuglog("sold $qty $name at the trading post for $income $currency");
					return sprintf(translate_inline("`!The man takes your %s %s and hands you %s %s."), $qty, $name, $income, translate_inline($currency))."`n";
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, $town." Trading Post", $refusal, array("Return to the Trading Post", $home));
			}
		}
	} else {
		// The post's front step begins a new day when one is due, so the forms are never ones the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("$town Trading Post");
	output("`@`c`bTrading Post`b`c`n");
	$inventory = trading_pack_page();
	$trades = (int)get_module_pref('dailytrades', "trading");

	if ($message !== null) {
		output_notl("%s", $message);
		addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	} elseif ($op == "" || $op == "trade") {
		//build the navigation
		if ($trades > 0){
			if ($op == "") output("`5There's a pretty Teenage girl behind the counter, she says \"`6May I help you?`5\"`n");
			if ($op == "trade") output("`5The teenage girl says \"`6Is there anything else I can do for you?`5\"`n");
			foreach ($goods as $key => $g) {
				if (!trading_stocked($town, $key)) continue;
				addnav(array("`!%s `^(%s ".($g['gem'] ? "gems" : "gold").")", translate_inline($g['name']), trading_price($town, $key)),"runmodule.php?module=trading&op=item&good=".$key);
			}
		}else{
			output("`4You Cannot Trade anymore today.`n");
		}
	} elseif ($trades < 1) {
		output("`4You Cannot Trade anymore today.`n");
		addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	} elseif (!trading_stocked($town, $good)) {
		output("`3The man shakes his head: he has no %s today.`n", translate_inline($goods[$good]['name']));
		addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	} else {
		$g = $goods[$good];
		$name = translate_inline($g['name']);
		$unit = translate_inline($g['gem'] ? "gems" : "gold");
		if ($op == "item") {
			output("`3The price of %s is %s %s each, would you like to buy or sell?`n", $name, trading_price($town, $good), $unit);
			output("`3The post pays %s %s for each.`n", trading_sellprice($town, $good), $unit);
			addnav($name);
			addnav("`2Buy","runmodule.php?module=trading&op=buyform&good=".$good);
			addnav("`4Sell","runmodule.php?module=trading&op=sellform&good=".$good);
		} elseif ($op == "buyform") {
			if ($inventory > 49){
				output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
			}else{
				trading_form("buy", $good, $town, sprintf(translate_inline("`%%How many %s would you like to buy?"), $name)." ", "buy");
			}
		} elseif ($op == "sellform") {
			if (trading_have($good) < 1){
				output("`!You don't have any %s to sell.`n", $name);
			}else{
				output("You have %s %s to sell.`n", trading_have($good), $name);
				trading_form("sell", $good, $town, sprintf(translate_inline("`%%How many %s would you like to sell?"), $name)." ", "sell");
			}
		}
		addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	}
	villagenav();
	page_footer();
}

/** Hands the robbers to the forest as an ordinary stored forest fight (see README, "Changes"). False, storing nothing, when the forest would not accept a new fight for this player. */
function trading_startfight(): bool {
	global $session;
	require_once("lib/forest_combat.php");
	// The event ends here: the forest's combat route refuses to run while an event is pending.
	$session['user']['specialinc'] = "";
	try {
		// The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
		resurrection_forest_state(true);
	} catch (DomainException $e) {
		return false;
	}
	// Buff the robbers up a little: a level above the player, a little more attack and defense, and hitpoints by the setting.
	$health = max(1, (int)round((int)$session['user']['hitpoints'] * (float)get_module_setting('robberhp', "trading")));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`@Band of Robbers`0"),
		"creatureweapon"=>translate_inline("Swords"),
		"creaturelevel"=>max(1, (int)$session['user']['level'] + 1),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		"creatureattack"=>(int)$session['user']['attack'] + e_rand(1,3) + 1,
		"creaturedefense"=>(int)$session['user']['defense'] + e_rand(1,3) + 2,
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`2As you hit the ground the `@Band of Robbers`2 take your stuff.`0"),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original paid nothing for a win, and no extra turn.
			"denyflawless"=>"This was not a fight you went looking for, so it earns no extra turn.",
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "trading");
	return true;
}

/** Whether the battle that just ended is the robbers' fight this module handed to the forest. */
function trading_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "trading");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the robbers were beaten (the gem roll follows the victory hook). */
function trading_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

/**
 * The robbery of a player the robbers beat or talked down: two times in three, when they carry goods, a random number
 * of items (the dearest first one time in four, the cheapest first otherwise), else gold and gems. With $takegold false
 * (the forest has already taken all the gold of a player it defeated) only gems are taken in the second case.
 */
function trading_rob(bool $takegold): void {
	global $session;
	$name = $session['user']['name'];
	$inventory = trading_inventory();
	addnews("%s was robbed in the forest by a band of robbers!", $name);
	output("`2They have taken:`n");
	if (e_rand(1,3) > 1 && $inventory > 0) {
		$robbed = e_rand(1, $inventory);
		$order = array_keys(trading_goods());
		if (e_rand(1,4) > 3) $order = array_reverse($order);
		foreach ($order as $good) {
			if ($robbed < 1) break;
			$have = trading_have($good);
			if ($have < 1) continue;
			$steal = min($have, e_rand(1, $robbed));
			set_module_pref($good, $have - $steal, "trading");
			$robbed -= $steal;
			$label = translate_inline(trading_goods()[$good]['name']);
			if ($steal > 0) addnews("%s lost %s %s to the robbers!", $name, $steal, $label);
			output("`4%s - %s`n", $steal, $label);
		}
		output("`n`2You now have in your pack.`n");
		trading_show_pack();
	} else {
		$gold = (int)$session['user']['gold'];
		if ($takegold) {
			$robbed = $gold > 0 ? e_rand(1, $gold) : 0;
			$session['user']['gold'] = $gold - $robbed;
			output("`4%s - `^gold`n", $robbed);
			if ($robbed > 0) addnews("%s lost %s gold to the robbers!", $name, $robbed);
		}
		// 1.1.2 read a misspelled variable here and took 0 or 1 gem whatever the player had.
		$gems = (int)$session['user']['gems'];
		$robbed = $gems > 0 ? e_rand(1, $gems) : 0;
		$session['user']['gems'] = $gems - $robbed;
		output("`4%s - `%gems`n", $robbed);
		if ($robbed > 0) addnews("%s lost %s gems to the robbers!", $name, $robbed);
	}
}

function trading_runevent($type, $link){
	global $session;
	$op = (string)httpget('op');
	$session['user']['specialinc'] = "module:trading";
	output("`@`c`bA Band of Robbers`b`c`n");
	if ($op == "" || $op == "search") {
		output("You are being robbed, by a band of robbers!");
		output("What would you like to do?");
		addnav("Fight",$link."op=ready");
		addnav("Give them what they want",$link."op=give");
	} elseif ($op == "ready") {
		output("You are being robbed, by a band of robbers!");
		if (!trading_startfight()) {
			// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
			output("`nBefore they reach you, the robbers are startled by a noise and slip away into the trees.`0");
			addnav("Return to the forest","forest.php");
			return;
		}
		output("`nYou draw your weapon and the `@Band of Robbers`0 close in around you!");
		addnav("Fight the Band of Robbers","forest.php?op=fight");
	} elseif ($op == "give") {
		$session['user']['specialinc'] = "";
		output("You are being robbed, by a band of robbers!`n");
		trading_rob(true);
		addnav("`@Return to Forest","forest.php");
	} else {
		$session['user']['specialinc'] = "";
		addnav("`@Return to Forest","forest.php");
	}
}
