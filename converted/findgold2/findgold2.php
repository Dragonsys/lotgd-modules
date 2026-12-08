<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
# Intended to be a REPLACEMENT for the default Find Gold forest event
# the original findgold event PLUS 9 new ones which will appear randomly
function findgold2_getmoduleinfo(){
	$info = array(
		"name"=>"Find Gold II",
		"version"=>"3.0.1",
		"author"=>"`2Robert, `7updated version of Eric Stevens Findgold`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findgold2/findgold2.zip",
		"settings"=>array(
			"Find Gold II - forest event Settings,title",
			"mingold"=>"Minimum gold to find (multiplied by level),range,0,50,1|10",
			"maxgold"=>"Maximum gold to find (multiplied by level),range,20,150,1|50"
		),
	);
	return $info;
}
function findgold2_install(){
	module_addeventhook("forest","return 100;");
	module_addeventhook("travel","return 20;");
	return true;
}
function findgold2_uninstall(){
	output("`^ Un-installing Find Gold II - a forest event module");
	return true;
}
function findgold2_dohook($hookname,$args){
	return $args;
}
function findgold2_runevent($type,$link){
	global $session;
	$min = $session['user']['level']*(int)get_module_setting("mingold");
	$max = $session['user']['level']*(int)get_module_setting("maxgold");
	$gold = (int)e_rand($min, $max);
	switch(e_rand(1,10)){
		case 1: output("`n`n`^ Fortune smiles on you and you find %s gold!`0", $gold); break;
		case 2: output("`n`n`2 A fresh corpse lays in front of, you search it to find %s gold!`0", $gold); break;
		case 3: output("`n`n`2 You discover under a shrubbery, lies a pouch with %s gold in it!`0", $gold); break;
		case 4: output("`n`n`2 An old chest lies off the path, you open it to find %s gold!`0", $gold); break;
		case 5: output("`n`n`2 You see travelers being robbed, you chase the robbers off and the travelers reward you with %s gold!`0", $gold); break;
		case 6: output("`n`n`2 Near a rickity old bridge you discover %s gold!`0", $gold); break;
		case 7: output("`n`n`2 Under a wooden sign you discover an old pouch that contains %s gold!`0", $gold); break;
		case 8: output("`n`n`2 You escort an old woman to her hovel in the forest, she rewards you with %s gold!`0", $gold); break;
		case 9: output("`n`n`2 Within a slow moving stream you find a pouch with %s gold in it!`0", $gold); break;
		case 10: output("`n`n`2 You help a Merchant repair a broken wheel on his cart, he is grateful and rewards you with %s gold!`0", $gold); break;
	}
	$session['user']['gold']+=$gold;
	debuglog("found $gold gold in the forest");
}
function findgold2_run(){
}
