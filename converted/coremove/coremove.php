<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function coremove_getmoduleinfo(){
	$info = array(
		"name"=>"Core Program Nav Mover",
		"version"=>"2.0.1",
		"author"=>"DaveS, idea by bodinxx<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/coremove/coremove.zip",
		"settings"=>array(
			"Move Core Programs,title",
			"forest"=>"Move Forest nav?,bool|0",
			"move1"=>"Move Forest to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street,4,Tavern Street|1",
			"pvp"=>"Move Slay Other Players nav?,bool|0",
			"move2"=>"Move Slay Other Players to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street,4,Tavern Street|1",
			"mercenarycamp"=>"Move Mercenary Camp nav?,bool|0",
			"move3"=>"Move Mercenary Camp to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street,4,Tavern Street|1",
			"lodge"=>"Move the JCP's Hunter's Lodge nav?,bool|0",
			"move4"=>"Move the JCP's Hunter's Lodge to:,enum,1,City Gates,3,Market Street,4,Tavern Street|1",
			"weapons"=>"Move MightyE's Weaponry nav?,bool|0",
			"move5"=>"Move MightyE's Weaponry to:,enum,1,City Gates,2,Blades Boulevard,4,Tavern Street|1",
			"armor"=>"Move Pegasus Armor nav?,bool|0",
			"move6"=>"Move Pegasus Armor to:,enum,1,City Gates,2,Blades Boulevard,4,Tavern Street|1",
			"bank"=>"Move Ye Olde Bank nav?,bool|0",
			"move7"=>"Move Ye Olde Bank to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street,4,Tavern Street|1",
			"gypsy"=>"Move Ze Gypsy Tent nav?,bool|0",
			"move8"=>"Move Ze Gypsy Tent to:,enum,1,City Gates,2,Blades Boulevard,4,Tavern Street|1",
			"clan"=>"Move Clan Halls nav?,bool|0",
			"move9"=>"Move Clan Halls to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street|1",
			"rock"=>"Move Curious Looking Rock nav?,bool|0",
			"move10"=>"Move Curious Looking Rock to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street|1",
			"gardens"=>"Move The Gardens nav?,bool|0",
			"move11"=>"Move The Gardens to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street|1",
			"inn"=>"Move The Boar's Head Inn nav?,bool|0",
			"move12"=>"Move The Boar's Head Inn to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street|1",
			"stables"=>"Move Merick's Stables nav?,bool|0",
			"move13"=>"Move Merick's Stables to:,enum,1,City Gates,2,Blades Boulevard,3,Market Street|1",
		)
	);
	return $info;
}
function coremove_install(){
	module_addhook("village");
	return true;
}
function coremove_uninstall(){
	return true;
}
function coremove_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
			if (getsetting("installer_version","-1")=="1.1.1 Dragonprime Edition"){
				$innname=getsetting("innname", LOCATION_INN);
			}else{
				$innname=translate_inline("The Boar's Head Inn");
			}
			$loc=array("","forest","pvp","mercenarycamp","lodge","weapons","armor","bank","gypsy","clan","rock","gardens","inn","stables");
			$name=array("","Forest","Slay Other Players","Mercenary Camp","JCP's Hunter's Lodge","MightyE's Weaponry","Pegasus Armor","Ye Olde Bank","Ze Gypsy Tent","Clan Halls","Curious Looking Rock","The Gardens",$innname,"Merick's Stables");
			if (is_module_active("cities")==0){
				$l=1;
				$m=13;
			}elseif (($session['user']['location']==getsetting("villagename", LOCATION_FIELDS) && is_module_active("cities"))){
				$l=2;
				$m=13;
			}else{
				$l=1;
				$m=11;
			}
			for ($j=$l;$j<=$m;$j++){
				$place=$loc[$j];
				if (get_module_setting($place)==1){
					blocknav($place.".php");
					if (get_module_setting("move".$j)==1){
						tlschema($args['schemas']['gatenav']);
						addnav($args['gatenav']);
					}elseif (get_module_setting("move".$j)==2){
						tlschema($args['schemas']['fightnav']);
						addnav($args['fightnav']);
					}elseif (get_module_setting("move".$j)==3){
						tlschema($args['schemas']['marketnav']);
						addnav($args['marketnav']);
					}elseif (get_module_setting("move".$j)==4){
						tlschema($args['schemas']['tavernnav']);
						addnav($args['tavernnav']);
					}
					tlschema();
					addnav(array("%s",$name[$j]),$place.".php?1");
				}
			}
		break;
	}
	return $args;
}
function coremove_run(){
}
