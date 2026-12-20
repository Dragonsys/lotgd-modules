<?php
function racearchangel_city_getmoduleinfo()
{
	require("modules/racearchangel_city/getmoduleinfo.php");
	return $info;
}
function racearchangel_city_install()
{
	require_once("modules/racearchangel_city/install.php");
	return true;
}
function racearchangel_city_uninstall()
{
	require_once("modules/racearchangel_city/uninstall.php");
	return true;
}
function racearchangel_city_dohook($hookname, $args)
{
	global $session, $resline;
	$race = "Archangel";
	require_once("modules/racearchangel_city/dohook/$hookname.php");
	return $args;
}
function racearchangel_city_run(){}
?>