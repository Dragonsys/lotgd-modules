<?php
/**
* Version:   1.1
* Date:      November 19, 2005
* Author:    Kevin Hatfield - Arune http://www.dragonprime.net
* LOGD VER:  Module for 0.9.8
*
* Version:	1.2
* Updated:	July 4, 2007 by Dragon89 to work correctly with the usechow module
* Fixes:	set module priority so that modules run in correct order: 
*           bladder, odor, usechow then supriv which allows the prefs to be set correctly
*/

function supriv_getmoduleinfo(){
    $info = array(
        "name"=>"SU-Priv Module",
        "author"=>"<a href=\"http://logd.ecsportal.com\" target=_new>Arune - Kevin Hatfield</a> bug fixes by Dragon89",
        "version"=>"1.2",
        "category"=>"Administrative",
		"download"=>"http://dragonprime.net/",
		"description"=>"Removes the need for Super Users to Eat/Bathe/Drink",
        "prefs"=>array(
            "noincrement"=>"Reset hunger/bladder/odor every newday for this user?,bool|0",
		), 
	);
    return $info;
}
function supriv_install(){
	if (!is_module_active('supriv')){
		output("`4Installing SU-Priv Module.`n");
	} else {
		output("`4Updating SU-Priv Module.`n");
	}
	module_addhook("newday");
	module_addhook_priority("newday",75,"supriv_newday_low_priority");
	return true;
}
function supriv_uninstall(){
	return true;
}
function supriv_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "newday":
		set_module_pref("bladder",0,"bladder",$session['user']['acctid']);
		set_module_pref("odor",0,"odor",$session['user']['acctid']);
		break;
	}
	return $args;
}
function supriv_newday_low_priority($hookname, $args){
	global $session;
	switch($hookname) {
		case "newday":
		if(get_module_pref("noincrement")==1) {
			set_module_pref("chow",12367,"usechow",$session['user']['acctid']);
			set_module_pref("hunger", 0,"usechow",$session['user']['acctid']);
		}
		break;
	}
	return $args;
}	
function supriv_run(){
}
?>