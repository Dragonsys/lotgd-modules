<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function energypotion_getmoduleinfo()
{
	$info = array(
		"name"=>"Energy Potion",
		"category"=>"Lodge",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"version"=> "2.1.0",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/energypotion/energypotion.zip",
		"requires"=>array(
		),
		"settings"=>array(
			"Lodge Energy Potion Settings,title",
			"fcost"=>"Donation cost for buying potion,int,0,1000000|30",
			"fcount"=>"Max number of fights,int,1,20|3",
			"zchance"=>"Percent chance for 0 fights,int,0,100|10",
			"echance"=>"Percent chance for an extra fight,int,0,100|20",
		),
		"prefs"=>array(
			"Lodge Energy Potion Preferences,title",
			"numbought"=>"How many potions has the user bought over time?,int|0",
		),
	);
   return $info;
}

function energypotion_install()
{
   module_addhook("lodge");
   module_addhook("pointsdesc");
   module_addhook("scene");
   return true;
}

function energypotion_uninstall()
{
   return true;
}

/** The potion's price in donation points, never negative. */
function energypotion_cost(): int
{
	return max(0, (int)get_module_setting("fcost", "energypotion"));
}

/** The donation points the player can still spend. */
function energypotion_points(): int
{
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

function energypotion_dohook($hookname, $args)
{
	global $session;

	switch ($hookname) {
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'energypotion') {
			$args['file'] = 'assets/energypotion/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Energy Potion");
		}
		break;
	case "pointsdesc":
		$format = $args['format'];
		$args['count']++;
		$str = translate("For %s points you can buy a potion granting an additional forest fight with a small chance of getting none and a chance of getting multiple extra fights.");
		$str = sprintf($str, energypotion_cost());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("Energy Potion (%s points)", energypotion_cost()),
				"runmodule.php?module=energypotion&op=purchase");
		break;
	}
	return $args;
}

/** What the purchase form is bound to: the player, the price and the potion's chances. */
function energypotion_context(): string
{
	global $session;
	return (int)$session['user']['acctid'] . ":buy:" . energypotion_cost() . ":" . (int)get_module_setting("fcount", "energypotion")
		. ":" . (int)get_module_setting("zchance", "energypotion") . ":" . (int)get_module_setting("echance", "energypotion");
}

/** The roll: how many extra forest fights one potion gives (0 up to the limit). */
function energypotion_roll(): int
{
	$zchance = max(0, (int)get_module_setting("zchance", "energypotion"));
	$echance = max(0, (int)get_module_setting("echance", "energypotion"));
	$max = max(1, (int)get_module_setting("fcount", "energypotion"));
	$val = e_rand(0, 100);
	$num = 1;
	if ($val <= $zchance) {
		$num = 0;
	} else if ($val <= $zchance+$echance) {
		$num++;
		$i = 2;
		while($i < $max) {
			$val = e_rand(0, 100);
			if ($val < $echance) {
				$num++;
			}
			$i++;
		}
	}
	return min($num, $max);
}

function energypotion_run()
{
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=energypotion&op=yes";
	$refusal = "You did not buy an Energy Potion. Nothing was changed.";
	$way = array("Return to the Lodge", "lodge.php");
	$cost = energypotion_cost();
	$num = null;

	if ($post) {
		// Only the confirming form buys.
		if ($op !== "yes") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		// Today's fights come back with the new day, so a form from before the rollover would waste the potion.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("energypotion-buy", energypotion_context());
		try {
			$num = resurrection_player_mutation(function () {
				global $session;
				$cost = energypotion_cost();
				// What the offer was made on, checked again on the locked account.
				if ($cost <= 0) throw new DomainException('No price set.');
				if (energypotion_points() < $cost) throw new DomainException('Not enough points.');
				increment_module_pref("numbought", 1, "energypotion");
				$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
				$num = energypotion_roll();
				$session['user']['turns'] = (int)$session['user']['turns'] + $num;
				debuglog("spent $cost donation points on an energy potion and gained $num forest fights");
				return $num;
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
	}

	page_header("Hunter's Lodge");
	if ($num !== null) {
		output("`7J. C. Petersen smiles at you.`n");
		output("`\$\"Bottoms up.\"`7 he says.`0`n");
		if ($num) {
			output("You down the potion and feel more energized!`n");
			if ($num > 1) {
				output("`&You gain `^%d`& more forest fights.", $num);
			} else {
				output("`&You gain `^%d`& more forest fight.", $num);
			}
		} else {
			output("You down the potion and feel no different!");
		}
	} elseif ($op == "no") {
		output("`7J. C. Petersen frowns slightly, `\$\"Well, do come back if you change your mind.\"`0");
	} elseif ($cost <= 0) {
		output("`7J. C. Petersen looks at you oddly and seems to have a hard time understanding you.`0");
	} elseif (energypotion_points() < $cost) {
		output("`7J. C. Petersen smiles sorrowfully at you, `\$\"Perhaps you should return after you have more credit.\"`0");
	} else {
		resurrection_checkday_on_rollover();
		output("`\$\"Would you like to purchase a potion of additional energy for another fight today?  Be warned you have a small chance of this having no effect, but it might also boost your energy enough for multiple fights!\"`0`n`n");
		rawoutput(resurrection_content_form($url, "energypotion-buy", energypotion_context())
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Yes, buy the potion"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Purchase potion?");
		addnav("No", "runmodule.php?module=energypotion&op=no");
	}
	addnav("Return");
	addnav("L?Return to the Lodge","lodge.php");
	page_footer();
}
