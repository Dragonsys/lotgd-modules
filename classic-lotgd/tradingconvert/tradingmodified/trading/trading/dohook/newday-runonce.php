<?php
	if (get_module_setting("changeprice")==0 || (is_module_active("cities")==0 && get_module_setting("changeprice")>1)){
		set_module_setting('foxprice',e_rand(1,5));
		set_module_setting('fishprice',e_rand(5,10));
		set_module_setting('wormsprice',e_rand(3,8));
		set_module_setting('batprice',e_rand(8,13));
		set_module_setting('newtprice',e_rand(10,15));
		set_module_setting('dogprice',e_rand(15,20));
		set_module_setting('frogprice',e_rand(13,18));
		set_module_setting('headsprice',e_rand(100,200));
		set_module_setting('wortprice',e_rand(20,60));
		set_module_setting('woolprice',e_rand(get_module_setting('lowwool'),get_module_setting('highwool')));
		set_module_setting('clothprice',e_rand(get_module_setting('lowcloth'),get_module_setting('highcloth')));
		set_module_setting('leatherprice',e_rand(get_module_setting('lowleather'),get_module_setting('highleather')));
		set_module_setting('foxavail',e_rand(1,20));
		set_module_setting('fishavail',e_rand(1,20));
		set_module_setting('wormsavail',e_rand(1,20));
		set_module_setting('batavail',e_rand(1,20));
		set_module_setting('newtavail',e_rand(1,20));
		set_module_setting('dogavail',e_rand(1,20));
		set_module_setting('frogavail',e_rand(1,20));
		set_module_setting('wortavail',e_rand(1,20));
		set_module_setting('headsavail',e_rand(1,20));
		set_module_setting('woolavail',e_rand(1,24));
		set_module_setting('clothavail',e_rand(1,24));
		set_module_setting('leatheravail',e_rand(1,24));
	}
	if (get_module_setting("runonce")) {
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefs=unserialize(get_module_pref('allprefs','trading',$row['acctid']));
			$allprefs['shop']="";
			$allprefs['today']=0;
			$allprefs['dailytrades']=get_module_setting('trades');
			set_module_pref('allprefs',serialize($allprefs),'trading',$row['acctid']);
		}
	}
?>