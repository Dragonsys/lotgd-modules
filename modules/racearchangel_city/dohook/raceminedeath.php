<?php
if ($session['user']['race'] == $race)
{
	$args['chance']	= get_module_setting('minedeathchance');
	$args['racesave']	= "Fortunately your Archangel skill let you escape unscathed.`n";
	$args['schema' ]	= "module-racearchangel_city";
}
?>