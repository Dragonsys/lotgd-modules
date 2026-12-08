<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function dayrandomizer_getmoduleinfo(){
	$info = array(
		"name"=>"Day Randomizer",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dayrandomizer/dayrandomizer.zip",
		"category"=>"Administrative",
		"settings"=>array(
			"Day Randomizer,title",
			"Resurrection allows 1 to 6 game days per real day,note",
			"shortday"=>"Most Number of days per day?,range,1,6|4",
			"longday"=>"Fewest Number of days per day?,range,1,6|4",
			"random"=>"Chance of day being randomized?,enum,100,Never,20,Very Rare,10,Rare,4,Common,2,Very Common,1,Always|4",
			"standardday"=>"Usual Number of days per day?,range,1,6|4",
		),
	);
	return $info;
}
function dayrandomizer_install(){
	module_addhook("newday-runonce");
	module_addhook("newday");
	return true;
}
function dayrandomizer_uninstall(){
	return true;
}
// Resurrection's Game Settings page refuses any daysperday outside 1 to 6.
function dayrandomizer_days($value){
	return max(1, min(6, (int)$value));
}
function dayrandomizer_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "newday-runonce":
			$chance=0;
			$random=max(1,(int)get_module_setting("random"));
			if ($random<100) $chance=e_rand(1,$random);
			if ($chance==1){
				$daysperday=e_rand(dayrandomizer_days(get_module_setting("shortday")),dayrandomizer_days(get_module_setting("longday")));
				savesetting("daysperday",dayrandomizer_days($daysperday));
			}else savesetting("daysperday",dayrandomizer_days(get_module_setting("standardday")));
		break;
		case "newday":
			if ((int)getsetting("daysperday",4)<>dayrandomizer_days(get_module_setting("standardday"))) output("`n`^`bA strange power causes the length of a day to change.`n`b");
		break;
	}
	return $args;
}
function dayrandomizer_run(){
}
