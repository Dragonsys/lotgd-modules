<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// Added a default value to basestat
// Added admin configurable percent chance for good outcome
// Changed admin config increment dropdowns to multiples of 5

require_once("lib/http.php");

function dpr_getmoduleinfo(){
	$info = array(
		"name"=>"Dread Pirate Roberts",
		"version"=>"2.0.1",
		"author"=>"`%Deedee`0 - Built with Module Builder by `3Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"Multi Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dpr/dpr.zip",
		"settings"=>array(
		"Dread Pirate Roberts Settings,title",
		"basestat"=>"Stat to base increase and decrease on,enum,charm,Charm,maxhitpoints,Hitpoints,dragonkills,Dragonkills,attack,Attack,defense,Defense|maxhitpoints",
		"baseperc"=>"Percent to increase/decrease stat,range,0,100,5|50",
		"chance"=>"Percent chance for good outcome,range,0,100,5|50"
		),
	);
	return $info;
}

function dpr_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 asked is_module_active('cities'); the collect-events hook
	// below keeps that for the village event (it never fires with the Cities module present).
	module_addeventhook("travel","return 100;");
	module_addeventhook("village","return 100;");
	module_addhook("collect-events");
	return true;
}

function dpr_uninstall(){
	return true;
}

function dpr_dohook($hookname,$args){
	switch ($hookname) {
	case "collect-events":
		// 1.1.2's village chance was 0 while the Cities module is active (the travel event takes its place there),
		// else 100. Share the draw out again as module_collect_events() does. A blocked event (rawchance 0) stays 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'dpr' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = is_module_active('cities') ? 0 : 100;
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

function dpr_runevent($type,$link="village.php?") {
	global $session;
	$from = ($type == "village") ? "village.php?" : $link;
	$op = httpget('op');
	$session['user']['specialinc'] = "module:dpr";
	if ($op==""){
		output("`2`7As much as you hope it is your imagination, run wild from too much ale at the Inn last night... What you see barrelling towards you through the center of village square is most certainly, and chillingly without a doubt, the one... the only `4Dread Pirate Roberts `7himself.`n`n");
		output("`7In a dizzying panic, your mind screams \"Whatever shall I do?\"`0");
		addnav("Nod your head in passing",$from."op=yes");
		addnav("Run in the other direction",$from."op=no");
	} elseif ($op=="no") {
		output("`2`7With your heart racing and face cast severely downward, you scurry off in another direction as fast as you can...`0");
		$session['user']['specialinc'] = "";
	} else {
		output("`2`7You nod towards `4Dread Pirate Roberts `7and await his reaction while your stomach does cartwheels...`n`n`0");
		// 1.1.2 stored the Dragonkills choice as "dragonKills", which is not an account field. The option is now
		// "dragonkills"; a game that saved the old spelling is read as the new one.
		$basestat = strtolower((string)get_module_setting("basestat"));
		if (!in_array($basestat, array("charm","maxhitpoints","dragonkills","attack","defense"), true)) {
			$basestat = "maxhitpoints";
		}
		$baseperc = (float)get_module_setting("baseperc") * .01;
		if (e_rand(0,100) <= (int)get_module_setting("chance")) {
			$amt = e_rand(1,3);
			$session['user']['gems'] += $amt;
			output("`^`7By the grace of all things holy, `4Dread Pirate Roberts `7does not appear to recognize you from days of yore! As he passes by, he throws `6$amt gems `7to the ground at your feet while passing by muttering curses beneath his breath.`n`nWith your face turned away from him lest he recognize you still, you express your thanks as you quickly work to pick up the gems and spirit yourself safely back into the shadows.`0");
			$session['user']['specialinc'] = "";
		} else {
			$amt = (int)round((float)$session['user'][$basestat] * $baseperc);
			if ($amt > (int)$session['user']['gold']) { $amt = (int)$session['user']['gold']; }
			if ($amt < 0) { $amt = 0; }
			$session['user']['gold'] = (int)$session['user']['gold'] - $amt;
			output("`4`7Drats! The `4Dread Pirate Roberts `7has recognized you! He demands the `6$amt gold `7you owe him for deserting your agreed upon covenents with his minions in your darkest days. You quickly hand it over and turn away. Heading off into the other direction, as the distance between you grows, you realize how lucky you are to be alive!`n`n");
			$session['user']['specialinc'] = "";
		}
	}
}

function dpr_run(){
}
