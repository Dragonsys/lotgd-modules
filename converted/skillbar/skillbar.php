<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	Bug fixed by MarcTheSlayer
	20/09/09 - v1.1
	+ New characters were getting a divide by zero error because the 'max'
	  pref was empty. Added a check.
*/
function skillbar_getmoduleinfo(){
	$info = array(
		"name"=>"Skill Bar",
		"version"=>"2.0.1",
		"author"=>"Christian Rutsch, bug fixed by MarcTheSlayer<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/skillbar/skillbar.zip",
		"prefs"=>array(
			"Skill Bar Module Preferences,title",
			"max"=>"An array of all available specialties:,viewonly",
		)

	);
	return $info;
}

function skillbar_install(){
	module_addhook("charstats");
	// The game keeps one hook row per module, hook and function and only runs a module's own skillbar_dohook, so the
	// "before" reading of 1.1.2 (a second hook at priority 1) cannot be a second row. The uses are read when a page begins
	// instead, and the hook after the specialty module (highest priority) stores the difference.
	// 2147483647 is the highest priority value the hook table holds (1.1.2 passed INT_MAX, which is larger).
	module_addhook("everyheader-loggedin");
	module_addhook_priority("incrementspecialty", 2147483647);
	module_addhook_priority("newday", 2147483647);
	return true;
}

function skillbar_uninstall(){
	return true;
}

/** A stored array pref, or null when it is empty or damaged. */
function skillbar_load($pref){
	$raw = get_module_pref($pref, "skillbar");
	if (!is_string($raw) || $raw === '') return null;
	try {
		$a = unserialize($raw, array('allowed_classes'=>false));
	} catch (\Throwable $e) {
		return null;
	}
	return is_array($a) ? $a : null;
}

function skillbar_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "newday":
			$max = array();
			$skills = array();
			$specialties = modulehook("specialtymodules", array());
			foreach($specialties as $spec => $name) {
				$max[$spec] = (int)get_module_pref("uses", $name);
				$skills[$spec] = (int)get_module_pref("skill", $name);
			}
			set_module_pref("max", serialize($max), "skillbar");
			set_module_pref("skills", serialize($skills), "skillbar");
			break;
		case "charstats":
		  $specialties = modulehook("specialtymodules", array());
		  $specialtynames = modulehook("specialtynames", array());
		  $specialtycolor = modulehook("specialtycolor", array());
		  $max = skillbar_load("max");
		  if( !is_array($max) )
		  {
		  	// New characters were getting a divide by zero error until a newday
		  	// because $max was empty. This fixes that.
				$max = array();
				foreach($specialties as $spec => $name)
				{
					$max[$spec] = (int)get_module_pref('uses', $name);
				}
				set_module_pref("max", serialize($max), "skillbar");
		  }
		  foreach ($specialties as $spec=>$modulename) {
			  $name = (string)($specialtynames[$spec] ?? $spec);
			  $ccode = (string)($specialtycolor[$spec] ?? '');
			  $uses = (int)get_module_pref("uses", $modulename);
			  if ($uses > 0) {
				  // A stored maximum of 0 (or one below the uses) is raised to the uses: no division by zero.
				  $m = max((int)($max[$spec] ?? 0), $uses);
				  setcharstat("Skills", $ccode.htmlspecialchars($name, ENT_QUOTES, 'UTF-8')."`0", skillbar_bar($uses, $m));
			  }
		  }
		  break;
		case "everyheader-loggedin":
			global $skillbar_before;
			$skillbar_before = skillbar_uses();
			break;
		case "incrementspecialty":
			global $skillbar_before;
			$now = skillbar_uses();
			if (is_array($skillbar_before)) {
				$max = skillbar_load("max");
				if (!is_array($max)) $max = array();
				$change = false;
				foreach($now as $spec => $uses) {
					$diff = $uses - (int)($skillbar_before[$spec] ?? 0);
					if ($diff > 0) {
						$max[$spec] = (int)($max[$spec] ?? 0) + $diff;
						$change = true;
					}
				}
				if ($change) set_module_pref("max", serialize($max), "skillbar");
			}
			$skillbar_before = $now;
			break;
	}
	return $args;
}


/** The uses left of every specialty, by specialty code. */
function skillbar_uses(){
	$uses = array();
	$specialties = modulehook("specialtymodules", array());
	foreach($specialties as $spec => $name) {
		$uses[$spec] = (int)get_module_pref("uses", $name);
	}
	return $uses;
}

function skillbar_bar($value, $max){
	$value = (int)$value;
	$max = (int)$max;
	$pct = ($max > 0) ? (int)round($value/$max*100) : 0;
	if ($pct > 60) {
		$ccode = "`@";
	} elseif ($pct > 25) {
		$ccode = "`^";
	} else {
		$ccode = "`$";
	}
	// The number takes the colour the bar had in 1.1.2; the bar is drawn with the game's own bar classes (no inline style).
	return "$ccode$value / $max`0<div class='rz-statbar-track'><div class='rz-statbar-fill rz-fill-" . resurrection_fill_percent($pct) . "'></div></div>";
}
