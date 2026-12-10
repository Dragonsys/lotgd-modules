<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function flawlesspause_getmoduleinfo(){
	$info = array(
		"name"=>"Flawless Enemy Pause",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/flawlesspause/flawlesspause.zip",

	);
	return $info;
}

function flawlesspause_install(){
	module_addhook("buffbadguy");
	module_addhook("battle-victory");
	return true;
}

function flawlesspause_uninstall(){
	return true;
}

function flawlesspause_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "battle-victory":
			if (($args['diddamage'] ?? 0)==0) {
				$session['done_flawless'] = (int)($session['done_flawless'] ?? 0) + 1; //dynamic tracker, unlikely somebody will log out just after each fight.
			} else $session['done_flawless']=0;
			break;
		case "buffbadguy":
			// 1.1.2's forestfight-start hook does not fire on Resurrection. A forest creature is built (buffbadguy) as
			// the fight starts, and forestvictory() reads a creature's own denyflawless text as it read the fight's.
			if (isset($session['done_flawless'])) {
				if ((int)$session['done_flawless']>=e_rand(3,5)){
					debug("Marked non-flawless");
					$args['denyflawless']=translate_inline("Puh, you need some time to rest after all these fights and receive NO extra turn.");
					$session['done_flawless']=0;
				}
			} else $session['done_flawless']=0;
			// debug("T: ".$session['done_flawless']);
			break;
	}
	return $args;
}

function flawlesspause_run(){
	return true;
}

