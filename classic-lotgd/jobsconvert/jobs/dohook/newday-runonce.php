<?php
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$allprefs=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		//Fire Managers
		if ($allprefs['lastworked']<date("Y-m-d H:i:s",strtotime("-259200 seconds")) && $allprefs['job']>6){
			if ($allprefs['job']==7) $location=translate_inline("Farm");
			if ($allprefs['job']==8) $location=translate_inline("Mill");
			if ($allprefs['job']==9) $location=translate_inline("Textile Mill");
			if ($allprefs['job']==10) $location=translate_inline("Brewery");
			if ($allprefs['job']==11) $location=translate_inline("Foundry");
			if ($allprefs['job']==12) $location=translate_inline("Wood Shop");
			$allprefs['job']=0;
			$allprefs['jobexp']=7000;
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			require_once("lib/systemmail.php");
			$subj = translate_inline(array("Manager Termination at the %s",$location));
			$body = translate_inline(array("You have been fired from your job as manager at the %s for not showing up to work for too long!`n",$location));
			systemmail($row['acctid'],$subj,$body);
			set_module_pref('allprefs',serialize($allprefs),'jobs',$row['acctid']);
			addnews ("%s `^ was fired from Management at the %s for not showing up to work. That means there's a job opening!",$row['name'],$location);
		}
		$allprefs=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		if ($allprefs['job']==13) $allprefs['job']=0;
		//Increment vacation down per game day
		if ($allprefs['vacation']>0){
			$allprefs['vacation']=$allprefs['vacation']-1;
			$allprefs['lastworked']=date("Y-m-d H:i:s");
		}
		set_module_pref('allprefs',serialize($allprefs),'jobs',$row['acctid']);
	}
?>