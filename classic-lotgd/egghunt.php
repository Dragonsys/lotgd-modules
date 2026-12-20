<?php

/*
	The Egg Hunt
	by Catscradler
	Version 0.8
	"Spit" release
	A diversion for the players, and a romp through the realm.  Eggs are hidden in
	many locations, some held by different people.  Find, fight, buy or ask politely for
	as many as you can find.
	Admin adjustable prizes of gold and gems are rewarded based on how many the
	player finds.
	The hunt can only be completed once per player.
	If the player kills the dragon while participating in the hunt, they will "forget"
	they are hunting and lose all their eggs.

	Coming eventually (maybe):
	-A scoreboard for those who find most of the eggs.
	-A modulehook.  Add your own eggs!
	-A reset button.
*/

/*
	Currently up to 9 eggs.
	Locations as follows:
	Red: The game settings page (near the Daily News)
	Orange: The Gardens
	Blue: Granted by superuser with commentary moderation access.  Look in their bio.
	Green: Found in the forest (event)
	Yellow: 1 in 20 chance after winning a fight (non-pvp, non-training)
	Pink: Win a PvP fight.  Until this egg is won, all enemies will appear as Giant Chickens.
	White: In one of the bartender's drinks.
	Gray: One of Ramius' favors.
	Black: Lose to your training master at Bluspring's.
	+1 egg if Dag Durnick is active (brown)
	+1 egg if Dark Horse Tavern is activated.  One of the old man's games. (purple)
*/

require_once("lib/villagenav.php");
require_once("lib/systemmail.php");
require_once("lib/http.php");

define("EGGHUNT_NOEGGS",0);
define("EGGHUNT_FOUND_RED",1);
define("EGGHUNT_FOUND_ORANGE",2);
define("EGGHUNT_FOUND_BLUE",4);
define("EGGHUNT_FOUND_GREEN",8);
define("EGGHUNT_FOUND_YELLOW",16);
define("EGGHUNT_FOUND_BROWN",32);
define("EGGHUNT_FOUND_PURPLE",64);
define("EGGHUNT_FOUND_PINK",128);
define("EGGHUNT_FOUND_WHITE",256);
define("EGGHUNT_FOUND_GRAY",512);
define("EGGHUNT_FOUND_BLACK",1024);

function egghunt_getmoduleinfo(){
	$info = array(
		"name"=>"Egg Hunt",
		"version"=>"0.8",
		"author"=>"Catscradler",
		"category"=>"Village",
		"download"=>"http://dragonprime.net",
		"settings"=>array(
			"Easter Egg Settings,title",
			"egghuntloc"=>"Where does the Egg Hunt appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"prizegold"=>"Maximum gold prize,int|10000",
			"prizegems"=>"Maximum gem prize,int|10",
//			"numwinners"=>"Number of allowed winners (0 for infinite),int|20",
//			"wonsofar"=>"Number of people who have won so far,viewonly|0",
//			"winners"=>"Names of the characters who have won,viewonly|none",
//			"reset"=>"For now the only way to reset the people who have won so far is to uninstall the module,note",
		),
		"prefs"=>array(
			"Easter Egg User Preferences,title",
			"hunting"=>"Player is participating in the hunt,bool|0",
			"sheetnum"=>"The number on the player's scoresheet,int|42",
			"foundeggs"=>"Has found the following eggs,bitfield,". 0xFFFFFFFF .",".
				EGGHUNT_FOUND_RED		.",red,".
				EGGHUNT_FOUND_ORANGE	.",orange,".
				EGGHUNT_FOUND_BLUE		.",blue,".
				EGGHUNT_FOUND_GREEN		.",green,".
				EGGHUNT_FOUND_YELLOW	.",yellow,".
				EGGHUNT_FOUND_BROWN		.",brown,".
				EGGHUNT_FOUND_PURPLE	.",purple,".
				EGGHUNT_FOUND_PINK		.",pink,".
				EGGHUNT_FOUND_WHITE		.",white,".
				EGGHUNT_FOUND_GRAY		.",gray,".
				EGGHUNT_FOUND_BLACK		.",black".
				"|". EGGHUNT_NOEGGS,
			"finished"=>"Player is finished with the hunt,bool|0",
		),
	);
	return $info;
}

