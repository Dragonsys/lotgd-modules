<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function fallensam2_getmoduleinfo(){
	$info = array(
	"name"=>"Fallen Samurai II",
	"version"=>"2.0.1",
	"author"=>"`6Harry B and Kenny Chu`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/fallensam2/fallensam2.zip",
	"settings"=>array(
	"Fallen Samurai II Settings,title",
	"mingold"=>"Minimum gold to find (multiplied by level),range,10,300,1|10",
	"maxgold"=>"Maximum gold to find (multiplied by level),range,100,1500,1|100"
	),
	);
	return $info;
}

function fallensam2_install(){
	module_addeventhook("forest","return 100;");
	return true;
}

function fallensam2_uninstall(){
	return true;
}

function fallensam2_dohook($hookname,$args){
	return $args;
}

function fallensam2_runevent($type)
{
	global $session;
	$min = $session['user']['level']*(int)get_module_setting("mingold");
	$max = $session['user']['level']*(int)get_module_setting("maxgold");
	$gold = (int)e_rand($min, $max);
	output("`n`2You stumble over the remains of a fallen Samurai.`n`n You search his pouch and find %s gold!", $gold);
	output("`n`n You search further and find his journal. `n`n Reading his journal, you learn many secrets of warfare. ");
	$session['user']['gold']+=$gold;
	$session['user']['attack']+=2;
	$session['user']['defense']+=2;
	$session['user']['experience']+=1000;
	debuglog("found $gold gold in the forest");
}

function fallensam2_run(){
}
