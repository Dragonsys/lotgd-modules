<?php
	$id=httpget('userid');
	addnav("Village Modules");
	addnav("Trading","runmodule.php?module=trading&op=superuser&subop=edit&userid=$id");
?>