function egghunt_giveegg($color,$user=false){
	$whichegg=constant("EGGHUNT_FOUND_".strtoupper($color));
	if ($user===false){
		$foundeggs=get_module_pref("foundeggs");
		set_module_pref("foundeggs",$foundeggs|$whichegg);
	}
	else{
		$foundeggs=get_module_pref("foundeggs","egghunt",$user);
		set_module_pref("foundeggs",$foundeggs|$whichegg,"egghunt",$user);
	}
}

function egghunt_hasegg($color,$user=false){
	$whichegg=constant("EGGHUNT_FOUND_".strtoupper($color));
	if ($user===false) return (get_module_pref("foundeggs","egghunt") & $whichegg); //extra parameter because forestchance is calculated outside of module execution
	else return (get_module_pref("foundeggs","egghunt",$user) & $whichegg);
}

function egghunt_forestchance(){
	if (get_module_pref("hunting", "egghunt") && ! egghunt_hasegg("green")) return 100;
	else return 0;
}

function egghunt_install(){
	module_addhook("showsettings");
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("validateprefs");
	module_addhook("bioinfo");
	module_addhook("dagnav");
	module_addhook("battle-victory");
	module_addhook("gardens");
	module_addhook("darkhorsegame");
	module_addhook("pvpadjust");
	module_addhook("pvpwin");
	module_addhook("pvploss");
	module_addhook("ale");
	module_addhook("training-defeat");
	module_addhook("ramiusfavors");
	module_addhook("dragonkilltext");
	module_addeventhook("forest", "require_once(\"modules/egghunt.php\"); return egghunt_forestchance();");
	return true;
}

function egghunt_uninstall(){
	return true;
}

