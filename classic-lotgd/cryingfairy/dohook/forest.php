<?php
global $session;
	$allowed=0;
	if (get_module_pref("agreed")>=1 && get_module_pref("agreed")<=5){
		if(is_module_active("cities")){
			if ($session['user']['location'] == get_module_setting("fairyloc")) $allowed=1;
		}else $allowed=1;
	}
	if ($allowed==1){
		addnav("Fairy Lexa's Machine","runmodule.php?module=cryingfairy&op=enter");
	}
?>