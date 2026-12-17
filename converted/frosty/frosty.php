<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
function frosty_getmoduleinfo(){
	$info = array(
		"name"=>"Frosty the Snowman",
		"version"=>"2.0.1",
		"author"=>"Talisman<br>Converted by Eric Baugh",
		"category"=>"Village Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/frosty/frosty.zip",
		"settings"=>array(
			"Frosty the Snowman Settings,title",
			"rawchance"=>"Raw chance of encountering Frosty,range,5,100,1|50",
			"frostyloc"=>"Where does the Frosty appear (village name),string,50|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"=>array(
			"Frosty the Snowman User Prefs,title",
			"seentoday"=>"Has the player rebuilt Frosty today,bool|0",
		)
	);
	return $info;
}

/** The chance of the event: the setting in the village it is set for, else 0. */
function frosty_test() {
	global $session;
	$city = get_module_setting("frostyloc", "frosty");
	if ($city != ($session['user']['location'] ?? '')) return 0;
	return max(0, min(100, (int)get_module_setting("rawchance", "frosty")));
}

function frosty_install(){
	// The chance is a plain number; the collect-events hook gives it the 1.1.2 value (see frosty_test()).
	module_addeventhook("village", "return 50;");
	module_addhook("newday");
	module_addhook("collect-events");
	return true;
}

function frosty_uninstall(){
	return true;
}

function frosty_dohook($hookname,$args){
	switch($hookname){
	case "newday":
		set_module_pref("seentoday",0,"frosty");
		break;
	case "collect-events":
		// 1.1.2 asked frosty_test() for the chance on every draw. Resurrection takes only a plain number, so the
		// event keeps its number and is given the setting's chance here (0 outside the village it is set for). An
		// event the game blocked (chance 0) stays blocked.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'frosty' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = frosty_test();
				$changed = true;
			}
		}
		if ($changed) {
			$sum = 0;
			foreach ($args as $event) $sum += (is_array($event) ? ($event['rawchance'] ?? 0) : 0);
			foreach ($args as $index=>$event) {
				if (!is_array($event)) continue;
				$raw = $event['rawchance'] ?? 0;
				if ($sum == 0) {
					$args[$index]['normchance'] = 0;
				} else {
					$args[$index]['normchance'] = round($raw/$sum*100,3);
					if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
				}
			}
		}
		break;
	}
	return $args;
}

