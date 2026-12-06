<?php
// "CanadiaNinja" Skillset
// Produced By: Soj Services
// translator untested

function specialtycanadianinja_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - CanadiaNinja",
		"author" => "Soj Services",
		"version" => "Beta",
		"download" => "temp-not available",
		"category" => "Specialties",
		"prefs" => array(
			"Specialty - CanadiaNinja User Prefs,title",
			"skill"=>"Skill points in CanadiaNinja,int|0",
			"uses"=>"Uses of CanadiaNinja allowed,int|0",
		),
	);
	return $info;
}

function specialtycanadianinja_install(){
	$sql = "DESCRIBE " . db_prefix("accounts");
	$result = db_query($sql);
	$specialty="CN";
	while($row = db_fetch_assoc($result)) {
		// Convert the user over
		if ($row['Field'] == "canadianinja") {
			debug("Migrating canadianinja field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtycanadianinja', 'skill', acctid, canadianinja FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping darkarts field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP darkarts";
			db_query($sql);
		} elseif ($row['Field']=="darkartuses") {
			debug("Migrating darkarts uses field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtydarkarts', 'uses', acctid, darkartuses FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping canadianinjauses field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP canadianinjauses";
			db_query($sql);
		}
	}
	debug("Migrating canadianinja Specialty");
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

function specialtycanadianinja_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='CN'";
	db_query($sql);
	return true;
}

function specialtycanadianinja_dohook($hookname,$args){
	global $session,$resline;

	$spec = "CN";
	$name = "CanadiaNinja";
	$ccode = "`4";

	switch ($hookname) {
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			addnav("$ccode$name`0","newday.php?setspecialty=$spec$resline");
			$t1 = translate_inline("Freezing in line at a Tim Horton's");
			$t2 = appoencode(translate_inline("$ccode$name`0"));
			rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`5Growing up, you recall waiting in long lines at Tim Horton's, and developing crazy skills for getting rid of those ahead of you.");
			output("Your parents, concerned that you might freeze to death in line, bought you your' very first attack beaver.");
			output("It wasn't until your teenage years that you began using stale timbits as projectiles, knocking various 'opponents' out of your' way.");
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtycanadianinja";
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
			addnav(array("$ccode &#149; Mutant Stale Timbit Crew`7 (%s)`0", 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("$ccode &#149; Stale Coffee Bath`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("$ccode &#149; Replace with decaf`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("$ccode &#149; Attack Beaver'`7 (%s)`0", 5),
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
					if (getsetting("enablecompanions", true)) {
						apply_companion('Mutant_Timbit', array(
							"name"=>"Mutant Timbit",
							"hitpoints"=>round($session['user']['level']*3.33,0)+10,
							"maxhitpoints"=>round($session['user']['level']*3.33,0)+10,
							"attack"=>round((($session['user']['level']/4)+2))*round((($session['user']['level']/3)+2))+1.5,
							"defense"=>floor((($session['user']['level']/3)+0))*ceil(($session['user']['level']/6)+2)+2.5,
							"rounds"=>5,
							"dyingtext"=>"Your Mutant Timbit was eaten.`n",
							"abilities"=>array(
								"fight"=>true,
							),
							"ignorelimit"=>true, // Does not count towards companion limit...
						), true);
						// Because of this last "true" the companion can be added any time.
						// Even, if the player controls already more companions than normally allowed!
					} else {
						apply_buff('cn1',array(
							"startmsg"=>"`\$You pull out your' Mutant Timbit pack, and toss some at {badguy} giving him Indigestion.",
							"name"=>"Timbit Crew",
							"rounds"=>5,
							"wearoff"=>"Your Mutant Timbits are digested.",
							"minioncount"=>round($session['user']['level']/3)+1,
							"maxbadguydamage"=>round($session['user']['level']/2,0)+1,
							"effectmsg"=>"`)An Mutant Timbit gives {badguy}`) `^{damage}`) damage in indigestion.",
							"effectnodmgmsg"=>"`)An Mutant Timbit tries to give {badguy}`) indigestion but `\$IS COUNTERED WITH TUMS!`)!",
							"schema"=>"module-specialtycanadianinja"
						));
					}
					break;
				case 2:
					apply_buff('cn2',array(
						"startmsg"=>"`\$You wink at the Cashier, and point at {badguy}, and she fills his cup up with Stale Coffee!",
						"effectmsg"=>"You laugh as {badguy} sips the stale coffee for `^{damage}`) points!",
						"rounds"=>1,
						"minioncount"=>1,
						"maxbadguydamage"=>round($session['user']['attack']*3,0),
						"minbadguydamage"=>round($session['user']['attack']*1.5,0),
						"schema"=>"module-specialtycanadianinja"
					));
					break;
				case 3:
					apply_buff('cn3',array(
						"startmsg"=>"`\$You wink at the Cashier, and point at {badguy}, and she fills his cup up with DECAF!",
						"name"=>"`\$Replace with Decaf",
						"rounds"=>5,
						"wearoff"=>"The Cup is empty.",
						"badguydmgmod"=>0.5,
						"roundmsg"=>"{badguy} staggers under a caffiene fit, and deals only half damage.",
						"schema"=>"module-specialtycanadianinja"
					));
					break;
				case 5:
					apply_buff('cn5',array(
						"startmsg"=>"`\$You pull out your' attack beaver, and it begins gnawing on {badguy}.",
						"name"=>"`\$Attack Beaver",
						"rounds"=>5,
						"wearoff"=>"Your Attack Beaver is full.",
						"badguyatkmod"=>0,
						"badguydefmod"=>0,
						"roundmsg"=>"{badguy} claws at the attack beaver, trying to get it off, and cannot attack or defend.",
						"schema"=>"module-specialtycanadianinja"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('cn0', array(
					"startmsg"=>"Exhausted, you try your superest skills, a political speech from Steven Harper.  {badguy} looks at you for a minute, thinking, and finally gets annoyed.  Growling, it swings at you again.",
					"rounds"=>1,
					"schema"=>"module-specialtycanadianinja"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtycanadianinja_run(){
}
?>
