<?php
//replaces killdeadproc,listprocs,code search,cleanup,adminnotice,count code, su-priv, fixnavs, checkmodvers, devtest and letteropener.
//Check Module Versions List, and refresh navs by CortalUX
function lotgdutil_getmoduleinfo(){
	$info = array(
		"name"=>"PQ LotGD Utils",
		"version"=>"1.47",
		"author"=>"`#Lonny Luberts,<br>`6SU Priv and Dev Test by Kevin Hatfield - Arune,<br>`6Letter Opener by Sixf00t4",
		"category"=>"Administrative",
		"download"=>"http://www.pqcomp.com/modules/mydownloads/visit.php?cid=3&lid=8",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"settings"=>array(
			"MySQL Processes Module Settings,title",
			"timeout"=>"Timeout,int|60",
			"dokill"=>"Kill dead processes?,bool|1",
			"killall"=>"Kill all dead processes?,bool|0",
			"Grotto Info Settings,title",
			"codecount"=>"Display Code Count?,bool|1",
			"showplayercount"=>"Display Players today count?,bool|1",
			"Log and Petition Cleanup Settings,title",
			"cleanlogs"=>"Perform Extra Cleanup of Logs?,bool|1",
			"debuglog"=>"How long to keep debug logs,enum,2 days,2 days,3 days,3 days,4 days,4days,1 week,1 week,2 weeks,2 weeks,3 weeks,3 weeks,1 month,1 month",
			"faillog"=>"How long to keep fail logs,enum,2 days,2 days,3 days,3 days,4 days,4days,1 week,1 week,2 weeks,2 weeks,3 weeks,3 weeks,1 month,1 month",
			"referers"=>"How long to keep referral logs,enum,2 days,2 days,3 days,3 days,4 days,4days,1 week,1 week,2 weeks,2 weeks,3 weeks,3 weeks,1 month,1 month",
			"closedpetitions"=>"How long to keep closed Petitions,enum,2 days,2 days,3 days,3 days,4 days,4 days,5 days,5 days,6 days,6 days,7 days,7 days",
			"Admin Notices Settings,title",
			"villagenote"=>"Village Note,text|",
			"indexnote"=>"Login Page Note,text|",
			"everyhitnote"=>"Notice on every page,text|",
			"Check Module Versions Settings,title",
			"verbose"=>"Verbose Mode,bool|0",
			"showdonthave"=>"Show me the Modules that I don't have,bool|0",
		),
		"prefs"=>array(
			"PQ LotGD Utils User Preferences,title",
			"modadmin"=>"MySql Process Admin/Moderator Access,bool|0",
			"access"=>"Code Search Admin/Moderator Access,bool|0",
			"noincrement"=>"Reset hunger/bladder/odor every newday for this user?,bool|0",
			"fix"=>"Is Moderator and can fix navs?,bool|0",
			"administrate"=>"Check Module Versions Admin/Moderator Access,bool|0",
			"letteraccess"=>"Permission to use Letter Openner?,bool|0",
			"developer"=>"Needs Privileged Developer Access?,enum,0,No Access,1,Non Privileged,2,Privileged",
			"hpfix"=>"Let players hitpoints exceed Max Hitpoints?,bool|1",
		),
	);
	return $info;
}

function lotgdutil_install(){
	if (!is_module_active('lotgdutil')){
		include("modules/lib/lotgdutil_install.php");
	}else{
		output("`4Updating PQ LotGD Utils Processes Module.`n");
	}
	module_addhook("charstats");
	module_addhook("village");
	module_addhook("index");
	module_addhook("everyhit");
	module_addhook("superuser");
	module_addhook("newday");
	module_addhook("footer-viewpetition");
	module_addhook("footer-user");
	return true;
}

function lotgdutil_uninstall(){
	output("`4Un-Installing PQ LotGD Utils Processes Module.`n");
	return true;
}

