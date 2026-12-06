<?php
$mailmessage=$_POST['mailmessage'];
$op3 = httpget('op3');
page_header("Jobs");
output("`c`b`&Job Applications`0`b`c`n`n");
if ($op == ""){
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$approve=translate_inline("Approve");
	$deny=translate_inline("Deny");
	$info=translate_inline("Information");
	rawoutput("<table border=0 cellpadding=3 cellspacing=1 bgcolor='#999999'>");
	rawoutput("<tr class='trhead'>");
	rawoutput("<td align=center>");
	output_notl($approve);
	rawoutput("</td><td align=center><center>");
	output_notl($deny);
	rawoutput("</center></td><td align=center><center>");
	output_notl($info);
	rawoutput("</center></td></tr>");
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$array = unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		$jobapp=$array['jobapp'];
		if ($jobapp>0){
			$j++;
			output("<tr class='".($j%2?"trlight":"trdark")."'>",true);
			$acctid=$row['acctid'];
			$reason=$array['reason'];
			output("`^<td><a href=\"runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$jobap\">`@Approve</a></td>",true);
			addnav("","runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$jobap");
			output("`^<td><a href=\"runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$jobap\">`\$Deny</a></td><td>",true);
			addnav("","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$jobap");
			output_notl("`^%s",$reason);
			output("</td></tr>",true);
			//addnav("","runmodule.php?module=jobs&place=super&op=process&op2=$acctid&op3=$jobapp");
		}
	}
	output("</table>",true);
}
if ($op == "process"){
	$acctid=$op2;
	addnav("`@Approve","runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$op3");
	addnav("`\$Deny","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$op3");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		if ($row['acctid'] == $acctid){
			output("`^<a href=\"runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$op3\">`@Approve</a> `0or",true);
			addnav("","runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$op3");
			output("`^<a href=\"runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$op3\">`\$Deny</a>`0 Job application for ".$row['name']."`7?",true);
			addnav("","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$op3");	
		}
	}
}

if ($op == "approve"){
	$acctid=$op2;
	$sql = "SELECT acctid,name,login FROM ".db_prefix("accounts")." WHERE acctid=".$acctid;
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$name=$row['name'];
	$login=$row['login'];
	$allprefs=unserialize(get_module_pref('allprefs','jobs',$acctid));
	$job=$allprefs['jobapp'];
	$filled=0;
	if ($op3 > 6){
		$sql2 = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res2 = db_query($sql);
		$row2 = db_fetch_assoc($res2);
		for ($i=0;$i<db_num_rows($res2);$i++){
			$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row2['acctid']));
			if ($allprefsj['job']==$op3) $filled=1;
		}
	}
	if ($filled== 0){
		if ($job==1 or $job==7) $jobt=translate_inline("farm");
		elseif ($job==2 or $job==8) $jobt=translate_inline("mill");
		elseif ($job==3 or $job==9) $jobt=translate_inline("textile mill");
		elseif ($job==4 or $job==10) $jobt=translate_inline("brewery");
		elseif ($job==5 or $job==11) $jobt=translate_inline("foundry");
		elseif ($job==6 or $job==12) $jobt=translate_inline("wood shop");
		$mailmessage=translate_inline(array("`7Congratulations %s`7! You may start your job at the %s immediately.",$name,$jobt));
		$allprefs=unserialize(get_module_pref('allprefs','jobs',$acctid));
		$allprefs['job']=$job;
		$allprefs['jobapp']=0;
		$allprefs['jobworked']=0;
		$allprefs['lastworked']=date("Y-m-d H:i:s");
		set_module_pref('allprefs',serialize($allprefs),'jobs',$acctid);
		require_once("lib/systemmail.php");
		systemmail($acctid,"`2Job Application Approved`2",$mailmessage);
		addnews_for_user($acctid,"%s `7 got a job at ",$name,$job);
		output("Job application for %s approved.`n",$name);
	}else{
		output("Management Job already filled!");
		$op = "deny";
		$op3="filled";
		$op2=$acctid;
	}
}
if ($op == "deny"){
	$acctid=$op2;
	if ($op3=="filled") $mailmessage=translate_inline("The management position for that facility is already filled.");
	if ($mailmessage==""){
		output("Please give a reason.`n");
		output("<form action='runmodule.php?module=jobs&place=super&op=deny&op2=$acctid' method='POST'><input name='mailmessage' id='mailmessage'><input type='submit' class='button' value='submit'></form>",true); 
		output("<script language='JavaScript'>document.getElementById('mailmessage').focus();</script>",true); 
		addnav("","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid");
	}else{
		$sql = "SELECT acctid,name,login FROM ".db_prefix("accounts")." WHERE acctid=".$acctid;
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$name=$row['name'];
		$allprefs=unserialize(get_module_pref('allprefs','jobs',$acctid));
		$allprefs['jobapp']=0;
		set_module_pref('allprefs',serialize($allprefs),'jobs',$acctid);
		require_once("lib/systemmail.php");
		systemmail($acctid,"`2Job Application Denied`2",$mailmessage);
		output("Job application for %s denied.`n",$name);
	}
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
$countapps=0;
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsc=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsc['jobapp']>0) $countapps=$countapps+1;
}
if ($countapps>0 && $op!="") addnav(array("Process More Job Applications `^(%s)",$countapps),"runmodule.php?module=jobs&place=super");
addnav("Return the the Grotto","superuser.php");
page_footer();
?>