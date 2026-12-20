<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == get_module_setting("chapelloc")) {
			set_module_setting("chapelloc", $args['new']);
		}
	}
	if ($args['setting'] == "oc" && $args['module']=='marriage') {
		if ($args['new']==1&&!is_module_active('oldchurch')) {
			$args['new']=0;
			set_module_setting('oc',0);
			output_notl("`n`c`b`QMarriage Module - Old Church is not installed`0`b`c");
		}
	}
?>