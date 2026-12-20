<?php
function musicshop_hof(){
	global $session;
	page_header("Hall of Fame");
	$perpage =get_module_setting("pp");
	if ($perpage==0) $perpage=40;
	$subop = httpget('subop');
	if ($subop=="") $subop=1;
	$min = (($subop-1)*$perpage);
	$max = $perpage*$subop;
	//This unserializes the pref to count the number of players with masteries so we can set up pages, thanks to Danbi for helping with it
	if (get_module_setting("nosuper")==1){
		//Thanks to Laroux for this		
		$superusermask = SU_HIDE_FROM_LEADERBOARD;
		$standardwhere = "(locked=0 AND (superuser & $superusermask) = 0)";
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")." WHERE $standardwhere";
	}else $sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$number=0;
	$new_array = array();
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$array=unserialize(get_module_pref('allprefs','musicshop',$row['acctid']));
		if (($array['masterful']==0 && $array['nummastered']>=1) || $array['masterful']>0){
			$number=$number+1;
			$masterhof=$array['masterful']*15+$array['nummastered'];
			$new_array[$row['acctid']] = $masterhof;
		}
	}
	$totalpages=ceil($number/$perpage);
	addnav("Pages");
	if ($totalpages>1){
		for($i = 0; $i < $totalpages; $i++) {
			$j=$i+1;
			$minpage = (($j-1)*$perpage)+1;
			$maxpage = $perpage*$j;
			if ($maxpage>$number) $maxpage=$number;
			if ($maxpage==$minpage) addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=musicshop&op=hof&subop=$j");
			else addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=musicshop&op=hof&subop=$j");
		}
	}
	$rank = translate_inline("Rank");
	$name = translate_inline("Name");
	$title = translate_inline("Title");
	$nummastered = translate_inline("Areas Mastered");
	$none = translate_inline("No Musicians Available");
	output("`b`c`@Most Talented Musicians In The Land`c`b`n`n");
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$title</td><td>$nummastered</td></tr>");
	$n=0;
	if ($number==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
	else{
		//Thanks to Sichae for the next lines
		arsort($new_array);
		foreach($new_array AS $id => $value){
			$n=$n+1;
			if ($n>$min && $n<=$max){
				$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid='$id'";
				$res = db_query($sql);
				$row = db_fetch_assoc($res);
				$name = $row['name'];
				$allprefs=unserialize(get_module_pref('allprefs','musicshop',$id));
				if ($name==$session['user']['name']) rawoutput("<tr class='trhilight'><td>");
				else rawoutput("<tr class='".($n%2?"trdark":"trlight")."'><td>");
				output_notl("%s.",$n);
				rawoutput("</td><td>");
				output_notl("`&%s`0",$name);
				rawoutput("</td><td>");
				$masterful=$allprefs['masterful'];
				if ($masterful>9) $newtitle="`5`bThe Ultimate Supreme Grandmaster of Music`b";
				elseif ($masterful==9) $newtitle="`6Third Level Supreme Grandmaster of Music";
				elseif ($masterful==8) $newtitle="`QSecond Level Supreme Grandmaster of Music";
				elseif ($masterful==7) $newtitle="`&First Level Supreme Grandmaster of Music";
				elseif ($masterful==6) $newtitle="`\$Third Level Grandmaster of Music";
				elseif ($masterful==5) $newtitle="`%Second Level Grandmaster of Music";
				elseif ($masterful==4) $newtitle="`!First Level Grandmaster of Music";
				elseif ($masterful==3) $newtitle="`#Third Level Master of Music";
				elseif ($masterful==2) $newtitle="`@Second Level Master of Music";
				elseif ($masterful==1) $newtitle="`^First Level Master of Music";
				else $newtitle="`^Disciple of Music";
				output_notl("`c`Q%s`c`0",$newtitle);
				rawoutput("</td><td>");
				output_notl("`c`b`Q%s`c`b`0",$allprefs['nummastered']);
				rawoutput("</td></tr>");
			}
		}
	}
	rawoutput("</table>");
	addnav("Other");
	addnav("Back to HoF", "hof.php");
}
?>