tr<?php
function AnglerNPC_getmoduleinfo(){
	$info = array(
		"name"=>"Anglernpc",
		"version"=>"1.0",
		"author"=>"Simon A. Scherr inspiered by Lonny Luberts's Violet NPC",
		"category"=>"Der kleine Angler",
		"vertxtloc"=>"http://dragonprime.net/users/vokainer",
		"download"=>"http://dragonprime.net/users/vokainer",
		"settings"=>array(
			"Anglernpc,title",
			"npcloc"=>"Where does Der kleine Angler Hang Out?,location|".getsetting("villagename", LOCATION_FIELDS),
			"howmuch"=>"How much does Der kleine Angler say?,enum,1500,A Lot,2000,Quite a Bit,2500,Less,3000,Seldom",
			"comment1"=>"Custom commentary 1,text|Muahahaha.",
			"comment2"=>"Custom commentary 2,text|Stupid guys.",
			"comment3"=>"Custom commentary 3,text|Hey who is this stupid person with the black hair.",
			"npcid"=>"NPC User id,int",
			"sex"=>"NPC Sex,enum,1,Female,0,Male",
			"name"=>"NPC Name,text|`%Der kleine `5Angler",
		),
	);
		return $info;
}                      
                     
 //This script is nearly completely by Lonny Luberts's Violetnpc

function AnglerNPC_install(){
	$password=$_POST['pw'];
	if (!is_module_active('Anglernpc')){
		output("`4Installing Der kleine Angler NPC Character.`n");
		if ($password){
		$sqlz = "INSERT INTO ".db_prefix("accounts")." (login,name,sex,specialty,level,defense,attack,alive,laston,hitpoints,maxhitpoints,gems,password,emailvalidation,title,weapon,armor,race) VALUES ('Der kleine Angler','`@Der kleine `2Angler','1','1','15','1000','1000','1','".date("Y-m-d H:i:s")."','1000','1000','10','".md5(md5("$password"))."','','`%Der kleine','`#Ale Mug','`!Bar Tray','Human')";
		db_query($sqlz);
			if (db_affected_rows(LINK)>0){
				output("`2Installed Angler!`n");
			}else{
				output("`4Angler install failed!`n");
			}
			db_free_result($resultz);
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'Der kleine Angler'";
			$resultz = db_query($sqlz);
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
				set_module_setting("npcid",$rowz['acctid']);
				output("`2Set Accout ID for Angler to ".$rowz['acctid'].".`n");
			}else{
				output("`4Failed to Set Account ID for Angler!`n");
			}
			db_free_result($resultz);
		}else{
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'Der kleine Angler'";
			$resultz = db_query($sqlz);
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
			}else{
				output("Angler's Login will be Der kleine Angler.`n");
				output("What would you like the password for Der kleine Angler's account to be?`n");
				$linkcode="<form action='modules.php?op=install&module=Anglernpc' method='POST'>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"text\" name=\"pw\" size=\"37\"></p>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
				output("%s",$linkcode,true);
				$linkcode="</form>";
				output("%s",$linkcode,true);
				addnav("","modules.php?op=install&module=Anglernpc");
			}
			db_free_result($resultz);
		}
	}else{
		output("`4Updating Der kleine Angler NPC.`n");
	}
	if (is_module_active('whoshere')){
		set_module_pref('playerloc',"village.php",'whoshere',get_module_setting('npcid'));
	}
	module_addhook("village");
	return true;
}

function AnglerNPC_uninstall(){
	output("`4Un-Installing Der kleine Angler NPC.`n");
	$sqlz = "DELETE FROM ".db_prefix("accounts")." where acctid='".get_module_setting('npcid')."'";
	db_query($sqlz);
	output("Der kleine Angler NPC deleted.`n");
	return true;
}

function AnglerNPC_dohook($hookname,$args){
	global $session;
	if (get_module_setting('lastupdate') < date("Y-m-d H:i:s")){
		require_once("modules/Angler/npclib.php");
		AnglerNPC_update();
	}
	if (get_module_setting('npcloc') == $session['user']['location'] AND e_rand(1,get_module_setting('howmuch')) < 21){
		require_once("modules/Angler/npclib.php");
		AnglerNPC_comment();
	}
	return $args;
}
?>