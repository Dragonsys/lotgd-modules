<?php
$info = array
(
	"name"		=> "Race - Archangel",
	"version"	=> "2.0",
	"author"	=> "RPGSL with modifications by <a href='http://www.rpgee.com' target=_blank>`&RPGee.com</a>",
	"category"	=> "Races",
	"download"	=> "http://www.rpgee.com/lotgd/racearchangel_city.zip",
	"vertxtloc"	=> "http://ww.rpgee.com/lotgd/",
	"settings"	=> array
	(
		"Archangel Race General, title",
			"villagename"		=> "Name for this race's village|Vicus Sanctum",
			"minedeathchance"	=> "Percent chance for this race to die in the mine, range,0,100,1|50",
			"gemchance"		=> "Percent chance for this race to find a gem on battle victory, range,0,100,1|0",
			"gemmessage"		=> "Found gem message|`&Your eyes catch a glint of light, you notice a `%gem`&!",
			"goldloss"		=> "Percentage of gold lost from creatures, range,0,100,1|30",
			"mindk"		=> "DK's needed for race, int|20",
			"cost"			=> "Donation Points needed for race, int|0",
			"minal" 		=> "Minimum alignment for race, int|66",
			"candemote"		=> "Can be demoted if alignment goes below minimum?, bool|0",
		 	"`b`^&#8593;`0`b will be demoted to Angel if that race is installed - demoted to Human if not, note",
		"Temporary Hit Points, title",
			"minaltemphp" 	=> "Minimum alignment for temporary Hit Points bonus on new day, int|66",
			"usefavorbonus"	=> "Percentage of favor added to temporary Hit Points bonus, floatrange,0,100,.5|2.5",
		 	"`b`^&#8593;`0`b total bonus will not go higher than max bonus below, note",
			"maxtemphpbonus" 	=> "Maximum temporary Hit Points bonus, floatrange,0,100,.5|14.5",
		 	"`b`^&#8593;`0`b permanent hit points times this percentage, note",
		"Permanent Hit Points, title",
			"permhpallowed"	=> "Can gain permanent Hit Points?, bool|1",
			"minalpermhp" 	=> "Minimum alignment for permanent Hit Points on new day, int|98",
			"permhpchance" 	=> "Percent chance to gain permament Hit Points, range,0,100,1|12",
			"permhpbonus" 	=> "Permanent Hit Points gained, int|1",
		"Additional, title",
			"charmchance"		=> "Percent chance to gain charm on new day, range,0,100,1|33",
			"charmgain"		=> "Charmed gained?, int|1",
			"hasminion"		=> "Allow minion?, bool|1",
			"canheal"		=> "Chance to heal on every click?, bool|1",
	),
	"prefs"	=> array
	(
		"Archangel Race User Preferences, title",
			"temphptoday"		=> "Temporary Hit Points gained today, hidden | 0",
			"totalpermhp"		=> "How many total permanent hitpoints has this character received?, hidden | 0",
			"permhptoday"		=> "Received permanent Hit Points today?, hidden | 0",
		 	"`b`^&#8593;`0`b 0 = `\$no`0 1 = `@yes`0, note",
	),
	"requires" 	=> array
	(
		"alignment" 		=> "1.8 http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=64",
		"racehuman"		=> "Core Module",
	),
);
?>