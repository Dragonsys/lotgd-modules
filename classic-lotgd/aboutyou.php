<?php
function aboutyou_getmoduleinfo(){
	$info = array(
		"name"=>"About Your Site",
		"version"=>"1.02",
		"author"=>"DaveS",
		"category"=>"Administrative",
		"allowanonymous"=>true,
		"download"=>"",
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
			if (get_module_setting("addnav1")>"") addnav(array("%s",get_module_setting("addnav1")),"runmodule.php?module=aboutyou&op=1");
			if (get_module_setting("addnav2")>"") addnav(array("%s",get_module_setting("addnav2")),"runmodule.php?module=aboutyou&op=2");
			if (get_module_setting("addnav3")>"") addnav(array("%s",get_module_setting("addnav3")),"runmodule.php?module=aboutyou&op=3");
		break;
	}
	return $args;
}
function aboutyou_run(){
$op = httpget('op');
$name=get_module_setting("header".$op);
page_header("%s",sanitize($name));
output("%s",get_module_setting("text".$op));
addnav("Login Page","index.php");
page_footer();
}
?>