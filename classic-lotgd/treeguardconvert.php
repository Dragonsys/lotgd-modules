<?php
function treeguardconvert_getmoduleinfo(){
	$info = array(
		"name"=>"treeguard Converter",
		"version"=>"5.0",
		"author"=>"DaveS",
		"category"=>"Converter",
		"download"=>"",
		"settings"=>array(
			"makefence"=>"Allow player to build a fence for additional protection?,bool|1",
			"fencegold"=>"How much does the fence cost to build in gold?,int|300",
			"fencewood"=>"If lumberyard installed how much wood do they need for the fence?,int|4",
			"fenceturn"=>"How many turns do they need to use to make the fence?,int|3",
			"fencetime"=>"How many new days will the fence last?,int|100",
			"treeguard"=>"Allow player to buy a guard for additional protection?,bool|1",
			"guardgold"=>"How much does it cost to hire a guard for their tree?,int|1000",
			"guardtime"=>"How many new days will the guard work for?,int|30",
		),
		"prefs"=>array(
			"treeguard,title",
			"allprefs"=>"Preferences for treeguard,viewonly|",
		),	
	);
	return $info;
}
function treeguardconvert_install(){
	module_addhook("superuser");
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$id=$row['acctid'];
		$allprefs=unserialize(get_module_pref('allprefs',"treeguardconvert",$id));
		$allprefs['fgold']=get_module_pref("fgold","treeguard",$id);
		$allprefs['fwood']=get_module_pref("fwood","treeguard",$id);
		$allprefs['fturn']=get_module_pref("fturn","treeguard",$id);
		$allprefs['ftime']=get_module_pref("ftime","treeguard",$id);
		$allprefs['tguard']=get_module_pref("tguard","treeguard",$id);
		set_module_pref("allprefs",serialize($allprefs),"treeguardconvert",$id);
	}
	set_module_setting("makefence",get_module_setting("makefence","treeguard"),"treeguardconvert");
	set_module_setting("fencegold",get_module_setting("fencegold","treeguard"),"treeguardconvert");
	set_module_setting("fencewood",get_module_setting("fencewood","treeguard"),"treeguardconvert");
	set_module_setting("fenceturn",get_module_setting("fenceturn","treeguard"),"treeguardconvert");
	set_module_setting("treeguard",get_module_setting("treeguard","treeguard"),"treeguardconvert");
	set_module_setting("guardgold",get_module_setting("guardgold","treeguard"),"treeguardconvert");
	set_module_setting("guardtime",get_module_setting("guardtime","treeguard"),"treeguardconvert");

	output("`b`nPLEASE DO NOT UNINSTALL THE TREE GUARD CONVERTER MODULE YET.");
	output("`nYou should now UNINSTALL the OLD treeguard module.");
	output("`nAfter you have uninstalled the Old treeguard Module, Copy the new Treeguard to your module directory and install it.");
	output("`nThen go to the grotto to Converters: Convert treeguard.`n`n`b");
	return true;
}
function treeguardconvert_uninstall(){
	return true;
}
function treeguardconvert_dohook($hookname,$args){
	switch($hookname){
		case "superuser":
			addnav("Converters");
			addnav("Convert Treeguard","runmodule.php?module=treeguardconvert&op=super");
		break;
	}
	return $args;
}
function treeguardconvert_run(){
	global $session;
	$op = httpget('op');
	page_header("treeguard Converter");
	if ($op=="super"){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$id=$row['acctid'];
			$allprefs=get_module_pref("allprefs","treeguardconvert",$id);
			set_module_pref("allprefs",$allprefs,"treeguard",$id);
		}
		set_module_setting("makefence",get_module_setting("makefence","treeguardconvert"),"treeguard");
		set_module_setting("fencegold",get_module_setting("fencegold","treeguardconvert"),"treeguard");
		set_module_setting("fenceturn",get_module_setting("fenceturn","treeguardconvert"),"treeguard");
		set_module_setting("treeguard",get_module_setting("treeguard","treeguardconvert"),"treeguard");
		set_module_setting("guardgold",get_module_setting("guardgold","treeguardconvert"),"treeguard");
		set_module_setting("guardtime",get_module_setting("guardtime","treeguardconvert"),"treeguard");

		output("Conversion Complete.  You may now Uninstall the Treeguard Converter Module.");
		addnav("Navigation");
		addnav("Return to the Grotto","superuser.php");
		addnav("Manage Modules","modules.php");
		villagenav();
	}
page_footer();
}
?>