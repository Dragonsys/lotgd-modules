<?php
function ruinworld1_range(){
	global $session;
	$id = httpget('id');
	$allprefs=unserialize(get_module_pref('allprefs'));
	$turns=$allprefs['turns'];
	$weapon=$session['user']['weapon'];
	$weaponbuy=$allprefs['weaponbuy'];
	$allowp=get_module_setting("allowp");
	$hofweapon="hof".$weaponbuy;
	output("`@You step back and look at the target with `Q%s holes`@ in it.",$turns);
	output("`n`nA burly man shooting next to you leans over.`^");
	if ($allowp==1)  addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");
	if ($turns<=1) output("'Well now, that's some mighty fine shooting.'");
	elseif ($turns<5) output("'Nice job.  You handle your %s`^ pretty well.'",$weapon);
	elseif ($turns<10) output("'Well, you aren't the best, but I'd say you did reasonably well.'");
	elseif ($turns<20) output("'Yeah, not bad, but you should be glad the target isn't firing back at you.'");
	elseif ($turns<30) output("'Hmmm.  Maybe you need a bigger target.  Or a LOT more practice.'");
	else output("'I think there's a barn over on the other wall. Maybe you should try shooting that.'");
	output_notl("`n`n");
	if ($allprefs[$hofweapon]>$turns || $allprefs[$hofweapon]==0){
		$allprefs[$hofweapon]=$turns;
		set_module_pref('allprefs',serialize($allprefs));
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		$new_array = array();
		while($row = db_fetch_assoc($res)){
			$array = unserialize(get_module_pref('allprefs','ruinworld1',$row['acctid']));
			$new_array[$row['name']] = $array[$hofweapon];
		}
		asort($new_array);
		foreach($new_array AS $name => $value){
			if ($value>0){
			//End Sichae code
				$n=$n+1;
				if ($n<=10 && $name==$session['user']['name']) output("`@You have made it onto the top 10 score board.`n`n");
			}
		}
	}
	//START HERE
	$allprefs=unserialize(get_module_pref('allprefs'));
	$allprefs['turns']=0;
	set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(get_module_pref('allprefs'));
	//if ($allowp==1)  addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");
	addnav(array("`0More %s`0 Practice",$weapon),"runmodule.php?module=ruinworld1&op=attack");
	addnav("Review Top 10 Lists","runmodule.php?module=ruinworld1&op=top10");
	//top 10 list
	output("`n`c`b%s Top 10 Target Practice`c`n",$weapon);
	$rank = translate_inline("Rank");
	$name = translate_inline("Name");
	$shots = translate_inline("Shots");
	$none = translate_inline("None");
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$shots</td></tr>");
	//Thanks to Sichae for the next lines
	$new_array = array();
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	while($row = db_fetch_assoc($res)){
		$array = unserialize(get_module_pref('allprefs','ruinworld1',$row['acctid']));
		$new_array[$row['name']] = $array[$hofweapon];
	}
	$n=0;
	asort($new_array);
	foreach($new_array AS $name => $value){
		if ($value>0){
			//End Sichae code
			$n=$n+1;
			if ($n<=10){
				if ($name==$session['user']['name']) rawoutput("<tr class='trhilight'><td>");
				else rawoutput("<tr class='".($n%2?"trdark":"trlight")."'><td>");
				output_notl("`&%s",$n);
				rawoutput("</td><td>");
				output_notl("`&%s",$name);
				rawoutput("</td><td><center>");
				output_notl("`@%s",$value);
				rawoutput("</center></td></tr>");
			}
		}
	}
	if ($n==0) output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	rawoutput("</table>");
}
?>