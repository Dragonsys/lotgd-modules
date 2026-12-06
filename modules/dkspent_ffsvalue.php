<?php
function dkspent_ffsvalue_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Fight value for dragonpoints",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a> - Mad Props to XChrisX<br>Updated by Kendaer",
		"version"=>"20070130",
		"category"=>"Dragonpoint Spending",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1187",
		"description"=>"Configurable way to sell forest fights on DK.",
		"vertxtloc"=>"http://www/legendofsix.com/",
    	"settings"=>array(
			"DK Points - Forest Fight Value Settings,title",
			"dkpoints"=>"How many dragonpoints does it cost to get forest fights?,int|3",            
			"dkfights"=>"How many forest fights do they get?,int|1",
		),
		"requires"=>array(
			"dkspent_savepoints"=>"20050511|by sixf00t4, http://dragonprime.net/users/Sixf00t4/dkspent_savepoints.zip",
		),			
	);
	return $info;
}

function dkspent_ffsvalue_install(){
	module_addhook("header-newday");
	module_addhook("dkpointlabels");
	module_addhook("pdkpointrecalc");
	module_addhook("newday");
	return true;
}
function dkspent_ffsvalue_uninstall(){
	return true;
}

function dkspent_ffsvalue_dohook($hookname,$args){
	global $session;
	$dp = count($session['user']['dragonpoints']);
	$dksunspent = $session['user']['dragonkills'] - $dp;
	switch($hookname){
	case "pdkpointrecalc":
		global $pdks;
		// We need to make sure that the points allocated here are
		// a whole amount of the real cost.
		$count = $pdks['dkff'];
		$diff = $count % get_module_setting("dkpoints");
		$pdks['dkff'] -= $diff;
		break;
	case "dkpointlabels":
		unset($args['buy']['ff']);
		unset($args['desc']['ff']);
		$fights=get_module_setting("dkfights");
		$cost = get_module_setting("dkpoints");
		$save = get_module_pref("saved", "dkspent_savepoints");
		$args['desc']['dkff'] =
			array("Forest Fights + %s (%s dkpoints)", $fights, $cost);
		if ($save + $dksunspent >= $cost) {
			$args['buy']['dkff'] = 1;
		} else {
			$args['buy']['dkff'] = 0;
		}
		break;
	case "header-newday":
		$dk = httpget('dk');
		$pdk = httpget('pdk');
		if($pdk == 1) {
			// No need to do anything here -- it's handled in newday proper
		} elseif ($dk=="dkff") {
			$savepoints = get_module_pref("saved", "dkspent_savepoints");
			$savepoints++; // Add in the current point
			$savepoints -= get_module_setting("dkpoints"); // subtract cost
			set_module_pref("saved",$savepoints,"dkspent_savepoints");
			// Now, iterate through the dragonpoints array, and change $cost-1
			// save points into dkff.
			reset($session['user']['dragonpoints']);
			$count = get_module_setting("dkpoints")-1;
			foreach($session['user']['dragonpoints'] as $key=>$type) {
				if (!$count) break;
				if ($type == "sv") {
					$session['user']['dragonpoints'][$key] = "dkff";
					$count--;
				}
			}
		}
		break;
	case "newday":
		$dkffs = 0;
		reset ($session['user']['dragonpoints']);
		while(list($key,$val)=each($session['user']['dragonpoints'])){
			if ($val=="dkff")
				$dkffs++;
		}
		$dkffsbonus = floor($dkffs/get_module_setting("dkpoints"));
		$dkffsbonus *= get_module_setting("dkfights");
		if ($dkffsbonus > 0){
			$session['user']['turns'] += $dkffsbonus;
			output("`n`@For spending dragonpoints on forest fights, you earn an extra `^%s`@ forest fights!`n",$dkffsbonus);
		}
		break;
	}
	return $args;
}
?>
