<?php

function specialtypsychic_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Psychic Powers",
		"author" => "`b`&Se`)le`4ni`\$ty `&Hy`)pe`4ri`\$on`b`&, idea by DaveS",
		"version" => "1.0",

		"category" => "Specialties",
		"description"=>"Player can use special powers to sense the future.",

		"prefs" => array(
			"Specialty - Psychic Powers User Prefs,title",
			"skill"=>"Skill points in Psychic Powers,int|0",
			"uses"=>"Uses of Psychic Powers allowed,int|0",
		),
		"settings"=> array(
			"Specialty - Psychic Powers Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|50",
			"cost"=>"How many points do you need before the specialty is available?,int|500",
		),
	);
	return $info;
}

function specialtypsychic_install(){
	if (!is_module_active('specialtypsychic')){
		output("`n`c`b`QSpecialty Psychic Powers - Module - Installed!! ^^`0`b`c");
	}else{
		output("`n`c`b`QSpecialty Psychic Powers - Module - Updated!! ^^`0`b`c");
	}
	$specialty="PE";
	module_addhook("apply-specialties");
	module_addhook("choose-specialty");
	module_addhook("dragonkill");
	module_addhook("fightnav-specialties");
	module_addhook("incrementspecialty");
	module_addhook("newday");
	module_addhook("pointsdesc");
	module_addhook("set-specialty");
	module_addhook("specialtycolor");
	module_addhook("specialtymodules");
	module_addhook("specialtynames");
	return true;
}

function specialtypsychic_uninstall(){
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='PE'";
	db_query($sql);
	return true;
}

function specialtypsychic_dohook($hookname,$args){
	global $session,$resline;
	tlschema("fightnav");

	$spec = "PE";
	$name = "Psychic Powers";
	$ccode = "`5";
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
					apply_buff('pe1', array(
						"startmsg"=>"`5Using your Psychic Powers powers, you anticipate your opponent's moves!",
						"name"=>"`5Anticipation",
						"rounds"=>2,
						"wearoff"=>"`5Your powers wear off...",
                                                "badguyatkmod"=>0.5,
                                                  "roundmsg"=>"`5You stop {badguy}`5's attack!",

						"schema"=>"specialtypsychic"
					));
					break;
				case 2:
					apply_buff('pe2', array(
						"startmsg"=>"`5You concentrate your powers on {badguy}`5, causing it damage.",
						"name"=>"`VPsy Punch",
						"rounds"=>4,
						"effectmsg"=>"`5Your Punch hits {badguy}`5 for {damage} points.",
						"minioncount"=>2,
						"maxbadguydamage"=>round($session['user']['level']/2,0)+15,
						"wearoff"=>"`5You wear down and can no longer Psy Punch {badguy}.",
						"schema"=>"specialtypsychic"
					));
					break;
				case 3:
					apply_buff('pe3', array(
						"startmsg"=>"`5Using your powers, you heal yourself.",
						"name"=>"`VPsychic Powers Healing",
						"rounds"=>5,
						"wearoff"=>"`5You can no longer sustain the healing process",
                                                 "regen"=>($session['user']['level']*1.5),
                                                  "effectmsg"=>"`5Your powers heal your wounds.",
						



						"schema"=>"specialtypsychic"
					));
					break;
				case 5:
					apply_buff('pe5', array(
						"startmsg"=>"`5You blast {badguy}`5 with your Psychic Powers Powers!",
						"name"=>"`VSpace Blast",
						"rounds"=>2,
						"wearoff"=>"`vYour powers can no longer blast {badguy}`v away from you.",
						"roundmsg"=>"`V{badguy} `Vis blasted far away from you!",
						"defmod"=>2.5,
						"atkmod"=>2.5,
						"badguyatkmod"=>0,


						"schema"=>"specialtypsychic"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('pe0', array(
					"startmsg"=>"`VYou feel your energy recharging, enabling you to use your Psychic Powers Powers",
					"rounds"=>1,
					"schema"=>"specialtypsychic"
				));
			}
		}
		break;

	

	case "choose-specialty":
		if ($session['user']['dragonkills']>=get_module_setting("mindk")) {
			if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
				addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = translate_inline("Healing yourself and anticipating your enemy's moves.");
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
		$script = $args['script'];
		if ($uses > 0) {
			addnav(array("%s%s (%s points)`0", $ccode, $name, $uses), "");
			addnav(array("%s &#149; Anticipation`7 (%s)`0", $ccode, 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("%s &#149; Psy Punch`7 (%s)`0", $ccode, 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("%s &#149; Psychic Powers Healing`7 (%s)`0", $ccode, 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("%s &#149; Space Blast`7 (%s)`0", $ccode, 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		break;

	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = get_module_pref("skill") + 1;
			set_module_pref("skill", $new);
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
			if ($bonus == 1) {
				output("`n`2For being interested in %s%s`2, you receive `V1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `V%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
			}
		}
		$amt = (int)(get_module_pref("skill") / 3);
		if ($session['user']['specialty'] == $spec) $amt++;
		set_module_pref("uses", $amt);
		break;

	case "pointsdesc":
		$cost = get_module_setting("cost");
		if ($cost > 0){
			$args['count']++;
			$format = $args['format'];
			$str = translate("The Psychic Powers Specialty is availiable upon reaching %s Dragon Kills and %s points.");
			$str = sprintf($str, get_module_setting("mindk"),$cost);
		}
		output($format, $str, true);
		break;

	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			$session['user']['donationspent'] = $session['user']['donationspent'] + $cost;
			output("`5Since you were a child, you could remember being able to defend yourself with powers that nobody else had. ");
			output("So, you began to train your powers and are now able to control them completely and absolutely.");
		}
		break;

	case "specialtycolor":
		$args[$spec] = $ccode;
		break;

	case "specialtymodules":
		$args[$spec] = "specialtypsychic";
		break;

	case "specialtynames":
		$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
		if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= get_module_setting("mindk") || get_module_setting("cost") <= $pointsavailable){
			$args[$spec] = translate_inline($name);
		}
		break;
	}
	return $args;
}

function specialtypsychic_run(){
}
?>