<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/nltoappon.php");
function aboutinfo_getmoduleinfo(){
	$info = array(
		"name"=>"About Page Server Info",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aboutinfo/aboutinfo.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"allow_anonymous"=>1,
		"settings"=>array(
			"Server Info,title",
				"This information shall appear on the about page of the game.,note",
				"Normally you have to edit the about.php itself to put in this info.,note",
				"info"=>"Server Info:,textarea|",
				"To add images use the HTML code for an image with single quote (') for the src attribute.,note",
				"Images must be on this server; the game's Content Security Policy blocks images from other sites and any style attribute or script.,note",
			),
		);
	return $info;
}
function aboutinfo_install(){
	module_addhook("about");
	return true;
}
function aboutinfo_uninstall(){
	return true;
}
function aboutinfo_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "about":
			if (get_module_setting("info") <> "") output_notl("%s",nltoappon(get_module_setting("info")),true);
			break;
		}
	return $args;
}
