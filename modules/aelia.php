<?php
/**
	Modified by MarcTheSlayer
	01/07/09 - v1.3
	+ 1 Bug fix, added locations setting and small alterations.
*/
function aelia_getmoduleinfo() {
	$info = array(
		"name" => "Aelia's Gem Shop",
		"author" => "Aelia, minor update by Iori",
		"version" => "1.3",
		"category" => "Village",
		"download" => "http://dragonprime.net/index.php?topic=4833.0",
		"settings" => array(
			"aelialoc"=>"What is the Gem Shops location?,location|".getsetting('villagename', LOCATION_FIELDS),
			"allowed" => "Amount of site points allowed to be bought per DK, int|200",
			"rate" => "Number of Gems per donation point, int|2",
		),
		"prefs" => array(
			"thisdk" => "Amount of site points bought this DK, int|0",
			"totalbought" => "Total site points bought from the shop, int|0",
		),
	);
	return $info;
}
function aelia_install()
{
	module_addhook("village");
	module_addhook("dragonkill");
	return true;
}

function aelia_uninstall()
{
	return true;
}

function aelia_dohook($hookname, $args)
{
	if ($hookname == "village")
	{
		global $session;
		if ($session['user']['location'] == get_module_setting('aelialoc'))
		{
			tlschema($args['schemas']['marketnav']);
			addnav($args["marketnav"]);
			tlschema();
			addnav("A?Aelia's Gem Shoppe", "runmodule.php?module=aelia");
		}
	}
	else
	{
		clear_module_pref("thisdk");
	}

	return $args;
}

function aelia_run()
{
	global $session;

	page_header("Aelia's Gem Shoppe");

	$allowed = get_module_setting("allowed");
	$thisdk = get_module_pref("thisdk");
	$rate = get_module_setting("rate");

	$op = httpget('op');
	if ($op == "pay")
	{
		$amt = abs((int)httpget("amt"));
		$needed = $rate * $amt;
		if ($session['user']['gems'] < $needed)
		{
			output("`n`2Aelia looks at you sternly and says, \"`7You don't have enough gems!`2\"");
		}
		else
		{
			$session['user']['gems'] -= $needed;
			$session['user']['donation'] += $amt;
			debuglog("spent $needed gems to buy $amt donation points");
			$thisdk += $amt;
			increment_module_pref("thisdk", $amt);
			increment_module_pref("totalbought", $amt);
			output("`2You spend `%%s gems `2and buy `\$%s donation points`2!", $needed, $amt);
		}
	}
	else
	{
		output("`2This is Aelia's Gem Shop. Here, you can exchange gems for donation points at a rate of %s to 1.`nYou can purchase a maximum of %s donation points every Dragonkill, and you have already purchased %s %s this DK.`n", $rate, $allowed, (int)$thisdk, ($thisdk==1?'point':'points'));
	}

	addnav('Options');
	if ($thisdk + 10 <= $allowed) addnav(array("`2Pay`R %s `5Gems",(10 * $rate)), "runmodule.php?module=aelia&op=pay&amt=10");
	if ($thisdk + 100 <= $allowed) addnav(array("`2Pay`R %s `5Gems",(100 * $rate)), "runmodule.php?module=aelia&op=pay&amt=100");
	require_once("lib/villagenav.php");
	villagenav();

	page_footer();
}
?>