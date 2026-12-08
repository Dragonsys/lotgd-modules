<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Resurrection abuse protection

This script save the amount of turns that the user has when they die and sets that as their base value when they are resurected*/
function dieabuse_getmoduleinfo(){
	$info = array(
		"name"=>"Resurrection Abuse Protection",
		"author"=>"Michael Tartre<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dieabuse/dieabuse.zip",
		"settings"=>array(
			"Resurrection Abuse Settings, title",
			"penalty"=>"What is the penalty in Forest Fights for a resurrection,int|6"
		),
		"prefs"=>array(
			"Resurrection Abuse Prefs, title",
			"ff_left"=>"How many forest fights does the user have,int|0"
		)
	);
	return $info;
}
function dieabuse_install() {
	module_addhook("newday");
	module_addhook("creatureencounter");
	module_addhook("village");
	return true;
}
function dieabuse_uninstall() {
	return true;
}
function dieabuse_dohook($hookname, $args) {
	global $session;
	switch ($hookname){
		case "newday":
			if(!empty($args['resurrection'])) {
				$session['user']['turns'] = (int)get_module_pref('ff_left') - (int)get_module_setting('penalty');
				if($session['user']['turns'] < 0) {
					$session['user']['turns'] = 0;
				}
			}
			break;
		case "creatureencounter":
		case "village":
			if($session['user']['alive'] == 1) {
				set_module_pref('ff_left', (int)$session['user']['turns']);
			}
			break;
	}
	return $args;
}
