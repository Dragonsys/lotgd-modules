<?php
$city = get_module_setting('villagename'); 
if ($session['user']['race'] == $race)
{
	output
	(
		"`^As an Archangel, you feel the powers of light, coursing in your veins.`nYou will get your powers when you
		 are Good!"
	);
	$session['user']['donationspent'] += get_module_setting('cost');
	if (is_module_active("cities"))
	{
		if ($session['user']['dragonkills'] == 0 && $session['user']['age'] == 0)
			set_module_setting("newest-$city", $session['user']['acctid'], "cities");
		set_module_pref("homecity", $city, "cities");
		$session['user']['location'] = $city;
	}
}
?>