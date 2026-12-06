<?php
function finddp_getmoduleinfo(){
	$info = array(
		"name"=>"Find Donation Points",
		"version"=>"1.0",
		"author"=>"Daniel Kalchev",
		"category"=>"Forest Specials",
		"download"=>"",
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
	$found=max(e_rand(1,get_module_setting("maxpoints")),1);
	if ($found == 1)
		output("`^Fortune smiles on you and you find `%1 donation point`^!`0");
	else
		output("`^Fortune smiles on you and you find `%%s donation points`^!`0", $found);
	$session['user']['donation']+=$found;
	debuglog("found %s donation points in the dirt", $found);
}

function finddp_run(){
}
?>
