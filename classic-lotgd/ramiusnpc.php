<?php
function ramiusnpc_getmoduleinfo(){
	$info = array(
		"name"=>"NPC Characters - Ramius",
		"version"=>"20070207",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>`^Sixf00t4</a> - NPC code by `#Lonny Luberts",
		"category"=>"NPCs",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1201",
		"description"=>"Ramius is so witty and he talks in the shades.",
		"vertxtloc"=>"http://www.legendofsix.com/",
		"settings"=>array(
			"NPC Characters - Ramius Module Settings,title",
			"howmuch"=>"How much does Ramius say?,enum,1500,A Lot,2000,A little,2500,Less,3000,Rarely",
			"comment1"=>"Custom commentary 1,text|Is it hot in here, or is it just me?",
			"comment2"=>"Custom commentary 2,text|:pokes an imp.",
			"comment3"=>"Custom commentary 3,text|You should be getting frequent visitor rewards.",
			"npcid"=>"NPC User id,int",
			"sex"=>"NPC Sex,enum,0,Male,1,Female",
			"name"=>"NPC Name,text|`\$God of the Underworld Ramius",
		),
	);
	return $info;
}

function ramiusnpc_install(){
	$password=$_POST['pw'];
	if (!is_module_active('ramiusnpc')){
		output("`4Installing NPC Characters - Ramius Module.`n");
		if ($password){
		$sql = "INSERT INTO ".db_prefix("accounts")." (login,name,sex,specialty,level,defense,attack,alive,laston,hitpoints,maxhitpoints,gems,password,emailvalidation,title,weapon,armor,race) VALUES ('ramiusnpc','`\$God of the Underworld Ramius','0','1','15','1000','1000','0','".date("Y-m-d H:i:s")."','1000','1000','10','".md5(md5("$password"))."','','`3Ramius','`#Imps','`!Imps','God')";
		db_query($sql) or die(db_error(LINK));
			if (db_affected_rows(LINK)>0){
				output("`2Installed Ramius!`n");
			}else{
				output("`4Ramius install failed!`n");
			}
			$sql = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'ramiusnpc'";
			$result = mysql_query($sql) or die(db_error(LINK));
			$row = db_fetch_assoc($result);
			if ($row['acctid'] > 0){
				set_module_setting("npcid",$row['acctid']);
				output("`2Set Accout ID for Ramius to ".$row['acctid'].".`n");
			}else{
				output("`4Failed to Set Account ID for Ramius!`n");
			}
		}else{
			$sqlz = "SELECT acctid FROM ".db_prefix("accounts")." where login = 'ramiusnpc'";
			$resultz = mysql_query($sqlz) or die(db_error(LINK));
			$rowz = db_fetch_assoc($resultz);
			if ($rowz['acctid'] > 0){
			}else{
				output("Ramius's Login will be ramiusnpc.`n");
				output("What would you like the password for Ramius' account to be?`n");
				$linkcode="<form action='modules.php?op=install&module=ramiusnpc' method='POST'>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"text\" name=\"pw\" size=\"37\"></p>";
				output("%s",$linkcode,true);
				$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
				output("%s",$linkcode,true);
				$linkcode="</form>";
				output("%s",$linkcode,true);
				addnav("","modules.php?op=install&module=ramiusnpc");
			}
		}
	}else{
		output("`4Updating NPC Characters - Ramius Module.`n");
	}
	if (is_module_active('whoshere')){
		set_module_pref('playerloc',"shades.php",'whoshere',get_module_setting('npcid'));
	}
	module_addhook("footer-shades");
	return true;
}

function ramiusnpc_uninstall(){
	output("`4Un-Installing NPC Characters - Ramius Module.`n");
	$sql = "DELETE FROM ".db_prefix("accounts")." where acctid='".get_module_setting('npcid')."'";
	mysql_query($sql);
	output("Ramius deleted.`n");
	return true;
}

function ramiusnpc_dohook($hookname,$args){
	global $session;
	if (get_module_setting('lastupdate') < date("Y-m-d H:i:s")){
		require_once("modules/ramiusnpc/ramiusnpc.php");
		ramiusnpc_update();
	}
	if (e_rand(1,get_module_setting('howmuch')) < 10){
		require_once("modules/ramiusnpc/ramiusnpc.php");
		ramiusnpc_comment();
	}
	return $args;
}
?>