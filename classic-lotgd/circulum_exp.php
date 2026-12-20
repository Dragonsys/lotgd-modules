<?php

function circulum_exp_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Experience Bonus",
		"description"=>"This gives players more experience from forest fights.",
		"version"=>"1.0",
		"author"=>"`#Iori, based on Circulum Vitae - Additional Turns by `4Oliver Brendel`0",
		"category"=>"Circulum Vitae",
		"download"=>"",
		"settings"=>array(
			"Circulum Vitae Experience Modifier - Settings,title",
				"exp"=>"How much more experience in (%) is awarded for each time this reward is picked?,int|10",
				"Input a negative number here if you want to be mean :P.,note",
				"maxstack"=>"How many times can this be stacked?,range,1,50,1|5",
			),
		"prefs"=>array(
		    "Circulum Vitae Experience Modifier - User prefs,title",
				"stack"=>"Number of CVs the player has chosen this benefit,int|0",
			),
		);
    return $info;
}

function circulum_exp_install() {
	module_addhook("circulum-items");
	module_addhook("circulum-chosen");
	module_addhook("creatureencounter");
	return true;
}

function circulum_exp_uninstall() {
  return true;
}

function circulum_exp_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-items":
				$isactive=(get_module_pref('stack')>=get_module_setting('maxstack')?0:1);
				$args[]=array(
					'modulename'=>'circulum_exp',
					'nav'=>translate_inline('Additional Experience'),
					'description'=>
						sprintf_translate("`tYou can select to have `\$%s percent`t bonus experience after each forest fight after your rebirth. This is permanent and can be improved up to %s times! You have already chosen this %s times.",
							get_module_setting('exp'),
							get_module_setting('maxstack'),
							get_module_pref('stack')
							),
					'active'=>$isactive,
					);
				break;
			case "circulum-chosen":
				if ($args['chosen']==='circulum_exp') {
					increment_module_pref('stack',1);
				}
				break;
			case "creatureencounter":
				if (get_module_pref('stack')>0) {
					$exp=round(get_module_pref("stack")*(int)(get_module_setting("exp"))*0.01+1,4);
					$args['creatureexp']=round($args['creatureexp']*$exp);
				}
				break;
		}
	return $args;
}
?>