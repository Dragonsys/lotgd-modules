<?php
function treeguard_getmoduleinfo(){
    $info = array(
        "name"=>"Tree Guard",
        "version"=>"5.2",
        "author"=>"DaveS",
        "category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=148",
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
			"Tree Guard User Preferences,title",
			"Note: Please edit with caution. Consider using the Allprefs Editor instead.,note",
			"allprefs"=>"Preferences for Tree Guard,textarea|",
        ),
		"requires"=>array(
			"lumberyard"=>"5.0|The Lumberyard by DaveS",
			"orchard"=>"5.0|Orchard XL by Spider, Billie Kennedy, Lonny Luberts, XL by DaveS",
		),
    );
	return $info;
}
function treeguard_install(){
    module_addhook("newday");
    module_addhook("orchard-hollowtree");
	module_addhook("allprefs");
	module_addhook("allprefnavs");
    return true;
}
function treeguard_uninstall(){
    return true;
}
function treeguard_dohook($hookname,$args){
	global $session;
	require("modules/treeguard/dohook/$hookname.php");
	return $args;
}

function treeguard_run(){
	include("modules/treeguard/treeguard.php");
}
?>