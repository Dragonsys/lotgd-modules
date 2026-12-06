<?php
////Geomancy by John M, based on specialtymysticalpowers.php by Eric Stevens

function specialtygeomancy_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Geomancy",
		"author" => "John M, Eric Stevens",
		"version" => "1.0",

		"category" => "Specialties",
		"prefs" => array(
			"Specialty - Geomancy User Prefs,title",
			"skill"=>"Skill points in Geomancy,int|0",
			"uses"=>"Uses of Geomancy allowed,int|0",
		),
	);
	return $info;
}

function specialtygeomancy_install(){
	$sql = "DESCRIBE " . db_prefix("accounts");
	$result = db_query($sql);
	$specialty="GE";
	while($row = db_fetch_assoc($result)) {
		// Convert the user over
		if ($row['Field'] == "geo") {
			debug("Migrating geomancy powers field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtygeomancy', 'skill', acctid, geomancy FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping geomancy field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP geomancy";
			db_query($sql);
		} elseif ($row['Field']=="geomancyuses") {
			debug("Migrating geomancy uses field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtygeomancy', 'uses', acctid, geomancyuses FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping geomancyuses field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP geomancyuses";
			db_query($sql);
		}
	}
	debug("Migrating Geomancy Specialty");
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='$specialty' WHERE specialty='2'";
	db_query($sql);

	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	module_addhook("newday");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtymodules");
	module_addhook("specialtycolor");
	module_addhook("dragonkill");
	return true;
}

function specialtygeomancy_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='GE'";
	db_query($sql);
	return true;
}

function specialtygeomancy_dohook($hookname,$args){
	global $session,$resline;

	$spec = "GE";
	$name = "Geomancy";
	$ccode = "`2";
	$ccode2 = "`2"; // We need this to handle the damned sprintf escaping.

	switch ($hookname) {
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
			$t1 = translate_inline("Feeling connected to the primal forces of the earth.");
			$t2 = appoencode(translate_inline("$ccode$name`0"));
			rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`3As a child, you remember having a temper tantrum which was accompanied by an earthquake.");
			output("As you grew up, you realized that you had a deep and meaningful connection with the planet itself.");
			output("And as you matured, your powers grew along with your sense of responsibility. You realized that these powers were very real, and nothing to be trifled with.");
			output("Except of course, at parties, where you might impress somebody cute, or just shake things up a little.");
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtygeomancy";
		break;
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = get_module_pref("skill") + 1;
			set_module_pref("skill", $new);
			$name = translate_inline($name);
			$c = $args['color'];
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
			$name = translate_inline($name);
			if ($bonus == 1) {
				output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
			}
		}
		$amt = (int)(get_module_pref("skill") / 3);
		if ($session['user']['specialty'] == $spec) $amt = $amt + $bonus;
		set_module_pref("uses", $amt);
		break;
	case "fightnav-specialties":
		$uses = get_module_pref("uses");
		$script = $args['script'];
		if ($uses > 0) {
			addnav(array("$ccode2$name (%s points)`0", $uses), "");
			addnav(array("$ccode &#149; Earthquake`@ (%s)`0", 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("$ccode &#149; Stone Shield`@ (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("$ccode &#149; Fissure`@ (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("$ccode &#149; Boulder Attack`@ (%s)`0", 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		break;
	case "apply-specialties":
		$skill = httpget('skill');
		$l = httpget('l');
		if ($skill==$spec){
			if (get_module_pref("uses") >= $l){
				switch($l){
				case 1:
					apply_buff('ge1', array(
						"startmsg"=>"`2The ground begins to shake beneath your feet!",
						"name"=>"`@Earthquake",
						"rounds"=>5,
						"wearoff"=>"`2The tremors cease.",
						"atkmod"=>1.75,
						"defmod"=>1.75,
						"roundmsg"=>"`4{badguy} `2can't fight as well due to the tremors.",

						"schema"=>"module-specialtygeomancy"
					)

                                        );
                                        require_once('lib/addnews.php');
                                        addnews("Strong tremors were felt in the city of %s today.",$session['user']['location']);
					break;
				case 2:
					apply_buff('ge2', array(
						"startmsg"=>"`2You will the local stones to form a protective layer over your skin.",
						"name"=>"`@Stone Shield",
						"rounds"=>5,
						"wearoff"=>"The stones crumble away, all that's left is gravel in your undergarments.",
						"defmod"=>2.4,
						"atkmod"=>.8,
						"roundmsg"=>"`2Your well protected, but a little slower on the attack.",

						"schema"=>"module-specialtygeomancy"
					));
					break;
				case 3:
					apply_buff('ge3', array(
						"startmsg"=>"`2With one sharp word, a great crack forms beneath `4{badguy}'s`2 feet, causing them to fall in!",
						"name"=>"`@Fissure",
						"rounds"=>5,
						"wearoff"=>"`4{badguy} `2climbs out of the fissure.",
						"badguyatkmod"=>0,
						"roundmsg"=>"`4{badguy}`2 is trapped in the fissure and cannot attack.",


						"schema"=>"module-specialtygeomancy"
					));
					break;
				case 5:
					apply_buff('ge5', array(
						"startmsg"=>"`2You summon the largest rocks in the area to roll over `4{badguy}`2.",
						"name"=>"`@Boulder Attack",
						"rounds"=>5,
						"wearoff"=>"`2The rocks return to gathering moss.",

						"effectmsg"=>"`4{badguy} `2is crushed by a rolling boulder for `^{damage}`) damage.",
						"effectnodmg"=>"`4{badguy} `2avoids the rolling boulder and says:`4IS that all you've got?!",

						"minioncount"=>($session ['user']['level']/3),
                        "minbadguydamage"=>0,
                        "maxbadguydamage"=>round($session['user']['level']*3,0),
						"schema"=>"module-specialtygeomancy"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('ge0', array(
					"startmsg"=>"You're all rocked out for now.",
					"rounds"=>1,
					"schema"=>"module-specialtygeomancy"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtygeomancy_run(){
}
?>
