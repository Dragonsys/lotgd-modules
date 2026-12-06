<?php

function rulesaccept_getmoduleinfo(){
	$info = array(
		"name"=>"Rules Accept",
		"author"=>"Seekey",
		"category"=>"Administrative",
		"version"=>"1.0",
		"download"=>"",
		"requires"=>array(
			"creationaddon"=>"3.0.1|By Billie Kennedy",
		),
		
		"settings"=>array(
			"rulesaccept"=>"Users have to accept the rules?,bool|1",
		),
		"prefs"=>array(
			"accepted"=>"Has this user accepted the rules?,bool|0",
		)
	);
	return $info;
}
function rulesaccept_install(){
	module_addhook("village");
	return true;
}
function rulesaccept_uninstall(){
	return true;
}
function rulesaccept_dohook($hookname,$args){
	global $session;
			$accepted= get_module_pref("accepted");
			$raccept= get_module_setting("rulesaccept");
	switch ($hookname) {
        case "village":
			if ($raccept == 1 && $accepted == 0){
			redirect("runmodule.php?module=rulesaccept&op=rules&id=$id");
			}
		break;
		}
	return $args;
}
function rulesaccept_run(){
	global $session;
    $op = httpget('op');
	$act = httpget('act');
    $id = httpget('id');
	$sql = "SELECT name,acctid FROM ".db_prefix("accounts")." WHERE acctid='$id'";
	$res = db_query($sql);
	$row = db_fetch_assoc($res);
	$name = $row['name'];
	$id= $row['acctid'];
    switch ($op){
	case "rules":
		page_header("");
		rawoutput("<font size ='+1'>");
		output("`c`n`n`\$Before you can play, you have to accept the rules. Follow the link to accept the rules of this realm.`n`n`c");
		rawoutput("</font>");
		addnav("Accept rules","runmodule.php?module=rulesaccept&op=accept");
		addnav("R?Read the Rules", "runmodule.php?module=creationaddon&op=terms",false,true);
		addnav("E?Preferences","prefs.php");
		break;
	case "accept":
	    page_header("Accept the rules!");
    	rawoutput("<big>");
		$sql = "UPDATE " . db_prefix("accounts") . " SET allowednavs='',output=\"\" WHERE acctid='$id'";
		db_query($sql);
   		set_module_pref("accepted",1);
		output("`c`n`n`\$You have succesfully accepted the rules of this realm. We wish you lots of fun on our Server.`n`n`c");
		rawoutput("</big>");
		villagenav();
	break;
	}
page_footer();	
}
?>