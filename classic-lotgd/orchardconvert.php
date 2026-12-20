<?php
function orchardconvert_getmoduleinfo(){
	$info = array(
		"name"=>"Fruit Orchard Converter",
		"version"=>"5.0",
		"author"=>"DaveS",
		"category"=>"Converter",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=148",
		"settings"=>array(
			"Fruit Orchard Settings,title",
			"version"=>"This the new XL version of the orchard,viewonly|1",
			"growth"=>"How many days does it take for a tree to grow?,int|10",
			"everyday"=>"Do the trees grow every single day?,bool|0",
			"Note: Select no if you only want the trees to grow when the user logs in.,note",
			"healfruit"=>"How many temp hitpoints are given per level of tree when eating fruit?,int|7",
			"treesinorchard"=>"How many different types of fruit trees are there to be the orchard?,range,1,20|20",
			"lodgeseed"=>"How many lodge points are needed to buy the 19th seed?,int|25",
			"dryrot"=>"Chance of encounter to get Fruit Tree Disease (FTD) in the Forest?,enum,0,None,1,4%,2,10%,3,25%,4,40%,5,75%,6,100%|2",
			"dryenable"=>"If FTD enabled when could they encounter it again?,enum,0,Anytime,1,1x Per System Newday,2,1x Per Newday,3,1x Per Dragonkill|3",
			"treecare"=>"Number of turns spent for a chance to save their tree if it gets Fruit Tree Disease?,int|5",
			"The current fruit tree will die if they do not spend these turns before the next newday,note",
			"treechance"=>"Percent chance tree will still die despite spending the needed turns trying to save it?,range,1,100,1|10",
			"orchardloc"=>"What city is the Orchard in?,location|".getsetting("villagename", LOCATION_FIELDS),
			"usehof"=>"Use Hall of Fame?,bool|1",
			"perpage"=>"How many trees per page in Hall of Fame?,int|25",
		),
		"prefs"=>array(
			"Converter - Fruit Orchard,title",
			"allprefs"=>"All pref for new orchard:,viewonly|",
		),	
		"requires"=>array(
			"orchard"=>"1.0|by Spider, Billie Kennedy, Lonny Luberts",
		),
	);
	return $info;
}
function orchardconvert_install(){
	module_addhook("superuser");
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		//output("`nconverting account %s",$row['acctid']);
		$id=$row['acctid'];
		$allprefs=unserialize(get_module_pref('allprefs',"orchardconvert",$id));
		$allprefs['seed']=get_module_pref("seed","orchard",$id);
		$allprefs['found']=get_module_pref("found","orchard",$id);
		$allprefs['tree']=get_module_pref("tree","orchard",$id);
		$allprefs['treegrowth']=get_module_pref("treegrowth","orchard",$id);
		$allprefs['dietreehit']=get_module_pref("dietreehit","orchard",$id);
		$allprefs['dieingtree']=get_module_pref("dieingtree","orchard",$id);
		$allprefs['monsterid']=get_module_pref("monsterid","orchard",$id);
		$allprefs['monsterlevel']=get_module_pref("monsterlevel","orchard",$id);
		$allprefs['monstername']=get_module_pref("monstername","orchard",$id);
		$allprefs['pegstory']=get_module_pref("pegstory","orchard",$id);
		$allprefs['bankkey']=get_module_pref("bankkey","orchard",$id);
		$allprefs['mespiel']=get_module_pref("mespiel","orchard",$id);
		$allprefs['meplay']=get_module_pref("meplay","orchard",$id);
		$allprefs['menumb']=get_module_pref("menumb","orchard",$id);
		$allprefs['caspiel']=get_module_pref("caspiel","orchard",$id);
		$allprefs['caplay']=get_module_pref("caplay","orchard",$id);
		$allprefs['canumb']=get_module_pref("canumb","orchard",$id);
		$allprefs['bellyrub']=get_module_pref("bellyrub","orchard",$id);	
		$allprefs['pegplay']=get_module_pref("pegplay","orchard",$id);
		$allprefs['dragonseedage']=get_module_pref("dragonseedage","orchard",$id);
		$allprefs['hadfruittoday']=get_module_pref("hadfruittoday","orchard",$id);
		set_module_pref("allprefs",serialize($allprefs),"orchardconvert",$id);
		set_module_pref("user_stat",get_module_pref("user_stat","orchard",$id),"orchardconvert",$id);
		
	}
	set_module_setting("version",get_module_setting("version","orchard"),"orchardconvert");
	set_module_setting("growth",get_module_setting("growth","orchard"),"orchardconvert");
	set_module_setting("everyday",get_module_setting("everyday","orchard"),"orchardconvert");
	set_module_setting("healfruit",get_module_setting("healfruit","orchard"),"orchardconvert");
	set_module_setting("treesinorchard",get_module_setting("treesinorchard","orchard"),"orchardconvert");
	set_module_setting("lodgeseed",get_module_setting("lodgeseed","orchard"),"orchardconvert");
	set_module_setting("dryrot",get_module_setting("dryrot","orchard"),"orchardconvert");
	set_module_setting("dryenable",get_module_setting("dryenable","orchard"),"orchardconvert");
	set_module_setting("treecare",get_module_setting("treecare","orchard"),"orchardconvert");
	set_module_setting("treechance",get_module_setting("treechance","orchard"),"orchardconvert");
	set_module_setting("orchardloc",get_module_setting("orchardloc","orchard"),"orchardconvert");
	set_module_setting("usehof",get_module_setting("usehof","orchard"),"orchardconvert");
	set_module_setting("perpage",get_module_setting("perpage","orchard"),"orchardconvert");
	output("`b`nPLEASE DO NOT UNINSTALL THE ORCHARD CONVERTER MODULE YET.");
	output("`nYou should now UNINSTALL the OLD ORCHARD module.");
	output("`nAfter you have uninstalled the Old Orchard Module, Copy the new Fruit Orchard to your module directory and install it.");
	output("`nThen go to the grotto to Converters: Convert Fruit Orchard.`n`n`b");
	return true;
}
function orchardconvert_uninstall(){
	return true;
}
function orchardconvert_dohook($hookname,$args){
	switch($hookname){
		case "superuser":
			addnav("Converters");
			addnav("Convert Fruit Orchard","runmodule.php?module=orchardconvert&op=super");
		break;
	}
	return $args;
}
function orchardconvert_run(){
	global $session;
	$op = httpget('op');
	page_header("Fruit Orchard Converter");
	if ($op=="super"){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$id=$row['acctid'];
			$allprefs=get_module_pref("allprefs","orchardconvert",$id);
			set_module_pref("allprefs",$allprefs,"orchard",$id);
			set_module_pref("user_stat",get_module_pref("user_stat","orchardconvert",$id),"orchard",$id);
		}
		set_module_setting("version",get_module_setting("version","orchardconvert"),"orchard");
		set_module_setting("growth",get_module_setting("growth","orchardconvert"),"orchard");
		set_module_setting("everyday",get_module_setting("everyday","orchardconvert"),"orchard");
		set_module_setting("healfruit",get_module_setting("healfruit","orchardconvert"),"orchard");
		set_module_setting("treesinorchard",get_module_setting("treesinorchard","orchardconvert"),"orchard");
		set_module_setting("lodgeseed",get_module_setting("lodgeseed","orchardconvert"),"orchard");
		set_module_setting("dryrot",get_module_setting("dryrot","orchardconvert"),"orchard");
		set_module_setting("dryenable",get_module_setting("dryenable","orchardconvert"),"orchard");
		set_module_setting("treecare",get_module_setting("treecare","orchardconvert"),"orchard");
		set_module_setting("treechance",get_module_setting("treechance","orchardconvert"),"orchard");
		set_module_setting("orchardloc",get_module_setting("orchardloc","orchardconvert"),"orchard");
		set_module_setting("usehof",get_module_setting("usehof","orchardconvert"),"orchard");
		set_module_setting("perpage",get_module_setting("perpage","orchardconvert"),"orchard");
		output("Conversion Complete.  You may now Uninstall the Fruit Orchard Converter Module.");
		addnav("Navigation");
		addnav("Return to the Grotto","superuser.php");
		addnav("Manage Modules","modules.php");
		villagenav();
	}
page_footer();
}
?>