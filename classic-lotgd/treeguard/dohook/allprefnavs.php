<?php
	$id=httpget('userid');
	addnav("Village Modules");
	addnav("Tree Guard","runmodule.php?module=treeguard&op=superuser&subop=edit&userid=$id");
?>