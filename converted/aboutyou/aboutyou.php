<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function aboutyou_getmoduleinfo(){
	$info = array(
		"name"=>"About Your Site",
		"version"=>"2.0.1",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"allowanonymous"=>true,
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aboutyou/aboutyou.zip",
		"settings"=>array(
			"About You,title",
			"addnav1"=>"What is the Nav heading for 1st link,text|",
			"header1"=>"What is the page header for 1st link,text|",
			"text1"=>"What is the text for 1st link?,textarea|",
			"Do not use \ before $ for red.  It is not necessary.,note",
			"addnav2"=>"What is the Nav heading for 2nd link,text|",
			"header2"=>"What is the page header for 2nd link,text|",
			"text2"=>"What is the text for 2nd link?,textarea|",
			"Do not use \ before $ for red.  It is not necessary.,note",
			"addnav3"=>"What is the Nav heading for 3rd link,text|",
			"header3"=>"What is the page header for 3rd link,text|",
			"text3"=>"What is the text for 3rd link?,textarea|",
			"Do not use \ before $ for red.  It is not necessary.,note",
		),
	);
	return $info;
}
function aboutyou_install(){
	module_addhook("footer-home");
	return true;
}
function aboutyou_uninstall(){
	return true;
}
function aboutyou_dohook($hookname,$args){
	switch($hookname){
		case "footer-home":
			addnav("Other Info");
			if ((string)get_module_setting("addnav1")>"") addnav(array("%s",get_module_setting("addnav1")),"runmodule.php?module=aboutyou&op=1");
			if ((string)get_module_setting("addnav2")>"") addnav(array("%s",get_module_setting("addnav2")),"runmodule.php?module=aboutyou&op=2");
			if ((string)get_module_setting("addnav3")>"") addnav(array("%s",get_module_setting("addnav3")),"runmodule.php?module=aboutyou&op=3");
		break;
	}
	return $args;
}
function aboutyou_run(){
$op = $_GET['op'] ?? '';
// Only pages 1 to 3 exist; anything else shows an empty page, as an unknown op did before.
if (!is_string($op) || !in_array($op, array('1','2','3'), true)) $op = '';
$name = $op === '' ? '' : (string)get_module_setting("header".$op);
page_header("%s",sanitize($name));
output("%s",$op === '' ? '' : (string)get_module_setting("text".$op));
addnav("Login Page","index.php");
page_footer();
}
