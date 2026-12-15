<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**************
Name: The Village Thief
Author: Eth - ethstavern(at)gmail(dot)com 
Version: 1.2
Rerelease Date: 01-26-2006
About: Player is accosted by a random stranger, and might
	   end up getting robbed. 	
Translation ready!
*****************/
require_once("lib/villagenav.php");
require_once("lib/http.php");

function villagethief_getmoduleinfo(){
	$info = array(
		"name"=>"Village Thief",
		"version"=>"2.0.1",
		"author"=>"Eth<br>Converted by Eric Baugh",
		"category"=>"Village Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/villagethief/villagethief.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Eth/",
		"settings"=>array(
		"villagechance"=>"Chance of seeing thief in village?,range,0,100,1|50",
		"goldloss"=>"Max percentage of gold player can lose,range,0,100,1|75",
		"gemsloss"=>"Max gem loss from thief,int|5",				
		),
		"prefs"=>array(
			"seenthief"=>"Seen the thief today?,bool|0",
		)
	);
	return $info;
}
function villagethief_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 gave the event the villagechance setting, or 0 once the
	// player had been robbed (or nearly) today; the collect-events hook below does that on every draw (50 is the
	// setting's default).
	module_addeventhook("village", "return 50;");
	module_addhook("newday");
	module_addhook("collect-events");
	return true;
}
function villagethief_uninstall(){
	return true;
}
function villagethief_test(){
	$chance = (int)get_module_setting("villagechance","villagethief");
	if ((int)get_module_pref("seenthief","villagethief") == 1) return 0; 
	return max(0, min(100, $chance)); 
}
function villagethief_dohook($hookname,$args){
	switch($hookname){
		case "newday":
		set_module_pref("seenthief",0,"villagethief");
		break;
		case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. A blocked event (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'villagethief' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = villagethief_test();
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
function villagethief_steal(){
	global $session;	
	$chance = e_rand(1,3);
	$lossperc = e_rand(1,max(0,(int)get_module_setting("goldloss","villagethief")));
	$gemloss = e_rand(1,max(0,(int)get_module_setting("gemsloss","villagethief")));
	output("`3With a flash of sudden insight, you check your money pouch.`n`n");
	if ($chance == 1 && $session['user']['gold']>0){		
		$goldloss = min((int)$session['user']['gold'], (int)round(($session['user']['gold']*$lossperc)/100));
		output("`3You've been robbed of `^%s gold`3!", $goldloss);
		$session['user']['gold']-=$goldloss;
	}else if ($chance == 2 && $session['user']['gems']>=$gemloss){
		output("`3You've been robbed of `%%s gems`3!", $gemloss);
		$session['user']['gems']-=$gemloss;
	}else{
		output("`3It appears your money is safe. Phew!`n`n");
	}
	return true;
}
function villagethief_runevent($type){
	global $session;
	$sex = translate_inline($session['user']['sex']?"fellow":"lass");
	$sex1 = translate_inline($session['user']['sex']?"his":"her");
	$sex2 = translate_inline($session['user']['sex']?"he":"she");
	if ($type == "village") $from = "village.php?";
	else $from = "runmodule.php?module=villagethief&";
	//$session['user']['specialinc'] = "module:villagethief";
	$town = $session['user']['location'];
	$session['user']['specialinc'] = "";
	$op = httpget('op');
	switch ($type) {
	case "village":
		if ($op=="" || $op=="search"){		
			output_notl("`n");
			villagenav();
			set_module_pref("seenthief",1,"villagethief");
			switch(e_rand(1,5)){
				case 1:
				output("`2While innocently making your way about %s, a group of dirty children in rags suddenly swarm around you.", $town);
				output(" `2They run around your legs, laughing and giggling all the while.");
				output(" `2Finally having enough, you shoo them away.`n`n");
				villagethief_steal();
				break;
				case 2:				
				output("`2Passing through a group of townsfolk, one of them accidently bumps into you.`n`n");
				output("`2\"Sorry,\" he says with a nod, and continues about his way.`n`n");
				villagethief_steal();
				break;
				case 3:			
				output("`2You stop for a moment to help a rather attractive %s who clumsily has dropped %s basket of food on the ground.", $sex,$sex1);
				output(" `2Being the kind and charming person that you are, you kneel down to help.`n`n");
				output("`2\"Thank you so much!\" %s says, offering you as a smile. Moments later, %s is on %s way.`n`n", $sex2,$sex2,$sex1);
				villagethief_steal();
				break;
				case 4:
				output("`2You suddenly stop, thinking you felt something brush against you.");
				output(" `2Looking around however, you see nothing out of the ordinary and not a soul around.`n`n");
				villagethief_steal();
				break;
				case 5:
				output("`2Lazing about in the middle of town, a petite woman suddenly barrels into you!`n`n");
				output("`2\"Excuse me! I'm so sorry!\" she says, and suddenly continues on her way.`n`n");
				villagethief_steal();			
				break;
			}	
			
		}
		break;
	}
}
function villagethief_run(){}
