<?php
// translator ready
// addnews ready
// mail ready

/*
Thankgiving Feast Contest
File:    turkey.php
Author:  Ginny - based heavily on Red Yates Pumpkin module
Date:    11/08/2006
Version: 1.0 (11/08/2006)

Written for the Thanksgiving Celebration on Adept's RealityQuake server, 2006.
Player pays 30(default) gold to prepare a feast, with 5(default) try per day.
Player has a 1:30 (~3%) chance of getting their feast put on display in
the square,
and getting a small, Audrey-like buff, and  winning 5 times the price.
30% chance of winning 3 times the price as a prize.
30% chance of winning the price as a prize.
*/
function turkey_getmoduleinfo(){
	$info = array(
		"name"=>"Thanksgiving Feast Contest",
		"version"=>"1.0",
		"author"=>"`\$Red Yates `#modifications by `%Ginny",
		"download"=>"core_module",
		"category"=>"Village",
		"settings"=>array(
			"Turkey Module Settings, title",
			"perday"=>"Tries at preparing feast per day, int|5",
			"cost"=>"How much to prepare a feast, int|30",
			"turkeyloc"=>"Village the Thanksgiving Feast is in, location|",
			"winner"=>"Whose Thanksgiving Feast is on display, int|0",
		),
		"prefs"=>array(
			"Turkey User Prefs, title",
			"tries"=>"Times prepared today,int|0"
		),
	);
	return $info;
}

function turkey_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("village-desc");
	return true;
}

function turkey_uninstall(){
	return true;
}

function turkey_dohook($hookname, $args){
	global $session;
	switch ($hookname){
	case "village":
		if ($session['user']['location'] == get_module_setting("turkeyloc")){
			tlschema($args['schemas']['marketnav']);
			addnav($args["marketnav"]);
			tlschema();
			addnav("Thanksgiving Feast","runmodule.php?module=turkey");
		}
		break;
	case "newday":
		set_module_pref("tries",0);
		break;
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("turkeyloc")) {
				set_module_setting("turkeyloc", $args['new']);
			}
		}
		break;
	case "village-desc":
		$winner=get_module_setting("winner");
		if ($session['user']['location']==get_module_setting("turkeyloc") &&
				$winner>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$winner'";
			$result = db_query_cached($sql, "turkeywinner");
			$row = db_fetch_assoc($result);
			output("`n`#A delicious Thanksgiving feast is on display waiting to be devoured, with a shiny placard reading \"`&%s`#\".`n",$row['name']);
		}
		break;
	}
	return $args;
}

