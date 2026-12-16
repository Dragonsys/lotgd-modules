<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/* The Sneeze */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 17th July 2005 */

/* ver 1.1 1st Sept 2005 minor cleanups */

require_once("lib/villagenav.php");
require_once("lib/http.php");

function sneeze_getmoduleinfo(){
    $info = array(
        "name"=>"Sneeze",
        "version"=>"2.0.1",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Inn Specials",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/sneeze/sneeze.zip",
        "settings"=>array(
            "Sneeze - Settings,title",
			"dkprot"=>"Protect users under this many DKs,int|0",
			"ffprot"=>"Protect users with more than this many remaining fights,int|10",
			"dayprot"=>"Protect users that were sneezed on in the last few days (set zero not to space the days out),range,0,10,1|5"
        ),
		"prefs"=>array(
            "Sneeze - User Preferences,title",
			"lastsneeze"=>"Days since player last got sneezed on,int|0"
        )
    );
    return $info;
}

/** The event's chance for this player: 100, or 0 while a protection applies (too few DKs, too many fights left, or sneezed on lately). */
function sneeze_chktest(){
	global $session;
	$dks = (int)$session['user']['dragonkills'];
	$ffs = (int)$session['user']['turns'];
	$dkprot = (int)get_module_setting("dkprot","sneeze");
	$lastnseeze = (int)get_module_pref("lastsneeze","sneeze");
	$dayprot = (int)get_module_setting("dayprot","sneeze");
	$ffprot = (int)get_module_setting("ffprot","sneeze");
	if ($dks < $dkprot || $lastnseeze <= $dayprot || $ffs > $ffprot) {
		$chance = 0;
	} else {
		$chance = 100;
	}
	return($chance);
}

function sneeze_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called sneeze_chktest(); the collect-events hook below
	// gives the event that same chance on every draw.
	module_addeventhook("inn", "return 100;");
	module_addhook("collect-events");
	module_addhook("newday");
    return true;
}

function sneeze_uninstall(){
    return true;
}

function sneeze_dohook($hookname,$args){
    global $session;
    switch($hookname){
		case "newday":
			$lastsneeze = (int)get_module_pref("lastsneeze","sneeze");
			$lastsneeze++;
			set_module_pref("lastsneeze",$lastsneeze,"sneeze");
			if ($lastsneeze == 0) {
				output("`n`7Looks like that guy in the bar was sick - you've come down with a cold and you feel weary!`n");
				apply_buff('sneeze',array("name"=>"Common Cold","rounds"=>200,"defmod"=>0.85,"schema"=>"module-sneeze"));
			}
		break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'sneeze' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = min(100, max(0, sneeze_chktest()));
					$changed = true;
				}
			}
			if ($changed) {
				$sum = 0;
				foreach ($args as $event) $sum += is_array($event) ? ($event['rawchance'] ?? 0) : 0;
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


function sneeze_runevent($type) {
    global $session;
	// The player is marked as sneezed on; the cold comes with the next new day.
	set_module_pref("lastsneeze",-1,"sneeze");
	output("`7As you're making your way through the crowded bar, a patron sniffles, then sneezes all over you!`n`n");
	output("`7You feel absolutely disgusted, and you're sure that man cannot be healthy!`n`n");
	$session['user']['specialinc'] = "";
}
