<?php
require_once("modules/alignment/func.php");
$al = get_align();
if ($session['user']['dragonkills'] >= get_module_setting('mindk'))
{
	if (get_module_setting('cost') <= $session['user']['donation'] - $session['user']['donationspent'])
	{
		if ($al >= get_module_setting('minal'))
		{
			output
			(
				"In the glorious light as an <a href='newday.php?setrace=Archangel$resline'>`^%s`0</a>, you arise into existence
				 in %s. You have ascended into the benevolent light of goodness.`n`n", translate_inline($race),
				 get_module_setting('villagename'), true
			);
			addnav("Archangel", "newday.php?setrace=$race$resline");
			addnav("", "newday.php?setrace=$race$resline");
		}
	}
}
?>