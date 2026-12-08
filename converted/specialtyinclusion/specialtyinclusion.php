<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function specialtyinclusion_getmoduleinfo(){
	$info = array(
		"name"=>"Specialtyinclusion for v1.11",
		"author"=>"Christian Rutsch<br>Converted by Eric Baugh",
		"description"=>"Includes usage and skill points in the main user editor view.",
		"version"=>"2.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/specialtyinclusion/specialtyinclusion.zip",
	);
	return $info;
}

function specialtyinclusion_install(){
	module_addhook("modifyuserview");
	return true;
}

function specialtyinclusion_uninstall(){
	return true;
}

function specialtyinclusion_dohook($hookname, $args){
	global $session;
	switch($hookname) {
		case "modifyuserview":
			$acctid = (int)($args['user']['acctid'] ?? 0);
			// Resurrection: the user editor's save refuses any field it does not know, so the
			// specialty fields are shown read-only and nothing is saved from here. Change the
			// points on each specialty module's own prefs page in the user editor.
			// CREATE FIELDS FOR USER EDITOR
			array_push($args['userinfo'], "Specialty points,title");
			$specialtynames = modulehook("specialtynames", array());
			$specialtymodules = modulehook("specialtymodules", array());
			foreach($specialtymodules as $spec=>$modulename) {
				$skill = "specialty-$modulename-skill";
				$uses = "specialty-$modulename-uses";
				$name = (string)($specialtynames[$spec] ?? $modulename);
				$args['userinfo'][$skill]	= sprintf_translate("Skill points in %s:,viewonly", $name);
				$args['user'][$skill]		= get_module_pref("skill", $modulename, $acctid);
				$args['userinfo'][$uses]	= sprintf_translate("Uses in %s:,viewonly", $name);
				$args['user'][$uses]		= get_module_pref("uses", $modulename, $acctid);
			}
		break;
	}
	return $args;
}
