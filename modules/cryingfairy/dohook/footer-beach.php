<?php
	if ($op==""){
		if (get_module_pref("agreed")==2 && get_module_pref("sand")<=8){
			addnav("At the Beach");
			addnav("Collect Sand","runmodule.php?module=cryingfairy&op=sbeach");
		}
	}
?>