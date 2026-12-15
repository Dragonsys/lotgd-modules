<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

/* Offering Special  */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 20th Nov 2004 */

// default settings add average 6 charm points per 10 gems spent

require_once("lib/villagenav.php");
require_once("lib/http.php");

function offering_getmoduleinfo(){
	$info = array(
		"name"=>"Offering Special",
		"version"=>"2.0.1",
		"author"=>"Shannon Brown<br>Converted by Eric Baugh",
		"category"=>"Village Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/offering/offering.zip",
		"prefs"=>array(
			"Offering Special User Preferences,title",
			"seen"=>"Times the offering special was seen today,int|0",
		)
	);
	return $info;
}

function offering_install(){
	module_addhook("newday");
	// Resurrection accepts only a plain event chance. 1.1.2 gave the event 10 until it had been seen more than 5 times
	// today, then 0; the collect-events hook below does that on every draw.
	module_addhook("collect-events");
	module_addeventhook("village","return 10;");
	return true;
}

function offering_uninstall(){
	return true;
}

function offering_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		set_module_pref("seen",0,"offering");
		break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it (0 once seen more than 5 times today, else
		// 10), then share the draw out again as module_collect_events() does. A blocked event (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'offering' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = ((int)get_module_pref("seen","offering") > 5 ? 0 : 10);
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

function offering_runevent($type) {
	global $session;
	$session['user']['specialinc'] = "module:offering";
	$seen=(int)get_module_pref("seen","offering");
	$amt=(int)round(max(1,$session['user']['dragonkills']*10)*$session['user']['level']*(max(1,5000-$session['user']['maxhitpoints']))/20000);

	$op = httpget('op');
	if ($op == "") {
		output("`7While you are listening to others chatting, a bizarrely-dressed woman approaches with an outstretched hand. `n`n");
		output("\"`&For the offering!!! `^%s `&gold!`7\"",$amt);
		$seen++;
		set_module_pref("seen",$seen,"offering");
		addnav(array("Give her %s gold",$amt),"village.php?op=shop");
		addnav("Walk away","village.php?op=nope");
	}elseif($op=="nope"){
		output("`7You decide not to give any gold to this strange woman.`n");
		$session['user']['specialinc'] = "";
	}elseif($session['user']['gold']<$amt){
		output("`7The woman stares at your hand.`n`n");
		output("\"`&No no no no no!!! He would not be pleased!!!`7\"`n`n");
		output("`7Without another word, she walks away.`n");
		$session['user']['specialinc'] = "";
	}else{
		output("`7You hand her `^%s`7 gold, and she lifts her head up, looks intently at something above her that only she can see, and whispers, `&\"%s!`&\" `7with apparent urgency.`n`n",$amt, getsetting("deathoverlord", '`$Ramius'));
		output("`7Without another word she scurries off, a determined look on her face, and a purpose in her stride.`n`n");
		if ($session['user']['dragonkills']>30) {
			$session['user']['deathpower']=(int)$session['user']['deathpower']+10;
		}else{
			$session['user']['deathpower']=(int)$session['user']['deathpower']+15;
		}
		$session['user']['gold']-=$amt;
	}
}
