<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function pqcasino_getmoduleinfo(){
	$info = array(
		"name"=>"Casino",
		"version"=>"3.1.0",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pqcasino/pqcasino.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"settings"=>array(
			"Casino Module Settings,title",
			"casinoloc"=>"Where does the Casino appear,string|".getsetting("villagename", LOCATION_FIELDS),
			"bet1"=>"Hi-Low bet amount 1,int|25",
			"bet2"=>"Hi-Low bet amount 2,int|50",
			"bet3"=>"Hi-Low bet amount 3,int|75",
			"bet4"=>"Hi-Low bet amount 4,int|100",
		),
	);
	return $info;
}

function pqcasino_install(){
	if (!is_module_active('pqcasino')){
		output("`4Installing Casino Module.`n");
	}else{
		output("`4Updating Casino Module.`n");
	}
	module_addhook("village");
	module_addhook("scene");
	return true;
}

function pqcasino_uninstall(){
	output("`4Un-Installing Casino Module.`n");
	return true;
}

function pqcasino_dohook($hookname,$args){
	if ($hookname === "scene") {
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'pqcasino') {
			$args['file'] = 'assets/pqcasino/scene.webp';
			$args['alt'] = translate_inline("Village: Casino");
		}
		return $args;
	}
	global $session;
	$town=$session['user']['location'];
			if ($session['user']['location'] == get_module_setting("casinoloc")){
			tlschema($args['schemas']['tavernnav']);
    		addnav($args['tavernnav']);
    		tlschema();
			addnav(array("%s Casino",$town),"runmodule.php?module=pqcasino");
			}
	return $args;
}

function pqcasino_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "pqcasino"){
			include("modules/lib/pqcasino.php");
		}
	}
}
