<?php
	$id=httpget('userid');
	addnav("Village Modules");
	addnav("Jobs Plus","runmodule.php?module=jobs&op=superuser&subop=edit&userid=$id");
?>