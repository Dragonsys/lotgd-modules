<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/***********************************888888*************
  Dragon Kills and Registered Users
  LotGD 1.0.0+
  Coded By: Dragon89  Date: 07/30/06
  
  This will place a small blurb on the index page
  with the total dk's and register users for the site
/*****************************************888888*******/

function dkreguser_getmoduleinfo(){
	$info = array(
		"name"=>"DragonKills & Reg Users",
		"author"=>"Dragon89<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dkreguser/dkreguser.zip",
		"settings"=>array(
			"DragonKills & Reg Users Settings,title",
			"showdks"=>"Show dragonkills on index,bool|1",
            "showreg"=>"Show registered players on index,bool|1",
	    ),
	);
	return $info;
}
function dkreguser_install(){
	module_addhook("index");
	return true;
}
function dkreguser_uninstall(){
	return true;
}
function dkreguser_dohook($hookname,$args){
	switch($hookname){
		case "index":
		if(get_module_setting("showdks") == TRUE){
            $sql = db_query("SELECT SUM(dragonkills) as dkcount FROM ".db_prefix("accounts"));
            $row = db_fetch_assoc($sql);
			$dkcount = (int)($row['dkcount'] ?? 0);
			if($dkcount > 0) {
                output("`&There are a total of `%%s`& Dragonkills to date.`0`n", number_format($dkcount));
			} else {
				output("`&There are no Dragonkills in this realm.`0`n");
			}
		}
		if(get_module_setting("showreg") == TRUE){
            $sql1 = db_query("SELECT COUNT(acctid) as regcount FROM ".db_prefix("accounts"));
            $row1 = db_fetch_assoc($sql1);
			$regcount = (int)($row1['regcount'] ?? 0);
            output("`&There are a total of `%%s`& registered players in the realm.`0`n", number_format($regcount));
		}
        break;
	}
	return $args;
}
function dkreguser_run(){
}
