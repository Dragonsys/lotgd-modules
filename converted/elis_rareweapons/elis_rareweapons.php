<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
#-----------------------#
#	~~Rare Weapons~~	    #
#	3. Aug 2005, MESZ	    #
#	by Eliwood			      #
#-----------------------#

function elis_rareweapons_getmoduleinfo()
{
	$info = array(
		"name"=>"Rare Weapons",
		"category"=>"Eliwoods Module",
		"author"=>"`QEliwood`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/elis_rareweapons/elis_rareweapons.zip",
		"settings"=>array(
      "General settings,title",
      "hasrare"=>"Rare weapons on sale today (set each game day),bool|0",
			"chance1"=>"Which number must be rolled?,int|18",
			"chance2"=>"The roll is a random number from 1 to this,int|20",
			"Weapon names,title",
			"weapon1"=>"Weapon 1|Poisoned Spear",
			"weapon2"=>"Weapon 2|Holy Lance",
			"weapon3"=>"Weapon 3|Sword of Darkness",
			"weapon4"=>"Weapon 4|Jewel-Studded Shortsword",
			"weapon5"=>"Weapon 5|Titanium Broadsword",
			"weapon6"=>"Weapon 6|Axe of the Battle Angels",
			"weapon7"=>"Weapon 7|Dagger of the Great Fairy",
			"weapon8"=>"Weapon 8|Bow of Quintessence",
			"weapon9"=>"Weapon 9|Parasitic Longsword",
			"weapon10"=>"Weapon 10|Longbow of Fire",
			"weapon11"=>"Weapon 11|Staff of the Unjust",
			"weapon12"=>"Weapon 12|Excalibur",
			"weapon13"=>"Weapon 13|Sword of Spirits",
			"weapon14"=>"Weapon 14|Mystic Axe of Armad",
			"weapon15"=>"Weapon 15|Mystic Sword Durandal"
		)
	);
	return $info;
}

function elis_rareweapons_install()
{
	module_addhook("newday-runonce");
	module_addhook("modify-weapon");
	module_addhook("newday");
	return true;
}

function elis_rareweapons_uninstall()
{
	return true;
}

function elis_rareweapons_dohook($hookname, $args)
{
	switch($hookname):
		case "newday-runonce":
      if(e_rand(1,(int)get_module_setting("chance2")) == (int)get_module_setting("chance1"))
				set_module_setting("hasrare",1);
      else
        set_module_setting("hasrare",0);
      break;
		case "newday":
			if(get_module_setting("hasrare")==true)
			{
				rawoutput("<br>");
				output("`#MightyE has `^rare`# and `^powerful`# weapons on offer today!");
				rawoutput("<br>");
			}
			break;
		case "modify-weapon":
			if(get_module_setting("hasrare"))
			{
        $id = $args['weaponid'] ?? 0;
        // Merge the rare values into the shop row, keeping every other field core or other modules put in it.
        switch($args['damage'] ?? 0):
					case 1:
						$args = array_merge($args, array(
							"damage"=>16,
							"weaponname"=>translate_inline(get_module_setting("weapon1")),
							"value"=>25000,
							"weaponid"=>$id
						));
						break;
					case 2:
						$args = array_merge($args, array(
							"damage"=>17,
							"weaponname"=>translate_inline(get_module_setting("weapon2")),
							"value"=>36000,
							"weaponid"=>$id
						));
						break;
					case 3:
						$args = array_merge($args, array(
							"damage"=>18,
							"weaponname"=>translate_inline(get_module_setting("weapon3")),
							"value"=>47500,
							"weaponid"=>$id
						));
						break;
					case 4:
						$args = array_merge($args, array(
							"damage"=>19,
							"weaponname"=>translate_inline(get_module_setting("weapon4")),
							"value"=>60000,
							"weaponid"=>$id
						));
						break;
					case 5:
						$args = array_merge($args, array(
							"damage"=>20,
							"weaponname"=>translate_inline(get_module_setting("weapon5")),
							"value"=>84300,
							"weaponid"=>$id
						));
						break;
					case 6:
						$args = array_merge($args, array(
							"damage"=>21,
							"weaponname"=>translate_inline(get_module_setting("weapon6")),
							"value"=>95000,
							"weaponid"=>$id
						));
						break;
					case 7:
						$args = array_merge($args, array(
							"damage"=>22,
							"weaponname"=>translate_inline(get_module_setting("weapon7")),
							"value"=>107000,
							"weaponid"=>$id
						));
						break;
					case 8:
						$args = array_merge($args, array(
							"damage"=>23,
							"weaponname"=>translate_inline(get_module_setting("weapon8")),
							"value"=>117000,
							"weaponid"=>$id
						));
						break;
					case 9:
						$args = array_merge($args, array(
							"damage"=>24,
							"weaponname"=>translate_inline(get_module_setting("weapon9")),
							"value"=>132000,
							"weaponid"=>$id
						));
						break;
					case 10:
						$args = array_merge($args, array(
							"damage"=>25,
							"weaponname"=>translate_inline(get_module_setting("weapon10")),
							"value"=>157000,
							"weaponid"=>$id
						));
						break;
					case 11:
						$args = array_merge($args, array(
							"damage"=>26,
							"weaponname"=>translate_inline(get_module_setting("weapon11")),
							"value"=>176000,
							"weaponid"=>$id
						));
						break;
					case 12:
						$args = array_merge($args, array(
							"damage"=>27,
							"weaponname"=>translate_inline(get_module_setting("weapon12")),
							"value"=>210500,
							"weaponid"=>$id
						));
						break;
					case 13:
						$args = array_merge($args, array(
							"damage"=>28,
							"weaponname"=>translate_inline(get_module_setting("weapon13")),
							"value"=>234000,
							"weaponid"=>$id
						));
						break;
					case 14:
						$args = array_merge($args, array(
							"damage"=>29,
							"weaponname"=>translate_inline(get_module_setting("weapon14")),
							"value"=>250500,
							"weaponid"=>$id
						));
						break;
					case 15:
						$args = array_merge($args, array(
							"damage"=>30,
							"weaponname"=>translate_inline(get_module_setting("weapon15")),
							"value"=>300000,
							"weaponid"=>$id
						));
						break;
				endswitch;
			}
			break;
	endswitch;
	return $args;
}
