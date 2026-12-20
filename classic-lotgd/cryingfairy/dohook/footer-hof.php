<?php
	if (get_module_pref("agreed")>0 || ($session['user']['superuser'] & SU_HIDE_FROM_LEADERBOARD)){
		addnav("Warrior Rankings");
		addnav("Lexa's Quest","runmodule.php?module=cryingfairy&op=hof");
	}
?>