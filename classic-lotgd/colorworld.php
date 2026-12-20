<?php
//Date:  May 30, 2006
function colorworld_getmoduleinfo(){
	$info = array(
		"name"=>"Color World Store",
		"version"=>"5.2",
		"author"=>"DaveS",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1134",
		"settings"=>array(
			"Color World Store,title",
			"colorshoploc"=>"Where does the Color Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"storename"=>"What is the name of the store?,text|`!C`#o`@l`^o`Qr `\$S`%h`!o`#p",
			"owner"=>"Who is the store owner?,text|Douglas",
			"dkenter"=>"1: Dks needed to enter the store and change their name color?,int|10",
			"perdkname"=>"Allow players to change their name color only once per dk?,bool|1",
			"dkncharge"=>"Start charging gold/gems for name color change after how many dks?,int|25",
			"dkncost1"=>"How much gold charged for name color changing per x dks after the charge starts?,int|100",
			"dkncost2"=>"How many gems charged for name color changing per x dks after the charge starts?,int|1",
			"dkncostx"=>"x = How many dks between increase in price for changing the name?,int|10",
			"dktitle"=>"2: How many more dks than 1 needed to change the title color?,int|25",
			"perdktitle"=>"Allow players to change their title color only once per dk?,bool|1",
			"dktcharge"=>"Start charging gold/gems for title color change after how many dks?,int|30",
			"dktcost1"=>"How much gold charged for title color changing per x dks after the charge starts?,int|200",
			"dktcost2"=>"How many gems charged for title color changing per x dks after the charge starts?,int|1",
			"dktcostx"=>"x = How many dks between increase in price for changing the title?,int|10",
		),
		"prefs"=>array(
			"Color World Store,title",
			"allprefs"=>"Preferences for Color World,textarea|",
			"Note: Please edit with caution. Consider using the Allprefs Editor instead.,note",
		),
	);
	return $info;
}

function colorworld_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("dragonkill");
	module_addhook("allprefs");
	module_addhook("allprefnavs");
	return true;
}

function colorworld_uninstall(){
	return true;
}

function colorworld_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("colorshoploc")) {
				set_module_setting("colorshoploc", $args['new']);
			}
		}
	break;
	case "village":
		if ($session['user']['location'] == get_module_setting("colorshoploc") && $session['user']['dragonkills']>=get_module_setting("dkenter")){
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
    		tlschema();
			addnav(array("%s",get_module_setting("storename")),"runmodule.php?module=colorworld&op=enter");
		}
	break;
	case "newday":
	break;
	case "dragonkill":
		$allprefs=unserialize(get_module_pref('allprefs'));
		$allprefs['namecolordk']=0;
		$allprefs['nametitledk']=0;
		set_module_pref('allprefs',serialize($allprefs));
	break;
	case "allprefs": case "allprefnavs":
		if ($session['user']['superuser'] & SU_EDIT_USERS){
			$id=httpget('userid');
			addnav("Village Modules");
			addnav("Color World","runmodule.php?module=colorworld&op=superuser&subop=edit&userid=$id");
		}
	break;
	}
	return $args;
}
function colorworld_run(){
	include("modules/colorworld/colorworld.php");
}
?>