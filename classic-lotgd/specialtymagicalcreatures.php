<?php

function specialtymagicalcreatures_getmoduleinfo() {
	$info = array("name"=>"Specialty - Care of Magical Creatures",
		"author"=>"<a href='http://www.jollygg.com' target=_new>`b`GJolly`@GG`b</a>",
		"version"=>"1.0",
		"category"=>"Specialties",
		"download"=>"",
		"description"=>"Being able to care for all magical creatures, so they can help you when you need them.",
		"settings"=>array(
			"Specialty - Care of Magical Creatures Settings, title",
			"mindks"=>"Minimum VEs required before available,int|1",
		),
		"prefs" => array(
			"Specialty - Care of Magical Creatures User Prefs,title",
			"skill"=>"Skill points in Care of Magical Creatures,int|0",
			"uses"=>"Uses of Care of Magical Creatures allowed,int|0"
		),
	);
	return $info;
}

function specialtymagicalcreatures_install(){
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

function specialtymagicalcreatures_uninstall(){
	// reset
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='CM'";
	db_query($sql);
	return true;
}

function specialtymagicalcreatures_dohook($hookname,$args){
	global $session,$resline;

	$spec = "MC";
	$name = "Care of Magical Creatues";
	$ccode = "`6";
	$mindks = get_module_setting("mindks");

	switch ($hookname) {
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;

	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {

			// Let's check dk's first.  makes the logic cleaner
			if ($mindks > $session['user']['dragonkills']) {
				// They have too few dk's.. just break now.
				break;
			}


			// Okay.. if we get here, we know we have both the dks and
			// the moons if needed.
			addnav("$ccode$name`0","newday.php?setspecialty=$spec$resline");
			$t1 = translate_inline("Working on a farm with a lot of magical creatures");
			$t2 = appoencode(translate_inline("$ccode$name`0"));
			rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;

	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`6Back on the farm, you had discovered you had a certain affinity with magical animals, tending to their needs day after day. ");
			output("`^You recall amusing your family with mediocre magic tricks, even though your subjects often broke and leaked through the hankerchief, or sometimes just ran off. ");
			output("`6Then came the day you discovered what that large tree stump behind the barn was used for when you caught your father setting a baby dragon down on it. ");
			output("`^Summoning all your resolve, you discovered a truly magical talent, rallying all the magical creatures on the farm to its aid. ");
			output("`6Though the creatures were saved, your family felt there was no place for you on the farm and sent you off to Hogwarts to seek your own fortune.");
		}
		break;

	case "specialtycolor":
		$args[$spec] = $ccode;
		break;

	case "specialtynames":
		$args[$spec] = translate_inline($name);
		break;

	case "specialtymodules":
		$args[$spec] = "specialtymagicalcreatures";
		break;

	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = get_module_pref("skill") + 1;
			set_module_pref("skill", $new);
			$c = $args['color'];
			$name = translate_inline($name);
			output("`n%sYou gain a level as a `&%s%s to `#%s%s!",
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
				output("`n`2For your interest in being a %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode, $name, $ccode, $name);
			} else {
				output("`n`2For your interest in being a %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode, $name,$bonus, $ccode,$name);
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
			addnav(array("$ccode &#149; Nifflers`7 (%s)`0", 1), 
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("$ccode &#149; Bowtruckles`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("$ccode &#149; Blast-Ended Skrewts`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("$ccode &#149; Hippogriffs`7 (%s)`0", 5),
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
					apply_buff('cm1', array(
						"startmsg"=>"`^You conjure up several Nifflers and toss them at {badguy}.",
						"name"=>"`^Nifflers",
						"rounds"=>5,
						"wearoff"=>"`^The Nifflers spot something shiny in the distance and scurry off for it.",
						"minioncount"=>ceil($session['user']['level']/3),
						"maxbadguydamage"=>2,
						"effectmsg"=>"`6A Niffler bites {badguy}`6 looking for shiny things and deals him `^{damage}`6 damage.",
						"effectnodmgmsg"=>"`6The Nifflers' fur just make {badguy}`6 all nice and warm!",
						"schema"=>"module-specialtymagicalcreatures"
					));
					break;
				case 2:
					apply_buff('cm2', array(
						"startmsg"=>"`^You summon forth several Bowtruckles and direct them at {badguy}.",
						"name"=>"`^Bowtruckles",
						"rounds"=>5,
						"wearoff"=>"`^The Bowtruckles drop to the ground as {badguy} throws out some wood lice.",
						"minioncount"=>ceil($session['user']['level']/4),
						"maxbadguydamage"=>ceil($session['user']['level']/4),
						"minbadguydamage"=>1,
						"effectmsg"=>"`6A Bowtruckle stabs at the {badguy}`6's eyes for `^{damage} `6damage!",
						"schema"=>"module-specialtymagicalcreatures"
					));
					break;
				case 3:
					apply_buff('cm3', array(
						"startmsg"=>"`^You summon forth some weird Blast Ended Skrewts and send them blasting at {badguy}.",
						"name"=>"`^Blast Ended Skrewts",
						"rounds"=>5,
						"wearoff"=>"`^The Skrewts end up killing each other, the last one hobbling off with many injuries.",
						"minioncount"=>ceil($session['user']['level']/7),
						"maxbadguydamage"=>round($session['user']['level']/2),
						"minbadguydamage"=>3,
						"badguyatkmod"=>0.8,
						"effectmsg"=>"`6A Blast Ended Skrewt barrels towards {badguy}`6 at an amzing speed and whacks into him hitting for `^{damage}`6 as well as disrupting its attack!",
						"schema"=>"module-specialtymagicalcreatures"
					));
					break;
				case 5:
					apply_buff('cm5', array(
						"startmsg"=>"`^You summon forth a tall and proud Hippogriff and aim it at {badguy}.",
						"name"=>"`^Hippogriffs",
						"rounds"=>5,
						"wearoff"=>"`^Having seen some rats off to the side, the hippogriff flies towards them.",
						"minioncount"=>1,
						"maxbadguydamage"=>$session['user']['level'],
						"minbadguydamage"=>round($session['user']['level']/2),
						"effectmsg"=>"`6The hippogriff divebombs {badguy}`6 and slashes for `^{damage}`6 damage!",
						"schema"=>"module-specialtymagicalcreatures"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('cm0', array(
					"startmsg"=>"Exhausted, you try to summon your hippogriff. {badguy} flinches back, but seeing nothing materialize, goes back to fighting.",
					"rounds"=>1,
					"schema"=>"module-specialtymagicalcreatures"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtymagicalcreatures_run(){
}
?>
