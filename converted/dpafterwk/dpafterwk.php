<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function dpafterwk_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Fight DonationPoints",
		"author"=>"Daisuke<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dpafterwk/dpafterwk.zip",
		"settings"=>array(
		"Forest Fight DonationPoints - Settings,title",
			"dp"=>"Donation points for a perfect forest fight,range,1,15,1|1",
		),
		"prefs"=>array(
			"Forest Fight DonationPoints - Preferences,title",
			"thrill"=>"The last forest search was a thrill search,viewonly|0",
		),
	);
	return $info;
}

function dpafterwk_install(){
	module_addhook("forestsearch");
	module_addhook("battle-victory");
	return true;
}

function dpafterwk_uninstall(){
	return true;
}

function dpafterwk_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "forestsearch":
			// The search type is only on the search request itself; later fight rounds carry none, so remember it.
			set_module_pref("thrill", httpget('type') == "thrill" ? 1 : 0);
			break;
		case "battle-victory":
			// A foe from another kind of battle may carry no diddamage; 1.1.2 read the missing key as "no damage".
			if (($args['type'] ?? '') == "forest" && (int)get_module_pref("thrill") == 1 && ($args['diddamage'] ?? 0) != 1) {
				$dp = (int)get_module_setting("dp","dpafterwk");
				output("`n`&You receive %s donation points!`n",$dp);
				$session['user']['donation']+=$dp;
			}
			break;
		}
	return $args;
}

function dpafterwk_run(){
}
