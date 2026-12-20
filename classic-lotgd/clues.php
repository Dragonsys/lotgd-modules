<?php 
function clues_getmoduleinfo(){
	$info = array(
		"name"=>"Hoan's Mystery",
		"version"=>"1.01",
		"author"=>"DaveS, idea by Sasquatch with bug fixes by Afkamm",
		"category"=>"Village",
		"download"=>"",
		"settings"=>array(
			"Hoan's Mystery,title",
			"cluesloc"=>"Where is Detective Hoan's Office?,location|".getsetting("villagename", LOCATION_FIELDS),
			"involved"=>"How many locations are possible locations for the assault?,range,6,10,1|6",
			"Note: There will be an equal number of suspects and weapons involved as there are locations,note",
			"days"=>"How many system-days will be allowed to solve the assault?,int|20",
			"between"=>"How many system-days between the start of a new assault?,int|5",
			"MUST be at least 2 days before the next assault,note",
			"gems"=>"How many gems does the winner get?,int|2",
			"gold"=>"How much gold does the winner get?,int|1000",
			"token"=>"Token gold reward for all other correct partcipants,int|100",
			"You may set this to zero,note",
			"name"=>"Name of the last winner:,|",
			"Assault Details,title",
			"announce"=>"How do you want to announce the beginning of the Mystery?,enum,0,None,1,News,2,Mass YoM,3,Scrolling Notice in Village,4,News+YoM,5,News+Scroll,6,YoM+Scroll,7,News+YoM+Scroll|7",
			"scroll"=>"Is the announcement scrolling today?,bool|0",
			"who"=>"Who was the victim?,enum,0,None,1,Palace Guard,2,Tax Collector,3,Archbishop,4,Regent,5,Royal Cartographer|1",
			"left"=>"Days left for this mystery to be solved:,int|-1",
			"Note: A negative number is a countdown until the next assault occurs,note",
			"aweapon"=>"Which weapon was used in the assault?,enum,0,None,1,Sleep Spell,2,Morning Star,3,Frying Pan,4,Magic Rope,5,Mild Hemlock,6,Dragon Dust,7,Putrid Dung,8,Coma Spell,9,Candlestick,10,Pillow|0",
			"alocation"=>"Which location did the assault occur?,enum,0,None,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop,7,Hall of Fame,8,Training,9,Bank,10,Gardens|0",
			"aperson"=>"Who committed the assault?,enum,0,None,1,Jester,2,Advisor,3,Duke,4,Sheriff,5,Count,6,Bishop,7,Councilman,8,Coiffeur,9,General,10,Cardinal|0",
			"inloc"=>"Which location has inside knowledge on the weapon today?,enum,0,None,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop,7,Hall of Fame,8,Training,9,Bank,10,Gardens|0",
			"turns"=>"How many turns does the player need to spend to find out if a location has inside knowledge?,int|1",
		),
		"prefs"=>array(
			"Hoan's Mystery,title",
			"start"=>"Has the player been to Hoan's Clues since the assault started?,bool|0",
			"asked"=>"Number of clues that can be asked today?,range,0,3,1|1",
			"turns"=>"How many times has player spent turns for inside knowledge today?,int|0",
			"solved"=>"Has the player solved this mystery correctly?,enum,0,No,1,Yes,2,Wrong Guess|0",
			"solvedhof"=>"How many times has this player solved the Mystery correctly?,int|0",
			"user_yom"=>"Would you like to receive a YoM when a new Mystery starts?,bool|1",
			"user_newday"=>"Would you like to receive a notice on the newday when a new Mystery is ongoing?,bool|1",
			"Note: This option may not be available depending on Administrator Settings,note",
		),
		"requires"=>array(
			"petshop" => "~ Petshop by Eth",
			"hauntedlibrary" => "~ Haunted Library by Chris Murray",
			"holidayhotel" =>"~ Holiday Hotel by Shannon Brown",
			"kitchen"=>"~ Saucy's Kitchen by Sichae",
			"haberdasher"=>"~ Deimos' Haberdashery by Red Yates",
			"sichshop"=>"~ Sichae's Apple Shop by Sichae",
		)
	);
	return $info;
}
function clues_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("footer-petshop");
	module_addhook("footer-hauntedlibrary");
	module_addhook("footer-holidayhotel");
	module_addhook("footer-kitchen");
	module_addhook("footer-haberdasher");
	module_addhook("footer-sichshop");
	module_addhook("footer-hof");
	module_addhook("footer-train");
	module_addhook("footer-bank");
	module_addhook("footer-gardens");
	return true;
}
function clues_uninstall(){
	return true;
}
function clues_dohook($hookname,$args){
	global $session;
	$op = httpget("op");
	require("modules/clues/dohook/$hookname.php");
	return $args;
}
function clues_run(){
	include("modules/clues/clues.php");
}
?>