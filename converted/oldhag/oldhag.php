<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function oldhag_getmoduleinfo(){
$info = array(
"name"=>"Old Hag",
"version"=>"3.0.1",
"author"=>"Gary Hartzell<br>Converted by Eric Baugh",
"category"=>"Forest Specials",
"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oldhag/oldhag.zip",
// Added in the conversion; the default (0) keeps the original's behaviour: no limit.
"settings"=>array(
"Old Hag Settings,title",
"perday"=>"How many times a player can meet the hag each day (0 for no limit),int|0",
),
"prefs"=>array(
"Old Hag User Preferences,title",
"met"=>"Times the hag was met today,int|0",
),
);
return $info;
}

function oldhag_install(){
// Resurrection accepts only a plain event chance and has no Cities module, so the original's
// "100 unless Cities is active" is a plain 100. The collect-events hook applies the daily limit setting.
module_addeventhook("forest", "return 100;");
module_addhook("newday");
module_addhook("collect-events");
return true;
}

function oldhag_uninstall(){
return true;
}

function oldhag_chance(){
$perday = (int)get_module_setting("perday","oldhag");
if ($perday > 0 && (int)get_module_pref("met","oldhag") >= $perday) return 0;
return 100;
}

function oldhag_dohook($hookname,$args){
switch ($hookname) {
case "newday":
	set_module_pref("met",0,"oldhag");
	break;
case "collect-events":
	// Give this event the chance the daily limit allows, then share the draw out again as
	// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
	$changed = false;
	foreach ($args as $index=>$event) {
		if (is_array($event) && ($event['modulename'] ?? '') === 'oldhag' && ($event['rawchance'] ?? 0) > 0) {
			$args[$index]['rawchance'] = max(0, min(100, oldhag_chance()));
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

function oldhag_runevent($type,$link) {
global $session;
$maxhp = $session['user']['maxhitpoints'];
$from = $link;
$op = httpget('op');
$session['user']['specialinc'] = "module:oldhag";
if ($op==""){
set_module_pref("met", (int)get_module_pref("met","oldhag") + 1, "oldhag");
output("`2As you are wandering through the forest, an ugly old hag");
output("appears before you.`n`n\"Give me a gem, and I'll make ye");
output("feel better,\" she screeches.`n`n");
output("Do you give her a gem?`0");
addnav("Give her a gem",$from."op=yes");
addnav("Don't do it",$from."op=no");
} elseif ($op=="no") {
output("\"Humph,\" replies the hag.  She waves her cane before her and vanishes.");
$session['user']['specialinc'] = "";
} else {
if ($session['user']['gems'] < 1)
{
output("\"Ye have no gems, ye lyin' fool!\" the hag screams.  She strikes you between the eyes with her cane and vanishes.");
$session['user']['hitpoints'] = 1;
}
else
{
$session['user']['gems'] --;
if ($session['user']['hitpoints'] < $maxhp)
{
output("She waves her cane in front of your face, and you feel a surge of energy go through your body`n`nYOU ARE COMPLETELY HEALED!");
$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
}
else
{
output("She waves her cane in front of your face, and you feel a surge of energy go through your body`n`nYOU GAIN A MAX HIT POINT!");
$session['user']['maxhitpoints']++;
$session['user']['hitpoints']++;
}
}
}
}


function oldhag_run(){
}