function lotgdutil_dohook($hookname,$args){
	global $session;
	if ($hookname == "charstats"){
		if (get_module_pref('developer') == 2){
	     	$dev1 = "<a href='runmodule.php?module=lotgdutil&mode=devtest'>`&Click Here`0</a>";
	        setcharstat("Developer Tools", "Testing Area", $dev1);
	        addnav("","runmodule.php?module=lotgdutil&mode=devtest");
    	}
	}
	if ($hookname == "everyhit"){
		if (get_module_setting('everyhitnote') <> "") output("`$`b`c<big>Notice: `3 %s </big>`c`b",get_module_setting('everyhitnote'),true);
		if (get_module_setting("dokill") == 1){
			global $session,$DB_NAME;
			$result = mysql_query("SHOW FULL PROCESSLIST");
			while ($row = mysql_fetch_assoc($result)){
				if (get_module_setting('killall') AND $row["Time"] > get_module_setting('timeout') AND $row["Command"] == "Sleep" AND $row["Info"] == "" AND $row["db"] <> ""){
					mysql_query("KILL ".$row["Id"]);
				}
				if (!get_module_setting('killall') AND $row["Time"] > get_module_setting('timeout') AND $row["Command"] == "Sleep" AND $row["Info"] == "" AND $row["db"] == $DB_NAME){
					mysql_query("KILL ".$row["Id"]);
				}
			}
			mysql_free_result($result);
		}
		if (get_module_pref('hpfix') == 0 AND $session['user']['hitpoints'] > $session['user']['maxhitpoints']){
			$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
		}
	}elseif ($hookname == "village"){
        if (get_module_pref('developer') > 0){
	        addnav("Beta-Module Testing");
         	addnav("Developer Test-Mod","runmodule.php?module=lotgdutil&mode=devtest");
     	}
		if (get_module_setting('villagenote') <> "") output("`$`b`c<big>Notice: `3 %s </big>`c`b",get_module_setting('villagenote'),true);
	}elseif ($hookname == "index"){
		if (get_module_setting('indexnote') <> "") output("`$`b`n<big>Notice: `3 %s </big>`n`n`b",get_module_setting('indexnote'),true);
	}elseif ($hookname == "superuser"){
		addnav("LotGD Utils");
		if (get_module_pref('developer') > 0) addnav("Developer Test-Mod","runmodule.php?module=lotgdutil&mode=devtest");
		if (get_module_pref('letteraccess')) addnav("Letter Openner","runmodule.php?module=lotgdutil&mode=letteropenner");
		if (get_module_pref('administrate') == 1) addnav("Check for Module Updates","runmodule.php?module=lotgdutil&mode=checkmodvers");
		if (get_module_pref('fix') == 1) addnav("Fix User Navs","runmodule.php?module=lotgdutil&mode=fixnavs");
		if (get_module_pref('modadmin') == 1) addnav("List Processes","runmodule.php?module=lotgdutil");
		if (get_module_pref('access') == 1) addnav("Code Search","runmodule.php?module=lotgdutil&mode=codesearch");
		if (get_module_setting("showplayercount") == 1){
			$sql = "select laston from ".db_prefix("accounts")." where laston like '".date("Y-m-d")."%'";
			$result = db_query($sql);
			output("%s players have logged in so far today.`n",db_num_rows($result));
		}
		if (get_module_setting("codecount") == 1){
			output("`2Your LoTGD Installation contains %s lines of code.`n`0",pqcountcodelines("./"));
		}
	}elseif ($hookname == "newday" and get_module_pref('noincrement')){
		set_module_pref('bladder',0,'bladder');
		set_module_pref('odor',0,'odor');
		set_module_pref('hunger',0,'usechow');     
	}elseif ($hookname == "newday" AND get_module_setting("cleanlogs") == 1){
		db_query("DELETE FROM ".db_prefix("debuglog")." WHERE date < '".date("Y-m-d H:i:s",strtotime("- ".get_module_setting('debuglog')))."'");
		db_query("DELETE FROM ".db_prefix("faillog")." WHERE date < '".date("Y-m-d H:i:s",strtotime("- ".get_module_setting('faillog')))."'");
		db_query("DELETE FROM ".db_prefix("referers")." WHERE last < '".date("Y-m-d H:i:s",strtotime("- ".get_module_setting('referers')))."'");
		db_query("DELETE FROM ".db_prefix("petitions")." WHERE status=2 AND closedate < '".date("Y-m-d H:i:s",strtotime("- ".get_module_setting('closedpetitions')))."'");
	}elseif ($hookname == "footer-viewpetition"){
		$id = httpget('id');
		if ($id <> ""){
			$sql = "SELECT " . db_prefix("accounts") . ".name," .  db_prefix("accounts") . ".login," .  db_prefix("accounts") . ".acctid," .  "date,closedate,status,petitionid,body,pageinfo," .  "accts.name AS closer FROM " .  db_prefix("petitions") . " LEFT JOIN " .  db_prefix("accounts ") . "ON " .  db_prefix("accounts") . ".acctid=author LEFT JOIN " .  db_prefix("accounts") . " AS accts ON accts.acctid=".  "closeuserid WHERE petitionid='$id' ORDER BY date ASC";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			if (get_module_pref('fix') == 1 AND $row['acctid'] <> "") addnav("Fix This Users Navs","runmodule.php?module=lotgdutil&mode=fixnavs&where=petition&op=step2&user=".$row['acctid']."&id=".$id);
		}
	}elseif ($hookname == "footer-user"){
		$userid=httpget("userid");
		if ($userid > 0 and get_module_pref("access") == 1){
			$reset = translate_inline("Reset Character");
			$resetconfirm = translate_inline("Are you sure you wish to reset this character?");
			output("`b`c`4");	
			rawoutput("-=[<a href='runmodule.php?module=lotgdutil&mode=charreset&op=$userid' onClick='return confirm(\"$resetconfirm\");'>$reset</a>]=-");
			output("`b`c`0");
			addnav("","runmodule.php?module=lotgdutil&mode=charreset&op=$userid");
		}
	}
return $args;
}

