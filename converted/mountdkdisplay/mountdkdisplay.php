<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function mountdkdisplay_getmoduleinfo(){
	$info = array(
		"name"=>"Mount DK and ID Display for Mount Editor",
		"version"=>"2.0.1",
		"author"=>"Iori and Kickme<br>Converted by Eric Baugh",
		"category"=>"Mounts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mountdkdisplay/mountdkdisplay.zip",
		"settings"=>array(
			"Mount DK and ID Displayer for the Mount Editor - Settings,title",
			"booldk"=>"Display Mount DK requirement?,bool|1",
			"boolid"=>"Display Mount ID?,bool|1",
		),
	);
	return $info;
}

function mountdkdisplay_install(){
	module_addhook("mountfeatures");
	return true;
}

function mountdkdisplay_uninstall(){
	return true;
}

function mountdkdisplay_dohook($hookname,$args){
	switch($hookname) {
	case "mountfeatures":
		if (get_module_setting("booldk")) {
			$mount = getmount($args['id'] ?? 0);
			$dk = $mount['mountdkcost'] ?? '';
			$args['features']['DK']=$dk;
		}
		if (get_module_setting("boolid")) {
			$mount = getmount($args['id'] ?? 0);
			$id = $mount['mountid'] ?? '';
			$args['features']['ID']=$id;
		}
		break;
	}
	return $args;
}

function mountdkdisplay_run(){
}
