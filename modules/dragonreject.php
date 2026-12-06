<?php
function dragonreject_getmoduleinfo()
{
	$info = array
	(
		"name"	=> "Dragon Reject",
		"version"	=> "1.0",
		"author"	=> "<a href='http://www.rpgee.com' target=_blank>`&RPGee.com</a>",
		"category"	=> "Forest Specials",
		"download"	=> "http://www.rpgee.com/lotgd/dragonreject.zip",
		"vertxtloc"	=> "http://www.rpgee.com/lotgd/",
		"settings"	=> array
		(
			"Dragon Reject - Settings, title",
			"maxuses"	=> "Number of attacks per system new day, int|10",
		),
		"prefs"	=> array
		(
			"Dragon Reject - User Settings, title",
			"uses"	=> "Number of attacks remaining,int|0",
			"has"		=> "Has a Dragon Reject?, bool|0",
		)
	);
	return $info;
}
function dragonreject_install()
{
	module_addeventhook("forest", "return 100;");
	module_addhook("newday-runonce");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	return true;
}
function dragonreject_uninstall(){return true;}
function dragonreject_dohook($hookname, $args)
{
	switch($hookname)
	{
		case "newday-runonce":
			$maxuses = get_module_setting('maxuses');
			$sql = "update ".db_prefix("module_userprefs")." set value=$maxuses where value<>0 and setting='uses'
			 and modulename='dragonreject'";
			db_query($sql);
			$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='has'
			 and modulename='dragonreject'";
			db_query($sql);
		break;
		case "fightnav-specialties":
			$uses = get_module_pref('uses');
			$script = $args['script'];
			if ($uses > 0)
			{
				addnav(array("`!Dragon Reject`0"), "");
				addnav("Reject Attack!", $script."op=fight&reject=1", true);
			}
		break;
		case "apply-specialties":
			global $session;
			$sul = $session['user']['level'];
			$reject = httpget('reject');
			if ($reject == 1)
			{
				$chance = e_rand(1,100);
				if ($chance > 0)  $result = 1;
				if ($chance > 45) $result = 2;
				if ($chance > 90) $result = 3;
				if ($chance > 95) $result = 4;
				if ($result == 1)
				{
					output
					(
						"As your Dragon Reject lunges forward, it mistakes a tree for your opponent.
						 Let's just say the Dragon's bit was worse than the bark.`n`n`b`^Dragon Reject
						 Missed!`0`b"
					);
					$reject = 0;
					increment_module_pref('uses', -1);
				}
				if ($result == 2)
				{
					apply_buff('reject1', array
					(
						"startmsg" 		=> "The mighty Dragon Reject squints and hits your foe.",
						"name"		=> "Dragon Reject Swipe",
						"rounds"		=> 1,
						"wearoff"		=> "",
						"minioncount"	=> 1,
						"effectmsg"		=> "{badguy} reels from {damage} points of swiping damage.",
						"minbadguydamage"	=> 5 * $sul,
						"maxbadguydamage"	=> 8 * $sul,
						"schema"		=> "dragonreject"
					));
					$reject = 0;
					increment_module_pref('uses', -1);
				}
				if ($result == 3)
				{
					apply_buff('reject2', array
					(
						"startmsg"		=> "A hint of flame reflects in the Dragon's spectacles. With a heavy
						 heave of lung, a horrible blast of fire is breathed forth!",
						"name"		=> "Dragon Reject Fire Breath",
						"rounds"		=> 1,
						"wearoff"		=> "",
						"minioncount"	=> 1,
						"effectmsg"		=> "`4{badguy} is smoked by the fiery blast for {damage} points of
						 damage!`0",
						"minbadguydamage"	=> 10 * $sul,
						"maxbadguydamage"	=> 16 * $sul,
						"schema"		=> "dragonreject"

					));
					$reject = 0;
					increment_module_pref('uses', -1);
				}
				if ($result == 4)
				{
					$uhp = $session['user']['hitpoints'];
					$hploss = round(e_rand(10,40) / 100 * $session['user']['maxhitpoints']);
					if ($uhp <= $hploss) $hploss = $uhp - ($uhp - 1);
					$session['user']['hitpoints'] = $uhp - $hploss;
					$reject = 0;
					increment_module_pref('uses', -1);
					output
					(
						"A hint of flame reflects in the Dragon's spectacles. With a heavy
						 heave of lung, a horrible blast of fire is breathed `b`4UPON YOU!!!`0`b 
						 `n`n`b`^You have lost %s hitpoints", $hploss
					);
				}
			}
		break;
	}
	return $args;
}
function dragonreject_runevent($type)
{
	switch ($type)
	{
		case forest:
			if (get_module_pref('has') && get_module_pref('uses') > 0)
			{
				output
				(
					"Your Dragon Reject squints toward the distance as if he senses a brethren,
					 but decides to stay with you."
				);
				addnav("Continue", "forest.php");
			}
			else
			{
				output
				(	"You suddenly draw your breath and freeze in place. The familiar scales of a dragon
					 is evident threw the thick undergrowth of the forest. Just as you're ready to draw your
					 weapon, its maw pushes aside the bushes.`n`nThe dragon tries to focus on you, but
					 is having a hard time. You notice that it wears a large pair of spectacles and has crossed
					 eyes. The poor thing wobbles through the foliage and falls upon it's side before you."
				);
				output("`n`nYou have gained a short sighted Dragon Reject!");
				set_module_pref('has', 1);
				set_module_pref('uses', get_module_setting('maxuses'));
				addnav("Continue", "forest.php");
			} 
		break;
	}
}
?>