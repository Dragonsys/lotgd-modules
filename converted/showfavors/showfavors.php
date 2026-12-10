<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Meet the showfavors in the woods...

*/
function showfavors_getmoduleinfo()
{
	$info = array(
	"name"=>"Show Favours",
	"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
	"version"=>"2.0.1",
	"category"=>"Stats",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/showfavors/showfavors.zip",
	);
	return $info;
}
function showfavors_install()
{
	module_addhook_priority("gypsy",80);
	return true;
}
function showfavors_uninstall()
{
	return true;
}
function showfavors_dohook($hookname,$args)
{
	global $session;
	switch($hookname) {
		case "gypsy":
			output("`5You also have `%%s`5 favours with %s`5.",$session['user']['deathpower'],getsetting('deathoverlord','`$Ramius'));
		break;
	}
	return $args;
}

function showfavors_run(){
}
