<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

//V1.2 Translation readied the addcharstat
//V1.3 Removed the .xx display bug at newday

/* based on the Gold in Bank Display module written by Mike Counts (genmac) for version .98 */

function bankedgold_getmoduleinfo(){
	$info = array(
		"name"=>"Banked Gold Display",
		"version"=>"2.0.2",
		"author"=>"Kurt P., fixes by SexyCook<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bankedgold/bankedgold.zip"
	);
	return $info;
}

function bankedgold_install(){
	module_addhook("charstats");
    return true;
}

function bankedgold_uninstall(){
	return true;
}

function bankedgold_dohook($hookname,$args){
	global $session;
	if ($hookname === "charstats") {
		$u = floor($session['user']['goldinbank']);
		addcharstat("Personal Info");
		addcharstat("Banked Gold", $u);
	}
	return $args;
}

function bankedgold_run(){

}