function egghunt_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("egghuntloc")) {
				set_module_setting("egghuntloc", $args['new']);
			}
		}
		break;
	
	case "village":
		if ($session['user']['location'] == get_module_setting("egghuntloc")){
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
			tlschema();
			addnav("The Egg Hunt","runmodule.php?module=egghunt");
		}
		break;

	case "validateprefs":
		$val = $args['foundeggs'];
		if ($val != "") {
			$value = 0;
			while(list($k, $v)=each($val)) {
				if ($v) $value += (int)$k;
			}
			$args['foundeggs'] = $value;
		}
		
		if ($args['hunting'] && $args['finished']){
			$args['finished']=0;
			output("`#User can't be both participating in the egg hunt and finished with it!`n");
		}
		break;

	case "bioinfo":
		//Anybody with commentary access can give a player their egg by
		//clicking the button in the user's bio.
		$id = $args['acctid'];
		$hunting=get_module_pref("hunting",false,$id);
		$foundblue=egghunt_hasegg("blue",$id);
		if (httpget("op")=="giveegg"){
			egghunt_giveegg("blue",$id);
			$subj=array("You have gained an Egg!");
			$msg=array($session['user']['name'] . " has given you the blue Egg.");
			systemmail($id, $subj, $msg);
			output("`nEgg has been given.");
		}
		elseif ($session['user']['superuser'] && SU_EDIT_COMMENTS && $hunting && ! $foundblue){
			addnav("Superuser");
			addnav("Give player egg","bio.php?char=".rawurlencode($args['login'])."&ret=".rawurlencode(httpget("ret"))."&op=giveegg");
		}
		break;

	}

	if (!get_module_pref("hunting")) return $args;

	switch($hookname){
	case "showsettings":
		//Does anybody ever look in the settings page off of the news?
		if (! $session['loggedin']) break;
		$egghunt_settings=array(
			"Other Settings,title",
			"egghunt"=>"You've found the,viewonly",
		);
		$egghunt_values=array("egghunt"=>"`\$red `0egg!");
		egghunt_giveegg("red");
		$args['settings']=array_merge($args['settings'], $egghunt_settings);
		$args['values']=array_merge($args['values'], $egghunt_values);
		break;

	case "dagnav":
		if (! egghunt_hasegg("brown")){
			addnav("Bounties");
			addnav("Ask About Bounties on Eggs","runmodule.php?module=egghunt&op=dag");
		}
		break;

	case "battle-victory":
		//There is a 1 in 20 chance of finding this egg after winning (almost) any fight
		global $SCRIPT_NAME;
		$script = substr($SCRIPT_NAME,0,strpos($SCRIPT_NAME,"."));
		if ($script!="train" && $args['type']!="pvp" && ! egghunt_hasegg("yellow") && rand(1,20)==1){
			output("`%You find a `^yellow `%egg!`n");
			egghunt_giveegg("yellow");
		}
		break;

	case "gardens":
		if (!egghunt_hasegg("orange")){
			output("You notice a very interesting looking rock behind an orange flower.`n`n");
			addnav("Look Behind the Orange Flower","runmodule.php?module=egghunt&op=gardens");
		}
		break;

	case "darkhorsegame":
		$ret = urlencode($args['return']);
		if (!egghunt_hasegg("purple")) addnav("Play Egg Game","runmodule.php?module=egghunt&op=darkhorse&ret=$ret");
		break;

	case "pvpadjust":
		//Eggs on the brain, eggs on the battlefield
		if (!egghunt_hasegg("pink")){
			$args['realcreaturename']=$args['creaturename'];
			$args['realcreatureweapon']=$args['creatureweapon'];
			$args['creaturename']="Giant Chicken";
			$args['creatureweapon']="Giant Pecker";
		}
		break;
	
	case "pvpwin":
		//Ugh, most of this is passed in, but doesn't get changed when the hook returns.  We'll have to do it manually.
		//Put everything back so that the right names appear in the Daily News.
		if (!egghunt_hasegg("pink")){
			global $badguy;
			$badguy['creaturename']=$badguy['realcreaturename'];
			$badguy['creatureweapon']=$badguy['realcreatureweapon'];
			output("`n`2Is that...egg on your face?");
			output("You wipe away the yolk that was clouding your vision and discover that the `^Giant Chicken `2is actually %s`2!",$badguy['creaturename']);
			output("Lying at the corpse's feet is a pink egg, which you pick up.");
			output("`n`#You have found the `%pink `#Egg!");
			egghunt_giveegg("pink");
			$iname = getsetting("innname", LOCATION_INN);
			$killedin = $badguy['location'];
			if ($killedin==$iname){
				addnews("`4%s`3 defeated `4%s`3 by sneaking into their room in the inn!",$session['user']['name'],$badguy['creaturename']);
			}else{
				addnews("`4%s`3 defeated `4%s`3 in fair combat in the fields of %s.", $session['user']['name'],$badguy['creaturename'], $killedin);
			}
			if ($session['user']['sex'] == SEX_MALE) {
				$args['pvpmessageadd'].="He thought you were a chicken!";
			}else{
				$args['pvpmessageadd'].="She thought you were a chicken!";
			}
			$args['handled']=true;
		}
		break;

	case "pvploss":
		//And also here.  See previous hook.
		if (!egghunt_hasegg("pink")){
			global $badguy;
			$badguy['creaturename']=$badguy['realcreaturename'];
			$badguy['creatureweapon']=$badguy['realcreatureweapon'];
			$iname = getsetting("innname", LOCATION_INN);
			$killedin = $badguy['location'];
			$taunt=str_replace("Giant Chicken",$badguy['realcreaturename'],$args['taunt']);
			if ($killedin == $iname) {
				addnews("`%%s`5 has been slain while breaking into the inn room of `^%s`5 in order to attack them.`n%s`0", $session['user']['name'], $badguy['creaturename'], $taunt);
			}else {
				addnews("`%%s`5 has been slain while attacking `^%s`5 in the fields of `&%s`5.`n%s`0", $session['user']['name'], $badguy['creaturename'], $killedin, $taunt);
			}
			if ($session['user']['sex'] == SEX_MALE) {
				$args['pvpmessageadd'].="He thought you were a chicken!";
			}else{
				$args['pvpmessageadd'].="She thought you were a chicken!";
			}
			$args['handled']=true;
		}
		break;
	
	case "ale":
		if (!egghunt_hasegg("white"))
			addnav("Egg Nog (`^100 `0gold)","runmodule.php?module=egghunt&op=ale");
		break;

	case "training-defeat":
		//The player has to lose to their training master at Bluspring's
		if (!egghunt_hasegg("black")){
			output("`^`bYou did fight well enough to earn this consolation prize.`b`0");
			output("`n`nYou are handed a lump of coal. Looking closer your realize it isn't coal at all.");
			output("`n`nYour master has given you the black egg!");
			egghunt_giveegg("black");
		}
		break;

	case "ramiusfavors":
		if (!egghunt_hasegg("gray") && $session['user']['deathpower']>=50){
			addnav("Ramius Favors");
			addnav("U?Unborn Chicken (50 favor)","runmodule.php?module=egghunt&op=ramius");
		}
		break;

	case "dragonkilltext":
		output("`n`nAn egg shaped piece of paper drifts by. The markings on it mean nothing to you, so you leave it alone.");
		$sql = "DELETE FROM " . db_prefix("module_userprefs") . " WHERE modulename='egghunt' AND userid=" . $session['user']['acctid'];
		db_query($sql);
		break;

	}return $args;
}

