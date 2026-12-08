<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
* Date:     April 17, 2005
* Author:   Robert of MaddRio dot com
* v 1.1     optimized code
*/
function goat_getmoduleinfo(){
	$info = array(
	"name"=>"Forest Goat",
	"version"=>"2.0.1",
	"author"=>"`2Robert`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goat/goat.zip",
	);
	return $info;
}

function goat_install(){
	module_addeventhook("forest","return 100;");
	return true;
}

function goat_uninstall(){
	return true;
}

function goat_dohook($hookname,$args){
	return $args;
}

function goat_runevent($type){
global $session;
output("`n`n`2 You stumble upon a small house in the Forest.`n");
output(" Searching through the abandoned house you find nothing of value.`n");
output(" You decide to take a nap on the bed that looks comfortable.`n");
output(" Upon awakening you find a Goat nibbling on your shoes.`n");
output(" You arise and leave the annoying Goat behind,`n");
output(". . . . `b`i the Goat follows you into the Forest! `i`b");
$goat = array(
	"name"=>"`2Forest Goat",
	"rounds"=>40,
	"defmod"=>1.0,
	"atkmod"=>1.0,
	"wearoff"=> "The goat tires of you and wanders off into the forest.",
	"roundmsg"=>"The Goat eats shrubbery while you fight.",
	"schema"=>"module-goat",
	);
apply_buff('goat',$goat);
}

function goat_run(){
}
