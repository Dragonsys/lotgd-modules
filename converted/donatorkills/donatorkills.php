<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function donatorkills_getmoduleinfo(){
	$info = array(
		"name"=>"Donator Kills",
		"author"=>"Maynard Price<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/donatorkills/donatorkills.zip",
		"description"=>"Adds donator points when you kill a monster",
		"settings"=>array(
			"donatorkills Settings,title",
				"pointsperkill"=>"How many points per kill?,int|1",
		),
	);
	return $info;
}

function donatorkills_install(){
	module_addhook("battle-victory");
	return true;
}

function donatorkills_uninstall(){
	return true;
}

function donatorkills_dohook($hookname,$args){
	global $session,$badguy;

	switch($hookname){
		case "battle-victory":
			$newpoints = max(0, $session['user']['donation'] + (int)get_module_setting("pointsperkill"));
			$ppk = (int)get_module_setting("pointsperkill");
				$session['user']['donation'] = $newpoints;
			output("For slaying your foe, you gain %s donator points! You now have %s donator points!",$ppk,$newpoints);
			break;
	}
	return $args;
}
