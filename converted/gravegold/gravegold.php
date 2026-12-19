<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gravegold_getmoduleinfo(){
	$info = array(
		"name"=>"Grave Gold",
		"version"=>"2.0.2",
		"author"=>"`^Harry Balzitch`0<br>Converted by Eric Baugh",
		"category"=>"Graveyard Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravegold/gravegold.zip",
		"settings"=>array(
			"Grave Gold - Settings,title",
			"goldmin"=>"Minimum gold found per level,int|10",
			"goldmax"=>"Maximum gold found per level,int|40",
		),
	);
	return $info;
}

function gravegold_install(){
	module_addeventhook("graveyard", "return 100;");
	return true;
}

function gravegold_uninstall(){
	return true;
}

function gravegold_dohook($hookname,$args){
	return $args;
}

function gravegold_runevent($type)
{
	global $session;
	$min = max(0, (int)get_module_setting("goldmin"));
	$max = max(0, (int)get_module_setting("goldmax"));
	$level = max(1, (int)$session['user']['level']);
	$gold = (int)e_rand($min, $max) * $level;
	output("`^As you search bodies lying around the graveyard, you find many pouches still filled with gold.`n");
	output("You count `&%s`^ gold in all. Aren't you the lucky one!`n", $gold);
	$session['user']['gold'] += $gold;
	if ($gold > 0) debuglog("found $gold gold on the bodies in the graveyard");
}

function gravegold_run(){
}
