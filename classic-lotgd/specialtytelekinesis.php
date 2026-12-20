<?php
//addnews ready
// mail ready
// translator ready

function specialtytelekinesis_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Telekinesis",
		"author" => "Crazed Lady",
		"version" => "1.2",
		"download" => "dragonprime.net/users/k/specialtytelekinesis.zip",
		"category" => "Specialties",
		"prefs" => array(
			"Specialty - Telekinesis User Prefs,title",
			"skill"=>"Skill points in Telekinesis,int|0",
			"uses"=>"Uses of Telekinesis allowed,int|0",
		),
	);
	return $info;
}

function specialtytelekinesis_install(){
	$sql = "DESCRIBE " . db_prefix("accounts");
	$result = db_query($sql);
	$specialty="TK";
	while($row = db_fetch_assoc($result)) {
		// Convert the user over
		if ($row['Field'] == "telekinesis") {
			debug("Migrating telekinesis field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtytelekinesis', 'skill', acctid, telekinesis FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping telekinesis field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP telekinesis";
			db_query($sql);
		} elseif ($row['Field']=="darkartuses") {
			debug("Migrating telekinesis uses field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtytelekinesis', 'uses', acctid, telekinesisuses FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping telekinesisuses field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP telekinesisuses";
			db_query($sql);
		}
	}
	debug("Migrating telekinesis Specialty");
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='$specialty' WHERE specialty='1'";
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

function specialtytelekinesis_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='DA'";
	db_query($sql);
	return true;
}

function specialtytelekinesis_dohook($hookname,$args){
	global $session,$resline;

	$spec = "TK";
	$name = "Telekinesis";
	$ccode = "`q";

	switch ($hookname) {
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			addnav("$ccode$name`0","newday.php?setspecialty=$spec$resline");
			$t1 = translate_inline("Using the hidden power of your mind");
			$t2 = appoencode(translate_inline("$ccode$name`0"));
			rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`qYou spent your teenage years, you read up about how to use the power of telekinesis.");
			output("Looking up on how to develop your mind, you slowly began to move objects without physical contact.");
			output("You have now gotten used to your new powers and you are now able to use you mind as a weapon.");
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtytelekinesis";
		break;
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = get_module_pref("skill") + 1;
			set_module_pref("skill", $new);
			$c = $args['color'];
			$name = translate_inline($name);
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
				output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode, $name, $ccode, $name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode, $name,$bonus, $ccode,$name);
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
			addnav(array("$ccode$name (%s points)`0", $uses),"");
			addnav(array("$ccode &#149; `qPsychic Boom`7 (%s)`0", 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("$ccode &#149; `qMind Blast`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("$ccode &#149; `qPsychic Assault`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("$ccode &#149; `qTelekinetic Barrage`7 (%s)`0", 5),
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
					apply_buff('da1',array(
						"startmsg"=>"`qYou unleash your mind in a flurry of attacks, hitting the {badguy} repeatdly.",
						"name"=>"`QPsychic Boom",
						"rounds"=>2,
						"wearoff"=>"Your mind effect vanishes.",
						"minioncount"=>round($session['user']['level']/3)+1,
						"maxbadguydamage"=>round($session['user']['level']/2,0)+1,
						"effectmsg"=>"`)Your mind hits {badguy}`) for `^{damage}`) damage.",
						"effectnodmgmsg"=>"`)One of your Psychic Boom wasnt strong enough against {badguy}`) and `\$MISSES`)!",
						"schema"=>"specialtytelekinesis"
					));
					break;
				case 2:
					apply_buff('da2',array(
						"startmsg"=>"`qYou blast {badguy} with a more viscious Psychic attack",
						"effectmsg"=>"You blast the {badguy} with your mind damaging it for `^{damage}`) points!",
						"minioncount"=>1,
						"maxbadguydamage"=>round($session['user']['attack']*3,0),
						"minbadguydamage"=>round($session['user']['attack']*1.5,0),
						"schema"=>"specialtytelekinesis"
					));
					break;
				case 3:
					apply_buff('da3',array(
						"startmsg"=>"`qYou set your mind to inflict mental pain on {badguy}.",
						"name"=>"`QPsychic Assault",
						"rounds"=>4,
						"wearoff"=>"The mental pain wears away.",
						"badguydmgmod"=>1.5,
						"roundmsg"=>"{badguy} loses concerntration.",
						"schema"=>"specialtytelekinesis"
					));
					break;
				case 5:
					apply_buff('da5',array(
						"startmsg"=>"`qYou unleash Psychic waves everywhere.",
						"name"=>"`QTelekinetic Barrage",
						"rounds"=>5,
						"wearoff"=>"Your mind has returned to it normal state.",
						"maxbadguydamage"=>round($session['user']['attack']*4,0),
						"minbadguydamage"=>round($session['user']['attack']*2.5,0),
						"roundmsg"=>"Your mind resonates a powerful Psychic waves, giving you more power.",
						"schema"=>"specialtytelekinesis"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('da0', array(
					"startmsg"=>"You use your telekinesis at {badguy} but nothing happens.",
					"rounds"=>1,
					"schema"=>"specialtytelekinesis"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtytelekinesis_run(){
}
?>