function frosty_runevent($type, $link = "village.php?"){

	require_once("lib/http.php");
	global $session;
	$session['user']['specialinc'] = "module:frosty";
	$from="village.php?";
	$op=(string)httpget('op');
	// The rebuilding is offered once a day, and costs a turn: the same checks, made again on the choice itself.
	if ($op == "help" && (int)get_module_pref("seentoday", "frosty") == 1) $op = "";
	if ($op == "help" && (int)$session['user']['turns'] < 1) $op = "talk";
	if ($op != "talk" && $op != "help" && $op != "leave" && $op != "ignore") $op = "";


	if ($op ==""){
		if ((int)get_module_pref("seentoday", "frosty")==1) {
			output("`7You notice a young girl dancing around...with a `&Snowman`7!");
			output("`7You recognize them as the ones you helped earlier, and shake your head as the `&Snowman`7 winks at you once again.`n`n");
			$session['user']['specialinc'] = "";
		} else{
			addnav("What will you do?");
			addnav("Talk to the kid",$from."op=talk");
			addnav("Ignore the kid",$from."op=ignore");
			output("`n`7While walking through the square, you take note of a young girl standing beside a pile of `&snow`7.");
			output("Looking closer, you see several objects in the snow...a `Qcarrot`7, a couple chunks of `)coal`7 and a tophat.");
			output("The child seems to be sobbing quietly.`n`n");
			output("`@Do you carry on your way, or enquire as to the cause of her upset?`n`n");
		}
	} elseif ($op == "talk") {
		output("`n`n`7You ask the girl why she is so sad.");
		output("She replies, \"`3My snowman melted.  He was my best friend, and now he's melted and gone and I don't know if I can put him back together again...and he's all melted.`7\"`n`n");
		output("`7She looks up at you, tears welling in her eyes.  \"`3Please...could you help me put him back together?  He's my best friend.`7\"");

		if ((int)$session['user']['turns'] > 0) {
			output("`n`n`@Will you use a turn to help her?");
			addnav("Rebuild the Snowman",$from."op=help");
			addnav("Don't help",$from."op=leave");
		} else {
			output("`n`nYou feel very sorry for the poor girl, but you are just too tired to help.`n");
			output("You spy an aquaintance of yours across the way, however, and point him out to the girl.");
			output("`n`nYou then stand and watch while your friend and the girl rebuild the snowman.");
			$session['user']['specialinc'] = "";
		}

	} elseif ($op == "help") {
		output("`n`n`7You put aside your weapons and start rolling a new snowball.");
		output("The girl pitches in, and soon three snowballs are stacked up.");
		output("You find the `Qcarrot`7 for the nose, two lumps of `)coal`7 for eyes and some buttons which form the mouth.");
		output("Two sticks laying nearby quickly serve to become arms, and you donate your own scarf to decorate the snowman.`n`n");
		output("The child finally places the tophat on it's head.");
		output("\"`3Oh thank you so much! Now I can play with Frosty again!`7\"`n`n");
		set_module_pref("seentoday",1,"frosty");
		$session['user']['specialinc'] = "";
		if ((int)$session['user']['turns'] > 0) $session['user']['turns'] = (int)$session['user']['turns'] - 1;

		switch (e_rand(1, 3)) {
		case 1:
			output("`@The child's joy warms your heart and rejuvenates your soul.");
			output("`^You gain two forest fights!");
			$session['user']['turns'] = (int)$session['user']['turns'] + 2;
			break;
		case 2:
			output("`@The child holds out a solitary gem.`n");
			output("`7\"`3I was going to use this for an eye, but only had the one.  You can have it!`7\"`n`n");
			output("`^You gain a `%gem`^!");
			debuglog("got a gem helping frosty");
			$session['user']['gems'] = (int)$session['user']['gems'] + 1;
			break;
		case 3:
			$fgold=(20*(int)$session['user']['level']);
			output("`@As you turn to depart, you notice the gleam of gold poking out from some snow.`n`n");
			output("`^You find %s gold.", $fgold);
			debuglog("found $fgold gold helping frosty");
			$session['user']['gold'] = (int)$session['user']['gold'] + $fgold;
			break;
		}
		output("`n`n`7As you walk away, you glance over your shoulder.");
		output("You could almost swear the snowman winked at you...but no, that's not possible.");
		output("Is it?");
	} elseif ($op == "leave") {
		output("`n`n`6\"I'm sorry, kid, I'm too busy to play with you\"`7, you say, then turn to walk away as the girl sobs loudly.");
		switch (e_rand(1, 4)) {
		case 1:
			$cur = (int)$session['user']['hitpoints'];
			$lhitpoints=(int)round($cur*.3);
			$session['user']['hitpoints']=($cur-$lhitpoints);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints'] = 1;
			output("`n`nYou avert your gaze so as to not look at the poor girl and her pile of snow.");
			output("Too bad you also don't see that runaway bobsled careening towards you.`n`n");
			$loss = $cur - (int)$session['user']['hitpoints'];
			output("`^The bobsled hits you!`n");
			output("You `\$lose %s hitpoints.", $loss);
			break;
		case 2:
			output("`n`@Your attempts to ignore the cries fail, and your spirit flags.`n`n");
			if ((int)$session['user']['turns'] > 0){
				output("`^You `\$lose`^ a forest fight.");
				$session['user']['turns'] = (int)$session['user']['turns'] - 1;
			}else{
				output("`^You `\$lose`^ some charm.");
				$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
			}
			break;
		case 3:
			output("`n`n`@You walk away, oblivious to many things.");
			output("If she wasn't so busy crying, the girl could have told you about the hole in your gold purse.");
			output("`n`^You've lost some of your gold!`n");
			$loss = (int)round((int)$session['user']['gold'] * .4);
			$session['user']['gold'] = max(0, (int)$session['user']['gold'] - $loss);
			output("Counting your gold later, you discover that you lost %s gold.", $loss);
			debuglog("lost $loss gold ignoring frosty");
			break;
		case 4:
			output("`n`nThe girl's crying fades quickly as you stride away.");
			break;
		}
		$session['user']['specialinc'] = "";
	} elseif ($op == "ignore") {
		output("`n`n`7You choose not to find out why the child is so sad, and continue on your way.`n`n");
		output("`@What a Scrooge you are!`n`n");
		switch (e_rand(1, 4)) {
		case 1:
			$cur = (int)$session['user']['hitpoints'];
			$lhitpoints=(int)round($cur*.1);
			$session['user']['hitpoints']=($cur-$lhitpoints);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints'] = 1;
			output("`7You're so busy minding your own business that you didn't notice the black ice on the sidewalk.");
			output("You slip, falling flat on your back!");
			$loss = $cur - (int)$session['user']['hitpoints'];
			output("You `\$lose %s hitpoints.", $loss);
			break;
		default:
			break;
		}
		$session['user']['specialinc'] = "";
	}
}

function frosty_run(){
}
