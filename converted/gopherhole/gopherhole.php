<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gopherhole_getmoduleinfo(){
	$info = array(
	"name"=>"Gopher Hole",
	"version"=>"2.0.1",
	"author"=>"`6Harry Balzitch`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gopherhole/gopherhole.zip",
	"settings"=>array(
	"Gopher Hole Settings,title",
	"mingold"=>"Minimum gold to find (multiplied by level),range,100,300,1|100",
	"maxgold"=>"Maximum gold to find (multiplied by level),range,100,1000,1|100"
	),
	);
	return $info;
}

function gopherhole_install(){
	module_addeventhook("forest","return 100;");
	return true;
}

function gopherhole_uninstall(){
	return true;
}

function gopherhole_dohook($hookname,$args){
	return $args;
}

function gopherhole_runevent($type)
{
	global $session;
	$min = $session['user']['level']*(int)get_module_setting("mingold");
	$max = $session['user']['level']*(int)get_module_setting("maxgold");
	$gold = (int)e_rand($min, $max);
	output("`n`2You stumble into a gopher hole! `n`nLittle did you know a `@Leprechaun `2was sleeping in there.");
	output("`n`n Trapped by your foot, the `@Leprechaun `2has no choice but to hand over %s gold to you for his freedom!", $gold);
	$session['user']['gold']+=$gold;
	debuglog("found $gold gold in the forest");
}

function gopherhole_run(){
}
