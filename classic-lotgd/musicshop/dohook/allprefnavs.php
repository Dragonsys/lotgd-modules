<?php
	$id=httpget('userid');
	addnav("Village Modules");
	addnav("Amleine's Music Shop","runmodule.php?module=musicshop&op=superuser&subop=edit&userid=$id");
?>