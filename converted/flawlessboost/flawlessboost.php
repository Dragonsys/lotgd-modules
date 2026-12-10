<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function flawlessboost_getmoduleinfo(){
	$info = array(
		"name"=>"Flawless Enemy Boost",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/flawlessboost/flawlessboost.zip",

	);
	return $info;
}

function flawlessboost_install(){
	module_addhook("buffbadguy");
	module_addhook("battle-victory");
	return true;
}

function flawlessboost_uninstall(){
	return true;
}

function flawlessboost_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "battle-victory":
			if (($args['diddamage'] ?? 0)==0) {
				$session['done_flawless'] = (int)($session['done_flawless'] ?? 0) + 1; //dynamic tracker, unlikely somebody will log out just after each fight.
			} else $session['done_flawless']=0;
			break;
		case "buffbadguy":
			if (isset($session['done_flawless'])) {
				$factor=1.15;
				$boost=pow($factor,(int)$session['done_flawless']);
				$args['creatureattack']*=$boost;
				$args['creaturedefense']*=$boost;
				debug("Buffed up due to flawless streak: ".$boost);
				
			} else $session['done_flawless']=0;
			
			break;
	}
	return $args;
}

function flawlessboost_run(){
	return true;
}

