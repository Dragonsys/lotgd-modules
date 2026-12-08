<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gravegem_getmoduleinfo(){
	$info = array(
		"name"=>"Grave Gem",
		"version"=>"2.0.1",
		"author"=>"`^Harry Balzitch`0<br>Converted by Eric Baugh",
		"category"=>"Graveyard Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravegem/gravegem.zip",
	);
	return $info;
}

function gravegem_install(){
	module_addeventhook("graveyard", "return 100;");
	return true;
}

function gravegem_uninstall(){
	return true;
}

function gravegem_dohook($hookname,$args){
	return $args;
}

function gravegem_runevent($type)
{
	global $session;
	output("`^As you travel through the graveyard, you spot shiny stones on the ground ahead.`n");
	output(" Walking towards it, you pick up a few gems.`n");
	$session['user']['gems']+=6;
}

function gravegem_run(){
}
