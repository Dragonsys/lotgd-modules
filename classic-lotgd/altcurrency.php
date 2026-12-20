<?php
/* 
Alternate Currencies for LoGD v1.1.0
Code revision by Dragon89
Date: 07/07/07
 
Ver 3.0 Change Log:
- Corrected code inconsistencies
- Moved all files from the modules/lib folder to modules/altcurrency folder
- Changed table creation to use synctable function
- All files have been broken down into smaller files to reduce server load
- Added option to restrict purchase of alternate currencies
- Added separate module settings for % find and % bandit encounter in special event
- Added module setting for % bandit take on encount
- Added user pref to enable/disable alt currency display in charstats
- Added hall of fame for types of alt currency that doesn't have a goldval

Notes:
- This module may not function properly if you run LoGD v1.1.1 due to the changes
  in battle-victory and battle-defeat hooks.  If you run v1.1.1, you are on your own.

- Currency that has a goldval > 0 will clear at dragonkill and is lost in battle!
*/

function altcurrency_getmoduleinfo(){
	$prefs = array(
		"Alternate Currency User Preferences,title",
		"user_showinstats"=>"Show Alternate Currency in player stats?,bool|1",
		"moderate"=>"Admin/Moderator Access?,bool|0",
	);
	if (is_module_active("altcurrency")) {	
		if (db_table_exists(db_prefix("altcurrency"))){
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$currencyname = $row['name'];
				$prefs[$currencyname] = $currencyname." quantity.,int|0";
			}
		}
	}
	$info = array(
		"name"=>"Alternate Currencies",
		"version"=>"3.0",
		"author"=>"`#Lonny Luberts code revision by Dragon89",
		"category"=>"General",
		"download"=>"http://www.dragonprime.net/",
		"settings"=>array(
			"Alternate Currencies Module Settings,title",
			"exchange"=>"Allow currency exchange?,bool|1",
			"forestchance"=>"Chance to find currency in Forest,range,0,100,1",
			"banditchance"=>"Chance to encounter bandits in Forest,range,0,100,1",
			"banditperc"=>"Percentage of currency that bandits will take,range,0,100,1",
			"usehof"=>"Enable Hall of Fame?,bool|1",
			"hoflimit"=>"How many players shown in Hall of Fame?,int|25",
			
		),
		"prefs" => $prefs
	);
	return $info;
}

function altcurrency_install(){
	if (!is_module_active('altcurrency')){
		output("`4Installing Alternate Currencies Module.`n");
	}else{
		output("`4Updating Alternate Currencies Module.`n");
	}
	require_once("lib/tabledescriptor.php");
	$altcurrency = array(
	'id'=>array('name'=>'id','type'=>'int unsigned','extra'=>'not null auto_increment'),
	'name'=>array('name'=>'name', 'type'=>'text','extra'=>'not null'),
	'goldval'=>array('name'=>'goldval','type'=>'int(11) unsigned','default'=>'0','extra'=>'not null'),
	'gemval'=>array('name'=>'gemval','type'=>'int(11) unsigned','default'=>'0','extra'=>'not null'),
	'battle'=>array('name'=>'battle','type'=>'int(11) unsigned','default'=>'0','extra'=>'not null'),
	'battlepercent'=>array('name'=>'battlepercent','type'=>'int(11) unsigned','default'=>'0','extra'=>'not null'),
	'findmax'=>array('name'=>'findmax','type'=>'int(11) unsigned','default'=>'0','extra'=>'not null'),
	'exchange'=>array('name'=>'exchange','type'=>'int(11) unsigned','default'=>'0','extra'=>'not null'),
	'allowbuy'=>array('name'=>'allowbuy','type'=>'tinyint(3) unsigned','default'=>'0','extra'=>'not null'),
	'key-PRIMARY'=>array('name'=>'PRIMARY','type'=>'primary key','unique'=>'1','columns'=>'id'));
	synctable(db_prefix('altcurrency'), $altcurrency, true);
	
	//database upgrade
    $sql = db_query("SELECT exchange FROM ".db_prefix("altcurrency")." LIMIT 1");
    if (!$sql)
    	db_query("ALTER TABLE ".db_prefix("altcurrency")." ADD `exchange` int(11) NOT NULL default '0'");
	//install a currency if none installed
	$sql = db_query("SELECT id FROM ".db_prefix("altcurrency")." LIMIT 1");
    $row = mysql_fetch_assoc($sql);
    if (!$row['id'])
    	db_query("INSERT INTO ".db_prefix("altcurrency")." VALUES (1,'Salt',100,1,0,5,5,1,1)");
    
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("dragonkill");
	module_addhook("superuser");
	module_addhook("charstats");
	module_addhook("footer-bank");
	module_addhook("footer-hof");
	module_addeventhook("forest", "return 100;");
	if(is_module_active("cities")) {
		module_addeventhook("travel", "return 20;");
	}
	return true;
}

function altcurrency_uninstall(){
	output("`4Un-Installing Alternate Currencies Module.`n");
	$sql = "DROP TABLE ".db_prefix("altcurrency");
    db_query($sql);
	return true;
}

function altcurrency_dohook($hookname,$args){
	global $session,$badguy;
	require "altcurrency/altcurrency_dohook.php";
	return $args;
}

function altcurrency_runevent($type){
	global $session;
	require "altcurrency/altcurrency_runevent.php";
}

function altcurrency_run(){
	global $session;
	require "modules/altcurrency/altcurrency_run.php";
}
?>