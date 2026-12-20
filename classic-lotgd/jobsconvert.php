<?php
function jobsconvert_getmoduleinfo(){
	$info = array(
		"name"=>"Jobs Converter",
		"version"=>"5.0",
		"author"=>"DaveS",
		"category"=>"Converter",
		"download"=>"",
		"settings"=>array(
			"farmloc"=>"Where does the Farm appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"millloc"=>"Where does the Mill appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"textileloc"=>"Where does the Textile Mill appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"breweryloc"=>"Where does the Brewery appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"foundryloc"=>"Where does the Foundry appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"woodloc"=>"Where does the Wood Shop appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"jobserviceloc"=>"Where does the Job Services appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"marketloc"=>"Where does the Market appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"farm"=>"Unused Farm shifts:,int|0",
			"mill"=>"Unused Mill shifts:,int|0",
			"textile"=>"Unused Textile Mill shifts:,int|0",
			"brewery"=>"Unused Brewery shifts:,int|0",
			"foundry"=>"Unused Foundry shifts:,int|0",
			"milk"=>"Milk Quantity:,int|0",
			"egg"=>"Egg Quantity:,int|0",
			"pork"=>"Pork Quantity:,int|0",
			"beef"=>"Beef Quantity:,int|0",
			"chicken"=>"Chicken Quantity:,int|0",
			"bread"=>"Bread Quantity:,int|0",
			"cloth"=>"Cloth Quantity:,int|0",
			"leather"=>"Leather Quantity:,int|0",
			"ale"=>"Ale Quantity:,int|0",
			"breastplate"=>"Breastplate Quantity:,int|0",
			"longsword"=>"LongSword Quantity:,int|0",
			"chainmail"=>"Chainmail Quantity:,int|0",
			"duallongsword"=>"Dual Longsword Quantity:,int|0",
			"fullarmor"=>"Full Armor Quantity:,int|0",
			"duallongsworddaggers"=>"Dual Longsword with daggers Quantity:,int|0",
		),
		"prefs"=>array(
			"jobs,title",
			"super"=>"Allow player to process Job Applications if superuser?,bool|0",
			"email"=>"Receive YoM when a job Application is pending?,bool|0",
			"allprefs"=>"Preferences for jobs,textarea|",
		),	
	);
	return $info;
}
function jobsconvert_install(){
	module_addhook("superuser");
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$id=$row['acctid'];
		$allprefs=unserialize(get_module_pref('allprefs',"jobsconvert",$id));
		$allprefs['reason']=get_module_pref("reason","jobs",$id);
		$allprefs['job']=get_module_pref("job","jobs",$id);
		if ($allprefs['job']>5) $allprefs['job']=5;
		$allprefs['jobexp']=get_module_pref("jobexp","jobs",$id);
		$allprefs['jobapp']=get_module_pref("jobapp","jobs",$id);
		$allprefs['jobworked']=get_module_pref("jobworked","jobs",$id);
		set_module_pref("allprefs",serialize($allprefs),"jobsconvert",$id);
		set_module_pref("super",get_module_pref("super","jobs",$id),"jobsconvert",$id);
		set_module_pref("email",get_module_pref("email","jobs",$id),"jobsconvert",$id);
	}

	set_module_setting("farmloc",get_module_setting("farmloc","jobs"),"jobsconvert");
	set_module_setting("millloc",get_module_setting("millloc","jobs"),"jobsconvert");
	set_module_setting("textileloc",get_module_setting("textileloc","jobs"),"jobsconvert");
	set_module_setting("breweryloc",get_module_setting("breweryloc","jobs"),"jobsconvert");
	set_module_setting("foundryloc",get_module_setting("foundryloc","jobs"),"jobsconvert");
	set_module_setting("jobserviceloc",get_module_setting("jobserviceloc","jobs"),"jobsconvert");
	set_module_setting("marketloc",get_module_setting("marketloc","jobs"),"jobsconvert");
	set_module_setting("farm",get_module_setting("farm","jobs"),"jobsconvert");
	set_module_setting("mill",get_module_setting("mill","jobs"),"jobsconvert");
	set_module_setting("textile",get_module_setting("textile","jobs"),"jobsconvert");
	set_module_setting("brewery",get_module_setting("brewery","jobs"),"jobsconvert");
	set_module_setting("foundry",get_module_setting("foundry","jobs"),"jobsconvert");
	set_module_setting("milk",get_module_setting("milk","jobs"),"jobsconvert");
	set_module_setting("egg",get_module_setting("egg","jobs"),"jobsconvert");
	set_module_setting("pork",get_module_setting("pork","jobs"),"jobsconvert");
	set_module_setting("beef",get_module_setting("beef","jobs"),"jobsconvert");
	set_module_setting("chicken",get_module_setting("chicken","jobs"),"jobsconvert");
	set_module_setting("bread",get_module_setting("bread","jobs"),"jobsconvert");
	set_module_setting("cloth",get_module_setting("cloth","jobs"),"jobsconvert");
	set_module_setting("leather",get_module_setting("leather","jobs"),"jobsconvert");
	set_module_setting("ale",get_module_setting("ale","jobs"),"jobsconvert");
	set_module_setting("breastplate",get_module_setting("breastplate","jobs"),"jobsconvert");
	set_module_setting("longsword",get_module_setting("longsword","jobs"),"jobsconvert");
	set_module_setting("chainmail",get_module_setting("chainmail","jobs"),"jobsconvert");
	set_module_setting("duallongsword",get_module_setting("duallongsword","jobs"),"jobsconvert");
	set_module_setting("fullarmor",get_module_setting("fullarmor","jobs"),"jobsconvert");
	set_module_setting("duallongsworddaggers",get_module_setting("duallongsworddaggers","jobs"),"jobsconvert");
	
	output("`b`nPLEASE DO NOT UNINSTALL THE JOB CONVERTER MODULE YET.");
	output("`nYou should now UNINSTALL the OLD Jobs module.");
	output("`nAfter you have uninstalled the Old Jobs Module, Copy the new jobs to your module directory and install it.");
	output("`nThen go to the grotto to Converters: Convert jobs.`n`n`b");
	return true;
}
function jobsconvert_uninstall(){
	return true;
}
function jobsconvert_dohook($hookname,$args){
	switch($hookname){
		case "superuser":
			addnav("Converters");
			addnav("Convert Jobs","runmodule.php?module=jobsconvert&op=super");
		break;
	}
	return $args;
}
function jobsconvert_run(){
	global $session;
	$op = httpget('op');
	page_header("Jobs Converter");
	if ($op=="super"){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$id=$row['acctid'];
			set_module_pref("allprefs",get_module_pref("allprefs","jobsconvert",$id),"jobs",$id);
			set_module_pref("super",get_module_pref("super","jobsconvert",$id),"jobs",$id);
			set_module_pref("email",get_module_pref("email","jobsconvert",$id),"jobs",$id);
		}

		set_module_setting("farmloc",get_module_setting("farmloc","jobsconvert"),"jobs");
		set_module_setting("millloc",get_module_setting("millloc","jobsconvert"),"jobs");
		set_module_setting("textileloc",get_module_setting("textileloc","jobsconvert"),"jobs");
		set_module_setting("breweryloc",get_module_setting("breweryloc","jobsconvert"),"jobs");
		set_module_setting("foundryloc",get_module_setting("foundryloc","jobsconvert"),"jobs");
		set_module_setting("woodloc",get_module_setting("woodloc","jobsconvert"),"jobs");
		set_module_setting("jobserviceloc",get_module_setting("jobserviceloc","jobsconvert"),"jobs");
		set_module_setting("marketloc",get_module_setting("marketloc","jobsconvert"),"jobs");
		set_module_setting("farm",get_module_setting("farm","jobsconvert"),"jobs");
		set_module_setting("mill",get_module_setting("mill","jobsconvert"),"jobs");
		set_module_setting("textile",get_module_setting("textile","jobsconvert"),"jobs");
		set_module_setting("brewery",get_module_setting("brewery","jobsconvert"),"jobs");
		set_module_setting("foundry",get_module_setting("foundry","jobsconvert"),"jobs");

		set_module_setting("milk",get_module_setting("milk","jobsconvert"),"jobs");
		set_module_setting("egg",get_module_setting("egg","jobsconvert"),"jobs");
		set_module_setting("pork",get_module_setting("pork","jobsconvert"),"jobs");
		set_module_setting("beef",get_module_setting("beef","jobsconvert"),"jobs");
		set_module_setting("chicken",get_module_setting("chicken","jobsconvert"),"jobs");
		set_module_setting("bread",get_module_setting("bread","jobsconvert"),"jobs");
		set_module_setting("cloth",get_module_setting("cloth","jobsconvert"),"jobs");
		set_module_setting("leather",get_module_setting("leather","jobsconvert"),"jobs");
		set_module_setting("ale",get_module_setting("ale","jobsconvert"),"jobs");
		set_module_setting("breastplate",get_module_setting("breastplate","jobsconvert"),"jobs");
		set_module_setting("longsword",get_module_setting("longsword","jobsconvert"),"jobs");
		set_module_setting("chainmail",get_module_setting("chainmail","jobsconvert"),"jobs");
		set_module_setting("duallongsword",get_module_setting("duallongsword","jobsconvert"),"jobs");
		set_module_setting("fullarmor",get_module_setting("fullarmor","jobsconvert"),"jobs");
		set_module_setting("duallongsworddaggers",get_module_setting("duallongsworddaggers","jobsconvert"),"jobs");

		output("Conversion Complete.  You may now Uninstall the jobs Converter Module.");
		addnav("Navigation");
		addnav("Return to the Grotto","superuser.php");
		addnav("Manage Modules","modules.php");
		villagenav();
	}
page_footer();
}
?>