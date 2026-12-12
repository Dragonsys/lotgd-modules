<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// mail ready
// addnews ready
function powerbee_getmoduleinfo(){
	$info = array(
		"name"=>"Power Bee",
		"version"=>"3.0.1",
		"author"=>"Fliquid<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/powerbee/powerbee.zip",
		"settings"=>array(
			"Power Bee Event Settings,title",
			"minhitpoints"=>"Minimum hitpoints increase,range,1,5,1|1",
			"maxhitpoints"=>"Maximum hitpoints increase,range,1,5,1|5"
		),
	);
	return $info;
}

function powerbee_install(){
	module_addeventhook("forest", "return 25;");
	// Travel events belong to the Cities module, which Resurrection does not have: this one never fires (harmless).
	module_addeventhook("travel", "return 20;");
	return true;
}

function powerbee_uninstall(){
	return true;
}

function powerbee_dohook($hookname,$args){
	return $args;
}

function powerbee_runevent($type,$link)
{
	global $session;
	$min = (int)$session['user']['level']*(int)get_module_setting("minhitpoints","powerbee");
	$max = (int)$session['user']['level']*(int)get_module_setting("maxhitpoints","powerbee");
	$hitpoints = (int)e_rand($min, $max);
	output("`4OUCH!");
	output("`n`n`^You have been stung by the `4Power `6Bee`^ your hitpoints increase by %s!`0", $hitpoints);
	output("`n`^They are very rare and very powerfull, it hurts like hell but makes you endurance go up.");
	$session['user']['hitpoints']+=$hitpoints;
	debuglog("your hitpoints increased by $hitpoints");
}

function powerbee_run(){
}
