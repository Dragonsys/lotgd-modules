<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function nocreate_getmoduleinfo(){
	$info = array(
		"name"=>"No New Account Creation",
		"version"=>"2.0.1",
		"author"=>"Catscradler<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/nocreate/nocreate.zip",
	);
	return $info;
}

function nocreate_install(){
	module_addhook("index");
	module_addhook("header-create");
	return true;
}

function nocreate_uninstall(){
	return true;
}

function nocreate_dohook($hookname,$args){
	switch($hookname){

		case "index":
			blocknav("create.php");
			break;

		case "header-create":
			$op=httpget("op");
			if ($op=="" || $op=="create"){
				require_once("lib/forcednavigation.php");
				do_forced_nav(false, false);
			}
			break;
	}
	return $args;
}
