<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
#-----------------------#
#	~~Rare armors~~	      #
#	3. Aug 2005, MESZ	    #
#	by Eliwood			      #
#-----------------------#

function elis_rarearmors_getmoduleinfo()
{
	$info = array(
		"name"=>"Rare Armors",
		"category"=>"Eliwoods Module",
		"author"=>"`QEliwood`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/elis_rarearmors/elis_rarearmors.zip",
		"settings"=>array(
      "General settings,title",
      "hasrare"=>"Rare armor on sale today (set each game day),bool|0",
			"chance1"=>"Which number must be rolled?,int|18",
			"chance2"=>"The roll is a random number from 1 to this,int|20",
			"Armor names,title",
			"armor1"=>"Armor 1|Poison-Coated Breastplate",
			"armor2"=>"Armor 2|Holy Headpiece",
			"armor3"=>"Armor 3|Consecrated Shield",
			"armor4"=>"Armor 4|Jewel-Studded Armor",
			"armor5"=>"Armor 5|Shield of Darkness",
			"armor6"=>"Armor 6|Razor-Sharp Iron Gauntlets",
			"armor7"=>"Armor 7|Helm of Gloom",
			"armor8"=>"Armor 8|Titanium Gauntlets",
			"armor9"=>"Armor 9|Battle Angel Uniform",
			"armor10"=>"Armor 10|Mumbane",
			"armor11"=>"Armor 11|Mystic Shield",
			"armor12"=>"Armor 12|Consecrated Trousers of the Gods",
			"armor13"=>"Armor 13|Iron Shirt",
			"armor14"=>"Armor 14|Anti-Magic Armor",
			"armor15"=>"Armor 15|Mystic Shield of the Old Magic"
		)
	);
	return $info;
}

function elis_rarearmors_install()
{
	module_addhook("newday-runonce");
	module_addhook("modify-armor");
	module_addhook("newday");
	return true;
}

function elis_rarearmors_uninstall()
{
	return true;
}

function elis_rarearmors_dohook($hookname, $args)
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
				output("`#Pegasus has `^rare`# and `^powerful`# armor on offer today!");
				rawoutput("<br>");
			}
			break;
		case "modify-armor":
			if(get_module_setting("hasrare"))
			{
        $id = $args['armorid'] ?? 0;
        // Merge the rare values into the shop row, keeping every other field core or other modules put in it.
        switch($args['defense'] ?? 0):
					case 1:
						$args = array_merge($args, array(
							"defense"=>16,
							"armorname"=>translate_inline(get_module_setting("armor1")),
							"value"=>25000,
							"armorid"=>$id
						));
						break;
					case 2:
						$args = array_merge($args, array(
							"defense"=>17,
							"armorname"=>translate_inline(get_module_setting("armor2")),
							"value"=>36000,
							"armorid"=>$id
						));
						break;
					case 3:
						$args = array_merge($args, array(
							"defense"=>18,
							"armorname"=>translate_inline(get_module_setting("armor3")),
							"value"=>47500,
							"armorid"=>$id
						));
						break;
					case 4:
						$args = array_merge($args, array(
							"defense"=>19,
							"armorname"=>translate_inline(get_module_setting("armor4")),
							"value"=>60000,
							"armorid"=>$id
						));
						break;
					case 5:
						$args = array_merge($args, array(
							"defense"=>20,
							"armorname"=>translate_inline(get_module_setting("armor5")),
							"value"=>84300,
							"armorid"=>$id
						));
						break;
					case 6:
						$args = array_merge($args, array(
							"defense"=>21,
							"armorname"=>translate_inline(get_module_setting("armor6")),
							"value"=>95000,
							"armorid"=>$id
						));
						break;
					case 7:
						$args = array_merge($args, array(
							"defense"=>22,
							"armorname"=>translate_inline(get_module_setting("armor7")),
							"value"=>107000,
							"armorid"=>$id
						));
						break;
					case 8:
						$args = array_merge($args, array(
							"defense"=>23,
							"armorname"=>translate_inline(get_module_setting("armor8")),
							"value"=>117000,
							"armorid"=>$id
						));
						break;
					case 9:
						$args = array_merge($args, array(
							"defense"=>24,
							"armorname"=>translate_inline(get_module_setting("armor9")),
							"value"=>132000,
							"armorid"=>$id
						));
						break;
					case 10:
						$args = array_merge($args, array(
							"defense"=>25,
							"armorname"=>translate_inline(get_module_setting("armor10")),
							"value"=>157000,
							"armorid"=>$id
						));
						break;
					case 11:
						$args = array_merge($args, array(
							"defense"=>26,
							"armorname"=>translate_inline(get_module_setting("armor11")),
							"value"=>176000,
							"armorid"=>$id
						));
						break;
					case 12:
						$args = array_merge($args, array(
							"defense"=>27,
							"armorname"=>translate_inline(get_module_setting("armor12")),
							"value"=>210500,
							"armorid"=>$id
						));
						break;
					case 13:
						$args = array_merge($args, array(
							"defense"=>28,
							"armorname"=>translate_inline(get_module_setting("armor13")),
							"value"=>234000,
							"armorid"=>$id
						));
						break;
					case 14:
						$args = array_merge($args, array(
							"defense"=>29,
							"armorname"=>translate_inline(get_module_setting("armor14")),
							"value"=>250500,
							"armorid"=>$id
						));
						break;
					case 15:
						$args = array_merge($args, array(
							"defense"=>30,
							"armorname"=>translate_inline(get_module_setting("armor15")),
							"value"=>300000,
							"armorid"=>$id
						));
						break;
				endswitch;
			}
			break;
	endswitch;
	return $args;
}
