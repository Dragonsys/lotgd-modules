<?php
//Chronomancy module based on druid.php by Enderandrew

function specialtychronomancer_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Chronomancy",
		"author" => "John M, `!Enderandrew",
		"version" => "1.0",

		"category" => "Specialties",
		"description"=>"A specialty that maniuplates time.",

		"prefs" => array(
			"Specialty - Chronomancer User Prefs,title",
			"skill"=>"Skill points in Chronomancy,int|0",
			"uses"=>"Uses of Chronomancy allowed,int|0",
		),
		"settings"=> array(
			"Specialty - Chronomancy Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|5",
			"cost"=>"How many points do you need before the specialty is available?,int|5",
		),
	);
	return $info;
}

function specialtychronomancer_install(){
	$specialty="CH";
	module_addhook("apply-specialties");
	module_addhook("castlelib");
	module_addhook("castlelibbook");
	module_addhook("choose-specialty");
	module_addhook("creatureencounter");
	module_addhook("dragonkill");
	module_addhook("fightnav-specialties");
	module_addhook("incrementspecialty");
	module_addhook("newday");
	module_addhook("pointsdesc");
	module_addhook("set-specialty");
	module_addhook("specialtycolor");
	module_addhook("specialtymodules");
	module_addhook("specialtynames");
	module_addhook("village");
	return true;
}

function specialtychronomancer_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='CH'";
	db_query($sql);
	return true;
}

