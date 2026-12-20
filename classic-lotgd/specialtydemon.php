<?php
//addnews ready
// mail ready
// translator ready

function specialtydemon_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Unholy Powers",
		"author" => "Christian Rutsch<br>Text: Feliks Templin",
		"version" => "1.0",
		"download" => "http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1131",
		"category" => "Specialties",
		"settings" => array(
			"Specialty - Demon Settings,title",
			"mindk" => "Dragonkills required to choose this ,int|15",
		),
		"prefs" => array(
			"Specialty - Unholy Powers User Prefs,title",
			"skill"=>"Skill points in Demon,int|0",
			"uses"=>"Uses of Demon allowed,int|0",
		),
	);
	return $info;
}

function specialtydemon_install(){
	require("modules/specialtydemon/install.php");
	return true;
}

function specialtydemon_uninstall(){
	return true;
}

function specialtydemon_dohook($hookname,$args){
	require("modules/specialtydemon/dohook.php");
	return $args;
}

function specialtydemon_run(){
}
?>