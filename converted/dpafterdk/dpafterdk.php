<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Nach einer Idee von BellaYasmina
Umgesetzt von Sir Arvex; © 2005
Erstmalig auf Anagromataf.de erschienen
Bugs und Fehler an arvex@anagromataf.de
*/
function dpafterdk_getmoduleinfo(){
	$info = array(
		"name"=>"DK DonationPoints",
		"author"=>"`)Arvex`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dpafterdk/dpafterdk.zip",
		"settings"=>array(
		"DK DonationPoints - Settings,title",
			"maxdp1"=>"Maximum DP for up to and including 10 DKs,range,1,25,1|20",
			"maxdp2"=>"Maximum DP for 11 to 25 DKs inclusive,range,10,50,1|35",
			"maxdp3"=>"Maximum DP for more than 25 DKs,range,15,75,5|50",
			"Note: the minimum is the lowest value each range allows,note",

		),
	);
	return $info;
}

function dpafterdk_install(){
	module_addhook("dragonkill");
	return true;
}

function dpafterdk_uninstall(){
	return true;
}

function dpafterdk_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "dragonkill":
			require_once('lib/e_rand.php');
			// Formerly one include file per band in modules/arvex/dpafterdk/.
			$dks = (int)$session['user']['dragonkills'];
			if ($dks <= 10) {
				$dp = (int)e_rand(1,(int)get_module_setting("maxdp1","dpafterdk"));
			} elseif ($dks <= 25) {
				$dp = (int)e_rand(10,(int)get_module_setting("maxdp2","dpafterdk"));
			} else {
				$dp = (int)e_rand(15,(int)get_module_setting("maxdp3","dpafterdk"));
			}
			output(" `n`@You also receive `^%s `@donation points for your victory over the dragon!`n", $dp);
			$session['user']['donation']+=$dp;
			break;
		}
	return $args;
}

function dpafterdk_run(){
}
