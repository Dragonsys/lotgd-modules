<?php
	$mu = db_prefix("module_userprefs");
	$ac = db_prefix("accounts");
	page_header("Hall of Fame");
	$page = httpget('page');
	$pp = 25;
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset *= $pp;
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM $mu WHERE modulename = 'icefishing' AND setting = 'rainbow' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if (($pageoffset + $pp) < $total){
		$cond = $pageoffset + $pp;
	}else{
		$cond = $total;
	}
	$sql = "SELECT (a.value+0) AS rainbow, (b.value+0) AS fishtotal, $ac.name AS name
			FROM $ac
			INNER JOIN $mu AS a ON $ac.acctid=a.userid
			INNER JOIN $mu AS b ON $ac.acctid=b.userid
			WHERE (a.setting = 'rainbow' AND a.modulename = 'icefishing')
			AND (b.setting = 'fishtotal' AND b.modulename = 'icefishing')
			ORDER BY rainbow DESC, fishtotal DESC $limit";
	$result = db_query($sql);
	$trophies = translate_inline("Trophies");
	$rank = translate_inline("Rank");
	$name = translate_inline("Name");
	$total = translate_inline("Fish Caught");
	output("`b`c`&Best `#Ice`& Fishermen`c`b`n`n");
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$trophies</td><td>$total</td>");
	if (db_num_rows($result)>0){
		$i = 0;
		while($row = db_fetch_assoc($result)){
			$i++;
			if ($row['name']==$session['user']['name']){
				rawoutput("<tr class='trhilight'><td>");
			}else{
				rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td>");
			}
			output_notl("$i.");
			rawoutput("</td><td>");
			output_notl("`&%s`0",$row['name']);
			rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['rainbow']);
			rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['fishtotal']);
			rawoutput("</td></tr>");
		}
	}
	rawoutput("</table>");
	if ($total>$pp){
		addnav("Pages");
		for ($p=0;$p<$total;$p+=$pp){
			addnav(array("Page %s (%s-%s)", ($p/$pp+1), ($p+1), min($p+$pp,$total)), "runmodule.php?module=icefishing&op=hof&page=".($p/$pp+1));
		}
	}
	addnav("Other");
	addnav("Back to HoF", "hof.php");
?>