<?php
	if ($op==""){
		if (get_module_pref("agreed")==2 && get_module_pref("salve")<5){
			addnav("Healing Salves");
			addnav("Anesethetic Salves","runmodule.php?module=cryingfairy&op=asalve");
		}
	}
?>