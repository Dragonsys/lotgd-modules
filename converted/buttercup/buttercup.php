<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
# Name:    Butter Cup - April 18, 2005
# Author:  Robert of Maddrio dot com
# History: Converted to 1.0 from ver097
# Note:    No settings needed

function buttercup_getmoduleinfo(){
	$info = array(
	"name"=>"Butter Cup",
	"version"=>"2.0.1",
	"author"=>"`2Robert`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/buttercup/buttercup.zip",
	);
	return $info;
}

function buttercup_install(){
	output("`^ Installing Buttercup - forest event `n`0");
	module_addeventhook("forest","return 25;");
	return true;
}

function buttercup_uninstall(){
	output("`^ Un-Installing Buttercup - forest event `n`0");
	return true;
}

function buttercup_dohook($hookname,$args){
	return $args;
}

function buttercup_runevent($type){
global $session;
output("`n`n`2 You discover a patch of `6honeysuckle `2and `^buttercups`2. ");
output("`n`n You admire the beauty of the flowers, and savor the sweet smell. ");
output("`n`n As you breath in the heavenly scent, you sit down next to a shade tree and doze off. ");
if ($session['user']['hitpoints'] < $session['user']['maxhitpoints']){
	output("`n`n`6 When you awake, you feel refreshed!");
	$session['user']['hitpoints']+=5;
}else{
	output("`n`n`6 Your little nap has cost you time for 1 forest fight.");
	if ($session['user']['turns'] > 0) $session['user']['turns']--;
}
}

function buttercup_run(){
}
