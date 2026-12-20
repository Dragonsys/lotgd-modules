<?php
function dkspent_sitepoints_getmoduleinfo(){
	$info = array(
		"name"=>"Site points for dragonpoints",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a> - Updated by Kendaer",
		"version"=>"20070130",
		"category"=>"Dragonpoint Spending",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1186",
		"vertxtloc"=>"http://www/legendofsix.com/",
		"settings"=>array(
			"DK Points - Site Points Settings,title",
			"dkpoints"=>"How many dragonpoints does it cost to get sitepoints?-<i>Requires Save Points Module</i>,int|1",            
			"sitepnts"=>"How many site points do they get?,int|5",
		), 
	);
	return $info;
}

function dkspent_sitepoints_install(){
	module_addhook_priority("header-newday", 100);
	module_addhook_priority("dkpointlabels", 100);
	module_addhook("pdkpointrecalc");
	module_addhook("dkpointspentreset");
	return true;
}
function dkspent_sitepoints_uninstall(){
	return true;
}

function dkspent_sitepoints_dohook($hookname,$args){
	global $session;
	$dp = count($session['user']['dragonpoints']);
	$dksunspent = $session['user']['dragonkills'] - $dp;
	switch($hookname){
	case "pdkpointrecalc":
		global $pdks;
		// We need to make sure that the points allocated here are a
		// whole amount of the real cost.
		$count = $pdks['spnt'];
		$diff = $count % get_module_setting("dkpoints");
		$pdks['spnt'] -= $diff;
		break;
		case "dkpointlabels":
			$dpoints =get_module_setting("sitepnts");
		$cost = get_module_setting("dkpoints");
		$save = 0;
		if(is_module_active("dkspent_savepoints")){
			$save = get_module_pref("saved", "dkspent_savepoints");
		}
		$args['desc']['spnt'] =
			array("Site Points + %s (%s dkpoints)",$dpoints, $cost);
		if ($save + 1 >= $cost) {
			$args['buy']['spnt'] = 1;
		} else {
			$args['buy']['spnt'] = 0;
		}
		break;
	case "dkpointspentreset":
		reset($session['user']['dragonpoints']);
		$count = 0;
		foreach($session['user']['dragonpoints'] as $key=>$type) {
			if ($type == 'spnt') $count++;
		}
		$count = floor($count / get_module_setting("dkpoints"));
		$count *= get_module_setting("sitepnts");
		$session['user']['donation'] -= $count;
		// NOTE; this could result in someone going negative on their available
		// donation points.  Hopefully all the donation modules handle this
		// correctly.
		// Otherwise the heidi code for the orange candle would effectively
		// give infinite donation points :/
		break;
	case "header-newday":
		$dk = httpget('dk');
		$pdk = httpget('pdk');
		if ($pdk == 1) {
			global $pdks;
			$count = $pdks['spnt'];
			$count *= get_module_setting("sitepnts");
			$session['user']['donation'] == $count;
		} elseif ($dk == "spnt") {
			$savepoints = 0;
			if(is_module_active("dkspent_savepoints")) {
				$savepoints = get_module_pref("saved","dkspent_savepoints");
			}
			$savepoints++; // add in the current point;
			$savepoints -= get_module_setting("dkpoints"); // subtract cost
			if(is_module_active("dkspent_savepoints")) {
				set_module_pref("saved","dkspent_savepoints");
			}
			// Now spend it and convert the existing saved points
			$session['user']['donation'] += get_module_setting("sitepnts");
			$count = get_module_setting("dkpoints") - 1;
			reset($session['user']['dragonpoints']);
			foreach($session['user']['dragonpoints'] as $key=>$type) {
				if (!$count) break;
				if ($type == "sv") {
					$session['user']['dragonpoints'][$key] = "spnt";
					$count--;
				}
			}
		}
		break;
	}
	return $args;
}
?>
