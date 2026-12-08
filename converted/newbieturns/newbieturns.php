<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function newbieturns_getmoduleinfo(){
    $info = array(
        "name"=>"Newbie Turns",
        "version"=>"2.0.1",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newbieturns/newbieturns.zip",
        "settings"=>array(
            "Newbie Turns - Settings,title",
			"extraturns"=>"How many extra turns per day?,int|20",
			"extradays"=>"For how many days?,int|10"
        ),
        "prefs"=>array(
            "Newbie Turns - User Preferences,title",
			"yesterday"=>"How many turns were granted yestoday?,int|0",
        )
    );
    return $info;
}

function newbieturns_install(){
	module_addhook("newday");
    return true;
}

function newbieturns_uninstall(){
    return true;
}

function newbieturns_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "newday":
		$yesterday = (int)round((float)get_module_pref("yesterday"));
		$extradays = (int)get_module_setting("extradays");
		$extraturns = (int)get_module_setting("extraturns");
		$playerage = (int)$session['user']['age'];
		debug("yesterday is ".$yesterday);
		debug("extradays is ".$extradays);
		debug("extraturns is ".$extraturns);
		debug("age is ".$playerage);
		if ($session['user']['age'] > $extradays) break;
		if ($yesterday == 0) $yesterday = $extraturns;
		$session['user']['turns']=max(0,(int)$session['user']['turns']+$yesterday);
		output("`nAs you are a new player, you gain %s extra turns for today.",$yesterday);
		$yesterday = (int)round($extraturns - ($extraturns * ($playerage / 10)));
		debug("yesterday is ".$yesterday);
		set_module_pref("yesterday",$yesterday);
	break;
	}
    return $args;
}

function newbieturns_run() {
}
