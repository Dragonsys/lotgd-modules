<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function halloween_xp_getmoduleinfo(){
	$info = array(
		"name"=>"Halloween XP (timelocked)",
		"version"=>"2.0.1",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Holidays|Halloween",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/halloween_xp/halloween_xp.zip",
		"settings"=>array(
			"XP bonus, title",
			"xpmod"=>"Percentage of the xp bonus,range,0,100,5|10",
			"partystart"=>"Start Date MM-DD,string|10-29",
			"partyend"=>"End Date MM-DD,string|11-02",
			"Buff Settings,title",
						"buffname"=>"What is the buff name?,text|Happy Halloween",
						"buffcolor"=>"What is the buff name with color?,text|`\$H`)appy `\$H`)appy Halloween",
						"buffwearoff"=>"Text for the wearoff message of the buff.,text|Halloween is over!",
		)
	);
	return $info;
}

function halloween_xp_install(){
	// Resurrection never fires 1.1.x's "forest-victory-xp"; the bonus is paid from "battle-victory" instead.
	module_addhook("battle-victory");
	module_addhook("newday");
	return true;
}

function halloween_xp_uninstall(){
	return true;
}

function halloween_xp_dohook($hookname,$args){
	global $session, $options;
	static $paid = false;
	$start = strtotime(date("Y")."-".(string)get_module_setting("partystart")." 00:00:00");
	$end = strtotime(date("Y")."-".(string)get_module_setting("partyend")." 00:00:00");
	$now = time();
	if ($start <= $now && $end >= $now) {
		//we are fine
	} else {
		//we are not in time 
		return $args;
	}
	$xpmod=(float)get_module_setting("xpmod");
	switch ($hookname) {
	case "battle-victory":
		// A won forest fight (battle.php fires this once per foe, before forestvictory()). The bonus is paid once
		// per fight, on the experience the forest pays: the average of the foes' experience, as forestvictory()
		// counts it.
		if (($args['type'] ?? '') !== 'forest' || $paid) break;
		$paid = true;
		$list = (is_array($options) && isset($options['experience']) && is_array($options['experience'])) ? $options['experience'] : array();
		if (count($list) == 0) break;
		$experience = (int)round(array_sum(array_map('floatval', $list)) / count($list));
		if ($experience>0 ) {
			$bonus = (int)round($experience*($xpmod/100))+1;
			output("`\$H`)appy `\$H`)appy Halloween! Base: %s, XP Bonus: %s points!`n`0",$experience,$bonus);
			$session['user']['experience']+=$bonus;
		}
		break;
	case "newday":
		case "newday":
	$buffname = (string)get_module_setting('buffname');
				$buffturns = -1;
				$buffcolor = (string)get_module_setting('buffcolor');
				$buffwearoff = (string)get_module_setting('buffwearoff');
	if ($buffname === '') break;
	apply_buff($buffname,
					array(
						"name"=> $buffcolor,
						"rounds"=> $buffturns,
						"wearoff"=> $buffwearoff,
						"schema"=>"modules-donation",
						)
					);
					break;
	}
	return $args;
}

function halloween_xp_run(){
}
