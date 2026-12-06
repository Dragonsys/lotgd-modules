<?php
	global $playermount;
	$mid=$playermount['mountid'];
	if (get_module_pref('eggage') <> 0){
		$mname=$playermount['mountname'];
		for ($i=1;$i<=10;$i++) {
			$id1=get_module_setting($i."id1");
			$id2=get_module_setting($i."id2");
			$id3=get_module_setting($i."id3");
			$id4=get_module_setting($i."id4");
			$id5=get_module_setting($i."id5");
			$id6=get_module_setting($i."id6");
			$id7=get_module_setting($i."id7");
			$id8=get_module_setting($i."id8");
			$id9=get_module_setting($i."id9");
			if ($mid == $id1 || $mid == $id2 || $mid == $id3 || $mid == $id4 || $mid == $id5 || $mid == $id6 || $mid == $id7 || $mid == $id8 || $mid == $id9){
				increment_module_pref('eggage',1);
				output("`n`n`#Your %s ages once again.`n",$mname);
			}
		}
	}
	$eggage=get_module_pref("eggage");
	if ($eggage==0 && ($mid=get_module_setting('1id1')||$mid=get_module_setting('1id2')||$mid=get_module_setting('1id3')||$mid=get_module_setting('1id4')||$mid=get_module_setting('1id5')||$mid=get_module_setting('1id6')||$mid=get_module_setting('1id7')||$mid=get_module_setting('1id8')||$mid=get_module_setting('1id9'))){
		set_module_pref("eggage",1);
		if ($playermount['mountcategory']=="Dragons") output("`n`n`#Your Dragon Egg turns one!`n");
		else output("`n`n`#Your Mount turns one!`n");
		$eggage=1;
	}
	for ($i=1;$i<=9;$i++) {
		$dks1=get_module_setting("1dks".$i);
		$dks2=get_module_setting("2dks".$i);
		$dks3=get_module_setting("3dks".$i);
		$dks4=get_module_setting("4dks".$i);
		$dks5=get_module_setting("5dks".$i);
		$dks6=get_module_setting("6dks".$i);
 		$dks7=get_module_setting("7dks".$i);
		$dks8=get_module_setting("8dks".$i);
		$dks9=get_module_setting("9dks".$i);
		$dks10=get_module_setting("10dks".$i);
		//output("`n`nEggage= %s, dk totals= %s, mountid = %s, mount setting = %s`n`n",$eggage,$dks1+$dks2+$dks3+$dks4+$dks5+$dks6+$dks7+$dks8+$dks9+$dks10,$mid,get_module_setting('10id'.$i));
		if ($eggage >= ($dks1+$dks2+$dks3+$dks4+$dks5+$dks6+$dks7+$dks8+$dks9+$dks10) && $mid==get_module_setting('10id'.$i)){
			//Check to see if your mount retires
			$chance=e_rand(1,100);
			output("`n`nThis is Chance: %s`n`n",$chance);
			if ($chance<=get_module_setting("death".$i)){
				if (get_module_setting("yom")==1){
					require_once("lib/systemmail.php");
					$subj = sprintf("`@Retirement of your Mount");
					$body = sprintf("`b`\$It is with great sadness that your %s has aged beyond its abilities to fight battles and can no longer help you.  You decide to allow your precious mount an honorable retirement.`n`n`@With a deeply heartfelt hug, you say good-bye to your %s.`b`0",$playermount['mountname'],$playermount['mountname']);
					systemmail($session['user']['acctid'],$subj,$body);
				}
				output("`b`\$It is with great sadness that your %s has aged beyond its abilities to fight battles and can no longer help you.  You decide to allow your precious mount an honorable retirement.`n`n",$playermount['mountname']);
				output("`@With a deeply heartfelt hug, you say good-bye to your %s.`b`0",$playermount['mountname']);
				$session['user']['hashorse']="";
			}
		}elseif ($eggage >= ($dks1+$dks2+$dks3+$dks4+$dks5+$dks6+$dks7+$dks8+$dks9) && $mid==get_module_setting('9id'.$i)){
			//let's make him Celestial
			$session['user']['hashorse']=get_module_setting('10id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is fully matured!");
			else output("Your Mount is fully matured!");
		}elseif ($eggage >= ($dks1+$dks2+$dks3+$dks4+$dks5+$dks6+$dks7+$dks8) && $mid==get_module_setting('8id'.$i)){
			//let's make him Immortal
			$session['user']['hashorse']=get_module_setting('9id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= ($dks1+$dks2+$dks3+$dks4+$dks5+$dks6+$dks7) && $mid==get_module_setting('7id'.$i)){
			//let's make him Mature
			$session['user']['hashorse']=get_module_setting('8id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= ($dks1+$dks2+$dks3+$dks4+$dks5+$dks6) && $mid==get_module_setting('6id'.$i)){
			//let's make him an Adult
			$session['user']['hashorse']=get_module_setting('7id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= ($dks1+$dks2+$dks3+$dks4+$dks5) && $mid==get_module_setting('5id'.$i)){
			//let's make him an Adolescent
			$session['user']['hashorse']=get_module_setting('6id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= ($dks1+$dks2+$dks3+$dks4) && $mid==get_module_setting('4id'.$i)){
			//let's make him a Juvenile
			$session['user']['hashorse']=get_module_setting('5id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= ($dks1+$dks2+$dks3) && $mid==get_module_setting('3id'.$i)){
			//let's make him Young
			$session['user']['hashorse']=get_module_setting('4id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= ($dks1+$dks2) && $mid==get_module_setting('2id'.$i)){
			//let's make him a Baby
			$session['user']['hashorse']=get_module_setting('3id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Dragon is now more mature!");
			else output("Your Mount is now more mature!");
		}elseif ($eggage >= $dks1 && $mid==get_module_setting('1id'.$i)){
			//let's hatch the egg and make him a hatchling
			$session['user']['hashorse']=get_module_setting('2id'.$i);
			if ($playermount['mountcategory']=="Dragons") output("Your Egg has hatched!");
			else output("Your Mount is now more mature!");
		}
	}
?>