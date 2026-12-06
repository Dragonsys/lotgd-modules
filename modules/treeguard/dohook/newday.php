<?php
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['ftime']==1){
		$subj = sprintf("`^Orchard Notice from `!Elendir`^ about your Fence");
		$body = sprintf("`n`!Dear %s`!,`n`nUnfortunately your fence is no longer strong enough to protect your fruit tree.  Please stop by if you want to rebuild it.`n`nSincerely,`n`nElendir`n",$session['user']['name']);
		require_once("lib/systemmail.php"); 
		systemmail($session['user']['acctid'],$subj,$body);
		$allprefs['ftime']=0;
		set_module_pref('allprefs',serialize($allprefs));
	}
	if ($allprefs['tguard']==1){
		$subj = sprintf("`^Orchard Notice from `!Elendir`^ about your Guard");
		$body = sprintf("`n`!Dear %s`!,`n`nUnfortunately your guard is no longer protecting your fruit tree.  Please stop by if you want to hire another one.`n`nSincerely,`n`nElendir`n",$session['user']['name']);
		require_once("lib/systemmail.php"); 
		systemmail($session['user']['acctid'],$subj,$body);
		$allprefs['tguard']=0;
		set_module_pref('allprefs',serialize($allprefs));
	}
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['ftime']>1){
		$allprefs['ftime']=$allprefs['ftime']-1;
		set_module_pref('allprefs',serialize($allprefs));
	}
	if ($allprefs['tguard']>1){
		$allprefs['tguard']=$allprefs['tguard']-1;
		set_module_pref('allprefs',serialize($allprefs));
	}	
?>