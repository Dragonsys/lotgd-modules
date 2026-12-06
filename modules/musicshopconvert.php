<?php
function musicshopconvert_getmoduleinfo(){
	$info = array(
		"name"=>"Musicshop Converter",
		"version"=>"5.0",
		"author"=>"DaveS",
		"category"=>"Converter",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=181",
		"settings"=>array(
			"Music Shop Converter,title",
			"musicshoploc"=>"Where does the Music Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"goldlevel"=>"Price per lesson times their level:,int|100",
			"musicbookbio"=>"Show list of disciplines completed in Music Book under Bio?,bool|1",
			"musicbio"=>"Show title for completing a full set of disciplines in Bio?,bool|1",
			"permhp"=>"Allow permanent hitpoints to be given as an award?,bool|1",
			"hof"=>"Show HoF?,bool|0",
			"pp"=>"Number of players to show per page on the HoF?,int|25",
		),
		"prefs"=>array(
			"musicshop,title",
			"allprefs"=>"Preferences for musicshop,textarea|",
		),	
	);
	return $info;
}
function musicshopconvert_install(){
	module_addhook("superuser");
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$id=$row['acctid'];
		$allprefs=unserialize(get_module_pref('allprefs',"musicshopconvert",$id));
		$allprefs['firstmusic']=get_module_pref("firstmusic","musicshop",$id);
		$allprefs['musicvisit']=get_module_pref("musicvisit","musicshop",$id);
		$allprefs['award']=get_module_pref("award","musicshop",$id);
		$allprefs['amleine']=get_module_pref("amleine","musicshop",$id);
		$allprefs['animal']=get_module_pref("animal","musicshop",$id);
		$allprefs['bellstory']=get_module_pref("bellstory","musicshop",$id);
		$allprefs['race']=get_module_pref("race","musicshop",$id);
		$allprefs['choice']=get_module_pref("choice","musicshop",$id);
		$allprefs['nummastered']=get_module_pref("nummastered","musicshop",$id);
		$allprefs['masterful']=get_module_pref("masterful","musicshop",$id);
		$allprefs['plute']=get_module_pref("plute","musicshop",$id);
		$allprefs['pfiddle']=get_module_pref("pfiddle","musicshop",$id);
		$allprefs['pbagpipes']=get_module_pref("pbagpipes","musicshop",$id);
		$allprefs['pflute']=get_module_pref("pflute","musicshop",$id);
		$allprefs['pkettledrums']=get_module_pref("pkettledrums","musicshop",$id);
		$allprefs['mlute']=get_module_pref("mlute","musicshop",$id);
		$allprefs['mfiddle']=get_module_pref("mfiddle","musicshop",$id);
		$allprefs['mbagpipes']=get_module_pref("mbagpipes","musicshop",$id);
		$allprefs['mflute']=get_module_pref("mflute","musicshop",$id);
		$allprefs['mkettledrums']=get_module_pref("mkettledrums","musicshop",$id);
		$allprefs['festival']=get_module_pref("festival","musicshop",$id);
		$allprefs['madrigal']=get_module_pref("madrigal","musicshop",$id);
		$allprefs['dirges']=get_module_pref("dirges","musicshop",$id);
		$allprefs['symphonies']=get_module_pref("symphonies","musicshop",$id);
		$allprefs['sonatas']=get_module_pref("sonatas","musicshop",$id);
		$allprefs['level1']=get_module_pref("level1","musicshop",$id);
		$allprefs['level2']=get_module_pref("level2","musicshop",$id);
		$allprefs['level3']=get_module_pref("level3","musicshop",$id);
		$allprefs['level4']=get_module_pref("level4","musicshop",$id);
		$allprefs['level5']=get_module_pref("level5","musicshop",$id);
		$allprefs['level6']=get_module_pref("level6","musicshop",$id);
		$allprefs['level7']=get_module_pref("level7","musicshop",$id);
		$allprefs['level8']=get_module_pref("level8","musicshop",$id);
		$allprefs['level9']=get_module_pref("level9","musicshop",$id);
		$allprefs['level10']=get_module_pref("level10","musicshop",$id);
		$allprefs['level11']=get_module_pref("level11","musicshop",$id);
		$allprefs['level12']=get_module_pref("level12","musicshop",$id);
		$allprefs['level13']=get_module_pref("level13","musicshop",$id);
		$allprefs['level14']=get_module_pref("level14","musicshop",$id);
		$allprefs['level15']=get_module_pref("level15","musicshop",$id);
		set_module_pref("allprefs",serialize($allprefs),"musicshopconvert",$id);
	}
	set_module_setting("musicshoploc",get_module_setting("musicshoploc","musicshop"),"musicshopconvert");
	set_module_setting("goldlevel",get_module_setting("goldlevel","musicshop"),"musicshopconvert");
	set_module_setting("musicbookbio",get_module_setting("musicbookbio","musicshop"),"musicshopconvert");
	set_module_setting("musicbio",get_module_setting("musicbio","musicshop"),"musicshopconvert");
	set_module_setting("permhp",get_module_setting("permhp","musicshop"),"musicshopconvert");
	set_module_setting("hof",get_module_setting("hof","musicshop"),"musicshopconvert");
	set_module_setting("pp",get_module_setting("pp","musicshop"),"musicshopconvert");
	output("`b`nPLEASE DO NOT UNINSTALL THIS MODULE YET.");
	output("`nYou should now UNINSTALL the OLD musicshop module.");
	output("`nAfter you have uninstalled the Old Music Shop Module, Copy the new Music Shop to your module directory and install it.");
	output("`nThen go to the grotto to Converters: Convert musicshop.`n`n`b");
	return true;
}
function musicshopconvert_uninstall(){
	return true;
}
function musicshopconvert_dohook($hookname,$args){
	switch($hookname){
		case "superuser":
			addnav("Converters");
			addnav("Convert musicshop","runmodule.php?module=musicshopconvert&op=super");
		break;
	}
	return $args;
}
function musicshopconvert_run(){
	global $session;
	$op = httpget('op');
	page_header("musicshop Converter");
	if ($op=="super"){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$id=$row['acctid'];
			$allprefs=get_module_pref("allprefs","musicshopconvert",$id);
			set_module_pref("allprefs",$allprefs,"musicshop",$id);
		}
		set_module_setting("musicshopconvertloc",get_module_setting("musicshopconvertloc","musicshopconvert"),"musicshop");
		set_module_setting("goldlevel",get_module_setting("goldlevel","musicshopconvert"),"musicshop");
		set_module_setting("musicbookbio",get_module_setting("musicbookbio","musicshopconvert"),"musicshop");
		set_module_setting("musicbio",get_module_setting("musicbio","musicshopconvert"),"musicshop");
		set_module_setting("permhp",get_module_setting("permhp","musicshopconvert"),"musicshop");
		set_module_setting("hof",get_module_setting("hof","musicshopconvert"),"musicshop");
		set_module_setting("pp",get_module_setting("pp","musicshopconvert"),"musicshop");
		output("Conversion Complete.  You may now Uninstall the musicshop Converter Module.");
		addnav("Navigation");
		addnav("Return to the Grotto","superuser.php");
		addnav("Manage Modules","modules.php");
		villagenav();
	}
page_footer();
}
?>