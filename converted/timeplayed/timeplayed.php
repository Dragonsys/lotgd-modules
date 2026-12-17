<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// mail ready
// news ready

function timeplayed_getmoduleinfo(){
	$info = array(
		"name"=>"Time Played Counter",
		"version"=>"2.0.1",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/timeplayed/timeplayed.zip",
		"prefs"=>array(
			"Time Played user settings,title",
			"countedtime"=>"Actual time counted between hits,int|0",
			"countedhits"=>"Number of hits counted so far,int|0",
			"lastcountedhit"=>"Time we last counted a hit for this stat,viewonly|0",
		),
	);
	return $info;
}

function timeplayed_install(){
	module_addhook("everyhit-loggedin");
	module_addhook("biostat");
	return true;
}

function timeplayed_uninstall(){
	return true;
}

function timeplayed_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "everyhit-loggedin":
		$prefs = get_all_module_prefs("timeplayed");
		$countedtime = (int)($prefs['countedtime'] ?? 0);
		$countedhits = (int)($prefs['countedhits'] ?? 0);
		$lastcountedhit = (int)($prefs['lastcountedhit'] ?? 0);

		// A missing or zero last hit is no earlier hit: nothing is counted for it.
		$sincelast = $lastcountedhit > 0 ? time() - $lastcountedhit : 0;
		if ($sincelast < (int)getsetting("LOGINTIMEOUT",900) && $sincelast > 0){
			set_module_pref("countedtime",$countedtime + $sincelast,"timeplayed");
			set_module_pref("countedhits",$countedhits + 1,"timeplayed");
		}
		set_module_pref("lastcountedhit",time(),"timeplayed");
		break;
	case "biostat":
		$who = (int)($args['acctid'] ?? 0);
		if ($who <= 0) break;
		if ((int)get_module_pref("countedhits", "timeplayed", $who) < 100){
			$sql = "SELECT gentimecount FROM " . db_prefix("accounts") . " WHERE acctid=?";
			$result = db_query($sql, true, [$who]);
			$row = db_fetch_assoc($result);
			if (is_array($row) && (int)$row['gentimecount'] > 100) {
				output("`^Estimated Time Played: `@Too little data to build estimate.`n");
				break;
			}
		}
		require_once("lib/datetime.php");
		$reltime = time() + (int)round(timeplayed_estimatetotaltime($who));
		output("`^Estimated Time Played: `@%s`n",reltime($reltime,false));
		break;
	}
	return $args;
}

function timeplayed_estimatetotaltime($who){
	//current average time between hits
	$hits = (int)get_module_pref('countedhits', "timeplayed", $who);
	$counted = (int)get_module_pref('countedtime', "timeplayed", $who);

	if ($hits < 100) {
		//we'll presume 10 seconds of play time per hit if they have no hits
		//since this module was introduced
		$avgtimeperhit = 10;
	}else{
		$avgtimeperhit = $counted / $hits;
	}

	global $session;
	if ($who == ($session['user']['acctid'] ?? 0)) {
		$gentimecount = (int)($session['user']['gentimecount'] ?? 0);
	}else{
		$sql = "SELECT gentimecount FROM " . db_prefix("accounts") . " WHERE acctid=?";
		$result = db_query($sql, true, [(int)$who]);
		$row = db_fetch_assoc($result);
		$gentimecount = is_array($row) ? (int)$row['gentimecount'] : 0;
	}
	if ($gentimecount < $hits){
		//this is clearly the result of some data loss, gentimecount should
		// always be higher, but if this *does* happen, let's just zero out
		// the estimated time and presume it's bogus.
		$gentimecount = $hits;
	}
	$estimatedtime = ($gentimecount - $hits) * $avgtimeperhit;

	return $estimatedtime + $counted;
}
