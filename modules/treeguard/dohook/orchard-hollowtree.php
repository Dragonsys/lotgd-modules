<?php
	$allprefs=unserialize(get_module_pref('allprefs','orchard'));
	if (get_module_setting("version","orchard")==1 && $allprefs['tree']>0) addnav("Fruit Tree Protection","runmodule.php?module=treeguard&op=enter");
?>