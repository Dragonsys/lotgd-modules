<?php
function astatue_dohook_village_desc_private(){
	global $REQUEST_URI;
	global $session;
	$capital = getsetting("villagename", LOCATION_FIELDS);
	$hero = get_module_setting("hero");
	$heros = unserialize(get_module_setting("villagehero"));
	$time = get_module_setting("time");
	$day = get_module_setting("days");
	$see = get_module_pref("see");
	$chance = get_module_setting("chance");
	if($session['user']['location'] != $capital){
		if(isset($heros[$session['user']['location']]['hero'])){
			$testhero = (int)$heros[$session['user']['location']]['hero'];
			$testtime = (int)$heros[$session['user']['location']]['time'];
		}else{
			$testhero = 0;
			$testtime = 0;
		}
		$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$testhero'";
		$result = db_query_cached($sql, "lasthero-{$session['user']['location']}");
		$row = db_fetch_assoc($result);
		if($row['name'] == "" && $hero != 0) {
			$testhero = 0;
			$testtime = 0;
			$heros[$session['user']['location']]['hero'] = 0;
			$heros[$session['user']['location']]['time'] = 0;
		}
		if($row['name'] == "") $row['name'] = "MightyE";
		$hero = $testhero;
		$time = $testtime;
	}else{
		$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$hero'";
		$result = db_query_cached($sql, "lasthero");
		$row = db_fetch_assoc($result);
		if($row['name'] == "" && $hero != 0) {
			$hero = 0;
			$time = 0;
			set_module_setting("time", $time);
			set_module_setting("hero", $hero);
		}
		if($row['name'] == "") $row['name'] = "MightyE";
	}
	// copied from Village Stocks by Eric Stevens
	$op = httpget("op");
	if ($op == "astatue") {
		// Get rid of the op=stocks bit from the URI
		$REQUEST_URI = preg_replace("/[&?]?op=astatue/","",$REQUEST_URI);
		$_SERVER['REQUEST_URI'] = preg_replace("/[&?]?op=astatue/","",$_SERVER['REQUEST_URI']);
		// end copy
		$break = rand(1,100);
		if($break>$chance) {
			output("`n`@You take a closer look at the statue of `&%s`@. From the amount of detail in the statue, you think that the people of %s must love `&%s`@.`0`n",$row['name'],$session['user']['location'],$row['name']);
		} else {
			output("`n`@You take a closer look at the statue of `&%s`@. As you lean closer for a better view, you stumble and smash the statue.`n`7The people of %s grab you and start to publicly humulate you.",$row['name'],$session['user']['location']);
			require_once("lib/partner.php");
			if(get_module_setting("stocks") && is_module_active("stocks") && $session['user']['location'] == $capital) {
				output("`7%s`7 watches the whole thing before walking back into the inn. The last thing you can remember before losing consciousness is the sound of the hard wood of the stocks crashing together around your neck!`n",get_partner());
				set_module_setting("victim",$session['user']['acctid'], "stocks");
			} elseif($session['user']['location'] == $capital) {
				output("The last thing you can remember before losing consciousness is %s watches the whole thing before walking back into the inn.",get_partner());
			} else {
				output("The last thing you can remember before losing consciousness is some thugs rifling through your pockets");
			}
			addnews("`&%s `7broke the statue in %s!",$session['user']['name'],$session['user']['location']);
			$debuglog = "Lost ";
			if(get_module_setting("gold")){
				$debuglog .= "{$session['user']['gold']} gold, ";
				$session['user']['gold'] = 0;
				output("`n`0Your `^gold`0 was taken!");
			}
			if(get_module_setting("gems")){
				$debuglog .= "{$session['user']['gems']} gems, ";
				$session['user']['gems'] = 0;
				output("`n`0Your `%gems`0 were taken!");
			}
			if(get_module_setting("charm")){
				$charm = min(get_module_setting("charm"),$session['user']['charm']);
				$debuglog .= "$charm charm, ";
				$session['user']['charm'] -= $charm;
				output("`n`0You `4lose`0 some charm!");
			}
			if(get_module_setting("hitpoints")){
				$hitpoints = round(get_module_setting("hitpoints")*$session['user']['hitpoints'],0);
				if($hitpoints >= $session['user']['hitpoints']) $hitpoints = $session['user']['hitpoints'] - 1;
				$debuglog .= "$hitpoints hitpoints, ";
				$session['user']['hitpoints'] -= $hitpoints;
				output("`n`0You `4lose`0 some hitpoints!");
			}
			$array = modulehook("statue-broke",array("lost"=>$debuglog));
			$debuglog = $array['lost'];
			$debuglog .= "for breaking the statue in {$session['user']['location']}.";
			debuglog($debuglog);
			if($session['user']['location'] == $capital){
				set_module_setting("time", 0);
			}else{
				$heros[$session['user']['location']]['time'] = 0;
			}
		set_module_setting("villagehero",serialize($heros));
		return;
		}
	}
	if ($hero == 0 && $time >= floor($day/2)) {
		output("`n`@The people wandering past periodically stop to admire a statue of the ancient hero, `&MightyE`@.`0`n");
	} elseif ($hero == 0 && $time < floor($day/2)) {
		output("`n`@The inhabitants of %s are busy re-erecting a statue for their ancient hero, `&MightyE`@ on the only statue pedestal around.  The remains of the statue that had stood there before lie in such ruins around the pedestal that it is no longer recognizable.`0`n",$session['user']['location'],$row['name']);
	} else {
		if ($time < $day) {
			output("`n`@The inhabitants of %s are busy erecting a statue for their newest hero, `&%s`@ on the only statue pedestal around.  The remains of the statue that had stood there before lie in such ruins around the pedestal that it is no longer recognizable.`0`n",$session['user']['location'],$row['name']);
		} else {
			output("`n`@The inhabitants of %s have erected a statue for their newest hero, `&%s`@ on the only statue pedestal around.  The remains of the statue that had stood there before have been removed.`0`n",$session['user']['location'],$row['name']);
		}
	}
	// copied from Village Stocks by Eric Stevens
	$examine = translate_inline("Examine Statue");
	output_notl(" [");
	rawoutput("<a href='village.php?op=astatue'>$examine</a>");
	output_notl("]`0`n");
	addnav("", "village.php?op=astatue");
	// end copy
	set_module_setting("villagehero",serialize($heros));
}
?>