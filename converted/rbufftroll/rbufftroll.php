<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//This is my second module.  it is another racial buff.  I plan to give these to my "core" races
//in my game.  They are meant to be used together.  This one will give the selected race a bonus to
//attack for their PvP Kills.  I have intended for Trolls, but race will be selectable.

function rbufftroll_getmoduleinfo(){
	$info = array(
		"name"=>"Bloodlust",
		"version"=>"2.0.1",
		"author"=>"Jason Tomlinson<br>Converted by Eric Baugh",
		"category"=>"Racial Buff",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rbufftroll/rbufftroll.zip",
		"requires"=>array(
			"pktrack"=>"1.51|Chris Vorndran, PK Tracking",
		),
		"settings"=>array(
			"Bloodlust,title",
			//Use can increase or decrease the att award.
			"pksperattgained"=>"Number of Player Kills for each Attack Point,int|3",
			"availablerace1"=>"Which Race?,text|Troll",
		),
		"prefs"=>array(
			"Bloodlust Preferences,title",
			"attgained"=>"Attack Points Gained from Bloodlust,int|0",
		),
	);
	return $info;
}

//Calculates in the village
function rbufftroll_install(){

	module_addhook("village");
	module_addhook("dragonkill");

return true;
}

function rbufftroll_uninstall(){
	return true;
}

function rbufftroll_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "dragonkill":
			// The dragon kill resets attack to its starting value, which removes the bonus; forget it too, so the
			// next village visit does not take it off a second time.
			set_module_pref("attgained", 0, "rbufftroll");
			strip_buff("rbufftrollSTAT");
			break;
		default:
		//only works for race selected in settings
		$avrace = (string)get_module_setting ("availablerace1");
		$oldattgained = (int)get_module_pref ("attgained");
		if ($session['user']['race'] == $avrace) {

			//change is made here
			$id = $session['user']['acctid'];
			$cpk = (int)get_module_pref("count","pktrack",$id);
			$per = max(1, (int)get_module_setting ("pksperattgained"));
			$newattgained = (int)round($cpk/$per);
			$currentattack = (int)$session['user']['attack'];
			$newattack = max(0, $currentattack + $newattgained - $oldattgained);
			$session['user']['attack'] = $newattack;
			set_module_pref ("attgained", $newattgained, "rbufftroll");

			//create a buff so player knows what's going on.  Buff is visual only.
			$name1 = "`$ Bloodlust `4(+";
			$name2 = " Attack)`n";
			$name3 = $name1.$newattgained.$name2;
			apply_buff("rbufftrollSTAT",
				array(
					"name"=>$name3,
					"rounds"=>-1,
					"schema"=>"module-rbufftroll",
				)
			);
		} elseif ($oldattgained > 0) {
			// No longer the chosen race: take the bonus back off.
			$session['user']['attack'] = max(0, (int)$session['user']['attack'] - $oldattgained);
			set_module_pref("attgained", 0, "rbufftroll");
			strip_buff("rbufftrollSTAT");
		}
	}
	return $args;
}
