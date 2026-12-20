<?
	global $session,$resline;

	$spec = "UP";
	$name = "Unholy Powers";
	$ccode = "`5";

	switch ($hookname) {
	case "dragonkill":
		set_module_pref("uses", 0);
		set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['dragonkills'] >= get_module_setting("mindk")) {
			if ($session['user']['specialty'] == "" || $session['user']['specialty'] == '0') {
				addnav("$ccode$name`0","newday.php?setspecialty=$spec$resline");
				$t1 = translate_inline("you always avoided churches. They made you feel sick...");
				$t2 = appoencode(translate_inline("$ccode$name`0"));
				rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				addnav("","newday.php?setspecialty=$spec$resline");
			}
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`5Even as a child you felt attracted by places, which were avoided like the plague by normal villagers.");
			output("Dark tales about dark creatures and strange occurences sparked your interest - if you didn't just find them amusing");
			output("After growing up, you became apprentice to a black magic circle. ");
			output("Your ambition helped you to subdue ghosts and even demons to your will.");
			output("But that was not enough!");
			output("In your search for power, you turned to the darkest of all beings, %s`5 himself. whom you have plegded your life.", getsetting("deathoverlord", "`\$Ramius"));
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		if (isset($args['script']) && $args['script'] == 'inn') break;
		$args[$spec] = translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtydemon";
		break;
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = get_module_pref("skill") + 1;
			set_module_pref("skill", $new);
			$c = $args['color'];
			$name = translate_inline($name);
			output("`n%sYour `&%s%s increase to level `#%s%s!", $c, $name, $c, $new, $c);
			$x = $new % 3;
			if ($x == 0){
				output("`n`^You gain an additional sacrifice!`n");
				set_module_pref("uses", get_module_pref("uses") + 1);
			}else{
				if (3-$x == 1) {
					output("`n`^Only 1 level, before %s`^ will allow you to call forth his powers once more!`n", getsetting("deathoverlord", "`\$Ramius"));
				} else {
					output("`n`^Only %s levels, before %s`^ will allow you to call forth his powers once more!`n", (3-$x), getsetting("deathoverlord", "`\$Ramius"));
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
				output("`n`2You unperturbable belief in the evil increases your %s%s`2 by `^1`2 additional sacrifice for today.`n",$ccode, $name);
			} else {
				output("`n`2You unperturbable belief in the evil increases your %s%s`2 by `^%s`2 additional sacrifices for today.`n",$ccode, $name, $bonus, $ccode,$name);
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
			addnav(array("`c$ccode &yen; $name &yen;`n(`&%s$ccode sacrifices)`0`c", $uses),"", true);
			addnav(array("$ccode &#149; Ghostly Whispers`7 (%s)`0", 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("$ccode &#149; Icy Grip`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("$ccode &#149; Horned`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("$ccode &#149; Lord of the Underworld`7 (%s)`0", 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		if ($uses > 10) {
			addnav(array("$ccode &#149; Unholy Offering`7 (%s)`0", 11),
					$script."op=fight&skill=$spec&l=11",true);
		}
		break;
	case "apply-specialties":
		$skill = httpget('skill');
		$l = httpget('l');
		if ($skill==$spec){
			if (get_module_pref("uses") >= $l){
				switch($l){
				case 1:
					apply_buff('dk1',array(
						"name"=>"`5Ghostly Whispers",
						"startmsg"=>"`5With a mere thought about the dark sides of the forest you bring motion to the shadows sorrounding your enemy anf a maniac whispering can be heard.",
						"rounds"=>5,
						"roundmsg"=>"`^{badguy}`5 seems to be distracted and therefore hardly hits you.",
						"badguyatkmod"=>0.7,
						"badguydmgmod"=>0.85,
						"wearoff"=>"`5The whispering ceases and your enemy can concentrate on you again.",
						"schema"=>"module-specialtydemon"
					));
					break;
				case 2:
					apply_buff('dk2',array(
						"name"=>"`5Icy Grip",
						"startmsg"=>"`5You close your eyes and call for a restless soul. A scheme can be seen short after, possessiong the mind of your enemy.",
						"rounds"=>1,
						"effectmsg"=>"`^{badguy}`5 squirms with pain and loses `^{damage}`5 hitpoints.",
						"minioncount"=>1,
						"maxbadguydamage"=>round($session['user']['level']*6,0),
						"minbadguydamage"=>round($session['user']['level']*8,0),
						"schema"=>"module-specialtydemon"
					));
					break;
				case 3:
					apply_buff('dk3',array(
						"name"=>"`5Horned",
						"startmsg"=>"`5With your weapon you draw a cirlce of protection around yourself and speak a lower incantation. A daemonic creature with huge horns appears and lunges at everything outside the circle.",
						"rounds"=>5,
						"roundmsg"=>"`5The circle protects you.",
						"defmod"=>1 + (e_rand(20,25)/100),
						"minioncount"=>1,
						"maxbadguydamage"=>round($session['user']['level']*3,0),
						"minbadguydamage"=>round($session['user']['level']*5,0),
						"effectmsg"=>"`5The horned daemon rages and causes `^{damage}`5 damage.",
						"wearoff"=>"`5The daemon loses its hold in this world and dissolves.",
						"schema"=>"module-specialtydemon"
					));
					break;
				case 5:
					apply_buff('dk5',array(
						"name"=>"`5Lord of the Underworld",
						"startmsg"=>"`5You raise a hand and speak a word of power. Time seems to freeze and a portal to the underworld opens. Thick tentacles shoot out and pull at your enemy.",
						"rounds"=>5,
						"roundmsg"=>"`5The tentacles hold grip of your enemy and nearly tear them apart.",
						"atkmod"=>1 + (e_rand(100,160)/100),
						"defmod"=>1 + (e_rand(100,160)/100),
						"wearoff"=>"`5The portal becomes unstable and abruptly closes. Twitching the tentacles fall to the ground.",
						"schema"=>"module-specialtydemon"
					));
					break;
				case 11:
					global $badguy;
					$damage = min(e_rand(1493,1513), $badguy['creaturehealth']);
					$session['user']['gems']++;
					apply_buff('dk11',array(
						"startmsg"=>"`5You channel all of your power, directing it towards `^{badguy}`5.",
						"name"=>"`5Unholy Offering",
						"rounds"=>1,
						"invulnerable"=>1,
						"minioncount"=>1,
						"effectmsg"=>"`5A beam of black light hits `^{badguy}`5's body, which dissolves instantly. Freed from its mortal boundaries the soul soars in front of you. With a firm voice you yell: \"`^This soul I offer to you, `\$Ramiusl!`5\" Your visions fades as you hear a cold laughter. You can't remember how much time has passed, but as your vision returns to you, the soul has disappeared. You recognize a `^gem`5 in your hands and move on.",
						"minbadguydamage"=>$damage,
						"maxbadguydamage"=>$damage,
						"schema"=>"module-specialtydemon"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('dk0', array(
					"startmsg"=>"`5You focus your powers with great effort. A menacing green aura engulfs you and your enemy starts to hesitate. But soon you have to realize it was only the result of your onion, cabbage and bean lunch from yesterday...",
					"rounds"=>1,
					"schema"=>"module-specialtydemon"
				));
			}
		}
		break;
	}
?>