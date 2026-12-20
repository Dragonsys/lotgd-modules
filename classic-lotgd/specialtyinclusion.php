<?php
function specialtyinclusion_getmoduleinfo(){
	$info = array(
		"name"=>"Specialtyinclusion for v1.11",
		"author"=>"Christian Rutsch",
		"description"=>"Includes usage and skill points in the main user editor view.",
		"version"=>"1.0",
		"category"=>"Administrative",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1260",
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
			$acctid = $args['user']['acctid'];
			$post = httpallpost();
			// SET USAGES IF SENT VIA POST
			foreach($post as $key=>$val) {
				if (strncmp($key, 'specialty-', 10) == 0) {
					$arr = explode("-", $key);
					if (get_module_pref($arr[2], $arr[1], $acctid) != $val) {
						set_module_pref($arr[2], $val, $arr[1], $acctid);
					}
				}
			}
			// CREATE FIELDS FOR USER EDITOR
			array_push($args['userinfo'], "Specialty points,title");
			$specialtynames = modulehook("specialtynames", array());
			$specialtymodules = modulehook("specialtymodules", array());
			foreach($specialtymodules as $spec=>$modulename) {
				$skill = "specialty-$modulename-skill";
				$uses = "specialty-$modulename-uses";
				$args['userinfo'][$skill]	= sprintf_translate("Skill points in %s:,int", $specialtynames[$spec]);
				$args['user'][$skill]		= get_module_pref("skill", $modulename, $acctid);
				$args['userinfo'][$uses]	= sprintf_translate("Uses in %s:,int", $specialtynames[$spec]);
				$args['user'][$uses]		= get_module_pref("uses", $modulename, $acctid);
			}
		break;
	}
	return $args;
}
?>