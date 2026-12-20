<?php
	if ($session['user']['superuser'] & SU_EDIT_USERS){
		$id=httpget('userid');
		addnav("Village Modules");
		addnav("Tree Guard","runmodule.php?module=treeguard&op=superuser&subop=edit&userid=$id");
	}
?>