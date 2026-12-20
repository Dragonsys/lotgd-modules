<?php
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['purchased']==1){
		$allprefs['hearprice']=0;
		$allprefs['purchased']=0;
		$allprefs['weaponbuy']=0;
		$allprefs['practice']=0;
		set_module_pref('allprefs',serialize($allprefs));
	}
?>