<?php
	if ($op=="bartender"){
		if (get_module_pref("agreed")==2 && (get_module_pref("salve")==1 ||get_module_pref("salve")==2)){
			addnav("Special Drinks");
			addnav("100% Alcohol","runmodule.php?module=cryingfairy&op=bsalve");
		}
	}
?>