function turkey_run(){
	page_header("The Thanksgiving Feast");
	require_once("lib/villagenav.php");
	global $session;
	$cost=get_module_setting("cost");
	$perday=get_module_setting("perday");
	$tries=get_module_pref("tries");
	$op=httpget('op');
	if ($op==""){
		if ($tries<$perday){
			$title=translate_inline($session['user']['sex']?"Lady":"Sir");
			output("`7You walk into the cottage and notice a lovely pilgrim standing by a table.");
			output( "There is a kitchen with a well stocked larder and everything needed to create your Thanksgiving feast.");
			output("On a side table is a selection of napery, cutlery, plates, glass and crystalware, an assortment of Thanksgiving Day decorations are set out on another small table.");
			output("You wonder what (or who) has left such an array, and as if in answer to your unspoken question, the pilgrim lighty taps you on the shoulder.`n`n");
			output("You spin at the pilgrim, ready to attack after a fright like that.");
			output("She chuckles politely, fluttering her long eyelashes as she smoothes her skirt with her delicate hands and says, \"`%Easy there, my good %s.",$title);
 			output("I didn't mean to frighten you.");
			output("My name is Bethany, and this is my Thanksgiving Feast.");
			output("I get bored hanging around here all the time, and so I've decided to have a Thanksgiving Feast Contest.");
			output("There's a plump turkey to your left if you'd like to give it a try,`7\" she gestures with her hand.");
			output("\"`%It's only `^%s`% gold.`7\"",$cost);
			if ($session['user']['gold']<$cost){
				output("`n`nIf only you had enough gold.");
				output("You head back to %s.",$session['user']['location']);
			}else{
				addnav(array("Prepare A Feast (`^%s`0 gold)",$cost),
						"runmodule.php?module=turkey&op=prepare");
			}
		}else{
			output("`7You walk into the kitchen, taking a gander at all the plump turkeys and Thanksgiving paraphernalia. You approach the lovely pilgrim.`n`n");
			output("She just stands there.");
		}
		villagenav();
	}elseif ($op=="prepare"){
		$tries++;
		set_module_pref("tries",$tries);
		$session['user']['gold']-=$cost;
		debuglog("spent $cost gold to prepare a feast.");
		villagenav();
		output("`7You decide to prepare a feast.");
		output("You pay `#Bethany`7 her `^%s`7 gold, and walk over to the table.",$cost);
		output("Setting aside your weapon and armor you roll up your sleeves and set to work, making good use of the well stocked larder, as `#Bethany`7 watches with interest.`n`n");
		output("After a lot of effort, you wipe your brow and look at what you've accomplished.`n`n");
		$result=e_rand(1,30);
		if ($result==30){ //30, 1:30
			set_module_setting("winner",$session['user']['acctid']);
			apply_buff('turkeywin',array("name"=>"`3First Prize","rounds"=>10, "atkmod"=>1.02,"defmod"=>1.02, "schema"=>"module-turkey"));
			$reward=500*$cost;
			$session['user']['gold']+=$reward;
			$richer=$reward-$cost;
			debuglog("won $reward gold from preparing a feast.");
			output("`#Bethany`7 cheers and applauds your sumptuous feast.");
			output("\"`%Wonderful! Just wonderful! A most excellent job indeed.");
			output("I can't remember the last time I saw such a delicious feast.");
			output("You win First Prize.`7\"");
			output("`#Bethany`7 tosses you a small jewelled bag with a tidy sum of gold in it.`n`n");
			output("`#Bethany`7 continues, \"`%This needs to go on display.");
			output("I'll have it put on display in the village, as a matter of fact.`7\"`n`n");
			output("You beam with pride as you head back to %s, `^%s`7 gold richer than when you came in.",$session['user']['location'], $richer);
		}elseif ($result<6){ //1 to 5, 5:30, 1:6
			output("Your feast is now a smoldering mess.");
			output("What did you expect to happen when you turned the oven up too high?");
			output("`#Bethany`7 giggles softly and shakes her head, \"`%Perhaps next time, eh?`7\"");
			output("`n`nDisappointed, you head back to %s.",$session['user']['location']);
		}elseif ($result<30 && $result >20){ //21 to 29, 9:30, 3:10
			$reward=300*$cost;
			$session['user']['gold']+=$reward;
			$richer=$reward-$cost;
			debuglog("won $reward gold from preparing a feast.");
			output("Your prepared Thanksgiving feast looks quite appetising.");
			output("`#Bethany`7 looks at your turkey closely and says, \"`%Yes, very nice.");
			output("This is quite a high quality feast. Very well done!`7\"");
			output("`#Bethany`7 tosses you a beaded bag with some gold in it.`n`n");
			output("You head back to %s, `^%s`7 gold richer than when you came in.",$session['user']['location'], $richer);
		}elseif ($result>5 && $result<11){ //6 to 10, 5:30, 1:6
			output("Your feast is crudely prepared with what might be called a haphazzard effort.");
			output("`#Bethany`7 taps her chin softly as she looks at your Thanksgiving feast skeptically, \"`%I can tell you put a lot of, err, effort into this.");
			output("I suppose I have seen worse, just not recently.");
			output("Well, you did your best, right?");
			output("Hopefully you'll do better next time.`7\"`n`n");
			output("Disappointed, you head back to %s.",$session['user']['location']);
		}else{ //11 to 20, 9:30, 3:10
			$session['user']['gold']+=$cost;
			debuglog("won $cost gold from preparing a feast.");
			output("Your Thanksgiving feast is prepared but looks rather average.");
			output("`#Bethany`7 looks at your turkey and says, \"`%Not bad.");
			output("This is relatively good, really.");
			output("A very nice attempt, I must say.");
			output("With a little more effort this could easily win First Prize.`7\"`n`n");
			output("`#Bethany`7 tosses you a small tasselled bag of gold.");
			output("You head back to %s, having won back your `^%s`7 gold.",$session['user']['location'], $cost);
		}
	}
	page_footer();
}
?>
