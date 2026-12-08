<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
# Intended to be a REPLACEMENT for the default Find Gem forest event
# the original findgem event PLUS 9 new ones which will appear randomly
function findgem2_getmoduleinfo(){
	$info = array(
		"name"=>"Find Gems II",
		"version"=>"3.0.1",
		"author"=>"`2Robert, `7updated version of Eric Stevens Findgem`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findgem2/findgem2.zip",
	);
	return $info;
}
function findgem2_install(){
	module_addeventhook("forest","return 100;");
	module_addeventhook("travel","return 20;");
	return true;
}
function findgem2_uninstall(){
	output("`^ Un-installing Find Gem II - a forest event module");
	return true;
}
function findgem2_dohook($hookname,$args){
	return $args;
}

function findgem2_runevent($type,$link){
	global $session;
	switch(e_rand(1,10)){
		case 1: output("`^Fortune smiles on you and you find a `%gem`^!`0"); break;
		case 2: output("`n`n`2 You found a pouch under a shrub which contains a `^gem`^!"); break;
		case 3: output("`n`n`2 You see a sparkling stone and discover it to be a `^gem`^!"); break;
		case 4: output("`n`n`2 On a well traveled path, you discover a `^gem`^!"); break;
		case 5: output("`n`n`2 Not far from the village, near some shrubbery, you find a `^gem`^!"); break;
		case 6: output("`n`n`2 A corpse in some shrubbery, you search it to find a `^gem`^!"); break;
		case 7: output("`n`n`2 Near the trunk of an old oak tree, you find a `^gem`^!"); break;
		case 8: output("`n`n`2 Within patch of wild flowers, you find a `^gem`^!"); break;
		case 9: output("`n`n`2 You find a Wizards Stick, from which you pry out and keep a `^gem`^!"); break;
		case 10: output("`n`n`2 From the corpse of a fallen warrior, you discover a `^gem`^!"); break;
	}
	$session['user']['gems']++;
	debuglog("found a gem in the forest");
}

function findgem2_run(){
}