function lotgdutil_run(){
global $session,$DB_NAME,$_SERVER;
$op = httpget('op');
$mode = httpget('mode');
if ($mode == "codesearch"){
	include("modules/lib/lotgdutil_codesearch.php");
}elseif ($mode == "fixnavs"){
	include("modules/lib/lotgdutil_fixnavs.php");
}elseif ($mode == "checkmodvers"){
	include("modules/lib/lotgdutil_checkmodvers.php");
}elseif ($mode == "letteropenner"){
	include("modules/lib/lotgdutil_letteropenner.php");
}elseif ($mode == "devtest"){
	include("modules/lib/lotgdutil_devtest.php");
}elseif ($mode == "charreset"){
	include("modules/lib/lotgdutil_resetchar.php");
}else{
	include("modules/lib/lotgdutil_listproc.php");
}
page_footer();	
}

function pqcountcodelines($directory){
	//countcodelines function from http://www.phpfreaks.com/quickcode/countcodelines/53.php
	static $totalCodeLines;
	$dir = opendir($directory);
	while ($item = readdir($dir)) {
		if ((is_dir($item)) && ($item != ".") && ($item != "..")) { //check to see if we need to walk into another directory
			pqcountcodelines($item); //recursive directory walking
		} elseif (strrchr($item, ".") == ".php") { //count only php files
			$lines = file($directory . "/" . $item);
			
			foreach ($lines as $line) {
				//count lines containg a semi-colon or
				//lines containing either an opened brace or a closed brace BUT NOT both
				if (preg_match("/\;/", $line) xor (preg_match("/\{/", $line) xor preg_match("/\}/", $line))) {
					$totalCodeLines++;
				}
			}
		}
	}
	return $totalCodeLines; //return the final count
}
?>