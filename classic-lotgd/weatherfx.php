<?php

function weatherfx_getmoduleinfo(){
	$info = array(
		"name"=>"WeatherFX",
		"author"=>"Derek",
		"version"=>"v0.9.2",
		"category"=>"General",
		"download"=>"http://www.green-dragon.uni.cc/weatherfx.zip",
		"requires"=>array(
			"weather"=>"2.5|By `4Talisman",
		),
		"settings"=>array(
			"WeatherFX Settings,title",
			"raintext"=>"Text from the weather module for when it should rain|rainy",
			"snowtext"=>"Text from the weather module for when it should snow|snowy",
			"shadestext"=>"Text from the weather module for when it should rain fire/brimstone|`Qraining fire and brimstone",
			),
		"prefs"=>array(
			"WeatherFX Preferences,title",
			"user_display"=>"Display weather effects in the village, gardens, and shades?,bool|1",
		),
	);
	return $info;
}

function weatherfx_install(){
 	module_addhook("village");
 	module_addhook("gardens");
 	module_addhook("shades");
   return true;
}

function weatherfx_uninstall(){
	return true;
}

function weatherfx_dohook($hookname,$args){

	if (get_module_pref("user_display") == 1) {

		$string = "";
		if ($hookname == "shades") {
			$string = "shadeswx";
		} elseif ((get_module_setting("microloc", "weather") == $session['user']['location']) && (get_module_setting("enablemicro", "weather") == 1)){
			$string = "microwx";
		}else{
			$string = "weather";
		}

		if (get_module_setting($string,"weather") == get_module_setting("raintext")) {
			rawoutput('<script type="text/javascript" src="modules/js/rain.js"></script>');
		} elseif (get_module_setting($string,"weather") == get_module_setting("snowtext")) {
			rawoutput('<script type="text/javascript" src="modules/js/snow.js"></script>');
		} elseif (get_module_setting($string,"weather") == get_module_setting("shadestext")) {
			rawoutput('<script type="text/javascript" src="modules/js/soot.js"></script>');
		}

	}

	return $args;
}

?>