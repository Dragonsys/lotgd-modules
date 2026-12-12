<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function strangebox_getmoduleinfo(){
	$info = array(
		"name"=>"Strange Box",
		"version"=>"2.0.1",
		"author"=>"Jeffrey Riddle-Built with Module Builder by Lonny Luberts<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/strangebox/strangebox.zip",
		"settings"=>array(
			"Strange Box Settings,title",
			"basestat"=>"Stat to base increase and decrease on,enum,charm,Charm,hitpoints,Hitpoints,attack,Attack,defense,Defense,gold,Gold,gems,Gems,1,Random|1",
			"goodevent"=>"Percent chance the event will be good,range,0,100,1|65",
			"goldchange"=>"Amount to increase or decrease gold,int|100",
			"hpchange"=>"Percent to increase or decrease hitpoints,range,0,100,1|50",
		),
		"prefs"=>array(
			"Strange Box Preferences,title",
			"strangebox"=>"Found the strange box this newday?,bool|0",
		),
	);
return $info;
}
function strangebox_chance() {
	global $session;
	$ret = 0;
	if ((int)get_module_pref('strangebox','strangebox')==0) $ret=100;
	return $ret;
}
function strangebox_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called strangebox_chance(); the collect-events hook
	// below now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("forest","return 100;");
	module_addhook("newday");
	module_addhook("collect-events");
return true;
}

function strangebox_uninstall(){
return true;
}

function strangebox_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		set_module_pref("strangebox",0,"strangebox");
	break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'strangebox' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, strangebox_chance()));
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

function strangebox_runevent($type,$link) {
global $session;
$from = $link;
$op = (string)httpget('op');
$session['user']['specialinc'] = "module:strangebox";
$basestat = (string)get_module_setting("basestat","strangebox");
$goldchange = max(0, (int)get_module_setting("goldchange","strangebox"));
$hpchange = (int)get_module_setting("hpchange","strangebox")/100;
// "1" is Random; any value that is not one of the six stats is treated as Random too (1.1.2's default "Random"
// did not match the enum and read an account field that does not exist).
if (!in_array($basestat, array("charm","hitpoints","attack","defense","gold","gems"), true)){
	$random= e_rand(1,6);
	if ($random==1) $basestat="charm";
	if ($random==2) $basestat="hitpoints";
	if ($random==3) $basestat="attack";
	if ($random==4) $basestat="defense";
	if ($random==5) $basestat="gold";
	if ($random==6) $basestat="gems";
}
if ($basestat=="gold"){
	$amt=$goldchange;
}elseif($basestat=="hitpoints"){
	$amt=(int)round($hpchange*$session['user']['hitpoints']);
}else{
	$amt=1;
}
// A loss is taken only while the stat stays above 0 (unsigned columns; hitpoints at least 1).
if (((int)$session['user'][$basestat]-$amt)<=0) $amt=0;
if ($op=="" || $op=="search"){
	output("`2`2 Walking through the forest, you come across a little box. Upon further inspection, you see it has a button on it. `n`n");
	output("`\$Do you want to push the button?`0");
	set_module_pref("strangebox",1,"strangebox");
	addnav("Push Button",$from."op=yes");
	addnav("Continue on your way",$from."op=no");
}
if ($op=="no") {
	output("`2You decide not to push the button and leave it.`0");
	$session['user']['specialinc'] = "";
}
if ($op=="yes"){
	output("`2You decide to push the button and see what happens.`n`n`0");
	if ($amt<=0){
		output("Oh well.  Nothing happens!");
	}elseif (e_rand(0,100) <= (int)get_module_setting("goodevent","strangebox")) {
		$session['user'][$basestat]+=$amt;
		output("`^`2As you push the button, a mysterious gas comes out the box. As you smell it, you start to feel improved!");
		if (($basestat=="hitpoints" && $amt>1)||$basestat=="gems") output("`n`n`@Your %s have increased by %s!`0",$basestat,$amt);
		else output("`n`n`@Your %s has increased by %s!`0",$basestat,$amt);
	}else{
		$session['user'][$basestat] = max(1, (int)$session['user'][$basestat]-$amt);
		output("`4`2As you push the button, a mysterious gas comes out the box. As you smell it, you begin to pass out. After a while, you completely pass out. You wake up hours later, not feeling too good.");
		if (($basestat=="hitpoints" && $amt>1)||$basestat=="gems") output("`n`n`\$Your %s have decreased by %s!`0",$basestat,$amt);
		else output("`n`n`\$Your %s has decreased by %s!",$basestat,$amt);
	}
	$session['user']['specialinc'] = "";
}
}

function strangebox_run(){
}
