<?php
//BEGIN LISTING ALL THE MODULE INFO
function totalinventory_getmoduleinfo(){
	$info = array(
		"name"=>"Total Inventory Module",
		"version"=>"1.00",
		"author"=>"BWatford",
		"category"=>"General",
		"download"=>"http://lotgdserver.com/downloads/totalinventory0.zip",
		"description"=>"Displays players total inventory in one screen",
		"override_forced_nav"=>true,
	);
	return $info;
}

//END LISTING ALL THE MODULE INFO

//BEGIN INSTALL CODE
function totalinventory_install(){
	module_addhook_priority("charstats",1,"totalinventory_dohook1");
	module_addhook_priority("charstats",INT_MAX,"totalinventory_dohook2");
        return true;
}

//END INSTALL CODE

//BEGIN UNINSTALL CODE
function totalinventory_uninstall(){
        return true;
}

//END UNINSTALL CODE

//BEGIN MODULE HOOKING CODE
function totalinventory_dohook1($hookname,$args){
	global $session;
        switch($hookname){
		case "charstats":
		//BLOCKING SUPPORTED MODS FROM DISPLAYING SEPERATE STATS
		blockmodule("trading");
		blockmodule("clinic");
		blockmodule("lumberyard");
		blockmodule("quarry");
		blockmodule("metalmine");
		blockmodule("oceanquest");
		blockmodule("runes");
		//DISPLAYING THE INVENTORY LINK
		$display.="<a href='runmodule.php?module=totalinventory' onClick=\"".popup("runmodule.php?module=totalinventory").";return false;\" target='_blank' align='center' class=\"charinfo\" style=\"font-size:10px\">View Contents</a>";	
		addcharstat("Equipment Info");
		addcharstat("Equipment List", $display);
		addnav("","runmodule.php?module=totalinventory");
		break;
	}
	return $args;
	}
function totalinventory_dohook2($hookname,$args){
	global $session;
        switch($hookname){
		case "charstats":
		//UNBLOCKING SUPPORTED MODS IN CASE THEY WANT TO GO DO SOMETHING ELSE
		unblockmodule("trading");
		unblockmodule("clinic");
		unblockmodule("lumberyard");
		unblockmodule("quarry");
		unblockmodule("metalmine");
		unblockmodule("oceanquest");
		unblockmodule("runes");
		break;
	}
	return $args;
	}

//END MODULE HOOKING CODE

//STARTING  INVENTORY DISPLAY
function totalinventory_run(){
	global $session, $playermount;
	popup_header("Your Inventory");
	$myname=$session['user']['name'];
	rawoutput("<center><TABLE BORDERCOLOR=#330000 cellpadding=10 width=80% background=\"modules/totalinventory/t0006.gif\" border=1><TR><TD background=\"modules/totalinventory/wood.jpg\"><font color='yellow'><b><center>Backpack</center></b></font></TD><TD background=\"modules/totalinventory/wood.jpg\"><font color='yellow'><b><center>Pouch</center></b></font></TD><TD background=\"modules/totalinventory/wood.jpg\"><font color='yellow'><b><center>Equipped Items</center></b></font></TD></TR><TR><TD valign=top>");

//*****STARTING BACKPACK  DISPLAY*****
	require_once("modules/totalinventory/backpack.php");

//*****ENDING BACKPACK  DISPLAY*****
	rawoutput("</TD><TD valign=top>");

//*****STARTING POUCH  DISPLAY*****
	require_once("modules/totalinventory/pouch.php");

//*****ENDING POUCH  DISPLAY*****  
	rawoutput("</TD><TD valign=top>");

//*****STARTING EQUIPPED  DISPLAY*****
	require_once("modules/totalinventory/equipped.php");

//*****ENDING EQUIPPED  DISPLAY*****
	rawoutput("</TD></TR><TR><TD background=\"modules/totalinventory/wood.jpg\"><font color='yellow'><b><center>Sack</center></b></font><TD background=\"modules/totalinventory/wood.jpg\"><font color='yellow'><b><center>Magic Items</center></b></font><TD background=\"modules/totalinventory/wood.jpg\"><font color='yellow'><b><center>Mounts, Pets & Companions</center></b></font></TD></TR>");
	rawoutput("<TR><TD valign=top>");

//*****STARTING SACK  DISPLAY*****
	require_once("modules/totalinventory/sack.php");

//*****ENDING SACK  DISPLAY*****
	rawoutput("</TD><TD valign=top>");

//*****STARTING MAGIC ITEMS  DISPLAY*****
	require_once("modules/totalinventory/magic.php");

//*****ENDING MAGIC ITEMS  DISPLAY*****
	rawoutput("</TD><TD valign=top>");

//*****STARTING MOUNT/PETS/COMPANIONS  DISPLAY*****
	require_once("modules/totalinventory/mounts.php");

//*****ENDING MOUNT/PETS/COMPANION  DISPLAY*****

	rawoutput("</TR></TD></TABLE></center>");
output("Total Inventory Module - Version 1.0 - By BWatford");
	popup_footer();
}
?>