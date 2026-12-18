<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// mod for quick fights in the wood
/*please visit dragonprime.net, I also share German translation, the name there is Nightborn*/
/*fight log copied from battle.php*/
/*
v1.01 added a cap as a setting
v1.02 moved it to pvpmodify targets with a text :) much better, no more changes to core pvp.php
v1.03 removed the unnecessary sql queries and also a major bug ... the location "real one" is not grabbable from here... I can only block, not notify
v1.04 summarized the notification who is sleeping here but not attackable...to make it easier and not have dozens of lines when many people are here.
v1.05 optionally have a percentage as a minimum limit, not only a hard number.
*/

function pvpbalance_getmoduleinfo(){
	$info = array(
		"name"=>"PvP Balancing based on DKs",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0, idea from XChrisX`0<br>Converted by Eric Baugh",
		"category"=>"PVP",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpbalance/pvpbalance.zip",
		 "settings"=>array(
							"PvP Balance - Preferences,title",
							"adjustment"=>"1. Attacked Player can be how many Dks lower than attacker,floatrange,1,100,1|5",
							"adjustmentup"=>"2. Attacked Player can be how many Dks higher than attacker,floatrange,1,100,1|10",
							"Now if you want to have it turned on or not,note",
							"attacklower"=>"Is option 1 active?,bool|1",
							"attackhigher"=>"Is option 2 active?,bool|0",
							"Note: the following settings add to the settings above. They are a minimum and below settings add if the range would extend due to them,note",
							"relativedown"=>"Do you want to have the player attack people x % lower in DKs than him?,bool|1",
							"relativitydown"=>"How many percent can he have less kills (rounded up),floatrange,1,100,1|15",
							"relativeup"=>"Do you want to have the player attack people x % higher in DKs than him?,bool|0",
							"relativityup"=>"How many percent can he have more kills (rounded up),floatrange,1,100,1|15",
							),

	);
	return $info;
}

function pvpbalance_install(){
	module_addhook_priority("pvpmodifytargets", 100);
	module_addhook("pvpadjust");
	return true;
}

function pvpbalance_uninstall(){
	return true;
}

/** How many dragon kills lower and higher than the signed-in player a target may have: array(lower, higher). */
function pvpbalance_limits(){
	global $session;
	$mine = (int)($session['user']['dragonkills'] ?? 0);
	$adjust = (float)get_module_setting("adjustment", "pvpbalance");
	$adjusthigher = (float)get_module_setting("adjustmentup", "pvpbalance");
	if (get_module_setting("relativedown", "pvpbalance")) {
		$relative = ceil($mine * (float)get_module_setting("relativitydown", "pvpbalance") / 100 + 0.5);
		if ($adjust < $relative) $adjust = $relative;
	}
	if (get_module_setting("relativeup", "pvpbalance")) {
		$relative = ceil($mine * (float)get_module_setting("relativityup", "pvpbalance") / 100 + 0.5);
		if ($adjusthigher < $relative) $adjusthigher = $relative;
	}
	return array($adjust, $adjusthigher);
}

/** Why a target with $dks dragon kills is out of range for the signed-in player: 'low', 'high' or '' when in range. */
function pvpbalance_reason($dks){
	global $session;
	$mine = (int)($session['user']['dragonkills'] ?? 0);
	list($adjust, $adjusthigher) = pvpbalance_limits();
	if (get_module_setting("attacklower", "pvpbalance") && ($dks + $adjust) < $mine) return 'low';
	if (get_module_setting("attackhigher", "pvpbalance") && $dks > ($mine + $adjusthigher)) return 'high';
	return '';
}

function pvpbalance_dohook($hookname,$args){
	global $session;
	switch ($hookname)
	{
	case "pvpmodifytargets":
		$lownames=array();
		$highnames=array();
		foreach ($args as $key=>$row) {
			if (!is_array($row)) continue;
			$why = pvpbalance_reason((int)($row['dragonkills'] ?? 0));
			if ($why === '') continue;
			$args[$key]['invalid'] = 1;
			if (($session['user']['location'] ?? '') != ($row['location'] ?? '')) continue;
			if ($why === 'low') array_push($lownames,(string)($row['name'] ?? ''));
			else array_push($highnames,(string)($row['name'] ?? ''));
		}
		if (count($lownames)>0) {
			$out=implode("`4,",$lownames);
			if (count($lownames)==1) $count=translate_inline("a young foe");
				else $count=translate_inline("young foes");
			output("`4You see %s`4 sleeping here, yet you dare not to attack such %s.",$out,$count);
			output_notl("`n`0");
		}
		if (count($highnames)>0) {
			$out=implode("`4,",$highnames);
			if (count($highnames)==1) $count=translate_inline("a frightening foe");
				else $count=translate_inline("frightening foes");
			output("`4You see %s`4 sleeping here, yet you dare not to attack such %s.",$out,$count);
			output_notl("`n`0");
		}
	break;
	case "pvpadjust":
		// The game asks this hook for the player's target when the attack starts. The list above already leaves a target out
		// of range off, but an attack form asked for earlier (or after the player's dragon kills changed) must not work
		// either: the game refuses it and changes nothing.
		if (pvpbalance_reason((int)($args['dragonkills'] ?? 0)) !== '') {
			throw new DomainException('This player is out of range.');
		}
	break;
	}
	return $args;
}
