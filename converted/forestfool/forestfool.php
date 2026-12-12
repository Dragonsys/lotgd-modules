<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**************
Name: The Forest Fool
Author: Eth - ethstavern(at)gmail(dot)com
Version: 1.0
Release Date: 01-03-2006
About: Just a silly forest event that has a random player jump out
       and hit the player in the face with a random object.
Translation compatible. No, seriously!
*****************/
function forestfool_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Fool",
		"version"=>"2.0.1",
		"author"=>"Eth<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestfool/forestfool.zip",
		"settings"=>array(
            "Forest Fool - Settings,title",
			"creepchance"=>"Chance to appear?,range,0,100,1|25",
			"happenwhen"=>"Happen once per Day or Dragon Kill?,enum,0,New Day,1,Dragon Kill",
        ),
        "prefs"=>array(
            "Forest Fool - User Preferences,title",
			"beenspooked"=>"Has the user been scared already?,bool|0",
        )
	);
	return $info;
}

function forestfool_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called forestfool_test(); the collect-events hook
	// below now gives the event that same chance (the setting, or 0 once met) on every draw.
	module_addeventhook("forest", "return 25;");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("collect-events");
	return true;
}

function forestfool_uninstall(){
	return true;
}
function forestfool_test(){
	global $session;
	$chance = (int)get_module_setting("creepchance","forestfool");
	if ((int)get_module_pref("beenspooked","forestfool") == 1) return 0;
	return $chance;
}

function forestfool_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "dragonkill":
		if ((int)get_module_setting("happenwhen","forestfool") == 1){
			set_module_pref("beenspooked",0,"forestfool");
		}
		break;
		case "newday":
		if ((int)get_module_setting("happenwhen","forestfool") == 0){
			set_module_pref("beenspooked",0,"forestfool");
		}
		break;
		case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'forestfool' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, forestfool_test()));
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

function forestfool_runevent($type,$link){
	global $session;
	$op = httpget('op');
	//$from = "runmodule.php?module=forestfool&";
	$session['user']['specialinc'] = "module:forestfool";
	switch ($type) {
		case "forest":
			if ($op=="" || $op=="search"){
				$fists = translate_inline("Fists");
				output("`n`2While venturing through the forest, minding your own business, your eyes are suddenly drawn to movement in the bushes up ahead.");
				if ($session['user']['weapon'] == $fists){
					output(" `2Clenching your fists, you brace yourself for the prospect of trouble.`n`n");
				}else{
					output(" `2Taking hold of your %s, you brace yourself for any possible trouble.`n`n", $session['user']['weapon']);
				}
				//let's pick another player at random
				$sql = "SELECT acctid, name, sex FROM ".db_prefix("accounts")." WHERE acctid <> ? AND locked=0 AND alive=1 ORDER BY RAND() LIMIT 1";
				$result = db_query($sql, true, array((int)$session['user']['acctid']));
				$count = db_num_rows($result);
				$row = db_fetch_assoc($result);
				$what = translate_inline(array(1=>"cream pie",2=>"tomato",3=>"wet trout",4=>"baby diaper",5=>"smelly sock"));
				$object = $what[e_rand(1,5)];
				//just in case it couldn't find anyone, enter the young fop
				if ($count == 0 || !is_array($row)){
					output("`2Suddenly, a leering young fop leaps from the bushes, smacks you in the face with a `^%s`2, and runs off giggling like a fool.", $object);
					output(" `2Wiping the mess from your face, you conclude he needs some professional help.`n`n");
				//otherwise, a random player will play the part of the fool
				}else{
					$who = (string)$row['name'];
					$sex = translate_inline($row['sex']?"she":"he");
					output("`2Suddenly, `3%s `2leaps from the bushes, hits you in the face with a `^%s`2, and runs off giggling like a fool.", $who,$object);
					output(" `2Wiping the mess from your face, you conclude %s needs some professional help.`n`n", $sex);
					addnews("`3%s `2was smacked in the face with a `3%s `2by `6%s `2in the forest today!",$session['user']['name'],$object,$who);
					if (e_rand(1,5)==1){
						output("`3Glancing down, you happen to spot a gem that silly fool dropped in all the excitement!`n`n");
						$session['user']['gems']++;
					}
				}
				set_module_pref("beenspooked",1,"forestfool");
				$session['user']['specialinc'] = "";
				addnav("Return to Forest","forest.php");
			}
		break;
	}
}
function forestfool_run(){}
