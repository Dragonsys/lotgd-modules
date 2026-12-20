<?php
page_header("The Wood Shop");
output("`c`b`&The Wood Shop`0`b`c`n");
$allprefs=unserialize(get_module_pref('allprefs'));
if (get_module_setting("fire")==0 && $allprefs['lastworked'] < date("Y-m-d H:i:s",strtotime("-259200 seconds")) && $allprefs['job']==6){
	output("You have been fired for not showing up to work for too long!`n`n");
	if(get_module_setting("vacation")==1) output("Next time you should apply for vacation at the Job Services Office if you will be gone for a long time!`n`n"); 
	$allprefs['job']=0;
	$allprefs['jobexp']=4500;
	$allprefs['ffspent']=0;
	$allprefs['type']=0;
	set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(get_module_pref('allprefs'));
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		if ($allprefsj['job']==12 &&  get_module_pref("user_stat","jobs",$row['acctid'])==1){
			require_once("lib/systemmail.php");
			$subj = translate_inline(array("`2Delinquent Employee %s `2at the Wood Shop",$session['user']['name']));
			$body = translate_inline(array("`&Dear %s`&,`n`nAs the manager at the Wood Shop, I thought you should know that %s`& has been fired for failure to show up to work.`n`nSincerely,`nThe Foreman",$name,$session['user']['name']));
			systemmail($row['acctid'],$subj,$body);
		}
	}
}
if ($op == ""){
	output("This is a wood shop. At a wood shop, custom chairs, tables, and beds are produced for use by the villagers in their homes.`n`n");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$new_array = array();
	while($row = db_fetch_assoc($res)){
		$array = unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		if ($array['job']==6) $new_array[$row['name']] = $array['jobexp'];
	}
	$n=0;
	arsort($new_array);
	foreach($new_array AS $name => $value){
		$n=$n+1;
		if ($n==1) output("`7`cOn a Plaque it says:`n`bOur Top Employee: %s`0`c`b`n",$name);
	}
}
if ($allprefs['jobapp'] == 6) output("You wonder if you will get the job here that you applied for.`n");
else{
	if ($allprefs['job']==13) output("Due to your decision to quit your most recent job you will have to wait a day to get another job.");
	elseif ($allprefs['job'] < 6 && $allprefs['jobapp'] <> 6 && $op == "" && $allprefs['jobworked']==0){
		output("You see a sign on the outside of the wood shop that says 'Help Wanted'. You realize that a job");
		output("would be a great way to earn some gold.  Good hard work can cleanse the soul. Besides what better place to work than a wood shop?`n`n");
		addnav("Apply for a Job","runmodule.php?module=jobs&place=wood&op=apply");
	}elseif ($allprefs['job'] == 6){
		if ($allprefs['jobworked']==0 && $op == ""){
			output("You come back to the wood shop.  As you are employed here it would be good to work at least one shift if you intend to keep your job.`n");
			if ($session['user']['turns'] > 0) addnav("Work","runmodule.php?module=jobs&place=wood&op=work");
		}elseif ($allprefs['jobworked']==1 && $op!=="finish") output("You have already worked today, come back again tommorow.`n");
		addnav("Quit your job","runmodule.php?module=jobs&place=wood&op=quit");
	}elseif ($allprefs['job'] == 12){
		if ($allprefs['jobworked']==0 && $op == ""){
			output("You come back to the wood shop.  As you are management here it would be good to work at least one shift if you intend to keep your job.`n");
			if ($session['user']['turns'] > 0) addnav("Work","runmodule.php?module=jobs&place=wood&op=work");
		}elseif ($allprefs['jobworked']==1) output("You have already worked today, come back again tommorow.`n");
		addnav("Quit your job","runmodule.php?module=jobs&place=wood&op=quit");
	}elseif ($allprefs['job'] > 6) output("You have fond memories of many a hard day working on the wood shop.  Hard work like that helped to build character and make you the successful person you are today.`n");
}
if ($op == "quit"){
	output("Are you sure you want to quit your job?");
	addnav("Yes","runmodule.php?module=jobs&place=wood&op=yesquit");
	addnav("No","runmodule.php?module=jobs&place=wood");
	blocknav("runmodule.php?module=jobs&place=industrialpark");
	blocknav("runmodule.php?module=jobs&place=wood&op=quit");
	blocknav("village.php");
}
if ($op == "yesquit"){
	output("Your letter of resignation has been submitted, you no longer work here.");
	if ($allprefs['job']==6) {
		addnews("%s`7 quit their job at the wood shop today.",$session['user']['name']);
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==12){
				$name = $row['name'];
				$id = $row['acctid'];
				if (get_module_pref("user_stat","jobs",$id)==1) {
					require_once("lib/systemmail.php");
					$subj = translate_inline(array("`2Employee %s `2Quit the Wood Shop",$session['user']['name']));
					$body = translate_inline(array("`&Dear %s`&,`n`nAs the manager at the Wood Shop, I thought you should know that %s`& has quit the Wood Shop.`n`nSincerely,`nThe Foreman",$name,$session['user']['name']));
					systemmail($id,$subj,$body);
				}
			}
		}
	}else addnews("%s`7 quit their job as wood shop manager today.",$session['user']['name']);
	$allprefs['job']=13;
	$allprefs['ffspent']=0;
	$allprefs['type']=0;
	debuglog("quit their job at the Wood Shop today.");
	set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(get_module_pref('allprefs'));
	blocknav("runmodule.php?module=jobs&place=wood&op=quit");
}
if ($op == "apply"){
	output("<big><big><big><span style=\"font-weight: bold;\">Job Application<br></span><small><small><small>",true);
	output("`n`7Name: %s`7.`n",$session['user']['name']);
	output("`7Postion Applied for: Wood Shop Worker`n");
	output("<form action='runmodule.php?module=jobs&place=wood&op=applied' method='POST'>",true);
	output("<script language='JavaScript'>document.getElementById('bet').focus();</script>",true); 
	output("<p>Are you currently Employed? <input type=\"radio\" name='C1' value='2' checked>No",true);
	output("<input type='radio' name='C1' value='1'>Yes</p>",true);
	output("<p>Are you currently wanted for any crimes? <input type=\"radio\" name='C2' value='2' checked>No",true);
	output("<input type='radio' name='C2' value='1'>Yes</p>",true);
	output("<p>Please give a short reason why you would be qualified for this job: <input type=\"text\" name=\"T1\" size=\"37\"></p>",true);
	output("<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>",true);
	output("</form>",true);
	addnav("","runmodule.php?module=jobs&place=wood&op=applied");
}
if ($op == "applied"){
	if ($allprefs['jobexp']>4500){
		if (get_module_setting("requireapp")==1){
			$allprefs['jobapp']=6;
			$mailmessage=$session['user']['name'];
			$mailmessage.=translate_inline(" has applied for a job at the `&Wood Shop`0");
			if ($C1 == 1) $mailmessage.=translate_inline("`nThey are currently employed. ");
			else $mailmessage.=translate_inline("`nThey are NOT currently employed. ");
			if ($C2 == 1) $mailmessage.=translate_inline("`nThey say that they `4ARE`0 currently wanted for crimes against society.");
			else $mailmessage.=translate_inline("`nThey say that they are currently NOT wanted for any crimes.");
			$mailmessage.=translate_inline("`nThey comment:`n");
			$mailmessage.=$T1;
			$mailmessage=stripslashes($mailmessage);
			$allprefs['reason']=$mailmessage;
			set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(get_module_pref('allprefs'));
			$sql = "SELECT acctid,value FROM ".db_prefix('module_userprefs')." LEFT JOIN ".db_prefix('accounts')." ON (acctid = userid) WHERE modulename='jobs' and setting='email' and value ='1'";
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				require_once("lib/systemmail.php");
				if ($row['value'] == 1 && get_module_pref("super","jobs",$row['acctid'])==1) systemmail($row['acctid'],translate_inline("`2Job Application`2"),$mailmessage);
			}
			output("Job application sent to Human Resources.");
		}else{
			output("Your application has been reviewed.  Congratulations! You now have a job at the Wood Shop.");
			$allprefs['job']=6;
			$allprefs['jobapp']=0;
			$allprefs['dayssince']=0;
			$allprefs['jobworked']=0;
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(get_module_pref('allprefs'));
			addnews("%s got a job at the Wood Shop.",$session['user']['name']);
			addnav("Back to the Wood Shop","runmodule.php?module=jobs&place=woodshop");
		}
	}else{
		output("`7The lady looks at your application and shakes her head.  She says \"I am sorry ");
		output("%s`7 but you do not have enough job experience to work here.  I ",$session['user']['name']);
		output("suggest you work at the foundry for a while and get more work experience.  We only ");
		output("hire the most experienced workers here.\"  You feel a little dejected but think maybe a little more ");
		output("job experience would be good.`n");
	}
}
if ($op == "custom"){
	output("Here are your options for custom furniture:`n`n");
	$fname=translate_inline("`bType of Furniture`b");
	$fturn=translate_inline("`bTurns to Complete`b");
	$fstone=translate_inline("`bStone Needed`b");
	$fwood=translate_inline("`bWood Needed`b");
	$fpgold=translate_inline("`bBonus Gold Pay`b");
	$fpgem=translate_inline("`bBonus Gem Pay`b");
	//table heading
	rawoutput("<table border='0' cellpadding='0'>");
	rawoutput("<tr class='trhead'><td>");
	output_notl($fname);
	rawoutput("</td><td><center>");
	output_notl($fturn);
	if (is_module_active("quarry")){
		rawoutput("</center></td><td><center>");
		output_notl($fstone);
	}
	if (is_module_active("lumberyard")){
		rawoutput("</center></td><td><center>");
		output_notl($fwood);
	}
	rawoutput("</center></td><td><center>");
	output_notl($fpgold);
	rawoutput("</center></td><td><center>");
	output_notl($fpgem);
	rawoutput("</center></td></tr>");
	addnav("Custom Work");
	for ($i=1;$i<7;$i++) {
		rawoutput("<tr class='trlight'><td>");
		rawoutput("<a href='runmodule.php?module=jobs&place=wood&op=choosef&custchoi=$i'>");
		addnav("","runmodule.php?module=jobs&place=wood&op=choosef&custchoi=$i");
		if ($i==1) $line=translate_inline("Standard Chair");
		elseif ($i==2) $line=translate_inline("Heirloom Chair");
		elseif ($i==3) $line=translate_inline("Standard Table");
		elseif ($i==4) $line=translate_inline("Heirloom Table");
		elseif ($i==5) $line=translate_inline("Standard Bed");
		elseif ($i==6) $line=translate_inline("Heirloom Bed");
		output("%s",$line);
		rawoutput("</td><td><center>");
		output_notl("%s",get_module_setting("cust".$i));
		if (is_module_active("quarry")){
			rawoutput("</center></td><td><center>");
			output_notl("`)%s",get_module_setting("cstone".$i));
		}
		if (is_module_active("lumberyard")){
			rawoutput("</center></td><td><center>");
			output_notl("`&%s",get_module_setting("cwood".$i));
		}
		rawoutput("</center></td><td><center>");
		output_notl("`^%s",get_module_setting("cgold".$i));
		rawoutput("</center></td><td><center>");
		output_notl("`%%s",get_module_setting("cgems".$i));
		rawoutput("</a></center></td></tr>");
		addnav(array("%s", $line),"runmodule.php?module=jobs&place=wood&op=choosef&custchoi=$i");
	}
	//End Table
	rawoutput("</table>");
	addnav("Other");
	addnav("Return to Wood Shop","runmodule.php?module=jobs&place=wood&op=work");
	blocknav("runmodule.php?module=jobs&place=wood&op=quit");
}
if ($op == "choosef"){
	$allprefs=unserialize(get_module_pref('allprefs'));
	$t = httpget('custchoi');
	$confirm= httpget('confirm');
	$tarray=translate_inline(array("Basic Furniture","Customized Standard Chair","Customized Heirloom-Quality Chair","Customized Standard Table","Customized Heirloom-Quality Table","Customized Standard Bed","Customized Heirloom-Quality Bed"));
	$allprefsl=unserialize(get_module_pref("allprefs","lumberyard"));
	$squares=$allprefsl["squares"];
	$allprefsq=unserialize(get_module_pref("allprefs","quarry"));
	$blocks=$allprefsq["blocks"];
	if ($blocks=="") $blocks=0;
	if ($squares=="") $squares=0;
	$costwood=get_module_setting("cwood".$t);
	$coststone=get_module_setting("cstone".$t);
	if ($costwood>$squares || $coststone>$blocks){
		//output("`n`ncostwood = %s`nsquares = %s`nCoststone=%s`nblocks=%s`n`n",$costwood,$squares,$coststone,$blocks);
		output("You will need to go to the ");
		if ($costwood>$squares) output("lumberyard to get some more wood");
		if ($costwood>$squares && $coststone>$blocks) output("and the");
		if ($coststone>$blocks) output("quarry to get some more stone");
		output("to make a %s.",$tarray[$t]);
	}elseif ($allprefs['cust'.$t]>0 && $confirm <> 1){
		output("You have finished a %s already. If you decide to make a new one, your old one will be replaced with this piece of furniture.",$tarray[$t]);
		output("`n`nWould you like to reconsider?");
		addnav("Make this Furniture","runmodule.php?module=jobs&place=wood&op=choosef&custchoi=$t&confirm=1");
		addnav("Choose Different Furniture","runmodule.php?module=jobs&place=wood&op=custom");
		blocknav("runmodule.php?module=jobs&place=wood&op=quit");
		blocknav("village.php");
		blocknav("runmodule.php?module=jobs&place=wood&op=work");
	}else{
		if ($costwood>0 || $coststone>0){
			output("You give");
			if ($costwood>0) {
				output("%s wood",$costwood);
				$allprefsl['squares']=$allprefsl['squares']-$costwood;
				set_module_pref('allprefs',serialize($allprefsl),'lumberyard');
				if ($coststone>0) output("and");
			}
			if ($coststone>0) {
				output("%s stone",$coststone);
				increment_module_pref("blocks",-$coststone,"quarry");
				$allprefsq['blocks']=$allprefsq['blocks']-$costwood;
				set_module_pref('allprefs',serialize($allprefsq),'quarry');
			}
			output("for the project.");
			debuglog("gave up $costwood wood and $coststone stone to start making furniture at the Wood Shop.");
		}
		output("You're ready to start working on your %s.",$tarray[$t]);
		$allprefs['type']=$t;
		$allprefs['ffspent']=0;
		set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(get_module_pref('allprefs'));
		if ($costwood>0 || $coststone>0) output("`n`nJust remember, if you get fired before you finish your %s, you will not be able to get back your materials from the Wood Shop.",$tarray[$t]);
	}
	addnav("Return to Wood Shop","runmodule.php?module=jobs&place=wood&op=work");
}
if ($op == "rules"){
	output("`6Working at the `qWood Shop`6 is different than working at other jobs.  Your job here is to make basic furniture for the furniture store at the dwellings.");
	output("`n`nIf you would like to take your job a step further, you can make `icustom furniture`i.  There are two levels of custom furniture:  `^Standard`6 and `%Heirloom`6 Quality.");
	if (is_module_active("quarry") || is_module_active("lumberyard")){
		output("In order to make the custom furniture you may need to provide materials such as");
		if (is_module_active("quarry")) output("`)stone`6 from the quarry");
		if (is_module_active("quarry") && is_module_active("lumberyard")) output("and");
		if (is_module_active("quarry")) output("`&wood`6 from the lumberyard");
		output("from your personal stock.");
	}
	output("`n`nOf course, you may name your custom furniture whatever you would like to name it. Other villagers will be able to purchase your furniture and place it in their dwellings.");
	output("Through this method, you can spread your name across the kingdom as a master artisan.");
	if ($allprefs['jobworked']==0) addnav("Return to Wood Shop","runmodule.php?module=jobs&place=wood&op=work");
}
if ($op == "finish"){
	$allprefs=unserialize(get_module_pref('allprefs'));
	$subop = httpget('subop');
	$submit1= httppost('submit1');
	$type=$allprefs['type'];
	$furn=array("","chair","chair","table","table","bed","bed");
	$dks=$session['user']['dragonkills'];
	$storename=get_module_setting("storename","furniture");
	$approve=get_module_setting("woodapprove");
	$tarray=translate_inline(array("Basic Furniture","Customized Standard Chair","Customized Heirloom-Quality Chair","Customized Standard Table","Customized Heirloom-Quality Table","Customized Standard Bed","Customized Heirloom-Quality Bed"));
	if ($submit1==""){
		output("`6You put the finishing touches on your `^%s`6. Now, you have the option of giving it a name.`n`nIf you would prefer to offer no name for your furniture, it will be known simply as a `^%s`6.`n`n",$tarray[$type],$tarray[$type]);
		if ($approve==1) output("Custom named furniture will have to be approved by the Quality Assurance Team before it will be available for sale in the %s`6.`n`n",$storename);
		if ((($type==1 || $type==2) && $dks<get_module_setting("dkenter","furniture")) || (($type==3 || $type==4) && $dks<get_module_setting("dktable","furniture")) ||(($type==5 || $type==6) && $dks<get_module_setting("dkbed","furniture"))) output("`\$*Note: You may not be able to purchase a %s at this time because you have not shown enough expertise against the `@Green Dragon`\$ yet.`n`n",$furn[$type]);
		addnav("Default Name","runmodule.php?module=jobs&place=wood&op=default");
		blocknav("runmodule.php?module=jobs&place=industrialpark");
		blocknav("runmodule.php?module=jobs&place=wood&op=quit");
		blocknav("village.php");
		$submit1 = translate_inline("Submit");
		rawoutput("<form action='runmodule.php?module=jobs&place=wood&op=finish&subop=submit1' method='POST'><input name='submit1' id='submit1'><input type='submit' class='button' value='$submit1'></form>");
		addnav("","runmodule.php?module=jobs&place=wood&op=finish&subop=submit1");	
	}else{
		$submit1=stripslashes($submit1);
		$allprefs['name'.$type]=$submit1;
		set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(get_module_pref('allprefs'));
		output("`6Your %s`6 will be available at the %s Store`6%s.`n`n",$submit1,$storename,translate_inline($approve==1?" pending approval":""));
		if ($approve==1){
			$sql = "SELECT acctid,value FROM ".db_prefix('module_userprefs')." LEFT JOIN ".db_prefix('accounts')." ON (acctid = userid) WHERE modulename='jobs' and setting='email' and value ='1'";
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$mailmessage=translate_inline(array("%s `6 has completed a piece of furniture and has named it %s`6. Please review the furniture for approval.",$session['user']['name'],$submit1));
				require_once("lib/systemmail.php");
				if ($row['value'] == 1 && get_module_pref("super","jobs",$row['acctid'])==1) systemmail($row['acctid'],translate_inline("`2Furniture Approval"),$mailmessage);
			}
			$allprefs['cust'.$type]=2;
			addnews("%s`6 completed a %s`6 which will be available in the %s`6 pending quality assurance review.",$session['user']['name'],$tarray[$type],$storename);
		}else{
			$allprefs['cust'.$type]=1;
			addnews("`6A new piece of furniture named %s`6 was completed by %s`6.  It is now available in the %s`6.",$submit1,$session['user']['name'],$storename);
			debuglog("completed a piece of furniture named $submit1 at the Wood Shop.");
			if ($approve==2){
				$sql = "SELECT acctid,value FROM ".db_prefix('module_userprefs')." LEFT JOIN ".db_prefix('accounts')." ON (acctid = userid) WHERE modulename='jobs' and setting='email' and value ='1'";
				$result = db_query($sql);
				for ($i=0;$i<db_num_rows($result);$i++){
					$row = db_fetch_assoc($result);
					$mailmessage=translate_inline(array("%s `6 has completed a piece of furniture and has named it:`n`n`0`c %s`c`6`nIf this is inappropriate please edit the user's allpref regarding this piece of furniture.",$session['user']['name'],$submit1));
					require_once("lib/systemmail.php");
					if ($row['value'] == 1 && get_module_pref("super","jobs",$row['acctid'])==1) systemmail($row['acctid'],translate_inline("`2Furniture Completion Notice"),$mailmessage);
				}
			}
		}
		$gold=get_module_setting("cgold".$type);
		$gems=get_module_setting("cgems".$type);
		if ($gold>0||$gems>0){
			output("`6You receive your bonus of");
			if ($gold>0) output("`^%s gold`6",$gold);
			if ($gold>0 && $gems>0) output("and");
			if ($gems>0) output("`%%s %s`6",$gems,translate_inline($gems>1?"gems":"gem"));
			$session['user']['gems']+=$gems;
			$session['user']['gold']+=$gold;
			debuglog("gained $gems gems and $gold gold by completing furniture at the Wood Shop");
			output("for completing your furniture.`n`n");
		}
		output("Congratulations!");
		$allprefs['ffspent']=0;
		$allprefs['type']=0;
		set_module_pref('allprefs',serialize($allprefs));
	}
}
if ($op == "default"){
	$storename=get_module_setting("storename","furniture");
	$allprefs=unserialize(get_module_pref('allprefs'));
	$type=$allprefs['type'];
	$tarray=translate_inline(array("Basic Furniture","Customized Standard Chair","Customized Heirloom-Quality Chair","Customized Standard Table","Customized Heirloom-Quality Table","Customized Standard Bed","Customized Heirloom-Quality Bed"));
	$allprefs['name'.$type]=$tarray[$type];
	addnews("%s`6 completed a %s`6 which is now available in the %s`6.",$session['user']['name'],$tarray[$type],$storename);
	$gold=get_module_setting("cgold".$type);
	$gems=get_module_setting("cgems".$type);
	$allprefs['cust'.$type]=1;
	if ($gold>0||$gems>0){
		output("`6You receive your bonus of");
		if ($gold>0) output("`^%s gold`6",$gold);
		if ($gold>0 && $gems>0) output("and");
		if ($gems>0) output_notl("`%%s %s`6",$gems,translate_inline($gems>1?"gems":"gem"));
		$session['user']['gems']+=$gems;
		$session['user']['gold']+=$gold;
		output("for completing your furniture.`n`n");
	}
	$allprefs['ffspent']=0;
	$allprefs['type']=0;
	set_module_pref('allprefs',serialize($allprefs));
}
if ($op == "work"){
	require_once("lib/showform.php");
	$shifts = httppost('shifts');
	$allprefs=unserialize(get_module_pref('allprefs'));
	$type=$allprefs['type'];
	$tarray=translate_inline(array("Basic Furniture","Customized Standard Chair","Customized Heirloom-Quality Chair","Customized Standard Table","Customized Heirloom-Quality Table","Customized Standard Bed","Customized Heirloom-Quality Bed"));
	if ($allprefs['vacation']>0){
		output("The foreman looks at the vacation log and notices that you're not supposed to be here.");
		output("`n`n`6'You need to go to Job Services and let them know that you're back from vacation if you want to work today.'");
	}elseif (is_module_active ("drinks") && get_module_pref('drunkeness','drinks')>65 && ($allprefs['job']==6 || $allprefs['job']==12)){
		$session['user']['experience']-=3;
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==12){
				$name = $row['name'];
				$id = $row['acctid'];
			}
		}
		output("`6The Foreman stops you...... \"How dare you show up to work in this condition!\"`n`n");
		if ($name <> "" &&  get_module_pref("user_stat","jobs",$id)==1 && $allprefs['job']==6) {
			require_once("lib/systemmail.php");
			output("\"Go sober up! I'm sending a letter to Manager %s`6 about this.\"",$name);
			$subj = translate_inline(array("Drunken Employee seen at the Wood Shop"));
			$body = translate_inline(array("`&Dear %s`&,`n`nAs the manager at the Wood Shop, I thought you should know that %s came to work drunk.  Please let them know that this is not appropriate.`n`nThank you,`nThe Foreman",$name,$session['user']['name']));
			systemmail($id,$subj,$body);
		}elseif ($allprefs['job']==12){
			output("\"You're the manager! You're supposed to be the model employee! You're fired!\"");
			$allprefs['jobexp']=7000;
			$allprefs['job']=0;
			$allprefs['ffspent']=0;
			$allprefs['type']=0;
			set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(get_module_pref('allprefs'));
			addnews("%s`7 was fired from their job as wood shop manager today because of showing up to work drunk.",$session['user']['name']);
		}else output("\"Go sober up!\"");
	}else{
		if ($shifts<1){
			if ($type==0){
				output("`6Working at the `&Wood Shop`6 is different than working at other jobs.  Your job here is to make basic furniture for the furniture store at the dwellings.");
				output("`n`nIf you would like to take your job a step further, you can make `icustom furniture`i.  There are two levels of custom furniture:  `^Standard`6 and `%Heirloom`6 Quality.");
				if (is_module_active("quarry") || is_module_active("lumberyard")){
					output("In order to make the custom furniture you may need to provide materials such as");
					if (is_module_active("quarry")) output("`)stone`6 from the quarry");
					if (is_module_active("quarry") && is_module_active("lumberyard")) output("and");
					if (is_module_active("quarry")) output("`&wood`6 from the lumberyard");
					output("from your personal stock.");
				}
				output("`n`nOf course, you may name your custom furniture whatever you would like to name it. Other villagers will be able to purchase your furniture and place it in their dwellings.");
				output("Through this method, you can spread your name across the kingdom as a master artisan.");
			}
			if ($type==0) $type="0";
			output("`6Currently, you are working on making %s `^%s`6.",translate_inline($type>0?"a":""),$tarray[$type]);
			$left=get_module_setting("cust".$type)-$allprefs['ffspent'];
			if ($type>0){
				if ($left<=0) {
					output("`6You recently finished your `^%s`6.  You will need to add the finishing touches to it.",$tarray[$type]);
					addnav("Finish Furniture","runmodule.php?module=jobs&place=wood&op=finish");
				}else output("You will need to work %s %s to finish your furniture.",$left,translate_inline($left>1?"turns":"turn"));
			}else{
				output("If you'd like to work on a custom piece of furniture, please make your choice as to what you would like to make.");
				addnav("Choose Custom Furniture","runmodule.php?module=jobs&place=wood&op=custom");
			}
			rawoutput("<form action='runmodule.php?module=jobs&place=wood&op=work' method='post'>");
			$stuff = array("shifts"=>"How many shifts (turns) would you like to work?,range,1,5,1|1",);
			if ($type>0 && $left==4) $stuff = array("shifts"=>"How many shifts (turns) would you like to work?,range,1,4,1|1",);
			elseif ($type>0 && $left==3) $stuff = array("shifts"=>"How many shifts (turns) would you like to work?,range,1,3,1|1",);
			elseif ($type>0 && $left==2) $stuff = array("shifts"=>"How many shifts (turns) would you like to work?,range,1,2,1|1",);
			elseif ($type>0 && $left==1) $stuff = array("shifts"=>"How many shifts (turns) would you like to work?,range,1,1,1|1",);
			$b = array(
				"shifts"=>1,
			);
			showform($stuff,$b,true);
			$b = translate_inline("Work");
			rawoutput("<input type='submit' class='button' value='$b'></form>");
			addnav("","runmodule.php?module=jobs&place=wood&op=work"); 
		}elseif ($shifts > $session['user']['turns']){
			output("You can only work %s %s!",$session['user']['turns'],translate_inline($session['user']['turns']>1?"shifts":"shift"));
			addnav("Continue","runmodule.php?module=jobs&place=wood&op=work");   
		}else{
			output("You put your time in and work for %s %s.`n",$shifts,translate_inline($shifts>1?"shifts":"shift"));
			if ($allprefs['job']==6){
				for ($i=1;$i<$shifts+1;$i++){
					output("`nShift %s: ",$i);
					$a=1;
					if (get_module_pref('drunkeness','drinks')>32 && e_rand(1,2)==2) $a=9;
					switch(e_rand($a,9)){
						case 1:
							output("You put wood in the lathe machine.");
						break;
						case 2:
							output("You sand the wood.");
						break;
						case 3:
							output("You sweep the floor.");
						break;
						case 4:
							output("You cut wood on the saw.");
						break;
						case 5:
							output("You clean up sawdust.");
						break;
						case 6:
							output("You assemble the furniture.");
						break;
						case 7:
							output("You apply stain to the wood.");
						break;
						case 8:
							if ($type>0 && is_module_active("quarry") && get_module_setting("cstone".$type)>0) output("You chisel the stone.");
							else output("You drill holes in the wood.");
						break;
						case 9:
							output("You slack off for a while.");
							$allprefs['jobexp']=$allprefs['jobexp']-4;
							set_module_pref('allprefs',serialize($allprefs));
							$allprefs=unserialize(get_module_pref('allprefs'));
						break;
					}
				}
			}
			if ($shifts == 1) output("`n`n`)You hardly worked at all.");
			elseif ($shifts == 2) output("`n`n`0You worked for a little while, you will never be the top employee that way.");
			elseif ($shifts == 3) output("`n`n`&You worked a decent amount of time, keep up the good work.");
			elseif ($shifts == 4) output("`n`n`^You worked for quite a while!  You are a hard worker, keep it up!");
			elseif ($shifts == 5) output("`n`n`@You are a workhorse!  Keep it up and you will be moving on up!");
			$woodincpay=get_module_setting("woodincpay","jobs");
			//make the increase pay variable into a percentage
			$woodincpay1= $woodincpay/100 +1;
			//make the multiplier a variable based on the number of shifts
			$woodpay1= get_module_setting("woodpay1","jobs");
			$woodpay2= $woodpay1*$woodincpay1;
			$woodpay3= $woodpay1*$woodincpay1*$woodincpay1;
			$woodpay4= $woodpay1*$woodincpay1*$woodincpay1*$woodincpay1;
			$woodpay5= $woodpay1*$woodincpay1*$woodincpay1*$woodincpay1*$woodincpay1;
			//calculate the pay based on the number of shifts worked
			if ($shifts == 1) $paid = round($woodpay1);
			if ($shifts == 2) $paid = round($woodpay1 + $woodpay2);
			if ($shifts == 3) $paid = round($woodpay1 + $woodpay2 + $woodpay3);
			if ($shifts == 4) $paid = round($woodpay1 + $woodpay2 + $woodpay3 + $woodpay4);
			if ($shifts == 5) $paid = round($woodpay1 + $woodpay2 + $woodpay3 + $woodpay4 + $woodpay5);
			$session['user']['gold']+=$paid;
			//Pay manager
			if ($allprefs['job'] == 12){
				$mpay=get_module_setting("mwoodpay");
				$session['user']['gold']+=round($shifts*$mpay);
				$paid+=round($shifts*$mpay);
			}
			output("`n`n`2You are paid `^%s gold`2 for working today.`n",$paid);
			$session['user']['turns']-=$shifts;
			$experience=((e_rand(130,180)*$shifts)+$session['user']['level'])/5;
			if ($allprefs['job']>6) $experience+=((e_rand(130,180)*$shifts)+$session['user']['level'])/5;
			$allprefs['jobexp']=$allprefs['jobexp']+$experience+$shifts*5;
			$allprefs['jobworked']=1;
			if (is_module_active('odor')) increment_module_pref('odor',2,'odor');
			if (is_module_active('usechow')) increment_module_pref('hunger',$shifts,'usechow');
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			set_module_pref('allprefs',serialize($allprefs));
			debuglog("Worked for $shifts turns at the Wood Shop and received $paid gold and gained $experience Job Experience");
			$allprefs=unserialize(get_module_pref('allprefs'));
			if ($type>0) {
				$allprefs['ffspent']=$allprefs['ffspent']+$shifts;
				$left=get_module_setting("cust".$type)-$allprefs['ffspent'];
				set_module_pref('allprefs',serialize($allprefs));
				$allprefs=unserialize(get_module_pref('allprefs'));
				if ($left<=0) {
					output("`n`6You recently finished your `^%s`6.  You will need to add the finishing touches to it.",$tarray[$type]);
					addnav("Finish Furniture","runmodule.php?module=jobs&place=wood&op=finish");
					blocknav("runmodule.php?module=jobs&place=industrialpark");
					blocknav("runmodule.php?module=jobs&place=wood&op=quit");
					blocknav("village.php");
				}
			}
			if ($shifts>4){
				$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
				$res = db_query($sql);
				$new_array = array();
				while($row = db_fetch_assoc($res)){
					$array = unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
					if ($array['job']==6) $new_array[$row['name']] = $array['jobexp'];
				}
				$n=0;
				arsort($new_array);
				foreach($new_array AS $name => $value){
					$n=$n+1;
					if ($n==1 && $session['user']['name']==$name){
						output("`n`n`6You are the Top Employee! For working as hard as you did today you have `4Craft Power`6!");
						apply_buff('craftpower',array(
							"name"=>translate_inline("`4Craft Power"),
							"rounds"=>35,
							"wearoff"=>translate_inline("`4Your craft power fades."),
							"atkmod"=>1.25,
							"roundmsg"=>translate_inline("`4You've got craft power going, your attack is amazing!."),
							"activate"=>"offense"
						));
						debuglog("gained the Craft Power Buff for being the best worker at the Wood Shop.");
					}
				}
			}
		}
	}
	if ($type>0 && $allprefs['jobworked']==0) addnav("Wood Shop Rules","runmodule.php?module=jobs&place=wood&op=rules");
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsm=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsm['job']==12) output("`n`c`n`b`#Manager:`^`b %s`c",$row['name']);
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
$n=0;
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsj['job']==6){
		$n=$n+1;
		if ($n==1) output("`c`n`b`2Current Employees`b`n`c`2");
		if ($n>0) output_notl("`c- `^%s `2-`n`c",$row['name']);
	}
}
if (get_module_setting("industrialpark")==1) addnav("Return to Industrial Park","runmodule.php?module=jobs&place=industrialpark");
villagenav();
page_footer();
?>