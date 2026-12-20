<?php
function astatue_getmoduleinfo(){
	$info = array(
		"name"=>"Advance Village Statue",
		"author"=>"`%Simon Welsh`#<br />Based on Village Statue by Eric Stevens`0",
		"version"=>"2.0.1",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=667",
		"vertxtloc"=>"http://simon.geek.nz/",
		"settings"=>array(
			"Advance Village Statue Settings,title",
			"hero"=>"Who is the main statue of?,int|",
			"villagehero"=>"Who is the statue of in every village?,viewonly|".serialize(array()),
			"days"=>"How many days until a new statue is created?,range,1,10,1|5",
			"time"=>"How many days has the statue been under construction for?,int|0",
			"showonindex"=>"Should the last dragonkill be shown on the home page?,bool|1",
			"Destroy Statue Settings,title",
			"adestroy"=>"Allow user to destroy statue?,bool|1",
			"stocks"=>"If user breaks statue put them in the stocks?,bool|1",
			"chance"=>"Chance of breaking the statue? (%),range,1,100,1|50",
			"gold"=>"Lose gold when breaking statue?,bool|0",
			"gems"=>"Lose gems when breaking statue?,bool|0",
			"charm"=>"Amount of charm to loose,int|5",
			"hitpoints"=>"% of hitpoints to lose,range,1,100,1|50",
		),
		"prefs"=>array(
			"Advance Village Statue - User Prefs,title",
			"see"=>"Show Statue for user,bool|1",			
		),
	);
	return $info;
}
function astatue_install(){
	module_addhook("village-desc");
	module_addhook("dragonkill");
	module_addhook("namechange");
	module_addhook("index");
	module_addhook("newday-runonce");
	return true;
}
function astatue_uninstall(){
	debug("Uninstalling module.");
	return true;
}
function astatue_dohook($hookname, $args) {
	global $REQUEST_URI;
	global $session;
	$capital = getsetting("villagename", LOCATION_FIELDS);
	$hero = get_module_setting("hero");
	$heros = unserialize(get_module_setting("villagehero"));
	$time = get_module_setting("time");
	$day = get_module_setting("days");
	$see = get_module_pref("see");
	$chance = get_module_setting("chance");
	$updateheros = true;
	if(!$see) return $args;
	switch($hookname){
		case "newday-runonce":
			debug("Adding time to main");
			debug("\$time = $time");
			increment_module_setting("time");
			debug("\$time = $time");
			foreach($heros as $what=>$city){
				debug("Adding time to $what");
				debug("\$city['time'] = {$city['time']}");
				$heros[$what]['time']++;
			}
			foreach($heros as $what=>$city){
				debug("\$city['time'] = {$city['time']}");
			}
		break;
		case "village-desc":
			require_once("modules/astatue/dohook_village-desc.php");
			astatue_dohook_village_desc_private();
			$updateheros = false;
		break;
		case "index":
			if (!get_module_setting("showonindex")) break;
			if ($hero != 0) {
				$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$hero'";
				$result = db_query_cached($sql, "lasthero");
				$row = db_fetch_assoc($result);
				if($row['name'] == "") $row['name'] = "MightyE";
				$heroname = $row['name'];
				output("`@The most recent hero of the realm is: `&%s`0`n`n",$heroname);
			}
			else output("`@There is no hero at the moment, will you be the first?`0`n`n");
		break;
		case "dragonkill":
			if(get_module_setting("hero") != $session['user']['acctid']) {
				set_module_setting("time", "0");
				set_module_setting("hero", $session['user']['acctid']);
				invalidatedatacache("lasthero");
			}
			if(is_module_active("cities")){
				$homecity = get_module_pref("homecity","cities");
				if(!isset($heros[$homecity])){
					$heros[$homecity] = array("hero"=>$session['user']['acctid'], "time"=>0);
					invalidatedatacache("lasthero-$homecity");
				}elseif($heros[$homecity]['hero'] != $session['user']['acctid']){
					$heros[$homecity] = array("hero"=>$session['user']['acctid'], "time"=>0);
					invalidatedatacache("lasthero-$homecity");
				}
			}
		break;
		case "namechange":
			if ($hero == $session['user']['acctid']) {
				invalidatedatacache("lasthero");
			}
			foreach($heros as $city=>$data){
				if($data['hero'] != $session['user']['acctid']) continue;
				invalidatedatacache("lasthero-$city");
			}
		break;
	}
	if($updateheros) set_module_setting("villagehero",serialize($heros));
	return $args;
}
?>