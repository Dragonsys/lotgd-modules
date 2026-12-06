<?php

/* Original mushroom strength event by RPGSL - http://www.rpdragon.com
Rewrite by Shannon Brown - http://gemdust.com
saucywench -at- gmail *dot* com

v2.0 15th February 2007
 - added more detailed description of events, cleaned up grammar and readability
 - some flow changes in case statements to remove duplication of code
 - some lines removed as unnecessary, some added for zero-checks
 - added minimum setting for DK
 - name change - the module name was a spoiler for players!
 - category change to Forest Specials
 - added Gardens hook. The Gardens need more specials!
 - interface with simple food module (optional)
 */

if (is_module_active("food")) require_once("food.php");

function mushrooms_getmoduleinfo() {
	$info = array(
		"name"=>"Mushroom Forest Event",
		"version"=>"2.0",
		"author"=>"Shannon Brown, `3based on mushstrength by RPGSL",
		"category"=>"Forest Specials",
		"download"=>"http://gemdust.com/module_download",
		"settings"=>array(
			"Mushroom Forest Event Settings,title",
			"minDK"=>"Minimum DK for players to encounter bad result,range,0,30,1|2"
		)
	);
	return $info;
}

function mushrooms_install() {
	module_addeventhook("forest", "return 100;");
	module_addeventhook("gardens", "return 100;");
	return true;
}

function mushrooms_uninstall() {
	return true;
}

function mushrooms_dohook($hookname,$args) {
	return $args;
}

function mushrooms_runevent($type,$link){
	global $session;
	$from = $link;
	$session['user']['specialinc']="module:mushrooms";

	$op = httpget('op');
	if ($op=="") 	{
		output("`n`#`VHaving wandered as long as you have, you take a moment to sit and rest, unable to think of anything else except how tired you are.");
		output("Your head feels heavy, and your eyelids even heavier, but just as you're about to rest them, you spot a mushroom patch beneath a copse of trees.`n");
		output("`nYou've heard of mystical mushrooms out there, but have also heard of poisonous ones.");
		output("Trying to remember which ones looked like which, your weary mind fails to provide the answer.");
		output("These mushrooms could help you, or could make things worse. Do you wish to take a bite?");
		addnav("Take a bite", $from . "op=bite");
		addnav("Leave them alone", $from . "op=nobite");
	}

	elseif ($op=="bite") 	{
		// game already has a check to stop turns being negative, so no need for the if statement before this line
		// I'm also moving it outside the case statement as we always want them to use a turn.
		$session['user']['turns']--;
		// this line should always appear too
		output("`n`#`VNot knowing whether you'd find your way out of the forest if you fell ill, you decide to take the chance anyway.");
		// let's make the odds on the nasty result a bit longer
		$mrand = e_rand(1,4);
		$minDK = get_module_setting("minDK");
		if ($minDK > $session['user']['dragonkills'] && $mrand == 1) $mrand = e_rand(2,4);
		debug("minDK is ".$minDK);
		switch ($mrand) {
		case 1:
			output("`n`nCrawling over to the mushroom patch, you pluck one of the mushrooms from the earth and gaze at it for a moment, reflecting on how ugly these mushrooms are... but then, when have mushrooms ever been pretty? Shrugging, you close your eyes, and take a generous bite. `n`n");
			// this is a nasty consequence so let's make it a little bit more descriptive
			output("Almost immediately, you feel a burning on your tongue and a tightness in your chest, and you clutch at your throat as the poison courses through your body. You cry out in agony as your muscles flex involuntarily, burning and losing tone even as you lie there on the forest floor. Within an hour, your eyes roll back into your head, and you pass out where you lie.`n`n");
			output("When you awaken, the sky is dark and the surroundings quiet. You feel exhaustion pressing into your brain and you struggle to your feet.`n`n");
			$session['user']['turns']=0;
			output("You feel shaky and weak, and you even struggle to lift your %s. What have you done?!`n`n`0",$session['user']['weapon']);
			// need to stop players from being base attack of zero
			if ($session['user']['attack'] > $session['user']['level']) {
				$session['user']['attack']--;
				// moving this line into here because we don't want this output if there is no effect on them
				// as per convention, I'm going to explain what actually happened to the player's stats
				output("`4You have sustained temporary damage to your muscles. You lose an attack point and you are too tired to do any more fighting today.`0");
			} else {
				// something should still happen if we can't take an attack point off them
				// use ceil so we don't kill them by mistake
				$session['user']['hitpoints'] = ceil($session['user']['hitpoints']*0.2);
				output("`4You have narrowly avoided death, and your battered body craves sleep to try and heal. You are too tired to do any more fighting today.`0");
			}
			if (is_module_active("food")) {
				$feather=get_module_pref("feather","kitchen");
				$weak = get_module_pref("weak","food");
				$weak+=0.3;
				set_module_pref("weak",$weak,"food");
				debug("weak is ".$weak);
				food_dobuff($weak);
				debug("weak is ".$weak);
			}
			break;
		case 2:
		case 3:
		case 4:
			output("`n`nCrawling over to the mushroom patch, you pluck one of the mushrooms from the earth and raise it to your mouth for a nice, big, healthy bite!");
			output("Almost as soon as you do, a tingling force begins twirling about inside you, and for a moment, you feel dizzy. When it fades a second later, you jump up to your feet, feeling as good as new!`n`nYour hitpoints are fully restored!`n`n`0");
			$session['user']['hitpoints']=$session['user']['maxhitpoints'];
			if ($mrand == 2) {
				output("`#`LYou feel stronger!`0");
				$session['user']['attack']++;
			}
			if (is_module_active("food")) {
				$weak = get_module_pref("weak","food");
				$weak-=0.3;
				set_module_pref("weak",$weak,"food");
				debug("weak is ".$weak);
				food_dobuff($weak);
				debug("weak is ".$weak);
			}
			break;
		}
	}
	else {
		$session['user']['specialinc']="";
		output("`n`#`VDeciding it might not be a wise idea, you leave the mushrooms alone, and return to your meanderings.`0");
	}
}

function mushrooms_run() {
}

?>