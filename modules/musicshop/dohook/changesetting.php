<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == get_module_setting("musicshoploc")) {
			set_module_setting("musicshoploc", $args['new']);
		}
	}
?>