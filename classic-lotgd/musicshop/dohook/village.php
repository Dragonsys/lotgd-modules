<?php
	if ($session['user']['location'] == get_module_setting("musicshoploc")) {
		tlschema($args['schemas']['marketnav']);
		addnav($args['marketnav']);
		tlschema();
		addnav("Amleine's Music Shop","runmodule.php?module=musicshop&op=music");
	}
?>