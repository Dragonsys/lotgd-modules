<?php
if ($args['setting'] == "villagename" && $args['module'] == "racearchangel_city")
{
	if ($session['user']['location'] == $args['old']) $session['user']['location'] = $args['new'];
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='" . $args['new'] . "' WHERE location='" . $args['old'] . "'";
	db_query($sql);
	if (is_module_active("cities"))
	{
		$sql = "UPDATE " . db_prefix("module_userprefs") . " SET value='" . $args['new'] . "' WHERE modulename='cities'
		 AND setting='homecity'" . "AND value='" . $args['old'] . "'";
		db_query($sql);
	}
}
?>