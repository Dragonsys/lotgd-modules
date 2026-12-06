<?php

function ruinworld3_getmoduleinfo(){
	$info = array(
		"name"=>"Ruin World 3: The Pyramid",
		"version"=>"5.2",
		"author"=>"DaveS and MaryAnn",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1053",
		"settings"=>array(
			"Ruin world 3: The Pyramid,title",
			"mindk"=>"Minimum dks for player to find the Pyramid in the forest:,int|11",
			"minlvl"=>"Minimum level for player to find the Pyramid in the forest:,int|1",
			"forest"=>"Chance to encounter in the forest:,range,5,100,5|50",
		),
		"prefs"=>array(
			"Ruin World 3: The Pyramid,title",
			"maze"=>"Pyramid Maze,viewonly|",
			"pqtemp"=>"Temporary Information,viewonly|",
			"Allprefs,title",
			"Note: Please edit with caution. Consider using the Allprefs Editor instead.,note",
			"allprefs"=>"Preferences for Ruin World 3,textarea|",
		),
	);
	return $info;
}
function ruinworld3_chance() {
	global $session;
	$ret= get_module_setting('forest','ruinworld3');
	$allprefs=unserialize(get_module_pref('allprefs','ruinworld3',$session['user']['acctid']));
	if ($session['user']['level']<get_module_setting("minlvl","ruinworld3")||$session['user']['dragonkills']<=get_module_setting("mindk","ruinworld3")||$allprefs['encountered']==1) $ret=0;
	return $ret;
}
function ruinworld3_install(){
	module_addeventhook("forest","require_once(\"modules/ruinworld3.php\");
	return ruinworld3_chance();");
	module_addhook("newday");	
	module_addhook("allprefs");
	module_addhook("allprefnavs");
	return true;
}
function ruinworld3_uninstall(){
	return true;
}
function ruinworld3_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "newday":
			clear_module_pref('allprefs');
		break;
		case "allprefs": case "allprefnavs":
			if ($session['user']['superuser'] & SU_EDIT_USERS){
				$id=httpget('userid');
				addnav("Forest Specials");
				addnav("Ruin World 3: The Pyramid","runmodule.php?module=ruinworld3&op=superuser&subop=edit&userid=$id");
			}
		break;
	}
	return $args;
}
function ruinworld3_runevent($type) {
	redirect("runmodule.php?module=ruinworld3&op=enter1");
}
function ruinworld3_run(){
	include("modules/ruinworld3/ruinworld3.php");
}
?>