function specialtychronomancer_dohook($hookname,$afis){
	global $session,$resline;
	tlschema("fightnav");

	$spec = "CH";
	$name = "Chronomancy";
	$ccode = "`6";
	$cost = get_module_setting("cost");
	$op69 = httpget('op69');

	switch ($hookname) {

	case "apply-specialties":
		$skill = httpget('skill');
		$l = httpget('l');
		if ($skill==$spec){
			if (get_module_pref("uses") >= $l){
				switch($l){
				case 1:
					apply_buff('ch1', array(
						"startmsg"=>"`!You slow the passage of time.",
						"name"=>"`^Slow Time",
						"rounds"=>5,
						"wearoff"=>"Time returns to it's normal pace.",
                                                "atkmod"=>1.95,
                                                  "roundmsg"=>"{badguy} moves in slow motion.",

						"schema"=>"specialtychrono"
					));
					break;
				case 2:
					apply_buff('ch2', array(
						"startmsg"=>"`!You focus on {badguy} causing them to age horibly!",
						"name"=>"`^Rapid Aging",
						"rounds"=>5,
						"badguyatkmod"=>0.5,
						"badguydefmod"=>0.5,
						"roundmsg"=>"`!The ravages of old age have weakened {badguy}!",
						"wearoff"=>"`!{badguy} drinks some Ensure, and is back in the fight!",
						"schema"=>"specialtychrono"
					));
					break;
				case 3:
					apply_buff('ch3', array(
						"startmsg"=>"`!You reverse the flow of time around yourself.",
						"name"=>"`^Turn Back Time",
						"rounds"=>5,
						"wearoff"=>"`!You re-enter the time stream.",
                                                 "regen"=>($session['user']['level']*3),
                                                  "effectmsg"=>"`1The reversal of time is erasing your wounds, you heal for {damage} points.",
						



						"schema"=>"specialtychrono"
					));
					break;
				case 5:
					apply_buff('ch5', array(
						"startmsg"=>"`!You freeze time!",
						"name"=>"`^Freeze Time",
						"rounds"=>1,
						"wearoff"=>"Time begins moving forward again.",
						"roundmsg"=>"{badguy} is frozen in place!",
						"defmod"=>5,
						"atkmod"=>5,
						"badguyatkmod"=>0,


						"schema"=>"specialtychrono"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('ch0', array(
					"startmsg"=>"`^You look at your watch and realize you're late for work.",
					"rounds"=>1,
					"schema"=>"specialtychrono"
				));
			}
		}
		break;

	case "castlelib":
		if ($op69 == 'chrono'){
			output("You enter the library and are immediately swept into a vortex.`n");
			output("Time seems to move slowly around you, yet when you return to normal, you discover that you've lost`n");
			output("3 Turns.`n`n");
			output("You inspect the vortex and  began to understand the underpinnings of space and time`n");

			output("it.  You use this knowledge to gain power as a Chronomancer!`n");
			$session['user']['turns']-=3;
			set_module_pref('skill',(get_module_pref('skill','specialtychrono') + 1),'specialtychrono');
			set_module_pref('uses', get_module_pref("uses",'specialtychrono') + 1,'specialtychrono');
			addnav("Continue","runmodule.php?module=lonnycastle&op=library");
			}
		break;

	case "castlelibbook":
		output("Time After Time. (3 Turns)`n");
		addnav("Read a Book");
		addnav("Time After Time","runmodule.php?module=lonnycastle&op=library&op69=chrono");
		break;

	case "choose-specialty":
		if ($session['user']['dragonkills']>=get_module_setting("mindk")) {
			if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
				addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = translate_inline("Contemplating the time/space continuum");
				$t2 = appoencode(translate_inline("$ccode$name`0"));
				rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				addnav("","newday.php?setspecialty=$spec$resline");
			}
		}
		break;
		
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;

	case "fightnav-specialties":
		$uses = get_module_pref("uses");
		$script = $afis['script'];
		if ($uses > 0) {
			addnav(array("%s%s (%s points)`0", $ccode, $name, $uses), "");
			addnav(array("%s &#149; Slow Time`7 (%s)`0", $ccode, 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("%s &#149; Rapid Aging`7 (%s)`0", $ccode, 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("%s &#149; Turn Back Time`7 (%s)`0", $ccode, 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("%s &#149; Freeze Time`7 (%s)`0", $ccode, 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		break;

	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = get_module_pref("skill") + 1;
			set_module_pref("skill", $new);
			$c = $afis['color'];
			output("`n%sYou gain a level in `&%s%s to `#%s%s!",
					$c, $name, $c, $new, $c);
			$x = $new % 3;
			if ($x == 0){
				output("`n`^You gain an extra use point!`n");
				set_module_pref("uses", get_module_pref("uses") + 1);
			}else{
				if (3-$x == 1) {
					output("`n`^Only 1 more skill level until you gain an extra use point!`n");
				} else {
					output("`n`^Only %s more skill levels until you gain an extra use point!`n", (3-$x));
				}
			}
			output_notl("`0");
		}
		break;

	case "newday":
		$bonus = getsetting("specialtybonus", 1);
		if($session['user']['specialty'] == $spec) {
			if ($bonus == 1) {
				output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
			}
		}
		$amt = (int)(get_module_pref("skill") / 3);
		if ($session['user']['specialty'] == $spec) $amt++;
		set_module_pref("uses", $amt);
		break;

	case "pointsdesc":
		$cost = get_module_setting("cost");
		if ($cost > 0){
			$afis['count']++;
			$format = $afis['format'];
			$str = translate("The Chronomancer Specialty is availiable upon reaching %s Dragon Kills and %s points.");
			$str = sprintf($str, get_module_setting("mindk"),$cost);
		}
		output($format, $str, true);
		break;

	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			$session['user']['donationspent'] = $session['user']['donationspent'] + $cost;
			output("Growing up as a child, you realized that no matter how late you left the house, you were always on time for school.");
			output("You realized you could sense the movement of time, and even control it to a degree. ");
			output("With some experimentation, you soon learned that you could affect the way time flows around yourself or others if they were nearby. ");
			output("Reality is no longer so fixed for you. You are starting to understand the universe from a fourth dimensional perspective. ");


		}
		break;

	case "specialtycolor":
		$afis[$spec] = $ccode;
		break;

	case "specialtymodules":
		$afis[$spec] = "specialtychrono";
		break;

	case "specialtynames":
		$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
		if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= get_module_setting("mindk") || get_module_setting("cost") <= $pointsavailable){
			$afis[$spec] = translate_inline($name);
		}
		break;
	}
	return $afis;
}

function specialtychronomancer_run(){
}
?>