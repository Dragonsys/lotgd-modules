<?php
/**
	Bug fixed by MarcTheSlayer
	20/09/09 - v1.1
	+ New characters were getting a divide by zero error because the 'max'
	  pref was empty. Added a check.
*/
function skillbar_getmoduleinfo(){
	$info = array(
		"name"=>"Skill Bar",
		"version"=>"1.1",
		"author"=>"Christian Rutsch`2, bug fixed by `@MarcTheSlayer",
		"category"=>"Stat Display",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1141",
		"prefs"=>array(
			"Skill Bar Module Preferences,title",
			"max"=>"An array of all available specialties:,viewonly",
		)
		
	);
	return $info;
}

function skillbar_install(){
	module_addhook("charstats");
	module_addhook_priority("incrementspecialty", 1, "skillbar_dohook");
	module_addhook_priority("incrementspecialty", INT_MAX, "skillbar_dohook2");
	module_addhook_priority("newday", INT_MAX);
	return true;
}

function skillbar_uninstall(){
	return true;
}

function skillbar_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "newday":
			$max = array();
			$specialties = modulehook("specialtymodules", array());
			foreach($specialties as $spec => $name) {
				$max[$spec] = get_module_pref("uses", $name);
				$skills[$spec] = get_module_pref("skill", $name);
			}
			set_module_pref("max", serialize($max));
			set_module_pref("skills", serialize($skills));
			break;
		case "charstats":
		  $specialties = modulehook("specialtymodules", array());
		  $specialtynames = modulehook("specialtynames", array());
		  $specialtycolor = modulehook("specialtycolor", array());
		  $skills = @unserialize(get_module_pref("skills"));
		  $max = @unserialize(get_module_pref("max"));
		  if( !is_array($max) )
		  {
		  	// New characters were getting a divide by zero error until a newday
		  	// because $max was empty. This fixes that.
				$max = array();
				foreach($specialties as $spec => $name)
				{
					$max[$spec] = get_module_pref('uses', $name);
				}
				set_module_pref('max', serialize($max));
		  }
		  foreach ($specialties as $spec=>$modulename) {
			  $name = $specialtynames[$spec];
			  $ccode = $specialtycolor[$spec];
			  $uses = get_module_pref("uses", $modulename);
			  if ($uses > 0) {
				  setcharstat("Skills", $ccode.$name."`0", skillbar_bar($uses, $max[$spec]));
			  }
		  }
		  break;
		case "incrementspecialty":
			global $tempuses;
			$tempuses = array();
			$specialties = modulehook("specialtymodules", array());
			foreach($specialties as $spec => $name) {
				$tempuses[$spec] = get_module_pref("uses", $name);
			}
			break;
	}
	return $args;
}

function skillbar_dohook2($hookname,$args){
	global $session;
	switch($hookname){
		case "incrementspecialty":
			global $tempuses;
			$max = @unserialize(get_module_pref("max"));
			$specialties = modulehook("specialtymodules", array());
			$change = false;
			foreach($specialties as $spec => $name) {
				$diff = get_module_pref("uses", $name) - $tempuses[$spec];
				if ($diff > 0) {
					$max[$spec] += $diff;
					$change = true;
				}
			}
			if ($change) set_module_pref("max", serialize($max));
			break;
	}
	return $args;
}


function skillbar_bar($value, $max){
	$pct = round($value/$max*100 ,0);
	$nonpct = 100 - $pct;
	if ($pct > 60) {
		$color = "#00ff00";
		$ccode = "`@";
	} elseif ($pct > 25) {
		$color = "#ffff00";
		$ccode = "`^";
	} else {
		$color = "#ff0000";
		$ccode = "`$";
	}
	return "$value / $max <br /><table style='border: solid 1px #000000' bgcolor='#777777' cellpadding='0' cellspacing='0' width='70' height='5'><tr><td width='$pct%' bgcolor='$color'></td><td width='$nonpct%'></td></tr></table>";
}
?>
