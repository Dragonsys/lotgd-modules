<?php
	$allprefs=unserialize(get_module_pref('allprefs'));
	if (!get_module_setting("runonce")) {
		$allprefs['dailytrades']=get_module_setting('trades');
		$allprefs['today']=0;
		if (get_module_setting('singletown')==1) $allprefs['shop']="";
	}
	if (get_module_setting("changeprice")==1){
		$allprefs['foxprice']=e_rand(1,5);
		$allprefs['fishprice']=e_rand(5,10);
		$allprefs['wormsprice']=e_rand(3,8);
		$allprefs['batprice']=e_rand(8,13);
		$allprefs['newtprice']=e_rand(10,15);
		$allprefs['dogprice']=e_rand(15,20);
		$allprefs['frogprice']=e_rand(13,18);
		$allprefs['headsprice']=e_rand(100,200);
		$allprefs['wortprice']=e_rand(20,60);
		$allprefs['woolprice']=e_rand(get_module_setting('lowwool'),get_module_setting('highwool'));
		$allprefs['clothprice']=e_rand(get_module_setting('lowcloth'),get_module_setting('highcloth'));
		$allprefs['leatherprice']=e_rand(get_module_setting('lowleather'),get_module_setting('highleather'));
		$allprefs['foxavail']=e_rand(1,20);
		$allprefs['fishavail']=e_rand(1,20);
		$allprefs['wormsavail']=e_rand(1,20);
		$allprefs['batavail']=e_rand(1,20);
		$allprefs['newtavail']=e_rand(1,20);
		$allprefs['dogavail']=e_rand(1,20);
		$allprefs['frogavail']=e_rand(1,20);
		$allprefs['wortavail']=e_rand(1,20);
		$allprefs['headsavail']=e_rand(1,20);
		$allprefs['woolavail']=e_rand(1,24);
		$allprefs['clothavail']=e_rand(1,24);
		$allprefs['leatheravail']=e_rand(1,24);
	}
	set_module_pref('allprefs',serialize($allprefs));
?>