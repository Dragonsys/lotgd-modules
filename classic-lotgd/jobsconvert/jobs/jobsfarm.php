<?php
page_header("Large Farm");
output("`c`b`&Large Farm`0`b`c`n");
$allprefs=unserialize(get_module_pref('allprefs'));
if (get_module_setting("fire")==0 && $allprefs['lastworked'] < date("Y-m-d H:i:s",strtotime("-864000 seconds")) && $allprefs['job']==1){
	output("You have been fired for not showing up to work for too long!`n`n");
	if(get_module_setting("vacation")==1) output("Next time you should apply for vacation at the Job Services Office if you will be gone for a long time!`n`n"); 
	$allprefs['job']=0;
	$allprefs['jobexp']=$allprefs['jobexp']-15;
	if ($allprefs['jobexp']<0) $allprefs['jobexp']=0;
	set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(get_module_pref('allprefs'));
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		if ($allprefsj['job']==7 &&  get_module_pref("user_stat","jobs",$row['acctid'])==1){
			require_once("lib/systemmail.php");
			$subj = translate_inline(array("`2Delinquent Employee %s `2at the Farm",$session['user']['name']));
			$body = translate_inline(array("`&Dear %s`&,`n`nAs the manager of the Farm, I thought you should know that %s`& has been fired for failure to show up to work.`n`nSincerely,`nThe Foreman",$name,$session['user']['name']));
			systemmail($row['acctid'],$subj,$body);
		}
	}
}
if ($op == ""){
	output("This is a farm. On the farm, things like milk, meat, and vegetables are produced for use by the villagers.`n`n");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$new_array = array();
	while($row = db_fetch_assoc($res)){
		$array = unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
		if ($array['job']==1) $new_array[$row['name']] = $array['jobexp'];
	}
	$n=0;
	arsort($new_array);
	foreach($new_array AS $name => $value){
		$n=$n+1;
		if ($n==1) output("`7`cOn a Plaque it says:`n`bOur Top Employee: %s`0`c`b`n",$name);
	}
}
if ($allprefs['jobapp'] == 1) output("You wonder if you will get the job here that you applied for.`n");
else{
	if ($allprefs['job']==13) output("Due to your decision to quit your most recent job you will have to wait a day to get another job.");
	elseif ($allprefs['job'] < 1 && $allprefs['jobapp'] <> 1 && $op == "" && $allprefs['jobworked']==0){
		output("You see a sign on the outside of the barn that says 'Help Wanted'.  You realize that a job");
		output("would be a great way to earn some gold.  Good hard work can cleanse the soul.`n`n");
		addnav("Apply for a Job","runmodule.php?module=jobs&place=farm&op=apply");
	}elseif ($allprefs['job'] == 1){
		if ($allprefs['jobworked']==0 && $op == ""){
			output("You come back to the farm.  As you are employed here it would be good to work at least one shift if you intend to keep your job.`n");
			if ($session['user']['turns'] > 0) addnav("Work","runmodule.php?module=jobs&place=farm&op=work");
		}elseif (get_module_pref('jobworked')==1) output("You have already worked today, come back again tommorow.`n");
		addnav("Quit your job","runmodule.php?module=jobs&place=farm&op=quit");
	}elseif ($allprefs['job'] == 7){
		if ($allprefs['jobworked']==0 && $op == ""){
			output("You come back to the farm.  As you are a manager here it would be good to work at least one shift if you intend to keep your job.`n");
			if ($session['user']['turns'] > 0) addnav("Work","runmodule.php?module=jobs&place=farm&op=work");
		}elseif ($allprefs['jobworked']==1) output("You have already worked today, come back again tommorow.`n");
		addnav("Quit your job","runmodule.php?module=jobs&place=farm&op=quit");
	}elseif ($allprefs['job'] > 1 && get_module_pref('job') <> 7) output("You have fond memories of many a hard day working on the farm.  Hard work like that helped to build character and make you the successful person you are today.`n");
}	
if ($op == "quit"){
	output("Are you sure you want to quit your job?");
	addnav("Yes","runmodule.php?module=jobs&place=farm&op=yesquit");
	addnav("No","runmodule.php?module=jobs&place=farm");
	blocknav("runmodule.php?module=jobs&place=farm&op=quit");
	blocknav("runmodule.php?module=jobs&place=industrialpark");
	blocknav("village.php");
}
if ($op == "yesquit"){
	output("Your letter of resignation has been submitted, you no longer work here.");
	if ($allprefs['job']==1) {
		addnews("%s`7 quit their job at the farm today.",$session['user']['name']);
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==7){
				$name = $row['name'];
				$id = $row['acctid'];
				if (get_module_pref("user_stat","jobs",$id)==1) {
					require_once("lib/systemmail.php");
					$subj = translate_inline(array("`2Employee %s `2Quit the Farm",$session['user']['name']));
					$body = translate_inline(array("`&Dear %s`&,`n`nAs the manager at the Farm, I thought you should know that %s`& has quit the Farm.`n`nSincerely,`nThe Foreman",$name,$session['user']['name']));
					systemmail($id,$subj,$body);
				}
			}
		}
	}else addnews("%s`7 quit their job as farm manager today.",$session['user']['name']);
	$allprefs['job']=13;
	set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(get_module_pref('allprefs'));
	debuglog("quit their job at the Farm today.");
	blocknav("runmodule.php?module=jobs&place=farm&op=quit");
}
if ($op == "apply"){
	output("<big><big><big><span style=\"font-weight: bold;\">Job Application<br></span><small><small><small>",true);
	output("`n`7Name: %s`7.`n",$session['user']['name']);
	output("`7Postion Applied for: Farm Hand`n");
	output("<form action='runmodule.php?module=jobs&place=farm&op=applied' method='POST'>",true);
	output("<script language='JavaScript'>document.getElementById('bet').focus();</script>",true); 
	output("<p>Are you currently Employed? <input type=\"radio\" name='C1' value='2' checked>No",true);
	output("<input type='radio' name='C1' value='1'>Yes</p>",true);
	output("<p>Are you currently wanted for any crimes? <input type=\"radio\" name='C2' value='2' checked>No",true);
	output("<input type='radio' name='C2' value='1'>Yes</p>",true);
	output("<p>Please give a short reason why you would be qualified for this job: <input type=\"text\" name=\"T1\" size=\"37\"></p>",true);
	output("<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>",true);
	output("</form>",true);
	addnav("","runmodule.php?module=jobs&place=farm&op=applied");
}
if ($op == "applied"){
	if (get_module_setting("requireapp")==1){
		$allprefs['jobapp']=1;
		$mailmessage=$session['user']['name'];
		$mailmessage.=translate_inline(" has applied for a job at the `#Farm`0");
		if ($C1 == 1) $mailmessage.=translate_inline("`nThey are currently employed. ");
		else $mailmessage.=translate_inline("`nThey are NOT currently employed. ");
		if ($C2 == 1) $mailmessage.=translate_inline("``nThey say that they `4ARE`0 currently wanted for crimes against society. ");
		else $mailmessage.=translate_inline("`nThey say that they are currently NOT wanted for any crimes. ");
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
		output("Your application has been reviewed.  Congratulations! You now have a job at the Farm.");
		$allprefs['job']=1;
		$allprefs['jobapp']=0;
		$allprefs['dayssince']=0;
		$allprefs['jobworked']=0;
		$allprefs['lastworked']=date("Y-m-d H:i:s");
		set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(get_module_pref('allprefs'));
		addnews("%s got a job at the farm.",$session['user']['name']);
		addnav("Back to the Farm","runmodule.php?module=jobs&place=farm");
	}
}
if ($op == "work"){
	require_once("lib/showform.php");
	$shifts = httppost('shifts');
	if ($allprefs['vacation']>0){
		output("The foreman looks at the vacation log and notices that you're not supposed to be here.");
		output("`n`n`6'You need to go to Job Services and let them know that you're back from vacation if you want to work today.'");
	}elseif (is_module_active ("drinks") && get_module_pref('drunkeness','drinks')>65 && ($allprefs['job']==1 || $allprefs['job']==7)){
		$session['user']['experience']-=3;
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==7){
				$name = $row['name'];
				$id = $row['acctid'];
			}
		}
		//output("`n`n`n%s Drunkeness`n`n",get_module_pref("drunkeness","drinks"));
		output("`6The Foreman stops you...... \"How dare you show up to work in this condition!\"`n`n");
		if ($name <> "" &&  get_module_pref("user_stat","jobs",$id)==1 && $allprefs['job']==1) {
			require_once("lib/systemmail.php");
			output("\"Go sober up! I'm sending a letter to Manager %s`6 about this.\"",$name);
			$subj = translate_inline(array("Drunken Employee seen at the Farm"));
			$body = translate_inline(array("`&Dear %s`&,`n`nAs a manager at the Farm, I thought you should know that %s came to work drunk.  Please let them know that this is not appropriate.`n`nThank you,`nThe Foreman",$name,$session['user']['name']));
			systemmail($id,$subj,$body);
		}elseif ($allprefs['job']==7){
			output("\"You're the manager! You're supposed to be the model employee! You're fired!\"");
			$allprefs['jobexp']=7000;
			$allprefs['job']=0;
			set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(get_module_pref('allprefs'));
			addnews("%s`7 was fired from their job as farm manager today because of showing up to work drunk.",$session['user']['name']);
		}else output("\"Go sober up!\"");
	}else{
		if ($shifts < 1){
			rawoutput("<form action='runmodule.php?module=jobs&place=farm&op=work' method='post'>");
			$stuff = array(
				"shifts"=>"How many shifts (turns) would you like to work?,range,1,5,1|1",
			);
			$b = array(
				"shifts"=>1,
			);
			showform($stuff,$b,true);
			$b = translate_inline("Work");
			rawoutput("<input type='submit' class='button' value='$b'></form>");
			addnav("","runmodule.php?module=jobs&place=farm&op=work");
		}elseif ($shifts > $session['user']['turns']){
			output("You can only work %s shifts!",$session['user']['turns']);
			addnav("Continue","runmodule.php?module=jobs&place=farm&op=work");  
		}else{
			output("You put your time in and work for %s %s.`n",$shifts,translate_inline($shifts>1?"shifts":"shift"));
			if ($allprefs['job']==1){
				for ($i=1;$i<$shifts+1;$i++){
					output("`nShift %s: ",$i);
					switch(e_rand(1,17)){
						case 1:
							output("You clean pig pens.");
						break;
						case 2:
							output("You work feed pigs.");
						break;
						case 3:
							output("You work in the Wheat field.");
						break;
						case 4:
							output("You work in the Hops field.");
						break;
						case 5:
							output("You milk cows.");
						break;
						case 6:
							output("You clean cow stalls.");
						break;
						case 7:
							output("You clean the manure from the barn.");
						break;
						case 8:
							output("You make hay.");
						break;
						case 9:
							output("You work in the corn field.");
						break;
						case 10:
							output("You feed the cows.");
						break;
						case 11:
							output("You clean chicken coops.");
						break;
						case 12:
							output("You collect chicken eggs.");
						break;
						case 13:
							output("You feed the chickens.");
						break;
						case 14:
							output("You pluck chickens.");
						break;
						case 15:
							output("You butcher beef.");
						break;
						case 16:
							output("You butcher ham.");
						break;
						case 17:
							output("You pluck and butcher chickens.");
						break;
					}
				}
			}
			if ($shifts == 1) output("`n`n`)You hardly worked at all.");
			if ($shifts == 2) output("`n`n`0You worked for a little while, you will never be the top employee that way.");
			if ($shifts == 3) output("`n`n`&You worked a decent amount of time, keep up the good work.");
			if ($shifts == 4) output("`n`n`^You worked for quite a while!  You are a hard worker, keep it up!");
			if ($shifts == 5) output("`n`n`@You are a workhorse!  Keep it up and you will be moving on up!");
			$farmincpay=get_module_setting("farmincpay","jobs");
			//make the increase pay variable into a percentage
			$farmincpay1= $farmincpay/100 +1;
			//make the multiplier a variable based on the number of shifts
			$farmpay1= get_module_setting("farmpay1","jobs");
			$farmpay2= $farmpay1*$farmincpay1;
			$farmpay3= $farmpay1*$farmincpay1*$farmincpay1;
			$farmpay4= $farmpay1*$farmincpay1*$farmincpay1*$farmincpay1;
			$farmpay5= $farmpay1*$farmincpay1*$farmincpay1*$farmincpay1*$farmincpay1;
			//calculate the pay based on the number of shifts worked
			if ($shifts == 1) $paid = round($farmpay1);
			if ($shifts == 2) $paid = round($farmpay1 + $farmpay2);
			if ($shifts == 3) $paid = round($farmpay1 + $farmpay2 + $farmpay3);
			if ($shifts == 4) $paid = round($farmpay1 + $farmpay2 + $farmpay3 + $farmpay4);
			if ($shifts == 5) $paid = round($farmpay1 + $farmpay2 + $farmpay3 + $farmpay4 + $farmpay5);
			$session['user']['gold']+=$paid;
			//Pay manager
			if ($allprefs['job'] == 7){
				$mpay=get_module_setting("mfarmpay");
				$session['user']['gold']+=($shifts*$mpay);
				$paid+=round($shifts*$mpay);
			}
			output("`n`n`2You are paid `^%s gold`2 for working today.`n",$paid);
			$session['user']['turns']-=$shifts;
			$experience=((e_rand(10,60)*$shifts)+$session['user']['level'])/5;
			if ($allprefs['job']>5) $experience+=((e_rand(130,180)*$shifts)+$session['user']['level'])/5;
			$allprefs['jobexp']=$allprefs['jobexp']+$experience+$shifts;
			$allprefs['jobworked']=1;
			debuglog("Worked for $shifts turns at the Farm and received $paid gold and gained $experience Job Experience");
			if (is_module_active('odor')) increment_module_pref('odor',3,'odor');
			if (is_module_active('usechow')) increment_module_pref('hunger',$shifts,'usechow');
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(get_module_pref('allprefs'));
			increment_module_setting("farm",$shifts);
			if ($shifts>2){
				$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
				$res = db_query($sql);
				$new_array = array();
				while($row = db_fetch_assoc($res)){
					$array = unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
					if ($array['job']==1) $new_array[$row['name']] = $array['jobexp'];
				}
				$n=0;
				arsort($new_array);
				foreach($new_array AS $name => $value){
					$n=$n+1;
					if ($n==1 && $session['user']['name']==$name){
						output("`n`6You are the Top Employee! For working as hard as you did today you have `4Farmer Fury`6!");
						apply_buff('farmfury',array(
							"name"=>translate_inline("`4Farmer Fury"),
							"rounds"=>10,
							"wearoff"=>translate_inline("`4Your farmer's fury fades."),
							"atkmod"=>1.25,
							"roundmsg"=>translate_inline("`4You've got a farmer's fury going, your attack is amazing!."),
							"activate"=>"offense"
						));
						debuglog("gained the Farmer Fury Buff for being the best worker at the farm.");
					}
				}
			}
		}
	}
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsm=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsm['job']==7) output("`n`c`n`b`#Manager:`^`b %s`c",$row['name']);
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
$n=0;
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsj=unserialize(get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsj['job']==1){
		$n=$n+1;
		if ($n==1) output("`c`n`b`2Current Employees`b`n`c`2");
		if ($n>0) output_notl("`c- `^%s `2-`n`c",$row['name']);
	}
}
if (get_module_setting("industrialpark")==1) addnav("Return to Industrial Park","runmodule.php?module=jobs&place=industrialpark");
villagenav();
page_footer();
?>