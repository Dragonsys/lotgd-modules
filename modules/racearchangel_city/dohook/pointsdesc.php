<?php
$mindk = get_module_setting('mindk');
$cost = get_module_setting('cost');
if ($mindk > 0 || $cost > 0)
{
	$args['count'] ++;
	$format = $args['format'];
	$str = translate("The Archangel Race is availiable upon reaching %s Dragon Kills and %s Donation points.");
	$str = sprintf($str, $mindk, $cost);
	output($format, $str, true);
}
?>