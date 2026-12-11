<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function customweapons_troll_getmoduleinfo(){
	$info = array(
		"name" => "Race - Custom Troll Weapons",
		"author" => "Christian Rutsch<br>Converted by Eric Baugh",
		"version" => "2.0.1",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/customweapons_troll/customweapons_troll.zip",
		"category" => "Races",
		"requires"=>array(
			"racetroll" => "1.0|core_module",
			"racedwarf" => "1.1|core_module",
		),
		"settings" => array(
			"weapons"=>"List of weapons (comma seperated),text|`2Stick,`2Stone,`2Branch,`2Club,`2Stone Club,`2Crude Club,`2Spiked Club,`2Brass Flail,`2Iron Flail,`2Steel Flail,`2Silver Flail,`2Iron Morningstar,`2Steel Morningstar,`2Silver Morningstar,`2Morningstar of Slaughtering",
			"Comma seperated names and no blanks or special chars,note",
		),
	);
	return $info;
}

function customweapons_troll_install(){
	module_addhook("modify-weapon");
	module_addhook("village");
	return true;
}

function customweapons_troll_uninstall(){
	return true;
}

function customweapons_troll_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "modify-weapon":
			if ($session['user']['race'] == "Troll") {
				$weapons = explode(",", (string)get_module_setting("weapons"));
				if (count($weapons) > 0) {
					$index = (int)($args['damage'] ?? 0) - 1;
					if(isset($weapons[$index])) {
						$args['weaponname'] = $weapons[$index];
					} else {
						// take care if the admin messed things up
						// and entered not enough weapon names...
						$args['weaponname'] = $weapons[count($weapons)-1];
					}
				}
			}
			break;
		case "village":
			if ($session['user']['race'] == "Troll" && is_module_active("cities") &&
					$session['user']['location'] != get_module_setting("villagename","racedwarf")) {
				blocknav("weapons.php");
			}
			break;
	}
	return $args;
}
