<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function newdaystats_getmoduleinfo(){
	$info = array(
		"name"=>"New Day Info in Stats",
		"version"=>"1.0.1",
		"author"=>"Derek0<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newdaystats/newdaystats.zip",
	);
	return $info;
}

function newdaystats_install(){
	if (!is_module_active('newdaystats')){
		output("`4Installing New Day Stats Module.`n");
	}else{
		output("`4Updating New Day Stats Module.`n");
	}
	module_addhook("charstats");
	return true;
}

function newdaystats_uninstall(){
	output("`4Uninstalling New Day Stats Module.`n");
	return true;
}

function newdaystats_dohook($hookname,$args){
	global $session;
	switch($hookname){
   	case "charstats":
      $secstonewday = secondstonextgameday();
			addcharstat("Vital Info");
			addcharstat("Next New Day", date("G\\h, i\\m, s\\s \\(\\r\\e\\a\\l\\ \\t\\i\\m\\e\\)",
				$secstonewday));
   	break;
	}
	return $args;
}
