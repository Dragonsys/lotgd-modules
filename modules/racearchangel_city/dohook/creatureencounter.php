<?php
if ($session['user']['race'] == $race)
{
	require_once("modules/racearchangel_city/func/checkcity.php");
//	racearchangel_city_checkcity();
	$loss = (100 - get_module_setting('goldloss')) / 100;
	$args['creaturegold'] = round($args['creaturegold'] * $loss, 0);
}
?>