<?php
	if (get_module_pref("agreed")==4 && get_module_pref("research")<9){
		addnav("Research Lexa's Machine","runmodule.php?module=cryingfairy&op=research");
	}
?>