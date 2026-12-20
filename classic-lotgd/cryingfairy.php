<?php
function cryingfairy_getmoduleinfo(){
	$info = array(
		"name"=>"Crying Fairy",
		"author"=>"Aelia",
		"version"=>"1.0",
		"category"=>"Forest",
		"download"=>"",
		"settings"=>array(
			"Crying Fairy,title",
			"fairyloc"=>"Which forest does the Fairy live in?,location|".getsetting("villagename", LOCATION_FIELDS),
			"Note: Do NOT leave the Fairy in a city without a Forest!,note",
			"mindk"=>"Minimum number of dks required to find the fairy:,int|25",
			"chance"=>"Chance to encounter Crying Fairy in the forest:,range,1,100,1|30",
			"mountid"=>"What is the number for the mount that is won?,int|337",
			"Materials,title",
			"squares"=>"How many squares of wood are needed?,int|20",
			"blocks"=>"How many blocks of stone are needed?,int|20",
			"metal3"=>"How much many grams of mithril is needed?,int|1000",
			"metal2"=>"How much many grams of copper is needed?,int|1000",
			"metal1"=>"How much many grams of iron ore is needed?,int|1000",
			"unicorn"=>"How much gold does the unicorn horn cost?,int|50000",
			"turns"=>"How many turns does it take to assemble the machine?,int|50",
			"maxturns"=>"How many turns per day can a player spend building the machine?,int|5",
			"research"=>"How many turns for each of the 9 items does it take for research?,int|3",
			"wait"=>"Newdays to wait until visiting Lexa again if you have been cursed?,int|25",
		),
		"prefs"=>array(
			"Crying Fairy,title",
			"points"=>"How many points does the player have?,int|0",
			"encounter"=>"Has the player encountered the forest event today?,bool|0",
			"firstvisit"=>"Has the player had a first visit to the event?,bool|0",
			"agreed"=>"Has the player agreed to gather materials for the fairy?,enum,-1,Declined,0,No,1,Yes - To Machine,2,Yes - Working,3,Yes - All Materials Gathered,4,Yes - Machine Assembled,5,Curse,6,Yes - Finished with Quest|0",
			"squares"=>"How much wood has the player given?,int|0",
			"blocks"=>"How much stone has the player given?,int|0",
			"metal3"=>"How much mithril has the player given?,int|0",
			"metal2"=>"How much copper has the player given?,int|0",
			"metal1"=>"How much iron ore has the player given?,int|0",
			"salve"=>"Has player obtained the anesthetic salve?,enum,0,No,1,Met Healer,2,Met Cedrick,3,Guessed Wrong,4,Got EtOH,5,Got Salve,6,Given|0",
			"jewel"=>"Has player obtained the magic jewel?,enum,0,No,1,Received,2,Given|0",
			"sand"=>"Has player obtained the sand?,enum,0,No,1,Day 1 Wait,2,Day 2,3,Day 2 Wait,4,Day 3,5,Day 3 Wait,6,Day 4,7,Day 4 Wait,8,Day 5,9,Complete,10,Given|0",
			"unicornpay"=>"How much has the player put towards the Unicorn Horn?,int|0",
			"unicorn"=>"Did the player get the Unicorn Horn yet?,enum,0,No,1,Fighting,2,Lost,3,Ready to Rechallenge,4,Received,5,Given|0",
			"turns"=>"How many turns has the player spent assembling the machine?,int|0",
			"turntoday"=>"How many turns has the player spent assembling the machine today?,int|0",
			"research"=>"What research has the player just finished?,enum,0,None,1,Wood,2,Stone,3,Mithril,4,Copper,5,Iron Ore,6,Anesthetic Salve,7,Gypsym,8,Magic Jewel,9,Completed - Unicorn Horn|0",
			"researched"=>"Has the player researched today?,int|0",
			"wait"=>"How many days has the player waited after getting cursed?,int|0",
		),
		"requires"=>array(
			"lumberyard"=>"Lumberyard by DaveS",
			"metalmine"=>"Metal Mine by DaveS",
			"quarry"=>"Quarry by DaveS",
			"beach"=>"Beach Resort by eph",
			"raide"=>"Ramius's Aide by eph",
			"library"=>"Library by Chris Vorndran",
			"alignment"=>"Alignment",
			"mountupgrade"=>"Mount Upgrade, expanded by Aelia"
		),
	);
	return $info;
}
function cryingfairy_chance() {
	global $session;
	if (get_module_pref("encounter",'cryingfairy')==1 || $session['user']['dragonkills']<get_module_setting("mindk","cryingfairy")) $ret=0;
	else $ret= get_module_setting('chance','cryingfairy');
	return $ret;
}
function cryingfairy_install(){
	module_addhook("newday");
	module_addhook("forest");
	module_addhook("footer-healer");
	module_addhook("footer-inn");
	module_addhook("footer-raide");
	module_addhook("footer-weapons");
	module_addhook("footer-beach");
	module_addhook("footer-hof");
	module_addhook("library");
	module_addeventhook("forest","require_once(\"modules/cryingfairy.php\"); 
	return cryingfairy_chance();");
	return true;
}
function cryingfairy_uninstall(){
	return true;
}
function cryingfairy_dohook($hookname,$args){
	global $session;
	$op = httpget("op");
	$op2= httpget("op2");
	require("modules/cryingfairy/dohook/$hookname.php");
	return $args;
}

function cryingfairy_runevent($type){
	require("modules/cryingfairy/cryingfairy_runevent.php");
}
function cryingfairy_run(){
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$op3 = httpget('op3');
	page_header("Lexa's Machine");
	include("modules/cryingfairy/cryingfairy_$op.php");
  page_footer();
}
?>