<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gravegold_getmoduleinfo(){
	$info = array(
		"name"=>"Grave Gold",
		"version"=>"2.0.1",
		"author"=>"`^Harry Balzitch`0<br>Converted by Eric Baugh",
		"category"=>"Graveyard Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravegold/gravegold.zip",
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
	$gold=(int)round($session['user']['gold']*2.5);
	output("`^As you search bodies lying around the graveyard, you find many pouches still filled with gold.`n");
	output(" Aren't you the lucky one!`n");
	$session['user']['gold']+=$gold;
	$session['user']['goldinbank']+=$gold;
}

function gravegold_run(){
}
