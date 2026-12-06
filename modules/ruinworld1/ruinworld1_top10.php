<?php
function ruinworld1_top10(){
	global $session;
	$id = httpget('id');
	$allprefs=unserialize(get_module_pref('allprefs'));
	$weap=$session['user']['weapon'];
	$allowp=get_module_setting("allowp");
	$hofweapon="hof".$id;
	$weapon=get_module_setting("weapon".$id);
	addnav("Top 10 List");
	for ($i = 1; $i < 7; $i++){
		addnav(array("%s",get_module_setting("weapon".$i)),"runmodule.php?module=ruinworld1&op=top10&id=$i");
	}
	addnav("Other");
	addnav(array("`0More %s`0 Practice",$weap),"runmodule.php?module=ruinworld1&op=attack");
	if ($allowp==1)  addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");
	if ($id==0) output("`c`n`@Which list would you like to review?`c");
	else{
		output("`n`c`b%s Top 10 Target Practice`c`n",$weapon);
		$rank = translate_inline("Rank");
		$name = translate_inline("Name");
		$shots = translate_inline("Shots");
		$none = translate_inline("No Scores Recorded Yet");
		rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
		rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$shots</td></tr>");
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		//Thanks to Sichae for the next lines
		$new_array = array();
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
}
?>