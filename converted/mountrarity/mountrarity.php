<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/*
Mount Rarity
File: mountrarity.php
Author:  Red Yates aka Deimos
Date:    1/10/2005
Version: 1.1 (1/16/2005)

Attaches a setting to each mount for rarity percentage.
Each game day the module roles for each mount to be available or not.
Done by request of the jcp.

v1.02
Fixed stupid error wherein nothing actually happened.

v1.1
Made changes so that it blocks the navs on every stables page, not just the
main.
Flipped the available/unavailable pref for more sensible boolean operating.

*/
// translator ready
// addnews ready
// mail ready

function mountrarity_getmoduleinfo(){
	$info=array(
		"name"=>"Mount Rarity",
		"version"=>"2.0.1",
		"author"=>"`\$Red Yates`0<br>Converted by Eric Baugh",
		"category"=>"Mounts",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mountrarity/mountrarity.zip",
		"settings"=>array(
			"Mount Rarity settings,title",
			"showout"=>"Show missing mounts list,bool|0",
		),
		"prefs-mounts"=>array(
			"Mount Rarity Mount Preferences,title",
			"rarity"=>"Percentage chance of mount being available each day,range,1,100,1|100",
			"unavailable"=>"Is mount unavailable today,bool|0",
		),
	);
	return $info;
}

function mountrarity_install(){
	module_addhook("newday-runonce");
	module_addhook("mountfeatures");
	module_addhook("stables-desc");
	module_addhook("stables-nav");
	module_addhook("boughtmount");
	return true;
}

function mountrarity_uninstall(){
	return true;
}

function mountrarity_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "newday-runonce":
		$result=db_query("SELECT mountid FROM ".db_prefix("mounts")." WHERE mountactive=1");
		foreach ($result as $row) {
			$id=(int)$row['mountid'];
			$rarity=(int)get_module_objpref("mounts",$id,"rarity","mountrarity");
			if (e_rand(1,100)>$rarity) {
				set_module_objpref("mounts", $id, "unavailable", 1, "mountrarity");
			} else {
				// You need to reset the availability if it's not unavailable
				// otherwise, it never becomes available again!
				set_module_objpref("mounts", $id, "unavailable", 0, "mountrarity");
			}
		}
		break;
	case "mountfeatures":
		$rarity=get_module_objpref("mounts",(int)($args['id'] ?? 0),"rarity","mountrarity");
		$args['features']['Rarity']=$rarity;
		break;
	case "stables-desc":
		if (get_module_setting("showout","mountrarity")){
			$result=db_query("SELECT mountid, mountname FROM ".db_prefix("mounts")." WHERE mountactive=1");
			output("`nA sign by the door proclaims that the following mounts are out of stock for today:");
			foreach ($result as $row) {
				$out=get_module_objpref("mounts",(int)$row['mountid'],"unavailable","mountrarity");
				if ($out){
					output("`n%s",$row['mountname']);
				}
			}
		}else{
			output("`nIf you don't see something you like today, perhaps you should check again tomorrow.");
		}
		break;
	case "stables-nav":
		$result=db_query("SELECT mountid FROM ".db_prefix("mounts")." WHERE mountactive=1");
		foreach ($result as $row) {
			$id=(int)$row['mountid'];
			$out=get_module_objpref("mounts",$id,"unavailable","mountrarity");
			if ($out) blocknav("stables.php?op=examine&id=$id");
		}
		break;
	case "boughtmount":
		// The stables ask this hook inside the purchase. A mount that is out of stock cannot be bought even from a page
		// that was shown before it went out of stock: the game refuses the purchase and changes nothing.
		$id=(int)($session['user']['hashorse'] ?? 0);
		if ($id>0 && (int)get_module_objpref("mounts",$id,"unavailable","mountrarity")===1) {
			throw new DomainException('This mount is out of stock today.');
		}
		break;
	}
	return $args;
}
