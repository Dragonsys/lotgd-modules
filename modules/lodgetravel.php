<?php
function lodgetravel_getmoduleinfo ()
{
	$info = array (
		"name"=>"Buy travel",
		"author"=>"`%Simon Welsh",
		"vertxtloc"=>"http://simon.geek.nz/",
		"download"=>"http://simon.geek.nz/logd/kickmes_modules/lodgetravel.php",
		"version"=>"1.0.0", "category"=>"Lodge",
		"settings"=>array (
			"Buy travel settings,title",
			"cost"=>"How much points does each purchase cost?,int|10",
			"amountmin"=>"The min amount of extra travel they get,int|1",
			"amountmax"=>"The max amount of extra travel they get,int|2",
		),
		"prefs"=>array (
			"bought"=>"How much turns have been bought?,int|0"
		),
		"requires"=>array (
			"cities"=>"1.0|Eric Stevens, core_download"
		),
	);
	return $info;
} 
function lodgetravel_install ()
{
	debug("Installing module.");
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook_priority("newday");
	return true;
} 
function lodgetravel_uninstall ()
{
	debug("Uninstalling module.");
	return true;
} 
function lodgetravel_dohook ($hookname, $args)
{
	$cost = get_module_setting("cost");
	switch ($hookname)
	{
		case "pointsdesc":
			$args['count'] ++;
			$format = $args['format'];
			$str = translate("Extra travel will cost %d point%s");
			$str = sprintf($str, $cost, ($cost == 1 ? "" : "s"));
			output($format, $str, true);
			break;
		case "lodge":
			addnav(array ("Extra travel (%d points)", $cost), "runmodule.php?module=lodgetravel&op=buy");
			break;
		case "newday":
			$bought = get_module_pref("bought");
			$min = get_module_setting("amountmin");
			$max = get_module_setting("amountmax");
			$add = 0;
			for ($i = 0; $i < $bought; $i ++)
			{
				$add += e_rand($min, $max);
			} 
			increment_module_pref("turns", 0 - $add, "cities");
			output("As a result of purchases, you gain an extra %d turn%s", $add, $add == 1 ? "" : "s");
			break;
	} 
	return $args;
} 
function lodgetravel_run ()
{
	$op = httpget("op");
	$cost = get_module_setting("cost");
	page_header("Hunter's Lodge");
	if ($op == "buy")
	{
		output("`7J. C. Petersen turns to you. \"`&Extra travel costs %s points,`7\" he says.  \"`&Will this suit you?`7\"`n`n", $cost);
		addnav("Confirm Travel Purchase");
		addnav("Yes", "runmodule.php?module=lodgetravel&op=confirm");
		addnav("No", "lodge.php");
	}  elseif ($op == "confirm")
	{
		global $session;
		addnav("L?Return to the Lodge", "lodge.php");
		$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
		if ($pointsavailable >= $cost)
		{
			output("`7J. C. Petersen hands you a pair of shoes. \"`&These shoes will ease the walk between towns, letting you travel more.`7\"");
			increment_module_pref("bought",1);
			$session['user']['donationspent'] += $cost;
		} else
		{
			output("`7J. C. Petersen looks down his nose at you. \"`&I'm sorry, but you do not have the %s points required.  Please return when you do and I'll be happy to do business with you.`7\"", $cost);
		} 
	}
	page_footer();
} 
?>