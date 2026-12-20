<?php
// Based on Theivery Skills, Info Based on Sixf00t4's 9.7 Specialties Mod
/*
I started with one small tweak to Lonny's module.  But I wasn't happy with the
balance of the modules, and I have already rewritten half the specialty modules
tonight anyway, so why stop there.  So, this got a complete rewrite.

-- Enderandrew
*/
function specialtyquidditch_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Quidditch Skills",
		"author" => "`GJolly`@GG",
		"version" => "1.0",
		"download" => "",
		"category" => "Specialties",
		"settings"=> array(
			"Specialty - Quidditch Settings,title",
			"mindk"=>"How many VEs do you need before the specialty is available?,int|10",
			"cost"=>"How many points do you need before the specialty is available?,int|0",
		),
		"prefs" => array(
			"Specialty - Quidditch Skills User Prefs,title",
			"skill"=>"Skill points in Quidditch Skills,int|0",
			"uses"=>"Uses of Quidditch Skills allowed,int|0",
		),
	);
	return $info;
}

function specialtyquidditch_install(){
	$specialty="QS";
	module_addhook("apply-specialties");
	module_addhook("castlelib");
	module_addhook("castlelibbook");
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

function specialtyquidditch_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='TA'";
	db_query($sql);
	return true;
}

function specialtyquidditch_dohook($hookname,$args){
	global $session,$resline;
	tlschema("fightnav");

	$spec = "QS";
	$name = "Quidditch Skills";
	$ccode = "`7";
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
					apply_buff('ta1', array(
						"startmsg"=>"`7A simple yet effective tactical maneuver, you fly to a greater height!",
						"name"=>"`&Higher Elevation",
						"rounds"=>5,
						"wearoff"=>"You lose height quickly and are soon level with {badguy}",
						"atkmod"=>1.3,
						"defmod"=>1.3,
						"schema"=>"specialtyquidditch"
					));
					break;
				case 2:
					apply_buff('ta2', array(
						"startmsg"=>"`7You deftly maneuver, and catch {badguy} off-guard, attacking with a bludger bat from the air!",
						"name"=>"`&Bludger Bat",
						"rounds"=>2,
						"wearoff"=>"Your bludger bat flies out of your hand as you whack {badguy} upside the head.",
						"badguydefmod"=>0,
						"schema"=>"specialtyquidditch"
					));
					break;
				case 3:
					apply_buff('ta3', array(
						"startmsg"=>"`7You take a quaffle in hand and start tossing it reatedly at {badguy}",
						"name"=>"`&Quaffle Barrage",
						"rounds"=>7,
						"wearoff"=>"`^You have run out of quaffles.",
						"atkmod"=>1.8,
						"effectmsg"=>"`&You ruthlessly barrage {badguy} with quaffles for {damage} damage.",
						"schema"=>"specialtyquidditch"
					));
					break;
				case 5:
					apply_buff('ta5', array(
						"startmsg"=>"`7Quidditch Tactics 101 - There is strength in numbers, so you take some teammates and launch an ambush.",
						"name"=>"`&Ambush",
						"rounds"=>5,
						"minioncount"=>round($session['user']['level']/2)+2,
						"maxbadguydamage"=>round($session['user']['level']/2,0)+4,
						"effectmsg"=>"`)A teammate strikes {badguy}!",
						"schema"=>"specialtyquidditch"
					));
					break;
				}
				set_module_pref("uses", get_module_pref("uses") - $l);
			}else{
				apply_buff('ta0', array(
					"startmsg"=>"You survey the area and mount your broom, only to remember your broom is still in the broom shed.",
					"rounds"=>1,
					"schema"=>"specialtyquidditch"
				));
			}
		}
		break;
		
	case "choose-specialty":
		if ($session['user']['dragonkills']>=get_module_setting("mindk")) {
			if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
				addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = translate_inline("Going to Quidditch practice to sharpen your skills.");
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
			addnav(array("%s &#149; Higher Elevation`7 (%s)`0", $ccode, 1), 
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			addnav(array("%s &#149; Bludger Bat`7 (%s)`0", $ccode, 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			addnav(array("%s &#149; Quaffle Barrage`7 (%s)`0", $ccode, 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			addnav(array("%s &#149; Ambush`7 (%s)`0", $ccode, 5),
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
			$args['count']++;
			$format = $args['format'];
			$str = translate("The Quidditch Specialty is availiable upon reaching %s Voldemort Encounters and %s points.");
			$str = sprintf($str, get_module_setting("mindk"),$cost);
		}
		output($format, $str, true);
		break;
		
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			$session['user']['donationspent'] = $session['user']['donationspent'] + $cost;
			output("`7You spent much of your childhood playing Quidditch in the orchard, your sibling and friends playing with you. ");
			output("It just doesn't make sense going through life competing on the same level as everyone else in the world. ");
			output("If you don't have an upper-hand, then you're playing not to lose, and in the superior numbers the world will throw at you, eventually you will lose .");
			output("However, you have decided to set yourself apart from everyone else.  You will be the one to make a difference.`n`n");
			output("`&You will be the one to slay `4Voldemort`&, not because a human is really more powerful than an evil wizard, but because you're skilled enough to discover a way. ");
			output("You will be the next hero of the realm, and have statues built in your honor.  You will find a way.`n`n");
		}
		break;
		
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
		
	case "specialtymodules":
		$args[$spec] = "specialtyquidditch";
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

function specialtyquidditch_run(){
}
?>