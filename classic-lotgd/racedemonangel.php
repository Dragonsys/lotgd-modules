<?php
function racedemonangel_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Demonic Angel",
		"version"=>"1.1",
		"author"=>"`b`!Rolland`b - `^based on Storm Giant by Chris Vorndran",
		"category"=>"Races",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1274",
		"requires"=>array(
			"towndonate"=>"By SaucyWench",
		),
		"settings"=>array(
			"Demonic Angel Race Settings,title",
			"minedeathchance"=>"Percent chance for a Demonic Angel to die in the mine,range,0,100,1|10",
			"requiredpoints"=>"How many donator points needed to buy this race?,int|1000",
			"(These points are not used up),note",
			"cost"=>"Cost of Race in Lodge Points,int|100",
			"(These points are used up),note",
		),
		"prefs"=>array(
			"Demonic Angel Preferences,title",
			"bought"=>"Has Demonic Angel race been bought,bool|0",
		)
	);
	return $info;
}

function racedemonangel_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("charstats");
	module_addhook("raceminedeath");
	module_addhook("pvpadjust");
	module_addhook("adjuststats");
	module_addhook("pointsdesc");
	module_addhook("lodge");
	module_addhook("racenames");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	return true;
}

function racedemonangel_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Demonic Angel'";
	db_query($sql);
	if ($session['user']['race'] == 'Demonic Angel')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racedemonangel_dohook($hookname,$args){
	global $session,$resline;

	if (is_module_active("towndonate")) {
		$city = get_module_setting("villagename", "towndonate");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Demonic Angel";
	$cost = get_module_setting("cost");
	$bought = get_module_pref("bought");
	$require = get_module_setting("requiredpoints");
	$totalpoints = $session['user']['donation'];
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("The Race: Demonic Angel; A mix of both light and darkness.  You need %s point to buy this race, but it only costs %s points");
		$str = sprintf($str, get_module_setting("requiredpoints"),
		get_module_setting("cost"));
		output($format, $str, true);
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			apply_buff("targetracialbenefit",array(
				"name"=>"",
				"minioncount"=>1,
				"mingoodguydamage"=>0,
				"maxgoodguydamage"=>3+ceil($args['creaturelevel']/2),
				"effectmsg"=>"`){badguy} `4sends powerful magic at you for `\${damage}`) damage.",
				"effectnodmgmsg"=>"`4{badguy} sends powerful magic,`4 but it `\$MISSES`)!",
				"allowinpvp"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedemonangel",
				)
			);
			$args['creaturedefense']+=(2+floor($args['creaturelevel']/3));
		}
		break;
	case "adjuststats":
		if ($args['race'] == $race) {
			$args['defense']+=(2+floor($args['level']/3));
		}
		break;
	case "battle-victory":
	case "battle-defeat":
		if ($args['type'] == 'pvp') {
			strip_buff("targetracialbenefit");
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
			$args['racesave'] = "The aura of an angel that you hold, allows you to escape unharmed.`n";
			$args['schema']="module-racedemonangel";
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", translate_inline($race));
		}
		break;
	case "chooserace":
		if ($bought == 1){
		output("<a href='newday.php?setrace=$race$resline'>Hidden away in %s</a>, the city of donator's, your race of `)Demonic `&Angels `7dwell hidden from all.",$city, true);
		output("They are the masters of the twilight, and have remarkable powers.`n`n");
		addnav("`)Demonic `&Angel`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		}
		break;
	case "lodge":
		if ($bought == 0 && $totalpoints >= $require) {
			addnav(array("Acquire Demon and Angel blood (%s points)",$cost),
					"runmodule.php?module=racedemonangel&op=start");
		}
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`)Demonic `&Angels `7are known for their strength of demons, and defences of angels.`n");
			output("`7You head out for battle, with your mind clear but your soul eager!`n");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					set_module_setting("newest-$city",
							$session['user']['acctid'],"cities");
				}
				set_module_pref("homecity",$city,"cities");
				if ($session['user']['age'] == 0)
					$session['user']['location']=$city;
			}
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racedemonangel_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`7Twilight Powers`0",
				"minioncount"=>1,
				"minbadguydamage"=>0,
				"maxbadguydamage"=>"3+ceil(<level>/2)",
				"effectmsg"=>"`4You conjur a spell and both light and darkness surrounds {badguy}`4 and hits {badguy} for `){damage}`4 damage.",
				"effectnodmgmsg"=>"`4You send powerful magic at {badguy},`4 but it `\$MISSES`)!",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/3))/<defense>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedemonangel",
				)
			);
		}
		break;
	}

	return $args;
}

function racedemonangel_checkcity(){
	global $session;
	$race = "Demonic Angel";
	if (is_module_active("towndonate")) {
		$city = get_module_setting("villagename", "towndonate");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		if (get_module_pref("homecity","cities")!=$city){
			set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racedemonangel_run(){
	global $session;
	page_header("Hunter's Lodge");
	$race = 'Demonic Angel';
	$require = get_module_setting("requiredpoints");
	$cost = get_module_setting("cost");
	$bought = get_module_pref("bought");
	$op = httpget('op');

	switch ($op){
		case "start":
			$pointsavailable = $session['user']['donation'] -
			$session['user']['donationspent'];
			$totalpoints = $session['user']['donation'];
			if ($totalpoints >= $require && $pointsavailable >= $cost && $bought == 0){
				output("`3J. C. Petersen looks upon you with a caustic grin.`n`n");
				output("\"`\$So, you wish to purchase the `)Demonic `&Angel `4Blood`\$?`3\" he says with a smile.");
				addnav("Choices");
				addnav("Yes","runmodule.php?module=racedemonangel&op=yes");
				addnav("No","runmodule.php?module=racedemonangel&op=no");
			} else {
				output("`3J. C. Petersen stares at you for a moment then looks away as you realize that you don't have enough points to purchase this item.");
			}
			break;
		case "yes":
			output("`3J. C. Petersen hands you a tiny vial, with a cold crimson liquid in it.`n`n");
			output("\"`\$That is pure `)Demon's Blood, `\$mixed with pure `&Angel's Blood`\$.");
			output("Now, drink it all up!`3\"`n`n");
			output("You double over, spasming on the ground.");
			output("J. C. Petersen grins, \"`\$Your body shall finish its change upon newday... I suggest you rest.`3\"");
			$session['user']['race'] = $race;
			$session['user']['donationspent'] += $cost;
			set_module_pref("bought",1);
			break;
		case "no":
			output("`3J. C. Petersen looks at you and shakes his head.");
			output("\"`\$I swear to you, this stuff is top notch.");
			output("This isn't like the crud that `%Cedrik `\$is selling.`3\"");
			break;
	}
	addnav("Return");
	addnav("L?Return to the Lodge","lodge.php");
	page_footer();
}	
?>