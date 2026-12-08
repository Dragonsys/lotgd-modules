<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

function soulgem_getmoduleinfo(){
	$info = array(
		"name"=>"Soul Gems",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Graveyard Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/soulgem/soulgem.zip",
	);
	return $info;
}

function soulgem_install(){
	module_addeventhook("graveyard", "return 100;");
	return true;
}

function soulgem_uninstall(){
	return true;
}

function soulgem_dohook($hookname,$args){
	return $args;
}

function soulgem_runevent($type)
{
	global $session;
	output("`^As you wander through the eerie graveyard, you see a `\$red glimmer `^from the ground ahead.`n");
	output("Bending down, you pick up a small eerily glowing gem.`n");
	$session['user']['gravefights']++;
	output("`&Your soul feels as if its capacity for torment has been increased.`n");
	$session['user']['deathpower']+=e_rand(1, 5);
	output("`&You feel that %s`& is pleased.`n`0", getsetting("deathoverlord", '`$Ramius'));
}

function soulgem_run(){
}
