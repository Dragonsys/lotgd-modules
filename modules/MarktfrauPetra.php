<?php
function MarktfrauPetra_getmoduleinfo(){
	$info = array(
		"name"=>"Marktfrau Petra",
		"version"=>"1.0",
		"author"=>"Simon A. Scherr inspiered by Lonny Luberts's Violet NPC",
		"category"=>"NPCs",
		"vertxtloc"=>"http://dragonprime.net/users/vokainer",
		"download"=>"http://dragonprime.net/users/vokainer/Marktfraupetra.rar",
		"settings"=>array(
			"NPC Characters - Petra Module Settings,title",
			"npcloc"=>"Where does Petra Hang Out?,location|".getsetting("villagename", LOCATION_FIELDS),
			"howmuch"=>"How much does Petra say?,enum,1500,A Lot,2000,Quite a Bit,2500,Less,3000,Seldom",
			"comment1"=>"Custom commentary 1,text|A Marktfrau's Work is never done.",
			"comment2"=>"Custom commentary 2,text|Come over to the Inn... I will get you a refreshment.",
			"comment3"=>"Custom commentary 3,text|So many warriors - so little time.",
			"npcid"=>"NPC User id,int",
			"sex"=>"NPC Sex,enum,1,Female,0,Male",
			"name"=>"NPC Name,text|`%Marktfrau `5Petra",
		),
	);
		return $info;
}                      
                     
 //This script is nearly completely by Lonny Luberts's Violetnpc

function MarktfrauPetra_install(){
	$password=$_POST['pw'];
	if (!is_module_active('MarktfrauPetra')){
		output("`4Installing NPC Characters - Petra Module.`n");
		if ($password){
		$sqlz = "INSERT INTO ".db_prefix("accounts")." (login,name,sex,specialty,level,defense,attack,alive,laston,hitpoints,maxhitpoints,gems,password,emailvalidation,title,weapon,armor,race) VALUES ('MarktfrauPetra','`%Marktfrau `5Petra','1','1','15','1000','1000','1','".date("Y-m-d H:i:s")."','1000','1000','10','".md5(md5("$password"))."','','`%Marktfrau','`#Ale Mug','`!Bar Tray','Human')";
		db_query($sqlz);
			if (db_affected_rows(LINK)>0){
				output("`2Installed Petra!`n");
			}else{
				output("`4Petra install failed!`n");
			}
			db_free_result($resultz);
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'MarktfrauPetra'";
			$resultz = db_query($sqlz);
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
				set_module_setting("npcid",$rowz['acctid']);
				output("`2Set Accout ID for Petra to ".$rowz['acctid'].".`n");
			}else{
				output("`4Failed to Set Account ID for Petra!`n");
			}
			db_free_result($resultz);
		}else{
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'MarktfrauPetra'";
			$resultz = db_query($sqlz);
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
			}else{
				output("Petra's Login will be MarktfrauPetra.`n");
				output("What would you like the password for Petras account to be?`n");
				$linkcode="<form action='modules.php?op=install&module=MarktfrauPetra' method='POST'>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"text\" name=\"pw\" size=\"37\"></p>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
				output("%s",$linkcode,true);
				$linkcode="</form>";
				output("%s",$linkcode,true);
				addnav("","modules.php?op=install&module=MarktfrauPetra");
			}
			db_free_result($resultz);
		}
	}else{
		output("`4Updating NPC Characters - Petra Module.`n");
	}
	if (is_module_active('whoshere')){
		set_module_pref('playerloc',"village.php",'whoshere',get_module_setting('npcid'));
	}
	module_addhook("village");
	return true;
}

function MarktfrauPetra_uninstall(){
	output("`4Un-Installing NPC Characters - Petra Module.`n");
	$sqlz = "DELETE FROM ".db_prefix("accounts")." where acctid='".get_module_setting('npcid')."'";
	db_query($sqlz);
	output("Petra deleted.`n");
	return true;
}

function MarktfrauPetra_dohook($hookname,$args){
	global $session;
	if (get_module_setting('lastupdate') < date("Y-m-d H:i:s")){
		require_once("modules/marktfraupetra/lib.php");
		MarktfrauPetra_update();
	}
	if (get_module_setting('npcloc') == $session['user']['location'] AND e_rand(1,get_module_setting('howmuch')) < 21){
		require_once("modules/marktfraupetra/lib.php");
		MarktfrauPetra_comment();
	}
	return $args;
}
?>