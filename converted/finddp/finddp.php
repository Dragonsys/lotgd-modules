<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function finddp_getmoduleinfo(){
	$info = array(
		"name"=>"Find Donation Points",
		"version"=>"2.0.1",
		"author"=>"Daniel Kalchev<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/finddp/finddp.zip",
                "settings"=>array(
                        "Find Donation Points Settings,title",
                        "maxpoints"=>"How many points can the player find?,int|10",
                ),
	);
	return $info;
}

function finddp_install(){
	module_addeventhook("forest", "return 100;");
	module_addeventhook("travel", "return 20;");
	return true;
}

function finddp_uninstall(){
	return true;
}

function finddp_dohook($hookname,$args){
	return $args;
}

function finddp_runevent($type,$link)
{
	global $session;
	$found=(int)max(e_rand(1,(int)get_module_setting("maxpoints")),1);
	if ($found == 1)
		output("`^Fortune smiles on you and you find `%1 donation point`^!`0");
	else
		output("`^Fortune smiles on you and you find `%%s donation points`^!`0", $found);
	$session['user']['donation']+=$found;
	debuglog("found $found donation points in the dirt");
}

function finddp_run(){
}
