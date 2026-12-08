<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
* Version: 1.0 - Converted from 097
* Date:   April 17, 2005
* Author: Robert of MaddRio dot com
* corrected debug error v1.1 Jul05
*/
function maskedbandit_getmoduleinfo(){
        $info = array(
        "name"=>"Masked Bandit",
        "version"=>"2.0.1",
        "author"=>"`2Robert`0<br>Converted by Eric Baugh",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/maskedbandit/maskedbandit.zip",
        "category"=>"Forest Specials",
        "settings"=>array(
		"Masked Bandit Settings,title",
		"mingold"=>"Minimum gold that bandit steals,range,10,90,10|50",
		"maxgold"=>"Maximum gold that bandit steals,range,100,500,25|200"
		),
        );
        return $info;
}

function maskedbandit_install(){
        module_addeventhook("forest", "return 100;");
        return true;
}

function maskedbandit_uninstall(){
        return true;
}

function maskedbandit_dohook($hookname,$args){
        return $args;
}

function maskedbandit_runevent($type){
global $session;
$min = (int)get_module_setting("mingold");
$max = (int)get_module_setting("maxgold");
$gold = (int)e_rand($min, $max);
if ($session['user']['gold']>$gold){
output("`n`n`2 A dark shadow appears from nowhere, you are confronted by a masked bandit. `n`n");
output(" He grabs for your pouch and dashes off into the forest with %s of your gold! ",$gold);
$session['user']['gold']-=$gold;
debuglog(" lost $gold gold to the masked bandit ");
}else{
	output("`n`n`2 A dark shadow pass's off to your right, you look but see nothing.");
	}
}
function maskedbandit_run(){
}
