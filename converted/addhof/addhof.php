<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function addhof_getmoduleinfo(){
	$info = array(
		"name"=>"Add HOF",
		"version"=>"2.0",
		"author"=>"Shannon Brown<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>""			
	);
	return $info;
}

function addhof_install(){
	module_addhook("graveyard");
	module_addhook("village");
	module_addhook("shades");
	return true;
}

function addhof_uninstall(){
	return true;
}

function addhof_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
		case "shades":
		case "graveyard":
			addnav("Hall of Fame","hof.php");
		break;
	}
	return $args;
}

function addhof_run(){
}
