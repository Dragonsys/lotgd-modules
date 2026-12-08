<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// mail ready
// addnews ready
function lightningrod_getmoduleinfo(){
	$info = array(
		"name"=>"Lightning Rod",
		"author" => "Lightbringer, tweaked by`!Enderandrew`0<br>Converted by Eric Baugh",
		"version" => "2.0.1",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lightningrod/lightningrod.zip",
		"category"=>"Forest Specials",
		"vertxtloc"=>"http://dragonprime.net/users/enderwiggin/",
   	);
	return $info;
}

function lightningrod_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function lightningrod_uninstall(){
	return true;
}

function lightningrod_dohook($hookname,$args){
	return $args;
}

function lightningrod_runevent($type)
{
	global $session;
	switch($session['user']['spirits']) {
	
		case "-6":
			output("`!You were already in a `\$Very Low`! spirits, seeing as you were just resurrected.  The Underworld is not exactly paradise!`n");
			output("`@Ramius`! starts thinking, I really miss %s.  They were rather good company.  Maybe I can call in a favor topside.",$session['user']['name']);
			output("`!Next thing you know, lightning strikes you %s, and knocks you deader than disco!`n",$session['user']['weapon']);
			output("`!On the brightside, your remains are charred so thoroughly that hardly any woodland creatures nibble on them, and they make a rather lasting visual for anyone who comes across them!`n");
			output("You lose 5% of your experience.`n");
			output("I know, dying can put a damper on your day.  Don't worry.  You may continue playing again tomorrow.");
			$session['user']['alive']=false;
			$session['user']['hitpoints']=0;
			$session['user']['experience']=(int)round($session['user']['experience']*0.95);
			addnav("Daily News","news.php");
			addnews("%s has been gone for a while, and those who searched for " . ($session['user']['sex'] ? "her" : "him") . " found only " . ($session['user']['sex'] ? "his" : "him") . " charred remains! .",$session['user']['name']);
			debuglog("was deaded in the forest");
		break;

		case "-2":
			output("`!You were already in a `\$Very Low`! spirits, but it's one of Murphy's Law days, where anything that can go wrong, does!`n");
			output("`!You managed to trip and fall in a pile of Dragon poo, you're having a bad hair day, and it's been raining non-stop!  But, there might be a bright lining to these storm clouds!`n");
			output("`!Just then, your %s acts as a lightning rod, and a bolt strikes down from the heavens and knocks you dead!`n",$session['user']['weapon']);
			output("`!On the brightside, your remains are charred so thoroughly that hardly any woodland creatures nibble on them, and they make a rather lasting visual for anyone who comes across them!`n");
			output("You lose 5% of your experience.`n");
			output("I know, dying can put a damper on your day.  Don't worry.  You may continue playing again tomorrow.");
			$session['user']['alive']=false;
			$session['user']['hitpoints']=0;
			$session['user']['experience']=(int)round($session['user']['experience']*0.95);
			addnav("Daily News","news.php");
			addnews("%s has been gone for a while, and those who searched for " . ($session['user']['sex'] ? "her" : "him") . " found only " . ($session['user']['sex'] ? "his" : "him") . " charred remains! .",$session['user']['name']);
			debuglog("was deaded in the forest");
		break;

		case "-1":
			output("`!You were already in a `\$Low`! spirits, and you were trying to find a reason to cheer up.  It's been awful gloomy all day, but then you spot some light in the sky!`n");
			output("`!Your %s acts as a lightning rod, and sure enough a bolt strikes down from the heavens and knocks you dead!`n",$session['user']['weapon']);
			output("`!On the brightside, your remains are charred so thoroughly that hardly any woodland creatures nibble on them, and they make a rather lasting visual for anyone who comes across them!`n");
			output("You lose 5% of your experience.`n");
			output("I know, dying can put a damper on your day.  Don't worry.  You may continue playing again tomorrow.");
			$session['user']['alive']=false;
			$session['user']['hitpoints']=0;
			$session['user']['experience']=(int)round($session['user']['experience']*0.95);
			addnav("Daily News","news.php");
			addnews("%s has been gone for a while, and those who searched for " . ($session['user']['sex'] ? "her" : "him") . " found only " . ($session['user']['sex'] ? "his" : "him") . " charred remains! .",$session['user']['name']);
			debuglog("was deaded in the forest");
		break;

		case "0":
			output("`!You are beginning to bore of this day-in, day-out routine of swinging your %s around, and trying to kill monsters!`n",$session['user']['weapon']);
			output("`!But your %s also acts as a lightning rod, and sure enough a bolt strikes down from the heavens hitting your weapon!`n",$session['user']['weapon']);
			output("`!Your skilled reflexs allowed you to miraculously drop your weapon, otherwise you'd be melba toast right now!`n");
			output("`!Maybe the forest isn't such a safe place after-all.  You decide to call it a day.`n");
			output("I know, you're supposed to be a hero and save the world.  But first you should change your shorts.  You may continue fighting baddies tomorrow.");
			$session['user']['turns']=0;
			addnews("%s looks like they've spotted a ghost and then promptly soiled " . ($session['user']['sex'] ? "her" : "his") . " pantaloons.",$session['user']['name']);
			debuglog("was scared by lightning in the forest");
		break;

		case "1":
			output("`!Being in `\$High`! spirits, you bravely swing your %s around, daring any monster to challenge you!`n",$session['user']['weapon']);
			output("`!But your %s also acts as a lightning rod, and sure enough a bolt strikes down from the heavens hitting your weapon!`n",$session['user']['weapon']);
			output("`!With your skilled reflexs allowed you try to miraculously drop your weapon, but you still got zotted pretty damn good!`n");
			if ($session['user']['hitpoints'] > $session['user']['maxhitpoints']*0.95) {
				output("`!You survive by the skin of your teeth.  Maybe the forest isn't such a safe place after-all.`n");
				$session['user']['hitpoints']=(int)round($session['user']['maxhitpoints']*0.05,0);
				addnews("%s looks like they've spotted a ghost and then promptly soiled " . ($session['user']['sex'] ? "her" : "his") . " pantaloons.",$session['user']['name']);
				debuglog("was scared by lightning in the forest");
				break;
			} else {
							output("`!You realize the forest isn't exactly the safest place in more ways than one.  The bolt was more than you can handle, and now you're dead.  Doesn't that put a damper on your day?`n");
							$session['user']['alive']=false;
							$session['user']['hitpoints']=0;
							$session['user']['experience']=(int)round($session['user']['experience']*0.95);
							addnav("Daily News","news.php");
							addnews("%s has been gone for a while, and those who searched for " . ($session['user']['sex'] ? "her" : "him") . " found only " . ($session['user']['sex'] ? "his" : "him") . " charred remains! .",$session['user']['name']);
							debuglog("was deaded in the forest");
			}
		break;

		case "2":
			output("`!Being in `\$Very High`! spirits, you bravely swing your %s around, daring any monster to challenge you!  You feel invincible!`n",$session['user']['weapon']);
			output("`!But your %s also acts as a lightning rod, and sure enough a bolt strikes down from the heavens hitting your weapon!`n",$session['user']['weapon']);
			output("`!But your skilled reflexs allowed you try to freak out and scream like a ninny.  Coincidentally, in the process you fling your weapon before the bolt strikes it!`n");
			output("`!Your weapon flies into a tree, which knock down a branch, falling onto a monster who was about to ambush you with ninja-like stealth!`n");
			$min = $session['user']['level']*25;
			$max = $session['user']['level']*75;
			$findgold = (int)e_rand($min, $max);
			$session['user']['gold']+=$findgold;
			$session['user']['turns']=max(0,$session['user']['turns']-1);
			output("`!Even, better, you find that the monster had %s gold on them!  It really is your lucky day!`n",$findgold);
			output("`!However, you still `@lose a turn`! as you have to go and change your shorts, like the brave hero you are!`n");
		break;

	}

}
function lightningrod_run(){
}
