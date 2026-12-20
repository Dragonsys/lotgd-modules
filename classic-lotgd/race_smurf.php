<?php
function race_smurf_getmoduleinfo(){
	$info = array(
		"name"=>"Race - `LSmurf`0",
		"author"=>"`%Simon Welsh",
		"vertxtloc"=>"http://simon.geek.nz/",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1301",
		"version"=>"1.1.0",
		"category"=>"Races",
		"settings"=>array(
			"Race - Smurf settings,title",
			"mine"=>"Percent chance for a Smurf to die in the mine,range,1,100,1|25",
			"mindk"=>"Minium amount of DKs for this race,int|2",
			"multi"=>"DKs must be a multiple of what number?,int|3",
			"Always shows on min even if it isn't a multiple,note",
		),
//		"prefs"=>array(			
//		),
	);
	return $info;
}
function race_smurf_install(){
	debug("Installing module.");
	module_addhook("chooserace");
	module_addhook("setrace",false,'global $session; return ($session[\'user\'][\'race\'] == \'Smurf\');');
	module_addhook("newday",false,'global $session; return ($session[\'user\'][\'race\'] == \'Smurf\');');
	module_addhook("dragonkill",false,'global $session; return ($session[\'user\'][\'race\'] == \'Smurf\');');
	module_addhook("raceminedeath",false,'global $session; return ($session[\'user\'][\'race\'] == \'Smurf\');');
	module_addhook("racenames");
	module_addhook("battle",false,'global $session; return ($session[\'user\'][\'race\'] == \'Smurf\');');
	return true;
}
function race_smurf_uninstall(){
	debug("Uninstalling module.");
	$sql = "UPDATE `". db_prefix("accounts")."` SET `race` = '".RACE_UNKNOWN."' WHERE `race` = 'Smurf'";
	db_query($sql);
	return true;
}
function race_smurf_dohook($hookname, $args){
	global $session;
	tlschema("race-smurf");
	$colour = translate_inline('`L');
	$name = translate_inline("Smurf");
	tlschema();
	$villagename = getsetting("villagename", LOCATION_FIELDS);
	switch($hookname){
		case "chooserace":
			if($session['user']['dragonkills'] < get_module_setting("mindk") || 
				($session['user']['dragonkills'] % get_module_setting("multi") != 0 && 
					$session['user']['dragonkills'] != get_module_setting("mindk"))) break;
			$names = translate_inline("Smurfs");
			$text = sprintf_translate("In the forest near %s",$villagename);
			rawoutput("<a href=\"newday.php?setrace=Smurf\">$text</a>,");
			output("living in a mushroom, the peaceful %s share everything they have.",$colour.$names."`0");
			addnav("","newday.php?setrace=Smurf");
			addnav_notl($colour.$name,"newday.php?setrace=Smurf");
		break;
		case "setrace":
			output("As a %s, your communial spirt means you get extra help.",$name);
			output_notl("`n$colour");
			output("You gain extra interest!");
			$session['user']['name'] = $colour . $session['user']['name'] . "`0";
		break;
		case "newday":
			global $interestrate,$companions;
			if(isset($companions['smurf'])) unset($companions['smurf']);
			$session['user']['companions'] = createstring($companions);
			if($interestrate == 1) {
				output("`n`2For being a %s, you gain a `%gem`2!",$colour.$name."`2");
				$session['user']['gems']++;
				break;
			}
			$bgold = $session['user']['goldinbank'];
			$agold = (int)abs($session['user']['goldinbank'] * (($interestrate-1)*2));
			$session['user']['goldinbank'] += $agold;
			if ($bgold>=0){
				output("`n`2For being a %s, you gain an extra `^%s`2 gold interest.`n",$colour.$name."`2",$agold);
			}else{
				output("`n`2For being a %s, `^%s`2 gold has been paid for your debt.`n",$colour.$name."`2",$agold);
			}
			if ($agold != 0) {
				debuglog("earned " . abs($agold) . " gold in interest from being a smurf");
			}
		break;
		case "raceminedeath":
			$args['chance'] = get_module_setting("mine");
		break;
		case "racenames":
			$args['Smurf'] = $name;
		break;
		case "dragonkill":
			if(substr($session['user']['name'],0,2) == $colour) $session['user']['name'] = substr($session['user']['name'],2);
		break;
		case "battle":
			if (!getsetting("enablecompanions", true) || e_rand(1,10) != 5) break;
			apply_companion("smurf",array(
				"name"=>"`LSmurf",
				"hitpoints"=>ceil($session['user']['maxhitpoints']/2),
				"maxhitpoints"=>ceil($session['user']['maxhitpoints']/2),
				"attack"=>ceil(($session['user']['attack']-$session['user']['weapondmg'])/2),
				"defense"=>ceil(($session['user']['defense']-$session['user']['armordef'])/2),
				"dyingtext"=>"`LThe smurf returns to the village.`n",
				"abilities"=>array(
					"fight"=>true,
				),
				"ignorelimit"=>true,
			));
		break;
	}
	return $args;
}
?>
