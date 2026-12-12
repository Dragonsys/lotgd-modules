<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
function grassyfield_getmoduleinfo(){
	$info = array(
		"name"=>"Grassy Field",
		"version"=>"2.0.1",
		"author"=>"Sean McKillion, modified by Eric Stevens & JT Traub<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/grassyfield/grassyfield.zip",
	);
	return $info;
}

/** The player's mount's buff as the mounts table stores it, or an empty array. */
function grassyfield_mountbuff() {
	global $playermount;
	if (!is_array($playermount) || !isset($playermount['mountbuff'])) return array();
	$buff = $playermount['mountbuff'];
	if (!is_array($buff)) $buff = \Resurrection\Security\ScalarState::read($buff);
	return is_array($buff) ? $buff : array();
}

function grassyfield_getrounds() {
	global $playermount, $session;
	$buff = grassyfield_mountbuff();
	$maxrounds = (int)($buff['rounds'] ?? 0);
	$cur = isset($session['bufflist']['mount'])?(int)($session['bufflist']['mount']['rounds'] ?? 0):0;
	return array($maxrounds, $cur);
}

function grassyfield_percent() {
	global $session;
	$ret = 40;
	if ($session['user']['hashorse']) {
		list($max, $cur) = grassyfield_getrounds();
		if ($cur > $max*.5) $ret = 100;
	}
	return $ret;
}

function grassyfield_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called grassyfield_percent(); the collect-events hook
	// below now gives the event that same chance (40, or 100 as there) on every draw.
	module_addeventhook("forest", "return 40;");
	module_addhook("collect-events");
	return true;
}

function grassyfield_uninstall(){
	return true;
}

function grassyfield_dohook($hookname,$args){
	switch ($hookname) {
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'grassyfield' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, grassyfield_percent()));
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

function grassyfield_runevent($type)
{
	require_once("lib/buffs.php");
	require_once("lib/commentary.php");
	addcommentary();

	global $session, $playermount;
	// We assume this event only shows up in the forest currently.
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:grassyfield";

	$op = httpget('op');
	if ($op=="return") {
		$session['user']['specialmisc']="";
		$session['user']['specialinc']="";
		redirect($from);
	}

	checkday();
	output("`n`c`#You Stumble Upon a Grassy Field`c`n`n");
	addnav("Return to the forest", $from . "op=return");

	require_once("lib/mountname.php");
	list($name, $lcname) = getmountname();

	if ($session['user']['specialmisc']!="Nothing to see here, move along.") {
		if ($session['user']['hashorse']>0){
			list($max, $cur) = grassyfield_getrounds();
			if ($cur > $max * .5) {
				// XXX: this message really should be a module objpref
				if ($playermount['partrecharge'] ?? '') {
					tlschema("mounts");
					output($playermount['partrecharge']);
					tlschema();
				} else {
					output("`&You allow %s`& to frolic and gambol in the field.", $lcname);
				}
			} else {
				// XXX: this message really should be a module objpref
				if ($playermount['recharge'] ?? '') {
					tlschema("mounts");
					output($playermount['recharge']);
					tlschema();
				} else {
					output("`&You allow %s`& to hunt and rest in the field.", $lcname);
				}
			}

			$buff = grassyfield_mountbuff();
			// A mount without a buff has nothing to recharge (the game refuses an empty buff).
			if ($buff !== array()) {
				if (!isset($buff['schema']) || $buff['schema'] == "") $buff['schema']="mounts";
				apply_buff('mount',$buff);
			}

			if ($session['user']['hitpoints'] <
					$session['user']['maxhitpoints']){
				output("`n`^Your nap leaves you completely healed!");
				$session['user']['hitpoints'] =
					$session['user']['maxhitpoints'];
			}
			$args=array(
				'soberval'=>0.8,
				'sobermsg'=>"`n`&Naps are quite a sobering experience!`n",
				'schema'=>"module-grassyfield",
			);
			modulehook("soberup", $args);
			// turns is unsigned: never below 0 (1.1.2 could store -1).
			$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
			output("`n`n`^You lose a forest fight for today.");
		} else {
			output("`&Deciding to take a moment and a load off your poor weary feet you take a quick break from your ventures to take in the beautiful surroundings.");
			output("`n`n`^Your break leaves you completely healed!");
			if ($session['user']['hitpoints']<
					$session['user']['maxhitpoints'])
				$session['user']['hitpoints'] =
					$session['user']['maxhitpoints'];
		}
		$session['user']['specialmisc'] = "Nothing to see here, move along.";
	} else {
		output("`&You relax a while in the fields enjoying the sun and the shade.");
	}
	commentdisplay("`n`n`@Talk with the others lounging here.`n",
			"grassyfield","Speak lazily",10);
}

function grassyfield_run(){
}
