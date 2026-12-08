<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function turnscap_getmoduleinfo(){

	$info = array(
		"name"=>"Turn cap for dragonkillers",
		"author"=>"Sixf00t4<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/turnscap/turnscap.zip",
		"vertxtloc"=>"http://www.legendofsix.com/",
		"settings"=>array(
			"cap" => "What is the cap?,int|100",
            "who" => "who is imposing the cap?,text|The Gods",
		)
	);
	return $info;	
}

function turnscap_install(){
	module_addhook("newday");
	return true;
}

function turnscap_uninstall(){
	return true;
}

function turnscap_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "newday":
    $turncap=(int)get_module_setting("cap","turnscap");
    if($session['user']['turns'] > $turncap){
        $session['user']['turns']=max(0, $turncap);
        output("Since you seem to have so much free time to spend in the forest, %s has asked that you spend more time in the village helping the citizens learn the ways of the dragon killer.",get_module_setting("who","turnscap"));
    }
		break;
	}
	return $args;
}
