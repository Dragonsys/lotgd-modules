<?php

function mch_getmoduleinfo(){
	$info = array(
		"name"=>"Mass Companion Healing",
		"version"=>"1.0",
		"author"=>"Iori",
		"category"=>"Companions",
		"download"=>"http://dragonprime.net/",
		"settings"=>array(
			"Mass Companion Healing,title",
			"all"=>"Is mass healing available everywhere?,bool|1",
			"avail"=>"If not, in which city is it available?,location|".getsetting("villagename", LOCATION_FIELDS),
			"Make sure if you specify a city that it has a mercenary camp or equivalent.,note",
			"req"=>"How many companions must a player have at least in order to see the mass healing option?,int|2",
			"disp"=>"Display which companions have been healed?,bool|1",
		),
	);
	return $info;
}
function mch_install(){
	module_addhook("header-mercenarycamp");
	return true;
}

function mch_uninstall(){
	return true;
}

function mch_dohook($hookname,$args){
	global $companions, $session;
	$op = httpget('op');
	switch ($hookname) {
		case "header-mercenarycamp":
			if (get_module_setting("all") || get_module_setting("avail") == $session['user']['location']) {
				if ($op == "") {
					$healcost = "";
					$navtext = "Heal all companions";
					$url = "runmodule.php?module=mch";
					$req = get_module_setting("req");
					set_module_pref("cost","");
					$cost = addmasshealnav($navtext,$url,$req);
					set_module_pref("cost",$cost);
				}	debug($cost." gold");
			}
			break;
	}
	return $args;
}

function mch_run(){
	global $session, $companions, $healcost;
	page_header("Heal");
	debug($healcost." gold");
	if (get_module_setting("disp") == 1) {
		$output = true;
	} else {
		$output = false;
	}
	output("`&You let your companions rest and recuperate here for a while.`n`n");
	output_notl("`n");
	massheal($output);
	output("`n`n`&You happily pay `^%s gold`& for this service.",get_module_pref("cost"));
	$session['user']['gold'] -= get_module_pref("cost");
	set_module_pref("cost","");
	addnav("Navigation");
	addnav("Back","mercenarycamp.php");
	page_footer();
}

function addmasshealnav($navtext,$url,$req=false) {
	global $companions, $session, $healcost;
	foreach ($companions as $name => $companion) {
		if ($companion['hitpoints'] < $companion['maxhitpoints'] && (!isset($companion['cannotbehealed']) || $companion['cannotbehealed'] == false)) {
			$hp += $companion['hitpoints'];
			$inc ++;
			$maxhp += $companion['maxhitpoints'];
		}
	}
	if ($req != false && $inc >= (int)$req) {
		$healed = $maxhp - $hp;
		$healcost = round(log($session['user']['level']+1) * ($healed + 10)*1.33);
		if ($healed > 0) {
			if ($session['user']['gold'] >= $healcost) {
				addnav($navtext." `&(`^".$healcost." gold`&)`0",$url);
				return $healcost;
			} else {
				addnav("`)".$navtest."`) (".$healcost." gold)`0");
			}
		}
	}
}

function massheal($output = false) {
	global $companions;
	foreach ($companions as $name => $companion) {
		if ($companion['hitpoints'] < $companion['maxhitpoints'] && (!isset($companion['cannotbehealed']) || $companion['cannotbehealed'] == false)) {
			$companions[$name]['hitpoints'] = $companion['maxhitpoints'];
			if ($output != false) {
				output("`c`&%s `Ris fully healed!`0`c",$companion['name']);
			}
		}
	}
}

?>