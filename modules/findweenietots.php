<?php
/* July 27, 2007
/* Based on Find Gold by Eric Stevens */
/* ver 1.1 */
/* Modifications by Boofo */

function findweenietots_getmoduleinfo()
{
	$info = array(
		"name"=>"Find Weenie Tots",
		"version"=>"1.1",
		"author"=>"<a href='http://www.fathers-rights-forums.com' target='_blank'>`b`qBo`2o`qfo`b</a><br>`2Based on Eric Stevens' Find Gold",
		"category"=>"Forest Specials",
		"download"=>"",
		"settings"=>array(
			"Find Gold Event Settings,title",
			"mingold"=>"Minimum gold to find (multiplied by level),range,0,50,1|10",
			"maxgold"=>"Maximum gold to find (multiplied by level),range,20,150,1|50"
		),
	);
	return $info;
}

function findweenietots_install()
{
	if (!is_module_active('findweenietots'))
	{
		output_notl("`n`2 Installing The Find Weenie Tots Module. `0`n`n");
	}
	else
	{
		output_notl("`n`^ Updating The Find Weenie Tots Module. `0`n`n");
	}
	module_addeventhook("forest", "return 100;");
	return true;
}

function findweenietots_uninstall()
{
	output_notl("`n`4 The Find Weenie Tots Module Has Been Uninstalled! `0`n`n");
	return true;
}

function findweenietots_dohook($hookname,$args)
{
	return $args;
}

function findweenietots_runevent($type,$link)
{
	global $session;
	$min = $session['user']['level']*get_module_setting("mingold");
	$max = $session['user']['level']*get_module_setting("maxgold");
	$gold = e_rand($min, $max);
	output("`n`&As you're walking along, you smell something unfamiliar, yet pleasant. You have stumbled onto Al's hidden stash of `%Weenie Tots`&! Suddenly, you hear \"`2They're mine, dammit, I say`&!\" With that, Al offers you `^%s`& gold to go along your way. You accept his offer and move on wondering what drives a man to end up like Al. Then you remember his family. `0`n", $gold);
	$session['user']['gold']+=$gold;
	debuglog("got $gold gold from Al to forget about his Weenie Tots");
}

function findweenietots_run(){
}

?>