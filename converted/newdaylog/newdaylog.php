<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }


function newdaylog_getmoduleinfo(){
    $info = array(
        "name"=>"Newday Log (put certain stuff into the debuglog on a player newday to track stuff down)",
        "version"=>"2.0.1",
        "author"=>"Oliver Brendel<br>Converted by Eric Baugh",
        "category"=>"Administrative",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newdaylog/newdaylog.zip",
      
    );
    return $info;
}

function newdaylog_install(){
	// The hooks table's priority is a signed INT; the game's INT_MAX (4294967295) does not fit.
	module_addhook_priority("newday",2147483647);
    return true;
}

function newdaylog_uninstall(){
    return true;
}

function newdaylog_dohook($hookname,$args){
    global $session;
    switch($hookname){
		case "newday":
			require_once("lib/debuglog.php");
			$message=sprintf(
				"%s started the newday as Level %s with %s DKs with %s gold, %s gems, %s maxhp, level %s weapon, level %s armor, %s favors, mount %s.",
				sanitize((string)$session['user']['name']),
				$session['user']['level'],
				$session['user']['dragonkills'],
				$session['user']['gold'],
				$session['user']['gems'],
				$session['user']['maxhitpoints'],
				$session['user']['weapondmg'],
				$session['user']['armordef'],
				$session['user']['deathpower'],
				$session['user']['hashorse']
				);
			debuglog($message,$session['user']['acctid']);
		break;
	}
    return $args;
}

function newdaylog_run () {
}
