<?php
function dopplegangerconvert_getmoduleinfo(){
	$info = array(
		"name"=>"Doppleganger Converter",
		"version"=>"5.0",
		"author"=>"DaveS",
		"category"=>"Converter",
		"download"=>"",
		"settings"=>array(
			"Doppleganger,title",
			"forest"=>"Chance to encounter in the forest:,range,5,100,5|100",
			"mindk"=>"Minimum dks for player to encounter the Doppleganger:,int|1",
			"doppledk"=>"Dks needed to have a Doppleganger of the player?,int|1",
			"phrase1dk"=>"Dks needed to have phrase 1?,int|2",
			"phrase2dk"=>"Dks needed to have phrase 2?,int|3",
			"phrase3dk"=>"Dks needed to have phrase 3?,int|4",
			"dopyom"=>"Send the person who the doppleganger copied a YoM for the battle results?,bool|1",
			"perexpl"=>"Percentage of experience lost if defeated by Doppleganger:,range,0,100,1|15",
			"death"=>"Kill player if they lose to the Doppleganger?,enum,0,No,1,Yes,2,50% of the time|2",
			"dghp"=>"Multiplier for Doppleganger's hitpoints:,floatrange,0.7,2.0,0.1|0.9",
			"dgatt"=>"Multiplier for Doppleganger's attack:,floatrange,0.7,2.0,0.1|0.9",
			"dgdef"=>"Multiplier for Doppleganger's defense:,floatrange,0.7,2.0,0.1|1.1",
			"name"=>"What is the Doppleganger's name if no one available?,txt|King Arthur",
			"armor"=>"What is the Doppleganger's armor if no one available?,txt|Plate Mail",
			"weapon"=>"What is the Doppleganger's weapon if no one available?,txt|Excalibur",
			"sex"=>"What is the Doppleganger's sex if no one available?,enum,0,Male,1,Female|0",
		),
		"prefs"=>array(
			"Doppleganger,title",
			"super"=>"Admin/Moderator Doppleganger Phrase Approval?,bool|0",
			"dopplename"=>"Has the player received a Doppleganger?,enum,0,NA,1,Yes,2,No|0",
			"user_stat"=>"Receive a YoM when your Doppleganger fights another player?,bool|1",
			"Allprefs,title",
			"allprefs"=>"Preferences for Doppleganger,textarea|",
		),	
		"requires"=>array(
			"doppleganger"=>"3.0|by DaveS",
		),
	);
	return $info;
}
function dopplegangerconvert_install(){
	module_addhook("superuser");
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$id=$row['acctid'];
		$allprefs=unserialize(get_module_pref('allprefs',"dopplegangerconvert",$id));
		$allprefs['encounter']=get_module_pref("encounter","doppleganger",$id);
		$allprefs['dgname']=get_module_pref("dgname","doppleganger",$id);
		$allprefs['dgid']=get_module_pref("dgid","doppleganger",$id);
		$allprefs['dgweapon']=get_module_pref("dgweapon","doppleganger",$id);
		$allprefs['dgsex']=get_module_pref("dgsex","doppleganger",$id);
		$allprefs['name']=get_module_pref("name","doppleganger",$id);
		$allprefs['armor']=get_module_pref("armor","doppleganger",$id);
		$allprefs['weapon']=get_module_pref("weapon","doppleganger",$id);
		$allprefs['sex']=get_module_pref("sex","doppleganger",$id);
		$allprefs['phrase1']=get_module_pref("phrase1","doppleganger",$id);
		$allprefs['approve1']=get_module_pref("approve1","doppleganger",$id);
		$allprefs['phrase2']=get_module_pref("phrase2","doppleganger",$id);
		$allprefs['approve2']=get_module_pref("approve2","doppleganger",$id);
		$allprefs['phrase3']=get_module_pref("phrase3","doppleganger",$id);
		$allprefs['approve3']=get_module_pref("approve3","doppleganger",$id);
		set_module_pref("allprefs",serialize($allprefs),"dopplegangerconvert",$id);
		set_module_pref("dopplename",get_module_pref("dopplename","doppleganger",$id),"dopplegangerconvert",$id);
		set_module_pref("user_stat",get_module_pref("user_stat","doppleganger",$id),"dopplegangerconvert",$id);
		set_module_pref("super",get_module_pref("super","doppleganger",$id),"dopplegangerconvert",$id);
	}
	set_module_setting("forest",get_module_setting("forest","doppleganger"),"dopplegangerconvert");
	set_module_setting("mindk",get_module_setting("mindk","doppleganger"),"dopplegangerconvert");
	set_module_setting("doppledk",get_module_setting("doppledk","doppleganger"),"dopplegangerconvert");
	set_module_setting("phrase1dk",get_module_setting("phrase1dk","doppleganger"),"dopplegangerconvert");
	set_module_setting("phrase2dk",get_module_setting("phrase2dk","doppleganger"),"dopplegangerconvert");
	set_module_setting("phrase3dk",get_module_setting("phrase3dk","doppleganger"),"dopplegangerconvert");
	set_module_setting("dopyom",get_module_setting("dopyom","doppleganger"),"dopplegangerconvert");
	set_module_setting("perexpl",get_module_setting("perexpl","doppleganger"),"dopplegangerconvert");
	set_module_setting("death",get_module_setting("death","doppleganger"),"dopplegangerconvert");
	set_module_setting("dghp",get_module_setting("dghp","doppleganger"),"dopplegangerconvert");
	set_module_setting("dgatt",get_module_setting("dgatt","doppleganger"),"dopplegangerconvert");
	set_module_setting("dgdef",get_module_setting("dgdef","doppleganger"),"dopplegangerconvert");
	set_module_setting("name",get_module_setting("name","doppleganger"),"dopplegangerconvert");
	set_module_setting("armor",get_module_setting("armor","doppleganger"),"dopplegangerconvert");
	set_module_setting("weapon",get_module_setting("weapon","doppleganger"),"dopplegangerconvert");
	set_module_setting("sex",get_module_setting("sex","doppleganger"),"dopplegangerconvert");
	output("`b`nPLEASE DO NOT UNINSTALL THE DOPPLEGANGER CONVERTER MODULE YET.");
	output("`nYou should now UNINSTALL the OLD doppleganger module.");
	output("`nAfter you have uninstalled the Old doppleganger Module, Copy the new doppleganger to your module directory and install it.");
	output("`nThen go to the grotto to Converters: Convert Doppleganger.`n`n`b");
	return true;
}
function dopplegangerconvert_uninstall(){
	return true;
}
function dopplegangerconvert_dohook($hookname,$args){
	switch($hookname){
		case "superuser":
			addnav("Converters");
			addnav("Convert Doppleganger","runmodule.php?module=dopplegangerconvert&op=super");
		break;
	}
	return $args;
}
function dopplegangerconvert_run(){
	global $session;
	$op = httpget('op');
	page_header("Doppleganger Converter");
	if ($op=="super"){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$id=$row['acctid'];
			set_module_pref("allprefs",get_module_pref("allprefs","dopplegangerconvert",$id),"doppleganger",$id);
			set_module_pref("dopplename",get_module_pref("dopplename","dopplegangerconvert",$id),"doppleganger",$id);
			set_module_pref("user_stat",get_module_pref("user_stat","dopplegangerconvert",$id),"doppleganger",$id);
			set_module_pref("super",get_module_pref("super","dopplegangerconvert",$id),"doppleganger",$id);
		}
		set_module_setting("forest",get_module_setting("forest","dopplegangerconvert"),"doppleganger");
		set_module_setting("mindk",get_module_setting("mindk","dopplegangerconvert"),"doppleganger");
		set_module_setting("doppledk",get_module_setting("doppledk","dopplegangerconvert"),"doppleganger");
		set_module_setting("phrase1dk",get_module_setting("phrase1dk","dopplegangerconvert"),"doppleganger");
		set_module_setting("phrase2dk",get_module_setting("phrase2dk","dopplegangerconvert"),"doppleganger");
		set_module_setting("phrase3dk",get_module_setting("phrase3dk","dopplegangerconvert"),"doppleganger");
		set_module_setting("dopyom",get_module_setting("dopyom","dopplegangerconvert"),"doppleganger");
		set_module_setting("perexpl",get_module_setting("perexpl","dopplegangerconvert"),"doppleganger");
		set_module_setting("death",get_module_setting("death","dopplegangerconvert"),"doppleganger");
		set_module_setting("dghp",get_module_setting("dghp","dopplegangerconvert"),"doppleganger");
		set_module_setting("dgatt",get_module_setting("dgatt","dopplegangerconvert"),"doppleganger");
		set_module_setting("dgdef",get_module_setting("dgdef","dopplegangerconvert"),"doppleganger");
		set_module_setting("name",get_module_setting("name","dopplegangerconvert"),"doppleganger");
		set_module_setting("armor",get_module_setting("armor","dopplegangerconvert"),"doppleganger");
		set_module_setting("weapon",get_module_setting("weapon","dopplegangerconvert"),"doppleganger");
		set_module_setting("sex",get_module_setting("sex","dopplegangerconvert"),"doppleganger");
		output("Conversion Complete.  You may now Uninstall the doppleganger Converter Module.");
		addnav("Navigation");
		addnav("Return to the Grotto","superuser.php");
		addnav("Manage Modules","modules.php");
		villagenav();
	}
page_footer();
}
?>