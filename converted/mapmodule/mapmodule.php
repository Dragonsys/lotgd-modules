<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");

function mapmodule_getmoduleinfo(){
	$info=array(
		"name"=>"Map",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mapmodule/mapmodule.zip",
		"author"=>"Matthew Crouse<br>Converted by Eric Baugh",
		"category"=>"General",
		"allowanonymous"=>1,
		"settings"=>array(
			"Map Settings,title",
			"pagetitle"=>"Page Title.,text|Layout of the Land",
			"linktext"=>"Link Display.,text|View the Land",
			"mapimage"=>"Path to map image on this site (for example assets/maps/world.png).,text|",
			),
	);
return $info;
}

function mapmodule_install(){
	module_addhook("village");
	module_addhook("index");
	module_addhook("scene");
	return true;
}

function mapmodule_uninstall(){
	return true;
}

function mapmodule_dohook($hookname,$args){
	switch($hookname){

	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'mapmodule') {
			$args['file'] = 'assets/mapmodule/scene.webp';
			$args['alt'] = translate_inline("Village: Map");
		}
		break;

	case "village":
		addnav($args["othernav"] ?? "Other");
		addnav((string)get_module_setting("linktext"),"runmodule.php?module=mapmodule&op=image");
	break;
	
	case "index":
		addnav((string)get_module_setting("linktext"),"runmodule.php?module=mapmodule&op=image");
	break;
	}
	return $args;
}

function mapmodule_run(){
	global $session;
	$title = (string)get_module_setting("pagetitle");
	$map = trim((string)get_module_setting("mapimage"));
	page_header("$title");
	$op=httpget("op");
	if ($op == "image"){
		// The old default was a sentence asking the administrator to set the image: it is not a path.
		if ($map === "" || str_starts_with($map, "Please Notify")) {
			output("`7The map has not been set up yet. The administrator still has to set the path of its image in the module's settings.`0`n");
		} else {
			rawoutput("<img src=\"" . htmlspecialchars($map, ENT_QUOTES, 'UTF-8') . "\" alt=\"" . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "\">");
		}
	}
	if ($session['user']['loggedin']) {
		addnav("Return to the Village","village.php");
	}else{
		addnav("Login Page","index.php");
	}
	page_footer();
}
