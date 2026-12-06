<?
//version information in readme.txt of marriage_faq.php

function marriage_faq_getmoduleinfo(){
	$info = array(
		"name"=>"marriage_faq FAQ addon",
		"version"=>"1.0",
		"author"=>"`@`bCortalUX`b`n`2overhauled by Oliver Brendel",
		"override_forced_nav"=>true,
		"allowanonymous"=>true,
		"requires"=>array(
			"marriage"=>"1.1|Marriage Module by `@`bCortalUX`b`n`2overhauled by Oliver Brendel",
			),
		"category"=>"marriage",
		"download"=>"http://lotgd-downloads.com",
	);
	return $info;
}

function marriage_faq_install(){
	module_addhook("faq-toc");
	return true;
}

function marriage_faq_uninstall(){
	return true;
}

function marriage_faq_dohook($hookname, $args){
	global $session;
	require("modules/marriage_faq/dohook/$hookname.php");
	return $args;
}

function marriage_faq_run(){
	global $session;
	require_once("modules/marriage/marriage_func.php");
	$op = httpget('op');
	require("modules/marriage_faq/$op.php");
}
?>