<?php

function moneytree_getmoduleinfo() {
	$info = array(
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix",
		"category"=>"Forest Specials",
		"description"=>"Find a tree with golden leaves!",
		"download"=>"http://dragonprime.net/index.php?topic=7405.0",
		"name"=>"Money Tree",
		"version"=>"0.77",
	);
	return $info;
}

function moneytree_install() {
	module_addeventhook("forest", "return 80;");
	return true;
}

function moneytree_uninstall() {
	return true;
}

function moneytree_dohook($hookname, $args) {
	return $args;
}

function moneytree_runevent($type, $link) {
	global $session;
	page_header("The Money Tree");
	$session['user']['specialinc'] = "module:moneytree";
	$op = httpget('op');

	if ($op == "" || $op == "search") {
		output("`2As you approach a clearing, you see something that makes you shake your head in disbelief - a tree with `^golden leaves`2!");
		output("It seems too good to be true... but what harm is there in looking?");

		addnav("Investigate", $link . "op=look");
		addnav("Run away!", $link . "op=leave");
	}

	elseif ($op == "look") {
		$chance = ($session['user']['level'] - 5) * 10;//safe through level 5
		$limit = e_rand(1, 100);
		if ($chance < $limit) {
			$gold = e_rand($session['user']['level']*3, $session['user']['level']*15) + 25;
			$session['user']['gold'] += $gold;
			$session['user']['specialinc'] = "";
			output("`2The tree's leaves seem to be made of actual `^gold`2. You remove your foot gear and get down to calculating.");
			output("`n`nIt seems they're worth `^%s gold `2in coins!", $gold);
			addnav("Return to the forest" . $link);
		}
		else {
			output("`2It seems that the 'leaves' are pancakes, light and `^golden`2.");
			output("Baffled, you reach out to take one, and a bunch of nasty-looking men leap out of their hiding spots!");
			output("Seeing the manacled chains some of them wield, you understand that they are slavers.");
			addnav("Fight the slavers!", $link . "op=attack");
		}
	}

	elseif ($op == "leave") {
		output("`2Whatever it is, your decide that it's too suspicious and leave it for the next warrior to deal with.`0");
	}

	elseif ($op == "attack") {
		$badguy = array(
			"creaturename"=>"Slavers",
			"creaturelevel"=>$session['user']['level'] + e_rand(0, 1),
			"creatureweapon"=>"Chains, shackles, and false promises",
			"creatureattack"=>$session['user']['attack'] + 1,
			"creaturedefense"=>$session['user']['defense'],
			"creaturehealth"=>round($session['user']['maxhitpoints'] * 1.1, 0),
			"creaturegold"=>0,
			"creatureexp"=>0,
			"diddamage"=>0,
			"didsurprise"=>1
		);
		$session['user']['badguy'] = createstring($badguy);
		$op = "fight";
		httpset('op', "fight");
	}

	if ($op == "fight") {
		$battle = true;
	}

	if ($battle) {
		include_once("battle.php");
		if ($victory) {
			output("`n`2Some of the slavers lay unconscious nearby, the others can be heard running away through the forest.");
			output("As you munch on a pancake, you reflect on the situation.");
			output("You feel good about beating them, but you know it's not the end.");
			output("`n`nYou know a specialty shop where you can sell their chains for `%a gem`2, so you got something for your troubles.");
			output("It's a shame about the tree, you think to yourself... but the pancake tastes good.`0");

			$badguy=array();
			$session['user']['gems'] += 1;
			$session['user']['hitpoints'] += 10;
			$session['user']['specialinc'] = "";
//			$session['user']['badguy'] = "";
			addnews("`0A bunch of slavers ran from %s `0in the forest!", $session['user']['name']);
			addnav("Return to the forest" . $link);
		}
		elseif ($defeat) {
			output("`2As you lie helpless, you hear the jeers of the slavers.");
			output("They decide you're not worth their time, but they take your money and leave some ugly bruises in exchange.`0");

			$session['user']['hitpoints'] = 1;
			$session['user']['gold'] = 0;
			$session['user']['charm'] -= 2;
			$session['user']['specialinc'] = "";//unset instead?
			addnews("%s `0was beaten by slavers in the forest.", $session['user']['name']);
			addnav("Crawl back to the forest" . $link);
		}
		else {
			require_once("lib/fightnav.php");
			fightnav(true, false);
		}
	}
}

?>