<?php
//addnews ready
// mail ready
// translator ready

function specialtycharms_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Charms",
		"author" => "<a href='http://www.jollygg.com' target=_new>`b`GJolly`@GG`b</a>",
		"version" => "1.0",
		"download" => "",
		"category" => "Specialties",
		"settings"=>array(
			"Specialty - Charms Settings,title",
			"Version ". $spec_version .",note",
			"mindk"=>"Minimum DK for specialty,int|1",
		),
		"prefs" => array(
			"Specialty - Charms User Prefs,title",
			"skill"=>"Skill points in Charms,int|0",
			"uses"=>"Uses of Charms allowed,int|0",
		),
	);
	return $info;
}

function specialtycharms_install(){
	$sql = "DESCRIBE " . db_prefix("accounts");
	$result = db_query($sql);
	$specialty="MP";
	while($row = db_fetch_assoc($result)) {
		// Convert the user over
		if ($row['Field'] == "magic") {
			debug("Migrating charms field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtycharms', 'skill', acctid, magic FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping magic field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP magic";
			db_query($sql);
		} elseif ($row['Field']=="magicuses") {
			debug("Migrating charms uses field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtycharms', 'uses', acctid, magicuses FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping magicuses field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP magicuses";
			db_query($sql);
		}
	}
	debug("Migrating Charms Specialty");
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

function specialtycharms_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='MP'";
	db_query($sql);
	return true;
}

function specialtycharms_dohook($hookname,$args){
	global $session,$resline;

	$spec = "CH";
	$name = "Charms";
	$ccode = "`^";
	$ccode2 = "`^"; // We need this to handle the damned sprintf escaping.

	switch ($hookname) {
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
			$t1 = translate_inline("Taught by Flitwick, charms help win the good way.");
			$t2 = appoencode(translate_inline("$ccode$name`0"));
			rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`3Growing up, you remember knowing there was more to the world than the physical, and what you could place your hands on.");
			output("You realized that your mind itself, with training, could be turned into a weapon.");
			output("Over time, you began to charm the actions of small creatures, making them do silly things, always with a lazy flick of your wand.");
			output("To your delight, it could also be used as a weapon against your foes.");
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtycharms";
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
			addnav(array("e?$ccode2 &#149; Cheering Charm`7 (%s)`0", 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("$ccode2 &#149; Silencio`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("$ccode2 &#149; Wingardium Leviosa`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("g?$ccode2 &#149; Body Bind Curse`7 (%s)`0", 5),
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
					apply_buff('mp1', array(
						"startmsg"=>"`^You starting getting happier!",
						"name"=>"`^Cheering Charm",
						"rounds"=>5,
						"wearoff"=>"Your happiness ebbs aaway",
						"regen"=>$session['user']['level'],
						"effectmsg"=>"You cheer yourself, renewing {damage} health.",
						"effectnodmgmsg"=>"You have no reasons to be happy.",
						"aura"=>true,
						"auramsg"=>"`5Your {companion}`5 is cheery, renewing `^{damage} health`5 due to your healing aura.",
						"schema"=>"module-specialtycharms"
					));
					break;
				case 2:
					apply_buff('mp2', array(
						"startmsg"=>"`^{badguy}`^ is suddenly silenced and incapacitated!",
						"name"=>"`^Silencio",
						"rounds"=>5,
						"wearoff"=>"The Silencing Charm wears off.",
						"minioncount"=>1,
						"effectmsg"=>"Silence is swept over {badguy} causing them to say the wrong spell causing themself `^{damage}`) points.",
						"minbadguydamage"=>1,
						"maxbadguydamage"=>$session['user']['level']*3,
						"areadamage"=>true,
						"schema"=>"module-specialtycharms"
					));
					break;
				case 3:
					apply_buff('mp3', array(
						"startmsg"=>"`^You levitate a rock into the air and prepare to use it against `${badguy}`^.",
						"name"=>"`^Wingardium Leviosa",
						"rounds"=>5,
						"wearoff"=>"The object falls one last time with a resounding thud.",
						"minioncount"=>1, 
						"effectmsg"=>"You whack {badguy} with the rock causing him `%{damage} `) points.",
						"minbadguydamage"=>1,
						"maxbadguydamage"=>$session['user']['level']*3,
						"areadamage"=>true,
						"schema"=>"module-specialtycharms"
					));
					break;
				case 5:
					apply_buff('mp5', array(
						"startmsg"=>"`^You're in need of some help, so you decide to bind thei",
						"name"=>"`^Body Bind Curse",
						"rounds"=>5,
						"wearoff"=>"You see your bind is wearing off and prepare to fight again.",
						"damageshield"=>2, // ratio of damage reflected to damage received
						"effectmsg"=>"{badguy} is suddenly bound and your spell hits him for `^{damage}`) damage.",
						"effectfailmsg"=>"{badguy} only gets an arm cramp and quickly regains the use of it.",
						"schema"=>"module-specialtycharms"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('mp0', array(
					"startmsg"=>"You try to say your spell, but only a bit of fire appears which {badguy} lights a cigarette from it, giving you a word of thanks before swinging at you again.",
					"rounds"=>1,
					"schema"=>"module-specialtycharms"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtycharms_run(){
}
?>
