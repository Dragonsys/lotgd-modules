<?php
	if ($op=="" && get_module_pref("agreed")==2 && (get_module_pref("unicorn")==0|| get_module_pref("unicorn")==3)){
		addnav("Stranger");
		addnav("Talk to the Stranger","runmodule.php?module=cryingfairy&op=bunicorn");
		output("`n`&A strange man sees you contemplating spending your gold with `6Atrus`& and he tries to get your attention.");
	}
?>