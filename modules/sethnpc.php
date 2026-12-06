<?php
function sethnpc_getmoduleinfo(){
	$info = array(
		"name"=>"NPC Characters - Seth",
		"version"=>"2.0",
		"author"=>"`#Lonny Luberts",
		"category"=>"NPCs",
		"download"=>"http://www.pqcomp.com/modules/mydownloads/visit.php?cid=3&lid=17",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"settings"=>array(
			"NPC Characters - Seth Module Settings,title",
			"npcloc"=>"Wo hängt Seth rum?,location|".getsetting("villagename", LOCATION_FIELDS),
			"howmuch"=>"Wie oft labert Seth?,enum,1500,A Lot,2000,Quite a Bit,2500,Less,3000,Seldom",
			"comment1"=>"Custom Commentary 1,text|Kommentar 1 - bitte eingeben\?",
			"comment2"=>"Custom Commentary 2,text|Besuche mal www.hinterzimmer.ch!",
			"comment3"=>"Custom Commentary 3,text|Kommentar 3 - bitte eingeben.",
			"npcid"=>"NPC User id,int",
			"sex"=>"NPC Sex,enum,0,Male,1,Female",
			"name"=>"NPC Name,text|`2Bard `@Seth",
		),
	);
	return $info;
}

function sethnpc_install(){
	$password=$_POST['pw'];
	if (!is_module_active('sethnpc')){
		output("`4Installing NPC Characters - Seth Module.`n");
		if ($password){
		$sql = "INSERT INTO ".db_prefix("accounts")." (login,name,sex,specialty,level,defense,attack,alive,laston,hitpoints,maxhitpoints,gems,password,emailvalidation,title,weapon,armor,race) VALUES ('sethnpc','`2Bard `@Seth','0','1','15','1000','1000','1','".date("Y-m-d H:i:s")."','1000','1000','10','".md5(md5("$password"))."','','`2Bard','`#Switch Blade','`!Body Guards','Human')";
		db_query($sql) or die(db_error(LINK));
			if (db_affected_rows(LINK)>0){
				output("`2Installed Seth!`n");
			}else{
				output("`4Seth install failed!`n");
			}
			$sql = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'sethnpc'";
			$result = db_query($sql) or die(db_error(LINK));
			$row = db_fetch_assoc($result);
			if ($row['acctid'] > 0){
				set_module_setting("npcid",$row['acctid']);
				output("`2Set Accout ID for Seth to ".$row['acctid'].".`n");
			}else{
				output("`4Failed to Set Account ID for Seth!`n");
			}
		}else{
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'sethnpc'";
			$resultz = mysql_query($sqlz) or die(db_error(LINK));
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
			}else{
			output("Seth's Login will be sethnpc.`n");
			output("What would you like the password for Seth's account to be?`n");
			$linkcode="<form action='modules.php?op=install&module=sethnpc' method='POST'>";
			output("%s",$linkcode,true);
			$linkcode="<p><input type=\"text\" name=\"pw\" size=\"37\"></p>";
			output("%s",$linkcode,true);
			$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
			output("%s",$linkcode,true);
			$linkcode="</form>";
			output("%s",$linkcode,true);
			addnav("","modules.php?op=install&module=sethnpc");
			}
		}
	}else{
		output("`4Updating NPC Characters - Seth Module.`n");
	}
	module_addhook("village");
	return true;
}

function sethnpc_uninstall(){
	output("`4Un-Installing NPC Characters - Seth Module.`n");
	$sql = "DELETE FROM ".db_prefix("accounts")." where acctid='".get_module_setting('npcid')."'";
	db_query($sql);
	output("Seth deleted.`n");
	return true;
}

function sethnpc_dohook($hookname,$args){
	global $session;
	if (get_module_setting('lastupdate') < date("Y-m-d H:i:s")){
		require_once("modules/lib/sethnpc.php");
		sethnpc_update();
	}
	if (get_module_setting('npcloc') == $session['user']['location'] AND e_rand(1,get_module_setting('howmuch')) < 21){
		require_once("modules/lib/sethnpc.php");
		sethnpc_comment();
	}
	return $args;
}
?>