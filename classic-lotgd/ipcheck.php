<?php

function ipcheck_getmoduleinfo(){
	$info = array(
		"name"=>"ipcheck",
		"version"=>"0.8",
		"author"=>"Rapsoel",
		"category"=>"Administrative",
		"download"=>"http://drachental.eu",
		"settings"=>array(
			"ipcheck - Einstellungen,title",
			"maxid"=>"Bis zu welcher UserID soll überprüft werden?,text|50",
		),
		"prefs"=>array(
			"allowed"=>"Darf dieser User auf das Modul zugreifen? (nur bei Grottenzugang),bool|0",
		),
	);
	
	return $info;
}

function ipcheck_install(){
	module_addhook("superuser");
	set_module_pref("allowed","1");
	return true;
}

function ipcheck_uninstall(){
	return true;
}

function ipcheck_dohook($hookname,$args){
	switch($hookname){
	case "superuser":
		global $session;
		if ((get_module_pref("allowed")) == "1"){
		addnav("Actions");
		addnav("Nach Multiaccounts suchen","runmodule.php?module=ipcheck");
		}
		break;
	}
	return $args;
}


function ipcheck_run(){
	global $session;
	page_header("Multiaccounts suchen");
	$search_id= 1;
	output("`bID: Name: &nbsp; &nbsp; &nbsp; &nbsp; Letzte IP: &nbsp; &nbsp; &nbsp; &nbsp; evtl. IP gleich mit:`b`n`n",true);
	while ($search_id <= (get_module_setting("maxid"))){
		$sql= "SELECT acctid, name, lastip from ".db_prefix("accounts")." WHERE acctid = $search_id";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$resid = ($row['acctid']);
		$resname = ($row['name']);
		$resip = ($row['lastip']);
		$sql = "SELECT name from ".db_prefix("accounts")." WHERE acctid <> $search_id AND lastip = '$resip'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$multi = ($row['name']);
		output("`^%s %s %s `b`$%s`b`n",$resid,$resname,$resip,$multi);
		$search_id = ($search_id + 1);
		}
		addnav("Zurück","superuser.php");
	page_footer();
		
}
?>
