<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

function healthbar_getmoduleinfo(){
	$info = array(
		"name"=>"Health Bar",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/healthbar/healthbar.zip",
		"settings"=>array(
			"Health Bar Module Settings,title",
			"showcurrent"=>"Show current health number,bool|1",
			"showmax"=>"Show max health (only if current ),bool|1",
			"showbar"=>"Show health level as a bar,bool|1",
		)
	);
	return $info;
}

function healthbar_install(){
	module_addhook("charstats");
	return true;
}

function healthbar_uninstall(){
	return true;
}

function healthbar_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "charstats":
		if ($session['user']['alive']) {
			$cur = (int)$session['user']['hitpoints'];
			$realmax = (int)$session['user']['maxhitpoints'];
			$stat = "Hitpoints";
			$cur_adjustment = check_temp_stat("hitpoints",1);
			$max_adjustment = check_temp_stat("maxhitpoints",1);
		} else {
			$cur = (int)$session['user']['soulpoints'];
			$realmax = (int)$session['user']['level'] * 5 + 50;
			$stat = "Soulpoints";
			$cur_adjustment = check_temp_stat("soulpoints",1);
			$max_adjustment = "";
		}
		if ($cur > $realmax) $max = $cur;
		else $max = $realmax;

		// The bar itself is drawn by the game's character panel; the percentage only picks the colour of the number.
		$pct = ($max > 0) ? (int)round($cur / $max * 100) : 0;
		if ($pct > 60) {
			$ccode = "`@";
		} elseif ($pct > 25) {
			$ccode = "`^";
		} else {
			$ccode = "`$";
		}
		if (!$session['user']['alive']) {
			$ccode = "`7";
		}

		$showcur = get_module_setting("showcurrent", "healthbar");
		$showmax = get_module_setting("showmax", "healthbar");
		$showbar = get_module_setting("showbar", "healthbar");
		$new = "";
		if (!$showcur && !$showbar) $new="`b`\$hidden`b";
		if ($showcur) $new .= $ccode . $cur . $cur_adjustment;
		if ($showcur && $showmax) $new .= "`0/`&$realmax`0" . $max_adjustment;
		setcharstat("Vital Info", $stat, $new);
		break;
	}
	return $args;
}

function healthbar_run(){

}
