<?php
	if ($op==""){
		if (get_module_pref("agreed")==2 && (get_module_pref("jewel")==0)){
			addnav("Magic");
			addnav("Ask About Magic Jewels","runmodule.php?module=cryingfairy&op=jweapon");
		}
	}
?>