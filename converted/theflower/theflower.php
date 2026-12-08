<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
# The Flower - 17April2005
# updated - 5Sep2007
# Author: Robert of maddrio.com
# converted from an 097 forest event

function theflower_getmoduleinfo(){
	$info = array(
	"name"=>"the Flower",
	"version"=>"2.0.1",
	"author"=>"`2Robert`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/theflower/theflower.zip",
	"settings"=>array(
		"The Flower - forest event Settings,title",
		"percentage"=>"Chance player gains or loses 1 charm,range,10,100,2|50"
		),
	);
	return $info;
}

function theflower_install(){
	if (!is_module_active('theflower')){
		output("`^ Installing: the Flower - forest event `n`0");
	}else{
		output("`^ Up-dating: the Flower - forest event `n`0");
	}
	module_addeventhook("forest","return 100;");
	return true;
}
function theflower_uninstall(){
	output("`^ Un-Installing: the Flower - forest event `n`0");
	return true;
}
function theflower_dohook($hookname,$args){
	return $args;
}
function theflower_runevent($type){
	global $session;
	$chance = (int)get_module_setting("percentage");
	$rand = e_rand(1,100);
	output("`n`n`2 You stumble upon a small patch of wild-flowers. `n`n");
	output(" Stopping for a moment, you admire the beauty of the flowers. `n`n");
	if ($rand <= $chance) {
	output("`2 Walking over to pick one for yourself, you find that you just stepped into dragon poo! `n`n");
	if ($session['user']['charm'] >=1 ) {
		output("`2 You feel a little less charming! ");
		$session['user']['charm']--;
		}
	}else{
	output("`2 Walking over to pick one for yourself and pin it upon your %s`2, `n`n you feel a little more charming!", $session['user']['armor']);
	$session['user']['charm']++;
	}
}
function theflower_run(){
}
