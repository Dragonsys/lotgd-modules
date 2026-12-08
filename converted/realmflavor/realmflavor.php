<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function realmflavor_getmoduleinfo(){
	$info = array(
		"name"=>"Realm Flavor",
		"version"=>"2.0.1",
		"author"=>"`2Robert`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/realmflavor/realmflavor.zip",
		"settings"=>array(
			"Realm Flavor - Forest Event Settings,title",
			"building"=>"Name of abandoned building?,|`^Elf Treehouse",
			"name1"=>"Name of a Race Knight plural?,|`6Dwarf Knights",
			"name2"=>"Name of a Race Warrior plural?,|`@Troll Warriors",
			"name3"=>"Name of realm evil female?,|`3old Gypsy woman",
			"name4"=>"Name of deadly foul creature?,|`@Basilisk",
			"name5"=>"Name of friendly joyful creatures?,|`%Fairies",
			"spellcaster"=>"Name of a Spell Caster?,|`3Druid",
		),
	);
	return $info;
}

function realmflavor_install(){
	if (!is_module_active('realmflavor')){
		output("`^ Installing Realm Flavor - forest event `n`0");
	}else{
		output("`^ Up Dating Realm Flavor - forest event `n`0");
	}
	module_addeventhook("forest","return 10;");
	return true;
}

function realmflavor_uninstall(){
	output("`^ Un-installing Realm Flavor - forest event `n`0");
	return true;
}

function realmflavor_dohook($hookname,$args){
	return $args;
}

function realmflavor_runevent($type,$link){
	global $session;
	$building = get_module_setting("building");
	$name1 = get_module_setting("name1");
	$name2 = get_module_setting("name2");
	$name3 = get_module_setting("name3");
	$name4 = get_module_setting("name4");
	$name5 = get_module_setting("name5");
	$spellcaster = get_module_setting("spellcaster");
	
	switch(e_rand(1,40)){
	case 1: case 21:  output("`n`2 You stop for a moment, thinking you heard a noise. `n`n A few moments pass and all you hear is the sounds of the forest, you best be careful. "); break;
	case 2: case 22: output("`n`2 You feel a few drops of rain. `n`n Looking up, you see a flock of birds passing over ...YUK!  "); break;
	case 3: case 23: output("`n`2 You discover some fresh dragon tracks. `n`n After following them for awhile they disappear ...how odd?  "); break;
	case 4: case 24: output("`n`2 You found an old %s, it looks abandoned. `n`n You search through it to find nothing of value.  ",$building); break;
	case 5: case 25: output("`n`2 An old bridge is before you. `n`n Noticing the frayed rope and cracked timber, you dare not risk it and go another way.  "); break;
	case 6: case 26: output("`n`2 While resting a bit, you notice a shadow pass quickly. `n`n Looking around you see nor hear anything ...this time!  "); break;
	case 7: case 27: output("`n`2 Finding a small Cavern, you enter to look around. `n`n Not finding anything of value or interest, you return to the forest.  "); break;
	case 8: case 28: output("`n`2 You hear the cackle of the %s `2nearby. `n`n Quickly you head off in another direction.  ",$name3); break;
	case 9: case 29: output("`n`2 A vile creature appears and startles you. `n`n It also was surprised to see you and runs away! "); break;
	case 10: case 30: output("`n`2 A venomous snake sends you a warning to not get any closer. `n`n You heed the warning and avoid getting bitten! "); break;
	case 11: case 31: output("`n`2 You stop dead in your tracks, as you see a %s `2ahead. `n`n You decide to avoid the encounter and go the other way. ",$name4); break;
	case 12: case 32: output("`n`2 You hear the voices of  %s `2 approaching. `n`n You hide behind a large tree. You see they are a large raiding party and decide to remain hidden from their sight. ",$name2); break;
	case 13: case 33: output("`n`2 You spot an enemy who is traveling alone. `n`n You attempt to engage him in combat but he eludes your pursuit. "); break;
	case 14: case 34: output("`n`2 You notice in the distance two %s `2 playing joyfully. `n`n You watch their fun for awhile and continue your journey. ",$name5); break;
	case 15: case 35: output("`n`2 Hearing the voices of several %s `2 nearby. `n`n You duck behind a large tree and then decide to slip way before they notice you. ",$name1); break;
	case 16: case 36: output("`n`2 You hear the shrill of an `7evil wisp `2close by. `n`n Ducking behind a large rock you manage to elude this life stealing creature. "); break;
	case 17: case 37:output("`n`2 Finding an old wooden chest, you open it to discover it has only a few bugs crawling around. "); break;
	case 18: case 38: output("`n`2 Faintly you hear the chants of someone casting a Spell. `n`n From behind a large bush you see a %s `2 and decide not to disturb them. ",$spellcaster); break;
	case 19: case 39:output("`n`2 You hear the sounds of battle off in the distance. `n`n Getting closer, you see %s `2are fighting with %s `2and decide not to get involved. ",$name1,$name2); break;
	case 20: case 40:output("`n`2 You discover the fresh remains of several %s`2. `n`n In the distance you see several %s `2leaving the area. `n`n Senseless carnage ...you think to yourself. ",$name2,$name1); break;
	}
}

function realmflavor_run(){
}
