<?php
function ruinworld1_getmoduleinfo(){
	$info = array(
		"name"=>"Ruin World 1: Advanced Weapons Shop",
		"version"=>"5.23",
		"author"=>"DaveS",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=986",
		"settings"=>array(
			"Ruin World 1: Advanced Weapons Shop,title",
			"shopname"=>"What is the name of the shop?,text|Guns and Amo Store",
			"forest"=>"Chance to encounter in the forest:,range,1,100,1|100",
			"mindk"=>"Minimum dks for player to encounter the Advanced Weapons Shop:,int|0",
			"allowp"=>"Allow players to buy a different Advanced Weapon if they don't like the first one?,bool|0",
			"weaplose"=>"Make player lose old weapon when they leave the store?,bool|1",
			"ndweapon"=>"If they lost their weapon: Which weapon do they have at the next new day?,text|Fists",
			"armolose"=>"Make player lose armor when they leave the store?,bool|1",
			"ndarmor"=>"If they lost their armor: Which armor do they have upon leaving?,text|T-Shirt",
			"Weapon 1,title",
			"`%Set gem amount to zero to disable the option of paying with gems,note",
			"weapon1"=>"`^What is the name of Weapon 1?,text|`^Beretta",
			"goldw1"=>"`^How much gold does Weapon 1 cost?,int|100",
			"gemw1"=>"`^How many gems does Weapon 1 cost if no gold available?,int|1",
			"atkw1"=>"`^What is Weapon 1's Attack benefit modifier?,floatrange,1.0,3.0,0.1|1.2",
			"defw1"=>"`^What is Weapon 1's Defense penalty modifier?,floatrange,0.60,1.00,0.01|.97",
			"Weapon 2,title",
			"`^Set gold amount to zero to disable the sale of that weapon,note",
			"`%Set gem amount to zero to disable the option of paying with gems,note",
			"weapon2"=>"`@What is the name of Weapon 2?,text|`@Colt 45",
			"goldw2"=>"`@How much gold does Weapon 2 cost?,int|300",
			"gemw2"=>"`@How many gems does Weapon 2 cost if no gold available?,int|2",
			"levelw2"=>"`@Minimum level before player could buy Weapon 2:,int|3",
			"dkw2"=>"`@Minimum number of dks before player can buy Weapon 2:,int|0",
			"atkw2"=>"`@What is Weapon 2's Attack benefit modifier?,floatrange,1.0,3.0,0.1|1.4",
			"defw2"=>"`@What is Weapon 2's Defense penalty modifier?,floatrange,0.60,1.00,0.01|.95",
			"Weapon 3,title",
			"`^Set gold amount to zero to disable the sale of that weapon,note",
			"`%Set gem amount to zero to disable the option of paying with gems,note",
			"weapon3"=>"`!What is the name of Weapon 3?,text|`!Shotgun",
			"goldw3"=>"`!How much gold does Weapon 3 cost?,int|500",
			"gemw3"=>"`!How many gems does Weapon 3 cost if no gold available?,int|3",
			"levelw3"=>"`!Minimum level before player could buy Weapon 3:,int|5",
			"dkw3"=>"`!Minimum number of dks before player can buy Weapon 3:,int|0",
			"atkw3"=>"`!What is Weapon 3's Attack benefit modifier?,floatrange,1.0,3.0,0.1|1.6",
			"defw3"=>"`!What is Weapon 3's Defense penalty modifier?,floatrange,0.60,1.00,0.01|.93",
			"Weapon 4,title",
			"`^Set gold amount to zero to disable the sale of that weapon,note",
			"`%Set gem amount to zero to disable the option of paying with gems,note",
			"weapon4"=>"`%What is the name of Weapon 4?,text|`%Rifle",
			"goldw4"=>"`%How much gold does Weapon 4 cost?,int|850",
			"gemw4"=>"`%How many gems does Weapon 4 cost if no gold available?,int|4",
			"levelw4"=>"`%Minimum level before player could buy Weapon 4:,int|7",
			"dkw4"=>"`%Minimum number of dks before player can buy Weapon 4:,int|0",
			"atkw4"=>"`%What is Weapon 4's Attack benefit modifier?,floatrange,1.0,3.0,0.1|1.8",
			"defw4"=>"`%What is Weapon 4's Defense penalty modifier?,floatrange,0.60,1.00,0.01|.91",
			"Weapon 5,title",
			"`^Set gold amount to zero to disable the sale of that weapon,note",
			"`%Set gem amount to zero to disable the option of paying with gems,note",
			"weapon5"=>"`\$What is the name of Weapon 5?,text|`\$Uzi",
			"goldw5"=>"`\$How much gold does Weapon 5 cost?,int|1100",
			"gemw5"=>"`\$How many gems does Weapon 5 cost if no gold available?,int|5",
			"levelw5"=>"`\$Minimum level before player could buy Weapon 5:,int|9",
			"dkw5"=>"`\$Minimum number of dks before player can buy Weapon 5:,int|0",
			"atkw5"=>"`\$What is Weapon 5's Attack benefit modifier?,floatrange,1.0,3.0,0.1|2.0",
			"defw5"=>"`\$What is Weapon 5's Defense penalty modifier?,floatrange,0.60,1.00,0.01|.85",
			"Weapon 6,title",
			"`^Set gold amount to zero to disable the sale of that weapon,note",
			"`%Set gem amount to zero to disable the option of paying with gems,note",
			"weapon6"=>"`QWhat is the name of Weapon 6?,text|`QAK 47",
			"goldw6"=>"`QHow much gold does Weapon 6 cost?,int|2200",
			"gemw6"=>"`QHow many gems does Weapon 6 cost if no gold available?,int|6",
			"levelw6"=>"`QMinimum level before player could buy Weapon 6:,int|12",
			"dkw6"=>"`QMinimum number of dks before player can buy Weapon 6:,int|0",
			"atkw6"=>"`QWhat Weapon 6's Attack benefit modifier?,floatrange,1.0,3.0,0.1|2.2",
			"defw6"=>"`QWhat Weapon 6's Defense penalty modifier?,floatrange,0.60,1.00,0.01|.75",
		),
		"prefs"=>array(
			"Ruinworld 1 User Preferences,title",
			"Note: Please edit with caution. Consider using the Allprefs Editor instead.,note",
			"allprefs"=>"Preferences for Ruinworld 1,textarea|",
		),
	);
	return $info;
}
function ruinworld1_chance() {
	global $session;
	$ret= get_module_setting('forest','ruinworld1');
	$allprefs=unserialize(get_module_pref('allprefs','ruinworld1',$id));
	if ($session['user']['dragonkills']<get_module_setting("mindk","ruinworld1")||$allprefs['purchased']==1) $ret=0;
	return $ret;
}
function ruinworld1_install(){
	module_addeventhook("forest","require_once(\"modules/ruinworld1.php\");
	return ruinworld1_chance();");
	module_addhook("newday");
	module_addhook("footer-weapons");
	module_addhook("dragonkill");
	module_addhook("allprefs");
	module_addhook("allprefnavs");
	return true;
}
function ruinworld1_uninstall(){
	return true;
}
function ruinworld1_dohook($hookname,$args){
	require("modules/ruinworld1/dohook/$hookname.php");
	return $args;
}
function ruinworld1_runevent($type) {
	redirect("runmodule.php?module=ruinworld1&op=enter&op2=1");
}
function ruinworld1_run(){
	include("modules/ruinworld1/ruinworld1.php");
}
?>