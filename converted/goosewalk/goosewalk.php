<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function goosewalk_getmoduleinfo(){
	$info = array(
	"name"=>"Goose Walk",
	"version"=>"2.0.1",
	"author"=>"`6Harry Balzitch`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goosewalk/goosewalk.zip",
	"settings"=>array(
	"Goose Walk Settings,title",
	"mingold"=>"Minimum gold to find (multiplied by level),range,10,100,1|10",
	"maxgold"=>"Maximum gold to find (multiplied by level),range,50,500,1|50"
	),
	);
	return $info;
}

function goosewalk_install(){
	module_addeventhook("forest","return 100;");
	return true;
}

function goosewalk_uninstall(){
	return true;
}

function goosewalk_dohook($hookname,$args){
	return $args;
}

function goosewalk_runevent($type)
{
	global $session;
	$min = $session['user']['level']*(int)get_module_setting("mingold");
	$max = $session['user']['level']*(int)get_module_setting("maxgold");
	$gold = (int)e_rand($min, $max);
	output("`n`2You stumble upon a flock of geese, while wading through the poo you find %s gold!`0", $gold);
	$session['user']['gold']+=$gold;
	debuglog("found $gold gold in the forest");
}

function goosewalk_run(){
}
