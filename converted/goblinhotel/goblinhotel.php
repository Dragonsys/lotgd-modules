<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

/* Goblin Hotel */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 21st Sept 2004 */

function goblinhotel_getmoduleinfo(){
    $info = array(
        "name"=>"Goblin Hotel",
        "version"=>"2.1.0",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Village",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goblinhotel/goblinhotel.zip",
		"requires"=>array(
			"drinks"=>"1.1|By John J. Collins, from the core download",
		),
        "settings"=>array(
            "Goblin Hotel - Settings,title",
			"price"=>"Cost per Bloodbath drink,int|5",
			"cprice"=>"Cost per Corpse Cocktail,int|10",
			"goblinhotelloc"=>"Where does the goblin hotel appear (village name),string,50|".getsetting("villagename", LOCATION_FIELDS)
        ),
    );
    return $info;
}

function goblinhotel_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("scene");
    return true;
}

function goblinhotel_uninstall(){
    return true;
}

function goblinhotel_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "scene":
   		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'goblinhotel') {
   			$args['file'] = 'assets/goblinhotel/scene.webp';
   			$args['alt'] = translate_inline("Inn: Goblin Hotel");
   		}
   		break;
   	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("goblinhotelloc", "goblinhotel")) {
				set_module_setting("goblinhotelloc", $args['new'] ?? '', "goblinhotel");
			}
		}
	break;
	case "village":
		if ($session['user']['location'] == get_module_setting("goblinhotelloc", "goblinhotel")) {
            tlschema($args['schemas']['tavernnav'] ?? 'village');
			addnav($args['tavernnav'] ?? 'Tavern Street');
            tlschema();
			addnav("G?The Goblin Hotel","runmodule.php?module=goblinhotel");
		}
		break;
	}
    return $args;
}

/** The two drinks: what each costs, adds to the drunkenness, heals (a multiplier) and buffs. */
function goblinhotel_drinks(): array {
	return array(
		"blood"=>array("price"=>max(0, (int)get_module_setting("price", "goblinhotel")), "drunk"=>20, "heal"=>1.07, "buff"=>"Bloodbath Buzz", "atk"=>1.02),
		"corpse"=>array("price"=>max(0, (int)get_module_setting("cprice", "goblinhotel")), "drunk"=>30, "heal"=>1.15, "buff"=>"Corpse Cocktail Buzz", "atk"=>1.04),
	);
}

/** What a drink's form is bound to: the player, the drink, its price and the drunkenness the page showed. */
function goblinhotel_context(string $op, int $price, int $drunk): string {
	global $session;
	return (string)$session['user']['acctid'].":".$op.":".$price.":".$drunk;
}

function goblinhotel_run() {
    global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$drinks = goblinhotel_drinks();
	$home = "runmodule.php?module=goblinhotel";
	// 1.1.2 served the drink on the GET of op=blood or op=corpse. A drink is now a POST with a one-use token.
	if (!isset($drinks[$op])) $op = "";
	if ($op != "" && !$post) $op = "";

	$result = "";
	if ($op != "") {
		$refusal = "You did not buy a drink. Nothing was changed.";
		$drink = $drinks[$op];
		// The drunkenness restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Goblin Hotel", $refusal, array("Return to the Goblin Hotel", $home));
		}
		resurrection_consume_action("goblinhotel-".$op, goblinhotel_context($op, $drink['price'], (int)get_module_pref("drunkeness", "drinks")));
		try {
			resurrection_player_mutation(function () use ($op, $drink) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "drinks"));
				unset($GLOBALS['module_prefs'][$uid]['drinks']);
				// The checks the bar's page made, made again now.
				$drunkeness = (int)get_module_pref("drunkeness", "drinks");
				if ($drunkeness > (int)get_module_setting("maxdrunk", "drinks")) throw new DomainException('Drunk.');
				if ((int)$session['user']['gold'] < $drink['price']) throw new DomainException('Not enough gold.');
				$session['user']['gold'] = (int)$session['user']['gold'] - $drink['price'];
				$session['user']['hitpoints'] = (int)round((int)$session['user']['hitpoints'] * $drink['heal']);
				apply_buff('buzz',array("name"=>$drink['buff'],"rounds"=>10,"atkmod"=>$drink['atk'], "schema"=>"module-goblinhotel"));
				// The drinks module's drunkenness is a 0 to 100 scale.
				set_module_pref("drunkeness", min(100, $drunkeness + $drink['drunk']), "drinks");
			});
			$result = $op;
		} catch (DomainException $error) {
			if ($error->getMessage() === 'Drunk.') $result = "drunk";
			elseif ($error->getMessage() === 'Not enough gold.') $result = "broke";
			else resurrection_refuse_page(409, $refusal, "Goblin Hotel", $refusal, array("Return to the Goblin Hotel", $home));
		}
	} else {
		// The bar's front step begins a new day when one is due, so the forms are never ones the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("Goblin Hotel");
	$drunkeness = (int)get_module_pref("drunkeness", "drinks");
	$maxdrunk = (int)get_module_setting("maxdrunk", "drinks");
	$suits=(array("`2frog`7","stupid-looking `qdog`7, and his nametag says, `Q\"Toto\"`7"));
	$suits = translate_inline($suits);
	$suit = $suits[e_rand(0, count($suits)-1)];
	if ($result == "blood") {
		output("The bartender places a glass of red liquid in front of you.");
		output("There are small white chunks floating in the top, and you're suddenly apprehensive about it.`n`n");
		output("You take a careful sip, and then realize it's raspberry flavored, with marshmallows!`n`n");
		output("You feel `@healthy!`n`n");
		addnav("B?Back to the Bar",$home);
	} elseif ($result == "corpse") {
		output("The bartender places a glass of white lumpy liquid in front of you.");
		output("There are small pink flecks in it, and you're suddenly apprehensive about it.`n`n");
		output("You take a careful sip, and then realize it's cherry and coconut flavored, and is delicious!`n`n");
		output("You feel `@healthy!`n`n");
		addnav("B?Back to the Bar",$home);
	} elseif ($result == "broke") {
		output("The bartender just frowns.`n`n");
		output("Maybe you'll return when you have enough gold?");
	} else {
		output("`&`c`bThe Goblin Hotel`b`c");
		output("`7You enter a lively drinking hall, populated by dancing costumes of every imaginable kind.`n`n");
		output("The bartender is dressed as a %s.`n`n",$suit);
		output("`7He approaches and asks, `7\"`&What can I get you today?`7\"`n`n");
		if ($result == "drunk" || $drunkeness > $maxdrunk) {
			output("The bartender stops abruptly, and takes a step back as he notices the smell of alcohol on your breath.`n`n");
			output("He smiles.`n`n");
			output("\"`&Don't you think you've had enough to drink for today?`7\"`n`n");
		} else {
			// 1.1.2: addnav(array("B?Bloodbath (%s gold`0)",$price), "...&op=blood"), GET links that served the drink.
			$labels = array("blood"=>"Bloodbath (%s gold)", "corpse"=>"Corpse Cocktail (%s gold)");
			foreach ($drinks as $key=>$d) {
				rawoutput("<p>".resurrection_content_form($home."&op=".$key, "goblinhotel-".$key, goblinhotel_context($key, $d['price'], $drunkeness))
					. "<button class='".resurrection_button_class($key == "blood")."'>"
					. htmlspecialchars(full_sanitize(sprintf_translate($labels[$key], $d['price'])), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
			}
		}
	}
	villagenav();
	page_footer();
}
