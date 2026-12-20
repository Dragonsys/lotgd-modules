<?php
if ($session['user']['race'] == $race)
{
	set_module_pref('permhptoday', 0);
	require_once("modules/racearchangel_city/func/checkcity.php");
	require_once("modules/alignment/func.php");
	$al 			= get_align();
	$maxtemphpbonus 	= get_module_setting('maxtemphpbonus') / 100;
	$permhpbonus		= get_module_setting('permhpbonus');
	$minaltemphp 		= get_module_setting('minaltemphp');
	$permhpchance 	= get_module_setting('permhpchance');
	$usefavorbonus 	= get_module_setting('usefavorbonus') / 100;
	if ($al < get_module_setting('minal') && get_module_setting('candemote'))
	{
		if (is_module_active('raceangel'))
		{
			$session['user']['race'] = "Angel";
			output("`nYou have not been good enough to be an Archangel. You have been demoted to an Angel!`n");
		}
		else
		{
			$session['user']['race'] = "Human";
			output("`nYou have not been good enough to be an Archangel. You have been demoted to a Human!`n");
		}
	}
	if (e_rand(1,100) <= get_module_setting("charmchance"))
	{
		output("`nYour holy demeanor makes you more charismatic. You gain %s charm point!`n", get_module_setting('charmgain'));
		$session['user']['charm'] += get_module_setting("charmgain");
	}
	if (get_module_setting('hasminion') == 1)
	{
		apply_buff("racialbenefit", array
		(
			"name"			=> "Cherub of Light",
			"minioncount"		=> 1,
			"minbadguydamage"	=> 0,
			"maxbadguydamage"	=> 2 + floor($session['user']['level'] / 2),
			"effectmsg"		=> "`#Your gaurdian cherub engulfs {badguy} in a shroud of holy light`# for `^{damage}`# damage.",
			"effectnodmgmsg"	=> "`#{badguy}`# evades the shroud of light!!",
			"allowinpvp"		=> 0,
			"allowintrain"	=> 0,
			"rounds"		=> -1,
			"schema"		=> "module-racearchangel_city",
		));
	}
	if ($al >= $minaltemphp)
	{
		if ($usefavorbonus <>0) $dpb = $session['user']['deathpower'] *= $usefavorbonus / 100;
		$percentrand = e_rand(1,100) / 1000 + $dpb;
		if ($percentrand > $maxtemphpbonus) $percentrand = $maxtemphpbonus;
		$archangel = round($session['user']['maxhitpoints'] * $percentrand);
		$session['user']['hitpoints'] += $archangel;
		if ($archangel < 2) $hplang = "point";
		else $hplang = "points";
		$hplang = translate_inline($hplang);
		if ($usefavor == 1)
			output
			(
				"`nBy being good and having %s favor with Ramius, you gain %s hit %s today.`n",
				 $session['user']['deathpower'], $archangel, $hplang
			);
		else output("`nYou gain %s hit %s today for being a good Angel.`n", $archangel, $hplang);
		set_module_pref('temphptoday', $archangel);
		if (get_module_setting('permhpallowed'))
		{
			if ($al >= get_module_setting('minalpermhp'))
			{
				$permhpchancerand = e_rand(1,100);
				if ($permhpchancerand <= $permhpchance)
				{
					$session['user']['maxhitpoints'] += $permhpbonus;
					$session['user']['hitpoints'] += $permhpbonus;
					if ($permhpbonus < 2) $hplang = "point";
					else $hplang = "points";
					$hplang = translate_inline($hplang);
					output("`nFor being extremely good, you receive %s maximum hit %s!`n", $permhpbonus, $hplang);
					set_module_pref('permhptoday', 1);
					set_module_pref('totalpermhp', get_module_pref('totalpermhp') + $permhpbonus);
					debuglog("received $permhpbonus hit $hplang for being an Archangel.");
				}
			}
		}
	}
	else output("`n`bYou are not good enough to get you Archangelic abilities today! You better be more good!`b`n");
}
?>