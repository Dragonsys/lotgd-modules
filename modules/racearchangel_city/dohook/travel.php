<?php
$capital = getsetting("villagename", LOCATION_FIELDS);
$city = get_module_setting('villagename');
if ($session['user']['location'] == $capital)
{
	addnav("Safer Travel");
	addnav(substr($city,0,1)."?Go to $city", "runmodule.php?module=cities&op=travel&city=$city");
}
elseif ($session['user']['location'] != $city)
{
	addnav("More Dangerous Travel");
	addnav(substr($city,0,1)."?Go to $city", "runmodule.php?module=cities&op=travel&city=$city&d=1");
}
if ($session['user']['superuser'] & SU_EDIT_USERS)
{
	addnav("Superuser");
	addnav("Go to $city", "runmodule.php?module=cities&op=travel&city=$city&su=1");
}
?>