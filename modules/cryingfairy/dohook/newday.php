<?php
	if (get_module_pref("encounter")==1) set_module_pref("encounter",0);
	if (get_module_pref("sand")%2==1 && get_module_pref("sand")>0 && get_module_pref("sand")<8) increment_module_pref("sand",1);
	if (get_module_pref("unicorn")==2) set_module_pref("unicorn",3);
	if (get_module_pref("agreed")==5 && get_module_pref("wait")<get_module_setting("wait")) increment_module_pref("wait",1);
	if (get_module_pref("turnstoday")>0) set_module_pref("turnstoday",0);
	if (get_module_pref("salve")==3) set_module_pref("salve",2);
	if (get_module_pref("researched")==1) set_module_pref("researched",0);
?>