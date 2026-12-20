<?php
function specialtyjedi_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Jedi",
		"author" => "Pulni4kiya",
		"version" => "1.00",
		"category" => "Specialties",
		"description"=>"The specialty allows the use of the light side of the Force for Jedi.",
		"settings"=> array(
			"Specialty - Jedi - Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|0",
			"cost"=>"How many points do you need before the specialty is available?,int|0",
			"stdk"=>"Do the skills stay after DK?,bool|0",
    ),
		"prefs" => array(
			"Specialty - Jedi User Prefs,title",
			"skill"=>"Skill points in the Force,int|0",
			"uses"=>"Uses of the Force allowed,int|0",
		),
	);
	return $info;
}
function specialtyjedi_install(){
	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	module_addhook("newday");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtycolor");
	module_addhook("specialtymodules");
	module_addhook("dragonkill");
	return true;
}
function specialtyjedi_uninstall(){
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='FJ'";
	db_query($sql);
	return true;
}
function specialtyjedi_dohook($hookname,$args){
	global $session,$resline;
	$spec = "FJ";
	$name = "Jedi";
	$ccode = "`#";
	switch ($hookname) {
		case "dragonkill":
			if (get_module_setting("stdk")) {
				set_module_pref("uses", 0);
				set_module_pref("skill", get_module_pref("skill")+1);
			}
			else {
				set_module_pref("uses", 0);
				set_module_pref("skill", 0);
			}
			break;
		case "choose-specialty":
			if ($session['user']['specialty'] == "" || $session['user']['specialty'] == '0'){
				$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
				if ($session['user']['dragonkills'] < get_module_setting("mindk") || get_module_setting("cost") > $pointsavailable) break;
				addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = translate_inline("Using the light side of the Force to help the creatures/people in need.");
				$t2 = appoencode(translate_inline("$ccode$name`0"));
				rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				addnav("","newday.php?setspecialty=$spec$resline");
			}
			break;
		case "set-specialty":
			if($session['user']['specialty'] == $spec) {
				page_header($name);
				$session['user']['donationspent'] = $session['user']['donationspent'] - $cost;
				output("`)When you were young you spent a lot of time studying the Force. In time you develop great control over it and now you use it to do what you like. Being a good person who likes helping to the others you became a `#Jedi Master`).");
			}
			break;
		case "specialtycolor":
			$args[$spec] = $ccode;
			break;
		case "specialtynames":
			$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
			if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= get_module_setting("mindk") || get_module_setting("cost") <= $pointsavailable){
				$args[$spec] = $name;
			}
			break;
		case "specialtymodules":
			$args[$spec] = "specialtyjedi";
			break;
		case "incrementspecialty":
			if($session['user']['specialty'] == $spec) {
				$new = get_module_pref("skill") + 1;
				set_module_pref("skill", $new);
				$c = $args['color'];
				output("`n%sYou gain a level in `&%s%s to `#%s%s!", $c, $name, $c, $new, $c);
				$x = $new % 3;
				if ($x == 0) {
					output("`n`^You gain an extra use point!`n");
					set_module_pref("uses", get_module_pref("uses") + 1);
				}else {
					if (3-$x == 1) {
						output("`n`^Only 1 more skill level until you gain an extra use point!`n");
					}else {
						output("`n`^Only %s more skill levels until you gain an extra use point!`n", (3-$x));
					}
				}
				output_notl("`0");
			}
			break;
		case "newday":
			$bonus = getsetting("specialtybonus", 1);
			if($session['user']['specialty'] == $spec) {
				if ($bonus) {
					output("`n`3For being interested in %s%s`3, you gain `^1`3 extra use of `&%s%s`3 for today.`n",$ccode,$name,$ccode,$name);
				}else {
					output("`n`3For being interested in %s%s`3, you gain `^%s`3 extra uses of `&%s%s`3 for today.`n",$ccode,$name,$bonus,$ccode,$name);
				}
			}
			$amt = (int)(get_module_pref("skill") / 3);
			if ($session['user']['specialty'] == $spec) $amt++;
			set_module_pref("uses", $amt);
			break;
		case "fightnav-specialties":
			$uses = get_module_pref("uses");
			$script = $args['script'];
			if ($uses > 0) {
				addnav(array("$ccode$name (%s points)`0", $uses), "");
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Mind Trick"), 1), 
				$script."op=fight&skill=$spec&l=1", true);
			}
			if ($uses > 1) {
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Heal"), 2),
				$script."op=fight&skill=$spec&l=2",true);
			}
			if ($uses > 3) {
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Protect"), 4),
				$script."op=fight&skill=$spec&l=4",true);
			}
			if ($uses > 4) {
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Absorb"), 5), 
				$script."op=fight&skill=$spec&l=5",true);
			}
			break;
		case "apply-specialties":
			$skill = httpget('skill');
			$l = httpget('l');
			
			if ($skill == $spec){
				if (get_module_pref("uses") >= $l){
					switch($l){
						case 1:
							apply_buff(
								'fs1',
								array(
									"startmsg"=>"`7You use `#Force Mind Trick `7on `^{badguy} `7for distraction decreasing the attack of your enemy.",
									"name"=>"`#Force Mind Trick",
									"rounds"=>round($session['user']['level']/3,0)+5,
									"wearoff"=>"`7You are no longer tricking `^{badguy}`7.",
									"badguyatkmod"=>round(0.95-$session['user']['level']*0.02, 2),
									"schema"=>"module-specialtyjedi"
								)
							);
							break;
						case 2:
							apply_buff(
								'fs2',
								array(
									"name"=>"`#Force Heal",
									"rounds"=>round($session['user']['level']/3,0)+5,
									"regen"=>$session['user']['level'],
									"roundmsg"=>"`7You use the Force to heal yourself for `^" . $session['user']['level'] . " `7points",
									"schema"=>"module-specialtyjedi"
								)
							);
							break;
						case 4:
							apply_buff(
								'fs4',
								array(
									"startmsg"=>"`7You cast a `#Force Protect `7. It makes a powerful Force shield around you which returns some of the damage to your enemy.",
									"name"=>"`#Force Protect",
									"rounds"=>$session['user']['level'],
									"wearoff"=>"`7The Force shield around you disappears.",
									"damageshield"=>round(0.3+$session['user']['level']*0.03, 2),
									"schema"=>"module-specialtyjedi"
								)
							);
							break;
						case 5:
							apply_buff(
								'fs5',
								array(
									"startmsg"=>"`7You use the `#Force Absorb `7ability which decreases the damage you take.",
									"name"=>"`#Force Absorb",
									"rounds"=>$session['user']['level'],
									"defmod"=>round($session['user']['level']*0.2+1, 1),
									"badguyatkmod"=>round(0.95-$session['user']['level']*0.03, 2),
									"wearoff"=>"`7The Force is no longer absorbing the damage you take.",
									"schema"=>"module-specialtyjedi"
								)
							);
							break;
						}
					set_module_pref("uses", get_module_pref("uses") - $l);
				}else {
					apply_buff(
						'fs0',
						array(
							"startmsg"=>"You try to use the Force but you find that you're too tired to do this...",
							"rounds"=>1,
							"schema"=>"module-specialtyjedi"
						)
					);
				}
			}
			break;
		}
	return $args;
}
?>
