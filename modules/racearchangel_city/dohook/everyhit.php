<?php
if ($session['user']['race'] == $race)
{
	if (get_module_setting('canheal'))
	{
		$healchancerand = e_rand(1,200) - $session['user']['level'];
		if ($healchancerand <= 1)
		{
			if ($session['user']['hitpoints'] < $session['user']['maxhitpoints'] && $session['user']['race'] == $race
			 && $session['user']['hitpoints'] <> 0)
			{
				$healamount = round($session['user']['level'] * 2.5);
				$healrand = e_rand(2, $healamount);
				$session['user']['hitpoints'] += $healrand;
				output("`bYour Archangel powers heal you for %s hit points!`b`n`n", $healrand);
			}
		}
	}
}
?>