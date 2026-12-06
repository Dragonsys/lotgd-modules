<?php
$city = get_module_setting('villagename');
if ($session['user']['race'] == $race && is_module_active('cities'))
	if (get_module_pref('homecity', 'cities') != $city)
		set_module_pref('homecity', $city, 'cities');
?>