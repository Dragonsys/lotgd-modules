<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
violet pond 
Written by Robert of MaddRio dot com
*/
function violetpond_getmoduleinfo(){
        $info = array(
        "name"=>"Violet Pond",
        "version"=>"2.0.1",
        "author"=>"`2Robert`0<br>Converted by Eric Baugh",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/violetpond/violetpond.zip",
        "category"=>"Forest Specials",
        "settings"=>array(
		"Violet Pond Settings,title",
		"male"=>"Name of person Female player will see in pond? ,|Seth",
		"female"=>"Name of person Male players will see in pond? ,|Violet"
		),
        );
        return $info;
}

function violetpond_install(){
        module_addeventhook("forest", "return 100;");
        return true;
}

function violetpond_uninstall(){
        return true;
}

function violetpond_dohook($hookname,$args){
        return $args;
}

function violetpond_runevent($type){
global $session;
$male = get_module_setting("male");
$female = get_module_setting("female");

if ($session['user']['sex']==0){
output("`n`n`^You come across %s `^skinny dipping in a Pond, . . you continue to watch her. `n`n",$female);
output("You are seen peeking at her, while hiding behind a tree.`n`n");
output("`&You lose some of your charm");
if ($session['user']['charm'] > 0) $session['user']['charm']--;
}else{
output(" `n`^You come across %s `^skinny dipping in a Pond, . . you continue to watch him. `n`n",$male);
output("You are seen peeking at him, while hiding behind a tree.`n`n");
output("`&You lose some of your charm");
if ($session['user']['charm'] > 0) $session['user']['charm']--;
}
}
function violetpond_run(){
}
