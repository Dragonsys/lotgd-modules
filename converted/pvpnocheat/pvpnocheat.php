<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// This module prevents players to see others with the same
// uniqueid or IP address for PvP
// Version info
// 1.0 initial release
// 1.1 fixed debuglog
// 1.2 rewrite target identity

function pvpnocheat_getmoduleinfo(){
	$info = array(
		"name"=>"PvP NoCheat",
		"version"=>"2.0.1",
		"author"=>"Daniel Kalchev<br>Converted by Eric Baugh",
		"category"=>"PVP",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpnocheat/pvpnocheat.zip",
		"settings"=>array(
			"PvP No Cheat Settings,title",
			"sameid"=>"Hide same ID players?,bool|1",
			"sameidmsg"=>"Messages to show if same ID players were found?,text|`4You see %s clones of yourself sleeping here, sharing your ID.`n`0",
			"showsameidmsg"=>"Show message to same ID message?,bool|1",
			"Note: The messages can contain %s to indicate the number of clones found,note",
			"sameip"=>"Hide same IP players?,bool|1",
			"sameipmsg"=>"Messages to show if same IP players were found?,text|`4You see %s clones of yourself sleeping here, sharing your IP.`n`0",
			"showsameipmsg"=>"Show message to same IP message?,bool|1",
		),
	);
	return $info;
}

function pvpnocheat_install(){
	module_addhook("pvpmodifytargets");
	module_addhook("pvpadjust");
	return true;
}

function pvpnocheat_uninstall(){
	return true;
}

/**
 * How the accounts $ids (whole numbers) relate to the signed-in player: acctid => array('id'=>bool, 'ip'=>bool), true where
 * the account has the same browser ID (uniqueid) or the same last IP address. An empty value never counts as the same.
 * Only the yes/no answers leave this function; the IDs and addresses themselves are never shown to anyone.
 */
function pvpnocheat_matches($ids){
	global $session;
	$out = array();
	$ids = array_values(array_unique(array_filter(array_map('intval', $ids), function ($id) { return $id > 0; })));
	if ($ids === array()) return $out;
	$myid = (string)($session['user']['uniqueid'] ?? '');
	$myip = (string)($session['user']['lastip'] ?? '');
	$marks = implode(",", array_fill(0, count($ids), "?"));
	$rows = db_query("SELECT acctid,uniqueid,lastip FROM ".db_prefix('accounts')." WHERE acctid IN ($marks)", true, $ids);
	foreach ($rows as $sleeper) {
		$sid = (string)($sleeper['uniqueid'] ?? '');
		$sip = (string)($sleeper['lastip'] ?? '');
		$out[(int)$sleeper['acctid']] = array('id'=>($sid !== '' && $sid === $myid), 'ip'=>($sip !== '' && $sip === $myip));
	}
	return $out;
}

/** The message of a setting with its %s replaced by the number found (an odd % in the text cannot stop the page). */
function pvpnocheat_message($setting, $count){
	return str_replace("%s", (string)(int)$count, (string)get_module_setting($setting, "pvpnocheat"));
}

function pvpnocheat_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "pvpmodifytargets":
		$sameid=get_module_setting("sameid", "pvpnocheat");
		$sameip=get_module_setting("sameip", "pvpnocheat");
		$sameidnames=0;
		$sameipnames=0;
		if (!$sameid && !$sameip) break;
		$ids = array();
		foreach ($args as $row) if (is_array($row)) $ids[] = (int)($row['acctid'] ?? 0);
		$found = pvpnocheat_matches($ids);
		foreach ($args as $key=>$row) {
			if (!is_array($row)) continue;
			$sleeper = $found[(int)($row['acctid'] ?? 0)] ?? null;
			if ($sleeper === null) continue;
			$here = (($session['user']['location'] ?? '') == ($row['location'] ?? ''));

			if ($sleeper['id'] && $sameid) {
				$args[$key]['invalid'] = 1;
				if ($here) $sameidnames++;
			}
			if ($sleeper['ip'] && $sameip) {
				$args[$key]['invalid'] = 1;
				if ($here) $sameipnames++;
			}
		}
		if ($sameidnames>0) {
			if (get_module_setting('showsameidmsg', "pvpnocheat"))
				output_notl("%s", pvpnocheat_message('sameidmsg', $sameidnames));
			debuglog("had $sameidnames instances in the field with the same ID");
		}
		if ($sameipnames>0) {
			if (get_module_setting('showsameipmsg', "pvpnocheat"))
				output_notl("%s", pvpnocheat_message('sameipmsg', $sameipnames));
			debuglog("had $sameipnames instances in the field with the same IP address");
		}
		break;
	case "pvpadjust":
		// The game asks this hook for the player's target when the attack starts. The list above already hides a player
		// who shares the attacker's ID or address, but an attack form asked for earlier must not work either: the game
		// refuses it and changes nothing.
		$found = pvpnocheat_matches(array((int)($args['acctid'] ?? 0)));
		$sleeper = $found[(int)($args['acctid'] ?? 0)] ?? null;
		if ($sleeper !== null && (($sleeper['id'] && get_module_setting("sameid", "pvpnocheat")) || ($sleeper['ip'] && get_module_setting("sameip", "pvpnocheat")))) {
			throw new DomainException('This player cannot be attacked.');
		}
		break;
	}
	return $args;
}
