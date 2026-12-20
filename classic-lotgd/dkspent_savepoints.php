<?php
function dkspent_savepoints_getmoduleinfo(){
	$info = array(
		"name"=>"Save dragonpoints",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a> - Mad Props to XChrisX<br>Updated by Kendaer",
		"version"=>"20070130",
		"category"=>"Dragonpoint Spending",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1188",
		"description"=>"Lets players save their DK points.",
		"vertxtloc"=>"http://www/legendofsix.com/",
        "prefs"=>array(
			"saved"=>"How many points have they saved?,int|0",
        ),
    );
	return $info;
}

function dkspent_savepoints_install(){
	module_addhook_priority("header-newday", 100);
	module_addhook_priority("dkpointlabels", 100);
	module_addhook("dkpointspentreset");
	return true;
}
function dkspent_savepoints_uninstall(){
	return true;
}

function dkspent_savepoints_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "dkpointlabels":
		$args['desc']['sv'] = "Save Points";
		$args['buy']['sv'] = 1;
		break;
	case "dkspointspentreset":
		set_module_pref("saved", 0);
		break;
	case "header-newday":
		global $resline;
		$pdk = httpget('pdk');
		$dk = httpget('dk');
		$count = 0;
		if ($pdk == 1) {
			global $pdks;
			$count = $pdks['sv'];
		} elseif ($dk == 'sv') {
			$count = 1;
		}
		if ($count) {
			$prev = get_module_pref("saved");
			$cur = $prev + $count;
			set_module_pref("saved", $cur);
		}
		break;
	}
	return $args;
}
?>
