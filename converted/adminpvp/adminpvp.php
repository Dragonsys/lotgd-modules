<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function adminpvp_getmoduleinfo(){
	$info = array(
		"name"=>"Admin PvP Immunity",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"PVP",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/adminpvp/adminpvp.zip",
		 "settings"=>array(
					"PvP Admin Immunity - Preferences,title",
					"who"=>"Account IDs of the protected admins (separated by commas),text|",
					),
	);
	return $info;
}

function adminpvp_install(){
	module_addhook_priority("pvpmodifytargets", 100);
	module_addhook("pvpadjust");
	return true;
}

function adminpvp_uninstall(){
	return true;
}

/** The protected account IDs: whole numbers from the setting, anything else in it ignored. */
function adminpvp_protected(){
	$ids = array();
	foreach (explode(",", (string)get_module_setting('who', 'adminpvp')) as $part) {
		$part = trim($part);
		if (preg_match('/\A[1-9][0-9]{0,9}\z/', $part) === 1) $ids[] = (int)$part;
	}
	return $ids;
}

function adminpvp_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "pvpmodifytargets":
		$who = adminpvp_protected();
		if ($who === array()) break;
		foreach ($args as $key=>$row) {
			if (!is_array($row) || !in_array((int)($row['acctid'] ?? 0), $who, true)) continue;
			$args[$key]['invalid'] = 1;
			if (($session['user']['location'] ?? '') != ($row['location'] ?? '')) continue;
			output("`vYou see %s`v sleeping here, laid down in a bed of crimson roses, surrounded by the most delicate women you have ever seen.`nYou are overwhelmed and helpless... you cannot attack...`n`n",$row['name'] ?? '');
			output_notl("`n`0");
		}
	break;
	case "pvpadjust":
		// The game asks this hook for the player's target when the attack starts. The list above already hides a protected
		// admin, but an attack form for one that was asked for earlier must not work either: the game refuses it and
		// changes nothing.
		if (in_array((int)($args['acctid'] ?? 0), adminpvp_protected(), true)) {
			throw new DomainException('This player cannot be attacked.');
		}
	break;
	}
	return $args;
}
