<?php
	increment_module_setting("left",-1);
	$range=get_module_setting("involved");
	$victim=array("","Palace Guard","Tax Collector","Archbishop","Regent","Royal Cartographer");
	//Set up a new Mystery
	if (get_module_setting("left")<get_module_setting("between")*-1){
		//Reset the number of days for the mystery to run
		set_module_setting("left",get_module_setting("days"));
		$weap=e_rand(1,$range);
		$loc=e_rand(1,$range);
		$per=e_rand(1,$range);
		//Choose the weapon. location, assailant, and the viction
		set_module_setting("aweapon",$weap);
		set_module_setting("alocation",$loc);
		set_module_setting("aperson",$per);
		set_module_setting("who",e_rand(1,5));
		//Reset the first visit to the shop
		$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='start' and modulename='clues'";
		db_query($sql);
		//Reset the previous attempt to solve the mystery
		$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='solved' and modulename='clues'";
		db_query($sql);
		//Reset the number of clues that can be asked
		$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='asked' and modulename='clues'";
		db_query($sql);
		//Notifications
		$who=get_module_setting("who");
		//News
		if (get_module_setting("announce")==1 ||get_module_setting("announce")==4 ||get_module_setting("announce")==5 ||get_module_setting("announce")==7){
			addnews("`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c`b`@Oh No! The King's `%%s`@ has been assaulted. Report to Hoan's Detective Agency in %s to learn how to help solve the mystery!`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c",$victim[$who],get_module_setting("cluesloc"),true);
		}
		//YoM
		if (get_module_setting("announce")==2 ||get_module_setting("announce")==4 ||get_module_setting("announce")==6 ||get_module_setting("announce")==7){
			$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$id = $row['acctid'];
				$subj = sprintf("`^ASSAULT REPORTED! YOUR HELP NEEDED!!");
				$body = array("`^Dear Citizen:`n`nThere has been a terrible assault on the King's `%%s`^. Please report to Hoan's Detective Agency in %s to learn how to help solve the mystery.`n`nSincerely,`n`nThe King's Detective",$victim[$who],get_module_setting("cluesloc"));
				require_once("lib/systemmail.php");
				if (get_module_pref("user_yom","clues",$id)==1) systemmail($id,$subj,$body);
			}
		}
		//Scroll
		if (get_module_setting("announce")==3 ||get_module_setting("announce")==5 ||get_module_setting("announce")==6 ||get_module_setting("announce")==7){
			set_module_setting("scroll",1);
		}
	}else set_module_setting("scroll",0);
	if (get_module_setting("left")>0){
		//Pick which location has the "inside information" on the weapon
		set_module_setting("inloc",e_rand(1,$range));
		//Increment the ability to ask questions
		$sql = "update ".db_prefix("module_userprefs")." set value=value+1 where value<3 and setting='asked' and modulename='clues'";
		db_query($sql);
		//reset the number of turns for inside knowledge
		$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='turns' and modulename='clues'";
		db_query($sql);
	}elseif (get_module_setting("left")==0){
		//Chose the winner from successful players
		$sql1 = "SELECT name, acctid FROM ".db_prefix("accounts")." INNER JOIN ".db_prefix("module_userprefs")." ON acctid=userid WHERE modulename='clues' AND setting='solved' AND value=1 ORDER BY rand(".e_rand().") LIMIT 1";
		$res1 = db_query($sql1);
		$row1 = db_fetch_assoc($res1);
		$name1 = $row1['name'];
		$id1 = $row1['acctid'];
		if ($id1>0){
			set_module_setting("name",$name1);
			$token=get_module_setting("token");
			$gems=get_module_setting("gems");
			$gold=get_module_setting("gold");
			//Award the winner
			$sql2 = "UPDATE ". db_prefix("accounts") . " SET goldinbank=goldinbank+$gold WHERE acctid=$id1";
			db_query($sql2);
			$sql2 = "UPDATE ". db_prefix("accounts") . " SET gems=gems+$gems WHERE acctid=$id1";
			db_query($sql2);
			//Notify successful Players
			$sql3 = "SELECT name, acctid FROM ".db_prefix("accounts")." INNER JOIN ".db_prefix("module_userprefs")." ON acctid=userid WHERE modulename='clues' AND setting='solved' AND value=1";
			$result3 = db_query($sql3);
			for ($i=0;$i<db_num_rows($result3);$i++){
				$row3 = db_fetch_assoc($result3);
				$id3 = $row3['acctid'];
				$name3=$row3['name'];
				require_once("lib/systemmail.php");
				$subj = sprintf("You solved the case!");
				if ($id3==$id1){
					$body = sprintf("`^Dear %s`^,`n`nCongratulations! You were chosen from the successful detectives to receive the King's Reward of `5%s gems`^ and `b%s`b gold for solving the Assault of the King's Aide. Thank you for all your work!`n`nSincerely,`n`nThe King's Treasurer",$name3,$gems,$gold);
				}else{
					if ($token>0){
						//Award the Token Prize
						$body = sprintf("`^Dear %s`^,`n`nCongratulations! You were successful at solving the assault on the King's Aide.  Unfortunately, you were not chosen to receive the King's Grand Reward.  That honor has gone to `b%s`b`^. You have received `b%s gold`b for your help. The King thanks you for all your hard work.`n`nSincerely`n`nThe King's Treasurer",$name3,$name1,$token);
						$sql4 = "UPDATE ". db_prefix("accounts") . " SET goldinbank=goldinbank+$token WHERE acctid=$id3";
						db_query($sql4);
					}else{
						$body = sprintf("`^Dear %s`^,`n`nCongratulations! You were successful at solving the assault on the King's Aide.  Unfortunately, you were not chosen to receive the King's Reward.  That honor has gone to %s`^. The King thanks you for all your hard work.`n`nSincerely`n`nThe King's Treasurer",$name3,$name1);
					}
				}
				systemmail($id3,$subj,$body);
			}
			addnews("`@Congratulations to all that were successful in helping solve the mystery of the assault on the King's Aide.  `^%s`@ was the winner of the King's Reward!",$name1,true);
		}else{
			addnews("`@The Assault Mystery was solved by Detective Hoan. No other detectives were able to successfully solve the assault.");
		}
	}elseif(get_module_setting("left")==-1){
		//Reset the Settings
		set_module_setting("aweapon",0);
		set_module_setting("alocation",0);
		set_module_setting("aperson",0);
		set_module_setting("inloc",0);
		set_module_setting("who",0);
	}

?>