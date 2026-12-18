<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//6 potions of different color mix for effects
//either will blow up or Create a cool buff
//settings and prefs for the module are dynamic no info arrays needed for most

function secretlab_getmoduleinfo(){
	$info = array(
		"name"=>"Secret Laboratory",
		"version"=>"3.1.0",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/secretlab/secretlab.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
	);
	return $info;
}

function secretlab_install(){
	if (!is_module_active('secretlab')){
		output("`4Installing Secret Laboratory Module.`n");
	}else{
		output("`4Updating Secret Laboratory Module.`n");
	}
	module_addeventhook("forest", "return 100;");
	module_addhook("scene");
	return true;
}

function secretlab_uninstall(){
	output("`4Un-Installing Secret Laboratory Module.`n");
	return true;
}

function secretlab_dohook($hookname,$args){
	if ($hookname === "scene") {
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'secretlab') {
			$args['file'] = 'assets/secretlab/scene.webp';
			$args['alt'] = translate_inline("Forest: Secret Laboratory");
		}
		return $args;
	}
	//just left this here for no good reason
	return $args;
}

function secretlab_runevent($type){
	output("`#While wandering the forest you stumble upon a small brick building.`n");
	output("`#What would you like to do enter or continue on your way?");
	addnav("Continue On","forest.php");
	addnav("Enter","runmodule.php?module=secretlab");
}

function secretlab_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "secretlab"){
			require_once("modules/lib/secretlab_func.php");
			include("modules/lib/secretlab.php");
		}
	}
}
