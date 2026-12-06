<?php
function namemod_getmoduleinfo(){
	$info = array(
		"name"=>"Core Names: 2 Cities",
		"version"=>"1.01",
		"author"=>"DaveS",
		"category"=>"Administrative",
		"download"=>"",
		"settings"=>array(
			"City 1,title",
			"loc1"=>"Location of these Programs:,location|".getsetting("villagename", LOCATION_FIELDS),
			"forestmod1"=>"Modify the name of the Forest in this location?,bool|0",
			"Note: This module does not allow the forest to exist in the Capital City.,note",
			"forestnew1"=>"What is the name of the forest in this location?,bool|0",
			"mercenarycampmod1"=>"Modify the name of the Mercenary Camp in this location?,bool|0",
			"mercenarycampnew1"=>"What is the new name of this Mercenary Camp?,text|",
			"lodgemod1"=>"Modify the name of the Lodge in this location?,bool|0",
			"lodgenew1"=>"What is the new name of this Lodge?,text|",
			"weaponmod1"=>"Modify the name of the Weapons Store in this location?,bool|0",
			"weaponnew1"=>"What is the new name of this Weapons Store?,text|",
			"armormod1"=>"Modify the name of the Armor Store in this location?,bool|0",
			"armornew1"=>"What is the new name of this Armor Store?,text|",
			"bankmod1"=>"Modify the name of the Bank in this location?,bool|0",
			"banknew1"=>"What is the new name of this Bank?,text|",
			"gypsymod1"=>"Modify the name of the Gyspy Hut in this location?,bool|0",
			"gypsynew1"=>"What is the new name of this Gypsy Hut?,text|",
			"gardensmod1"=>"Modify the name of the Gardens in this location?,bool|0",
			"gardensnew1"=>"What is the new name of this Gardens?,text|",
			"rockmod1"=>"Modify the name of the Curious Looking Rock in this location?,bool|0",
			"rocknew1"=>"What is the new name of this Curious Looking Rock?,text|",
			"clanmod1"=>"Modify the name of the Clan Halls in this location?,bool|0",
			"clannew1"=>"What is the new name of this Clan Halls?,text|",
			"City 2,title",
			"loc2"=>"Location of these Programs:,location|".getsetting("villagename", LOCATION_FIELDS),
			"forestmod2"=>"Modify the name of the Forest in this location?,bool|0",
			"forestnew2"=>"What is the name of the forest in this location?,bool|0",
			"mercenarycampmod2"=>"Modify the name of the Mercenary Camp in this location?,bool|0",
			"mercenarycampnew2"=>"What is the new name of this Mercenary Camp?,text|",
			"lodgemod2"=>"Modify the name of the Lodge in this location?,bool|0",
			"lodgenew2"=>"What is the new name of this Lodge?,text|",
			"weaponmod2"=>"Modify the name of the Weapons Store in this location?,bool|0",
			"weaponnew2"=>"What is the new name of this Weapons Store?,text|",
			"armormod2"=>"Modify the name of the Armor Store in this location?,bool|0",
			"armornew2"=>"What is the new name of this Armor Store?,text|",
			"bankmod2"=>"Modify the name of the Bank in this location?,bool|0",
			"banknew2"=>"What is the new name of this Bank?,text|",
			"gypsymod2"=>"Modify the name of the Gyspy Hut in this location?,bool|0",
			"gypsynew2"=>"What is the new name of this Gypsy Hut?,text|",
			"gardensmod2"=>"Modify the name of the Gardens in this location?,bool|0",
			"gardensnew2"=>"What is the new name of this Gardens?,text|",
			"rockmod2"=>"Modify the name of the Curious Looking Rock in this location?,bool|0",
			"rocknew2"=>"What is the new name of this Curious Looking Rock?,text|",
			"clanmod2"=>"Modify the name of the Clan Halls in this location?,bool|0",
			"clannew2"=>"What is the new name of this Clan Halls?,text|",
		),
		"requires"=>array(
			"cities"=>"1.0|Eric Stevens, part of the core download",
		),
	);
	return $info;
}
function namemod_install(){
	module_addhook("village");
	return true;
}
function namemod_uninstall(){
	return true;
}
function namemod_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
			$loc=array("forest","mercenarycamp","lodge","weapon","armor","bank","gypsy","gardens","rock","clan");
			for ($i=1;$i<=2;$i++) {
				if ($session['user']['location']==get_module_setting("loc".$i)){
					if ($session['user']['location']==getsetting("villagename", LOCATION_FIELDS)) $l=1;
					else $l=0;
					for ($j=$l;$j<=9;$j++){
						$place=$loc[$j];
						if (get_module_setting($place."mod".$i)==1){
							blocknav($place.".php");
							if ($j<=1){
								tlschema($args['schemas']['gatenav']);
								addnav($args['gatenav']);
							}elseif ($j==2){
								tlschema($args['schemas']['fightnav']);
								addnav($args['fightnav']);
							}elseif ($j<=6){
								tlschema($args['schemas']['marketnav']);
								addnav($args['marketnav']);
							}else{
								tlschema($args['schemas']['tavernnav']);
								addnav($args['tavernnav']);
							}
							tlschema();
							addnav(array("%s",get_module_setting($place."new".$i)),$place.".php?.$i");
						}
					}
				}
			}
		break;
	}
	return $args;
}
function namemod_run(){
}
?>