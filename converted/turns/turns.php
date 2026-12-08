<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function turns_getmoduleinfo(){
	$info = array(
		"name"=>"Carry over turns",
		"author"=>"`%kickme`0<br>Converted by Eric Baugh",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/turns/turns.zip",
		"vertxtloc"=>"http://dragonprime.net/users/kickme/",
		"settings"=>array(
			"Carry over turns - settings,title",
			"max"=>"Is the max how much turns are carried over or the total amount of turns?,enum,0,Carried over,1,Total|0",
			"amount"=>"Max amount of turns allowed?,int|200"
			),
		"prefs"=>array(
			"turns"=>"Should be zero,int|0"
			),
		"category"=>"General",
		"version"=>"2.0.1"
		);
	return $info;
}
function turns_install(){
	module_addhook("newday-intercept");
	module_addhook_priority("newday",1);
	return true;
}
function turns_uninstall(){
	return true;
}
function turns_dohook($where,$args){
	global $session;
	$amount = (int)get_module_setting("amount");
	if(!($amount > (int)getsetting("turns",10)) && get_module_setting("max") == 1) return $args;
	switch($where){
		case "newday-intercept":
			set_module_pref("turns",(int)$session['user']['turns']);
			break;
		case "newday":
			if(get_module_setting("max") == 1){
				$turns = (int)$session['user']['turns'] + (int)get_module_pref("turns");
				if($turns > $amount){
					$turns2 = $amount - (int)$session['user']['turns'];
					set_module_pref("turns",$turns2);
				}
				$session['user']['turns'] = max(0, (int)$session['user']['turns'] + (int)get_module_pref("turns"));
				if($session['user']['turns'] >= $amount) output("`@You would gain more forest fights but you all ready have to much!`0");
				elseif((int)get_module_pref("turns") == 0);
				else output("`@You gain `^%s`@ forest fights due to not using them yesterday!`0",get_module_pref("turns"));
				set_module_pref("turns",0);
				break;
			}else{
				$turns = (int)get_module_pref("turns");
				if($turns > $amount) $turns = $amount;
				$session['user']['turns'] = max(0, (int)$session['user']['turns'] + $turns);
				if($turns != 0) output("`@You gain `^%s`@ forest fights due to not using them yesterday!`0",get_module_pref("turns"));
				set_module_pref("turns",0);
			}
			$args['turnstoday'] = $session['user']['turns'];
	}
	return $args;
}
function turns_run(){}
