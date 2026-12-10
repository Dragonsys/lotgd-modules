<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function creaturestats_getmoduleinfo(){
	$info = array(
		"name"=>"Modify Creature Stats",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creaturestats/creaturestats.zip",
		"prefs-creatures"=>array(
			"Modify Creature Stats,title",
			"Please note: It is very very easy to make a creature which is too hard or gives too much reward. Please be VERY VERY careful in how you change things. Also -- at low levels even one or two points can be a major change.  Think about the game balance.,note",
			"These are flat adds (or subs for negatives) not multipliers,note",
			"addhit"=>"Add how many hit points?,int|0",
			"addatk"=>"Add how much attack?,int|0",
			"adddef"=>"Add how much defense?,int|0",
			"addgold"=>"Add how much gold?,int|0",
			"If you specify 250 for the gemchance then killing this creature will give 2 gems and 50% (plus the normal chance) of finding a third gem. On Resurrection the gem chance has no effect,note",
			"addgem"=>"Add how much chance to finding a gem from this creature?,int|0",
		),
	);
	return $info;
}

function creaturestats_install(){
	module_addhook("creatureencounter");
	module_addhook("alter-gemchance");
	return true;
}

function creaturestats_uninstall(){
	return true;
}

function creaturestats_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "creatureencounter":
		if (!isset($args['creatureid'])) break;
		$args['creaturegold'] = (int)($args['creaturegold'] ?? 0) +
			(int)get_module_objpref("creatures",  $args['creatureid'], "addgold", "creaturestats");
		if ($args['creaturegold'] < 0) $args['creaturegold'] = 0;
		$args['creaturehealth'] = (int)($args['creaturehealth'] ?? 0) +
			(int)get_module_objpref("creatures",  $args['creatureid'], "addhit", "creaturestats");
		if ($args['creaturehealth'] < 1) $args['creaturehealth'] = 1;
		$args['creatureattack'] = (int)($args['creatureattack'] ?? 0) +
			(int)get_module_objpref("creatures",  $args['creatureid'], "addatk", "creaturestats");
		if ($args['creatureattack'] < 1) $args['creatureattack'] = 1;
		$args['creaturedefense'] = (int)($args['creaturedefense'] ?? 0) +
			(int)get_module_objpref("creatures",  $args['creatureid'], "adddef", "creaturestats");
		if ($args['creaturedefense'] < 1) $args['creaturedefense'] = 1;
		break;
	case "alter-gemchance":
		// Resurrection (like stock 1.1.x) passes only "chance" here, so this part never applies.
		if (($args['type'] ?? '') != "forest") break;
		if (!isset($args['creatureid'])) break;
		$args['chance'] = (int)$args['chance'] +
			(int)get_module_objpref("creatures", $args['creatureid'], "addgem", "creaturestats");
		if ($args['chance'] < 0) $args['chance'] = 0;
		break;
	}
	return $args;
}

function creaturestats_run(){
}
