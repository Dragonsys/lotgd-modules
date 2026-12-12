<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/* Quicksand */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 17th July 2005 */

/* ver 1.1 1st Sept 2005 minor cleanups */

require_once("lib/villagenav.php");
require_once("lib/http.php");

function quicksand_getmoduleinfo(){
    $info = array(
        "name"=>"Quicksand",
        "version"=>"2.0.1",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Forest Specials",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/quicksand/quicksand.zip",
        "settings"=>array(
            "Quicksand - Settings,title",
			"dkprot"=>"Protect users under this many DKs,int|0",
			"ffprot"=>"Protect users with more than this many remaining fights,int|10",
			"dayprot"=>"Protect users that fell into the quicksand in the last few days (set zero not to space the days out),range,0,10,1|5"
        ),
		"prefs"=>array(
            "Quicksand - User Preferences,title",
			"lastsink"=>"Days since player last fell in,int|0",
			"tcount"=>"Turns they have panicked for,int|0"
        )
    );
    return $info;
}

function quicksand_sinktest(){
	global $session;
	$dks = (int)$session['user']['dragonkills'];
	$ffs = (int)$session['user']['turns'];
	$dkprot = (int)get_module_setting("dkprot","quicksand");
	$lastnseeze = (int)get_module_pref("lastsink","quicksand");
	$dayprot = (int)get_module_setting("dayprot","quicksand");
	$ffprot = (int)get_module_setting("ffprot","quicksand");
	if ($dks < $dkprot || $lastnseeze <= $dayprot || $ffs > $ffprot) {
		$chance = 0;
	} else {
		$chance = 100;
	}
	return($chance);
}


function quicksand_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called quicksand_sinktest(); the collect-events hook
	// below now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("forest", "return 100;");
	module_addhook("newday");
	module_addhook("collect-events");
    return true;
}

function quicksand_uninstall(){
    return true;
}

function quicksand_dohook($hookname,$args){
    global $session;
    switch($hookname){
		case "newday":
			$lastsink = (int)get_module_pref("lastsink","quicksand");
			$lastsink++;
			set_module_pref("lastsink",$lastsink,"quicksand");
			set_module_pref("tcount",0,"quicksand");
		break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'quicksand' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = max(0, min(100, quicksand_sinktest()));
					$changed = true;
				}
			}
			if ($changed) {
				$sum = 0;
				foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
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


function quicksand_runevent($type) {
    global $session;
	$from = "forest.php?";
	$tcount = (int)get_module_pref("tcount","quicksand");
	$op = (string)httpget('op');
	if ($session['user']['turns'] >= 1) $session['user']['turns']--;
    if ($op == "") {
    	$session['user']['specialinc'] = "module:quicksand";
		set_module_pref("lastsink",0,"quicksand");
		output("`7As you're exploring the forest, you feel the ground become soft beneath your feet, and before you can blink, you realize you've stumbled into some quicksand!`n`n");
	}
	if ($op == "" || $op == "yell" || $op == "wade") {
    	$session['user']['specialinc'] = "module:quicksand";
		if ((e_rand(1,5) == 1 && $session['user']['turns'] <= (int)get_module_setting("ffprot","quicksand")) || (int)get_module_pref("tcount","quicksand") > 1 || $op == "yell" || $op == "wade") {
			if ($op == "" || $op == "yell") output("In a blind frenzy you flail your arms ineffectually, screaming and thrashing about in the filthy mud.");
			output("Memories of your dragon-hunting days tumble through your panicked mind.`n`n");
			if ($op == "wade" && $tcount == 0) {
				output("With determination in your mind, you set out to try to save yourself.");
				output("It takes you only a moment to realize that you have sealed your fate, as you feel the mud rise around you.");
				output("Memories of your dragon-hunting days tumble through your panicked mind.`n`n");
				set_module_pref("tcount",2,"quicksand");
			}
			if ((int)get_module_pref("tcount","quicksand") < 3){
				$tcount++;
				set_module_pref("tcount",$tcount,"quicksand");
				addnav("Quicksand!");
			}
			if ((int)get_module_pref("tcount","quicksand") == 1) {
				output("As the mud rises, you desperately crane your neck to keep your mouth and nose high enough to breathe.`n`n");
				output("Will anyone hear your cries?");
				addnav("Quicksand!");
				addnav("HELP!",$from."op=".$op);
			}
			if ((int)get_module_pref("tcount","quicksand") == 2) {
				output("Your movements sink you further and further towards your doom.");
				output("It's a pity you never wrote your will.");
				addnav("Quicksand!");
				addnav("SAVE ME!",$from."op=".$op);
			}
			if ((int)get_module_pref("tcount","quicksand") == 3) {
				output("You desperately wonder why the forest is so quiet apart from your screams.`n`n");
				output("Just as the level nears your nose and all hope fades, a passing traveller finds you and throws you a length of rope.`n`n");
				output("You manage to drag yourself free, but your energy is almost completely depleted, and you fall the the ground in a stupor.");
				$session['user']['hitpoints'] = 1;
				$session['user']['specialinc'] = "";
			}
		} else {
			output("Your heart races as you desperately try to figure out what to do.");
			output("Should you scream for help, try to get out, or stay still and hope another adventurer saves you?");
			addnav("Quicksand!");
			addnav("Y?Try Yelling for Help",$from."op=yell");
			addnav("W?Try To Wade Out",$from."op=wade");
			addnav("S?Stay Perfectly Still",$from."op=still");
		}
	} elseif ($op=="still"){
		output("Miraculously, you are able to avoid panic, and you make a determined effort to remain perfectly still.`n`n");
		require_once("lib/mountname.php");
		list($mountname, $lcmountname) = getmountname();
		// Resurrection's getmountname() gives "" (1.1.2: "your ") when there is no mount.
		if ((int)$session['user']['hashorse'] > 0 && $lcmountname != "" && $lcmountname != "your ") {
			output("In a feat of amazing bravery, %s sees your predicament and runs off to find help.",$lcmountname);
			output("Just as the level nears your nose and all hope fades, %s returns with a passing traveller who throws you a length of rope.",$lcmountname);
			if (e_rand(1,20) == 1) {
				output("As you use all your remaining energy to drag yourself free, %s loses its footing and ends up in the mire.`n`n",$lcmountname);
				output("To your horror, it is unable to grasp the ropes you throw towards it, and with a sickening feeling you watch it sink to its death.`n`n");
				global $playermount;
				$debugmount = (string)($playermount['mountname'] ?? '');
				debuglog("lost their mount, a $debugmount, in quicksand.");
				$session['user']['hashorse'] = 0;
				if(isset($session['bufflist']['mount'])) strip_buff("mount");
				// The page's stat bar reads the mount loaded at the start of the request; load the new one (none).
				require_once("lib/mounts.php");
				$playermount = getmount($session['user']['hashorse']);
			} else {
				output("You manage to drag yourself free, but your energy is almost completely depleted, and you fall the the ground in a stupor.");
			}
			$session['user']['hitpoints'] = 1;
			$session['user']['specialinc'] = "";
		} else {
			output("Just as the level nears your nose and all hope fades, a passing traveller finds you and throws you a length of rope.`n`n");
			output("You manage to drag yourself free, but your energy is almost completely depleted, and you fall the the ground in a stupor.");
			$session['user']['hitpoints'] = 1;
			$session['user']['specialinc'] = "";
		}
    }
}
