<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function losegold_getmoduleinfo(){
	$info = array(
		"name"=>"Lose Gold",
		"version"=>"2.0.1",
		"author"=>"Kevin Hatfield - Arune<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/losegold/losegold.zip",
);
	return $info;
}

function losegold_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function losegold_uninstall(){
	return true;
}

function losegold_dohook($hookname,$args){
	return $args;
}

function losegold_runevent($type)
{
	global $session;
	output("`^You have somehow dropped your gold traveling! `nYou are left with `$0 `^gold!`0");
	$session['user']['gold']=0;
	debuglog("lost all gold in the forest");
}

function losegold_run(){
}