function egghunt_runevent($type,$link)
{
	output("`^Fortune smiles on you and you find a `2green `^egg!`0");
	egghunt_giveegg("green");
}

function egghunt_run(){
	$op=httpget("op");
	global $session;
	page_header("The Egg Hunt");
	output("`c`bThe Egg Hunt`b`c`n");
	if ($op==""){
		if (get_module_pref("finished")){
			output("You walk over to the the booth only to find a long line of warriors waiting to become contestants.");
			output("After standing in the line for a few minutes you begin to feel some discomfort.");
			output("You consider this feeling for a few seconds and realize that it is your sense of adventure, rather than nature calling you.");
			output("`n`nNot wanting to stay in one place for too long, you return to the village.");
		}
		else if (!get_module_pref("hunting")){
			output("Over by the side of the road a rounded, brightly colored booth is set up. The barker's cries of \"`#Gold for eggs! Gems for eggs! A search, a find, a prize!`0\" are drawing a crowd.");
			output("`n`nThe barker notices you and asks, \"`#You, kid. How'd you like to go on a little treasure hunt? It doesn't cost a thing to start, and the rewards at the end are more than worth the effort of searching.`0\"");
			output("`n`nYou don't like being called \"kid\", especially at your age, but the offer of free gold does sound interesting.");
			output("`n`nYou approach in a non-committal way, and the barker continues, \"`#We've hidden some eggs 'round the realm, and it's up to you to find them.");
			output("Will it be easy? Ah, that's where the challenge lies!");
			output("Some eggs are in plain sight, but others are hidden in obscurity. Sometimes it's a matter of finding the right person, other times you'll have to fight the right battle.");
			output("The more Eggs you find, the more of these FABULOUS PRIZES you get!`0\"");
			output("`n`n\"`#What say you? Are you in?`0\"");
			addnav("Yes","runmodule.php?module=egghunt&op=begin");
		}
		else{
			output("The barker is still yelling \"`#A search, a find, a prize!`0\" to anyone who will listen.");
			output("You tap him on the shoulder.");
			output("`n`n\"`#Interested in winning some FABULOUS PRIZES, kid? You've come to the right booth,`0\" says the barker.");
			addnav("View progress","runmodule.php?module=egghunt&op=viewprog");
			addnav("End hunt","runmodule.php?module=egghunt&op=end");
		}
		villagenav();
	}
	elseif ($op=="begin"){
		output("\"`#Fantastic, kid!");
		output("You do know what an egg looks like, right? No?`0\"");
		$sheetnum=rand(1,65535);
		set_module_pref("sheetnum",$sheetnum);
		output("`n`nThe barker hands you an egg-shaped scoresheet with the number %d on it.",$sheetnum);
		output("\"`#A little like this, but not so flat.");
		output("`nNow here's how to read and mark the scoresheet. First you...`0\"");
		output("`n`nAt this point you lose track of the conversation, thinking about the hero you'll be once you slay the `@dragon`0.");
		output("You nod your head once in a while, mentally acknowledging the cheers of the villagers.");
		output("`n`n\"`#...which puts it all together.");
		output("Or you can come back here any time with your eggs and I'll tally it up for you and tell you how you're doing so far.");
		output("You're a smart kid, though. You've been following me this whole time. Good for you! Most people go with the second option.`0\"");
		output("`n`n\"`#Here's two baskets for your eggs. Happy hunting!`0\"");
		set_module_pref("hunting",true);
		villagenav();
	}
	elseif ($op=="viewprog"){
		output("You bring out your scoresheet so the barker can see it.");
		$sheetnum=get_module_pref("sheetnum");
		output("`n`n\"`#Of course I remember you, number %d`#, I mean %s`#. Let's take a look at your progress.`0\"",$sheetnum,$session['user']['name']);
		output("`n`nSo far you've found:`n");
		if (egghunt_hasegg("red")) output ("The red egg.`n");
		if (egghunt_hasegg("blue")) output ("The blue egg.`n");
		if (egghunt_hasegg("green")) output ("The green egg.`n");
		if (egghunt_hasegg("yellow")) output ("The yellow egg.`n");
		if (egghunt_hasegg("brown")) output ("The brown egg.`n");
		if (egghunt_hasegg("orange")) output ("The orange egg.`n");
		if (egghunt_hasegg("purple")) output ("The purple egg.`n");
		if (egghunt_hasegg("pink")) output ("The pink egg.`n");
		if (egghunt_hasegg("white")) output ("The white egg.`n");
		if (egghunt_hasegg("gray")) output ("The gray egg.`n");
		if (egghunt_hasegg("black")) output ("The black egg.`n");
		addnav("End hunt","runmodule.php?module=egghunt&op=end");
		villagenav();
	}
	elseif ($op=="end"){
		//output("***PLACEHOLDER TEXT***`n`n");
		//output("You hand in your scoresheet, indicating that you are done hunting and would like to be rewarded for all the Eggs you have found.`n");
		output("You give your scoresheet to the barker with an air of finality.");
		output("`n`n\"`#Ah, I see you're done hunting.  Well done, kid, well done.  Give me a moment to tally this up, and then you'll get what's coming to you.`0\"");
		$foundeggs=0;
		$totaleggs=9;
		if (egghunt_hasegg("red")) $foundeggs++;
		if (egghunt_hasegg("blue")) $foundeggs++;
		if (egghunt_hasegg("green")) $foundeggs++;
		if (egghunt_hasegg("yellow")) $foundeggs++;
		if (egghunt_hasegg("brown")) $foundeggs++;
		if (egghunt_hasegg("orange")) $foundeggs++;
		if (egghunt_hasegg("purple")) $foundeggs++;
		if (egghunt_hasegg("pink")) $foundeggs++;
		if (egghunt_hasegg("white")) $foundeggs++;
		if (egghunt_hasegg("gray")) $foundeggs++;
		if (egghunt_hasegg("black")) $foundeggs++;
		if (is_module_active("dag")) $totaleggs++;
		if (is_module_active("darkhorse")) $totaleggs++;
		output("The barker turns away to do some intense figuring.");
		output("Exactly one moment later, he turns back to you. \"`#Well, kid, you found %d out of the %d eggs we hid around the realm.  Here's your prize!`0\"",$foundeggs,$totaleggs);
		output("`n`nWith that he hands you a bag.  Looking inside you find ");
		//output("You found %d Eggs out of a possible %d.",$foundeggs,$totaleggs);
		$prizegold=round(($foundeggs/$totaleggs)*get_module_setting("prizegold"));
		$prizegems=round(($foundeggs/$totaleggs)*get_module_setting("prizegems"));
		output("`nYou win ");
		if ($prizegold>0 && $prizegems>0)
			output("`&%d `^gold `0and `&%d `%gems`0.",$prizegold,$prizegems);
		else if ($prizegold>0)
			output("`&%d `^gold`0.",$prizegold);
		else if ($prizegems>0)
			output("`&%d `%gems`0.",$prizegems);
		else{
			output("a `6rotten egg`0.");
			output("`n`n\"`#Really, kid,`0\" mutters the barker, \"`#you could have at least tried a little.`0\"");
		}
		$session['user']['gold']+=$prizegold;
		$session['user']['gems']+=$prizegems;
		debuglog("gained $prizegold gold and $prizegems gems for finishing the Egg Hunt, having found $foundeggs eggs out of $totaleggs eggs");
		set_module_pref("hunting",false);
		set_module_pref("finished",true);
		output("`n`nJust as you're about to thank the barker, a warrior pushes you out of the way, no doubt attracted by the promise of free gold and gems.");
		output("Turning to the new customer, the barker asks, \"`#Hey kid, how'd you like to go on a little treasure hunt?`0\"");
		villagenav();
	}
	elseif ($op=="dag"){
		//Dag has a fun accent!
		output("Dag gives you a withering look.`n`n");
		output("\"Ye be playin' that game o' fools, are ye?\" he asks. \"Prancin' about the realm lookin' fer eggs while there be deeds that need doin'?\"");
		output("`n`nDag reaches down, produces a `qbrown `0egg from a basket sitting beside him and throws it at you. Your skills as a warrior allow you to deftly catch the egg before it can splatter all over your face.");
		output("`n`n\"Take it and be off with ye,\" says Dag, and returns to his pipe.");
		egghunt_giveegg("brown");
		addnav("I?Return to the Inn","inn.php");
	}
	elseif ($op=="darkhorse"){
		//This game proves that the old man is crooked.
		//It's a game you can't win.
		$action=httpget("action");
		$ret = urlencode(httpget('ret'));
		if ($action==""){
			output("The old man puts his hands behind his back, then brings them back out in front of him.`n`n");
			output("He says, \"Only 1 gold to this poor old man to play my game. There's an Egg in one of my hands and all you have to do is guess which one.\"`n`n");
			if ($session['user']['gold']>0){
				output("Which hand do you think the Egg is in?");
				addnav("Choose");
				addnav("Left hand","runmodule.php?module=egghunt&op=darkhorse&action=play&guesses=1&ret=$ret");
				addnav("Right hand","runmodule.php?module=egghunt&op=darkhorse&action=play&guesses=1&ret=$ret");
				addnav("Other");
			}
			else
				output("Too bad you don't have enough gold to play.");
			addnav("Threaten the old man","runmodule.php?module=egghunt&op=darkhorse&action=threaten&ret=$ret");
		}
		elseif ($action=="play"){
			$guesses=httpget("guesses")+1;
			$session['user']['gold']--;
			debuglog("lost gold in the Dark Horse Tavern playing the Egg Game",false,false,"egghuntgame",-1);
			output("The old man opens his hand and shows it to be empty.`n`n");
			output("\"Too bad, you lose,\" he says.");
			if ($session['user']['gold']>0){
				output("He puts his hands behind his back and brings them out again.`n`n");
				output("\"Do you want to play again?\"");
				output("`n`nWhich hand do you think the Egg is in?");
				addnav("Choose");
				addnav("Left hand","runmodule.php?module=egghunt&op=darkhorse&action=play&guesses=$guesses&ret=$ret");
				addnav("Right hand","runmodule.php?module=egghunt&op=darkhorse&action=play&guesses=$guesses&ret=$ret");
				addnav("Other");
			}
			else
				output("`n`nIt's a shame that you don't have enough gold to play again.");
			if ($guesses>=6) addnav("Threaten the old man","runmodule.php?module=egghunt&op=darkhorse&action=threaten&ret=$ret");
		}
		elseif ($action=="threaten"){
			output("You walk around the table, grab the old man by his shirt and pull him to his feet.");
			output("Bringing your face right up to his you tell him in your most menacing voice that you don't have time for these games, and if he doesn't want a visit with Ramius he'd better cough up that Egg.");
			output("`n`nTrembling, the old man reaches into a basket by his chair. This time when his hand opens it contains a purple Egg.");
			egghunt_giveegg("purple");
		}

		addnav("Other Games",appendlink(urldecode($ret), "op=oldman"));
		addnav("Return to the Main Room", appendlink(urldecode($ret), "op=tavern"));
	}

	elseif ($op=="gardens"){
		output("You carefully make your way through the bed of flowers, gently move the orange flower out of the way and pick up what you find behind it.`n`n");
		output("Just as gently you put the flower back as you found it and step out of the flowerbed. You notice that the orange flower has turned grey.`n`n");
		output("You've found the `Qorange `0Egg!");
		egghunt_giveegg("orange");
		addnav("G?Return to the Gardens","gardens.php");
	}
	elseif ($op=="ale"){
		//Making this part work right turned out to be a lot more complicated
		//than I expected.
		$drinktext = modulehook("drinks-text",array());
		if ($session['user']['gold']>=100){
			$session['user']['gold']-=100;
			debuglog("spent 100 gold on Egg Nog from the bartender");
			$text="Cedrik places a slimy looking yellow drink in front of you. ";
			$text.="It is clear to your mighty intellect that only by showing the proper reaction to this drink can you prove your worthiness and get what's coming to you.";
			$text.="`n`nYou pick up the mug and upturn it over your mouth, intending to quaff the drink in one bold swallow.";
			$text.="`n`nFor a few seconds the drink is surprisingly sweet. After that it becomes unexpectedly painful. You put your hand to your mouth in an attempt to keep any teeth in that you suspect might have been knocked loose by what felt like a stone hitting them.";
			$text.="`n`nYou glare angrily at Cedrik. He seems to be trying not to laugh at you as he looks at you and then your mug. Wondering just what could be so funny you pull the stone out of the mug. Chuckling, you hand the empty mug back to Cedrik.";
			if (count($drinktext['drinksubs']) > 0) {
				$keys = array_keys($drinktext['drinksubs']);
				$vals = array_values($drinktext['drinksubs']);
				$text = preg_replace($keys, $vals, $text);
			}
			output($text);
			output("`n`nYou've found the `&white `0Egg!");

			egghunt_giveegg("white");
			//This buff gives +1 on attack and defense for 5 rounds
			apply_buff("egghunt",
				array(
				"name"=>"Eggy Goodness",
				"rounds"=>5,
				"atkmod"=>"(<attack>?(<attack>+1)/<attack>:0)",
				"defmod"=>"(<defense>?(<defense>+1)/<defense>:0)",
				"roundmsg"=>"The goodness of the egg helps you fight.",
				"wearoff"=>"That was some good nog.",
				"schema"=>"module-egghunt",
				)
			);
			if ($session['user']['hitpoints']>10) $session['user']['hitpoints']-=10;
			else $session['user']['hitpoints']=1;
		}
		else{
			output("You don't have enough money.  How can you buy Egg Nog if you don't have any money!?!");
		}

		if ($drinktext['return']>""){
			tlschema($drinktext['schemas']['return']);
			addnav($drinktext['return'],$drinktext['returnlink']);
			tlschema();
		}else{
			addnav("I?Return to the Inn","inn.php");
			addnav("Go back to talking to Cedrik","inn.php?op=bartender");
		}
		villagenav();
	}
	elseif ($op=="ramius"){
		output("`\$Ramius `0speaks, \"Why someone should want one of these is beyond even myself, but you have earned enough of my favor for such a request to be granted.\"");
		output("`n`n`\$Ramius `0gives you the gray Egg!");
		$session['user']['deathpower']-=50;
		debuglog("used 50 favor to get an Egg from Ramius");
		egghunt_giveegg("gray");
		addnav("S?Land of the Shades","shades.php");
		addnav("G?Return to the Graveyard","graveyard.php");
	}

	page_footer();

}
?>