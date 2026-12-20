<?php

function tournaments_getmoduleinfo(){
	$info = array(
		"name"=>"Tournaments",
		"author"=>"<a href='http://www.theforbiddenrealmrpg.com' target=_new>Seeker</a>",
		"version"=>"1.1",
		"category"=>"General",
		"allowanonymous"=>true,
		"settings"=>array(
			"Tournaments Settings,title",
			"tourneyinfo"=>"What is this tournament about?,textarea,50|enter the tournament info here",
		),
	);
	return $info;
}

function tournaments_install(){
	module_addhook("village");
	return true;
}

function tournaments_uninstall(){
	return true;
}

function tournaments_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
			addnav("Other");
			addnav("Tournaments","runmodule.php?module=tournaments");
		break;
		}
	return $args;
}

function tournaments_run(){
	global $session;
	$op = httpget('op');  
    $tourneyinfo = get_module_setting('tourneyinfo');
	page_header("Tournaments");
	rawoutput("<fontsize='+3'>");
	output("`c`b`iTournaments`c`b`i");
	rawoutput("</font>");

		if ($op==""){
			output("`c`^TFR Tournaments will be posted here, everyone can participate. If you are the lucky and hardworking winner you `bWILL`b receive some form of a prize.`nGood Luck To You All!`c");
			output("`n`n`c`iThis Week's Tournament:`i`c");
			output("$tourneyinfo");
		}
	addnav("Return");
	villagenav();
	page_footer();
}
?>