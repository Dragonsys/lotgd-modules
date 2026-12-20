<?php
function cedricknpc_getmoduleinfo(){
	$info = array(
		"name"=>"NPC Characters - Cedrick",
		"version"=>"2.0",
		"author"=>"`#Lonny Luberts",
		"category"=>"NPCs",
		"download"=>"http://www.pqcomp.com/modules/mydownloads/visit.php?cid=3&lid=37",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"settings"=>array(
			"NPC Characters - Cedrick Module Settings,title",
			"npcloc"=>"Where does Cedrick Hang Out?,location|".getsetting("villagename", LOCATION_FIELDS),
			"howmuch"=>"How much does Cedrick say?,enum,1500,A Lot,2000,Quite a Bit,2500,Less,3000,Seldom",
			"comment1"=>"Custom commentary 1,text|A Barkeeps's Work is never done.",
			"comment2"=>"Custom commentary 2,text|Come over to the Inn... I will get you a refreshment.",
			"comment3"=>"Custom commentary 3,text|So many ales - so little time.",
			"npcid"=>"NPC User id,int",
			"sex"=>"NPC Sex,enum,0,Male,1,Female",
			"name"=>"NPC Name,text|`!Barkeep `1Cedrick",
		),
	);
	return $info;
}

function cedricknpc_install(){
	$password=$_POST['pw'];
	if (!is_module_active('cedricknpc')){
		output("`4Installing NPC Characters - Cedrick Module.`n");
		if ($password){
		$sqlz = "INSERT INTO ".db_prefix("accounts")." (login,name,sex,specialty,level,defense,attack,alive,laston,hitpoints,maxhitpoints,gems,password,emailvalidation,title,weapon,armor,race) VALUES ('cedricknpc','`!Barkeep `1Cedrick','0','1','15','1000','1000','1','".date("Y-m-d H:i:s")."','1000','1000','10','".md5(md5("$password"))."','','`!Barkeep','`#Ale Mug','`!Bar Tray','Human')";
		db_query($sqlz) or die(db_error(LINK));
			if (db_affected_rows(LINK)>0){
				output("`2Installed Cedrick!`n");
			}else{
				output("`4Cedrick install failed!`n");
			}
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'cedricknpc'";
			$resultz = mysql_query($sqlz) or die(db_error(LINK));
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
				set_module_setting("npcid",$rowz['acctid']);
				output("`2Set Accout ID for Cedrick to ".$rowz['acctid'].".`n");
			}else{
				output("`4Failed to Set Account ID for Cedrick!`n");
			}
		}else{
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'cedricknpc'";
			$resultz = mysql_query($sqlz) or die(db_error(LINK));
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
			}else{
				output("Cedrick's Login will be cedricknpc.`n");
				output("What would you like the password for Cedrick's account to be?`n");
				$linkcode="<form action='modules.php?op=install&module=cedricknpc' method='POST'>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"text\" name=\"pw\" size=\"37\"></p>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
				output("%s",$linkcode,true);
				$linkcode="</form>";
				output("%s",$linkcode,true);
				addnav("","modules.php?op=install&module=cedricknpc");
			}
		}
	}else{
		output("`4Updating NPC Characters - Cedrick Module.`n");
	}
	module_addhook("village");
	return true;
}

function cedricknpc_uninstall(){
	output("`4Un-Installing NPC Characters - Cedrick Module.`n");
	$sqlz = "DELETE FROM ".db_prefix("accounts")." where acctid='".get_module_setting('npcid')."'";
	mysql_query($sqlz) or die(db_error(LINK));
	output("Cedrick deleted.`n");
	return true;
}

function cedricknpc_dohook($hookname,$args){
	global $session;
	if (get_module_setting('lastupdate') < date("Y-m-d H:i:s")){
		require_once("modules/lib/cedricknpc.php");
		cedricknpc_update();
	}
	if (get_module_setting('npcloc') == $session['user']['location'] AND e_rand(1,get_module_setting('howmuch')) < 21){
		require_once("modules/lib/cedricknpc.php");
		cedricknpc_comment();
	}
	return $args;
}
?>