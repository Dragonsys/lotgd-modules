<?php
function specialtysith_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Sith",
		"author" => "Pulni4kiya",
		"version" => "1.00",
		"category" => "Specialties",
		"description"=>"The specialty allows the use of the dark side of the Force for Siths.",
		"settings"=> array(
			"Specialty - Sith - Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|0",
			"cost"=>"How many points do you need before the specialty is available?,int|0",
			"stdk"=>"Do the skills stay after DK?,bool|0",
    ),
		"prefs" => array(
			"Specialty - Sith User Prefs,title",
			"skill"=>"Skill points in the Force,int|0",
			"uses"=>"Uses of the Force allowed,int|0",
		),
	);
	return $info;
}
function specialtysith_install(){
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
function specialtysith_uninstall(){
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='FS'";
	db_query($sql);
	return true;
}
function specialtysith_dohook($hookname,$args){
	global $session,$resline;
	$spec = "FS";
	$name = "Sith";
	$ccode = "`\$";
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
				$t1 = translate_inline("Using the dark side of the Force to harm innocent creatures/people.");
				$t2 = appoencode(translate_inline("$ccode$name`0"));
				rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				addnav("","newday.php?setspecialty=$spec$resline");
			}
			break;
		case "set-specialty":
			if($session['user']['specialty'] == $spec) {
				page_header($name);
				$session['user']['donationspent'] = $session['user']['donationspent'] - $cost;
				output("`)When you were young you spent a lot of time studying the Force. In time you develop great control over it and now you use it to do what you like. Although the things you like aren't all good and that led you to the dark side of the Force and you became a `\$Sith Lord`).");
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
			$args[$spec] = "specialtysith";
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
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Rage"), 1), 
				$script."op=fight&skill=$spec&l=1", true);
			}
			if ($uses > 1) {
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Grip"), 2),
				$script."op=fight&skill=$spec&l=2",true);
			}
			if ($uses > 3) {
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Drain"), 4),
				$script."op=fight&skill=$spec&l=4",true);
			}
			if ($uses > 4) {
				addnav(array("%s &#149; %s`7 (%s)`0",$ccode, translate_inline("Force Lightning"), 5), 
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
									"startmsg"=>"`7You use your anger to hit `^{badguy} `7more deadly.",
									"name"=>"`\$Force Rage",
									"rounds"=>10,
									"wearoff"=>"You aren't angry anymore.",
									"atkmod"=>round(1.3+$session['user']['level']/10, 2),
									"schema"=>"module-specialtysith"
								)
							);
							break;
						case 2:
							apply_buff(
								'fs2',
								array(
									"name"=>"`\$Force Grip",
									"rounds"=>5,
									"minioncount"=>1,
									"minbadguydamage"=>round($session['user']['level']/2,0),
									"maxbadguydamage"=>round($session['user']['level']*1.5,0)+3,
									"effectmsg"=>"`7You use `\$Force Grip `7on `^{badguy} `7doing `^{damage} `7damage.",
									"schema"=>"module-specialtysith"
								)
							);
							break;
						case 4:
							apply_buff(
								'fs4',
								array(
									"name"=>"`\$Force Drain",
									"rounds"=>3,
									"atkmod"=>round(1.3+$session['user']['level']/20, 2),
									"defmod"=>round(1.3+$session['user']['level']/20, 2),
									"lifetap"=>2.0,
									"roundmsg"=>"`7You go near `^{badguy} `7and drain its life.", 
									"schema"=>"module-specialtysith"
								)
							);
							break;
						case 5:
							apply_buff(
								'fs5',
								array(
									"name"=>"`\$Force Lightning",
									"rounds"=>3,
									"minioncount"=>1,
									"minbadguydamage"=>$session['user']['level']*3,
									"maxbadguydamage"=>round($session['user']['level']*5.5,0)+3,
									"effectmsg"=>"`7You cast a `\$Force Lightning `7on `^{badguy} `7which causes `^{damage} `7damage.",
									"schema"=>"module-specialtysith"
								)
							);
							break;
						}
					set_module_pref("uses", get_module_pref("uses") - $l);
				}else {
					apply_buff(
						'fs0',
						array(
							"startmsg"=>"You try to use the force on {badguy} but you find that you're too tired to do this...",
							"rounds"=>1,
							"schema"=>"module-specialtysith"
						)
					);
				}
			}
			break;
		}
	return $args;
}
?>
